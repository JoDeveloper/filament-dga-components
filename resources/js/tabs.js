export function tabs(current, orientation, manual, overflow, loop = true) {
    let observer
    return {
        current, hiddenFrom: Infinity,
        init() {
            this.$nextTick(() => {
                if (!this.triggers.some(el => this.isActive(el))) this.current = this.triggers[0]?.dataset.option ?? current
                if (overflow && this.$refs.wrap && orientation !== 'vertical') {
                    observer = new ResizeObserver(() => this.fit())
                    observer.observe(this.$refs.wrap)
                    this.fit()
                }
            })
        },
        destroy() { observer?.disconnect() },
        get triggers() {
            const root = this.$refs.list ?? this.$root
            return [...root.querySelectorAll(':scope > button[data-option]:enabled')]
        },
        isActive(el) { return String(this.current) === el.dataset.option },
        activate(el) {
            this.current = el.dataset.option
            this.$dispatch('dga-change', { value: this.current })
        },
        fit() {
            const width = this.$refs.wrap.clientWidth
            const triggers = [...this.$refs.list.querySelectorAll('button[data-option]')]
            const widths = triggers.map(el => {
                el.style.setProperty('display', 'inline-flex', 'important')
                const width = el.getBoundingClientRect().width
                el.style.removeProperty('display')
                return width
            })
            let left = width - 48
            this.hiddenFrom = widths.reduce((sum,w) => sum+w, 0) <= width + 0.5
                ? widths.length : Math.max(1, widths.findIndex(w => (left -= w) < 0))
        },
        move(event) {
            const buttons = this.triggers.filter(el => el.getClientRects().length)
            const index = buttons.indexOf(event.target)
            if (index < 0) return
            const direction = getComputedStyle(event.currentTarget).direction === 'rtl' ? -1 : 1
            const arrows = orientation === 'vertical' ? {ArrowDown:1,ArrowUp:-1} : {ArrowRight:direction,ArrowLeft:-direction}
            const delta = arrows[event.key]
            const next = event.key === 'Home' ? buttons[0] : event.key === 'End' ? buttons.at(-1)
                : delta && buttons[loop ? (index+delta+buttons.length) % buttons.length : index+delta]
            if (!next) return
            event.preventDefault()
            next.focus()
            if (!manual) this.activate(next)
        },
    }
}

export function code() {
    let timer
    return {
        expanded: false, copied: false, failed: false,
        async copy(text) {
            this.copied = this.failed = false
            try {
                await navigator.clipboard.writeText(text)
                this.copied = true
                this.$dispatch('dga-copy')
            } catch { this.failed = true }
            clearTimeout(timer)
            timer = setTimeout(() => { this.copied = this.failed = false }, 2000)
        },
        destroy() { clearTimeout(timer) },
    }
}
