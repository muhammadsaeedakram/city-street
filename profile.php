<?php include("include/header.php");

if(!isset($_SESSION['USER_ID'])){
    redirect(FRONT_SITE_PATH.'shop');
}

$userdetail = getuserdetail();

?>

<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="<?php echo FRONT_SITE_PATH?>index">Home</a></li>
                <li class="active">My Account </li>
            </ul>
        </div>
    </div>
</div>
<!-- my account start -->
<div class="myaccount-area pb-80 pt-100">
    <div class="container">
        <div class="row">
            <div class="ml-auto mr-auto col-lg-9">
                <div class="checkout-wrapper">
                    <div id="faq" class="panel-group">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h5 class="panel-title"><span>1</span> <a data-toggle="collapse" data-parent="#faq" href="#my-account-1">Edit your account information </a></h5>
                            </div>
                            <div id="my-account-1" class="panel-collapse collapse show">
                                <div class="panel-body">
                                    <form id="form_profile" method="post">
                                    <div class="billing-information-wrapper">
                                        <div class="account-info-wrapper">
                                            <h4>My Account Information</h4>
                                            <h5>Your Personal Details</h5>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6">
                                                <div class="billing-info">
                                                    <label> Name</label>
                                                    <input type="text" required name="username" id="unme" value="<?php echo
                                                    $userdetail['name']?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6">
                                                <div class="billing-info">
                                                    <label>Mobile</label>
                                                    <input type="text" name="usermobile" required value="<?php echo
                                                    $userdetail['mobile']?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <div class="billing-info">
                                                    <label>Email Address</label>
                                                    <input type="email" name="useremail" value="<?php echo
                                                    $userdetail['email']?>" readonly>
                                                </div>
                                            </div>
                                            <input type="hidden" name="type" value="profile">
                                           
                                        </div>
                                        <div class="billing-back-btn">
                                            
                                            <div class="billing-btn">
                                                <button id="submit_profile" type="submit">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                    </form>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h5 class="panel-title"><span>2</span> <a data-toggle="collapse" data-parent="#faq" href="#my-account-2">Change your password </a></h5>
                            </div>
                            <div id="my-account-2" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <form method="post" id="form_pass">
                                    <div class="billing-information-wrapper">
                                        <div class="account-info-wrapper">
                                            <h4>Change Password</h4>
                                            <h5>Your Password</h5>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                <div class="billing-info">
                                                    <label>Old Password</label>
                                                    <input required name="old_pass" type="password">
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-12">
                                                <div class="billing-info">
                                                    <label>New Password</label>
                                                    <input required name="new_pass" type="password">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="billing-back-btn">
                                           
                                            <div class="billing-btn">
                                                <button id="pass_submit" type="submit">Update</button>
                                            </div>

                                            <input type="hidden" name="type" value="pass">
                                        </div>
                                    </div>
                                    </form>
                                    
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include("include/footer.php") ?>