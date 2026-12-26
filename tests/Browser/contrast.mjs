import assert from 'node:assert/strict'

// DGA-1-2-4-203, §1.4.3 (p. 43), includes placeholder text. Test each
// foreground over its actual painted ancestors rather than a nominal theme.
const roles = {
    command: ['.ddga-command__input', '::placeholder', 'var(--ddga-gray-400)'],
    dropdown: ['.ddga-dropdown__placeholder', null, 'color-mix(in srgb, white, var(--ddga-gray-950))'],
    'search-box': ['input[type=search]', '::placeholder', 'color-mix(in srgb, white, var(--ddga-gray-950))'],
    select: [
        '.ddga-select-trigger[data-placeholder] > span:first-child',
        null,
        'color-mix(in srgb, white, var(--ddga-gray-950))',
    ],
    sidebar: ['a.ddga-sidebar__menu-button[data-active=true]', null, 'var(--ddga-sa-700)'],
    slider: ['.ddga-slider__value', null, 'var(--ddga-alpha-white-70)'],
}

export function inspectText(node, pseudo) {
    const canvas = document.createElement('canvas')
    canvas.width = canvas.height = 1
    const ctx = canvas.getContext('2d', { willReadFrequently: true })
    // Resolve both legacy rgb() and CSS Color 4 color spaces to sRGB.
    function channels(value) {
        ctx.clearRect(0, 0, 1, 1)
        ctx.fillStyle = value
        ctx.fillRect(0, 0, 1, 1)
        const [r, g, b, a] = ctx.getImageData(0, 0, 1, 1).data
        return [r, g, b, a / 255]
    }
    const over = ([r, g, b, a], base) => [r, g, b].map((c, i) => c * a + base[i] * (1 - a))
    const luminance = (rgb) =>
        rgb.reduce((y, c, i) => {
            const value = c / 255
            return (
                y +
                [0.2126, 0.7152, 0.0722][i] *
                    (value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4)
            )
        }, 0)
    let bg = [255, 255, 255]
    const layers = []
    for (let el = node; el; el = el.parentElement) {
        const style = getComputedStyle(el)
        if (style.opacity !== '1' || style.backgroundImage !== 'none') {
            throw new Error('Measure complex compositing manually for ' + el.tagName + ' ' + el.className)
        }
        const color = channels(style.backgroundColor)
        layers.unshift(color)
        if (color[3] === 1) break
    }
    for (const layer of layers) bg = over(layer, bg)
    const style = getComputedStyle(node, pseudo)
    const text = channels(style.color)
    if (pseudo) text[3] *= Number(style.opacity)
    const fg = over(text, bg)
    const [lo, hi] = [luminance(bg), luminance(fg)].sort((a, b) => a - b)
    return { fg: fg.map(Math.round), bg: bg.map(Math.round), ratio: (hi + 0.05) / (lo + 0.05) }
}

async function readRole(page, id) {
    const [selector, pseudo] = roles[id]
    const target = page.locator('[data-case="' + id + '"] ' + selector)
    if (id === 'sidebar' && page.viewportSize().width < 768) {
        assert.equal(await target.isVisible(), false, 'Mobile sidebar should be closed')
        return null
    }
    assert.equal(await target.count(), 1, 'Expected one ' + id + ' target')
    assert(await target.isVisible(), 'Hidden target ' + id)
    return target.evaluate(inspectText, pseudo)
}

// Compare an untouched reference first. The companion capture may change only
// a measured, failing foreground on the reference page. No actual styles,
// background, shapes, typography, cropping or pixel thresholds are changed.
export async function measureRoles(pages, name) {
    const rows = []
    for (const id of Object.keys(roles)) {
        const [reference, actual] = await Promise.all(pages.map((page) => readRole(page, id)))
        if (!reference && !actual) continue
        assert.deepEqual(actual.bg, reference.bg, name + ' ' + id + ' different backgrounds')
        assert(actual.ratio >= 4.5, name + ' ' + id + ' failed DGA text contrast at ' + actual.ratio)
        rows.push({ id, name, reference, actual })
    }
    return rows
}

export async function standardizeReference(page, rows) {
    const failed = rows.filter((r) => r.reference.ratio < 4.5)
    if (!failed.length) return null
    const content = failed
        .map(({ id }) => {
            const [selector, pseudo, foreground] = roles[id]
            return '[data-case="' + id + '"] ' + selector + (pseudo || '') + '{color:' + foreground + '}'
        })
        .join('\n')
    const correction = await page.addStyleTag({ content })
    for (const row of failed) {
        row.adjusted = await readRole(page, row.id)
        assert(row.adjusted.ratio >= 4.5, 'Expected an AA reference for ' + row.id)
        assert.deepEqual(row.adjusted.fg, row.actual.fg, 'Unexpected ' + row.id + ' foreground')
        assert.deepEqual(row.adjusted.bg, row.reference.bg)
    }
    return correction
}
