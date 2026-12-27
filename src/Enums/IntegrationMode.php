<?php

declare(strict_types=1);

namespace FilamentDga\Enums;

enum IntegrationMode: string
{
    case Components = 'components';
    case Theme = 'theme';
    case Full = 'full';
    case PanelTheme = 'panel-theme';

    public function classes(): string
    {
        return match ($this) {
            self::Components, self::PanelTheme => '',
            self::Theme => 'dga-theme',
            self::Full => 'dga-theme dga-full',
        };
    }
}
