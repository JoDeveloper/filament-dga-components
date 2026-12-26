x-on:pointerenter="pause('pointer')" x-on:pointerleave="resume('pointer')"
x-on:focusin="pause('focus')" x-on:focusout="if (!$el.contains($event.relatedTarget)) resume('focus')"
x-on:blur.window="pause('window')" x-on:focus.window="resume('window')"
x-on:visibilitychange.document="document.hidden ? pause('hidden') : resume('hidden')"
