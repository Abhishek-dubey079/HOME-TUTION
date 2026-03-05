<?php
// Load city configuration if not already loaded
if (!isset($GLOBALS['CITY_CONFIG'])) {
    require_once __DIR__ . '/config-loader.php';
}
$config = $GLOBALS['CITY_CONFIG'];
?>
      <!----------------------------------footer------------------------------------------>
        <footer class="fixed-bottom py-2 bg-light shadow-lg border-top d-block d-md-none d-lg-none">
          <div class="row">
            <div class="col-4">
              <a class="" href="tel:<?php echo str_replace(['+', '-', ' '], '', $config['phone_1']); ?>">
                <div class="text-center">
                  <i class="ion-android-call botton-icon"></i>
                  <div class="bottom-icon-text">Call Now</div>
                </div>
              </a>
            </div>
            <div class="col-4">
              <a class="" href="http://wa.me/<?php echo htmlspecialchars($config['whatsapp_number']); ?>?text=Home tuition <?php echo htmlspecialchars($config['city_name']); ?> Enquiry">
                <div class="text-center">
                  <i class="icon ion-social-whatsapp t-green botton-icon"></i>
                  <div class="bottom-icon-text">Whatsapp</div>
                </div>
              </a>
            </div>
            <div class="col-4">
              <a class="" href="mailto:<?php echo htmlspecialchars($config['contact_email']); ?>">
                <div class="text-center">
                  <i class="ion-android-mail botton-icon"></i>
                  <div class="bottom-icon-text">Contact Us</div>
                </div>
              </a>
            </div>
          </div>
        </footer>
        <!-----------------------------------------footer----------------------------------->
        <footer class="footer-bg">
          <div class="footer-b ">
            <div class="container">
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-12 text-center " style="color:#a4a8ad;">
                  <div class="text-white f-l-heading footer-heading">FOLLOW US</div>
                  <div class="social-links mt-3">
                    <a href="https://twitter.com/ShishyG" class="twitter">
                      <i class="fa fa-twitter"></i>
                    </a>
                    <a href="#" class="facebook">
                      <i class="fa fa-facebook"></i>
                    </a>
                    <a href="#" class="instagram">
                      <i class="fa fa-instagram"></i>
                    </a>
                    <a href="" class="google-plus">
                      <i class="fa fa-google-plus"></i>
                    </a>
                    <!--<a href="#" class="linkedin"><i class="fa fa-linkedin"></i></a>-->
                  </div>
                  <p class="about-text">
                  <p>
                    <a style="color: #9952d6;" href="index.php"><?php echo htmlspecialchars($config['website_url']); ?></a> is <?php echo htmlspecialchars($config['city_name']); ?>&#39;s Topmost unique Home tuition and teacher finder platform that helps students<br> connect with the right Home tutors nearest location in just a few clicks. <a href="contact_us.php"> Read More</a>
                  </p>
                  <div class="footer-link">
                    <a href="" class="f-link">Home</a>
                    <a href="about_us.php" class="f-link">About</a>
                    <a href="our_course.php" class="f-link">Our Course</a>
                    <a href="contact_us.php" class="f-link">Contact us</a>
                   
                  </div>
                  <p class="text-center">© Copyright <?php echo htmlspecialchars($config['brand_name']); ?>. All Rights Reserved</p>
                </div>
              </div>
            </div>
          </div>
        </footer>
        <!-----------------------------------------footer----------------------------------->
        <!-----------------------------------------bottom----------------------------------->
        <!-----------------------------------------footer----------------------------------->
        <footer class="py-1 py-lg-4 text-center text-white text-md-left text-lg-left bg-black d-none d-md-block footer-bg">
          <div class="container">
            <div class="row"></div>
          </div>
        </footer>
        <!-----------------------------------------footer----------------------------------->
        <div class="border-bottom bg-dark d-none d-dm-block">
          <div class="container">
            <div class="row ">
              <div class="col-6 ">
                <a href="" class="text-white">
                  <p class="mt-4 text-left f-link copy-right">Copyright © 2019 icon.com, All rights reserved.</p>
                </a>
              </div>
              <div class="col-md-6">
                <ul class="social-network social-circle float-sm-none float-md-right mt-3">
                  <li>
                    <a href="#" class="icoRss" title="Rss">
                      <i class="fa fa-rss"></i>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="icoFacebook" title="Facebook">
                      <i class="fa fa-facebook"></i>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="icoTwitter" title="Twitter">
                      <i class="fa fa-twitter"></i>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="icoGoogle" title="Google +">
                      <i class="fa fa-google-plus"></i>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="icoLinkedin" title="Linkedin">
                      <i class="fa fa-linkedin"></i>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <!------what's app----->
          <!----------what's app------->
          <a href="tel:<?php echo str_replace(['+', '-', ' '], '', $config['phone_1']); ?>" class="float-call" target="_blank">
            <i class="fa fa-phone my-float"></i>
          </a>
          <a href="https://api.whatsapp.com/send?phone=<?php echo htmlspecialchars($config['whatsapp_number']); ?>" class="float-whatapp" target="_blank">
            <i class="fa fa-whatsapp my-float"></i>
          </a>
          <!----------what's app------->
          <!----------what's app------->
        </div>
        <div class="social-icon m-view-none">
          <a href="tel:<?php echo str_replace(['+', '-', ' '], '', $config['phone_1']); ?>" class="float-call">
            <i class="fa fa-phone my-float"></i>
          </a>
          <a href="https://wa.me/<?php echo htmlspecialchars($config['whatsapp_number']); ?>?text=I have a query.." class="float-whatapp" target="_blank">
            <i class="fa fa-whatsapp"></i>
          </a>
        </div>
        <!-----------------------footer------------------------------->
        <script src="../assets/for-bootstrap/jquery/jquery.min.js"></script>
        <script src="../assets/for-bootstrap/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- JavaScript Libraries -->
        <script src="../assets/lib/easing/easing.min.js"></script>
        <script src="../assets/lib/mobile-nav/mobile-nav.js"></script>
        <script src="../assets/lib/wow/wow.min.js"></script>
        <script src="../assets/lib/waypoints/waypoints.min.js"></script>
        <script src="../assets/lib/counterup/counterup.min.js"></script>
        <script src="../assets/lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="../assets/lib/isotope/isotope.pkgd.min.js"></script>
        <script src="../assets/lib/lightbox/js/lightbox.min.js"></script>
        <!-- Contact Form JavaScript File -->
        <!--- custom js--->
        <script src="../assets/lib/main.js"></script>
        <script>
          var classslug = '';
          $(document).ready(function() {
            $("#search-tutor").keyup(function() {
              var datsa = $(this).val();
              // alert(datsa);
              $.ajax({
                type: "POST",
                url: "https://www.<?php echo htmlspecialchars($config['website_url']); ?>/admin/Admin/getData",
                data: 'keyword2=' + $(this).val(),
                beforeSend: function() {
                  $("#search-tutor").css("background", "#FFF https://www.<?php echo htmlspecialchars($config['website_url']); ?>//assets/LoaderIcon.gif no-repeat 165px");
                },
                success: function(data) {
                  $("#suggesstion-box").show();
                  $("#suggesstion-box").html(data);
                  $("#search-tutor").css("background", "#FFF");
                }
              });
            });
          });

          function selectCountry(val) {
            $("#search-tutor").val(val);
            $("#suggesstion-box").hide();
          }
        </script>
        <script>
          function goDoSomething(identifier) {
            var classslug = $(identifier).data('id');
            $("#search-location").keyup(function() {
              $("#xy").html('');
              $("#xy").css("display", "block");
              var edValue = document.getElementById("search-location");
              var input_data = edValue.value;
              var post_data = {
                'search_data': input_data,
                'ci_csrf_token': ''
              };
              $.ajax({
                type: "POST",
                url: "https://www.<?php echo htmlspecialchars($config['website_url']); ?>/recordfind",
                data: post_data,
                beforeSend: function() {
                  $("#search-tutor").css("background", "#FFF https://www.<?php echo htmlspecialchars($config['website_url']); ?>//assets/LoaderIcon.gif no-repeat 165px");
                },
                success: function(response) {
                  var data = JSON.parse(response);
                  var len = data.length;
                  for (var i = 0; i < len; i++) {
                    var id = data[i].id;
                    var locationName = data[i].locationName;
                    var cityName = data[i].cityName;
                    var slug = data[i].slug;
                    var tr_str = " < li > < a href = 'https://www.<?php echo htmlspecialchars($config['website_url']); ?>/"+ slug +"/"+ classslug +"/home-tutor' > "+ locationName +",
                      "+ cityName +" < /li>";
                    $("#xy").append(tr_str);
                  }
                }
              });
            });
          }
        </script>
        <div id="modalRegister" class="modal fade" role="dialog" style="top: 25%;">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content form-box">
              <div class="modal-body">
                <div class="row">
                  <div class="col-12"></div>
                  <div class="col-12">
                    <div class="frmSearch">
                      <input type="text" name="searchlocation" class="form-control col-12 col-md-12 border-0" id="search-location" autocomplete="off" placeholder="Enter Your Location ">
                      <ul id="xy" style="display: none;" class="dropdownlisting"></ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
  </body>
</html>


