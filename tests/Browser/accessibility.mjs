import { launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import assert from 'node:assert/strict'
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const ids = Object.keys(JSON.parse(readFileSync('resources/catalog.json')))
const results = []
const errors = []
const browser = await launchBrowser()
try {
    for (const lang of ['ar', 'en'])
        for (const mode of ['light', 'dark']) {
            const context = await browser.newContext({
                viewport: { width: 320, height: 720 },
                locale: lang,
                colorScheme: mode,
                reducedMotion: 'reduce',
            })
            const page = await context.newPage()
            page.on('pageerror', (e) => errors.push(e.message))
            const response = await page.goto(base + '/comparison?mode=' + mode + '&lang=' + lang)
            assert.equal(response.status(), 200)
            await page.evaluate(() => document.fonts.ready)
            // Remove fixture animation suppression so the actual motion preference is tested.
            await page.evaluate(() => {
                for (const style of document.querySelectorAll('style')) {
                    for (const rule of [...style.sheet.cssRules])
                        if (rule.selectorText?.includes('[data-case] *')) rule.style.cssText = ''
                }
            })
            const inspect = async (state) => {
                const cases = await page.locator('[data-case]').evaluateAll((nodes) =>
                    nodes.map((el) => {
                        const children = [...el.querySelectorAll('*')]
                        const moving = children.filter(
                            (c) =>
                                c.getClientRects().length &&
                                c
                                    .getAnimations()
                                    .some(
                                        (a) => a.playState === 'running' && a.effect.getTiming().duration > 0,
                                    ),
                        )
                        return {
                            id: el.dataset.case,
                            overflow: el.scrollWidth - el.clientWidth,
                            motion: moving.map((c) => c.getAttribute('class')),
                            visible: el.getBoundingClientRect().height > 0,
                        }
                    }),
                )
                assert.deepEqual(
                    cases.map((c) => c.id),
                    ids,
                )
                results.push(...cases.map((c) => ({ ...c, state, lang, mode })))
            }
            await inspect('reflow')
            const report = await new AxeBuilder({ page })
                .include('main')
                .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
                .analyze()
            errors.push(
                ...report.violations.map((v) => ({
                    lang,
                    mode,
                    id: v.id,
                    nodes: v.nodes.map((n) => [n.target, n.failureSummary]),
                })),
            )
            await page.addStyleTag({
                content:
                    'main,main *{line-height:1.5!important;letter-spacing:.12em!important;word-spacing:.16em!important} main p{margin-block-end:2em!important}',
            })
            await inspect('spacing')
            await page.emulateMedia({ forcedColors: 'active' })
            await inspect('forced-colors')
            await context.close()
        }
} finally {
    await browser.close()
}
const findings = results.filter((c) => c.overflow > 1 || c.motion.length || !c.visible)
mkdirSync('test-results', { recursive: true })
writeFileSync('test-results/accessibility.json', JSON.stringify({ results, findings, errors }, null, 2))
console.log(
    results.length,
    'checks',
    findings.length,
    'findings',
    errors.length,
    'errors',
    [...new Set(findings.map((r) => r.id))],
    errors.map((e) => e.id),
)
assert.equal(findings.length + errors.length, 0)
