import { activateLayer, tabbable } from './layers.js'
import { follow } from './position.js'

export function alertMessage(visible, duration) {
    const paused = new Set(document.hidden ? ['hidden'] : [])
    let timer,
        start,
        remaining = duration
    return {
        visible,
        touch: null,
        init() {
            this.$watch('visible', (shown) => {
                clearTimeout(timer)
                timer = null
                if (!shown) {
                    // Hiding a focused element may skip focusout or pointerleave.
                    paused.delete('focus')
                    paused.delete('pointer')
                    return
                }
                remaining = duration
                this.resume()
            })
            this.resume()
        },
        pause(reason) {
            paused.add(reason)
            if (timer) remaining = Math.max(1, remaining - (Date.now() - start))
            clearTimeout(timer)
            timer = null
        },
        resume(reason) {
            paused.delete(reason)
            if (paused.size || !this.visible || duration <= 0 || timer) return
            start = Date.now()
            timer = setTimeout(() => this.dismiss(), remaining)
        },
        dismiss() {
            this.visible = false
            this.$dispatch('dga-dismiss')
        },
        swipe(point, direction) {
            if (!this.touch) return
            const dx = point.clientX - this.touch.clientX
            const dy = point.clientY - this.touch.clientY
            if ({ up: -dy, down: dy, left: -dx, right: dx }[direction] > 50) this.dismiss()
            this.touch = null
        },
        destroy() {
            clearTimeout(timer)
        },
    }
}

export function popup(tip, expanded, side, align, offset, delay) {
    let timer,
        stop,
        escape,
        release,
        panel,
        restore = true
    return {
        expanded,
        init() {
            this.$watch('expanded', () => this.sync())
            this.$nextTick(() => {
                if (this.expanded) this.sync()
            })
        },
        cancel() {
            clearTimeout(timer)
        },
        schedule(open) {
            this.cancel()
            if (tip && (this.$refs.trigger.disabled || (!open && this.$refs.trigger.matches(':focus'))))
                return
            timer = setTimeout(() => (open ? this.show() : this.hide(false)), open ? delay : 120)
        },
        show() {
            this.cancel()
            this.expanded = true
        },
        hide(returnFocus = true) {
            this.cancel()
            restore = returnFocus
            this.expanded = false
        },
        sync() {
            const { trigger, popup } = this.$refs
            if (!popup?.isConnected) return
            if (this.expanded) {
                if (stop) return
                panel = popup
                restore = true
                popup.showPopover()
                stop = follow(trigger, popup, side, false, align, offset)
                if (!tip) {
                    release = activateLayer(popup, trigger, (focus) => this.hide(focus))
                    const initial = tabbable(popup)[0] || popup
                    initial.focus({ preventScroll: true })
                } else {
                    // A tooltip inside a dialog must dismiss first. The next
                    // Escape can then reach the dialog's keyboard handler.
                    escape = (event) => {
                        if (event.key !== 'Escape' || event.defaultPrevented || event.isComposing) return
                        if (event.target === trigger) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        this.hide(false)
                    }
                    document.addEventListener('keydown', escape, true)
                }
            } else this.release(restore)
            this.$dispatch('dga-open-change', {
                open: this.expanded,
                id: popup.id,
            })
        },
        release(returnFocus) {
            stop?.()
            stop = null
            if (escape) document.removeEventListener('keydown', escape, true)
            if (panel?.matches(':popover-open')) panel.hidePopover()
            release?.(returnFocus)
            release = null
        },
        destroy() {
            this.cancel()
            this.release(false)
        },
    }
}
