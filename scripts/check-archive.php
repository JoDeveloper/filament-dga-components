<?php

declare(strict_types=1);

use Symfony\Component\Process\Process;

require dirname(__DIR__).'/vendor/autoload.php';

$root = dirname(__DIR__);
$git = static fn (string ...$args): string => (new Process(['git', '-c', 'core.fsmonitor=false', ...$args], $root))->mustRun()->getOutput();
$expected = [];
foreach (explode("\0", $git('ls-files', '-z')) as $path) {
    if (preg_match('~^(?:src/|config/|resources/(?:lang|views)/|dist/|licenses/|docs/|(?:composer\.json|LICENSE|(?:README|CHANGELOG|CONTRIBUTING|SECURITY)(?:\.ar)?\.md)$)~', $path)) {
        $expected[$path] = hash_file('sha256', $root.'/'.$path);
    }
}
$required = [
    'composer.json', 'LICENSE', 'SECURITY.md', 'src/FilamentDgaServiceProvider.php',
    'docs/components.md', 'docs/components.en.md', 'docs/components.ar.md',
    'dist/filament-dga.css', 'dist/filament-dga-panel.css', 'dist/filament-dga-panel.js', 'dist/filament-dga.js',
    'licenses/dev-dga-packages.txt', 'licenses/dev-dga-hub.txt',
    'licenses/ibm-plex-mono.txt', 'licenses/ibm-plex-sans-arabic.txt',
];
$catalog = json_decode(file_get_contents($root.'/resources/catalog.json'), true, flags: JSON_THROW_ON_ERROR);
foreach ($catalog as $slug => $component) {
    $name = $component['name'] === 'DgaProvider' ? 'DgaProvider' : 'Dga'.$component['name'];
    $required[] = "src/Components/$name.php";
    $required[] = "resources/views/components/$slug.blade.php";
}
if ($missing = array_diff($required, array_keys($expected))) {
    throw new RuntimeException('Missing required files: '.implode(', ', $missing));
}
$file = $argv[1] ?? tempnam(sys_get_temp_dir(), 'dga-');
$zip = new ZipArchive;
try {
    if (! isset($argv[1])) {
        $git('archive', '--format=zip', '--output='.$file, 'HEAD');
    }
    if ($zip->open($file, ZipArchive::RDONLY) !== true) {
        throw new RuntimeException('Cannot read the distribution ZIP.');
    }
    $prefix = '';
    if ($zip->locateName('composer.json') === false) {
        $first = $zip->getNameIndex(0);
        if (! preg_match('~^([a-zA-Z0-9_-][a-zA-Z0-9._-]*/)~', $first, $match)) {
            throw new RuntimeException('Expected one package directory.');
        }
        $prefix = $match[1];
    }
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $entry = $zip->getNameIndex($i);
        if (! str_starts_with($entry, $prefix) || str_contains($entry, '..') || str_contains($entry, '\\')) {
            throw new RuntimeException("Unexpected archive path: $entry");
        }
        if (str_ends_with($entry, '/')) {
            continue;
        }
        $path = substr($entry, strlen($prefix));
        if (! isset($expected[$path])) {
            throw new RuntimeException("Unexpected or duplicate file: $path");
        }
        if ($zip->statIndex($i)['size'] !== filesize($root.'/'.$path)
            || ! hash_equals($expected[$path], hash('sha256', $zip->getFromIndex($i)))) {
            throw new RuntimeException("File differs from checkout: $path");
        }
        unset($expected[$path]);
    }
    if ($expected) {
        throw new RuntimeException('Missing from archive: '.implode(', ', array_keys($expected)));
    }
    $zip->close();
    echo count($catalog)." components verified. Distribution files and hashes match.\n";
} finally {
    if (! isset($argv[1]) && is_file($file)) {
        unlink($file);
    }
}
