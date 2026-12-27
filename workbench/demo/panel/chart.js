// The Pages export uses a local SVG and a text equivalent instead of a Livewire data source.
export function initChart(root, ar) {
    const select = root.querySelector('#chart-type')
    const range = root.querySelector('#chart-range')
    const svg = root.querySelector('#chart-preview svg')
    const labels = [...root.querySelectorAll('#chart-key strong')]
    const number = new Intl.NumberFormat(ar ? 'ar-SA' : 'en')
    function add(tag, attributes) {
        const node = document.createElementNS('http://www.w3.org/2000/svg', tag)
        for (const [key, value] of Object.entries(attributes)) node.setAttribute(key, value)
        svg.append(node)
        return node
    }
    const point = (angle, radius) => [220 + radius * Math.sin(angle), 115 - radius * Math.cos(angle)]
    function draw() {
        const type = select.value.replace('ChartWidget', '')
        const data = range.selectedIndex ? [540, 335, 185, 220] : [48, 36, 16, 28]
        const total = data.reduce((sum, n) => sum + n, 0)
        const max = Math.max(...data)
        const turn = Math.PI * 2
        const color = (i) => 'var(--channel-' + i + ')'
        const guide = { stroke: 'currentColor', 'stroke-opacity': 0.18, fill: 'none' }
        svg.replaceChildren()
        // Keep values legible when adjacent series look alike or colors are overridden.
        function valueLabel(x, y, index) {
            const text = add('text', {
                x,
                y,
                'text-anchor': 'middle',
                'dominant-baseline': 'central',
                'aria-hidden': 'true',
            })
            text.textContent = number.format(data[index])
        }
        labels.forEach((node, i) => {
            node.textContent = number.format(data[i])
        })
        if (['Pie', 'Doughnut', 'PolarArea'].includes(type)) {
            let angle = 0
            data.forEach((n, i) => {
                const polar = type === 'PolarArea'
                const size = polar ? turn / data.length : (turn * n) / total
                const r = polar ? 105 * Math.sqrt(n / max) : 105
                const path =
                    'M220,115 L' +
                    point(angle, r) +
                    ' A' +
                    r +
                    ',' +
                    r +
                    ' 0 ' +
                    Number(size > Math.PI) +
                    ' 1 ' +
                    point(angle + size, r) +
                    ' Z'
                add('path', { d: path, fill: color(i), stroke: 'var(--paper)', 'stroke-width': 2 })
                const middle = angle + size / 2
                const [edgeX, edgeY] = point(middle, r)
                const [x, y] = point(middle, r + 24)
                add('line', { x1: edgeX, y1: edgeY, x2: x, y2: y, stroke: color(i), 'stroke-width': 2 })
                valueLabel(x, y, i)
                angle += size
            })
            if (type === 'Doughnut') add('circle', { cx: 220, cy: 115, r: 64, fill: 'var(--paper)' })
            return
        }
        if (type === 'Radar') {
            const corners = (values) => values.map((n, i) => point((i * turn) / data.length, 105 * n)).join(' ')
            for (const scale of [0.25, 0.5, 0.75, 1])
                add('polygon', { points: corners(data.map(() => scale)), ...guide })
            add('polygon', {
                points: corners(data.map((n) => n / max)),
                stroke: color(0),
                fill: color(0),
                'fill-opacity': 0.2,
                'stroke-width': 3,
            })
            data.forEach((n, i) => {
                const [cx, cy] = point((i * turn) / data.length, (105 * n) / max)
                add('circle', { cx, cy, r: 5, fill: color(i) })
                const [x, y] = point((i * turn) / data.length, (105 * n) / max + 28)
                valueLabel(x, y, i)
            })
            return
        }
        for (const y of [30, 75, 120, 165, 210]) add('line', { x1: 10, y1: y, x2: 430, y2: y, ...guide })
        const positions = data.map((n, i) => [70 + (ar ? 3 - i : i) * 100, 210 - (n / max) * 180])
        if (type === 'Line')
            add('polyline', { points: positions.join(' '), stroke: color(0), 'stroke-width': 3, fill: 'none' })
        positions.forEach(([x, y], i) => {
            const fill = color(i)
            if (type === 'Bar') add('rect', { x: x - 30, y, width: 60, height: 210 - y, rx: 6, fill })
            else add('circle', { cx: x, cy: y, r: type === 'Bubble' ? 25 * Math.sqrt(data[i] / max) : 7, fill })
            valueLabel(x, y - (type === 'Bubble' ? 43 : 24), i)
        })
    }
    select.onchange = draw
    range.onchange = draw
    draw()
}
