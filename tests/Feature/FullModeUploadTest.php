<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Forms\Components\FileUpload;
use Filament\Panel;
use Filament\Schemas\Schema;
use FilamentDga\FilamentDgaPlugin;
use FilamentDga\Tests\Fixtures\ControlsForm;
use FilamentDga\Tests\TestCase;

final class FullModeUploadTest extends TestCase
{
    public function test_only_standard_upload_areas_get_a_localized_drop_zone_in_full_mode(): void
    {
        filament()->setCurrentPanel(Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full()));
        $schema = Schema::make(new ControlsForm)->statePath('data');
        $field = FileUpload::make('attachments')->container($schema);
        self::assertStringContainsString('data-dga-upload', $field->getPlaceholder());
        self::assertStringContainsString(__('dga::ui.browse'), $field->getPlaceholder());
        app()->setLocale('ar');
        self::assertStringContainsString(__('dga::ui.drop'), (clone $field)->multiple()->panelLayout('grid')->getPlaceholder());
        self::assertSame('Custom', (clone $field)->placeholder(fn () => 'Custom')->getPlaceholder());
        self::assertSame(__('filament-forms::components.file_upload.placeholder'), (clone $field)->disabled()->getPlaceholder());
        self::assertNull((new class('custom') extends FileUpload {})->configure()->container($schema)->getPlaceholder());
        self::assertNull((clone $field)->view('app.upload')->getPlaceholder());
        self::assertNull((clone $field)->avatar()->getPlaceholder());
        self::assertNull((clone $field)->panelLayout('circle')->getPlaceholder());
        self::assertNull((clone $field)->panelAspectRatio('16:9')->getPlaceholder());
        filament()->setCurrentPanel(Panel::make()->id('theme')->plugin(FilamentDgaPlugin::make()->panelTheme()));
        self::assertNull($field->getPlaceholder());
        self::assertNull(FileUpload::make('files')->container(Schema::make())->getPlaceholder());
    }
}
