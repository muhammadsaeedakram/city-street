<?php include("include/header.php")?>
<?php
if(!isset($_SESSION['ORDER_ID'])){
    redirect(FRONT_SITE_PATH . "index");
}
?>
<div class="breadcrumb-area gray-bg">
            <div class="container">
                <div class="breadcrumb-content">
                    <ul>
                        <li><a href="<?php echo FRONT_SITE_PATH?>index">Home</a></li>
                        <li class="active">Success </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="about-us-area pt-50 pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-7 d-flex align-items-center">
                        <div class="overview-content-2">
                            <h2>Your order has been placed successfully</h2>
                             <h3>Order Id : <?php echo $_SESSION['ORDER_ID']?></h3>
                        </div>
                    </div>
                    <?php unset($_SESSION['ORDER_ID'])?>
                </div>
            </div>
        </div>
<?php include("include/footer.php")?>