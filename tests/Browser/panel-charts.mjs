import assert from 'node:assert/strict'
import { engine, launchBrowser } from './engine.mjs'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await launchBrowser()
const types = ['bar', 'line', 'pie', 'doughnut', 'radar', 'polarArea', 'scatter', 'bubble']

try {
    for (const lang of ['en', 'ar']) {
        const page = await browser.newPage({ locale: lang, viewport: { width: 320, height: 900 } })
        const errors = []
        page.on('pageerror', (error) => errors.push(error.message))
        await page.goto(base + '/theme/records?lang=' + lang)
        const values = page.locator('.fi-wi-chart .dga-chart-values')
        await values.waitFor()
        const result = await page.evaluate((types) => {
            // Exercise the Chart.js instance bundled with Filament, including its
            // controller-specific values and the host's plugin registration.
            const frame = document.querySelector('.fi-wi-chart-frame')
            const native = window.Alpine.$data(frame).getChart()
            const Chart = native.constructor
            const registered = window.filamentChartJsPlugins
            const image = frame.closest('.fi-wi-chart-image')
            const root = image.parentElement
            const counts = []
            for (const type of types) {
                const container = image.cloneNode(false)
                const canvas = document.createElement('canvas')
                container.append(canvas)
                root.append(container)
                const data = ['scatter', 'bubble'].includes(type)
                    ? [
                          { x: 1, y: 2, r: 3 },
                          { x: 3, y: 4, r: 2 },
                      ]
                    : [2, 4]
                const chart = new Chart(canvas, {
                    type,
                    data: { labels: ['<b>test</b>', 'B'], datasets: [{ label: 'Example', data }] },
                    options: { animation: false, responsive: false },
                    plugins: registered,
                })
                const count = () =>
                    container.nextElementSibling?.matches('.dga-chart-values')
                        ? container.nextElementSibling.querySelectorAll('li').length
                        : 0
                counts.push(count())
                chart.setDatasetVisibility(0, false)
                chart.update()
                counts.push(count())
                chart.setDatasetVisibility(0, true)
                chart.update()
                counts.push(count())
                if (container.nextElementSibling?.querySelector('b')) throw Error('HTML in chart labels')
                chart.destroy()
                counts.push(count())
                container.remove()
            }
            return counts
        }, types)
        assert.deepEqual(
            result,
            types.flatMap(() => [2, 0, 2, 0]),
        )
        await page.evaluate(() => {
            const native = window.Alpine.$data(document.querySelector('.fi-wi-chart-frame')).getChart()
            native.data.datasets[0].data = Array.from({ length: 80 }, (_, i) => i)
            native.data.labels = native.data.datasets[0].data.map(String)
            native.update()
        })
        assert.equal(await values.count(), 0, 'Dense chart waits for user interaction')
        await page.locator('.dga-chart-details summary').press('Enter')
        await values.waitFor()
        assert.equal(await values.locator('li').count(), 80)
        await page.evaluate(() => {
            const native = window.Alpine.$data(document.querySelector('.fi-wi-chart-frame')).getChart()
            native.options.plugins['filament-dga-values'] = false
            native.update()
        })
        assert.equal(await page.locator('.dga-chart-details').count(), 0)
        assert.equal(await values.count(), 0, 'Per-widget opt out removes the text key')
        assert.deepEqual(errors, [])
        await page.close()
        console.log(engine, lang, '8 chart types, visibility changes, cleanup and opt out passed')
    }
} finally {
    await browser.close()
}
