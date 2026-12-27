<?php

declare(strict_types=1);

/*
 * This file is required by the demo variant method, where `$ar` is already in
 * scope. Each value is [English label, Arabic label, property overrides].
 * The third item is deliberately data-only so it can be serialized into the
 * standalone demo. The caller applies it with array_replace() to the normal
 * Examples::props() payload.
 */

$text = static fn (string $english, string $arabic): string => $ar ? $arabic : $english;
$items = static fn (array $english, array $arabic): array => $ar ? $arabic : $english;
$option = static fn (string $english, string $arabic, array $props = []): array => [$english, $arabic, $props];

$accordionItems = $items(
    [
        ['label' => 'Personal information', 'value' => 'personal', 'content' => 'Name, date of birth, and national ID number.'],
        ['label' => 'Contact details', 'value' => 'contact', 'content' => 'Email, mobile number, and mailing address.'],
        ['label' => 'Attachments', 'value' => 'attachments', 'content' => 'Supporting documents for this request.'],
    ],
    [
        ['label' => 'المعلومات الشخصية', 'value' => 'personal', 'content' => 'الاسم وتاريخ الميلاد ورقم الهوية الوطنية.'],
        ['label' => 'بيانات التواصل', 'value' => 'contact', 'content' => 'البريد الإلكتروني ورقم الجوال والعنوان البريدي.'],
        ['label' => 'المرفقات', 'value' => 'attachments', 'content' => 'المستندات الداعمة لهذا الطلب.'],
    ],
);

$breadcrumbCollapsed = $items(
    [
        ['label' => 'Home', 'href' => '#home'],
        ['label' => 'Services', 'href' => '#services'],
        ['label' => 'More', 'items' => [
            ['label' => 'Permits', 'href' => '#permits'],
            ['label' => 'Licences', 'href' => '#licences'],
        ]],
        ['label' => 'Business licence', 'href' => '#licence'],
        ['label' => 'Review request'],
    ],
    [
        ['label' => 'الرئيسية', 'href' => '#home'],
        ['label' => 'الخدمات', 'href' => '#services'],
        ['label' => 'المزيد', 'items' => [
            ['label' => 'التصاريح', 'href' => '#permits'],
            ['label' => 'التراخيص', 'href' => '#licences'],
        ]],
        ['label' => 'رخصة تجارية', 'href' => '#licence'],
        ['label' => 'مراجعة الطلب'],
    ],
);

$carouselItems = $items(
    [
        ['label' => 'National ID renewal', 'content' => 'Renew your national ID online.'],
        ['label' => 'Vehicle registration', 'content' => 'Manage vehicle registration services.'],
        ['label' => 'Business licensing', 'content' => 'Apply for a business licence.'],
    ],
    [
        ['label' => 'تجديد الهوية الوطنية', 'content' => 'جدّد هويتك الوطنية إلكترونياً.'],
        ['label' => 'تسجيل المركبات', 'content' => 'أدر خدمات تسجيل المركبات.'],
        ['label' => 'التراخيص التجارية', 'content' => 'قدّم طلب رخصة تجارية.'],
    ],
);

$progressItems = $items(
    [
        ['label' => 'Your details', 'description' => 'Completed', 'state' => 'completed'],
        ['label' => 'Upload documents', 'description' => 'In progress', 'state' => 'current'],
        ['label' => 'Review', 'description' => 'Not started', 'state' => 'upcoming'],
        ['label' => 'Submit', 'description' => 'Not started', 'state' => 'upcoming'],
    ],
    [
        ['label' => 'بياناتك', 'description' => 'مكتمل', 'state' => 'completed'],
        ['label' => 'رفع المستندات', 'description' => 'قيد التنفيذ', 'state' => 'current'],
        ['label' => 'المراجعة', 'description' => 'لم يبدأ', 'state' => 'upcoming'],
        ['label' => 'الإرسال', 'description' => 'لم يبدأ', 'state' => 'upcoming'],
    ],
);

