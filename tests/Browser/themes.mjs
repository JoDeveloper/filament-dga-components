import assert from 'node:assert/strict'
import { launchBrowser, engine } from './engine.mjs'
import { inspectText } from './contrast.mjs'

const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const failures = []
let samples = 0

try {
    const context = await browser.newContext({
        reducedMotion: 'reduce',
        viewport: { width: 1280, height: 900 },
    })
    const page = await context.newPage()
    page.setDefaultTimeout(5500)
    page.on('pageerror', (err) => failures.push(err.message))
    assert((await page.goto(base + '/themes')).ok())
    await page.waitForFunction(() => document.querySelectorAll('.ddga-dropdown__placeholder').length === 9)
    await page.evaluate(() => document.fonts.ready)
    const expected = { dark: 'rgb(13, 18, 28)', light: 'rgb(255, 255, 255)' }
    for (const theme of ['dark', 'light', 'dark']) {
        await page.evaluate(
            (mode) => document.documentElement.classList.toggle('dark', mode === 'dark'),
            theme,
        )
        for (const [id, mode, direction] of [
            ['inherited', theme, 'rtl'],
            ['light', 'light', 'ltr'],
            ['dark', 'dark', 'rtl'],
        ]) {
            const provider = page.locator('#' + id)
            const section = provider.locator(':scope > section')
            assert.equal(
                await provider.evaluate((el) => getComputedStyle(el).backgroundColor),
                expected[mode],
                id + ' surface',
            )
            assert.equal(
                await section.evaluate((el) => getComputedStyle(el).direction),
                direction,
                id + ' direction',
            )
            const count = await section.locator('input[placeholder]').count()
            assert.equal(count, 4)
            const texts = section.locator(
                'input[placeholder],.ddga-select__placeholder,.ddga-dropdown__placeholder,.ddga-slider__value,.ddga-sidebar__menu-button[aria-current=page]',
            )
            assert.equal(await texts.count(), 10)
            for (const target of await texts.all()) {
                const [isInput, key] = await target.evaluate((el) => [
                    el.matches('input'),
                    el.className + ' ' + el.parentElement.className,
                ])
                const reading = await target.evaluate(inspectText, isInput ? '::placeholder' : null)
                if (reading.ratio < 4.5) failures.push({ id, mode, key, reading })
                samples++
            }
            const active = section.locator('a.ddga-sidebar__menu-button[aria-current=page]')
            assert.equal(await active.getAttribute('href'), '#outside')
            assert.equal(await section.locator('button.ddga-sidebar__menu-button').count(), 1)
        }
        assert.equal(
            await page
                .locator('#outside')
                .evaluate((el) => getComputedStyle(el).getPropertyValue('--ddga-color-background')),
            '',
        )
    }
    const scope = page.locator('#light > section')
    await page.evaluate(() => {
        window.choice = null
        window.addEventListener('dga-select', (e) => (window.choice = e.detail.value))
    })
    await scope.locator('button.ddga-sidebar__menu-button').press('Enter')
    assert.equal(await page.evaluate(() => window.choice), 'search')
    assert(!page.url().includes('#'))
    assert.deepEqual(failures, [])
    console.log(engine, samples, 'nested provider contrast checks passed, sidebar actions and anchors passed')
} finally {
    await browser.close()
}
