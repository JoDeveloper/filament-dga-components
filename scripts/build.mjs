import { mkdir, readFile, writeFile } from 'node:fs/promises'
import { gzipSync } from 'node:zlib'
import postcss from 'postcss'
import { defaultTokens } from '@dev-dga/tokens'
import { transform } from 'esbuild'
import { build } from 'vite'
import { buildPanelTheme } from './panel-theme.mjs'

const read = (file) => readFile(file, 'utf8')
const upstream = (suffix) => read(new URL(import.meta.resolve('@dev-dga/css' + suffix)))
const css = postcss.parse(await upstream(''))
const brands = postcss.parse(await upstream('/themes.css'))
const scope = ':where(.dga,.dga-theme,.dga-full)'
const dark = ':is([data-theme=dark],.dark)'
const darkScope = '(:is(.dark,[data-theme=dark]):not([data-theme=light])) to ([data-theme=light])'
const reset = ':where(.dga,.dga *)'
const tokens = new Set()

// Keep published component selectors and keyframes intact. Fail closed if a
// new release introduces any other app-wide reset, even inside a media query.
css.walkRules((rule) => {
    if (rule.parent.name === 'keyframes') return
    switch (rule.selector) {
        case ':root':
            if (rule.parent.type !== 'atrule' || rule.parent.name !== 'media') {
                rule.append({ prop: '--ddga-brand-foreground', value: 'var(--dga-brand-foreground,#fff)' })
            }
            rule.selector = scope
            rule.walkDecls((decl) => {
                if (decl.prop === '--ddga-brand-foreground') return
                tokens.add(decl.prop)
                if (decl.prop.startsWith('--ddga-brand-')) {
                    decl.value = 'var(' + decl.prop.replace('--ddga-', '--dga-') + ',' + decl.value + ')'
                }
            })
            break
        case '[data-theme]':
            // Upstream rebinds brand references on the provider. Each of our
            // component roots already evaluates them via the :root rule.
            rule.remove()
            break
        case '[data-theme=dark]':
            rule.selector = dark + ' ' + scope + ',' + scope + dark
            break
        case '*,:before,:after':
            rule.selector = reset + ',' + reset + '::before,' + reset + '::after'
            break
        case 'body':
            rule.selector = ':where(.dga)'
            rule.walkDecls('background-color', (decl) => decl.remove())
            break
        case 'svg':
            rule.selector = ':where(svg.dga,.dga svg)'
            break
        default:
            for (const selector of rule.selectors) {
                if (!selector.includes('.ddga-')) throw new Error('Unscoped selector ' + selector)
            }
            rule.selector = rule.selector.replaceAll('[data-theme=dark]', dark)
    }
})
const published = Object.keys(defaultTokens)
const missing = published.filter((name) => !tokens.has(name))
if (missing.length || tokens.size !== published.length) {
    throw new Error('CSS and @dev-dga/tokens diverged. Missing ' + missing.join(', '))
}
brands.walkRules((rule) => {
    // Cascade through wrappers without resetting the chosen palette at every nested root.
    rule.walkDecls((decl) => {
        decl.prop = decl.prop.replace('--ddga-', '--dga-')
        decl.value = decl.value.replace(/var\((--ddga-[\w-]+)\)/, (_, key) => {
            let fallback
            css.walkDecls(key, (declaration) => {
                fallback ??= declaration.value
            })
            if (!fallback) throw new Error('Unknown brand reference ' + key)
            return 'var(' + key + ',' + fallback + ')'
        })
    })
})
await mkdir('dist', { recursive: true })
const fonts = await read('resources/css/fonts.css')
await buildPanelTheme({ css, scope, dark, fonts })
const styles = [
    fonts,
    css.toString(),
    brands.toString(),
    await read('resources/css/index.css'),
    await read('resources/css/panel.css'),
    await read('resources/css/fields.css'),
    await read('resources/css/overlays.css'),
]
// Limit dark rules to their nearest provider. A standalone light provider must
// reset both component rules and tokens when a Filament panel switches to dark.
const packageCss = postcss.parse(styles.join('\n'))
packageCss.walkRules((rule) => {
    if (!rule.selector.includes(dark)) return
    if (rule.selectors.some((selector) => !selector.includes(dark))) {
        throw new Error('Split mixed theme rule before scoping: ' + rule.selector)
    }
    rule.selector = rule.selector.replaceAll(dark, ':scope')
    const block = postcss.atRule({ name: 'scope', params: darkScope })
    rule.replaceWith(block)
    block.append(rule)
})
const result = await transform(packageCss.toString(), { loader: 'css', minify: true })
if (result.warnings.length) throw new Error(JSON.stringify(result.warnings))
await writeFile('dist/filament-dga.css', result.code)
await build({
    configFile: false,
    publicDir: false,
    build: {
        emptyOutDir: false,
        lib: {
            name: 'FilamentDga',
            entry: 'resources/js/index.js',
            formats: ['iife'],
            fileName: () => 'filament-dga.js',
        },
    },
})
console.log(tokens.size + ' distinct upstream CSS properties')
for (const ext of ['css', 'js']) {
    const bytes = await readFile('dist/filament-dga.' + ext)
    console.log(ext + ': ' + bytes.length + ' bytes, ' + gzipSync(bytes).length + ' gzip')
}
