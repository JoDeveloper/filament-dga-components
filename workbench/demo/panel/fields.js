// Native Filament field interactions for the offline panel preview.
export function initFields(root, ar) {
    const fields = root.querySelector('[data-page="fields"]')
    const choices = root.querySelector('[data-page="choices"]')

    if (fields && !fields.dataset.initialized) {
        fields.dataset.initialized = 'true'
        const duration = root.querySelector('#field-duration')
        const lookup = root.querySelector('#field-lookup')
        const hidden = root.querySelector('#field-request-id')
        duration.oninput = () => {
            const hours = duration.valueAsNumber * 24
            root.querySelector('#field-hours').value =
                duration.validity.valid && Number.isFinite(hours)
                    ? new Intl.NumberFormat(ar ? 'ar' : 'en', {
                          style: 'unit',
                          unit: 'hour',
                          unitDisplay: 'long',
                      }).format(hours)
                    : ar
                      ? 'أدخل عددًا من 1 إلى 30.'
                      : 'Enter a number from 1 to 30.'
        }
        lookup.onchange = () => {
            hidden.value = lookup.value
            root.querySelector('#field-state').value = hidden.value
            root.querySelector('#field-result').value = lookup.selectedOptions[0].dataset.service
        }
        duration.oninput()
        lookup.onchange()
        const range = fields.querySelector('#field-range')
        const rangeValue = fields.querySelector('#field-range-value')
        const vertical = fields.querySelector('#field-range-vertical')
        const verticalValue = fields.querySelector('#field-range-vertical-value')
        const color = fields.querySelector('#field-color')
        const colorValue = fields.querySelector('#field-color-value')
        const status = fields.querySelector('#field-status')
        const file = fields.querySelector('#field-file')
        const fileLabel = fields.querySelector('#field-file-label')
        const textInput = fields.querySelector('#field-text')
        const emailInput = fields.querySelector('#field-email')
        const textError = fields.querySelector('#field-text-error')
        const emailError = fields.querySelector('#field-email-error')
        const validateMessage = ar ? 'الإدخالات صالحة.' : 'Inputs are valid.'
        const invalidMessage = ar ? 'راجع الحقول المميزة.' : 'Review the highlighted fields.'
        range?.addEventListener('input', () => {
            rangeValue.value = range.value
            rangeValue.textContent = range.value
        })
        vertical?.addEventListener('input', () => {
            verticalValue.value = vertical.value
            verticalValue.textContent = vertical.value
        })
        color?.addEventListener('input', () => {
            colorValue.value = color.value.toUpperCase()
            colorValue.textContent = color.value.toUpperCase()
        })
        file?.addEventListener('change', () => {
            const count = file.files?.length || 0
            fileLabel.textContent = count
                ? ar
                    ? `${count} ملف محدد`
                    : `${count} file${count === 1 ? '' : 's'} selected`
                : ar
                  ? 'PDF أو PNG أو JPG، بحد أقصى 5 ميجابايت.'
                  : 'PDF, PNG or JPG, maximum 5 MB.'
        })
        fields.querySelectorAll('.fi-one-time-code-input-digit').forEach((input, index, inputs) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/[^0-9]/g, '').slice(-1)
                if (input.value && inputs[index + 1]) inputs[index + 1].focus()
            })
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !input.value && inputs[index - 1]) inputs[index - 1].focus()
            })
        })
        const validate = () => {
            const checks = [
                [
                    textInput,
                    textError,
                    textInput?.value.trim() ? '' : ar ? 'أدخل الاسم الكامل.' : 'Enter the full name.',
                ],
                [
                    emailInput,
                    emailError,
                    /^[^\s@]+@[^\s@]+\.[^\s@]+$/u.test(emailInput?.value.trim() || '')
                        ? ''
                        : ar
                          ? 'أدخل بريدًا إلكترونيًا صالحًا.'
                          : 'Enter a valid email address.',
                ],
            ]
            let invalid = false
            checks.forEach(([input, error, message]) => {
                if (!input || !error) return
                const failed = Boolean(message)
                invalid ||= failed
                input.setAttribute('aria-invalid', String(failed))
                error.hidden = !failed
                error.textContent = message
            })
            status.textContent = invalid ? invalidMessage : validateMessage
            return !invalid
        }
        fields.querySelector('#field-validate')?.addEventListener('click', validate)
        fields.querySelector('#field-clear')?.addEventListener('click', () => {
            fields
                .querySelectorAll('input:not([type="file"]):not([type="color"]):not([type="range"]), textarea')
                .forEach((input) => {
                    if (!input.disabled) input.value = ''
                })
            range.value = '75'
            rangeValue.value = '75'
            rangeValue.textContent = '75'
            vertical.value = '60'
            verticalValue.value = '60'
            verticalValue.textContent = '60'
            color.value = '#116B46'
            colorValue.value = '#116B46'
            colorValue.textContent = '#116B46'
            file.value = ''
            fileLabel.textContent = ar
                ? 'PDF أو PNG أو JPG، بحد أقصى 5 ميجابايت.'
                : 'PDF, PNG or JPG, maximum 5 MB.'
            ;[textInput, emailInput].forEach((input) => input?.setAttribute('aria-invalid', 'false'))
            ;[textError, emailError].forEach((error) => {
                if (!error) return
                error.hidden = true
                error.textContent = ''
            })
            status.textContent = ar ? 'تم مسح الحقول التجريبية.' : 'Sample fields cleared.'
        })
    }

    if (!choices || choices.dataset.initialized) return
    choices.dataset.initialized = 'true'
    const choiceStatus = choices.querySelector('#choice-status')
    const setStatus = (message) => {
        choiceStatus.textContent = message
    }

    const morphType = choices.querySelector('[data-morph-type]')
    const morphRecord = choices.querySelector('[data-morph-record]')
    morphType?.addEventListener('change', () => {
        const request = morphType.value === 'request'
        morphRecord.replaceChildren(
            ...[
                [
                    request ? '2048' : 'licence',
                    request ? (ar ? 'طلب 2048' : 'Request 2048') : ar ? 'إصدار ترخيص' : 'Issue a licence',
                ],
                [
                    request ? '2047' : 'permit',
                    request ? (ar ? 'طلب 2047' : 'Request 2047') : ar ? 'تصريح رقمي' : 'Digital permit',
                ],
            ].map(([value, label]) => new Option(label, value)),
        )
        setStatus(ar ? 'تم تحديث السجلات المرتبطة.' : 'Related records updated.')
    })

    choices.querySelectorAll('[data-choice-combobox]').forEach((combobox) => {
        const trigger = combobox.querySelector('.fi-select-input-btn')
        const menu = combobox.querySelector('.fi-select-input-menu')
        const value = combobox.querySelector('[data-choice-value]')
        const search = combobox.querySelector('[data-choice-search]')
        const options = [...combobox.querySelectorAll('[data-choice-option]')]
        const multiple = combobox.hasAttribute('data-multiple')
        const close = () => {
            menu.hidden = true
            trigger.setAttribute('aria-expanded', 'false')
        }
        const open = () => {
            menu.hidden = false
            trigger.setAttribute('aria-expanded', 'true')
            search?.focus()
        }
        trigger.addEventListener('click', () => (menu.hidden ? open() : close()))
        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                event.preventDefault()
                open()
            }
            if (event.key === 'Escape') close()
        })
        menu.addEventListener('keydown', (event) => {
            const visible = options.filter((option) => !option.hidden)
            const position = visible.indexOf(event.target)
            if (event.key === 'Escape') {
                event.preventDefault()
                close()
                trigger.focus()
            } else if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
                event.preventDefault()
                const next = event.key === 'ArrowDown' ? position + 1 : position - 1
                ;(visible[next] || search).focus()
            } else if (event.key === 'Enter' && event.target === search) {
                event.preventDefault()
                visible[0]?.click()
            }
        })
        combobox.addEventListener('keydown', (event) => {
            if (event.key === 'Tab') close()
        })
        search?.addEventListener('input', () => {
            const term = search.value.trim().toLowerCase()
            options.forEach((option) => {
                option.hidden = !option.dataset.choiceLabel.toLowerCase().includes(term)
            })
        })
        options.forEach((option) => {
            option.addEventListener('click', () => {
                if (multiple) {
                    const selected = option.getAttribute('aria-selected') === 'true'
                    option.setAttribute('aria-selected', String(!selected))
                    const labels = options
                        .filter((item) => item.getAttribute('aria-selected') === 'true')
                        .map((item) => item.dataset.choiceLabel)
                    value.textContent = labels.length ? labels.join(', ') : ar ? 'اختر الخدمات' : 'Select services'
                    setStatus(ar ? `تم اختيار ${labels.length} خدمات` : `${labels.length} services selected`)
                    search?.focus()
                    return
                }
                options.forEach((item) => item.setAttribute('aria-selected', 'false'))
                option.setAttribute('aria-selected', 'true')
                value.textContent = option.dataset.choiceLabel
                close()
                setStatus(ar ? `تم اختيار ${option.dataset.choiceLabel}` : `${option.dataset.choiceLabel} selected`)
            })
        })
        root.addEventListener('click', (event) => {
            if (!combobox.contains(event.target)) close()
        })
    })

    choices.querySelectorAll('[data-choice-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            choices
                .querySelectorAll('[data-choice-toggle]')
                .forEach((item) => item.setAttribute('aria-pressed', 'false'))
            button.setAttribute('aria-pressed', 'true')
            setStatus(ar ? `الحالة: ${button.textContent.trim()}` : `Status: ${button.textContent.trim()}`)
        })
    })
    const notifySwitch = choices.querySelector('#choice-notify')
    notifySwitch?.addEventListener('change', () => {
        const switchLabel = notifySwitch.closest('.fi-demo-switch')
        switchLabel?.classList.toggle('fi-toggle-on', notifySwitch.checked)
        switchLabel?.classList.toggle('fi-toggle-off', !notifySwitch.checked)
        setStatus(
            ar
                ? notifySwitch.checked
                    ? 'تم تفعيل التحديثات.'
                    : 'تم إيقاف التحديثات.'
                : notifySwitch.checked
                  ? 'Updates enabled.'
                  : 'Updates disabled.',
        )
    })
    const dialog = choices.querySelector('#choice-table-dialog')
    choices.querySelector('[data-choice-modal-open]')?.addEventListener('click', () => dialog.showModal())
    choices.querySelector('[data-choice-modal-close]')?.addEventListener('click', () => dialog.close())
    choices.querySelectorAll('[data-choice-table-option]').forEach((button) => {
        button.addEventListener('click', () => {
            const label = button.closest('tr').querySelector('td').textContent.trim()
            choices.querySelector('#choice-table-value').textContent = label
            dialog.close()
            setStatus(ar ? `تم اختيار ${label}` : `${label} selected`)
        })
    })
    choices.querySelector('#choice-save')?.addEventListener('click', () => {
        setStatus(ar ? 'تم حفظ الاختيارات التجريبية.' : 'Sample choices saved.')
    })
}
