<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use FilamentDga\Concerns\HasDgaItems;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeRoot;

class DgaTabs extends Tabs
{
    use HasDgaItems;
    use HasDgaSize;
    use StylesNativeRoot;

    protected const string COMPONENT = 'tabs';

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if ($name === 'items') {
            $this->tabs(static function (self $component): array {
                $tabs = [];
                foreach ($component->getDgaProperty('items', []) as $key => $item) {
                    if ($item instanceof Tab) {
                        $tabs[] = $item;

                        continue;
                    }
                    $item = is_array($item) ? $item : ['content' => $item];
                    $tabs[] = Tab::make((string) ($item['label'] ?? $key))
                        ->disabled($item['disabled'] ?? false)
                        ->schema($item['schema'] ?? [$item['content'] ?? '']);
                }

                return $tabs;
            });
        }

        if ($name === 'orientation') {
            $this->vertical(static fn (self $component): bool => $component->getDgaProperty('orientation') === 'vertical');
        }
    }
}
