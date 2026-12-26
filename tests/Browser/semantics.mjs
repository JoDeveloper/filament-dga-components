import assert from 'node:assert/strict'
import { mkdirSync, writeFileSync } from 'node:fs'
import { launchBrowser, engine } from './engine.mjs'

// WCAG 2.2, 2.5.8. For a small control the 24 CSS px circle centered on
// its bounding box must miss other targets and other small target circles.
// Check distinct pointer targets. A wrapping label or spatial slider
// provides one action regardless of its number of inner elements.
function targetSizes() {
    const controls = document.querySelectorAll(
        'a[href],button,input,textarea,select,[role="button"],[role="menuitem"],[role="option"],[role="slider"],[role="tab"]',
    )
    const targets = new Map()
    for (const el of controls) {
        if (el.matches(':disabled,[aria-disabled=true]') || el.closest('[inert],[aria-hidden=true]')) continue
        if (!el.checkVisibility({ visibilityProperty: true })) continue
        const area = el.closest('[data-slot=slider]') || el.closest('label') || el
        if (getComputedStyle(area).pointerEvents === 'none') continue
        const rect = area.getBoundingClientRect()
        if (!rect.height || !rect.width) continue
        const name = el.closest('[data-case]').dataset.case + '/' + (el.dataset.slot || el.tagName)
        targets.set(area, {
            name,
            rect,
            x: rect.x + rect.width / 2,
            y: rect.y + rect.height / 2,
            small: rect.width < 24 || rect.height < 24,
        })
    }
    const failures = []
    const items = [...targets.values()]
    const small = items.filter((t) => t.small)
    for (const t of small) {
        for (const other of items) {
            if (other === t) continue
            const box = other.rect
            const dx = Math.max(0, box.left - t.x, t.x - box.right)
            const dy = Math.max(0, box.top - t.y, t.y - box.bottom)
            if (Math.hypot(dx, dy) < 12 || (other.small && Math.hypot(other.x - t.x, other.y - t.y) < 24)) {
                failures.push([t.name, other.name, t.rect.width, t.rect.height, Math.hypot(dx, dy)])
            }
        }
    }
    return { total: items.length, spaced: small.length, failures }
}

// Walk with actual keyboard events. Deliberately avoid a fixed tab count as
// native radio groups, date segments and platform defaults differ.
async function tabOrder(page, key) {
    // Firefox exposes a fourth native calendar button after the date segments.
    const seen = await page.evaluateHandle(
        ({ dateStops, reverse }) => {
            // Anchor both ends inside the test document. Letting focus leave
            // for browser chrome can make it re-enter at a platform-specific
            // position and skip the first or last control on a reverse walk.
            const catalog = document.querySelector('main')
            const before = document.createElement('input')
            const after = document.createElement('input')
            before.setAttribute('aria-label', 'Before catalog')
            after.setAttribute('aria-label', 'After catalog')
            catalog.before(before)
            catalog.after(after)
            const start = reverse ? after : before
            start.focus()
            return { counts: new Map(), last: null, dateStops, before, after, end: reverse ? before : after }
        },
        { dateStops: engine === 'firefox' ? 4 : 3, reverse: key === 'Shift+Tab' },
    )
    try {
        for (let index = 0; index < 200; index++) {
            await page.keyboard.press(key)
            const stop = await seen.evaluate((visited) => {
                const el = document.activeElement
                if (el === visited.end) return { done: true }
                const id = el.closest('[data-case]')?.dataset.case
                const visible =
                    el.checkVisibility({ visibilityProperty: true }) && el.getClientRects().length > 0
                const hidden = Boolean(el.closest('[aria-hidden=true],[inert]'))
                // Day, month and year are separate keyboard stops inside the
                // browser's shadow tree, all exposing the same input host.
                const count = (visited.counts.get(el) || 0) + 1
                const dateSegment =
                    el.matches('input[type=date]') && visited.last === el && count <= visited.dateStops
                const repeat = count > 1 && !dateSegment
                visited.counts.set(el, count)
                visited.last = el
                return { id, visible, hidden, repeat, count, slot: el.dataset.slot || el.tagName }
            })
            if (stop.done) {
                assert(index > 0, 'Expected a keyboard path through the catalog')
                return index
            }
            assert(stop.id && stop.visible && !stop.hidden && !stop.repeat, JSON.stringify(stop))
        }
        throw new Error('Tab did not leave the catalog')
    } finally {
        await seen.evaluate(({ before, after }) => {
            before.remove()
            after.remove()
        })
        await seen.dispose()
    }
}

const roles = [
    'button',
    'link',
    'tab',
    'textbox',
    'searchbox',
    'spinbutton',
    'checkbox',
    'switch',
    'slider',
    'option',
    'combobox',
    'radio',
    'menuitem',
    'progressbar',
]
const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const results = []
const errors = []
try {
    for (const lang of ['ar', 'en'])
        for (const mode of ['light', 'dark']) {
            const page = await browser.newPage({ reducedMotion: 'reduce', locale: lang, colorScheme: mode })
            page.on('pageerror', (e) => errors.push(e.message))
            const response = await page.goto(base + '/comparison?lang=' + lang + '&mode=' + mode)
            assert.equal(response.status(), 200)
            await page.evaluate(() => document.fonts.ready)
            await page.locator('[data-case="code-snippet"] code').waitFor()
            for (const width of [375, 1280]) {
                await page.setViewportSize({ width, height: 850 })
                await page.evaluate(
                    () =>
                        new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve))),
                )
                const main = page.locator('main')
                const names = {}
                for (const role of roles) {
                    const count = await main.getByRole(role).count()
                    const named = await main.getByRole(role, { name: /\S/ }).count()
                    names[role] = named
                    if (count !== named || !count) errors.push({ lang, mode, width, role, count, named })
                }
                const targets = await page.evaluate(targetSizes)
                assert(targets.total > 0)
                const tabs = await tabOrder(page, 'Tab')
                const reverse = await tabOrder(page, 'Shift+Tab')
                const row = { lang, mode, width, names, targets, tabs, reverse }
                if (targets.failures.length) errors.push({ lang, mode, width, failures: targets.failures })
                results.push(row)
            }
            await page.close()
        }
} finally {
    await browser.close()
}
mkdirSync('test-results', { recursive: true })
writeFileSync('test-results/semantics-' + engine + '.json', JSON.stringify({ results, errors }, null, 2))
console.log(
    engine,
    results.length,
    'samples',
    results.reduce((n, r) => n + Object.values(r.names).reduce((a, b) => a + b, 0), 0),
    'names',
    results.reduce((n, r) => n + r.targets.total, 0),
    'pointer targets',
    results.reduce((n, r) => n + r.targets.spaced, 0),
    'using spacing',
    results.reduce((n, r) => n + r.tabs + r.reverse, 0),
    'keyboard stops',
    errors.length,
    'findings',
)
assert.equal(results.length, 8)
assert.deepEqual(errors, [])
