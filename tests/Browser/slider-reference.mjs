import { chromium } from 'playwright'
import { build } from 'esbuild'
import assert from 'node:assert/strict'
import { readFileSync, mkdirSync, writeFileSync } from 'node:fs'
const browser = await chromium.launch()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const bundle = await build({
    entryPoints: ['tests/Visual/slider.jsx'],
    bundle: true,
    write: false,
    define: { 'process.env.NODE_ENV': '"production"' },
})
const output = []
const errors = []
const css = readFileSync('node_modules/@dev-dga/css/dist/index.css', 'utf8')
const sameWidth = '.ddga-slider{inline-size:400px!important;flex:none!important}'
try {
    // Compare the numeric results sent by the published root and the native
    // form control. Fix only the available inline space to remove font metrics.
    for (const reference of [true, false]) {
        const page = await browser.newPage({
            reducedMotion: 'reduce',
            viewport: { width: 1100, height: 1500 },
        })
        page.on('pageerror', (error) => errors.push(error.message))
        page.setDefaultTimeout(5000)
        if (reference) {
            await page.setContent(
                '<!doctype html><html lang="en" dir="ltr"><head><style>' +
                    css +
                    '</style></head><body><main></main></body></html>',
            )
            await page.addScriptTag({ content: 'window.commits=[];' + bundle.outputFiles[0].text })
        } else {
            assert((await page.goto(base + '/controls')).ok())
            await page.evaluate(() => {
                window.commits = []
                document
                    .querySelector('#local-sliders')
                    .addEventListener('dga-commit', (event) => window.commits.push(event.detail.value))
            })
        }
        await page.addStyleTag({ content: sameWidth })
        const series = []
        const sample = (name) =>
            reference
                ? page.locator('[data-sample="' + name + '"]')
                : page
                      .locator(
                          '#local-sliders input[name="' +
                              name +
                              '"],#local-sliders input[name="' +
                              name +
                              '[]"]',
                      )
                      .first()
                      .locator('..')
        const state = async (name, action) => {
            const root = sample(name)
            const values = await root
                .getByRole('slider')
                .evaluateAll((elements) =>
                    elements.map((el) => Number(el.getAttribute('aria-valuenow') ?? el.value)),
                )
            const commits = await page.evaluate(() => window.commits.splice(0))
            series.push({ name, action, values, commits })
        }
        const geometry = async (name) => {
            const rail = reference ? sample(name).locator('[data-slot=slider]') : sample(name)
            await rail.evaluate((el) => el.scrollIntoView({ block: 'center' }))
            const rect = await rail.boundingBox()
            assert.equal(rect.width, 400)
            return { left: rect.x, y: rect.y + rect.height / 2 }
        }
        for (const name of ['edge-proportional', 'edge', 'center']) {
            const { left, y } = await geometry(name)
            // Grab the thumb a few pixels away from its center, move, then
            // interact directly with each end of the rail.
            await page.mouse.move(left + 84, y)
            await page.mouse.down()
            await page.mouse.move(left + 164, y, { steps: 6 })
            await page.mouse.up()
            await state(name, 'off-center drag')
            for (const offset of [40, 360, 4, 396]) {
                await page.mouse.click(left + offset, y)
                await state(name, 'press ' + offset)
            }
        }
        for (const [name, index, keys] of [
            ['cross', 0, ['End', 'ArrowLeft', 'Home']],
            ['ordered', 1, ['End', 'PageDown', 'Home', 'Shift+ArrowRight']],
            ['rtl', 0, ['ArrowRight', 'Shift+ArrowLeft', 'ArrowUp']],
            ['inverted', 0, ['ArrowRight', 'ArrowLeft', 'PageUp']],
        ]) {
            await sample(name).getByRole('slider').nth(index).focus()
            for (const key of keys) {
                await page.keyboard.press(key)
                await state(name, key)
            }
        }
        output.push(series)
        await page.close()
    }
} finally {
    await browser.close()
}
mkdirSync('test-results', { recursive: true })
writeFileSync(
    'test-results/slider-reference.json',
    JSON.stringify({ reference: output[0], actual: output[1], errors }, null, 2),
)
assert.deepEqual(errors, [])
assert.equal(output[0].length, 28)
assert.deepEqual(output[1], output[0])
console.log(output[0].length, 'upstream slider interactions and commit payloads matched')
