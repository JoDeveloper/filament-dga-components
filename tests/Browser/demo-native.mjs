import assert from 'node:assert/strict'
import { readdirSync } from 'node:fs'
import { resolve } from 'node:path'
import { pathToFileURL } from 'node:url'
import { AxeBuilder } from '@axe-core/playwright'
import { engine, launchBrowser } from './engine.mjs'

const remote = process.env.DGA_DEMO_URL
const base = remote
    ? new URL('panel-theme.html', remote).href
    : pathToFileURL(resolve('test-results/demo/panel-theme.html')).href

// Maintain a coverage floor independent of the navigation data used by the exporter.
const coverage = {
    requests: 'StatsOverview Table Search Pagination',
    widgets:
        'StatsOverviewWidget ChartWidget BarChartWidget LineChartWidget PieChartWidget DoughnutChartWidget RadarChartWidget PolarAreaChartWidget ScatterChartWidget BubbleChartWidget TableWidget AccountWidget FilamentInfoWidget',
    tables: 'Table Indicator ColumnManager Grouping SelectFilter ColumnGroup CheckboxColumn TextColumn IconColumn ImageColumn TextInputColumn SelectColumn BadgeColumn ColorColumn ToggleColumn GridLayout PanelLayout SplitLayout StackLayout BooleanColumn TagsColumn ViewColumn Filter MultiSelectFilter TernaryFilter TrashedFilter QueryBuilder Count Average Sum Range Values',
    fields: 'Form Hidden JsField LivewireField TextInput Textarea Slider Slider.vertical ColorPicker OneTimeCodeInput ViewField',
    choices:
        'Select MorphToSelect MultiSelect ModalTableSelect TableSelect CheckboxList Radio ToggleButtons Checkbox Toggle',
    dates: 'DatePicker TimePicker DateTimePicker Calendar',
    editors: 'FileUpload RichEditor MarkdownEditor CodeEditor',
    collections: 'TagsInput KeyValue Repeater RelationshipRepeater Builder QueryBuilder',
    layouts:
        'Grid Group Flex FusedGroup Fieldset UnorderedList Section Text Icon Image Html Tabs Tabs.vertical Wizard Actions EmptyState Callout EmbeddedSchema EmbeddedTable Livewire JsComponent View RenderHook LoadingSection LoadingPlaceholder',
    infolists: 'TextEntry IconEntry ImageEntry ColorEntry KeyValueEntry RepeatableEntry CodeEntry ViewEntry',
    actions:
        'Action Button ButtonGroup IconButton ActionGroup ButtonAction IconButtonAction CreateAction ViewAction EditAction ReplicateAction DeleteAction RestoreAction ForceDeleteAction AttachAction DetachAction AssociateAction DissociateAction ImportAction ExportAction BulkAction BulkActionGroup SelectAction DeleteBulkAction ExportBulkAction RestoreBulkAction ForceDeleteBulkAction DissociateBulkAction DetachBulkAction Dropdown Badge LoadingIndicator Modal',
    notifications: 'Notification NotificationToast InlineNotification DatabaseNotifications',
    navigation: 'UserMenu TenantMenu Avatar GlobalSearch Breadcrumbs ThemeSwitcher TopNavigation SubNavigation',
    login: 'Login Password',
}
const routes = Object.keys(coverage)
// Check the installed vendor inventory too. Base classes and internal providers
// have no standalone control. New concrete types should get an example.
function checkInventory(names) {
    const folders = [
        'actions/src',
        'widgets/src',
        'forms/src/Components',
        'schemas/src/Components',
        'infolists/src/Components',
        'tables/src/Columns',
        'tables/src/Columns/Summarizers',
        'tables/src/Filters',
    ]
    const internal = new Set([
        'ActionName',
        'ActionsServiceProvider',
        'Widget',
        'WidgetConfiguration',
        'WidgetsServiceProvider',
        'BaseFileUpload',
        'ContentFaker',
        'Field',
        'Component',
        'Entry',
        'Column',
        'BaseFilter',
        'Summarizer',
    ])
    const missing = []
    for (const folder of folders) {
        for (const file of readdirSync('vendor/filament/' + folder)) {
            if (!file.endsWith('.php')) continue
            const name = file.slice(0, -4)
            if (!internal.has(name) && !names.has(name)) missing.push(folder + '/' + file)
        }
    }
    assert.deepEqual(missing, [], 'Filament types missing from the panel demo: ' + missing.join(', '))
}

