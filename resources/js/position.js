// Native popovers stay in the top layer, preserving inherited direction, tokens
// and the surrounding Livewire component while escaping clipped containers.
export function place(trigger, popup, preferred = 'bottom', matchWidth = false, align = 'start', gap = 4) {
    const viewport = document.documentElement
    const rect = trigger.getBoundingClientRect()
    const rtl = getComputedStyle(trigger).direction === 'rtl'
    const width = viewport.clientWidth
    const height = viewport.clientHeight
    if (matchWidth) popup.style.width = rect.width + 'px'
    const below = height - rect.bottom - 2 * gap
    const above = rect.top - 2 * gap
    const flip =
        preferred === 'top'
            ? above < popup.scrollHeight && below > above
            : below < popup.scrollHeight && above > below
    const top = preferred === 'top' ? !flip : flip
    const available = Math.max(above, below) > 0 ? (top ? above : below) : height
    popup.style.maxHeight = Math.max(0, available) + 'px'
    let x =
        align === 'center'
            ? rect.left + (rect.width - popup.offsetWidth) / 2
            : (align === 'end') !== rtl
              ? rect.right - popup.offsetWidth
              : rect.left
    let y = top ? rect.top - popup.offsetHeight - gap : rect.bottom + gap
    let side = top ? 'top' : 'bottom'
    if (preferred === 'left' || preferred === 'right') {
        const horizontal = preferred === 'left' ? rect.left - popup.offsetWidth - gap : rect.right + gap
        if (horizontal > gap && horizontal + popup.offsetWidth < width - gap) {
            x = horizontal
            y = rect.top + (rect.height - popup.offsetHeight) / 2
            side = preferred
        }
    }
    popup.dataset.side = side
    popup.style.left = Math.max(gap, Math.min(x, width - popup.offsetWidth - gap)) + 'px'
    popup.style.top = Math.max(gap, Math.min(y, height - popup.offsetHeight - gap)) + 'px'
}

// Livewire morphs can clear positioning styles without changing the element's
// dimensions. ResizeObserver cannot detect that case.
export function preservePosition(popup, update) {
    const observer = new MutationObserver(() => {
        if (popup.matches(':popover-open') && (!popup.style.top || !popup.style.left)) update()
    })
    observer.observe(popup, { attributeFilter: ['style'] })
    return () => observer.disconnect()
}

export function follow(trigger, popup, preferred, matchWidth, align, offset) {
    const update = () => place(trigger, popup, preferred, matchWidth, align, offset)
    const controller = new AbortController()
    // Updating max-height can resize the observed calendar in WebKit. Coalesce
    // those writes outside the current ResizeObserver delivery.
    let frame
    const observer = new ResizeObserver(() => {
        cancelAnimationFrame(frame)
        frame = requestAnimationFrame(update)
    })
    const release = preservePosition(popup, update)
    observer.observe(trigger)
    observer.observe(popup)
    window.addEventListener('resize', update, { signal: controller.signal })
    window.addEventListener('scroll', update, { capture: true, passive: true, signal: controller.signal })
    update()
    return () => {
        controller.abort()
        cancelAnimationFrame(frame)
        release()
        observer.disconnect()
    }
}
