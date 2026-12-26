import assert from 'node:assert/strict'
import { engine, launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'

const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const errors = []
let posts = 0
try {
    const context = await browser.newContext({
        reducedMotion: 'reduce',
        viewport: { width: 960, height: 900 },
        hasTouch: true,
    })
    const page = await context.newPage()
    page.setDefaultTimeout(5000)
    page.on('pageerror', (e) => errors.push(e.message))
    page.on('response', (r) => {
        if (!r.ok() && r.status() >= 400) errors.push(r.status() + ' ' + r.url())
    })
    page.on('request', (r) => {
        if (r.method() === 'POST') posts++
    })
    await page.addInitScript(() => {
        window.selected = []
        window.changed = []
        window.committed = []
        document.addEventListener('dga-select', (e) => window.selected.push(e.detail.value))
        document.addEventListener('dga-change', (e) => window.changed.push(e.detail.value))
        document.addEventListener('dga-commit', (e) => window.committed.push(e.detail.value))
    })
    assert((await page.goto(base + '/controls')).ok())
    const local = page.locator('#local')
    const palette = local.locator('[data-slot=command]').first()
    const search = palette.getByRole('combobox')
    const options = async (root) =>
        root
            .getByRole('option')
            .allTextContents()
            .then((rows) => rows.map((s) => s.trim()))
    const active = async (input) =>
        input.evaluate(
            (el) => document.getElementById(el.getAttribute('aria-activedescendant'))?.dataset.value,
        )
    const native = page.locator('#native-controls')
    const query = native.getByRole('combobox')
    await page.waitForFunction(() =>
        document.querySelector('#local input').getAttribute('aria-activedescendant'),
    )
    assert.equal(await active(search), 'renew')
    await local.getByRole('button', { name: 'Highlight my license' }).click()
    assert.equal(await active(search), 'license-list')
    await search.press('Home')
    await search.press('ArrowUp')
    assert.equal(await active(search), 'new')
    assert.equal(await page.locator('#command-value').textContent(), 'new')
    await search.fill('license')
    assert.deepEqual(await options(palette), ['Old license', 'My license', 'Renew', 'New'])
    assert.equal(await active(search), 'license-list')
    await search.press('ArrowDown')
    await search.press('Enter')
    assert.deepEqual(await page.evaluate(() => window.selected), ['renew'])
    await search.fill('تجديد')
    assert.deepEqual(await options(palette), ['Renew'])
    const renew = palette.locator('[role=option][data-value="renew"] .ddga-command__item-label')
    await search.evaluate((input) => {
        const option = input.closest('[x-data]').querySelector('[role=option][data-value="renew"]')
        option.querySelector('.ddga-command__item-label').textContent = 'Permit renewal'
        option.dataset.keywords = '["permit"]'
        input.value = 'permit'
        input.dispatchEvent(new Event('input', { bubbles: true }))
    })
    assert.deepEqual(await options(palette), ['Permit renewal'])
    await renew.evaluate((el) => {
        el.textContent = 'Renew'
        el.closest('[role=option]').dataset.keywords = '["license","تجديد"]'
    })
    await search.fill('تجديد')
    assert.deepEqual(await options(palette), ['Renew'])
    await search.fill('none')
    await palette.getByRole('status').waitFor()
    assert.equal(await active(search), undefined)
    await search.fill('')
    assert.deepEqual(await options(palette), ['New', 'Renew', 'Old license', 'My license'])
    await local.getByRole('combobox', { name: 'All commands' }).fill('unknown')
    assert.equal(await local.getByRole('option').count(), 8)
    await page.keyboard.press('Control+m')
    const dialog = local.getByRole('dialog')
    await dialog.waitFor()
    assert.equal((await dialog.getAttribute('aria-describedby')) !== null, true)
    await page.keyboard.press('Control+m')
    await dialog.waitFor({ state: 'hidden' })
    await page.keyboard.press('Control+m')
    await dialog.getByRole('combobox').fill('license')
    await dialog.getByRole('combobox').press('Enter')
    await dialog.waitFor({ state: 'hidden' })
    assert.deepEqual(await page.evaluate(() => window.selected), ['renew', 'license-list'])
    console.log(
        engine,
        'local ranking, reset, disabled commands, Arabic keywords, dialog and keyboard passed',
    )

    const form = page.locator('#local-sliders')
    const inputs = (name) => form.locator('input[name="' + name + '"],input[name="' + name + '[]"]')
    const values = (name) => inputs(name).evaluateAll((els) => els.map((el) => el.valueAsNumber))
    const rail = (name) => inputs(name).first().locator('..')
    for (const alignment of ['edge', 'center', 'edge-proportional']) {
        const element = rail(alignment)
        await element.scrollIntoViewIfNeeded()
        const rect = await element.boundingBox()
        const handle = await inputs(alignment).boundingBox()
        const fill = await element.locator('[data-slot=slider-range]').boundingBox()
        assert(handle.height >= 24)
        const inset = rect.height / 2
        assert(Math.abs(handle.width - rect.width - (alignment === 'center' ? rect.height : 0)) < 1)
        const expected = alignment === 'edge' ? inset + (rect.width - 2 * inset) * 0.2 : rect.width * 0.2
        assert(Math.abs(fill.width - expected) < 1, alignment + ' fill ' + fill.width + ' vs ' + expected)
        await page.mouse.click(rect.x + rect.width * 0.08, rect.y + rect.height / 2)
        assert.deepEqual(await values(alignment), [alignment === 'edge' ? 7 : 8], alignment)
    }
    const cross = inputs('cross')
    await cross.first().press('End')
    assert.deepEqual(await values('cross'), [70, 100])
    assert(await cross.last().evaluate((el) => el === document.activeElement))
    assert.equal(await cross.last().getAttribute('aria-valuetext'), '100%')
    await cross.last().press('Home')
    assert.deepEqual(await values('cross'), [0, 70])
    await rail('cross').scrollIntoViewIfNeeded()
    const box = await rail('cross').boundingBox()
    const count = await page.evaluate(() => window.committed.length)
    await page.mouse.move(box.x + 8, box.y + 8)
    await page.mouse.down()
    await page.mouse.move(box.x + box.width * 0.9, box.y + 8, { steps: 12 })
    await page.mouse.up()
    assert.deepEqual(await values('cross'), [70, 90])
    assert.equal(await page.evaluate(() => window.committed.length), count + 1)
    assert.deepEqual(await page.evaluate(() => window.committed.at(-1)), [70, 90])
    assert.deepEqual(await form.evaluate((el) => new FormData(el).getAll('cross[]')), ['70', '90'])
    const ordered = inputs('ordered')
    await ordered.nth(1).press('End')
    assert.deepEqual(await values('ordered'), [20, 62, 70])
    assert.equal(await ordered.nth(1).getAttribute('aria-valuemax'), '62')
    await ordered.nth(1).press('Home')
    assert.deepEqual(await values('ordered'), [20, 28, 70])
    await ordered.first().press('PageUp')
    assert.deepEqual(await values('ordered'), [20, 28, 70])
    for (const [name, key, expected] of [
        ['rtl', 'ArrowRight', 39],
        ['inverted', 'ArrowRight', 41],
        ['vertical', 'ArrowUp', 41],
        ['locked', 'End', 50],
    ]) {
        await inputs(name).press(key)
        assert.deepEqual(await values(name), [expected], name)
    }
    const vertical = rail('vertical')
    await vertical.scrollIntoViewIfNeeded()
    const rect = await vertical.boundingBox()
    await page.touchscreen.tap(rect.x + rect.width / 2, rect.y + rect.height * 0.25)
    assert.deepEqual(await values('vertical'), [75])
    assert(await inputs('disabled').isDisabled())
    assert.equal(await form.evaluate((el) => new FormData(el).has('disabled')), false)
    await form.getByRole('button').click()
    assert.deepEqual(await values('ordered'), [20, 40, 70])
    assert.deepEqual(await values('cross'), [20, 70])
    assert.equal(posts, 0)
    console.log(
        engine,
        'thumb alignment, keyboard, RTL, vertical touch, drag, cross, clamp, form values and reset passed without network posts',
    )

    await query.fill('r')
    await query.fill('request')
    await native.locator('[aria-busy=true][role=listbox]').waitFor()
    await query.press('Enter')
    await native.locator('[aria-busy=false][role=listbox]').waitFor()
    assert.equal(posts, 1)
    assert.deepEqual(await options(native), ['New request', 'Book an appointment', 'Renew license'])
    assert.deepEqual(await page.evaluate(() => window.selected), ['renew', 'license-list'])
    await query.press('Enter')
    assert.equal(await page.evaluate(() => window.selected.at(-1)), 'request')
    const low = native.getByRole('slider', { name: 'From' })
    await low.press('End')
    await page.waitForFunction(
        () => JSON.parse(document.querySelector('#current').textContent).limits[0] === 8,
    )
    assert.equal(await low.inputValue(), '8')
    assert.equal(await low.getAttribute('aria-valuetext'), '8 kg')
    const endpoint = native.getByRole('slider', { name: 'Endpoint' })
    await endpoint.press('End')
    assert.equal(await endpoint.inputValue(), '8')
    await endpoint.press('ArrowLeft')
    assert.equal(await endpoint.inputValue(), '6')
    await endpoint.press('ArrowRight')
    assert.equal(await endpoint.inputValue(), '8')
    await native.getByRole('slider', { name: 'Offset' }).press('ArrowRight')
    await native.getByRole('button', { name: 'Save range' }).click()
    await page.waitForFunction(() => JSON.parse(document.querySelector('#submitted').textContent).limits)
    assert.deepEqual(JSON.parse(await page.locator('#submitted').textContent()), {
        limits: [8, 8.5],
        endpoint: 8,
        offset: 2,
    })
    assert.equal(await query.inputValue(), 'request')
    assert.deepEqual(await options(native), ['New request', 'Book an appointment', 'Renew license'])
    assert.equal(posts, 3)
    await native.getByRole('button', { name: 'Limit services' }).click()
    await native
        .getByRole('status')
        .filter({ hasText: /No results|لا توجد نتائج/ })
        .first()
        .waitFor()
    assert.deepEqual(await options(native), [])
    assert.equal(await low.inputValue(), '3')
    assert.equal(await low.locator('..').getAttribute('data-alignment'), 'center')
    await query.fill('track')
    await native.getByRole('option', { name: 'Review request' }).waitFor()
    await query.fill('missing')
    const pending = page.waitForRequest((r) => r.method() === 'POST')
    await pending
    await query.fill('')
    await page.waitForLoadState('networkidle')
    assert.deepEqual(await options(native), ['Review request'])
    console.log(
        engine,
        'debounced server scoring, stale result handling, schema changes, validation and Livewire submission passed',
    )
    const result = await new AxeBuilder({ page })
        .include('main')
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    assert.deepEqual(
        result.violations.map((v) => [v.id, v.nodes.map((n) => n.target), v.nodes[0].failureSummary]),
        [],
    )
    assert.deepEqual(errors, [])
    console.log(engine, 'command and slider accessibility checks passed')
} finally {
    if (errors.length) console.error(errors)
    await browser.close()
}
