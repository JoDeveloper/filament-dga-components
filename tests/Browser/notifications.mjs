import assert from 'node:assert/strict'
import { launchBrowser } from './engine.mjs'

const browser = await launchBrowser()
const base = process.env.DGA_URL || 'http://127.0.0.1:8731'
const errors = []
try {
    const page = await browser.newPage({ reducedMotion: 'reduce' })
    page.setDefaultTimeout(5000)
    page.setDefaultNavigationTimeout(30000)
    page.on('pageerror', (error) => {
        errors.push(error.message)
        console.error(error.message)
    })
    page.on('response', (response) => {
        if (response.status() >= 400) errors.push(response.status() + ': ' + response.url())
    })
    await page.addInitScript(() => {
        window.actions = []
        window.changes = []
        window.lifecycle = []
        window.addEventListener('dga-toast-action', (event) => window.actions.push(event.detail))
        window.addEventListener('dga-change', (event) => window.changes.push(event.detail.value))
        window.addEventListener('dga-tag-validation-error', (event) => {
            throw event.detail.error
        })
        document.addEventListener(
            'alpine:init',
            () => {
                const api = window.DgaToasts
                const inbox = api.createToastStore()
                api.register('inbox', inbox)
                api.createToast(inbox).warning('مراجعة الطلب', {
                    id: 'shared',
                })
            },
            { once: true },
        )
    })
    const response = await page.goto(base + '/notifications')
    assert.equal(response.status(), 200)
    const services = page.locator('[data-store="services"]')
    const inbox = page.locator('[data-store="inbox"]')
    const global = page.locator('[data-store="default"]')
    const selector = '[data-slot="notification-toast"]'
    const messages = services.locator(selector)
    await inbox.getByText('مراجعة الطلب').waitFor()

    const ids = await page.evaluate(() => {
        const api = window.DgaToasts
        const store = api.store('services')
        const toast = api.createToast(store)
        const states = []
        const stop = store.subscribe(() => states.push(store.getSnapshot().map((item) => item.title)))
        const first = toast.info('Sending', { id: 'shared' })
        const second = toast('Queued', { duration: Infinity })
        const update = toast.success('Sent', {
            id: 'shared',
            description: '<img src=x>',
        })
        stop()
        toast.error('Check input', { id: 'problem' })
        return {
            first,
            second,
            update,
            states,
            globalSize: api.toastStore.getSnapshot().length,
        }
    })
    assert.deepEqual(ids, {
        first: 'shared',
        second: 't1',
        update: 'shared',
        states: [['Sending'], ['Sending', 'Queued'], ['Sent', 'Queued']],
        globalSize: 0,
    })
    await messages.nth(2).waitFor()
    assert.deepEqual(await messages.locator('[data-slot="notification-toast-title"]').allTextContents(), [
        'Sent',
        'Queued',
        'Check input',
    ])
    assert.equal(await messages.nth(0).getAttribute('role'), 'status')
    assert.equal(await messages.nth(2).getAttribute('aria-live'), 'assertive')
    assert.equal(await messages.locator('img').count(), 0)
    assert.equal(await inbox.locator(selector).count(), 1)
    await inbox.getByRole('button', { name: 'إغلاق' }).click()
    await inbox.locator(selector).waitFor({ state: 'detached' })
    assert.equal(await messages.count(), 3)

    // An update while closing must cancel the old removal timeout.
    const closed = await page.evaluate(() => {
        const api = window.DgaToasts
        const store = api.store('services')
        const toast = api.createToast(store)
        toast.dismiss('problem')
        const closed = store.getSnapshot().at(-1).open === false
        toast.info('Retry', {
            id: 'problem',
            action: {
                label: 'Confirm',
                onClick: () => window.lifecycle.push('action'),
            },
            secondaryAction: {
                label: 'Cancel',
                altText: 'Cancel retry',
                onClick: () => window.lifecycle.push('cancel'),
            },
            onDismiss: () => window.lifecycle.push('removed'),
        })
        return closed
    })
    assert.equal(closed, true)
    await page.waitForTimeout(260)
    // Observe the DOM transition in the page. A round trip to the test runner
    // can take longer than the entire exit animation on a busy machine.
    const retry = services.locator('[data-toast-id="problem"]')
    await retry.evaluate((el) => {
        const changes = new MutationObserver(() => {
            if (el.dataset.state === 'closed') {
                window.atClose = [...window.lifecycle]
                changes.disconnect()
            }
        })
        changes.observe(el, { attributeFilter: ['data-state'] })
    })
    await services.getByRole('button', { name: 'Cancel retry' }).click()
    await retry.waitFor({ state: 'detached' })
    assert.deepEqual(await page.evaluate(() => window.atClose), ['cancel'])
    assert.deepEqual(await page.evaluate(() => window.lifecycle), ['cancel', 'removed'])
    await messages.first().getByRole('button').press('Escape')
    await services.locator('[data-toast-id="shared"]').waitFor({ state: 'detached' })
    await page.evaluate(() => window.DgaToasts.store('services').remove('t1'))
    await messages.waitFor({ state: 'detached' })

    await page.evaluate(() => window.DgaToasts.store('services').add('default', 'Swipe up'))
    const swipeToast = messages.first()
    await swipeToast.waitFor()
    await swipeToast.evaluate((el) => {
        const send = (type, clientY) => {
            const point = { identifier: 1, target: el, clientX: 50, clientY }
            const list = type === 'touchstart' ? 'touches' : 'changedTouches'
            let event
            try {
                event = new TouchEvent(type, {
                    bubbles: true,
                    [list]: [new Touch(point)],
                })
            } catch {
                // Safari exposes Touch without a public constructor.
                event = Object.assign(new Event(type, { bubbles: true }), {
                    [list]: [point],
                })
            }
            el.dispatchEvent(event)
        }
        send('touchstart', 120)
        send('touchend', 40)
    })
    await swipeToast.waitFor({ state: 'detached' })
    await page.mouse.move(1, 1)
    // Keep browser scheduling and Playwright's actionability checks out of the
    // 750 ms expiry window. Still exercise a real pointer enter and leave.
    const now = Date.now()
    await page.clock.install({ time: now })
    await page.clock.pauseAt(now + 10000)
    await page.evaluate(() => window.DgaToasts.toast('Timed', { duration: 750 }))
    await global.getByText('Timed').hover()
    await page.clock.fastForward(850)
    assert.equal(await global.locator(selector).getAttribute('data-state'), 'open')
    await page.mouse.move(1, 1)
    await page.clock.resume()
    await global.locator(selector).waitFor({ state: 'detached' })
    await page.evaluate(() => {
        const api = window.DgaToasts
        const toast = api.createToast(api.store('services'))
        toast('Persistent', { duration: 0 })
        api.store('services').__reset()
    })
    assert.deepEqual(await page.evaluate(() => window.DgaToasts.store('services').getSnapshot()), [])
    const reset = await page.evaluate(() => {
        const store = window.DgaToasts.createToastStore()
        const toast = window.DgaToasts.createToast(store)
        const id = toast('queued')
        toast.dismiss(id)
        store.__reset()
        return toast('reused')
    })
    assert.equal(reset, 't1')

    const standalone = page.locator('#standalone-tags')
    const field = standalone.locator('[data-slot="tag-input"]')
    const submitDraft = async (input, value) => {
        await input.fill(value)
        await input.press('Enter')
        await input
            .locator('xpath=ancestor::*[@data-slot="tag-input-field" and @aria-busy="false"]')
            .waitFor()
    }
    const values = () => standalone.evaluate((el) => new FormData(el).getAll('cities[]'))
    await submitDraft(field, 'RIYADH')
    assert.equal(await field.inputValue(), 'RIYADH')
    await submitDraft(field, 'blocked')
    assert.equal(await field.inputValue(), 'blocked')
    await submitDraft(field, 'Dammam')
    assert.equal(await field.inputValue(), 'Dammam')
    assert.deepEqual(await values(), ['Riyadh'])
    assert.deepEqual(await page.evaluate(() => window.changes), [])
    await standalone.evaluate((el) =>
        el.addEventListener('dga-before-tag-add', (event) => {
            if (event.detail.value === 'guarded') event.preventDefault()
        }),
    )
    await submitDraft(field, 'guarded')
    assert.equal(await field.inputValue(), 'guarded')
    await field.evaluate((input) => {
        const clipboardData = new DataTransfer()
        clipboardData.setData('text/plain', ' Jeddah |blocked,guarded-Dammam\rRiyadh\nMedina')
        const paste = new ClipboardEvent('paste', {
            clipboardData,
            bubbles: true,
            cancelable: true,
        })
        // Firefox can initialize a synthetic ClipboardEvent with an empty transfer.
        if (!paste.clipboardData?.getData('text/plain'))
            Object.defineProperty(paste, 'clipboardData', {
                value: clipboardData,
            })
        if (input.dispatchEvent(paste)) throw new Error('Delimited paste was not handled')
    })
    await standalone.locator('li').nth(3).waitFor()
    assert.deepEqual(await values(), ['Riyadh', 'Jeddah', 'Dammam', 'Medina'])
    assert.equal(await field.inputValue(), '')
    await submitDraft(field, 'Over cap')
    assert.equal(await field.inputValue(), 'Over cap')
    await standalone.locator('li').last().getByRole('button').click()
    assert.equal(await field.inputValue(), 'Over cap')
    await standalone.getByRole('button', { name: 'Reset cities' }).click()
    assert.deepEqual(await values(), ['Riyadh'])
    assert.equal(await field.inputValue(), '')

    const native = page.locator('#native-tags')
    const candidate = native.locator('[data-slot="tag-input"]')
    await submitDraft(candidate, 'second')
    assert.equal(await candidate.inputValue(), 'second')
    assert.equal(await native.locator('li').count(), 0)
    await submitDraft(candidate, ' first ')
    await native.locator('li').getByText('first').waitFor()
    await submitDraft(candidate, 'blocked')
    assert.equal(await candidate.inputValue(), 'blocked')
    await submitDraft(candidate, 'second')
    await native.locator('li').getByText('second').waitFor()
    await native.getByRole('button', { name: 'Save', exact: true }).click()
    await services.getByText('first, second').waitFor()
    await services.getByRole('button', { name: 'View' }).click()
    await messages.waitFor({ state: 'detached' })
    assert.deepEqual(await page.evaluate(() => window.actions.at(-1)), {
        store: 'services',
        id: 'saved',
        key: 'view',
    })
    await native.getByRole('button', { name: 'Save', exact: true }).click()
    await services.getByRole('button', { name: 'Undo save' }).waitFor()
    await native.getByRole('button', { name: 'Dismiss saved' }).click()
    await messages.waitFor({ state: 'detached' })
    // Keyboard focus and pointer hover are independent pause conditions. The
    // expiry cannot continue until the last condition clears, even on blur.
    const settings = page.locator('#inline-toast')
    const show = settings.getByRole('button', { name: 'Show inline notice' })
    const inline = settings.locator(selector)
    await show.click()
    await inline.getByRole('button').focus()
    await inline.hover()
    await page.mouse.move(1, 1)
    await page.waitForTimeout(850)
    assert(await inline.isVisible(), 'Pointer exit must not expire a focused toast')
    await page.evaluate(() => window.dispatchEvent(new FocusEvent('blur')))
    await show.focus()
    await page.waitForTimeout(850)
    assert(await inline.isVisible(), 'Leaving keyboard focus while away must not expire a toast')
    // Simulate the visibility signal independently of window focus. Headless
    // browser contexts need not background a tab when another tab opens.
    await page.evaluate(() => {
        Object.defineProperty(document, 'hidden', {
            value: true,
            configurable: true,
        })
        document.dispatchEvent(new Event('visibilitychange'))
        window.dispatchEvent(new FocusEvent('focus'))
    })
    await page.waitForTimeout(850)
    assert(await inline.isVisible(), 'A hidden page must keep its announcement')
    await page.evaluate(() => {
        delete document.hidden
        document.dispatchEvent(new Event('visibilitychange'))
    })
    await inline.waitFor({ state: 'hidden' })
    await show.click()
    await inline.getByRole('button').press('Escape')
    await inline.waitFor({ state: 'hidden' })
    await show.click()
    await inline.waitFor()
    await inline.waitFor({ state: 'hidden' })

    // Removing a focused toast can skip focusout. Following queued messages
    // must still expire when keyboard focus is no longer inside the viewport.
    await page.mouse.move(1, 1)
    await page.evaluate(() => window.DgaToasts.toast('Pinned', { duration: 0 }))
    await global.getByRole('button').focus()
    await page.evaluate(() => window.DgaToasts.toast('Next', { duration: 750 }))
    await page.waitForTimeout(850)
    assert.equal(await global.locator(selector).count(), 2)
    await page.keyboard.press('Escape')
    await global.getByText('Pinned').waitFor({ state: 'detached' })
    await global.getByText('Next').waitFor({ state: 'detached' })
    assert.deepEqual(errors, [])
    console.log('Toast queues, callbacks, timers, Livewire delivery and tag validation passed.')
} finally {
    await browser.close()
}
