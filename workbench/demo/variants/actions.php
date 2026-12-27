<?php

declare(strict_types=1);

/**
 * Additional, individually rendered examples for the action and feedback
 * components. The caller provides the current locale as `$ar`.
 *
 * Each entry is [English label, Arabic label, prop overrides]. The demo
 * starts with Examples::props() and applies these overrides with
 * array_replace(), so null deliberately clears an inherited prop.
 *
 * @var bool $ar
 *
 * @return array<string, array<string, array{0: string, 1: string, 2: array<string, mixed>, 3?: string}>>
 */
return [
    'button' => [
        'leading-icon' => ['Leading icon', 'أيقونة في البداية', ['startIcon' => '+']],
        'trailing-icon' => ['Trailing icon', 'أيقونة في النهاية', ['endIcon' => '✓']],
        'directional-icon' => ['Directional icon', 'أيقونة حسب الاتجاه', ['endIcon' => '→', 'iconFlip' => true, 'label' => $ar ? 'التالي' : 'Next']],
        'primary' => ['Primary', 'أساسي', ['variant' => 'primary', 'label' => $ar ? 'تقديم الطلب' : 'Submit application']],
        'secondary' => ['Secondary', 'ثانوي', ['variant' => 'secondary']],
        'outline' => ['Outline', 'بإطار', ['variant' => 'outline']],
        'destructive' => ['Destructive', 'حذف', ['variant' => 'destructive', 'label' => $ar ? 'حذف' : 'Delete']],
        'full-width' => ['Full width', 'بعرض الحاوية', ['fullWidth' => true]],
        'black' => ['Black', 'أسود', ['variant' => 'black']],
        'ghost' => ['Ghost', 'شفاف', ['variant' => 'ghost']],
        'destructive-outline' => ['Destructive outline', 'مخطط تحذيري', ['variant' => 'destructive-outline']],
        'destructive-subtle' => ['Destructive subtle', 'تحذيري خفيف', ['variant' => 'destructive-subtle']],
        'destructive-ghost' => ['Destructive ghost', 'تحذيري شفاف', ['variant' => 'destructive-ghost']],
        'small' => ['Small button', 'زر صغير', ['size' => 'sm']],
        'large' => ['Large button', 'زر كبير', ['size' => 'lg']],
        'icon-add' => ['Icon-only add', 'إضافة بأيقونة فقط', [
            'size' => 'icon',
            'label' => null,
            'startIcon' => '+',
            'aria-label' => $ar ? 'إضافة طلب' : 'Add request',
        ]],
        'icon-add-md' => ['Icon-only add medium', 'إضافة بأيقونة متوسطة', [
            'size' => 'icon-md',
            'label' => null,
            'startIcon' => '+',
            'aria-label' => $ar ? 'إضافة طلب' : 'Add request',
        ]],
        'icon-add-sm' => ['Icon-only add small', 'إضافة بأيقونة صغيرة', [
            'size' => 'icon-sm',
            'label' => null,
            'startIcon' => '+',
            'aria-label' => $ar ? 'إضافة طلب' : 'Add request',
        ]],
        'icon-add-xs' => ['Icon-only add extra small', 'إضافة بأيقونة صغيرة جداً', [
            'size' => 'icon-xs',
            'label' => null,
            'startIcon' => '+',
            'aria-label' => $ar ? 'إضافة طلب' : 'Add request',
        ]],
        'loading' => ['Loading', 'جارٍ التحميل', [
            'loading' => true,
            'label' => $ar ? 'جارٍ الحفظ' : 'Saving',
        ]],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
        'on-color-dark-surface' => ['On-color dark surface', 'على خلفية داكنة', [
            'onColor' => true,
            'variant' => 'primary',
            'label' => $ar ? 'إرسال الطلب' : 'Submit request',
        ]],
    ],

    'content-switcher' => [
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'on-color-dark-surface' => ['On-color dark surface', 'على خلفية داكنة', ['onColor' => true]],
        'vertical' => ['Vertical orientation', 'اتجاه رأسي', ['orientation' => 'vertical']],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
        'no-roving-focus' => ['Static tab order', 'ترتيب تركيز ثابت', ['rovingFocus' => false]],
        'no-loop' => ['No keyboard loop', 'تنقل بلا التفاف', ['loop' => false]],
        'selected-jeddah' => ['Jeddah selected', 'تحديد جدة', ['defaultValue' => 'jeddah']],
    ],

    'empty-state' => [
        'search' => ['No search results', 'لا توجد نتائج بحث', [
            'variant' => 'search',
            'title' => $ar ? 'لا توجد نتائج' : 'No results found',
            'description' => $ar ? 'جرّب كلمة بحث أخرى أو امسح عوامل التصفية.' : 'Try a different search term or clear your filters.',
        ]],
        'error' => ['Error state', 'حالة خطأ', [
            'variant' => 'error',
            'title' => $ar ? 'تعذر تحميل الطلبات' : 'Could not load applications',
            'description' => $ar ? 'حاول مرة أخرى أو تواصل مع الدعم.' : 'Try again or contact support.',
        ]],
        'success' => ['Success state', 'حالة نجاح', [
            'variant' => 'success',
            'title' => $ar ? 'اكتملت جميع المهام' : 'You are all caught up',
            'description' => $ar ? 'لا توجد مهام معلقة حالياً.' : 'There are no pending tasks right now.',
        ]],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'without-media' => ['Without media', 'بدون صورة', ['icon' => false]],
    ],

    'floating-button' => [
        'directional-icon' => ['Directional icon', 'أيقونة حسب الاتجاه', ['icon' => '→', 'iconFlip' => true, 'label' => $ar ? 'التالي' : 'Next']],
        'secondary' => ['Secondary', 'ثانوي', ['variant' => 'secondary']],
        'black' => ['Black', 'أسود', ['variant' => 'black']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'icon-only' => ['Icon-only', 'أيقونة فقط', [
            'label' => null,
            'icon' => '+',
            'aria-label' => $ar ? 'إضافة طلب' : 'Add request',
        ]],
        'on-color-dark-surface' => ['On-color dark surface', 'على خلفية داكنة', [
            'onColor' => true,
            'label' => null,
            'icon' => '+',
            'aria-label' => $ar ? 'إضافة طلب' : 'Add request',
        ]],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
    ],

    'inline-alert' => [
        'polite' => ['Polite announcement', 'إعلان غير مقاطع', ['live' => 'polite']],
        'neutral' => ['Neutral', 'محايد', ['type' => 'neutral']],
        'info' => ['Information', 'معلومات', ['type' => 'info']],
        'warning' => ['Warning', 'تحذير', ['type' => 'warning']],
        'destructive' => ['Destructive', 'تحذيري', ['type' => 'destructive']],
        'color-appearance' => ['Color appearance', 'مظهر ملوّن', ['appearance' => 'color']],
        'dismissible' => ['Dismissible', 'قابل للإغلاق', [
            'dismissible' => true,
            'closeLabel' => $ar ? 'إغلاق التنبيه' : 'Dismiss alert',
        ]],
        'assertive' => ['Assertive announcement', 'إعلان عاجل', ['live' => 'assertive', 'type' => 'warning']],
    ],

    'link' => [
        'leading-icon' => ['Leading icon', 'أيقونة في البداية', ['startIcon' => '+']],
        'trailing-icon' => ['Directional icon at end', 'أيقونة في النهاية حسب الاتجاه', ['endIcon' => '→', 'iconFlip' => true]],
        'neutral' => ['Neutral', 'محايد', ['tone' => 'neutral']],
        'on-color-dark-surface' => ['On-color dark surface', 'على خلفية داكنة', ['tone' => 'onColor']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'inline' => ['Inline', 'ضمن النص', ['inline' => true]],
        'external' => ['External', 'خارجي', [
            'external' => true,
            'href' => '#external-service',
            'label' => $ar ? 'فتح الخدمة الخارجية' : 'Open external service',
        ]],
        'external-without-icon' => ['External without icon', 'خارجي بدون أيقونة', [
            'external' => true,
            'externalIcon' => false,
            'href' => '#external-service',
            'label' => $ar ? 'فتح الخدمة الخارجية' : 'Open external service',
        ]],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
    ],

    'notification' => [
        'neutral' => ['Neutral', 'محايد', ['type' => 'neutral']],
        'polite' => ['Polite announcement', 'إعلان غير مقاطع', ['live' => 'polite']],
        'info' => ['Information', 'معلومات', ['type' => 'info']],
        'warning' => ['Warning', 'تحذير', ['type' => 'warning']],
        'critical' => ['Critical', 'حرج', ['type' => 'critical']],
        'dismissible' => ['Dismissible', 'قابل للإغلاق', [
            'dismissible' => true,
            'closeLabel' => $ar ? 'إغلاق الإشعار' : 'Dismiss notification',
        ]],
        'assertive' => ['Assertive announcement', 'إعلان عاجل', ['live' => 'assertive', 'type' => 'warning']],
    ],

    'notification-toast' => [
        'top-center' => ['Top center', 'أعلى المنتصف', ['position' => 'top-center']],
        'bottom-center' => ['Bottom center', 'أسفل المنتصف', ['position' => 'bottom-center']],
        'timed' => ['Dismiss after 8 seconds', 'إغلاق بعد ٨ ثوانٍ', ['duration' => 8000]],
        'default-tone' => ['Default tone', 'اللون الافتراضي', ['variant' => 'default']],
        'top-start' => ['Top start', 'أعلى جهة البداية', ['position' => 'top-start']],
        'no-icon' => ['Without icon', 'من دون أيقونة', ['hideIcon' => true]],
        'no-close' => ['Without close button', 'من دون زر الإغلاق', ['closeButton' => false]],
        'swipe-left' => ['Swipe left', 'السحب لليسار', ['swipeDirection' => 'left']],
        'swipe-right' => ['Swipe right', 'السحب لليمين', ['swipeDirection' => 'right']],
        'swipe-up' => ['Swipe up', 'السحب للأعلى', ['swipeDirection' => 'up']],
        'swipe-down' => ['Swipe down', 'السحب للأسفل', ['swipeDirection' => 'down', 'position' => 'top-start']],
        'info-persistent' => ['Persistent information toast', 'إشعار معلومات ثابت', [
            'variant' => 'info',
            'containerized' => true,
            'duration' => 0,
        ]],
        'success-persistent' => ['Persistent success toast', 'إشعار نجاح ثابت', [
            'variant' => 'success',
            'title' => $ar ? 'تم إرسال الطلب' : 'Application submitted',
            'containerized' => true,
            'duration' => 0,
        ]],
        'warning-persistent' => ['Persistent warning toast', 'إشعار تحذير ثابت', [
            'variant' => 'warning',
            'containerized' => true,
            'duration' => 0,
        ]],
        'destructive-persistent' => ['Persistent destructive toast', 'إشعار تحذيري ثابت', [
            'variant' => 'destructive',
            'containerized' => true,
            'duration' => 0,
        ]],
        'top-end-persistent' => ['Top-end persistent toast', 'إشعار ثابت أعلى جهة النهاية', [
            'position' => 'top-end',
            'containerized' => true,
            'duration' => 0,
        ]],
        'bottom-start-persistent' => ['Bottom-start persistent toast', 'إشعار ثابت أسفل جهة البداية', [
            'position' => 'bottom-start',
            'containerized' => true,
            'duration' => 0,
        ]],
    ],

    'progress' => [
        'unlabeled-value' => ['Hide percentage', 'إخفاء النسبة', ['size' => 'lg', 'showValue' => false]],
        'required' => ['Required', 'مطلوب', ['required' => true]],
        'segmented' => ['Segmented circle', 'دائرة مجزّأة', ['circular' => true, 'segments' => 10, 'size' => 'lg', 'value' => 70]],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'extra-large' => ['Extra large', 'كبير جداً', ['size' => 'xl']],
        'two-extra-large' => ['Two extra large', 'كبير جداً جداً', ['size' => '2xl']],
        'neutral' => ['Neutral', 'محايد', ['variant' => 'neutral']],
        'success' => ['Success', 'نجاح', ['state' => 'success', 'value' => 100]],
        'error' => ['Error', 'خطأ', ['state' => 'error', 'value' => 0]],
        'indeterminate' => ['Indeterminate', 'غير محدد', ['value' => null]],
        'circular' => ['Circular', 'دائري', [
            'value' => 72,
            'description' => $ar ? 'مكتمل' : 'Complete',
            'label' => $ar ? 'نسبة الإنجاز' : 'Completion progress',
        ], 'circular-progress'],
    ],

    'skeleton' => [
        'circle' => ['Circle', 'دائرة', ['shape' => 'circle', 'width' => 48, 'height' => 48]],
        'square' => ['Square', 'مربع', ['shape' => 'square', 'width' => 96, 'height' => 96]],
        'rectangle' => ['Rectangle', 'مستطيل', ['shape' => 'rectangle', 'width' => 240, 'height' => 96]],
        'no-animation' => ['No animation', 'بدون حركة', ['animation' => 'none']],
        'full-width' => ['Full width', 'بعرض كامل', ['width' => '100%']],
    ],

    'spinner' => [
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'extra-large' => ['Extra large', 'كبير جداً', ['size' => 'xl']],
        'primary' => ['Primary tone', 'لون أساسي', ['tone' => 'primary']],
        'neutral' => ['Neutral tone', 'لون محايد', ['tone' => 'neutral']],
        'on-color-dark-surface' => ['On-color dark surface', 'على خلفية داكنة', ['tone' => 'onColor']],
    ],

    'toggle' => [
        'outline' => ['Outline', 'مخطط', ['variant' => 'outline']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'pressed' => ['Pressed', 'مفعّل', ['defaultPressed' => true]],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
    ],

    'tooltip' => [
        'help-icon' => ['Help icon', 'أيقونة المساعدة', [
            'label' => $ar ? 'المساعدة' : 'Help',
            'text' => $ar ? 'تجِد رقم الطلب في رسالة التأكيد.' : 'Find the reference number in the confirmation email.',
        ], 'help-icon'],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
        'trigger-only' => ['Trigger hover only', 'التمرير على المشغّل فقط', ['disableHoverableContent' => true]],
        'instant' => ['No delay', 'دون تأخير', ['delayDuration' => 0]],
        'inverted' => ['Inverted', 'معكوس', ['inverted' => true]],
        'without-arrow' => ['Without arrow', 'بدون سهم', ['arrow' => false]],
        'side-right' => ['Right side', 'الجانب الأيمن', ['side' => 'right']],
        'side-bottom' => ['Bottom side', 'الجانب السفلي', ['side' => 'bottom']],
        'side-left' => ['Left side', 'الجانب الأيسر', ['side' => 'left']],
        'align-start' => ['Start aligned', 'محاذاة البداية', ['align' => 'start']],
        'align-end' => ['End aligned', 'محاذاة النهاية', ['align' => 'end']],
        'with-icon' => ['With icon', 'مع أيقونة', [
            'icon' => true,
            'title' => $ar ? 'رقم الهوية الوطنية' : 'National ID',
        ]],
    ],
];
