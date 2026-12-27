@php
    $labels = $ar ? [
        'title' => 'الإشعارات والتنبيهات',
        'description' => 'إشعارات Filament المنبثقة والحالة والإشعارات المخزنة.',
        'toasts' => 'إشعارات منبثقة',
        'toastsDescription' => 'رسائل النجاح والتنبيه والخطأ والمعلومات.',
        'database' => 'إشعارات قاعدة البيانات',
        'databaseDescription' => 'حالة مقروء وغير مقروء مع إجراءات آمنة.',
        'success' => 'تم حفظ الطلب بنجاح.',
        'warning' => 'تحتاج بعض الحقول إلى مراجعة.',
        'danger' => 'تعذر تنفيذ العملية التجريبية.',
        'info' => 'لديك تحديث جديد في الطلب.',
        'unread' => 'غير مقروء',
        'read' => 'مقروء',
        'markRead' => 'تحديد كمقروء',
        'markAll' => 'تحديد الكل كمقروء',
        'clear' => 'مسح الكل',
        'show' => 'إظهار الإشعار',
        'dismiss' => 'إغلاق',
        'request' => 'تم تحديث الطلب 2048',
        'requestText' => 'أصبح الطلب قيد المراجعة.',
        'payment' => 'اكتمل التحقق',
        'paymentText' => 'تم التحقق من المستندات المرفقة.',
        'loading' => 'جارٍ تحميل الإشعارات…',
        'empty' => 'لا توجد إشعارات جديدة',
    ] : [
        'title' => 'Notifications and feedback',
        'description' => 'Filament toast, status and stored notification patterns.',
        'toasts' => 'Toast notifications',
        'toastsDescription' => 'Success, warning, danger and information messages.',
        'database' => 'Database notifications',
        'databaseDescription' => 'Read and unread states with safe actions.',
        'success' => 'Request saved successfully.',
        'warning' => 'Some fields need your review.',
        'danger' => 'The sample action could not be completed.',
        'info' => 'Your request has a new update.',
        'unread' => 'Unread',
        'read' => 'Read',
        'markRead' => 'Mark as read',
        'markAll' => 'Mark all as read',
        'clear' => 'Clear all',
        'show' => 'Show notification',
        'dismiss' => 'Dismiss',
        'request' => 'Request 2048 updated',
        'requestText' => 'The request is now in review.',
        'payment' => 'Verification completed',
        'paymentText' => 'The uploaded documents were verified.',
        'loading' => 'Loading notifications…',
        'empty' => 'No new notifications',
    ];
@endphp

