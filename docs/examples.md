# Working examples

[Documentation](README.md) / [Component guide](components.md) / [العربية](README.ar.md#examples)

[Filament form](#form) · [Reactive preview](#reactive-preview) · [Blade](#blade) · [Livewire](#livewire) · [Actions](#confirm-an-action) · [All components](#catalog)

## Form

Add these imports to a Filament resource and use the fields in its `form()` method.

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTextInput;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')
            ->label('Applicant name')
            ->required()
            ->maxLength(255),

        DgaSelect::make('city')
            ->label('City')
            ->options(['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'])
            ->searchable()
            ->required(),
    ]);
}
```

The form requires a name and a city. The city field stores `riyadh` or `jeddah`, so the display labels can change without changing the stored values.

## Reactive preview

Place the imports at the top of a Filament resource. Put the schema expression in its `form()` method. The field sends an update when it loses focus. The tag reads the same form state.

```php
use Filament\Schemas\Components\Utilities\Get;
use FilamentDga\Components\DgaTag;
use FilamentDga\Components\DgaTextInput;

return $schema->components([
    DgaTextInput::make('name')
        ->label('Applicant name')
        ->required()
        ->maxLength(255)
        ->live(onBlur: true),

    DgaTag::make('preview')
        ->content(fn (Get $get) => $get('name') ?: '—'),
]);
```

Try entering a name and pressing Tab. The dash should change to the name. A display component renders inside its parent without a separate Livewire instance.

## Blade

Load the [standalone layout](installation.md#blade) once. Replace `/applications` with the application’s POST route. Validate `city` against the allowed option keys on the server.

```blade
<x-dga::dga-provider locale="en" dir="ltr">
    <form method="post" action="/applications">
        @csrf
        <x-dga::select
            name="city"
            label="City"
            :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
            required
        />
        <x-dga::button type="submit">Submit request</x-dga::button>
    </form>
</x-dga::dga-provider>
```

## Livewire

Use the [standalone layout](installation.md#blade). Declare this property on the parent Livewire component. Use a single root element for its view. The preview changes after the name field loses focus.

```php
public string $name = '';
```

```blade
<x-dga::dga-provider locale="en" dir="ltr">
    <x-dga::text-input label="Applicant name" wire:model.blur="name" />
    <x-dga::tag>{{ $name ?: '—' }}</x-dga::tag>
</x-dga::dga-provider>
```

For uploads, add Livewire’s `WithFileUploads` trait and apply server-side validation. For controls with events, use the event name shown beside the component’s Blade sample.

## Confirm an action

Add the action to a Filament action list. This demo sends feedback only. Authorize the operation and save the record before sending a success notification in a real application.

```php
use FilamentDga\Components\DgaButton;
use FilamentDga\Components\DgaNotificationToast;

DgaButton::make('review')
    ->label('Review request')
    ->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()
        ->title('Review confirmed')
        ->success()
        ->send());
