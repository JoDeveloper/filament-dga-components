import { existsSync, readFileSync, writeFileSync } from 'node:fs'

const json = (path) => JSON.parse(readFileSync(path, 'utf8'))
const catalog = json('resources/catalog.json')
const { inventory } = json('docs/upstream.json')
const arabicMapPath = 'scripts/inventory-descriptions.ar.json'

if (!existsSync(arabicMapPath)) {
    throw new Error(`Missing ${arabicMapPath}. Add the exact English-to-Arabic property description map before generating the inventory.`)
}

const descriptionMap = json(arabicMapPath)
const events = {
    onCheckedChange: 'dga-change',
    onSelectedChange: 'dga-change',
    onPressedChange: 'dga-change',
    onValueChange: 'dga-change',
    onChange: 'dga-change',
    onExpandedChange: 'dga-expanded',
    onIndexChange: 'dga-index-change',
    onCopy: 'dga-copy',
    onOpenChange: 'dga-open-change',
    onCalendarChange: 'dga-calendar-change',
    onFilesAdded: 'dga-files-added',
    onFilesRejected: 'dga-files-rejected',
    onRemove: 'dga-file-remove',
    onClose: 'dga-dismiss',
    onComplete: 'dga-complete',
    onSearch: 'dga-search',
    onVoiceSearch: 'dga-voice-search',
    onClear: 'dga-clear',
    onValueCommit: 'dga-commit',
    onDismiss: 'dga-dismiss',
}

const focused = {
    command: { filter: 'Command scorer' },
    modal: { modal: 'Modal behavior' },
    drawer: { modal: 'Modal behavior' },
    'slideout-menu': { modal: 'Modal behavior' },
    'dropdown-menu': { modal: 'Modal behavior' },
    popover: { modal: 'Modal behavior' },
    'notification-toast': { store: 'Named toast store' },
    slider: { thumbAlignment: 'Thumb alignment', preserveThumbOrder: 'Thumb crossing' },
    'tag-input': { validate: 'Candidate validator' },
}

const guides = {
    filter: 'commands-and-sliders',
    modal: 'overlays',
    store: 'notifications-and-tags',
    validate: 'notifications-and-tags',
}

const indexGroups = [
    ['Navigation', ['Navigation']],
    ['Data display', ['Data display']],
    ['Actions and buttons', ['Actions & buttons']],
    ['Data visualization', ['Data visualization']],
    ['Form inputs', ['Form inputs']],
    ['Overlays', ['Overlays']],
    ['Feedback', ['Feedback']],
    ['App shell and utilities', ['App shell', 'Provider & utilities']],
]

const arabicLabels = {
    title: 'جرد المكوّنات',
    intro: 'يعرض هذا الجرد مواصفات المكوّنات السبعين في المصدر الأصلي. اختر مكوّنًا للوصول إلى صنف PHP وقالب Blade والأمثلة العملية. افتح التفاصيل لمراجعة الخصائص وطريقة ربطها في Laravel.',
    unofficial: '**مشروع مستقل غير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها أو تصادق عليها.',
    scope: 'نطاق الجرد والمراجع',
    browse: 'التصفح حسب الفئة',
    accessibility: 'إمكانية الوصول والسلوك',
    examples: 'أمثلة PHP وBlade',
    view: 'القالب',
    class: 'الصنف',
    inputs: 'مدخلات Blade المعلنة',
    dependencies: 'الاعتماديات',
    media: 'قواعد الوسائط',
    motion: 'الحركة',
    tokens: 'رموز التصميم',
    default: 'الافتراضي',
    unspecified: 'غير محدد',
    mapping: 'ربط Laravel',
    noBehavior: 'لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.',
    element: 'سمات العنصر والمحتوى الداخلي.',
    slot: 'محتوى داخلي أو مخطط',
    blade: 'خاصية Blade',
    event: 'حدث DOM',
    html: 'سمة HTML. راجع العنصر المستهدف.',
    compound: 'عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.',
    composition: 'تركيب React أو ref. استخدم slot أو مرجع القالب.',
    review: 'يحتاج إلى مراجعة',
    none: 'لا توجد',
    inherited: 'موروثة',
    sourceDetails: 'تفاصيل المصدر وخصائص API',
    custom: 'واجهة مخصّصة',
    extension: 'امتداد لصنف أصلي',
    base: 'الصنف الأساسي',
}

