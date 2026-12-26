<?php

declare(strict_types=1);

// Run against the rendered tree so new layouts cannot silently bypass the shell.
$root = dirname(__DIR__) . '/dist';
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$pages = $entries = 0;
foreach ($files as $file) {
    if ($file->getFilename() !== 'index.html' && $file->getFilename() !== '404.html') {
        continue;
    }
    $document = new DOMDocument();
    $document->loadHTMLFile($file->getPathname(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $query = new DOMXPath($document);
    if ($query->query('//body[@data-slot="detent-app"]')->length !== 1) {
        throw new RuntimeException("Missing Detent shell in $file");
    }
    $pages++;
    foreach ($query->query('//*[@data-slot="detent-entry"]') as $entry) {
        $links = $query->query('.//a[@data-slot="detent-entry-link" and @href]', $entry);
        if ($links->length !== 1) {
            throw new RuntimeException("Expected one primary link per entry in $file");
        }
        $href = $links->item(0)->getAttribute('href');
        if ($href === '' || (str_starts_with($href, '/') && !is_file($root . rtrim($href, '/') . '/index.html'))) {
            throw new RuntimeException("Missing entry destination '$href' in $file");
        }
        $entries++;
    }
}
if (!$pages || !$entries) {
    throw new RuntimeException('Build the site before checking Detent.');
}
echo "Checked $pages pages and $entries entries.\n";
