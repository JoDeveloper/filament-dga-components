# Local benchmark · قياس الأداء

The [browser test](../tests/Browser/benchmark.mjs) compares the [same Filament page](../workbench/Benchmark.php) on a native panel and a full-mode DGA panel. Each renders an Arabic name field, a city select, a button and a Livewire counter. The control page must make zero package CSS or JS requests. The DGA page must load one stylesheet and one script. Both use a loopback PHP development server.

One warm-up per panel, then 5 fresh Chromium contexts per panel at 1280 × 960, alternating panels. Each cell is a rounded median. The last column is DGA minus native. The DOM timing is a browser parsing and initialization proxy. TTFB includes server, queue and transport time. Neither isolates PHP template rendering.

| Measurement | Native | DGA | Change |
|---|---:|---:|---:|
| Navigation to load (ms) | 364 | 285 | -79 |
| Time to first byte (ms) | 149 | 119 | -30 |
| Response end to DOMContentLoaded (ms) | 184 | 115 | -69 |
| Decoded HTML (bytes) | 26135 | 25746 | -389 |
| DOM elements | 71 | 74 | 3 |
| Requests through font readiness | 12 | 19 | 7 |
| Livewire POST body (bytes) | 1469 | 1462 | -7 |
| Click to visible update (ms) | 272 | 219 | -53 |
| Reported JS heap (bytes) | 10000000 | 10000000 | 0 |

Native load spanned 189–428 ms and DGA load spanned 212–520 ms. Click latency ranged from 245–375 ms and 128–318 ms respectively. Browser scheduling, the local server and machine load introduce substantial noise. These comparisons cannot establish a speed advantage or production capacity. The Chromium heap reading is coarse and does not establish memory parity or exclude leaks.

| Distribution | Bytes | gzip bytes |
|---|---:|---:|
| Scoped CSS | 373577 | 47678 |
| Alpine extensions | 43961 | 14610 |
| 9 WOFF2 subsets, complete distribution | 272076 | Already compressed |

The package moved font data out of the CSS into separately cacheable files. Only the subsets needed for rendered content should load. Additional requests come from the two package assets and local font selection. The package registers assets on request and the control panel is checked for leakage. Interactive Alpine instances are initialized for mounted markup. The browser loads a single extension bundle per enabled panel. Large controls are not separately code-split.

Use native paginated tables for large data sets, avoid serializing unnecessary records in Livewire state, preload relations and measure real authenticated flows with production caching. Repeat with `npm run benchmark` followed by `node scripts/performance.mjs`. Inspect `test-results/benchmark.json` for all raw samples.

تعرض الجداول وسيط خمس محاولات لكل لوحة بعد تجربة إحماء. تشمل الطلبات الإضافية ملفات الأنماط والبرمجة والخطوط المحلية. يتأثر الزمن بأداء الخادم المحلي، لذلك يجب تكرار القياس ببيانات التطبيق وإعدادات الإنتاج قبل تقدير السعة.
