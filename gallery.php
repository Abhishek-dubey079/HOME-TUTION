<?php include('header.php'); ?>
    <!--==========================banner============================-->
    <div class="contant-area">
      <header class="inner-header">
        <img src="assets/img/teacher_header.png" class="img-fluid">
        <div class="head-overlay">
          <div class="d-flex justify-content-center align-items-center h-100">
            <h1 class="heading-1">Gallery</h1>
          </div>
        </div>
      </header>
    </div>
    <!--==========================banner============================-->
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
<script src="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script>

<!-- Page Content -->
<div class="container page-top">



        <div class="row">


            <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g1.jpg" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g1.jpg?auto=compress&cs=tinysrgb&h=650&w=940" class="zoom img-fluid "  alt="">
                   
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g2.jpg"  class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g2.jpg?auto=compress&cs=tinysrgb&h=650&w=940" class="zoom img-fluid"  alt="">
                </a>
            </div>
            
            <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g3.jpg" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g3.jpg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940" class="zoom img-fluid "  alt="">
                </a>
            </div>
            
            <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g4.jpg" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g4.jpg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940" class="zoom img-fluid "  alt="">
                </a>
            </div>
            
             <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g5.png" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g5.png?auto=compress&cs=tinysrgb&h=650&w=940" class="zoom img-fluid "  alt="">
                </a>
            </div>
            
             <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g6.jpg" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g6.jpg?auto=compress&cs=tinysrgb&h=650&w=940" class="zoom img-fluid "  alt="">
                </a>
            </div>
            
             <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g7.jpg" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g7.jpg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940" class="zoom img-fluid "  alt="">
                </a>
            </div>
            
             <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a href="upload/gallery/g8.jpg" class="fancybox" rel="ligthbox">
                    <img  src="upload/gallery/g8.jpg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=940" class="zoom img-fluid "  alt="">
                </a>
            </div>
            
            
           
           
       </div>

     
      

    </div>


<style type="text/css">

#demo {
  height:100%;
  position:relative;
  overflow:hidden;
}


.green{
  background-color:#6fb936;
}
        .thumb{
            margin-bottom: 30px;
        }
        
        .page-top{
            margin-top:85px;
        }

   
img.zoom {
    width: 100%;
    height: 200px;
    border-radius:5px;
    object-fit:cover;
    -webkit-transition: all .3s ease-in-out;
    -moz-transition: all .3s ease-in-out;
    -o-transition: all .3s ease-in-out;
    -ms-transition: all .3s ease-in-out;
}
        
 
.transition {
    -webkit-transform: scale(1.2); 
    -moz-transform: scale(1.2);
    -o-transform: scale(1.2);
    transform: scale(1.2);
}
    .modal-header {
   
     border-bottom: none;
}
    .modal-title {
        color:#000;
    }
    .modal-footer{
      display:none;  
    }

</style>
<script type="text/javascript">
  $(document).ready(function(){
  $(".fancybox").fancybox({
        openEffect: "none",
        closeEffect: "none"
    });
    
    $(".zoom").hover(function(){
    
    $(this).addClass('transition');
  }, function(){
        
    $(this).removeClass('transition');
  });
});
    
</script>
     <?php include('footer.php'); ?>
    <!--==========================Popular Tutors By Subject1===========================-->