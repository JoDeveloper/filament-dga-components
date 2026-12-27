import assert from 'node:assert/strict'
import { existsSync, mkdirSync } from 'node:fs'
import { resolve } from 'node:path'
import { pathToFileURL } from 'node:url'
import { AxeBuilder } from '@axe-core/playwright'
import { launchBrowser } from './engine.mjs'

const file = resolve('test-results/demo/index.html')
assert.ok(existsSync(file), 'Build the portable demo before running this check')
mkdirSync('test-results/demo', { recursive: true })

const browser = await launchBrowser()
const context = await browser.newContext({
    viewport: { width: 1280, height: 960 },
    locale: 'en',
    reducedMotion: 'reduce',
})
const page = await context.newPage()
page.setDefaultTimeout(7000)
const errors = []
const remoteRequests = []
page.on('pageerror', (error) => errors.push(error.message))
page.on('request', (request) => {
    const url = new URL(request.url())
    if (['http:', 'https:'].includes(url.protocol)) remoteRequests.push(request.url())
})

const fileUrl = pathToFileURL(file).href
const waitForRender = async (slug, variant = 'default') => {
    await page.locator('#sample[data-slug="' + slug + '"]').waitFor()
    await page.waitForFunction(
        ({ expectedSlug, expectedVariant }) => {
            const sample = document.getElementById('sample')
            const state = document.getElementById('state')
            return (
                sample?.dataset.slug === expectedSlug &&
                sample.dataset.variant === expectedVariant &&
                (state?.value || 'default') === expectedVariant &&
                sample.querySelector('.dga') &&
                sample.getBoundingClientRect().height > 0
            )
        },
        { expectedSlug: slug, expectedVariant: variant },
    )
}
const waitForHash = (hash) =>
    page.waitForFunction((expected) =>
        location.hash === expected && document.documentElement.lang === (expected.startsWith('#ar/') ? 'ar' : 'en'), hash)

