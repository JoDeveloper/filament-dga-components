import assert from 'node:assert/strict'
import { AxeBuilder } from '@axe-core/playwright'
import { engine, launchBrowser } from './engine.mjs'
import { inspectText } from './contrast.mjs'
import { checkFullData } from './full-data.mjs'
import { checkFullLayout } from './full-layout.mjs'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await launchBrowser()
const errors = []

async function scan(page, state, selectors) {
    for (const selector of selectors.split(' ')) {
        await page
            .locator(selector + ':visible')
            .first()
            .waitFor()
    }
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth)
    assert(overflow <= 1, state + ': horizontal overflow ' + overflow)
    const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    for (const { id, nodes } of violations) {
        for (const node of nodes) errors.push([state, id, node.target, node.failureSummary])
    }
}

async function contrast(page, selector) {
    const node = page.locator(selector).first()
    await node.waitFor()
    const { fg, bg, ratio } = await node.evaluate(inspectText, null)
    if (ratio < 4.5) errors.push([page.url(), selector, fg, bg, ratio])
}

async function fields(page, state, full) {
    const tabs = page.locator('.fi-tabs-item')
    const open = async (index) => {
        await tabs.nth(index).press('Enter')
        await page.locator('.fi-tabs-item[aria-selected=true]').and(tabs.nth(index)).waitFor()
    }
    await scan(page, state, '.fi-fo-text-input .fi-fo-textarea')
    const phone = page.locator('[id="form.phone"]')
    assert.equal(await phone.evaluate((el) => getComputedStyle(el.closest('.fi-input-wrp')).direction), 'ltr')
    for (const tab of await tabs.all()) {
        assert(await tab.evaluate((el) => el.scrollWidth <= el.clientWidth + 1), state + ' clipped tab')
    }
    await tabs.first().press(state.startsWith('ar') ? 'ArrowLeft' : 'ArrowRight')
    assert(await tabs.nth(1).evaluate((el) => el === document.activeElement), state + ' tab direction')
    await open(1)
    await scan(
        page,
        state + ' choices',
        '.fi-one-time-code-input-digit .fi-fo-checkbox-list .fi-fo-radio .fi-fo-toggle-buttons .fi-fo-color-picker .noUi-handle .fi-select-input-btn',
    )
    await contrast(page, '.fi-fo-toggle-buttons [aria-pressed=true]')
    const choices = page.locator('.fi-fo-toggle-buttons.fi-btn-group > .fi-btn:visible')
    assert.equal(await choices.count(), 3)
    const splitLabels = await choices.evaluateAll((buttons) =>
        buttons
            .filter((button) => {
                const label = document.createRange()
                label.selectNodeContents(button)
                return new Set(Array.from(label.getClientRects(), (rect) => Math.round(rect.top))).size > 1
            })
            .map((button) => button.textContent.trim()),
    )
    assert.deepEqual(splitLabels, [], state + ' short grouped labels fit on one line')
    const code = page.locator('.fi-one-time-code-input-ctn')
    if (full) {
        for (const [selector, width, height] of [
            ['.fi-fo-checkbox-list .fi-checkbox-input', 24, 24],
            ['.fi-fo-field-label .fi-checkbox-input', 24, 24],
            ['.fi-radio-input', 24, 24],
            ['.fi-fo-toggle', 48, 24],
            ['.fi-fo-slider .noUi-handle', 16, 16],
            ['.fi-one-time-code-input-digit', 44, 44],
        ]) {
            const box = await page.locator(selector + ':visible').first().boundingBox()
            assert.equal(box.height, height, state + ' height ' + selector)
            if (page.viewportSize().width > 320 || selector !== '.fi-one-time-code-input-digit') {
                assert.equal(box.width, width, state + ' width ' + selector)
            }
        }
        const toggle = page.locator('.fi-fo-toggle:visible')
        const checked = await toggle.getAttribute('aria-checked')
        await toggle.press('Space')
        await page.locator('.fi-fo-toggle[aria-checked="' + (checked !== 'true') + '"]:visible').waitFor()
        await toggle.press('Space')
        const slider = page.locator('.noUi-handle').first()
        const before = await slider.getAttribute('aria-valuenow')
        await slider.press('ArrowRight')
        assert.notEqual(await slider.getAttribute('aria-valuenow'), before)
    }
    assert.equal(await code.getAttribute('dir'), 'ltr')
    assert.equal(await code.locator('input').count(), 6)
    const tops = await code
        .locator('input')
        .evaluateAll((nodes) => nodes.map((node) => node.getBoundingClientRect().top))
    assert.equal(new Set(tops).size, 1, state + ' verification code wraps')
    for (const button of await page
        .locator('.fi-select-input-value-remove-btn:visible, .fi-badge-delete-btn:visible')
        .all()) {
        const { width, height } = await button.boundingBox()
        assert(Math.min(width, height) >= 24, state + ' removal button')
    }
    const select = page.locator('[id="form.service"]')
    await select.press('Enter')
    await scan(page, state + ' options', '.fi-select-input-option')
    await page.keyboard.press('Escape')
    await page.locator('.fi-select-input-option:visible').first().waitFor({ state: 'hidden' })
    await page.locator('.fi-fo-modal-table-select button').press('Enter')
    await page.locator('.fi-modal-window:focus-within').waitFor()
    await scan(page, state + ' table picker', '.fi-modal-window .fi-ta-row')
    await page.keyboard.press('Escape')
    await page.locator('.fi-modal-window').waitFor({ state: 'detached' })

    await open(2)
    await scan(
        page,
        state + ' editors',
        '.fi-fo-date-time-picker .filepond--root .fi-fo-rich-editor-toolbar .CodeMirror .cm-editor',
    )
    if (full) {
        const browse = page.locator('[data-dga-upload] .filepond--label-action')
        const [chooser] = await Promise.all([page.waitForEvent('filechooser'), browse.click()])
        assert(chooser.isMultiple(), state + ' FilePond controls the file picker')
        await chooser.setFiles([])
    }
    await page.locator('[id="form.submitted_at"]').press('Enter')
    await scan(page, state + ' calendar', '.fi-fo-date-time-picker-calendar-day')
    const headings = page.locator('.fi-fo-date-time-picker-calendar-header-day:visible')
    assert.equal(await headings.count(), 7)
    assert(
        await headings.evaluateAll((days) =>
            days.every((day) => day.ariaLabel && day.scrollWidth <= day.clientWidth + 1),
        ),
        state + ' weekday labels',
    )
    const day = page.locator('.fi-fo-date-time-picker-calendar-day:visible[tabindex="0"]')
    const date = await day.getAttribute('data-date')
    await day.press(state.startsWith('ar') ? 'ArrowLeft' : 'ArrowRight')
    const tomorrow = new Date(Date.parse(date) + 86400000).toISOString().slice(0, 10)
    await page.locator('.fi-fo-date-time-picker-calendar-day[data-date="' + tomorrow + '"]:focus').waitFor()
    await page.keyboard.press('Escape')
    await open(3)
    await scan(
        page,
        state + ' collections',
        '.fi-fo-tags-input .fi-fo-key-value .fi-fo-repeater-item .fi-fo-builder-item [data-testid=conditions]',
    )
    if (full) {
        await page.locator('.fi-fo-builder .fi-select-input-btn').first().waitFor()
        assert.equal(await page.locator('.fi-fo-builder select:visible').count(), 0)
        for (const wrapper of ['.fi-fo-tags-input-wrp', '.fi-fo-key-value-wrp']) {
            assert.equal(await page.locator(wrapper).first().evaluate((el) => getComputedStyle(el).boxShadow), 'none')
        }
    }
    for (const target of [
        '.fi-fo-key-value-table-ctn',
        '.fi-fo-repeater-item-header',
        '.fi-fo-builder-item-header',
    ]) {
        assert(
            await page
                .locator(target + ':visible')
                .evaluateAll((nodes) => nodes.every((el) => el.scrollWidth <= el.clientWidth + 1)),
            state + ' clipped ' + target,
        )
    }
    await open(0)
    const applicant = page.locator('[id="form.applicant"]')
    await applicant.fill('')
    await page.locator('[data-testid=theme-fields-submit]').press('Enter')
    await scan(page, state + ' validation', '.fi-fo-field-wrp-error-message')
    assert.equal(await applicant.getAttribute('aria-invalid'), 'true')
    assert.match(await applicant.getAttribute('aria-describedby'), /error/)
    await contrast(page, '.fi-fo-field-wrp-error-message:visible')
    await page.locator('[data-testid=theme-fields-reset]').press('Enter')
    await page.locator('.fi-fo-field-wrp-error-message:visible').first().waitFor({ state: 'hidden' })
}

