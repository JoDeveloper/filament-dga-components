<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaCharts extends DgaComponent
{
    protected const string COMPONENT = 'charts';

    /** @param array<array-key,mixed>|Closure $data */
    public function data(array|Closure $data): static
    {
        return $this->dga(['data' => $data]);
    }

    public function chartType(string|Closure $type): static
    {
        return $this->dga(['type' => $type]);
    }

    public function palette(string|Closure $palette): static
    {
        return $this->dga(['palette' => $palette]);
    }

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->dga(['title' => $title]);
    }

    public function legend(bool|Closure $condition = true): static
    {
        return $this->dga(['legend' => $condition]);
    }

    public function stacked(bool|Closure $condition = true): static
    {
        return $this->dga(['stacked' => $condition]);
    }

    /** @param array<array-key,mixed>|Closure $series */
    public function series(array|Closure $series): static
    {
        return $this->dga(['series' => $series]);
    }

    /** @param array<array-key,mixed>|Closure $categories */
    public function categories(array|Closure $categories): static
    {
        return $this->dga(['categories' => $categories]);
    }

    public function donut(bool|Closure $condition = true): static
    {
        return $this->dga(['donut' => $condition]);
    }

    public function area(bool|Closure $condition = true): static
    {
        return $this->dga(['area' => $condition]);
    }

    public function yMax(int|float|Closure $yMax): static
    {
        return $this->dga(['yMax' => $yMax]);
    }

    public function width(int|Closure $width): static
    {
        return $this->dga(['width' => $width]);
    }

    public function height(int|Closure $height): static
    {
        return $this->dga(['height' => $height]);
    }

    public function xAxisLabel(string|Closure $xAxisLabel): static
    {
        return $this->dga(['xAxisLabel' => $xAxisLabel]);
    }

    public function yAxisLabel(string|Closure $yAxisLabel): static
    {
        return $this->dga(['yAxisLabel' => $yAxisLabel]);
    }
}
