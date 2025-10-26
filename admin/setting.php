<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");

if(!isset($_SESSION['is_login'])){
    redirect("login.php");
  }

$msgforpasserrror ="";
$admin_id = $_SESSION["Admin_id"];

if (isset($_POST['submit'])) {
    $name = get_safe($_POST['name']);
    $username = get_safe($_POST['username']);
    $email = get_safe($_POST['email']);
    $info_res = mysqli_query($conn, "UPDATE `admin` SET `name`='$name',`username`='$username',`email`='$email' WHERE id='$admin_id'");
    if($info_res){
        $_SESSION['INFO']="<strong>Admin Information </strong>Updated Successfully";
    }
    redirect("setting.php");
}

if (isset($_POST['submit_contact'])) {
    $contact_location = get_safe($_POST['location']);
    $contact_mobile = get_safe($_POST['mobile']);
    $contact_email = get_safe($_POST['email']);
    $contact_res = mysqli_query($conn, "UPDATE `contact_info` SET `location`='$contact_location',`mobile`='$contact_mobile',`email`='$contact_email ' WHERE id=1");
    if($contact_res){
        $_SESSION['CONTACT']="<strong>Contact Information </strong>Updated Successfully";
    }
    redirect("setting.php");
}

if (isset($_POST['submit_link'])) {
    $facebook_link = get_safe($_POST['facebook_link']);
    $instagram_link = get_safe($_POST['instagram_link']);
    $twitter_link = get_safe($_POST['twitter_link']);
    $link_res = mysqli_query($conn, "UPDATE `contact_info` SET `facebook_link`='$facebook_link',`instagram_link`='$instagram_link',`twitter_link`='$twitter_link ' WHERE id=1");
    if($link_res){
        $_SESSION['LINK']="<strong>Social Links </strong>Updated Successfully";
    }
    redirect("setting.php");
}

if (isset($_POST['submit_pass'])) {
    $old_pass = get_safe($_POST['old_pass']);
    $new_pass = get_safe($_POST['new_pass']);
  
    $resforpass = mysqli_query($conn, "SELECT * FROM admin WHERE id='$admin_id'");
    $rowforpass = mysqli_fetch_assoc($resforpass);
    $dbpass = $rowforpass['password'];
   
    if($old_pass == $dbpass){
       $pass_query = mysqli_query($conn,"UPDATE `admin` SET `password`='$new_pass'WHERE id='$admin_id'");
       if($pass_query){
        $_SESSION['PASS']="<strong>Password</strong> Updated Successfully";
       }
       redirect("setting.php");
    }else{
        $msgforpasserrror="Please enter correct password";
    }
   
    
}

$sqlforcontact = mysqli_query($conn,"SELECT * FROM `contact_info`");
$rowforcontact = mysqli_fetch_assoc($sqlforcontact);

$sqlforadmin = "SELECT * FROM admin WHERE id='$admin_id'";
$resforadmin = mysqli_query($conn, $sqlforadmin);
$rowforadmin = mysqli_fetch_assoc($resforadmin);

include("include/top.php");
?>
<?php
if(isset($_SESSION['INFO']) || isset($_SESSION['PASS']) || isset($_SESSION['CONTACT']) || isset($_SESSION['LINK']) ){
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
           <?php 
           if(isset( $_SESSION['INFO'])){
            echo $_SESSION['INFO'];
           }
           if(isset( $_SESSION['PASS'])){
            echo $_SESSION['PASS'];
           }
           if(isset( $_SESSION['CONTACT'])){
            echo $_SESSION['CONTACT'];
           }
           if(isset( $_SESSION['LINK'])){
            echo $_SESSION['LINK'];
           }
          
           ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php
    if(isset($_SESSION['INFO'])){
        unset($_SESSION['INFO']);
    }
    if(isset($_SESSION['PASS'])){
        unset($_SESSION['PASS']);
    }
    if(isset($_SESSION['CONTACT'])){
        unset($_SESSION['CONTACT']);
    }
    if(isset($_SESSION['LINK'])){
        unset($_SESSION['LINK']);
    }
}
?>
    

