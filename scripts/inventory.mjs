import { readFileSync, writeFileSync, existsSync } from 'node:fs'
const json = (path) => JSON.parse(readFileSync(path, 'utf8'))
const catalog = json('resources/catalog.json')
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
const unmapped = []
let rootProps = 0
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
const { inventory } = json('docs/upstream.json')
let body = `# Dev-DGA 1.9.0 component inventory

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

The [hub](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66) documents 65 families. The npm distribution adds Field, Footer, Header, SecondNavHeader and LogoPlaceholder. We count 70 families. The 282 capitalized exports include compound parts (for example TableCell), chart types and the HelpIcon tooltip convenience control. We group these by source directory, including both date controls in the date-picker entry point. Calendar is internal. DataTable is a Storybook recipe. No extra family is counted for an alias, function or icon.

This is the **source** contract. See [migration matrix](component-migration-matrix.md) for implementation evidence. The table rows list component-specific and inherited widget props. Generic HTML, React refs and DOM events follow each element. An empty default means unspecified, inherited, or computed. DOM event mappings describe callbacks. The boolean onColor input configures styling. Content can come from children or named properties. State props indicate loading, disabled, read-only, validation, error and empty affordances where present. No independent state is implied for display components. Consult [machine-readable data](../resources/catalog.json) for Arabic notes and [per-component token lists and hashes](upstream.json) for the complete CSS dependencies.

The last column is a name-based migration aid. “Blade prop” means the root view declares that input. It does not certify equivalent types, defaults or behavior in native Filament. Use the [PHP method list](php-api.md), [examples](examples.md) and [changes in the Laravel API](migration-progress.md) to choose a binding. Compound parts generally use arrays, slots or nested schemas. A callback requires an event or server handler. The inventory build fails on an unclassified root property. The [focused behavior tests](migration-progress.md#property-verification) exercise the ten properties added during parity review.

Direction, color scheme and typography inherit through DgaProvider. Physical layout depends on available container width. Each entry lists explicit media queries, motion declarations and component-specific accessibility expectations. Source documentation describes React behavior, including Radix, cmdk and React Aria. It does not establish parity for Laravel.

`
const esc = (x) =>
    String(x ?? '')
        .replaceAll('|', '&#124;')
        .replaceAll('\n', ' ')
        .replaceAll('<', '&lt;')
for (const [slug, c] of Object.entries(catalog)) {
    const i = inventory[slug]
    const php = c.name === 'DgaProvider' ? c.name : 'Dga' + c.name
    const file = 'src/Components/' + php + '.php'
    const impl = existsSync(file) ? readFileSync(file, 'utf8') : ''
    const base = impl.match(/extends ([\w\\]+)/)?.[1] ?? 'Component'
    const strategy = [
        'Component',
        'DgaComponent',
        'DgaControl',
        'DgaModal',
        'DgaTable',
        'Field',
        'SchemaComponent',
    ].includes(base)
        ? 'Custom'
        : 'Extension'
    body +=
        '\n<a id="' +
        slug +
        '"></a>\n\n## ' +
        c.name +
        ' · ' +
        c.ar +
        '\n\n' +
        c.category +
        ' · ' +
        php +
        ' · ' +
        base +
        ' (' +
        strategy +
        ')\n\n' +
        c.description +
        '\n\n' +
        c.descriptionAr +
        '\n\n' +
        (c.accessibility ||
            'Use meaningful landmarks, a visible accessible name and native keyboard semantics.') +
        '\n\n'
    body +=
        'Dependencies ' +
        (i.dependencies.join(', ') || '—') +
        '\n\nMedia ' +
        (i.media.join(', ') || 'inherited') +
        '\n\nMotion ' +
        (i.motion.join(', ') || 'none declared') +
        '\n\nTokens ' +
        (i.tokens.join(', ') || 'inherited') +
        '\n\n'
    const view = 'resources/views/components/' + slug + '.blade.php'
    const declaration = readFileSync(view, 'utf8').match(/@props\(\[([\s\S]*?)\]\)/)?.[1] ?? ''
    const inputs = new Set([...declaration.matchAll(/['"]([A-Za-z]+)['"]\s*=>/g)].map((m) => m[1]))
    for (const prop of Object.keys(focused[slug] || {})) {
        if (!c.props[c.name].some((p) => p.name === prop) || !inputs.has(prop))
            throw new Error(slug + '.' + prop + ' is absent from the source contract or the Blade view')
    }
    const integration = (part, prop) => {
        if (part === c.name || (slug === 'charts' && part.endsWith('Chart'))) rootProps++
        if (focused[slug]?.[prop] && (part === c.name || part === 'CommandDialog'))
            return (
                '[' +
                focused[slug][prop] +
                '](' +
                (guides[prop] ?? 'commands-and-sliders') +
                '.md) · ' +
                prop +
                '()'
            )
        if (prop === 'children') return 'Slot or schema'
        if (prop === 'asChild' || prop === 'ref' || prop === 'viewportRef')
            return 'React composition or ref. Use a slot or template reference.'
        if (part !== c.name && !(slug === 'charts' && part.endsWith('Chart')))
            return 'Compound child. See its parent configuration or slot.'
        if (inputs.has(prop)) return 'Blade prop'
        if (events[prop]) {
            const event = slug === 'command' && prop === 'onValueChange' ? 'dga-value-change' : events[prop]
            return 'DOM event `' + event + '`'
        }
        if (['style', 'dir', 'className', 'aria-label', 'aria-labelledby'].includes(prop))
            return 'HTML attribute. Check target element.'
        unmapped.push(slug + '.' + part + '.' + prop)
        return 'Review'
    }
    body +=
        '[PHP and Blade examples](examples.md#' +
        slug +
        ') · [View](../' +
        view +
        ') · [Class](../' +
        file +
        ')\n\n'
    body += 'Declared Blade inputs ' + ([...inputs].join(', ') || 'See component view') + '\n\n'
    for (const [part, props] of Object.entries(c.props)) {
        body += '### ' + part + '\n\n'
        body += props.length
            ? '| Property | Type | Default | Behavior | Laravel mapping |\n|---|---|---|---|---|\n' +
              props
                  .map(
                      (p) =>
                          '| ' +
                          [
                              p.name + (p.required ? ' *' : ''),
                              p.type,
                              p.defaultValue,
                              p.description,
                              integration(part, p.name),
                          ]
                              .map(esc)
                              .join(' | ') +
                          ' |',
                  )
                  .join('\n') +
              '\n\n'
            : 'Element attributes and children.\n\n'
    }
}
if (unmapped.length) throw new Error('Unmapped public properties: ' + unmapped.join(', '))
console.log(rootProps, 'root property occurrences,', unmapped.length, 'unmapped')
writeFileSync('docs/component-inventory.md', body.trimEnd() + '\n')
