export function initCollections(root, ar) {
    const status = (selector, message) => {
        const element = root.querySelector(selector)
        if (element) element.textContent = message
    }

    const addTag = (input) => {
        const value = input.value.trim().replace(/,$/, '').trim()
        if (!value) return
        const list = input.closest('[data-tags-input]').querySelector('[data-tags-list]')
        const tag = document.createElement('span')
        tag.className = 'fi-fo-tags-input-tag fi-badge'
        tag.dataset.tag = value.toLowerCase()
        const label = document.createElement('span')
        label.className = 'fi-badge-label'
        label.textContent = value
        const remove = document.createElement('button')
        remove.type = 'button'
        remove.className = 'fi-badge-delete-btn'
        remove.dataset.removeTag = ''
        remove.setAttribute('aria-label', ar ? `حذف ${value}` : `Remove ${value}`)
        remove.textContent = '×'
        tag.append(label, remove)
        list.insertBefore(tag, input)
        input.value = ''
        input.focus()
    }

    const tagInput = root.querySelector('[data-tag-input]')
    if (tagInput) {
        tagInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ',') {
                event.preventDefault()
                addTag(tagInput)
            }
            if (event.key === 'Backspace' && !tagInput.value) {
                const tags = root.querySelectorAll('[data-tags-list] [data-tag]')
                tags[tags.length - 1]?.remove()
            }
        })
        tagInput.addEventListener('blur', () => {
            if (tagInput.value.trim()) addTag(tagInput)
        })
    }

    root.addEventListener('click', (event) => {
        const removeTag = event.target.closest('[data-remove-tag]')
        if (removeTag) {
            removeTag.closest('[data-tag]')?.remove()
            return
        }
        const removeKey = event.target.closest('[data-remove-key]')
        if (removeKey) {
            const rows = root.querySelectorAll('[data-key-value-rows] tr')
            if (rows.length > 1) {
                removeKey.closest('tr').remove()
                status('[data-key-status]', ar ? 'تم حذف الصف' : 'Row removed')
            }
            return
        }
        if (event.target.closest('[data-add-key]')) {
            const rows = root.querySelector('[data-key-value-rows]')
            const row = rows.querySelector('tr').cloneNode(true)
            row.querySelector('[data-key]').value = ''
            row.querySelector('[data-value]').value = ''
            rows.append(row)
            row.querySelector('[data-key]').focus()
            status('[data-key-status]', ar ? 'تمت إضافة صف' : 'Row added')
            return
        }
        const removeRepeater = event.target.closest('[data-remove-repeater]')
        if (removeRepeater) {
            const items = root.querySelectorAll('[data-repeater-item]')
            if (items.length > 1) {
                removeRepeater.closest('[data-repeater-item]').remove()
                status('[data-repeater-status]', ar ? 'تم حذف جهة الاتصال' : 'Contact removed')
            }
            return
        }
        if (event.target.closest('[data-add-repeater]')) {
            const items = root.querySelector('[data-repeater-items]')
            const item = items.querySelector('[data-repeater-item]').cloneNode(true)
            item.querySelector('[data-repeater-name]').value = ''
            item.querySelector('[data-repeater-name]').placeholder = ar ? 'اسم جهة الاتصال' : 'Contact name'
            item.querySelector('.fi-fo-repeater-item-label').textContent = ar ? 'جهة اتصال جديدة' : 'New contact'
            items.append(item)
            item.querySelector('[data-repeater-name]').focus()
            status('[data-repeater-status]', ar ? 'تمت إضافة جهة اتصال' : 'Contact added')
            return
        }
        const moveUp = event.target.closest('[data-move-up]')
        if (moveUp) {
            const item = moveUp.closest('[data-repeater-item]')
            item.previousElementSibling?.before(item)
            item.querySelector('[data-repeater-name]')?.focus()
            return
        }
        const moveDown = event.target.closest('[data-move-down]')
        if (moveDown) {
            const item = moveDown.closest('[data-repeater-item]')
            item.nextElementSibling?.after(item)
            item.querySelector('[data-repeater-name]')?.focus()
            return
        }
        const toggleRepeater = event.target.closest('[data-toggle-repeater]')
        if (toggleRepeater) {
            const item = toggleRepeater.closest('[data-repeater-item]')
            const content = item.querySelector('.fi-fo-repeater-item-content')
            const expanded = toggleRepeater.getAttribute('aria-expanded') === 'true'
            toggleRepeater.setAttribute('aria-expanded', String(!expanded))
            toggleRepeater.setAttribute(
                'aria-label',
                expanded ? (ar ? 'توسيع العنصر' : 'Expand item') : ar ? 'طي العنصر' : 'Collapse item',
            )
            content.hidden = expanded
            return
        }
        const removeBuilder = event.target.closest('[data-remove-builder]')
        if (removeBuilder) {
            const items = root.querySelectorAll('[data-builder-item]')
            if (items.length > 1) {
                removeBuilder.closest('[data-builder-item]').remove()
                status('[data-builder-status]', ar ? 'تم حذف الكتلة' : 'Block removed')
            }
            return
        }
        if (event.target.closest('[data-add-builder]')) {
            const type = root.querySelector('[data-builder-type]').value
            const items = root.querySelector('[data-builder-items]')
            const item = items.querySelector('[data-builder-item]').cloneNode(true)
            const title =
                type === 'approval'
                    ? ar
                        ? 'اعتماد'
                        : 'Approval'
                    : type === 'notify'
                      ? ar
                          ? 'إشعار'
                          : 'Notify'
                      : ar
                        ? 'مراجعة'
                        : 'Review'
            item.dataset.block = type
            item.querySelector('.fi-fo-builder-item-header-label').textContent = title
            item.querySelectorAll('input').forEach((field) => {
                field.value = ''
            })
            items.append(item)
            item.querySelector('input, select')?.focus()
            status('[data-builder-status]', ar ? 'تمت إضافة الكتلة' : 'Block added')
            return
        }
        const toggleBuilder = event.target.closest('[data-toggle-builder]')
        if (toggleBuilder) {
            const item = toggleBuilder.closest('[data-builder-item]')
            const content = item.querySelector('.fi-fo-builder-item-content')
            const expanded = toggleBuilder.getAttribute('aria-expanded') === 'true'
            toggleBuilder.setAttribute('aria-expanded', String(!expanded))
            content.hidden = expanded
            return
        }
        const removeQuery = event.target.closest('[data-remove-query]')
        if (removeQuery) {
            const rules = root.querySelectorAll('[data-query-rule]')
            if (rules.length > 1) {
                removeQuery.closest('[data-query-rule]').remove()
                status('[data-query-status]', ar ? 'تم حذف القاعدة' : 'Rule removed')
            }
            return
        }
        if (event.target.closest('[data-add-query]')) {
            const rules = root.querySelector('[data-query-rules]')
            const rule = rules.querySelector('[data-query-rule]').cloneNode(true)
            rule.querySelector('input').value = ''
            rules.append(rule)
            rule.querySelector('select, input')?.focus()
            status('[data-query-status]', ar ? 'تمت إضافة قاعدة' : 'Rule added')
        }
    })

    root.querySelectorAll('[data-repeater-name]').forEach((input) => {
        input.addEventListener('input', () => {
            const item = input.closest('[data-repeater-item]')
            const label = item.querySelector('.fi-fo-repeater-item-label')
            label.textContent = input.value.trim() || (ar ? 'جهة اتصال جديدة' : 'New contact')
        })
    })
}
