<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");
include("include/top.php");
include("include/contant.php");

if(!isset($_SESSION['is_login'])){
    redirect("login.php");
  }

$id="";
$msg="";
$category_id="";
$product="";
$product_detail ="";
$product_price="";
$image_status="required";


if(isset($_GET['id']) && $_GET['id']>0){
    $id = get_safe($_GET['id']);
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM product WHERE id='$id'"));
    $category_id=$row['category_id'];
    $product=$row['product'];
    $product_detail=$row['product_detail'];
    $product_price=$row['price'];
    $image_status = "";
}

// to remove attribute 
if(isset($_GET['product_details_id']) && $_GET['product_details_id']>0){
    $product_detail_id = get_safe($_GET['product_details_id']);
    $id = get_safe($_GET['id']);

    mysqli_query($conn,"DELETE FROM product_detail WHERE id='$product_detail_id'");
    redirect("manage_product.php?id=".$id);
}

if(isset($_POST['submit'])){
    $category_id = get_safe($_POST['category_id']);
    $product = get_safe($_POST['product']);
    $product_detail = get_safe($_POST['product_detail']);
    $product_price = get_safe($_POST['price']);
    $added_on = date("Y-m-d h:i:s");
     $image_name = $_FILES["img"]["name"];
     $image_tmp = $_FILES["img"]["tmp_name"];


    if($id==""){
        $sql = "SELECT * FROM product WHERE product='$product'";
    }else{
        $sql = "SELECT * FROM product WHERE product='$product' and id!='$id'";
    }
    $res = mysqli_query($conn,$sql);

    if(mysqli_num_rows($res)>0){
        $msg = "Product Already Exist";
    }else{
        if($id == ""){
            move_uploaded_file($image_tmp, SERVER_PRODUCT_IMAGE.$image_name);
            $productadd = mysqli_query($conn,"INSERT INTO `product`(`category_id`, `product`,`product_detail`, `status`,`image`,`price`, `added_on`) VALUES ('$category_id','$product','$product_detail',1,'$image_name','$product_price','$added_on')");

            //Last inserted id 
            $last_insert_id = mysqli_insert_id($conn);

            $attributeArr = $_POST['attribute'];
            $statusArr = $_POST['status'];

           
            // loop for inserting attribute and price in product details table

            foreach ($attributeArr as $key => $value) {
                $attribute = $value;
                $status = $statusArr[$key]; 

                $detailadd = mysqli_query($conn,"INSERT INTO product_detail(product_id,attribute,status,added_on) VALUES('$last_insert_id','$attribute','$status','$added_on')");
            }

            if($productadd && $detailadd){
                $_SESSION['PADD']="Product Added Successfully";
            }
            
        }else{
            $image_condition = "";
            if($_FILES['img']["name"] != ""){
                move_uploaded_file($image_tmp,SERVER_PRODUCT_IMAGE.$image_name);
                $image_condition = ", `image`='$image_name'";

                $old_imageRow = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image from product WHERE id ='$id'"));
                $old_image = $old_imageRow['image'];
                unlink(SERVER_PRODUCT_IMAGE.$old_image);
            }

            $pedit_insert = mysqli_query($conn,"UPDATE product set category_id='$category_id',product='$product',price='$product_price',product_detail='$product_detail' $image_condition WHERE id='$id'");


            $attributeArr = $_POST['attribute'];
            $statusArr = $_POST['status'];
            $product_details_Arr = $_POST['product_detail_id'];

            foreach ($attributeArr as $key => $value) {
                $attribute = $value;
                $status = $statusArr[$key];
                if(isset($product_details_Arr[$key])){

                    $did = $product_details_Arr[$key];
                    $dedit_update = mysqli_query($conn,"UPDATE product_detail SET attribute='$attribute', status='$status' WHERE id= '$did'");
                }else{

                    $dedit_insert = mysqli_query($conn,"INSERT INTO product_detail(product_id,attribute,status,added_on) VALUES('$id','$attribute','$status','$added_on')");
                }
                
            }

            if($pedit_insert || $dedit_update || $dedit_insert){
                $_SESSION['PEDIT']="Product Updated Successfully";
            }

        }
        redirect("product.php");   
    } 
}


