import { activateLayer } from './layers.js'

export function accordion(current, multiple, collapsible) {
    return {
        current,
        multiple,
        collapsible,
        selected(value) {
            return this.multiple
                ? (this.current ?? []).map(String).includes(value)
                : String(this.current ?? '') === value
        },
        state(value) {
            return this.selected(value) ? 'open' : 'closed'
        },
        toggle(value) {
            if (this.multiple) {
                this.current = this.selected(value)
                    ? this.current.filter((v) => String(v) !== value)
                    : [...(this.current ?? []), value]
            } else if (!this.selected(value) || this.collapsible) {
                this.current = this.selected(value) ? '' : value
            }
            this.$dispatch('dga-change', { value: this.current })
        },
        move(event) {
            const triggers = [
                ...this.$root.querySelectorAll(':scope > * > h3 > .ddga-accordion__trigger:enabled'),
            ]
            const index = triggers.indexOf(event.currentTarget)
            const direction = this.$root.matches(':dir(rtl)') ? -1 : 1
            const arrows =
                this.$root.dataset.orientation === 'horizontal'
                    ? { ArrowRight: index + direction, ArrowLeft: index - direction }
                    : { ArrowDown: index + 1, ArrowUp: index - 1 }
            const target = { ...arrows, Home: 0, End: triggers.length - 1 }[event.key]
            if (target == null) return
            event.preventDefault()
            triggers[(target + triggers.length) % triggers.length]?.focus()
        },
    }
}

export function dialog(expanded, dismissible) {
    let release,
        element,
        restore = true
    return {
        expanded,
        dismissible,
        shown: false,
        get state() {
            return this.expanded ? 'open' : 'closed'
        },
        init() {
            this.$nextTick(() => this.sync())
            this.$watch('expanded', () => this.sync())
        },
        requestClose(event) {
            const here = event.detail?.id
                ? event.detail.id === this.$refs.dialog.id
                : event.target.closest?.('[data-dga-modal]') === this.$refs.dialog
            if (here) this.expanded = false
        },
        sync() {
            const el = this.$refs.dialog
            if (!el?.isConnected || this.shown === this.expanded) return
            if (this.expanded) {
                element = el
                restore = true
                const trigger =
                    this.$refs.trigger?.closest('[x-data]') === this.$root ? this.$refs.trigger : null
                release = activateLayer(
                    el,
                    trigger,
                    (returnFocus) => {
                        restore = returnFocus
                        this.expanded = false
                    },
                    { dismissible },
                )
                if (el.dataset.dgaModal === 'true') el.showModal()
                else el.show()
            } else {
                element?.close()
                release?.(restore)
                release = null
            }
            // Keep the open attribute through Livewire morphs. Binding before
            // showModal() would turn the native modal into a non-modal dialog.
            this.shown = this.expanded
            this.$dispatch('dga-open-change', { open: this.expanded, id: el.id })
        },
        destroy() {
            element?.close()
            release?.(false)
        },
    }
}