```

For queued delivery and separate regions, see [notification stores](notifications-and-tags.md). For Escape and focus return, see [dialogs and menus](overlays.md).

<a id="catalog"></a>

## Examples for all 70 components

Each link opens the corresponding PHP and Blade examples, plus the binding, defaults and keyboard check.

<!-- catalog:start -->

**Form inputs**

<a id="checkbox"></a>[Checkbox](components.md#checkbox) ·
<a id="chip"></a>[Chip](components.md#chip) ·
<a id="date-picker"></a>[Date picker](components.md#date-picker) ·
<a id="date-range-picker"></a>[Date range picker](components.md#date-range-picker) ·
<a id="dropdown"></a>[Dropdown](components.md#dropdown) ·
<a id="field"></a>[Field](components.md#field) ·
<a id="file-upload"></a>[File upload](components.md#file-upload) ·
<a id="input-otp"></a>[One-time password (OTP)](components.md#input-otp) ·
<a id="number-input"></a>[Number input](components.md#number-input) ·
<a id="radio"></a>[Radio](components.md#radio) ·
<a id="rating"></a>[Rating](components.md#rating) ·
<a id="search-box"></a>[Search box](components.md#search-box) ·
<a id="select"></a>[Select](components.md#select) ·
<a id="slider"></a>[Slider](components.md#slider) ·
<a id="switch"></a>[Switch](components.md#switch) ·
<a id="tag-input"></a>[Tag input](components.md#tag-input) ·
<a id="text-input"></a>[Text input](components.md#text-input) ·
<a id="textarea"></a>[Text area](components.md#textarea)

**Actions & buttons**

<a id="button"></a>[Button](components.md#button) ·
<a id="content-switcher"></a>[Content switcher](components.md#content-switcher) ·
<a id="floating-button"></a>[Floating button](components.md#floating-button) ·
<a id="link"></a>[Link](components.md#link) ·
<a id="toggle"></a>[Toggle](components.md#toggle)

**Navigation**

<a id="accordion"></a>[Accordion](components.md#accordion) ·
<a id="breadcrumb"></a>[Breadcrumb](components.md#breadcrumb) ·
<a id="carousel"></a>[Carousel](components.md#carousel) ·
<a id="collapsible"></a>[Collapsible](components.md#collapsible) ·
<a id="pagination"></a>[Pagination](components.md#pagination) ·
<a id="progress-indicator"></a>[Progress indicator](components.md#progress-indicator) ·
<a id="scroll-area"></a>[Scroll area](components.md#scroll-area) ·
<a id="tabs"></a>[Tabs](components.md#tabs)

**Overlays**

<a id="command"></a>[Command](components.md#command) ·
<a id="drawer"></a>[Drawer](components.md#drawer) ·
<a id="dropdown-menu"></a>[Dropdown menu](components.md#dropdown-menu) ·
<a id="filtration"></a>[Filtration](components.md#filtration) ·
<a id="menubar"></a>[Menubar](components.md#menubar) ·
<a id="modal"></a>[Modal](components.md#modal) ·
<a id="popover"></a>[Popover](components.md#popover) ·
<a id="slideout-menu"></a>[Slideout menu](components.md#slideout-menu)

**Feedback**

<a id="empty-state"></a>[Empty state](components.md#empty-state) ·
<a id="inline-alert"></a>[Inline alert](components.md#inline-alert) ·
<a id="notification"></a>[Notification](components.md#notification) ·
<a id="notification-toast"></a>[Notification toast](components.md#notification-toast) ·
<a id="progress"></a>[Progress](components.md#progress) ·
<a id="skeleton"></a>[Skeleton](components.md#skeleton) ·
<a id="spinner"></a>[Spinner](components.md#spinner) ·
<a id="tooltip"></a>[Tooltip](components.md#tooltip)

**Data display**

<a id="aspect-ratio"></a>[Aspect ratio](components.md#aspect-ratio) ·
<a id="avatar"></a>[Avatar](components.md#avatar) ·
<a id="card"></a>[Card](components.md#card) ·
<a id="code-snippet"></a>[Code snippet](components.md#code-snippet) ·
<a id="description-list"></a>[Description list](components.md#description-list) ·
<a id="digital-stamp"></a>[Digital stamp](components.md#digital-stamp) ·
<a id="divider"></a>[Divider](components.md#divider) ·
<a id="list"></a>[List](components.md#list) ·
<a id="metric"></a>[Metric](components.md#metric) ·
<a id="quote"></a>[Quote](components.md#quote) ·
<a id="saudi-riyal"></a>[Saudi riyal](components.md#saudi-riyal) ·
<a id="status-tag"></a>[Status tag](components.md#status-tag) ·
<a id="structured-list"></a>[Structured list](components.md#structured-list) ·
<a id="table"></a>[Table](components.md#table) ·
<a id="tag"></a>[Tag](components.md#tag) ·
<a id="timeline"></a>[Timeline](components.md#timeline)

**Data visualization**

<a id="charts"></a>[Charts](components.md#charts)

**App shell**

<a id="footer"></a>[Footer](components.md#footer) ·
<a id="header"></a>[Header](components.md#header) ·
<a id="logo-placeholder"></a>[Logo placeholder](components.md#logo-placeholder) ·
<a id="second-nav-header"></a>[Secondary navigation](components.md#second-nav-header) ·
<a id="sidebar"></a>[Sidebar](components.md#sidebar)

**Provider & utilities**

<a id="dga-provider"></a>[DGA provider](components.md#dga-provider)

<!-- catalog:end -->
