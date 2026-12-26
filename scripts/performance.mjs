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
    loadMs: 'Load (ms)',
    ttfbMs: 'TTFB (ms)',
    domMs: 'DOM interval (ms)',
    htmlBytes: 'HTML (bytes)',
    nodes: 'DOM elements',
    requests: 'Requests',
    wireBytes: 'POST (bytes)',
    clickMs: 'Update (ms)',
}
const rows = Object.entries(metrics)
    .map(
        ([key, label]) =>
            '| ' + label + ' | ' + native[key] + ' | ' + dga[key] + ' | ' + (dga[key] - native[key]) + ' |',
    )
    .join('\n')
writeFileSync(
    'docs/performance.md',
    `# Performance

[Documentation](README.md) / [Architecture](architecture.md) / [Verification](migration-progress.md)

An enabled panel requests one stylesheet, one Alpine extension bundle and the local font subsets it uses. The native control panel makes zero package asset requests. The [browser benchmark](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/benchmark.mjs) checks both conditions.

## Download size

| Asset | Bytes | gzip bytes |
| --- | ---: | ---: |
| Scoped CSS | ${assets.css.raw} | ${assets.css.gzip} |
| Alpine extensions | ${assets.js.raw} | ${assets.js.gzip} |
| ${fonts.length} WOFF2 subsets | ${fontSize} | — |

WOFF2 files are already compressed and cached separately. Alpine initializes controls when their markup mounts. All interactive controls share one script.

## Local measurements

The [test page](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Benchmark.php) has an Arabic name field, a city selector, a button and a Livewire counter. The DGA panel runs in full mode. Both panels use the same local development server.

Values are medians of ${runs} runs per panel. **Δ** is the DGA median minus the native median. Requests include font loading. HTML is the decoded size. POST measures the Livewire request body. Update time runs from the click until the change is visible.

| Metric | Native | DGA | Δ |
| --- | ---: | ---: | ---: |
${rows}

> Use these figures to investigate a change in your environment. Local server load and browser scheduling affect every run. The results cannot predict production capacity.

<details>
<summary>Measurement method and variability</summary>

After one warm-up per panel, the test alternates panels in fresh Chromium contexts at 1280 × 960.

- **Page load** ranged from ${range('native', 'loadMs')} ms for native and ${range('dga', 'loadMs')} ms for DGA.
- **Click latency** ranged from ${range('native', 'clickMs')} ms for native and ${range('dga', 'clickMs')} ms for DGA.
- **Time to first byte** includes server processing, queueing and transport. The DOM interval includes parsing and initialization. Neither isolates template rendering.
- **JavaScript heap** was ${native.heapBytes} bytes for native and ${dga.heapBytes} bytes for DGA. This coarse Chromium reading cannot rule out memory leaks.

</details>

## Repeat the benchmark

Start the [workbench](../CONTRIBUTING.md#set-up-the-workbench) and let other test runs finish. Run these commands from the repository root.

\`\`\`sh
npm run benchmark
node scripts/performance.mjs
\`\`\`

Inspect \`test-results/benchmark.json\` for raw samples. In production, profile authenticated flows with caches enabled. Paginate large tables, preload relationships and keep unused records out of Livewire state.

<details>
<summary>العربية</summary>

تحمّل اللوحة ملف تنسيق وملف برمجة واحدًا وأجزاء الخطوط المحلية التي تحتاج إليها. يقارن الجدول وسيط ${runs} محاولات لكل لوحة بعد تجربة إحماء.

تتأثر الأزمنة بحمل الخادم المحلي والمتصفح. قبل تقدير السعة، اختبر مسارات المستخدم الفعلية مع تشغيل التخزين المؤقت، وقسّم الجداول الكبيرة إلى صفحات، وقلّل البيانات المرسلة عبر Livewire.

</details>
`,
)
