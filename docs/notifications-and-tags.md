# Notifications and tag validation · الإشعارات والتحقق من الوسوم

Register the [panel plugin or standalone directives](architecture.md) once. Both controls use the page's existing Alpine instance. A standalone page with Livewire should load `@dgaScripts` before `@livewireScripts`.

## Toast stores · قوائم الإشعارات

Mount one viewport per store. A bare component subscribes to the default store. The named viewport below is positioned inside its parent, with logical start and end positions that follow text direction.

```blade
<x-dga::notification-toast />

<div style="position: relative; min-height: 16rem">
    <x-dga::notification-toast store="requests" position="top-start"
        containerized :duration="6000" close-label="إغلاق" />
</div>
```

The six positions combine `top` or `bottom` with `start`, `center` or `end`. The default is `bottom-end`. Use `:close-button="false"` to hide the close button, `hide-icon` to hide the status glyph, or `swipe-direction="left"` to override vertical dismissal. The default duration is 4,000 ms. An item can override the viewport duration. Use `0` or JavaScript `Infinity` for persistent items. Pointer hover, keyboard focus, window blur and page hiding each pause the countdown. Inline messages and queues resume only after all four conditions clear. Escape dismisses a focused toast. Destructive toasts use assertive announcements.

For a single inline message with Blade content, supply a title or slot and omit `store`. This path supports `open`, custom icon and action slots. Use `:toasts="[$notification]"` to seed a queue from PHP objects or an array of toast payloads.

### PHP delivery

```php
use FilamentDga\Components\DgaNotificationToast;

// Ordinary Filament notification, with its native actions and duration.
DgaNotificationToast::make()->title('Saved')->success()->send();

// In a controller, flash to the named viewport for the next page.
DgaNotificationToast::make('request-42')
    ->store('requests')
    ->title('تم إرسال الطلب')
    ->body('رقم الطلب ٤٢')
    ->success()
    ->toastAction('عرض الطلب', 'view')
    ->secondaryToastAction('تراجع', 'undo', 'التراجع عن الإرسال')
    ->send();

return redirect()->route('requests.index');
```

`store()` explicitly selects the DGA default queue. `store('requests')` selects a named one. With a store selected, `send()` uses the Laravel session. The matching Blade viewport consumes the messages once. Use the following API inside an active Livewire component to update the mounted page.

```php
$toast = DgaNotificationToast::make('request-42')->store('requests');
$toast->title('Processing')->info()->persistent()->dispatchTo($this);

// A later Livewire request can update the same entry.
DgaNotificationToast::make('request-42')->store('requests')
    ->title('Ready')->success()->seconds(5)->dispatchTo($this);

// To dismiss it from the server
DgaNotificationToast::make('request-42')->store('requests')->dismissFrom($this);
```

The Livewire events are `dga-toast` and `dga-toast-dismiss`. `toToast()` exposes the queue payload. Queue titles, descriptions and action labels render as text. Use Filament's `actions()` on native notifications. Queue actions instead send the bubbling `dga-toast-action` browser event with `{store, id, key}`. Choose a handler explicitly and check permissions in the corresponding server action.

```blade
<div x-data
    x-on:dga-toast-action="if ($event.detail.key === 'view') $wire.viewRequest($event.detail.id)">
    <x-dga::notification-toast store="requests" />
</div>
```

عند اختيار قائمة بالاسم، يحفظ `send()` الرسالة في الجلسة لعرضها مرة واحدة. استخدم `dispatchTo($this)` لتحديث الصفحة الحالية عبر Livewire. يحدّث المعرّف المتكرر الإشعار في موضعه داخل القائمة نفسها.

### JavaScript stores and subscriptions

Use `window.DgaToasts` after the package script loads. `toast` and `toastStore` are the default pair. Use `store(name)` to obtain a stable named instance.

```js
const { toast, store, createToast } = window.DgaToasts
toast.success('Changes saved')

const requests = store('requests')
const notify = createToast(requests)
const unsubscribe = requests.subscribe(() => {
    console.log(requests.getSnapshot().map(item => item.id))
})

const id = notify.info('Sending', { duration: 0 })
notify.success('Sent', {
    id,
    description: 'Request 42',
    action: { label: 'View', onClick: () => location.assign('/requests/42') },
    secondaryAction: { label: 'Undo', altText: 'Undo submission', onClick: () => console.log('undo') },
    onDismiss: () => console.log('Removed', id),
})
unsubscribe()
```

