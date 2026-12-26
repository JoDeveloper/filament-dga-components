<?php

declare(strict_types=1);

namespace FilamentDga\Support;

/** SVG geometry translated from @dev-dga/react 1.9.0 Charts (MIT). */
final class ChartPlot
{
    private const array BRAND = [
        'bar' => ['sa-600', 'sa-400', 'gray-200'],
        'line' => ['sa-flag', 'sa-600', 'sa-200'],
        'pie' => ['sa-600', 'sa-400', 'sa-200', 'success-600', 'sa-800', 'sa-flag'],
    ];

    public static function color(string $type, string $palette, int $index, ?string $override): string
    {
        if ($override && preg_match('/^(?:#[a-f\d]{3,8}|[a-z]+|var\(--[\w-]+\)|(?:rgb|hsl)a?\([\d\s%,.\/]+\))$/iD', $override)) {
            return $override;
        }
        $colors = $palette === 'brand' ? self::BRAND[$type] : ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5', 'chart-6'];

        return 'var(--ddga-'.$colors[$index % count($colors)].')';
    }

    /** @return list<float> */
    public static function ticks(float $limit): array
    {
        $limit = $limit > 0 && is_finite($limit) ? $limit : 1.0;
        $power = 10 ** floor(log10($limit / 8));
        $n = $limit / 8 / $power;
        $step = $power * match (true) {
            $n <= 1 => 1, $n <= 2 => 2, $n <= 5 => 5, default => 10
        };

        return array_map(fn (int $i): float => $i * $step, range(0, (int) ceil($limit / $step)));
    }

    /** @param list<array{float,float}> $points */
    public static function line(array $points, bool $smooth): string
    {
        $path = '';
        foreach ($points as $i => [$x,$y]) {
            if ($i === 0 || ! $smooth || count($points) < 3) {
                $path .= ($i === 0 ? 'M' : ' L')."$x $y";

                continue;
            }
            [$ax,$ay] = $points[$i - 1];
            [$bx,$by] = $points[$i - 2] ?? [$ax, $ay];
            [$cx,$cy] = $points[$i + 1] ?? [$x, $y];
            $path .= ' C'.implode(' ', [$ax + ($x - $bx) / 6, $ay + ($y - $by) / 6, $x - ($cx - $ax) / 6, $y - ($cy - $ay) / 6, $x, $y]);
        }

        return $path;
    }
}
