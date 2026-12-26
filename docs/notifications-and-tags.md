# Notifications and tag validation

[Documentation](README.md) / [Component guide](components.md) / [العربية](notifications-and-tags.ar.md)

Use these components for toast queues, Livewire status updates and validated tags.

## Start with a toast

```blade
<x-dga::notification-toast />

<div style="position: relative; min-height: 16rem">
    <x-dga::notification-toast
        store="requests"
        position="top-end"
        containerized
        :duration="6000"
        close-label="Close"
    />
</div>
```

Load the [panel plugin or standalone assets](architecture.md) once. Standalone Livewire pages should load `@dgaScripts` before `@livewireScripts`. Both controls use the page's existing Alpine instance.

## Configure a toast viewport

The six positions combine `top` or `bottom` with `start`, `center` or `end`. The default is `bottom-end`. Set `:close-button="false"` to hide the close button or `hide-icon` to hide the status glyph. Set `swipe-direction="left"` to override vertical dismissal.

The default duration is 4,000 ms. An item can override the viewport duration. Use `0` or JavaScript `Infinity` for a persistent item. Pointer hover, keyboard focus, window blur and page hiding pause the countdown. The queue resumes after all four conditions clear. Escape dismisses a focused toast. Destructive toasts use assertive announcements.

For one inline message, provide a title or slot and omit `store`. This path supports `open`, custom icons and action slots. Use `:toasts="[$notification]"` to seed a queue from PHP objects or toast arrays.

## Send from PHP

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->title('Saved')
    ->success()
    ->send();

DgaNotificationToast::make('request-42')
    ->store('requests')
    ->title('Request sent')
    ->body('Request 42')
    ->success()
    ->toastAction('View request', 'view')
    ->secondaryToastAction('Undo', 'undo', 'Undo submission')
    ->send();

return redirect()->route('requests.index');
```

`store()` selects the default DGA queue. `store('requests')` selects a named queue. With a store selected, `send()` uses the Laravel session. The matching viewport consumes each message once.

## Update a queue from Livewire

```php
$toast = DgaNotificationToast::make('request-42')->store('requests');
$toast
    ->title('Processing')
    ->info()
    ->persistent()
    ->dispatchTo($this);

// A later request updates the same entry.
DgaNotificationToast::make('request-42')
    ->store('requests')
    ->title('Ready')
    ->success()
    ->seconds(5)
    ->dispatchTo($this);

// Dismiss it from the server.
DgaNotificationToast::make('request-42')
    ->store('requests')
    ->dismissFrom($this);
```

The Livewire events are `dga-toast` and `dga-toast-dismiss`. `toToast()` exposes the queue payload. Titles, descriptions and action labels render as text. Native Filament notifications can use `actions()`.

Queue actions dispatch the bubbling `dga-toast-action` browser event with `{store, id, key}`. Choose the handler explicitly and check permissions in the server action.

```blade
<div
    x-data
    x-on:dga-toast-action="
        if ($event.detail.key === 'view') {
            $wire.viewRequest($event.detail.id)
        }
    "
>
    <x-dga::notification-toast store="requests" />
</div>
```

## Use the JavaScript store

Call `window.DgaToasts` after the package script has loaded. `toast` and `toastStore` refer to the default pair. `store(name)` returns a stable named instance.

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
    action: {
        label: 'View',
        onClick: () => location.assign('/requests/42'),
    },
    secondaryAction: {
        label: 'Undo',
        altText: 'Undo submission',
        onClick: () => console.log('undo'),
    },
    onDismiss: () => console.log('Removed', id),
})

unsubscribe()
```

The callable and its `.default`, `.info`, `.success`, `.warning`, `.error` and `.destructive` helpers return an ID. `.error` aliases `.destructive`. Two queues may reuse the same ID. Within one queue, resending an ID replaces the whole item, preserves its position and resets the countdown.

`createToastStore()` makes an independent store. Register it before a named viewport initializes or the name is first used.

```js
const custom = createToastStore()
DgaToasts.register('requests', custom)
```

Registration rejects replacement of a different existing instance. Queue entries may be added before mounting. Subscription changes are synchronous and snapshots are immutable.

