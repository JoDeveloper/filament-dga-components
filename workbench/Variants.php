<?php

declare(strict_types=1);

namespace Workbench;

use RuntimeException;

/** The offline demo and the Markdown reference share the same localized examples. */
final class Variants
{
    private static function definitions(bool $ar): array
    {
        static $cache = [];

        if (isset($cache[$ar])) {
            return $cache[$ar];
        }

        $definitions = [];
        foreach (['actions', 'inputs', 'display', 'navigation', 'shell'] as $group) {
            $rows = (static function (string $group, bool $ar): array {
                return require __DIR__."/demo/variants/$group.php";
            })($group, $ar);
            if (array_intersect_key($rows, $definitions)) {
                throw new RuntimeException("Duplicate component in $group");
            }
            $definitions += $rows;
        }

        $catalog = Examples::catalog();
        $diff = array_diff_key($catalog, $definitions) + array_diff_key($definitions, $catalog);
        if ($diff) {
            throw new RuntimeException('Variant inventory mismatch for '.implode(', ', array_keys($diff)));
        }

        return $cache[$ar] = $definitions;
    }

    /** @return array<string, array{component: string, label: string, changes: array, props: array}> */
    public static function for(string $slug, bool $ar): array
    {
        $base = Examples::props($slug, $ar);
        $variants = [];
        foreach (self::definitions($ar)[$slug] as $id => $row) {
            [$english, $arabic, $changes] = $row;
            $component = $row[3] ?? $slug;
            if ($id === 'default' || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', (string) $id)
                || ! trim($english) || ! trim($arabic) || ! $changes) {
                throw new RuntimeException("Invalid variant $slug/$id");
            }
            // A null override removes a sample value, restoring the component's own default.
            $props = array_filter(array_replace($component === $slug ? $base : [], $changes), static fn ($value) => $value !== null);
            $variants[$id] = ['component' => $component, 'label' => $ar ? $arabic : $english, 'changes' => $changes, 'props' => $props];
        }

        return $variants;
    }

    public static function url(string $slug, bool $ar, string $id = 'default'): string
    {
        return 'https://jodeveloper.github.io/filament-dga-components/#'.($ar ? 'ar/' : '').$slug.($id === 'default' ? '' : '/'.$id);
    }
}
