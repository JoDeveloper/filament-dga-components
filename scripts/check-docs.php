<?php

declare(strict_types=1);

use League\CommonMark\GithubFlavoredMarkdownConverter;

require dirname(__DIR__).'/vendor/autoload.php';

$root = dirname(__DIR__);
$renderer = new GithubFlavoredMarkdownConverter;
$anchors = $links = $issues = [];
$blocks = 0;
$files = [...glob("$root/*.md"), ...glob("$root/docs/*.md")];
foreach ($files as $path) {
    $page = basename($path);
    $arabic = str_ends_with($page, '.ar.md');
    // The bilingual components.md and English-only components.en.md share components.ar.md.
    $alternate = preg_replace('/(?:\.(?:ar|en))?\.md$/', $arabic ? '.md' : '.ar.md', $page);
    $switch = $arabic ? 'English' : 'العربية';
    $source = file_get_contents($path);
    $html = $renderer->convert($source)->getContent();
    $doc = new DOMDocument;
    $document = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>'.$html.'</body></html>';
    if (! $doc->loadHTML($document, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
        throw new RuntimeException("Failed to parse $page.");
    }
    $xpath = new DOMXPath($doc);
    if ($doc->getElementsByTagName('h1')->length !== 1) {
        $issues[] = "$page needs one title.";
    }
    $title = $doc->getElementsByTagName('h1')->item(0);
    if ($arabic && (! $title || ! preg_match('/\p{Arabic}/u', $title->textContent)
        || ! $xpath->query('ancestor::*[@dir="rtl" and @lang="ar"]', $title)->length)) {
        $issues[] = "$page needs an Arabic title in an RTL container.";
    }
    $hasSwitch = false;
    foreach ($xpath->query('//a[@href]') as $link) {
        if ($link->getAttribute('href') === $alternate && trim($link->textContent) === $switch) {
            $hasSwitch = true;
            break;
        }
    }
    if (! is_file(dirname($path).'/'.$alternate) || ! $hasSwitch) {
        $issues[] = "$page needs a matching page and language link [$switch]($alternate).";
    }
    if (substr_count($source, '<details>') !== substr_count($source, '</details>')
        || $xpath->query('//details/summary')->length !== substr_count($source, '<details>')) {
        $issues[] = "$page has an invalid disclosure.";
    }
    $code = $xpath->query('//pre/code');
    $blocks += $code->length;
    if (preg_match_all('/^```/m', $source) !== 2 * $code->length) {
        $issues[] = "$page has a broken or unrendered code block.";
    }
    foreach ($code as $block) {
        if (trim($block->textContent) === '' || ! $block->hasAttribute('class')) {
            $issues[] = "$page needs code and a language for each example.";
        }
    }
    foreach ($xpath->query('//*[@id]') as $node) {
        $id = $node->getAttribute('id');
        if (isset($anchors[$path][$id])) {
            $issues[] = "$page has a duplicate anchor #$id.";
        }
        $anchors[$path][$id] = true;
    }
    foreach ($xpath->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6') as $heading) {
        $slug = preg_replace('/[^\p{L}\p{N}\p{M} _-]/u', '', mb_strtolower(trim($heading->textContent)));
        if (! $arabic && preg_match('/\p{Arabic}/u', $heading->textContent)
            && ! $xpath->query('ancestor::details', $heading)->length) {
            $issues[] = "$page needs English headings in the default edition.";
        }
        $anchors[$path][str_replace(' ', '-', $slug)] = true;
    }
    foreach ($xpath->query('//a[@href] | //img[@src]') as $node) {
        $image = $node->localName === 'img';
        $url = $node->getAttribute($image ? 'src' : 'href');
        if ($image && trim((string) $node->getAttribute('alt')) === '') {
            $issues[] = "$page needs alternative text for $url.";
        }
        // Keep development references usable in Composer archives that omit the test suite.
        if (preg_match('~^https://github.com/JoDeveloper/filament-dga-components/(?:blob|tree)/main/(.+)$~', $url, $match)) {
            $links[] = [$root.'/README.md', $match[1]];
        } elseif (! preg_match('~^(https?://|mailto:)~', $url)) {
            $links[] = [$path, $url];
        }
    }
}

foreach ($links as [$path, $url]) {
    [$file, $fragment] = array_pad(explode('#', $url, 2), 2, '');
    $target = $file === '' ? $path : realpath(dirname($path).'/'.rawurldecode($file));
    if ($url === '' || ! $target || ! str_starts_with($target, $root.'/')
        || ($fragment !== '' && str_ends_with($target, '.md') && ! isset($anchors[$target][rawurldecode($fragment)]))) {
        $issues[] = basename($path)." → $url";
    }
}
printf("%d Markdown pages, %d rendered code blocks, %d local links.\n", count($files), $blocks, count($links));
if ($issues) {
    fwrite(STDERR, implode("\n", array_unique($issues))."\n");
    exit(1);
}