async function layouts(page, state) {
    await scan(
        page,
        state,
        '.fi-callout .fi-section .fi-fieldset .fi-sc-wizard .fi-empty-state .fi-in-icon .fi-in-text .fi-in-key-value .fi-in-image .fi-in-color .fi-in-code .fi-in-repeatable .fi-in-view-entry .fi-sc-fused-group .fi-sc-unordered-list',
    )
    await contrast(page, '.fi-sc-text.fi-color-success')
    await contrast(page, '.fi-btn.fi-color-success')
    const vertical = page.locator('.fi-tabs.fi-vertical')
    const items = vertical.locator('[role=tab]')
    await items.first().press('ArrowDown')
    await items.nth(1).press('Enter')
    assert.equal(await items.nth(1).getAttribute('aria-selected'), 'true')
    const rule = await items.nth(1).evaluate((el) => getComputedStyle(el).borderInlineStartWidth)
    assert.equal(rule, '2px')
    await page.locator('.fi-sc-wizard-footer button:visible').last().press('Enter')
    await scan(page, state + ' wizard', '.fi-sc-wizard-step.fi-active .fi-toggle')
}

async function records(page, state) {
    await scan(
        page,
        state,
        '.fi-wi-chart canvas .fi-ta-checkbox .fi-ta-toggle .fi-ta-select .fi-ta-text-input .fi-ta-color .fi-ta-image .fi-ta-icon',
    )
    const key = page.locator('.fi-wi-chart .dga-chart-values')
    await key.waitFor()
    const values = await key.locator('strong').allTextContents()
    assert.deepEqual(values, state.startsWith('ar') ? ['٢', '١'] : ['2', '1'])
    const filter = page.locator('.fi-ta-filters-dropdown .fi-dropdown-trigger button')
    const columns = page.locator('.fi-ta-col-manager-dropdown .fi-dropdown-trigger button')
    const a = await filter.boundingBox()
    const b = await columns.boundingBox()
    assert(
        a.x + a.width <= b.x || b.x + b.width <= a.x || a.y + a.height <= b.y || b.y + b.height <= a.y,
        state + ' toolbar overlap',
    )
    await filter.press('Enter')
    await scan(page, state + ' filters', '.fi-ta-filters')
    await page.keyboard.press('Escape')
    await page.locator('.fi-ta-col-manager-dropdown .fi-dropdown-trigger button').press('Enter')
    await scan(page, state + ' columns', '.fi-ta-col-manager')
    await page.keyboard.press('Escape')
    await page.locator('.fi-ta-row .fi-ac-link-action').first().press('Enter')
    await page.locator('.fi-modal-slide-over .fi-modal-window:focus-within').waitFor()
    await scan(page, state + ' slide-over', '.fi-modal-window')
    await page.keyboard.press('Escape')
    await page.locator('.fi-modal-window').waitFor({ state: 'detached' })
    await page.locator('input[type=search]').fill('00000')
    await scan(page, state + ' empty', '.fi-ta-empty-state')
}

