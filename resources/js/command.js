// Applications register functions explicitly. Filter names never become executable strings.
const filters = new Map()
window.DgaCommand = {
    registerFilter(name, score) {
        if (!name || typeof score !== 'function')
            throw new TypeError('A command filter needs a name and scorer')
        filters.set(name, score)
        return () => {
            if (filters.get(name) === score) filters.delete(name)
        }
    },
}

function match(option, query, filter, metadata) {
    if (filter) {
        const scorer = filters.get(filter)
        if (!scorer) throw Error('Unregistered command filter')
        return scorer(option.dataset.value, query.text, JSON.parse(option.dataset.keywords || '[]'))
    }
    const haystack = metadata(option)
    return query.terms.every((term) => haystack.includes(term)) ? 1 : 0
}

// Keep the DOM, keyboard traversal, and assistive technology reading order identical.
function rank(nodes, score) {
    const sorted = [...nodes].sort(
        (a, b) => score(b) - score(a) || Number(a.dataset.index) - Number(b.dataset.index),
    )
    if (nodes.some((el, i) => el !== sorted[i])) {
        const parent = nodes[0].parentNode
        for (const el of sorted) parent.append(el)
    }
    return sorted
}

export function command() {
    let timer,
        generation = 0,
        observer,
        previous
    const metadata = new Map()
    const getMetadata = (option) => {
        let value = metadata.get(option)
        if (value === undefined) {
            const terms = JSON.parse(option.dataset.keywords || '[]')
            value = [option.textContent, option.dataset.value, ...terms].join(' ').toLocaleLowerCase()
            metadata.set(option, value)
        }
        return value
    }
    const invalidate = (records) => {
        if (
            records.some(
                (record) =>
                    record.type !== 'attributes' ||
                    ['data-command-key', 'data-value', 'data-keywords'].includes(record.attributeName),
            )
        ) {
            metadata.clear()
        }
    }
    return {
        activeId: null,
        current: null,
        expanded: false,
        empty: false,
        busy: false,
        failed: false,
        init() {
            this.$nextTick(() => {
                const list = this.$refs.list
                if (!list?.isConnected) return
                const root = this.$refs.command
                this.findCommands(this.$refs.input.value, this.current ?? root.dataset.initial)
                this.$watch('current', (value) => {
                    const selected = this.options().find((item) => item.dataset.value === String(value))
                    if (selected) this.activeId = selected.id
                })
                if (this.$refs.commandDialog?.hasAttribute('data-initial-open')) this.toggleDialog()
                // Recompute after a Livewire morph changes the available commands or labels.
                observer = new MutationObserver((records) => {
                    invalidate(records)
                    this.findCommands(
                        this.$refs.input.value,
                        this.current ?? this.active()?.dataset.value,
                        true,
                    )
                })
                observer.observe(list, {
                    childList: true,
                    subtree: true,
                    characterData: true,
                    attributes: true,
                    attributeFilter: ['data-command-key', 'data-value', 'data-keywords', 'aria-disabled', 'id'],
                })
            })
        },
        destroy() {
            generation++
            clearTimeout(timer)
            observer?.disconnect()
        },
        shortcut(event) {
            if (
                event.defaultPrevented ||
                event.repeat ||
                !this.$root.dataset.shortcut ||
                this.$refs.input.disabled
            )
                return
            if (
                (event.ctrlKey || event.metaKey) &&
                event.key.toLowerCase() === this.$root.dataset.shortcut.toLowerCase()
            ) {
                event.preventDefault()
                this.toggleDialog()
            }
        },
        toggleDialog() {
            const dialog = this.$refs.commandDialog
            if (!dialog || this.$refs.input.disabled) return
            if (dialog.open) return dialog.close()
            dialog.showModal()
            this.expanded = true
            this.$refs.input.focus({ preventScroll: true })
            this.$dispatch('dga-open-change', { open: true, id: this.$refs.command.id })
        },
        closed() {
            if (!this.expanded || this.$refs.commandDialog?.open) return
            this.expanded = false
            if (document.activeElement === document.body) this.$refs.opener.focus({ preventScroll: true })
            this.$dispatch('dga-open-change', { open: false, id: this.$refs.command.id })
        },
        highlightCommand(item) {
            if (this.busy || this.failed || !item || item.hidden || item.ariaDisabled === 'true') return
            this.activeId = item.id
            if (this.current !== item.dataset.value) {
                this.current = item.dataset.value
                this.$dispatch('dga-value-change', { value: this.current })
            }
        },
        options() {
            return [
                ...this.$refs.list.querySelectorAll('[role=option]:not([hidden]):not([aria-disabled=true])'),
            ]
        },
        active() {
            return this.options().find((el) => el.id === this.activeId)
        },
        findCommands(search = '', initial = null, refresh = false, fromInput = false) {
            invalidate(observer?.takeRecords() || [])
            const root = this.$refs.command
            const term = root.dataset.filter === '1' ? search.trim() : ''
            const query = {
                terms: term.toLocaleLowerCase().split(/\s+/),
                text: term,
            }
            const job = ++generation
            clearTimeout(timer)
            this.failed = false
            this.busy = false
            const apply = (scores) => {
                if (job !== generation) return
                this.busy = false
                const weights = new Map()
                const score = (node) => weights.get(node) || 0
                for (const option of this.$refs.list.querySelectorAll('[role=option]')) {
                    const raw =
                        !term || option.closest('[data-force-mount]')
                            ? 1
                            : scores
                              ? scores[option.dataset.commandKey]
                              : match(option, query, root.dataset.scorer, getMetadata)
                    const weight = Number.isFinite(raw) ? Math.min(1, Math.max(0, raw)) : 0
                    weights.set(option, weight)
                    option.hidden = !weight
                }
                const groups = [...this.$refs.list.querySelectorAll(':scope > [role=group]')]
                for (const group of groups) {
                    const items = rank([...group.querySelectorAll('[role=option]')], score)
                    group.hidden = !score(items[0])
                    weights.set(group, score(items[0]))
                }
                rank(groups, score)
                observer?.takeRecords()
                this.empty = !this.$refs.list.querySelector('[role=option]:not([hidden])')
                const available = this.options()
                const choice =
                    available.find((item) => initial != null && item.dataset.value === String(initial)) ??
                    available[0]
                if (fromInput && choice) this.highlightCommand(choice)
                else this.activeId = choice?.id || null
            }
            const fail = () => {
                if (job !== generation) return
                this.failed = true
                this.busy = false
                this.activeId = null
                this.$dispatch('dga-filter-error')
            }
            if (!term || !root.dataset.component) {
                try {
                    apply(null)
                } catch {
                    fail()
                }
                return
            }
            // Unrelated Livewire updates can restore the original DOM order. Reuse
            // the last result only when both query and command definitions match.
            // A DOM reorder alone does not invalidate server scores. Defer the
            // snapshot until the debounce expires so cancelled searches do no work.
            const signature = () => JSON.stringify([
                root.dataset.component,
                term,
                [...this.$refs.list.querySelectorAll('[role=option]')]
                    .map((el) => [el.dataset.commandKey, el.dataset.value, el.dataset.keywords, el.textContent])
                    .sort((a, b) => a[0].localeCompare(b[0])),
            ])
            if (refresh && previous && previous.signature === signature()) return apply(previous.scores)
            this.busy = true
            this.activeId = null
            timer = setTimeout(async () => {
                try {
                    const snapshot = signature()
                    const scores = await this.$wire.callSchemaComponentMethod(
                        root.dataset.component,
                        'scoreCommands',
                        [term],
                    )
                    if (!scores || typeof scores !== 'object') return fail()
                    if (job !== generation) return
                    previous = { signature: snapshot, scores }
                    apply(scores)
                } catch {
                    fail()
                }
            }, 150)
        },
        commandKey(event) {
            if (event.isComposing) return
            if (
                (event.ctrlKey || event.metaKey) &&
                this.$root.dataset.shortcut?.toLowerCase() === event.key.toLowerCase()
            )
                return
            if (event.key === 'Enter') event.preventDefault()
            if (this.busy || this.failed) return
            const root = this.$refs.command
            const list = this.options()
            const active = this.active()
            if (event.key === 'Enter') {
                this.chooseCommand(active)
                return
            }
            const key =
                event.ctrlKey && root.dataset.vim === '1'
                    ? { n: 'ArrowDown', p: 'ArrowUp', j: 'ArrowDown', k: 'ArrowUp' }[event.key]
                    : event.key
            const index = list.indexOf(active)
            let pos = { ArrowDown: index + 1, ArrowUp: index - 1, Home: 0, End: list.length - 1 }[key]
            if (pos == null || !list.length) return
            event.preventDefault()
            if (root.dataset.loop === '1') pos = (pos + list.length) % list.length
            const next = list[pos]
            if (!next) return
            this.highlightCommand(next)
            next.scrollIntoView({ block: 'nearest' })
        },
        chooseCommand(item) {
            if (this.busy || this.failed || !item || item.hidden || item.ariaDisabled === 'true') return
            this.highlightCommand(item)
            this.$dispatch('dga-select', { value: item.dataset.value })
            this.$refs.commandDialog?.close()
            if (item.dataset.href) location.assign(item.dataset.href)
        },
    }
}
