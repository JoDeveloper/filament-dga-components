<?php

declare(strict_types=1);

/*
 * Form-input variants for the portable demo.
 *
 * The file is required while the builder has an `$ar` flag in scope. Labels
 * stay bilingual so the selector can be translated without rebuilding the
 * inventory. Prop values use the active locale for visible field copy.
 */

$copy = static fn (string $english, string $arabic): string => $ar ? $arabic : $english;
$option = static fn (string $english, string $arabic, array $props = []): array => [$english, $arabic, $props];
$error = $copy('This field needs attention.', 'يحتاج هذا الحقل إلى المراجعة.');
$required = $copy('This field is required.', 'هذا الحقل مطلوب.');
$helper = $copy('Use the format shown in the example.', 'استخدم الصيغة الموضحة في المثال.');
$options = [
    'riyadh' => $copy('Riyadh', 'الرياض'),
    'jeddah' => $copy('Jeddah', 'جدة'),
    'dammam' => $copy('Dammam', 'الدمام'),
];

return [
    'checkbox' => [
        'neutral' => $option('Neutral', 'محايد', ['variant' => 'neutral']),
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'extra-small' => $option('Extra small', 'صغير جدًا', ['size' => 'xs']),
        'checked' => $option('Checked', 'محدد', ['checked' => true]),
        'indeterminate' => $option('Indeterminate', 'غير محدد بالكامل', ['indeterminate' => true]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'checked' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'checked' => true]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
        'helper' => $option('Helper text', 'نص مساعد', ['helperText' => $helper]),
    ],

    'chip' => [
        'neutral' => $option('Neutral', 'محايد', ['variant' => 'neutral']),
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'large' => $option('Large', 'كبير', ['size' => 'lg']),
        'rounded' => $option('Rounded', 'مستدير', ['rounded' => true]),
        'on-color' => $option('On color', 'فوق اللون', ['onColor' => true]),
        'selected' => $option('Selected', 'محدد', ['selected' => true]),
        'selected-rounded' => $option('Selected rounded', 'محدد ومستدير', ['selected' => true, 'rounded' => true]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
    ],

    'date-picker' => [
        'medium' => $option('Medium', 'متوسط', ['size' => 'md']),
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'hijri' => $option('Hijri calendar', 'التقويم الهجري', ['defaultCalendar' => 'hijri']),
        'secondary-calendar' => $option('Secondary calendar', 'تقويم ثانوي', ['showSecondaryCalendar' => true]),
        'fixed-gregorian' => $option('Fixed Gregorian', 'ميلادي ثابت', ['calendar' => 'gregorian', 'showCalendarToggle' => false]),
        'custom-calendar-labels' => $option('Custom calendar labels', 'تسميات تقويم مخصصة', ['calendarLabels' => ['gregorian' => $copy('Solar', 'التقويم الميلادي'), 'hijri' => $copy('Lunar', 'التقويم الهجري')]]),
        'bounded' => $option('Bounded dates', 'نطاق تواريخ', [
            'value' => '2026-06-15',
            'minValue' => '2026-01-01',
            'maxValue' => '2026-12-31',
        ]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => '2026-06-15']),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'date-range-picker' => [
        'medium' => $option('Medium', 'متوسط', ['size' => 'md']),
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'hijri' => $option('Hijri calendar', 'التقويم الهجري', ['defaultCalendar' => 'hijri']),
        'secondary-calendar' => $option('Secondary calendar', 'تقويم ثانوي', ['showSecondaryCalendar' => true]),
        'fixed-gregorian' => $option('Fixed Gregorian', 'ميلادي ثابت', ['calendar' => 'gregorian', 'showCalendarToggle' => false]),
        'custom-calendar-labels' => $option('Custom calendar labels', 'تسميات تقويم مخصصة', ['calendarLabels' => ['gregorian' => $copy('Solar', 'التقويم الميلادي'), 'hijri' => $copy('Lunar', 'التقويم الهجري')]]),
        'bounded' => $option('Bounded dates', 'نطاق تواريخ', [
            'value' => ['from' => '2026-06-01', 'to' => '2026-06-15'],
            'minValue' => '2026-01-01',
            'maxValue' => '2026-12-31',
        ]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => ['from' => '2026-06-01', 'to' => '2026-06-15']]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'dropdown' => [
        'medium' => $option('Medium', 'متوسط', ['size' => 'md']),
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'searchable' => $option('Searchable', 'قابل للبحث', ['searchable' => true, 'searchPlaceholder' => $copy('Search cities', 'ابحث عن المدن')]),
        'multiple' => $option('Multiple selection', 'اختيار متعدد', ['multiple' => true, 'value' => ['riyadh', 'jeddah']]),
        'disabled-option' => $option('Disabled option', 'خيار معطّل', ['options' => [...$options, 'dammam' => ['label' => $options['dammam'], 'disabled' => true]]]),
        'empty-results' => $option('Empty results', 'نتائج فارغة', ['searchable' => true, 'options' => [], 'emptyMessage' => $copy('No cities found.', 'لم تُعثر على مدن.')]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => 'riyadh']),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'optional' => $option('Optional', 'اختياري', ['required' => false]),
    ],

    'field' => [
        'helper-message' => ['Helper message', 'نص إرشادي', [
            'message' => $ar ? 'اكتب اسمك كما يظهر في الهوية.' : 'Use the name on your ID.',
        ], 'field-message'],
        'error-message' => ['Error message', 'رسالة خطأ', [
            'variant' => 'error', 'message' => $error, 'icon' => '!',
        ], 'field-message'],
        'optional' => $option('Optional', 'اختياري', ['required' => false]),
        'helper' => $option('Helper text', 'نص مساعد', ['helperText' => $helper]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'error-without-message' => $option('Error without message', 'خطأ بلا رسالة', ['error' => true, 'errorMessage' => null]),
    ],

    'file-upload' => [
        'button' => $option('Button upload', 'رفع بزر', ['variant' => 'button']),
        'single-file' => $option('Single file', 'ملف واحد', ['multiple' => false]),
        'pdf-only' => $option('PDF only', 'ملفات PDF فقط', ['accept' => 'application/pdf']),
        'image-types' => $option('Images only', 'صور فقط', ['accept' => 'image/*', 'multiple' => true]),
        'size-limit' => $option('Size limit', 'حد الحجم', ['maxSize' => 2097152]),
        'file-limit' => $option('File count limit', 'حد عدد الملفات', ['maxFiles' => 3]),
        'uploading' => $option('Uploading', 'جارٍ الرفع', ['files' => [['id' => 'brief-uploading', 'name' => $copy('service-brief.pdf', 'ملخص-الخدمة.pdf'), 'size' => 128000, 'type' => 'application/pdf', 'status' => 'loading']]]),
        'uploaded-success' => $option('Uploaded successfully', 'تم الرفع بنجاح', ['files' => [['id' => 'brief-success', 'name' => $copy('service-brief.pdf', 'ملخص-الخدمة.pdf'), 'size' => 128000, 'type' => 'application/pdf', 'status' => 'success']]]),
        'uploaded-error' => $option('Upload error', 'خطأ في الرفع', ['files' => [['id' => 'brief-error', 'name' => $copy('service-brief.pdf', 'ملخص-الخدمة.pdf'), 'size' => 128000, 'type' => 'application/pdf', 'status' => 'error', 'error' => $copy('Upload failed. Try again.', 'تعذر الرفع. حاول مرة أخرى.')]]]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'input-otp' => [
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'large' => $option('Large', 'كبير', ['size' => 'lg']),
        'short-code' => $option('Four-digit code', 'رمز من أربعة أرقام', ['length' => 4]),
        'grouped' => $option('Grouped code', 'رمز مقسّم', ['length' => 6, 'groupSizes' => [3, 3], 'separator' => '-']),
        'masked' => $option('Masked', 'مخفي', ['mask' => true]),
        'alphanumeric' => $option('Alphanumeric', 'أحرف وأرقام', ['pattern' => '[A-Za-z0-9]*', 'defaultValue' => 'A7K2']),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'defaultValue' => '123456']),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'number-input' => [
        'medium' => $option('Medium', 'متوسط', ['size' => 'md']),
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'subtle-steppers' => $option('Subtle steppers', 'أزرار زيادة خافتة', ['stepperVariant' => 'subtle']),
        'hide-controls' => $option('Hidden controls', 'عناصر تحكم مخفية', ['hideControls' => true]),
        'bounded' => $option('Bounded value', 'قيمة ضمن نطاق', ['min' => 1, 'max' => 10, 'value' => 4]),
        'decimal-step' => $option('Decimal step', 'خطوة عشرية', ['min' => 0, 'max' => 10, 'step' => 0.5, 'value' => 2.5]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'value' => 3]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => 3]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'radio' => [
        'horizontal' => $option('Horizontal', 'أفقي', ['orientation' => 'horizontal']),
        'neutral' => $option('Neutral', 'محايد', ['variant' => 'neutral']),
        'selected' => $option('Selected', 'محدد', ['value' => 'riyadh', 'defaultValue' => 'riyadh', 'checked' => true]),
        'disabled-option' => $option('Disabled option', 'خيار معطّل', ['options' => [...$options, 'dammam' => ['label' => $options['dammam'], 'disabled' => true]]]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => 'riyadh']),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'optional' => $option('Optional', 'اختياري', ['required' => false]),
    ],

    'rating' => [
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'large' => $option('Large', 'كبير', ['size' => 'lg']),
        'whole-stars' => $option('Whole stars', 'نجوم كاملة', ['allowHalf' => false, 'value' => 4]),
        'brand-tone' => $option('Brand tone', 'لون الهوية', ['tone' => 'brand']),
        'ten-stars' => $option('Ten stars', 'عشر نجوم', ['max' => 10, 'value' => 7, 'size' => 'sm']),
        'custom-value-text' => $option('Custom value text', 'نص قيمة مخصص', ['formatValueText' => $copy(':value of :max', ':value من :max'), 'value' => 4]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'value' => 3]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => 4]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'search-box' => [
        'medium' => $option('Medium', 'متوسط', ['size' => 'md']),
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'with-value' => $option('With value', 'بقيمة', ['value' => $copy('License renewal', 'تجديد الرخصة')]),
        'without-clear' => $option('Without clear button', 'دون زر مسح', ['clearable' => false]),
        'voice-search' => $option('Voice search', 'بحث صوتي', ['voiceSearch' => true]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => $copy('License renewal', 'تجديد الرخصة')]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
    ],

    'select' => [
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'searchable' => $option('Searchable', 'قابل للبحث', ['searchable' => true, 'searchPlaceholder' => $copy('Search cities', 'ابحث عن المدن')]),
        'multiple' => $option('Multiple selection', 'اختيار متعدد', ['multiple' => true, 'value' => ['riyadh', 'jeddah']]),
        'selected' => $option('Selected', 'محدد', ['value' => 'riyadh']),
        'empty-option' => $option('Empty option', 'خيار فارغ', ['emptyOption' => $copy('All cities', 'كل المدن'), 'value' => '']),
        'disabled-option' => $option('Disabled option', 'خيار معطّل', ['options' => [...$options, 'dammam' => ['label' => $options['dammam'], 'disabled' => true]]]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => 'riyadh']),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'optional' => $option('Optional', 'اختياري', ['required' => false]),
    ],

    'slider' => [
        'stepped' => ['Steps of ten', 'خطوات من عشر وحدات', ['step' => 10, 'value' => 60]],
        'ltr' => ['Left to right', 'من اليسار إلى اليمين', ['dir' => 'ltr']],
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'hide-value' => $option('Hide value', 'إخفاء القيمة', ['showValue' => false]),
        'range' => $option('Range', 'نطاق', ['value' => [25, 70], 'thumbLabels' => [$copy('Minimum', 'الأدنى'), $copy('Maximum', 'الأقصى')]]),
        'vertical' => $option('Vertical', 'عمودي', ['orientation' => 'vertical']),
        'rtl' => $option('RTL direction', 'اتجاه من اليمين إلى اليسار', ['dir' => 'rtl']),
        'inverted' => $option('Inverted', 'معكوس', ['inverted' => true]),
        'preserve-order' => $option('Preserve thumb order', 'الحفاظ على ترتيب المقابض', ['value' => [25, 70], 'preserveThumbOrder' => true]),
        'minimum-spacing' => $option('Minimum spacing', 'مسافة دنيا', ['value' => [25, 70], 'minStepsBetweenThumbs' => 10]),
        'center-alignment' => $option('Centered thumbs', 'مقابض متمركزة', ['thumbAlignment' => 'center']),
        'edge-alignment' => $option('Edge thumbs', 'مقابض على الحافة', ['thumbAlignment' => 'edge']),
        'formatted-value' => $option('Formatted value', 'قيمة منسقة', ['showValue' => true, 'formatValue' => ':value%']),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'value' => 40]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => 40]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
    ],

    'switch' => [
        'checked' => $option('Checked', 'محدد', ['checked' => true]),
        'label-start' => $option('Label at start', 'التسمية في البداية', ['labelPosition' => 'start']),
        'check-icon' => $option('Check icon', 'أيقونة تحقق', ['checkIcon' => true, 'checked' => true]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'checked' => true]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
        'helper' => $option('Helper text', 'نص مساعد', ['helperText' => $helper]),
    ],

    'tag-input' => [
        'primary-chips' => ['Primary chips', 'وسوم بلون أساسي', ['chipVariant' => 'primary']],
        'default-chips' => ['Default tone chips', 'وسوم بلون افتراضي', ['chipVariant' => 'default']],
        'success-chips' => ['Success chips', 'وسوم بلون نجاح', ['chipVariant' => 'success']],
        'warning-chips' => ['Warning chips', 'وسوم بلون تحذير', ['chipVariant' => 'warning']],
        'info-chips' => ['Information chips', 'وسوم بلون معلومات', ['chipVariant' => 'info']],
        'on-color-chips' => ['On color chips', 'وسوم بلون على خلفية داكنة', ['chipVariant' => 'on-color']],
        'primary-subtle-chips' => ['Primary subtle chips', 'وسوم بلون أساسي خافت', ['chipVariant' => 'primary-subtle']],
        'success-subtle-chips' => ['Success subtle chips', 'وسوم بلون نجاح خافت', ['chipVariant' => 'success-subtle']],
        'warning-subtle-chips' => ['Warning subtle chips', 'وسوم بلون تحذير خافت', ['chipVariant' => 'warning-subtle']],
        'info-subtle-chips' => ['Information subtle chips', 'وسوم بلون معلومات خافت', ['chipVariant' => 'info-subtle']],
        'secondary-subtle-chips' => ['Secondary subtle chips', 'وسوم بلون ثانوي خافت', ['chipVariant' => 'secondary-subtle']],
        'destructive-subtle-chips' => ['Destructive subtle chips', 'وسوم بلون تحذيري خافت', ['chipVariant' => 'destructive-subtle']],
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'large' => $option('Large', 'كبير', ['size' => 'lg']),
        'existing-tags' => $option('Existing tags', 'وسوم موجودة', ['value' => array_values($options)]),
        'max-tags' => $option('Maximum tags', 'الحد الأقصى للوسوم', ['max' => 3, 'value' => [$options['riyadh'], $options['jeddah']]]),
        'allow-duplicates' => $option('Allow duplicates', 'السماح بالتكرار', ['allowDuplicates' => true, 'value' => [$options['riyadh'], $options['riyadh']]]),
        'case-sensitive' => $option('Case sensitive', 'حساس لحالة الأحرف', ['caseSensitive' => true]),
        'outline-chips' => $option('Outline chips', 'وسوم بإطار', ['chipVariant' => 'outline']),
        'destructive-chips' => $option('Destructive chips', 'وسوم تحذيرية', ['chipVariant' => 'destructive']),
        'custom-delimiters' => $option('Custom delimiters', 'فواصل مخصصة', ['delimiters' => [',', ';', '|']]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'value' => [$options['riyadh']]]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => [$options['riyadh']]]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'required' => $option('Required', 'مطلوب', ['required' => true]),
    ],

    'text-input' => [
        'medium' => $option('Medium', 'متوسط', ['size' => 'md']),
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'with-value' => $option('With value', 'بقيمة', ['value' => $copy('Applicant name', 'اسم المستفيد')]),
        'password' => $option('Password', 'كلمة مرور', ['type' => 'password', 'value' => 'sample-password']),
        'prefix' => $option('Prefix', 'بادئة', ['startAdornment' => 'ID']),
        'suffix' => $option('Suffix', 'لاحقة', ['endAdornment' => $copy('SAR', 'ر.س')]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'value' => $copy('Applicant name', 'اسم المستفيد')]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => $copy('Applicant name', 'اسم المستفيد')]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'optional' => $option('Optional', 'اختياري', ['required' => false]),
    ],

    'textarea' => [
        'filled-lighter' => $option('Filled light', 'ممتلئ فاتح', ['variant' => 'filled-lighter']),
        'filled-darker' => $option('Filled dark', 'ممتلئ داكن', ['variant' => 'filled-darker']),
        'resize-none' => $option('Fixed height', 'ارتفاع ثابت', ['resize' => 'none']),
        'more-rows' => $option('More rows', 'صفوف أكثر', ['rows' => 6]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'readonly' => $option('Read only', 'للقراءة فقط', ['readOnly' => true, 'value' => $copy('Request details', 'تفاصيل الطلب')]),
        'error' => $option('Error', 'خطأ', ['error' => true, 'errorMessage' => $error]),
        'optional' => $option('Optional', 'اختياري', ['required' => false]),
        'helper' => $option('Helper text', 'نص مساعد', ['helperText' => $helper]),
    ],
];