const categoryLabels = {
    Navigation: 'التنقّل',
    'Data display': 'عرض البيانات',
    'Actions & buttons': 'الأزرار والإجراءات',
    'Data visualization': 'الرسوم البيانية',
    'Form inputs': 'حقول النماذج',
    Overlays: 'النوافذ المنبثقة',
    Feedback: 'التنبيهات وحالات الانتظار',
    'App shell': 'هيكل التطبيق',
    'Provider & utilities': 'اللغة والمظهر',
    'Actions and buttons': 'الأزرار والإجراءات',
    'App shell and utilities': 'هيكل التطبيق والأدوات',
}

const focusedArabic = {
    filter: 'مصنّف الأوامر',
    modal: 'سلوك النافذة',
    store: 'مخزن الإشعارات المسمى',
    validate: 'مدقق العناصر المرشحة',
    thumbAlignment: 'محاذاة المقبض',
    preserveThumbOrder: 'ترتيب المقابض',
}

const fallbackAccessibilityAr = {
    field: 'يربط الحقل التسمية والنص المساعد ورسالة الخطأ بعنصر الإدخال، ويعلن الحالة المطلوبة والأخطاء للتقنيات المساعدة. استخدم عنصر إدخال أصليًا داخل المحتوى الداخلي.',
    footer: 'يستخدم التذييل معلماً دلالياً وروابط قابلة للتركيز. اجعل تسمية التنقل واضحة، وضع معلومات حقوق النشر خارج قائمة الروابط.',
    header: 'يستخدم الرأس معلماً دلالياً واسمًا متاحًا للوصول. حافظ على ترتيب التنقل واربط زر القائمة بحالته المفتوحة.',
    'logo-placeholder': 'يعرض العنصر علامة بديلة تحمل اسمًا واضحًا. لا تستخدمه كشعار حكومي أو علامة تسجيل دون إذن الجهة المصدرة.',
    'second-nav-header': 'يستخدم شريط التنقل الثانوي معلماً دلالياً وروابط قابلة للتركيز. حدّد الرابط الحالي عبر `aria-current` وحافظ على ترتيب القراءة.',
}

const unmapped = []
let rootProps = 0

const escapeInline = (value) => String(value ?? '').replaceAll('\n', ' ').replaceAll('`', '\\`')
const inlineCode = (value) => '`' + escapeInline(value) + '`'
const normalizeText = (value) => String(value ?? '').replaceAll('\n', ' ').replaceAll('|', '\\|')
const wrapText = (value, width = 104) => {
    const lines = []
    let line = ''
    for (const word of normalizeText(value).split(/\s+/).filter(Boolean)) {
        const candidate = line ? line + ' ' + word : word
        if (line && candidate.length > width) {
            lines.push(line)
            line = word
        } else {
            line = candidate
        }
    }
    if (line) lines.push(line)
    return lines.join('\n  ')
}

