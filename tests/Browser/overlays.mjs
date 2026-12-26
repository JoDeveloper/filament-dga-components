import assert from 'node:assert/strict'
import { launchBrowser } from './engine.mjs'
import { AxeBuilder } from '@axe-core/playwright'

const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const browser = await launchBrowser()
const failures = []
let tests = 0

try {
    const context = await browser.newContext({
        reducedMotion: 'reduce',
        viewport: { width: 1280, height: 900 },
    })
    const page = await context.newPage()
    page.setDefaultTimeout(2500)
    page.setDefaultNavigationTimeout(30000)
    let current
    page.on('pageerror', (error) => failures.push([current, error.message]))
    page.on('console', (message) => {
        if (message.type() === 'error') failures.push([current, message.text().slice(0, 180)])
    })
    const key = (key) => page.keyboard.press(key)
    const trigger = (label, parent = page) => parent.getByRole('button', { name: label, exact: true })
    const outside = page.locator('#outside')
    const active = (element) => element.evaluate((el) => el === document.activeElement)
    const visible = (panel) => panel.waitFor({ state: 'visible' })
    const closed = (panel) => panel.waitFor({ state: 'hidden' })
    const onTop = page.locator('[data-dga-modal]:is(:modal,[open],:popover-open)')
    const locked = () => page.evaluate(() => getComputedStyle(document.documentElement).overflow === 'hidden')
    const outsideClick = async () => {
        const rect = await outside.boundingBox()
        await page.mouse.click(rect.x + rect.width / 2, rect.y + rect.height / 2)
    }
    const axe = async () => {
        const result = await new AxeBuilder({ page })
            .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
            .analyze()
        assert.deepEqual(
            result.violations.map((v) => [v.id, v.nodes.map((n) => n.target)]),
            [],
        )
    }
    const inspect = async (label, run) => {
        current = label
        try {
            const response = await page.goto(base + '/overlays')
            assert.equal(response.status(), 200)
            await page.waitForFunction(() => !!window.Alpine && !!window.Livewire)
            await page.evaluate(() => document.fonts.ready)
            await run()
            assert.equal(await locked(), false, 'document scroll remains locked')
            assert.equal(
                await outside.evaluate((el) => !!el.closest('[inert]')),
                false,
                'outside controls remain inert',
            )
            assert.equal(await page.locator('#preexisting').evaluate((el) => el.inert), true)
            assert.equal(await onTop.count(), 0, 'overlay remains open')
            tests++
        } catch (error) {
            failures.push([
                label,
                error.message.slice(0, 500),
                error.stack.split('\n').find((line) => line.includes('overlays.mjs')),
            ])
        }
    }
    for (const modal of [true, false]) {
        const section = page.locator(modal ? '#blocking' : '#floating')
        for (const name of ['Modal', 'Drawer', 'Slideout', 'Menu', 'Popover']) {
            await inspect(name + ' modal=' + modal, async () => {
                const button = trigger(name, section)
                await button.press('Enter')
                const panel = section.locator('[data-dga-modal]:is([open],:popover-open)')
                await visible(panel)
                await panel.locator(':focus').waitFor()
                assert.equal(await locked(), modal)
                assert.equal(await panel.getAttribute('data-dga-modal'), String(modal))
                if (name === 'Menu') {
                    const item = panel.getByRole('menuitem', { name: 'Edit' })
                    assert.equal(await active(item), true)
                    await key('Tab')
                    assert.equal(await active(item), true)
                    await key('ArrowDown')
                    await key(modal ? 'ArrowRight' : 'ArrowLeft')
                    const submenu = section.locator('[data-depth="1"]:popover-open')
                    await visible(submenu)
                    await submenu.locator(':focus').waitFor()
                    await key('Escape')
                    await closed(submenu)
                    assert.equal(await active(panel.getByRole('menuitem', { name: 'Other' })), true)
                } else {
                    const stops = panel.locator('button:enabled, a[href]')
                    await stops.first().focus()
                    await key('Shift+Tab')
                    assert.equal(await active(stops.last()), true, 'Shift+Tab should wrap')
                    await key('Tab')
                    assert.equal(await active(stops.first()), true, 'Tab should wrap')
                }
                await axe()
                await key('Escape')
                await closed(panel)
                assert.equal(await active(button), true, 'focus should return on Escape')
                await button.click()
                await visible(panel)
                await panel.locator(':focus').waitFor()
                await outside.focus()
                assert.equal(await active(outside), !modal, 'outside focus changed')
                if (modal) {
                    assert.equal(await panel.count(), 1)
                    await key('Escape')
                }
                await closed(panel)
                await button.click()
                await visible(panel)
                await panel.locator(':focus').waitFor()
                await outsideClick()
                await closed(panel)
                assert.equal(await outside.locator('span').textContent(), modal ? '0' : '1')
                if (!modal) {
                    await page.locator('#outside:focus').waitFor()
                    assert.equal(await active(outside), true, 'outside action lost focus')
                }
            })
        }
    }
    await inspect('tooltip hover and keyboard focus', async () => {
        const opener = trigger('Eligibility')
        const tip = page.locator('#tips [role=tooltip]').first()
        await opener.focus()
        await visible(tip)
        assert.equal(await opener.getAttribute('aria-describedby'), await tip.getAttribute('id'))
        await opener.hover()
        await page.mouse.move(1, 1)
        // Wait past the pointer grace period while focus stays on the button.
        await page.waitForTimeout(180)
        assert(await tip.isVisible(), 'Keyboard focus must keep the tooltip visible')
        await key('Tab')
        await closed(tip)
        assert(await active(page.getByRole('textbox', { name: 'Account number' })))
        await opener.focus()
        await visible(tip)
        await key('Escape')
        await closed(tip)
        assert(await active(opener))
        await outside.focus()
        await opener.hover()
        await visible(tip)
        await tip.hover()
        await page.waitForTimeout(180)
        assert(await tip.isVisible(), 'Tooltip content must remain hoverable')
        await opener.focus()
        await page.getByRole('textbox', { name: 'Account number' }).focus()
        await page.waitForTimeout(180)
        assert(await tip.isVisible(), 'Pointer hover must keep the tooltip visible when focus moves')
        await page.mouse.move(1, 1)
        await closed(tip)
    })
    await inspect('Escape closes a focused help tooltip before its dialog', async () => {
        const opener = trigger('Registration help')
        const guidance = trigger('Guidance')
        const tip = page.locator('#tips dialog [role=tooltip]')
        await opener.click()
        await visible(guidance)
        await guidance.focus()
        await visible(tip)
        await key('Escape')
        await closed(tip)
        assert(await active(guidance))
        await key('Escape')
        await closed(guidance)
        assert(await active(opener))
    })
    await inspect('selection closes all menu levels', async () => {
        const root = page.locator('#blocking')
        const button = trigger('Menu', root)
        await button.press('ArrowUp')
        await root.locator('[role=menuitem]:focus').waitFor()
        await key('ArrowRight')
        await root.locator('[data-depth="1"] [role=menuitem]:focus').waitFor()
        await key('Enter')
        await closed(root.locator(':popover-open'))
        assert.equal(await active(button), true)
    })
    await inspect('nested controls and close scopes', async () => {
        const nested = page.locator('#nested')
        const parent = nested.locator('dialog[data-slot=modal-overlay]').first()
        await trigger('Nested').click()
        await visible(parent)
        for (const label of ['Help', 'Actions']) {
            const button = trigger(label, parent)
            await button.click()
            const child = parent.locator(':popover-open')
            await visible(child)
            await child.locator(':focus').waitFor()
            await key('Escape')
            await closed(child)
            assert.equal(await active(button), true)
            assert.equal(await parent.isVisible(), true)
        }
        await trigger('Help', parent).click()
        await visible(parent.locator(':popover-open'))
        await outsideClick()
        await closed(parent.locator(':popover-open'))
        assert.equal(await parent.isVisible(), true, 'child outside click dismissed the parent')
        await trigger('Actions', parent).click()
        await visible(parent.locator(':popover-open'))
        await outsideClick()
        await closed(parent.locator(':popover-open'))
        assert.equal(await parent.isVisible(), true)
        await parent.locator('[data-slot=select-trigger]').click()
        await visible(parent.locator('[data-slot=select-item]').first())
        await key('Escape')
        assert.equal(await parent.isVisible(), true)
        await trigger('More', parent).click()
        await trigger('Close details', parent).click()
        await closed(parent.locator('dialog'))
        assert.equal(await active(trigger('More', parent)), true)
        await key('Escape')
        await closed(parent)
    })
    await inspect('non-dismissible dialog', async () => {
        await trigger('Locked').click()
        await visible(onTop)
        await key('Escape')
        await outsideClick()
        assert.equal(await onTop.count(), 1)
        await onTop.locator('[data-slot=modal-close-x]').click()
        await closed(onTop)
    })
    await inspect('Livewire round trips', async () => {
        const snapshot = (text) =>
            page.waitForFunction((value) => document.querySelector('#snapshot').textContent === value, text)
        const probe = page.locator('#probe')
        await trigger('Server open').click()
        await snapshot('100-0')
        await trigger('Refresh 0').click()
        await snapshot('100-1')
        assert.equal(await probe.locator('dialog:modal').count(), 1)
        await trigger('Server close').click()
        await snapshot('000-1')
        await closed(onTop)
        for (const [label, state] of [
            ['review', '100-1'],
            ['help', '001-1'],
            ['actions', '010-1'],
        ]) {
            const button = trigger('Open ' + label)
            await button.click()
            await snapshot(state)
            await visible(onTop)
            await onTop.locator(':focus').waitFor()
            assert.equal(await button.getAttribute('aria-expanded'), 'true')
            if (label !== 'review') {
                assert.equal(
                    await onTop.evaluate((el) => !!el.style.top && !!el.style.left),
                    true,
                    'position lost on morph',
                )
            }
            await key('Escape')
            await snapshot('000-1')
            await closed(onTop)
            assert.equal(await active(button), true)
        }
    })
    for (const name of ['drawer', 'popover']) {
        await inspect('Unbound Livewire ' + name, async () => {
            const button = trigger('Unbound ' + name)
            await button.click()
            await trigger('Update 0').click()
            await trigger('Update 1').waitFor()
            await visible(onTop)
            await key('Escape')
            await closed(onTop)
            assert.equal(await active(button), true)
        })
    }
    await inspect('cleanup on unmount', async () => {
        await trigger('Popover', page.locator('#blocking')).click()
        await visible(onTop)
        await page.locator('#blocking').evaluate((el) => el.remove())
        await outside.click()
        assert.equal(await outside.locator('span').textContent(), '1')
    })
} finally {
    await browser.close()
}
console.log(tests, 'overlay checks passed')
assert.deepEqual(failures, [])
