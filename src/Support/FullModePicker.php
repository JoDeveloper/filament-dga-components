<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;
use FilamentDga\Enums\IntegrationMode;
use FilamentDga\FilamentDgaPlugin;
use Illuminate\Support\Carbon;

final class FullModePicker
{
    public static function register(): void
    {
        DateTimePicker::configureUsing(static function (DateTimePicker $field): void {
            if (! in_array($field::class, [DatePicker::class, DateTimePicker::class, TimePicker::class], true)
                || ! self::isFullPanel() || $field->hasView()) {
                return;
            }

            // Keep published views and explicit view() calls in control. Resolve
            // native() at render time, after the application's fluent calls.
            $override = $field->getPublishedViewOverrideCheckPath();
            if ($override && $field::hasPublishedEmbeddedViewOverride($override)) {
                return;
            }

            $field->weekStartsOnSunday()->defaultView(static function (DateTimePicker $component): ?string {
                // A datalist is an explicit request for browser input suggestions.
                if (! self::isFullPanel() || ! $component->isNative() || $component->getDatalistOptions()) {
                    return null;
                }

                return 'dga::filament.date-time-picker';
            });
        });
    }

    private static function isFullPanel(): bool
    {
        $plugin = filament()->getCurrentPanel()?->getPlugins()['filament-dga'] ?? null;

        return $plugin instanceof FilamentDgaPlugin && $plugin->getMode() === IntegrationMode::Full;
    }

    /** @return array<string, mixed> */
    public static function options(DateTimePicker $field): array
    {
        $limit = static function (?string $value) use ($field): ?string {
            if (blank($value)) {
                return null;
            }

            // Filament validates time limits in the application's timezone.
            $date = Carbon::parse($value, $field->hasTime() ? null : 'UTC');

            return $field->hasTime()
                ? $date->setTimezone(date_default_timezone_get())->format($field->getInternalFormat())
                : $date->toDateString();
        };

        return [
            'hasDate' => $field->hasDate(),
            'hasTime' => $field->hasTime(),
            'hasSeconds' => $field->hasSeconds(),
            'closeOnSelect' => ! $field->hasTime() || $field->shouldCloseOnDateSelection(),
            'locale' => $field->getLocale(),
            'firstDay' => $field->getFirstDayOfWeek() % 7,
            'minimum' => $limit($field->getMinDate()),
            'maximum' => $limit($field->getMaxDate()),
            'focusedDate' => $field->getDefaultFocusedDate(),
            'disabledDates' => array_map(static fn ($date): string => Carbon::parse($date)->toDateString(), $field->getDisabledDates()),
            'steps' => [$field->getHoursStep(), $field->getMinutesStep(), $field->getSecondsStep()],
        ];
    }
}