const mapArabicDescription = (description) => {
    if (!description) return arabicLabels.noBehavior
    const translated = descriptionMap[description]
    if (typeof translated !== 'string' || !/\p{Script=Arabic}/u.test(translated)) {
        throw new Error('Missing Arabic property description for exact source text: ' + description)
    }
    for (const literal of description.match(/`[^`]+`/g) || []) {
        if (!translated.includes(literal)) {
            throw new Error('Missing API literal in Arabic translation: ' + literal)
        }
    }
    return translated
}

const sourceMapping = (slug, component, inputs, language) => (part, prop) => {
    const arabic = language === 'ar'
    if (!arabic && (part === component.name || (slug === 'charts' && part.endsWith('Chart')))) rootProps++
    if (focused[slug]?.[prop] && (part === component.name || part === 'CommandDialog')) {
        const guide = guides[prop] ?? 'commands-and-sliders'
        const label = arabic ? focusedArabic[prop] : focused[slug][prop]
        return `[${label}](${guide}${arabic ? '.ar' : ''}.md) · ${inlineCode(prop + '()')}`
    }
    if (prop === 'children') return arabic ? arabicLabels.slot : 'Slot or schema'
    if (prop === 'asChild' || prop === 'ref' || prop === 'viewportRef') {
        return arabic ? arabicLabels.composition : 'React composition or ref. Use a slot or template reference.'
    }
    if (part !== component.name && !(slug === 'charts' && part.endsWith('Chart'))) {
        return arabic ? arabicLabels.compound : 'Compound child. See its parent configuration or slot.'
    }
    if (inputs.has(prop)) return arabic ? arabicLabels.blade : 'Blade prop'
    if (events[prop]) {
        const event = slug === 'command' && prop === 'onValueChange' ? 'dga-value-change' : events[prop]
        return (arabic ? arabicLabels.event : 'DOM event') + ' ' + inlineCode(event)
    }
    if (['style', 'dir', 'className', 'aria-label', 'aria-labelledby'].includes(prop)) {
        return arabic ? arabicLabels.html : 'HTML attribute. Check target element.'
    }
    if (!arabic) unmapped.push(slug + '.' + part + '.' + prop)
    return arabic ? arabicLabels.review : 'Review'
}

const propertyLine = (property, mapping, language) => {
    const arabic = language === 'ar'
    const name = inlineCode(property.name + (property.required ? ' *' : ''))
    const type = inlineCode(property.type)
    const defaultValue = property.defaultValue
        ? inlineCode(property.defaultValue)
        : arabic
          ? arabicLabels.unspecified
          : 'unspecified'
    const description = arabic ? mapArabicDescription(property.description) : property.description || 'No additional behavior is documented in the upstream declaration.'
    const behavior = wrapText(description)
    const label = arabic ? arabicLabels.mapping : 'Laravel mapping'
    const defaultLabel = arabic ? arabicLabels.default : 'default'
    return `- ${name} · ${type} · ${defaultLabel} ${defaultValue}\n  ${behavior}\n  ${label} · ${mapping}`
}

const sourceList = (label, values, fallback) => {
    const list = values.length ? values : [fallback]
    return `- ${label}\n${list.map((value) => '  - ' + inlineCode(value)).join('\n')}`
}

const sourceDetails = (source, properties, language) => {
    const arabic = language === 'ar'
    const labels = arabic ? arabicLabels : {
        dependencies: 'Dependencies',
        media: 'Media rules',
        motion: 'Motion',
        tokens: 'Design tokens',
    }
    let result = '<details>\n<summary>' + (arabic ? arabicLabels.sourceDetails : 'Source details and API properties') + ` (${properties.length})</summary>\n\n`
    result += sourceList(labels.dependencies, source.dependencies, arabic ? arabicLabels.none : 'none declared') + '\n'
    result += sourceList(labels.media, source.media, arabic ? arabicLabels.inherited : 'inherited') + '\n'
    result += sourceList(labels.motion, source.motion, arabic ? arabicLabels.none : 'none declared') + '\n'
    result += sourceList(labels.tokens, source.tokens, arabic ? arabicLabels.inherited : 'inherited') + '\n\n'
    return result
}

const renderDocument = (language) => {
    const arabic = language === 'ar'
    const labels = arabic ? arabicLabels : {
        title: 'Component inventory',
        intro: 'The reviewed upstream contract for all 70 families. Each entry links to its PHP class, Blade view and working examples, then keeps source properties and implementation mappings in an expandable section.',
        unofficial: '**Unofficial community project.** This package is independent of Saudi Arabia’s Digital Government Authority (DGA) and is not issued, maintained, endorsed or certified by it.',
        scope: 'Scope and attribution',
        browse: 'Browse by category',
        accessibility: 'Accessibility and behavior',
        examples: 'PHP and Blade examples',
        view: 'View',
        class: 'Class',
        inputs: 'Declared Blade inputs',
        element: 'Element attributes and children.',
        custom: 'Custom',
        extension: 'Extension',
        base: 'base',
    }
    const title = labels.title
    let body = arabic
        ? `<div dir="rtl" lang="ar">\n\n# ${title}\n\n`
        : `# ${title}\n\n`
    body += arabic
        ? '[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](component-inventory.md)\n\n'
        : '[Documentation](README.md) / [Component guide](components.md) / [العربية](component-inventory.ar.md)\n\n'
    body += `${labels.intro}\n\n`
    body += `> ${labels.unofficial}\n\n`
    body += '<details>\n<summary>' + labels.scope + '</summary>\n\n'
    body += arabic
        ? 'يوثق المصدر المرجعي 65 عائلة. تضيف حزمة npm عائلات Field وFooter وHeader وSecondNavHeader وLogoPlaceholder ليصبح عدد عائلات هذه الحزمة 70. تبقى الأجزاء المركبة مثل TableCell وأنواع المخططات وأداة HelpIcon خصائص أو أدوات مساعدة داخل عائلتها. Calendar داخلي وDataTable وصفة Storybook، لذلك لا ينشئ أي منهما عائلة إضافية.\n\n'
        : 'The source hub documents 65 families. The npm distribution adds Field, Footer, Header, SecondNavHeader and LogoPlaceholder, which brings this package inventory to 70. Compound exports such as TableCell, chart types and HelpIcon remain properties or convenience controls inside their family. Calendar is internal and DataTable is a Storybook recipe, so neither creates another family.\n\n'
    body += arabic
        ? 'يسجل هذا الجرد الخصائص الخاصة بالمكوّن والخصائص الموروثة والقيم الافتراضية ومتطلبات إتاحة الوصول وقواعد الوسائط والحركة ورموز التصميم وطرق الربط مع Laravel. تعني القيمة غير المحددة أنها موروثة أو محسوبة أو غير موجودة في التصريح المصدر. تعني عبارة خاصية Blade أن قالب Blade الجذر يعلن المدخل، ولا تثبت تكافؤ أنواع React أو قيمها أو سلوكها في Filament. تستخدم الأجزاء المركبة مصفوفات أو محتوى داخليًا أو مخططات متداخلة. يحتاج الاستدعاء إلى حدث DOM أو معالج خادم. لا تنشئ مكوّنات العرض مثيل Livewire مستقلاً.\n\n'
        : 'This inventory records component-specific and inherited properties, defaults, accessibility expectations, media rules, motion, design tokens and Laravel mappings. An unspecified default is inherited, computed or absent from the upstream declaration. A Blade prop mapping means the root Blade view declares that input. It does not certify equivalent React types, defaults or behavior in native Filament. Compound children use arrays, slots or nested schemas. A callback needs a DOM event or server handler. Display components do not create an independent Livewire instance.\n\n'
    const docLinks = arabic
        ? 'راجع [المستودع المصدر](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66)، و[الفهرس القابل للقراءة آليًا](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/catalog.json)، و[لقطة المصدر](upstream.json)، و[مصفوفة الترحيل](component-migration-matrix.ar.md)، و[مرجع PHP](php-api.ar.md)، و[تقرير التحقق](migration-progress.ar.md).'
        : 'See the [source hub](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66), [machine-readable catalog](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/catalog.json), [upstream snapshot](upstream.json), [migration matrix](component-migration-matrix.md), [PHP API](php-api.md) and [verification report](migration-progress.md).'
    body += docLinks + '\n\n</details>\n\n'
    body += `## ${labels.browse}\n\n`
    for (const [group, sourceCategories] of indexGroups) {
        const links = Object.entries(catalog)
            .filter(([, component]) => sourceCategories.includes(component.category))
            .map(([slug, component]) => `[${arabic ? component.ar : component.name}](#${slug})`)
        body += `**${arabic ? categoryLabels[group] : group}** · ${links.join(' · ')}\n\n`
    }

    for (const [slug, component] of Object.entries(catalog)) {
        const source = inventory[slug]
        const php = component.name === 'DgaProvider' ? component.name : 'Dga' + component.name
        const file = 'src/Components/' + php + '.php'
        const implementation = existsSync(file) ? readFileSync(file, 'utf8') : ''
        const base = implementation.match(/extends ([\w\\]+)/)?.[1] ?? 'Component'
        const strategy = ['Component', 'DgaComponent', 'DgaControl', 'DgaModal', 'DgaTable', 'Field', 'SchemaComponent'].includes(base)
            ? labels.custom
            : labels.extension
        const view = 'resources/views/components/' + slug + '.blade.php'
        const declaration = readFileSync(view, 'utf8').match(/@props\(\[([\s\S]*?)\]\)/)?.[1] ?? ''
        const inputs = new Set([...declaration.matchAll(/["']([A-Za-z]+)["']\s*=>/g)].map((match) => match[1]))
        for (const prop of Object.keys(focused[slug] || {})) {
            if (!component.props[component.name]?.some((item) => item.name === prop) || !inputs.has(prop)) {
                throw new Error(slug + '.' + prop + ' is absent from the source contract or Blade view')
            }
        }
        const mapping = sourceMapping(slug, component, inputs, language)
        const declaredInputs = [...inputs].map(inlineCode).join(', ') || (arabic ? 'راجع قالب المكوّن.' : 'See the component view.')
        const props = Object.entries(component.props)
        const properties = props.flatMap(([part, partProperties]) =>
            partProperties.map((property) => ({ part, property, mapping: mapping(part, property.name) })),
        )
        const examplesLink = arabic ? 'examples.ar.md#' + slug : 'examples.md#' + slug
        const nativeApi = `[${labels.examples}](${examplesLink}) · [${labels.view}](../${view}) · [${labels.class}](../${file})`
        body += `\n<a id="${slug}"></a>\n\n## ${arabic ? component.ar : component.name}\n\n`
        body += `**${arabic ? categoryLabels[component.category] : component.category}** · ${inlineCode(php)} · ${labels.base} ${inlineCode(base)} · ${strategy}${arabic ? '' : ' API'}\n\n`
        body += `${arabic ? component.descriptionAr : component.description}\n\n`
        const accessibility = arabic ? component.accessibilityAr || fallbackAccessibilityAr[slug] : component.accessibility
        if (arabic && !accessibility) throw new Error('Missing Arabic accessibility note for ' + slug)
        body += `### ${labels.accessibility}\n\n${accessibility || 'Use meaningful landmarks, a visible accessible name and native keyboard semantics.'}\n\n`
        body += `${nativeApi}\n\n`
        body += `**${labels.inputs}** · ${declaredInputs}\n\n`
        if (!arabic) {
            body += `<details>\n<summary>العربية</summary>\n\n<div lang="ar" dir="rtl">\n\n**${component.ar}**\n\n${component.descriptionAr}\n\n</div>\n\n</details>\n\n`
        }
        body += sourceDetails(source, properties, language)
        for (const [part, partProperties] of props) {
            body += `#### ${part}\n\n`
            if (!partProperties.length) {
                body += labels.element + '\n\n'
                continue
            }
            body += properties
                .filter((record) => record.part === part)
                .map((record) => propertyLine(record.property, record.mapping, language))
                .join('\n\n') + '\n\n'
        }
        body += '</details>\n'
    }
    if (arabic) body += '\n</div>\n'
    return body.trimEnd() + '\n'
}

const english = renderDocument('en')
const arabic = renderDocument('ar')
if (unmapped.length) throw new Error('Unmapped public properties: ' + unmapped.join(', '))
writeFileSync('docs/component-inventory.md', english)
writeFileSync('docs/component-inventory.ar.md', arabic)
console.log('Generated English and Arabic inventories with', rootProps, 'root property occurrences and', unmapped.length, 'unmapped properties.')
