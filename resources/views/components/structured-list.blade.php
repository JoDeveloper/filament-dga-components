@props(['columns'=>[],'rows'=>[],'caption'=>null,'selectable'=>false,'selected'=>[],'footer'=>null,'emptyMessage'=>null,
    'compact'=>false,'contained'=>false,'rowDivider'=>true,'colDivider'=>true])
<x-dga::table :structured="true" :columns="$columns" :rows="$rows" :caption="$caption" :selectable="$selectable"
    :selected="$selected" :footer="$footer" :empty-message="$emptyMessage" :compact="$compact"
    :contained="$contained" :row-divider="$rowDivider" :col-divider="$colDivider" {{ $attributes }}>{{ $slot }}</x-dga::table>
