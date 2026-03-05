(function ($) {
  "use strict";

  // Preloader (if the #preloader div exists)
  $(window).on('load', function () {
    if ($('#preloader').length) {
      $('#preloader').delay(100).fadeOut('slow', function () {
        $(this).remove();
      });
    }
  });

  // Back to top button
  $(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
      $('.back-to-top').fadeIn('slow');
    } else {
      $('.back-to-top').fadeOut('slow');
    }
  });
  $('.back-to-top').click(function(){
    $('html, body').animate({scrollTop : 0},1500, 'easeInOutExpo');
    return false;
  });

  // Initiate the wowjs animation library
  new WOW().init();

  // Header scroll class
  $(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
      $('#header').addClass('header-scrolled');
    } else {
      $('#header').removeClass('header-scrolled');
    }
  });

  if ($(window).scrollTop() > 100) {
    $('#header').addClass('header-scrolled');
  }

  // Smooth scroll for the navigation and links with .scrollto classes
  $('.main-nav a, .mobile-nav a, .scrollto').on('click', function() {
    if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
      var target = $(this.hash);
      if (target.length) {
        var top_space = 0;

        if ($('#header').length) {
          top_space = $('#header').outerHeight();

          if (! $('#header').hasClass('header-scrolled')) {
            top_space = top_space - 40;
          }
        }

        $('html, body').animate({
          scrollTop: target.offset().top - top_space
        }, 1500, 'easeInOutExpo');

        if ($(this).parents('.main-nav, .mobile-nav').length) {
          $('.main-nav .active, .mobile-nav .active').removeClass('active');
          $(this).closest('li').addClass('active');
        }

        if ($('body').hasClass('mobile-nav-active')) {
          $('body').removeClass('mobile-nav-active');
          $('.mobile-nav-toggle i').toggleClass('fa-times fa-bars');
          $('.mobile-nav-overly').fadeOut();
        }
        return false;
      }
    }
  });

  // Navigation active state on scroll
  var nav_sections = $('section');
  var main_nav = $('.main-nav, .mobile-nav');
  var main_nav_height = $('#header').outerHeight();

  $(window).on('scroll', function () {
    var cur_pos = $(this).scrollTop();
  
    nav_sections.each(function() {
      var top = $(this).offset().top - main_nav_height,
          bottom = top + $(this).outerHeight();
  
      if (cur_pos >= top && cur_pos <= bottom) {
        main_nav.find('li').removeClass('active');
        main_nav.find('a[href="#'+$(this).attr('id')+'"]').parent('li').addClass('active');
      }
    });
  });

  // jQuery counterUp (used in Whu Us section)
  $('[data-toggle="counter-up"]').counterUp({
    delay: 10,
    time: 1000
  });

  // Porfolio isotope and filter
  $(window).on('load', function () {
    var portfolioIsotope = $('.portfolio-container').isotope({
      itemSelector: '.portfolio-item'
    });
    $('#portfolio-flters li').on( 'click', function() {
      $("#portfolio-flters li").removeClass('filter-active');
      $(this).addClass('filter-active');
  
      portfolioIsotope.isotope({ filter: $(this).data('filter') });
    });
  });

  // Testimonials carousel (uses the Owl Carousel library)
  $(".testimonials-carousel").owlCarousel({
    autoplay: true,
    dots: true,
    loop: true,
    items: 1
  });

  // Clients carousel (uses the Owl Carousel library)
  $(".clients-carousel").owlCarousel({
    autoplay: true,
    dots: true,
    loop: true,
    responsive: { 0: { items: 2 }, 768: { items: 4 }, 900: { items: 6 }
    }
  });

})(jQuery);




// Clients carousel (POPULAR TUTORS BY SUBJECT)

