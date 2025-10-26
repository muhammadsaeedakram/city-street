<?php

include("include/header.php");
$msg="";
if(isset($_GET['token']) && $_GET['token'] !=""){
    $token = $_GET['token'];

    if(isset($_POST['update-btn'])){
        $pass = get_safe($_POST['pass']);
        $cpass = get_safe($_POST['cpass']);

        if($pass == $cpass){
            $newpass = password_hash($cpass,PASSWORD_BCRYPT);

            mysqli_query($conn,"UPDATE `user` SET `password`='$newpass' WHERE token='$token'");
          
            redirect(FRONT_SITE_PATH."login_register");
        }else{
            $msg="Password doesn't match";
        }
    }

}else{
    redirect(FRONT_SITE_PATH."index");
}


?>

        <div class="login-register-area pt-95 pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-12 ml-auto mr-auto">
                        <div class="login-register-wrapper">
                            <div class="login-register-tab-list nav">
                                <a class="active">
                                    <h4> Update Password </h4>
                                </a>
                                
                            </div>
                            <div class="tab-content">
                                <div id="lg1" class="tab-pane active">
                                    <div class="login-form-container">
                                        <div class="login-register-form">
                                            <form method="post" id="form-update-pass">
                                                
                                                <input type="password" name="pass" placeholder="New Password"  required>

                                                <input type="password" name="cpass" placeholder="Confirm Password"  required>
                                                
                                                
                                                <div class="button-box">
                                               
                                                    <button name="update-btn" id="form-update-submit" type="submit"><span>Update</span></button>
                                                </div>
                                                <div style="color: red;" id="update-msg"><?php echo $msg?></div>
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

<?php include("include/footer.php")?>