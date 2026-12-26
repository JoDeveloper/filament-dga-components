<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

trait StylesNativeRoot
{
    use StylesNativeComponent;

    /** @return array<array-key,mixed> */
    public function getExtraAttributes(): array
    {
        return $this->withDgaAttributes(parent::getExtraAttributes());
    }
}
