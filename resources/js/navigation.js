import { menus } from './menu.js'
import { follow } from './position.js'
export function navigation() {
    let stopFilter
    return {
        ...menus,
        query: '',
        more: false,
        selection: [],
        expanded: true,
        mobile: false,
        breakpoint: 768,
        filterToggle() {
            const { panel, filterTrigger } = this.$refs
            if (!panel || !filterTrigger) return
            const open = panel.matches(':popover-open')
            filterTrigger.setAttribute('aria-expanded', String(open))
            panel.dataset.state = filterTrigger.dataset.state = open ? 'open' : 'closed'
            stopFilter?.()
            stopFilter = null
            if (open) {
                stopFilter = follow(
                    filterTrigger,
                    panel,
                    panel.dataset.preferred,
                    false,
                    panel.dataset.align,
                    Number(panel.dataset.offset),
                )
                const first = panel.querySelector('input:enabled,button:enabled,a[href]')
                ;(first ?? panel).focus({ preventScroll: true })
            }
            this.$dispatch('dga-open-change', { open, id: panel.id })
        },
        closeFilter() {
            const { panel, filterTrigger } = this.$refs
            if (!panel?.matches(':popover-open')) return
            panel.hidePopover()
            filterTrigger.focus({ preventScroll: true })
        },
        initSidebar(open, breakpoint) {
            this.expanded = open
            this.breakpoint = breakpoint
            this.resizeSidebar()
        },
        resizeSidebar() {
            this.mobile = innerWidth < this.breakpoint
        },
        toggleSidebar() {
            this.expanded = !this.expanded
            this.$dispatch('dga-open-change', { open: this.expanded })
        },
        sidebarKey(event) {
            if (
                !this.$root.dataset.shortcut ||
                (!event.ctrlKey && !event.metaKey) ||
                event.key !== this.$root.dataset.shortcut
            )
                return
            event.preventDefault()
            this.$root
                .querySelector(this.mobile ? '.ddga-sidebar-inset button' : '.ddga-sidebar__trigger')
                ?.click()
        },
        current: 0,
        count: 1,
        perView: 1,
        wrap: false,
        paused: false,
        hover: false,
        startX: 0,
        initCarousel(start, wrap, interval) {
            this.wrap = wrap
            this.paused = matchMedia('(prefers-reduced-motion: reduce)').matches
            this.$nextTick(() => {
                const viewport = this.$refs.viewport
                if (!viewport?.isConnected) return
                const measure = () => {
                    const track = this.$refs.track
                    const size = track.firstElementChild?.getBoundingClientRect().width ?? 0
                    const gap = parseFloat(getComputedStyle(track).columnGap) || 0
                    this.perView = Math.max(
                        1,
                        Math.floor((viewport.clientWidth + gap + 0.5) / (size + gap || 1)),
                    )
                    this.count = Math.max(1, Math.ceil(track.children.length / this.perView))
                    this.current = Math.max(0, Math.min(this.current, this.count - 1))
                }
                measure()
                this.current = Math.max(0, Math.min(start, this.count - 1))
                this.observer = new ResizeObserver(measure)
                this.observer.observe(viewport)
                if (interval)
                    this.timer = setInterval(() => {
                        if (!this.paused && !this.hover && !document.hidden)
                            this.go((this.current + 1) % this.count)
                    }, interval)
            })
        },
        go(to) {
            const target = this.wrap
                ? (to + this.count) % this.count
                : Math.max(0, Math.min(this.count - 1, to))
            if (this.current === target) return
            this.current = target
            this.$dispatch('dga-index-change', { index: target })
        },
        swipe(end) {
            if (Math.abs(this.startX - end) > 40)
                this.go(
                    this.current + (this.$root.matches(':dir(rtl)') ? -1 : 1) * Math.sign(this.startX - end),
                )
        },
        carouselKey(event) {
            if (event.target.closest('input,textarea,select,[contenteditable]')) return
            const direction = this.$root.matches(':dir(rtl)') ? -1 : 1
            const target = {
                ArrowLeft: this.current - direction,
                ArrowRight: this.current + direction,
                Home: 0,
                End: this.count - 1,
            }[event.key]
            if (target != null) {
                event.preventDefault()
                this.go(target)
            }
        },
        destroy() {
            clearInterval(this.timer)
            this.observer?.disconnect()
            stopFilter?.()
        },
        rowClick(event) {
            if (
                event.defaultPrevented ||
                event.target.closest('input,a,button,select,textarea,label,[contenteditable]') ||
                window.getSelection()?.toString()
            )
                return
            const row = event.target.closest('tr')
            if (row && row.closest('[x-data]') === this.$root)
                row.querySelector('[data-row-select],[data-slot=table-row-link]')?.click()
        },
        sortColumn(button) {
            const cell = button.closest('th')
            const table = cell.closest('table')
            const ascending = cell.ariaSort !== 'ascending'
            const direction = ascending ? 'ascending' : 'descending'
            if (
                !button.dispatchEvent(
                    new CustomEvent('dga-sort', {
                        bubbles: true,
                        cancelable: true,
                        detail: { column: button.dataset.column, direction },
                    }),
                )
            )
                return
            table.querySelectorAll('thead [aria-sort]').forEach((el) => {
                el.ariaSort = el === cell ? direction : 'none'
                el.querySelector('[data-active]').dataset.active = String(el === cell)
            })
            const body = table.tBodies[0]
            const lang = table.closest('[lang]')?.lang?.replaceAll('_', '-')
            let collator
            try {
                collator = new Intl.Collator(lang || undefined, { numeric: true })
            } catch {
                collator = new Intl.Collator(undefined, { numeric: true })
            }
            const index = cell.cellIndex
            const rows = [...body.rows]
                .filter((row) => row.cells.length > index)
                .map((row) => [row, row.cells[index].textContent.trim()])
            rows.sort((a, b) => collator.compare(a[1], b[1]) * (ascending ? 1 : -1))
            body.append(...rows.map(([row]) => row))
        },
        filterColumn(button) {
            const active = button.ariaPressed !== 'true'
            button.ariaPressed = String(active)
            button.querySelector('[data-active]').dataset.active = String(active)
            this.$dispatch('dga-filter', { column: button.dataset.column, active })
        },
    }
}
