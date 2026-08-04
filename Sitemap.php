<?php
$pageTitle = 'Sitemap | Pharmaceutical Foil Printing Machines';
$pageDescription = 'Browse the complete Mohindra Mechanical Works website sitemap, including company, product, location and policy pages.';
$pageKeywords = 'pharmaceutical foil printing machine sitemap, Mohindra Mechanical Works sitemap';
include('header.php');

$productPages = [
    'alu-alu-blister-foil-printing-machine.php' => 'Alu Alu Blister Foil Printing Machine',
    'alu-alu-foil-printing-machine.php' => 'Alu Alu Foil Printing Machine',
    'alu-alu-packaging-foil-printing-machine.php' => 'Alu Alu Packaging Foil Printing Machine',
    'aluminum-foil-printing-machine-for-pharma.php' => 'Aluminum Foil Printing Machine For Pharma',
    'aluminum-foil-printing-machine.php' => 'Aluminum Foil Printing Machine',
    'automatic-pharmaceutical-foil-printing-machine.php' => 'Automatic Pharmaceutical Foil Printing Machine',
    'blister-foil-printing-machine.php' => 'Blister Foil Printing Machine',
    'capsule-packaging-foil-printing-machine.php' => 'Capsule Packaging Foil Printing Machine',
    'cold-form-foil-printing-machine.php' => 'Cold Form Foil Printing Machine',
    'high-speed-blister-foil-printing-machine.php' => 'High Speed Blister Foil Printing Machine',
    'industrial-pharma-foil-printing-machine.php' => 'Industrial Pharma Foil Printing Machine',
    'laminated-foil-printing-machine.php' => 'Laminated Foil Printing Machine',
    'medicine-foil-printing-machine.php' => 'Medicine Foil Printing Machine',
    'pharma-blister-packing-printing-machine.php' => 'Pharma Blister Packing Printing Machine',
    'pharma-packaging-printing-machine.php' => 'Pharma Packaging Printing Machine',
    'pharma-strip-packing-foil-printing-machine.php' => 'Pharma Strip Packing Foil Printing Machine',
    'pharmaceutical-aluminum-foil-printing-machine.php' => 'Pharmaceutical Aluminum Foil Printing Machine',
    'pharmaceutical-blister-foil-printing-machine.php' => 'Pharmaceutical Blister Foil Printing Machine',
    'pharmaceutical-foil-printing-machines.php' => 'Pharmaceutical Foil Printing Machines'
];

$filmPages = [
    'bopp-film-printing-machine.php' => 'BOPP Film Printing Machine',
    'ldpe-film-printing-machine.php' => 'LDPE Film Printing Machine',
    'pet-film-printing-machine.php' => 'PET Film Printing Machine',
    'polyester-film-printing-machine.php' => 'Polyester Film Printing Machine',
    'polypropylene-printing-machine.php' => 'Polypropylene Printing Machine',
    'pvc-film-printing-machine.php' => 'PVC Film Printing Machine',
    'pvdc-coated-film-printing-machine.php' => 'PVDC Coated Film Printing Machine'
];

$infoPages = [
    'what-is-pharmaceutical-foil-printing-machine.php' => 'What is a Pharmaceutical Foil Printing Machine?',
    'who-needs-pharma-foil-printing-machine.php' => 'Who Needs a Pharma Foil Printing Machine?',
    'why-choose-pharma-foil-printing-machine.php' => 'Why Choose Our Pharma Foil Printing Machine?',
    'pharma-foil-printing-machine-enquiry.php' => 'Pharma Foil Printing Machine Enquiry',
    'pharma-foil-printing-machine-faq.php' => 'Pharma Foil Printing Machine FAQ',
    'pharma-foil-printing-machine-features.php' => 'Pharma Foil Printing Machine Features',
    'pharma-foil-printing-machine-specifications.php' => 'Pharma Foil Printing Machine Specifications',
    'pharma-packaging-materials.php' => 'Pharma Packaging Materials'
];

$guidePages = [
    'alu-alu-foil-printing-machine-guide.php' => 'Alu Alu Foil Printing Machine Guide',
    'alu-alu-foil-printing-process.php' => 'Alu Alu Foil Printing Process',
    'blister-foil-printing-machine-guide.php' => 'Blister Foil Printing Machine Guide',
    'blister-foil-printing-process.php' => 'Blister Foil Printing Process',
    'strip-foil-printing-machine-guide.php' => 'Strip Foil Printing Machine Guide',
    'strip-foil-printing-process.php' => 'Strip Foil Printing Process'
];

$excludedDirectories = ['assets', 'icon', 'logs', 'tmp', 'tools'];
$locations = [];
foreach (new DirectoryIterator(__DIR__) as $item) {
    if (!$item->isDir() || $item->isDot()) {
        continue;
    }
    $directory = $item->getFilename();
    if ($directory[0] === '.' || in_array($directory, $excludedDirectories, true)) {
        continue;
    }
    $locations[$directory] = str_replace('_', ' ', $directory);
}
natcasesort($locations);
?>

<section class="mmw-sitemap-hero" aria-label="Sitemap banner">
    <div class="auto-container">
        <h1>Sitemap</h1>
    </div>
</section>

<nav class="mmw-sitemap-breadcrumb" aria-label="Breadcrumb">
    <div class="mmw-sitemap-wrap">
        <a href="./">Home</a><span>/</span><strong>Sitemap</strong>
    </div>
</nav>

<main class="mmw-sitemap-page">
    <div class="mmw-sitemap-wrap">
        <h2>Sitemap</h2>

        <ul class="mmw-sitemap-tree">
            <li><a href="./">Home</a></li>
            <li>
                <a href="about.php">Company Profile</a>
                <ul>
                    <li><a href="about.php">About Mohindra Mechanical Works</a></li>
                    <li><a href="exhibition.php">Exhibition</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </li>
            <li>
                <a href="products.php">Pharmaceutical Foil Printing Machines</a>
                <ul>
                    <?php foreach ($productPages as $url => $label): ?>
                        <li><a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li>
                <a href="products.php">Film Printing Machines</a>
                <ul>
                    <?php foreach ($filmPages as $url => $label): ?>
                        <li><a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li>
                <a href="blog.php">Blog</a>
            </li>
            <li>
                <span>Guides &amp; Processes</span>
                <ul>
                    <?php foreach ($guidePages as $url => $label): ?>
                        <li><a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li>
                <span>Information</span>
                <ul>
                    <?php foreach ($infoPages as $url => $label): ?>
                        <li><a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li>
                <a href="marketare.php">Supply Locations</a>
                <ul class="mmw-sitemap-locations">
                    <?php foreach ($locations as $directory => $label): ?>
                        <li><a href="<?php echo rawurlencode($directory); ?>/./"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li>
                <span>Policies</span>
                <ul>
                    <li><a href="Privacy-Policy.php">Privacy Policy</a></li>
                    <li><a href="Terms-Conditions.php">Terms &amp; Conditions</a></li>
                    <li><a href="Disclaimer.php">Disclaimer</a></li>
                </ul>
            </li>
        </ul>
    </div>
</main>

<?php include('footer.php'); ?>