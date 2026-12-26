<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Forms\Components\Concerns\CanBeReadOnly;
use Filament\Forms\Components\TagsInput;
use Filament\Support\Components\Attributes\Exposed;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\RendersDgaControl;
use FilamentDga\Concerns\StylesNativeField;
use FilamentDga\Support\TagRule;
use Livewire\Attributes\Renderless;

class DgaTagInput extends TagsInput
{
    use CanBeReadOnly {
        readOnly as private setReadOnly;
    }
    use HasDgaSize;
    use RendersDgaControl;
    use StylesNativeField {
        configureDgaProperty as private configureFieldProperty;
        dga as private applyDgaProperties;
    }

    protected const string COMPONENT = 'tag-input';

    private ?Closure $tagValidator = null;

    private bool $usesTagRule = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule(
            static fn (self $component): TagRule => $component->getTagRule(),
            static fn (self $component): bool => $component->usesTagRule,
        );
    }

    private function useTagControl(): static
    {
        $this->usesTagRule = true;

        return $this->view('dga::filament.control');
    }

    public function maxTags(int|Closure $count): static
    {
        return $this->dga(['max' => $count]);
    }

    public function allowDuplicates(bool|Closure $condition = true): static
    {
        return $this->dga(['allowDuplicates' => $condition]);
    }

    public function caseSensitive(bool|Closure $condition = true): static
    {
        return $this->dga(['caseSensitive' => $condition]);
    }

    public function readOnly(bool|Closure $condition = true): static
    {
        return $this->useTagControl()->setReadOnly($condition);
    }

    public function validate(Closure $validate): static
    {
        $this->tagValidator = $validate;

        return $this->useTagControl();
    }

    public function clientValidator(string|Closure $name): static
    {
        return $this->dga(['clientValidator' => $name]);
    }

    /** @param  array<string,mixed>  $properties */
    public function dga(array $properties): static
    {
        // The callback needs a candidate and the accepted set. Never evaluate it at render time.
        if (isset($properties['validate'])) {
            $this->validate($properties['validate']);
            unset($properties['validate']);
        }

        return $this->applyDgaProperties($properties);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if (in_array($name, ['max', 'caseSensitive', 'allowDuplicates', 'clientValidator', 'chipVariant', 'removeLabel', 'formatAnnouncement'], true)) {
            $this->useTagControl();
            if ($name === 'max') {
                $this->rule(static fn (self $component): string => 'max:'.$component->getDgaProperty('max'));
            }

            return;
        }

        $this->configureFieldProperty($name, $value);
    }

    private function getTagRule(): TagRule
    {
        return new TagRule(
            validate: $this->tagValidator === null ? null : fn (string $tag, array $tags): bool => $this->evaluate($this->tagValidator, compact('tag', 'tags')) === true,
            max: $this->getDgaProperty('max'),
            allowDuplicates: $this->getDgaProperty('allowDuplicates', false),
            caseSensitive: $this->getDgaProperty('caseSensitive', false),
        );
    }

    /** @param  array<array-key,mixed>  $tags */
    #[Exposed, Renderless]
    public function acceptsTag(string $tag, array $tags): bool
    {
        return $this->tagValidator !== null && ! $this->isDisabled() && ! $this->isReadOnly()
            && $this->getTagRule()->accepts(trim($tag), $tags);
    }

    /** @return array<string,mixed> */
    protected function getControlProperties(): array
    {
        $props = $this->getDgaProps();

        return [
            ...$props,
            'validate' => $props['clientValidator'] ?? null,
            'validationKey' => $this->tagValidator === null ? null : $this->getKey(),
            'placeholder' => $this->getPlaceholder(),
            'delimiters' => $props['delimiters'] ?? ($this->getSplitKeys() ?: [',']),
        ];
    }
}
