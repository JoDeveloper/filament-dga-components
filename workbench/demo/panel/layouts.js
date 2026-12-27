export function initLayouts(root, ar) {
    if (!root) return () => {}

    const cleanups = []
    const counter = root.querySelector('#counter-add')
    const onCounter = () => {
        const value = root.querySelector('#counter-value')
        const next = Number(value?.value || value?.textContent || 0) + 1
        if (value) {
            value.value = String(next)
            value.textContent = String(next)
        }
    }
    counter?.addEventListener('click', onCounter)
    cleanups.push(() => counter?.removeEventListener('click', onCounter))
    const tabs = root.querySelectorAll('[data-layout-tabs]')

    tabs.forEach((tabGroup) => {
        const tabButtons = [...tabGroup.querySelectorAll('[data-layout-tab]')]
        const activate = (name, moveFocus = false) => {
            tabButtons.forEach((button) => {
                const active = button.dataset.layoutTab === name
                button.setAttribute('aria-selected', String(active))
                button.classList.toggle('fi-active', active)
                button.tabIndex = active ? 0 : -1
                const panel = tabGroup.querySelector(`[data-layout-panel="${button.dataset.layoutTab}"]`)
                if (panel) panel.hidden = !active
            })
            if (moveFocus) tabGroup.querySelector(`[data-layout-tab="${name}"]`)?.focus()
        }
        const onClick = (event) => activate(event.currentTarget.dataset.layoutTab)
        const onKeydown = (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key)) return
            const vertical = tabGroup.dataset.layoutTabs === 'vertical'
            const directionKey = vertical ? ['ArrowUp', 'ArrowDown'] : ['ArrowLeft', 'ArrowRight']
            if (!directionKey.includes(event.key) && !['Home', 'End'].includes(event.key)) return
            event.preventDefault()
            const forward = vertical
                ? event.key === 'ArrowDown'
                : ar
                  ? event.key === 'ArrowLeft'
                  : event.key === 'ArrowRight'
            const backward = vertical
                ? event.key === 'ArrowUp'
                : ar
                  ? event.key === 'ArrowRight'
                  : event.key === 'ArrowLeft'
            const current = tabButtons.indexOf(event.currentTarget)
            const next =
                event.key === 'Home'
                    ? 0
                    : event.key === 'End'
                      ? tabButtons.length - 1
                      : forward
                        ? (current + 1) % tabButtons.length
                        : backward
                          ? (current - 1 + tabButtons.length) % tabButtons.length
                          : current
            activate(tabButtons[next].dataset.layoutTab, true)
        }
        tabButtons.forEach((button) => {
            button.addEventListener('click', onClick)
            button.addEventListener('keydown', onKeydown)
        })
        cleanups.push(() =>
            tabButtons.forEach((button) => {
                button.removeEventListener('click', onClick)
                button.removeEventListener('keydown', onKeydown)
            }),
        )
        const initial =
            tabButtons.find((button) => button.getAttribute('aria-selected') === 'true') ?? tabButtons[0]
        if (initial) activate(initial.dataset.layoutTab)
    })

    const wizard = root.querySelector('[data-native="Wizard"]')
    if (wizard) {
        const steps = [...wizard.querySelectorAll('[data-layout-step]')]
        const panels = [...wizard.querySelectorAll('[data-layout-step-panel]')]
        const previous = wizard.querySelector('[data-layout-prev]')
        const next = wizard.querySelector('[data-layout-next]')
        const submit = wizard.querySelector('[data-layout-submit]')
        const status = wizard.querySelector('[data-layout-wizard-status]')
        let active = 0
        const render = () => {
            steps.forEach((step, index) => {
                const selected = index === active
                step.classList.toggle('fi-active', selected)
                if (selected) step.setAttribute('aria-current', 'step')
                else step.removeAttribute('aria-current')
            })
            panels.forEach((panel, index) => {
                panel.hidden = index !== active
            })
            if (previous) previous.disabled = active === 0
            if (next) next.hidden = active === steps.length - 1
            if (submit) submit.hidden = active !== steps.length - 1
            if (status)
                status.textContent = `${ar ? 'الحالية' : 'Current'} ${active + 1} ${ar ? 'من' : 'of'} ${steps.length}`
        }
        const setStep = (event) => {
            active = Number(event.currentTarget.dataset.layoutStep)
            render()
        }
        const move = (delta) => {
            active = Math.max(0, Math.min(steps.length - 1, active + delta))
            render()
        }
        steps.forEach((step) => {
            step.addEventListener('click', setStep)
            cleanups.push(() => step.removeEventListener('click', setStep))
        })
        const onPrevious = () => move(-1)
        const onNext = () => move(1)
        const onSubmit = () => {
            if (status) status.textContent = ar ? 'تم إرسال الطلب بنجاح.' : 'Request submitted successfully.'
        }
        previous?.addEventListener('click', onPrevious)
        next?.addEventListener('click', onNext)
        submit?.addEventListener('click', onSubmit)
        cleanups.push(() => {
            previous?.removeEventListener('click', onPrevious)
            next?.removeEventListener('click', onNext)
            submit?.removeEventListener('click', onSubmit)
        })
        render()
    }

    root.querySelectorAll('[data-layout-action]').forEach((button) => {
        const action = () => {
            const status = root.querySelector('[data-layout-status]')
            if (!status) return
            const messages = {
                submit: ar ? 'تم اعتماد المعاينة بنجاح.' : 'Preview submitted successfully.',
                settings: ar ? 'إعدادات المعاينة مفعّلة.' : 'Preview settings are active.',
                upload: ar ? 'تمت إضافة المرفق التجريبي.' : 'Sample attachment added.',
            }
            status.textContent = messages[button.dataset.layoutAction] ?? ''
            if (button.dataset.layoutAction === 'upload') {
                const title = root.querySelector('[data-layout-empty-title]')
                const description = root.querySelector('[data-layout-empty-description]')
                if (title) title.textContent = ar ? 'تمت إضافة المرفق' : 'Attachment added'
                if (description)
                    description.textContent = ar
                        ? 'يمكنك استبداله أو حذفه من النموذج.'
                        : 'You can replace or remove it from the form.'
            }
        }
        button.addEventListener('click', action)
        cleanups.push(() => button.removeEventListener('click', action))
    })

    root.querySelectorAll('[data-copy-entry]').forEach((button) => {
        const copy = async () => {
            const status = root.querySelector('[data-infolist-status]')
            try {
                if (!navigator.clipboard?.writeText) throw new Error('Clipboard API unavailable')
                await navigator.clipboard.writeText(button.dataset.copyEntry)
                if (status) status.textContent = ar ? 'تم نسخ اللون' : 'Color copied'
            } catch {
                if (status)
                    status.textContent = ar
                        ? 'تعذر النسخ. انسخ القيمة يدويًا.'
                        : 'Copy unavailable. Copy the value manually.'
            }
        }
        button.addEventListener('click', copy)
        cleanups.push(() => button.removeEventListener('click', copy))
    })

    return () => cleanups.forEach((cleanup) => cleanup())
}
