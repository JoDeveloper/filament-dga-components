<?php

declare(strict_types=1);

// Each entry is both a route and a visible sidebar item. Keep paths stable in both languages.
return [
    [
        'en' => 'Service portal',
        'ar' => 'بوابة الخدمات',
        'items' => [
            'requests' => ['squares-2x2', 'Service requests', 'طلبات الخدمات', 'Interactive preview with sample data', 'معاينة تفاعلية ببيانات تجريبية'],
            'widgets' => ['chart-bar', 'Widgets and charts', 'الأدوات والرسوم البيانية', 'Compare statistics, chart types and dashboard widgets.', 'قارن الإحصاءات وأنواع الرسوم البيانية وأدوات لوحة المعلومات.'],
            'tables' => ['table-cells', 'Tables and filters', 'الجداول والتصفية', 'Filter the records, change a value or select several rows.', 'صفِّ السجلات أو عدّل قيمة أو حدّد عدة صفوف.'],
        ],
    ],
    [
        'en' => 'Forms',
        'ar' => 'النماذج',
        'items' => [
            'fields' => ['pencil-square', 'Inputs and sliders', 'الحقول وأشرطة التمرير', 'Enter sample values to try input states and validation.', 'أدخل بيانات تجريبية لاختبار حالات الحقول ورسائل التحقّق.'],
            'choices' => ['adjustments-horizontal', 'Selects and choices', 'القوائم والخيارات', 'Try a searchable select, grouped buttons or a table picker.', 'جرّب البحث في قائمة، أو الاختيار من مجموعة أزرار أو جدول.'],
            'dates' => ['calendar-days', 'Date and time', 'التاريخ والوقت', 'Choose a day on the calendar or enter a date range.', 'اختر يومًا من التقويم أو حدّد فترة زمنية.'],
            'editors' => ['code-bracket-square', 'Files and editors', 'الملفات والمحرّرات', 'Preview a file or edit rich text, Markdown and code. Files stay on your device.', 'عاين ملفًا أو حرّر نصًا منسّقًا أو شيفرة برمجية. تبقى ملفاتك على جهازك.'],
            'collections' => ['rectangle-stack', 'Collections and rules', 'المجموعات والقواعد', 'Build a list, reorder its entries and combine query rules.', 'أنشئ قائمة وأعد ترتيب عناصرها واجمع بين شروط الاستعلام.'],
        ],
    ],
    [
        'en' => 'Panel components',
        'ar' => 'مكوّنات اللوحة',
        'items' => [
            'layouts' => ['view-columns', 'Layouts and tabs', 'التخطيطات والتبويبات', 'Explore sections, vertical and horizontal tabs, and a multi-step form.', 'استكشف الأقسام والتبويبات العمودية والأفقية ونموذجًا متعدد الخطوات.'],
            'infolists' => ['list-bullet', 'Infolists', 'قوائم المعلومات', 'View a record as text, icons, images, colors, code and related entries.', 'استعرض بيانات السجل بالنصوص والأيقونات والصور والألوان والأكواد والعناصر المرتبطة.'],
            'actions' => ['cursor-arrow-rays', 'Actions and dialogs', 'الإجراءات ونوافذ الحوار', 'Preview actions, menus and confirmations with sample records.', 'عاين الإجراءات والقوائم ونوافذ التأكيد باستخدام سجلات تجريبية.'],
            'notifications' => ['bell', 'Notifications', 'الإشعارات', 'Try temporary alerts and an inbox with sample notifications.', 'جرّب التنبيهات المؤقتة وصندوق الإشعارات التجريبي.'],
            'navigation' => ['bars-3', 'Navigation', 'التنقّل', 'Switch workspaces, open the user menu or search this panel.', 'بدّل مساحة العمل أو افتح قائمة المستخدم أو ابحث في اللوحة.'],
            'login' => ['lock-closed', 'Sign in', 'تسجيل الدخول', 'Preview the sign-in layout with fixed sample details. No account is required.', 'عاين شاشة تسجيل الدخول ببيانات تجريبية ثابتة. لا تحتاج إلى حساب.'],
        ],
    ],
];