$('.main-content .owl-carousel').owlCarousel({
    stagePadding: 0,
    loop: true,
  	autoplay: true,
    margin: 10,
    autoplayTimeout:2000,
    autoplayHoverPause:true,
    nav: true,
    navText: [
        '<i class="fa fa-angle-left" aria-hidden="true"></i>',
        '<i class="fa fa-angle-right" aria-hidden="true"></i>'
    ],
    navContainer: '.main-content .custom-nav',
    responsive:{
        0:{
            items: 1
        },
        600:{
            items: 3
        },
        1000:{
            items: 4
        }
    }
});

// Clients carousel (POPULAR TUTORS BY SUBJECT)


// Clients carousel (POPULAR TUTORS BY SUBJECT)

$('.carousel-main').owlCarousel({
	items: 3,
	loop: true,
	autoplay: true,
  autoplayTimeout: 3000,
  autoplayHoverPause:true,
	margin: 10,
	nav: true,
	
	navText: ['<span class="fas fa-chevron-left fa-2x"></span>','<span class="fas fa-chevron-right fa-2x"></span>'],
	navContainer: '.main-content .custom-nav',
    responsive:{
        0:{
            items: 1
        },
        600:{
            items: 3
        },
        1000:{
            items: 3
        }
    }
});
// Clients carousel (POPULAR TUTORS BY SUBJECT)