const browser = await launchBrowser()
const issues = []
const tags = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa']

async function audit(page, state) {
    const { violations } = await new AxeBuilder({ page }).withTags(tags).analyze()
    for (const { id, nodes } of violations)
        issues.push({ state, id, targets: nodes.slice(0, 3).map((n) => n.target), reason: nodes[0].failureSummary })
}

async function checkControls(page, slug, ar, width) {
    const el = (selector) => page.locator(selector)
    const active = (selector) => el(selector).evaluate((node) => node === document.activeElement)
    switch (slug) {
        case 'widgets':
            {
                const diagrams = new Set()
                for (const option of await el('#chart-type option').evaluateAll((options) =>
                    options.map((option) => option.value),
                )) {
                    await el('#chart-type').selectOption(option)
                    diagrams.add(await el('#chart-preview svg').innerHTML())
                }
                assert.equal(diagrams.size, 8)
                const key = await el('#chart-key').innerText()
                await el('#chart-range').selectOption({ index: 1 })
                assert.notEqual(await el('#chart-key').innerText(), key)
            }
            break
        case 'tables':
            await el('#native-records-search').fill('no matching record')
            assert(await el('#native-records-empty').isVisible())
            await el('#native-records-search').fill('')
            await el('#group-requests').check()
            assert((await el('[data-group]').count()) > 1)
            await el('[data-record-action="view"]').first().click()
            await el('#view-request').waitFor()
            await page.keyboard.press('Escape')
            await el('#group-requests').uncheck()
            await el('#native-records-filter').click()
            assert(await el('#native-records-filter-panel').isVisible())
            await el('#native-records-status').selectOption('approved')
            await el('#filter-badges button').click()
            assert.equal(await el('#native-records-status').inputValue(), 'all')
            await el('#native-filter-search').fill('no matches')
            assert.equal(await el('[data-filter-row]:visible').count(), 0)
            await el('#native-filter-search').fill('')
            assert((await el('[data-filter-row]:visible').count()) > 0)
            break
        case 'fields':
            await el('#field-lookup').selectOption('2047')
            assert.equal(await el('#field-request-id').inputValue(), '2047')
            await el('#field-validate').click()
            assert.equal(await el('#field-email').getAttribute('aria-invalid'), 'true')
            await el('#field-range').press('End')
            assert.equal(await el('#field-range-value').textContent(), await el('#field-range').inputValue())
            break
        case 'choices':
            await el('#choice-search').press('ArrowDown')
            await el('[data-choice-search]').press('ArrowDown')
            assert(
                await el('[data-choice-option]')
                    .first()
                    .evaluate((option) => document.activeElement === option),
            )
            await page.keyboard.press('Enter')
            await audit(page, 'multi-select ' + ar + ' ' + width)
            await page.keyboard.press('Escape')
            assert(await active('#choice-search'))
            await el('[data-choice-toggle]').last().click()
            assert.equal(await el('[data-choice-toggle]').last().getAttribute('aria-pressed'), 'true')
            await el('[data-choice-modal-open]').press('Enter')
            await el('#choice-table-dialog').waitFor()
            await audit(page, 'table picker ' + ar + ' ' + width)
            await page.keyboard.press('Escape')
            assert(await active('[data-choice-modal-open]'))
            break
        case 'dates':
            await el('[data-date-toggle]').press('Enter')
            await el('[data-calendar-day]:focus').waitFor()
            await page.keyboard.press(ar ? 'ArrowLeft' : 'ArrowRight')
            await page.keyboard.press('Enter')
            assert.equal(await el('#native-date-picker').inputValue(), '2026-12-28')
            break
        case 'editors':
            await el('#native-file-upload').setInputFiles({
                name: 'sample.png',
                mimeType: 'image/png',
                buffer: Buffer.from(
                    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII=',
                    'base64',
                ),
            })
            await el('img[alt="sample.png"]').waitFor()
            await el('[data-upload-remove]').click()
            assert.equal(await el('#native-file-upload').evaluate((input) => input.files.length), 0)
            await el('#native-markdown-editor').fill('**Filament**')
            await el('[data-markdown-toggle]').click()
            assert.match(await el('[data-markdown-preview]').innerText(), /Filament/)
            break
        case 'collections':
            await el('[data-tag-input]').fill('review')
            await el('[data-tag-input]').press('Enter')
            await el('[data-tag="review"] [data-remove-tag]').click()
            assert.equal(await el('[data-tag="review"]').count(), 0)
            break
        case 'layouts':
            await el('[data-layout-tab="info"]').press('ArrowDown')
            assert(await active('[data-layout-tab="settings"]'))
            assert(await el('[data-layout-panel="settings"]').isVisible())
            await el('[data-layout-tab="summary"]').press(ar ? 'ArrowLeft' : 'ArrowRight')
            assert(await active('[data-layout-tab="notes"]'))
            await el('[data-layout-next]').click()
            assert(await el('[data-layout-step-panel="1"]').isVisible())
            break
        case 'infolists':
            assert.equal(
                await el('[data-native="CodeEntry"] pre').evaluate((node) => getComputedStyle(node).direction),
                'ltr',
            )
            break
        case 'actions':
            await el('[data-select-all]').click()
            await el('#bulk-operation').selectOption('RestoreBulkAction')
            await el('#bulk-preview').click()
            assert.match(await el('#bulk-dialog').innerText(), /2048/)
            await el('#bulk-confirm').click()
            assert.match(await el('#bulk-feedback').innerText(), /2047/)
            await el('#native-action-menu-trigger').press('Enter')
            await el('#native-action-menu').waitFor()
            await page.keyboard.press('Escape')
            assert(await active('#native-action-menu-trigger'))
            await el('[data-open-dialog="native-confirm"]:visible').first().press('Enter')
            await el('#native-confirm').waitFor()
            await page.keyboard.press('Escape')
            await el('#native-confirm').waitFor({ state: 'hidden' })
            break
        case 'notifications':
            assert.equal(
                await el('.native-notification-stack').evaluate((e) => getComputedStyle(e).position),
                'static',
            )
            await el('[data-notification="success"]').click()
            await el('[data-native-toast-stack]').waitFor()
            await el('[data-native-toast-stack] button').first().click()
            await el('[data-mark-all]').click()
            assert.equal(await el('[data-db-notification][data-unread=true]').count(), 0)
            break
        case 'navigation':
            await el('.fi-tenant-menu summary').press('Enter')
            await el('[data-workspace]').last().click()
            assert.equal(await el('[data-workspace]').last().getAttribute('aria-pressed'), 'true')
            break
        case 'login':
            await el('#reveal').press('Space')
            assert.equal(await el('#sample-password').getAttribute('type'), 'text')
            await el('#login-preview').click()
            break
    }
}

