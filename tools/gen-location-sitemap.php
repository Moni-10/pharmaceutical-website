<?php
$base = 'https://www.pharmaceuticalfoilprintingmachine.com';
$root = 'C:\xampp\htdocs\pharmaaa';

$excludeDirs = ['assets', 'icon', 'logs', 'tmp', 'tools', 'blog'];
/*
 * Keep this whitelist aligned with the Products dropdown in header.php.
 * Do not discover products with glob(): support/SEO PHP files must not leak
 * into either the product sitemap or location-product URLs.
 */
$productFiles = [
    'pharmaceutical-blister-foil-printing-machine.php',
    'alu-alu-packaging-foil-printing-machine.php',
    'aluminum-foil-printing-machine-for-pharma.php',
    'medicine-foil-printing-machine.php',
    'blister-foil-printing-machine.php',
    'pharma-packaging-printing-machine.php',
    'pharma-blister-packing-printing-machine.php',
    'pharma-strip-packing-foil-printing-machine.php',
    'capsule-packaging-foil-printing-machine.php',
    'pharmaceutical-aluminum-foil-printing-machine.php',
    'automatic-pharmaceutical-foil-printing-machine.php',
    'high-speed-blister-foil-printing-machine.php',
    'industrial-pharma-foil-printing-machine.php',
    'pvc-film-printing-machine.php',
    'pvdc-coated-film-printing-machine.php',
    'alu-alu-foil-printing-machine.php',
    'cold-form-foil-printing-machine.php',
    'pet-film-printing-machine.php',
    'polyester-film-printing-machine.php',
    'bopp-film-printing-machine.php',
    'ldpe-film-printing-machine.php',
    'polypropylene-printing-machine.php',
    'laminated-foil-printing-machine.php',
    'alu-alu-blister-foil-printing-machine.php',
];

$locations = [];
$dirs = new DirectoryIterator($root);
foreach ($dirs as $item) {
    if (!$item->isDir() || $item->isDot()) continue;
    $d = $item->getFilename();
    if ($d[0] === '.' || in_array($d, $excludeDirs, true)) continue;
    $locations[] = $d;
}
sort($locations);

$missingProducts = array_filter($productFiles, static function ($name) use ($root) {
    return !is_file($root . '/' . $name);
});
if ($missingProducts) {
    fwrite(STDERR, 'Missing header products: ' . implode(', ', $missingProducts) . PHP_EOL);
    exit(1);
}

$lastmod = date('Y-m-d');

$productXml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$productXml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($productFiles as $pf) {
    $productXml .= '    <url><loc>' . $base . '/' . $pf . '</loc><lastmod>' . $lastmod . '</lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>' . "\n";
}
$productXml .= '</urlset>' . "\n";
file_put_contents($root . '/sitemap-products.xml', $productXml);

$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($locations as $dir) {
    $xml .= '    <url><loc>' . $base . '/' . rawurlencode($dir) . '/</loc><lastmod>' . $lastmod . '</lastmod><changefreq>monthly</changefreq><priority>0.7</priority></url>' . "\n";
}

foreach ($locations as $dir) {
    foreach ($productFiles as $pf) {
        $url = $base . '/' . $dir . '/' . $pf;
        $xml .= '    <url><loc>' . $url . '</loc><lastmod>' . $lastmod . '</lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>' . "\n";
    }
}

$xml .= '</urlset>' . "\n";

file_put_contents($root . '/sitemap-locations.xml', $xml);

$total = count($locations) + (count($locations) * count($productFiles));
echo "Done. " . count($productFiles) . " product URLs and $total location URLs generated (" . count($locations) . " location indexes + " . (count($locations) * count($productFiles)) . " location-product pages)\n";
