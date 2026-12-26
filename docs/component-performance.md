# Performance of all 70 components

[Documentation](README.md) · [Panel performance](performance.md) · [العربية](component-performance.ar.md)

Compared with [v0.1.4](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.4), rendering took **10.8% less time in Blade** and **8.3% less in Filament** across the catalog. Browser initialization was effectively unchanged. Rating had the largest Blade improvement, from 0.645 to 0.241 ms, by rendering its default star once per control.

## Catalog totals

All times are in **milliseconds**. Lower is better. Each total adds the 70 individual medians for one path. A real page uses a subset of components and shares framework setup across them. These totals cannot predict page load time.

| Measurement | Before | After | Time saved |
| --- | ---: | ---: | ---: |
| Blade rendering | 18.77 | 16.74 | 10.8% |
| Filament and Livewire | 123.88 | 113.65 | 8.3% |
| Chromium initialization | 89.50 | 89.20 | 0.3% |

The JavaScript bundle grew by 235 bytes compressed, from 14,767 to 15,002 bytes. CSS and fonts stayed the same size. The package adds no new requests.

## Large lists and repeated actions

| Measurement | Before | After | Time saved |
| --- | ---: | ---: | ---: |
| Accordion · 200 items, 100 expanded | 11.07 | 2.34 | 78.8% |
| Select · 1,000 options, 500 selected | 5.41 | 2.64 | 51.3% |
| Dropdown · 1,000 options, 500 selected | 5.30 | 2.45 | 53.8% |
| Table · 3,000 rows, 1,500 selected | 27.48 | 22.45 | 18.3% |
| Structured List · 3,000 rows, 1,500 selected | 29.46 | 24.26 | 17.6% |
| Command · one search across 2,000 commands | 3.15 | 1.60 | 49.2% |
| Table · one sort of 5,000 rows | 13.80 | 11.80 | 14.5% |
| Date Picker · 500 Gregorian calendar updates | 165.04 | 117.46 | 28.8% |
| Date Picker · 500 Hijri calendar updates | 199.03 | 137.85 | 30.7% |
| Date Range Picker · 500 Gregorian calendar updates | 161.25 | 112.87 | 30.0% |

- **Blade** indexes the selected values once per render. Tables keep integer and string IDs distinct. The first five rows measure rendering with data already in memory.
- **Chromium** measures the synchronous search and sort handlers. Each build ran 152 measured searches and 16 measured sorts after warm-up. The benchmark checks matching command IDs, numeric order and the announced sort direction.
- **Node.js** measures calendar calculations separately from painting. Each result is the median of six batches of 250 month steps and 250 jumps after one warm-up. The grid rebuilds only when its month, calendar or local day changes.

## Component results

Each cell reads `before → after` in milliseconds. The browser clock advances in roughly 0.1 ms increments. Small changes in either direction can reflect scheduling or rounding. For example, Tooltip rose from 2.05 to 2.50 ms in this run. Its earlier comparison was within 0.15 ms.

**Blade** renders the standalone tag. **Filament** mounts a fresh Livewire form with one component. Notification Toast uses its native send operation. **Browser** includes HTML insertion, Alpine initialization and the first synchronous layout read in the offline demo. It excludes network time, deferred tasks and paint.

### Form inputs

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| Checkbox | `0.321 → 0.262` | `1.591 → 1.547` | `0.95 → 1.15` |
| Chip | `0.112 → 0.112` | `1.647 → 1.480` | `0.60 → 0.70` |
| DatePicker | `0.525 → 0.440` | `1.711 → 1.613` | `9.15 → 8.70` |
| DateRangePicker | `0.563 → 0.480` | `2.590 → 2.203` | `10.90 → 9.45` |
| Dropdown | `0.431 → 0.377` | `2.012 → 1.932` | `1.60 → 1.55` |
| Field | `0.260 → 0.258` | `1.756 → 1.621` | `0.60 → 0.70` |
| FileUpload | `0.622 → 0.607` | `1.844 → 1.790` | `1.60 → 1.60` |
| InputOTP | `0.259 → 0.215` | `1.600 → 1.572` | `1.60 → 1.75` |
| NumberInput | `0.332 → 0.273` | `1.658 → 1.606` | `1.15 → 1.15` |
| Radio | `0.205 → 0.163` | `1.611 → 1.566` | `0.90 → 1.00` |
| Rating | `0.645 → 0.241` | `2.643 → 1.973` | `2.00 → 2.20` |
| SearchBox | `0.499 → 0.443` | `1.587 → 1.604` | `1.10 → 1.10` |
| Select | `0.420 → 0.369` | `1.687 → 1.619` | `2.65 → 2.55` |
| Slider | `0.215 → 0.164` | `2.282 → 1.956` | `1.50 → 1.50` |
| Switch | `0.253 → 0.205` | `1.624 → 1.558` | `0.70 → 0.60` |
| TagInput | `0.331 → 0.268` | `1.868 → 1.767` | `2.65 → 2.75` |
| TextInput | `0.276 → 0.272` | `1.847 → 1.789` | `0.60 → 0.60` |
| Textarea | `0.214 → 0.170` | `1.630 → 1.561` | `0.50 → 0.50` |

