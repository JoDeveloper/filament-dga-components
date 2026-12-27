export function initBulkActions(root, ar) {
    const selector = root.querySelector('#bulk-operation')
    const feedback = root.querySelector('#bulk-feedback')
    const dialog = root.querySelector('#bulk-dialog')
    const title = root.querySelector('#bulk-heading')
    const details = root.querySelector('#bulk-details')
    function preview(action, ids) {
        if (!ids.length) {
            feedback.textContent = ar ? 'حدّد طلبًا أولًا.' : 'Select at least one request first.'
            root.querySelector('[data-action-selection]').focus()
            return
        }
        feedback.textContent = ''
        title.textContent = action
        details.textContent = (ar ? 'أرقام الطلبات ' : 'Request IDs ') + ids.join(ar ? '، ' : ', ')
        dialog.showModal()
    }
    root.querySelector('#bulk-preview').onclick = () => {
        const selected = [...root.querySelectorAll('[data-action-selection]:checked')]
        preview(
            selector.selectedOptions[0].textContent,
            selected.map((el) => el.value),
        )
    }
    for (const trigger of root.querySelectorAll('[data-trash-action]')) {
        trigger.onclick = () => preview(trigger.textContent.trim(), ['2046'])
    }
    root.querySelector('#bulk-confirm').onclick = () => {
        feedback.textContent = [
            title.textContent,
            details.textContent,
            ar ? 'اكتملت المعاينة' : 'Preview complete',
        ].join(' · ')
        dialog.close()
    }
}
