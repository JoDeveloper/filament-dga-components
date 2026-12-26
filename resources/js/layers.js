// Keep the content in the Livewire subtree. Native modal dialogs isolate the
// document themselves. Modal popovers need explicit isolation around their path.
function isolate(panel) {
    const changed = new Set()
    const observer = new MutationObserver(refresh)
    function refresh() {
        observer.disconnect()
        for (let node = panel; node && node !== document.body; node = node.parentElement) {
            const parent = node.parentElement
            if (!parent) break
            observer.observe(parent, { childList: true })
            for (const sibling of parent.children) {
                if (
                    !(sibling instanceof HTMLElement) ||
                    sibling === node ||
                    sibling.matches('script,style,template,link')
                )
                    continue
                if (!sibling.inert) {
                    sibling.inert = true
                    changed.add(sibling)
                }
                // Livewire can replace attributes on otherwise stable nodes.
                observer.observe(sibling, { attributeFilter: ['inert'] })
            }
        }
    }
    refresh()
    return () => {
        observer.disconnect()
        for (const element of changed) element.inert = false
    }
}

export function tabbable(panel) {
    return [
        ...panel.querySelectorAll(
            'a[href],button,input,select,textarea,[tabindex],[contenteditable],summary',
        ),
    ].filter(
        (el) =>
            el.tabIndex >= 0 &&
            !el.matches(':disabled') &&
            !el.closest('[inert]') &&
            el.checkVisibility({ visibilityProperty: true }),
    )
}

const layers = []
const handled = new WeakSet()

export function activateLayer(panel, trigger, dismiss, { dismissible = true, menu = false } = {}) {
    const modal = panel.dataset.dgaModal === 'true'
    const dialog = panel instanceof HTMLDialogElement
    const previous = trigger || document.activeElement
    const controller = new AbortController()
    const { signal } = controller
    const layer = { panel, dismiss }
    layers.push(layer)
    const top = () => layers.at(-1) === layer
    const release = modal && !dialog ? isolate(panel) : null

    function key(event) {
        if (!top() || event.defaultPrevented || event.isComposing) return
        if (event.key === 'Escape') {
            if (menu && event.target.closest('[role=menu]') !== panel) return
            event.preventDefault()
            event.stopPropagation()
            if (dismissible) dismiss(true)
        } else if (event.key === 'Tab' && !event.ctrlKey && !event.metaKey && !event.altKey) {
            // Radix menus use roving focus. Dialogs and popovers loop Tab at
            // both boundaries, even when pointer and outside focus are allowed.
            const items = menu ? [] : tabbable(panel)
            const first = items[0],
                last = items.at(-1)
            if (!items.length || event.target === panel || event.target === (event.shiftKey ? first : last)) {
                event.preventDefault()
                if (items.length) (event.shiftKey ? last : first).focus()
            }
        }
    }
    panel.addEventListener('keydown', key, { signal })

    if (modal) {
        // Popover backdrops ignore pointer events in Chromium. Inert siblings
        // retarget those interactions to an ancestor. Consume the whole click
        // before that ancestor can handle it or close another dialog.
        let outsidePress = false
        const outside = (event) => {
            if (event.type === 'pointerdown') outsidePress = false
            if (
                !top() ||
                handled.has(event) ||
                (dialog ? event.target !== panel : panel.contains(event.target))
            )
                return
            if (event.type === 'pointerdown') outsidePress = true
            // The press might have belonged to a nested layer that just closed.
            if (event.type === 'click' && event.detail && !outsidePress) return
            event.preventDefault()
            event.stopImmediatePropagation()
            if (dismissible && event.type === 'click') dismiss(true)
        }
        // Siblings are inert, but a focusable ancestor may still receive
        // programmatic focus. Keep it in the active modal popup.
        if (!dialog)
            document.addEventListener(
                'focusin',
                (event) => {
                    if (!top() || panel.contains(event.target)) return
                    const nativeModal = event.target.closest(':modal')
                    if (nativeModal && !nativeModal.contains(panel)) return
                    const previous = panel.contains(event.relatedTarget) ? event.relatedTarget : panel
                    previous.focus({ preventScroll: true })
                },
                { capture: true, signal },
            )
        const surface = dialog ? panel : document
        surface.addEventListener('pointerdown', outside, { signal, capture: true })
        surface.addEventListener('click', outside, { signal, capture: true })
    } else if (dismissible) {
        const outside = (event) => {
            if (
                !top() ||
                handled.has(event) ||
                panel.contains(event.target) ||
                trigger?.contains(event.target)
            )
                return
            // Alpine can close this layer during capture, before the event
            // reaches its parent. The same press belongs to one layer only.
            handled.add(event)
            dismiss(false)
            // WebKit may leave focus on the document when a nonmodal layer is
            // dismissed with a button click. Do not override a new focus owner.
            const action =
                event.type === 'pointerdown' && event.button === 0
                    ? event.target.closest('button:enabled, a[href], [role="button"][tabindex]')
                    : null
            if (action)
                requestAnimationFrame(() => {
                    if (
                        action.isConnected &&
                        (document.activeElement === document.body || document.activeElement === trigger)
                    ) {
                        action.focus({ preventScroll: true })
                    }
                })
        }
        document.addEventListener('pointerdown', outside, { capture: true, signal })
        document.addEventListener('focusin', outside, { capture: true, signal })
    }

    return (restore = true) => {
        if (signal.aborted) return
        controller.abort()
        layers.splice(layers.indexOf(layer), 1)
        for (const child of layers.slice().reverse()) {
            if (panel.contains(child.panel)) child.dismiss(false)
        }
        release?.()
        if (restore && previous?.isConnected) previous.focus({ preventScroll: true })
    }
}
