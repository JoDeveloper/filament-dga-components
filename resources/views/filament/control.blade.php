<x-dynamic-component :component="$getFieldWrapperView()" :field="$field" :label-tag="$field instanceof \FilamentDga\Components\DgaSlider ? 'div' : 'label'">
    {{ $getControlView() }}
</x-dynamic-component>
