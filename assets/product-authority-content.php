<?php
$mmwProductSlug = pathinfo(basename($_SERVER['SCRIPT_FILENAME'] ?? ''), PATHINFO_FILENAME);
$mmwProductName = ucwords(str_replace('-', ' ', $mmwProductSlug));
$mmwProductName = str_ireplace(
    ['Pvc', 'Pvdc', 'Pet', 'Bopp', 'Ldpe', 'Cpp', 'Qr'],
    ['PVC', 'PVDC', 'PET', 'BOPP', 'LDPE', 'CPP', 'QR'],
    $mmwProductName
);
$mmwProductFolder = basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
$mmwLocation = strcasecmp($mmwProductFolder, basename(dirname(__DIR__))) === 0
    ? 'India'
    : str_replace('_', ' ', $mmwProductFolder);
$mmwLowerProduct = strtolower($mmwProductName);

if (strpos($mmwLowerProduct, 'capsule') !== false) {
    $mmwMaterials = 'capsule blister foil, medicine lidding foil and compatible pharmaceutical laminates';
    $mmwApplication = 'capsule identification and blister-sealing production';
} elseif (strpos($mmwLowerProduct, 'alu alu') !== false || strpos($mmwLowerProduct, 'cold form') !== false) {
    $mmwMaterials = 'Alu Alu cold-form foil, high-barrier laminates and coated pharmaceutical webs';
    $mmwApplication = 'high-barrier tablet and capsule packaging';
} elseif (strpos($mmwLowerProduct, 'blister') !== false) {
    $mmwMaterials = 'aluminium blister foil, tablet lidding foil and heat-sealable pharmaceutical foil';
    $mmwApplication = 'printed blister lidding for tablet and capsule packs';
} elseif (strpos($mmwLowerProduct, 'strip') !== false) {
    $mmwMaterials = 'medicine strip foil, aluminium laminates and heat-sealable strip-pack webs';
    $mmwApplication = 'medicine strip-pack printing';
} elseif (strpos($mmwLowerProduct, 'film') !== false || strpos($mmwLowerProduct, 'polypropylene') !== false) {
    $mmwMaterials = 'PVC, PVDC, PET, polyester, BOPP, LDPE, CPP and compatible flexible films';
    $mmwApplication = 'pharmaceutical film conversion and flexible-packaging production';
} else {
    $mmwMaterials = 'aluminium foil, blister foil, strip foil, medicine foil and compatible pharmaceutical laminates';
    $mmwApplication = 'blister packs, strip packs and printed medicine-foil production';
}

