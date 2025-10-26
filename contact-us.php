<?php include("include/header.php") ?>
<?php
$contact_res = mysqli_query($conn,"SELECT * FROM `contact_info` WHERE id=1");
$contact_row = mysqli_fetch_assoc($contact_res);
    $location = $contact_row['location'];
    $mobile = $contact_row['mobile'];
    $email = $contact_row['email'];

?>
<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li class="active"> Contact Us </li>
            </ul>
        </div>
    </div>
</div>
<div class="contact-area pt-60 pb-30">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12">
                <div class="contact-info-wrapper text-center mb-30">
                    <div class="contact-info-icon">
                        <i class="ion-ios-location-outline"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Our Location</h4>
                        <p><?php echo $location?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <div class="contact-info-wrapper text-center mb-30">
                    <div class="contact-info-icon">
                        <i class="ion-ios-telephone-outline"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Contact us Anytime</h4>
                        <p>Mobile: <?php echo $mobile?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <div class="contact-info-wrapper text-center mb-30">
                    <div class="contact-info-icon">
                        <i class="ion-ios-email-outline"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Write Some Words</h4>
                        <p><a href="#"><?php echo $email?> </a></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="contact-message-wrapper">
                    <h4 class="contact-title"><span class="color">GET IN TOUCH</span> </h4>
                    <div class="contact-message">
                        <div class="row">
                            <div class="col-md-6">
                                <form id="contact-form" action="<?php echo FRONT_SITE_PATH?>contact_us_submit" method="post">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="contact-form-style mb-20">
                                                <input required name="name" placeholder="Full Name" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="contact-form-style mb-20">
                                                <input required name="email" placeholder="Email Address" type="email">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="contact-form-style mb-20">
                                                <input required name="subject" placeholder="Subject" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="contact-form-style mb-20">
                                                <input required name="mobile" placeholder="Mobile" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="contact-form-style">
                                                <textarea required name="message" placeholder="Message"></textarea>
                                                <button class="submit btn-style" type="submit">SEND MESSAGE</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <p class="form-messege"></p>
                            </div>

                            <div class="col-md-6 map">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d54027.576270813195!2d74.153984!3d32.184729600000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1680999993923!5m2!1sen!2s" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>


                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include("include/footer.php") ?>