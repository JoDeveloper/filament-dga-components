data-dga-modal="{{ $modal ? 'true' : 'false' }}" aria-modal="{{ $modal ? 'true' : 'false' }}"
x-on:cancel.self.prevent="if (dismissible) expanded = false"
x-on:close.self="if (!$el.open) expanded = false"
x-bind:open="shown"
