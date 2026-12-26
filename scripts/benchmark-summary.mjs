import assert from 'node:assert/strict'
import { readFileSync, readdirSync } from 'node:fs'
import { join } from 'node:path'

const directory = process.argv[2] || 'test-results/components'
const read = (name) => JSON.parse(readFileSync(join(directory, name)))
const browser = read('browser.json').samples
const interaction = read('interaction.json').samples
const slugs = Object.keys(JSON.parse(readFileSync('resources/catalog.json')))
const summary = {}

function median(values) {
    assert.ok(values.length && values.every(Number.isFinite), 'Missing or invalid measurements')
    values.sort((a, b) => a - b)
    const i = Math.floor(values.length / 2)
    return values.length % 2 ? values[i] : (values[i - 1] + values[i]) / 2
}

for (const version of ['before', 'after']) {
    const runs = readdirSync(directory)
        .filter((file) => file.startsWith(version + '-') && file.endsWith('.json'))
        .map(read)
    assert.ok(runs.length, 'Missing PHP measurements for ' + version)
    for (const { samples, unit } of runs) {
        assert.equal(unit, 'us')
        assert.deepEqual(Object.keys(samples).sort(), [...slugs].sort())
    }
    const components = {}
    const totals = { blade: 0, filament: 0, browser: 0 }
    for (const slug of slugs) {
        const row = (components[slug] = {})
        for (const metric of ['blade', 'filament']) {
            row[metric] =
                median(
                    runs.flatMap(({ samples }) => [...samples[slug].en[metric], ...samples[slug].ar[metric]]),
                ) / 1000
        }
        row.browser = median(Object.values(browser[version][slug]).flat())
        for (const key of Object.keys(totals)) totals[key] += row[key]
    }
    const large = {}
    for (const slug of Object.keys(runs[0].large)) {
        large[slug] = median(runs.flatMap((run) => run.large[slug])) / 1000
    }
    const actions = {}
    for (const [key, values] of Object.entries(interaction[version])) actions[key] = median(values)
    summary[version] = { totals, large, actions, components }
}
console.log(JSON.stringify({ unit: 'ms', ...summary }, null, 2))
