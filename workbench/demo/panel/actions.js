const actionMessage = (root, message) => {
    let status = root.querySelector('[data-native-action-status]')

    if (!status) {
        status = document.createElement('p')
        status.className =
            'fi-no-notification fi-inline fi-color fi-color-success fi-status-success native-action-status'
        status.setAttribute('role', 'status')
        status.setAttribute('aria-live', 'polite')
        status.dataset.nativeActionStatus = ''
        root.prepend(status)
    }

    status.textContent = message
}

const closeDialog = (dialog, restore) => {
    if (!dialog) return

    if (typeof dialog.close === 'function') dialog.close()
    else dialog.removeAttribute('open')

    restore?.focus({ preventScroll: true })
}

export function initActions(root, ar) {
    if (!root) return () => {}

    const cleanups = []
    const listen = (target, type, handler) => {
        target?.addEventListener(type, handler)
        if (target) cleanups.push(() => target.removeEventListener(type, handler))
    }
    const openDialog = (id, trigger) => {
        const dialog = root.querySelector('#' + CSS.escape(id))
        if (!dialog) return

        dialog.dataset.restoreFocusId = trigger?.id || ''
        if (typeof dialog.showModal === 'function') dialog.showModal()
        else dialog.setAttribute('open', '')
        dialog.querySelector('[data-close-dialog], [data-confirm-action]')?.focus()
    }

    for (const trigger of root.querySelectorAll('[data-open-dialog]')) {
        listen(trigger, 'click', () => openDialog(trigger.dataset.openDialog, trigger))
    }

    for (const dialog of root.querySelectorAll('dialog')) {
        for (const close of dialog.querySelectorAll('[data-close-dialog]')) {
            listen(close, 'click', () => {
                const trigger = dialog.dataset.restoreFocusId
                    ? root.querySelector('#' + CSS.escape(dialog.dataset.restoreFocusId))
                    : null
                closeDialog(dialog, trigger)
            })
        }
        listen(dialog, 'cancel', (event) => {
            event.preventDefault()
            const trigger = dialog.dataset.restoreFocusId
                ? root.querySelector('#' + CSS.escape(dialog.dataset.restoreFocusId))
                : null
            closeDialog(dialog, trigger)
        })
        listen(dialog, 'click', (event) => {
            if (event.target !== dialog) return
            const trigger = dialog.dataset.restoreFocusId
                ? root.querySelector('#' + CSS.escape(dialog.dataset.restoreFocusId))
                : null
            closeDialog(dialog, trigger)
        })
    }

    for (const action of root.querySelectorAll('[data-action="toast"]')) {
        listen(action, 'click', (event) => {
            if (action.tagName === 'A') event.preventDefault()
            actionMessage(root, action.dataset.message || (ar ? 'تم تنفيذ الإجراء.' : 'Action completed.'))
        })
    }

    const confirm = root.querySelector('[data-confirm-action]')
    listen(confirm, 'click', () => {
        const dialog = confirm.closest('dialog')
        const trigger = dialog?.dataset.restoreFocusId
            ? root.querySelector('#' + CSS.escape(dialog.dataset.restoreFocusId))
            : null
        closeDialog(dialog, trigger)
        actionMessage(root, ar ? 'تم حذف الطلب التجريبي.' : 'The sample request was deleted.')
    })

    const menuTrigger = root.querySelector('#native-action-menu-trigger')
    const menu = root.querySelector('#native-action-menu')
    const menuItems = menu ? [...menu.querySelectorAll('[role="menuitem"]')] : []
    const setMenu = (open, focusFirst = false) => {
        if (!menu || !menuTrigger) return
        menu.hidden = !open
        menuTrigger.setAttribute('aria-expanded', String(open))
        if (open && focusFirst) menuItems[0]?.focus()
    }
    listen(menuTrigger, 'click', () => setMenu(menu?.hidden ?? true, true))
    listen(menuTrigger, 'keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
            event.preventDefault()
            setMenu(true, true)
        }
    })
    listen(menu, 'keydown', (event) => {
        const index = menuItems.indexOf(document.activeElement)
        if (event.key === 'Escape') {
            event.preventDefault()
            setMenu(false)
            menuTrigger.focus()
        } else if (event.key === 'ArrowDown') {
            event.preventDefault()
            menuItems[(index + 1) % menuItems.length]?.focus()
        } else if (event.key === 'ArrowUp') {
            event.preventDefault()
            menuItems[(index - 1 + menuItems.length) % menuItems.length]?.focus()
        }
    })
    listen(document, 'click', (event) => {
        if (!menu || menu.hidden || menu.contains(event.target) || menuTrigger?.contains(event.target)) return
        setMenu(false)
    })
    for (const item of menuItems) listen(item, 'click', () => setMenu(false))

    const selectionInputs = [...root.querySelectorAll('[data-action-selection]')]
    const selectionStatus = root.querySelector('[data-selection-status]')
    const updateSelection = () => {
        if (!selectionStatus) return
        const selected = selectionInputs.filter((input) => input.checked).length
        selectionStatus.textContent = selected
            ? ar
                ? `${selected} سجلات محددة`
                : `${selected} ${selected === 1 ? 'record' : 'records'} selected`
            : ar
              ? 'لم يتم اختيار سجلات'
              : 'No records selected'
    }
    for (const input of selectionInputs) listen(input, 'change', updateSelection)
    listen(root.querySelector('[data-select-all]'), 'click', () => {
        const allSelected = selectionInputs.length > 0 && selectionInputs.every((input) => input.checked)
        selectionInputs.forEach((input) => {
            input.checked = !allSelected
        })
        updateSelection()
    })
    updateSelection()

    return () => cleanups.splice(0).forEach((cleanup) => cleanup())
}

