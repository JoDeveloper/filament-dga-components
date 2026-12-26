import assert from 'node:assert/strict'
import { existsSync } from 'node:fs'
import { resolve } from 'node:path'
import { pathToFileURL } from 'node:url'
import { AxeBuilder } from '@axe-core/playwright'
import { launchBrowser } from './engine.mjs'

const file = resolve('test-results/demo/index.html')
assert.ok(existsSync(file), 'Build the portable demo before running this check')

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

try {
    await page.goto(pathToFileURL(file).href)
    await page.locator('#menu a[data-slug]').first().waitFor()
    await page.evaluate(() => document.fonts.ready)

    const html = page.locator('html')
    const menuItems = page.locator('#menu a[data-slug]')
    const sample = page.locator('#sample[data-slug]')
    assert.equal(await menuItems.count(), 70, 'The demo menu must contain every component')
    assert.equal(await html.getAttribute('lang'), 'en')
    assert.equal(await html.getAttribute('dir'), 'ltr')
    assert.equal(await sample.getAttribute('data-slug'), 'button')
    assert.ok(await sample.locator('.dga').count(), 'The first preview must render the component')
    assert.ok((await page.locator('#title').textContent()).includes('Button'))
    assert.equal(remoteRequests.length, 0, 'Portable demo made network requests')

    await sample.getByRole('button', { name: 'Submit request' }).press('Enter')
    assert.match(await page.locator('#notice').textContent(), /Submit request/)
    await page.locator('#expand').click()
    await page.locator('#expanded[open] #sample').waitFor()
    await page.keyboard.press('Escape')
    await page.locator('#preview-slot #sample').waitFor()

    // Every menu entry must resolve to a real rendered component.
    const slugs = await menuItems.evaluateAll((nodes) => nodes.map((node) => node.dataset.slug))
    for (const slug of slugs) {
        const entry = page.locator('#menu a[data-slug="' + slug + '"]')
        await entry.click()
        await page.locator('#sample[data-slug="' + slug + '"]').waitFor()
        assert.ok(await page.locator('#sample[data-slug="' + slug + '"] .dga').count(), slug + ' is empty')
        assert.equal(await page.locator('#sample').getAttribute('data-slug'), slug)
    }

    // Search must reduce the catalog and restore all entries when cleared.
    const search = page.locator('#search')
    await search.fill('button')
    assert.ok((await page.locator('#menu a[data-slug]:visible').count()) >= 2)
    assert.equal(await page.locator('#menu a[data-slug="button"]:visible').count(), 1)
    await search.fill('')
    assert.equal(await page.locator('#menu a[data-slug]:visible').count(), 70)

    // Code tabs expose both native APIs.
    await page.locator('#filament').click()
    assert.match(await page.locator('#code').textContent(), /DgaButton|Dga[A-Z]/)
    await page.locator('#blade').click()
    assert.match(await page.locator('#code').textContent(), /x-dga::[a-z-]+/)

    // The state selector must update the preview, including a disabled button.
    await page.locator('#menu a[data-slug="button"]').click()
    const state = page.locator('#state')
    await state.selectOption('disabled')
    await page.locator('#sample[data-slug="button"] button:disabled').first().waitFor()
    await state.selectOption('default')
    await page.locator('#sample button:disabled').first().waitFor({ state: 'detached' })
    assert.equal(await page.locator('#sample[data-slug="button"] button:disabled').count(), 0)

    // Language and theme controls update document-level direction and color mode.
    await page.locator('#language').click()
    await page.waitForFunction(() => document.documentElement.lang === 'ar')
    assert.equal(await html.getAttribute('dir'), 'rtl')
    await page.locator('#theme').click()
    await page.waitForFunction(() => document.documentElement.dataset.theme === 'dark')
    // Walk every localized state, including disabled and validation examples.
    const rendered = await page.evaluate(async (keys) => {
        const samples = document.getElementById('sample')
        const state = document.getElementById('state')
        const problems = []
        let count = 0
        for (const key of keys) {
            if (samples.dataset.slug !== key) {
                const ready = new Promise((resolve) =>
                    window.addEventListener('hashchange', resolve, { once: true }),
                )
                location.hash = '#ar/' + key
                await ready
            }
            for (const option of state.options) {
                if (state.value !== option.value) {
                    state.value = option.value
                    state.dispatchEvent(new Event('change'))
                }
                await window.Alpine.nextTick()
                await new Promise((resolve) => requestAnimationFrame(resolve))
                if (
                    samples.dataset.slug !== key ||
                    !samples.querySelector('.dga') ||
                    !samples.getBoundingClientRect().height ||
                    document.documentElement.scrollWidth > innerWidth + 1 ||
                    !document.getElementById('code').textContent.includes('x-dga::' + key)
                ) {
                    problems.push([key, option.value])
                }
                count++
            }
        }
        return { count, problems }
    }, slugs)
    assert.ok(rendered.count > slugs.length)
    assert.deepEqual(rendered.problems, [])
    await page.locator('#menu [data-slug=accordion]').click()
    const accordion = sample.locator('[aria-expanded]').first()
    await accordion.press('Space')
    await sample.locator('[aria-expanded=true]').first().waitFor()
    await page.locator('#menu [data-slug=button]').click()
    await page.locator('#theme').click()
    await page.waitForFunction(() => document.documentElement.dataset.theme === 'light')
    await page.locator('#language').click()
    await page.waitForFunction(() => document.documentElement.lang === 'en')
    assert.equal(await html.getAttribute('dir'), 'ltr')

    // The mobile menu remains keyboard reachable and the layout does not overflow.
    await page.setViewportSize({ width: 375, height: 900 })
    const openMenu = page.locator('#open-menu')
    await openMenu.click()
    await page.locator('#menu').waitFor()
    await search.fill('تاريخ')
    await page.locator('#menu a[data-slug=date-picker]').click()
    await page.locator('#sample[data-slug=date-picker]').waitFor()
    await page.locator('#sample [data-slot=date-picker-trigger-button]').click()
    await page.locator('#sample [role=dialog]:visible').waitFor()
    await page.keyboard.press('Escape')
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1))

    const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    assert.deepEqual(
        violations.map((violation) => violation.id),
        [],
    )
    assert.deepEqual(errors, [])
    assert.equal(remoteRequests.length, 0)
    console.log('Portable demo verified 70 components in English and Arabic with no network requests')
} finally {
    await context.close()
    await browser.close()
}
