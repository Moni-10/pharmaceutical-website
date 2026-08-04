<?php
if (!isset($rootPrefix)) {
    $rootPrefix = '';
}
$currentProductFile = isset($currentPage) ? $currentPage : 'pharmaceutical-blister-foil-printing-machine.php';

$states = [
    'Maharashtra' => ['Mumbai', 'Pune', 'Aurangabad', 'Nashik', 'Nagpur', 'Kolhapur', 'Thane', 'Tarapur', 'Boisar', 'Satara'],
    'Telangana' => ['Hyderabad', 'Secunderabad', 'Jeedimetla', 'Balanagar', 'Patancheru', 'Bollaram', 'Pashamylaram', 'Shamirpet', 'Genome_Valley', 'Medchal', 'Kompally'],
    'Gujarat' => ['Ahmedabad', 'Vadodara', 'Ankleshwar', 'Bharuch', 'Vapi', 'Surat', 'Rajkot', 'Mehsana', 'Sanand', 'Halol', 'Dahej', 'Gandhinagar'],
    'Himachal Pradesh' => ['Baddi', 'Nalagarh', 'Solan', 'Parwanoo', 'Kala_Amb', 'Paonta_Sahib'],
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
$defaultState = 'Gujarat';
function tractor_state_icon($name) {
    $parts = explode(' ', $name);
    return substr($parts[0], 0, 1);
}

function tractor_path_segment($name) {
    return str_replace(' ', '_', $name);
}
?>
<div class="tractor-wrapper">
    <h3 class="tractor-heading">We Served Cities</h3>
    <div class="tractor-underline"></div>
    <div class="tractor-card">
        <?php foreach ($states as $state => $cities): ?>
        <div class="tractor-state<?php echo $state === $defaultState ? ' active' : ''; ?>"<?php echo $state === $defaultState ? ' data-default="true"' : ''; ?>>
            <button class="tractor-state-btn" type="button">
                <span class="tractor-state-icon"><?php echo htmlspecialchars(tractor_state_icon($state)); ?></span>
                <span class="tractor-state-name"><?php echo htmlspecialchars($state); ?></span>
                <span class="tractor-state-arrow">
                    <svg width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1l5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </span>
            </button>
            <div class="tractor-state-body">
                <div class="tractor-city-grid">
                    <a class="tractor-city-link" href="<?php echo $rootPrefix . tractor_path_segment($state) . '/' . $currentProductFile; ?>">
                        View All
                        <span class="tractor-ext-icon">
                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none"><path d="M1 10L10 1M10 1H4M10 1V7" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                    <?php foreach ($cities as $city): ?>
                    <a class="tractor-city-link" href="<?php echo $rootPrefix . $city . '/' . $currentProductFile; ?>">
                        <?php echo htmlspecialchars(str_replace('_', ' ', $city)); ?>
                        <span class="tractor-ext-icon">
                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none"><path d="M1 10L10 1M10 1H4M10 1V7" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
