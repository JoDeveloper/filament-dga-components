import { readFileSync, writeFileSync, existsSync } from 'node:fs'

const json = (path) => JSON.parse(readFileSync(path, 'utf8'))
const catalog = json('resources/catalog.json')
const { inventory } = json('docs/upstream.json')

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
const unmapped = []
let rootProps = 0

const escapeInline = (value) =>
    String(value ?? '')
        .replaceAll('\n', ' ')
        .replaceAll('`', '\\`')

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

const sourceMapping = (slug, component, inputs) => (part, prop) => {
    if (part === component.name || (slug === 'charts' && part.endsWith('Chart'))) rootProps++

    if (focused[slug]?.[prop] && (part === component.name || part === 'CommandDialog')) {
        return (
            '[' +
            focused[slug][prop] +
            '](' +
            (guides[prop] ?? 'commands-and-sliders') +
            '.md) · ' +
            inlineCode(prop + '()')
        )
    }

    if (prop === 'children') return 'Slot or schema'
    if (prop === 'asChild' || prop === 'ref' || prop === 'viewportRef') {
        return 'React composition or ref. Use a slot or template reference.'
    }
    if (part !== component.name && !(slug === 'charts' && part.endsWith('Chart'))) {
        return 'Compound child. See its parent configuration or slot.'
    }
    if (inputs.has(prop)) return 'Blade prop'
    if (events[prop]) {
        const event = slug === 'command' && prop === 'onValueChange' ? 'dga-value-change' : events[prop]
        return 'DOM event ' + inlineCode(event)
    }
    if (['style', 'dir', 'className', 'aria-label', 'aria-labelledby'].includes(prop)) {
        return 'HTML attribute. Check target element.'
    }
    unmapped.push(slug + '.' + part + '.' + prop)
    return 'Review'
}

const propertyLine = (property, mapping) => {
    const name = inlineCode(property.name + (property.required ? ' *' : ''))
    const type = inlineCode(property.type)
    const defaultValue = property.defaultValue ? inlineCode(property.defaultValue) : 'unspecified'
    const behavior = wrapText(
        property.description || 'No additional behavior is documented in the upstream declaration.',
    )

    return `- ${name} · ${type} · default ${defaultValue}\n  ${behavior}\n  Laravel mapping · ${mapping}`
}

const sourceList = (label, values, fallback) => {
    const list = values.length ? values : [fallback]
    return `- ${label}\n${list.map((value) => '  - ' + inlineCode(value)).join('\n')}`
}

let body = `# Component inventory

[Documentation](README.md) / [Component guide](components.md)

The reviewed upstream contract for all 70 families. Each entry links to the PHP class, Blade view and working examples, then keeps source properties and implementation mappings in an expandable section.

> **Unofficial community project.** This package is independent of Saudi Arabia’s Digital Government Authority (DGA) and is not issued, maintained, endorsed or certified by it.

<details>
<summary>Scope and attribution</summary>

The source hub documents 65 families. The npm distribution adds Field, Footer, Header, SecondNavHeader and LogoPlaceholder, which brings this package inventory to 70. Compound exports such as TableCell, chart types and HelpIcon remain properties or convenience controls inside their family. Calendar is internal and DataTable is a Storybook recipe, so neither creates another family.

This inventory records component-specific and inherited properties, defaults, accessibility expectations, media rules, motion, design tokens and Laravel mappings. An unspecified default is inherited, computed or absent from the upstream declaration. A Blade prop mapping means the root Blade view declares that input. It does not certify equivalent React types, defaults or behavior in native Filament. Compound children use arrays, slots or nested schemas. A callback needs a DOM event or server handler. Display components do not create an independent Livewire instance.

See the [source hub](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66), [machine-readable catalog](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/catalog.json), [upstream snapshot](upstream.json), [migration matrix](component-migration-matrix.md), [PHP API](php-api.md) and [verification report](migration-progress.md).

</details>

## Browse by category

`

