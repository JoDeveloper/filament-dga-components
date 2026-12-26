import { launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'
import assert from 'node:assert/strict'
const browser = await launchBrowser()
const errors = []
try {
    const ctx = await browser.newContext()
    const page = await ctx.newPage()
    page.setDefaultTimeout(4000)
    page.on('pageerror', (e) => errors.push(e.message))
    const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
    page.on('requestfailed', (request) => {
        if (request.resourceType() === 'script') errors.push([request.url(), request.failure()?.errorText])
    })
    for (const path of ['/dga/gallery', '/screen-reader?batch=1', '/specimens']) {
        const response = await page.goto(base + path)
        assert.equal(response.status(), 200, path)
        const root = page.locator(path === '/dga/gallery' ? '.library' : 'html')
        assert.equal(await root.getAttribute('lang'), 'en', path)
        assert.equal(await root.getAttribute('dir'), 'ltr', path)
    }
    // Wait for Alpine to bind the trigger and the local fonts to settle before clicking.
    await page.evaluate(() => document.fonts.ready)
    const modal = page.locator('#modal [aria-haspopup="dialog"]')
    await page.locator('#modal [aria-expanded="false"]').waitFor()
    await modal.click()
    await page.locator('dialog[open]').waitFor()
    await page.keyboard.press('Escape')
    await page.locator('dialog').waitFor({ state: 'hidden' })
    assert.ok(await modal.evaluate((el) => document.activeElement === el))
    await page.locator('#accordion button').press('Enter')
    await page.locator('#accordion [data-slot=accordion-content]').waitFor()
    await page.locator('[data-slot=select-trigger]').click()
    await page.locator('[data-slot=select-item]').first().waitFor()
    await page.keyboard.press('Escape')
    const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze()
    console.log(violations.map((v) => [v.id, v.nodes.map((n) => n.target)]))
    assert.deepEqual(
        violations.map((v) => v.id),
        [],
    )
    assert.deepEqual(errors, [])
} finally {
    console.log(errors)
    await browser.close()
}
