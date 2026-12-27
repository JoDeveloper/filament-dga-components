export function initEditors(root, ar) {
    const cleanups = []
    const query = (selector) => root.querySelector(selector)
    const add = (target, event, handler) => {
        if (!target) return
        target.addEventListener(event, handler)
        cleanups.push(() => target.removeEventListener(event, handler))
    }

    const dateInput = query('#native-date-picker')
    const dateCalendar = query('#native-date-calendar')
    const dateGrid = query('[data-calendar-grid]')
    const dateToggle = query('[data-date-toggle]')
    const dateStatus = query('[data-date-status]')
    const dayInMilliseconds = 24 * 60 * 60 * 1000
    const dateFromIso = (value, fallback = new Date(2026, 11, 27)) => {
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || '')
        return match ? new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3])) : fallback
    }
    const isoFromDate = (date) => {
        const year = String(date.getFullYear()).padStart(4, '0')
        const month = String(date.getMonth() + 1).padStart(2, '0')
        const day = String(date.getDate()).padStart(2, '0')
        return `${year}-${month}-${day}`
    }
    const dateState = {
        selected: dateInput?.value ? dateFromIso(dateInput.value) : null,
        view: dateFromIso(dateInput?.value),
    }
    const monthFormatter = new Intl.DateTimeFormat(ar ? 'ar-SA' : 'en-US', { month: 'long', year: 'numeric' })
    const dayFormatter = new Intl.DateTimeFormat(ar ? 'ar-SA' : 'en-US', {
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    })

    const renderCalendar = (focusDate = null) => {
        if (!dateGrid) return
        const year = dateState.view.getFullYear()
        const month = dateState.view.getMonth()
        const firstDay = new Date(year, month, 1).getDay()
        const daysInMonth = new Date(year, month + 1, 0).getDate()
        const weekdays = Array.from({ length: 7 }, (_, index) => new Date(2024, 0, 7 + index))
        dateGrid.replaceChildren()
        for (const weekday of weekdays) {
            const label = document.createElement('span')
            label.className = 'native-calendar-weekday'
            label.setAttribute('role', 'columnheader')
            label.textContent = new Intl.DateTimeFormat(ar ? 'ar-SA' : 'en-US', { weekday: 'short' }).format(
                weekday,
            )
            dateGrid.append(label)
        }
        for (let index = 0; index < firstDay; index += 1) {
            const blank = document.createElement('span')
            blank.className = 'native-calendar-blank'
            blank.setAttribute('role', 'gridcell')
            blank.setAttribute('aria-hidden', 'true')
            dateGrid.append(blank)
        }
        const selectedIso = dateState.selected ? isoFromDate(dateState.selected) : ''
        for (let day = 1; day <= daysInMonth; day += 1) {
            const current = new Date(year, month, day)
            const iso = isoFromDate(current)
            const button = document.createElement('button')
            button.className = 'fi-fo-date-time-picker-calendar-day'
            button.type = 'button'
            button.setAttribute('role', 'gridcell')
            button.setAttribute('aria-selected', String(iso === selectedIso))
            button.setAttribute('aria-label', dayFormatter.format(current))
            button.tabIndex = iso === selectedIso || (!selectedIso && day === 1) ? 0 : -1
            button.dataset.calendarDay = iso
            button.textContent = String(day)
            if (iso === selectedIso) button.classList.add('fi-selected')
            dateGrid.append(button)
        }
        query('#native-calendar-heading').textContent = monthFormatter.format(dateState.view)
        dateGrid.setAttribute(
            'aria-label',
            ar
                ? `أيام ${monthFormatter.format(dateState.view)}`
                : `Days in ${monthFormatter.format(dateState.view)}`,
        )
        if (focusDate) {
            const focus = Array.from(dateGrid.querySelectorAll('[data-calendar-day]')).find(
                (day) => day.dataset.calendarDay === isoFromDate(focusDate),
            )
            ;(focus || dateGrid.querySelector('[data-calendar-day]'))?.focus()
        }
    }

    const closeCalendar = (restoreFocus = true) => {
        if (!dateCalendar) return
        dateCalendar.setAttribute('hidden', '')
        dateToggle?.setAttribute('aria-expanded', 'false')
        if (restoreFocus) dateToggle?.focus()
    }
    const openCalendar = () => {
        if (!dateCalendar) return
        renderCalendar(dateState.selected)
        dateCalendar.removeAttribute('hidden')
        dateToggle?.setAttribute('aria-expanded', 'true')
        const selected = dateGrid?.querySelector('.fi-selected') || dateGrid?.querySelector('[data-calendar-day]')
        selected?.focus()
    }
    const selectDate = (value) => {
        const selected = dateFromIso(value)
        dateState.selected = selected
        dateState.view = new Date(selected.getFullYear(), selected.getMonth(), 1)
        if (dateInput) dateInput.value = isoFromDate(selected)
        renderCalendar()
        dateStatus.textContent = ar ? 'تم اختيار التاريخ.' : 'Date selected.'
        closeCalendar()
    }
    add(dateToggle, 'click', () => (dateCalendar?.hasAttribute('hidden') ? openCalendar() : closeCalendar()))
    add(dateInput, 'keydown', (event) => {
        if (event.key === 'Enter' || event.key === 'ArrowDown') {
            event.preventDefault()
            openCalendar()
        }
    })
    add(dateGrid, 'click', (event) => {
        const day = event.target.closest('[data-calendar-day]')
        if (day) selectDate(day.dataset.calendarDay)
    })
    add(dateGrid, 'keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault()
            closeCalendar()
            return
        }
        const current = event.target.closest('[data-calendar-day]')
        if (!current) return
        const date = dateFromIso(current.dataset.calendarDay)
        const horizontal = ar ? { ArrowRight: -1, ArrowLeft: 1 } : { ArrowRight: 1, ArrowLeft: -1 }
        const delta = horizontal[event.key] ?? { ArrowDown: 7, ArrowUp: -7 }[event.key]
        if (delta === undefined && event.key !== 'Enter' && event.key !== ' ') return
        event.preventDefault()
        if (event.key === 'Enter' || event.key === ' ') {
            selectDate(current.dataset.calendarDay)
            return
        }
        const next = new Date(date.getTime() + delta * dayInMilliseconds)
        dateState.view = new Date(next.getFullYear(), next.getMonth(), 1)
        renderCalendar(next)
    })
    add(dateCalendar, 'keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault()
            closeCalendar()
        }
    })
    for (const shift of root.querySelectorAll('[data-calendar-shift]')) {
        add(shift, 'click', () => {
            const monthDelta = shift.dataset.calendarShift === 'next' ? 1 : -1
            dateState.view = new Date(dateState.view.getFullYear(), dateState.view.getMonth() + monthDelta, 1)
            renderCalendar()
            dateStatus.textContent = ar ? 'تم تغيير الشهر.' : 'Month changed.'
        })
    }
    add(query('[data-date-today]'), 'click', () => {
        const today = new Date()
        selectDate(isoFromDate(today))
        dateStatus.textContent = ar ? 'تم اختيار اليوم.' : 'Today selected.'
    })
    add(query('[data-date-clear]'), 'click', () => {
        dateState.selected = null
        if (dateInput) dateInput.value = ''
        renderCalendar()
        dateStatus.textContent = ar ? 'تم مسح التاريخ.' : 'Date cleared.'
    })
    renderCalendar()

    for (const upload of root.querySelectorAll('[data-upload-root]')) {
        const input = upload.querySelector('input[type=file]')
        const previews = upload.querySelector('[data-upload-previews]')
        const files = []
        const previewTypes = new Set([
            'image/png',
            'image/jpeg',
            'image/gif',
            'image/webp',
            'audio/mpeg',
            'audio/ogg',
            'audio/wav',
            'video/mp4',
            'video/webm',
        ])
        const copyFilesToInput = () => {
            if (typeof DataTransfer === 'undefined' || !input) return
            const transfer = new DataTransfer()
            files.forEach((file) => transfer.items.add(file))
            input.files = transfer.files
        }
        const renderFiles = () => {
            previews.replaceChildren()
            files.forEach((file, index) => {
                const item = document.createElement('div')
                item.className = 'fi-fo-file-upload-preview'
                item.dataset.fileIndex = String(index)
                const row = document.createElement('div')
                row.className = 'fi-fo-file-upload-preview-header'
                const name = document.createElement('span')
                name.className = 'fi-fo-file-upload-preview-name'
                name.textContent = `${file.name} · ${Math.ceil(file.size / 1024)} KB`
                const remove = document.createElement('button')
                remove.className = 'fi-icon-btn fi-fo-file-upload-remove-btn'
                remove.type = 'button'
                remove.dataset.uploadRemove = String(index)
                remove.setAttribute('aria-label', ar ? `إزالة ${file.name}` : `Remove ${file.name}`)
                remove.textContent = '×'
                row.append(name, remove)
                item.append(row)
                const media = document.createElement('div')
                media.className = 'fi-fo-file-upload-preview-media'
                item.append(media)
                previews.append(item)
                if (!previewTypes.has(file.type) || file.size > 10 * 1024 * 1024) return
                const reader = new FileReader()
                reader.addEventListener('load', () => {
                    if (
                        files[index] !== file ||
                        typeof reader.result !== 'string' ||
                        !reader.result.startsWith(`data:${file.type};`)
                    )
                        return
                    const element = file.type.startsWith('image/')
                        ? document.createElement('img')
                        : document.createElement(file.type.startsWith('audio/') ? 'audio' : 'video')
                    element.src = reader.result
                    element.setAttribute('aria-label', file.name)
                    if (element instanceof HTMLMediaElement) element.controls = true
                    if (element instanceof HTMLImageElement) element.alt = file.name
                    media.append(element)
                })
                reader.readAsDataURL(file)
            })
        }
        const setFiles = (incoming) => {
            files.splice(0, files.length, ...incoming)
            copyFilesToInput()
            renderFiles()
        }
        add(input, 'change', () => setFiles(Array.from(input.files ?? [])))
        add(upload, 'dragover', (event) => {
            event.preventDefault()
            upload.classList.add('fi-fo-file-upload-dragging')
        })
        add(upload, 'dragleave', () => upload.classList.remove('fi-fo-file-upload-dragging'))
        add(upload, 'drop', (event) => {
            event.preventDefault()
            upload.classList.remove('fi-fo-file-upload-dragging')
            if (event.dataTransfer?.files?.length) setFiles(Array.from(event.dataTransfer.files))
        })
        add(previews, 'click', (event) => {
            const button = event.target.closest('[data-upload-remove]')
            if (!button) return
            files.splice(Number(button.dataset.uploadRemove), 1)
            copyFilesToInput()
            renderFiles()
        })
    }

    const richEditor = query('[contenteditable][id="native-rich-editor"]')
    for (const button of root.querySelectorAll('[data-editor-action]')) {
        add(button, 'mousedown', (event) => event.preventDefault())
        add(button, 'click', () => {
            const action = button.dataset.editorAction
            richEditor?.focus()
            if (action === 'bold') document.execCommand('bold')
            if (action === 'italic') document.execCommand('italic')
            if (action === 'bullet') document.execCommand('insertUnorderedList')
            button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'))
        })
    }

    const markdown = query('#native-markdown-editor')
    const preview = query('[data-markdown-preview]')
    const toggle = query('[data-markdown-toggle]')
    add(toggle, 'click', () => {
        const open = preview.hasAttribute('hidden')
        if (open) {
            preview.textContent = markdown.value.replace(/^# (.*)$/gm, '$1').replace(/\*\*(.*?)\*\*/g, '$1')
            preview.removeAttribute('hidden')
        } else preview.setAttribute('hidden', '')
        toggle.setAttribute('aria-pressed', String(open))
    })

    const code = query('#native-code-editor')
    add(code, 'input', () => {
        const status = query('[data-editor-status]')
        if (status) status.textContent = ar ? 'تم تحديث الكود.' : 'Code updated.'
    })

    return () => cleanups.forEach((cleanup) => cleanup())
}
