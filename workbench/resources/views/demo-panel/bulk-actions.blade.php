@php
    $operations = [
        'ExportBulkAction' => ['Export', 'تصدير'],
        'DetachBulkAction' => ['Detach', 'إلغاء الربط'],
        'DissociateBulkAction' => ['Dissociate', 'إلغاء الاقتران'],
        'DeleteBulkAction' => ['Move to trash', 'نقل إلى سلة المحذوفات'],
        'RestoreBulkAction' => ['Restore', 'استعادة'],
        'ForceDeleteBulkAction' => ['Delete permanently', 'حذف نهائي'],
    ];
@endphp
<div class="sample-field" data-native="BulkActionGroup SelectAction">
    <label class="fi-fo-field-label" for="bulk-operation">{{ $ar ? 'إجراء على الطلبات المحددة' : 'Action on selected requests' }}</label>
    <div class="sample-actions">
        <x-filament::input.wrapper>
            <x-filament::input.select id="bulk-operation" :data-native="implode(' ', array_keys($operations))">
                @foreach ($operations as $operation => $label)
                    <option value="{{ $operation }}">{{ $label[$ar ? 1 : 0] }}</option>
                @endforeach
            </x-filament::input.select>
        </x-filament::input.wrapper>
        <x-filament::button id="bulk-preview" aria-haspopup="dialog" color="primary">
            {{ $ar ? 'معاينة الإجراء' : 'Preview action' }}
        </x-filament::button>
    </div>
    <span class="fi-section-header-description" role="status" id="bulk-feedback"></span>
</div>
<div class="sample-field">
    <span class="fi-fo-field-label">{{ $ar ? 'طلب محذوف رقم 2046' : 'Trashed request 2046' }}</span>
    <div class="sample-actions">
        <x-filament::button color="gray" icon="heroicon-o-arrow-uturn-left" data-native="RestoreAction" data-trash-action>
            {{ $ar ? 'استعادة' : 'Restore' }}
        </x-filament::button>
        <x-filament::button color="danger" data-native="ForceDeleteAction" data-trash-action>
            {{ $ar ? 'حذف نهائي' : 'Delete permanently' }}
        </x-filament::button>
    </div>
</div>
<dialog id="bulk-dialog" class="fi-modal-window" aria-labelledby="bulk-heading" aria-describedby="bulk-details">
    <div class="dialog-head">
        <h2 class="fi-modal-heading" id="bulk-heading"></h2>
        <button type="button" class="fi-icon-btn" data-close aria-label="{{ $ar ? 'إغلاق' : 'Close' }}">
            <x-filament::icon icon="heroicon-o-x-mark" />
        </button>
    </div>
    <p>{{ $ar ? 'معاينة فقط. لن تتغير البيانات.' : 'Preview only. The sample records will stay unchanged.' }}</p>
    <p id="bulk-details"></p>
    <div class="dialog-actions">
        <x-filament::button color="gray" data-close>{{ $ar ? 'إلغاء' : 'Cancel' }}</x-filament::button>
        <x-filament::button id="bulk-confirm">{{ $ar ? 'تأكيد المعاينة' : 'Confirm preview' }}</x-filament::button>
    </div>
</dialog>
