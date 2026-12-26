import { follow } from './position.js'

export function choices(current, multiple, initialOpen) {
    let stop, observer, form, timer
    function reset(event) {
        // A microtask can run before the browser restores the default options.
        this.$nextTick(() => {
            if (!event.defaultPrevented && this.$refs.native) this.read()
        })
    }
    return {
        current,
        multiple,
        selectedValues: multiple ? new Set() : null,
        expanded: false,
        query: '',
        options: [],
        active: -1,
        term: '',
        init() {
            this.$nextTick(() => {
                const native = this.$refs.native
                if (!native) return
                form = native.form
                this.refresh()
                observer = new MutationObserver(() => this.refresh())
                observer.observe(native, {
                    childList: true,
                    subtree: true,
                    attributes: true,
                    characterData: true,
                })
                this.onReset = reset.bind(this)
                form?.addEventListener('reset', this.onReset)
                if (initialOpen) this.show()
            })
            this.$watch('current', () => this.write())
            this.$watch('query', () => this.highlight(this.enabled[0]))
        },
        destroy() {
            stop?.()
            observer?.disconnect()
            form?.removeEventListener('reset', this.onReset)
            clearTimeout(timer)
        },
        refresh() {
            const activeValue = this.options.find((option) => option.index === this.active)?.value
            this.options = [...this.$refs.native.options]
                .map((option, index) => ({
                    index,
                    value: option.value,
                    label: option.label,
                    disabled: option.matches(':disabled'),
                    terms: [option.label, option.value, option.dataset.keywords]
                        .join(' ')
                        .toLocaleLowerCase(),
                }))
                .filter((option) => !(option.disabled && !option.value && !option.label))
            this.write()
            if (this.expanded) {
                // Livewire can reorder or replace the options while the popup has focus.
                const enabled = this.enabled
                this.highlight(enabled.find((option) => option.value === activeValue) ?? enabled[0])
            }
        },
        read() {
            const native = this.$refs.native
            this.current = multiple ? [...native.selectedOptions].map((o) => o.value) : native.value
        },
        write() {
            if (!this.$refs.native) return
            // Keep the reactive Set stable so only changed options update their bindings.
            if (multiple) {
                const values = new Set((this.current ?? []).map(String))
                const selected = this.selectedValues
                for (const value of selected) if (!values.has(value)) selected.delete(value)
                for (const value of values) selected.add(value)
            }
            for (const option of this.$refs.native.options) {
                const selected = this.selected(option)
                if (option.selected !== selected) option.selected = selected
            }
        },
        selected(option) {
            return multiple ? this.selectedValues.has(option.value) : String(this.current ?? '') === option.value
        },
        get display() {
            return this.options
                .filter((o) => this.selected(o))
                .map((o) => o.label)
                .join(', ')
        },
        get matches() {
            const term = this.query.trim().toLocaleLowerCase()
            return term ? this.options.filter((o) => o.terms.includes(term)) : this.options
        },
        get enabled() {
            return this.matches.filter((o) => !o.disabled)
        },
        get activeId() {
            return this.expanded && this.active !== -1
                ? this.$refs.trigger.id + '-choice-' + this.active
                : null
        },
        highlight(option) {
            this.active = option?.index ?? -1
            this.$nextTick(() => document.getElementById(this.activeId)?.scrollIntoView({ block: 'nearest' }))
        },
        show(last = false) {
            const { popup, trigger, filter } = this.$refs
            if (trigger.disabled || trigger.ariaReadOnly === 'true' || this.expanded) return
            this.expanded = true
            popup.showPopover()
            stop = follow(trigger, popup, 'bottom', true)
            const enabled = this.enabled
            this.highlight(enabled.find((o) => this.selected(o)) ?? enabled.at(last ? -1 : 0))
            // Pointer clicks on buttons do not focus them in every browser.
            // Keep Escape and arrow keys in this combobox, including inside dialogs.
            ;(filter ?? trigger).focus({ preventScroll: true })
            this.$dispatch('dga-open-change', { open: true, id: trigger.id })
        },
        hide(restore = true) {
            if (!this.expanded) return
            this.expanded = false
            stop?.()
            this.$refs.popup.hidePopover()
            if (restore) this.$refs.trigger.focus({ preventScroll: true })
            this.query = ''
            this.$dispatch('dga-open-change', { open: false, id: this.$refs.trigger.id })
        },
        pick(option) {
            if (!option || option.disabled) return
            this.current = multiple
                ? this.selected(option)
                    ? this.current.filter((v) => String(v) !== option.value)
                    : [...(this.current ?? []), option.value]
                : option.value
            this.write()
            this.$refs.native.dispatchEvent(new Event('change', { bubbles: true }))
            this.$dispatch('dga-change', { value: this.current })
            if (!multiple) this.hide()
        },
        key(event) {
            const { key } = event
            if (event.altKey || event.metaKey || event.ctrlKey) return
            if (!this.expanded && ['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(key)) {
                event.preventDefault()
                this.show(key === 'ArrowUp')
                return
            }
            if (key === 'Tab') {
                this.hide(false)
                return
            }
            if (event.target !== this.$refs.filter && key.length === 1 && key !== ' ') {
                this.show()
                this.term += key.toLocaleLowerCase()
                this.highlight(this.enabled.find((item) => item.terms.startsWith(this.term)))
                clearTimeout(timer)
                timer = setTimeout(() => {
                    this.term = ''
                }, 600)
                return
            }
            if (
                !this.expanded ||
                !['Enter', ' ', 'ArrowDown', 'ArrowUp', 'Home', 'End', 'Escape'].includes(key)
            )
                return
            if (key === ' ' && event.target === this.$refs.filter) return
            event.preventDefault()
            event.stopPropagation()
            if (key === 'Escape') return this.hide()
            if (key === 'Enter' || key === ' ')
                return this.pick(this.options.find((o) => o.index === this.active))
            const list = this.enabled
            const index = list.findIndex((o) => o.index === this.active)
            const next = { ArrowDown: index + 1, ArrowUp: index - 1, Home: 0, End: list.length - 1 }[key]
            this.highlight(list[(next + list.length) % list.length])
        },
    }
}