async function verify(locale, width) {
    const ar = locale === 'ar'
    const prefix = ar ? '#ar/' : '#'
    const context = await browser.newContext({
        locale,
        viewport: { width, height: 920 },
        reducedMotion: 'reduce',
        colorScheme: 'light',
    })
    const page = await context.newPage()
    page.setDefaultTimeout(8000)
    const errors = []
    const requests = []
    page.on('pageerror', (e) => errors.push(e.message))
    page.on('console', (e) => {
        if (e.type() === 'error') errors.push(e.text().slice(0, 200))
    })
    page.on('request', (r) => {
        if (/^https?:/.test(r.url())) requests.push(r.url())
    })
    const response = await page.goto(base + prefix + 'layouts')
    if (remote) assert.equal(response.status(), 200)
    const ready = (slug) => page.locator('#native-page[data-page="' + slug + '"]').waitFor()
    await ready('layouts')
    assert.deepEqual(
        await page.locator('[data-route]').evaluateAll((items) => items.map((e) => e.dataset.route)),
        routes,
    )
    assert.match(await page.locator('#guide').textContent(), /\^0\.1\.8/)
    const inventory = new Set()
    for (const [slug, required] of Object.entries(coverage)) {
        if (width === 320) await page.locator('#page-select').selectOption(slug)
        else await page.locator('[data-route="' + slug + '"]').click()
        await ready(slug)
        assert.equal(await page.locator('[aria-current="page"][data-route]').getAttribute('data-route'), slug)
        const names = await page.evaluate(
            ({ slug, locale }) => {
                const list = (root) =>
                    [
                        ...new Set(
                            [...root.querySelectorAll('[data-native]')].flatMap((el) =>
                                el.dataset.native.split(/\s+/),
                            ),
                        ),
                    ].sort()
                return [
                    list(document.getElementById('native-page')),
                    list(document.getElementById('view-' + (locale === 'en' ? 'ar' : 'en') + '-' + slug).content),
                ]
            },
            { slug, locale },
        )
        for (const name of names[0]) inventory.add(name)
        assert.deepEqual(names[0], names[1], slug + ' translation coverage')
        for (const name of required.split(' ')) assert(names[0].includes(name), slug + ' is missing ' + name)
        for (const mode of ['light', 'dark']) {
            const state = [slug, locale, mode, width].join(' ')
            await page.locator('#theme').selectOption(mode)
            const result = await page.evaluate(async () => {
                await document.fonts.ready
                const html = document.documentElement
                return [
                    html.lang,
                    html.dir,
                    html.classList.contains('dark'),
                    html.scrollWidth <= innerWidth,
                    document.querySelectorAll('script').length,
                ]
            })
            assert.deepEqual(result, [locale, ar ? 'rtl' : 'ltr', mode === 'dark', true, 1], state)
            await audit(page, state)
        }
        try {
            await checkControls(page, slug, ar, width)
        } catch (error) {
            throw new Error([slug, locale, width, error.message].join(' '), { cause: error })
        }
    }
    checkInventory(inventory)
    await page.keyboard.press('Control+k')
    await page.locator('#finder-query').fill('Tabs.vertical')
    await audit(page, 'component finder ' + locale + ' ' + width)
    await page.keyboard.press('Enter')
    await ready('layouts')
    assert.equal(new URL(page.url()).hash, prefix + 'layouts/Tabs.vertical')
    await page.locator('[data-native~="Tabs.vertical"]:focus').waitFor()
    await page.locator('#language').press('Enter')
    await page.waitForFunction((next) => document.documentElement.lang === next, ar ? 'en' : 'ar')
    assert.equal(new URL(page.url()).hash, (ar ? '#' : '#ar/') + 'layouts/Tabs.vertical')
    assert.equal(await page.locator('#theme').inputValue(), 'dark')
    await page.keyboard.press('Control+k')
    await page.locator('#finder-query').fill('RadarChartWidget')
    await page.keyboard.press('Enter')
    await ready('widgets')
    assert.equal(await page.locator('#chart-type').inputValue(), 'RadarChartWidget')
    await page.locator('#language').press('Enter')
    await page.waitForFunction((next) => document.documentElement.lang === next, locale)
    assert.equal(await page.locator('#chart-type').inputValue(), 'RadarChartWidget')
    assert.deepEqual(errors, [])
    assert.deepEqual(requests, remote ? [base] : [])
    await context.close()
}

try {
    for (const locale of ['en', 'ar']) for (const width of [1360, 320]) await verify(locale, width)
    assert.deepEqual(issues, [])
    console.log(
        'Native panel demo passed in ' +
            engine +
            ' for ' +
            routes.length +
            ' sections, 2 languages, 2 modes and 2 widths',
    )
} finally {
    await browser.close()
}
