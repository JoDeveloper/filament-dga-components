import { mkdirSync, readFileSync, writeFileSync, copyFileSync } from 'node:fs'

mkdirSync('dist/fonts', { recursive: true })
const rules = []
for (const family of ['ibm-plex-sans-arabic', 'ibm-plex-mono']) {
    const dir = 'node_modules/@fontsource/' + family
    copyFileSync(dir + '/LICENSE', 'licenses/' + family + '.txt')
    for (const weight of family.endsWith('mono') ? [400] : [400, 500, 600, 700]) {
        const css = readFileSync(dir + '/' + weight + '.css', 'utf8')
        for (const [, rule, file] of css.matchAll(
            /(@font-face\s*\{[^}]*?url\(\.\/files\/(.*?\.woff2)\)[^}]*\})/g,
        )) {
            if (![family + '-arabic-', family + '-latin-'].some((prefix) => file.startsWith(prefix + weight)))
                continue
            copyFileSync(dir + '/files/' + file, 'dist/fonts/' + file)
            const url = '../../../fonts/filament-dga/filament-dga-components/dga/' + file
            rules.push(rule.replace(/src:.*;/, 'src:url(' + url + ') format("woff2");'))
        }
    }
}
if (rules.length !== 9) throw Error('Unexpected Fontsource subsets')
writeFileSync('resources/css/fonts.css', rules.join('\n'))
