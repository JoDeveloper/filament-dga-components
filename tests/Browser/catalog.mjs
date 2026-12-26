import { measureRoles, standardizeReference } from './contrast.mjs'
import { chromium } from 'playwright'
import { build } from 'esbuild'
import { PNG } from 'pngjs'
import pixelmatch from 'pixelmatch'
import { execFileSync } from 'node:child_process'
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import assert from 'node:assert/strict'

const dir = 'test-results/catalog/'
mkdirSync(dir, { recursive: true })
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const bundle = await build({
    entryPoints: ['tests/Visual/catalog.jsx'],
    bundle: true,
    write: false,
    define: { 'process.env.NODE_ENV': '"production"' },
})
const css =
    readFileSync('node_modules/@dev-dga/css/dist/index.css', 'utf8') +
    readFileSync('resources/css/fonts.css', 'utf8').replace(
        /url\([^)]*\/([^/)]+\.woff2)\)/g,
        (_, file) =>
            'url(data:font/woff2;base64,' + readFileSync('dist/fonts/' + file).toString('base64') + ')',
    ) +
    readFileSync('workbench/resources/views/compare-style.blade.php', 'utf8')
const browser = await chromium.launch()
const results = []
const errors = []
const contrast = []
try {
    for (const lang of ['ar', 'en'])
        for (const mode of ['light', 'dark']) {
            const spec = execFileSync('php', ['tests/Visual/spec.php', lang], {
                encoding: 'utf8',
            })
            const count = Object.keys(JSON.parse(spec).props).length
            const context = await browser.newContext({
                reducedMotion: 'reduce',
                deviceScaleFactor: 1,
                locale: lang,
                viewport: { width: 1280, height: 900 },
            })
            const pages = [await context.newPage(), await context.newPage()]
            pages.forEach((p, i) =>
                p.on('pageerror', (e) => {
                    errors.push([i, e.message])
                    console.error(i, e.message.slice(0, 160))
                }),
            )
            await pages[0].setContent(
                '<!doctype html><html lang="' +
                    lang +
                    '" dir="' +
                    (lang === 'ar' ? 'rtl' : 'ltr') +
                    '" data-theme="' +
                    mode +
                    '"><head><style>' +
                    css +
                    '</style></head><body><main></main></body></html>',
            )
            await pages[0].addScriptTag({
                content: 'window.spec=' + spec + ';\n' + bundle.outputFiles[0].text,
            })
            const response = await pages[1].goto(base + '/comparison?mode=' + mode + '&lang=' + lang)
            if (!response.ok()) throw Error('Comparison HTTP ' + response.status())
            for (const p of pages) {
                await p.locator('[data-case="tooltip"]').waitFor({ timeout: 5000 })
                await p.locator('[data-case="code-snippet"] code').waitFor()
                await p.evaluate(async () => {
                    await document.fonts.load('400 16px "IBM Plex Mono"', 'DgaButton')
                    await document.fonts.ready
                })
                assert.equal(await p.locator('[data-case]').count(), count)
            }
            for (const width of [375, 768, 1280, 1440, 1920]) {
                const name = [lang, mode, width].join('-')
                const capture = async (p, role) => {
                    await p.setViewportSize({ width, height: 900 })
                    await p.evaluate(
                        () =>
                            new Promise((resolve) =>
                                requestAnimationFrame(() => requestAnimationFrame(resolve)),
                            ),
                    )
                    const image = PNG.sync.read(
                        await p.screenshot({
                            path: dir + name + '-' + role + '.png',
                            fullPage: true,
                            animations: 'disabled',
                        }),
                    )
                    const boxes = await p.locator('[data-case]').evaluateAll((nodes) =>
                        nodes.map((el) => ({
                            id: el.dataset.case,
                            y: Math.round(el.getBoundingClientRect().y + scrollY),
                            height: Math.round(el.getBoundingClientRect().height),
                        })),
                    )
                    return { image, boxes }
                }
                const [original, actual] = await Promise.all([
                    capture(pages[0], 'reference'),
                    capture(pages[1], 'actual'),
                ])
                const measurements = await measureRoles(pages, name)
                contrast.push(...measurements)
                const adjusted = await standardizeReference(pages[0], measurements)
                const accessible = adjusted ? await capture(pages[0], 'accessible-reference') : original
                if (adjusted) await adjusted.evaluate((el) => el.remove())
                assert.deepEqual(
                    accessible.boxes,
                    original.boxes,
                    'Reference correction must not move content',
                )
                assert.deepEqual(
                    actual.boxes.map((box) => box.id),
                    original.boxes.map((box) => box.id),
                )
                for (const [index, item] of original.boxes.entries()) {
                    const height = Math.max(item.height, actual.boxes[index].height)
                    const crop = (source) => {
                        const image = new PNG({ width, height })
                        const box = source.boxes[index]
                        PNG.bitblt(
                            source.image,
                            image,
                            0,
                            box.y,
                            width,
                            Math.min(box.height, source.image.height - box.y),
                            0,
                            0,
                        )
                        return image
                    }
                    const a = crop(original),
                        b = crop(actual),
                        diff = new PNG({ width, height })
                    const changed = pixelmatch(a.data, b.data, diff.data, width, height, { threshold: 0.1 })
                    const measurement = measurements.find((m) => m.id === item.id)
                    const accessibleDiff = new PNG({ width, height })
                    const accessibleChanged = adjusted
                        ? pixelmatch(crop(accessible).data, b.data, accessibleDiff.data, width, height, {
                              threshold: 0.1,
                          })
                        : changed
                    // Keep one unedited pair per language for the gallery. For
                    // the six measured text roles show the lower-contrast source
                    // sample, including colors below the pixelmatch threshold.
                    // The mobile sidebar is closed, so use its tablet sample.
                    const sample =
                        width === (item.id === 'sidebar' ? 768 : 375) &&
                        (measurement ? Boolean(measurement.adjusted) : mode === 'light')
                    if (sample && measurement && lang === 'ar') measurement.sample = name + '-' + item.id
                    const saveDiff = (changed || accessibleChanged) && (width === 375 || accessibleChanged)
                    if (saveDiff || sample) {
                        const images = { reference: a, actual: b }
                        if (saveDiff)
                            Object.assign(images, {
                                diff,
                                'accessible-diff': accessibleDiff,
                            })
                        for (const [role, image] of Object.entries(images))
                            writeFileSync(
                                dir + name + '-' + item.id + '-' + role + '.png',
                                PNG.sync.write(image),
                            )
                    }
                    results.push({
                        name,
                        id: item.id,
                        changed,
                        accessibleChanged,
                        sample,
                        adjusted: Boolean(measurement?.adjusted),
                        heightDifference: actual.boxes[index].height - item.height,
                    })
                }
                const recent = results.slice(-count)
                console.log(
                    name,
                    recent.filter((r) => !r.changed && !r.heightDifference).length,
                    'upstream,',
                    recent.filter((r) => !r.accessibleChanged && !r.heightDifference).length,
                    'AA of',
                    count,
                )
                writeFileSync(dir + 'report.json', JSON.stringify({ results, errors, contrast }, null, 2))
            }
            await context.close()
        }
} finally {
    await browser.close()
}
assert.deepEqual(errors, [])
const families = Object.keys(JSON.parse(readFileSync('resources/catalog.json')))
assert.equal(results.length, families.length * 20)
assert.equal(contrast.length, 116) // 6 targets × 20 configurations, excluding the collapsed mobile sidebar.
assert.equal(results.filter((row) => row.sample).length, families.length * 2)
assert.deepEqual(
    results.filter((r) => r.accessibleChanged || r.heightDifference || (r.changed && !r.adjusted)),
    [],
)

// The gallery tests need their sample metadata before the documentation
// report runs. Only update the workbench after a complete passing comparison.
const verification = {}
for (const id of families) {
    const shots = results.filter((row) => row.id === id)
    assert.equal(shots.length, 20)
    assert.equal(new Set(shots.map((row) => row.name)).size, 20)
    const samples = Object.fromEntries(
        shots.filter((row) => row.sample).map((row) => [row.name.slice(0, 2), row.name]),
    )
    assert(samples.ar && samples.en, 'Missing gallery sample for ' + id)
    const report = {
        total: shots.length,
        original: shots.filter((row) => !row.changed).length,
        accessible: shots.filter((row) => !row.accessibleChanged).length,
        samples,
    }
    const pair = contrast.find((row) => row.id === id && row.sample)
    if (pair) {
        report.contrast = {
            reference: Number(pair.reference.ratio.toFixed(2)),
            actual: Number(pair.actual.ratio.toFixed(2)),
        }
    }
    verification[id] = report
}
writeFileSync('workbench/resources/verification.json', JSON.stringify(verification, null, 4) + '\n')
