<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Unit;

use FilamentDga\Enums\IntegrationMode;
use FilamentDga\Support\Dga;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SupportTest extends TestCase
{
    public function test_safe_urls_preserve_local_links_and_reject_unsafe_schemes(): void
    {
        foreach (['https://example.gov.sa', 'http://localhost', '/path?q=a:b', '../service', '#title', 'mailto:office@example.org', 'tel:+966'] as $url) {
            self::assertSame($url, Dga::url($url));
        }
        foreach (['javascript:alert(1)', ' data:text/html,unsafe', '//example.org', '/\\example.org', "java\nscript:bad", 'vbscript:run', null] as $url) {
            self::assertSame('#', Dga::url($url));
        }
    }

    public function test_default_identity_and_palette(): void
    {
        self::assertNotSame(Dga::id(), Dga::id());
        self::assertSame('test', Dga::id('test'));
        self::assertSame('', IntegrationMode::Components->classes());
        self::assertSame('', IntegrationMode::PanelTheme->classes());
        self::assertSame('dga-theme', IntegrationMode::Theme->classes());
        self::assertSame('dga-theme dga-full', IntegrationMode::Full->classes());
        self::assertSame('--dga-brand-600:#123456;--dga-brand-foreground:#fff;', Dga::brandVariables([600 => '#123456', 'foreground' => '#fff']));
    }

    public function test_palette_rejects_style_injection(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Dga::brandVariables([600 => '#fff;}</style>']);
    }
}
