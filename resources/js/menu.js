import { activateLayer } from './layers.js'
import { preservePosition } from './position.js'

function move(list, current, key, loop) {
    if (!list.length) return
    const i = list.indexOf(current)
    const next = { ArrowDown: i + 1, ArrowUp: i - 1, Home: 0, End: list.length - 1 }[key]
    if (next == null) return
    return list[loop ? (next + list.length) % list.length : Math.max(0, Math.min(list.length - 1, next))]
}
const entries = (el) => [...el.querySelectorAll(':scope > [role^="menuitem"]:not(:disabled)')]

export const menus = {
    typeahead: '',
    typed: 0,
    menuValue: null,
    initBar() {
        const items = entries(this.$root)
        const active = items.find((item) =>
            this.menuValue == null
                ? item.hasAttribute('data-initial')
                : item.dataset.option === String(this.menuValue),
        )
        if (items.length) (active || items[0]).tabIndex = 0
        this.$watch('menuValue', (value) => {
            const open = this.$root.querySelector(':scope > [role=menu]:popover-open')
            const target = entries(this.$root).find((item) => item.dataset.option === String(value))
            if (open && target?.popoverTargetElement === open) return
            if (target) this.openPopup(target)
            else open?.hidePopover()
        })
        if (active) this.openPopup(active)
    },
    openPopup(trigger, last = false) {
        const popup = trigger?.popoverTargetElement
        if (!popup) return
        popup.dataset.focus = last ? 'last' : 'first'
        if (popup === this.$refs.menu && !this.expanded) this.expanded = true
        else if (!popup.matches(':popover-open')) popup.showPopover({ source: trigger })
        else
            entries(popup)
                .at(last ? -1 : 0)
                ?.focus()
    },
    positionMenus() {
        for (const popup of this.$root.querySelectorAll('[role=menu]:popover-open')) {
            const anchor = popup.previousElementSibling
            const rect = anchor.getBoundingClientRect()
            const rtl = anchor.matches(':dir(rtl)')
            const gap = Number(popup.dataset.offset || 0)
            const { width, height } = popup.getBoundingClientRect()
            let left = (popup.dataset.align === 'end') !== rtl ? rect.right - width : rect.left
            let top = rect.bottom + gap
            if (popup.dataset.align === 'center') left = (rect.left + rect.right - width) / 2
            const side = popup.dataset.side
            if (Number(popup.dataset.depth) > 0 || side === 'left' || side === 'right') {
                const before = side === 'left' || (side !== 'right' && rtl)
                left = before ? rect.left - width - gap : rect.right + gap
                if (left < 0 || left + width > innerWidth)
                    left = before ? rect.right + gap : rect.left - width - gap
                top = rect.top
            } else if ((side === 'top' || top + height > innerHeight) && rect.top > height)
                top = rect.top - height - gap
            popup.style.left = Math.max(0, Math.min(left, innerWidth - width)) + 'px'
            popup.style.top = Math.max(0, Math.min(top, innerHeight - height)) + 'px'
        }
    },
    menuToggle(event) {
        const panel = event.target
        if (
            !panel.matches('[role=menu]') ||
            panel.closest('[data-slot=dropdown-menu],[role=menubar]') !== this.$root
        )
            return
        const opened = panel.matches(':popover-open')
        const trigger = panel.previousElementSibling
        trigger.ariaExpanded = String(opened)
        panel.dataset.state = trigger.dataset.state = opened ? 'open' : 'closed'
        if (opened) {
            this.positionMenus()
            const focus =
                entries(panel).at(panel.dataset.focus === 'last' ? -1 : 0) ||
                panel.querySelector('input,button')
            const initial = focus || panel
            initial.focus({ preventScroll: true })
            delete panel.dataset.focus
        }
        if (this.$root.role === 'menubar' && panel.parentElement === this.$root) {
            const active = this.$root.querySelector(
                ':scope > [role=menu]:popover-open',
            )?.previousElementSibling
            const value = active?.dataset.option ?? ''
            if (active) for (const el of entries(this.$root)) el.tabIndex = el === active ? 0 : -1
            if (value !== this.menuValue) {
                this.menuValue = value
                this.$dispatch('dga-change', { value })
            }
        }
        this.$dispatch('dga-open-change', { open: opened, id: panel.id })
    },
    pickMenu(item) {
        const menu = item.closest('[role=menu]')
        if (item.role === 'menuitemradio') {
            for (const button of entries(menu))
                if (button.dataset.group === item.dataset.group && button.role === item.role)
                    button.ariaChecked = String(button === item)
        } else if (item.role === 'menuitemcheckbox') item.ariaChecked = String(item.ariaChecked !== 'true')
        this.$dispatch('dga-select', { value: item.dataset.value, checked: item.ariaChecked === 'true' })
        if (this.$refs.menu) {
            this.expanded = false
            return
        }
        const top = this.$root.querySelector('[role=menu]:popover-open')
        top?.hidePopover()
        top?.previousElementSibling.focus()
    },
    menuKey(event) {
        if (event.defaultPrevented) return
        const { target, key } = event
        const panel = target.closest('[role=menu],[role=menubar]')
        const forward = target.matches(':dir(rtl)') ? 'ArrowLeft' : 'ArrowRight'
        const back = forward === 'ArrowLeft' ? 'ArrowRight' : 'ArrowLeft'
        const bar = panel?.role === 'menubar'
        if (key === 'Tab') {
            this.$root.querySelector('[role=menu]:popover-open')?.hidePopover()
            return
        }
        if ((key === 'Escape' && panel && !bar) || (key === back && Number(panel?.dataset.depth) > 0)) {
            event.preventDefault()
            event.stopPropagation()
            panel.hidePopover()
            panel.previousElementSibling.focus()
            return
        }
        if (
            target.popoverTargetElement &&
            (((!panel || bar) && ['ArrowDown', 'ArrowUp'].includes(key)) || (!bar && key === forward))
        ) {
            event.preventDefault()
            this.openPopup(target, key === 'ArrowUp')
            return
        }
        if (!panel) return
        const cross = this.$root.role === 'menubar' && [back, forward].includes(key)
        const parent = cross ? this.$root : panel
        const items = entries(parent)
        const current =
            cross && !bar
                ? this.$root.querySelector('[role=menu]:popover-open')?.previousElementSibling
                : target
        let next = move(
            items,
            current,
            cross ? (key === forward ? 'ArrowDown' : 'ArrowUp') : key,
            this.$root.dataset.loop === '1',
        )
        if (key.length === 1 && key.trim() && !(event.ctrlKey || event.altKey || event.metaKey)) {
            const now = Date.now()
            this.typeahead = (now - this.typed < 600 ? this.typeahead : '') + key.toLowerCase()
            this.typed = now
            next = items.find((item) => item.textContent.trim().toLowerCase().startsWith(this.typeahead))
        }
        if (!next) return
        event.preventDefault()
        if (parent.role === 'menubar') for (const item of items) item.tabIndex = item === next ? 0 : -1
        next.focus()
        if (cross && !bar) this.openPopup(next)
    },
}

export function dropdown(expanded) {
    let panel,
        release,
        stop,
        restore = true
    return {
        ...menus,
        expanded,
        init() {
            this.$watch('expanded', () => this.sync())
            this.$nextTick(() => {
                if (this.expanded) this.sync()
            })
        },
        sync() {
            if (!this.expanded) return this.release(restore)
            if (release || !this.$refs.menu?.isConnected) return
            panel = this.$refs.menu
            const trigger = panel.previousElementSibling
            restore = true
            panel.showPopover({ source: trigger })
            stop = preservePosition(panel, () => this.positionMenus())
            release = activateLayer(
                panel,
                trigger,
                (returnFocus) => {
                    restore = returnFocus
                    this.expanded = false
                },
                { menu: true },
            )
        },
        release(returnFocus) {
            stop?.()
            if (panel?.matches(':popover-open')) panel.hidePopover()
            release?.(returnFocus)
            release = null
        },
        destroy() {
            this.release(false)
        },
    }
}
