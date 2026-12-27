<?php

declare(strict_types=1);

namespace Workbench;

use Illuminate\Support\Str;
use ReflectionClass;

final class Examples
{
    public static function catalog(): array
    {
        static $catalog;

        return $catalog ??= json_decode(file_get_contents(dirname(__DIR__).'/resources/catalog.json'), true, flags: JSON_THROW_ON_ERROR);
    }

    public static function component(string $slug): string
    {
        $name = self::catalog()[$slug]['name'] ?? Str::studly($slug);

        return 'FilamentDga\\Components\\'.($name === 'DgaProvider' ? $name : 'Dga'.$name);
    }

    public static function methods(string $slug): array
    {
        $class = new ReflectionClass(self::component($slug));
        $methods = [];
        foreach ($class->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            if (str_starts_with($method->class, 'FilamentDga') && ! str_starts_with($method->name, 'get')) {
                $methods[] = $method->name;
            }
        }

        return array_unique($methods);
    }

    public static function props(string $slug, bool $ar, string $state = 'default'): array
    {
        $new = $ar ? 'طلب جديد' : 'New request';
        $open = $ar ? 'مراجعة الطلب' : 'Review request';
        $name = $ar ? 'اسم المستفيد' : 'Applicant name';
        $service = $ar ? 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة' : 'Renew a business license for small and medium enterprises';
        $title = $ar ? 'طلبات التراخيص' : 'License applications';
        $status = $ar ? 'معتمد' : 'Approved';
        $pending = $ar ? 'قيد المراجعة' : 'Under review';
        $send = $ar ? 'إرسال الطلب' : 'Submit request';
        $saved = $ar ? 'حُفظ الطلب بنجاح' : 'Application saved';
        $options = ['riyadh' => $ar ? 'الرياض' : 'Riyadh', 'jeddah' => $ar ? 'جدة' : 'Jeddah'];
        $city = $ar ? 'المدينة' : 'City';
        $tabs = [['label' => $new, 'content' => $service, 'value' => 'new'], ['label' => $open, 'content' => $pending, 'value' => 'review']];
        $links = [['label' => $title, 'href' => '#records', 'active' => true], ['label' => $new, 'href' => '#create']];
        $menu = [['label' => $open, 'value' => 'review'], ['label' => $ar ? 'عرض المرفقات' : 'Attachments', 'value' => 'files'], ['label' => $ar ? 'المزيد' : 'More', 'items' => [['label' => $send, 'value' => 'send']]]];
        $props = match ($slug) {
            'button' => ['label' => $send, 'variant' => 'primary'],
            'floating-button' => ['label' => $new],
            'link' => ['href' => '#records', 'label' => $title],
            'notification-toast' => ['title' => $saved, 'variant' => 'success', 'slot' => $service],
            'inline-alert','notification' => ['title' => $saved, 'type' => 'success', 'slot' => $service],
            'tag','chip' => ['label' => $pending],
            'status-tag' => ['tone' => 'success', 'slot' => $status],
            'accordion','tabs' => ['items' => $tabs],
            'collapsible' => ['trigger' => $open, 'slot' => $service],
            'modal','drawer','popover','tooltip' => ['trigger' => $open, 'title' => $title, 'slot' => $service],
            'breadcrumb','second-nav-header','slideout-menu' => ['items' => $links],
            'header','sidebar' => ['items' => $links, 'title' => $title],
            'footer' => ['items' => [['label' => $title, 'items' => $links]], 'caption' => $service],
            'dropdown-menu','command' => ['items' => $menu, 'trigger' => $open],
            'menubar' => ['items' => [['label' => $title, 'items' => $menu], ['label' => $new, 'items' => [['label' => $send]]]]],
            'filtration' => ['label' => $city, 'options' => $options, 'searchable' => true],
            'carousel' => ['items' => [$title, $service, $open], 'controls' => 'both'],
            'charts' => ['title' => $title, 'data' => [['label' => $new, 'value' => 12], ['label' => $pending, 'value' => 8], ['label' => $status, 'value' => 18]]],
            'code-snippet' => ['code' => "DgaButton::make('submit')->label('".$send."');"],
            'list' => ['items' => [$new, $pending, $status]],
            'description-list' => ['items' => [$title => 'DGA-2048', $city => $options['riyadh']]],
            'metric' => ['label' => $title, 'value' => '1,280', 'change' => '12%', 'trend' => 'up'],
            'timeline' => ['items' => [['label' => $new, 'time' => '09:15', 'status' => 'success'], ['label' => $open, 'time' => '10:00', 'status' => 'info']]],
            'progress-indicator' => ['items' => [$new, $open, $status], 'current' => 2],
            'progress' => ['label' => $title, 'value' => 65],
            'structured-list','table' => ['caption' => $title, 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => $city, 'status' => $ar ? 'الحالة' : 'Status'], 'rows' => [['id' => 2048, 'city' => $options['riyadh'], 'status' => $pending], ['id' => 1024, 'city' => $options['jeddah'], 'status' => $status]], 'selectable' => true],
            'pagination' => ['page' => 3, 'totalPages' => 8],
            'saudi-riyal' => ['value' => 1250.50, 'decimals' => 2],
            'quote' => ['slot' => $service, 'author' => $title],
            'empty-state' => ['title' => $ar ? 'لا توجد طلبات' : 'No requests', 'description' => $new],
            'avatar' => ['fallback' => $ar ? 'س م' : 'SM', 'status' => 'online', 'statusLabel' => $ar ? 'متصل' : 'Online'],
            'logo-placeholder' => ['label' => $title],
            'digital-stamp' => ['statement' => $ar ? 'بيئة تجريبية للخدمات الرقمية' : 'Digital services demonstration'],
            'divider' => ['slot' => $title],
            'card' => ['heading' => $title, 'slot' => $service],
            'dga-provider' => ['dir' => $ar ? 'rtl' : 'ltr', 'locale' => $ar ? 'ar' : 'en', 'slot' => $service],
            'aspect-ratio' => ['ratio' => 16 / 9, 'slot' => $service],
            'scroll-area' => ['height' => 96, 'label' => $title, 'slot' => str_repeat($service.' ', 18)],
            'spinner' => ['label' => $pending, 'size' => 'md'],
            'skeleton' => ['shape' => 'text', 'width' => '75%'],
            'text-input','field' => ['label' => $name, 'helperText' => $ar ? 'كما يظهر في الهوية الوطنية' : 'As shown on your national ID', 'required' => true],
            'textarea' => ['label' => $ar ? 'وصف الطلب' : 'Request details', 'required' => true],
            'radio','select','dropdown' => ['label' => $city, 'options' => $options, 'required' => true],
            'content-switcher' => ['label' => $city, 'options' => $options, 'items' => [['value' => 'riyadh', 'label' => $options['riyadh']], ['value' => 'jeddah', 'label' => $options['jeddah']]], 'defaultValue' => 'riyadh'],
            'file-upload' => ['label' => $ar ? 'المرفقات' : 'Attachments', 'multiple' => true],
            'number-input' => ['label' => $ar ? 'عدد الفروع' : 'Branches', 'min' => 1, 'value' => 3],
            'search-box' => ['label' => $title, 'placeholder' => $open],
            'rating' => ['label' => $ar ? 'تقييم الخدمة' : 'Rate the service', 'value' => 3.5, 'allowHalf' => true],
            'tag-input' => ['label' => $city, 'value' => array_values($options)],
            'slider' => ['label' => $title, 'value' => 40, 'showValue' => true],
            'checkbox','switch','toggle' => ['label' => $ar ? 'استلام الإشعارات' : 'Receive notifications'],
            'input-otp' => ['label' => $ar ? 'رمز التحقق' : 'Verification code', 'length' => 6],
            'date-picker' => ['label' => $ar ? 'تاريخ التقديم' : 'Application date', 'value' => '2026-12-20'],
            'date-range-picker' => ['label' => $ar ? 'فترة التقديم' : 'Application period', 'value' => ['from' => '2026-12-01', 'to' => '2026-12-20']],
        };
        if ($state === 'disabled') {
            $props['disabled'] = true;
        }
        if ($state === 'error') {
            $props['errorMessage'] = $ar ? 'هذا الحقل مطلوب' : 'This field is required';
        }
        if ($state === 'loading') {
            $props['loading'] = true;
        }
        if ($state === 'readonly') {
            $props['readOnly'] = true;
        }
        if ($state === 'expanded') {
            $props['defaultOpen'] = true;
        }
        if ($state === 'selected') {
            $props['selected'] = true;
        }
        if ($state === 'empty') {
            foreach (['rows', 'items', 'options', 'data', 'value'] as $key) {
                if (is_array($props[$key] ?? null)) {
                    $props[$key] = [];
                }
            }
        }

