<div class="native-collections" data-native-collection-root>
    <section class="fi-section sample-section" aria-labelledby="collections-tags-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="collections-tags-heading">{{ $ar ? 'حقل الوسوم' : 'Tags input' }}</h2>
            <p class="fi-section-header-description">{{ $ar ? 'أضف الوسوم واحذفها بلوحة المفاتيح أو المؤشر.' : 'Add and remove tags with the keyboard or pointer.' }}</p>
        </div>
        <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
            <div class="sample-field sample-wide" data-native="TagsInput">
                <label class="fi-fo-field-label" for="collections-tags">{{ $ar ? 'وسوم الطلب' : 'Request tags' }}</label>
                <div class="fi-fo-tags-input-wrp fi-input-wrp" data-tags-input>
                    <div class="fi-fo-tags-input-list" data-tags-list>
                        <span class="fi-fo-tags-input-tag fi-badge" data-tag="urgent">
                            <span class="fi-badge-label">{{ $ar ? 'عاجل' : 'Urgent' }}</span>
                            <button type="button" class="fi-badge-delete-btn" data-remove-tag aria-label="{{ $ar ? 'حذف عاجل' : 'Remove Urgent' }}">×</button>
                        </span>
                        <span class="fi-fo-tags-input-tag fi-badge" data-tag="licence">
                            <span class="fi-badge-label">{{ $ar ? 'ترخيص' : 'Licence' }}</span>
                            <button type="button" class="fi-badge-delete-btn" data-remove-tag aria-label="{{ $ar ? 'حذف ترخيص' : 'Remove Licence' }}">×</button>
                        </span>
                        <input id="collections-tags" class="fi-fo-tags-input" data-tag-input type="text" autocomplete="off" placeholder="{{ $ar ? 'اكتب وEnter' : 'Type and press Enter' }}" />
                    </div>
                </div>
                <p class="fi-fo-field-wrp-helper-text">{{ $ar ? 'استخدم الفاصلة أو Enter لإضافة وسم.' : 'Use a comma or Enter to add a tag.' }}</p>
                <p class="fi-fo-field-wrp-error-message" data-tags-error role="alert" hidden></p>
            </div>
        </div></div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="collections-key-value-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="collections-key-value-heading">{{ $ar ? 'حقل المفتاح والقيمة' : 'Key-value field' }}</h2>
            <p class="fi-section-header-description">{{ $ar ? 'عرّف البيانات الوصفية في صفوف قابلة للتحرير.' : 'Define metadata with editable rows.' }}</p>
        </div>
        <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
            <div class="sample-field sample-wide" data-native="KeyValue">
                <div class="fi-fo-key-value-wrp" data-key-value>
                    <div class="fi-fo-key-value-header">
                        <span>{{ $ar ? 'المفتاح' : 'Key' }}</span>
                        <span>{{ $ar ? 'القيمة' : 'Value' }}</span>
                        <span class="fi-sr-only">{{ $ar ? 'إجراء' : 'Action' }}</span>
                    </div>
                    <div class="fi-fo-key-value-table-ctn"><table class="fi-fo-key-value-table"><tbody data-key-value-rows>
                        <tr class="fi-fo-key-value-row">
                            <td>
                                <input class="fi-input" data-key type="text" value="service" aria-label="{{ $ar ? 'مفتاح' : 'Key' }}" />
                            </td>
                            <td>
                                <input class="fi-input" data-value type="text" value="licensing" aria-label="{{ $ar ? 'قيمة' : 'Value' }}" />
                            </td>
                            <td>
                                <button type="button" class="fi-icon-btn" data-remove-key aria-label="{{ $ar ? 'حذف الصف' : 'Remove row' }}">×</button>
                            </td>
                        </tr>
                        <tr class="fi-fo-key-value-row">
                            <td>
                                <input class="fi-input" data-key type="text" value="priority" aria-label="{{ $ar ? 'مفتاح' : 'Key' }}" />
                            </td>
                            <td>
                                <input class="fi-input" data-value type="text" value="high" aria-label="{{ $ar ? 'قيمة' : 'Value' }}" />
                            </td>
                            <td>
                                <button type="button" class="fi-icon-btn" data-remove-key aria-label="{{ $ar ? 'حذف الصف' : 'Remove row' }}">×</button>
                            </td>
                        </tr>
                    </tbody></table></div>
                    <div class="sample-actions">
                        <button type="button" class="fi-btn fi-color-gray" data-add-key>{{ $ar ? 'إضافة صف' : 'Add row' }}</button>
                        <span role="status" class="fi-sr-only" data-key-status>
                        </span>
                    </div>
                </div>
            </div>
        </div></div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="collections-repeater-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="collections-repeater-heading">{{ $ar ? 'الحقل المتكرر' : 'Repeater field' }}</h2>
            <p class="fi-section-header-description">{{ $ar ? 'أدر جهات الاتصال في عناصر قابلة للطي وإعادة الترتيب.' : 'Manage contacts with collapsible, reorderable items.' }}</p>
        </div>
        <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
            <div class="sample-field sample-wide" data-native="Repeater RelationshipRepeater Sortable">
                <div class="fi-fo-repeater" data-repeater><div class="fi-fo-repeater-items" data-repeater-items>
                    @foreach (($ar ? [['نورة الحربي', 'مراجع'], ['محمد العتيبي', 'مالك الخدمة']] : [['Noura Al-Harbi', 'Reviewer'], ['Mohammed Al-Otaibi', 'Service owner']]) as $contact)
                        <article class="fi-fo-repeater-item" data-repeater-item>
                            <header class="fi-fo-repeater-item-header">
                                <strong class="fi-fo-repeater-item-label">{{ $contact[0] }}</strong>
                                <div class="fi-fo-repeater-item-header-actions">
                                    <button type="button" class="fi-icon-btn" data-move-up aria-label="{{ $ar ? 'تحريك لأعلى' : 'Move up' }}">↑</button>
                                    <button type="button" class="fi-icon-btn" data-move-down aria-label="{{ $ar ? 'تحريك لأسفل' : 'Move down' }}">↓</button>
                                    <button type="button" class="fi-icon-btn" data-toggle-repeater aria-expanded="true" aria-label="{{ $ar ? 'طي العنصر' : 'Collapse item' }}">⌃</button>
                                    <button type="button" class="fi-icon-btn" data-remove-repeater aria-label="{{ $ar ? 'حذف العنصر' : 'Remove item' }}">×</button>
                                </div>
                            </header>
                            <div class="fi-fo-repeater-item-content sample-grid">
                                <label class="sample-field">
                                    <span class="fi-fo-field-label">{{ $ar ? 'الاسم' : 'Name' }}</span>
                                    <input class="fi-input" data-repeater-name value="{{ $contact[0] }}" />
                                </label>
                                <label class="sample-field">
                                    <span class="fi-fo-field-label">{{ $ar ? 'الدور' : 'Role' }}</span>
                                    <input class="fi-input" value="{{ $contact[1] }}" />
                                </label>
                            </div>
                        </article>
                    @endforeach
                </div><div class="sample-actions"><button type="button" class="fi-btn fi-color-primary" data-add-repeater>{{ $ar ? 'إضافة جهة اتصال' : 'Add contact' }}</button><span role="status" class="fi-sr-only" data-repeater-status></span></div></div>
            </div>
        </div></div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="collections-builder-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="collections-builder-heading">{{ $ar ? 'منشئ المحتوى' : 'Builder field' }}</h2>
            <p class="fi-section-header-description">{{ $ar ? 'أنشئ خطوات سير عمل من كتل قابلة للطي.' : 'Create workflow steps from collapsible blocks.' }}</p>
        </div>
        <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid">
            <div class="sample-field sample-wide" data-native="Builder">
                <div class="fi-fo-builder" data-builder><div class="fi-fo-builder-items" data-builder-items>
                    <article class="fi-fo-builder-item" data-builder-item data-block="review">
                        <header class="fi-fo-builder-item-header">
                            <span class="fi-fo-builder-item-header-label">{{ $ar ? 'مراجعة' : 'Review' }}</span>
                            <div class="fi-fo-builder-item-header-end-actions">
                                <button type="button" class="fi-icon-btn" data-toggle-builder aria-expanded="true" aria-label="{{ $ar ? 'طي الكتلة' : 'Collapse block' }}">⌃</button>
                                <button type="button" class="fi-icon-btn" data-remove-builder aria-label="{{ $ar ? 'حذف الكتلة' : 'Remove block' }}">×</button>
                            </div>
                        </header>
                        <div class="fi-fo-builder-item-content sample-grid">
                            <label class="sample-field sample-wide">
                                <span class="fi-fo-field-label">{{ $ar ? 'عنوان الخطوة' : 'Step title' }}</span>
                                <input class="fi-input" value="{{ $ar ? 'مراجعة المستندات' : 'Review documents' }}" />
                            </label>
                        </div>
                    </article>
                    <article class="fi-fo-builder-item" data-builder-item data-block="approval">
                        <header class="fi-fo-builder-item-header">
                            <span class="fi-fo-builder-item-header-label">{{ $ar ? 'اعتماد' : 'Approval' }}</span>
                            <div class="fi-fo-builder-item-header-end-actions">
                                <button type="button" class="fi-icon-btn" data-toggle-builder aria-expanded="true" aria-label="{{ $ar ? 'طي الكتلة' : 'Collapse block' }}">⌃</button>
                                <button type="button" class="fi-icon-btn" data-remove-builder aria-label="{{ $ar ? 'حذف الكتلة' : 'Remove block' }}">×</button>
                            </div>
                        </header>
                        <div class="fi-fo-builder-item-content sample-grid">
                            <label class="sample-field sample-wide">
                                <span class="fi-fo-field-label">{{ $ar ? 'المعتمد' : 'Approver' }}</span>
                                <select class="fi-input">
                                    <option>{{ $ar ? 'مدير الإدارة' : 'Department director' }}</option>
                                    <option>{{ $ar ? 'مالك الخدمة' : 'Service owner' }}</option>
                                </select>
                            </label>
                        </div>
                    </article>
                </div>
                <div class="sample-actions fi-fo-builder-actions">
                    <label class="sample-field sample-builder-picker">
                        <span class="fi-fo-field-label">{{ $ar ? 'نوع الكتلة' : 'Block type' }}</span>
                        <select class="fi-input" data-builder-type>
                            <option value="review">{{ $ar ? 'مراجعة' : 'Review' }}</option>
                            <option value="approval">{{ $ar ? 'اعتماد' : 'Approval' }}</option>
                            <option value="notify">{{ $ar ? 'إشعار' : 'Notify' }}</option>
                        </select>
                    </label>
                    <button type="button" class="fi-btn fi-color-primary" data-add-builder>{{ $ar ? 'إضافة خطوة' : 'Add step' }}</button>
                    <span role="status" class="fi-sr-only" data-builder-status>
                    </span>
                </div>
                </div>
            </div>
        </div></div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="collections-query-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="collections-query-heading">{{ $ar ? 'منشئ الاستعلام' : 'Query builder' }}</h2>
            <p class="fi-section-header-description">{{ $ar ? 'كوّن قواعد بحث متداخلة باستخدام شروط Filament.' : 'Compose nested search rules with Filament constraints.' }}</p>
        </div>
        <div class="fi-section-content-ctn"><div class="fi-section-content sample-grid"><div class="sample-field sample-wide" data-native="RuleBuilder QueryBuilder">
            <div class="fi-fo-builder fi-fo-query-builder" data-query-builder>
                <div class="fi-fo-builder-items" data-query-rules>
                    <article class="fi-fo-builder-item fi-fo-query-builder-rule" data-query-rule>
                        <div class="fi-fo-builder-item-content sample-grid">
                            <label class="sample-field">
                                <span class="fi-fo-field-label">{{ $ar ? 'الحقل' : 'Field' }}</span>
                                <select class="fi-input">
                                    <option>{{ $ar ? 'رقم الطلب' : 'Reference' }}</option>
                                    <option>{{ $ar ? 'الخدمة' : 'Service' }}</option>
                                    <option>{{ $ar ? 'الحالة' : 'Status' }}</option>
                                </select>
                            </label>
                            <label class="sample-field">
                                <span class="fi-fo-field-label">{{ $ar ? 'المطابقة' : 'Condition' }}</span>
                                <select class="fi-input">
                                    <option>{{ $ar ? 'يحتوي' : 'Contains' }}</option>
                                    <option>{{ $ar ? 'يساوي' : 'Is equal to' }}</option>
                                    <option>{{ $ar ? 'يبدأ بـ' : 'Starts with' }}</option>
                                </select>
                            </label>
                            <label class="sample-field">
                                <span class="fi-fo-field-label">{{ $ar ? 'القيمة' : 'Value' }}</span>
                                <input class="fi-input" value="2048" />
                            </label>
                            <button type="button" class="fi-icon-btn query-remove" data-remove-query aria-label="{{ $ar ? 'حذف القاعدة' : 'Remove rule' }}">×</button>
                        </div>
                    </article>
                </div>
                <div class="sample-actions">
                    <button type="button" class="fi-btn fi-color-primary" data-add-query>{{ $ar ? 'إضافة قاعدة' : 'Add rule' }}</button>
                    <span role="status" class="fi-sr-only" data-query-status>
                    </span>
                </div>
            </div>
        </div></div></div>
    </section>
</div>
