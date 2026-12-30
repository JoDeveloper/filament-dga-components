import assert from 'node:assert/strict'

export async function checkFullData(page, base) {
    assert((await page.goto(base + '/full/records?lang=en')).ok())
    await page.waitForFunction(() => !!window.Livewire)
    await page.locator('.fi-ta-row').first().waitFor()
    await page.locator('.fi-wi-chart-frame').waitFor()

    assert.equal(await page.locator('body.dga-theme.dga-full').count(), 1)
    assert.equal(await page.locator('.fi-ta-row').count(), 3)
    assert.equal(await page.locator('.fi-wi-stats-overview-stat').count(), 3)
    assert.equal(await page.locator('.fi-wi-chart').count(), 1)

    const tableStyle = await page.locator('.fi-ta-ctn').evaluate((element) => {
        const style = getComputedStyle(element)
        return {
            borderStyle: style.borderTopStyle,
            borderColor: style.borderTopColor,
            background: style.backgroundColor,
        }
    })
    assert.notEqual(tableStyle.borderStyle, 'none', 'Filament table keeps a visible themed frame')
    assert.equal(tableStyle.borderColor, await getComputedStyleColor(page, '--ddga-color-border'))
    assert.equal(tableStyle.background, await getComputedStyleColor(page, '--ddga-color-card'))

    // Filament draws field edges with an inset shadow. A border color on
    // its own is invisible on wrappers with a zero-width border.
    const border = await getComputedStyleColor(page, '--dga-panel-field-border')
    const card = await getComputedStyleColor(page, '--ddga-color-card')
    for (const field of ['.fi-ta-text-input', '.fi-ta-select']) {
        const wrapper = page.locator(field + ' .fi-input-wrp').first()
        const style = await wrapper.evaluate((el) => {
            const css = getComputedStyle(el)
            return { background: css.backgroundColor, ring: css.boxShadow }
        })
        assert.equal(style.background, card)
        assert(style.ring.includes(border) && style.ring.includes('inset'), field + ' uses DGA field ring')
    }
    const selectTrigger = page.locator('.fi-ta-select .fi-select-input-btn').first()
    await selectTrigger.click()
    await page.getByRole('option', { name: 'In person', exact: true }).waitFor()
    await page.keyboard.press('Escape')

    await page.getByRole('button', { name: 'Details', exact: true }).first().click()
    const infolist = page.locator('.fi-modal-window:visible .fi-in-entry')
    await infolist.first().waitFor()
    assert.equal(await infolist.count(), 4, 'row details use native Filament infolist entries')
    assert.match(
        await page.locator('.fi-modal-window:visible').innerText(),
        /Request[\s\S]*2048[\s\S]*Status[\s\S]*In review/,
    )
    await page.keyboard.press('Escape')
    await page.locator('.fi-modal-window').waitFor({ state: 'hidden' })

    await page.getByRole('button', { name: /^Filter/ }).click()
    const filterPanel = page.locator('.fi-ta-filters-dropdown:visible, .fi-ta-filters-modal:visible').first()
    await filterPanel.waitFor()
    await filterPanel.locator('.fi-select-input-btn').click()
    await page.getByRole('option', { name: 'Online', exact: true }).click()
    const apply = filterPanel.getByRole('button', { name: /Apply|Apply filters/ })
    if (await apply.count()) await apply.click()
    await page.locator('.fi-ta-row').nth(2).waitFor({ state: 'detached' })
    assert.equal(await page.locator('.fi-ta-row').count(), 2, 'select filter narrows the table')

    await page.setViewportSize({ width: 320, height: 800 })
    await page.goto(base + '/full/records?lang=ar')
    await page.locator('.fi-ta-row').first().waitFor()
    assert.equal(await page.locator('html').getAttribute('dir'), 'rtl')
    assert.equal(
        await page.evaluate(() => document.documentElement.scrollWidth),
        320,
        'compact data page has no horizontal overflow',
    )
    for (const selector of [
        '.fi-ta-ctn',
        '.fi-ta-text-input input:visible',
        '.fi-ta-select .fi-select-input-btn',
    ]) {
        const node = page.locator(selector).first()
        await node.waitFor()
        const bounds = await node.boundingBox()
        assert(
            bounds && bounds.x >= -1 && bounds.x + bounds.width <= 321,
            selector + ' stays inside the compact viewport',
        )
    }
}

async function getComputedStyleColor(page, variable) {
    return page.evaluate((name) => {
        const probe = document.createElement('span')
        probe.style.color = 'var(' + name + ')'
        document.body.append(probe)
        const color = getComputedStyle(probe).color
        probe.remove()
        return color
    }, variable)
}