### Data display

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| AspectRatio | `0.107 → 0.105` | `1.628 → 1.493` | `0.30 → 0.30` |
| Avatar | `0.112 → 0.110` | `1.675 → 1.475` | `0.30 → 0.30` |
| Card | `0.139 → 0.132` | `1.861 → 1.781` | `0.50 → 0.45` |
| CodeSnippet | `0.371 → 0.364` | `1.911 → 1.732` | `2.65 → 2.95` |
| DescriptionList | `0.115 → 0.112` | `1.804 → 1.494` | `0.50 → 0.50` |
| DigitalStamp | `0.367 → 0.323` | `1.944 → 1.707` | `1.10 → 1.15` |
| Divider | `0.109 → 0.108` | `1.615 → 1.469` | `0.30 → 0.30` |
| List | `0.117 → 0.114` | `1.645 → 1.490` | `0.30 → 0.40` |
| Metric | `0.181 → 0.166` | `1.707 → 1.539` | `0.70 → 0.70` |
| Quote | `0.105 → 0.107` | `1.602 → 1.483` | `0.70 → 0.70` |
| SaudiRiyal | `0.123 → 0.124` | `1.617 → 1.494` | `0.40 → 0.45` |
| StatusTag | `0.100 → 0.099` | `1.602 → 1.464` | `0.20 → 0.20` |
| StructuredList | `0.804 → 0.642` | `2.352 → 2.037` | `1.70 → 1.80` |
| Table | `0.368 → 0.335` | `1.940 → 1.769` | `1.50 → 1.50` |
| Tag | `0.117 → 0.110` | `1.635 → 1.478` | `0.20 → 0.20` |
| Timeline | `0.144 → 0.144` | `1.664 → 1.536` | `0.70 → 0.70` |

### Navigation

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| Accordion | `0.281 → 0.220` | `1.910 → 1.648` | `3.05 → 3.10` |
| Breadcrumb | `0.190 → 0.171` | `1.709 → 1.557` | `0.50 → 0.45` |
| Carousel | `0.334 → 0.299` | `1.883 → 1.679` | `3.30 → 3.10` |
| Collapsible | `0.128 → 0.113` | `1.682 → 1.500` | `0.70 → 0.80` |
| Pagination | `0.476 → 0.446` | `2.003 → 1.830` | `1.30 → 1.30` |
| ProgressIndicator | `0.323 → 0.290` | `1.855 → 1.670` | `0.80 → 0.85` |
| ScrollArea | `0.134 → 0.131` | `1.779 → 1.578` | `0.80 → 0.85` |
| Tabs | `0.223 → 0.209` | `2.341 → 2.262` | `1.10 → 1.20` |

### Overlays

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| Command | `0.257 → 0.232` | `1.802 → 1.619` | `1.70 → 1.75` |
| Drawer | `0.366 → 0.341` | `1.879 → 1.713` | `1.00 → 0.80` |
| DropdownMenu | `0.383 → 0.375` | `1.907 → 1.775` | `1.00 → 1.00` |
| Filtration | `0.496 → 0.471` | `2.029 → 1.851` | `1.25 → 1.30` |
| Menubar | `0.380 → 0.361` | `1.935 → 1.769` | `2.50 → 2.60` |
| Modal | `0.360 → 0.341` | `1.851 → 1.706` | `0.70 → 0.70` |
| Popover | `0.245 → 0.229` | `1.746 → 1.585` | `0.70 → 0.70` |
| SlideoutMenu | `0.314 → 0.286` | `1.867 → 1.655` | `0.80 → 0.90` |

