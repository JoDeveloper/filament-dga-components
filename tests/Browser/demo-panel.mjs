import assert from 'node:assert/strict'
import { existsSync } from 'node:fs'
import { resolve } from 'node:path'
import { pathToFileURL } from 'node:url'
import { AxeBuilder } from '@axe-core/playwright'
import { engine, launchBrowser } from './engine.mjs'

const generatedFile = resolve('test-results/demo/panel-theme.html')
const isRemote = Boolean(process.env.DGA_DEMO_URL)
const demoUrl = isRemote
    ? new URL('panel-theme.html', process.env.DGA_DEMO_URL).href
    : pathToFileURL(generatedFile).href

if (!isRemote) {
    assert.ok(existsSync(generatedFile), 'Build the panel-theme demo before running this check')
}

const browser = await launchBrowser()
const failures = []

const localeUrl = (locale) => demoUrl + (locale === 'ar' ? '#ar' : '')

async function assertAccessible(page, state) {
    const result = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()

    for (const violation of result.violations) {
        failures.push({
            state,
            id: violation.id,
            nodes: violation.nodes.map((node) => node.target),
        })
    }
}

async function assertPanelState(page, locale, width) {
    const state = `${locale} ${width}`
    const arabic = locale === 'ar'

    assert.equal(await page.locator('html').getAttribute('lang'), locale)
    assert.equal(await page.locator('html').getAttribute('dir'), arabic ? 'rtl' : 'ltr')
    assert.equal(await page.locator('body.fi-body > template[data-dga-panel]').count(), 1)
    assert.equal(
        await page.locator('input[name="_token"], input[name="csrf_token"], meta[name="csrf-token"]').count(),
        0,
    )
    assert.equal(
        await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth),
        true,
        `${state} has horizontal overflow`,
    )

    const components = page.locator('#components')
    assert.equal(await components.count(), 1)
    assert.equal(await components.getAttribute('href'), arabic ? 'index.html#ar/button' : 'index.html#button')

    const installation = arabic ? 'index.html#ar/installation' : 'index.html#installation'
    assert.equal(await page.locator('#docs-installation').getAttribute('href'), installation)

    const theme = page.locator('#theme')
    assert.equal(await theme.count(), 1)
    assert.deepEqual(
        await theme.locator('option').evaluateAll((options) => options.map((option) => option.value)),
        ['system', 'light', 'dark'],
    )
    await theme.selectOption('dark')
    await page.waitForFunction(
        () =>
            document.documentElement.classList.contains('dark') ||
            document.documentElement.dataset.theme === 'dark',
    )
    await assertAccessible(page, state + ' dark')
    await theme.selectOption('light')
    await page.waitForFunction(
        () =>
            !document.documentElement.classList.contains('dark') &&
            document.documentElement.dataset.theme !== 'dark',
    )

    const compare = page.locator('#compare')
    assert.equal(await compare.getAttribute('aria-pressed'), 'true')

    const primary = () => page.locator('#new-request').evaluate((el) => getComputedStyle(el).backgroundColor)
    const green = 'rgb(27, 131, 84)'
    assert.equal(await primary(), green)
    await compare.press('Space')
    assert.equal(await compare.getAttribute('aria-pressed'), 'false')
    assert.equal(await page.locator('body > template[data-dga-panel]').count(), 0)
    assert.notEqual(await primary(), green)
    await compare.press('Space')
    assert.equal(await primary(), green)

    const setup = page.locator('#setup')
    assert.match(await page.locator('.panel-version').innerText(), /0\.1\.14/)
    await setup.focus()
    await page.keyboard.press('Enter')
    const guide = page.locator('#guide')
    await guide.waitFor()
    await assertAccessible(page, state + ' guide')
    assert.match(await guide.innerText(), /panelTheme\(\)/)
    assert.match(await guide.innerText(), /0\.1\.14/)
    assert.match(await guide.innerText(), /filament-dga-panel\.css/)
    assert.equal(await guide.locator('#guide-installation').getAttribute('href'), installation)
    assert.equal(await guide.locator('#guide-examples').getAttribute('href'), installation.replace('installation', 'examples'))
    await page.keyboard.press('Escape')
    await guide.waitFor({ state: 'hidden' })

    const rows = page.locator('table tbody tr')
    assert.equal(await rows.count(), 3)
    assert.equal((await rows.first().innerText()).trim().startsWith('2048'), true)

    const search = page.locator('#search')
    await search.fill('2047')
    await page.waitForFunction(() => document.querySelectorAll('table tbody tr:not([hidden])').length === 1)
    assert.match(await rows.first().innerText(), /2047/)
    await search.fill('')
    await page.waitForFunction(() => document.querySelectorAll('table tbody tr:not([hidden])').length === 3)

    const sort = page.locator('#sort-request')
    await sort.focus()
    await page.keyboard.press('Enter')
    await page.waitForFunction(() =>
        document.querySelector('table tbody tr')?.innerText.trim().startsWith('2044'),
    )

    assert(await page.locator('#previous').isDisabled())
    await page.locator('#next').click()
    assert((await rows.first().innerText()).trim().startsWith('2047'))
    assert(await page.locator('#next').isDisabled())
    await page.locator('#previous').click()
    assert((await rows.first().innerText()).trim().startsWith('2044'))
    const setStatus = async (value) => {
        if (width < 1024) await page.locator('#status').selectOption(value)
        else await page.locator('[data-filter="' + value + '"]').click()
    }
    await setStatus('approved')
    assert.equal(await rows.count(), 2)
    await setStatus('all')

    await page.locator('#new-request').click()
    const requestDialog = page.locator('#request-dialog')
    await requestDialog.waitFor()
    assert.equal(await page.locator('#applicant').inputValue(), arabic ? 'فو بار' : 'Foo Bar', state)
    await assertAccessible(page, state + ' form')
    await page.locator('#service').selectOption('permit')
    await page.locator('#save-request').click()
    const saved = page.locator('#saved[role="status"]')
    await saved.waitFor()
    assert.match(await saved.innerText(), /2049/)
    assert.match(await rows.first().innerText(), arabic ? /إصدار تصريح نشاط/ : /Issue an activity permit/)
    assert((await rows.first().innerText()).trim().startsWith('2049'))
    await requestDialog.waitFor({ state: 'hidden' })

    await assertAccessible(page, state)
}

