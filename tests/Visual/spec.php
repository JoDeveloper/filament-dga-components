<?php

declare(strict_types=1);
use Workbench\Examples;

require __DIR__.'/../../vendor/autoload.php';
$lang = $argv[1];
$catalog = Examples::catalog();
$base = __DIR__.'/../../resources/lang/'.$lang.'/';
$spec = ['labels' => (require $base.'ui.php') + (require $base.'nav.php')];
foreach ($catalog as $slug => $meta) {
    $spec['props'][$slug] = Examples::props($slug, $lang === 'ar');
    $spec['names'][$slug] = $meta['name'];
}
echo json_encode($spec, JSON_THROW_ON_ERROR);
