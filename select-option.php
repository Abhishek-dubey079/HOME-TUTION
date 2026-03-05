<?php include('header.php'); ?>
<?php
require_once('pricing_data.php');
$pricingData = getPricingData();

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';
$wing = isset($_GET['wing']) ? htmlspecialchars($_GET['wing']) : '';
$class = isset($_GET['class']) ? htmlspecialchars($_GET['class']) : '';
$subject = isset($_GET['subject']) ? htmlspecialchars($_GET['subject']) : '';
$location = isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '';

$title = "Select Option";
$options = [];
$next_url = "";
$examLogos = [
    'JEE' => 'jee.png',
    'JEE Mains' => 'jee.png',
    'JEE Advanced' => 'jee.png',
    'NEET' => 'neet.png',
    'CUET' => 'cuet.png',
    'NDA' => 'nda.png',
    'CLAT' => 'clat.png'
];

if ($type === 'wing') {
    $title = "Select School Wing";
    foreach ($pricingData['wings'] as $key => $w) {
        $options[] = ['label' => $w['label'], 'value' => $key];
    }
    $next_url = "select-option.php?type=class&wing=";
} elseif ($type === 'class') {
    $title = "Select Class";
    $wingData = $pricingData['wings'][$wing];
    foreach ($wingData['classes'] as $key => $val) {
        $options[] = ['label' => $val, 'value' => $key];
    }
    
    if ($wing === 'pre_primary') {
        $next_url = "select-option.php?type=location&wing=$wing&class=";
    } elseif ($wing === 'primary') {
        $next_url = "select-option.php?type=subject&wing=$wing&class=";
    } else { // secondary / senior secondary
        $next_url = "select-option.php?type=subject&wing=$wing&class=";
    }
} elseif ($type === 'subject') {
    $title = "Select Subject/Option";
    if ($wing === 'primary') {
        foreach ($pricingData['wings'][$wing]['options'] as $key => $val) {
            $options[] = ['label' => $key, 'value' => $key];
        }
    } elseif ($wing === 'secondary') {
        foreach ($pricingData['wings'][$wing]['subjects'] as $key => $val) {
            $options[] = ['label' => $key, 'value' => $key];
        }
    } elseif ($wing === 'senior_secondary') {
        foreach ($pricingData['wings'][$wing]['subjects'] as $key => $val) {
            $options[] = ['label' => $key, 'value' => $key];
        }
    } else {
        // Fallback for independent subject selection
        $title = "Select Class Range for " . $id;
        $options = [
            ['label' => 'LKG – UKG', 'value' => 'LKG-UKG', 'wing' => 'pre_primary'],
            ['label' => 'Class 1 – 5', 'value' => 'Class-1-5', 'wing' => 'primary'],
            ['label' => 'Class 6 – 10', 'value' => 'Class-6-10', 'wing' => 'secondary'],
            ['label' => 'Class 11 – 12', 'value' => 'Class-11-12', 'wing' => 'senior_secondary']
        ];
        // We will need to map these to wings for backward compatibility
    }
    $next_url = "select-option.php?type=location&wing=$wing&class=" . urlencode($class) . "&subject=";
} elseif ($type === 'location') {
    $title = "Select Your Location";
    foreach ($pricingData['locations'] as $key => $label) {
        $options[] = ['label' => $label, 'value' => $key];
    }
    $next_url = "course-plans.php?wing=$wing&class=" . urlencode($class) . "&subject=" . urlencode($subject) . "&location=";
} elseif ($type === 'entrance_exam') {
    $title = "Select Entrance Exam";
    $wing = 'entrance_exam';
    $options = [
        ['label' => 'JEE Mains', 'value' => 'JEE Mains'],
        ['label' => 'JEE Advanced', 'value' => 'JEE Advanced'],
        ['label' => 'NEET', 'value' => 'NEET']
    ];
    $next_url = "course-plans.php?wing=entrance_exam&class=";
} elseif ($type === 'foreign_language') {
    $title = "Select Foreign Language";
    $options = [
        ['label' => 'English', 'value' => 'English'],
        ['label' => 'French', 'value' => 'French'],
        ['label' => 'German', 'value' => 'German'],
        ['label' => 'Spanish', 'value' => 'Spanish'],
        ['label' => 'Japanese', 'value' => 'Japanese'],
        ['label' => 'Korean', 'value' => 'Korean'],
        ['label' => 'Arabic', 'value' => 'Arabic'],
        ['label' => 'Italian', 'value' => 'Italian'],
        ['label' => 'Mandarin', 'value' => 'Mandarin'],
        ['label' => 'Other Foreign Language', 'value' => 'Other_Foreign_Language']
    ];
    // Map individual options to their target
    foreach($options as &$opt) {
        if ($opt['value'] !== 'Other_Foreign_Language') {
            $opt['url'] = "course-plans.php?wing=foreign_language&class=" . urlencode($opt['value']);
        } else {
            $opt['url'] = "javascript:handleOtherLanguage();";
        }
    }
} else {
    header("Location: our_course.php");
    exit;
}
?>

