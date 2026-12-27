// Local table-column and filter interactions for the native panel showcase.
export function initFilters(root, ar) {
    if (!root) return () => {}

    const cleanups = []
    const listen = (target, type, handler) => {
        target?.addEventListener(type, handler)
        if (target) cleanups.push(() => target.removeEventListener(type, handler))
    }
    const query = (selector) => root.querySelector(selector)
    const all = (selector) => [...root.querySelectorAll(selector)]
    const rows = () => all('[data-filter-row]')
    const number = (value) => Number.parseFloat(value) || 0
    const numberFormat = new Intl.NumberFormat(ar ? 'ar-SA' : 'en-US', { maximumFractionDigits: 0 })
    const currency = (value) =>
        new Intl.NumberFormat(ar ? 'ar-SA' : 'en-US', {
            style: 'currency',
            currency: 'SAR',
            currencyDisplay: 'narrowSymbol',
            maximumFractionDigits: 0,
        }).format(value)

    const text = (value) =>
        String(value ?? '')
            .trim()
            .toLocaleLowerCase(ar ? 'ar' : 'en-US')
    const filterForm = query('[data-filter-form]')
    const search = query('[data-filter-search]')
    const status = query('[data-filter-status]')
    const channel = query('[data-filter-channel]')
    const documents = query('[data-filter-documents]')
    const trashed = query('[data-filter-trashed]')
    const empty = query('[data-filter-empty]')
    const live = query('[data-filter-live]')

    const selectedChannels = () =>
        channel ? [...channel.selectedOptions].map((option) => option.value).filter(Boolean) : []

    const queryMatches = (row) => {
        for (const rule of all('[data-query-rule]')) {
            const field = rule.querySelector('[data-query-field]')?.value || 'service'
            const operator = rule.querySelector('[data-query-operator]')?.value || 'contains'
            const wanted = text(rule.querySelector('[data-query-value]')?.value)
            if (!wanted) continue

            const actual = row.dataset[field] ?? ''
            if (field === 'amount' || field === 'score') {
                const actualNumber = number(actual)
                const wantedNumber = number(wanted)
                if (
                    (operator === 'greater' && !(actualNumber > wantedNumber)) ||
                    (operator === 'less' && !(actualNumber < wantedNumber)) ||
                    (operator === 'equals' && actualNumber !== wantedNumber) ||
                    (operator === 'contains' && !actual.includes(wanted))
                )
                    return false
                continue
            }

            const actualText = text(actual)
            if (operator === 'contains' && !actualText.includes(wanted)) return false
            if (operator === 'equals' && actualText !== wanted) return false
            if (operator === 'greater' && !(actualText > wanted)) return false
            if (operator === 'less' && !(actualText < wanted)) return false
        }
        return true
    }

    const updateSummary = (visibleRows) => {
        const amounts = visibleRows.map((row) => number(row.dataset.amount))
        const scores = visibleRows.map((row) => number(row.dataset.score))
        const tags = [
            ...new Set(
                visibleRows.flatMap((row) =>
                    [...row.querySelectorAll('.native-filter-tags .fi-badge-label')]
                        .map((label) => label.textContent.trim())
                        .filter(Boolean),
                ),
            ),
        ]
        const count = query('[data-summary-count]')
        const average = query('[data-summary-average]')
        const range = query('[data-summary-range]')
        const sum = query('[data-summary-sum]')
        const values = query('[data-summary-values]')

        if (count) count.textContent = numberFormat.format(visibleRows.length)
        if (average)
            average.textContent = amounts.length
                ? currency(amounts.reduce((total, value) => total + value, 0) / amounts.length)
                : '—'
        if (range)
            range.textContent = scores.length
                ? `${numberFormat.format(Math.min(...scores))}–${numberFormat.format(Math.max(...scores))}%`
                : '—'
        if (sum)
            sum.textContent = amounts.length ? currency(amounts.reduce((total, value) => total + value, 0)) : '—'
        if (values) {
            values.replaceChildren()
            if (!tags.length) {
                const emptyValue = document.createElement('span')
                emptyValue.className = 'fi-badge fi-color-gray'
                emptyValue.textContent = '—'
                values.append(emptyValue)
            } else {
                for (const tag of tags) {
                    const value = document.createElement('span')
                    value.className = 'fi-badge fi-color-gray'
                    value.textContent = tag
                    values.append(value)
                }
            }
        }
    }

    const updateBooleanCell = (button, value) => {
        const row = button.closest('[data-filter-row]')
        if (!row) return
        row.dataset.approved = String(value)
        button.dataset.state = String(value)
        button.setAttribute('aria-pressed', String(value))
        const icon = button.querySelector('[data-boolean-icon]')
        const label = button.querySelector('[data-boolean-label]')
        if (icon) icon.textContent = value ? '✓' : '—'
        if (label) label.textContent = value ? (ar ? 'نعم' : 'Yes') : ar ? 'لا' : 'No'
    }

    const apply = () => {
        const needle = text(search?.value)
        const selected = selectedChannels()
        const statusValue = status?.value || 'all'
        const documentsValue = documents?.value || 'all'
        const trashedValue = trashed?.value || 'all'
        const visibleRows = []

        for (const row of rows()) {
            const rowText = text(row.textContent)
            const matchesSearch = !needle || rowText.includes(needle)
            const matchesStatus = statusValue === 'all' || row.dataset.status === statusValue
            const matchesChannel = !selected.length || selected.includes(row.dataset.channel)
            const matchesDocuments = documentsValue === 'all' || row.dataset.documents === documentsValue
            const matchesTrashed =
                trashedValue === 'all' || (trashedValue === 'with' ? true : row.dataset.trashed === 'true')
            const matchesQuery = queryMatches(row)
            const matches =
                matchesSearch &&
                matchesStatus &&
                matchesChannel &&
                matchesDocuments &&
                matchesTrashed &&
                matchesQuery
            row.hidden = !matches
            if (matches) visibleRows.push(row)
        }

        if (empty) empty.hidden = visibleRows.length !== 0
        updateSummary(visibleRows)
        if (live)
            live.textContent = ar
                ? `تم عرض ${visibleRows.length} من ${rows().length} سجلات.`
                : `${visibleRows.length} of ${rows().length} records shown.`
    }

    for (const button of all('[data-boolean-toggle]')) {
        listen(button, 'click', () => {
            const next = button.dataset.state !== 'true'
            updateBooleanCell(button, next)
            apply()
        })
    }

    const addRule = () => {
        const rules = query('[data-query-rules]')
        const first = rules?.querySelector('[data-query-rule]')
        if (!rules || !first) return
        const rule = first.cloneNode(true)
        rule.querySelector('[data-query-value]').value = ''
        rule.querySelector('[data-query-remove]').disabled = false
        rules.append(rule)
        rule.querySelector('[data-query-value]')?.focus()
        updateRemoveButtons()
    }

    const updateRemoveButtons = () => {
        const rules = all('[data-query-rule]')
        for (const button of all('[data-query-remove]')) button.disabled = rules.length < 2
    }

    const removeRule = (button) => {
        const rules = all('[data-query-rule]')
        if (rules.length < 2) return
        button.closest('[data-query-rule]')?.remove()
        updateRemoveButtons()
        apply()
    }

    listen(query('[data-query-add]'), 'click', addRule)
    listen(root, 'click', (event) => {
        const remove = event.target.closest('[data-query-remove]')
        if (remove) removeRule(remove)
    })
    for (const control of [search, status, channel, documents, trashed]) {
        listen(control, 'input', apply)
        listen(control, 'change', apply)
    }
    listen(root, 'input', (event) => {
        if (event.target.matches('[data-query-value]')) apply()
    })
    listen(root, 'change', (event) => {
        if (event.target.matches('[data-query-field], [data-query-operator]')) apply()
    })
    if (filterForm)
        listen(filterForm, 'submit', (event) => {
            event.preventDefault()
            apply()
        })

    listen(query('[data-filter-reset]'), 'click', () => {
        filterForm?.reset()
        if (channel) for (const option of channel.options) option.selected = false
        const rules = all('[data-query-rule]')
        rules.slice(1).forEach((rule) => rule.remove())
        const first = query('[data-query-rule]')
        if (first) {
            first.querySelector('[data-query-field]').value = 'service'
            first.querySelector('[data-query-operator]').value = 'contains'
            first.querySelector('[data-query-value]').value = ''
        }
        updateRemoveButtons()
        apply()
    })

    updateRemoveButtons()
    apply()

    return () => cleanups.splice(0).forEach((cleanup) => cleanup())
}
