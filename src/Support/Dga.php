<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;

final class Dga
{
    public const PACKAGE = 'filament-dga/filament-dga-components';

    public static function id(?string $id = null): string
    {
        return filled($id) ? $id : 'dga-'.Str::ulid();
    }

    /** Allow ordinary links and local paths, excluding script and protocol-relative URLs. */
    public static function url(?string $url): string
    {
        $url = trim((string) $url);

        if ($url === '' || str_starts_with($url, '//') || preg_match('/[\x00-\x1f\x7f\\\\]/', $url)) {
            return '#';
        }

        if (preg_match('~^(?:https?://|mailto:|tel:)~i', $url)) {
            return $url;
        }

        return preg_match('~^[^/?#]*:~', $url) ? '#' : $url;
    }

    /**
     * @param  array<int|string,string>  $palette
     */
    public static function brandVariables(array $palette): string
    {
        $variables = '';
        foreach ($palette as $step => $color) {
            if (! preg_match('/^(?:25|50|[1-9]00|950|foreground)$/D', (string) $step)
                || ! preg_match('/^#(?:[\da-f]{3}|[\da-f]{6})$/iD', $color)) {
                throw new InvalidArgumentException('Use hexadecimal colors keyed by a DGA brand step or foreground.');
            }
            $variables .= "--dga-brand-{$step}:{$color};";
        }

        return $variables;
    }
}
