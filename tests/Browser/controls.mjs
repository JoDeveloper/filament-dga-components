import assert from 'node:assert/strict'
import { launchBrowser } from './engine.mjs'

const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const failures = []
let checks = 0

try {
    const context = await browser.newContext({
        reducedMotion: 'reduce',
        viewport: { width: 768, height: 920 },
    })
    const page = await context.newPage()
    page.setDefaultTimeout(4000)
    const blade = page.locator('[data-preview=blade]')
    const native = page.locator('[data-preview=php]')
    const slot = (name) => blade.locator('[data-slot="' + name + '"]')
    const key = (name) => page.keyboard.press(name)
    const height = async (locator) => Math.round((await locator.first().boundingBox()).height)
    let active
    page.on('pageerror', (e) => failures.push([active, e.message]))
    const inspect = async (item, test, locale = 'ar') => {
        active = item
        try {
            const response = await page.goto(base + '/dga/gallery?item=' + item + '&lang=' + locale)
            assert.equal(response.status(), 200)
            await blade.waitFor()
            await page.evaluate(() => document.fonts.ready)
            await test()
            checks++
        } catch (error) {
            failures.push([item, error.message.slice(0, 350)])
        }
    }
    await inspect('slider', async () => {
        const thumb = slot('slider-thumb')
        await thumb.press('ArrowUp')
        assert.equal(await thumb.inputValue(), '41')
        await blade.locator('.ddga-slider__value').getByText('41', { exact: true }).waitFor()
    })
    await inspect('carousel', async () => {
        await slot('carousel-next').click()
        await blade.getByRole('status').getByText('الشريحة 2 من 3').waitFor()
    })
    await inspect('digital-stamp', async () => {
        const button = slot('digital-stamp').getByRole('button')
        await button.press('Enter')
        assert.equal(await button.getAttribute('aria-expanded'), 'true')
        await slot('domain-verification').getByText('.gov.sa').waitFor()
        await slot('security-confirmation').getByText(/HTTPS/).first().waitFor()
        await button.press('Space')
        assert.equal(await button.getAttribute('aria-expanded'), 'false')
    })
    await inspect('text-input', async () => {
        assert.equal(await height(native.locator('.fi-input')), await height(slot('text-input-control')))
    })
    await inspect('checkbox', async () => {
        assert.equal(await height(native.locator('.fi-checkbox-input')), 24)
        await slot('checkbox').press('Space')
        assert.ok(await slot('checkbox').isChecked())
    })
    await inspect('switch', async () => {
        await native.getByRole('switch').click()
        await native.locator('[role=switch][aria-checked=true]').waitFor()
        await slot('switch').press('Space')
        assert.ok(await slot('switch').isChecked())
        assert.equal((await native.locator('.fi-toggle').first().boundingBox()).width, 48)
    })
    await inspect('select', async () => {
        const combobox = blade.getByRole('combobox')
        await combobox.press('ArrowDown')
        await key('Enter')
        assert.equal(await blade.locator('select').inputValue(), 'riyadh')
        assert.equal(await combobox.getAttribute('aria-expanded'), 'false')
    })
    await inspect('content-switcher', async () => {
        await slot('content-switcher-item').first().press('ArrowLeft')
        assert.equal(await slot('content-switcher-item').last().getAttribute('aria-pressed'), 'true')
    })
    for (const locale of ['ar', 'en']) {
        await inspect(
            'tabs',
            async () => {
                await blade
                    .getByRole('tab')
                    .first()
                    .press(locale === 'ar' ? 'ArrowLeft' : 'ArrowRight')
                assert.equal(await blade.getByRole('tab').last().getAttribute('aria-selected'), 'true')
                assert.equal(await blade.getByRole('tabpanel').count(), 1)
            },
            locale,
        )
        await inspect(
            'rating',
            async () => {
                const slider = native.getByRole('slider')
                await slider.press(locale === 'ar' ? 'ArrowLeft' : 'ArrowRight')
                assert.equal(await slider.getAttribute('aria-valuenow'), '4')
                await native.getByRole('button').last().click()
                await native.getByRole('status').waitFor()
                assert.equal(await slider.getAttribute('aria-valuenow'), '4')
            },
            locale,
        )
        await inspect(
            'date-picker',
            async () => {
                await slot('date-picker-trigger-button').click()
                await slot('calendar-toggle').getByRole('button').last().click()
                assert.equal(await blade.locator('input[type=date]').inputValue(), '2026-12-20')
                await blade.locator('[data-date="2026-12-20"]').press('ArrowDown')
                await blade.locator('[data-date="2026-12-27"]:focus').waitFor()
                await key('ArrowUp')
                await blade.locator('[data-date="2026-12-20"]:focus').waitFor()
                await key('ArrowDown')
                await blade.locator('[data-date="2026-12-27"]:focus').waitFor()
                await key('Enter')
                assert.equal(await blade.locator('input[type=date]').inputValue(), '2026-12-27')
                await slot('date-picker-trigger-button').click()
                await key('Escape')
                await blade.locator('[aria-haspopup=dialog]:focus').waitFor()
            },
            locale,
        )
    }
    await inspect('date-range-picker', async () => {
        await native.locator('[data-slot=date-range-picker-trigger-button]').click()
        await native.locator('[data-date="2026-12-17"]').click()
        await native.locator('[data-date="2026-12-10"]').click()
        await native.getByRole('button').last().click()
        await native.getByRole('status').waitFor()
        const dates = await native
            .locator('input[type=date]')
            .evaluateAll((nodes) => nodes.map((n) => n.value))
        assert.deepEqual(dates, ['2026-12-10', '2026-12-17'])
    })
    await inspect('input-otp', async () => {
        const input = slot('input-otp-input')
        await input.fill('123456')
        assert.equal(await slot('input-otp-slot').last().innerText(), '6')
        await input.fill('12A456')
        assert.equal(await input.inputValue(), '123456')
    })
    await inspect('tag-input', async () => {
        await slot('tag-input').fill('Dammam')
        await key('Enter')
        assert.equal(await blade.locator('li').count(), 3)
        await blade.getByRole('status').getByText('تمت إضافة Dammam').waitFor()
        await key('Backspace')
        assert.equal(await blade.locator('li').count(), 2)
        await blade.getByRole('status').getByText('تمت إزالة Dammam').waitFor()
        await blade.evaluate((el) =>
            el.addEventListener('dga-before-tag-add', (e) => e.preventDefault(), { once: true }),
        )
        await slot('tag-input').fill('blocked')
        await key('Enter')
        assert.equal(await slot('tag-input').inputValue(), 'blocked')
        assert.equal(await blade.locator('li').count(), 2)
    })
    await inspect('number-input', async () => {
        await slot('number-input-increment').click()
        assert.equal(await slot('number-input').inputValue(), '4')
    })
    await inspect('popover', async () => {
        await slot('popover-trigger').click()
        await blade.getByRole('dialog').waitFor()
        await key('Escape')
        await blade.locator('[aria-haspopup=dialog]:focus').waitFor()
    })
    await inspect('tooltip', async () => {
        await slot('tooltip-trigger').focus()
        await blade.getByRole('tooltip').waitFor()
        await key('Escape')
        await blade.getByRole('tooltip').waitFor({ state: 'hidden' })
    })
} finally {
    await browser.close()
}
console.log(checks + ' control checks passed')
assert.deepEqual(failures, [])
