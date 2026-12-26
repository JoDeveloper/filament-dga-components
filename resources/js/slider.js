// Keep native range inputs for forms, keyboard focus and assistive technology.
// Dragging is coordinated on the rail so overlapping inputs can exchange order.
const clamp = (v, lo, hi) => Math.max(lo, Math.min(hi, v))
const round = (v) => Number(v.toPrecision(13))

export function range(current) {
    let drag, form, reset, initial, observer
    const inputs = (element) => [...element.querySelectorAll('input[type=range]')]
    return {
        current,
        revision: 0,
        init() {
            this.$nextTick(() => {
                const field = this.$refs.rail
                if (!field) return
                // A Filament closure can reconfigure the rail after a morph
                // without changing the bound value or replacing either handle.
                observer = new MutationObserver(() => {
                    this.revision++
                })
                observer.observe(field, {
                    attributeFilter: [
                        'data-min',
                        'data-max',
                        'data-step',
                        'data-format',
                        'data-alignment',
                        'data-spacing',
                        'data-max-difference',
                        'data-preserve-order',
                        'data-orientation',
                    ],
                })
                form = inputs(field)[0]?.form
                initial = Array.isArray(this.current) ? [...this.current] : this.current
                reset = () =>
                    this.$nextTick(() => {
                        this.current = Array.isArray(initial) ? [...initial] : initial
                    })
                form?.addEventListener('reset', reset)
            })
        },
        destroy() {
            form?.removeEventListener('reset', reset)
            observer?.disconnect()
        },
        get config() {
            // Read the revision to subscribe Alpine effects to server-side attribute changes.
            void this.revision
            return this.$refs.rail.dataset
        },
        get values() {
            return Array.isArray(this.current) ? this.current.map(Number) : [Number(this.current ?? this.min)]
        },
        get min() {
            return Number(this.config.min)
        },
        get max() {
            return Number(this.config.max)
        },
        get step() {
            return Number(this.config.step) || 1
        },
        get spacing() {
            return round(Number(this.config.spacing))
        },
        get maxGap() {
            return Number(this.config.maxDifference ?? Infinity)
        },
        get preserved() {
            return 'preserveOrder' in this.config
        },
        get alignment() {
            return this.config.alignment
        },
        get vertical() {
            return this.config.orientation === 'vertical'
        },
        get reverse() {
            return getComputedStyle(this.$refs.rail).direction === 'rtl'
        },
        get locked() {
            return this.$refs.rail.matches('[data-disabled],[data-readonly]')
        },
        format(v) {
            return this.config.format?.replaceAll(':value', v) || String(v)
        },
        ratio(v) {
            return clamp((v - this.min) / (this.max - this.min || 1), 0, 1)
        },
        lower(i) {
            return this.preserved && i > 0 ? round(this.values[i - 1] + this.spacing) : this.min
        },
        upper(i) {
            return this.preserved && i + 1 < this.values.length
                ? round(this.values[i + 1] - this.spacing)
                : this.max
        },
        endStyle() {
            const values = this.values
            const offset = (t) =>
                this.alignment === 'edge'
                    ? 'calc(' + t * 100 + '% + ' + (0.5 - t) + ' * var(--ddga-slider-thumb))'
                    : t * 100 + '%'
            return {
                insetInlineStart: values.length < 2 ? '0%' : offset(this.ratio(values[0])),
                insetInlineEnd: offset(1 - this.ratio(values.at(-1))),
            }
        },
        focus(index) {
            inputs(this.$refs.rail)[index]?.focus({ preventScroll: true })
        },
        commit() {
            this.$dispatch('dga-commit', { value: this.current })
        },
        change(index, value, commit = false) {
            if (this.locked || !Number.isFinite(value)) return
            const next = [...this.values]
            const tick = round(this.min + Math.round((value - this.min) / this.step) * this.step)
            const amount = clamp(tick, this.lower(index), this.upper(index))
            next[index] = amount
            next.sort((a, b) => a - b)
            if (
                next.some(
                    (n, i) =>
                        i && (round(n - next[i - 1]) < this.spacing || round(n - next[i - 1]) > this.maxGap),
                )
            )
                return
            if (next.every((n, i) => this.values[i] === n)) return
            const active = clamp(index, next.indexOf(amount), next.lastIndexOf(amount))
            this.current = Array.isArray(this.current) ? next : next[0]
            if (drag) drag.index = active
            if (index !== active) this.focus(active)
            this.$dispatch('dga-change', { value: this.current })
            if (commit) this.commit()
        },
        keyboard(event, index) {
            const horizontal = !this.vertical && this.reverse ? -1 : 1
            const vertical = this.vertical && !this.reverse ? -1 : 1
            const delta = {
                ArrowRight: horizontal,
                ArrowLeft: -horizontal,
                ArrowUp: vertical,
                ArrowDown: -vertical,
                PageUp: 1,
                PageDown: -1,
            }[event.key]
            const target = { Home: this.min, End: this.max }[event.key]
            if (target == null && delta == null) return
            event.preventDefault()
            const multiple = event.shiftKey || event.key.startsWith('Page') ? 10 : 1
            if (target != null) return this.change(index, target, true)
            const position = round((this.values[index] - this.min) / this.step)
            const ticks = Number.isInteger(position)
                ? position + multiple * delta
                : delta > 0
                  ? Math.ceil(position)
                  : Math.floor(position)
            this.change(index, this.min + ticks * this.step, true)
        },
        nativeChange(input, index) {
            this.change(index, input.valueAsNumber, true)
            input.valueAsNumber = this.values[index]
        },
        distance(event) {
            const rect = this.$refs.rail.getBoundingClientRect()
            const position = this.vertical ? event.clientY - rect.top : event.clientX - rect.left
            return this.reverse ? drag.length - position : position
        },
        start(event) {
            if (this.locked || drag || event.button !== 0 || !event.isPrimary) return
            const rail = this.$refs.rail
            const box = rail.getBoundingClientRect()
            const length = this.vertical ? box.height : box.width
            const size = this.vertical ? box.width : box.height
            const inset = this.alignment === 'center' ? 0 : size / 2
            drag = {
                id: event.pointerId,
                length,
                before: String(this.values),
                index: 0,
                offset: 0,
                pad: this.alignment === 'edge' ? inset : 0,
            }
            const position = this.distance(event)
            const values = this.values
            const centers = values.map((v) => inset + (length - inset * 2) * this.ratio(v))
            const touched = centers.findLastIndex((center) => Math.abs(position - center) <= size / 2)
            if (touched >= 0) {
                drag.index = touched
                if (this.alignment !== 'edge-proportional') drag.offset = position - centers[touched]
            } else {
                // On the track, prefer a thumb that can reach the press without crossing.
                const fraction = (position - drag.pad) / Math.max(1, length - 2 * drag.pad)
                const pointerValue = this.min + fraction * (this.max - this.min)
                let closest = Infinity
                for (const [index, value] of values.entries()) {
                    if (
                        pointerValue < (values[index - 1] ?? -Infinity) ||
                        pointerValue > (values[index + 1] ?? Infinity)
                    )
                        continue
                    const distance = Math.abs(value - pointerValue)
                    if (distance < closest) {
                        drag.index = index
                        closest = distance
                    }
                }
            }
            event.preventDefault()
            rail.setPointerCapture(event.pointerId)
            this.focus(drag.index)
            if (touched < 0) this.slide(event)
        },
        slide(event) {
            if (drag?.id !== event.pointerId) return
            const travel = Math.max(1, drag.length - 2 * drag.pad)
            const percent = (this.distance(event) - drag.offset - drag.pad) / travel
            this.change(drag.index, this.min + percent * (this.max - this.min))
        },
        end(event) {
            if (drag?.id !== event.pointerId) return
            const changed = drag.before !== String(this.values)
            drag = null
            if (changed) this.commit()
        },
    }
}
