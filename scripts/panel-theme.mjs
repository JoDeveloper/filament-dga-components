import { readFile, writeFile } from 'node:fs/promises'
import { transform } from 'esbuild'
import postcss from 'postcss'

// The empty template comes from Filament's body-start hook. Scoping to it
// keeps cached styles inert after navigating to another panel with Livewire.
const panel = 'body.fi-body:has(>template[data-dga-panel])'
const roles = {
    primary: 'brand',
    gray: 'gray',
    danger: 'error',
    success: 'success',
    warning: 'warning',
    info: 'info',
}

export async function buildPanelTheme({ css, scope, dark, fonts }) {
    const output = postcss.parse(fonts)
    // Reuse the component build's validated brand overrides, without importing
    // its component selectors, keyframes, resets or Alpine runtime.
    css.walkRules((rule) => {
        if (rule.selector === scope) {
            const variables = rule.clone({ selector: panel })
            if (rule.parent.name === 'media') {
                output.append(rule.parent.clone({ nodes: [] }).append(variables))
            } else {
                output.append(variables)
            }
        } else if (rule.selector === dark + ' ' + scope + ',' + scope + dark) {
            output.append(rule.clone({ selector: dark + ' ' + panel }))
        }
    })
    // Map the native variables at the panel boundary. Filament still resolves the
    // shade for each control, including custom colors registered by the host.
    for (const [role, token] of Object.entries(roles)) {
        const selector =
            role === 'primary'
                ? panel
                : panel.replace('[data-dga-panel]', `[data-dga-panel]:not([data-keep-colors~="${role}"])`)
        const palette = postcss.rule({ selector })
        for (const step of [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950]) {
            palette.append({ prop: `--${role}-${step}`, value: `var(--ddga-${token}-${step})` })
        }
        output.append(palette)
        // Filament calculated these contrast pairs for its original PHP
        // palettes. Re-pair filled actions when the CSS replaces that palette.
        if (role !== 'primary' && role !== 'gray') {
            const button = postcss.rule({ selector: `${selector} .fi-btn.fi-color-${role}:not(.fi-outlined)` })
            for (const [prefix, base, hover, ink] of [
                ['', 700, 800, 'white'],
                ['dark-', 300, 200, 'var(--color-950)'],
            ]) {
                button.append({ prop: `--${prefix}bg`, value: `var(--color-${base})` })
                button.append({ prop: `--${prefix}hover-bg`, value: `var(--color-${hover})` })
                button.append({ prop: `--${prefix}text`, value: ink })
                button.append({ prop: `--${prefix}hover-text`, value: ink })
            }
            output.append(button)
        }
    }
    for (const name of ['shell', 'forms', 'schemas', 'data', 'actions']) {
        const sheet = postcss.parse(await readFile('resources/css/theme/' + name + '.css', 'utf8'))
        sheet.walkRules((rule) => {
            if (!rule.selectors.every((selector) => /^\.dga-panel(?=$|[\s:.>])/.test(selector))) {
                throw new Error('Unscoped panel rule in ' + name + ': ' + rule.selector)
            }
            // Keep explicit DGA fields and actions in charge of their sizes
            // and variants, including when nested beside ordinary controls.
            rule.selectors = rule.selectors.map((selector) => {
                const native = selector.replaceAll('.dga-panel', panel)
                if (native === panel || (name !== 'forms' && name !== 'actions')) return native
                const component = name === 'forms' ? '[data-field-wrapper][data-dga-component] *' : '.dga[data-dga-component]'
                // Insert the zero-specificity guard before any pseudo-element.
                return native.replace(/(::[\w-]+)?$/, ':where(:not(' + component + '))$1')
            })
        })
        output.append(sheet)
    }
    const result = await transform(output.toString(), { loader: 'css', minify: true })
    if (result.warnings.length) throw new Error(JSON.stringify(result.warnings))
    await writeFile('dist/filament-dga-panel.css', result.code)
    const script = await transform(await readFile('resources/js/panel.js', 'utf8'), {
        format: 'iife',
        minify: true,
    })
    await writeFile('dist/filament-dga-panel.js', script.code)
}