try {
    for (const locale of ['en', 'ar']) {
        for (const width of [1360, 320]) {
            const context = await browser.newContext({
                locale,
                reducedMotion: 'reduce',
                viewport: { width, height: 960 },
            })
            const page = await context.newPage()
            page.setDefaultTimeout(8000)
            const consoleErrors = []
            page.on('pageerror', (error) => consoleErrors.push(error.message))
            page.on('console', (message) => {
                if (message.type() === 'error') consoleErrors.push(message.text())
            })
            const requests = []
            page.on('request', (request) => {
                if (/^https?:/.test(request.url())) requests.push(request.url())
            })
            const response = await page.goto(localeUrl(locale), { waitUntil: 'networkidle' })
            if (isRemote) assert.equal(response?.status(), 200, `${localeUrl(locale)} did not load`)
            await page.locator('#panel-theme').waitFor()
            await assertPanelState(page, locale, width)
            const nextLocale = locale === 'ar' ? 'en' : 'ar'
            await page.locator('#language').focus()
            await page.keyboard.press('Enter')
            await page.waitForFunction(
                (lang) => location.hash === (lang === 'ar' ? '#ar' : '') && document.documentElement.lang === lang,
                nextLocale,
            )
            assert.equal(await page.locator('html').getAttribute('lang'), nextLocale)
            assert.equal(await page.locator('html').getAttribute('dir'), nextLocale === 'ar' ? 'rtl' : 'ltr')
            assert.match(await page.locator('table tbody tr').first().innerText(), /2049/)
            assert.deepEqual(consoleErrors, [])
            assert.deepEqual(requests, isRemote ? [demoUrl] : [])
            await context.close()
        }
    }

    assert.deepEqual(failures, [])
    console.log(`Panel theme demo passed in ${engine} for English and Arabic at desktop and mobile widths`)
} finally {
    await browser.close()
}
