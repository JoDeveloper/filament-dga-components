@php
    $labels = $ar ? [
        'buttons' => 'الأزرار والروابط',
        'buttonsDescription' => 'أحجام الأزرار وحالاتها وألوانها الدلالية.',
        'groups' => 'مجموعات الإجراءات',
        'groupsDescription' => 'إجراءات متجاورة وقائمة منسدلة تستخدم لوحة المفاتيح.',
        'records' => 'إجراءات السجلات',
        'recordsDescription' => 'تعديل سجل أو نسخه أو حذفه من جدول Filament.',
        'types' => 'أنواع الإجراءات',
        'typesDescription' => 'إجراءات الإنشاء والعرض والربط والاستيراد والاختيار مع بيانات تجريبية آمنة.',
        'create' => 'إنشاء طلب',
        'view' => 'عرض',
        'attach' => 'إرفاق',
        'detach' => 'فصل المرفق',
        'associate' => 'ربط',
        'dissociate' => 'إلغاء الربط',
        'import' => 'استيراد',
        'selectRecords' => 'اختيار السجلات',
        'selectAll' => 'اختيار الكل',
        'selectedCount' => 'تم اختيار :count سجلات',
        'openConfirm' => 'حذف الطلب',
        'openSlide' => 'فتح التفاصيل',
        'confirmTitle' => 'حذف الطلب؟',
        'confirmDescription' => 'سيتم حذف الطلب التجريبي من هذه المعاينة فقط.',
        'confirm' => 'حذف',
        'cancel' => 'إلغاء',
        'close' => 'إغلاق',
        'slideTitle' => 'تفاصيل الطلب 2048',
        'slideText' => 'هذه نافذة جانبية تمثل إجراء ViewRecord في Filament.',
        'primary' => 'إرسال للمراجعة',
        'secondary' => 'حفظ كمسودة',
        'outlined' => 'إجراء ثانوي',
        'disabled' => 'غير متاح',
        'loading' => 'جارٍ الحفظ…',
        'menu' => 'المزيد من الإجراءات',
        'edit' => 'تعديل',
        'replicate' => 'نسخ',
        'export' => 'تصدير',
        'delete' => 'حذف',
        'approve' => 'اعتماد',
        'bulk' => 'إجراء جماعي',
        'tooltip' => 'إجراء مع تلميح',
        'saved' => 'تم تنفيذ الإجراء التجريبي.',
        'selected' => 'محدد',
        'request' => 'الطلب',
        'service' => 'الخدمة',
        'status' => 'الحالة',
        'action' => 'الإجراء',
        'review' => 'قيد المراجعة',
        'approved' => 'معتمد',
    ] : [
        'buttons' => 'Buttons and links',
        'buttonsDescription' => 'Button sizes, states and semantic colors.',
        'groups' => 'Action groups',
        'groupsDescription' => 'Grouped actions and a keyboard-friendly dropdown menu.',
        'records' => 'Record actions',
        'recordsDescription' => 'Edit, replicate or delete a record from a Filament table.',
        'types' => 'Action types',
        'typesDescription' => 'Create, view, relationship and import actions with safe mock data.',
        'create' => 'Create request',
        'view' => 'View',
        'attach' => 'Attach',
        'detach' => 'Detach',
        'associate' => 'Associate',
        'dissociate' => 'Dissociate',
        'import' => 'Import',
        'selectRecords' => 'Select records',
        'selectAll' => 'Select all',
        'selectedCount' => ':count records selected',
        'openConfirm' => 'Delete request',
        'openSlide' => 'View details',
        'confirmTitle' => 'Delete request?',
        'confirmDescription' => 'Only the sample request in this preview will be removed.',
        'confirm' => 'Delete',
        'cancel' => 'Cancel',
        'close' => 'Close',
        'slideTitle' => 'Request 2048 details',
        'slideText' => 'This slide-over represents a Filament ViewRecord action.',
        'primary' => 'Send for review',
        'secondary' => 'Save draft',
        'outlined' => 'Secondary action',
        'disabled' => 'Unavailable',
        'loading' => 'Saving…',
        'menu' => 'More actions',
        'edit' => 'Edit',
        'replicate' => 'Replicate',
        'export' => 'Export',
        'delete' => 'Delete',
        'approve' => 'Approve',
        'bulk' => 'Bulk action',
        'tooltip' => 'Action with a tooltip',
        'saved' => 'Sample action completed.',
        'selected' => 'Selected',
        'request' => 'Request',
        'service' => 'Service',
        'status' => 'Status',
        'action' => 'Action',
        'review' => 'In review',
        'approved' => 'Approved',
    ];
