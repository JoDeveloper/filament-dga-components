<?php

declare(strict_types=1);

namespace FilamentDga\Components;

class DgaPieChart extends DgaCharts
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->chartType('pie');
    }
}
