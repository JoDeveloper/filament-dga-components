<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Forms\Components\FileUpload;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;
use InvalidArgumentException;
use Symfony\Component\Mime\MimeTypes;

class DgaFileUpload extends FileUpload
{
    use HasDgaSize;
    use StylesNativeField {
        configureDgaProperty as private configureFieldProperty;
    }

    protected const string COMPONENT = 'file-upload';

    public function accept(string|Closure $types): static
    {
        return $this->acceptedFileTypes(static function (self $component) use ($types): array {
            $accepted = [];
            foreach (explode(',', $component->evaluate($types)) as $type) {
                $type = strtolower(trim($type));
                if (str_contains($type, '/')) {
                    $accepted[] = $type;

                    continue;
                }

                $mime = MimeTypes::getDefault()->getMimeTypes(ltrim($type, '.'));
                if (! $mime) {
                    throw new InvalidArgumentException("Unknown file type [{$type}]. Use an explicit MIME type.");
                }
                array_push($accepted, ...$mime);
            }

            return array_values(array_unique($accepted));
        });
    }

    public function maxBytes(int|Closure $bytes): static
    {
        // FilePond takes whole KiB. Enforce the exact byte boundary in Laravel as well.
        return $this->maxSize(static fn (self $component): int => (int) ceil($component->evaluate($bytes) / 1024))
            ->rule(static fn (self $component): string => 'max:'.($component->evaluate($bytes) / 1024));
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        match ($name) {
            'accept' => $this->accept($value),
            'maxSize' => $this->maxBytes($value),
            default => $this->configureFieldProperty($name, $value),
        };
    }
}
