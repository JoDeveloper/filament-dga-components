import { launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'
import assert from 'node:assert/strict'
const browser = await launchBrowser()
const errors = []
try {
    const ctx = await browser.newContext()
    const page = await ctx.newPage()
    page.setDefaultTimeout(4000)
    page.on('pageerror', (e) => errors.push(e.message))
    const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
    page.on('requestfailed', (request) => {
        if (request.resourceType() === 'script') errors.push([request.url(), request.failure()?.errorText])
    })
    for (const path of ['/dga/gallery', '/screen-reader?batch=1', '/specimens']) {
        const response = await page.goto(base + path)
        assert.equal(response.status(), 200, path)
        const root = page.locator(path === '/dga/gallery' ? '.library' : 'html')
        assert.equal(await root.getAttribute('lang'), 'en', path)
        assert.equal(await root.getAttribute('dir'), 'ltr', path)
    }
    // Wait for Alpine to bind the trigger and the local fonts to settle before clicking.
    await page.evaluate(() => document.fonts.ready)
    const modal = page.locator('#modal [aria-haspopup="dialog"]')
    await page.locator('#modal [aria-expanded="false"]').waitFor()
    await modal.click()
    await page.locator('dialog[open]').waitFor()
    await page.keyboard.press('Escape')
    await page.locator('dialog').waitFor({ state: 'hidden' })
    assert.ok(await modal.evaluate((el) => document.activeElement === el))
    await page.locator('#accordion button').press('Enter')
    await page.locator('#accordion [data-slot=accordion-content]').waitFor()
    await page.locator('[data-slot=select-trigger]').click()
    await page.locator('[data-slot=select-item]').first().waitFor()
    // Simulate a Livewire refresh while the listbox is open.
    const select = page.locator('#select select')
    const trigger = page.locator('#select [role=combobox]')
    const activeValue = () =>
        trigger.evaluate((el) => document.getElementById(el.getAttribute('aria-activedescendant'))?.textContent.trim())
    const highlighted = await activeValue()
    assert.ok(highlighted)
    await select.evaluate((el) => el.prepend(new Option('Another request', '2')))
    await page.getByRole('option', { name: 'Another request' }).waitFor()
    assert.equal(await activeValue(), highlighted)
    await select.evaluate((el) => {
        el.querySelector('option[value="1"]').remove()
    })
    await page.getByRole('option', { name: highlighted }).waitFor({ state: 'detached' })
    assert.equal(await activeValue(), 'Another request')
    await select.evaluate((el) => {
        const group = document.createElement('optgroup')
        group.disabled = true
        group.append(el.options[0])
        el.append(group)
    })
    await page.locator('#select [role=option][aria-disabled=true]').waitFor()
    assert.equal(await trigger.getAttribute('aria-activedescendant'), null)
    await page.keyboard.press('Escape')
    const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    console.log(violations.map((v) => [v.id, v.nodes.map((n) => n.target)]))
    assert.deepEqual(
        violations.map((v) => v.id),
        [],
    )
    await page.goto(base + '/dga/gallery?lang=ar&item=table')
    const table = page.locator('[data-preview=blade] table')
    const sort = table.locator('th[aria-sort] button').first()
    await sort.waitFor()
    // Standalone pages may omit lang or use Laravel's underscore locale format.
    for (const lang of ['', 'ar_SA', 'en-US', 'invalid-locale!']) {
        await table.evaluate((el, lang) => {
            document.querySelectorAll('[lang]').forEach((node) => node.removeAttribute('lang'))
            if (lang) el.lang = lang
        }, lang)
        await sort.click()
        const direction = await table.locator('th[aria-sort]').first().getAttribute('aria-sort')
        const ids = await table.locator('tbody tr td:first-child').allTextContents()
        assert.deepEqual(ids.map(Number), direction === 'ascending' ? [1024, 2048] : [2048, 1024])
    }
    await page.goto(base + '/dga/gallery?lang=en&item=pagination')
    const pagination = page.locator('[data-preview=blade] [data-slot=pagination]')
    await pagination.evaluate((el) => {
        el.addEventListener('dga-page', (event) => {
            event.preventDefault()
            el.dataset.requested = event.detail.page
        })
    })
    await pagination.locator('summary').click()
    await pagination.locator('.ddga-pagination__menu-item').first().press('Enter')
    assert.equal(await pagination.getAttribute('data-requested'), '5')

    // Both controls share an Alpine model. Numeric 1 must stay distinct from "01".
    await page.goto(base + '/controls')
    const form = page.locator('#multi-choices')
    const checkSelection = async (label, values) => {
        await page.waitForFunction((expected) =>
            [...document.querySelectorAll('#multi-choices button[role=combobox]')].every(
                (trigger) => trigger.textContent.trim() === expected,
            ), label)
        const submitted = await form.evaluate((el) => [...new FormData(el).values()])
        assert.deepEqual(submitted, [...values, ...values])
    }
    await checkSelection('North, East', ['0', '01'])
    await form.getByText('Choose West').click()
    await checkSelection('West', ['1'])
    for (const kind of ['select', 'dropdown']) {
        await form.locator('[data-slot=' + kind + '-trigger]').press('ArrowDown')
        const search = form.locator('input[type=search]:visible')
        await search.fill('  eaST  ')
        const east = form.getByRole('option', { name: 'East', exact: true })
        await east.waitFor()
        await search.press('Enter')
        assert.equal(await east.getAttribute('aria-selected'), 'true')
        await checkSelection('East, West', ['01', '1'])
        await search.press('Enter')
        await checkSelection('West', ['1'])
        await search.press('Escape')
    }
    await form.getByText('Reset regions').click()
    await checkSelection('North, East', ['0', '01'])
    assert.deepEqual(errors, [])
} finally {
    console.log(errors)
    await browser.close()
}