//steps

        /* $(document).ready(function() {	
         
         Random Alert shown for the fun of it
         function randomAlert() {
         var min = 5,
         max = 20;
         var rand = Math.floor(Math.random() * (max - min + 1) + min); //Generate Random number between 5 - 20
         // post time in a <span> tag in the Alert
         $("#time").html('Next alert in ' + rand + ' seconds');
         $('#timed-alert').fadeIn(500).delay(3000).fadeOut(500);
         setTimeout(randomAlert, rand * 1000);
         };
         randomAlert();

         });
         */
         $('.btn').click(function(event) {
         event.preventDefault();
         var target = $(this).data('target');
         // console.log('#'+target);
         $('#click-alert').html('data-target= ' + target).fadeIn(50).delay(3000).fadeOut(1000);
         
         });
         
         
         // Multi-Step Form
         var currentTab = 0; // Current tab is set to be the first tab (0)
         showTab(currentTab); // Display the crurrent tab
         
         function showTab(n) {
         // This function will display the specified tab of the form...
         var x = document.getElementsByClassName("tab");
         x[n].style.display = "block";
         //... and fix the Previous/Next buttons:
         if (n == 0) {
         document.getElementById("prevBtn").style.display = "none";
         } else {
         document.getElementById("prevBtn").style.display = "inline";
         }
         if (n == (x.length - 1)) {
         document.getElementById("nextBtn").innerHTML = "Submit";
         } else {
         document.getElementById("nextBtn").innerHTML = "Next";
         }
         //... and run a function that will display the correct step indicator:
         fixStepIndicator(n)
         }
         
         function nextPrev(n) {
         // This function will figure out which tab to display
         var x = document.getElementsByClassName("tab");
         // Exit the function if any field in the current tab is invalid:
         if (n == 1 && !validateForm()) return false;
         // Hide the current tab:
         x[currentTab].style.display = "none";
         // Increase or decrease the current tab by 1:
         currentTab = currentTab + n;
         // if you have reached the end of the form...
         if (currentTab >= x.length) {
         // ... the form gets submitted:
         document.getElementById("regForm").submit();
         return false;
         }
		 if(n==1){
		 
		  $('#regForm').on('submit', function (e) {
			  alert('first');
          e.preventDefault();
		  var name=document.getElementById("name").value;
		 var email=document.getElementById("email").value;
		 var locationarea=document.getElementById("location").value;
		 var gender=document.getElementById("sel1").value;
		 var mobile=document.getElementById("mobile").value;
		 
		 $.ajax({
            type: "POST",
            data: {name:name,email:email,locationarea:locationarea,gender:gender,mobile:mobile},
            url: "http://localhost/tutor/admin/Admin/getData",
            success: function(data){
				
              if(data=='false'){
				  currentTab=0;
			  alert('Phone Number Already Exits!!!');
			  }else{
				  currentTab=1;
				  alert('Form Submitted Successfully');
			  }
			  $("#abc").html(data);
			  
			   showTab(currentTab);
                }
            });
			});
		  $('#regForm2').on('submit', function (e) {
          e.preventDefault();
		  alert('second');
		 var otp=document.getElementById("otp").value;
		 var tutorId=document.getElementById("tutorId").value;
		 alert(tutorId);
		 $.ajax({
            type: "POST",
            data: {otp:otp,tutorId:tutorId},
            url: "http://localhost/tutor/admin/Admin/getData",
            success: function(data){
				//alert(data);
             /* if(data=='false'){
				  currentTab=0;
			  alert('Something went wrong!!!');
			  }else{
				  currentTab=1;
				  alert('Form Submitted Successfully');
			  }*/
			  $("#abc2").html(data);
			  
			  
                }
            });
			 showTab(currentTab);
			});
			 $('#regForm3').on('submit', function (e) {
          e.preventDefault();
		  alert('third');
		 var tutorId1=document.getElementById("tutorId1").value;
		 var tutor_area=document.getElementById("tutor_area").value;
		 var location_area=document.getElementById("tutor_address").value;
		 var prefered=document.getElementById("prefered").value;
		 var salary=document.getElementById("salary").value;
		 var total_experience=document.getElementById("total_experience").value;
		 
		 $.ajax({
            type: "POST",
            data: {tutorId1:tutorId1,tutor_area:tutor_area,location_area:location_area,prefered:prefered,salary:salary,total_experience:total_experience},
            url: "http://localhost/tutor/admin/Admin/getData",
            success: function(data){
				//alert(data);
              /*if(data=='false'){
				  currentTab=0;
			  alert('Something went wrong!!!');
			  }else{
				  currentTab=1;
				  alert('Form Submitted Successfully');
			  }*/
			  $("#abc3").html(data);
			  showTab(currentTab);
                }
            });
			 
			});
			//form 4
			$('#regForm4').on('submit', function (e) {
          e.preventDefault();
		  alert('forth');
		  var tutorId2=document.getElementById("tutorId2").value;
		  document.getElementById("tutorId5").value=tutorId2;
		  showTab(currentTab);
		/* var tutorId2=document.getElementById("tutorId2").value;
		 var board7=document.getElementById("board").value;
		 var classId7=document.getElementById("classId").value;
		 var subjectId7=document.getElementById("subjectId").value;
		 $.ajax({
            type: "POST",
            data: {tutorId2:tutorId2,board7:board7,classId7:classId7,subjectId7:subjectId7},
            url: "http://localhost/tutor/admin/Admin/getData",
            success: function(data){
				//alert(data);
              if(data=='false'){
				  currentTab=0;
			  alert('Something went wrong!!!');
			  }else{
				  currentTab=1;
				  alert('Form Submitted Successfully');
			  }
			  $("#abc4").html(data);
			  
			  showTab(currentTab);
                }
            });*/
			 
			});
			//form 4
		 }else{
         // Otherwise, display the correct tab:
         showTab(currentTab);
		 }
         }
         
         function validateForm() {
         // This function deals with validation of the form fields
         var x, y, i, valid = true;
         x = document.getElementsByClassName("tab");
         y = x[currentTab].getElementsByTagName("input");
         // A loop that checks every input field in the current tab:
         for (i = 0; i < y.length; i++) {
         // If a field is empty...
         if (y[i].value == "") {
           // add an "invalid" class to the field:
           y[i].className += " invalid";
           // and set the current valid status to false
           valid = false;
         }
         }
         // If the valid status is true, mark the step as finished and valid:
         if (valid) {
         document.getElementsByClassName("step")[currentTab].className += " finish";
         }
         return valid; // return the valid status
         }
         
         function fixStepIndicator(n) {
         // This function removes the "active" class of all steps...
         var i, x = document.getElementsByClassName("step");
         for (i = 0; i < x.length; i++) {
         x[i].className = x[i].className.replace(" active", "");
         }
         //... and adds the "active" class on the current step:
         x[n].className += " active";
         }
         


//steps
