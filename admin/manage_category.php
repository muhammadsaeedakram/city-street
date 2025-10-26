<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");
include("include/top.php");

if(!isset($_SESSION['is_login'])){
    redirect("login.php");
  }

$id="";
$msg="";
$cat_name="";
$order_num="";

if(isset($_GET['id']) && $_GET['id']>0){
    $id = get_safe($_GET['id']);
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM category WHERE id='$id'"));
    $cat_name=$row['category'];
    $order_num=$row['order_number'];
}


if(isset($_POST['submit'])){
    $cat_name = get_safe($_POST['name']);
    $order_num = get_safe($_POST['number']);
    $added_on = date("Y-m-d h:i:s");

    if($id==""){
        $sql = "SELECT * FROM category WHERE category='$cat_name'";
    }else{
        $sql = "SELECT * FROM category WHERE category='$cat_name' and id!='$id'";
    }
    $res = mysqli_query($conn,$sql);

    if(mysqli_num_rows($res)>0){
        $msg = "Category Already Exist";
    }else{
        if($id == ""){
            $sql = "INSERT INTO `category`(`category`, `order_number`, `status`,`added_on`) VALUES ('$cat_name','$order_num',1,'$added_on')";
            if($sql){
                $_SESSION['ADD']="Category Added Successfully";
            }
        }else{
            $sql="UPDATE category set category='$cat_name',order_number='$order_num' WHERE id='$id'";
            if($sql){
                $_SESSION['EDIT']="Category Updated Successfully";
            }
        }
        mysqli_query($conn,$sql);
        redirect("category.php");   
    } 
}


?>
<div class="row">
    <h1 class="card-title ml50 ml10">Manage Category</h1>
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <form class="forms-sample" method="post">
                    <div class="form-group">
                        <label for="">Category Name</label>
                        <input type="text" name="name" class="form-control" id="cat_name" onkeyup="convert()" placeholder="Name" required value="<?php echo $cat_name ?>" />
                        <div class="error-msg mt5"><?php echo $msg?></div> 
                    </div>
                    <div class="form-group">
                        <label for="">Order Number</label>
                        <input type="textbox" name="number" class="form-control" id="" placeholder="order number" value="<?php echo $order_num ?>"  required />
                    </div>
                    <input type="submit" name="submit" class="btn btn-primary mr-2" value="Submit" >
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script>

    function convert(){
        var value = $("#cat_name").val();

        var slug = convertToSlug(value);

        $("#cat_url").val(slug);
    }

    function convertToSlug(Text) {
        return Text.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }
</script>
<?php
include("include/footer.php");
?>