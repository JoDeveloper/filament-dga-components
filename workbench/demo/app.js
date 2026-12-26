// The data block contains only trusted, pre-rendered workbench examples.
;(() => {
    const byId = (id) => document.getElementById(id)
    const { items, groups, states } = JSON.parse(byId('data').textContent)
    const links = [...byId('menu').querySelectorAll('a[data-slug]')]
    const search = byId('search')
    const sample = byId('sample')
    const state = byId('state')
    const drawer = byId('drawer')
    const expanded = byId('expanded')
    const about = byId('about')
    const menu = byId('menu')
    const root = document.documentElement
    const strings = {
        unofficial: ['Unofficial', 'غير رسمي'],
        product: ['Component explorer', 'مستعرض المكوّنات'],
        skip: ['Skip to preview', 'انتقل إلى المعاينة'],
        menu: ['Browse components', 'تصفّح المكوّنات'],
        components: ['Components', 'المكوّنات'],
        search: ['Search components', 'ابحث عن مكوّن'],
        noResults: ['No matching components.', 'لا توجد مكوّنات مطابقة.'],
        preview: ['Live preview', 'معاينة تفاعلية'],
        state: ['Example state', 'حالة المثال'],
        check: ['Accessibility check', 'اختبار إمكانية الوصول'],
        reset: ['Reset preview', 'إعادة ضبط المعاينة'],
        expand: ['Expand preview', 'تكبير المعاينة'],
        collapse: ['Exit expanded preview', 'تصغير المعاينة'],
        theme: ['Switch to dark mode', 'تفعيل الوضع الداكن'],
        light: ['Switch to light mode', 'تفعيل الوضع الفاتح'],
        previous: ['Previous', 'السابق'],
        next: ['Next', 'التالي'],
        copy: ['Copy code', 'نسخ الكود'],
        copied: ['Copied', 'تم النسخ'],
        select: ['Code selected. Copy with Ctrl+C or ⌘C.', 'تم تحديد الكود. انسخه باستخدام Ctrl+C أو ⌘C.'],
        action: ['Demo action', 'إجراء تجريبي'],
        page: ['Page', 'الصفحة'],
        credits: ['Licenses', 'التراخيص'],
        close: ['Close', 'إغلاق'],
        guide: ['Quick start', 'دليل البدء'],
        about: [
            'Explore all 70 components offline. Examples run in this browser. Files and form values stay on your device.',
            'جرّب المكوّنات السبعين دون اتصال بالإنترنت. تعمل الأمثلة داخل المتصفح وتبقى ملفاتك وبياناتك على جهازك.',
        ],
        try: ['Try a component', 'جرّب مكوّنًا'],
        walkthrough: [
            'Press / to search in English or Arabic. Choose a component, try its controls, then copy the Filament PHP or Blade example. Reset restores the initial preview.',
            'اضغط / للبحث بالعربية أو الإنجليزية. اختر مكوّنًا وجرّب عناصر التحكّم ثم انسخ مثال Filament أو Blade. استخدم زر إعادة الضبط للعودة إلى الحالة الأولى.',
        ],
        local: ['Run the Livewire examples', 'تشغيل أمثلة Livewire'],
        localInstructions: [
            'To try server actions and validation, run these commands in the package repository with PHP 8.3+, Composer and Node.js installed.',
            'لتجربة إجراءات الخادم والتحقّق من البيانات، نفّذ الأوامر التالية من مستودع الحزمة بعد تثبيت PHP 8.3 أو أحدث وComposer وNode.js.',
        ],
        visit: ['Open the local gallery in your browser.', 'افتح المعرض المحلي في متصفّحك.'],
        disclaimer: [
            'Unofficial community project. Independent of Saudi Arabia’s Digital Government Authority.',
            'مشروع مجتمعي مستقل وغير رسمي، لا يتبع هيئة الحكومة الرقمية السعودية.',
        ],
    }
    let slug, lang, example, noticeTimeout, copyTimeout
    let revision = 0
    let tab = 'php'
    const t = (key) => strings[key][lang === 'ar' ? 1 : 0]
    const path = (key, language = lang) => '#' + (language === 'ar' ? 'ar/' : '') + key
    function label(el, text) {
        el.setAttribute('aria-label', text)
        el.title = text
    }
    function setTheme(dark) {
        root.dataset.theme = dark ? 'dark' : 'light'
        root.classList.toggle('dark', dark)
        label(byId('theme'), t(dark ? 'light' : 'theme'))
    }
    function translate() {
        const ar = lang === 'ar'
        root.lang = lang
        root.dir = ar ? 'rtl' : 'ltr'
        document.querySelectorAll('[data-i18n]').forEach((el) => {
            el.textContent = t(el.dataset.i18n)
        })
        document.querySelectorAll('[data-label]').forEach((el) => label(el, t(el.dataset.label)))
        document.querySelectorAll('[data-group]').forEach((el) => {
            el.textContent = groups[el.dataset.group][ar ? 1 : 0]
        })
        search.placeholder = t('search')
        for (const el of [menu, drawer]) el.setAttribute('aria-label', t('components'))
        const toggle = byId('language').querySelector('span')
        toggle.lang = ar ? 'en' : 'ar'
        toggle.textContent = ar ? 'English' : 'العربية'
        byId('brand').href = path('button')
        for (const link of links) {
            link.href = path(link.dataset.slug)
            link.querySelector('span').textContent = items[link.dataset.slug][lang].name
        }
        setTheme(root.classList.contains('dark'))
    }

    function filter() {
        const normalize = (text) =>
            text
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\p{M}\s_-]/gu, '')
        const term = normalize(search.value)
        let count = 0
        for (const link of links) {
            const key = link.dataset.slug
            const item = items[key]
            const fields = [key, item.en.name, item.ar.name, ...groups[item.category]]
            link.hidden = !fields.some((name) => normalize(name).includes(term))
            if (!link.hidden) count++
        }
        for (const group of menu.querySelectorAll('details')) {
            group.hidden = !group.querySelector('a:not([hidden])')
            if (term && !group.hidden) group.open = true
        }
        byId('count').textContent = String(count)
        byId('no-results').hidden = count !== 0
    }
    function clearSearch() {
        search.value = ''
        filter()
    }
    function announce(message) {
        clearTimeout(noticeTimeout)
        byId('notice').textContent = message
        noticeTimeout = setTimeout(() => {
            byId('notice').textContent = ''
        }, 2300)
    }
    function showCode(language) {
        tab = language
        const filament = language === 'php'
        for (const button of [byId('filament'), byId('blade')]) {
            const selected = (button.id === 'filament') === filament
            button.tabIndex = selected ? 0 : -1
            button.setAttribute('aria-selected', String(selected))
            if (selected) byId('code-panel').setAttribute('aria-labelledby', button.id)
        }
        const code = byId('code')
        code.replaceChildren()
        const token =
            /('[^'\n]*'|"[^"\n]*"|\b(?:use|return|new|true|false|null|fn)\b|\bDga[A-Za-z]+|->\w+|x-dga::[\w-]+|\b\d+\b)/g
        for (const line of example[tab].split('\n')) {
            const row = document.createElement('span')
            row.className = 'line'
            line.split(token).forEach((part, index) => {
                if (index % 2 === 0) return row.append(part)
                const mark = document.createElement('span')
                mark.className = /^['"]/.test(part)
                    ? 'str'
                    : part.startsWith('->')
                      ? 'fn'
                      : /^(Dga|x-dga)/.test(part)
                        ? 'type'
                        : 'keyword'
                mark.textContent = part
                row.append(mark)
            })
            if (code.childElementCount) code.append('\n')
            code.append(row)
        }
        clearTimeout(copyTimeout)
        byId('code-panel').scrollTop = byId('code-panel').scrollLeft = 0
        byId('copy').querySelector('span').textContent = t('copy')
        byId('copy-result').textContent = ''
    }
    function preview() {
        const current = items[slug][lang]
        example = current.states?.[state.value] || current
        // Let the previous example finish its Alpine initialization before
        // removing its refs. A fast switch can supersede a pending render.
        const request = ++revision
        const mount = () => {
            if (request !== revision) return
            sample.dataset.slug = slug
            sample.innerHTML = example.html
        }
        if (window.Alpine) window.Alpine.nextTick(mount)
        else mount()
        showCode(tab)
        announce('')
    }
    function navigate() {
        const [, arabic, requested] = location.hash.match(/^#(ar\/)?([\w-]+)$/) || []
        const selected = Object.hasOwn(items, requested) ? requested : 'button'
        const locale = arabic ? 'ar' : 'en'
        const first = !slug
        const changed = lang !== locale
        if (drawer.open) drawer.close()
        if (expanded.open) expanded.close()
        if (about.open) about.close()
        const previousState = selected === slug ? state.value : 'default'
        slug = selected
        lang = locale
        if (changed) translate()
        clearSearch()
        const item = items[slug]
        const current = item[lang]
        document.title = current.name + ' · Filament DGA'
        byId('category').textContent = groups[item.category][lang === 'ar' ? 1 : 0]
        byId('title').textContent = current.name
        byId('intro').textContent = current.intro
        byId('check').textContent = current.check.replaceAll('`', '')
        const index = links.findIndex((a) => a.dataset.slug === slug)
        for (const a of links) a.removeAttribute('aria-current')
        const active = links[index]
        active.setAttribute('aria-current', 'page')
        active.closest('details').open = true
        for (const [id, offset] of [
            ['prev', -1],
            ['next', 1],
        ]) {
            const key = links[(index + offset + links.length) % links.length].dataset.slug
            byId(id).href = path(key)
            label(byId(id), t(offset === 1 ? 'next' : 'previous') + ' · ' + items[key][lang].name)
        }
        const options = ['default', ...Object.keys(current.states || {})]
        state.replaceChildren(...options.map((key) => new Option(states[key][lang === 'ar' ? 1 : 0], key)))
        state.value = previousState
        state.hidden = options.length === 1
        preview()
        if (!first && !changed) byId('title').focus({ preventScroll: true })
        window.scrollTo(0, 0)
        if (!drawer.contains(active)) active.scrollIntoView({ block: 'nearest' })
    }
    window.addEventListener('hashchange', navigate)
    byId('theme').onclick = () => setTheme(!root.classList.contains('dark'))
    byId('language').onclick = () => {
        location.hash = path(slug, lang === 'ar' ? 'en' : 'ar')
    }
    byId('skip').onclick = (event) => {
        event.preventDefault()
        byId('title').focus()
    }
    byId('reset').onclick = () => {
        state.value = 'default'
        preview()
    }
    state.onchange = preview
    search.oninput = filter
    search.onkeydown = (event) => {
        if (event.key === 'Escape' && search.value) {
            event.preventDefault()
            clearSearch()
        }
        const first = menu.querySelector('a:not([hidden])')
        if (event.key === 'Enter') first?.click()
        if (event.key === 'ArrowDown') {
            event.preventDefault()
            first?.focus()
        }
    }
    menu.onclick = (event) => {
        const a = event.target.closest('a')
        if (a?.dataset.slug === slug) {
            event.preventDefault()
            navigate()
        }
    }
    const narrow = matchMedia('(max-width: 800px)')
    function showMenu() {
        if (narrow.matches && !drawer.open) {
            drawer.append(byId('sidebar'))
            drawer.showModal()
            menu.querySelector('[aria-current]')?.scrollIntoView({ block: 'nearest' })
        }
        search.focus()
    }
    byId('open-menu').onclick = showMenu
    byId('close-menu').onclick = () => drawer.close()
    drawer.onclose = () => byId('rail').append(byId('sidebar'))
    narrow.addEventListener('change', () => drawer.close())
    document.addEventListener('keydown', (event) => {
        if (
            event.key !== '/' ||
            event.metaKey ||
            event.ctrlKey ||
            event.altKey ||
            document.querySelector('dialog[open]')
        )
            return
        if (event.target.closest('input, select, textarea, [contenteditable], #sample')) return
        event.preventDefault()
        showMenu()
    })
    byId('expand').onclick = () => {
        if (expanded.open) return expanded.close()
        expanded.append(byId('preview'))
        label(byId('expand'), t('collapse'))
        expanded.showModal()
        byId('expand').focus()
    }
    expanded.onclose = () => {
        byId('preview-slot').append(byId('preview'))
        label(byId('expand'), t('expand'))
        byId('expand').focus({ preventScroll: true })
    }
    for (const dialog of [expanded, about, drawer]) {
        dialog.addEventListener('click', (event) => {
            if (event.target !== dialog) return
            const r = dialog.getBoundingClientRect()
            if (
                event.clientX < r.left ||
                event.clientX > r.right ||
                event.clientY < r.top ||
                event.clientY > r.bottom
            )
                dialog.close()
        })
    }
    for (const [id, name] of [
        ['help', 'guide'],
        ['credits', 'credits'],
    ]) {
        byId(id).onclick = () => {
            byId('about-title').textContent = t(name)
            byId('guide').hidden = name !== 'guide'
            byId('licenses').hidden = name !== 'credits'
            about.showModal()
        }
    }
    byId('close-about').onclick = () => about.close()
    for (const id of ['filament', 'blade']) {
        const button = byId(id)
        button.onclick = () => showCode(id === 'filament' ? 'php' : 'blade')
        button.onkeydown = (event) => {
            if (!['Home', 'End', 'ArrowLeft', 'ArrowRight'].includes(event.key)) return
            event.preventDefault()
            const target =
                event.key === 'Home'
                    ? 'filament'
                    : event.key === 'End'
                      ? 'blade'
                      : id === 'blade'
                        ? 'filament'
                        : 'blade'
            byId(target).click()
            byId(target).focus()
        }
    }
    byId('copy').onclick = async () => {
        const text = example[tab]
        let result = t('copied')
        try {
            await navigator.clipboard.writeText(text)
        } catch {
            const range = document.createRange()
            range.selectNodeContents(byId('code'))
            const selection = getSelection()
            selection.removeAllRanges()
            selection.addRange(range)
            if (!document.execCommand('copy')) result = t('select')
            else selection.removeAllRanges()
        }
        byId('copy-result').textContent = result
        byId('copy').querySelector('span').textContent = result
        clearTimeout(copyTimeout)
        copyTimeout = setTimeout(() => {
            byId('copy').querySelector('span').textContent = t('copy')
        }, 2400)
    }
    sample.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]')
        if (link) event.preventDefault()
        const button = event.target.closest('[data-slot=button], [data-slot=floating-button]')
        if (button || (link && slug !== 'pagination'))
            announce(t('action') + ' · ' + (button || link).textContent.trim())
    })
    sample.addEventListener('dga-page', (event) => {
        event.preventDefault()
        announce(t('page') + ' ' + event.detail.page)
    })
    navigate()
})()
