import { launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'
import assert from 'node:assert/strict'
import { mkdirSync, writeFileSync } from 'node:fs'
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await launchBrowser()
const ctx = await browser.newContext({
    viewport: { width: 1280, height: 940 },
    locale: 'ar',
    reducedMotion: 'reduce',
})
const page = await ctx.newPage()
const failures = [],
    results = []
let current = ''
page.on('pageerror', (e) => failures.push([current, e.message]))
page.on('response', (r) => {
    if (r.status() >= 400) failures.push([current, r.url(), r.status()])
})
page.setDefaultTimeout(4500)
mkdirSync('test-results/services', { recursive: true })
const go = async (url) => {
    const res = await page.goto(base + '/dga/' + url)
    assert.equal(res.status(), 200)
    await page.evaluate(() => document.fonts.ready)
}
const test = async (name, fn) => {
    current = name
    try {
        await fn()
        results.push(name)
    } catch (e) {
        failures.push([name, e.message.slice(0, 400)])
    }
}
const gallery = async (item) => go('gallery?lang=ar&item=' + item)
const service = async (screen) => go('services?screen=' + screen)
const blade = page.locator('[data-preview=blade]')
const php = page.locator('[data-preview=php]')
const press = (key) => page.keyboard.press(key)
const text = (s) => page.getByText(s, { exact: true }).first()
const click = (s) => page.getByRole('button', { name: s, exact: true }).first().click()
try {
    for (const screen of 'dashboard login profile applications create detail wizard approval users settings notifications uploads search empty errors'.split(
        ' ',
    )) {
        await test(screen, async () => {
            await service(screen)
            for (const width of [375, 1280]) {
                await page.setViewportSize({ width, height: 940 })
                await page
                    .locator('.service-content')
                    .screenshot({ path: 'test-results/services/' + screen + '-' + width + '.png' })
                assert.ok(
                    await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1),
                    'Reflow ' + width,
                )
            }
            const { violations } = await new AxeBuilder({ page })
                .include('.service-content')
                .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
                .analyze()
            for (const item of violations)
                failures.push([screen, item.id, item.nodes.map((n) => [n.target, n.failureSummary])])
        })
    }
    await test('reactive validation + wizard', async () => {
        await service('wizard')
        await click('التالي')
        await text('أدخل اسم المستفيد').waitFor()
        await page.locator('.service-content input[type=text]').fill('سارة محمد')
        await page.locator('.service-content [role=combobox]').click()
        await page.locator('[role=option]').first().click()
        await click('التالي')
        await text('سارة محمد').waitFor()
        await click('السابق')
        await page.locator('.service-content input[type=text]').waitFor()
        assert.equal(await page.locator('.service-content input[type=text]').inputValue(), 'سارة محمد')
        await click('التالي')
        await text('سارة محمد').waitFor()
        await click('التالي')
        await click('إرسال الطلب')
        await text('تم إرسال الطلب التجريبي رقم ٢٠٤٨').waitFor()
    })
    await test('table sort selection pagination', async () => {
        await gallery('table')
        await blade.getByRole('button').first().click()
        assert.ok((await blade.locator('tbody tr').first().textContent()).includes('1024'))
        await blade.locator('tbody tr').first().click()
        assert.equal(await blade.locator('[data-state=selected]').count(), 1)
        await service('applications')
        await page.locator('[data-page="2"]:not(.ddga-pagination__nav)').click()
        await text('2045').waitFor()
    })
    await test('Livewire search + SPA', async () => {
        await service('search')
        await page.locator('.service-content input[type=search]').fill('2048')
        await page.waitForFunction(() => document.querySelectorAll('tbody tr').length === 1)
        await page.locator('aside a[href*="screen=profile"]').click()
        await page.waitForURL('**/services?screen=profile')
        await page.locator('.service-content [role=combobox]').click()
        await page.locator('[role=option]').first().waitFor()
        await press('Escape')
    })
    await test('upload Livewire', async () => {
        await service('uploads')
        const uploaded = page.waitForResponse(
            (r) => r.url().includes('upload-file') && r.request().method() === 'POST',
        )
        await page
            .locator('input[type=file]')
            .setInputFiles({
                name: 'permit.pdf',
                mimeType: 'application/pdf',
                buffer: Buffer.from('%PDF-1.4\n% sample\n%%EOF'),
            })
        assert.equal((await uploaded).status(), 200)
        await page.locator('ul[data-slot=file-upload-list][aria-busy=false]').waitFor()
        await click('التحقق من المرفقات')
        await text('تم التحقق من المرفقات المؤقتة').waitFor()
    })
    await test('menu keyboard', async () => {
        await gallery('dropdown-menu')
        const trigger = blade.locator('[aria-haspopup=menu]').first()
        await trigger.press('ArrowDown')
        await blade.locator('[role=menuitem]:focus').waitFor()
        await press('End')
        await press('ArrowLeft')
        await blade.locator('[data-depth="1"]:popover-open').waitFor()
        await press('Escape')
        await press('Escape')
        assert.ok(await trigger.evaluate((e) => document.activeElement === e))
    })
    await test('command keyboard', async () => {
        await gallery('command')
        const input = blade.getByRole('combobox')
        await input.fill('المرفقات')
        assert.equal(await blade.locator('[role=option]:visible').count(), 1)
        await input.press('Enter')
    })
    await test('filtration', async () => {
        await gallery('filtration')
        await blade.locator('[popovertarget]').click()
        await blade.locator('input[type=checkbox]').first().check()
        await blade.getByRole('button', { name: 'تطبيق' }).click()
        assert.equal(await blade.locator(':popover-open').count(), 0)
    })
    await test('carousel', async () => {
        await gallery('carousel')
        await blade.locator('[data-slot=carousel-next]').click()
        await blade
            .locator('[data-slot=carousel-slide]')
            .nth(1)
            .evaluate((el) => {
                if (el.inert) throw Error('Second slide inert')
            })
    })
    await test('native field', async () => {
        await gallery('text-input')
        await php.locator('button').last().click()
        await php.locator('[aria-invalid=true]').first().waitFor()
        await php.locator('input').first().fill('سارة')
        await php.locator('button').last().click()
        await php.getByRole('status').waitFor()
    })
    await test('modal save', async () => {
        await service('approval')
        await click('مراجعة القرار')
        await click('تأكيد الاعتماد')
        await text('تم اعتماد الطلب التجريبي رقم ٢٠٤٨').waitFor()
    })
    await test('gallery navigation', async () => {
        await gallery('button')
        await page.screenshot({ path: 'test-results/gallery.png', fullPage: false })
        await page.locator('aside a[href*="item=accordion&"]').click()
        await blade.locator('[data-slot=accordion-trigger]').first().press('Enter')
        await blade.locator('[data-slot=accordion-content]').first().waitFor()
    })
} finally {
    writeFileSync('test-results/interaction.json', JSON.stringify({ results, failures }, null, 2))
    console.log(results.length, 'completed', JSON.stringify(failures).slice(0, 3500))
    await browser.close()
}
if (failures.length) process.exitCode = 1
