<?php include('header.php'); ?>

<?php
$course = isset($_GET['course']) ? htmlspecialchars($_GET['course']) : 'General Home Tuition';
$whatsapp_number = '916200030268';

// Define dummy plan data
$plans = [
    [
        'name' => 'Basic',
        'price' => 'Rs. 500/hr',
        'color' => '#11BCC3',
        'features' => [
            'Basic Subject Support',
            'Weekly 3 Classes',
            'Monthly Assessment',
            'Doubt Clearing Sessions',
            'Material Provided'
        ]
    ],
    [
        'name' => 'Standard',
        'price' => 'Rs. 650/hr',
        'color' => '#200769',
        'features' => [
            'Extended Subject Coverage',
            'Weekly 5 Classes',
            'Bi-weekly Tests',
            'Priority Doubt Support',
            'Personalized Study Plan',
            'Parent-Teacher Meetings'
        ]
    ],
    [
        'name' => 'Premium',
        'price' => 'Rs. 850/hr',
        'color' => '#e87130',
        'features' => [
            'All Subjects Included',
            'Unlimited Daily Support',
            'Weekly Mock Exams',
            '24/7 Priority Support',
            'Dedicated Tutor Manager',
            'Special Exam Preparation',
            'Career Counseling'
        ]
    ]
];
?>

<div class="contant-area">
  <header class="inner-header">
    <img src="assets/img/teacher_header.png" class="img-fluid">
    <div class="head-overlay">
      <div class="d-flex justify-content-center align-items-center h-100">
        <h1 class="heading-1"><?php echo $course; ?> Plans</h1>
      </div>
    </div>
  </header>
</div>

<section class="section-bg bg-light py-5">
  <div class="container">
    <div class="section-header text-center mb-5">
      <h2 class="section-title">Select Your Plan for <?php echo $course; ?></h2>
      <span class="section-divider"></span>
      <p class="section-description">Choose a plan that fits your learning needs and schedule.</p>
    </div>

    <div class="row h-100">
      <?php foreach ($plans as $index => $plan): ?>
        <div class="col-lg-4 mb-4">
          <div class="plan-card-full h-100 shadow-sm" style="border-top: 5px solid <?php echo $plan['color']; ?>;">
            <div class="plan-header text-center p-4">
              <h3 class="plan-name" style="color: <?php echo $plan['color']; ?>;"><?php echo $plan['name']; ?></h3>
              <div class="plan-price-tag mb-3">
                <span class="price-val"><?php echo $plan['price']; ?></span>
              </div>
              <button class="view-details-btn" onclick="toggleDetails(<?php echo $index; ?>, this)" style="background: <?php echo $plan['color']; ?>; color: #fff; border: none; outline: none; padding: 10px 20px;">View Details</button>
            </div>
            
            <div id="details-<?php echo $index; ?>" class="plan-details-content p-4" style="display: none;">
              <h5 class="mb-3">What's Included:</h5>
              <ul class="feature-list list-unstyled">
                <?php foreach ($plan['features'] as $feature): ?>
                  <li class="mb-2">
                    <i class="fa fa-check-circle mr-2" style="color: <?php echo $plan['color']; ?>;"></i> 
                    <?php echo $feature; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="plan-footer p-4 text-center mt-auto">
              <?php 
                $wa_msg = "Hi, I want to enroll in " . urlencode($course) . " - " . urlencode($plan['name']) . " Plan.";
                $wa_url = "https://wa.me/" . $whatsapp_number . "?text=" . $wa_msg;
              ?>
              <a href="<?php echo $wa_url; ?>" target="_blank" class="book-now-btn py-2 px-5" style="border: 2px solid <?php echo $plan['color']; ?>; color: <?php echo $plan['color']; ?>; font-weight: bold; transition: all 0.3s; display: inline-block; text-decoration: none;">
                Book Now
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
  .plan-card-full {
    background: #fff;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
  }
  .plan-card-full:hover {
    transform: translateY(-10px);
  }
  .plan-name {
    font-size: 24px;
    font-weight: 700;
    text-transform: uppercase;
  }
  .price-val {
    font-size: 28px;
    font-weight: 800;
  }
  .view-details-btn, .book-now-btn {
    border-radius: 25px;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
  }
  .book-now-btn:hover {
    background: <?php echo $plans[1]['color']; ?>; /* Default hover color */
    color: #fff !important;
  }
  /* Custom hover colors for book-now buttons */
  .col-lg-4:nth-child(1) .book-now-btn:hover { background: <?php echo $plans[0]['color']; ?>; }
  .col-lg-4:nth-child(2) .book-now-btn:hover { background: <?php echo $plans[1]['color']; ?>; }
  .col-lg-4:nth-child(3) .book-now-btn:hover { background: <?php echo $plans[2]['color']; ?>; }
  
  .feature-list li {
    font-size: 15px;
    color: #555;
  }
</style>

<script>
  function toggleDetails(index, btn) {
    const details = document.getElementById('details-' + index);
    if (details.style.display === 'none') {
      details.style.display = 'block';
      btn.innerText = 'Hide Details';
    } else {
      details.style.display = 'none';
      btn.innerText = 'View Details';
    }
  }
</script>

<?php include('footer.php'); ?>