<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Admin Information </h1>
        <div class="grid-box row">
            <div class="col-12">
                <form class="forms-sample" method="post">

                    <div class="form-group">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control" id="" required value="<?php echo $rowforadmin['name'] ?>" />
                    </div>
                    <div class="form-group">
                        <label for="">User Name</label>
                        <input type="textbox" name="username" class="form-control" id="" value="<?php echo $rowforadmin['username'] ?>" required />
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="email" name="email" class="form-control" id="" value="<?php echo $rowforadmin['email'] ?>" required />
                    </div>
                    <input type="submit" name="submit" class="btn btn-primary mr-2" value="Update">

                </form>
            </div>
        </div>
    </div>
</div>


<div class="card mt-3">
    <div class="card-body">
        <h1 class="grid_title">Contact Information </h1>
        <div class="grid-box row">
            <div class="col-12">
                <form class="forms-sample" method="post">

                    <div class="form-group">
                        <label for="">Location</label>
                        <input type="text" name="location" class="form-control" id="" required value="<?php echo $rowforcontact['location'] ?>" />
                    </div>
                    <div class="form-group">
                        <label for="">Mobile</label>
                        <input type="textbox" name="mobile" class="form-control" id="" value="<?php echo $rowforcontact['mobile'] ?>" required />
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="email" name="email" class="form-control" id="" value="<?php echo $rowforcontact['email'] ?>" required />
                    </div>
                    <input type="submit" name="submit_contact" class="btn btn-primary mr-2" value="Update">

                </form>
            </div>
        </div>
    </div>
</div>


<div class="card mt-3">
    <div class="card-body">
        <h1 class="grid_title">Social Links </h1>
        <div class="grid-box row">
            <div class="col-12">
                <form class="forms-sample" method="post">

                    <div class="form-group">
                        <label for="">Facebook</label>
                        <input type="text" name="facebook_link" class="form-control" id="" required value="<?php echo $rowforcontact['facebook_link'] ?>" />
                    </div>
                    <div class="form-group">
                        <label for="">Instagram</label>
                        <input type="text" name="instagram_link" class="form-control" id="" value="<?php echo $rowforcontact['instagram_link'] ?>" required />
                    </div>
                    <div class="form-group">
                        <label for="">Twitter</label>
                        <input type="text" name="twitter_link" class="form-control" id="" value="<?php echo $rowforcontact['twitter_link'] ?>" required />
                    </div>
                    <input type="submit" name="submit_link" class="btn btn-primary mr-2" value="Update">

                </form>
            </div>
        </div>
    </div>
</div>


<div class="card mt-3">
    <div class="card-body">
        <h1 class="grid_title">Change Password </h1>
        <div class="grid-box row">
            <div class="col-12">
                <form class="forms-sample" method="post">

                    <div class="form-group">
                        <label for="">Old Password</label>
                        <input type="password" name="old_pass" class="form-control" id="myInput1" required />
                        <div class="mt-2">
                            <input id="f1" type="checkbox" onclick="myFunction1()">&nbsp;
                            <label class="mt-1" for="f1">show password</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">New Password</label>
                        <input type="password" name="new_pass" class="form-control" id="myInput2" required />
                        <div class="mt-2">
                            <input id="f2" type="checkbox" onclick="myFunction2()">&nbsp;
                            <label class="mt-1" for="f2">show password</label>
                        </div>
                    </div>
                    
                    <input type="submit" name="submit_pass" class="btn btn-primary mr-2" value="Update">

                </form>
                <div class="my-2" style="color: red;"><?php echo $msgforpasserrror?></div>
                
            </div>
        </div>
    </div>
</div>
<script>
    function myFunction1() {
        var x = document.getElementById("myInput1");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }

    function myFunction2() {
        var x = document.getElementById("myInput2");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>
<?php
include("include/footer.php");
?>