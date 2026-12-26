<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use DOMXPath;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Workbench\Examples;

final class ScreenReaderTest extends TestCase
{
    private function html(string $blade): DOMXPath
    {
        return $this->parseHtml(Blade::render($blade));
    }

    public function test_disclosures_and_buttons_expose_state_before_alpine_loads(): void
    {
        $doc = $this->html(<<<'BLADE'
            <x-dga::accordion :items="['a'=>'One','b'=>'Two']" type="multiple" :default-value="['b']" />
            <x-dga::collapsible trigger="Details" default-open />
            <x-dga::toggle label="Details" pressed />
            <x-dga::chip label="Active" />
            <x-dga::content-switcher :options="['r'=>'Riyadh','j'=>'Jeddah']" value="j" />
            BLADE);
        self::assertSame(1, $doc->query('//button[@aria-expanded="false"]')->length);
        self::assertSame(2, $doc->query('//button[@aria-expanded="true"]')->length);
        self::assertSame(2, $doc->query('//button[@aria-pressed="true"]')->length);
        self::assertSame(2, $doc->query('//button[@aria-pressed="false"]')->length);
        self::assertSame('Jeddah', trim($doc->query('//*[@data-slot="content-switcher"]//*[@aria-pressed="true"]')->item(0)->textContent));
    }

    public function test_upload_has_one_action_and_preserves_labeled_form_state(): void
    {
        foreach (['en', 'ar'] as $locale) {
            app()->setLocale($locale);
            foreach (['button', 'dropzone'] as $variant) {
                $doc = $this->html('<x-dga::file-upload id="proof" label="PDF" variant="'.$variant.'" wire:model="proof" required error-message="Try again" />');
                $button = $doc->document->getElementById('proof-browse');
                self::assertSame('button', $button->localName);
                self::assertSame(__('dga::ui.browse'), trim($button->textContent));
                self::assertSame('proof-browse proof-label proof-required', $button->getAttribute('aria-labelledby'));
                self::assertSame(__('dga::ui.required'), $doc->document->getElementById('proof-required')->textContent);
                self::assertSame('true', $button->getAttribute('aria-invalid'));
                self::assertSame('proof-error proof-rejections', $button->getAttribute('aria-describedby'));
                self::assertSame('Try again', trim($doc->document->getElementById('proof-error')->textContent));
                self::assertSame('alert', $doc->document->getElementById('proof-rejections')->getAttribute('role'));
                self::assertSame('proof', $doc->query('//input[@hidden and @required and @type="file"]')->item(0)->getAttribute('wire:model'));
                self::assertSame(__('dga::ui.file_removed'), $doc->query('//*[@role="status" and @data-removed]')->item(0)->getAttribute('data-removed'));
            }
        }
    }

    public function test_calendar_endpoints_keep_separate_descriptions_and_error_references(): void
    {
        $doc = $this->html('<x-dga::date-range-picker id="period" label="Period" aria-describedby="external" error-message="Check dates" />');
        foreach (['period', 'period-end'] as $id) {
            self::assertSame('external period-error '.$id.'-spoken', $doc->document->getElementById($id)->getAttribute('aria-describedby'));
            self::assertTrue($doc->document->getElementById($id.'-spoken')->hasAttribute('hidden'));
        }
        self::assertNotSame($doc->document->getElementById('period')->getAttribute('aria-label'), $doc->document->getElementById('period-end')->getAttribute('aria-label'));
    }

    public function test_landmarks_lists_and_nonvisual_statuses_are_localized(): void
    {
        foreach (['en', 'ar'] as $locale) {
            app()->setLocale($locale);
            $doc = $this->html(<<<'BLADE'
                <x-dga::breadcrumb /><x-dga::header /><x-dga::second-nav-header />
                <x-dga::footer :items="[['label'=>'Links','items'=>[['label'=>'Home','href'=>'/']]]]" />
                <x-dga::list :items="['One']" />
                <x-dga::progress-indicator :current="2" :items="['One','Two','Three']" />
                <x-dga::timeline :items="[['label'=>'A','status'=>'success'], ['label'=>'B','status'=>'info','statusLabel'=>'Custom']]" />
                <x-dga::metric trend="down" change="5%" :data="[2,1]" />
                <x-dga::spinner /><x-dga::skeleton /><x-dga::divider>Orders</x-dga::divider>
                BLADE);
            foreach (['header', 'breadcrumb', 'secondary', 'footer'] as $name) {
                self::assertSame(1, $doc->query('//nav[@aria-label="'.__('dga::nav.'.$name).'"]')->length);
            }
            self::assertSame(3, $doc->query('//ol[@role="list"] | //ul[@role="list"]')->length);
            self::assertSame(1, $doc->query('//*[@aria-current="step"]')->length);
            foreach (['nav.completed', 'nav.upcoming', 'nav.success', 'ui.trend_down', 'ui.series'] as $key) {
                self::assertStringContainsString(__('dga::'.$key), $doc->document->getElementsByTagName('body')->item(0)->textContent);
            }
            self::assertStringContainsString('Custom', $doc->document->getElementsByTagName('body')->item(0)->textContent);
            self::assertSame(2, $doc->query('//*[@data-slot="spinner"]//circle[@aria-hidden="true"]')->length);
            self::assertSame('true', $doc->query('//*[@data-slot="skeleton"]')->item(0)->getAttribute('aria-hidden'));
            self::assertSame('Orders', $doc->query('//*[@role="separator"]')->item(0)->getAttribute('aria-label'));
        }
    }

    public function test_manual_contains_the_tested_examples_for_every_family(): void
    {
        foreach (['components.md' => ['ar', 'en'], 'components.ar.md' => ['ar'], 'components.en.md' => ['en']] as $file => $languages) {
            $guide = file_get_contents(dirname(__DIR__, 2).'/docs/'.$file);
            foreach ($languages as $language) {
                $ar = $language === 'ar';
                self::assertStringContainsString($ar ? 'مشروع مستقل غير رسمي' : 'Unofficial community project', $guide);
                self::assertSame(count(Examples::catalog()), substr_count($guide, $ar ? '**فحص الوصول**' : '**Accessibility check**'));
                foreach (array_keys(Examples::catalog()) as $slug) {
                    self::assertSame(1, substr_count($guide, '<a id="'.$slug.'"></a>'));
                    self::assertStringContainsString('(components.'.$language.'.md#'.$slug.')', $guide);
                    foreach (Examples::snippets($slug, Examples::props($slug, $ar)) as $example) {
                        self::assertStringContainsString($example, $guide, $slug);
                    }
                }
            }
        }
    }
}
