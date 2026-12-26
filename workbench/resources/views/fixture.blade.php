@php
    $props = \Workbench\Examples::props($slug, $ar);
    $slot = $slug === 'field' ? '<input type="text" name="applicant">' : e($props['slot'] ?? '');
    if ($slug === 'notification-toast') {
        $props += ['containerized' => true, 'duration' => 0, 'variant' => 'success'];
    }
    $props['slot'] = new Illuminate\View\ComponentSlot($slot);
    $props['attributes'] = new Illuminate\View\ComponentAttributeBag;
@endphp
<section data-case="{{ $slug }}">{!! view('dga::components.'.$slug, $props)->render() !!}</section>
