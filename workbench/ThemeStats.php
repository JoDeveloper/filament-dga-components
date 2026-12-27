<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class ThemeStats extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $ar = app()->getLocale() === 'ar';

        return [
            Stat::make($ar ? 'الطلبات الجديدة' : 'New requests', $ar ? '١٢٨' : '128')->icon('heroicon-o-inbox')->description($ar ? '١٢٪ منذ الشهر الماضي' : '12% from last month')->descriptionIcon('heroicon-m-arrow-trending-up')->color('success'),
            Stat::make($ar ? 'المعاملات المعتمدة' : 'Approved requests', $ar ? '٩٦' : '96')->icon('heroicon-o-check-circle')->description($ar ? '٨٪ منذ الشهر الماضي' : '8% from last month')->descriptionIcon('heroicon-m-arrow-trending-up')->color('success'),
            Stat::make($ar ? 'متوسط المعالجة' : 'Average processing', $ar ? '٣ أيام' : '3 days')->icon('heroicon-o-clock')->description($ar ? 'أسرع من الأسبوع الماضي' : 'Faster than last week')->descriptionIcon('heroicon-m-arrow-trending-up')->color('info'),
        ];
    }
}
