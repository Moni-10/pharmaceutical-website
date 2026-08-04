<?php
$mmwHeroSlug = pathinfo(basename($_SERVER['SCRIPT_FILENAME'] ?? ''), PATHINFO_FILENAME);
$mmwHeroProduct = ucwords(str_replace('-', ' ', $mmwHeroSlug));
$mmwHeroProduct = str_ireplace(
    ['Pvc', 'Pvdc', 'Pet', 'Bopp', 'Ldpe', 'Cpp', 'Qr'],
    ['PVC', 'PVDC', 'PET', 'BOPP', 'LDPE', 'CPP', 'QR'],
    $mmwHeroProduct
);
$mmwHeroFolder = basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
$mmwHeroLocation = strcasecmp($mmwHeroFolder, basename(dirname(__DIR__))) === 0
    ? 'India'
    : str_replace('_', ' ', $mmwHeroFolder);
$mmwHeroUrl = $rootPrefix . $mmwHeroSlug . '.php';
$mmwHeroLower = strtolower($mmwHeroProduct);

if (strpos($mmwHeroLower, 'capsule') !== false) {
    $mmwHeroMaterial = 'capsule blister lidding foil, printed medicine foil and compatible pharmaceutical laminates';
    $mmwHeroUse = 'capsule identification, batch-data printing and blister-pack sealing';
} elseif (strpos($mmwHeroLower, 'alu alu') !== false || strpos($mmwHeroLower, 'cold form') !== false) {
    $mmwHeroMaterial = 'Alu Alu cold-form foil, high-barrier laminates and pharmaceutical forming webs';
    $mmwHeroUse = 'high-barrier tablet and capsule packaging';
} elseif (strpos($mmwHeroLower, 'blister') !== false) {
    $mmwHeroMaterial = 'aluminium blister foil, tablet lidding foil and coated pharmaceutical foil';
    $mmwHeroUse = 'tablet and capsule blister-pack production';
} elseif (strpos($mmwHeroLower, 'strip') !== false) {
    $mmwHeroMaterial = 'medicine strip foil, aluminium laminates and heat-sealable pharmaceutical webs';
    $mmwHeroUse = 'strip packs carrying readable medicine and traceability information';
} elseif (
    strpos($mmwHeroLower, 'film') !== false ||
    strpos($mmwHeroLower, 'polypropylene') !== false
) {
    $mmwHeroMaterial = 'PVC, PVDC, PET, BOPP, LDPE, CPP and compatible flexible packaging films';
    $mmwHeroUse = 'pharmaceutical film conversion and flexible-packaging printing';
} else {
    $mmwHeroMaterial = 'aluminium foil, blister foil, medicine foil and compatible packaging substrates';
    $mmwHeroUse = 'printed pharmaceutical rolls used on downstream packaging lines';
}

$mmwHeroLeadVariants = [
    '%1$s is engineered for controlled ink transfer and repeatable registration on %2$s. For production units in %3$s, the configuration can be matched to the required web width, colour sequence, print repeat and drying load.',
    'Designed for %4$s, %1$s combines stable unwinding, balanced impression pressure and clean rewinding. Manufacturers in %3$s can specify the machine around %2$s instead of adapting production to a fixed standard model.',
    'Packaging converters in %3$s use %1$s where readable graphics and consistent roll quality are essential. Its web-control and printing arrangement is developed for %2$s, with practical access for setup, cleaning and routine checks.',
    '%1$s provides a production-focused solution for %4$s in %3$s. Controlled tension and accurate colour placement help protect sensitive webs while maintaining clear medicine names, batch areas, barcodes and registration marks.',
    'For plants handling %2$s, %1$s supports dependable printing from unwind to finished rewind. The machine can be planned for the production speed, substrate behaviour and job-change pattern commonly required by customers in %3$s.',
    '%1$s is built to maintain clean print transfer during both repeat orders and longer manufacturing runs. Its application in %3$s covers %4$s, with machine settings selected according to the coating, thickness and heat sensitivity of %2$s.'
];
$mmwHeroSupportVariants = [
    'Mohindra Mechanical Works reviews the material sample and production target before finalising the machine. Customers receive installation assistance, operator guidance, spare-parts support and a serviceable design intended to reduce avoidable stoppages.',
    'Each project is discussed around actual output requirements, not brochure figures alone. Our engineering team considers reel diameter, tension range, drying demand and operator workflow, followed by commissioning support and practical production training.',
    'The result is a heavy-duty printing system designed for clear output, lower setup wastage and straightforward operation. Technical guidance remains available after dispatch for process settings, preventive maintenance and genuine replacement parts.',
    'Before delivery, operating functions are checked through production trials relevant to the selected configuration. Installation planning, operator training and after-sales assistance help the customer move from machine commissioning to regular commercial output.',
    'Options for automation, inspection, unwind, rewind and colour stations can be selected without adding features that do not serve the production plan. This keeps the machine practical to run while leaving room for future capacity requirements.',
    'Forty-plus years of machine-building experience informs the frame design, drive selection and accessible control layout. The focus remains on stable daily production, maintainable assemblies and responsive technical support over the machine’s working life.'
];

$mmwHeroSeed = (int) sprintf('%u', crc32($mmwHeroSlug . '|' . $mmwHeroLocation));
$mmwHeroLead = $mmwHeroLeadVariants[$mmwHeroSeed % count($mmwHeroLeadVariants)];
$mmwHeroSupport = $mmwHeroSupportVariants[(int) floor($mmwHeroSeed / 7) % count($mmwHeroSupportVariants)];
$mmwHeroArgs = [
    '<a href="' . htmlspecialchars($mmwHeroUrl, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($mmwHeroProduct, ENT_QUOTES, 'UTF-8') . '</a>',
    htmlspecialchars($mmwHeroMaterial, ENT_QUOTES, 'UTF-8'),
    htmlspecialchars($mmwHeroLocation, ENT_QUOTES, 'UTF-8'),
    htmlspecialchars($mmwHeroUse, ENT_QUOTES, 'UTF-8')
];
?>
<div class="mmw-product-hero-copy">
    <p><?php echo vsprintf($mmwHeroLead, array_map(static function ($value) {
        return '<strong>' . $value . '</strong>';
    }, $mmwHeroArgs)); ?></p>
    <p><?php echo $mmwHeroSupport; ?></p>
</div>