$tabItems = [
    ['label' => $text('Overview', 'نظرة عامة'), 'content' => $text('A short service summary.', 'ملخص مختصر للخدمة.'), 'value' => 'overview'],
    ['label' => $text('Requirements', 'المتطلبات'), 'content' => $text('Documents and eligibility details.', 'تفاصيل المستندات والأهلية.'), 'value' => 'requirements'],
    ['label' => $text('History', 'السجل'), 'content' => $text('Recent updates for this request.', 'آخر تحديثات هذا الطلب.'), 'value' => 'history'],
];

$overflowTabs = $items(
    [
        ['label' => 'Overview', 'content' => 'Service summary.', 'value' => 'overview'],
        ['label' => 'Requirements', 'content' => 'Required documents.', 'value' => 'requirements'],
        ['label' => 'Eligibility', 'content' => 'Eligibility checks.', 'value' => 'eligibility'],
        ['label' => 'Appointments', 'content' => 'Available appointments.', 'value' => 'appointments'],
        ['label' => 'Attachments', 'content' => 'Uploaded files.', 'value' => 'attachments'],
        ['label' => 'Messages', 'content' => 'Messages from the authority.', 'value' => 'messages'],
        ['label' => 'History', 'content' => 'Request history.', 'value' => 'history'],
    ],
    [
        ['label' => 'نظرة عامة', 'content' => 'ملخص الخدمة.', 'value' => 'overview'],
        ['label' => 'المتطلبات', 'content' => 'المستندات المطلوبة.', 'value' => 'requirements'],
        ['label' => 'الأهلية', 'content' => 'فحوصات الأهلية.', 'value' => 'eligibility'],
        ['label' => 'المواعيد', 'content' => 'المواعيد المتاحة.', 'value' => 'appointments'],
        ['label' => 'المرفقات', 'content' => 'الملفات المرفوعة.', 'value' => 'attachments'],
        ['label' => 'الرسائل', 'content' => 'رسائل الجهة.', 'value' => 'messages'],
        ['label' => 'السجل', 'content' => 'سجل الطلب.', 'value' => 'history'],
    ],
);

$commandItems = $items(
    [
        ['label' => 'Pages', 'items' => [
            ['label' => 'Dashboard', 'value' => 'dashboard', 'keywords' => ['home']],
            ['label' => 'Requests', 'value' => 'requests', 'keywords' => ['applications']],
        ]],
        ['label' => 'Actions', 'items' => [
            ['label' => 'New request', 'value' => 'new-request', 'shortcut' => 'N'],
            ['label' => 'Sign out', 'value' => 'sign-out', 'disabled' => true],
        ]],
    ],
    [
        ['label' => 'الصفحات', 'items' => [
            ['label' => 'لوحة التحكم', 'value' => 'dashboard', 'keywords' => ['الرئيسية']],
            ['label' => 'الطلبات', 'value' => 'requests', 'keywords' => ['المعاملات']],
        ]],
        ['label' => 'الإجراءات', 'items' => [
            ['label' => 'طلب جديد', 'value' => 'new-request', 'shortcut' => 'ن'],
            ['label' => 'تسجيل الخروج', 'value' => 'sign-out', 'disabled' => true],
        ]],
    ],
);

$menuItems = $items(
    [
        ['label' => 'Account', 'items' => [
            ['label' => 'Profile', 'value' => 'profile'],
            ['label' => 'Settings', 'value' => 'settings'],
        ]],
        ['label' => 'Sign out', 'value' => 'sign-out', 'destructive' => true],
    ],
    [
        ['label' => 'الحساب', 'items' => [
            ['label' => 'الملف الشخصي', 'value' => 'profile'],
            ['label' => 'الإعدادات', 'value' => 'settings'],
        ]],
        ['label' => 'تسجيل الخروج', 'value' => 'sign-out', 'destructive' => true],
    ],
);