| Operation | Behavior |
| --- | --- |
| `store.add(variant, title, options)` | Inserts or replaces by ID, then notifies subscribers |
| `store.dismiss(id)` or `notify.dismiss(id)` | Marks closed and removes after the 200 ms exit interval |
| `store.remove(id)` | Removes immediately and runs `onDismiss` once |
| `store.__reset()` | Clears entries, pending removals and the generated ID counter in tests or stories |

Clicking either action calls its function and dismisses the item. A registered function can perform client work. The package never evaluates server-provided callback strings or markup.

## Validate tags in Filament

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('codes')
    ->label('Service codes')
    ->required()
    ->maxTags(5)
    ->caseSensitive(false)
    ->allowDuplicates(false)
    ->validate(fn (string $tag, array $tags): bool =>
        $tag !== 'blocked'
        && ($tag !== 'second' || in_array('first', $tags, true)))
    ->live();
```

The callback receives the trimmed candidate as `$tag` and the ordered, previously accepted values as `$tags`. Filament closure injection is available. `dga(['validate' => $callback])` is equivalent. Keep the callback side-effect free.

Each candidate that passes local checks makes a Livewire request to the field's renderless `acceptsTag` method. Laravel validation checks the complete submitted list again, including values added outside the UI.

Without DGA-specific options, `DgaTagInput` renders native Filament `TagsInput`. Validation, duplicate policies, tag count, read-only mode and chip options select the shared DGA control inside Filament's field wrapper. Native suggestion menus, tag reordering, prefixes and suffixes remain available on the native path.

## Validate tags in standalone Blade

Register a named JavaScript validator during Alpine initialization. The same browser callback can be selected with `->clientValidator('city')` in Filament.

```js
document.addEventListener('alpine:init', () => {
    Alpine.store('dgaTagValidators', {
        city: (tag, tags) => tag !== 'blocked' && tags.length < 5,
    })
})
```

```blade
<x-dga::tag-input
    name="cities[]"
    label="Cities"
    validate="city"
    :max="5"
    :delimiters="[',']"
    x-on:dga-before-tag-add="
        if ($event.detail.value === 'reserved') $event.preventDefault()
    "
/>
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
            validate: fn (string $tag, array $tags): bool =>
                ! in_array($tag, ['blocked', 'reserved'], true),
            max: 5,
        ),
    ],
]);
```

Enter or a configured delimiter attempts to add a tag. A rejected draft remains editable. Paste processes delimiters and line breaks in order, keeping accepted fragments. Backspace on an empty draft removes the last chip. Reset restores the original list. The form submits one hidden value per accepted chip under the supplied name. The draft is never part of the submitted array.

<details>
<summary>Additional Arabic examples</summary>

عند اختيار قائمة بالاسم، يحفظ `send()` الرسالة في الجلسة لعرضها مرة واحدة. استخدم `dispatchTo($this)` لتحديث الصفحة الحالية عبر Livewire. يحدّث المعرّف المتكرر الإشعار في موضعه داخل القائمة نفسها.

```blade
<x-dga::notification-toast
    store="requests"
    position="top-start"
    containerized
    :duration="6000"
    close-label="إغلاق"
/>
```

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('codes')
    ->label('رموز الخدمات')
    ->required()
    ->maxTags(5)
    ->caseSensitive(false)
    ->allowDuplicates(false)
    ->validate(fn (string $tag, array $tags): bool =>
        $tag !== 'blocked'
        && ($tag !== 'second' || in_array('first', $tags, true)))
    ->live();
```

يبقى النص المرفوض في حقل الإدخال لتصحيحه. عند لصق عدة وسوم يُفحص كل وسم بالترتيب مع الوسوم المقبولة قبله. يراجع الخادم القائمة كاملة عند الحفظ حتى عند تجاوز فحص المتصفح.

</details>

## Verification

Run `vendor/bin/phpunit tests/Feature/NotificationTagTest.php`. With the [workbench fixture](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/resources/views/notifications.blade.php) at `http://127.0.0.1:8731/notifications`, run [the browser check](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs). Set `DGA_URL` to use another workbench origin.

> Unofficial community project. This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority.