@endphp

<section class="fi-section sample-section native-actions" aria-labelledby="actions-buttons-title">
    <div class="fi-section-header"><div>
        <h2 class="fi-section-header-heading" id="actions-buttons-title">{{ $labels['buttons'] }}</h2>
        <p class="fi-section-header-description">{{ $labels['buttonsDescription'] }}</p>
    </div></div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field sample-wide" data-native="Button Action">
            <span class="fi-fo-field-label">{{ $labels['primary'] }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-primary fi-size-sm" type="button" data-native="ButtonAction" data-action="toast" data-message="{{ $labels['saved'] }}">
                    <x-filament::icon icon="heroicon-o-check" />
                    <span>{{ $labels['primary'] }}</span>
                </button>
                <button class="fi-btn fi-color fi-color-primary fi-size-md" type="button" data-action="toast" data-message="{{ $labels['saved'] }}">
                    <x-filament::icon icon="heroicon-o-paper-airplane" />
                    <span>{{ $labels['primary'] }}</span>
                </button>
                <button class="fi-btn fi-color fi-color-primary fi-size-lg" type="button" data-action="toast" data-message="{{ $labels['primary'] }}">
                    <span>{{ $labels['primary'] }}</span>
                    <x-filament::icon icon="heroicon-o-arrow-right" />
                </button>
            </div>
        </div>
        <div class="sample-field" data-native="ButtonVariants">
            <span class="fi-fo-field-label">{{ $labels['secondary'] }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-gray fi-size-md" type="button" data-action="toast" data-message="{{ $labels['saved'] }}">{{ $labels['secondary'] }}</button>
                <button class="fi-btn fi-color fi-color-gray fi-size-md fi-outlined" type="button" data-action="toast" data-message="{{ $labels['saved'] }}">{{ $labels['outlined'] }}</button>
            </div>
        </div>
        <div class="sample-field" data-native="ButtonStates">
            <span class="fi-fo-field-label">{{ $labels['disabled'] }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-gray fi-size-md fi-disabled" type="button" disabled>{{ $labels['disabled'] }}</button>
                <button class="fi-btn fi-color fi-color-primary fi-size-md fi-loading" type="button" data-native="LoadingIndicator" aria-busy="true" disabled><span class="fi-loading-indicator" aria-hidden="true"></span>{{ $labels['loading'] }}</button>
            </div>
        </div>
        <div class="sample-field" data-native="LinkAndTooltip">
            <span class="fi-fo-field-label">{{ $labels['tooltip'] }}</span>
            <div class="sample-actions">
                <a class="fi-link fi-color fi-color-primary" href="#actions-buttons-title" data-action="toast" data-message="{{ $labels['saved'] }}">{{ $labels['tooltip'] }}</a>
                <button class="fi-icon-btn fi-color fi-color-gray" type="button" title="{{ $labels['tooltip'] }}" aria-label="{{ $labels['tooltip'] }}" data-action="toast" data-message="{{ $labels['saved'] }}">
                    <x-filament::icon icon="heroicon-o-information-circle" />
                </button>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="BadgeAndStatus">
            <span class="fi-fo-field-label">{{ $labels['status'] }}</span>
            <div class="sample-actions native-action-badges">
                <span class="fi-badge fi-color fi-color-success" data-native="Badge"><span class="fi-badge-label">{{ $labels['approved'] }}</span></span>
                <span class="fi-badge fi-color fi-color-warning"><span class="fi-badge-label">{{ $labels['review'] }}</span></span>
                <span class="fi-badge fi-color fi-color-info"><span class="fi-badge-label">{{ $ar ? 'محدد' : 'Selected' }}</span></span>
                <button class="fi-badge fi-color fi-color-gray" type="button" data-action="toast" data-message="{{ $labels['saved'] }}">
                    <span class="fi-badge-label">{{ $ar ? 'إجراء جماعي' : 'Bulk action' }}</span>
                </button>
            </div>
        </div>
    </div></div>
</section>

<section class="fi-section sample-section native-actions" aria-labelledby="actions-groups-title">
    <div class="fi-section-header"><div>
        <h2 class="fi-section-header-heading" id="actions-groups-title">{{ $labels['groups'] }}</h2>
        <p class="fi-section-header-description">{{ $labels['groupsDescription'] }}</p>
    </div></div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field sample-wide" data-native="ActionGroup">
            <span class="fi-fo-field-label">{{ $labels['menu'] }}</span>
            <div class="native-action-menu-wrap">
                <button class="fi-btn fi-color fi-color-gray" type="button" id="native-action-menu-trigger" data-native="Dropdown" aria-haspopup="menu" aria-expanded="false" aria-controls="native-action-menu">
                    <x-filament::icon icon="heroicon-o-ellipsis-horizontal" />
                    <span>{{ $labels['menu'] }}</span>
                </button>
                <div class="fi-dropdown-panel native-action-menu" id="native-action-menu" role="menu" hidden>
                    <button class="fi-dropdown-list-item" type="button" role="menuitem" data-native="EditAction" data-action="toast" data-message="{{ $labels['edit'] }}">
                        <x-filament::icon icon="heroicon-o-pencil-square" />
                        <span>{{ $labels['edit'] }}</span>
                    </button>
                    <button class="fi-dropdown-list-item" type="button" role="menuitem" data-native="ReplicateAction" data-action="toast" data-message="{{ $labels['replicate'] }}">
                        <x-filament::icon icon="heroicon-o-square-2-stack" />
                        <span>{{ $labels['replicate'] }}</span>
                    </button>
                    <button class="fi-dropdown-list-item" type="button" role="menuitem" data-native="ExportAction" data-action="toast" data-message="{{ $labels['export'] }}">
                        <x-filament::icon icon="heroicon-o-arrow-down-tray" />
                        <span>{{ $labels['export'] }}</span>
                    </button>
                    <button class="fi-dropdown-list-item fi-color fi-color-danger" type="button" role="menuitem" data-native="Modal DeleteAction" data-open-dialog="native-confirm">
                        <x-filament::icon icon="heroicon-o-trash" />
                        <span>{{ $labels['delete'] }}</span>
                    </button>
                </div>
            </div>
        </div>
        <div class="sample-field" data-native="ButtonGroup">
            <span class="fi-fo-field-label">{{ $ar ? 'إجراء جماعي' : 'Bulk action' }}</span>
            <div class="fi-btn-group native-action-group" role="group" aria-label="{{ $ar ? 'إجراء جماعي' : 'Bulk action' }}">
                <button class="fi-btn fi-color fi-color-success fi-size-md" type="button" data-action="toast" data-message="{{ $labels['approve'] }}"><x-filament::icon icon="heroicon-o-check" />{{ $labels['approve'] }}</button>
                <button class="fi-btn fi-color fi-color-gray fi-size-md" type="button" data-action="toast" data-message="{{ $labels['export'] }}"><x-filament::icon icon="heroicon-o-arrow-down-tray" />{{ $labels['export'] }}</button>
                <button class="fi-btn fi-color fi-color-danger fi-size-md" type="button" data-native="Modal DeleteAction" data-open-dialog="native-confirm"><x-filament::icon icon="heroicon-o-trash" />{{ $labels['delete'] }}</button>
            </div>
        </div>
        <div class="sample-field" data-native="IconButton">
            <span class="fi-fo-field-label">{{ $labels['action'] }}</span>
            <div class="sample-actions">
                <button class="fi-icon-btn fi-color fi-color-success" type="button" data-native="IconButtonAction" aria-label="{{ $labels['approve'] }}" title="{{ $labels['approve'] }}" data-action="toast" data-message="{{ $labels['approve'] }}">
                    <x-filament::icon icon="heroicon-o-check" />
                </button>
                <button class="fi-icon-btn fi-color fi-color-gray" type="button" aria-label="{{ $labels['replicate'] }}" title="{{ $labels['replicate'] }}" data-action="toast" data-message="{{ $labels['replicate'] }}">
                    <x-filament::icon icon="heroicon-o-square-2-stack" />
                </button>
                <button class="fi-icon-btn fi-color fi-color-danger" type="button" aria-label="{{ $labels['delete'] }}" data-open-dialog="native-confirm">
                    <x-filament::icon icon="heroicon-o-trash" />
                </button>
            </div>
        </div>
    </div></div>
</section>

<section class="fi-section sample-section native-actions" aria-labelledby="actions-types-title">
    <div class="fi-section-header"><div>
        <h2 class="fi-section-header-heading" id="actions-types-title">{{ $labels['types'] }}</h2>
        <p class="fi-section-header-description">{{ $labels['typesDescription'] }}</p>
    </div></div>
    <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
        <div class="sample-field sample-wide" data-native="ActionTypes CreateAction ViewAction">
            <span class="fi-fo-field-label">{{ $labels['create'] }} / {{ $labels['view'] }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-primary" type="button" data-native="ButtonAction CreateAction" data-action="toast" data-message="{{ $labels['create'] }}"><x-filament::icon icon="heroicon-o-plus" />{{ $labels['create'] }}</button>
                <button class="fi-btn fi-color fi-color-gray" type="button" data-native="ButtonAction Modal ViewAction" data-open-dialog="native-slide"><x-filament::icon icon="heroicon-o-eye" />{{ $labels['view'] }}</button>
            </div>
        </div>
        <div class="sample-field" data-native="RelationshipActions AttachAction DetachAction AssociateAction DissociateAction">
            <span class="fi-fo-field-label">{{ $ar ? 'إجراءات العلاقات' : 'Relationship actions' }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-success fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['attach'] }}"><x-filament::icon icon="heroicon-o-paper-clip" />{{ $labels['attach'] }}</button>
                <button class="fi-btn fi-color fi-color-warning fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['detach'] }}"><x-filament::icon icon="heroicon-o-link-slash" />{{ $labels['detach'] }}</button>
                <button class="fi-btn fi-color fi-color-primary fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['associate'] }}"><x-filament::icon icon="heroicon-o-link" />{{ $labels['associate'] }}</button>
                <button class="fi-btn fi-color fi-color-danger fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['dissociate'] }}"><x-filament::icon icon="heroicon-o-user-minus" />{{ $labels['dissociate'] }}</button>
            </div>
        </div>
        <div class="sample-field" data-native="ImportAction ExportAction">
            <span class="fi-fo-field-label">{{ $ar ? 'نقل البيانات' : 'Data transfer' }}</span>
            <div class="sample-actions">
                <button class="fi-btn fi-color fi-color-info fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['import'] }}"><x-filament::icon icon="heroicon-o-arrow-up-tray" />{{ $labels['import'] }}</button>
                <button class="fi-btn fi-color fi-color-gray fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['export'] }}"><x-filament::icon icon="heroicon-o-arrow-down-tray" />{{ $labels['export'] }}</button>
            </div>
        </div>
        <div class="sample-field sample-wide" data-native="SelectionActions BulkAction">
            <span class="fi-fo-field-label">{{ $labels['selectRecords'] }}</span>
            <fieldset class="native-action-selection">
                <legend class="fi-sr-only">{{ $labels['selectRecords'] }}</legend>
                <label><input class="fi-checkbox-input" type="checkbox" value="2048" data-action-selection>{{ $ar ? 'الطلب 2048' : 'Request 2048' }}</label>
                <label><input class="fi-checkbox-input" type="checkbox" value="2047" data-action-selection>{{ $ar ? 'الطلب 2047' : 'Request 2047' }}</label>
                <button class="fi-btn fi-color fi-color-gray fi-size-sm" type="button" data-select-all>{{ $labels['selectAll'] }}</button>
                <button class="fi-btn fi-color fi-color-primary fi-size-sm" type="button" data-action="toast" data-message="{{ $labels['bulk'] }}"><x-filament::icon icon="heroicon-o-check" />{{ $labels['bulk'] }}</button>
                <span class="native-action-selection-status" role="status" aria-live="polite" data-selection-status>{{ $ar ? 'لم يتم اختيار سجلات' : 'No records selected' }}</span>
            </fieldset>
        </div>
        @include('demo-panel.bulk-actions')
    </div></div>
</section>

<section class="fi-section sample-section native-actions" aria-labelledby="actions-records-title">
    <div class="fi-section-header"><div>
        <h2 class="fi-section-header-heading" id="actions-records-title">{{ $labels['records'] }}</h2>
        <p class="fi-section-header-description">{{ $labels['recordsDescription'] }}</p>
    </div></div>
    <div class="fi-section-content-ctn"><div class="fi-section-content">
        <div class="native-action-record-table" data-native="RecordActions">
            <table class="fi-ta-table"><thead><tr><th scope="col">{{ $labels['request'] }}</th><th scope="col">{{ $labels['service'] }}</th><th scope="col">{{ $labels['status'] }}</th><th scope="col">{{ $labels['action'] }}</th></tr></thead><tbody>
                <tr>
                    <td>2048</td>
                    <td>{{ $ar ? 'تجديد الرخصة التجارية' : 'Renew an establishment certificate' }}</td>
                    <td>
                        <span class="fi-badge fi-color fi-color-warning" data-native="Badge">
                            <span class="fi-badge-label">{{ $labels['review'] }}</span>
                        </span>
                    </td>
                    <td>
                        <div class="fi-ac">
                            <button class="fi-icon-btn fi-color fi-color-primary" type="button" data-native="IconButtonAction EditAction" aria-label="{{ $labels['edit'] }}" data-action="toast" data-message="{{ $labels['edit'] }}">
                                <x-filament::icon icon="heroicon-o-pencil-square" />
                            </button>
                            <button class="fi-icon-btn fi-color fi-color-gray" type="button" data-native="IconButtonAction Modal ViewAction" aria-label="{{ $labels['openSlide'] }}" data-open-dialog="native-slide">
                                <x-filament::icon icon="heroicon-o-eye" />
                            </button>
                            <button class="fi-icon-btn fi-color fi-color-danger" type="button" data-native="IconButtonAction Modal DeleteAction" aria-label="{{ $labels['delete'] }}" data-open-dialog="native-confirm">
                                <x-filament::icon icon="heroicon-o-trash" />
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2047</td>
                    <td>{{ $ar ? 'إصدار تصريح نشاط' : 'Issue an activity permit' }}</td>
                    <td>
                        <span class="fi-badge fi-color fi-color-success" data-native="Badge">
                            <span class="fi-badge-label">{{ $labels['approved'] }}</span>
                        </span>
                    </td>
                    <td>
                        <div class="fi-ac">
                            <button class="fi-icon-btn fi-color fi-color-primary" type="button" data-native="IconButtonAction EditAction" aria-label="{{ $labels['edit'] }}" data-action="toast" data-message="{{ $labels['edit'] }}">
                                <x-filament::icon icon="heroicon-o-pencil-square" />
                            </button>
                            <button class="fi-icon-btn fi-color fi-color-gray" type="button" data-native="IconButtonAction Modal ViewAction" aria-label="{{ $labels['openSlide'] }}" data-open-dialog="native-slide">
                                <x-filament::icon icon="heroicon-o-eye" />
                            </button>
                            <button class="fi-icon-btn fi-color fi-color-danger" type="button" data-native="IconButtonAction Modal DeleteAction" aria-label="{{ $labels['delete'] }}" data-open-dialog="native-confirm">
                                <x-filament::icon icon="heroicon-o-trash" />
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody></table>
        </div>
    </div></div>
</section>

<dialog class="fi-modal-window native-action-dialog" id="native-confirm" aria-labelledby="native-confirm-title">
    <div class="dialog-head">
        <h2 class="fi-modal-heading" id="native-confirm-title">{{ $labels['confirmTitle'] }}</h2>
        <button type="button" class="fi-icon-btn" data-close-dialog aria-label="{{ $labels['close'] }}">
            <x-filament::icon icon="heroicon-o-x-mark" />
        </button>
    </div>
    <p class="fi-modal-description">{{ $labels['confirmDescription'] }}</p>
    <div class="fi-ac">
        <button class="fi-btn fi-color fi-color-danger" type="button" data-confirm-action>{{ $labels['confirm'] }}</button>
        <button class="fi-btn fi-color fi-color-gray" type="button" data-close-dialog>{{ $labels['cancel'] }}</button>
    </div>
</dialog>
<dialog class="fi-modal-window native-action-dialog native-action-slide" id="native-slide" aria-labelledby="native-slide-title">
    <div class="dialog-head">
        <h2 class="fi-modal-heading" id="native-slide-title">{{ $labels['slideTitle'] }}</h2>
        <button type="button" class="fi-icon-btn" data-close-dialog aria-label="{{ $labels['close'] }}">
            <x-filament::icon icon="heroicon-o-x-mark" />
        </button>
    </div>
    <p class="fi-modal-description">{{ $labels['slideText'] }}</p>
    <dl class="native-action-details">
        <div>
            <dt>{{ $labels['request'] }}</dt>
            <dd>2048</dd>
        </div>
        <div>
            <dt>{{ $labels['service'] }}</dt>
            <dd>{{ $ar ? 'تجديد الرخصة التجارية' : 'Renew an establishment certificate' }}</dd>
        </div>
        <div>
            <dt>{{ $labels['status'] }}</dt>
            <dd>
                <span class="fi-badge fi-color fi-color-warning">
                    <span class="fi-badge-label">{{ $labels['review'] }}</span>
                </span>
            </dd>
        </div>
    </dl>
    <div class="fi-ac">
        <button class="fi-btn fi-color fi-color-primary" type="button" data-action="toast" data-message="{{ $labels['edit'] }}">{{ $labels['edit'] }}</button>
        <button class="fi-btn fi-color fi-color-gray" type="button" data-close-dialog>{{ $labels['close'] }}</button>
    </div>
</dialog>
