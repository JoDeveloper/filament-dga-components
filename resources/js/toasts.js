// A toast update replaces its snapshot in place. Open and closing entries share
// the same id, so reopening a toast must also cancel its pending removal.
const variants = ['default', 'info', 'success', 'warning', 'destructive']

function action(value) {
    if (!value?.label) return
    return Object.freeze({
        label: String(value.label),
        altText: String(value.altText ?? value.label),
        key: String(value.key ?? ''),
        onClick: typeof value.onClick === 'function' ? value.onClick : undefined,
    })
}

export function createToastStore() {
    let items = Object.freeze([])
    let counter = 0
    const listeners = new Set()
    const exiting = new Map()
    const find = (id) => items.find((item) => item.id === id)
    const publish = (next) => {
        items = Object.freeze(next)
        for (const listener of [...listeners]) listener()
    }
    const cancel = (id) => {
        clearTimeout(exiting.get(id))
        exiting.delete(id)
    }

    function add(variant, message, options = {}) {
        let id = options.id == null ? null : String(options.id)
        if (id === null) {
            do {
                id = 't' + ++counter
            } while (find(id))
        }
        cancel(id)
        const item = Object.freeze({
            id,
            open: true,
            variant: variants.includes(variant) ? variant : 'default',
            title: String(message ?? ''),
            description: String(options.description ?? ''),
            duration: options.duration == null ? undefined : Number(options.duration),
            action: action(options.action),
            secondaryAction: action(options.secondaryAction),
            onDismiss: typeof options.onDismiss === 'function' ? options.onDismiss : undefined,
        })
        publish(find(id) ? items.map((previous) => (previous.id === id ? item : previous)) : [...items, item])
        return id
    }

    function remove(id) {
        const item = find(id)
        if (!item) return
        cancel(id)
        publish(items.filter((entry) => entry !== item))
        item.onDismiss?.()
    }

    function dismiss(id) {
        if (!find(id)?.open) return
        exiting.set(
            id,
            setTimeout(() => remove(id), 200),
        )
        publish(items.map((entry) => (entry.id === id ? Object.freeze({ ...entry, open: false }) : entry)))
    }

    return {
        add,
        dismiss,
        remove,
        getSnapshot: () => items,
        subscribe(listener) {
            listeners.add(listener)
            return () => listeners.delete(listener)
        },
        __reset() {
            for (const id of exiting.keys()) cancel(id)
            counter = 0
            publish([])
        },
    }
}

export function createToast(store) {
    const toast = (message, options) => store.add('default', message, options)
    for (const variant of variants) {
        toast[variant] = (message, options) => store.add(variant, message, options)
    }
    toast.error = toast.destructive
    toast.dismiss = (id) => store.dismiss(id)
    return toast
}

function install() {
    const stores = new Map()
    function register(name, instance) {
        if (stores.has(name) && stores.get(name) !== instance) {
            throw new Error('DGA toast store already registered: ' + name)
        }
        stores.set(name, instance)
        return instance
    }
    const store = (name = 'default') => stores.get(name) ?? register(name, createToastStore())
    const toastStore = store()
    const toast = createToast(toastStore)
    window.addEventListener('dga-toast', ({ detail }) => {
        if (detail?.toast) store(detail.store).add(detail.toast.variant, detail.toast.title, detail.toast)
    })
    window.addEventListener('dga-toast-dismiss', ({ detail }) => {
        if (detail?.id != null) stores.get(detail.store ?? 'default')?.dismiss(String(detail.id))
    })
    return {
        store,
        register,
        toastStore,
        toast,
        createToastStore,
        createToast,
    }
}

const api = (window.DgaToasts ??= install())

// Timers belong to mounted viewports. An item queued before mount gets its full
// duration, and a separate store never inherits another viewport's pause state.
export function toastViewport(name, duration, initial = []) {
    const store = api.store(name)
    let stop
    const clocks = new Map()
    const paused = new Set(document.hidden ? ['hidden'] : [])
    let touch
    function start(clock) {
        if (clock.timer || paused.size) return
        clock.started = Date.now()
        clock.timer = setTimeout(() => store.dismiss(clock.item.id), clock.remaining)
    }
    return {
        items: [],
        init() {
            for (const item of initial) store.add(item.variant, item.title, item)
            const refresh = () => {
                const items = store.getSnapshot()
                for (const [id, clock] of clocks) {
                    if (!items.includes(clock.item)) {
                        clearTimeout(clock.timer)
                        clocks.delete(id)
                    }
                }
                for (const item of items) {
                    const remaining = item.duration ?? duration
                    if (!item.open || !Number.isFinite(remaining) || remaining <= 0 || clocks.has(item.id))
                        continue
                    const clock = { item, remaining }
                    clocks.set(item.id, clock)
                    start(clock)
                }
                this.items = items
                // Firefox may remove a focused toast without sending focusout.
                // Recheck after Alpine updates the queue so later items can expire.
                if (paused.has('focus')) {
                    this.$nextTick(() => {
                        if (!this.$el.contains(document.activeElement)) this.resume('focus')
                    })
                }
            }
            stop = store.subscribe(refresh)
            refresh()
        },
        destroy() {
            stop?.()
            for (const clock of clocks.values()) clearTimeout(clock.timer)
            clocks.clear()
        },
        pause(reason) {
            paused.add(reason)
            for (const clock of clocks.values()) {
                if (!clock.timer) continue
                clock.remaining = Math.max(1, clock.remaining - (Date.now() - clock.started))
                clearTimeout(clock.timer)
                clock.timer = null
            }
        },
        resume(reason) {
            paused.delete(reason)
            for (const clock of clocks.values()) start(clock)
        },
        dismiss(id) {
            store.dismiss(id)
        },
        activate(item, button) {
            if (!item.open) return
            try {
                button.onClick?.()
                this.$dispatch('dga-toast-action', {
                    store: name,
                    id: item.id,
                    key: button.key,
                })
            } finally {
                store.dismiss(item.id)
            }
        },
        beginSwipe(event) {
            touch = event.touches[0]
        },
        swipe(id, event, direction) {
            if (!touch) return
            const point = event.changedTouches[0]
            const dx = point.clientX - touch.clientX
            const dy = point.clientY - touch.clientY
            touch = null
            if ({ up: -dy, down: dy, left: -dx, right: dx }[direction] > 50) store.dismiss(id)
        },
    }
}
