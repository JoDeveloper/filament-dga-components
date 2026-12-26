@props(['id'=>null, 'name'=>null, 'label'=>null, 'helperText'=>null, 'error'=>false, 'errorMessage'=>null,
    'disabled'=>false, 'required'=>false, 'readOnly'=>false, 'value'=>null, 'defaultChecked'=>false, 'checked'=>null, 'indeterminate'=>false, 'size'=>'md', 'variant'=>'primary'])
@include('dga::partials.binary', ['kind'=>'checkbox','checkIcon'=>false,'labelPosition'=>'end'])