for (const [group, sourceCategories] of indexGroups) {
    const links = Object.entries(catalog)
        .filter(([, component]) => sourceCategories.includes(component.category))
        .map(([slug, component]) => `[${component.name}](#${slug})`)
    body += `**${group}** · ${links.join(' · ')}\n\n`
}

for (const [slug, component] of Object.entries(catalog)) {
    const source = inventory[slug]
    const php = component.name === 'DgaProvider' ? component.name : 'Dga' + component.name
    const file = 'src/Components/' + php + '.php'
    const implementation = existsSync(file) ? readFileSync(file, 'utf8') : ''
    const base = implementation.match(/extends ([\w\\]+)/)?.[1] ?? 'Component'
    const strategy = ['Component', 'DgaComponent', 'DgaControl', 'DgaModal', 'DgaTable', 'Field', 'SchemaComponent'].includes(base)
        ? 'Custom'
        : 'Extension'
    const view = 'resources/views/components/' + slug + '.blade.php'
    const declaration = readFileSync(view, 'utf8').match(/@props\(\[([\s\S]*?)\]\)/)?.[1] ?? ''
    const inputs = new Set([...declaration.matchAll(/["']([A-Za-z]+)["']\s*=>/g)].map((match) => match[1]))

    for (const prop of Object.keys(focused[slug] || {})) {
        if (!component.props[component.name]?.some((item) => item.name === prop) || !inputs.has(prop)) {
            throw new Error(slug + '.' + prop + ' is absent from the source contract or Blade view')
        }
    }

    const mapping = sourceMapping(slug, component, inputs)
    const declaredInputs = [...inputs].map(inlineCode).join(', ') || 'See the component view.'
    const props = Object.entries(component.props)
    const properties = props.flatMap(([part, partProperties]) =>
        partProperties.map((property) => ({ part, property, mapping: mapping(part, property.name) })),
    )
    const nativeApi = '[PHP and Blade examples](examples.md#' + slug + ') · [View](../' + view + ') · [Class](../' + file + ')'

    body += `\n<a id="${slug}"></a>\n\n## ${component.name}\n\n`
    body += `**${component.category}** · ${inlineCode(php)} · base ${inlineCode(base)} · ${strategy} API\n\n`
    body += `${component.description}\n\n`
    body += `### Accessibility and behavior\n\n${component.accessibility || 'Use meaningful landmarks, a visible accessible name and native keyboard semantics.'}\n\n`
    body += `${nativeApi}\n\n`
    body += `**Declared Blade inputs** · ${declaredInputs}\n\n`
    body += `<details>\n<summary>العربية</summary>\n\n<div lang="ar" dir="rtl">\n\n**${component.ar}**\n\n${component.descriptionAr}\n\n</div>\n\n</details>\n\n`
    body += `<details>\n<summary>Source details and API properties (${properties.length})</summary>\n\n`
    body += sourceList('Dependencies', source.dependencies, 'none declared') + '\n'
    body += sourceList('Media rules', source.media, 'inherited') + '\n'
    body += sourceList('Motion', source.motion, 'none declared') + '\n'
    body += sourceList('Design tokens', source.tokens, 'inherited') + '\n\n'

    for (const [part, partProperties] of props) {
        body += `#### ${part}\n\n`
        if (!partProperties.length) {
            body += 'Element attributes and children.\n\n'
            continue
        }
        body += properties
            .filter((record) => record.part === part)
            .map((record) => propertyLine(record.property, record.mapping))
            .join('\n\n') + '\n\n'
    }
    body += '</details>\n'
}

if (unmapped.length) throw new Error('Unmapped public properties: ' + unmapped.join(', '))
console.log(rootProps, 'root property occurrences,', unmapped.length, 'unmapped')
writeFileSync('docs/component-inventory.md', body.trimEnd() + '\n')