<section class="fi-section sample-section native-notifications" aria-labelledby="notifications-toasts-title">
    <div class="fi-section-header"><div>
        <h2 class="fi-section-header-heading" id="notifications-toasts-title">{{ $labels['toasts'] }}</h2>
        <p class="fi-section-header-description">{{ $labels['toastsDescription'] }}</p>
    </div></div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field sample-wide" data-native="Notification NotificationToast">
            <span class="fi-fo-field-label">{{ $labels['show'] }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-success" type="button" data-notification="success">{{ $labels['success'] }}</button>
                <button class="fi-btn fi-color fi-color-warning" type="button" data-notification="warning">{{ $labels['warning'] }}</button>
                <button class="fi-btn fi-color fi-color-danger" type="button" data-notification="danger">{{ $labels['danger'] }}</button>
                <button class="fi-btn fi-color fi-color-info" type="button" data-notification="info">{{ $labels['info'] }}</button>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="Notification InlineNotification">
            <span class="fi-fo-field-label">{{ $labels['toasts'] }}</span>
            <div class="fi-no native-notification-stack" role="status" aria-atomic="false" aria-live="polite">
                <div class="fi-no-notification fi-inline fi-color fi-color-success fi-status-success" data-notification-card="success">
                    <div class="fi-no-notification-icon fi-color fi-color-success"><x-filament::icon icon="heroicon-o-check-circle" /></div>
                    <div class="fi-no-notification-main">
                        <div class="fi-no-notification-text">
                            <h3 class="fi-no-notification-title">{{ $labels['success'] }}</h3>
                            <time class="fi-no-notification-date">{{ $ar ? 'منذ لحظات' : 'Just now' }}</time>
                        </div>
                    </div>
                    <button class="fi-no-notification-close-btn fi-icon-btn" type="button" aria-label="{{ $labels['dismiss'] }}" data-dismiss-notification="success">
                        <x-filament::icon icon="heroicon-o-x-mark" />
                    </button>
                </div>
                <div class="fi-no-notification fi-inline fi-color fi-color-info fi-status-info" data-notification-card="info">
                    <div class="fi-no-notification-icon fi-color fi-color-info"><x-filament::icon icon="heroicon-o-information-circle" /></div>
                    <div class="fi-no-notification-main">
                        <div class="fi-no-notification-text">
                            <h3 class="fi-no-notification-title">{{ $labels['info'] }}</h3>
                            <time class="fi-no-notification-date">{{ $ar ? 'منذ دقيقة' : 'A minute ago' }}</time>
                        </div>
                    </div>
                    <button class="fi-no-notification-close-btn fi-icon-btn" type="button" aria-label="{{ $labels['dismiss'] }}" data-dismiss-notification="info">
                        <x-filament::icon icon="heroicon-o-x-mark" />
                    </button>
                </div>
            </div>
        </div>
        <div class="sample-field" data-native="NotificationLoading">
            <span class="fi-fo-field-label">{{ $labels['loading'] }}</span>
            <button class="fi-btn fi-color-gray" type="button" data-notification-loading><span class="fi-loading-indicator" aria-hidden="true"></span>{{ $labels['loading'] }}</button>
        </div>
        <div class="sample-field" data-native="NotificationDismissible">
            <span class="fi-fo-field-label">{{ $labels['dismiss'] }}</span>
            <span class="fi-no-notification fi-inline fi-color fi-color-warning fi-status-warning native-notification-inline">
                <span class="fi-no-notification-icon fi-color fi-color-warning">
                    <x-filament::icon icon="heroicon-o-exclamation-triangle" />
                </span>
                <span class="fi-no-notification-main">
                    <span class="fi-no-notification-text">
                        <span class="fi-no-notification-body">{{ $labels['warning'] }}</span>
                    </span>
                </span>
                <button class="fi-no-notification-close-btn fi-icon-btn" type="button" aria-label="{{ $labels['dismiss'] }}" data-dismiss-notification="warning">
                    <x-filament::icon icon="heroicon-o-x-mark" />
                </button>
            </span>
        </div>
    </div></div>
</section>

<section class="fi-section sample-section native-notifications" aria-labelledby="notifications-database-title">
    <div class="fi-section-header"><div>
        <h2 class="fi-section-header-heading" id="notifications-database-title">{{ $labels['database'] }}</h2>
        <p class="fi-section-header-description">{{ $labels['databaseDescription'] }}</p>
    </div></div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field sample-wide" data-native="DatabaseNotifications">
            <div class="native-database-notifications fi-no-database">
                <div class="native-database-header">
                    <div><h3 class="fi-modal-heading">{{ $labels['database'] }} <span class="fi-badge fi-color fi-color-primary fi-size-xs" id="native-unread-count"><span class="fi-badge-label">2</span></span></h3><p class="fi-modal-description">{{ $labels['databaseDescription'] }}</p></div>
                    <div class="fi-ac">
                        <button class="fi-btn fi-size-sm fi-color-gray" type="button" data-mark-all>{{ $labels['markAll'] }}</button>
                        <button class="fi-btn fi-size-sm fi-color-gray" type="button" data-clear-all>{{ $labels['clear'] }}</button>
                    </div>
                </div>
                <div class="fi-no-notifications" role="list" aria-label="{{ $labels['database'] }}">
                    <article class="fi-no-notification-ctn fi-no-notification-unread-ctn" role="listitem" data-db-notification data-unread="true">
                        <span class="fi-sr-only">{{ $labels['unread'] }}</span>
                        <div class="fi-no-notification fi-inline fi-color fi-color-info fi-status-info">
                            <div class="fi-no-notification-icon fi-color fi-color-info">
                                <x-filament::icon icon="heroicon-o-document-text" />
                            </div>
                            <div class="fi-no-notification-main">
                                <div class="fi-no-notification-text">
                                    <h4 class="fi-no-notification-title">{{ $labels['request'] }}</h4>
                                    <p class="fi-no-notification-body">{{ $labels['requestText'] }}</p>
                                    <time class="fi-no-notification-date">{{ $ar ? 'منذ 5 دقائق' : '5 minutes ago' }}</time>
                                </div>
                            </div>
                            <button class="fi-no-notification-close-btn fi-icon-btn" type="button" aria-label="{{ $labels['markRead'] }}" data-mark-read>
                                <x-filament::icon icon="heroicon-o-check" />
                            </button>
                        </div>
                    </article>
                    <article class="fi-no-notification-ctn fi-no-notification-unread-ctn" role="listitem" data-db-notification data-unread="true">
                        <span class="fi-sr-only">{{ $labels['unread'] }}</span>
                        <div class="fi-no-notification fi-inline fi-color fi-color-success fi-status-success">
                            <div class="fi-no-notification-icon fi-color fi-color-success">
                                <x-filament::icon icon="heroicon-o-check-circle" />
                            </div>
                            <div class="fi-no-notification-main">
                                <div class="fi-no-notification-text">
                                    <h4 class="fi-no-notification-title">{{ $labels['payment'] }}</h4>
                                    <p class="fi-no-notification-body">{{ $labels['paymentText'] }}</p>
                                    <time class="fi-no-notification-date">{{ $ar ? 'منذ 12 دقيقة' : '12 minutes ago' }}</time>
                                </div>
                            </div>
                            <button class="fi-no-notification-close-btn fi-icon-btn" type="button" aria-label="{{ $labels['markRead'] }}" data-mark-read>
                                <x-filament::icon icon="heroicon-o-check" />
                            </button>
                        </div>
                    </article>
                    <article class="fi-no-notification-ctn fi-no-notification-read-ctn" role="listitem" data-db-notification data-unread="false">
                        <div class="fi-no-notification fi-inline fi-color fi-color-warning fi-status-warning">
                            <div class="fi-no-notification-icon fi-color fi-color-warning">
                                <x-filament::icon icon="heroicon-o-exclamation-triangle" />
                            </div>
                            <div class="fi-no-notification-main">
                                <div class="fi-no-notification-text">
                                    <h4 class="fi-no-notification-title">{{ $labels['warning'] }}</h4>
                                    <time class="fi-no-notification-date">{{ $ar ? 'أمس' : 'Yesterday' }}</time>
                                </div>
                            </div>
                            <span class="fi-badge fi-color fi-color-gray fi-size-xs">
                                <span class="fi-badge-label">{{ $labels['read'] }}</span>
                            </span>
                        </div>
                    </article>
                </div>
                <div class="native-database-empty" role="status" hidden>{{ $labels['empty'] }}</div>
            </div>
        </div>
    </div></div>
</section>
