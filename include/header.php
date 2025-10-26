<?php
session_start();
include("include/contant.php");
include("include/dbconnect.php");
include("include/function.php");
$totalprice = 0;

// Update Cart in cart page

if(isset($_POST['update_cart'])){
    foreach($_POST['qty'] as $key => $value){
        if(isset($_SESSION['USER_ID'])){
            if($value[0] == 0){
                $res = mysqli_query($conn,"DELETE FROM product_cart WHERE product_detail_id='$key' and user_id=".$_SESSION['USER_ID']);
            }else{
                $res = mysqli_query($conn,"UPDATE product_cart set qty='".$value[0]."' WHERE product_detail_id='$key' and user_id=".$_SESSION['USER_ID']);
            }
           
        }else{
            if($value[0] == 0){
                unset($_SESSION['cart'][$key]['qty']);
            }else{
                $_SESSION['cart'][$key]['qty']= $value[0];
            }
           
        }
    }
}


$cartArr = userfullcart();
// prx($cartArr);
foreach ($cartArr as $list) {
    $totalprice = $totalprice + ($list['qty']*$list['price']);
}

$totalCartproduct= count($cartArr) ;


?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>City Street</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/animate.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/slick.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/chosen.min.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/font-awesome.min.css">

    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/simple-line-icons.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/meanmenu.min.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo FRONT_SITE_PATH?>assets/css/responsive.css">
    <script src="<?php echo FRONT_SITE_PATH?>assets/js/vendor/modernizr-2.8.3.min.js"></script>

    <!-- favicon -->
    <link rel="shortcut icon" type="image/jpg" href="<?php echo FRONT_SITE_PATH?>assets/img/brand-logo/fav.png"/>
</head>

<body>
    <!-- header start -->
    <header class="header-area">
            <div class="header-top black-bg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-12 col-sm-4">
                            
                        </div>
                        <div class="col-lg-8 col-md-8 col-12 col-sm-8">
                            <div class="account-curr-lang-wrap f-right">
                                <ul>
                                    <?php
                                    if(isset($_SESSION['USER_ID'])){

                                    ?>
                                    
                                    <li class="top-hover"><a href="#">Welcome <span id="sess_name"><?php
                                    echo $_SESSION['NAME']?></span>  <i class="ion-chevron-down"></i></a>
                                        <ul>
                                           
                                            <li><a href="profile">Profile</a></li>
                                            <li><a href="order_history">Order History</a></li>
                                            <li><a href="logout">Logout</a></li>
                                        </ul>
                                    </li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-middle">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-12 col-sm-4">
                            <div class="logo">
                                <a href="index">
                                    <img alt="" src="assets/img/brand-logo/logo4.png">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-8 col-12 col-sm-8">
                            <div class="header-middle-right f-right">
                                <?php if(!isset($_SESSION['USER_ID'])){
                                 ?>
                                <div class="header-login">
                                    <a href="login_register">
                                        <div class="header-icon-style">
                                            <i class="icon-user icons"></i>
                                        </div>
                                        <div class="login-text-content">
                                            <p>Register <br> or <span>Sign in</span></p>
                                        </div>
                                    </a>
                                </div>
                                <?php }?>
                                <div class="header-wishlist">
                                   &nbsp;
                                </div>
                                <div class="header-cart">
                                    <a href="<?php echo FRONT_SITE_PATH ?>cart">
                                        <div class="header-icon-style">
                                            <i class="icon-handbag icons"></i>
                                            <span id="totalCartproduct" class="count-style"><?php echo $totalCartproduct ?></span>
                                        </div>
                                        <div class="cart-text">
                                            <span class="digit">My Cart</span>
                                            <span id="totalprice" class="cart-digit-bold"><?php 
                                        if($totalprice !=0){
                                            echo $totalprice."PKR";
                                        }
                                        ?></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-bottom transparent-bar black-bg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <div class="main-menu">
                                <nav>
                                    <ul>
                                        <li><a href="index">Home</a></li>
                                        <?php
                                        $queryforcat = mysqli_query($conn,"SELECT * FROM category WHERE status=1 ORDER BY order_number ASC LIMIT 4");
                                            while($rowforcat = mysqli_fetch_assoc($queryforcat)){
                                        ?>
                                        <li><a href="category?id=<?php echo $rowforcat['id'] ?> "><?php echo $rowforcat['category'] ?></a></li>
                                        <?php }?>
                                        <li><a href="services">Services</a></li>
                                        <li><a href="about-us">About us</a></li>
                                        <li><a href="contact-us">Contact us</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- mobile-menu-area-start -->
			<div class="mobile-menu-area">
				<div class="container">
					<div class="row">
						<div class="col-lg-12">
							<div class="mobile-menu">
								<nav id="mobile-menu-active">
									<ul class="menu-overflow" id="nav">
										<li><a href="index">Home</a></li>
                                        <?php
                                        $queryforcat = mysqli_query($conn,"SELECT * FROM category WHERE status=1 ORDER BY order_number ASC LIMIT 4");
                                            while($rowforcat = mysqli_fetch_assoc($queryforcat)){
                                        ?>
                                        <li><a href="category?id=<?php echo $rowforcat['id'] ?> "><?php echo $rowforcat['category'] ?></a></li>
                                        <?php }?>
										<li><a href="services">Services</a></li>
										<li><a href="about-us">About</a></li>
										<li><a href="contact-us">Contact us</a></li>
									</ul>
								</nav>
							</div>
						</div>
					</div>
				</div>
			</div>
        <!-- mobile-menu-area-end -->

    </header>

    