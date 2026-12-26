import assert from 'node:assert/strict'
import { launchBrowser, engine } from './engine.mjs'
const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const errors = []
try {
    const page = await browser.newPage({ reducedMotion: 'reduce' })
    page.setDefaultTimeout(5000)
    page.setDefaultNavigationTimeout(30000)
    page.on('pageerror', (e) => errors.push(e.message))
    assert((await page.goto(base + '/controls')).ok())
    const section = page.locator('#events')
    const button = section.getByRole('button', { name: 'Filters' })
    const panel = section.getByRole('dialog', { name: 'Status' })
    await button.evaluate((el) => el.scrollIntoView({ block: 'center' }))
    await button.press('Enter')
    await panel.waitFor()
    await panel.locator(':focus').waitFor()
    assert.equal(await button.getAttribute('aria-expanded'), 'true')
    assert.equal(await button.getAttribute('aria-controls'), await panel.getAttribute('id'))
    const trigger = await button.boundingBox()
    const box = await panel.boundingBox()
    assert(
        Math.abs(box.y - trigger.y - trigger.height - 8) < 1 ||
            Math.abs(trigger.y - box.y - box.height - 8) < 1,
        'Filter panel must follow trigger',
    )
    await panel.getByRole('checkbox').first().press('Space')
    await panel.getByRole('button', { name: 'Apply' }).press('Enter')
    await panel.waitFor({ state: 'hidden' })
    await section.locator('[aria-expanded=false]:focus').waitFor()
    assert(await button.evaluate((el) => el === document.activeElement))
    await button.press('Enter')
    await panel.locator(':focus').waitFor()
    assert(await panel.getByRole('checkbox').first().isChecked())
    await page.keyboard.press('Escape')
    await panel.waitFor({ state: 'hidden' })
    await section.locator('[aria-expanded=false]:focus').waitFor()
    for (const kind of ['select', 'dropdown']) {
        const field = section.locator('[data-slot=' + kind + '-trigger]')
        await field.press('ArrowDown')
        await section.getByRole('listbox').waitFor()
        assert.equal(await field.getAttribute('aria-expanded'), 'true')
        await page.keyboard.press('ArrowDown')
        await page.keyboard.press('Enter')
        await section.getByRole('listbox').waitFor({ state: 'hidden' })
        assert.equal(await field.getAttribute('aria-expanded'), 'false')
        assert.equal((await field.textContent()).trim(), kind === 'select' ? 'South' : 'Jeddah')
        assert(await field.evaluate((el) => el === document.activeElement))
    }
    assert.deepEqual(JSON.parse(await page.locator('#event-log').textContent()), [
        true,
        false,
        true,
        false,
        true,
        false,
        true,
        false,
    ])
    const menu = section.getByRole('menubar')
    await menu.getByRole('menuitem', { name: 'Records' }).press('ArrowDown')
    await menu.getByRole('menuitem', { name: 'Applications' }).waitFor()
    await page.waitForFunction(() => document.querySelector('#menu-value').textContent === 'records')
    await page.keyboard.press('ArrowRight')
    await menu.getByRole('menuitem', { name: 'Export' }).waitFor()
    await page.waitForFunction(() => document.querySelector('#menu-value').textContent === 'reports')
    await page.keyboard.press('Escape')
    await menu.getByRole('menu').waitFor({ state: 'hidden' })
    await page.waitForFunction(() => document.querySelector('#menu-value').textContent === '')
    const listeners = page.locator('#listeners')
    const events = []
    for (const [key, label] of Object.entries({
        modal: 'record',
        drawer: 'drawer',
        popover: 'details',
        'slideout-menu': 'navigation',
        'dropdown-menu': 'actions',
    })) {
        const opener = listeners.getByRole('button', { name: 'Open ' + label, exact: true })
        await opener.press('Enter')
        const top = listeners.locator('[data-dga-modal]:is([open],:popover-open)')
        await top.waitFor()
        await top.locator(':focus').waitFor()
        await page.keyboard.press('Escape')
        await top.waitFor({ state: 'hidden' })
        events.push([key, true], [key, false])
        await page.waitForFunction(
            (count) => JSON.parse(document.querySelector('#dialog-log').textContent).length >= count,
            events.length,
        )
        assert.deepEqual(JSON.parse(await page.locator('#dialog-log').textContent()), events)
    }
    const fields = page.locator('#bound-fields')
    await fields.locator('[data-slot=number-input-increment]').click()
    await fields.locator('[data-slot=number-input]').fill('')
    await fields.locator('[data-slot=input-otp-input]').fill('1234')
    await fields.locator('[data-slot=input-otp-input]').fill('12A')
    await fields.locator('[type=search]').fill('services')
    await fields.locator('[type=search]').press('Enter')
    await fields.locator('[type=search]').press('Escape')
    await fields.getByRole('slider').press('ArrowUp')
    await fields
        .locator('input[type=file]')
        .setInputFiles({ name: 'form.txt', mimeType: 'text/plain', buffer: Buffer.from('service') })
    assert.deepEqual(JSON.parse(await fields.locator('#field-log').textContent()), [
        ['number', 2],
        ['number', null],
        ['code', '1234'],
        ['complete', '1234'],
        ['search', 'services'],
        ['clear'],
        ['quality', 3],
        ['upload'],
    ])
    assert.deepEqual(errors, [])
    console.log(engine, 'filter placement, focus, open events, selection and menubar binding passed')
} finally {
    await browser.close()
}