export function initNotifications(root, ar) {
    if (!root) return () => {}

    const cleanups = []
    const listen = (target, type, handler) => {
        target?.addEventListener(type, handler)
        if (target) cleanups.push(() => target.removeEventListener(type, handler))
    }
    const toast = (message, color = 'success') => {
        let stack = root.querySelector('[data-native-toast-stack]')
        if (!stack) {
            stack = document.createElement('div')
            stack.className = 'fi-no native-notification-toast-portal'
            stack.dataset.nativeToastStack = ''
            stack.setAttribute('role', 'status')
            stack.setAttribute('aria-live', 'polite')
            root.prepend(stack)
        }
        const item = document.createElement('div')
        item.className = `fi-no-notification fi-inline fi-color fi-color-${color} fi-status-${color}`
        const icon = document.createElement('span')
        icon.className = 'fi-no-notification-icon'
        icon.setAttribute('aria-hidden', 'true')
        icon.textContent = color === 'success' ? '✓' : color === 'danger' ? '!' : color === 'warning' ? '!' : 'i'
        const main = document.createElement('div')
        main.className = 'fi-no-notification-main'
        const text = document.createElement('div')
        text.className = 'fi-no-notification-text'
        const body = document.createElement('div')
        body.className = 'fi-no-notification-body'
        body.textContent = message
        const dismiss = document.createElement('button')
        dismiss.className = 'fi-no-notification-close-btn fi-icon-btn'
        dismiss.type = 'button'
        dismiss.setAttribute('aria-label', ar ? 'إغلاق' : 'Dismiss')
        dismiss.textContent = '×'
        dismiss.addEventListener('click', () => item.remove(), { once: true })
        text.append(body)
        main.append(text)
        item.append(icon, main, dismiss)
        stack.prepend(item)
    }

    for (const button of root.querySelectorAll('[data-notification]')) {
        listen(button, 'click', () => {
            const type = button.dataset.notification
            const message = button.textContent.trim()
            toast(
                message,
                type === 'danger'
                    ? 'danger'
                    : type === 'warning'
                      ? 'warning'
                      : type === 'info'
                        ? 'info'
                        : 'success',
            )
        })
    }

    for (const button of root.querySelectorAll('[data-dismiss-notification]')) {
        listen(button, 'click', () =>
            button.closest('[data-notification-card], .native-notification-inline')?.remove(),
        )
    }

    const countUnread = () => root.querySelectorAll('[data-db-notification][data-unread="true"]').length
    const updateCount = () => {
        const badge = root.querySelector('#native-unread-count .fi-badge-label')
        if (badge) badge.textContent = String(countUnread())
        const list = root.querySelector('.native-database-notifications .fi-no-notifications')
        const empty = root.querySelector('.native-database-empty')
        if (empty) empty.hidden = !!list?.querySelector('[data-db-notification]')
    }
    const markRead = (item) => {
        item.dataset.unread = 'false'
        item.classList.remove('fi-no-notification-unread-ctn')
        item.classList.add('fi-no-notification-read-ctn')
        item.querySelector('.fi-sr-only')?.remove()
        const action = item.querySelector('[data-mark-read]')
        if (action) {
            action.setAttribute('aria-label', ar ? 'مقروء' : 'Read')
            action.disabled = true
        }
        updateCount()
    }
    for (const button of root.querySelectorAll('[data-mark-read]'))
        listen(button, 'click', () => markRead(button.closest('[data-db-notification]')))
    listen(root.querySelector('[data-mark-all]'), 'click', () =>
        root.querySelectorAll('[data-db-notification][data-unread="true"]').forEach(markRead),
    )
    listen(root.querySelector('[data-clear-all]'), 'click', () => {
        root.querySelectorAll('[data-db-notification]').forEach((item) => item.remove())
        updateCount()
    })
    const loading = root.querySelector('[data-notification-loading]')
    listen(loading, 'click', () => {
        loading.disabled = true
        loading.setAttribute('aria-busy', 'true')
        window.setTimeout(() => {
            loading.disabled = false
            loading.removeAttribute('aria-busy')
            toast(ar ? 'اكتمل تحميل الإشعارات.' : 'Notifications loaded.', 'success')
        }, 260)
    })
    updateCount()

    return () => cleanups.splice(0).forEach((cleanup) => cleanup())
}
