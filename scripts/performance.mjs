import { readFileSync, writeFileSync, readdirSync, statSync } from 'node:fs'
import { gzipSync } from 'node:zlib'
import assert from 'node:assert/strict'

const { result, samples } = JSON.parse(readFileSync('test-results/benchmark.json'))
const { runs, assets, native, dga } = result
for (const ext of ['css', 'js']) {
    const contents = readFileSync('dist/filament-dga.' + ext)
    assert.equal(assets[ext].raw, contents.length, 'Repeat benchmark after an asset build')
    assert.equal(assets[ext].gzip, gzipSync(contents).length)
}
const fonts = readdirSync('dist/fonts').filter((file) => file.endsWith('.woff2'))
const fontSize = fonts.reduce((n, file) => n + statSync('dist/fonts/' + file).size, 0)
const range = (name, key) => {
    const values = samples[name].map((row) => Math.round(row[key]))
    assert.equal(values.length, runs)
    return Math.min(...values) + '–' + Math.max(...values)
}
const metrics = {
    loadMs: 'Navigation to load (ms)',
    ttfbMs: 'Time to first byte (ms)',
    domMs: 'Response end to DOMContentLoaded (ms)',
    htmlBytes: 'Decoded HTML (bytes)',
    nodes: 'DOM elements',
    requests: 'Requests through font readiness',
    wireBytes: 'Livewire POST body (bytes)',
    clickMs: 'Click to visible update (ms)',
    heapBytes: 'Reported JS heap (bytes)',
}
const rows = Object.entries(metrics)
    .map(
        ([key, label]) =>
            '| ' + label + ' | ' + native[key] + ' | ' + dga[key] + ' | ' + (dga[key] - native[key]) + ' |',
    )
    .join('\n')
writeFileSync(
    'docs/performance.md',
    `# Local benchmark · قياس الأداء

The [browser test](../tests/Browser/benchmark.mjs) compares the [same Filament page](../workbench/Benchmark.php) on a native panel and a full-mode DGA panel. Each renders an Arabic name field, a city select, a button and a Livewire counter. The control page must make zero package CSS or JS requests. The DGA page must load one stylesheet and one script. Both use a loopback PHP development server.

One warm-up per panel, then ${runs} fresh Chromium contexts per panel at 1280 × 960, alternating panels. Each cell is a rounded median. The last column is DGA minus native. The DOM timing is a browser parsing and initialization proxy. TTFB includes server, queue and transport time. Neither isolates PHP template rendering.

| Measurement | Native | DGA | Change |
|---|---:|---:|---:|
${rows}

Native load spanned ${range('native', 'loadMs')} ms and DGA load spanned ${range('dga', 'loadMs')} ms. Click latency ranged from ${range('native', 'clickMs')} ms and ${range('dga', 'clickMs')} ms respectively. Browser scheduling, the local server and machine load introduce substantial noise. These comparisons cannot establish a speed advantage or production capacity. The Chromium heap reading is coarse and does not establish memory parity or exclude leaks.

| Distribution | Bytes | gzip bytes |
|---|---:|---:|
| Scoped CSS | ${assets.css.raw} | ${assets.css.gzip} |
| Alpine extensions | ${assets.js.raw} | ${assets.js.gzip} |
| ${fonts.length} WOFF2 subsets, complete distribution | ${fontSize} | Already compressed |

The package moved font data out of the CSS into separately cacheable files. Only the subsets needed for rendered content should load. Additional requests come from the two package assets and local font selection. The package registers assets on request and the control panel is checked for leakage. Interactive Alpine instances are initialized for mounted markup. The browser loads a single extension bundle per enabled panel. Large controls are not separately code-split.

Use native paginated tables for large data sets, avoid serializing unnecessary records in Livewire state, preload relations and measure real authenticated flows with production caching. Repeat with \`npm run benchmark\` followed by \`node scripts/performance.mjs\`. Inspect \`test-results/benchmark.json\` for all raw samples.

تعرض الجداول وسيط خمس محاولات لكل لوحة بعد تجربة إحماء. تشمل الطلبات الإضافية ملفات الأنماط والبرمجة والخطوط المحلية. يتأثر الزمن بأداء الخادم المحلي، لذلك يجب تكرار القياس ببيانات التطبيق وإعدادات الإنتاج قبل تقدير السعة.
`,
)
