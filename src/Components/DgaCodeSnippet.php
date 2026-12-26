<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaCodeSnippet extends DgaComponent
{
    protected const string COMPONENT = 'code-snippet';

    /** @param array<array-key,mixed>|Closure $languages */
    public function languages(array|Closure $languages): static
    {
        return $this->dga(['languages' => $languages]);
    }

    public function renderCode(Closure $renderer): static
    {
        return $this->dga(['renderCode' => static fn (): Closure => $renderer]);
    }

    public function code(string|Closure $code): static
    {
        return $this->dga(['code' => $code]);
    }

    public function value(string|Closure $value): static
    {
        return $this->dga(['value' => $value]);
    }

    public function lineNumbers(bool|Closure $condition = true): static
    {
        return $this->dga(['lineNumbers' => $condition]);
    }

    public function maxLines(int|Closure $maxLines): static
    {
        return $this->dga(['maxLines' => $maxLines]);
    }

    public function copyLabel(string|Closure $copyLabel): static
    {
        return $this->dga(['copyLabel' => $copyLabel]);
    }

    public function inline(bool|Closure $condition = true): static
    {
        return $this->dga(['inline' => $condition]);
    }

    public function showMoreLabel(string|Closure $showMoreLabel): static
    {
        return $this->dga(['showMoreLabel' => $showMoreLabel]);
    }

    public function showLessLabel(string|Closure $showLessLabel): static
    {
        return $this->dga(['showLessLabel' => $showLessLabel]);
    }
}
