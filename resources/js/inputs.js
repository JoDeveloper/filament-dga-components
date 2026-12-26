export function numberField() {
    return {
        atMax: false,
        atMin: false,
        locked: false,
        init() {
            this.$nextTick(() => this.sync())
        },
        sync() {
            const el = this.$refs.input
            this.locked = el.disabled || el.readOnly
            this.atMax = el.max !== '' && el.valueAsNumber >= +el.max
            this.atMin = el.min !== '' && el.valueAsNumber <= +el.min
        },
        stepBy(direction) {
            const el = this.$refs.input
            if (el.disabled || el.readOnly || el.step === 'any') return
            direction > 0 ? el.stepUp() : el.stepDown()
            el.dispatchEvent(new Event('input', { bubbles: true }))
            el.dispatchEvent(new Event('change', { bubbles: true }))
        },
    }
}

export function otp(current, length, pattern) {
    let check, completed
    try {
        check = new RegExp('^(?:' + pattern + ')$')
    } catch {
        check = /^[0-9]*$/
    }
    return {
        current,
        focused: false,
        get code() {
            return String(this.current ?? '')
        },
        get active() {
            return this.focused ? Math.min(this.code.length, length - 1) : -1
        },
        end() {
            this.$refs.input.setSelectionRange(this.code.length, this.code.length)
        },
        change(input) {
            if (!check.test(input.value)) {
                input.value = this.code
                return
            }
            this.current = input.value
            this.$dispatch('dga-change', { value: this.code })
            if (this.code.length === length && this.code !== completed) {
                completed = this.code
                this.$dispatch('dga-complete', { value: this.code })
            } else if (this.code.length < length) completed = null
        },
    }
}

export function rating(current, max, half, locked) {
    const step = half ? 0.5 : 1
    return {
        current,
        hover: null,
        get text() {
            return this.$refs.track.dataset.valueText.replace(':value', Number(this.current))
        },
        get rtl() {
            return getComputedStyle(this.$root).direction === 'rtl'
        },
        level(index) {
            const fraction = (this.hover ?? this.current) - index
            return fraction >= 1 ? 'full' : half && fraction >= 0.5 ? 'half' : 'empty'
        },
        preview(event, index) {
            if (locked) return
            const rect = event.currentTarget.getBoundingClientRect()
            const x = (event.clientX - rect.left) / rect.width
            this.hover = index + (half && (this.rtl ? 1 - x : x) <= 0.5 ? 0.5 : 1)
        },
        pick(event, index) {
            if (locked) return
            this.preview(event, index)
            this.commit(this.hover)
            this.$refs.track.focus({ preventScroll: true })
        },
        commit(value) {
            this.current = Math.min(max, Math.max(value, 0))
            this.$dispatch('dga-change', { value: this.current })
        },
        key(event) {
            if (locked) return
            const value = Number(this.current)
            const next = {
                ArrowUp: value + step,
                ArrowDown: value - step,
                ArrowLeft: value + (this.rtl ? step : -step),
                ArrowRight: value + (this.rtl ? -step : step),
                Home: 0,
                End: max,
            }[event.key]
            if (next == null) return
            event.preventDefault()
            this.hover = null
            this.commit(next)
        },
    }
}
