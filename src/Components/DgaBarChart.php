<?php

declare(strict_types=1);

namespace FilamentDga\Components;

class DgaBarChart extends DgaCharts
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->chartType('bar');
    }
}