$filterOptions = $items(
    [
        ['label' => 'Datasets', 'value' => 'datasets', 'count' => 128],
        ['label' => 'APIs', 'value' => 'apis', 'count' => 64],
        ['label' => 'Reports', 'value' => 'reports', 'count' => 40],
        ['label' => 'Services', 'value' => 'services', 'count' => 22],
        ['label' => 'Guides', 'value' => 'guides', 'count' => 16],
    ],
    [
        ['label' => 'مجموعات البيانات', 'value' => 'datasets', 'count' => 128],
        ['label' => 'واجهات برمجة التطبيقات', 'value' => 'apis', 'count' => 64],
        ['label' => 'التقارير', 'value' => 'reports', 'count' => 40],
        ['label' => 'الخدمات', 'value' => 'services', 'count' => 22],
        ['label' => 'الأدلة', 'value' => 'guides', 'count' => 16],
    ],
);

$menubarItems = $items(
    [
        ['label' => 'File', 'value' => 'file', 'items' => [
            ['label' => 'New request', 'value' => 'new'],
            ['label' => 'Open', 'value' => 'open'],
            ['label' => 'Delete', 'value' => 'delete', 'destructive' => true],
        ]],
        ['label' => 'Edit', 'value' => 'edit', 'items' => [
            ['label' => 'Undo', 'value' => 'undo'],
            ['label' => 'Redo', 'value' => 'redo'],
        ]],
        ['label' => 'View', 'value' => 'view', 'items' => [
            ['label' => 'Status bar', 'value' => 'status', 'type' => 'checkbox', 'checked' => true],
            ['label' => 'Compact layout', 'value' => 'compact', 'type' => 'radio', 'group' => 'layout'],
        ]],
    ],
    [
        ['label' => 'ملف', 'value' => 'file', 'items' => [
            ['label' => 'طلب جديد', 'value' => 'new'],
            ['label' => 'فتح', 'value' => 'open'],
            ['label' => 'حذف', 'value' => 'delete', 'destructive' => true],
        ]],
        ['label' => 'تحرير', 'value' => 'edit', 'items' => [
            ['label' => 'تراجع', 'value' => 'undo'],
            ['label' => 'إعادة', 'value' => 'redo'],
        ]],
        ['label' => 'عرض', 'value' => 'view', 'items' => [
            ['label' => 'شريط الحالة', 'value' => 'status', 'type' => 'checkbox', 'checked' => true],
            ['label' => 'تخطيط مضغوط', 'value' => 'compact', 'type' => 'radio', 'group' => 'layout'],
        ]],
    ],
);

$slideoutItems = $items(
    [
        ['label' => 'Dashboard', 'href' => '#dashboard', 'active' => true],
        ['label' => 'Services', 'items' => [
            ['label' => 'Licences', 'href' => '#licences', 'level' => 2],
            ['label' => 'Permits', 'href' => '#permits', 'level' => 2],
        ], 'expanded' => true],
        ['label' => 'Reports', 'href' => '#reports'],
    ],
    [
        ['label' => 'لوحة التحكم', 'href' => '#dashboard', 'active' => true],
        ['label' => 'الخدمات', 'items' => [
            ['label' => 'التراخيص', 'href' => '#licences', 'level' => 2],
            ['label' => 'التصاريح', 'href' => '#permits', 'level' => 2],
        ], 'expanded' => true],
        ['label' => 'التقارير', 'href' => '#reports'],
    ],
);

$scrollTags = $text(
    'Governance · Enablement · Oversight · Data · Security · Interoperability · Experience · Innovation',
    'الحوكمة · التمكين · الإشراف · البيانات · الأمن · التكامل · التجربة · الابتكار',
);
$scrollGrid = $text(
    "Row 01  National ID renewal       Status: ready\nRow 02  Business licence            Status: review\nRow 03  Vehicle registration         Status: complete\nRow 04  Digital address              Status: pending\nRow 05  Data access request          Status: ready",
    "الصف ٠١  تجديد الهوية الوطنية       الحالة: جاهز\nالصف ٠٢  الرخصة التجارية             الحالة: مراجعة\nالصف ٠٣  تسجيل المركبات              الحالة: مكتمل\nالصف ٠٤  العنوان الرقمي               الحالة: انتظار\nالصف ٠٥  طلب الوصول للبيانات         الحالة: جاهز",
);

