import { toastViewport } from './toasts.js'
import { command } from './command.js'
import { calendar } from './calendar.js'
import { dateTimePicker } from './date-time-picker.js'
import { files } from './files.js'
import { tabs, code } from './tabs.js'
import { alertMessage, popup } from './overlays.js'
import { range } from './slider.js'
import { tagsField } from './range-tags.js'
import { numberField, rating, otp } from './inputs.js'
import { dropdown } from './menu.js'
import { navigation } from './navigation.js'
import { accordion, dialog } from './disclosures.js'
import { choices } from './choices.js'

function register(Alpine) {
    Alpine.data('dgaToastViewport', toastViewport)
    Alpine.data('dgaCommand', command)
    Alpine.data('dgaCalendar', calendar)
    Alpine.data('dgaDateTimePicker', dateTimePicker)
    Alpine.data('dgaFiles', files)
    Alpine.data('dgaTabs', tabs)
    Alpine.data('dgaCode', code)
    Alpine.data('dgaAlert', alertMessage)
    Alpine.data('dgaPopup', popup)
    Alpine.data('dgaRange', range)
    Alpine.data('dgaTags', tagsField)
    Alpine.data('dgaNumber', numberField)
    Alpine.data('dgaRating', rating)
    Alpine.data('dgaOtp', otp)
    Alpine.data('dgaDropdown', dropdown)
    Alpine.data('dgaNavigation', navigation)
    Alpine.data('dgaAccordion', accordion)
    Alpine.data('dgaDialog', dialog)
    Alpine.data('dgaChoices', choices)
}

if (window.Alpine) register(window.Alpine)
else document.addEventListener('alpine:init', () => register(window.Alpine), { once: true })
