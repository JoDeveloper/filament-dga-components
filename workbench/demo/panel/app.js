import { initFilters } from './filters.js'
import { initChart } from './chart.js'
import { initBulkActions } from './bulk.js'
import { initRequests } from './requests.js'
import { initFields } from './fields.js'
import { initEditors } from './editors.js'
import { initCollections } from './collections.js'
import { initLayouts } from './layouts.js'
import { initActions, initNotifications } from './actions.js'
import { initRecords } from './records.js'
import { initLogin, initNavigation } from './navigation.js'

function compose(...initializers) {
    return (root, ar) => {
        const cleanups = initializers.map((start) => start(root, ar))
        return () => cleanups.forEach((remove) => remove?.())
    }
}

const views = new Map(
    Object.entries({
        requests: initRequests,
        tables: compose(initRecords, initFilters),
        widgets: compose(initRecords, initChart),
        fields: initFields,
        choices: initFields,
        dates: initEditors,
        editors: initEditors,
        collections: initCollections,
        layouts: initLayouts,
        infolists: initLayouts,
        actions: compose(initActions, initBulkActions),
        notifications: initNotifications,
        navigation: initNavigation,
        login: initLogin,
    }),
)
const get = (id) => document.getElementById(id)
const html = document.documentElement
const system = matchMedia('(prefers-color-scheme: dark)')
let appearance = 'system'
let cleanup
let current
let currentLanguage

function applyAppearance() {
    const dark = appearance === 'system' ? system.matches : appearance === 'dark'
    html.classList.toggle('dark', dark)
    html.style.colorScheme = dark ? 'dark' : 'light'
}

function link(lang, page, specimen = '') {
    if (page === 'requests' && !specimen) return lang === 'ar' ? '#ar' : ''
    return (lang === 'ar' ? '#ar/' : '#') + page + (specimen ? '/' + specimen : '')
}

function parseRoute() {
    const parts = location.hash.slice(1).split('/')
    const ar = parts[0] === 'ar'
    if (ar || parts[0] === 'en') parts.shift()
    const [page, specimen] = parts
    return { ar, lang: ar ? 'ar' : 'en', page: views.has(page) ? page : 'requests', specimen }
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

const normalize = (value) =>
    value
        .toLowerCase()
        .replace(/[\s_-]|[\u064b-\u065f]/gu, '')
        .replace(/[أإآ]/gu, 'ا')
const names = (element) => element.dataset.native.split(/\s+/u).filter(Boolean)

// Use the same templates for display and search. A new example is searchable
// by its PHP name as well as the text of its localized label.
function bindFinder(lang, ar) {
    const dialog = get('finder')
    const input = get('finder-query')
    const results = get('finder-results')
    const index = []
    for (const section of document.querySelectorAll('[data-route]')) {
        const page = section.dataset.route
        const title = section.textContent.trim()
        const sample = get('view-' + lang + '-' + page).content
        index.push({ page, title, key: normalize(title + page + section.dataset.intro) })
        const added = new Set()
        for (const el of sample.querySelectorAll('[data-native]')) {
            const label =
                el.querySelector('label,h2,h3,legend,.fi-fo-field-label')?.textContent.trim() ||
                el.getAttribute('aria-label') ||
                ''
            for (const name of names(el)) {
                if (added.has(name)) continue
                added.add(name)
                const words = name
                    .split('.')
                    .reverse()
                    .join(' ')
                    .replace(/([a-z])([A-Z])/g, '$1 $2')
                index.push({
                    page,
                    title,
                    name,
                    words,
                    key: normalize(name + ' ' + words + ' ' + label + ' ' + (el.dataset.keywords || '')),
                })
            }
        }
    }

    for (const el of get('portal').querySelectorAll('[data-native]')) {
        const name = el.dataset.native
        if (index.some((item) => item.name === name)) continue
        const page = name === 'CreateAction' ? 'requests' : 'navigation'
        const title = index.find((item) => item.page === page).title
        const words = name.replace(/([a-z])([A-Z])/g, '$1 $2')
        index.push({ page, title, name, words, key: normalize(name + ' ' + (el.dataset.keywords || '')) })
    }

    function showResults() {
        const term = normalize(input.value)
        const matches = index.filter((item) => (term ? item.key.includes(term) : !item.name))
        // Prefer an exact component over variants that happen to include its name.
        const preferred = {
            datepicker: 'dates',
            datetimepicker: 'dates',
            timepicker: 'dates',
            fileupload: 'editors',
            table: 'tables',
        }
        const rank = (item) => (normalize(item.name || '') !== term ? 0 : item.page === preferred[term] ? 2 : 1)
        if (term) matches.sort((a, b) => rank(b) - rank(a))
        results.replaceChildren()
        for (const item of matches) {
            const row = document.createElement('li')
            row.className = 'fi-global-search-result'
            const anchor = document.createElement('a')
            anchor.className = 'fi-global-search-result-link'
            anchor.href = link(lang, item.page, item.name) || '#requests'
            anchor.textContent = item.title
            if (item.name) {
                const type = document.createElement('bdi')
                type.textContent = item.words
                type.lang = 'en'
                anchor.append(type)
            }
            anchor.onclick = () => {
                dialog.close()
                if (location.hash === anchor.hash) focusTarget(item.name)
            }
            row.append(anchor)
            results.append(row)
        }
        get('finder-count').textContent = matches.length
            ? (ar ? 'عدد النتائج ' : 'Results ') + matches.length
            : ar
              ? 'لا توجد نتائج مطابقة.'
              : 'No matching components.'
        results.scrollTop = 0
    }

    get('find').onclick = () => {
        input.value = ''
        showResults()
        dialog.showModal()
        input.focus()
    }
    input.oninput = showResults
    dialog.onkeydown = (event) => {
        const list = [...results.querySelectorAll('a')]
        const i = list.indexOf(event.target)
        if (event.target === input && event.key === 'Enter') {
            event.preventDefault()
            list[0]?.click()
        } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault()
            const next = i + (event.key === 'ArrowDown' ? 1 : -1)
            ;(list[next] || input).focus()
        }
    }
}