async function login(page, state) {
    await scan(page, state, '.fi-simple-main .fi-checkbox-input')
    const password = page.locator('[id="form.password"]')
    await password.press('Tab')
    await page.keyboard.press('Enter')
    await page.locator('[x-ref=hidePasswordAction]:focus').waitFor()
    assert.equal(await password.getAttribute('type'), 'text')
    await page.keyboard.press('Enter')
    await page.locator('[x-ref=showPasswordAction]:focus').waitFor()
    assert.equal(await password.getAttribute('type'), 'password')
}

async function check(lang, colorScheme, width, panel = 'theme') {
    const context = await browser.newContext({
        locale: lang,
        colorScheme,
        reducedMotion: 'reduce',
        viewport: { width, height: 960 },
    })
    const state = [lang, colorScheme, width, panel].join(' ')
    try {
        for (const [route, exercise] of Object.entries({ fields, layouts, records, login })) {
            const page = await context.newPage()
            const label = state + ' ' + route
            page.setDefaultTimeout(8000)
            page.on('pageerror', (error) => errors.push([label, error.message]))
            page.on('response', (response) => {
                if (response.status() >= 400) errors.push([label, response.status(), response.url()])
            })
            try {
                const result = await page.goto(
                    base + '/' + panel + '/' + route + '?lang=' + lang + (route === 'records' ? '&top=1' : ''),
                )
                assert(result.ok(), label)
                await page.waitForFunction(() => !!window.Livewire)
                await page.evaluate(() => document.fonts.ready)
                assert.equal(await page.locator('html').getAttribute('lang'), lang)
                assert.equal(await page.locator('html').getAttribute('dir'), lang === 'ar' ? 'rtl' : 'ltr')
                assert.equal(await page.locator('html.dark').count(), Number(colorScheme === 'dark'))
                const colors = await page.evaluate(() =>
                    ['primary', 'gray', 'danger', 'warning', 'success', 'info'].map((role) =>
                        getComputedStyle(document.body)
                            .getPropertyValue('--' + role + '-600')
                            .trim()
                            .toLowerCase(),
                    ),
                )
                assert.deepEqual(colors, ['#1b8354', '#4d5761', '#d92d20', '#dc6803', '#079455', '#1570ef'])
                await exercise(page, label, panel === 'full')
            } catch (error) {
                errors.push([label, error.message])
            } finally {
                await page.close()
            }
        }
        console.log(engine, state, 'checked')
    } finally {
        await context.close()
    }
}

try {
    for (const exercise of [checkFullData, checkFullLayout]) {
        const page = await browser.newPage({ viewport: { width: 1360, height: 960 }, reducedMotion: 'reduce' })
        page.setDefaultTimeout(8500)
        page.on('pageerror', (error) => errors.push([exercise.name, error.message]))
        page.on('response', (response) => {
            if (response.status() >= 400) errors.push([exercise.name, response.status(), response.url()])
        })
        await exercise(page, base)
        await page.close()
    }
    await check('en', 'light', 1360, 'full')
    await check('ar', 'dark', 320, 'full')
    for (const lang of ['en', 'ar']) {
        for (const mode of ['light', 'dark']) {
            for (const width of [1360, 320]) await check(lang, mode, width)
        }
    }
    assert.deepEqual(errors, [])
} finally {
    await browser.close()
}
