@props(['id'=>null, 'name'=>null, 'label'=>null, 'helperText'=>null, 'error'=>false, 'errorMessage'=>null,
    'disabled'=>false, 'required'=>false, 'readOnly'=>false, 'value'=>null, 'defaultChecked'=>false, 'checked'=>null, 'checkIcon'=>false, 'labelPosition'=>'end'])
@include('dga::partials.binary', ['kind'=>'switch','indeterminate'=>false,'size'=>null,'variant'=>null])
