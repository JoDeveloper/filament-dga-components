@php
    $fieldCopy = $ar ? [
        'title' => 'حقول Filament الأصلية',
        'description' => 'حقول الإدخال والحالات التي يستخدمها Filament في النماذج اليومية.',
        'text' => 'الاسم الكامل', 'textPlaceholder' => 'اكتب اسم المستفيد',
        'email' => 'البريد الإلكتروني', 'emailPlaceholder' => 'name@example.sa',
        'password' => 'كلمة المرور', 'passwordPlaceholder' => 'أدخل كلمة مرور تجريبية',
        'number' => 'قيمة المعاملة', 'numberPlaceholder' => '12500',
        'phone' => 'رقم الجوال', 'phonePlaceholder' => '501234567',
        'url' => 'رابط مرجعي', 'urlPlaceholder' => 'https://example.sa/request/2048',
        'search' => 'بحث سريع', 'searchPlaceholder' => 'ابحث داخل الطلبات',
        'textarea' => 'ملخص الطلب', 'textareaPlaceholder' => 'اكتب وصفًا مختصرًا للخدمة المطلوبة.',
        'date' => 'تاريخ التقديم', 'datetime' => 'موعد المراجعة', 'time' => 'وقت التواصل',
        'color' => 'لون العلامة', 'range' => 'درجة الأولوية',
        'otp' => 'رمز التحقق لمرة واحدة', 'otpHint' => 'أدخل ستة أرقام تجريبية.',
        'file' => 'المرفقات', 'fileHint' => 'PDF أو PNG أو JPG، بحد أقصى 5 ميجابايت.',
        'disabled' => 'حقل للقراءة فقط', 'disabledValue' => 'جاهز للمعاينة', 'clear' => 'مسح', 'validate' => 'تحقق من الإدخالات',
        'textError' => 'أدخل الاسم الكامل.', 'emailError' => 'أدخل بريدًا إلكترونيًا صالحًا.', 'valid' => 'الإدخالات صالحة.', 'invalid' => 'راجع الحقول المميزة.',
    ] : [
        'title' => 'Native Filament form fields',
        'description' => 'The input controls used by Filament in everyday resources.',
        'text' => 'Full name', 'textPlaceholder' => 'Enter the applicant name',
        'email' => 'Email address', 'emailPlaceholder' => 'name@example.sa',
        'password' => 'Password', 'passwordPlaceholder' => 'Enter a sample password',
        'number' => 'Transaction value', 'numberPlaceholder' => '12500',
        'phone' => 'Mobile number', 'phonePlaceholder' => '501234567',
        'url' => 'Reference URL', 'urlPlaceholder' => 'https://example.sa/request/2048',
        'search' => 'Quick search', 'searchPlaceholder' => 'Search requests',
        'textarea' => 'Request summary', 'textareaPlaceholder' => 'Write a short description of the requested service.',
        'date' => 'Submission date', 'datetime' => 'Review appointment', 'time' => 'Contact time',
        'color' => 'Accent colour', 'range' => 'Priority score',
        'otp' => 'One-time verification code', 'otpHint' => 'Enter six sample digits.',
        'file' => 'Attachments', 'fileHint' => 'PDF, PNG or JPG, maximum 5 MB.',
        'disabled' => 'Read-only field', 'disabledValue' => 'Ready for preview', 'clear' => 'Clear', 'validate' => 'Validate inputs',
        'textError' => 'Enter the full name.', 'emailError' => 'Enter a valid email address.', 'valid' => 'Inputs are valid.', 'invalid' => 'Review the highlighted fields.',
    ];
@endphp