### Feedback

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| EmptyState | `0.162 → 0.147` | `1.449 → 1.411` | `0.50 → 0.50` |
| InlineAlert | `0.216 → 0.202` | `1.678 → 1.655` | `0.80 → 0.70` |
| Notification | `0.159 → 0.151` | `1.666 → 1.551` | `0.60 → 0.60` |
| NotificationToast | `0.311 → 0.282` | `0.073 → 0.064` | `1.10 → 1.10` |
| Progress | `0.132 → 0.129` | `1.625 → 1.496` | `0.30 → 0.30` |
| Skeleton | `0.107 → 0.104` | `1.652 → 1.475` | `0.20 → 0.20` |
| Spinner | `0.109 → 0.108` | `1.622 → 1.483` | `0.30 → 0.30` |
| Tooltip | `0.203 → 0.189` | `1.736 → 1.561` | `2.05 → 2.50` |

### Actions & buttons

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| Button | `0.122 → 0.121` | `1.560 → 1.526` | `0.40 → 0.50` |
| ContentSwitcher | `0.136 → 0.128` | `1.722 → 1.682` | `0.90 → 0.85` |
| FloatingButton | `0.165 → 0.151` | `1.560 → 1.538` | `0.30 → 0.30` |
| Link | `0.111 → 0.111` | `1.486 → 1.470` | `0.25 → 0.30` |
| Toggle | `0.107 → 0.104` | `1.633 → 1.554` | `0.70 → 0.65` |

### App shell

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| Footer | `0.131 → 0.127` | `1.668 → 1.532` | `0.60 → 0.60` |
| Header | `0.540 → 0.522` | `2.081 → 1.925` | `1.45 → 1.55` |
| LogoPlaceholder | `0.155 → 0.146` | `1.725 → 1.523` | `0.40 → 0.40` |
| SecondNavHeader | `0.126 → 0.123` | `1.625 → 1.502` | `0.40 → 0.40` |
| Sidebar | `0.624 → 0.587` | `2.296 → 1.963` | `2.50 → 2.05` |

### Data visualization

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| Charts | `0.287 → 0.270` | `1.850 → 1.657` | `1.55 → 1.65` |

### Provider & utilities

| Component | Blade | Filament | Browser |
| --- | ---: | ---: | ---: |
| DgaProvider | `0.109 → 0.110` | `1.613 → 1.483` | `0.20 → 0.20` |

## Method and reproduction

Measurements used macOS on Apple silicon, PHP 8.4.29 with CLI OPcache, Laravel 13.49.0, Filament 5.12.7, Livewire 4.4.13, Node.js 26.15.0 and Chromium 161.0.8219.4. The same fixtures and PHP dependencies served both versions.

- Each PHP median pools 56 measurements per component and path, split evenly between English and Arabic. Four batches per version each included two warm-ups and seven measured rounds.
- Each browser median pools 32 measurements per component across English and Arabic in both themes. The benchmark alternates versions and traversal order. It discards a warm-up in each combination.
- The [verification report](migration-progress.md) covers visual comparisons, keyboard interaction and accessibility. The [panel benchmark](performance.md) compares a native Filament panel with a DGA-enabled one.

Run once from a clean checkout containing this report. Use a new sibling directory for the baseline and let other workloads finish first. Subsequent runs can reuse the baseline by skipping the worktree creation step.

```sh
set -e
base=../filament-dga-v014
out=test-results/components
mkdir -p "$out"
git worktree add --detach "$base" v0.1.4

for tree in "$base" .; do
    (cd "$tree" && composer install && npm ci && npm run demo)
done
npx playwright install chromium

i=0
for version in before after after before after before before after; do
    i=$((i + 1))
    tree=.
    if [ "$version" = before ]; then tree="$base"; fi
    php -d opcache.enable_cli=1 -d opcache.file_update_protection=0 \
        scripts/benchmark-components.php "$tree" 7 > "$out/$version-$i.json"
done

node tests/Browser/component-benchmark.mjs \
    "$base/test-results/demo/index.html" test-results/demo/index.html 8 > "$out/browser.json"
node tests/Browser/interaction-benchmark.mjs "$base" > "$out/interaction.json"
node scripts/benchmark-summary.mjs "$out" > "$out/summary.json"
```

The output directory contains the raw JSON samples and `summary.json` with medians and totals. If Composer has an optimized class map, run `composer dump-autoload` without optimization before comparing checkouts.
