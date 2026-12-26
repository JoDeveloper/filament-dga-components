import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { pathToFileURL } from 'node:url'
import { chromium } from 'playwright'

// Compare two self-contained demo builds. No server or external assets needed.
const [, , before, after, count = '6'] = process.argv
const rounds = Number(count)
assert.ok(
    before && after && Number.isInteger(rounds) && rounds > 0,
    'Expected two demo files and a round count',
)
const slugs = Object.keys(JSON.parse(readFileSync('resources/catalog.json')))
const samples = { before: {}, after: {} }
const browser = await chromium.launch()

async function measure(file, language, theme, reverse) {
    const context = await browser.newContext({
        viewport: { width: 1280, height: 960 },
        reducedMotion: 'reduce',
    })
    const page = await context.newPage()
    const errors = []
    page.on('pageerror', (error) => errors.push(error.message))
    page.on('request', (request) => {
        if (/^https?:/.test(request.url())) errors.push(request.url())
    })
    try {
        await page.goto(pathToFileURL(file).href + (language === 'ar' ? '#ar/button' : '#button'))
        await page.locator('#sample[data-slug="button"] .dga').first().waitFor()
        if (theme === 'dark') await page.locator('#theme').click()
        assert.equal(await page.locator('html').getAttribute('lang'), language)
        assert.equal(await page.locator('html').getAttribute('dir'), language === 'ar' ? 'rtl' : 'ltr')
        assert.equal(await page.locator('html').getAttribute('data-theme'), theme)
        const results = await page.evaluate(
            async ({ language, reverse }) => {
                const { Alpine } = window
                const { items } = JSON.parse(document.querySelector('#data').textContent)
                const host = document.querySelector('#sample')
                const keys = Object.keys(items)
                if (reverse) keys.reverse()
                const times = {}
                await document.fonts.ready
                for (const slug of keys) {
                    const { html } = items[slug][language]
                    // Exclude the demo shell, cleanup, timers, and frame scheduling.
                    // Pause Alpine's observer so each subtree is initialized exactly once.
                    Alpine.mutateDom(() => {
                        Alpine.destroyTree(host)
                        host.replaceChildren()
                        host.dataset.slug = slug
                        host.getBoundingClientRect()
                        const start = performance.now()
                        host.innerHTML = html
                        Alpine.initTree(host)
                        const height = host.getBoundingClientRect().height
                        times[slug] = performance.now() - start
                        if (height <= 0 || !host.querySelector('.dga')) throw Error('Missing sample ' + slug)
                    })
                    await Alpine.nextTick()
                }
                return times
            },
            { language, reverse },
        )
        assert.deepEqual(errors, [])
        assert.deepEqual(Object.keys(results).sort(), [...slugs].sort())
        return results
    } finally {
        await context.close()
    }
}

try {
    for (const language of ['en', 'ar']) {
        for (const theme of ['light', 'dark']) {
            const scenario = language + '-' + theme
            for (let i = -1; i < rounds; i++) {
                const variants = Object.entries({ before, after })
                if (i % 2) variants.reverse()
                for (const [version, file] of variants) {
                    const times = await measure(file, language, theme, Boolean(i % 2))
                    if (i < 0) continue
                    for (const slug of slugs) {
                        samples[version][slug] ??= {}
                        samples[version][slug][scenario] ??= []
                        samples[version][slug][scenario].push(times[slug])
                    }
                }
            }
        }
    }
    console.log(
        JSON.stringify({
            chromium: browser.version(),
            unit: 'ms',
            rounds,
            samples,
        }),
    )
} finally {
    await browser.close()
}