function focusTarget(name) {
    const candidates = name
        ? [...get('portal').querySelectorAll('[data-native]')].filter((el) => names(el).includes(name))
        : []
    const visible = (el) => el.getClientRects().length > 0
    let example = candidates.find(visible)
    if (!example && candidates.length) {
        const hidden = candidates[0]
        const trigger = hidden.closest('[hidden]')?.id
        if (trigger) document.querySelector('[aria-controls="' + CSS.escape(trigger) + '"]')?.click()
        example = candidates.find(visible)
    }
    if (example) {
        if (example instanceof HTMLSelectElement && [...example.options].some((option) => option.value === name)) {
            example.value = name
            example.dispatchEvent(new Event('change'))
        }
        if (example.tabIndex < 0) example.setAttribute('tabindex', '-1')
        example.focus({ preventScroll: true })
        example.scrollIntoView({ block: 'center' })
    } else {
        get('panel-theme').focus({ preventScroll: true })
        window.scrollTo(0, 0)
    }
}

function mountShell(lang, ar) {
    html.lang = lang
    html.dir = ar ? 'rtl' : 'ltr'
    get('portal').replaceChildren(get('panel-' + lang).content.cloneNode(true))
    get('language').onclick = () => {
        location.hash = link(ar ? 'en' : 'ar', current, parseRoute().specimen)
    }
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
        focusTarget()
    }
    get('page-select').onchange = (event) => {
        location.hash = link(lang, event.target.value)
    }
    for (const toggle of document.querySelectorAll('.fi-sidebar-group-btn')) {
        toggle.onclick = () => {
            const items = get(toggle.getAttribute('aria-controls'))
            items.hidden = !items.hidden
            toggle.setAttribute('aria-expanded', String(!items.hidden))
        }
    }
    get('license-title').textContent = get('credits').textContent
    get('licenses')
        .querySelector('button')
        .setAttribute('aria-label', ar ? 'إغلاق' : 'Close')
    get('credits').onclick = () => get('licenses').showModal()
    get('setup').onclick = () => {
        get('copy-status').textContent = ''
        get('guide').showModal()
    }
    get('copy').onclick = copySetup
    bindFinder(lang, ar)
}

function showPanel() {
    const { lang, ar, page, specimen } = parseRoute()
    const restoreFocus = document.activeElement.id === 'language'
    const initial = !current
    if (lang !== currentLanguage || page !== current) {
        if (typeof cleanup === 'function') cleanup()
        for (const modal of document.querySelectorAll('dialog[open]')) modal.close()
        if (lang !== currentLanguage) mountShell(lang, ar)
        currentLanguage = lang
        current = page
        get('page-select').value = page
        get('new-request').hidden = page !== 'requests'
        for (const item of document.querySelectorAll('[data-route]')) {
            const active = item.dataset.route === page
            item.parentElement.classList.toggle('fi-active', active)
            if (!active) {
                item.removeAttribute('aria-current')
                continue
            }
            item.setAttribute('aria-current', 'page')
            const group = item.closest('ul')
            if (group.hidden) group.previousElementSibling.click()
            get('page-title').textContent = item.textContent.trim()
            get('page-intro').textContent = item.dataset.intro
            document.title = item.textContent.trim() + ' · Filament DGA'
            item.scrollIntoView({ block: 'nearest' })
        }
        // Give each view a fresh event target so delegated handlers from a previous visit are released.
        const previous = get('native-page')
        const root = previous.cloneNode(false)
        root.dataset.page = page
        root.replaceChildren(get('view-' + lang + '-' + page).content.cloneNode(true))
        previous.replaceWith(root)
        cleanup = views.get(page)(root, ar)
    }
    // Reapply a linked variant before restoring keyboard focus to the language switch.
    if (specimen || (!initial && !restoreFocus)) focusTarget(specimen)
    if (restoreFocus) get('language').focus({ preventScroll: true })
}

document.addEventListener('click', (event) => {
    const dismiss = event.target.closest('[data-close]')
    if (dismiss) dismiss.closest('dialog')?.close()
})
document.addEventListener('keydown', (event) => {
    if (
        (event.ctrlKey || event.metaKey) &&
        event.key.toLowerCase() === 'k' &&
        !document.querySelector('dialog[open]')
    ) {
        event.preventDefault()
        get('find').click()
    }
})
system.addEventListener('change', applyAppearance)
window.addEventListener('hashchange', showPanel)
applyAppearance()
showPanel()
