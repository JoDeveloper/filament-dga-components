import { readFile, writeFile } from 'node:fs/promises'
import { transform } from 'esbuild'
import postcss from 'postcss'

// The empty template comes from Filament's body-start hook. Scoping to it
// keeps cached styles inert after navigating to another panel with Livewire.
const panel = 'body.fi-body:has(>template[data-dga-panel])'

export async function buildPanelTheme({ css, scope, dark, fonts }) {
    const output = postcss.parse(fonts)
    const palette = postcss.rule({ selector: panel })
    // Reuse the component build's validated brand overrides, without importing
    // its component selectors, keyframes, resets or Alpine runtime.
    css.walkRules((rule) => {
        if (rule.selector === scope) {
            const variables = rule.clone({ selector: panel })
            if (rule.parent.name === 'media') {
                output.append(rule.parent.clone({ nodes: [] }).append(variables))
            } else {
                output.append(variables)
                for (const step of [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950]) {
                    palette.append({ prop: '--primary-' + step, value: 'var(--ddga-brand-' + step + ')' })
                }
            }
        } else if (rule.selector === dark + ' ' + scope + ',' + scope + dark) {
            output.append(rule.clone({ selector: dark + ' ' + panel }))
        }
    })
    output.append(palette)
    for (const name of ['shell', 'forms', 'data', 'actions']) {
        const sheet = postcss.parse(await readFile('resources/css/theme/' + name + '.css', 'utf8'))
        sheet.walkRules((rule) => {
            if (!rule.selectors.every((selector) => selector.startsWith('.dga-panel'))) {
                throw new Error('Unscoped panel rule in ' + name + ': ' + rule.selector)
            }
            rule.selector = rule.selector.replaceAll('.dga-panel', panel)
        })
        output.append(sheet)
    }
    const result = await transform(output.toString(), { loader: 'css', minify: true })
    if (result.warnings.length) throw new Error(JSON.stringify(result.warnings))
    await writeFile('dist/filament-dga-panel.css', result.code)
}
