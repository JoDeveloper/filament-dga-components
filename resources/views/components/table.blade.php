@props(['columns'=>[], 'rows'=>[], 'caption'=>null, 'size'=>'md','striped'=>false,'contained'=>false,
    'stickyHeader'=>false,'maxHeight'=>null,'selectable'=>false,'selected'=>[], 'footer'=>null,
    'emptyMessage'=>null,'structured'=>false,'compact'=>false,'rowDivider'=>true,'colDivider'=>true])
@php
    $base = $structured ? 'ddga-structured-list' : 'ddga-table';
    $limit = is_numeric($maxHeight) ? $maxHeight.'px' : $maxHeight;
    $region = $attributes->get('aria-label') ?? $caption ?? __('dga::nav.data');
    $columns = collect($columns)->map(fn ($col) => is_array($col) ? $col : ['label'=>$col]);
    $flags = $structured ? ['compact'=>$compact,'row-divider'=>$rowDivider,'col-divider'=>$colDivider,'selectable'=>$selectable] :
        ['striped'=>$striped,'sticky'=>$stickyHeader,$size=>true];
    $flags['contained'] = $contained;
    $classes = collect($flags)->filter()->keys()->map(fn ($key) => $base.'--'.$key)->all();
    // PHP coerces numeric string keys. Keep integer and string IDs separate.
    $selectedIds = [];
    foreach ($selected as $selectedId) {
        if (is_int($selectedId) || is_string($selectedId)) {
            $selectedIds[gettype($selectedId)][$selectedId] = true;
        }
    }
@endphp
<div class="dga ddga-table__region" role="region" tabindex="0" aria-label="{{ $region }}"
    @if($attributes->has('aria-labelledby')) aria-labelledby="{{ $attributes->get('aria-labelledby') }}" @endif
    @if(preg_match('/^\d+(\.\d+)?(px|rem|em|vh|dvh|%)$/D',(string)$limit)) style="max-block-size:{{ $limit }};overflow-y:auto" @endif
    x-data="dgaNavigation" x-on:click="rowClick($event)">
    <table data-slot="{{ $structured ? 'structured-list' : 'table' }}" {{ $attributes->except(['aria-label','aria-labelledby'])->class([$base,...$classes]) }}>
        @if(filled($caption))<caption class="ddga-table__caption">{{ $caption }}</caption>@endif
        @if($columns->isNotEmpty())
            <thead class="{{ $base }}__header"><tr class="{{ $base }}__row">
                @foreach($columns as $key=>$col)
                    @php
                        $sort = $col['sortDirection'] ?? null;
                        $filterable = $col['filterable'] ?? false;
                        $sortable = !$structured && !$filterable && ($col['sortable'] ?? false);
                        $label = $col['label'] ?? $key;
                    @endphp
                    <th scope="col" class="{{ $base }}__head {{ $base }}__head--align-{{ $col['align'] ?? 'start' }}"
                        @if($sortable) aria-sort="{{ $sort ? ($sort === 'asc' ? 'ascending' : 'descending') : 'none' }}" @endif>
                        @if($filterable || $sortable)
                            <button type="button" class="ddga-table__{{ $filterable ? 'filter' : 'sort' }}-button"
                                @disabled($col['disabled'] ?? false) data-column="{{ $key }}"
                                @if($filterable) aria-pressed="{{ ($col['filterActive'] ?? false) ? 'true' : 'false' }}" x-on:click="filterColumn($el)"
                                @else x-on:click="sortColumn($el)" @endif>
                                <span>{{ $label }}<span class="ddga-sr-only"> {{ $filterable ? ($col['filterLabel'] ?? __('dga::nav.filter')) : ($col['sortLabel'] ?? __('dga::nav.sort')) }}</span></span>
                                <span class="ddga-table__icon-box" data-active="{{ ($sort || ($col['filterActive'] ?? false)) ? 'true' : 'false' }}" aria-hidden="true">
                                    @if($filterable){{ \FilamentDga\Support\Dga::glyph('FilterSolid') }}
                                    @else
                                        @foreach(['none'=>'SortDefault','ascending'=>'SortAscending','descending'=>'SortDescending'] as $direction=>$glyph)
                                            {{ \FilamentDga\Support\Dga::glyph($glyph, ['data-sort' => $direction]) }}
                                        @endforeach
                                    @endif
                                </span>
                            </button>
                        @else
                            <div @class([$base.'__cell-content'=>$structured])>{{ $label }}</div>
                        @endif
                    </th>
                @endforeach
            </tr></thead>
            <tbody class="{{ $base }}__body">
                @forelse($rows as $index=>$row)
                    @php
                        $keyValue = $row['id'] ?? $index;
                        $checked = $row['selected'] ?? ((is_int($keyValue) || is_string($keyValue))
                            ? isset($selectedIds[gettype($keyValue)][$keyValue])
                            : in_array($keyValue, $selected, true));
                    @endphp
                    <tr class="{{ $base }}__row" data-state="{{ $checked ? 'selected' : 'unselected' }}" @if($row['disabled']??false) data-disabled="" @endif>
                        @foreach($columns as $key=>$col)
                            <td class="{{ $base }}__cell {{ $base }}__cell--align-{{ $col['align'] ?? 'start' }}">
                                <div @class([$base.'__cell-content'=>$structured,'dga-select-cell'=>!$structured && $selectable && $loop->first])>
                                    @if($selectable && $loop->first)
                                        @if($structured)
                                            <x-dga::checkbox size="sm" data-row-select :checked="$checked" :value="$keyValue" :disabled="$row['disabled']??false"
                                                :aria-label="$row['selectionLabel'] ?? __('dga::nav.select').' '.($row[$key]??$keyValue)"
                                                x-on:change.stop="$el.closest('tr').dataset.state=$el.checked?'selected':'unselected';$dispatch('dga-select',{value:$el.value,selected:$el.checked})"/>
                                        @else
                                            <input type="checkbox" data-row-select value="{{ $keyValue }}" @checked($checked) @disabled($row['disabled']??false)
                                                aria-label="{{ $row['selectionLabel'] ?? __('dga::nav.select').' '.($row[$key]??$keyValue) }}"
                                                x-on:change="$el.closest('tr').dataset.state = $el.checked ? 'selected' : 'unselected'; $dispatch('dga-select', { value:$el.value, selected:$el.checked })" />
                                        @endif
                                    @endif
                                    @if($loop->first && isset($row['href']))
                                        <a class="ddga-table__row-link" data-slot="table-row-link" href="{{ \FilamentDga\Support\Dga::url($row['href']) }}">{{ $row[$key] ?? '' }}</a>
                                    @else
                                        {{ $row[$key] ?? '' }}
                                    @endif
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td class="{{ $base }}__cell" colspan="{{ count($columns) }}">{{ $emptyMessage ?? __('dga::nav.empty') }}</td></tr>
                @endforelse
            </tbody>
        @endif
        {{ $slot }}
        @if(filled($footer))<tfoot class="{{ $base }}__footer"><tr><td class="{{ $base }}__cell" colspan="{{ max(1,count($columns)) }}">{{ $footer }}</td></tr></tfoot>@endif
    </table>
</div>
