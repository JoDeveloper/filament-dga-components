@props([
    'id' => null, 'trigger' => null, 'title' => null, 'description' => null, 'footer' => null, 'icon' => null,
    'showCloseButton' => true, 'closeLabel' => null, 'open' => null, 'defaultOpen' => false, 'dismissible' => true, 'modal' => true,
    'size' => 'default', 'centered' => false, 'disabled' => false,
])
@include('dga::partials.dialog', ['kind' => 'modal'])
