import { launchBrowser, engine } from './engine.mjs'
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import assert from 'node:assert/strict'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const ids = Object.keys(JSON.parse(readFileSync('resources/catalog.json')))
const browser = await launchBrowser()
const results = [],
    errors = []
try {
    // A 1280 px desktop at 200% and 400% zoom lays out 640 and 320 CSS px.
    // Test the corresponding viewport and pixel ratio. Separately increase
    // root text size to 200% without changing the available CSS pixels.
    for (const [width, scale, text] of [
        [640, 2, 100],
        [320, 4, 100],
        [1280, 1, 200],
    ]) {
        for (const lang of ['ar', 'en']) {
            const context = await browser.newContext({
                viewport: { width, height: 800 },
                deviceScaleFactor: scale,
                locale: lang,
                reducedMotion: 'reduce',
            })
            const page = await context.newPage()
            page.on('pageerror', (e) => errors.push(e.message))
            for (const mode of ['light', 'dark']) {
                const r = await page.goto(base + '/comparison?mode=' + mode + '&lang=' + lang)
                assert.equal(r.status(), 200)
                await page.addStyleTag({ content: 'html{font-size:' + text + '%!important}' })
                await page.evaluate(() => document.fonts.ready)
                await page.locator('[data-case=code-snippet] code').waitFor()
                assert.deepEqual(
                    await page.evaluate(() => [
                        innerWidth,
                        devicePixelRatio,
                        parseFloat(getComputedStyle(document.documentElement).fontSize),
                    ]),
                    [width, scale, (16 * text) / 100],
                )
                const cases = await page.locator('[data-case]').evaluateAll((roots) =>
                    roots.map((root) => {
                        const broken = []
                        for (const element of root.querySelectorAll(
                            '[aria-labelledby],[aria-describedby],[aria-controls],[aria-activedescendant]',
                        )) {
                            if (!element.checkVisibility({ visibilityProperty: true })) continue
                            for (const key of [
                                'aria-labelledby',
                                'aria-describedby',
                                'aria-controls',
                                'aria-activedescendant',
                            ]) {
                                const refs = element.getAttribute(key)
                                if (!refs) continue
                                for (const id of refs.trim().split(/\s+/))
                                    if (!document.getElementById(id)) broken.push([element.tagName, key, id])
                            }
                        }
                        return {
                            id: root.dataset.case,
                            overflow: root.scrollWidth - root.clientWidth,
                            broken,
                        }
                    }),
                )
                assert.deepEqual(
                    cases.map((c) => c.id),
                    ids,
                )
                results.push(...cases.map((row) => ({ ...row, lang, mode, width, scale, text })))
            }
            await context.close()
        }
    }
} finally {
    await browser.close()
}
const failures = results.filter((r) => r.overflow > 1 || r.broken.length)
mkdirSync('test-results', { recursive: true })
writeFileSync(
    'test-results/resize-' + engine + '.json',
    JSON.stringify({ results, errors, failures }, null, 2),
)
console.log(
    engine,
    results.length,
    'resize and ARIA checks',
    failures.length,
    'findings',
    errors.length,
    'errors',
)
assert.equal(results.length, ids.length * 12)
assert.deepEqual(errors, [])
assert.deepEqual(failures, [])
