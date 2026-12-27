@php
    $prefix = $ar ? '#ar/' : '#';
    $account = $ar ? 'سارة القحطاني' : 'Sara Al-Qahtani';
    $spaces = $ar ? ['خدمات الأفراد', 'خدمات المنشآت'] : ['Citizen services', 'Business services'];
@endphp
<section class="fi-section sample-section" aria-labelledby="nav-menus">
    <div class="fi-section-header">
        <h2 class="fi-section-header-heading" id="nav-menus">{{ $ar ? 'قوائم اللوحة' : 'Panel menus' }}</h2>
    </div>
    <div class="fi-section-content-ctn">
        <div class="fi-section-content sample-grid">
            <div class="fi-tenant-menu" data-native="TenantMenu" data-keywords="workspace switcher مساحة العمل">
                <details class="sample-menu">
                    <summary class="fi-tenant-menu-trigger">
                        <x-filament::icon icon="heroicon-o-building-office-2" />
                        <span class="fi-tenant-menu-trigger-text" id="workspace">{{ $spaces[0] }}</span>
                        <x-filament::icon icon="heroicon-m-chevron-down" />
                    </summary>
                    <div class="fi-dropdown-panel">
                        <div class="fi-dropdown-list">
                            @foreach ($spaces as $space)
                                <button type="button" class="fi-dropdown-list-item" data-workspace aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $space }}</button>
                            @endforeach
                        </div>
                    </div>
                </details>
            </div>
            <div class="fi-user-menu" data-native="UserMenu Avatar" data-keywords="user account المستخدم الحساب">
                <details class="sample-menu">
                    <summary class="fi-user-menu-trigger">
                        <span class="fi-avatar fi-user-avatar" aria-hidden="true">{{ $ar ? 'س' : 'SA' }}</span>
                        <span class="fi-user-menu-trigger-text">{{ $account }}</span>
                        <x-filament::icon icon="heroicon-m-chevron-down" />
                    </summary>
                    <div class="fi-dropdown-panel">
                        <div class="fi-dropdown-list">
                            <a class="fi-dropdown-list-item" href="{{ $prefix }}notifications">{{ $ar ? 'الإشعارات' : 'Notifications' }}</a>
                            <a class="fi-dropdown-list-item" href="{{ $prefix }}login">{{ $ar ? 'شاشة الدخول' : 'Sign-in screen' }}</a>
                        </div>
                    </div>
                </details>
            </div>
            <div class="sample-field" data-native="ThemeSwitcher">
                <h3 id="color-scheme">{{ $ar ? 'المظهر' : 'Appearance' }}</h3>
                <div role="group" aria-labelledby="color-scheme" class="fi-theme-switcher">
                    @foreach (['light' => ['sun', 'Light', 'فاتح'], 'dark' => ['moon', 'Dark', 'داكن'], 'system' => ['computer-desktop', 'System', 'النظام']] as $mode => $option)
                        <button type="button" class="fi-theme-switcher-btn" data-mode="{{ $mode }}">
                            <x-filament::icon :icon="'heroicon-o-'.$option[0]" />{{ $option[$ar ? 2 : 1] }}
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="sample-field" data-native="GlobalSearch" data-keywords="بحث">
                <h3>{{ $ar ? 'البحث في اللوحة' : 'Global search' }}</h3>
                <x-filament::button id="search-demo" color="gray" icon="heroicon-o-magnifying-glass" aria-haspopup="dialog">
                    {{ $ar ? 'ابحث عن مكوّن' : 'Find a component' }}
                </x-filament::button>
            </div>
        </div>
    </div>
</section>
<section class="fi-section sample-section" aria-labelledby="nav-pages">
    <div class="fi-section-header">
        <h2 class="fi-section-header-heading" id="nav-pages">{{ $ar ? 'روابط الصفحات' : 'Page navigation' }}</h2>
    </div>
    <div class="fi-section-content-ctn">
        <div class="fi-section-content sample-grid">
            <div class="sample-wide" data-native="Breadcrumbs">
                <x-filament::breadcrumbs :breadcrumbs="[$prefix.'requests' => $ar ? 'بوابة الخدمات' : 'Service portal', $prefix.'tables' => $ar ? 'السجلات' : 'Records', $ar ? 'الطلب 2048' : 'Request 2048']" />
            </div>
            <nav class="sample-wide" data-native="TopNavigation" aria-label="{{ $ar ? 'صفحات الخدمات' : 'Service pages' }}">
                <ul class="sample-actions fi-topbar-nav-groups">
                    @foreach (['requests' => ['inbox', 'Requests', 'الطلبات'], 'tables' => ['table-cells', 'Tables', 'الجداول'], 'widgets' => ['chart-bar', 'Widgets', 'الأدوات']] as $pageId => $nav)
                        <li class="fi-topbar-item">
                            <a class="fi-topbar-item-btn" href="{{ $prefix.$pageId }}"><x-filament::icon :icon="'heroicon-o-'.$nav[0]" />
                                <span class="fi-topbar-item-label">{{ $nav[$ar ? 2 : 1] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div class="sample-wide" data-native="SubNavigation">
                <h3 id="nav-related">{{ $ar ? 'صفحات ذات صلة' : 'Related pages' }}</h3>
                <nav class="fi-page-sub-navigation-tabs" aria-labelledby="nav-related">
                    <div class="fi-tabs fi-contained">
                        @foreach (['layouts' => ['Layouts', 'التخطيطات'], 'infolists' => ['Infolists', 'قوائم المعلومات'], 'actions' => ['Actions', 'الإجراءات']] as $pageId => $label)
                            <a class="fi-tabs-item" href="{{ $prefix.$pageId }}"><span class="fi-tabs-item-label">{{ $label[$ar ? 1 : 0] }}</span></a>
                        @endforeach
                    </div>
                </nav>
                <div class="fi-page-sub-navigation-dropdown">
                    <x-filament::input.wrapper>
                        <x-filament::input.select aria-labelledby="nav-related" id="related">
                            <option value="">{{ $ar ? 'اختر صفحة' : 'Choose a page' }}</option>
                            <option value="layouts">{{ $ar ? 'التخطيطات' : 'Layouts' }}</option>
                            <option value="infolists">{{ $ar ? 'قوائم المعلومات' : 'Infolists' }}</option>
                            <option value="actions">{{ $ar ? 'الإجراءات' : 'Actions' }}</option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
            </div>
        </div>
    </div>
</section>
