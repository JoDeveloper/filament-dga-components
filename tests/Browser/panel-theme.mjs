import assert from 'node:assert/strict'
import { AxeBuilder } from '@axe-core/playwright'
import { inspectText } from './contrast.mjs'
import { engine, launchBrowser } from './engine.mjs'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await launchBrowser()
const errors = []
const marker = 'body.fi-body > template[data-dga-panel]'
const panelAssets = ['filament-dga-panel.css', 'filament-dga-panel.js']
const fullAssets = [...panelAssets, 'filament-dga.css', 'filament-dga.js']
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

async function checkControls(page, lang) {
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
    const next = page.locator('.fi-pagination-next-btn:visible, .fi-pagination-item-btn:visible').last()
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
    assert.deepEqual(await assets(page), panelAssets)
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
        await checkControls(page, lang)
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

// Compare actual Filament controls. Loading both stylesheets must not reapply
// the lighter theme() overrides to the top bar, table, fields or buttons.
async function nativeStyles(page, panel, lang) {
    assert((await page.goto(base + '/' + panel + '/showcase?lang=' + lang)).ok())
    await page.waitForFunction(() => !!window.Livewire)
    await page.evaluate(() => document.fonts.ready)
    assert.deepEqual(await assets(page), panel === 'full' ? fullAssets : panelAssets)
    assert.equal(await page.locator(marker).count(), 1)
    await page.locator('[id="form.applicant"]').focus()
    return page.evaluate(() => {
        const style = (selector) => getComputedStyle(document.querySelector(selector))
        return {
            body: getComputedStyle(document.body).backgroundColor,
            topbar: style('.fi-topbar').borderBlockEndWidth,
            tableHeader: style('.fi-ta-header-cell').backgroundColor,
            button: style('.fi-btn.fi-color-primary').backgroundColor,
            field: style('.fi-input-wrp:focus-within').boxShadow,
            height: style('[id="form.applicant"]').minBlockSize,
        }
    })
}

async function checkFullComponents(page, lang, nativeHeight) {
    const ar = lang === 'ar'
    assert((await page.goto(base + '/full/components?lang=' + lang)).ok())
    assert.equal(await page.locator('html').getAttribute('lang'), lang)
    assert.equal(await page.locator('html').getAttribute('dir'), ar ? 'rtl' : 'ltr')
    await page.evaluate(() => document.fonts.ready)

    const native = page.locator('[id="form.native"]')
    const dga = page.locator('[id="form.dga"]')
    const name = ar ? 'فو بار' : 'Foo Bar'
    assert.equal(await native.inputValue(), name)
    assert.equal(await dga.inputValue(), name)
    assert.equal(await native.evaluate((el) => getComputedStyle(el).minBlockSize), nativeHeight)
    assert.equal(await dga.evaluate((el) => getComputedStyle(el).minBlockSize), '32px')
    const dropZone = page.locator('.fi-fo-file-upload [data-dga-upload]')
    await dropZone.waitFor()
    assert(await dropZone.evaluate((el) => el.offsetHeight <= el.closest('.filepond--root').offsetHeight))

    // A stock, non-searchable Select must still expose the whole list.
    const office = page.locator('[id="form.office"]')
    assert(await office.evaluate((el) => el.matches('.fi-select-input-btn')))
    await office.press('Enter')
    const options = page.locator('.fi-select-input-option:visible')
    await options.first().waitFor()
    assert.equal(await options.count(), 60)
    assert.equal(await options.nth(1).getAttribute('aria-disabled'), 'true')
    await page.getByRole('option', { name: ar ? 'مكتب 57' : 'Office 57', exact: true }).click()
    await options.first().waitFor({ state: 'hidden' })
    await office.press('Enter')
    const selected = page.locator('.fi-select-input-option[aria-selected="true"]:visible')
    await selected.waitFor()
    assert.equal(await selected.getAttribute('data-value'), '57')
    assert.equal(await selected.evaluate((el) => getComputedStyle(el, '::after').borderRightWidth), '2px')
    await page.keyboard.press('Escape')

    // The unmodified Filament picker calls should use the DGA dual-calendar UI
    // while keeping the normal Filament field values in Livewire state.
    const nativeDate = page.locator('[data-dga-picker="date"] input[type="text"]')
    const nativeDateTime = page.locator('[data-dga-picker="datetime"] input[type="text"]')
    const nativeTime = page.locator('[data-dga-picker="time"] input[type="text"]')
    const localizedDate = ar ? '20/12/2026' : '12/20/2026'
    assert.equal(await nativeDate.inputValue(), localizedDate)
    assert.equal((await nativeDateTime.inputValue()).slice(0, 10), localizedDate)
    assert.equal(await nativeTime.inputValue(), '09:30:00')

    await nativeDate.click()
    const datePicker = page.locator('[data-slot="date-picker-popover"]:visible')
    await datePicker.waitFor()
    await datePicker.locator('[data-slot="calendar-toggle"] button').last().click()
    await datePicker.locator('[data-slot="date-picker-day-cell"]:not([disabled])').first().click()
    await page.waitForFunction((initial) => document.querySelector('[data-dga-picker="date"] input[type="text"]')?.value !== initial, localizedDate)

    await nativeDateTime.click()
    const dateTimePicker = page.locator('[data-slot="date-picker-popover"]:visible')
    await dateTimePicker.waitFor()
    await dateTimePicker.locator('[data-slot="calendar-toggle"] button').last().click()
    await dateTimePicker.locator('[data-slot="date-picker-day-cell"]:not([disabled])').first().click()
    for (const [part, value] of [['hour', '14'], ['minute', '35'], ['second', '42']]) {
        const field = dateTimePicker.locator(`[data-dga-time-part="${part}"]`)
        await field.fill(value)
        await field.press('Tab')
    }

    await page.keyboard.press('Escape')
    await dateTimePicker.waitFor({ state: 'hidden' })
    await nativeTime.click()
    const timePicker = page.locator('[data-slot="date-picker-popover"]:visible')
    await timePicker.waitFor()
    for (const [part, value] of [['hour', '16'], ['minute', '25'], ['second', '37']]) {
        const field = timePicker.locator(`[data-dga-time-part="${part}"]`)
        await field.fill(value)
        await field.press('Tab')
    }
    await page.keyboard.press('Escape')
    await timePicker.waitFor({ state: 'hidden' })

    const selectedDate = await nativeDate.inputValue()
    const selectedDateTime = await nativeDateTime.inputValue()
    const selectedTime = await nativeTime.inputValue()
    assert.notEqual(selectedDate, localizedDate)
    assert.match(selectedDateTime, /14:35:42$/)
    assert.equal(selectedTime, '16:25:37')
    const componentId = await nativeDate.evaluate((el) => el.closest('[wire\\:id]')?.getAttribute('wire:id'))
    assert(componentId, 'full components page has a Livewire component root')
    await page.evaluate(async (id) => window.Livewire.find(id).$refresh(), componentId)
    assert.equal(await nativeDate.inputValue(), selectedDate)
    assert.equal(await nativeDateTime.inputValue(), selectedDateTime)
    assert.equal(await nativeTime.inputValue(), selectedTime)
    const state = await page.evaluate((id) => window.Livewire.find(id).data, componentId)
    assert.equal(String(state.office), '57')
    assert.match(state.date_of_birth, /^\d{4}-\d{2}-\d{2}$/)
    assert.notEqual(state.date_of_birth, '2026-12-20')
    assert.match(state.published_at, /^\d{4}-\d{2}-\d{2} 14:35:42$/)
    assert.equal(state.alarm_at, '16:25:37')
    await nativeDate.press('Enter')
    await datePicker.waitFor()
    await page.keyboard.press('Escape')
    await datePicker.waitFor({ state: 'hidden' })
    assert.equal(await nativeDate.inputValue(), selectedDate)
    await nativeDate.press('Delete')
    assert.equal(await nativeDate.inputValue(), '')

    // A medium DGA button must keep its 32px height beside native 40px controls.
    const clear = page.getByRole('button', { name: ar ? 'مسح الحقول' : 'Clear fields', exact: true })
    assert.equal(await clear.evaluate((el) => el.getBoundingClientRect().height), 32, 'DGA button height')
    await clear.click()
    await page.waitForFunction(() => document.getElementById('form.native')?.value === '')
    assert.equal(await dga.inputValue(), '')

    // Check the localized Hijri calendar after a Livewire round trip, regardless of today's date.
    const dgaDateField = page.locator('[data-slot="date-picker-field"]')
    await dgaDateField.locator('[data-slot="date-picker-trigger-button"]').click()
    const picker = dgaDateField.locator('[data-slot="date-picker-popover"]:visible')
    const month = picker.getByRole('combobox', { name: ar ? 'الشهر' : 'Month', exact: true })
    assert.equal(await month.locator('option').first().textContent(), ar ? 'محرم' : 'Muharram')
}

async function checkFullMode(lang, colorScheme) {
    const context = await browser.newContext({ colorScheme, reducedMotion: 'reduce' })
    const page = await context.newPage()
    page.setDefaultTimeout(8500)
    page.on('pageerror', (error) => errors.push(['full', lang, error.message]))
    const themed = await nativeStyles(page, 'theme', lang)
    assert.deepEqual(await nativeStyles(page, 'full', lang), themed)
    assert.equal(await page.locator('body.dga-theme.dga-full').count(), 1)
    await checkAccessibility(page, 'full ' + lang)
    if (await page.evaluate(() => CSS.supports('(appearance: base-select) and selector(::picker(select))'))) {
        const perPage = page.locator('.fi-pagination select.fi-select-input:visible').first()
        assert.equal(await perPage.evaluate((el) => getComputedStyle(el).appearance), 'base-select')
        await perPage.click()
        await page.locator('.fi-pagination select:open').waitFor()
        await page.keyboard.press('Escape')
    }
    await checkControls(page, lang)

    await checkFullComponents(page, lang, themed.height)
    await context.close()
    console.log('Passed full panel', lang, colorScheme)
}

try {
    for (const lang of ['en', 'ar']) {
        for (const colorScheme of ['light', 'dark']) {
            for (const width of [1360, 320]) await checkPanel(lang, colorScheme, width)
        }
    }
    await checkFullMode('en', 'light')
    await checkFullMode('ar', 'dark')
    const page = await browser.newPage()
    for (const panel of ['native', 'dga']) {
        assert((await page.goto(base + '/' + panel + '/benchmark')).ok())
        assert.equal(await page.locator(marker).count(), panel === 'native' ? 0 : 1)
        assert.deepEqual(await assets(page), panel === 'native' ? [] : fullAssets)
    }
    assert.deepEqual(errors, [])
    console.log(engine + ' native panel theme, accessibility and panel isolation passed')
} finally {
    await browser.close()
}
