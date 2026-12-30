import { chromium } from 'playwright'
import { gzipSync } from 'node:zlib'
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs'
import assert from 'node:assert/strict'
const browser = await chromium.launch()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const result = { runs: 5, assets: {} }
for (const name of ['filament-dga.css', 'filament-dga.js', 'filament-dga-panel.css', 'filament-dga-panel.js']) {
    const file = readFileSync('dist/' + name)
    result.assets[name] = { raw: file.length, gzip: gzipSync(file).length }
}
const samples = { native: [], dga: [] }
try {
    for (let i = 0; i <= result.runs; i++)
        for (const kind of Object.keys(samples)) {
            const ctx = await browser.newContext({ viewport: { width: 1280, height: 960 } })
            const p = await ctx.newPage()
            let requests = 0,
                wireBytes = 0,
                assets = []
            p.on('request', (r) => {
                requests++
                if (r.url().includes('/update') || r.method() === 'POST')
                    wireBytes += r.postDataBuffer()?.length || 0
                if (r.url().includes('filament-dga') && r.resourceType() !== 'font') assets.push(r.url())
            })
            const response = await p.goto(base + '/' + kind + '/benchmark')
            assert.equal(response.status(), 200)
            await p.evaluate(() => document.fonts.ready)
            const assetNames = assets.map((url) => new URL(url).pathname.split('/').at(-1)).sort()
            assert.deepEqual(assetNames, kind === 'native' ? [] : Object.keys(result.assets).sort())
            const metrics = await p.evaluate(() => {
                const n = performance.getEntriesByType('navigation')[0]
                return {
                    loadMs: n.loadEventEnd,
                    ttfbMs: n.responseStart,
                    domMs: n.domContentLoadedEventEnd - n.responseEnd,
                    htmlBytes: n.decodedBodySize,
                    nodes: document.querySelectorAll('*').length,
                    heapBytes: performance.memory?.usedJSHeapSize,
                }
            })
            const count = requests
            const button = p.getByRole('button', { name: 'حفظ' })
            await button.waitFor()
            const start = performance.now()
            await button.click()
            await p.locator('output').getByText('1', { exact: true }).waitFor({ timeout: 4500 })
            if (i > 0)
                samples[kind].push({
                    ...metrics,
                    requests: count,
                    wireBytes,
                    clickMs: performance.now() - start,
                })
            await ctx.close()
        }
} finally {
    await browser.close()
}
for (const [kind, rows] of Object.entries(samples))
    result[kind] = Object.fromEntries(
        Object.keys(rows[0]).map((k) => [k, Math.round(rows.map((r) => r[k]).sort((a, b) => a - b)[2])]),
    )
mkdirSync('test-results', { recursive: true })
writeFileSync('test-results/benchmark.json', JSON.stringify({ result, samples }, null, 2))
console.log(JSON.stringify(result))
