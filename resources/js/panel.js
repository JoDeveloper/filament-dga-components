// Filament supplies Chart.js. Use its plugin lifecycle to keep a readable key
// alongside the canvas, including after filter changes and legend toggles.
const plugins = (window.filamentChartJsPlugins ??= [])
const id = 'filament-dga-values'
const keys = new WeakMap()

function removeKey(chart) {
    keys.get(chart)?.remove()
    keys.delete(chart)
}

function renderKey(chart) {
    const image = chart.canvas?.closest('.fi-wi-chart-image')
    if (!image?.closest('.fi-wi-chart') || !document.querySelector('body.fi-body > template[data-dga-panel]')) {
        removeKey(chart)
        return
    }

    const ar = image.matches(':lang(ar)')
    const previous = keys.get(chart)
    const series = chart.getSortedVisibleDatasetMetas()
    // Avoid creating thousands of nodes for a dense series on every poll.
    // Reuse the disclosure so updates never discard keyboard focus.
    if (series.reduce((total, meta) => total + meta.data.length, 0) > 24) {
        const details = previous instanceof HTMLDetailsElement ? previous : document.createElement('details')
        if (!details.firstChild) {
            const summary = document.createElement('summary')
            summary.textContent = ar ? 'عرض قيم الرسم البياني' : 'Show chart values'
            details.className = 'dga-chart-details'
            details.setAttribute('wire:ignore', '')
            details.append(summary)
            details.ontoggle = () => {
                if (keys.get(chart) === details) renderKey(chart)
            }
            previous?.remove()
            keys.set(chart, details)
        }
        if (!details.isConnected) image.after(details)
        if (!details.open) {
            details.querySelector('ul')?.remove()
            return
        }
        const list = buildList(chart, series, ar)
        list.tabIndex = 0
        const current = details.querySelector('ul')
        if (current) {
            const contents = document.createDocumentFragment()
            while (list.firstChild) contents.append(list.firstChild)
            current.replaceChildren(contents)
        } else details.append(list)
        return
    }

    const list = buildList(chart, series, ar)
    if (!list.childElementCount) return removeKey(chart)
    if (previous?.isConnected && previous.isEqualNode(list)) return
    previous?.remove()
    // Keep the list outside the image role so assistive technology can read it.
    image.after(list)
    keys.set(chart, list)
}

function buildList(chart, series, ar) {
    const numbers = new Intl.NumberFormat(ar ? 'ar-SA-u-nu-arab' : 'en', { maximumFractionDigits: 20 })
    const list = document.createElement('ul')
    list.lang = ar ? 'ar' : 'en'
    list.className = 'dga-chart-values'
    list.setAttribute('role', 'list')
    list.setAttribute('aria-label', ar ? 'قيم الرسم البياني' : 'Chart values')
    list.setAttribute('wire:ignore', '')

    for (const meta of series) {
        const dataset = chart.data.datasets[meta.index]
        for (const [index, element] of meta.data.entries()) {
            if (!chart.getDataVisibility(index) || element.hidden || element.skip) continue
            const raw = dataset.data[index]
            if (raw == null) continue
            const point = meta.controller.getLabelAndValue(index)
            const label = point.label || chart.data.labels?.[index]
            const name = [dataset.label, label].filter((part) => part != null && part !== '').join(' · ')
            const item = document.createElement('li')
            const title = document.createElement('bdi')
            title.textContent = name || numbers.format(index + 1)
            const value = document.createElement('strong')
            value.dir = 'auto'
            value.textContent = typeof raw === 'number' ? numbers.format(raw) : point.value
            item.append(title, ' ', value)
            list.append(item)
        }
    }

    return list
}

if (!plugins.some((plugin) => plugin.id === id)) {
    plugins.push({ id, afterUpdate: renderKey, stop: removeKey, afterDestroy: removeKey })
}