if (!function_exists('mmw_product_text')) {
    function mmw_product_text($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$mmwAuthoritySeed = (int) sprintf('%u', crc32($mmwProductSlug . '|' . $mmwLocation));
$mmwIntroVariants = [
    'At <strong>Mohindra Mechanical Works</strong>, we build <strong>%1$s</strong> for converters serving %2$s. The machine handles %3$s through coordinated unwinding, impression control, drying and rewinding. This integrated web path helps retain readable graphics and stable roll formation during %4$s.',
    '<strong>%1$s</strong> is manufactured by <strong>Mohindra Mechanical Works</strong> for packaging operations in %2$s that need repeatable print position and practical daily operation. Its rigid construction supports %3$s, while adjustable process controls help operators respond to changes in coating, thickness and reel condition.',
    'Production requirements for %4$s vary by substrate and job length. For customers in %2$s, <strong>Mohindra Mechanical Works</strong> configures each <strong>%1$s</strong> around the behaviour of %3$s, giving the operator useful control over tension, ink transfer, drying and finished-reel quality.',
    '<strong>Mohindra Mechanical Works</strong> supplies <strong>%1$s</strong> solutions for growing packaging plants in %2$s. The engineering focus is clean printing on %3$s, controlled material travel and maintainable machine assemblies—important factors when %4$s must run consistently across repeat orders.',
    'A reliable <strong>%1$s</strong> must protect the substrate as carefully as it transfers the artwork. Our machines for %2$s combine a stable web path, balanced impression and suitable drying for %3$s, supporting efficient %4$s with less setup material and fewer unnecessary adjustments.'
];
$mmwProcessVariants = [
    'Before the build is released, our engineers review working width, reel diameter, print repeat, colour sequence, ink system and target speed. That review creates a machine specification linked to actual production rather than a generic catalogue arrangement.',
    'Material samples and intended artwork can be considered during project discussion. This helps establish suitable tension, roller contact and drying conditions before commissioning and gives the production team a more useful starting point for commercial jobs.',
    'The control layout is planned for clear operator access during setup, running and cleaning. Combined with a serviceable drive arrangement, this supports faster routine checks and helps maintenance teams address wear items without disrupting unrelated assemblies.',
    'Short repeat jobs and extended runs place different demands on printing equipment. The selected configuration balances changeover access with web stability so the same machine can handle planned product variety without compromising repeatability.',
    'Print quality is influenced by substrate flatness, coating, ink behaviour, tension and heat exposure. Treating these as one production system helps achieve sharper text, dependable registration and neatly rewound rolls ready for downstream packaging.'
];
$mmwManufacturerVariants = [
    'As a <strong>%1$s manufacturer in %2$s</strong>, Mohindra Mechanical Works develops the frame, web path and controls around the customer’s material and output target. Stable unwind tension, aligned rollers and controlled impression pressure support consistent ink transfer on %3$s. Machine access is also considered so setup, cleaning and preventive maintenance remain practical for the production team.',
    'Manufacturing a dependable <strong>%1$s</strong> starts with the web specification. For projects serving %2$s, we assess reel size, substrate thickness, repeat length, colour stations and drying demand before final engineering. This product-led approach is especially important for %3$s, where excessive tension or heat can affect both print quality and roll condition.',
    'Mohindra Mechanical Works brings more than forty years of engineering experience to every <strong>%1$s manufactured for %2$s</strong>. Components are selected for continuous industrial duty, while balanced web movement and accessible adjustment points help operators maintain clear print during %4$s. Each configuration is checked against the agreed production requirement before dispatch.',
    'Customers looking for a <strong>%1$s manufacturer in %2$s</strong> receive a machine planned for usable output, not simply maximum stated speed. Drive response, drying capacity, rewind quality and registration control are matched so %3$s can move through the press without avoidable wrinkles, wandering or inconsistent impression.'
];
$mmwSupplierVariants = [
    'As a <strong>%1$s supplier in %2$s</strong>, we support machine selection, site preparation, installation and initial production trials. Operators receive guidance on web threading, tension, registration and routine care. Genuine spare parts and technical assistance remain available after handover, helping the plant establish reliable %4$s.',
    'Supply support for %2$s begins before dispatch. Foundation needs, electrical planning, material availability and operator readiness are discussed so the <strong>%1$s</strong> can be commissioned efficiently. After installation, our team explains process settings for %3$s and provides a practical maintenance schedule for long-term use.',
    'Mohindra Mechanical Works supplies <strong>%1$s</strong> projects to manufacturers and packaging converters in %2$s with coordinated delivery and commissioning assistance. Trial settings are established around the selected substrate, and the customer’s team is trained to manage routine changeovers, quality observations and first-level troubleshooting.',
    'Plants in %2$s can order a <strong>%1$s</strong> with working width, colour units, unwind, rewind, drying and automation selected for their planned jobs. Our role as supplier continues through installation guidance, operator training, spare-parts availability and responsive after-sales communication.'
];
$mmwExporterVariants = [
    'For domestic and international supply, every <strong>%1$s</strong> is checked through relevant operating trials before packing. Export documentation, machine protection and configuration records are prepared for the destination. This disciplined dispatch process gives converters handling %3$s a clearer route from delivery to commissioning and regular production.',
    'As an exporter of <strong>%1$s</strong>, Mohindra Mechanical Works coordinates protective packing, documentation and remote technical guidance for overseas installations. The machine’s accessible controls and serviceable assemblies are intended to support customers beyond %2$s as they produce %4$s for regulated packaging markets.',
    'Export projects require more than a robust machine. We plan packing, utility information, installation sequence and operator guidance alongside the <strong>%1$s</strong>. Customers receive configuration-specific support for %3$s, plus access to genuine replacement parts and technical assistance after commissioning.',
    'Machines destined for wider markets are inspected for function, web movement and agreed production features before dispatch. With heavy-duty construction and an operator-focused control arrangement, the <strong>%1$s</strong> provides a maintainable platform for %4$s in domestic as well as export-oriented plants.'
];

$mmwProductUrl = $rootPrefix . $mmwProductSlug . '.php';
$mmwAuthorityArgs = [
    '<a href="' . htmlspecialchars($mmwProductUrl, ENT_QUOTES, 'UTF-8') . '">' . mmw_product_text($mmwProductName) . '</a>',
    mmw_product_text($mmwLocation),
    mmw_product_text($mmwMaterials),
    mmw_product_text($mmwApplication)
];
$mmwPick = static function (array $variants, int $offset) use ($mmwAuthoritySeed) {
    return $variants[($mmwAuthoritySeed + $offset) % count($variants)];
};
?>
<section class="mmw-product-authority-content" aria-label="<?php echo mmw_product_text($mmwProductName); ?> information">
    <div class="mmw-authority-intro">
        <span class="mmw-section-kicker">Printing Machine Expertise</span>
        <h3><?php echo mmw_product_text($mmwProductName); ?></h3>
        <p><?php echo vsprintf($mmwPick($mmwIntroVariants, 0), $mmwAuthorityArgs); ?></p>
        <p><?php echo $mmwPick($mmwProcessVariants, 2); ?></p>
    </div>
    <div class="mmw-authority-grid">
        <article>
            <h3><?php echo mmw_product_text($mmwProductName); ?> Manufacturer in <?php echo mmw_product_text($mmwLocation); ?></h3>
            <p><?php echo vsprintf($mmwPick($mmwManufacturerVariants, 1), $mmwAuthorityArgs); ?></p>
        </article>
        <article>
            <h3><?php echo mmw_product_text($mmwProductName); ?> Supplier in <?php echo mmw_product_text($mmwLocation); ?></h3>
            <p><?php echo vsprintf($mmwPick($mmwSupplierVariants, 2), $mmwAuthorityArgs); ?></p>
        </article>
        <article>
            <h3><?php echo mmw_product_text($mmwProductName); ?> Exporter in <?php echo mmw_product_text($mmwLocation); ?></h3>
            <p><?php echo vsprintf($mmwPick($mmwExporterVariants, 3), $mmwAuthorityArgs); ?></p>
        </article>
    </div>
</section>
