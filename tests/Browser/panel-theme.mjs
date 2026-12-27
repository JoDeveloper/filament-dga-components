import assert from 'node:assert/strict'
import { AxeBuilder } from '@axe-core/playwright'
import { inspectText } from './contrast.mjs'
import { engine, launchBrowser } from './engine.mjs'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await launchBrowser()
const errors = []
const marker = 'body.fi-body > template[data-dga-panel]'
const assets = async (page) =>
    page.locator('link[rel=stylesheet], script[src]').evaluateAll((nodes) =>
        nodes
            .map((node) => new URL(node.href || node.src).pathname.split('/').pop())
            .filter((file) => file.startsWith('filament-dga'))
            .sort(),
    )

async function checkAccessibility(page, state) {
    const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    for (const issue of violations) {
        for (const node of issue.nodes) errors.push([state, issue.id, node.target, node.failureSummary])
    }
}

async function checkControls(page, lang, width) {
    const ar = lang === 'ar'
    const heading = page.getByRole('heading', {
        name: ar ? 'طلبات الخدمات' : 'Service requests',
        exact: true,
    })
    await heading.waitFor()
    const field = page.locator('[id="form.applicant"]')
    assert.equal(await field.inputValue(), ar ? 'فو بار' : 'Foo Bar')
    await field.focus()
    const focus = await field.evaluate((input) => {
        const wrapper = input.closest('.fi-input-wrp')
        return (
            getComputedStyle(wrapper).boxShadow.includes(' 2px inset') ||
            parseFloat(getComputedStyle(input).outlineWidth) >= 2
        )
    })
    assert(focus, 'The focused field must have a visible indicator')
    await field.fill(ar ? 'فو' : 'Foo')
    const toggle = page.getByRole('switch')
    await page.getByRole('switch', { checked: true }).waitFor()
    await toggle.press('Space')
    await page.getByRole('switch', { checked: false }).waitFor()

    const help = page.getByRole('button', { name: ar ? 'تعليمات' : 'Help', exact: true })
    await help.press('Enter')
    const modal = page.locator('.fi-modal-window:visible')
    await modal.waitFor()
    assert.match(await modal.innerText(), ar ? /عن هذه المعاينة/ : /About this preview/)
    await page.locator('.fi-modal-window:focus-within').waitFor()
    await page.keyboard.press('Tab')
    assert(await modal.evaluate((el) => el.contains(document.activeElement)))
    await checkAccessibility(page, lang + ' dialog')
    await page.keyboard.press('Escape')
    // Wait for Livewire to unmount the action before submitting the form.
    await page
        .locator('.fi-modal-window')
        .filter({ hasText: ar ? 'عن هذه المعاينة' : 'About this preview' })
        .waitFor({ state: 'detached' })
    assert.equal(await field.inputValue(), ar ? 'فو' : 'Foo')
    assert.equal(await toggle.getAttribute('aria-checked'), 'false')

    await page.getByRole('button', { name: ar ? 'حفظ الطلب' : 'Save request' }).press('Enter')
    const rows = page.locator('.fi-ta-row')
    await rows.first().getByText('2049', { exact: true }).waitFor()
    await page.locator('.fi-no-notification').filter({ hasText: '2049' }).waitFor()
    assert.equal(await rows.count(), 3)
    await page.locator('.fi-ta-header-cell-sort-btn').press('Enter')
    await rows.first().getByText('2044', { exact: true }).waitFor()
    const next =
        width < 640 ? page.locator('.fi-pagination-next-btn') : page.locator('.fi-pagination-item-btn').last()
    await next.press('Enter')
    await rows.first().getByText('2047', { exact: true }).waitFor()
    await page.locator('input[type=search]').fill('2045')
    await rows.first().getByText('2045', { exact: true }).waitFor()
    assert.equal(await rows.count(), 1)
    assert.match(await rows.first().innerText(), ar ? /تجديد شهادة المنشأة/ : /Renew an establishment certificate/)
    await heading.waitFor()
}

