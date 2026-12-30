import { calendar } from './calendar.js'

const pad = value => String(value).padStart(2, '0')

// Only the visible calendar changes. Filament's state cast owns storage format
// and timezone conversion, so keep wall-clock components as strings here.
export function dateTimePicker(current, options) {
    const { hasDate, hasTime, hasSeconds, minimum, maximum } = options
    const emptyTime = hasSeconds ? '00:00:00' : '00:00'
    const picker = calendar(current, false, 'gregorian', minimum?.slice(0, 10), maximum?.slice(0, 10), false, options)
    return Object.assign(picker, {
        display() {
            if (!this.current) return ''
            const date = hasDate && this.system ? this.format(this.from).map(part => part === '/' ? part : pad(part)).join('') : ''
            return [date, hasTime && this.time()].filter(Boolean).join(' ')
        },
        time() {
            return this.current?.slice(hasDate ? 11 : 0) || emptyTime
        },
        timePart(index) {
            return this.time().split(':')[index]
        },
        setTime(index, input) {
            const step = Number(input.step) || 1
            const value = Math.round(Number(input.value) / step) * step
            const parts = this.time().split(':')
            parts[index] = pad(Math.max(0, Math.min(Math.floor(Number(input.max) / step) * step, value)))
            this.commit(this.from || this.cursor, parts.join(':'))
            input.value = this.timePart(index)
        },
        commit(date, time) {
            let value = [hasDate && date, hasTime && time].filter(Boolean).join(' ')
            if (minimum && value < minimum) value = minimum
            if (maximum && value > maximum) value = maximum
            if (hasDate && options.disabledDates?.includes(value.slice(0, 10))) return
            this.edit('from', value)
        },
        pick(date) {
            this.commit(date, this.time())
            if (options.closeOnSelect) this.hide()
            else {
                this.render(Date.parse(date))
                this.focus()
            }
        },
        clear() {
            this.edit('from', null)
            this.hide(false)
            this.$refs.button.focus({ preventScroll: true })
        },
        finish() {
            if (!this.current) this.commit(this.cursor, this.time())
            this.hide()
        },
    })
}
