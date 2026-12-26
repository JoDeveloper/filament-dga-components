import { launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'
import { existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import assert from 'node:assert/strict'
const catalog = JSON.parse(readFileSync('resources/catalog.json'))
const verification = JSON.parse(readFileSync('workbench/resources/verification.json'))
const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const output = process.env.GALLERY_OUTPUT || 'test-results/gallery'
mkdirSync(output, { recursive: true })
const results = []
const paths = (process.env.ITEMS || '').split(',').filter(Boolean)
const modes = process.env.QUICK
    ? [['ar', 'light', 1280]]
    : [
          ['ar', 'light', 375],
          ['en', 'dark', 1280],
          ['ar', 'dark', 768],
          ['en', 'light', 1440],
      ]
try {
    async function inspectMode([lang, mode, width]) {
        const context = await browser.newContext({
            viewport: { width, height: 960 },
            locale: lang,
            reducedMotion: 'reduce',
            colorScheme: mode,
        })
        const page = await context.newPage()
        // Parallel screenshots can span multiple rendering frames on busy CI hosts.
        page.setDefaultTimeout(15000)
        page.setDefaultNavigationTimeout(30000)
        let errors = []
        page.on('pageerror', (e) => errors.push(e.message))
        page.on('console', (msg) => {
            if (['error', 'warning'].includes(msg.type())) errors.push(msg.text().slice(0, 400))
        })
        page.on('response', (r) => {
            if (!r.ok() && r.status() >= 400) errors.push(r.status() + ' ' + r.url())
        })
        for (const item of paths.length ? paths : Object.keys(catalog)) {
            const row = { lang, mode, width, item }
            errors = []
            try {
                const response = await page.goto(base + '/dga/gallery?lang=' + lang + '&item=' + item)
                assert.equal(response.status(), 200)
                const scope = page.locator('.stage')
                await scope.waitFor()
                await page.evaluate(() => document.fonts.ready)
                const toggle = page.locator('.library-head [aria-pressed]')
                if ((await toggle.getAttribute('aria-pressed')) !== String(mode === 'dark'))
                    await toggle.click()
                await page.waitForFunction(
                    (m) => document.documentElement.classList.contains('dark') === (m === 'dark'),
                    mode,
                )
                const metrics = await scope.evaluate((el) => ({
                    direction: getComputedStyle(el).direction,
                    count: [...el.querySelectorAll('[data-preview]')].map(
                        (section) => section.children.length,
                    ),
                    overflow: document.documentElement.scrollWidth - innerWidth,
                    duplicates: [...document.querySelectorAll('[id]')]
                        .map((n) => n.id)
                        .filter((id, i, a) => id && a.indexOf(id) !== i),
                    nodes: el.querySelectorAll('*').length,
                    bytes: el.closest('[wire\\:snapshot]')?.getAttribute('wire:snapshot')?.length,
                }))
                Object.assign(row, metrics)
                assert.equal(row.direction, lang === 'ar' ? 'rtl' : 'ltr')
                assert.equal(row.count.length, 2)
                assert.ok(
                    row.count.every((n) => n > 1),
                    'Preview empty',
                )
                if (
                    !process.env.QUICK ||
                    paths.length ||
                    ['button', 'table', 'text-input', 'header', 'carousel'].includes(item)
                ) {
                    await scope.screenshot({
                        path: output + '/' + item + '-' + lang + '-' + mode + '.png',
                        animations: 'disabled',
                    })
                }
                const details = page.locator('details[data-comparison="' + item + '"]')
                const evidence = verification[item]
                assert.equal(evidence.total, 20)
                await details.locator('summary').press('Enter')
                await details.locator('p').first().waitFor()
                const scores = await details.locator('p').first().locator('bdi').allTextContents()
                assert.deepEqual(scores, [evidence.original + '/20', evidence.accessible + '/20'])
                let prefix = 'test-results/catalog/' + evidence.samples[lang] + '-' + item
                if (!existsSync(prefix + '-reference.png') && evidence.contrast) {
                    prefix = 'docs/visual-evidence/' + item
                }
                const images = details.locator('img')
                row.comparisonImages = await images.count()
                if (evidence.contrast || existsSync(prefix + '-reference.png')) {
                    assert.equal(row.comparisonImages, 2)
                    for (const [index, role] of ['reference', 'actual'].entries()) {
                        const source = readFileSync(prefix + '-' + role + '.png').toString('base64')
                        const image = images.nth(index)
                        await image.scrollIntoViewIfNeeded()
                        assert(
                            await image.evaluate(async (el, src) => {
                                await el.decode()
                                return (
                                    el.src === 'data:image/png;base64,' + src && el.alt && el.naturalWidth > 0
                                )
                            }, source),
                            item + ' ' + role + ' image mismatch',
                        )
                    }
                } else {
                    assert.equal(row.comparisonImages, 0)
                    assert.equal(await details.locator('code').textContent(), 'npm run catalog')
                }
                assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1))
                if (!process.env.QUICK || process.env.AXE) {
                    const result = await new AxeBuilder({ page })
                        .include('.stage')
                        .include('details[data-comparison]')
                        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
                        .analyze()
                    row.violations = result.violations.map((v) => ({
                        id: v.id,
                        nodes: v.nodes.map((n) => [n.target, n.failureSummary]),
                    }))
                }
                if (row.overflow > 1) errors.push('Viewport overflow ' + row.overflow)
                if (row.duplicates.length) errors.push('Duplicate IDs ' + row.duplicates.join())
            } catch (e) {
                errors.push(e.message.slice(0, 300))
            }
            row.errors = [...new Set(errors)]
            results.push(row)
            if (row.errors.length || row.violations?.length)
                console.log(
                    item,
                    lang,
                    mode,
                    row.errors.slice(0, 3),
                    row.violations?.map((v) => v.id),
                )
            writeFileSync(output + '/report.json', JSON.stringify(results, null, 2))
        }
        await context.close()
        console.log(lang, mode, width, results.length)
    }
    if (process.env.DGA_GALLERY_PARALLEL === '1') {
        await Promise.all(modes.map(inspectMode))
    } else {
        for (const mode of modes) await inspectMode(mode)
    }
} finally {
    await browser.close()
}
const failures = results.filter((row) => row.errors.length || row.violations?.length)
console.log(results.length + ' inspected, ' + failures.length + ' with findings')
if (failures.length) process.exitCode = 1