return [
    'accordion' => [
        'medium' => ['Medium', 'متوسط', ['size' => 'md']],
        'non-collapsible' => ['Keep a section open', 'إبقاء قسم مفتوحًا', ['collapsible' => false, 'defaultValue' => 'new']],
        'multiple' => $option('Multiple open sections', 'فتح أقسام متعددة', [
            'type' => 'multiple',
            'defaultValue' => ['personal', 'contact'],
            'items' => $accordionItems,
        ]),
        'flush' => $option('Flush style', 'نمط مسطح', ['flush' => true]),
        'leading-icon' => $option('Leading chevron', 'سهم بادئ', ['iconAlign' => 'leading']),
        'horizontal' => $option('Horizontal keyboard navigation', 'تنقل أفقي بلوحة المفاتيح', ['orientation' => 'horizontal']),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'expanded' => $option('Expanded section', 'قسم موسّع', ['defaultValue' => 'new']),
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
    ],
    'breadcrumb' => [
        'small' => $option('Compact trail', 'مسار مضغوط', ['size' => 'sm']),
        'custom-separator' => $option('Slash separator', 'فاصل مائل', ['separator' => '/']),
        'collapsed' => $option('Collapsed middle', 'وسط مطوي', ['items' => $breadcrumbCollapsed]),
    ],
    'carousel' => [
        'medium' => $option('Medium controls', 'أزرار متوسطة', ['items' => $carouselItems, 'controls' => 'both', 'arrowSize' => 'md', 'dotSize' => 'md']),
        'end' => $option('End-aligned slides', 'محاذاة الشرائح في النهاية', ['items' => $carouselItems, 'align' => 'end', 'slideSize' => '200px']),
        'autoplay' => ['Autoplay with pause control', 'تشغيل تلقائي مع زر إيقاف', ['autoplay' => true, 'autoplayInterval' => 8000, 'loop' => true]],
        'dots' => ['Dots only', 'نقاط فقط', ['controls' => 'dots']],
        'both-loop' => $option('Arrows, dots and loop', 'أسهم ونقاط وتكرار', ['items' => $carouselItems, 'controls' => 'both', 'loop' => true]),
        'primary-arrows' => $option('Primary arrows', 'أسهم أساسية', ['items' => $carouselItems, 'controls' => 'arrows', 'arrowStyle' => 'primary']),
        'subtle-arrows' => $option('Subtle arrows', 'أسهم هادئة', ['items' => $carouselItems, 'controls' => 'arrows', 'arrowStyle' => 'subtle']),
        'neutral-arrows' => $option('Neutral arrows', 'أسهم محايدة', ['items' => $carouselItems, 'controls' => 'arrows', 'arrowStyle' => 'neutral']),
        'overlay' => $option('Overlay arrows', 'أسهم فوق المحتوى', ['items' => $carouselItems, 'controls' => 'both', 'arrowPlacement' => 'overlay']),
        'centered' => $option('Centered slides', 'شرائح في الوسط', ['items' => $carouselItems, 'align' => 'center']),
        'paged' => $option('Paged slides', 'شرائح مقسّمة إلى صفحات', ['items' => $carouselItems, 'controls' => 'both', 'slideSize' => '180px', 'gap' => '12px']),
        'flush' => $option('Flush viewport', 'إطار مسطح', ['items' => $carouselItems, 'flush' => true]),
        'bare-dots' => $option('Bare dot controls', 'نقاط من دون حشوة', ['items' => $carouselItems, 'controls' => 'dots', 'bare' => true]),
        'no-swipe' => $option('Keyboard and button controls', 'عناصر تحكم بلوحة المفاتيح والأزرار', ['items' => $carouselItems, 'controls' => 'both', 'swipe' => false]),
        'wide-arrow-gap' => $option('Wide arrow spacing', 'تباعد واسع بين الأسهم', ['items' => $carouselItems, 'controls' => 'arrows', 'arrowGap' => '48px']),
        'small' => $option('Small controls', 'أزرار صغيرة', ['items' => $carouselItems, 'controls' => 'both', 'arrowSize' => 'sm', 'dotSize' => 'sm']),
        'large' => $option('Large controls', 'أزرار كبيرة', ['items' => $carouselItems, 'controls' => 'both', 'arrowSize' => 'lg', 'dotSize' => 'lg']),
    ],
    'collapsible' => [
        'expanded' => $option('Open by default', 'مفتوح افتراضياً', ['defaultOpen' => true]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
    ],
    'pagination' => [
        'small' => $option('Small', 'صغير', ['size' => 'sm']),
        'large' => $option('Large', 'كبير', ['size' => 'lg']),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true]),
        'wide-range' => $option('Wide page range', 'نطاق صفحات واسع', ['page' => 7, 'totalPages' => 24, 'siblings' => 2]),
        'compact-range' => $option('Compact page range', 'نطاق صفحات مضغوط', ['page' => 7, 'totalPages' => 24, 'siblings' => 0]),
        'first-page' => $option('First page', 'الصفحة الأولى', ['page' => 1, 'totalPages' => 8]),
        'last-page' => $option('Last page', 'الصفحة الأخيرة', ['page' => 8, 'totalPages' => 8]),
    ],
    'progress-indicator' => [
        'vertical' => $option('Vertical steps', 'خطوات عمودية', ['orientation' => 'vertical', 'items' => $progressItems, 'current' => 2]),
        'dots' => $option('Dot appearance', 'مظهر النقاط', ['appearance' => 'dot', 'items' => $progressItems, 'current' => 2]),
        'completed' => $option('Completed step states', 'حالات خطوات مكتملة', ['items' => $items(
            [
                ['label' => 'Submitted', 'state' => 'completed'],
                ['label' => 'Approved', 'state' => 'completed'],
                ['label' => 'Archived', 'state' => 'completed'],
            ],
            [
                ['label' => 'تم الإرسال', 'state' => 'completed'],
                ['label' => 'تم الاعتماد', 'state' => 'completed'],
                ['label' => 'تمت الأرشفة', 'state' => 'completed'],
            ],
        )]),
    ],
    'scroll-area' => [
        'horizontal' => $option('Horizontal scrolling', 'تمرير أفقي', ['orientation' => 'horizontal', 'type' => 'always', 'label' => $text('Service tags', 'وسوم الخدمات'), 'slot' => $scrollTags, 'viewportProps' => ['style' => 'white-space:nowrap']]),
        'both-axes' => $option('Both axes', 'محورا التمرير', ['orientation' => 'both', 'type' => 'always', 'height' => 96, 'label' => $text('Data grid', 'شبكة البيانات'), 'slot' => $scrollGrid, 'viewportProps' => ['style' => 'white-space:pre;min-inline-size:48rem']]),
        'auto' => $option('Automatic scrollbars', 'أشرطة تمرير تلقائية', ['type' => 'auto']),
        'scroll' => $option('Scroll-activated scrollbar', 'شريط تمرير عند التمرير', ['type' => 'scroll']),
        'always-visible' => $option('Always visible scrollbar', 'شريط تمرير دائم الظهور', ['type' => 'always']),
        'delayed-hide' => $option('Delayed scrollbar hide', 'إخفاء متأخر لشريط التمرير', ['scrollHideDelay' => 1200]),
    ],
    'tabs' => [
        'vertical' => $option('Vertical tabs', 'تبويبات رأسية', ['orientation' => 'vertical', 'items' => $tabItems]),
        'manual' => $option('Manual activation', 'تفعيل يدوي', ['activationMode' => 'manual', 'items' => $tabItems, 'defaultValue' => 'overview']),
        'full-width' => $option('Full-width tabs', 'تبويبات بعرض كامل', ['fullWidth' => true, 'items' => $tabItems, 'defaultValue' => 'overview']),
        'flush' => $option('Flush tabs', 'تبويبات مسطحة', ['flush' => true, 'items' => $tabItems, 'defaultValue' => 'overview']),
        'overflow' => $option('Overflow menu', 'قائمة التبويبات الفائضة', ['overflow' => true, 'items' => $overflowTabs, 'defaultValue' => 'overview', 'moreLabel' => $text('More tabs', 'المزيد من التبويبات')]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'items' => $tabItems, 'defaultValue' => 'overview']),
        'small' => $option('Small', 'صغير', ['size' => 'sm', 'items' => $tabItems, 'defaultValue' => 'overview']),
        'large' => $option('Large', 'كبير', ['size' => 'lg', 'items' => $tabItems, 'defaultValue' => 'overview']),
    ],
    'command' => [
        'dialog' => $option('Command dialog', 'حوار الأوامر', ['dialog' => true, 'items' => $commandItems, 'trigger' => $text('Open command palette', 'افتح لوحة الأوامر')]),
        'custom-shortcut' => $option('Custom keyboard shortcut', 'اختصار لوحة مفاتيح مخصص', ['dialog' => true, 'shortcut' => 'j', 'items' => $commandItems, 'trigger' => $text('Open quick switcher', 'افتح التبديل السريع')]),
        'no-filter' => $option('No text filtering', 'من دون تصفية نصية', ['shouldFilter' => false, 'items' => $commandItems]),
        'looping' => $option('Looping keyboard navigation', 'تنقل متكرر بلوحة المفاتيح', ['loop' => true, 'items' => $commandItems]),
        'pointer-selection-off' => $option('Keyboard-only highlighting', 'تمييز بلوحة المفاتيح فقط', ['disablePointerSelection' => true, 'items' => $commandItems]),
        'vim-off' => $option('Vim bindings off', 'إيقاف اختصارات Vim', ['vimBindings' => false, 'items' => $commandItems]),
        'shortcut-off' => $option('Shortcut disabled', 'الاختصار معطّل', ['dialog' => true, 'shortcut' => false, 'items' => $commandItems, 'trigger' => $text('Open command palette', 'افتح لوحة الأوامر')]),
        'disabled' => $option('Disabled', 'معطّل', ['disabled' => true, 'items' => $commandItems]),
        'grouped' => $option('Grouped commands', 'أوامر مجمعة', ['items' => $commandItems]),
    ],
    'drawer' => [
        'bottom-sheet' => $option('Bottom sheet', 'لوحة سفلية', ['side' => 'bottom', 'size' => 'lg']),
        'top-sheet' => $option('Top sheet', 'لوحة علوية', ['side' => 'top', 'size' => 'lg']),
        'start-side' => $option('Inline-start drawer', 'لوحة من بداية السطر', ['side' => 'start']),
        'full-screen' => $option('Full-size drawer', 'لوحة بالحجم الكامل', ['size' => 'full']),
        'non-modal' => $option('Non-modal drawer', 'لوحة غير حاجبة', ['modal' => false]),
        'disabled' => $option('Disabled trigger', 'مشغل معطّل', ['disabled' => true]),
        'persistent' => $option('Persistent drawer', 'لوحة ثابتة', ['dismissible' => false]),
        'small' => $option('Small drawer', 'لوحة صغيرة', ['size' => 'sm']),
        'large' => $option('Large drawer', 'لوحة كبيرة', ['size' => 'lg']),
        'no-close-button' => $option('Without close button', 'من دون زر إغلاق', ['showCloseButton' => false]),
    ],
    'dropdown-menu' => [
        'sub-menu' => $option('Nested menu', 'قائمة متداخلة', ['items' => $items(
            [['label' => 'Manage', 'items' => [['label' => 'Open', 'value' => 'open'], ['label' => 'Archive', 'value' => 'archive']]], ['label' => 'Delete', 'value' => 'delete', 'destructive' => true]],
            [['label' => 'إدارة', 'items' => [['label' => 'فتح', 'value' => 'open'], ['label' => 'أرشفة', 'value' => 'archive']]], ['label' => 'حذف', 'value' => 'delete', 'destructive' => true]],
        )]),
        'checkboxes' => $option('Checkbox items', 'عناصر مربعات اختيار', ['items' => $items(
            [['label' => 'Status bar', 'value' => 'status', 'type' => 'checkbox', 'checked' => true], ['label' => 'Activity bar', 'value' => 'activity', 'type' => 'checkbox']],
            [['label' => 'شريط الحالة', 'value' => 'status', 'type' => 'checkbox', 'checked' => true], ['label' => 'شريط النشاط', 'value' => 'activity', 'type' => 'checkbox']],
        )]),
        'radio-group' => $option('Radio group', 'مجموعة أزرار اختيار', ['items' => $items(
            [['label' => 'Top', 'value' => 'top', 'type' => 'radio', 'group' => 'position'], ['label' => 'Bottom', 'value' => 'bottom', 'type' => 'radio', 'group' => 'position', 'checked' => true]],
            [['label' => 'أعلى', 'value' => 'top', 'type' => 'radio', 'group' => 'position'], ['label' => 'أسفل', 'value' => 'bottom', 'type' => 'radio', 'group' => 'position', 'checked' => true]],
        )]),
        'destructive' => $option('Destructive action', 'إجراء حرج', ['items' => $menuItems]),
        'top-start' => $option('Top-start placement', 'موضع علوي بادئ', ['side' => 'top', 'align' => 'start']),
        'top-center' => $option('Top-center placement', 'موضع علوي مركزي', ['side' => 'top', 'align' => 'center']),
        'top-end' => $option('Top-end placement', 'موضع علوي نهائي', ['side' => 'top', 'align' => 'end']),
        'bottom-center' => $option('Bottom-center placement', 'موضع سفلي مركزي', ['side' => 'bottom', 'align' => 'center']),
        'bottom-end' => $option('Bottom-end placement', 'موضع سفلي نهائي', ['side' => 'bottom', 'align' => 'end']),
        'right-side' => $option('Right-side placement', 'موضع جانبي أيمن', ['side' => 'right']),
        'left-side' => $option('Left-side placement', 'موضع جانبي أيسر', ['side' => 'left']),
        'looping' => $option('Looping keyboard navigation', 'تنقل متكرر بلوحة المفاتيح', ['loop' => true]),
        'non-modal' => $option('Non-modal menu', 'قائمة غير حاجبة', ['modal' => false]),
        'disabled' => $option('Disabled trigger', 'مشغل معطّل', ['disabled' => true]),
    ],
    'filtration' => [
        'no-search' => ['Without search', 'دون بحث', ['searchable' => false]],
        'inline' => $option('Inline filter panel', 'لوحة تصفية مضمّنة', ['overlay' => false, 'options' => $filterOptions]),
        'single' => $option('Single-choice filter', 'تصفية بخيار واحد', ['multiple' => false, 'options' => $filterOptions, 'value' => 'datasets']),
        'searchable' => $option('Searchable filters', 'عوامل تصفية قابلة للبحث', ['searchable' => true, 'collapseAfter' => 3, 'options' => $filterOptions]),
        'collapsed' => $option('Collapsed options', 'خيارات مطوية', ['collapseAfter' => 2, 'options' => $filterOptions]),
        'top-start' => $option('Top-start placement', 'موضع علوي بادئ', ['side' => 'top', 'align' => 'start', 'options' => $filterOptions]),
        'top-center' => $option('Top-center placement', 'موضع علوي مركزي', ['side' => 'top', 'align' => 'center', 'options' => $filterOptions]),
        'top-end' => $option('Top-end placement', 'موضع علوي نهائي', ['side' => 'top', 'align' => 'end', 'options' => $filterOptions]),
        'bottom-center' => $option('Bottom-center placement', 'موضع سفلي مركزي', ['side' => 'bottom', 'align' => 'center', 'options' => $filterOptions]),
        'bottom-end' => $option('Bottom-end placement', 'موضع سفلي نهائي', ['side' => 'bottom', 'align' => 'end', 'options' => $filterOptions]),
        'right-side' => $option('Right-side placement', 'موضع جانبي أيمن', ['side' => 'right', 'options' => $filterOptions]),
        'left-side' => $option('Left-side placement', 'موضع جانبي أيسر', ['side' => 'left', 'options' => $filterOptions]),
        'stay-open' => $option('Keep open after apply', 'الإبقاء مفتوحة بعد التطبيق', ['closeOnApply' => false, 'options' => $filterOptions]),
        'disabled' => $option('Disabled filter', 'تصفية معطّلة', ['disabled' => true, 'options' => $filterOptions]),
        'small' => $option('Small trigger', 'مشغل صغير', ['size' => 'sm', 'options' => $filterOptions]),
        'large' => $option('Large trigger', 'مشغل كبير', ['size' => 'lg', 'options' => $filterOptions]),
    ],
    'menubar' => [
        'outline' => $option('Outline triggers', 'مشغلات بإطار', ['items' => array_map(static function (array $item): array {
            $item['variant'] = 'outline';

            return $item;
        }, $menubarItems)]),
        'small' => $option('Small menubar', 'شريط قوائم صغير', ['size' => 'sm', 'items' => $menubarItems]),
        'non-looping' => $option('Non-looping keyboard navigation', 'تنقل بلوحة مفاتيح من دون تكرار', ['loop' => false, 'items' => $menubarItems]),
        'disabled' => $option('Disabled menubar', 'شريط قوائم معطّل', ['disabled' => true, 'items' => $menubarItems]),
        'grouped-actions' => $option('Grouped actions', 'إجراءات مجمعة', ['items' => $menubarItems]),
    ],
    'modal' => [
        'full-screen' => $option('Full-size dialog', 'حوار بالحجم الكامل', ['size' => 'full']),
        'centered' => $option('Centered dialog', 'حوار في الوسط', ['centered' => true]),
        'non-modal' => $option('Non-modal dialog', 'حوار غير حاجب', ['modal' => false]),
        'persistent' => $option('Persistent dialog', 'حوار ثابت', ['dismissible' => false]),
        'disabled' => $option('Disabled trigger', 'مشغل معطّل', ['disabled' => true]),
        'no-close-button' => $option('Without close button', 'من دون زر إغلاق', ['showCloseButton' => false]),
    ],
    'popover' => [
        'with-arrow' => $option('With arrow', 'مع سهم', ['arrow' => true]),
        'modal' => $option('Modal popover', 'نافذة حاجبة', ['modal' => true]),
        'top-center' => $option('Top-center placement', 'موضع علوي مركزي', ['side' => 'top', 'align' => 'center']),
        'top-end' => $option('Top-end placement', 'موضع علوي نهائي', ['side' => 'top', 'align' => 'end']),
        'top-start' => $option('Top-start placement', 'موضع علوي بادئ', ['side' => 'top', 'align' => 'start']),
        'bottom-start' => $option('Bottom-start placement', 'موضع سفلي بادئ', ['side' => 'bottom', 'align' => 'start']),
        'bottom-end' => $option('Bottom-end placement', 'موضع سفلي نهائي', ['side' => 'bottom', 'align' => 'end']),
        'right-side' => $option('Right-side placement', 'موضع جانبي أيمن', ['side' => 'right']),
        'left-side' => $option('Left-side placement', 'موضع جانبي أيسر', ['side' => 'left']),
        'no-close-button' => $option('Without close button', 'من دون زر إغلاق', ['showCloseButton' => false]),
        'small' => $option('Small popover', 'نافذة صغيرة', ['size' => 'sm']),
        'disabled' => $option('Disabled trigger', 'مشغل معطّل', ['disabled' => true]),
    ],
    'slideout-menu' => [
        'white-surface' => $option('White surface', 'سطح أبيض', ['background' => 'white']),
        'end-side' => $option('Inline-end panel', 'لوحة من نهاية السطر', ['side' => 'end']),
        'non-modal' => $option('Non-modal menu', 'قائمة غير حاجبة', ['modal' => false]),
        'nested-navigation' => $option('Expanded nested navigation', 'تنقل متداخل موسّع', ['items' => $slideoutItems]),
        'compact-header' => $option('Header menu trigger', 'مشغل قائمة في الرأس', ['headerButton' => true]),
        'sidebar-trigger' => $option('Sidebar trigger', 'مشغل الشريط الجانبي', ['sidebarButton' => true]),
        'no-close-button' => $option('Without close button', 'من دون زر إغلاق', ['showCloseButton' => false]),
        'disabled' => $option('Disabled trigger', 'مشغل معطّل', ['disabled' => true]),
    ],
];
