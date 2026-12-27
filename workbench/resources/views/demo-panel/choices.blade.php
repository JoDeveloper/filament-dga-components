@php
    $choiceCopy = $ar ? [
        'title' => 'الاختيارات والتفاعل الأصلية', 'description' => 'اختيارات Filament القابلة للبحث ومتعددة القيم مع حالات واضحة للوحة المفاتيح.',
        'service' => 'الخدمة', 'related' => 'خدمات مرتبطة', 'table' => 'اختيار من جدول', 'tableHint' => 'افتح الجدول لاختيار خدمة',
        'channels' => 'قنوات التواصل', 'priority' => 'الأولوية', 'status' => 'الحالة', 'consent' => 'أوافق على معالجة البيانات', 'notify' => 'إرسال تحديثات الحالة',
        'normal' => 'عادية', 'high' => 'عالية', 'urgent' => 'عاجلة', 'draft' => 'مسودة', 'review' => 'مراجعة', 'approved' => 'معتمد',
        'email' => 'البريد الإلكتروني', 'sms' => 'رسالة نصية', 'portal' => 'البوابة الرقمية', 'close' => 'إغلاق', 'search' => 'ابحث عن خدمة', 'select' => 'اختيار', 'save' => 'حفظ الاختيار',
    ] : [
        'title' => 'Native choices and interaction', 'description' => 'Filament choices with search, multiple values and clear keyboard states.',
        'service' => 'Service', 'related' => 'Related services', 'table' => 'Choose from table', 'tableHint' => 'Open the table to choose a service',
        'channels' => 'Contact channels', 'priority' => 'Priority', 'status' => 'Status', 'consent' => 'I agree to data processing', 'notify' => 'Send status updates',
        'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent', 'draft' => 'Draft', 'review' => 'Review', 'approved' => 'Approved',
        'email' => 'Email', 'sms' => 'SMS', 'portal' => 'Digital portal', 'close' => 'Close', 'search' => 'Search service', 'select' => 'Select', 'save' => 'Save choice',
    ];
    $services = $ar ? ['licence' => 'إصدار ترخيص', 'permit' => 'تصريح رقمي', 'consultation' => 'استشارة', 'complaint' => 'بلاغ'] : ['licence' => 'Issue a licence', 'permit' => 'Digital permit', 'consultation' => 'Consultation', 'complaint' => 'Complaint'];
@endphp

