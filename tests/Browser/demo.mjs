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
await page.addInitScript(() => {
    window.__demoCopied = []
    Object.defineProperty(navigator, 'clipboard', {
        configurable: true,
        value: {
            writeText: async (text) => window.__demoCopied.push(text),
        },
    })
})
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
const guideHash = (slug, language = 'en') => '#' + (language === 'ar' ? 'ar/' : '') + slug
const waitForGuide = async (slug, language = 'en', expectedHash = guideHash(slug, language)) => {
    await waitForHash(expectedHash)
    await page.locator('#menu [data-guide="' + slug + '"][aria-current="page"]').waitFor({ state: 'attached' })
    await page.locator('#documentation:visible').waitFor()
    await page.locator('#preview-slot').waitFor({ state: 'hidden' })
    assert.equal(await page.locator('#title').textContent(), await page.locator('#menu [aria-current] span').textContent())
}

try {
    await page.goto(fileUrl)
    await page.locator('#menu a[data-slug]').first().waitFor()
    await page.evaluate(() => document.fonts.ready)

    const html = page.locator('html')
    const menuItems = page.locator('#menu a[data-slug]')
    const guideItems = page.locator('#menu a[data-guide]')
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
    assert.equal(await guideItems.count(), 4, 'Four documentation guides must be present')
    assert.equal(await page.locator('#documentation').isVisible(), true)
    assert.equal(await page.locator('#preview-slot').isVisible(), false)
    assert.match(await page.locator('#title').textContent(), /Installation/)
    assert.equal(new URL(page.url()).hash, '')
    assert.equal(remoteRequests.length, 0, 'Portable demo made network requests')

    const guideSlugs = ['installation', 'plugin-modes', 'examples', 'updates']
    const setupCode = [
        'composer require filament-dga/filament-dga-components\nphp artisan filament-dga:install --no-interaction',
        'use FilamentDga\\FilamentDgaPlugin;',
        '$panel->plugin(FilamentDgaPlugin::make()->full());',
    ]
    const article = page.locator('#documentation')

    // Each guide has its own localized route and one accessible documentation view.
    await page.setViewportSize({ width: 320, height: 900 })
    for (const language of ['en', 'ar']) {
        for (const slug of guideSlugs) {
            await page.goto(fileUrl + guideHash(slug, language))
            await waitForGuide(slug, language)
            assert.equal(await page.locator('#menu a[data-guide]').count(), 4)
            assert.equal(
                await page.locator('#menu a[data-guide="' + slug + '"]').getAttribute('href'),
                guideHash(slug, language),
            )
            assert.equal(await page.locator('#preview-slot').isVisible(), false)
            assert.ok(
                await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1),
                language + '/' + slug + ' has horizontal overflow',
            )
            const { violations } = await new AxeBuilder({ page })
                .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
                .analyze()
            assert.deepEqual(
                violations.map((violation) => violation.id),
                [],
                language + '/' + slug + ' documentation accessibility',
            )
        }

        await page.goto(fileUrl + guideHash('installation', language))
        await waitForGuide('installation', language)
        for (const slug of guideSlugs.slice(1)) {
            assert.equal(await article.locator('a[href="' + guideHash(slug, language) + '"]').count(), 1)
        }
        const panelUrl = language === 'ar' ? 'panel-theme.html#ar' : 'panel-theme.html'
        assert.equal(await article.locator('a[href="' + panelUrl + '"]').count(), 1)
        assert.deepEqual(await article.locator('.snippet pre code').allTextContents(), setupCode)
        const installationText = await article.innerText()
        assert.match(
            installationText,
            language === 'ar' ? /Laravel 12 مع PHP 8\.6/ : /Laravel 12 with PHP 8\.6/,
            language + ' installation guide explains Laravel 12 PHP 8.6 compatibility',
        )
        assert.match(
            installationText,
            language === 'ar' ? /الإبقاء على مشغّل الجلسات الذي ضبطته/ : /keeping your configured session driver/,
            language + ' installation guide preserves the configured session driver',
        )
        assert.match(installationText, /v0\.1\.15/)
        assert.match(installationText, /spl_object_hash\(\)/)
        assert.equal(
            await article.locator('a[href="https://laravel.com/docs/12.x/releases#support-policy"]').count(),
            1,
            language + ' links to Laravel 12 official PHP support range',
        )
        for (const button of await article.locator('[data-copy]').all()) await button.click()
        assert.deepEqual(await page.evaluate(() => window.__demoCopied.splice(0)), setupCode)

        await page.goto(fileUrl + guideHash('updates', language))
        await waitForGuide('updates', language)
        const latestUpdate = article.locator('.snippet pre code').first()
        assert.equal(await latestUpdate.textContent(), 'composer update filament-dga/filament-dga-components')
        const pinnedUpdate = article.locator('.snippet pre code').nth(1)
        assert.match(await pinnedUpdate.textContent(), /filament-dga-components:\^0\.1\.15/)
        assert.doesNotMatch(await pinnedUpdate.textContent(), /filament:assets/)
        assert.match(
            await article.innerText(),
            language === 'ar' ? /v0\.1\.13 أو v0\.1\.14، حدّث الحزمة فقط/ : /Already on v0\.1\.13 or v0\.1\.14\? Update the package only/,
            language + ' v0.1.13 and v0.1.14 users do not republish unchanged assets',
        )
        assert.match(await article.innerText(), /spl_object_hash\(\)/)

        await page.goto(fileUrl + guideHash('installation', language))
        await waitForGuide('installation', language)
        await article.locator('a[href="' + guideHash('examples', language) + '"]').click()
        await waitForGuide('examples', language)
        const pickerExamples = article.locator('.picker-examples')
        assert.equal(await pickerExamples.locator('[data-dga-picker]').count(), 3)
        const exampleCode = (await article.locator('.snippet pre code').allTextContents()).join('\n')
        for (const declaration of [
            "Select::make('status')->options(",
            "Toggle::make('send_notifications'),",
            "FileUpload::make('attachment'),",
            "DatePicker::make('date_of_birth'),",
            "DateTimePicker::make('published_at'),",
            "TimePicker::make('alarm_at'),",
        ]) assert(exampleCode.includes(declaration), language + ' full mode keeps the Filament declaration ' + declaration)

        const fields = article.locator('.field-examples')
        const status = fields.getByRole('combobox')
        const live = language === 'ar' ? 'منشور' : 'Live'
        await status.click()
        await fields.getByRole('option', { name: live, exact: true }).click()
        assert.equal((await status.innerText()).trim(), live)
        const toggle = fields.getByRole('switch')
        await toggle.press('Space')
        assert(await toggle.isChecked())
        await fields.locator('input[type="file"]').setInputFiles({
            name: 'sample.txt', mimeType: 'text/plain', buffer: Buffer.from('Example'),
        })
        const item = fields.locator('[data-slot="file-upload-item"]')
        await item.waitFor()
        await item.getByRole('button').click()
        await item.waitFor({ state: 'detached' })

        const labels = language === 'ar'
            ? ['تاريخ الميلاد', 'تاريخ النشر ووقته', 'وقت التنبيه']
            : ['Date of birth', 'Published at', 'Alarm time']
        for (const label of labels)
            assert.equal(await pickerExamples.getByRole('combobox', { name: label, exact: true }).count(), 1, language + ' picker input label: ' + label)

        const dateInput = pickerExamples.locator('[data-dga-picker="date"] input[type="text"]')
        const originalDate = await dateInput.inputValue()
        await dateInput.click()
        const picker = page.locator('[data-slot="date-picker-popover"]:visible')
        assert.deepEqual(await picker.locator('[data-slot="calendar-toggle"] button').allInnerTexts(),
            language === 'ar' ? ['ميلادي', 'هجري'] : ['Gregorian', 'Hijri'])
        await picker.locator('[data-slot="calendar-toggle"] button').last().click()
        await picker.locator('[data-slot="date-picker-day-cell"]:not([disabled])').first().click()
        assert.notEqual(await dateInput.inputValue(), originalDate, language + ' date preview is interactive')

        const dateTimeInput = pickerExamples.locator('[data-dga-picker="datetime"] input[type="text"]')
        await dateTimeInput.click()
        const dateTimePicker = page.locator('[data-slot="date-picker-popover"]:visible')
        await dateTimePicker.locator('[data-slot="calendar-toggle"] button').last().click()
        await dateTimePicker.locator('[data-slot="date-picker-day-cell"]:not([disabled])').first().click()
        for (const [part, value] of [['hour', '14'], ['minute', '35'], ['second', '42']]) {
            const input = dateTimePicker.locator(`[data-dga-time-part="${part}"]`)
            await input.fill(value)
            await input.press('Tab')
        }
        assert.match(await dateTimeInput.inputValue(), /14:35:42$/)
        await page.keyboard.press('Escape')

        const timeInput = pickerExamples.locator('[data-dga-picker="time"] input[type="text"]')
        await timeInput.click()
        const timePicker = page.locator('[data-slot="date-picker-popover"]:visible')
        for (const [part, value] of [['hour', '16'], ['minute', '25'], ['second', '37']]) {
            const input = timePicker.locator(`[data-dga-time-part="${part}"]`)
            await input.fill(value)
            await input.press('Tab')
        }
        assert.equal(await timeInput.inputValue(), '16:25:37')
        await page.keyboard.press('Escape')

        await article.locator('a[href="' + guideHash('date-picker/hijri', language) + '"]').click()
        await waitForRender('date-picker', 'hijri')
        await page.locator('#brand').click()
        await waitForGuide('installation', language)
    }
    await page.setViewportSize({ width: 1280, height: 960 })

    // Search reaches the matching guide in both languages, and guide navigation
    // remains distinct from the component links.
    await page.goto(fileUrl)
    await waitForGuide('installation', 'en', '')
    await page.locator('#search').fill('plugin modes')
    const pluginGuide = page.locator('#menu a[data-guide="plugin-modes"]')
    await pluginGuide.waitFor({ state: 'visible' })
    assert.equal(await page.locator('#menu a[data-guide="examples"]').isVisible(), false)
    await page.locator('#search').fill('->full()')
    await page.locator('#search').press('Enter')
    await waitForGuide('plugin-modes')
    await page.locator('#language').click()
    await waitForGuide('plugin-modes', 'ar')
    await page.locator('#prev').click()
    await waitForGuide('installation', 'ar')
    const updatesGuide = page.locator('#menu a[data-guide="updates"]')
    await page.locator('#search').fill((await updatesGuide.innerText()).trim())
    await updatesGuide.waitFor({ state: 'visible' })
    assert.equal(await page.locator('#menu a[data-guide="examples"]').isVisible(), false)
    await updatesGuide.click()
    await waitForGuide('updates', 'ar')

    // The documentation and preview can be opened from either side of the menu.
    await page.locator('#menu a[data-slug="button"]').click()
    await waitForRender('button')
    assert.equal(await page.locator('#preview-slot').isVisible(), true)
    await page.locator('#menu a[data-guide="installation"]').click()
    await waitForGuide('installation', 'ar')
    await page.locator('#theme').click()
    await page.waitForFunction(() => document.documentElement.dataset.theme === 'dark')
    await page.setViewportSize({ width: 320, height: 900 })
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1))
    await page.locator('#theme').click()
    await page.waitForFunction(() => document.documentElement.dataset.theme === 'light')
    await page.setViewportSize({ width: 1280, height: 960 })

    // The original component preview checks continue from the default button state.
    await page.goto(fileUrl + '#button')
    await waitForRender('button')
    assert.equal(await html.getAttribute('lang'), 'en')
    assert.equal(await html.getAttribute('dir'), 'ltr')
    assert.equal(await sample.getAttribute('data-slug'), 'button')
    assert.ok(await sample.locator('.dga').count(), 'The component preview must render')
    assert.ok((await page.locator('#title').textContent()).includes('Button'))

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
    console.log('Portable demo verified 4 guides and', previews, 'previews across 70 components in English and Arabic with no network requests')
} finally {
    await context.close()
    await browser.close()
}
