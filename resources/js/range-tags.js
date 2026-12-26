export function tagsField(current, max, duplicates, sensitive, delimiters, validate, validationKey) {
    const norm = (value) => (sensitive ? value : value.toLowerCase())
    const initial = Array.isArray(current) ? [...current] : []
    let form, reset
    let revision = 0
    return {
        current,
        draft: '',
        announcement: '',
        pending: false,
        get tags() {
            return Array.isArray(this.current) ? this.current : []
        },
        init() {
            this.$nextTick(() => {
                form = this.$refs.input?.form
                reset = (event) =>
                    queueMicrotask(() => {
                        if (event.defaultPrevented) return
                        revision++
                        this.draft = ''
                        this.current = [...initial]
                        this.announcement = ''
                        this.$dispatch('dga-change', { value: [...initial] })
                    })
                form?.addEventListener('reset', reset)
            })
        },
        destroy() {
            revision++
            form?.removeEventListener('reset', reset)
        },
        focusBox(event) {
            if (event.target === this.$refs.input || event.target.closest('button')) return
            event.preventDefault()
            this.$refs.input.focus()
        },
        commit(values, removedIndex = null) {
            const removed = removedIndex !== null
            const changed = removed ? [this.tags[removedIndex]] : values.slice(this.tags.length)
            const message = removed ? this.$root.dataset.removed : this.$root.dataset.added
            this.announcement = changed.map((tag) => message.replace(':tag', () => tag)).join(', ')
            this.current = values
            if (!removed) this.draft = ''
            if (removed) this.$refs.input.focus()
            this.$dispatch('dga-change', { value: [...values] })
        },
        remove(index) {
            if (!this.pending)
                this.commit(
                    this.tags.filter((_, i) => i !== index),
                    index,
                )
        },
        async add(entries) {
            if (this.pending) return
            const token = revision
            const start = [...this.tags]
            const next = [...start]
            this.pending = true
            try {
                for (const entry of entries) {
                    if (max != null && next.length >= max) break
                    const value = entry.trim()
                    if (!value || (!duplicates && next.some((tag) => norm(tag) === norm(value)))) continue
                    if (
                        !this.$root.dispatchEvent(
                            new CustomEvent('dga-before-tag-add', {
                                cancelable: true,
                                bubbles: true,
                                detail: { value, tags: [...next] },
                            }),
                        )
                    )
                        continue
                    // Resolve an explicitly registered callback. Never evaluate a prop as code.
                    if (validate != null) {
                        const validators = this.$store.dgaTagValidators
                        const callback =
                            validators && Object.hasOwn(validators, validate) && validators[validate]
                        if (typeof callback !== 'function' || (await callback(value, [...next])) !== true)
                            continue
                    }
                    if (
                        validationKey != null &&
                        (await this.$wire.callSchemaComponentMethod(validationKey, 'acceptsTag', {
                            tag: value,
                            tags: [...next],
                        })) !== true
                    )
                        continue
                    next.push(value)
                }
                // An in-flight check must never overwrite a reset or an external model update.
                if (
                    token !== revision ||
                    start.length !== this.tags.length ||
                    start.some((value, index) => value !== this.tags[index])
                )
                    return
                if (next.length > start.length) this.commit(next)
                else this.announcement = this.$root.dataset.rejected
            } catch (error) {
                this.announcement = this.$root.dataset.rejected
                this.$dispatch('dga-tag-validation-error', { error })
            } finally {
                this.pending = false
            }
        },
        key(event) {
            if (event.isComposing) return
            if (event.key === 'Enter' || delimiters.includes(event.key)) {
                event.preventDefault()
                if (this.draft.trim()) this.add([this.draft])
            } else if (event.key === 'Backspace' && !this.draft && this.tags.length) {
                event.preventDefault()
                this.remove(this.tags.length - 1)
            }
        },
        paste(event) {
            let text =
                event.clipboardData?.getData('text/plain') || event.clipboardData?.getData('text') || ''
            for (const delimiter of delimiters) text = text.split(delimiter).join('\n')
            if (!/[\r\n]/.test(text)) return
            event.preventDefault()
            this.add(text.split(/[\r\n]/))
        },
    }
}
