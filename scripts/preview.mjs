import { chromium } from 'playwright'
import assert from 'node:assert/strict'

// Render the real Blade fixtures and local fonts used by the workbench.
const origin = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await chromium.launch()
try {
    const page = await browser.newPage({ viewport: { width: 960, height: 700 }, deviceScaleFactor: 1.5 })
    const frames = []
    for (const [lang, mode] of [
        ['en', 'dark'],
        ['ar', 'light'],
    ]) {
        await page.locator('body').evaluate(
            (body, { origin, lang, mode }) => {
                const document = body.ownerDocument
                document.body.style.cssText = 'margin:0;display:flex'
                const frame = document.createElement('iframe')
                frame.name = lang
                frame.style.cssText = 'width:50%;height:700px;border:0'
                frame.src = origin + '/screen-reader?lang=' + lang + '&mode=' + mode
                document.body.append(frame)
            },
            { origin, lang, mode },
        )
        const frame = page.frameLocator('iframe[name="' + lang + '"]')
        await frame.locator('[data-case="button"]').waitFor({ state: 'attached' })
        const height = await frame.locator('main').evaluate(async (main) => {
            const doc = main.ownerDocument
            const fixture = (name) => doc.querySelector('[data-case="' + name + '"]')
            const top = doc.createElement('div')
            const bottom = doc.createElement('div')
            top.style.cssText = bottom.style.cssText =
                'display:flex;justify-content:space-between;align-items:center'
            const heading = doc.createElement('h2')
            heading.textContent = doc.documentElement.lang === 'ar' ? 'طلب ترخيص' : 'License application'
            heading.style.cssText = 'font-size:24px;font-weight:600;margin:0'
            top.append(heading, fixture('tag'))
            bottom.append(fixture('switch'), fixture('button'))
            main.replaceChildren(top, fixture('text-input'), fixture('select'), bottom)
            main.style.cssText = 'display:grid;gap:18px;padding:32px'
            for (const section of main.querySelectorAll('[data-case]')) section.style.padding = '0'
            doc.body.replaceChildren(main)
            await doc.fonts.ready
            return main.offsetHeight
        })
        frames.push(height)
    }
    assert.ok(Math.max(...frames) <= 700)
    await page.screenshot({
        path: 'docs/preview.png',
        clip: { x: 0, y: 0, width: 960, height: Math.max(...frames) },
        animations: 'disabled',
    })
} finally {
    await browser.close()
}