$res = mysqli_query($conn,"SELECT * FROM category WHERE status=1 ORDER BY order_number asc");
?>
<div class="row">
    <h1 class="card-title ml50 ml10">Manage Product</h1>
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <form class="forms-sample" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="">Category</label>
                        <select class="form-control" required name="category_id" id="">
                            <option>Select Category</option>
                            <?php
                            while ($row_cat = mysqli_fetch_assoc($res)) {
                                ?>
                                <option
                                <?php
                                if($row_cat['id']==$category_id){
                                    echo "selected";
                                }
                                ?>
                                value="<?php echo $row_cat['id'] ?>"><?php echo $row_cat['category']?></option>
                                <?php
                            }
                            ?>
                        </select> 
                    </div>
                
                    <div class="form-group">
                        <label for="">Product</label>
                        <input type="text" name="product" class="form-control" id="" placeholder="Product" required value="<?php echo $product ?>" />
                        <div class="error-msg mt5"><?php echo $msg?></div> 
                    </div>
                  
                    <div class="form-group">
                        <label for="">Product Detail</label>
                        <textarea required name="product_detail" id="" class="form-control" placeholder="Product Details"><?php echo $product_detail ?></textarea>
                       
                    </div>
                   
                    <div class="form-group">
                        <label for="">Product Image</label>
                        <input type="file"  name="img" class="form-control" accept="image/*" <?php echo $image_status?>> 
                    </div>
                    <div class="form-group">
                        <label for="">Product Price</label>
                        <input type="text" placeholder="Price"  name="price" class="form-control"  value="<?php echo $product_price?>"> 
                    </div>

                    <div class="form-group" id="box">
                    <label for="">Product Size</label>
                    <?php if($id == ""){?>
                        <div class="row">
                            <div class="col-md-5">
                                <input class="form-control" type="text" name="attribute[]" required placeholder="Size">
                            </div>
                            <div class="col-md-5">
                                <select  class="form-control"  name="status[]" required>
                                    <option value="">Select status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Deactive</option>
                                </select>
                            </div>
                        </div>

                    <?php } else{
                        $product_details_res = mysqli_query($conn ,"SELECT * FROM product_detail WHERE product_id='$id'");
                        $ii=1;
                        while($product_details_row = mysqli_fetch_assoc($product_details_res)){
                        ?>

                         <!-- hidden input to update or insert attribute -->

                         <input type="hidden" name="product_detail_id[]" value="<?php echo $product_details_row['id'] ?>">

                         <div class="row mt8">

                         <div class="col-md-5">
                             <input class="form-control" type="text" name="attribute[]" value="<?php echo
                            $product_details_row['attribute']?>" placeholder="Attribute">
                         </div>
                        
                         <div class="col-md-5">
                            <?php
                            if($product_details_row['status'] == 1){?>
                                <select  class="form-control"  name="status[]" required>
                                <option value="">Select status</option>
                                <option selected value="1">Active</option>
                                <option value="0">Deactive</option>
                            </select>
                           <?php }else{ ?>
                            <select  class="form-control"  name="status[]" required>
                                <option value="">Select Status</option>
                                <option value="1">Active</option>
                                <option selected value="0">Deactive</option>
                            </select>
                           <?php }
                            ?>
                         
                         </div>

                         <?php
                         // remove btn for second attribute

                         if($ii !== 1){
                            ?>
                            <div> <input type="button" onclick="remove_more_new(<?php echo $product_details_row['id']?>)"  class="btn btn-danger" value="Remove" ></div>
                            <?php
                         }
                         ?>
                     </div>
                    <?php
                     $ii++;    
                } 
                    }
                        ?>
                        

                    </div>

                    <input type="submit" name="submit" class="btn btn-primary mr-2" value="Submit" >
                    <input type="button" onclick="add_more()"  class="btn btn-danger mr-2" value="Add more" >

                    
                    
                </form>
            </div>
        </div>
    </div>
</div>

<!-- for add more function i use hidden type to get the value for count -->
<input type="hidden" value="1" id="count">


<script>
    function add_more(){
        let add_more = $("#count").val();
        add_more++;
        $("#count").val(add_more);

        var html = '<div class="row mt8" id="box'+add_more+'"><div class="col-md-5"><input class="form-control" required type="text" name="attribute[]" placeholder="Size"></div><div class="col-md-5"><select required name="status[]" class="form-control"><option value="">Select Status</option><option value="1">Active</option><option value="0">Deactive</option></select></div><div> <input type="button" onclick="remove_more('+add_more+')"  class="btn btn-danger" value="Remove" ></div></div>';
        $("#box").append(html);
    }


    function remove_more(id){
        $("#box"+id).remove();
    }

    function remove_more_new(id){
        var result = confirm("Are you sure to delete?");
        if(result == true){
            let curpath = window.location.href;
            window.location.href = curpath + "&product_details_id="+id;
        }
    }
</script>
<?php
include("include/footer.php");
?>