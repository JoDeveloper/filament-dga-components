// All examples run in memory. No Livewire runtime, server, or persistent storage.
;(() => {
    const get = (id) => document.getElementById(id)
    const root = document.documentElement
    const system = matchMedia('(prefers-color-scheme: dark)')
    const savedServices = []
    let appearance = 'system'
    let status = 'all'
    let ascending = false
    let page = 0
    let rows

    function applyAppearance() {
        const dark = appearance === 'system' ? system.matches : appearance === 'dark'
        root.classList.toggle('dark', dark)
        root.style.colorScheme = dark ? 'dark' : 'light'
    }

    function drawTable() {
        const term = get('search').value.trim().toLowerCase()
        const matches = rows.filter(
            (row) =>
                (status === 'all' || status === row.dataset.status) &&
                [row.cells[0], row.cells[1]].some((cell) => cell.textContent.toLowerCase().includes(term)),
        )
        if (ascending) matches.reverse()
        page = Math.max(0, Math.min(page, Math.ceil(matches.length / 3) - 1))
        const start = page * 3
        const visible = matches.slice(start, start + 3)
        document.querySelector('tbody').replaceChildren(...visible)
        get('empty').hidden = !!matches.length
        get('previous').disabled = !page
        get('next').disabled = start + 3 >= matches.length
        const range = get('range')
        range.textContent = matches.length
            ? `${start + 1}–${start + visible.length} ${range.dataset.of} ${matches.length}`
            : '0'
        get('sort-request')
            .closest('th')
            .setAttribute('aria-sort', ascending ? 'ascending' : 'descending')
        for (const item of document.querySelectorAll('[data-filter]')) {
            const active = item.dataset.filter === status
            item.setAttribute('aria-pressed', String(active))
            item.parentElement.classList.toggle('fi-active', active)
        }
        get('status').value = status
    }

    function filter(value) {
        page = 0
        status = value
        drawTable()
    }

    function addRequest(service, index) {
        const row = rows[0].cloneNode(true)
        row.cells[0].textContent = String(2049 + index)
        row.cells[1].textContent = get('service').options[service].text
        row.cells[3].textContent = root.lang === 'ar' ? 'الآن' : 'Just now'
        rows.unshift(row)
    }

    async function copySetup() {
        const snippet = get('snippet')
        try {
            await navigator.clipboard.writeText(snippet.textContent)
            get('copy-status').textContent = get('copy').dataset.copied
        } catch {
            const range = document.createRange()
            range.selectNodeContents(snippet)
            getSelection().removeAllRanges()
            getSelection().addRange(range)
            get('copy-status').textContent = get('copy').dataset.select
        }
    }

    function showPanel() {
        const ar = location.hash === '#ar'
        const restoreFocus = document.activeElement.id === 'language'
        const query = get('search')?.value || ''
        root.lang = ar ? 'ar' : 'en'
        root.dir = ar ? 'rtl' : 'ltr'
        document.title = (ar ? 'سمة اللوحة' : 'Panel theme') + ' · Filament DGA'
        get('portal').replaceChildren(get('panel-' + root.lang).content.cloneNode(true))
        get('language').onclick = () => {
            location.hash = ar ? '' : 'ar'
        }
        if (restoreFocus) get('language').focus({ preventScroll: true })
        get('theme').value = appearance
        get('theme').onchange = (event) => {
            appearance = event.target.value
            applyAppearance()
        }
        const marker = get('panel-marker')
        get('compare').setAttribute('aria-pressed', String(marker.hasAttribute('data-dga-panel')))
        get('compare').onclick = () => {
            get('compare').setAttribute('aria-pressed', String(marker.toggleAttribute('data-dga-panel')))
        }
        get('skip').onclick = (event) => {
            event.preventDefault()
            get('panel-theme').focus()
        }
        rows = Array.from(document.querySelectorAll('tbody tr'))
        savedServices.forEach(addRequest)
        get('search').value = query
        get('search').oninput = () => filter(status)
        get('status').onchange = (event) => filter(event.target.value)
        for (const item of document.querySelectorAll('[data-filter]')) {
            item.onclick = () => filter(item.dataset.filter)
        }
        get('sort-request').onclick = () => {
            ascending = !ascending
            filter(status)
        }
        get('previous').onclick = () => {
            page--
            drawTable()
        }
        get('next').onclick = () => {
            page++
            drawTable()
        }
        drawTable()

        get('license-title').textContent = get('credits').textContent
        get('licenses')
            .querySelector('button')
            .setAttribute('aria-label', ar ? 'إغلاق' : 'Close')
        for (const button of document.querySelectorAll('[data-close]')) {
            button.onclick = () => button.closest('dialog').close()
        }
        get('credits').onclick = () => get('licenses').showModal()
        get('setup').onclick = () => {
            get('copy-status').textContent = ''
            get('guide').showModal()
        }
        get('copy').onclick = copySetup
        get('new-request').onclick = () => {
            const now = new Date()
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset())
            get('date').valueAsDate = now
            get('request-dialog').showModal()
            get('applicant').focus()
        }
        get('request-form').onsubmit = (event) => {
            event.preventDefault()
            const service = get('service').selectedIndex
            addRequest(service, savedServices.length)
            savedServices.push(service)
            get('search').value = ''
            ascending = false
            filter('all')
            get('request-dialog').close()
            get('saved').textContent = get('saved').dataset.message + ' · ' + rows[0].cells[0].textContent
        }
    }

    system.addEventListener('change', applyAppearance)
    window.addEventListener('hashchange', showPanel)
    applyAppearance()
    showPanel()
})()
