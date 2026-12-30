// The data block contains only trusted, pre-rendered workbench examples.
;(() => {
    const byId = (id) => document.getElementById(id)
    const { items, groups, guides } = JSON.parse(byId('data').textContent)
    const pages = { ...guides, ...items }
    const documentation = byId('documentation')
    const guideLinks = [...byId('menu').querySelectorAll('a[data-guide]')]
    const links = [...byId('menu').querySelectorAll('a[data-slug]')]
    const navigation = [...guideLinks, ...links]
    const pageKeys = navigation.map((link) => link.dataset.guide || link.dataset.slug)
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
        product: ['Documentation', 'التوثيق'],
        start: ['Getting started', 'البدء'],
        panelTheme: ['Panel theme', 'سمة اللوحة'],
        skip: ['Skip to content', 'انتقل إلى المحتوى'],
        menu: ['Browse documentation', 'تصفّح التوثيق'],
        components: ['Components', 'المكوّنات'],
        search: ['Search docs', 'ابحث في التوثيق'],
        noResults: ['No matching pages.', 'لا توجد صفحات مطابقة.'],
        preview: ['Live preview', 'معاينة تفاعلية'],
        state: ['Variant', 'النمط'],
        previewLanguage: ['Preview language', 'لغة المعاينة'],
        previewDirection: ['Preview direction', 'اتجاه المعاينة'],
        english: ['EN · English', 'EN · الإنجليزية'],
        arabic: ['عربي · Arabic', 'عربي · العربية'],
        ltr: ['LTR · Left to right', 'LTR · من اليسار إلى اليمين'],
        rtl: ['RTL · Right to left', 'RTL · من اليمين إلى اليسار'],
        default: ['Default', 'افتراضي'],
        horizontal: ['Horizontal tabs', 'تبويبات أفقية'],
        verticalCheck: [
            'Use ↑ and ↓ to move between tabs. Home and End jump to the first and last tabs.',
            'استخدم السهمين ↑ و↓ للتنقّل بين التبويبات. انتقل إلى الأول بمفتاح Home وإلى الأخير بمفتاح End.',
        ],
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
        guide: ['Demo help', 'دليل العرض'],
        about: [
            'Explore all 70 components offline. Examples run in this browser. Files and form values stay on your device.',
            'جرّب المكوّنات السبعين دون اتصال بالإنترنت. تعمل الأمثلة داخل المتصفح وتبقى ملفاتك وبياناتك على جهازك.',
        ],
        try: ['Try a component', 'جرّب مكوّنًا'],
        walkthrough: [
            'Press / to search in English or Arabic. Choose a variant, then set the sample language and direction in Live preview. Copy its Filament PHP or Blade example. Share the address to open the same variant. Reset restores the default.',
            'اضغط / للبحث بالعربية أو الإنجليزية. اختر النمط ثم حدّد لغة المثال واتجاهه في المعاينة التفاعلية. انسخ مثال Filament أو Blade. شارك رابط الصفحة لفتح النمط نفسه، أو استخدم زر إعادة الضبط للعودة إلى النمط الافتراضي.',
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
    let slug, lang, previewLang, previewDir, example, noticeTimeout
    const copyTimers = new WeakMap()
    const previewOptions = document.querySelector('.preview-options')
    let revision = 0
    let tab = 'php'
    const t = (key) => strings[key][lang === 'ar' ? 1 : 0]
    const path = (key, language = lang, variant = 'default') =>
        '#' + (language === 'ar' ? 'ar/' : '') + key + (variant === 'default' ? '' : '/' + variant)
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
        for (const el of [menu, drawer]) el.setAttribute('aria-label', t('product'))
        const toggle = byId('language').querySelector('span')
        toggle.lang = ar ? 'en' : 'ar'
        toggle.textContent = ar ? 'English' : 'العربية'
        byId('brand').href = path('installation')
        byId('panel-theme').href = 'panel-theme.html' + (ar ? '#ar' : '')
        for (const link of guideLinks) {
            link.href = path(link.dataset.guide)
            link.querySelector('span').textContent = guides[link.dataset.guide][lang].name
        }
        setTheme(root.classList.contains('dark'))
    }

    function filter() {
        const normalize = (text) =>
            text
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\p{M}\s_-]/gu, '')
                .replaceAll('راسي', 'عمودي')
        const term = normalize(search.value)
        for (const link of guideLinks) {
            const key = link.dataset.guide
            const guide = guides[key]
            link.hidden = ![key, guide.en.name, guide.ar.name, ...guide.keywords].some((name) =>
                normalize(name).includes(term),
            )
        }
        byId('guide-links').hidden = guideLinks.every((link) => link.hidden)
        let count = 0
        for (const link of links) {
            const key = link.dataset.slug
            const item = items[key]
            const fields = [key, item.en.name, item.ar.name, ...groups[item.category]]
            const primary = fields.some((name) => normalize(name).includes(term))
            const variant = !primary && Object.keys(item.en.states).find((id) =>
                [id, item.en.states[id].label, item.ar.states[id].label].some((label) =>
                    [label, key + label, item.en.name + label, item.ar.name + label].some((name) =>
                        normalize(name).includes(term),
                    ),
                ),
            )
            link.hidden = !primary && !variant
            link.href = path(key, lang, variant || 'default')
            link.querySelector('span').textContent = item[lang].name + (variant ? ' · ' + item[lang].states[variant].label : '')
            if (!link.hidden) count++
        }
        for (const group of menu.querySelectorAll('details')) {
            group.hidden = !group.querySelector('a:not([hidden])')
            if (term && !group.hidden) group.open = true
        }
        byId('count').textContent = String(count)
        byId('component-heading').hidden = count === 0
        byId('no-results').hidden = count !== 0 || !byId('guide-links').hidden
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
        highlight(byId('code'), example[tab])
        clearTimeout(copyTimers.get(byId('copy')))
        byId('code-panel').scrollTop = byId('code-panel').scrollLeft = 0
        byId('copy').querySelector('span').textContent = t('copy')
        byId('copy-result').textContent = ''
    }
    function highlight(code, text) {
        code.replaceChildren()
        const token =
            /('[^'\n]*'|"[^"\n]*"|\b(?:use|return|new|true|false|null|fn)\b|\bDga[A-Za-z]+|->\w+|x-dga::[\w-]+|\b\d+\b)/g
        for (const line of text.split('\n')) {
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
    }
    function showGuide() {
        ++revision
        sample.replaceChildren()
        document.title = guides[slug][lang].name + ' · Filament DGA'
        const template = byId(slug + '-' + lang)
        documentation.replaceChildren(template.content.cloneNode(true))
        for (const block of documentation.querySelectorAll('.snippet')) {
            const code = block.querySelector('code')
            const button = block.querySelector('[data-copy]')
            highlight(code, code.textContent)
            button.onclick = () => copyCode(button, code)
        }
    }
    function preview() {
        const current = items[slug][lang]
        const variant = state.value
        const localized = items[slug][previewLang]
        const selected = localized.states[variant] || localized
        const dir = previewDir || selected.direction || (previewLang === 'ar' ? 'rtl' : 'ltr')
        example = selected.opposite && dir !== selected.direction ? selected.opposite : selected
        previewOptions.querySelector('[value="' + previewLang + '"]').checked = true
        previewOptions.querySelector('[value="' + dir + '"]').checked = true
        document.title = [current.states[variant]?.label, current.name, 'Filament DGA'].filter(Boolean).join(' · ')
        byId('check').textContent = slug === 'tabs' && variant === 'vertical'
            ? t('verticalCheck')
            : current.check.replaceAll('`', '')
        // Let the previous example finish its Alpine initialization before
        // removing its refs. A fast switch can supersede a pending render.
        const request = ++revision
        const mount = () => {
            if (request !== revision) return
            sample.lang = previewLang
            sample.dir = dir
            sample.dataset.slug = slug
            sample.dataset.variant = variant
            byId('canvas').classList.toggle('on-color', example.onColor === true)
            sample.innerHTML = example.html
        }
        if (window.Alpine) window.Alpine.nextTick(mount)
        else mount()
        showCode(tab)
        announce('')
    }
    function navigate() {
        const [route, query] = location.hash.split('?')
        const [, arabic, requested, variant] = route.match(/^#(ar\/)?([\w-]+)(?:\/([\w-]+))?$/) || []
        const settings = new URLSearchParams(query)
        const selected = Object.hasOwn(pages, requested) ? requested : 'installation'
        const locale = arabic || route === '#ar' ? 'ar' : 'en'
        const first = !slug
        const changed = lang !== locale
        if (drawer.open) drawer.close()
        if (expanded.open) expanded.close()
        if (about.open) about.close()
        slug = selected
        lang = locale
        previewLang = ['ar', 'en'].includes(settings.get('lang')) ? settings.get('lang') : lang
        previewDir = ['rtl', 'ltr'].includes(settings.get('dir')) ? settings.get('dir') : null
        if (changed) translate()
        clearSearch()
        const item = pages[slug]
        const guide = Object.hasOwn(guides, slug)
        const current = item[lang]
        byId('section').textContent = t(guide ? 'product' : 'components')
        byId('category').textContent = guide ? t('start') : groups[item.category][lang === 'ar' ? 1 : 0]
        byId('title').textContent = current.name
        byId('intro').textContent = current.intro
        const index = pageKeys.indexOf(slug)
        menu.querySelector('[aria-current]')?.removeAttribute('aria-current')
        const active = navigation[index]
        active.setAttribute('aria-current', 'page')
        if (!guide) active.closest('details').open = true
        for (const [id, offset] of [
            ['prev', -1],
            ['next', 1],
        ]) {
            const key = pageKeys[index + offset]
            byId(id).hidden = !key
            if (!key) continue
            byId(id).href = path(key)
            label(byId(id), t(offset === 1 ? 'next' : 'previous') + ' · ' + pages[key][lang].name)
        }
        documentation.hidden = !guide
        for (const el of [byId('preview-slot'), document.querySelector('.source'), byId('tip')]) el.hidden = guide
        if (guide) {
            showGuide()
        } else {
            documentation.replaceChildren()
            state.replaceChildren(
                new Option(t(slug === 'tabs' ? 'horizontal' : 'default'), 'default'),
                ...Object.entries(current.states).map(([id, data]) => new Option(data.label, id)),
            )
            state.value = Object.hasOwn(current.states, variant) ? variant : 'default'
            preview()
        }
        const canonical = guide ? path(slug) : previewPath()
        if (location.hash && location.hash !== canonical) history.replaceState(null, '', canonical)
        if (!first && !changed) byId('title').focus({ preventScroll: true })
        window.scrollTo(0, 0)
        if (!drawer.contains(active)) active.scrollIntoView({ block: 'nearest' })
    }
    window.addEventListener('hashchange', navigate)
    byId('theme').onclick = () => setTheme(!root.classList.contains('dark'))
    byId('language').onclick = () => {
        location.hash = path(slug, lang === 'ar' ? 'en' : 'ar', documentation.hidden ? state.value : 'default')
    }
    byId('skip').onclick = (event) => {
        event.preventDefault()
        byId('title').focus()
    }
    function previewPath() {
        const settings = new URLSearchParams()
        if (previewLang !== lang) settings.set('lang', previewLang)
        if (previewDir) settings.set('dir', previewDir)
        return path(slug, lang, state.value) + (settings.size ? '?' + settings : '')
    }
    function changeVariant() {
        history.replaceState(null, '', previewPath())
        preview()
    }
    previewOptions.onchange = ({ target }) => {
        if (target.name === 'preview-lang') previewLang = target.value
        else previewDir = target.value
        changeVariant()
    }
    byId('reset').onclick = () => {
        state.value = 'default'
        previewLang = lang
        previewDir = null
        changeVariant()
    }
    state.onchange = changeVariant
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
        if (a && a.hash === location.hash) {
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
    byId('copy').onclick = () => copyCode(byId('copy'), byId('code'), byId('copy-result'))
    async function copyCode(button, code, status) {
        let result = t('copied')
        try {
            await navigator.clipboard.writeText(code.textContent)
        } catch {
            const range = document.createRange()
            range.selectNodeContents(code)
            const selection = getSelection()
            selection.removeAllRanges()
            selection.addRange(range)
            if (!document.execCommand('copy')) result = t('select')
            else selection.removeAllRanges()
        }
        if (status) status.textContent = result
        const caption = button.querySelector('span')
        caption.textContent = result
        clearTimeout(copyTimers.get(button))
        copyTimers.set(button, setTimeout(() => {
            caption.textContent = t('copy')
        }, 2400))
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