async function checkPanel(lang, colorScheme, width) {
    const context = await browser.newContext({
        colorScheme,
        reducedMotion: 'reduce',
        viewport: { width, height: 900 },
    })
    const page = await context.newPage()
    const state = [lang, colorScheme, width].join(' ')
    page.setDefaultTimeout(8500)
    page.on('pageerror', (error) => errors.push([state, error.message]))
    page.on('response', (response) => {
        if (response.status() >= 400) errors.push([state, response.url(), response.status()])
    })
    assert((await page.goto(base + '/theme/showcase?lang=' + lang)).ok())
    await page.waitForFunction(() => !!window.Livewire)
    await page.evaluate(() => document.fonts.ready)
    assert.deepEqual(await assets(page), ['filament-dga-panel.css', 'filament-dga-panel.js'])
    assert.equal(await page.locator(marker).count(), 1)
    assert.equal(await page.locator('html').getAttribute('dir'), lang === 'ar' ? 'rtl' : 'ltr')
    assert.equal(await page.locator('html').getAttribute('lang'), lang)
    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth), width)
    assert.equal(
        await page.evaluate(() => getComputedStyle(document.body).backgroundColor),
        colorScheme === 'dark' ? 'rgb(13, 18, 28)' : 'rgb(255, 255, 255)',
    )
    assert.equal(
        await page.evaluate(() => getComputedStyle(document.body).getPropertyValue('--primary-600').trim()),
        '#1b8354',
    )
    assert.equal(await page.locator('.fi-wi-stats-overview-stat').count(), 3)
    await checkAccessibility(page, state)

    // Use Filament's own menu to verify that the theme follows live changes.
    const switcher = page.locator('.fi-topbar .fi-dropdown-trigger button')
    for (const mode of [colorScheme === 'dark' ? 'light' : 'dark', 'system']) {
        await switcher.press('Enter')
        const choices = page.getByRole('menuitemradio')
        await choices.nth(['light', 'dark', 'system'].indexOf(mode)).press('Enter')
        const dark = (mode === 'system' ? colorScheme : mode) === 'dark'
        await page.waitForFunction(
            (expected) => getComputedStyle(document.body).backgroundColor === expected,
            dark ? 'rgb(13, 18, 28)' : 'rgb(255, 255, 255)',
        )
    }

    for (const selector of [
        '.fi-btn.fi-color-primary',
        '.fi-sidebar-item-label',
        '.fi-wi-stats-overview-stat-description',
        '.fi-badge',
        'input[type=search]',
    ]) {
        for (const node of await page.locator(selector).all()) {
            if (!(await node.isVisible())) continue
            const { ratio } = await node.evaluate(
                inspectText,
                selector === 'input[type=search]' ? '::placeholder' : null,
            )
            assert(ratio >= 4.5, state + ' ' + selector + ' contrast ' + ratio)
        }
    }

    if (width < 640) {
        await page.locator('.fi-topbar-open-sidebar-btn').press('Enter')
        await page.locator('.fi-sidebar.fi-sidebar-open:focus-within').waitFor()
        await page.keyboard.press('Escape')
        // Filament restores focus on the next animation frame, after hiding the drawer.
        await page.locator('.fi-topbar-open-sidebar-btn[aria-expanded="false"]:focus').waitFor()
    }
    try {
        await checkControls(page, lang, width)
    } catch (error) {
        console.error(state, errors)
        throw error
    }
    // Livewire navigation may keep old stylesheet links in the document head.
    await page.locator(marker).evaluate((el) => el.remove())
    assert.equal(
        await page.evaluate(() => getComputedStyle(document.body).getPropertyValue('--dga-panel-surface')),
        '',
    )
    await context.close()
    console.log('Passed native panel', state)
}

try {
    for (const lang of ['en', 'ar']) {
        for (const colorScheme of ['light', 'dark']) {
            for (const width of [1360, 320]) await checkPanel(lang, colorScheme, width)
        }
    }
    const page = await browser.newPage()
    for (const panel of ['native', 'dga']) {
        assert((await page.goto(base + '/' + panel + '/benchmark')).ok())
        assert.equal(await page.locator(marker).count(), 0)
        assert.deepEqual(await assets(page), panel === 'native' ? [] : ['filament-dga.css', 'filament-dga.js'])
    }
    assert.deepEqual(errors, [])
    console.log(engine + ' native panel theme, accessibility and panel isolation passed')
} finally {
    await browser.close()
}
