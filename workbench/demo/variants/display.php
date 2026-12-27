<?php

declare(strict_types=1);

/*
 * The caller provides the current locale as $ar. Each option is
 * [English label, Arabic label, property overrides].
 */
$english = ! $ar;

return [
    'aspect-ratio' => [
        'square' => ['Square (1:1)', 'مربع (1:1)', ['ratio' => 1]],
        'portrait' => ['Portrait (3:4)', 'عمودي (3:4)', ['ratio' => 3 / 4]],
        'banner' => ['Banner (3:1)', 'لافتة (3:1)', ['ratio' => 3]],
    ],

    'avatar' => [
        'group' => ['Avatar group', 'مجموعة صور رمزية', [
            'items' => $ar ? ['س م', 'ع ح', 'ن أ'] : ['SM', 'AH', 'NA'],
        ], 'avatar-group'],
        'group-overflow' => ['Group with overflow', 'مجموعة مع عدّاد', [
            'items' => $ar ? ['س م', 'ع ح', 'ن أ', 'م ع', 'ه س'] : ['SM', 'AH', 'NA', 'MA', 'HS'],
            'max' => 3,
        ], 'avatar-group'],
        'initials' => ['Initials without status', 'الأحرف الأولى دون حالة', ['status' => null, 'statusLabel' => null]],
        'extra-small' => ['Extra small', 'صغير جدًا', ['size' => 'xs']],
        '2xl' => ['2XL', 'كبير 2XL', ['size' => '2xl']],
        '3xl' => ['3XL', 'كبير 3XL', ['size' => '3xl']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'extra-large' => ['Extra large', 'كبير جدًا', ['size' => 'xl']],
        'square' => ['Square', 'مربع', ['shape' => 'square']],
        'primary-fallback' => ['Primary fallback', 'بديل أساسي', ['colorScheme' => 'primary']],
        'secondary-fallback' => ['Secondary fallback', 'بديل ثانوي', ['colorScheme' => 'secondary']],
        'destructive-fallback' => ['Destructive fallback', 'بديل تحذيري', ['colorScheme' => 'destructive']],
        'success-fallback' => ['Success fallback', 'بديل نجاح', ['colorScheme' => 'success']],
        'warning-fallback' => ['Warning fallback', 'بديل تحذير', ['colorScheme' => 'warning']],
        'info-fallback' => ['Info fallback', 'بديل معلومات', ['colorScheme' => 'info']],
        'busy' => ['Busy', 'مشغول', [
            'status' => 'busy',
            'statusLabel' => $english ? 'Busy' : 'مشغول',
        ]],
        'away' => ['Away', 'بعيد', [
            'status' => 'away',
            'statusLabel' => $english ? 'Away' : 'بعيد',
        ]],
        'offline' => ['Offline', 'غير متصل', [
            'status' => 'offline',
            'statusLabel' => $english ? 'Offline' : 'غير متصل',
        ]],
        'bordered' => ['Bordered', 'بحدود', ['border' => true]],
    ],

    'card' => [
        'outline' => ['Outline', 'مخطط', ['variant' => 'outline']],
        'elevated' => ['Elevated', 'بارز', ['variant' => 'elevated']],
        'filled' => ['Filled', 'ممتلئ', ['variant' => 'filled']],
        'gradient' => ['Gradient', 'متدرج', ['variant' => 'gradient']],
        'ghost' => ['Ghost', 'شفاف', ['variant' => 'ghost']],
        'plain' => ['Plain', 'بسيط', ['variant' => 'plain']],
        'horizontal' => ['Horizontal', 'أفقي', ['orientation' => 'horizontal']],
        'centered' => ['Centered', 'متمركز', ['align' => 'center']],
        'compact' => ['Compact', 'مضغوط', ['padding' => 'sm']],
        'spacious' => ['Spacious', 'واسع', ['padding' => 'lg']],
        'interactive' => ['Interactive', 'تفاعلي', ['interactive' => true]],
        'featured-icon' => ['Featured icon', 'أيقونة مميزة', [
            'icon' => '★',
            'featured' => true,
            'size' => 'lg',
        ]],
        'disabled' => ['Disabled', 'معطّل', ['disabled' => true]],
        'selectable' => ['Selectable', 'قابل للتحديد', ['selectable' => true]],
        'selected' => ['Selected', 'محدد', ['selectable' => true, 'selected' => true]],
        'expandable' => ['Expandable', 'قابل للتوسيع', [
            'expandable' => true,
            'defaultExpanded' => false,
            'details' => $english ? 'Additional request details' : 'تفاصيل الطلب الإضافية',
            'expandLabel' => $english ? 'Show request details' : 'إظهار تفاصيل الطلب',
        ]],
    ],

    'charts' => [
        'grouped-bars' => ['Grouped bars', 'أعمدة مجمعة', [
            'type' => 'bar',
            'stacked' => false,
            'title' => $english ? 'Requests by channel' : 'الطلبات حسب القناة',
            'categories' => $english ? ['Portal', 'App', 'Kiosk', 'Phone'] : ['البوابة', 'التطبيق', 'الكشك', 'الهاتف'],
            'series' => [
                ['label' => $english ? 'Submitted' : 'المقدمة', 'data' => [18, 12, 9, 15]],
                ['label' => $english ? 'Approved' : 'المعتمدة', 'data' => [13, 9, 7, 11]],
            ],
        ]],
        'stacked-bars' => ['Stacked bars', 'أعمدة مكدسة', [
            'type' => 'bar',
            'stacked' => true,
            'title' => $english ? 'Requests by status' : 'الطلبات حسب الحالة',
            'categories' => $english ? ['Jan', 'Feb', 'Mar', 'Apr'] : ['يناير', 'فبراير', 'مارس', 'أبريل'],
            'series' => [
                ['label' => $english ? 'Approved' : 'المعتمدة', 'data' => [20, 24, 28, 32]],
                ['label' => $english ? 'Pending' : 'قيد المراجعة', 'data' => [8, 10, 7, 9]],
            ],
        ]],
        'line' => ['Line', 'خطّي', [
            'type' => 'line',
            'area' => false,
            'curve' => 'linear',
            'title' => $english ? 'Monthly applications' : 'الطلبات الشهرية',
            'categories' => $english ? ['Jan', 'Feb', 'Mar', 'Apr', 'May'] : ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو'],
            'series' => [['label' => $english ? 'Applications' : 'الطلبات', 'data' => [12, 16, 14, 22, 26]]],
        ]],
        'smooth-area' => ['Smooth area', 'مساحة ناعمة', [
            'type' => 'line',
            'area' => true,
            'curve' => 'smooth',
            'title' => $english ? 'Service demand' : 'الطلب على الخدمة',
            'categories' => $english ? ['Jan', 'Feb', 'Mar', 'Apr', 'May'] : ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو'],
            'series' => [['label' => $english ? 'Requests' : 'الطلبات', 'data' => [8, 13, 11, 19, 24]]],
        ]],
        'pie' => ['Pie', 'دائري', [
            'type' => 'pie',
            'donut' => false,
            'title' => $english ? 'Requests by channel' : 'الطلبات حسب القناة',
            'data' => [
                ['label' => $english ? 'Portal' : 'البوابة', 'value' => 42],
                ['label' => $english ? 'App' : 'التطبيق', 'value' => 30],
                ['label' => $english ? 'Kiosk' : 'الكشك', 'value' => 18],
                ['label' => $english ? 'Phone' : 'الهاتف', 'value' => 10],
            ],
        ]],
        'donut' => ['Donut', 'حلقي', [
            'type' => 'pie',
            'donut' => true,
            'title' => $english ? 'Requests by status' : 'الطلبات حسب الحالة',
            'data' => [
                ['label' => $english ? 'Approved' : 'المعتمدة', 'value' => 64],
                ['label' => $english ? 'Pending' : 'قيد المراجعة', 'value' => 24],
                ['label' => $english ? 'Returned' : 'المعادة', 'value' => 12],
            ],
        ]],
        'brand-palette' => ['Brand palette', 'لوحة العلامة', [
            'type' => 'bar',
            'palette' => 'brand',
            'title' => $english ? 'Brand colors' : 'ألوان العلامة',
            'categories' => $english ? ['A', 'B', 'C'] : ['أ', 'ب', 'ج'],
            'series' => [['label' => $english ? 'Value' : 'القيمة', 'data' => [22, 16, 28]]],
        ]],
        'without-legend' => ['Without legend', 'من دون وسيلة إيضاح', [
            'type' => 'line',
            'legend' => false,
            'area' => false,
            'title' => $english ? 'Compact trend' : 'اتجاه موجز',
            'categories' => $english ? ['Q1', 'Q2', 'Q3', 'Q4'] : ['الربع الأول', 'الربع الثاني', 'الربع الثالث', 'الربع الرابع'],
            'series' => [['label' => $english ? 'Growth' : 'النمو', 'data' => [14, 18, 16, 25]]],
        ]],
    ],

    'code-snippet' => [
        'without-line-numbers' => ['Without line numbers', 'من دون أرقام الأسطر', ['lineNumbers' => false]],
        'collapsed' => ['Collapsed', 'مطوي', ['maxLines' => 2, 'code' => "DgaButton::make('submit')\n    ->label('Submit')\n    ->variant('primary')\n    ->fullWidth();"]],
        'multi-language' => ['Multiple languages', 'لغات متعددة', [
            'languages' => [
                ['label' => 'PHP', 'value' => 'php', 'code' => 'DgaButton::make(\'submit\');'],
                ['label' => 'JavaScript', 'value' => 'js', 'code' => 'form.requestSubmit()'],
            ],
        ]],
        'inline' => ['Inline code', 'شفرة مضمنة', ['inline' => true, 'code' => 'DgaButton::make(\'submit\')']],
    ],

    'description-list' => [
        'vertical' => ['Vertical', 'عمودي', ['orientation' => 'vertical']],
        'divided' => ['Divided', 'مقسّم', ['divided' => true]],
        'vertical-divided' => ['Vertical and divided', 'عمودي ومقسّم', [
            'orientation' => 'vertical',
            'divided' => true,
        ]],
        'rich-values' => ['Rich values', 'قيم غنية', [
            'items' => [
                ['term' => $english ? 'Application' : 'الطلب', 'details' => 'DGA-2048'],
                ['term' => $english ? 'Status' : 'الحالة', 'details' => $english ? 'Approved' : 'معتمد'],
            ],
        ]],
    ],

    'digital-stamp' => [
        'education' => ['Education domain', 'نطاق التعليم', ['extension' => 'edu.sa']],
        'health' => ['Health domain', 'نطاق الصحة', ['extension' => 'med.sa']],
        'organization' => ['Organization domain', 'نطاق الجهات', ['extension' => 'org.sa']],
        'school' => ['School domain', 'نطاق المدرسة', ['extension' => 'sch.sa']],
        'saudi' => ['Saudi domain', 'النطاق السعودي', ['extension' => 'sa']],
    ],

    'divider' => [
        'unlabeled' => ['Without a label', 'من دون عنوان', ['slot' => null]],
        'decorative' => ['Decorative', 'زخرفي', ['decorative' => true]],
        'labeled-start' => ['Label at start', 'العنوان في البداية', ['labelPosition' => 'start']],
        'white' => ['White', 'أبيض', ['tone' => 'white']],
        'alpha-white' => ['Translucent white', 'أبيض شبه شفاف', ['tone' => 'alpha-white']],
        'dashed' => ['Dashed', 'متقطع', ['variant' => 'dashed']],
        'primary' => ['Primary tone', 'النغمة الأساسية', ['tone' => 'primary']],
        'vertical' => ['Vertical', 'عمودي', ['orientation' => 'vertical']],
        'labeled' => ['Labeled', 'بعنوان', [
            'label' => $english ? 'Application details' : 'تفاصيل الطلب',
        ]],
        'labeled-end' => ['Label at end', 'العنوان في النهاية', [
            'label' => $english ? 'Application details' : 'تفاصيل الطلب',
            'labelPosition' => 'end',
        ]],
    ],

    'list' => [
        'ordered' => ['Ordered', 'مرتب', ['variant' => 'ordered']],
        'with-icon' => ['With icon', 'مع أيقونة', ['variant' => 'with-icon']],
        'custom-icon' => ['Custom icon', 'أيقونة مخصصة', ['variant' => 'with-icon', 'icon' => '✓']],
        'primary' => ['Primary tone', 'النغمة الأساسية', ['tone' => 'primary']],
        'on-color' => ['On color', 'على لون', ['tone' => 'on-color']],
        'nested' => ['Nested items', 'عناصر متداخلة', [
            'variant' => 'unordered',
            'items' => [
                ['label' => $english ? 'Main request' : 'الطلب الرئيسي', 'level' => 1],
                ['label' => $english ? 'Supporting document' : 'المستند المساند', 'level' => 2],
            ],
        ]],
    ],

    'metric' => [
        'small' => ['Small', 'صغير', ['layout' => 'small']],
        'with-chart' => ['With chart', 'مع مخطط', [
            'data' => [12, 16, 14, 22, 26],
            'trend' => 'up',
            'change' => '+14%',
            'changeLabel' => $english ? 'vs last month' : 'مقارنة بالشهر الماضي',
        ]],
        'down' => ['Down trend', 'اتجاه هابط', [
            'trend' => 'down',
            'change' => '-8%',
            'changeLabel' => $english ? 'vs last month' : 'مقارنة بالشهر الماضي',
        ]],
        'trend-glyph' => ['Trend glyph', 'رمز الاتجاه', [
            'trend' => 'up',
            'changeType' => '02',
            'change' => '+12%',
        ]],
        'down-trend-glyph' => ['Down trend glyph', 'رمز الاتجاه الهابط', [
            'trend' => 'down',
            'changeType' => '02',
            'change' => '-8%',
        ]],
        'compact-chart' => ['Compact chart', 'مخطط مضغوط', [
            'layout' => 'small',
            'data' => [5, 8, 7, 12],
            'trend' => 'up',
        ]],
        'full-card' => ['Full card', 'بطاقة كاملة', [
            'icon' => '↗',
            'action' => '⋯',
            'footer' => $english ? 'Updated just now' : 'حُدّث الآن',
            'change' => '+12%',
            'trend' => 'up',
            'changeType' => '01',
        ]],
    ],

    'quote' => [
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'plain' => ['Plain background', 'خلفية بسيطة', ['whiteBackground' => false]],
        'attributed' => ['With attribution', 'مع إسناد', [
            'quoteTitle' => $english ? 'Service promise' : 'وعد الخدمة',
            'author' => $english ? 'Digital Services Team' : 'فريق الخدمات الرقمية',
            'authorTitle' => $english ? 'Customer experience' : 'تجربة المستفيد',
            'avatar' => $english ? 'DS' : 'خد',
            'cite' => '#service-promise',
        ]],
    ],

    'saudi-riyal' => [
        'extra-small' => ['Extra small', 'صغير جدًا', ['size' => 'xs']],
        '2xl' => ['2XL', 'كبير 2XL', ['size' => '2xl']],
        '3xl' => ['3XL', 'كبير 3XL', ['size' => '3xl']],
        '2xs' => ['2XS', 'صغير 2XS', ['size' => '2xs']],
        'base' => ['Base size', 'الحجم الأساسي', ['size' => 'base']],
        'inverted' => ['Inverted', 'لون معكوس', ['tone' => 'inverted']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'extra-large' => ['Extra large', 'كبير جدًا', ['size' => 'xl']],
        'success' => ['Success tone', 'نغمة النجاح', ['tone' => 'success']],
        'error' => ['Error tone', 'نغمة الخطأ', ['tone' => 'error']],
        'brand' => ['Brand tone', 'نغمة العلامة', ['tone' => 'brand']],
        'muted' => ['Muted tone', 'نغمة خافتة', ['tone' => 'muted']],
        'arabic-numerals' => ['Arabic numerals', 'أرقام عربية', ['numerals' => 'arab']],
        'automatic-numerals' => ['Automatic numerals', 'أرقام تلقائية', ['numerals' => 'auto', 'value' => 12345.67]],
        'negative' => ['Negative amount', 'مبلغ سالب', ['value' => -1250.5]],
        'written-value' => ['Written value', 'قيمة مكتوبة', ['value' => $english ? '1.2 million' : '1.2 مليون']],
        'symbol-only' => ['Symbol only', 'الرمز فقط', ['symbolOnly' => true]],
        'coin-symbol' => ['Coin symbol', 'رمز عملة', ['symbolOnly' => true, 'appearance' => 'coin']],
    ],

    'status-tag' => [
        'neutral' => ['Neutral', 'محايد', ['tone' => 'neutral']],
        'error' => ['Error', 'خطأ', ['tone' => 'error']],
        'warning' => ['Warning', 'تحذير', ['tone' => 'warning']],
        'info' => ['Info', 'معلومات', ['tone' => 'info']],
        'ghost' => ['Ghost', 'شفاف', ['status' => 'ghost']],
        'inverted' => ['Inverted', 'معكوس', ['status' => 'inverted']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
    ],

    'structured-list' => [
        'no-selection' => ['Without row selection', 'دون تحديد الصفوف', ['selectable' => false]],
        'compact' => ['Compact', 'مضغوط', ['compact' => true]],
        'contained' => ['Contained', 'محتوى', ['contained' => true]],
        'without-row-dividers' => ['Without row dividers', 'من دون فواصل الصفوف', ['rowDivider' => false]],
        'without-column-dividers' => ['Without column dividers', 'من دون فواصل الأعمدة', ['colDivider' => false]],
        'end-aligned' => ['End-aligned cells', 'خلايا بمحاذاة النهاية', [
            'columns' => [
                'id' => ['label' => '#', 'align' => 'end'],
                'city' => ['label' => $english ? 'City' : 'المدينة', 'align' => 'end'],
                'status' => ['label' => $english ? 'Status' : 'الحالة', 'align' => 'end'],
            ],
        ]],
        'selected-row' => ['Selected row', 'صف محدد', [
            'selectable' => true,
            'rows' => [
                ['id' => 2048, 'city' => $english ? 'Riyadh' : 'الرياض', 'status' => $english ? 'Approved' : 'معتمد', 'selected' => true],
                ['id' => 1024, 'city' => $english ? 'Jeddah' : 'جدة', 'status' => $english ? 'Pending' : 'قيد المراجعة'],
            ],
        ]],
        'empty' => ['Empty', 'فارغ', [
            'rows' => [],
            'emptyMessage' => $english ? 'No records found' : 'لم تُعثر على سجلات',
        ]],
    ],

    'table' => [
        'no-selection' => ['Without row selection', 'دون تحديد الصفوف', ['selectable' => false]],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
        'striped' => ['Striped', 'مخطط', ['striped' => true]],
        'contained' => ['Contained', 'محتوى', ['contained' => true]],
        'compact' => ['Compact', 'مضغوط', ['structured' => true, 'compact' => true]],
        'without-row-dividers' => ['Without row dividers', 'من دون فواصل الصفوف', ['structured' => true, 'rowDivider' => false]],
        'without-column-dividers' => ['Without column dividers', 'من دون فواصل الأعمدة', ['structured' => true, 'colDivider' => false]],
        'structured' => ['Structured mode', 'وضع القائمة المنظمة', [
            'structured' => true,
            'compact' => true,
            'rowDivider' => false,
            'colDivider' => false,
        ]],
        'sticky-header' => ['Sticky header', 'رأس ثابت', ['stickyHeader' => true, 'maxHeight' => '240px']],
        'scrollable' => ['Scrollable', 'قابل للتمرير', ['maxHeight' => '160px']],
        'filterable' => ['Filterable', 'قابل للتصفية', [
            'columns' => [
                'id' => ['label' => '#', 'sortable' => true],
                'city' => ['label' => $english ? 'City' : 'المدينة', 'filterable' => true],
                'status' => $english ? 'Status' : 'الحالة',
            ],
        ]],
        'selected' => ['Selected row', 'صف محدد', [
            'selectable' => true,
            'selected' => [2048],
        ]],
        'center-aligned' => ['Centered columns', 'أعمدة متمركزة', [
            'columns' => [
                'id' => ['label' => '#', 'align' => 'center', 'sortable' => true],
                'city' => ['label' => $english ? 'City' : 'المدينة', 'align' => 'center'],
                'status' => ['label' => $english ? 'Status' : 'الحالة', 'align' => 'center'],
            ],
        ]],
        'end-aligned' => ['End-aligned columns', 'أعمدة بمحاذاة النهاية', [
            'columns' => [
                'id' => ['label' => '#', 'align' => 'end', 'sortable' => true],
                'city' => ['label' => $english ? 'City' : 'المدينة', 'align' => 'end'],
                'status' => ['label' => $english ? 'Status' : 'الحالة', 'align' => 'end'],
            ],
        ]],
        'sort-ascending' => ['Sorted ascending', 'فرز تصاعدي', [
            'columns' => [
                'id' => ['label' => '#', 'sortable' => true, 'sortDirection' => 'asc'],
                'city' => $english ? 'City' : 'المدينة',
                'status' => $english ? 'Status' : 'الحالة',
            ],
        ]],
        'sort-descending' => ['Sorted descending', 'فرز تنازلي', [
            'columns' => [
                'id' => ['label' => '#', 'sortable' => true, 'sortDirection' => 'desc'],
                'city' => $english ? 'City' : 'المدينة',
                'status' => $english ? 'Status' : 'الحالة',
            ],
        ]],
        'filter-active' => ['Active filter', 'مرشح نشط', [
            'columns' => [
                'id' => ['label' => '#', 'sortable' => true],
                'city' => ['label' => $english ? 'City' : 'المدينة', 'filterable' => true, 'filterActive' => true],
                'status' => $english ? 'Status' : 'الحالة',
            ],
        ]],
        'empty' => ['Empty', 'فارغ', [
            'rows' => [],
            'emptyMessage' => $english ? 'No applications found' : 'لم تُعثر على طلبات',
        ]],
    ],

    'tag' => [
        'default-tone' => ['Default tone', 'اللون الافتراضي', ['variant' => 'default', 'dismissible' => true]],
        'icon-only' => ['Icon-only label', 'تسمية بأيقونة فقط', [
            'iconOnly' => true,
            'label' => $english ? 'Approved' : 'معتمد',
            'startIcon' => '✓',
        ]],
        'primary' => ['Primary', 'أساسي', ['variant' => 'primary']],
        'secondary' => ['Secondary', 'ثانوي', ['variant' => 'secondary']],
        'outline' => ['Outline', 'مخطط', ['variant' => 'outline']],
        'destructive' => ['Destructive', 'تحذيري', ['variant' => 'destructive']],
        'destructive-subtle' => ['Destructive subtle', 'تحذيري خافت', ['variant' => 'destructive-subtle']],
        'success' => ['Success', 'نجاح', ['variant' => 'success']],
        'warning' => ['Warning', 'تحذير', ['variant' => 'warning']],
        'info' => ['Info', 'معلومات', ['variant' => 'info']],
        'primary-subtle' => ['Primary subtle', 'أساسي خافت', ['variant' => 'primary-subtle']],
        'secondary-subtle' => ['Secondary subtle', 'ثانوي خافت', ['variant' => 'secondary-subtle']],
        'success-subtle' => ['Success subtle', 'نجاح خافت', ['variant' => 'success-subtle']],
        'warning-subtle' => ['Warning subtle', 'تحذير خافت', ['variant' => 'warning-subtle']],
        'info-subtle' => ['Info subtle', 'معلومات خافتة', ['variant' => 'info-subtle']],
        'on-color' => ['On color', 'على لون', ['variant' => 'on-color']],
        'squared' => ['Squared', 'مربع', ['shape' => 'squared']],
        'outlined' => ['Outlined', 'محدّد', ['outlined' => true]],
        'dismissible' => ['Dismissible', 'قابل للإغلاق', [
            'dismissible' => true,
            'closeLabel' => $english ? 'Remove status' : 'إزالة الحالة',
        ]],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'large' => ['Large', 'كبير', ['size' => 'lg']],
    ],

    'timeline' => [
        'horizontal' => ['Horizontal', 'أفقي', ['orientation' => 'horizontal']],
        'small' => ['Small', 'صغير', ['size' => 'sm']],
        'default-status' => ['Default status', 'الحالة الافتراضية', [
            'items' => [
                ['label' => $english ? 'Request received' : 'تم استلام الطلب', 'time' => '09:15', 'status' => 'default'],
                ['label' => $english ? 'Processing started' : 'بدأت المعالجة', 'time' => '10:00', 'status' => 'default'],
            ],
        ]],
        'info-status' => ['Info status', 'حالة معلومات', [
            'items' => [
                ['label' => $english ? 'Review started' : 'بدأت المراجعة', 'time' => '09:15', 'status' => 'info'],
                ['label' => $english ? 'Reviewer assigned' : 'تم تعيين المراجع', 'time' => '10:00', 'status' => 'info'],
            ],
        ]],
        'warning' => ['Warning step', 'خطوة تحذيرية', [
            'items' => [
                ['label' => $english ? 'Review request' : 'مراجعة الطلب', 'time' => '09:15', 'status' => 'warning'],
                ['label' => $english ? 'Awaiting document' : 'بانتظار المستند', 'time' => '10:00', 'status' => 'info'],
            ],
        ]],
        'error' => ['Error step', 'خطوة خطأ', [
            'items' => [
                ['label' => $english ? 'Document rejected' : 'رُفض المستند', 'time' => '11:20', 'status' => 'error'],
                ['label' => $english ? 'Correction needed' : 'يلزم التصحيح', 'time' => '11:45', 'status' => 'default'],
            ],
        ]],
        'completed' => ['Completed steps', 'خطوات مكتملة', [
            'items' => [
                ['label' => $english ? 'Submitted' : 'قُدّم الطلب', 'time' => '09:15', 'status' => 'success'],
                ['label' => $english ? 'Approved' : 'تم الاعتماد', 'time' => '10:00', 'status' => 'success'],
            ],
        ]],
        'all-statuses' => ['All statuses', 'كل الحالات', [
            'items' => [
                ['label' => $english ? 'Information' : 'معلومات', 'time' => '09:00', 'status' => 'info'],
                ['label' => $english ? 'Completed' : 'مكتمل', 'time' => '09:30', 'status' => 'success'],
                ['label' => $english ? 'Needs attention' : 'يحتاج إلى انتباه', 'time' => '10:00', 'status' => 'warning'],
                ['label' => $english ? 'Failed' : 'فشل', 'time' => '10:30', 'status' => 'error'],
                ['label' => $english ? 'Queued' : 'في الانتظار', 'time' => '11:00', 'status' => 'default'],
            ],
        ]],
    ],
];
