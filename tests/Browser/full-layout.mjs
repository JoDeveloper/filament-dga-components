import assert from 'node:assert/strict'

/**
 * Check the native Filament schemas, actions, notifications and panel shell
 * that the optional full() theme is expected to restyle.
 *
 * @param {import('playwright').Page} page A fresh Playwright page.
 * @param {string} base Server origin without a trailing slash.
 */
export async function checkFullLayout(page, base) {
    for (const lang of ['en', 'ar']) {
        const ar = lang === 'ar'
        await page.setViewportSize({ width: 1360, height: 960 })
        const response = await page.goto(base + '/full/layouts?lang=' + lang)
        assert(response?.ok(), lang + ': full layouts page did not load')
        await page
            .getByRole('heading', { name: ar ? 'تخطيطات Filament الأصلية' : 'Native Filament layouts' })
            .waitFor()

        assert.equal(await page.locator('html').getAttribute('dir'), ar ? 'rtl' : 'ltr')
        assert.equal(
            await page.locator('body.fi-body > template[data-dga-panel]').count(),
            1,
            lang + ': full panel theme marker',
        )
        const tokens = await page.evaluate(() => {
            const probe = document.createElement('span')
            probe.style.cssText =
                'position:fixed;visibility:hidden;background:var(--ddga-color-card);border:1px solid var(--ddga-color-border);border-radius:var(--ddga-radius-md)'
            document.body.append(probe)
            const style = getComputedStyle(probe)
            const result = {
                card: style.backgroundColor,
                border: style.borderTopColor,
                radius: style.borderTopLeftRadius,
            }
            probe.remove()
            return result
        })

        const surface = await page
            .locator('.fi-section')
            .first()
            .evaluate((element) => {
                const style = getComputedStyle(element)
                return {
                    background: style.backgroundColor,
                    border: style.borderTopColor,
                    radius: style.borderTopLeftRadius,
                }
            })
        assert.deepEqual(
            surface,
            { background: tokens.card, border: tokens.border, radius: tokens.radius },
            lang + ': section uses DGA surface tokens',
        )

        const wizardStep = page.locator('.fi-sc-wizard-header-step-btn').first()
        await wizardStep.waitFor()
        await page.locator('.fi-sc-wizard .fi-select-input-btn').first().waitFor()
        assert.equal(
            await wizardStep.evaluate((element) => getComputedStyle(element).minBlockSize),
            '44px',
            lang + ': wizard steps retain the DGA touch target',
        )

        const activeTab = page.locator('.fi-tabs.fi-vertical [role="tab"]').first()
        await activeTab.waitFor()
        assert.equal(
            await activeTab.evaluate((element) => getComputedStyle(element).borderInlineStartWidth),
            '2px',
            lang + ': active vertical tab has the DGA indicator',
        )

        const approve = page.getByRole('button', { name: ar ? 'اعتماد' : 'Approve', exact: true })
        await approve.click()
        const notification = page
            .locator('.fi-no-notification.fi-color')
            .filter({ hasText: ar ? 'تم اعتماد المعاينة' : 'Preview approved' })
        await notification.waitFor()
        const noticeStyle = await notification.evaluate((element) => {
            const style = getComputedStyle(element)
            return {
                background: style.backgroundColor,
                borderWidth: style.borderTopWidth,
                radius: style.borderTopLeftRadius,
            }
        })
        assert.notEqual(noticeStyle.background, 'rgba(0, 0, 0, 0)', lang + ': notification has a DGA surface')
        assert.equal(noticeStyle.borderWidth, '1px', lang + ': notification has a DGA border')
        assert.equal(noticeStyle.radius, tokens.radius, lang + ': notification uses DGA corner radius')

        const topbar = page.locator('.fi-topbar')
        const sidebar = page.locator('.fi-sidebar')
        await topbar.waitFor()
        await sidebar.waitFor()
        assert.equal(
            await topbar.evaluate((element) => getComputedStyle(element).backgroundColor),
            tokens.card,
            lang + ': topbar uses DGA raised surface',
        )
        assert.equal(
            await sidebar.evaluate((element) => getComputedStyle(element).borderInlineEndColor),
            tokens.border,
            lang + ': sidebar uses DGA divider',
        )

        await page.getByRole('button', { name: ar ? 'المزيد' : 'More', exact: true }).click()
        const menu = page.locator('.fi-dropdown-panel:visible')
        await menu.waitFor()
        const menuStyle = await menu.evaluate((element) => {
            const style = getComputedStyle(element)
            return {
                background: style.backgroundColor,
                border: style.borderTopColor,
                radius: style.borderTopLeftRadius,
            }
        })
        assert.deepEqual(
            menuStyle,
            { background: tokens.card, border: tokens.border, radius: tokens.radius },
            lang + ': action menu uses DGA surface tokens',
        )
        await page.keyboard.press('Escape')
        await menu.waitFor({ state: 'hidden' })

        if (lang === 'en') {
            await page.setViewportSize({ width: 320, height: 800 })
            const overflow = await page.evaluate(async () => {
                // Let Filament's resize handlers run before measuring the compact layout.
                await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)))
                return document.documentElement.scrollWidth - innerWidth
            })
            assert(overflow <= 1, 'full layouts page overflows by ' + overflow + 'px at 320px')
        }
    }
}
