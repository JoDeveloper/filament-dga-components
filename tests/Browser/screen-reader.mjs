import assert from 'node:assert/strict'
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import { AxeBuilder } from '@axe-core/playwright'
import { engine, launchBrowser } from './engine.mjs'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const catalog = JSON.parse(readFileSync('resources/catalog.json'))
const browser = await launchBrowser()
const results = []
const errors = []
const focus = (el) => el === document.activeElement
const activeSample = () => document.activeElement.closest('[data-case]')?.dataset.case
const file = (name) => ({
    name,
    mimeType: 'text/plain',
    buffer: Buffer.from('test'),
})

async function verifyUpload(page, ar) {
    const section = page.locator('[data-case="file-upload"]')
    const browse = section.getByRole('button', {
        name: ar ? 'تصفح الملفات المرفقات' : 'Browse files Attachments',
        exact: true,
    })
    const input = section.locator('input[type="file"]')
    assert.equal(await section.getByRole('button').count(), 1)
    assert.equal(await input.isVisible(), false)
    const chooser = page.waitForEvent('filechooser')
    await browse.press('Enter')
    await (await chooser).setFiles([file('one.txt'), file('two.txt')])
    const message = section.getByRole('status')
    await message
        .filter({
            hasText: ar ? 'تم اختيار one.txt, two.txt' : 'Selected one.txt, two.txt',
        })
        .waitFor()
    await section.getByRole('button', { name: /one\.txt/ }).press('Space')
    await section
        .getByRole('button', { name: /two\.txt/ })
        .and(page.locator(':focus'))
        .waitFor()
    assert.deepEqual(await input.evaluate((el) => [...el.files].map((f) => f.name)), ['two.txt'])
    await page.keyboard.press('Enter')
    await browse.and(page.locator(':focus')).waitFor()
    await message.filter({ hasText: ar ? 'تمت إزالة two.txt' : 'Removed two.txt' }).waitFor()
    await input.evaluate((el) => {
        el.accept = '.pdf'
    })
    await input.setInputFiles(file('invalid.txt'))
    await section.getByRole('alert').filter({ hasText: 'invalid.txt' }).waitFor()
    assert.equal(await browse.getAttribute('aria-invalid'), 'true')
    assert(
        (await browse.getAttribute('aria-describedby'))
            .split(' ')
            .includes(await section.getByRole('alert').getAttribute('id')),
    )
    await input.evaluate((el) => {
        el.accept = ''
    })
    await input.setInputFiles(file('valid.txt'))
    await message.filter({ hasText: 'valid.txt' }).waitFor()
    await section.getByRole('alert').waitFor({ state: 'detached' })
    assert.equal(await browse.getAttribute('aria-invalid'), null)
    assert.equal(await section.getByRole('alert').count(), 0)
}

async function verifyState(page, ar) {
    for (const slot of ['chip', 'toggle']) {
        const control = page.locator('[data-case="' + slot + '"] button')
        assert.equal(await control.getAttribute('aria-pressed'), 'false')
        await control.press('Space')
        assert.equal(await control.getAttribute('aria-pressed'), 'true')
    }
    const choices = page.locator('[data-case="content-switcher"] button')
    await choices.first().press(ar ? 'ArrowLeft' : 'ArrowRight')
    assert(await choices.last().evaluate(focus))
    assert.equal(await choices.last().getAttribute('aria-pressed'), 'true')
    for (const kind of ['date-picker', 'date-range-picker']) {
        const section = page.locator('[data-case="' + kind + '"]')
        const dates = section.locator('input[type="date"]')
        const descriptions = () =>
            dates.evaluateAll((inputs) =>
                inputs.map(
                    (el) =>
                        document.getElementById(el.getAttribute('aria-describedby').split(' ').at(-1))
                            .textContent,
                ),
            )
        const original = await dates.evaluateAll((inputs) => inputs.map((el) => el.value))
        const before = await descriptions()
        assert.equal(before.length, kind === 'date-picker' ? 1 : 2)
        assert(before.every((text) => text.includes(ar ? 'ميلادي' : 'Gregorian') && text.includes('2026')))
        if (before.length === 2) assert.notEqual(before[0], before[1])
        const trigger = section.locator('[aria-haspopup="dialog"]')
        assert(
            (await trigger.getAttribute('aria-label')).includes(await section.locator('label').innerText()),
        )
        await trigger.press('Enter')
        await section.locator('[data-slot="calendar-toggle"] button').last().click()
        const after = await descriptions()
        assert(after.every((text) => text.includes(ar ? 'هجري' : 'Hijri') && text.includes('1448')))
        assert.deepEqual(await dates.evaluateAll((inputs) => inputs.map((el) => el.value)), original)
        await page.keyboard.press('Escape')
        await trigger.and(page.locator(':focus')).waitFor()
    }
}