        return $props;
    }

    private static function literal(mixed $value, int $indent = 4, int $prefix = 0): string
    {
        if (! is_array($value)) {
            if (is_string($value) && strlen($value) > 500 && preg_match('/^(.+ )\1{17}$/u', $value, $repeat)) {
                return "str_repeat(\n".str_repeat(' ', $indent + 4).var_export($repeat[1], true).", 18\n".str_repeat(' ', $indent).')';
            }

            return var_export($value, true);
        }

        $parts = [];
        foreach ($value as $key => $entry) {
            $label = is_int($key) ? '' : var_export($key, true).' => ';
            $parts[] = $label.self::literal($entry, $indent + 4, mb_strlen($label));
        }
        $inline = '['.implode(', ', $parts).']';
        if (! str_contains($inline, "\n") && $indent + $prefix + mb_strlen($inline) <= 74) {
            return $inline;
        }

        $padding = str_repeat(' ', $indent);
        $break = "\n".$padding.'    ';

        return '['.$break.implode(','.$break, $parts).",\n".$padding.']';
    }

    public static function filamentProps(string $slug, array $props): array
    {
        if (isset($props['aria-label']) && in_array($slug, ['button', 'floating-button'], true)) {
            // A Filament action uses a hidden label and a registered icon name.
            $props['label'] = $props['aria-label'];
            unset($props['aria-label'], $props['startIcon']);
            $props['icon'] = 'heroicon-o-plus';
        }

        if (in_array($slug, ['button', 'floating-button', 'link'], true)) {
            foreach (['startIcon', 'endIcon', 'icon'] as $icon) {
                if (isset($props[$icon])) {
                    $props[$icon] = strtr($props[$icon], ['+' => 'heroicon-o-plus', '✓' => 'heroicon-o-check', '→' => 'heroicon-o-arrow-right']);
                }
            }
        }
        if ($slug === 'empty-state' && ($props['icon'] ?? null) === false) {
            $props['icon'] = null;
        }
        if (in_array($slug, ['radio', 'select', 'dropdown'], true) && array_filter($props['options'] ?? [], 'is_array')) {
            // Native Filament options accept strings. The items API also carries disabled states.
            $props['items'] = $props['options'];
            unset($props['options']);
        }

        return $props;
    }

    public static function snippets(string $slug, array $props): array
    {
        $class = self::component($slug);
        $name = class_basename($class);
        $make = $slug === 'notification-toast' ? '' : "'example'";
        $php = 'use '.$class.";\n\n".$name.'::make('.$make.')';
        $configuration = self::filamentProps($slug, $props);
        if (isset($props['aria-label'])) {
            $php .= "\n    ->hiddenLabel()";
        }
        if ($slug === 'tabs' && ($props['orientation'] ?? null) === 'vertical') {
            $php .= "\n    ->vertical()";
            unset($configuration['orientation']);
        }
        if ($slug === 'tabs' && array_keys($configuration) === ['items']) {
            $php .= "\n    ->items(".self::literal($configuration['items'], 4, 8).')';
        } else {
            $php .= "\n    ->dga(".self::literal($configuration, 4, 6).')';
        }
        if ($slug === 'notification-toast') {
            $php .= "\n    ->send()";
        }
        if ($slug === 'field') {
            $php .= <<<'PHP'

                ->content(new \Illuminate\Support\HtmlString(
                    '<input type="text" name="applicant">'
                ))
            PHP;
        }
        $slot = $props['slot'] ?? '';
        unset($props['slot']);
        $attributes = [];
        foreach ($props as $key => $value) {
            $key = Str::kebab($key);
            $attributes[] = match (true) {
                $value === true => $key,
                is_string($value) && $key !== 'code' => $key.'="'.e($value, false).'"',
                default => ':'.$key.'="'.self::literal($value, 4, strlen($key) + 3).'"',
            };
        }
        if ($slug === 'field') {
            $slot = '<input type="text" name="applicant">';
        } elseif ($slug === 'scroll-area') {
            $slot = '{{ '.self::literal($slot).' }}';
        }
        if (in_array($slug, ['button', 'floating-button'], true)) {
            $php .= "\n    ->action(fn () => \$this->save())";
            $attributes[] = 'wire:click="save"';
        }

        $tag = 'x-dga::'.$slug;
        $inline = '<'.$tag.($attributes ? ' '.implode(' ', $attributes) : '');
        $blade = $inline.($slot === '' ? ' />' : '>'.$slot.'</'.$tag.'>');
        if (str_contains($blade, "\n") || mb_strlen($blade) > 78) {
            $blade = '<'.$tag;
            if ($attributes) {
                $blade .= "\n    ".implode("\n    ", $attributes)."\n";
            }
            $blade .= $slot === '' ? '/>' : ">\n    ".$slot."\n</".$tag.'>';
        }

        return [$php.';', $blade];
    }
}
