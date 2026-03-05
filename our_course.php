<?php include('header.php'); ?>
    <!--==========================banner============================-->
    <div class="contant-area">
      <header class="inner-header">
        <img src="assets/img/teacher_header.png" class="img-fluid">
        <div class="head-overlay">
          <div class="d-flex justify-content-center align-items-center h-100">
            <h1 class="heading-1">Our Courses</h1>
          </div>
        </div>
      </header>
    </div>
<style>
    /* Premium Course Card Styling */
    .course-card-custom {
        background: #fff;
        border-radius: 20px;
        padding: 30px 20px;
        margin: 15px 10px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #f0f0f0;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .course-card-custom:hover {
        transform: translateY(-12px);
        box-shadow: 0 15px 35px rgba(74, 20, 140, 0.15);
        border-color: #4a148c;
    }
    .course-card-custom::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #4a148c, #9c27b0);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .course-card-custom:hover::before {
        opacity: 1;
    }
    .course-card-custom img {
        width: 80px !important;
        height: 80px;
        margin: 0 auto 20px;
        object-fit: contain;
        transition: transform 0.3s ease;
    }
    .course-card-custom:hover img {
        transform: scale(1.1);
    }
    .course-title-custom {
        font-size: 1.25rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
    }
    .course-link-custom {
        background: #4a148c;
        color: #fff !important;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none !important;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        margin-top: auto;
    }
    .course-link-custom:hover {
        background: #7b1fa2;
        box-shadow: 0 5px 15px rgba(74, 20, 140, 0.3);
    }

    /* Carousel Navigation Customization */
    .courses-carousel-wrap {
        position: relative;
        padding: 0 50px;
    }
    .owl-nav button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 45px;
        height: 45px;
        background: #4a148c !important;
        color: #fff !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        font-size: 20px !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: all 0.3s ease !important;
    }
    .owl-nav button:hover {
        background: #7b1fa2 !important;
        transform: translateY(-50%) scale(1.1);
    }
    .owl-nav .owl-prev {
        left: -15px;
    }
    .owl-nav .owl-next {
        right: -15px;
    }
    .section-divider {
        width: 80px;
        height: 4px;
        background: #4a148c;
        margin: 10px auto 30px;
        border-radius: 2px;
    }
</style>
    <!--==========================banner============================-->
    <!--==========================Popular Tutors By Subject============================-->
    <!--==========================Popular Tutors By Subject============================-->
<section id="courses" class="section-bg py-5">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">CHOOSE YOUR LEARNING PATH</h2>
            <div class="section-divider"></div>
            <p class="mb-5 text-muted">Select the category that best fits your educational needs</p>
        </div>
        
        <div class="row justify-content-center">
            <!-- 1. School Subjects (Wings) -->
            <div class="col-md-4 mb-4">
                <div class="course-card-custom">
                    <img src="assets/img/school_subjects_icon.png" alt="School Subjects" style="width: 150px !important; height: auto !important; margin-bottom: 20px;">
                    <h3 class="course-title-custom">School Subjects</h3>
                    <p class="text-muted small">Pre-Primary to Class 12</p>
                    <a href="select-option.php?type=wing" class="course-link-custom">Explore Wings</a>
                </div>
            </div>
            
            <!-- 2. Entrance Exams -->
            <div class="col-md-4 mb-4">
                <div class="course-card-custom">
                    <img src="assets/img/test.png" alt="Entrance Exams">
                    <h3 class="course-title-custom">Entrance Exams</h3>
                    <p class="text-muted small">JEE, NEET, CUET & More</p>
                    <a href="select-option.php?type=entrance_exam" class="course-link-custom">Enroll for Exams</a>
                </div>
            </div>
            
            <!-- 3. Foreign Language -->
            <div class="col-md-4 mb-4">
                <div class="course-card-custom">
                    <img src="assets/img/english.png" alt="Foreign Language">
                    <h3 class="course-title-custom">Foreign Languages</h3>
                    <p class="text-muted small">French, German, Spanish & More</p>
                    <a href="select-option.php?type=foreign_language" class="course-link-custom">Join Classes</a>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 pt-4 border-top">
            <h4 class="mb-4">Popular Subjects</h4>
            <div class="courses-carousel-wrap">
                <div class="owl-carousel courses-carousel">
                    <!-- 1. Accounts -->
                    <div class="item">
                        <div class="course-card-custom" style="padding: 20px 15px;">
                            <img src="assets/img/calculation.png" alt="Accounts" style="width: 50px !important;">
                            <h3 class="course-title-custom" style="font-size: 1rem;">Accounts</h3>
                            <a href="select-option.php?type=subject&id=Accounts" class="course-link-custom" style="font-size: 0.8rem; padding: 8px 15px;">View Plans</a>
                        </div>
                    </div>
                    <!-- 2. English -->
                    <div class="item">
                        <div class="course-card-custom" style="padding: 20px 15px;">
                            <img src="assets/img/english.png" alt="English" style="width: 50px !important;">
                            <h3 class="course-title-custom" style="font-size: 1rem;">English</h3>
                            <a href="select-option.php?type=subject&id=English" class="course-link-custom" style="font-size: 0.8rem; padding: 8px 15px;">View Plans</a>
                        </div>
                    </div>
                    <!-- 3. Mathematics -->
                    <div class="item">
                        <div class="course-card-custom" style="padding: 20px 15px;">
                            <img src="assets/img/calculator.png" alt="Mathematics" style="width: 50px !important;">
                            <h3 class="course-title-custom" style="font-size: 1rem;">Mathematics</h3>
                            <a href="select-option.php?type=subject&id=Mathematics" class="course-link-custom" style="font-size: 0.8rem; padding: 8px 15px;">View Plans</a>
                        </div>
                    </div>
                    <!-- 4. Physics -->
                    <div class="item">
                        <div class="course-card-custom" style="padding: 20px 15px;">
                            <img src="assets/img/formula.png" alt="Physics" style="width: 50px !important;">
                            <h3 class="course-title-custom" style="font-size: 1rem;">Physics</h3>
                            <a href="select-option.php?type=subject&id=Physics" class="course-link-custom" style="font-size: 0.8rem; padding: 8px 15px;">View Plans</a>
                        </div>
                    </div>
                    <!-- 5. Chemistry -->
                    <div class="item">
                        <div class="course-card-custom" style="padding: 20px 15px;">
                            <img src="assets/img/chemistry.png" alt="Chemistry" style="width: 50px !important;">
                            <h3 class="course-title-custom" style="font-size: 1rem;">Chemistry</h3>
                            <a href="select-option.php?type=subject&id=Chemistry" class="course-link-custom" style="font-size: 0.8rem; padding: 8px 15px;">View Plans</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function(){
    $(".courses-carousel").owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        dots: false,
        navText: ['<i class="fa fa-chevron-left"></i>', '<i class="fa fa-chevron-right"></i>'],
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive:{
            0:{
                items: 1
            },
            600:{
                items: 2
            },
            1000:{
                items: 4
            }
        }
    });
});
</script>

     <?php include('footer.php'); ?>
    <!--==========================Popular Tutors By Subject1===========================-->