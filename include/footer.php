<div class="whatsapp-icon">
    <a href="https://wa.me/923076189549" class="whatsapp-button" target="_blank" style="position: fixed;  right: 15px; bottom: 140px;z-index:10;">
  <img src="https://i.ibb.co/VgSspjY/whatsapp-button.png" alt="botão whatsapp">
</a>
</div>
<div class="footer-area black-bg-2 pt-70">
    <div class="footer-bottom-area border-top-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-7">
                    <div class="copyright">
                        <p>Copyright © <a href="#">CityStreet.</a> . All Right Reserved.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-5">
                    <div class="footer-social">
                        <ul>
                            <?php
                            $link_res = mysqli_query($conn,"SELECT `facebook_link`, `instagram_link`, `twitter_link` FROM `contact_info` WHERE id=1");
                            $rowforlink = mysqli_fetch_assoc($link_res);

                            ?>
                            <li><a target="_blank" href="<?php echo $rowforlink['facebook_link'] ?>"><i class="facebook ion-social-facebook fa-2x"></i></a></li>
                            <li><a target="_blank" href="<?php echo $rowforlink['instagram_link'] ?>"><i class="instagram ion-social-instagram-outline fa-2x"></i></a></li>
                            <li><a target="_blank" href="<?php echo $rowforlink['twitter_link'] ?>"><i class="twitter ion-social-twitter  fa-2x"></i></a></li>
                            
                            


                        
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- all js here -->
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/vendor/jquery-1.12.0.min.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/popper.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/bootstrap.min.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/imagesloaded.pkgd.min.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/isotope.pkgd.min.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/ajax-mail.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/owl.carousel.min.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/plugins.js"></script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/main.js"></script>
<script src="https://kit.fontawesome.com/628b97b589.js" crossorigin="anonymous"></script>
<script>
    var FRONT_SITE_PATH = "<?php echo FRONT_SITE_PATH ?>";
</script>
<script src="<?php echo FRONT_SITE_PATH ?>assets/js/custom.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</body>

<!-- Mirrored from demo.hasthemes.com/billy-preview/billy/shop.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 20 Jun 2020 19:15:26 GMT -->

</html>