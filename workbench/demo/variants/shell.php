<?php

declare(strict_types=1);

/*
 * App-shell and provider examples used by the demo variant picker.
 *
 * The file is required from a scope that already has the current `$ar` flag.
 * Each entry is [English label, Arabic label, property overrides].  The
 * overrides are merged onto Examples::props(), so only non-default values
 * belong here.  Values intentionally stay serialisable: no closures, HTML or
 * rendered view objects are needed to demonstrate these variants.
 */

return [
    'header' => [
        'inline-action' => ['Inline action icon', 'أيقونة بجانب النص', [
            'actions' => [['label' => $ar ? 'المساعدة' : 'Help', 'href' => '#help', 'icon' => '?', 'iconPosition' => 'inline']],
        ]],
        'top-action' => ['Action icon above label', 'أيقونة فوق النص', [
            'actions' => [['label' => $ar ? 'المساعدة' : 'Help', 'href' => '#help', 'icon' => '?', 'iconPosition' => 'top']],
        ]],
        'icon-only' => ['Icon-only action', 'إجراء بأيقونة فقط', [
            'actions' => [['label' => $ar ? 'المساعدة' : 'Help', 'href' => '#help', 'icon' => '?', 'iconOnly' => true]],
        ]],
        'submenu-icons' => ['Simple and boxed submenu icons', 'أيقونات بسيطة ومؤطّرة', [
            'items' => [['label' => $ar ? 'الخدمات' : 'Services', 'items' => [
                ['label' => $ar ? 'طلب جديد' : 'New request', 'href' => '#create', 'icon' => '+', 'iconStyle' => 'simple'],
                ['label' => $ar ? 'المساعدة' : 'Help', 'href' => '#help', 'icon' => '?', 'iconStyle' => 'boxed'],
            ]]],
        ]],
        'full-width' => [
            'Full-width header',
            'ترويسة بعرض كامل',
            ['fullWidth' => true],
        ],
        'nested-navigation' => [
            'Nested navigation',
            'تنقل متداخل',
            [
                'items' => [
                    [
                        'label' => $ar ? 'الطلبات' : 'Requests',
                        'href' => '#requests',
                        'active' => true,
                    ],
                    [
                        'label' => $ar ? 'الخدمات' : 'Services',
                        'items' => [
                            [
                                'label' => $ar ? 'تجديد الرخصة' : 'Renew a licence',
                                'description' => $ar ? 'إدارة التراخيص الرقمية' : 'Manage digital licences',
                                'href' => '#licences',
                            ],
                            [
                                'label' => $ar ? 'دليل الخدمات' : 'Service directory',
                                'description' => $ar ? 'اعثر على الخدمة المناسبة' : 'Find the right service',
                                'href' => '#directory',
                            ],
                        ],
                    ],
                    [
                        'label' => $ar ? 'تواصل معنا' : 'Contact us',
                        'href' => '#contact',
                    ],
                ],
            ],
        ],
        'dark-submenu' => [
            'Dark navigation submenu',
            'قائمة تنقل فرعية داكنة',
            [
                'background' => 'dark',
                'items' => [
                    [
                        'label' => $ar ? 'الخدمات' : 'Services',
                        'items' => [
                            [
                                'label' => $ar ? 'الخدمات الحكومية' : 'Government services',
                                'description' => $ar ? 'الوصول إلى الخدمات الرقمية' : 'Access digital services',
                                'href' => '#services',
                            ],
                        ],
                    ],
                    [
                        'label' => $ar ? 'المساعدة' : 'Help',
                        'href' => '#help',
                    ],
                ],
            ],
        ],
    ],

    'footer' => [
        'dark-background' => [
            'Dark footer',
            'تذييل داكن',
            ['background' => 'dark'],
        ],
        'underlined-legal-links' => [
            'Underlined legal links',
            'روابط قانونية مسطّرة',
            [
                'items' => [
                    [
                        'label' => $ar ? 'المساعدة والدعم' : 'Help and support',
                        'items' => [
                            [
                                'label' => $ar ? 'تواصل معنا' : 'Contact us',
                                'href' => '#contact',
                            ],
                            [
                                'label' => $ar ? 'إمكانية الوصول' : 'Accessibility',
                                'href' => '#accessibility',
                            ],
                        ],
                    ],
                    [
                        'label' => $ar ? 'قانوني' : 'Legal',
                        'items' => [
                            [
                                'label' => $ar ? 'خريطة الموقع' : 'Sitemap',
                                'href' => '#sitemap',
                                'underline' => true,
                            ],
                            [
                                'label' => $ar ? 'الخصوصية' : 'Privacy',
                                'href' => '#privacy',
                                'underline' => true,
                            ],
                        ],
                    ],
                ],
                'legal' => $ar ? 'روابط قانونية' : 'Legal links',
                'meta' => $ar ? 'آخر تحديث: 2026' : 'Last updated: 2026',
            ],
        ],
        'legal-only' => [
            'Legal-only footer',
            'تذييل قانوني فقط',
            [
                'items' => null,
                'legal' => $ar ? 'الخصوصية · الشروط · خريطة الموقع' : 'Privacy · Terms · Sitemap',
                'caption' => $ar ? 'منصة الخدمات الحكومية الرقمية' : 'Digital government services platform',
                'meta' => $ar ? 'حقوق النشر محفوظة' : 'All rights reserved',
                'logos' => $ar ? 'شعار الجهة الحكومية' : 'Government entity logo',
            ],
        ],
    ],

    'logo-placeholder' => [
        'medium' => [
            'Medium logo',
            'شعار متوسط',
            [
                'size' => 'md',
                'label' => $ar ? 'منصة الخدمات' : 'Services platform',
            ],
        ],
        'large' => [
            'Large logo',
            'شعار كبير',
            [
                'size' => 'lg',
                'label' => $ar ? 'منصة الخدمات الرقمية' : 'Digital services platform',
            ],
        ],
        'stacked' => [
            'Stacked logo',
            'شعار رأسي',
            [
                'layout' => 'top',
                'label' => $ar ? 'بوابة الخدمات' : 'Services portal',
            ],
        ],
        'custom-mark' => [
            'Custom mark',
            'علامة مخصصة',
            [
                'mark' => 'DGA',
                'label' => $ar ? 'بوابة حكومية' : 'Government portal',
            ],
        ],
        'large-stacked' => [
            'Large stacked logo',
            'شعار رأسي كبير',
            [
                'size' => 'lg',
                'layout' => 'top',
                'label' => $ar ? 'منصة الخدمات الوطنية' : 'National services platform',
            ],
        ],
    ],

    'second-nav-header' => [
        'primary-background' => [
            'Primary background',
            'خلفية أساسية',
            ['background' => 'primary'],
        ],
        'full-width' => [
            'Full-width secondary navigation',
            'تنقل ثانوي بعرض كامل',
            ['fullWidth' => true],
        ],
        'without-divider' => [
            'Without divider',
            'بدون فاصل',
            ['divider' => false],
        ],
        'icon-links' => [
            'Links with icons',
            'روابط مع أيقونات',
            [
                'items' => [
                    [
                        'label' => $ar ? 'الطلبات' : 'Requests',
                        'href' => '#requests',
                        'active' => true,
                        'icon' => '◆',
                    ],
                    [
                        'label' => $ar ? 'الخدمات' : 'Services',
                        'href' => '#services',
                        'icon' => '◇',
                    ],
                ],
            ],
        ],
        'primary-full-width' => [
            'Primary full-width navigation',
            'تنقل أساسي بعرض كامل',
            [
                'background' => 'primary',
                'fullWidth' => true,
                'divider' => false,
            ],
        ],
    ],

    'sidebar' => [
        'floating' => [
            'Floating sidebar',
            'شريط جانبي عائم',
            ['variant' => 'floating'],
        ],
        'inset' => [
            'Inset sidebar',
            'شريط جانبي داخلي',
            ['variant' => 'inset'],
        ],
        'no-collapse' => [
            'Fixed sidebar',
            'شريط جانبي ثابت',
            ['collapsible' => 'none'],
        ],
        'offcanvas' => [
            'Off-canvas sidebar',
            'شريط جانبي خارج اللوحة',
            ['collapsible' => 'offcanvas'],
        ],
        'end-side' => [
            'Sidebar on the end side',
            'شريط جانبي في الجهة النهائية',
            ['side' => 'end'],
        ],
        'compact' => [
            'Compact menu items',
            'عناصر قائمة مدمجة',
            ['size' => 'sm'],
        ],
        'spacious' => [
            'Large menu items',
            'عناصر قائمة كبيرة',
            ['size' => 'lg'],
        ],
        'nested-menu' => [
            'Nested menu',
            'قائمة متداخلة',
            [
                'items' => [
                    [
                        'label' => $ar ? 'لوحة التحكم' : 'Dashboard',
                        'href' => '#dashboard',
                        'active' => true,
                    ],
                    [
                        'label' => $ar ? 'الخدمات' : 'Services',
                        'expanded' => false,
                        'items' => [
                            [
                                'label' => $ar ? 'الرخص' : 'Licences',
                                'href' => '#licences',
                            ],
                            [
                                'label' => $ar ? 'التصاريح' : 'Permits',
                                'href' => '#permits',
                            ],
                        ],
                    ],
                    [
                        'label' => $ar ? 'الإشعارات' : 'Notifications',
                        'href' => '#notifications',
                        'trailing' => '8',
                    ],
                ],
            ],
        ],
        'collapsed' => [
            'Initially collapsed rail',
            'شريط مطوي مبدئيًا',
            ['defaultOpen' => false],
        ],
        'responsive' => [
            'Responsive breakpoint',
            'نقطة توقف متجاوبة',
            ['mobileBreakpoint' => 1024],
        ],
        'custom-shortcut' => [
            'Custom keyboard shortcut',
            'اختصار لوحة مفاتيح مخصص',
            ['keyboardShortcut' => 'm'],
        ],
    ],

    'dga-provider' => [
        'sa-green-theme' => ['Saudi green', 'الأخضر السعودي', ['theme' => 'sa-green']],
        'article-root' => ['Article element', 'عنصر article', ['as' => 'article']],
        'aside-root' => ['Aside element', 'عنصر aside', ['as' => 'aside']],
        'nav-root' => ['Nav element', 'عنصر nav', ['as' => 'nav']],
        'header-root' => ['Header element', 'عنصر header', ['as' => 'header']],
        'footer-root' => ['Footer element', 'عنصر footer', ['as' => 'footer']],
        'span-root' => ['Span element', 'عنصر span', ['as' => 'span']],
        'light-mode' => ['Light mode', 'المظهر الفاتح', ['mode' => 'light']],
        'dark-mode' => [
            'Dark mode',
            'الوضع الداكن',
            ['mode' => 'dark'],
        ],
        'lavender-theme' => [
            'Lavender brand theme',
            'سمة العلامة البنفسجية',
            ['theme' => 'lavender'],
        ],
        'gray-theme' => [
            'Gray brand theme',
            'سمة العلامة الرمادية',
            ['theme' => 'gray'],
        ],
        'gold-theme' => [
            'Gold brand theme',
            'سمة العلامة الذهبية',
            ['theme' => 'gold'],
        ],
        'success-theme' => [
            'Success brand theme',
            'سمة العلامة الخضراء',
            ['theme' => 'success'],
        ],
        'info-theme' => [
            'Info brand theme',
            'سمة العلامة المعلوماتية',
            ['theme' => 'info'],
        ],
        'warning-theme' => [
            'Warning brand theme',
            'سمة العلامة التحذيرية',
            ['theme' => 'warning'],
        ],
        'error-theme' => [
            'Error brand theme',
            'سمة العلامة التحذيرية الحمراء',
            ['theme' => 'error'],
        ],
        'section-root' => [
            'Section root element',
            'عنصر جذر من نوع قسم',
            ['as' => 'section'],
        ],
        'dark-lavender' => [
            'Dark lavender provider',
            'مزود بنفسجي داكن',
            [
                'mode' => 'dark',
                'theme' => 'lavender',
            ],
        ],
    ],
];
