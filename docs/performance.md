# Performance

[Documentation](README.md) / [Architecture](architecture.md) / [Verification](migration-progress.md) / [العربية](performance.ar.md)

See [before-and-after results for all 70 components](component-performance.md) for individual Blade, Filament and Chromium timings and large-list benchmarks.

The full DGA panel requests the component stylesheet and JavaScript, the native panel theme stylesheet and chart helper, plus the local font subsets it uses. The native control panel makes zero package asset requests. The [browser benchmark](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/benchmark.mjs) checks both conditions.

## Download size

| Asset | Bytes | gzip bytes |
| --- | ---: | ---: |
| Component CSS | 372741 | 47542 |
| Component JavaScript | 45082 | 15003 |
| Panel theme CSS | 147231 | 15991 |
| Panel chart helper | 2252 | 1097 |
| 9 WOFF2 subsets | 272076 | — |

WOFF2 files are already compressed and cached separately. The component script initializes DGA controls, and the panel helper adds localized values beneath supported native charts.

## Local measurements

The [test page](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Benchmark.php) has an Arabic name field, a city selector, a button and a Livewire counter. The DGA panel runs in full mode. Both panels use the same local development server.

Values are medians of 5 runs per panel. **Δ** is the DGA median minus the native median. Requests include font loading. HTML is the decoded size. POST measures the Livewire request body. Update time runs from the click until the change is visible.

| Metric | Native | DGA | Δ |
| --- | ---: | ---: | ---: |
| Load (ms) | 107 | 111 | 4 |
| TTFB (ms) | 26 | 27 | 1 |
| DOM interval (ms) | 78 | 70 | -8 |
| HTML (bytes) | 26141 | 26342 | 201 |
| DOM elements | 71 | 77 | 6 |
| Requests | 12 | 21 | 9 |
| POST (bytes) | 1470 | 1463 | -7 |
| Update (ms) | 126 | 109 | -17 |

> Use these figures to investigate a change in your environment. Local server load and browser scheduling affect every run. The results cannot predict production capacity.

<details>
<summary>Measurement method and variability</summary>

After one warm-up per panel, the test alternates panels in fresh Chromium contexts at 1280 × 960.

- **Page load** ranged from 91–115 ms for native and 89–122 ms for DGA.
- **Click latency** ranged from 119–241 ms for native and 104–112 ms for DGA.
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
