<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Widgets\ChartWidget;

final class ThemeChart extends ChartWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '12rem';

    protected function getType(): string
    {
        return 'bar';
    }

    public function getHeading(): string
    {
        return app()->isLocale('ar') ? 'الطلبات حسب القناة' : 'Requests by channel';
    }

    public function getChartAssistiveContent(): string
    {
        return app()->isLocale('ar') ? 'طلبان رقميان وطلب حضوري واحد' : 'Two online requests and one in person';
    }

    protected function getData(): array
    {
        return [
            'datasets' => [['label' => $this->getHeading(), 'data' => [2, 1]]],
            'labels' => app()->isLocale('ar') ? ['رقمية', 'حضورية'] : ['Online', 'In person'],
        ];
    }
}