<script>
function handleOtherLanguage() {
    var lang = prompt("Enter the foreign language you want to learn");
    if (lang != null && lang.trim() != "") {
        window.location.href = "course-plans.php?wing=foreign_language&class=" + encodeURIComponent(lang.trim());
    }
}
</script>

<style>
    .selection-section {
        padding: 100px 0;
        background: radial-gradient(circle at top right, #f8f9fa, #e9ecef);
        min-height: 70vh;
        position: relative;
    }
    .selection-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(74, 20, 140, 0.1), transparent);
    }
    .option-card {
        background: #fff;
        border-radius: 24px;
        padding: 50px 30px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #333;
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .option-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 4px;
        background: linear-gradient(90deg, #4a148c, #9c27b0);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    .option-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 50px rgba(74, 20, 140, 0.12);
        border-color: rgba(74, 20, 140, 0.1);
    }
    .option-card:hover::after {
        width: 100%;
    }
    .card-icon-circle {
        width: 60px;
        height: 60px;
        background: rgba(74, 20, 140, 0.05);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }
    .option-card:hover .card-icon-circle {
        background: #4a148c;
        transform: rotate(360deg);
    }
    .card-icon-circle i {
        font-size: 24px;
        color: #4a148c;
        transition: all 0.3s ease;
    }
    .option-card:hover .card-icon-circle i {
        color: #fff;
    }
    .option-label {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0;
        color: #2d3436;
        letter-spacing: -0.5px;
        transition: color 0.3s ease;
    }
    .option-card:hover .option-label {
        color: #4a148c;
    }
    .breadcrumb-custom {
        margin-bottom: 40px;
        background: rgba(255,255,255,0.6);
        padding: 10px 25px;
        border-radius: 50px;
        display: inline-block;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(0,0,0,0.05);
        font-weight: 500;
        color: #636e72;
    }
    .breadcrumb-custom a {
        color: #4a148c;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .breadcrumb-custom a:hover {
        color: #9c27b0;
    }
</style>

<div class="contant-area">
  <header class="inner-header">
    <img src="assets/img/teacher_header.png" class="img-fluid">
    <div class="head-overlay">
      <div class="d-flex justify-content-center align-items-center h-100">
        <h1 class="heading-1"><?php echo $title; ?></h1>
      </div>
    </div>
  </header>
</div>

<section class="selection-section">
    <div class="container text-center">
        <div class="breadcrumb-custom">
            <a href="our_course.php">Our Courses</a> &nbsp;/&nbsp; <span><?php echo $title; ?></span>
        </div>

        <div class="row justify-content-center">
            <?php 
                $icon = "fa-star";
                if ($type === 'subject') $icon = "fa-graduation-cap";
                if ($type === 'entrance_exam') $icon = "fa-file-alt";
                if ($type === 'foreign_language' || $type === 'foreign_language_list') $icon = "fa-language";
            ?>
            <?php foreach ($options as $opt): ?>
                    <?php 
                        $final_url = isset($opt['url']) ? $opt['url'] : ($next_url . urlencode($opt['value']));
                    ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <a href="<?php echo $final_url; ?>" class="option-card">
                            <div class="card-icon-circle">
                                <?php if ($type === 'entrance_exam' && isset($examLogos[$opt['value']])): ?>
                                    <img src="assets/img/<?php echo $examLogos[$opt['value']]; ?>" style="width: 40px; height: 40px; object-fit: contain;">
                                <?php else: ?>
                                    <i class="fas <?php echo $icon; ?>"></i>
                                <?php endif; ?>
                            </div>
                            <h3 class="option-label"><?php echo $opt['label']; ?></h3>
                        </a>
                    </div>
                <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>