async function walk(page, lang, mode) {
    const start = page.locator('#walk-start')
    await page.clock.install({ time: new Date('2026-12-01T12:00:00Z') })
    await page.clock.pauseAt(new Date('2026-12-01T12:01:00Z'))
    await start.press('Enter')
    assert.equal(await page.evaluate(activeSample), 'accordion')
    await page.keyboard.press('Escape')
    await page.clock.fastForward(6000)
    assert.equal(await page.evaluate(activeSample), 'accordion')
    assert.equal(await start.getAttribute('aria-disabled'), null)
    await start.press('Space')
    for (const slug of Object.keys(catalog)) {
        const sample = page.locator('[data-case="' + slug + '"]')
        if (slug === 'skeleton') {
            assert.equal((await sample.ariaSnapshot()).trim(), '')
            assert.equal(await sample.locator('[tabindex]').count(), 0)
        } else {
            assert.equal(await page.evaluate(activeSample), slug, 'Unexpected focus for ' + slug)
            assert.equal(
                await sample
                    .locator(':focus')
                    .evaluate((el) => !!el.closest('[inert],[hidden],[aria-hidden="true"]')),
                false,
            )
            await page.clock.fastForward(5000)
        }
        results.push({
            lang,
            mode,
            slug,
            action: slug === 'skeleton' ? 'decorative' : 'focus',
        })
    }
    assert.equal(await start.getAttribute('aria-disabled'), null)
    assert.equal(await page.locator('[data-case="aspect-ratio"] [tabindex]').count(), 0)
}

try {
    for (const lang of ['en', 'ar'])
        for (const mode of ['light', 'dark']) {
            const ar = lang === 'ar'
            const context = await browser.newContext({
                locale: lang,
                colorScheme: mode,
                reducedMotion: 'reduce',
            })
            const page = await context.newPage()
            page.setDefaultTimeout(5500)
            page.setDefaultNavigationTimeout(30000)
            page.on('pageerror', (e) => errors.push(e.message))
            const response = await page.goto(base + '/screen-reader?lang=' + lang + '&mode=' + mode)
            assert(response.ok())
            await page.locator('[data-case="code-snippet"] code').waitFor()
            assert.equal(await page.locator('html').getAttribute('lang'), lang)
            assert.equal(await page.locator('html').getAttribute('dir'), ar ? 'rtl' : 'ltr')
            assert.equal(await page.locator('html').getAttribute('data-theme'), mode)
            assert.deepEqual(
                await page.locator('.reader-index').allTextContents(),
                Object.values(catalog).map((row, i) => i + 1 + ' · ' + row[ar ? 'ar' : 'name']),
            )
            assert.deepEqual(
                await page.locator('[data-case]').evaluateAll((els) => els.map((el) => el.dataset.case)),
                Object.keys(catalog),
            )
            const audit = await new AxeBuilder({ page })
                .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
                .analyze()
            errors.push(
                ...audit.violations.map((v) => [
                    lang,
                    mode,
                    v.id,
                    v.nodes.map((n) => [n.target, n.failureSummary]),
                ]),
            )
            await verifyState(page, ar)
            await verifyUpload(page, ar)
            await walk(page, lang, mode)
            await context.close()
        }
} finally {
    await browser.close()
    mkdirSync('test-results', { recursive: true })
    writeFileSync(
        'test-results/screen-reader-' + engine + '.json',
        JSON.stringify({ results, errors }, null, 2),
    )
}
assert.equal(results.length, Object.keys(catalog).length * 4)
assert.deepEqual(errors, [])
console.log(
    engine,
    results.length,
    'focus or decorative checks plus dates, uploads, pressed states and full-page axe scans passed',
)
