<?php
include("include/header.php");

?>

        <div class="login-register-area pt-95 pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-12 ml-auto mr-auto">
                        <div class="login-register-wrapper">
                            <div class="login-register-tab-list nav">
                                <a class="active">
                                    <h4> Forgot Password </h4>
                                </a>
                                
                            </div>
                            <div class="tab-content">
                                <div id="lg1" class="tab-pane active">
                                    <div class="login-form-container">
                                        <div class="login-register-form">
                                            <form method="post" id="form-forget">
                                                <h5>Enter the valid Email to reset your password</h5>
                                                <input type="text" name="email" placeholder="Email"  required>
                                                
                                                <input type="hidden" name="type" value="forget_pass">
                                                <div class="button-box">
                                                <div class="login-toggle-btn">
                                                        
                                                        <a href="login_register">login</a>
                                                    </div>
                                                    <button id="forget_submit" type="submit"><span>Send</span></button>
                                                </div>
                                                <div id="forget_msg"></div>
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