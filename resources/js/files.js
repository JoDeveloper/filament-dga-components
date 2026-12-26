export function files(maxFiles, maxSize, initial) {
    let selected = []
    let updating = false
    return {
        dragging: false, busy: false, errors: [], announcement: '',
        rows: (initial ?? []).map(row => ({
            ...row, name: row.name ?? row.file?.name ?? row, status: row.status ?? 'success', existing: true,
        })),
        invalid(message) {
            this.errors = [message]
            this.$nextTick(() => this.$refs.browse.focus())
        },
        announce(action, names) {
            const template = this.$refs.live.dataset[action]
            this.announcement = ''
            this.$nextTick(() => {
                this.announcement = template.replace(':files', () => names.join(', '))
            })
        },
        restoreFocus(index) {
            // An x-for removal detaches the invoking button before the next tick.
            const { list, browse } = this.$refs
            this.$nextTick(() => {
                const buttons = list.querySelectorAll('.ddga-file-upload__file-remove')
                const target = buttons[Math.min(index, buttons.length - 1)] ?? browse
                target.focus()
            })
        },
        accepts(file) {
            const accept = this.$refs.input.accept.toLowerCase()
            if (!accept) return true
            return accept.split(',').map(s => s.trim()).some(item => {
                if (item.startsWith('.')) return file.name.toLowerCase().endsWith(item)
                if (item.endsWith('/*')) return file.type.startsWith(item.slice(0, -1))
                return file.type === item
            })
        },
        choose(files) {
            if (updating || this.$refs.input.disabled) return
            this.errors = []
            const accepted = [], rejected = []
            const source = [...files]
            if (!this.$refs.input.multiple && source.length) {
                selected = []
                this.rows = this.rows.filter(row => row.existing)
            }
            for (const file of source) {
                const reason = !this.accepts(file) ? 'type' : maxSize != null && file.size > maxSize ? 'large'
                    : maxFiles != null && this.rows.length >= maxFiles ? 'count' : null
                if (reason) {
                    rejected.push({file, reason})
                    this.errors.push(file.name + ' — ' + this.$refs.messages.dataset[reason])
                } else {
                    selected.push(file)
                    accepted.push(file)
                    this.rows.push({ name: file.name, status: 'success' })
                }
            }
            this.write()
            if (accepted.length) {
                this.announce('added', accepted.map(file => file.name))
                if (this.$root.dataset.variant === 'button' && !this.$refs.input.multiple) this.restoreFocus(0)
                this.$dispatch('dga-files-added', { files: accepted })
            }
            if (rejected.length) this.$dispatch('dga-files-rejected', { files: rejected })
        },
        write(notify = false) {
            const transfer = new DataTransfer()
            for (const file of selected) transfer.items.add(file)
            const input = this.$refs.input
            input.files = transfer.files
            if (!notify) return
            updating = true
            try { input.dispatchEvent(new Event('change', { bubbles: true })) }
            finally { updating = false }
        },
        drop(files) {
            this.dragging = false
            if (this.$refs.input.disabled) return
            this.choose(files)
            this.write(true)
        },
        remove(index) {
            const fileIndex = this.rows.slice(0,index).filter(row => !row.existing).length
            const [row] = this.rows.splice(index,1)
            this.errors = []
            if (!row.existing) { selected.splice(fileIndex,1); this.write(true) }
            this.announce('removed', [row.name])
            this.restoreFocus(index)
            this.$dispatch('dga-file-remove', { id: row.id, name: row.name, index })
        },
    }
}
