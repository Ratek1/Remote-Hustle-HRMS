<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class WidgetName extends ChartWidget
{
    protected ?string $heading = 'Widget Name';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
