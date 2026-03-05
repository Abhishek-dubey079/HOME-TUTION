<?php include('header.php'); ?>
    <div class="contant-area">
        <header class="inner-header"> <img src="assets/img/teacher_header.png" class="img-fluid">
            <div class="head-overlay">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <h1 class="heading-1">Contact Us</h1>
                </div>
            </div>
        </header>
    </div>
    <section class="section-bg p-2 p-md-1 about contact-area">
        <div class="container ">
            <div class="row">
                <div class="col-12 bg-light-gray py-5">
                    <div class="d-flex align-items-center h-100 justify-content-between flex-column flex-md-row">
                        <div class="box text-center col-lg-4"> <img src="assets/img/Layer%2063.png">
                            <div class="mt-2">Home Tuition Gurgaon F318, F Block Road Sushant Lok III GURGAON3</div>
                            <!--<div class=""> Aliganj, Lucknow, Uttar Pradesh 226024</div>-->
                        </div>
                        <div class="box text-center col-lg-4"> <img src="assets/img/Layer%2061.png">
                            <div class="mt-2"><a href='tel:+916200030268'>+91 - 6200030268</a></div>
                            <div class="mt-2"><a href='tel:+919852162367'>+91 - 9852162367</a></div>
                        </div>
                        <div class="box text-center col-lg-4"> <img src="assets/img/Layer%2062.png">
                            <div class="mt-2"><a href='mailto:info@hometuitiongurgaon.com'>Email :info@hometuitiongurgaon.com</a></div>
                            <div class="mt-2"><a href='mailto:help@hometuitiongurgaon.com'>Email : help@hometuitiongurgaon.com</a></div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4 map-area">
                    <div class="col-md-6 maps"> <iframe src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d3622477.603601853!2d76.75438636896307!3d27.544635518299163!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d26.848692!2d80.9425127!4m5!1s0x390d234021ac261d%3A0x1aa6810a55677094!2sHome%20Tuition%20Gurgaon%20F318%2C%20F%20Block%20Road%20Sushant%20Lok%20III%20GURGAON!3m2!1d28.4222623!2d77.07134909999999!5e0!3m2!1sen!2sin!4v1663213917985!5m2!1sen!2sin" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> </div>
                    <div class="col-md-6">
                        <h2 class="text-uppercase mt-3 font-weight-bol ">Get In Touch</h2>
                        <form id="wa-contact-form">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group"> <input type="text" id="wa_name" class="form-control mt-2" placeholder="Enter Your Name" required=""> </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group"> <input type="text" id="wa_city" class="form-control mt-2" placeholder="Enter Your City" required=""> </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group"> <input type="text" id="wa_local_area" class="form-control mt-2" placeholder="Enter Local Area" required=""> </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group"> <input type="email" id="wa_email" class="form-control mt-2" placeholder="Enter Your Email ID" required=""> </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group"> <input type="text" id="wa_subject" class="form-control mt-2" placeholder="Enter Subject" required=""> </div>
                                </div>
                                <div class="col-12"> 
                                    <button type="button" id="wa_submit_btn" style="background-color: #200769; color: #fff; border: none; padding: 10px 50px; border-radius: 30px; font-size: 18px; margin-top: 15px; cursor: pointer; transition: 0.3s; width: auto;" onmouseover="this.style.filter='brightness(1.2)'" onmouseout="this.style.filter='none'">Send</button> 
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    document.getElementById('wa_submit_btn').addEventListener('click', function() {
        const name = document.getElementById('wa_name').value;
        const city = document.getElementById('wa_city').value;
        const localArea = document.getElementById('wa_local_area').value;
        const email = document.getElementById('wa_email').value;
        const subject = document.getElementById('wa_subject').value;

        if (!name || !city || !localArea || !email || !subject) {
            alert('Please fill in all fields before sending.');
            return;
        }

        const message = `*New Contact Enquiry*%0A%0A*Name:* ${name}%0A*City:* ${city}%0A*Local Area:* ${localArea}%0A*Email:* ${email}%0A*Subject:* ${subject}`;
        const whatsappUrl = `https://wa.me/916200030268?text=${message}`;

        window.open(whatsappUrl, '_blank');
    });
    </script>
 <!-- alerts are for fun of it -->
   
    <!----------------------------------footer------------------------------------------>

   <?php include('footer.php'); ?>