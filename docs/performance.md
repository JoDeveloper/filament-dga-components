# Performance

[Documentation](README.md) / [Architecture](architecture.md) / [Verification](migration-progress.md)

An enabled panel requests one stylesheet, one Alpine extension bundle and the local font subsets it uses. The native control panel makes zero package asset requests. The [browser benchmark](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/benchmark.mjs) checks both conditions.

## Download size

| Asset | Bytes | gzip bytes |
| --- | ---: | ---: |
| Scoped CSS | 373577 | 47678 |
| Alpine extensions | 43961 | 14610 |
| 9 WOFF2 subsets | 272076 | — |

WOFF2 files are already compressed and cached separately. Alpine initializes controls when their markup mounts. All interactive controls share one script.

## Local measurements

The [test page](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Benchmark.php) has an Arabic name field, a city selector, a button and a Livewire counter. The DGA panel runs in full mode. Both panels use the same local development server.

Values are medians of 5 runs per panel. **Δ** is the DGA median minus the native median. Requests include font loading. HTML is the decoded size. POST measures the Livewire request body. Update time runs from the click until the change is visible.

| Metric | Native | DGA | Δ |
| --- | ---: | ---: | ---: |
| Load (ms) | 364 | 285 | -79 |
| TTFB (ms) | 149 | 119 | -30 |
| DOM interval (ms) | 184 | 115 | -69 |
| HTML (bytes) | 26135 | 25746 | -389 |
| DOM elements | 71 | 74 | 3 |
| Requests | 12 | 19 | 7 |
| POST (bytes) | 1469 | 1462 | -7 |
| Update (ms) | 272 | 219 | -53 |

> Use these figures to investigate a change in your environment. Local server load and browser scheduling affect every run. The results cannot predict production capacity.

<details>
<summary>Measurement method and variability</summary>

After one warm-up per panel, the test alternates panels in fresh Chromium contexts at 1280 × 960.

- **Page load** ranged from 189–428 ms for native and 212–520 ms for DGA.
- **Click latency** ranged from 245–375 ms for native and 128–318 ms for DGA.
- **Time to first byte** includes server processing, queueing and transport. The DOM interval includes parsing and initialization. Neither isolates template rendering.
- **JavaScript heap** was 10000000 bytes for native and 10000000 bytes for DGA. This coarse Chromium reading cannot rule out memory leaks.

</details>

## Repeat the benchmark

Start the [workbench](../CONTRIBUTING.md#set-up-the-workbench) and let other test runs finish. Run these commands from the repository root.

```sh
npm run benchmark
node scripts/performance.mjs
```

Inspect `test-results/benchmark.json` for raw samples. In production, profile authenticated flows with caches enabled. Paginate large tables, preload relationships and keep unused records out of Livewire state.

<details>
<summary>العربية</summary>

تحمّل اللوحة ملف تنسيق وملف برمجة واحدًا وأجزاء الخطوط المحلية التي تحتاج إليها. يقارن الجدول وسيط 5 محاولات لكل لوحة بعد تجربة إحماء.

تتأثر الأزمنة بحمل الخادم المحلي والمتصفح. قبل تقدير السعة، اختبر مسارات المستخدم الفعلية مع تشغيل التخزين المؤقت، وقسّم الجداول الكبيرة إلى صفحات، وقلّل البيانات المرسلة عبر Livewire.

</details>