<section class="fi-section sample-section" data-page="choices" aria-labelledby="native-choices-title">
    <div class="fi-section-header">
        <h2 class="fi-section-header-heading" id="native-choices-title">{{ $choiceCopy['title'] }}</h2>
        <p class="fi-section-header-description">{{ $choiceCopy['description'] }}</p>
    </div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field" data-native="Select">
            <label class="fi-fo-field-label" for="choice-service">{{ $choiceCopy['service'] }} <span class="fi-fo-field-label-required-mark" aria-hidden="true">*</span>
            </label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="choice-service" name="choice_service" required>@foreach ($services as $value => $label)<option value="{{ $value }}" @selected($value === 'licence')>{{ $label }}</option>@endforeach</x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="MorphToSelect">
            <label class="fi-fo-field-label" for="choice-morph-type">{{ $ar ? 'نوع السجل' : 'Record type' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="choice-morph-type" data-morph-type>
                    <option value="service">{{ $ar ? 'خدمة' : 'Service' }}</option>
                    <option value="request">{{ $ar ? 'طلب' : 'Request' }}</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>
            <label class="fi-fo-field-label" for="choice-morph-record">{{ $ar ? 'السجل المرتبط' : 'Related record' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="choice-morph-record" data-morph-record>
                    <option value="licence">{{ $services['licence'] }}</option>
                    <option value="permit">{{ $services['permit'] }}</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="Select MultiSelect">
            <label class="fi-fo-field-label" for="choice-search">{{ $choiceCopy['related'] }}</label>
            <div class="fi-select-input" data-choice-combobox data-multiple>
                <button class="fi-select-input-btn" id="choice-search" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="choice-search-menu">
                    <span class="fi-select-input-value" data-choice-value>{{ $services['permit'] }}</span>
                    <x-filament::icon icon="heroicon-m-chevron-down" />
                </button>
                <div class="fi-select-input-menu" hidden>
                    <label class="fi-select-input-search">
                        <span class="fi-sr-only">{{ $choiceCopy['search'] }}</span>
                        <input data-choice-search type="search" placeholder="{{ $choiceCopy['search'] }}" autocomplete="off" />
                    </label>
                    <div id="choice-search-menu" role="listbox" aria-multiselectable="true" aria-label="{{ $choiceCopy['related'] }}">
                        @foreach ($services as $value => $label)
                            <button type="button" class="fi-select-input-option" role="option" tabindex="-1"
                                aria-selected="{{ $value === 'permit' ? 'true' : 'false' }}"
                                data-choice-option="{{ $value }}" data-choice-label="{{ $label }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="ModalTableSelect TableSelect">
            <label class="fi-fo-field-label" for="choice-table">{{ $choiceCopy['table'] }}</label>
            <div class="fi-modal-table-select">
                <span class="fi-fo-field-wrp-helper-text">{{ $choiceCopy['tableHint'] }}</span>
                <x-filament::button type="button" id="choice-table" data-choice-modal-open icon="heroicon-o-table-cells">{{ $choiceCopy['select'] }}</x-filament::button>
                <span id="choice-table-value" class="fi-select-input-value" role="status">
                </span>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="CheckboxList">
            <span class="fi-fo-field-label">{{ $choiceCopy['channels'] }}</span>
            <div class="fi-fo-checkbox-list sample-options" role="group" aria-label="{{ $choiceCopy['channels'] }}">
                <label class="fi-fo-checkbox-list-option">
                    <input type="checkbox" name="choice_channels[]" value="email" checked />
                    <span>{{ $choiceCopy['email'] }}</span>
                </label>
                <label class="fi-fo-checkbox-list-option">
                    <input type="checkbox" name="choice_channels[]" value="sms" />
                    <span>{{ $choiceCopy['sms'] }}</span>
                </label>
                <label class="fi-fo-checkbox-list-option">
                    <input type="checkbox" name="choice_channels[]" value="portal" checked />
                    <span>{{ $choiceCopy['portal'] }}</span>
                </label>
            </div>
        </div>
        <div class="sample-field" data-native="Radio">
            <span class="fi-fo-field-label">{{ $choiceCopy['priority'] }}</span>
            <div class="fi-fo-radio-list sample-options" role="radiogroup" aria-label="{{ $choiceCopy['priority'] }}">
                <label class="fi-fo-radio">
                    <input type="radio" name="choice_priority" value="normal" />
                    <span>{{ $choiceCopy['normal'] }}</span>
                </label>
                <label class="fi-fo-radio">
                    <input type="radio" name="choice_priority" value="high" checked />
                    <span>{{ $choiceCopy['high'] }}</span>
                </label>
                <label class="fi-fo-radio">
                    <input type="radio" name="choice_priority" value="urgent" />
                    <span>{{ $choiceCopy['urgent'] }}</span>
                </label>
            </div>
        </div>
        <div class="sample-field" data-native="ToggleButtons">
            <span class="fi-fo-field-label">{{ $choiceCopy['status'] }}</span>
            <div class="fi-fo-toggle-buttons fi-btn-group" role="group" aria-label="{{ $choiceCopy['status'] }}">
                <button type="button" class="fi-btn fi-btn-group-btn" data-choice-toggle aria-pressed="false">{{ $choiceCopy['draft'] }}</button>
                <button type="button" class="fi-btn fi-btn-group-btn" data-choice-toggle aria-pressed="true">{{ $choiceCopy['review'] }}</button>
                <button type="button" class="fi-btn fi-btn-group-btn" data-choice-toggle aria-pressed="false">{{ $choiceCopy['approved'] }}</button>
            </div>
        </div>
        <div class="sample-field" data-native="Checkbox"><label class="fi-checkbox-list-option"><input type="checkbox" id="choice-consent" checked required /><span>{{ $choiceCopy['consent'] }} <span class="fi-fo-field-label-required-mark" aria-hidden="true">*</span></span></label></div>
        <div class="sample-field" data-native="Toggle">
            <label class="fi-toggle fi-demo-switch fi-toggle-on">
                <input type="checkbox" id="choice-notify" role="switch" checked />
                <span class="fi-toggle-label">{{ $choiceCopy['notify'] }}</span>
                <span class="fi-toggle-track" aria-hidden="true">
                    <span class="fi-toggle-thumb">
                    </span>
                </span>
            </label>
        </div>
        <div class="sample-actions sample-wide">
            <x-filament::button type="button" id="choice-save" icon="heroicon-o-check">{{ $choiceCopy['save'] }}</x-filament::button>
            <span id="choice-status" class="fi-fo-field-wrp-helper-text" role="status" aria-live="polite">
            </span>
        </div>
    </div></div>
    <dialog id="choice-table-dialog" class="fi-modal-window" aria-labelledby="choice-table-title">
        <div class="dialog-head">
            <h3 id="choice-table-title" class="fi-modal-heading">{{ $choiceCopy['table'] }}</h3>
            <button type="button" class="fi-icon-btn" data-choice-modal-close aria-label="{{ $choiceCopy['close'] }}">
                <x-filament::icon icon="heroicon-o-x-mark" />
            </button>
        </div>
        <div class="fi-ta-ctn">
            <table class="fi-ta-table" aria-describedby="choice-table-title">
                <thead>
                    <tr>
                        <th scope="col">{{ $choiceCopy['service'] }}</th>
                        <th scope="col">{{ $choiceCopy['select'] }}</th>
                    </tr>
                </thead>
                <tbody>@foreach ($services as $value => $label)<tr class="fi-ta-row">
                    <td class="fi-ta-cell">{{ $label }}</td>
                    <td class="fi-ta-cell">
                        <button type="button" class="fi-btn fi-color-primary" data-choice-table-option="{{ $value }}">{{ $choiceCopy['select'] }}</button>
                    </td>
                </tr>@endforeach</tbody>
            </table>
        </div>
    </dialog>
</section>
