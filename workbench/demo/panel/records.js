// Native table and widget interactions for the offline panel showcase.
export function initRecords(root, ar) {
    const page = root?.dataset.page
    if (!page) return () => {}

    const find = (id) => root.querySelector('#' + id)
    const rows = () => [...root.querySelectorAll('.native-records-scroll tbody .fi-ta-row')]
    const search = find('native-records-search')
    const status = find('native-records-status')
    const channel = find('native-records-channel')
    const empty = find('native-records-empty')
    const range = find('native-records-range')
    const selectedLabel = find('native-records-selected')
    const all = find('native-records-all')
    const filterButton = find('native-records-filter')
    const filterPanel = find('native-records-filter-panel')
    const columnButton = find('native-records-columns')
    const columnManager = find('native-records-column-manager')
    const feedback = find('native-records-feedback')
    const announce = (message) => {
        if (!feedback) return
        feedback.hidden = false
        feedback.textContent = message
    }

    if (page === 'tables' && search && status && channel && filterPanel) {
        const group = find('group-requests')
        const body = root.querySelector('.native-records-scroll tbody')
        const columnSpans = [2, 3, 2]
        function refreshGroups() {
            const headers = root.querySelectorAll('.fi-ta-column-group th')
            const columns = root.querySelector('.native-records-scroll thead tr:last-child').cells
            let start = 0
            headers.forEach((header, i) => {
                const end = start + columnSpans[i]
                const count = [...columns].slice(start, end).filter((node) => !node.hidden).length
                header.hidden = !count
                header.colSpan = count || 1
                start = end
            })
            for (const heading of body.querySelectorAll('[data-group]')) heading.remove()
            for (const button of body.querySelectorAll('[data-record-reorder]')) button.disabled = group.checked
            if (!group.checked) return
            const records = rows()
            for (const option of [...status.options].slice(1)) {
                const items = records.filter((row) => row.dataset.status === option.value)
                if (!items.length) continue
                if (items.some((row) => !row.hidden)) {
                    const heading = body.insertRow()
                    heading.dataset.group = option.value
                    heading.className = 'fi-ta-group-header'
                    const title = document.createElement('th')
                    title.colSpan = [...columns].filter((node) => !node.hidden).length
                    title.textContent = option.textContent
                    heading.append(title)
                }
                body.append(...items)
            }
        }
        group.onchange = refreshGroups
        for (const row of rows()) {
            const select = row.querySelector('select')
            select.onchange = () => {
                row.dataset.channel = select.value
                refresh()
            }
        }
        const refresh = () => {
            const badges = find('filter-badges')
            badges.replaceChildren()
            for (const field of [status, channel]) {
                if (field.value === 'all') continue
                const remove = document.createElement('button')
                remove.type = 'button'
                remove.className = 'fi-badge fi-color fi-color-primary'
                const label = field.selectedOptions[0].textContent
                remove.textContent = label + ' ×'
                remove.setAttribute('aria-label', (ar ? 'إزالة المرشّح ' : 'Remove filter ') + label + ' ×')
                remove.onclick = () => {
                    field.value = 'all'
                    refresh()
                    filterButton.focus()
                }
                badges.append(remove)
            }
            if (!badges.childElementCount) badges.textContent = ar ? 'كل الطلبات' : 'All requests'

            const query = search.value.trim().toLocaleLowerCase()
            const records = rows()

            let visible = 0
            for (const row of records) {
                const text = [
                    row.dataset.recordId,
                    row.querySelector('[data-column="service"] input').value,
                    row.querySelector('select').selectedOptions[0].textContent,
                    row.querySelector('[data-column="status"]').textContent,
                ]
                    .join(' ')
                    .toLocaleLowerCase()
                const matches =
                    (!query || text.includes(query)) &&
                    (status.value === 'all' || row.dataset.status === status.value) &&
                    (channel.value === 'all' || row.dataset.channel === channel.value)
                row.hidden = !matches
                if (!matches) row.querySelector('.native-record-check').checked = false
                row.classList.toggle('fi-selected', row.querySelector('.native-record-check').checked)
                if (matches) visible++
            }
            refreshGroups()
            const selected = selectedRows().length
            all.indeterminate = selected > 0 && selected < visible
            all.checked = visible > 0 && selected === visible
            all.disabled = visible === 0
            if (empty) empty.hidden = visible !== 0
            if (range)
                range.textContent = visible
                    ? ar
                        ? `عرض ١–${visible} من ${visible}`
                        : `Showing 1–${visible} of ${visible}`
                    : ar
                      ? 'لا سجلات'
                      : 'No records'
            if (selectedLabel)
                selectedLabel.textContent = selected
                    ? ar
                        ? `تم تحديد ${selected} سجلات`
                        : `${selected} records selected`
                    : ar
                      ? 'لم تحدد سجلات'
                      : 'No records selected'
            const previous = find('native-records-previous')
            const next = find('native-records-next')
            if (previous) previous.disabled = true
            if (next) next.disabled = true
            for (const button of [find('native-records-bulk-approve'), find('native-records-bulk-delete')])
                if (button) button.disabled = selected === 0
        }
        const selectedRows = () => rows().filter((row) => row.querySelector('.native-record-check')?.checked)
        const clearSelection = () => {
            for (const checkbox of root.querySelectorAll('.native-record-check')) checkbox.checked = false
            if (all) all.checked = false
        }
        const setApproved = (row) => {
            row.dataset.status = 'approved'
            const badge = row.querySelector('[data-native~="BadgeColumn"]')
            if (!badge) return
            badge.textContent = ar ? 'معتمد' : 'Approved'
            badge.classList.remove('fi-color-warning', 'fi-color-info', 'fi-color-danger')
            badge.classList.add('fi-color-success')
        }
        search.addEventListener('input', refresh)
        status.addEventListener('change', refresh)
        channel.addEventListener('change', refresh)
        find('native-records-clear')?.addEventListener('click', () => {
            search.value = ''
            status.value = 'all'
            channel.value = 'all'
            refresh()
        })
        filterButton.addEventListener('click', () => {
            const open = filterPanel.hidden
            filterPanel.hidden = !open
            filterButton.setAttribute('aria-expanded', String(open))
            if (open) filterPanel.querySelector('select')?.focus()
        })
        columnButton?.addEventListener('click', () => {
            const open = columnManager.hidden
            columnManager.hidden = !open
            columnButton.setAttribute('aria-expanded', String(open))
            if (open) columnManager.querySelector('input')?.focus()
        })
        columnManager?.querySelectorAll('[data-column-toggle]').forEach((toggle) => {
            toggle.addEventListener('change', () => {
                const column = toggle.dataset.columnToggle
                for (const cell of root.querySelectorAll('[data-column="' + column + '"]'))
                    cell.hidden = !toggle.checked
                refreshGroups()
            })
        })
        find('native-records-bulk-approve')?.addEventListener('click', () => {
            const selected = selectedRows()
            for (const row of selected) setApproved(row)
            clearSelection()
            refresh()
            announce(ar ? `تم اعتماد ${selected.length} سجلات` : `Approved ${selected.length} records`)
        })
        find('native-records-bulk-delete')?.addEventListener('click', () => {
            const selected = selectedRows()
            for (const row of selected) row.remove()
            clearSelection()
            refresh()
            announce(ar ? `تم حذف ${selected.length} سجلات` : `Deleted ${selected.length} records`)
        })
        all?.addEventListener('change', () => {
            for (const checkbox of root.querySelectorAll('.native-record-check')) checkbox.checked = all.checked
            refresh()
        })
        for (const checkbox of root.querySelectorAll('.native-record-check'))
            checkbox.addEventListener('change', refresh)
        for (const button of root.querySelectorAll('[data-record-action="view"]'))
            button.addEventListener('click', () => {
                const row = button.closest('tr')
                if (!row) return
                const dialog = find('view-request')
                dialog.querySelector('p').textContent = [
                    row.dataset.recordId,
                    row.querySelector('[data-column="service"] input').value,
                    row.querySelector('select').selectedOptions[0].textContent,
                    row.querySelector('[data-column="status"]').textContent.trim(),
                ].join(' · ')
                dialog.showModal()
            })
        for (const button of root.querySelectorAll('[data-record-reorder]'))
            button.addEventListener('click', () => {
                const row = button.closest('tr')
                if (!row) return
                const direction = button.dataset.recordReorder
                const sibling = direction === 'down' ? row.nextElementSibling : row.previousElementSibling
                if (!sibling) {
                    announce(
                        direction === 'down'
                            ? ar
                                ? 'السجل في نهاية القائمة'
                                : 'The record is already last'
                            : ar
                              ? 'السجل في بداية القائمة'
                              : 'The record is already first',
                    )
                    return
                }
                if (direction === 'down') row.parentElement.insertBefore(sibling, row)
                else row.parentElement.insertBefore(row, sibling)
                announce(
                    ar
                        ? `تم نقل الطلب ${row.dataset.recordId} ${direction === 'down' ? 'إلى الأسفل' : 'إلى الأعلى'}`
                        : `Moved request ${row.dataset.recordId} ${direction === 'down' ? 'down' : 'up'}`,
                )
            })
        root.querySelector('[data-sort="id"]')?.addEventListener('click', (event) => {
            const header = event.currentTarget.closest('th')
            const nextOrder = header.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending'
            header.setAttribute('aria-sort', nextOrder)
            const direction = nextOrder === 'ascending' ? 1 : -1
            rows()
                .sort((a, b) => (Number(a.dataset.recordId) - Number(b.dataset.recordId)) * direction)
                .forEach((row) => body.append(row))
            refreshGroups()
            announce(
                ar
                    ? nextOrder === 'ascending'
                        ? 'تم فرز الطلبات تصاعديًا'
                        : 'تم فرز الطلبات تنازليًا'
                    : `Requests sorted ${nextOrder}`,
            )
        })
        refresh()
    }
    if (page === 'tables')
        root.querySelectorAll('[data-empty-action]').forEach((button) =>
            button.addEventListener('click', () => {
                button.closest('.native-table-empty-example')?.setAttribute('data-retried', 'true')
                button.textContent = ar ? 'تمت إعادة المحاولة' : 'Retried'
                announce(ar ? 'تمت إعادة محاولة الحالة الفارغة' : 'Empty state retried')
            }),
        )
    if (page === 'widgets') {
        root.querySelectorAll('[data-widget-refresh]').forEach((button) =>
            button.addEventListener('click', () => {
                button.classList.add('fi-active')
                let status = button.parentElement.querySelector('[data-widget-feedback]')
                if (!status) {
                    status = document.createElement('span')
                    status.dataset.widgetFeedback = ''
                    status.setAttribute('role', 'status')
                    status.setAttribute('aria-live', 'polite')
                    button.insertAdjacentElement('afterend', status)
                }
                status.textContent = ar ? 'تم التحديث' : 'Updated'
            }),
        )
        root.querySelectorAll('[data-widget-logout]').forEach((button) =>
            button.addEventListener('click', () => {
                location.hash = ar ? '#ar/login' : '#login'
            }),
        )
    }
    return () => {}
}
