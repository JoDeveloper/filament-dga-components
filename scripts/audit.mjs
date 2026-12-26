// Type extraction adapted from DevDhaif's hub scripts/gen-props.mjs (MIT, licenses/dev-dga-hub.txt).
import { readFileSync, writeFileSync, readdirSync, existsSync, mkdirSync, realpathSync } from 'node:fs'
import { join } from 'node:path'
import { createHash } from 'node:crypto'
import ts from 'typescript'

const root = 'tests/Visual'
const react = root + '/node_modules/@dev-dga/react'
const css = 'node_modules/@dev-dga/css/dist'
const distDir = react + '/dist'
const DTS_FILES = ['index.d.ts', 'date-picker.d.ts'].map((file) => realpathSync(join(distDir, file)))
const read = (path) => readFileSync(path, 'utf8')
const hash = (data) => createHash('sha256').update(data).digest('hex')
const json = (data) => JSON.stringify(data, null, 2) + '\n'
const hub = '.reference/hub'
const baseline = 'docs/upstream.json'
const reviewed = 'resources/catalog.json'
const old = existsSync(reviewed) ? JSON.parse(read(reviewed)) : {}
const maps = readdirSync(distDir)
    .filter((f) => f.endsWith('.js.map'))
    .map((f) => JSON.parse(read(join(distDir, f))))
