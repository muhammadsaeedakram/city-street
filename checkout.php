<?php include("include/header.php");


$cartArr = userfullcart();
if (count($cartArr) > 0) {
} else {
    redirect(FRONT_SITE_PATH . "index");
}

if(isset($_SESSION['USER_ID'])){

    $userArr = getuserdetail();
    $is_show = '';
    $box_id = '';
    $finl_show = 'show';
    $finl_box_id = 'payment-2';
 
}else{
    $is_show = 'show';
    $box_id = 'payment-1';
    $finl_show = '';
    $finl_box_id = '';
}



if(isset($_POST['place_order'])){
    $checkout_name = get_safe($_POST['checkout_name']);
    $checkout_email = get_safe($_POST['checkout_email']);
    $checkout_mobile = get_safe($_POST['checkout_mobile']);
    $checkout_zip = get_safe($_POST['checkout_zip']);
    $checkout_address = get_safe($_POST['checkout_address']);
    $checkout_type = get_safe($_POST['checkout_type']);

    $added_on = date("Y-m-d h:i:s");

     $sql = "INSERT INTO `order_master`(`user_id`, `name`, `email`, `mobile`, `address`, `total_price`, `zipcode`, `payment_status`, `order_status`, `added_on`) VALUES ('".$_SESSION['USER_ID']."','$checkout_name',' $checkout_email','$checkout_mobile','$checkout_address','$totalprice','$checkout_zip','pending','1','$added_on')";
    mysqli_query($conn,$sql);
    $insert_id = mysqli_insert_id($conn);
    $_SESSION['ORDER_ID']=$insert_id;
    foreach ($cartArr as $key => $value) {
        mysqli_query($conn,"INSERT INTO `order_detail`(`order_id`, `product_detail_id`, `price`, `qty`) VALUES ('$insert_id','$key','".$value['price']."','".$value['qty']."')");
    }
    empty_cart();

    $email_HTML = orderEmail($insert_id);
    $userdetil = getuserdetail();
	$email = $userdetil['email'];
    // include('smtp/PHPMailerAutoload.php');
    // send_email($email,  $email_HTML, 'Order Placed');

    redirect(FRONT_SITE_PATH.'success');
}

?>

<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="<?php echo FRONT_SITE_PATH ?>index">Home</a></li>
                <li class="active"> Checkout </li>
            </ul>
        </div>
    </div>
</div>
<!-- checkout-area start -->
<div class="checkout-area pb-80 pt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="checkout-wrapper">
                    <div id="faq" class="panel-group">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h5 class="panel-title"><span>1.</span> <a data-toggle="collapse" data-parent="#faq" href="#payment-1">Registeration</a></h5>
                            </div>
                            <div id="<?php echo $box_id?>" class="panel-collapse collapse <?php echo $is_show?>">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="checkout-login">
                                                <div class="title-wrap mb-3">
                                                    <h4 class="cart-bottom-title section-bg-white">LOGIN</h4>
                                                </div>

                                                <form method="post" id="form_login">
                                                    <div class="login-form">
                                                        <label>Email * </label>
                                                        <input type="text" name="user-email" placeholder="" required>
                                                    </div>
                                                    <div class="login-form">
                                                        <label>Password *</label>
                                                        <input required type="password" name="user-password" placeholder="">

                                                        <input type="hidden" name="type" value="login">

                                                        <input type="hidden" id="is_checkout" name="is_checkout" value="yes">

                                                    </div>
                                              

                                                <div class="checkout-login-btn">
                                                    <!-- <a href="#">Login</a> -->

                                                    <button class="my_btn" id="login_submit" type="submit"><span>Login</span></button>

                                                    <a href="<?php
                                                     echo FRONT_SITE_PATH?>login_register">Register</a>
                                                </div>
                                                <div id="login_msg"></div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h5 class="panel-title"><span>2.</span> <a data-toggle="collapse" data-parent="#faq" href="#payment-2">Place Order</a></h5>
                            </div>
                            <div id="<?php echo $finl_box_id?>" class="panel-collapse collapse <?php echo $finl_show ?>">
                                <div class="panel-body">
                                    <form method="post">
                                    <div class="billing-information-wrapper">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6">
                                                <div class="billing-info">
                                                    <label>First Name</label>
                                                    <input type="text" name="checkout_name" required value="<?php echo $userArr['name']?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6">
                                                <div class="billing-info">
                                                    <label>Email Address</label>
                                                    <input type="email" name="checkout_email" required value="<?php echo $userArr['email']?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6">
                                                <div class="billing-info">
                                                    <label>Mobile</label>
                                                    <input type="text" name="checkout_mobile" required value="<?php echo $userArr['mobile']?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6">
                                                <div class="billing-info">
                                                    <label>Zip/Postal Code</label>
                                                    <input type="text" name="checkout_zip" required value="">
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-12">
                                                <div class="billing-info">
                                                    <label>Address</label>
                                                    <input type="text" name="checkout_address" required value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ship-wrapper">
                                            <div class="single-ship">
                                                <input type="radio" name="checkout_type" id="cod" checked="checked" value="cod">
                                                <label for="cod">Cash on Delivery (COD)</label>
                                            </div>

                                        </div>
                                        <div class=" mt-2 checkout-btn">
                                            <input type="submit" name="place_order" value="Place Order">
                                            

                                        </div>
                                    </div>
                                    </form>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="checkout-progress">
                    <h4>Cart Detail</h4>
                    <ul id="cart_ul">
                        <?php
                        foreach ($cartArr as $key => $list) {

                        ?>
                            <li id="attr_<?php echo $key ?>" class="single-shopping-cart">
                                <div class="">
                                    <a href="javascript:void(0)"><img width="100%" alt="" src="<?php echo SITE_PRODUCT_IMAGE . $list['image'] ?>"></a>
                                </div>
                                <div class="shopping-cart-title mt-2">
                                    <h4><a href="javascript:void(0)">
                                            <?php echo $list['product'] ?>
                                        </a></h4>
                                    <h6>Qty:
                                        <?php echo $list['qty'] ?>
                                    </h6>
                                    <span>
                                        Rs.
                                        <?php echo $list['price'] * $list['qty'] . " PKR" ?>
                                    </span>
                                </div>

                            </li>
                        <?php } ?>
                        <div class="shopping-cart-total">
                            <h4>Total : <span class="shop-total" id="shopTotal">
                                  Rs.  <?php echo $totalprice . " PKR" ?>
                                </span></h4>
                        </div>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include("include/footer.php") ?>