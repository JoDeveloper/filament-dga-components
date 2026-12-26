import assert from 'node:assert/strict'
import { inspectText } from './contrast.mjs'
import { chromium } from 'playwright'
import { build } from 'esbuild'
import { PNG } from 'pngjs'
import pixelmatch from 'pixelmatch'
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
const accessible = process.argv.includes('--accessible')
const dir = accessible ? 'test-results/accessible-visual/' : 'test-results/visual/'
mkdirSync(dir, { recursive: true })
const bundle = await build({
    entryPoints: ['tests/Visual/reference.jsx'],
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
    )
const browser = await chromium.launch()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const results = []
const errors = []
try {
    for (const lang of ['ar', 'en'])
        for (const mode of ['light', 'dark']) {
            const context = await browser.newContext({
                reducedMotion: 'reduce',
                deviceScaleFactor: 1,
                contrast: accessible ? 'more' : 'no-preference',
                locale: lang,
            })
            const pages = [await context.newPage(), await context.newPage()]
            pages.forEach((p) => p.on('pageerror', (error) => errors.push(error.message)))
            await pages[0].setContent(
                '<!doctype html><html lang="' +
                    lang +
                    '" dir="' +
                    (lang === 'ar' ? 'rtl' : 'ltr') +
                    '" data-theme="' +
                    mode +
                    '"><head><style>' +
                    css +
                    ' main{padding:16px}section{padding-block:12px}#tag{display:flex}</style></head><body><main></main></body></html>',
            )
            if (accessible)
                await pages[0].addStyleTag({
                    content:
                        '.ddga-select-trigger[data-placeholder] > span:first-child{color:var(--ddga-text-primary)}',
                })
            await pages[0].addScriptTag({ content: bundle.outputFiles[0].text })
            const response = await pages[1].goto(base + '/specimens?mode=' + mode + '&lang=' + lang)
            if (!response.ok()) throw Error('Specimens HTTP ' + response.status())
            for (const p of pages) {
                await p.locator('#button').waitFor({ timeout: 3000 })
                await p.evaluate(() => document.fonts.ready)
            }
            for (const width of [375, 768, 1280, 1440, 1920]) {
                const name = [lang, mode, width].join('-')
                const captures = await Promise.all(
                    pages.map(async (p, index) => {
                        await p.setViewportSize({ width, height: 1500 })
                        const text = await p
                            .locator('#select .ddga-select-trigger > span:first-child')
                            .evaluate(inspectText)
                        if (index || accessible)
                            assert(
                                text.ratio >= (accessible ? 7 : 4.5),
                                name + ' select contrast ' + text.ratio,
                            )
                        const image = PNG.sync.read(
                            await p.screenshot({
                                path: dir + name + (index ? '-actual' : '-reference') + '.png',
                                fullPage: true,
                                animations: 'disabled',
                            }),
                        )
                        const boxes = await p.locator('section[id]').evaluateAll((nodes) =>
                            nodes.map((el) => ({
                                id: el.id,
                                y: Math.round(el.getBoundingClientRect().y + scrollY),
                                height: Math.round(el.getBoundingClientRect().height),
                            })),
                        )
                        const states = []
                        const button = p.locator('#button button')
                        await p.locator('main').evaluate((el) => {
                            el.tabIndex = -1
                            el.focus()
                        })
                        await p.keyboard.press('Tab')
                        if (!(await button.evaluate((el) => document.activeElement === el)))
                            throw Error('First tab stop is not the button')
                        const capture = async (id) =>
                            states.push({
                                id,
                                image: PNG.sync.read(
                                    await p.locator('#button').screenshot({ animations: 'disabled' }),
                                ),
                            })
                        await capture('focus')
                        await button.blur()
                        await button.hover()
                        await capture('hover')
                        await p.mouse.down()
                        await capture('active')
                        await p.mouse.up()
                        await button.blur()
                        await p.mouse.move(0, 0)
                        await p.evaluate(() => window.scrollTo(0, 0))
                        return { image, boxes, states }
                    }),
                )
                for (const { id, image: a } of captures[0].states) {
                    const b = captures[1].states.find((state) => state.id === id).image
                    const diff = new PNG({ width: a.width, height: a.height })
                    const changed = pixelmatch(a.data, b.data, diff.data, a.width, a.height, {
                        threshold: 0.1,
                    })
                    for (const [role, image] of Object.entries({ reference: a, actual: b, diff }))
                        writeFileSync(dir + name + '-' + id + '-' + role + '.png', PNG.sync.write(image))
                    results.push({ name, id, changed, heightDifference: b.height - a.height })
                }
                for (const item of captures[0].boxes) {
                    const boxes = captures.map((c) => c.boxes.find((b) => b.id === item.id))
                    const height = Math.max(...boxes.map((b) => b.height))
                    const [a, b, diff] = [0, 1, 2].map(() => new PNG({ width, height }))
                    ;[a, b].forEach((png, i) =>
                        PNG.bitblt(captures[i].image, png, 0, boxes[i].y, width, boxes[i].height, 0, 0),
                    )
                    const changed = pixelmatch(a.data, b.data, diff.data, width, height, { threshold: 0.1 })
                    if (changed) writeFileSync(dir + name + '-' + item.id + '.png', PNG.sync.write(diff))
                    results.push({
                        name,
                        id: item.id,
                        changed,
                        heightDifference: boxes[1].height - boxes[0].height,
                    })
                }
            }
            await context.close()
        }
} finally {
    await browser.close()
}
writeFileSync(dir + 'report.json', JSON.stringify({ results, errors }, null, 2))
for (const id of new Set(results.map((x) => x.id))) {
    const rows = results.filter((x) => x.id === id)
    console.log(
        id,
        rows.filter((x) => x.changed === 0 && !x.heightDifference).length + '/' + rows.length,
        'match, max diff',
        Math.max(...rows.map((x) => x.changed)),
    )
}
if (results.length !== 380) throw Error('Incomplete state matrix')
if (errors.length) throw Error(errors.join('\n'))
if (results.some((r) => r.changed || r.heightDifference)) process.exitCode = 1
