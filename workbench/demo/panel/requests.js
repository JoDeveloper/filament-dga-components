// Only sample choices and filters survive navigation. Nothing is stored or submitted.
const savedServices = []
let status = 'all'
let ascending = false
let page = 0
let query = ''

export function initRequests(root) {
    const get = (id) => document.getElementById(id)
    const rows = Array.from(root.querySelectorAll('#request-table tbody tr'))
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
        root.querySelector('#request-table tbody').replaceChildren(...visible)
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
            item.classList.toggle('fi-active', active)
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
        row.cells[3].textContent = document.documentElement.lang === 'ar' ? 'الآن' : 'Just now'
        rows.unshift(row)
    }

    savedServices.forEach(addRequest)
    get('search').value = query
    get('search').oninput = () => {
        query = get('search').value
        filter(status)
    }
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
        query = get('search').value = ''
        ascending = false
        filter('all')
        get('request-dialog').close()
        get('saved').textContent = get('saved').dataset.message + ' · ' + rows[0].cells[0].textContent
    }
}