try {
    await page.goto(fileUrl)
    await page.locator('#menu a[data-slug]').first().waitFor()
    await page.evaluate(() => document.fonts.ready)

    const html = page.locator('html')
    const menuItems = page.locator('#menu a[data-slug]')
    const panelThemeLink = page.locator('#panel-theme')
    const sample = page.locator('#sample[data-slug]')
    const payload = JSON.parse(await page.locator('#data').textContent())
    const slugs = Object.keys(payload.items)

    assert.equal(slugs.length, 70, 'The demo data must contain every component')
    assert.equal(await menuItems.count(), 70, 'The demo menu must contain every component')
    assert.equal(await panelThemeLink.count(), 1, 'The panel theme link must be present')
    assert.equal(await panelThemeLink.getAttribute('href'), 'panel-theme.html')
    assert(await panelThemeLink.isVisible(), 'The panel theme link must be visible')
    assert.equal(await html.getAttribute('lang'), 'en')
    assert.equal(await html.getAttribute('dir'), 'ltr')
    assert.equal(await sample.getAttribute('data-slug'), 'button')
    assert.ok(await sample.locator('.dga').count(), 'The first preview must render the component')
    assert.ok((await page.locator('#title').textContent()).includes('Button'))
    assert.equal(remoteRequests.length, 0, 'Portable demo made network requests')

    // English and Arabic must expose the same variant IDs and real examples.
    for (const slug of slugs) {
        const english = payload.items[slug].en
        const arabic = payload.items[slug].ar
        assert.deepEqual(
            Object.keys(english.states || {}),
            Object.keys(arabic.states || {}),
            slug + ' has mismatched language variants',
        )
        // Strip generated ULIDs so identical previews cannot pass under different names.
        for (const item of [english, arabic]) {
            const seen = new Map()
            for (const [id, example] of Object.entries({ default: item, ...item.states })) {
                const normalized = example.html.replace(/dga-[A-Z0-9]{26}/g, 'dga-id')
                assert.ok(!seen.has(normalized), slug + '/' + id + ' repeats ' + seen.get(normalized))
                seen.set(normalized, id)
            }
        }
        for (const variant of Object.keys(english.states || {})) {
            for (const language of ['en', 'ar']) {
                const example = payload.items[slug][language].states[variant]
                assert.ok(example.html.includes('class="dga'), slug + '/' + language + '/' + variant)
                assert.match(example.php, /Dga[A-Z]/, slug + '/' + language + '/' + variant)
                assert.match(example.blade, /x-dga::[a-z-]+/, slug + '/' + language + '/' + variant)
                assert.ok(example.label, slug + '/' + language + '/' + variant + ' needs a label')
            }
        }
    }

    // Direct links select the component and variant without a server.
    await page.goto(fileUrl + '#tabs/vertical')
    await waitForRender('tabs', 'vertical')
    assert.equal(await page.locator('#state').inputValue(), 'vertical')
    assert.equal(await html.getAttribute('lang'), 'en')
    assert.equal(await html.getAttribute('dir'), 'ltr')
    assert.match(await page.locator('#code').textContent(), /DgaTabs|x-dga::tabs/)

    assert.match(await page.locator('#code').textContent(), /->vertical\(\)/)
    await page.locator('#blade').click()
    assert.match(await page.locator('#code').textContent(), /orientation="vertical"/)
    await page.locator('#filament').click()
    await sample.locator('[role=tablist][aria-orientation=vertical]').waitFor()
    const boxes = await sample.locator('[role=tab]').evaluateAll((nodes) => nodes.map((node) => node.getBoundingClientRect().top))
    assert.ok(boxes[1] > boxes[0])
    // The vertical tabs example must preserve the roving tab keyboard pattern.
    const tabs = sample.locator('[role=tab]')
    assert.ok((await tabs.count()) >= 2, 'Vertical tabs need at least two tabs')
    await tabs.first().focus()
    await page.keyboard.press('End')
    assert.equal(await tabs.last().evaluate((el) => document.activeElement === el), true)
    await page.keyboard.press('Home')
    assert.equal(await tabs.first().evaluate((el) => document.activeElement === el), true)
    await page.keyboard.press('ArrowDown')
    assert.equal(await tabs.nth(1).evaluate((el) => document.activeElement === el), true)
    await page.keyboard.press('ArrowUp')
    assert.equal(await tabs.first().evaluate((el) => document.activeElement === el), true)

    // The preview can use a different language and reading direction from the site.
    const control = (value) => page.locator('#preview input[type=radio][value="' + value + '"]')
    await control('ar').check()
    await page.locator('#sample[lang=ar][dir=rtl] [role=tab]').first().waitFor()
    assert.equal(await html.getAttribute('lang'), 'en')
    assert.match(await page.locator('#code').textContent(), /المتطلبات/)
    await control('ltr').check()
    await page.locator('#sample[lang=ar][dir=ltr]').waitFor()
    await waitForHash('#tabs/vertical?lang=ar&dir=ltr')
    await page.reload()
    await page.locator('#sample[lang=ar][dir=ltr]').waitFor()
    assert.ok(await control('ar').isChecked())
    assert.ok(await control('ltr').isChecked())
    await control('ar').focus()
    await page.keyboard.press('ArrowLeft')
    await page.locator('#sample[lang=en][dir=ltr]').waitFor()
    await control('rtl').check()
    await page.locator('#sample[lang=en][dir=rtl]').waitFor()
    assert.equal(await html.getAttribute('dir'), 'ltr')
    await page.locator('#reset').click()
    await waitForRender('tabs')
    await page.locator('#sample[lang=en][dir=ltr]').waitFor()
    await page.locator('#state').selectOption('vertical')
    await waitForRender('tabs', 'vertical')

    // Language changes keep the selected component and variant, and localize labels.
    await page.locator('#language').click()
    await waitForHash('#ar/tabs/vertical')
    await waitForRender('tabs', 'vertical')
    assert.equal(await html.getAttribute('lang'), 'ar')
    assert.equal(await html.getAttribute('dir'), 'rtl')
    await sample.locator('[role=tablist][aria-orientation=vertical]').waitFor()
    await tabs.first().focus()
    await page.keyboard.press('ArrowDown')
    await page.waitForFunction(() => document.activeElement === document.querySelectorAll('#sample [role=tab]')[1])
    assert.match(await page.locator('#state option:checked').textContent(), /[\u0600-\u06ff]/)
    const arabicOptions = await page.locator('#state option').evaluateAll((nodes) =>
        nodes.map((node) => [node.value, node.textContent.trim()]),
    )
    await page.locator('#language').click()
    await waitForHash('#tabs/vertical')
    assert.equal(await html.getAttribute('dir'), 'ltr')
    const englishOptions = await page.locator('#state option').evaluateAll((nodes) =>
        nodes.map((node) => node.value),
    )
    assert.deepEqual(
        englishOptions,
        arabicOptions.map(([value]) => value),
        'Language switch changed variant IDs',
    )

    // Server-rendered direction must match the selected setting, including chart geometry.
    for (const [key, selector] of [['charts', 'figure'], ['dga-provider', '.dga-provider'], ['slider/rtl', '[data-slot=slider-field]']]) {
        await page.goto(fileUrl + '#ar/' + key)
        await page.locator('#sample[lang=ar][dir=rtl] ' + selector + '[dir=rtl]').waitFor()
        await control('ltr').check()
        await page.locator('#sample[lang=ar][dir=ltr] ' + selector + '[dir=ltr]').waitFor()
        assert.equal(await html.getAttribute('dir'), 'rtl')
    }

    // Unknown variants recover to the default preview and canonical URL.
    await page.goto(fileUrl + '#button/does-not-exist')
    await waitForRender('button', 'default')
    assert.equal(await page.locator('#state').inputValue(), 'default')
    assert.ok(!page.url().endsWith('does-not-exist'))

    // Exercise both directions. Keep batches below browser history mutation limits.
    let previews = 0
    for (const language of ['en', 'ar']) {
        for (let index = 0; index < slugs.length; index += 6) {
            const keys = slugs.slice(index, index + 6)
            const prefix = language === 'ar' ? '#ar/' : '#'
            await page.goto(fileUrl + prefix + keys[0])
            await page.reload()
            await waitForRender(keys[0])
            if (language === 'ar') await page.locator('#theme').click()
            const result = await page.evaluate(async ({ keys, prefix }) => {
                const sample = document.getElementById('sample')
                const state = document.getElementById('state')
                const problems = []
                let count = 0
                for (const key of keys) {
                    if (key !== sample.dataset.slug) {
                        const ready = new Promise((resolve) =>
                            window.addEventListener('hashchange', resolve, { once: true }),
                        )
                        location.hash = prefix + key
                        await ready
                    }
                    for (const option of [...state.options]) {
                        const variant = option.value
                        state.value = variant
                        state.dispatchEvent(new Event('change'))
                        await window.Alpine.nextTick()
                        await new Promise((resolve) => requestAnimationFrame(resolve))
                        const expected = prefix + key + (variant === 'default' ? '' : '/' + variant)
                        if (
                            location.hash !== expected ||
                            sample.dataset.slug !== key ||
                            sample.dataset.variant !== variant ||
                            !sample.querySelector('.dga') ||
                            !sample.offsetHeight ||
                            document.documentElement.scrollWidth > innerWidth + 1 ||
                            !document.getElementById('code').textContent.includes('Dga')
                        ) problems.push(expected)
                        count++
                    }
                }
                return { count, problems }
            }, { keys, prefix })
            assert.deepEqual(result.problems, [])
            assert.equal(result.count, keys.reduce((n, key) => n + 1 + Object.keys(payload.items[key][language].states).length, 0))
            previews += result.count
        }
    }
    await page.locator('#menu [data-slug=accordion]').click()
    await waitForRender('accordion')
    await sample.locator('[aria-expanded]').first().press('Space')
    await sample.locator('[aria-expanded=true]').first().waitFor()
    await page.locator('#theme').click()

    // Reset returns to the default state and replaces the URL without a reload.
    await page.goto(fileUrl + '#button/disabled')
    await waitForRender('button', 'disabled')
    await sample.locator('button:disabled').first().waitFor()
    await page.locator('#reset').click()
    await sample.locator('button:disabled').first().waitFor({ state: 'detached' })
    await waitForRender('button', 'default')
    assert.equal(await page.locator('#state').inputValue(), 'default')
    assert.equal(new URL(page.url()).hash, '#button')

    // Search, code tabs and the local demo action work in the default language.
    const search = page.locator('#search')
    await search.fill('vertical tabs')
    await page.locator('#menu a[href="#tabs/vertical"]').click()
    await waitForRender('tabs', 'vertical')
    await page.locator('#expand').click()
    await page.locator('#expanded[open] #sample').waitFor()
    await control('ar').check()
    await page.locator('#expanded #sample[lang=ar][dir=rtl]').waitFor()
    await control('en').check()
    await page.locator('#expanded #sample[lang=en][dir=ltr]').waitFor()
    await page.keyboard.press('Escape')
    await page.locator('#preview-slot #sample').waitFor()
    await search.fill('تبويبات عمودية')
    await page.locator('#menu a[href="#tabs/vertical"]').waitFor()
    await search.fill('button')
    await page.locator('#menu a[data-slug=button]').click()
    await waitForRender('button')
    await search.fill('button')
    assert.equal(await page.locator('#menu a[data-slug="button"]:visible').count(), 1)
    assert.ok((await page.locator('#menu a[data-slug]:visible').count()) >= 2)
    await search.fill('')
    assert.equal(await page.locator('#menu a[data-slug]:visible').count(), 70)
    await page.locator('#filament').click()
    assert.match(await page.locator('#code').textContent(), /DgaButton/)
    await page.locator('#blade').click()
    assert.match(await page.locator('#code').textContent(), /x-dga::button/)
    await page.locator('#sample [data-slot=button]').first().press('Enter')
    await page.locator('#notice').waitFor()
    assert.match(await page.locator('#notice').textContent(), /Submit request/)

    // Theme and compact layout work without network dependencies.
    await page.locator('#theme').click()
    await page.waitForFunction(() => document.documentElement.dataset.theme === 'dark')
    await page.locator('#theme').click()
    await page.waitForFunction(() => document.documentElement.dataset.theme === 'light')
    await page.setViewportSize({ width: 375, height: 900 })
    assert(await panelThemeLink.isVisible(), 'The panel theme link must remain visible on mobile')
    await page.locator('#open-menu').click()
    await page.locator('#drawer[open]').waitFor()
    await page.screenshot({ path: 'test-results/demo/mobile.png', animations: 'disabled' })
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1))

    await page.locator('#menu a[data-slug=date-picker]').click()
    await waitForRender('date-picker')
    await sample.locator('[data-slot=date-picker-trigger-button]').click()
    await sample.locator('[role=dialog]:visible').waitFor()
    await page.keyboard.press('Escape')
    await page.goto(fileUrl + '#ar/tabs/vertical')
    await waitForRender('tabs', 'vertical')
    assert.equal(await panelThemeLink.getAttribute('href'), 'panel-theme.html#ar')
    assert(await panelThemeLink.isVisible(), 'The Arabic panel theme link must be visible')
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1))
    await control('en').check()
    await page.locator('#sample[lang=en][dir=ltr]').waitFor()
    assert.equal(await html.getAttribute('lang'), 'ar')
    await control('ar').check()
    await page.locator('#sample[lang=ar][dir=rtl]').waitFor()
    const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    assert.deepEqual(
        violations.map((violation) => violation.id),
        [],
    )
    assert.deepEqual(errors, [])
    assert.equal(remoteRequests.length, 0)
    console.log('Portable demo verified', previews, 'previews across 70 components in English and Arabic with no network requests')
} finally {
    await context.close()
    await browser.close()
}
