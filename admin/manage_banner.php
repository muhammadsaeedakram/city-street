<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");
include("include/contant.php");
include("include/top.php");

if(!isset($_SESSION['is_login'])){
    redirect("login.php");
  }

$id="";
$msg="";
$image="";
$heading="";
$sub_heading="";
$image_status="required";

if(isset($_GET['id']) && $_GET['id']>0){
    $id = get_safe($_GET['id']);
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM banner WHERE id='$id'"));
    $heading=$row['heading'];
    $sub_heading=$row['sub_heading'];
    $image_status = "";
}


if(isset($_POST['submit'])){
    $heading = get_safe($_POST['heading']);
    $sub_heading = get_safe($_POST['sub_heading']);
    $added_on = date("Y-m-d h:i:s");

     $image_name = $_FILES["img"]["name"];
     $image_tmp = $_FILES["img"]["tmp_name"];


   
        if($id == ""){
            move_uploaded_file($image_tmp, SERVER_BANNER_IMAGE.$image_name);
             $sql = "INSERT INTO `banner`(`heading`, `sub_heading`,image,`status`, `added_on`) VALUES ('$heading','$sub_heading','$image_name',1,'$added_on')";

                if($sql){
                    $_SESSION['BANNER_ADD']="Banner Added Successfully";
                }
             
        
        }else{
            if($image_name == ""){
                $sql="UPDATE banner set heading='$heading',sub_heading='$sub_heading', WHERE id='$id'";
                if($sql){
                    $_SESSION['BANNER_EDIT']="Banner Updated Successfully";
                }
            }else{
                move_uploaded_file($image_tmp, SERVER_BANNER_IMAGE.$image_name);
                $sql="UPDATE banner set heading='$heading',sub_heading='$sub_heading',image='$image_name' WHERE id='$id'";
                if($sql){
                    $_SESSION['BANNER_EDIT']="Banner Updated Successfully";
                }
            }
            
        }
        mysqli_query($conn,$sql);
        redirect("banner.php");   
    
}


?>
<div class="row">
    <h1 class="card-title ml50 ml10">Manage Banner</h1>
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <form class="forms-sample" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="">Image</label>
                        <input type="file" accept="image/*" name="img" class="form-control" id="" <?php echo $image_status?> />
                       
                    </div>
                    <div class="form-group">
                        <label for="">Heading</label>
                        <input type="text" name="heading" class="form-control" id="" placeholder="Heading" required value="<?php echo $heading ?>" />
                       
                    </div>
                   
                    <div class="form-group">
                        <label for="">Sub heading</label>
                        <input type="textbox" name="sub_heading" class="form-control" id="" placeholder="Sub heading" value="<?php echo $sub_heading ?>"  required />
                    </div>
                    <input type="submit" name="submit" class="btn btn-primary mr-2" value="Submit" >
                    
                </form>
            </div>
        </div>
    </div>
</div>
<?php
include("include/footer.php");
?>