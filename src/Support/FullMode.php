<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\Select;
use Filament\QueryBuilder\Constraints\RelationshipConstraint\Operators\IsRelatedToOperator;
use Filament\QueryBuilder\Constraints\SelectConstraint;
use Filament\Support\Components\Component;
use Filament\Support\Components\ViewComponent;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use FilamentDga\Enums\IntegrationMode;
use FilamentDga\FilamentDgaPlugin;

final class FullMode
{
    // Filament's default limit for searchable inputs.
    private const int SEARCH_LIMIT = 50;

    public static function active(): bool
    {
        $plugin = filament()->getCurrentPanel()?->getPlugins()['filament-dga'] ?? null;

        return $plugin instanceof FilamentDgaPlugin && $plugin->getMode() === IntegrationMode::Full;
    }

    public static function register(): void
    {
        FullModePicker::register();
        FileUpload::configureUsing(self::configureUpload(...));

        // Filters, constraints and morph selectors forward their own native()
        // and optionsLimit() settings to the Select they construct.
        foreach ([
            Select::class, MultiSelect::class, MorphToSelect::class, SelectColumn::class,
            SelectFilter::class, MultiSelectFilter::class, TernaryFilter::class, TrashedFilter::class,
            SelectConstraint::class, IsRelatedToOperator::class,
        ] as $class) {
            $class::configureUsing(static function (Select|MorphToSelect|SelectColumn|SelectFilter|SelectConstraint|IsRelatedToOperator $component) use ($class): void {
                // Filament runs parent hooks on subclasses, including custom fields.
                if ($component::class !== $class || ! self::active()) {
                    return;
                }

                // Later fluent calls such as native(true) and optionsLimit() take precedence.
                $component->native(self::useNativeSelect(...));
                $component->optionsLimit(self::optionsLimit(...));
            });
        }
    }

    private static function configureUpload(FileUpload $field): void
    {
        if ($field::class !== FileUpload::class || ! self::active()) {
            return;
        }

        $field->placeholder(static function (FileUpload $component): ?string {
            if (! self::active() || $component->isAvatar() || $component->isDisabled()
                || $component->getPanelAspectRatio() !== null
                || ! in_array($component->getPanelLayout(), [null, 'compact', 'grid'], true)
                || self::hasCustomView($component)) {
                return null;
            }

            return view('dga::filament.file-upload-placeholder')->render();
        });
    }

    private static function useNativeSelect(Component $component): bool
    {
        return ! self::active()
            || (($component instanceof Select || $component instanceof SelectColumn) && self::hasCustomView($component));
    }

    /**
     * Filament injects the current (possibly cloned) component by its base type.
     *
     * @param  Select|MorphToSelect|SelectColumn|SelectFilter|SelectConstraint|IsRelatedToOperator  $component
     */
    private static function optionsLimit(Component $component): int
    {
        if (! self::active() || $component->isNative()) {
            return self::SEARCH_LIMIT;
        }

        $searchable = match (true) {
            $component instanceof SelectColumn => $component->areOptionsSearchable(),
            $component instanceof SelectFilter => $component->getSearchable(),
            default => $component->isSearchable(),
        };

        // Filament's JS list otherwise drops everything past the 50th item
        // without a way to find it in an ordinary, non-searchable select.
        return $searchable ? self::SEARCH_LIMIT : 0;
    }

    public static function hasCustomView(ViewComponent $component): bool
    {
        $override = $component->getPublishedViewOverrideCheckPath();

        return $component->hasView() || ($override && $component::hasPublishedEmbeddedViewOverride($override));
    }
}
