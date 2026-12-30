import { readFileSync, writeFileSync, readdirSync, statSync } from 'node:fs'
import { gzipSync } from 'node:zlib'
import assert from 'node:assert/strict'

const { result, samples } = JSON.parse(readFileSync('test-results/benchmark.json'))
const { runs, assets, native, dga } = result
const assetLabels = {
    'filament-dga.css': ['Component CSS', 'CSS المكوّنات'],
    'filament-dga.js': ['Component JavaScript', 'JavaScript للمكوّنات'],
    'filament-dga-panel.css': ['Panel theme CSS', 'CSS سمة اللوحة'],
    'filament-dga-panel.js': ['Panel chart helper', 'مساعد الرسوم البيانية للوحة'],
}
for (const name of Object.keys(assetLabels)) {
    const contents = readFileSync('dist/' + name)
    assert.equal(assets[name].raw, contents.length, 'Repeat benchmark after an asset build')
    assert.equal(assets[name].gzip, gzipSync(contents).length)
}
const assetRows = (language) =>
    Object.entries(assetLabels)
        .map(([name, labels]) => '| ' + labels[language] + ' | ' + assets[name].raw + ' | ' + assets[name].gzip + ' |')
        .join('\n')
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
const arabicMetrics = {
    loadMs: 'التحميل (مللي ثانية)',
    ttfbMs: 'الاستجابة الأولى (مللي ثانية)',
    domMs: 'فاصل DOM (مللي ثانية)',
    htmlBytes: 'HTML (بايت)',
    nodes: 'عناصر DOM',
    requests: 'الطلبات',
    wireBytes: 'POST (بايت)',
    clickMs: 'التحديث (مللي ثانية)',
}
const arabicRows = Object.entries(arabicMetrics)
    .map(
        ([key, label]) =>
            '| ' + label + ' | ' + native[key] + ' | ' + dga[key] + ' | ' + (dga[key] - native[key]) + ' |',
    )
    .join('\n')

const english = `# Performance

[Documentation](README.md) / [Architecture](architecture.md) / [Verification](migration-progress.md) / [العربية](performance.ar.md)

See [before-and-after results for all 70 components](component-performance.md) for individual Blade, Filament and Chromium timings and large-list benchmarks.

The full DGA panel requests the component stylesheet and JavaScript, the native panel theme stylesheet and chart helper, plus the local font subsets it uses. The native control panel makes zero package asset requests. The [browser benchmark](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/benchmark.mjs) checks both conditions.

## Download size

| Asset | Bytes | gzip bytes |
| --- | ---: | ---: |
${assetRows(0)}
| ${fonts.length} WOFF2 subsets | ${fontSize} | — |

WOFF2 files are already compressed and cached separately. The component script initializes DGA controls, and the panel helper adds localized values beneath supported native charts.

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

`

const arabic = `<div dir="rtl" lang="ar">

# الأداء

[التوثيق](README.ar.md) / [بنية الحزمة](architecture.ar.md) / [تقرير التحقق](migration-progress.ar.md) / [English](performance.md)

اطّلع على [نتائج المكوّنات السبعين قبل التحسين وبعده](component-performance.ar.md) لمراجعة أزمنة كل مكوّن في Blade وFilament وChromium واختبارات القوائم الكبيرة.

تطلب لوحة DGA الكاملة ملف تنسيق وبرمجيات المكوّنات، وملف تنسيق سمة اللوحة ومساعد الرسوم البيانية، إضافة إلى أجزاء الخطوط المحلية التي تحتاج إليها. لا تطلب لوحة المقارنة التي تستخدم Filament وحده أي ملفات من الحزمة. يتحقّق [اختبار الأداء في المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/benchmark.mjs) من الحالتين.

<a id="download-size"></a>

## حجم التنزيل

| الأصل | بايت | بايت بعد gzip |
| --- | ---: | ---: |
${assetRows(1)}
| ${fonts.length} أجزاء WOFF2 | ${fontSize} | — |

ملفات WOFF2 مضغوطة أصلًا وتُخزّن مؤقتًا بصورة مستقلة. يهيّئ ملف المكوّنات عناصر DGA، ويضيف مساعد اللوحة قيمًا محلية أسفل الرسوم البيانية الأصلية المدعومة.

<a id="local-measurements"></a>

## القياسات المحلية

تحتوي [صفحة الاختبار](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Benchmark.php) على حقل اسم عربي وقائمة مدن وزر وعداد Livewire. تعمل لوحة DGA في الوضع الكامل، وتستخدم اللوحتان خادم التطوير المحلي نفسه.

القيم هي الوسيط لعدد ${runs} تجارب لكل لوحة. يساوي **Δ** وسيط DGA ناقص وسيط Filament الأصلي. تشمل الطلبات تحميل الخطوط، ويمثل HTML الحجم بعد فك الترميز، ويقيس POST حجم جسم طلب Livewire، ويقيس التحديث الزمن من النقر حتى ظهور التغيير.

| القياس | الأصلي | DGA | Δ |
| --- | ---: | ---: | ---: |
${arabicRows}

> استخدم هذه الأرقام لمقارنة تغيير في بيئتك. يؤثر حمل الخادم المحلي وجدولة المتصفح في كل تجربة، لذلك لا تتنبأ النتائج بسعة الإنتاج.

<details>
<summary>طريقة القياس والتباين</summary>

بعد تجربة إحماء واحدة لكل لوحة، تتناوب الاختبارات بين اللوحتين في سياقات Chromium جديدة بعرض 1280 وارتفاع 960 بكسل.

- تراوح **زمن تحميل الصفحة** بين ${range('native', 'loadMs')} مللي ثانية للوحة الأصلية وبين ${range('dga', 'loadMs')} مللي ثانية للوحة DGA.
- تراوح **زمن استجابة النقر** بين ${range('native', 'clickMs')} مللي ثانية للوحة الأصلية وبين ${range('dga', 'clickMs')} مللي ثانية للوحة DGA.
- يشمل **الزمن حتى أول بايت** معالجة الخادم والانتظار والنقل. ويشمل فاصل DOM التحليل والتهيئة، ولا يعزل أي منهما زمن تركيب القوالب.
- بلغ حجم **ذاكرة JavaScript** ${native.heapBytes} بايت للوحة الأصلية و${dga.heapBytes} بايت للوحة DGA. هذه قراءة تقريبية من Chromium ولا تستبعد تسرب الذاكرة.

</details>

<a id="repeat-the-benchmark"></a>

## إعادة تشغيل الاختبار

شغّل [بيئة التطوير المحلية](../CONTRIBUTING.ar.md#set-up-the-workbench)، وانتظر انتهاء الاختبارات الأخرى، ثم نفّذ الأوامر الآتية من جذر المستودع.

<div dir="ltr">

\`\`\`sh
npm run benchmark
node scripts/performance.mjs
\`\`\`

</div>

افحص العينات الخام في \`test-results/benchmark.json\`. في الإنتاج، قِس مسارات الاستخدام التي تتطلب تسجيل الدخول مع تفعيل التخزين المؤقت. قسّم الجداول الكبيرة إلى صفحات، وحمّل العلاقات مسبقًا، وأبقِ السجلات غير المستخدمة خارج حالة Livewire.

</div>
`

writeFileSync('docs/performance.md', english.trimEnd() + '\n')
writeFileSync('docs/performance.ar.md', arabic.trimEnd() + '\n')
