import assert from 'node:assert/strict'
import { resolve } from 'node:path'
import { pathToFileURL } from 'node:url'
import { chromium } from 'playwright'

const baseline = process.argv[2]
assert.ok(baseline, 'Pass a baseline checkout containing resources/js and dist')
const roots = { before: baseline, after: '.' }
const samples = { before: {}, after: {} }
const calendar = {}
for (const [version, path] of Object.entries(roots)) {
    calendar[version] = (await import(pathToFileURL(resolve(path, 'resources/js/calendar.js')))).calendar
}

function picker(factory, system, range, lang) {
    const value = range ? { from: '2026-12-20', to: '2026-12-24' } : '2026-12-20'
    const field = factory(value, range, system, '2020-01-01', '2030-12-31', true)
    field.$root = { closest: () => ({ lang }) }
    field.$dispatch = () => {}
    field.init()
    field.render(Date.parse('2026-12-20'))
    return field
}

// Verify successive changes, including same-month focus, new years and calendar switches.
for (const lang of ['en', 'ar']) {
    for (const system of ['gregory', 'hijri']) {
        const fields = Object.values(calendar).map((create) => picker(create, system, true, lang))
        for (const date of ['2026-12-21', '2027-01-02', '2020-02-29', '2019-12-21', '2031-01-01']) {
            for (const field of fields) {
                field.render(Date.parse(date))
            }
            assert.deepEqual(...fields.map((field) => JSON.parse(JSON.stringify(field))))
            for (const field of fields) field.switchCalendar(field.hijri ? 'gregorian' : 'hijri')
            assert.deepEqual(...fields.map((field) => JSON.parse(JSON.stringify(field))))
        }
    }
}

const options = Array.from(
    { length: 2000 },
    (_, i) =>
        `<div role="option" id="item-${i}" data-value="id-${i}" data-keywords='["keyword-${i}","service-${i % 17}"]'>Service ${i}</div>`,
).join('')
const rows = Array.from(
    { length: 5000 },
    (_, i) => `<tr><td>${(i * 7919) % 100000}</td><td>Request ${i}</td><td>Region ${i % 17}</td></tr>`,
).join('')
const fixture = `<!doctype html><html lang="en"><body>
<div x-data="dgaCommand"><div x-ref="command" data-filter="1">
<input x-ref="input" x-on:input="findCommands($el.value,null,false,true)">
<div x-ref="list">${options}</div></div></div>
<table x-data="dgaNavigation"><thead><tr><th aria-sort="none">
<button data-column="id" x-on:click="sortColumn($el)">ID<span data-active="false"></span></button>
</th></tr></thead><tbody>${rows}</tbody></table></body></html>`

const browser = await chromium.launch()
async function measure(path) {
    const page = await browser.newPage()
    const errors = []
    page.on('pageerror', (error) => errors.push(error.message))
    try {
        await page.setContent(fixture)
        await page.addScriptTag({
            path: resolve(path, 'dist/filament-dga.js'),
        })
        await page.addScriptTag({
            path: 'node_modules/alpinejs/dist/cdn.min.js',
        })
        const result = await page.evaluate(async () => {
            await window.Alpine.nextTick()
            const input = document.querySelector('input')
            const button = document.querySelector('button')
            const table = document.querySelector('tbody')
            const command = [],
                sort = [],
                matches = []
            for (let i = 0; i < 80; i++) {
                input.value = i % 3 ? 'service-' + (i % 17) : 'keyword-' + (i + 400)
                const start = performance.now()
                input.dispatchEvent(new Event('input', { bubbles: true }))
                if (i >= 4) command.push(performance.now() - start)
                const visible = document.querySelectorAll('[role=option]:not([hidden])')
                if (!visible.length) throw Error('Missing search results')
                matches.push([...visible].map((node) => node.id))
            }
            for (let i = 0; i < 10; i++) {
                const start = performance.now()
                button.click()
                if (i >= 2) sort.push(performance.now() - start)
                const values = Array.from(table.rows, (row) => Number(row.cells[0].textContent))
                const direction = i % 2 ? -1 : 1
                if (
                    button.closest('th').ariaSort !== (direction === 1 ? 'ascending' : 'descending') ||
                    values.some((value, j) => j && direction * (value - values[j - 1]) < 0)
                ) {
                    throw Error('Incorrect sort order')
                }
            }
            return { command, sort, matches }
        })
        assert.deepEqual(errors, [])
        return result
    } finally {
        await page.close()
    }
}

try {
    let expected
    for (const version of ['before', 'after', 'after', 'before']) {
        const { command, sort, matches } = await measure(roots[version])
        expected ??= matches
        assert.deepEqual(matches, expected)
        const sample = samples[version]
        for (const [key, values] of Object.entries({ command, sort })) {
            sample[key] ??= []
            sample[key].push(...values)
        }
    }
} finally {
    await browser.close()
}

// Time computation only, independent of DOM scheduling and painting.
for (const kind of ['gregory', 'hijri', 'range']) {
    for (let round = -1; round < 6; round++) {
        const versions = Object.keys(calendar)
        if (round % 2) versions.reverse()
        for (const version of versions) {
            const field = picker(
                calendar[version],
                kind === 'hijri' ? kind : 'gregory',
                kind === 'range',
                'en',
            )
            // Use the field's own calendar year, keeping Hijri jumps within the same ISO bounds.
            const year = field.year - 1
            const start = performance.now()
            for (let i = 0; i < 250; i++) {
                field.step(i % 2 ? 1 : -1)
                field.jump(year + (i % 4), (i % 12) + 1)
            }
            const elapsed = performance.now() - start
            assert.equal(field.year, year + (249 % 4))
            assert.equal(field.month, (249 % 12) + 1)
            samples[version][kind] ??= []
            if (round >= 0) samples[version][kind].push(elapsed)
        }
    }
}
console.log(JSON.stringify({ unit: 'ms', samples }))