<section class="fi-section sample-section" data-page="fields" data-native="Form" aria-labelledby="native-fields-title">
    <div class="fi-section-header">
        <h2 class="fi-section-header-heading" id="native-fields-title">{{ $fieldCopy['title'] }}</h2>
        <p class="fi-section-header-description">{{ $fieldCopy['description'] }}</p>
    </div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field" data-native="TextInput">
            <label class="fi-fo-field-label" for="field-text">{{ $fieldCopy['text'] }} <span class="fi-fo-field-label-required-mark" aria-hidden="true">*</span>
            </label>
            <x-filament::input.wrapper>
                <x-filament::input id="field-text" type="text" name="field_text" :placeholder="$fieldCopy['textPlaceholder']" required autocomplete="name" aria-describedby="field-text-error" />
            </x-filament::input.wrapper>
            <p id="field-text-error" class="fi-fo-field-wrp-error-message" role="alert" hidden></p>
        </div>
        <div class="sample-field" data-native="EmailInput">
            <label class="fi-fo-field-label" for="field-email">{{ $fieldCopy['email'] }} <span class="fi-fo-field-label-required-mark" aria-hidden="true">*</span>
            </label>
            <x-filament::input.wrapper>
                <x-filament::input id="field-email" type="email" name="field_email" :placeholder="$fieldCopy['emailPlaceholder']" required autocomplete="email" aria-describedby="field-email-error" />
            </x-filament::input.wrapper>
            <p id="field-email-error" class="fi-fo-field-wrp-error-message" role="alert" hidden></p>
        </div>
        <div class="sample-field" data-native="PasswordInput">
            <label class="fi-fo-field-label" for="field-password">{{ $fieldCopy['password'] }}</label>
            <x-filament::input.wrapper>
                <x-filament::input id="field-password" type="password" name="field_password" :placeholder="$fieldCopy['passwordPlaceholder']" autocomplete="new-password" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="TextInput.number">
            <label class="fi-fo-field-label" for="field-number">{{ $fieldCopy['number'] }}</label>
            <x-filament::input.wrapper prefix="SAR">
                <x-filament::input id="field-number" type="number" name="field_number" min="0" step="100" :placeholder="$fieldCopy['numberPlaceholder']" inputmode="decimal" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="TextInput.tel">
            <label class="fi-fo-field-label" for="field-phone">{{ $fieldCopy['phone'] }}</label>
            <x-filament::input.wrapper prefix="+966">
                <x-filament::input id="field-phone" type="tel" name="field_phone" :placeholder="$fieldCopy['phonePlaceholder']" inputmode="tel" autocomplete="tel" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="TextInput.url">
            <label class="fi-fo-field-label" for="field-url">{{ $fieldCopy['url'] }}</label>
            <x-filament::input.wrapper suffix-icon="heroicon-o-arrow-top-right-on-square">
                <x-filament::input id="field-url" type="url" name="field_url" :placeholder="$fieldCopy['urlPlaceholder']" inputmode="url" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="TextInput.search">
            <label class="fi-fo-field-label" for="field-search">{{ $fieldCopy['search'] }}</label>
            <x-filament::input.wrapper suffix-icon="heroicon-o-magnifying-glass">
                <x-filament::input id="field-search" type="search" name="field_search" :placeholder="$fieldCopy['searchPlaceholder']" autocomplete="off" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field sample-wide" data-native="Textarea">
            <label class="fi-fo-field-label" for="field-textarea">{{ $fieldCopy['textarea'] }}</label>
            <x-filament::input.wrapper><textarea id="field-textarea" class="fi-fo-textarea" name="field_textarea" rows="3" maxlength="300" placeholder="{{ $fieldCopy['textareaPlaceholder'] }}"></textarea></x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="DatePicker">
            <label class="fi-fo-field-label" for="field-date">{{ $fieldCopy['date'] }}</label>
            <x-filament::input.wrapper suffix-icon="heroicon-o-calendar-days">
                <x-filament::input id="field-date" type="date" name="field_date" value="2026-12-27" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="DateTimePicker">
            <label class="fi-fo-field-label" for="field-datetime">{{ $fieldCopy['datetime'] }}</label>
            <x-filament::input.wrapper suffix-icon="heroicon-o-calendar-days">
                <x-filament::input id="field-datetime" type="datetime-local" name="field_datetime" value="2026-12-29T10:30" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="TimePicker">
            <label class="fi-fo-field-label" for="field-time">{{ $fieldCopy['time'] }}</label>
            <x-filament::input.wrapper suffix-icon="heroicon-o-clock">
                <x-filament::input id="field-time" type="time" name="field_time" value="10:30" />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="ColorPicker">
            <label class="fi-fo-field-label" for="field-color">{{ $fieldCopy['color'] }}</label>
            <div class="fi-input-wrp fi-fo-color-picker-wrp">
                <input id="field-color" class="fi-fo-color-picker-input" type="color" name="field_color" value="#116B46" aria-describedby="field-color-value" />
                <output id="field-color-value" class="fi-fo-color-picker-value" for="field-color">#116B46</output>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="Slider">
            <label class="fi-fo-field-label" for="field-range">{{ $fieldCopy['range'] }}</label>
            <div class="fi-fo-slider fi-fo-slider-wrp">
                <input id="field-range" type="range" name="field_range" min="0" max="100" step="5" value="75" aria-describedby="field-range-value" />
                <output id="field-range-value" for="field-range">75</output>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="Slider.vertical">
            <label class="fi-fo-field-label" for="field-range-vertical">{{ $ar ? 'النطاق العمودي' : 'Vertical range' }}</label>
            <div class="fi-fo-slider fi-fo-slider-vertical">
                <input id="field-range-vertical" type="range" name="field_range_vertical" min="0" max="100" step="10" value="60" aria-label="{{ $ar ? 'النطاق العمودي' : 'Vertical range' }}" />
                <output id="field-range-vertical-value" for="field-range-vertical">60</output>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="OneTimeCodeInput">
            <label class="fi-fo-field-label" for="field-otp-1">{{ $fieldCopy['otp'] }}</label>
            <div class="fi-one-time-code-input-ctn" role="group" aria-label="{{ $fieldCopy['otp'] }}" dir="ltr">@for ($i = 1; $i <= 6; $i++)<input id="field-otp-{{ $i }}" class="fi-one-time-code-input-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="{{ $fieldCopy['otp'] }} {{ $i }}" />@endfor</div>
            <p class="fi-fo-field-wrp-helper-text">{{ $fieldCopy['otpHint'] }}</p>
        </div>
        <div class="sample-field sample-wide" data-native="FileUpload">
            <label class="fi-fo-field-label" for="field-file">{{ $fieldCopy['file'] }}</label>
            <div class="fi-fo-file-upload fi-fo-file-upload-input-ctn">
                <label class="fi-fo-file-upload-dropzone" for="field-file">
                    <x-filament::icon icon="heroicon-o-arrow-up-tray" />
                    <span id="field-file-label">{{ $fieldCopy['fileHint'] }}</span>
                </label>
                <input id="field-file" class="fi-fo-file-upload-input" type="file" name="field_file" accept="application/pdf,image/png,image/jpeg" multiple />
            </div>
        </div>
        <div class="sample-field" data-native="TextInput.disabled">
            <label class="fi-fo-field-label" for="field-disabled">{{ $fieldCopy['disabled'] }}</label>
            <x-filament::input.wrapper>
                <x-filament::input id="field-disabled" type="text" name="field_disabled" :value="$fieldCopy['disabledValue']" disabled />
            </x-filament::input.wrapper>
        </div>
        <div class="sample-field" data-native="ViewField">
            <span class="fi-fo-field-label">{{ $ar ? 'عرض مخصص' : 'Custom view field' }}</span>
            <div class="fi-sc-view-field">
                <strong>{{ $ar ? 'طلب جاهز للمراجعة' : 'Request ready for review' }}</strong>
                <span class="fi-fo-field-wrp-helper-text">{{ $ar ? 'عرض للقراءة فقط داخل Schema.' : 'Read-only content rendered inside a Schema.' }}</span>
            </div>
        </div>
        <div class="sample-actions sample-wide">
            <x-filament::button type="button" id="field-validate" icon="heroicon-o-check-circle">{{ $fieldCopy['validate'] }}</x-filament::button>
            <x-filament::button type="button" id="field-clear" color="gray" icon="heroicon-o-arrow-path">{{ $fieldCopy['clear'] }}</x-filament::button>
            <span id="field-status" class="fi-fo-field-wrp-helper-text" role="status" aria-live="polite">
            </span>
        </div>
    </div></div>
