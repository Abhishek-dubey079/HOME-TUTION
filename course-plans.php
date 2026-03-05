<?php include('header.php'); ?>
<?php
require_once('pricing_data.php');
$pricingData = getPricingData();

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';
$option = isset($_GET['option']) ? htmlspecialchars($_GET['option']) : '';

// New params
$wing = isset($_GET['wing']) ? htmlspecialchars($_GET['wing']) : '';
$class = isset($_GET['class']) ? htmlspecialchars($_GET['class']) : '';
$subject = isset($_GET['subject']) ? htmlspecialchars($_GET['subject']) : '';
$location = isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '';

$display_title = "";
$generated_plans = [];

if ($wing && isset($pricingData['wings'][$wing])) {
    $wingInfo = $pricingData['wings'][$wing];
    $display_title = ($class ?: $id);
    if ($wing === 'foreign_language') {
        if (stripos($display_title, 'Language Tutor') === false) {
            $display_title .= " Language Tutor";
        }
    }
    if ($subject) $display_title .= " ($subject)";
    
    $generated_plans = generatePlans($wing, $class, $subject, $location);
} else {
    // Fallback for independent modes
    $display_title = ($type === 'subject') ? "$id ($option)" : $option;
    $generated_plans = [
        ['name' => 'Home Tuition Plan', 'freq' => '3 days a week', 'rate' => 650, 'popular' => true]
    ];
}

$whatsapp_number = '916200030268';

$plans = [];
foreach ($generated_plans as $index => $gp) {
    $color = '#4a148c';
    $gradient = 'linear-gradient(45deg, #4a148c, #7b1fa2)';
    
    if ($index === 0) { // Starter
        $color = '#11BCC3';
        $gradient = 'linear-gradient(45deg, #11BCC3, #3bb2b8)';
    } elseif ($index === 2) { // Intensive
        $color = '#e87130';
        $gradient = 'linear-gradient(45deg, #e87130, #ff9e67)';
    }

    $price_str = isset($gp['rate_str']) ? $gp['rate_str'] : '₹' . $gp['rate'] . '/hr';

    $plans[] = [
        'name' => $gp['name'],
        'price' => $price_str,
        'color' => $color,
        'gradient' => $gradient,
        'features' => [
            'Frequency: ' . $gp['freq'],
            'Dedicated Tutor',
            'Monthly Assessment',
            'Doubt Clearing Sessions',
            'Personalized Study Plan'
        ],
        'popular' => $gp['popular'] ?? false
    ];
}
?>

<style>
    .plans-section {
        padding: 100px 0;
        background: radial-gradient(circle at top right, #fdfdfd, #f1f2f6);
        min-height: 80vh;
    }
    .plan-card {
        background: #fff;
        border-radius: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        display: flex;
        flex-direction: column;
    }
    .plan-card:hover {
        transform: translateY(-20px);
        box-shadow: 0 30px 60px rgba(0,0,0,0.12);
    }
    .popular-tag {
        position: absolute;
        top: 25px;
        right: -35px;
        background: linear-gradient(90deg, #ffc107, #ff9800);
        color: #fff;
        padding: 8px 45px;
        transform: rotate(45deg);
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        z-index: 2;
    }
    .plan-header {
        padding: 50px 30px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .plan-header::before {
        content: "";
        position: absolute;
        width: 200%;
        height: 200%;
        background: rgba(255,255,255,0.1);
        top: -50%;
        left: -50%;
        transform: rotate(30deg);
        transition: all 0.6s ease;
    }
    .plan-card:hover .plan-header::before {
        transform: rotate(50deg) translateY(-20px);
    }
    .plan-name {
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 15px;
        letter-spacing: 1px;
        text-transform: uppercase;
        position: relative;
    }
    .plan-price {
        font-size: 2.8rem;
        font-weight: 900;
        position: relative;
        text-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .plan-body {
        padding: 40px 35px;
        flex-grow: 1;
    }
    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
        font-size: 16px;
        color: #4a4a4a;
        font-weight: 500;
        transition: transform 0.3s ease;
    }
    .plan-card:hover .feature-item {
        transform: translateX(5px);
    }
    .feature-item i {
        margin-right: 15px;
        font-size: 20px;
        opacity: 0.9;
    }
    .plan-footer {
        padding: 0 35px 50px;
        text-align: center;
    }
    .enroll-btn {
        display: inline-block;
        padding: 18px 40px;
        border-radius: 100px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        text-decoration: none !important;
        transition: all 0.4s ease;
        width: 100%;
        font-size: 0.95rem;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .enroll-btn::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: all 0.5s ease;
        z-index: -1;
    }
    .enroll-btn:hover::after {
        left: 100%;
    }
    .enroll-btn:hover {
        transform: scale(1.03);
    }
</style>

<div class="contant-area">
  <header class="inner-header">
    <img src="assets/img/teacher_header.png" class="img-fluid">
    <div class="head-overlay">
      <div class="d-flex justify-content-center align-items-center h-100">
        <h1 class="heading-1"><?php echo $display_title; ?> Plans</h1>
      </div>
    </div>
  </header>
</div>

<section class="plans-section">
    <div class="container">
        <div class="row">
            <?php foreach ($plans as $plan): ?>
                <div class="col-lg-4 mb-4">
                    <div class="plan-card">
                        <?php if (isset($plan['popular'])): ?>
                            <div class="popular-tag">Popular</div>
                        <?php endif; ?>
                        <div class="plan-header" style="background: <?php echo $plan['gradient']; ?>;">
                            <h3 class="plan-name"><?php echo $plan['name']; ?></h3>
                            <div class="plan-price"><?php echo $plan['price']; ?></div>
                        </div>
                        <div class="plan-body">
                            <?php foreach ($plan['features'] as $feature): ?>
                                <div class="feature-item">
                                    <i class="fa fa-check-circle" style="color: <?php echo $plan['color']; ?>;"></i>
                                    <?php echo $feature; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="plan-footer">
                            <?php 
                                $msg = "Hi, I'm interested in " . $display_title . " - " . $plan['name'] . " Plan.";
                                $wa_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($msg);
                            ?>
                            <a href="<?php echo $wa_url; ?>" target="_blank" class="enroll-btn" style="background: <?php echo $plan['color']; ?>; color: #fff; box-shadow: 0 5px 15px <?php echo $plan['color']; ?>44;">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>
