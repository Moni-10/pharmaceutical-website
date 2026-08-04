<?php
$mmwLocationCities = [
    'Maharashtra' => ['Mumbai', 'Pune', 'Aurangabad', 'Nashik', 'Nagpur', 'Kolhapur', 'Thane', 'Tarapur', 'Boisar', 'Satara'],
    'Telangana' => ['Hyderabad', 'Secunderabad', 'Jeedimetla', 'Balanagar', 'Patancheru', 'Bollaram', 'Pashamylaram', 'Shamirpet', 'Genome Valley', 'Medchal', 'Kompally'],
    'Gujarat' => ['Ahmedabad', 'Vadodara', 'Ankleshwar', 'Bharuch', 'Vapi', 'Surat', 'Rajkot', 'Mehsana', 'Sanand', 'Halol', 'Dahej', 'Gandhinagar'],
    'Himachal Pradesh' => ['Baddi', 'Nalagarh', 'Solan', 'Parwanoo', 'Kala Amb', 'Paonta Sahib'],
    'Uttarakhand' => ['Haridwar', 'Dehradun', 'Roorkee', 'Pantnagar', 'Rudrapur', 'Kashipur'],
    'Karnataka' => ['Bangalore', 'Mysore', 'Mangalore', 'Hubli', 'Dharwad'],
    'Andhra Pradesh' => ['Visakhapatnam', 'Anakapalle', 'Kakinada', 'Nellore', 'Tirupati'],
    'Tamil Nadu' => ['Chennai', 'Hosur', 'Coimbatore', 'Madurai', 'Salem', 'Cuddalore'],
    'Goa' => ['Verna', 'Ponda'],
    'West Bengal' => ['Kolkata', 'Howrah', 'Durgapur', 'Kalyani'],
    'Punjab' => ['Chandigarh', 'Mohali', 'Ludhiana', 'Amritsar', 'Jalandhar', 'Derabassi'],
    'Haryana' => ['Gurgaon', 'Faridabad', 'Sonipat', 'Panipat', 'Ambala', 'Yamunanagar'],
    'Rajasthan' => ['Bhiwadi', 'Neemrana', 'Jaipur', 'Udaipur'],
    'Madhya Pradesh' => ['Indore', 'Pithampur', 'Bhopal', 'Gwalior'],
    'Odisha' => ['Bhubaneswar', 'Cuttack'],
];

$mmwFolderName = basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
$mmwDisplayName = str_replace('_', ' ', $mmwFolderName);
$mmwCurrentState = isset($mmwLocationCities[$mmwDisplayName]) ? $mmwDisplayName : '';

if ($mmwCurrentState === '') {
    foreach ($mmwLocationCities as $mmwState => $mmwCities) {
        if (in_array($mmwDisplayName, $mmwCities, true)) {
            $mmwCurrentState = $mmwState;
            break;
        }
    }
}

if ($mmwCurrentState !== ''):
    $mmwCities = $mmwLocationCities[$mmwCurrentState];
    $mmwStateFolder = str_replace(' ', '_', $mmwCurrentState);
?>
<section class="mmw-location-city-directory" aria-label="Cities served in <?php echo htmlspecialchars($mmwCurrentState, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="auto-container">
        <div class="tractor-wrapper">
            <h2 class="tractor-heading">Cities We Serve in <?php echo htmlspecialchars($mmwCurrentState, ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="tractor-underline"></div>
            <p class="tractor-subtitle">
                Machine supply and support available across
                <strong><?php echo count($mmwCities); ?> industrial cities</strong>
            </p>
            <div class="tractor-card">
                <a class="tractor-state-header" href="../<?php echo rawurlencode($mmwStateFolder); ?>/./">
                    <span class="tractor-state-icon"><?php echo htmlspecialchars(substr($mmwCurrentState, 0, 1), ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="tractor-state-name"><?php echo htmlspecialchars($mmwCurrentState, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
                <div class="tractor-state-body">
                    <div class="tractor-city-grid">
                        <a class="tractor-city-link tractor-view-all" href="../<?php echo rawurlencode($mmwStateFolder); ?>/./">
                            View All Cities <span class="tractor-ext-icon" aria-hidden="true">&nearr;</span>
                        </a>
                        <?php foreach ($mmwCities as $mmwCity):
                            $mmwCityFolder = str_replace(' ', '_', $mmwCity);
                            $mmwIsActive = $mmwDisplayName === $mmwCity;
                        ?>
                        <a class="tractor-city-link<?php echo $mmwIsActive ? ' tractor-city-active' : ''; ?>"
                           href="../<?php echo rawurlencode($mmwCityFolder); ?>/./">
                            <?php echo htmlspecialchars($mmwCity, ENT_QUOTES, 'UTF-8'); ?>
                            <span class="tractor-ext-icon" aria-hidden="true">&nearr;</span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
