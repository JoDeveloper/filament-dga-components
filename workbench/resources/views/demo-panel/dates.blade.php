<section
    class="fi-section sample-section native-dates"
    aria-labelledby="native-dates-title"
    data-page="dates"
    data-native-family="dates"
>
    <div class="fi-section-header">
        <h2 class="fi-section-header-heading" id="native-dates-title">
            {{ $ar ? 'التاريخ والوقت' : 'Dates and time' }}
        </h2>
        <p class="fi-section-header-description">
            {{ $ar ? 'عناصر Filament الأصلية مع تقويم قابل للفتح.' : 'Native Filament date and time controls with an openable calendar.' }}
        </p>
    </div>

    <div class="fi-section-content-ctn">
        <div class="fi-section-content sample-grid">
            <div class="sample-field" data-native="DatePicker">
                <label class="fi-fo-field-label" for="native-date-picker">
                    {{ $ar ? 'تاريخ الطلب' : 'Request date' }}
                </label>
                <div class="fi-input-wrp fi-fo-date-picker">
                    <input
                        id="native-date-picker"
                        class="fi-input"
                        type="text"
                        inputmode="numeric"
                        value="2026-12-27"
                        autocomplete="off"
                        aria-haspopup="dialog"
                        aria-controls="native-date-calendar"
                    >
                    <button
                        class="fi-fo-date-picker-trigger fi-icon-btn"
                        type="button"
                        data-date-toggle="native-date-picker"
                        aria-label="{{ $ar ? 'فتح التقويم' : 'Open calendar' }}"
                        aria-expanded="false"
                        aria-controls="native-date-calendar"
                    >
                        <x-filament::icon icon="heroicon-o-calendar-days" />
                    </button>
                </div>
            </div>

            <div class="sample-field" data-native="DateRangePicker">
                <span class="fi-fo-field-label fi-fo-field-label-content">
                    {{ $ar ? 'نطاق التاريخ' : 'Date range' }}
                </span>
                <div class="native-date-range">
                    <div class="fi-input-wrp fi-fo-date-picker">
                        <label class="fi-sr-only" for="native-date-range-start">{{ $ar ? 'من' : 'From' }}</label>
                        <input id="native-date-range-start" class="fi-input" type="date" value="2026-12-01">
                    </div>
                    <span aria-hidden="true">–</span>
                    <div class="fi-input-wrp fi-fo-date-picker">
                        <label class="fi-sr-only" for="native-date-range-end">{{ $ar ? 'إلى' : 'To' }}</label>
                        <input id="native-date-range-end" class="fi-input" type="date" value="2026-12-31">
                    </div>
                </div>
            </div>

            <div class="sample-field" data-native="TimePicker">
                <label class="fi-fo-field-label" for="native-time-picker">
                    {{ $ar ? 'وقت الموعد' : 'Appointment time' }}
                </label>
                <div class="fi-input-wrp fi-fo-time-picker">
                    <input id="native-time-picker" class="fi-input" type="time" value="09:30">
                </div>
            </div>

            <div class="sample-field" data-native="DateTimePicker">
                <label class="fi-fo-field-label" for="native-date-time-picker">
                    {{ $ar ? 'التاريخ والوقت' : 'Date and time' }}
                </label>
                <div class="fi-input-wrp fi-fo-date-time-picker">
                    <input id="native-date-time-picker" class="fi-input" type="datetime-local" value="2026-12-27T09:30">
                </div>
            </div>

            <div class="sample-field" data-native="DatePickerCalendar">
                <label class="fi-fo-field-label" for="native-calendar-display">
                    {{ $ar ? 'التاريخ المعروض' : 'Calendar display date' }}
                </label>
                <div class="fi-input-wrp fi-fo-date-picker">
                    <input id="native-calendar-display" class="fi-input" type="text" readonly value="2026-12-27" inputmode="numeric">
                </div>
                <p class="fi-fo-field-wrp-helper-text">
                    {{ $ar ? 'يعرض التطبيق قيمة التاريخ التي يختارها المستخدم.' : 'The application displays the date value selected by the user.' }}
                </p>
            </div>

            <div class="sample-field sample-wide" data-native="Calendar">
                <div
                    class="fi-fo-date-time-picker-calendar"
                    id="native-date-calendar"
                    role="dialog"
                    aria-modal="false"
                    aria-labelledby="native-calendar-heading"
                    hidden
                >
                    <div class="native-calendar-header">
                        <button class="fi-icon-btn" type="button" data-calendar-shift="previous" aria-label="{{ $ar ? 'الشهر السابق' : 'Previous month' }}">
                            <x-filament::icon icon="heroicon-o-chevron-left" />
                        </button>
                        <h3 id="native-calendar-heading" aria-live="polite">{{ $ar ? 'ديسمبر ٢٠٢٦' : 'December 2026' }}</h3>
                        <button class="fi-icon-btn" type="button" data-calendar-shift="next" aria-label="{{ $ar ? 'الشهر التالي' : 'Next month' }}">
                            <x-filament::icon icon="heroicon-o-chevron-right" />
                        </button>
                    </div>
                    <div
                        class="native-calendar-grid"
                        role="grid"
                        aria-label="{{ $ar ? 'أيام ديسمبر' : 'December days' }}"
                        data-calendar-grid
                    ></div>
                </div>
            </div>

            <div class="sample-actions sample-wide">
                <button class="fi-btn fi-color-primary" type="button" data-date-today>
                    {{ $ar ? 'اختيار اليوم' : 'Choose today' }}
                </button>
                <button class="fi-btn fi-color-gray fi-outlined" type="button" data-date-clear>
                    {{ $ar ? 'مسح التاريخ' : 'Clear date' }}
                </button>
                <span class="fi-fo-field-wrp-helper-text" role="status" data-date-status aria-live="polite"></span>
            </div>
        </div>
    </div>
</section>
