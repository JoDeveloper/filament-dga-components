import { existsSync, readdirSync, readFileSync } from 'node:fs'
import { join, relative } from 'node:path'
import postcss from 'postcss'

const root = process.cwd()
const vendor = join(root, 'vendor', 'filament')
const themeDirectory = join(root, 'resources', 'css', 'theme')
const compiledPath = join(root, 'dist', 'filament-dga-panel.css')
const panelScope =
    /^body\.fi-body:has\(>template\[data-dga-panel\](?::not\(\[data-keep-colors~=(?:gray|success|warning|danger|info)\]\))?\)(?=$|[\s:.>])/

const walk = (directory) => {
    if (!existsSync(directory)) return []

    return readdirSync(directory, { withFileTypes: true }).flatMap((entry) => {
        const path = join(directory, entry.name)
        return entry.isDirectory() ? walk(path) : [path]
    })
}

const relativePath = (path) => relative(root, path).replaceAll('\\', '/')
const read = (path) => readFileSync(path, 'utf8')
const classes = (source) =>
    new Set([...source.matchAll(/(?:^|[^A-Za-z0-9_-])(?:\.)?(fi-[A-Za-z0-9_-]+)/g)].map((match) => match[1]))
const tokenReferences = (source) =>
    new Set([...source.matchAll(/var\(\s*(--(?:ddga|dga-panel|dga-schema)-[\w-]+)/g)].map((match) => match[1]))
const tokenDefinitions = (source) =>
    new Set([...source.matchAll(/(--(?:ddga|dga-panel|dga-schema)-[\w-]+)\s*:/g)].map((match) => match[1]))

const errors = []
const note = []

if (!existsSync(vendor)) errors.push('Installed Filament sources are missing at vendor/filament.')
if (!existsSync(themeDirectory)) errors.push('Panel theme sources are missing at resources/css/theme.')
if (!existsSync(compiledPath)) errors.push('Compiled panel theme is missing at dist/filament-dga-panel.css.')

const vendorFiles = walk(vendor)
// Some index.css files define native controls (notably dropdowns and inputs).
// Only omit package entry points that have no actual component rules.
const componentCss = vendorFiles.filter(
    (path) =>
        /\/filament\/[^/]+\/resources\/css\/.*\.css$/.test(path) &&
        !/\/(?:base|theme|utilities)\.css$/.test(path) &&
        (!path.endsWith('/index.css') || /\.fi-/.test(read(path))),
)
const themeFiles = walk(themeDirectory)
    .filter((path) => path.endsWith('.css'))
    .sort()

// Do not override responsive column placement, alignment, or drag behavior.
const inheritedSheets = new Set([
    'vendor/filament/support/resources/css/components/grid.css',
    'vendor/filament/support/resources/css/components/loading-section.css',
    'vendor/filament/support/resources/css/sortable.css',
    'vendor/filament/tables/resources/css/columns/layout/grid.css',
    'vendor/filament/tables/resources/css/columns/layout/split.css',
    'vendor/filament/tables/resources/css/columns/layout/stack.css',
])
const themeSource = themeFiles.map(read).join('\n')
const thirdParty = new Map([
    [
        'vendor/filament/forms/resources/css/components/file-upload/filepond-plugin-media-preview.css',
        '.filepond--media-preview',
    ],
    ['vendor/filament/support/resources/css/components/tooltip.css', '.tippy-box'],
])

const themeClasses = new Set(themeFiles.flatMap((path) => [...classes(read(path))]))
const nativeSourceFiles = vendorFiles.filter(
    (path) =>
        !path.includes('/dist/') &&
        (path.includes('/resources/views/') || path.includes('/resources/css/') || path.includes('/src/')) &&
        /\.(?:blade\.php|php|css)$/.test(path),
)
const nativeClasses = new Set(nativeSourceFiles.flatMap((path) => [...classes(read(path))]))

const unaccountedSheets = componentCss.filter((path) => {
    const name = relativePath(path)
    if (thirdParty.has(name)) return !themeSource.includes(thirdParty.get(name))
    if (inheritedSheets.has(name)) return false

    // Require a class from the component itself. Shared helpers like .fi-icon
    // or .fi-align-end would otherwise mask gaps in unrelated controls.
    const names = [...classes(read(path).replace(/\/\*[\s\S]*?\*\//g, ''))]
    const family = names[0]?.replace(/-wrp$/, '')
    return (
        !family || !names.some((key) => (key === family || key.startsWith(family + '-')) && themeClasses.has(key))
    )
})

for (const path of unaccountedSheets) {
    const names = [...classes(read(path))].slice(0, 6).join(', ')
    errors.push(
        `native component sheet is not accounted for: ${relativePath(path)}${names ? ` (classes: ${names})` : ''}. ` +
            'Add a scoped theme rule or document why the sheet inherits Filament styling.',
    )
}

const stale = [...themeClasses].filter((name) => !nativeClasses.has(name)).sort()
if (stale.length) {
    errors.push(
        `theme selectors are absent from the installed Filament v5 sources: ${stale.join(', ')}. ` +
            'Remove them or update the selector to the current native markup.',
    )
}

const allPanelCss = [...themeFiles, compiledPath].filter((path) => existsSync(path))
const tokenDefs = new Set(allPanelCss.flatMap((path) => [...tokenDefinitions(read(path))]))
const unknownByToken = new Map()
for (const path of allPanelCss) {
    for (const token of tokenReferences(read(path))) {
        if (!tokenDefs.has(token)) {
            const entries = unknownByToken.get(token) ?? []
            entries.push(relativePath(path))
            unknownByToken.set(token, entries)
        }
    }
}
for (const [token, files] of unknownByToken) {
    errors.push(`unknown DGA token reference ${token} in ${files.join(', ')}.`)
}

const checkScope = (path, compiled = false) => {
    const rootNode = postcss.parse(read(path), { from: relativePath(path) })
    rootNode.walkRules((rule) => {
        const selectors = rule.selectors ?? [rule.selector]
        for (const selector of selectors) {
            const scoped = compiled
                ? selector.replace(/^:is\(\[data-theme=dark\],\.dark\) /, '').match(panelScope)
                : /^\.dga-panel(?=$|[\s:.>])/.test(selector.trim())
            if (!scoped) {
                errors.push(
                    `${compiled ? 'compiled' : 'source'} panel rule leaks outside its scope in ` +
                        `${relativePath(path)}:${rule.source?.start?.line ?? '?'} (${selector.trim()}).`,
                )
            }
        }
    })
}

for (const path of themeFiles) checkScope(path)
if (existsSync(compiledPath)) checkScope(compiledPath, true)

const coveredSheets = componentCss.filter(
    (path) => !unaccountedSheets.includes(path) && !inheritedSheets.has(relativePath(path)),
)
const inheritedPresent = componentCss.filter((path) => inheritedSheets.has(relativePath(path)))
note.push(
    `${componentCss.length} native component CSS sheets discovered under vendor/filament/**/resources/css/**.`,
)
note.push(`${coveredSheets.length} sheets overlap panel theme selectors.`)
note.push(`${inheritedPresent.length} sheets intentionally inherit native Filament styling.`)
if (inheritedPresent.length) note.push(`Inherited sheets: ${inheritedPresent.map(relativePath).join(', ')}`)
note.push(`${themeFiles.length} theme source sheets and ${themeClasses.size} native selectors are audited.`)

for (const line of note) console.log(`[panel-theme] ${line}`)
if (errors.length) {
    console.error(`\n[panel-theme] ${errors.length} drift finding${errors.length === 1 ? '' : 's'}:`)
    for (const error of errors) console.error(`- ${error}`)
    process.exitCode = 1
} else {
    console.log('[panel-theme] audit passed: inventory, selectors, tokens and scope are consistent.')
}
