import { follow } from './position.js'

// Keep form values as civil ISO dates. UTC arithmetic deliberately avoids time
// zones and DST when navigating or translating a day to Umm al-Qura.
const day = 86400000
const iso = time => new Date(time).toISOString().slice(0,10)
const valid = date => typeof date === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(date) && Number.isFinite(Date.parse(date))
const today = () => {
    const now = new Date()
    return iso(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()))
}
const calendarName = system => system === 'hijri' ? 'islamic-umalqura' : 'gregory'

export function calendar(current, range, system, minimum, maximum, secondary) {
    let stop, locale, numeric, monthName, longDate, opposite
    const parts = time => Object.fromEntries(numeric.formatToParts(time).map(p => [p.type, Number(p.value)]))
    const first = time => time - (parts(time).day - 1) * day
    const adjacent = (time, direction) => first(first(time) + (direction < 0 ? -1 : 32) * day)
    const clip = time => Math.max(Date.parse(minimum), Math.min(Date.parse(maximum), time))
    minimum = valid(minimum) ? minimum : '0001-01-01'
    maximum = valid(maximum) ? maximum : '9999-12-31'
    return {
        current, expanded: false, system, cursor: '', selecting: false, caption: '',
        month: 0, year: 0, weekdays: [], weeks: [], months: [], years: [],
        min: minimum, max: maximum,
        get hijri() { return this.system === 'hijri' },
        get from() { return (range ? this.current?.from : this.current) ?? '' },
        get to() { return range ? this.current?.to ?? '' : '' },
        init() {
            locale = this.$root.closest('[lang]')?.lang?.replace('_','-') || 'en'
            try { new Intl.Locale(locale) } catch { locale = 'en' }
            this.prepare()
        },
        prepare() {
            const options = { calendar: calendarName(this.system), timeZone: 'UTC', numberingSystem: 'latn' }
            numeric = new Intl.DateTimeFormat('en-US', { ...options, year:'numeric', month:'numeric', day:'numeric' })
            monthName = new Intl.DateTimeFormat(locale, { ...options, month:'long' })
            longDate = new Intl.DateTimeFormat(locale, { ...options, dateStyle:'full' })
            opposite = new Intl.DateTimeFormat(locale, { ...options, calendar: this.hijri ? 'gregory' : 'islamic-umalqura', day:'numeric' })
            const weekday = new Intl.DateTimeFormat(locale, { ...options, weekday: 'short' })
            this.weekdays = Array.from({ length:7 }, (_,i) => {
                const label = weekday.format(Date.UTC(2024,8,1+i))
                return locale.startsWith('ar') ? label : label.slice(0,2)
            })
        },
        describe(value) {
            // A Mac's preferred calendar can differ from the one displayed by the field.
            // Re-read the reactive system when a user switches calendars.
            return this.system && valid(value) ? longDate.format(Date.parse(value)) : ''
        },
        format(value) {
            if (!valid(value)) return []
            const p = parts(Date.parse(value))
            // Match the source segment order while preserving the native ISO input for editing.
            const monthFirst = locale === 'en' || locale.toLowerCase() === 'en-us'
            return monthFirst ? [p.month, '/', p.day, '/', p.year] : [p.day, '/', p.month, '/', p.year]
        },
        switchCalendar(next) {
            this.system = next
            this.prepare()
            this.render(Date.parse(this.cursor))
            this.$dispatch('dga-calendar-change', { calendar: next })
        },
        show() {
            if (this.expanded || this.$refs.button.disabled) return
            this.expanded = true
            this.selecting = false
            this.render(Date.parse(valid(this.from) ? this.from : today()))
            this.$refs.popup.showPopover()
            stop = follow(this.$refs.trigger, this.$refs.popup, 'bottom', false, 'start', 6)
            this.focus()
        },
        hide(restore = true) {
            if (!this.expanded) return
            this.expanded = false
            stop?.()
            this.$refs.popup.hidePopover()
            if (restore) this.$refs.button.focus({ preventScroll: true })
        },
        destroy() { stop?.() },
        focus() {
            this.$nextTick(() => this.$refs.popup.querySelector('[data-date="' + this.cursor + '"]')?.focus({ preventScroll: true }))
        },
        render(time) {
            time = clip(time)
            this.cursor = iso(time)
            const p = parts(time)
            this.month = p.month
            this.year = p.year
            const start = first(time)
            this.caption = monthName.format(start) + ' ' + this.year
            const startOfGrid = start - new Date(start).getUTCDay() * day
            const end = adjacent(start, 1)
            const rows = []
            const localToday = today()
            for (let t = startOfGrid; t < end; t += 7 * day) {
                rows.push(Array.from({ length:7 }, (_,i) => {
                    const stamp = t + i * day
                    const date = iso(stamp)
                    return {
                        date, day: parts(stamp).day, full: longDate.format(stamp), today: date === localToday,
                        other: secondary ? opposite.format(stamp) : '', disabled: stamp !== clip(stamp),
                        outside: stamp < start || stamp >= end,
                    }
                }))
            }
            this.weeks = rows
            let jan = start
            for (let i = 1; i < p.month; i++) jan = adjacent(jan,-1)
            this.months = Array.from({ length:12 }, (_,i) => {
                const label = monthName.format(jan)
                jan = adjacent(jan,1)
                return { id:i+1, label }
            })
            const lo = Math.max(p.year - 100, parts(Date.parse(minimum)).year)
            const hi = Math.min(p.year + 100, parts(Date.parse(maximum)).year)
            this.years = Array.from({length:hi-lo+1}, (_,i) => lo+i)
        },
        jump(year, month) {
            // Start close to the requested year, then walk whole calendar months.
            let time = first(Date.parse(this.cursor) + Math.round((year-this.year)*(this.hijri ? 354.367 : 365.2425))*day)
            const target = year*12 + month
            for (let i=0; i<15; i++) {
                const p = parts(time)
                const delta = target - (p.year*12+p.month)
                if (!delta) break
                time = adjacent(time, Math.sign(delta))
            }
            this.render(time)
        },
        step(direction) { this.render(adjacent(Date.parse(this.cursor),direction)) },
        selected(date) { return date === this.from || (range && this.from && this.to && date >= this.from && date <= this.to) || false },
        edit(key, value) {
            this.current = range ? {from:this.from, to:this.to, [key]:value || null} : value || null
            this.$dispatch('dga-change', { value: this.current })
        },
        pick(date) {
            if (range && !this.selecting) {
                this.current = { from:date, to:null }
                this.selecting = true
                this.render(Date.parse(date))
                this.focus()
                return
            }
            if (range) {
                const [from,to] = [this.from, date].sort()
                this.current = {from,to}
            } else this.current = date
            this.$dispatch('dga-change', { value:this.current })
            this.hide()
        },
        key(event) {
            const rtl = getComputedStyle(this.$root).direction === 'rtl'
            const time = Date.parse(this.cursor)
            const weekday = new Date(time).getUTCDay()
            const delta = { ArrowLeft:rtl?1:-1, ArrowRight:rtl?-1:1, ArrowUp:-7, ArrowDown:7, Home:-weekday, End:6-weekday }[event.key]
            if (event.key === 'PageUp' || event.key === 'PageDown') this.step(event.key === 'PageUp' ? -1 : 1)
            else if (delta != null) this.render(time + delta*day)
            else return
            event.preventDefault()
            this.focus()
        },
    }
}