The callable and its `.default`, `.info`, `.success`, `.warning`, `.error` and `.destructive` helpers return an ID. `.error` aliases `.destructive`. Two queues may reuse the same ID. Within a queue, resending an ID replaces the whole item, preserves its position and resets the countdown.

`createToastStore()` makes a fully independent store. To attach one to Blade, call `DgaToasts.register('requests', instance)` **before** the named viewport initializes or the name is first used. Registration rejects replacement of a different existing instance. Queue entries may be added before mounting. Subscription changes are synchronous and snapshots are immutable.

| Operation | Behavior |
| --- | --- |
| `store.add(variant, title, options)` | Insert or replace by ID, then notify subscribers. |
| `store.dismiss(id)` or `notify.dismiss(id)` | Mark closed and remove after the 200 ms exit interval. Reopening cancels pending removal. |
| `store.remove(id)` | Immediately remove the item and run its `onDismiss` callback once. |
| `store.__reset()` | Clear entries, pending removals and generated ID counter in tests or stories. |

Clicking either action calls its function and dismisses the item. A registered function can perform client work. The package never evaluates server-provided callback strings or markup.

## Tag validation · التحقق من الوسوم

### Filament

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('codes')
    ->label('رموز الخدمات')
    ->required()
    ->maxTags(5)
    ->caseSensitive(false)
    ->allowDuplicates(false)
    ->validate(fn (string $tag, array $tags): bool =>
        $tag !== 'blocked' && ($tag !== 'second' || in_array('first', $tags, true)))
    ->live();
```

The callback receives the trimmed candidate as `$tag` and the ordered, previously accepted values as `$tags`. Filament closure injection is available. `dga(['validate' => $callback])` is equivalent. The callback must return `true` to accept a candidate. Keep it side-effect free. Each candidate that passes local checks makes a Livewire request to the field's exposed, renderless `acceptsTag` method. The Laravel validation rule checks the entire submitted list again, including additions made outside the UI.

Without DGA-specific options, `DgaTagInput` renders the native Filament `TagsInput`. Validation, duplicate policies, tag count, read-only mode and chip options select the shared DGA control inside Filament's field wrapper. This preserves state binding, validation and dehydration. Native suggestion menus, tag reordering, prefixes and suffixes are available on the native rendering path.

### Standalone Blade

Register a named JavaScript validator during Alpine initialization. The same browser callback can be selected with `->clientValidator('city')` in Filament.

```js
document.addEventListener('alpine:init', () => {
    Alpine.store('dgaTagValidators', {
        city: (tag, tags) => tag !== 'blocked' && tags.length < 5,
    })
})
```

```blade
<x-dga::tag-input name="cities[]" label="المدن" validate="city" :max="5"
    :delimiters="[',', '،']"
    x-on:dga-before-tag-add="if ($event.detail.value === 'reserved') $event.preventDefault()" />
```

The validator name selects an own property of the registered store. Unknown names reject the candidate. A callback can return a boolean or a promise resolving to a boolean. The cancelable `dga-before-tag-add` event provides `{value, tags}` before validation. `dga-change` reports the accepted array in `detail.value`. A thrown callback raises `dga-tag-validation-error`.

Always enforce the policy on the server. For an ordinary Laravel request, validate the array with the same conditions.

```php
use FilamentDga\Support\TagRule;

$validated = $request->validate([
    'cities' => [
        'required',
        'array',
        new TagRule(
            validate: fn (string $tag, array $tags): bool => ! in_array($tag, ['blocked', 'reserved'], true),
            max: 5,
        ),
    ],
]);
```

Enter and the configured delimiters attempt to add a tag. A rejected draft remains editable. Paste processes delimiters and line breaks in order, keeping accepted fragments. Backspace on an empty draft removes the last chip. Reset restores the original list. The form submits one hidden value per accepted chip under the supplied name. The draft never enters the submitted array.

يبقى النص المرفوض في حقل الإدخال لتصحيحه. عند لصق عدة وسوم يُفحص كل وسم بالترتيب مع الوسوم المقبولة قبله. يراجع الخادم القائمة كاملة عند الحفظ حتى عند تجاوز فحص المتصفح.

## Verification

Run `vendor/bin/phpunit tests/Feature/NotificationTagTest.php`. With the [workbench fixture](../workbench/resources/views/notifications.blade.php) served at `http://127.0.0.1:8731/notifications`, run `node tests/Browser/notifications.mjs`. Set `DGA_URL` to use another workbench origin.