</section>

<section class="fi-section sample-section" aria-labelledby="custom-field-heading">
    <div class="fi-section-header">
        <h2 id="custom-field-heading" class="fi-section-header-heading">{{ $ar ? 'حقول مخصّصة' : 'Custom fields' }}</h2>
        <p class="fi-section-header-description">
            {{ $ar ? 'تحدّد التطبيقات شكل هذه الحقول. تحاكي الأمثلة التحديثات محليًا دون طلبات Livewire.' : 'Your app supplies the interface for these fields. These examples simulate updates locally without Livewire requests.' }}
        </p>
    </div>
    <div class="fi-section-content-ctn">
        <div class="fi-section-content sample-grid">
            <div class="sample-field" data-native="JsField">
                <label for="field-duration">{{ $ar ? 'مدة الخدمة بالأيام' : 'Service duration in days' }} · <bdi>JsField</bdi></label>
                <x-filament::input.wrapper>
                    <x-filament::input type="number" min="1" max="30" id="field-duration" value="3" />
                </x-filament::input.wrapper>
                <output for="field-duration" id="field-hours"></output>
            </div>
            <div class="sample-field" data-native="LivewireField">
                <label for="field-lookup">{{ $ar ? 'البحث عن طلب' : 'Request lookup' }} · <bdi>LivewireField</bdi></label>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="field-lookup">
                        @foreach ($rows as $row)
                            <option value="{{ $row['id'] }}" data-service="{{ $row['service'] }}">{{ $row['id'] }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
                <output for="field-lookup" id="field-result"></output>
            </div>
            <div class="sample-field sample-wide" data-native="Hidden">
                <input type="hidden" id="field-request-id" value="2048">
                <span>{{ $ar ? 'قيمة الحقل المخفي بعد اختيار الطلب' : 'Hidden field value after selecting a request' }}</span>
                <code dir="ltr">request_id = <output id="field-state" for="field-lookup"></output></code>
            </div>
        </div>
    </div>
</section>
