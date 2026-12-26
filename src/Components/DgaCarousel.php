<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaCarousel extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'carousel';

    public function index(int|Closure $index): static
    {
        return $this->dga(['index' => $index]);
    }

    public function loop(bool|Closure $condition = true): static
    {
        return $this->dga(['loop' => $condition]);
    }

    public function autoplay(bool|Closure $condition = true): static
    {
        return $this->dga(['autoplay' => $condition]);
    }

    public function autoplayInterval(int|Closure $autoplayInterval): static
    {
        return $this->dga(['autoplayInterval' => $autoplayInterval]);
    }

    public function controls(string|Closure $controls): static
    {
        return $this->dga(['controls' => $controls]);
    }

    public function swipe(bool|Closure $condition = true): static
    {
        return $this->dga(['swipe' => $condition]);
    }

    public function slideGap(int|string|Closure $gap): static
    {
        return $this->dga(['gap' => $gap]);
    }

    public function slideSize(int|string|Closure $slideSize): static
    {
        return $this->dga(['slideSize' => $slideSize]);
    }

    public function arrowPlacement(string|Closure $arrowPlacement): static
    {
        return $this->dga(['arrowPlacement' => $arrowPlacement]);
    }

    public function announce(string|Closure $value): static
    {
        return $this->dga(['announce' => $value]);
    }
}
