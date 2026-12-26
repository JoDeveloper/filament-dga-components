@props(['id'=>null,'name'=>null,'value'=>null,'defaultValue'=>null,'label'=>null,'helperText'=>null,'error'=>false,'errorMessage'=>null,
    'size'=>'lg','variant'=>'default','disabled'=>false,'required'=>false,'readOnly'=>false,'form'=>null,'calendar'=>null,
    'minValue'=>null,'maxValue'=>null,'defaultCalendar'=>'gregorian','showCalendarToggle'=>true,'calendarLabels'=>[],
    'showSecondaryCalendar'=>false])
@include('dga::partials.calendar',['kind'=>'date-picker','range'=>false])