const sources = new Map(maps.flatMap((m) => m.sources.map((s, i) => [s, m.sourcesContent[i]])))
const slugs = new Map()
for (const path of sources.keys()) {
    const name = path.match(/src\/components\/(\w+)\//)?.[1] ?? path.match(/\/(Field|DgaProvider)\.tsx$/)?.[1]
    if (name) slugs.set(name.replace(/([a-z\d])([A-Z])/g, '$1-$2').toLowerCase(), name)
}
if (!slugs.size) throw Error('No source map inventory, inspect the export format manually.')
const program = ts.createProgram(DTS_FILES, {
    skipLibCheck: false,
    noEmit: true,
    jsx: ts.JsxEmit.ReactJSX,
    moduleResolution: ts.ModuleResolutionKind.Bundler,
    module: ts.ModuleKind.ESNext,
    target: ts.ScriptTarget.ES2022,
    typeRoots: [join(root, 'node_modules', '@types')],
})
{
    const unresolved = new Set()
    for (const f of DTS_FILES) {
        const sf = program.getSourceFile(f)
        for (const d of program.getSemanticDiagnostics(sf)) {
            const msg = ts.flattenDiagnosticMessageText(d.messageText, ' ')
            if (msg.startsWith('Cannot find module')) unresolved.add(msg)
        }
    }
    if (unresolved.size) {
        console.error('[gen-props] unresolved imports in the typings:\n  ' + [...unresolved].join('\n  '))
        process.exit(1)
    }
}
const checker = program.getTypeChecker()
const ownFiles = new Set(DTS_FILES.map((f) => f.replace(/\\/g, '/')))
const isOwn = (node) => ownFiles.has(node.getSourceFile().fileName.replace(/\\/g, '/'))
const LIB_DEP_RE =
    /node_modules\/(?:\.pnpm\/[^/]+\/node_modules\/)?(?:radix-ui|@radix-ui\/[^/]+|cmdk|react-aria-components)\//
const isLibDep = (node) => LIB_DEP_RE.test(node.getSourceFile().fileName.replace(/\\/g, '/'))

const propTypes = new Map()
for (const sf of program.getSourceFiles()) {
    if (!isOwn(sf)) continue
    sf.forEachChild((node) => {
        if (
            (ts.isInterfaceDeclaration(node) || ts.isTypeAliasDeclaration(node)) &&
            node.name.text.endsWith('Props')
        ) {
            propTypes.set(node.name.text, node)
        }
    })
}

const FORMAT = ts.TypeFormatFlags.NoTruncation | ts.TypeFormatFlags.UseAliasDefinedOutsideCurrentScope

function typeString(type, node) {
    let s = checker.typeToString(type, node, FORMAT)
    if (/\$\d/.test(s)) s = checker.typeToString(type, node, FORMAT | ts.TypeFormatFlags.InTypeAlias)
    return s
        .replace(/\s*\|\s*undefined$/, '')
        .replace(/\s*\|\s*null$/, '')
        .replace(/^\(([^()]*)\)$/, '$1')
        .replace(/\bReact\.ReactNode\b/g, 'ReactNode')
}

function collectProps(name) {
    const decl = propTypes.get(name)
    if (!decl) return null
    const type = checker.getTypeAtLocation(decl.name)
    const members = type.isUnion() ? type.types : [type]
    const seen = new Map()
    for (const t of members) {
        for (const sym of t.getProperties()) {
            const decls = sym.getDeclarations() ?? []
            const own = decls.find((d) => isOwn(d)) ?? decls.find((d) => isLibDep(d))
            if (!own) continue
            const key = sym.getName()
            if (seen.has(key)) continue
            const propType = checker.getTypeOfSymbolAtLocation(sym, own)
            const tags = sym.getJsDocTags(checker)
            const def = tags.find((tag) => tag.name === 'default' || tag.name === 'defaultValue')
            seen.set(key, {
                name: key,
                type: typeString(propType, own),
                required: !(sym.flags & ts.SymbolFlags.Optional),
                // House style: no em-dashes.
                description: ts
                    .displayPartsToString(sym.getDocumentationComment(checker))
                    .trim()
                    .replace(/\s*—\s*/g, ' - '),
                defaultValue: def ? ts.displayPartsToString(def.text).trim() : undefined,
                pos: own.getSourceFile().fileName + ':' + String(own.pos).padStart(8, '0'),
            })
        }
    }
    const props = [...seen.values()].sort((a, b) => (a.pos < b.pos ? -1 : a.pos > b.pos ? 1 : 0))
    for (const p of props) delete p.pos
    return props
}

const extras = {
    header: [
        'الترويسة',
        'App shell',
        'Platform identity, navigation and user actions.',
        'هوية المنصة وروابط التنقل وإجراءات المستخدم.',
    ],
    footer: [
        'التذييل',
        'App shell',
        'Grouped links, legal notices and platform identity.',
        'مجموعات الروابط والمعلومات القانونية وهوية المنصة.',
    ],
    'second-nav-header': [
        'شريط التنقل الثانوي',
        'App shell',
        'Contextual navigation for a service.',
        'روابط فرعية خاصة بالخدمة.',
    ],
    'logo-placeholder': [
        'موضع الشعار',
        'App shell',
        'Labelled logo or supplied brand mark.',
        'شعار تعريفي مع اسم المنصة.',
    ],
    field: [
        'مجموعة الحقل',
        'Form inputs',
        'Associates labels, help and errors with a control.',
        'يربط التسمية والتعليمات ورسالة الخطأ بالحقل.',
    ],
}
const names = [...slugs.values()].sort((a, b) => b.length - a.length)
const owner = (name) =>
    names.find((n) => name.startsWith(n)) ||
    (/^Step/.test(name)
        ? 'ProgressIndicator'
        : /Chart$/.test(name)
          ? 'Charts'
          : /^Description/.test(name)
            ? 'DescriptionList'
            : name === 'CircularProgress'
              ? 'Progress'
              : name === 'HelpIcon'
                ? 'Tooltip'
                : undefined)
const exported = DTS_FILES.flatMap((file) =>
    read(file)
        .match(/^export \{ (.*) \};/m)[1]
        .split(', '),
).filter((x) => /^[A-Z]/.test(x))
const catalog = {}
const inventory = {}
const arNames = existsSync(hub + '/src/lib/component-names.ts')
    ? read(hub + '/src/lib/component-names.ts')
    : ''
const heading = (doc, key) =>
    doc.match(new RegExp('^' + key + ': (.+)$', 'm'))?.[1]?.replace(/^['"]|['"]$/g, '') ?? ''
for (const [slug, name] of [...slugs].sort(([a], [b]) => a.localeCompare(b))) {
    const doc = hub + '/content/components/' + slug + '.md'
    const en = existsSync(doc) ? read(doc) : ''
    const ar = en ? read(hub + '/content/i18n/' + slug + '.ar.md') : ''
    const parts = exported.filter((x) => owner(x) === name)
    const source = [...sources]
        .filter(([k]) => k.includes('/' + name + '/') || k.endsWith('/' + name + '.tsx'))
        .map(([, v]) => v)
        .join('\n')
    const sheet = existsSync(css + '/components/' + slug + '.css')
        ? read(css + '/components/' + slug + '.css')
        : ''
    const props = {}
    for (const part of parts) {
        const defaults = source.match(/defaultVariants:\s*\{([^}]*)\}/)?.[1] ?? ''
        props[part] = (collectProps(part + 'Props') ?? []).map((p) => {
            if (/^\w+$/.test(p.name)) {
                const fallback =
                    defaults.match(new RegExp('\\b' + p.name + ':\\s*([^,\\n]+)'))?.[1] ??
                    source.match(
                        new RegExp(
                            '(?:^|[,\\{])\\s*' + p.name + "\\s*=\\s*(true|false|[0-9.]+|'[^']+')\\s*[,}]",
                            'm',
                        ),
                    )?.[1]
                if (fallback && !p.defaultValue) p.defaultValue = fallback.trim()
            }
            return p
        })
    }
    const aria = en
        .split(/^## Accessibility\s*$/m)[1]
        ?.split(/^## /m)[0]
        ?.trim()
    const [arabic, category, description, descriptionAr] = extras[slug] ?? []
    catalog[slug] = {
        name,
        ar: arabic || arNames.match(new RegExp("^  '?" + slug + "'?: '([^']+)'", 'm'))?.[1] || old[slug]?.ar,
        category: category || heading(en, 'category') || old[slug]?.category,
        description: description || heading(en, 'description') || old[slug]?.description,
        descriptionAr: descriptionAr || heading(ar, 'description') || old[slug]?.descriptionAr,
        accessibility: aria || old[slug]?.accessibility,
        accessibilityAr:
            ar
                .split(/^## Accessibility\s*$/m)[1]
                ?.split(/^## /m)[0]
                ?.trim() || old[slug]?.accessibilityAr,
        props,
    }
    inventory[slug] = {
        parts,
        propertiesSha256: hash(json(props)),
        source: hash(source),
        css: hash(sheet),
        tokens: [...new Set(sheet.match(/--ddga-[\w-]+/g))].sort(),
        media: [...new Set([...sheet.matchAll(/@media\s*([^{]+)/g)].map((m) => m[1]))],
        motion: [...new Set([...sheet.matchAll(/(?:transition|animation):([^;}]+)/g)].map((m) => m[1]))],
        dependencies: [...new Set([...source.matchAll(/from '([^']+)'/g)].map((m) => m[1]))].sort(),
    }
}
const versions = Object.fromEntries(
    [react, 'node_modules/@dev-dga/css', 'node_modules/@dev-dga/tokens'].map((path) => {
        const { name, version } = JSON.parse(read(path + '/package.json'))
        return [name, version]
    }),
)
const current = {
    versions,
    inventory,
    unassignedExports: exported.filter((x) => !owner(x)),
    designTypesSha256: hash(read('node_modules/@dev-dga/tokens/dist/index.d.ts')),
    styles: Object.fromEntries(
        readdirSync(css)
            .filter((x) => x.endsWith('.css'))
            .map((x) => [x, hash(read(css + '/' + x))]),
    ),
}
const prior = existsSync(baseline) ? JSON.parse(read(baseline)) : { inventory: {} }
const changed = (a, b) =>
    [...new Set([...Object.keys(a), ...Object.keys(b)])].filter((k) => json(a[k]) !== json(b[k]))
const diff = {
    versions,
    added: [],
    removed: [],
    components: {},
    tokens: prior.designTypesSha256 !== current.designTypesSha256,
    globalSheets: changed(prior.styles ?? {}, current.styles),
    unassignedExports: current.unassignedExports,
}
for (const key of changed(prior.inventory, inventory)) {
    if (!inventory[key]) diff.removed.push(key)
    else if (!prior.inventory[key]) diff.added.push(key)
    else diff.components[key] = changed(prior.inventory[key], inventory[key])
}
if (diff.tokens || diff.globalSheets.length) diff.retest = 'All components'
mkdirSync('test-results', { recursive: true })
writeFileSync('test-results/upstream-diff.json', json(diff))
if (process.argv.includes('--snapshot')) {
    if (!arNames || Object.values(catalog).some((c) => !c.ar || !c.description))
        throw Error('Fetch the matching hub checkout and review any new translations before snapshotting.')
    writeFileSync(reviewed, json(catalog))
    writeFileSync(baseline, json(current))
}
console.log(slugs.size, 'families', exported.length, 'exports', json(diff))
if (process.argv.includes('--compare') && json(current) !== json(prior)) process.exitCode = 1
