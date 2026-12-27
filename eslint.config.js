import js from '@eslint/js'
import globals from 'globals'

export default [
    js.configs.recommended,
    { files: ['resources/js/*.js', 'workbench/demo/app.js', 'workbench/demo/panel/app.js'], languageOptions: { globals: globals.browser } },
    { files: ['scripts/*.mjs'], languageOptions: { globals: globals.node } },
    { files: ['tests/Browser/*.mjs'], languageOptions: { globals: { ...globals.browser, ...globals.node } } },
]
