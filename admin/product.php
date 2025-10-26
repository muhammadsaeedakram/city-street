<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");
include("include/contant.php");

if(!isset($_SESSION['is_login'])){
    redirect("login.php");
  }

if(isset($_GET['type']) && $_GET['type'] !=="" && isset($_GET['id']) && $_GET['id'] !=="" ){
    $type = get_safe($_GET['type']) ;
    $id = get_safe($_GET['id']);
    if($type=='delete'){
        $sql = "DELETE FROM product WHERE id ='$id'";
        mysqli_query($conn,$sql);
        redirect("product.php");
    }
    if($type=="active" || $type=='deactive'){
        $status = 1;
        if($type=='deactive'){
            $status=0;
        }
        $sql = "UPDATE product set status='$status' WHERE id='$id'";
        mysqli_query($conn,$sql);
        redirect("product.php");
    }

}

$sql = "SELECT product.* , category.category FROM product , category WHERE product.category_id = category.id ORDER BY id desc";
$res = mysqli_query($conn, $sql);



include("include/top.php");
?>

<?php
if(isset($_SESSION['PADD']) || isset($_SESSION['PEDIT'])){
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
           <?php 
           if(isset( $_SESSION['PADD'])){
            echo $_SESSION['PADD'];
           }
           if(isset( $_SESSION['PEDIT'])){
            echo $_SESSION['PEDIT'];
           } 
           ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php
    if(isset($_SESSION['PADD'])){
        unset($_SESSION['PADD']);
    }
    if(isset($_SESSION['PEDIT'])){
        unset($_SESSION['PEDIT']);
    }
}
?>
<div class="card">
    <div class="card-body">
    
        <h1 class="grid_title">Product Master</h1>
        <a href="manage_product.php" class="add_link">Add Product</a>
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th width="5%">Sr No.</th>
                                <th width="10%">Category</th>
                                <th width="15%">Product</th>
                                <th width="10%">Image</th>
                                <th width="10%">Price</th>
                                <th width="15%">Added on</th>
                                <th width="30%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($res) > 0){
                            $i = 1;
                                while ($row = mysqli_fetch_assoc($res)) {
                            ?>
                                    <tr>
                                        <td><?php echo $i?></td>
                                        <td><?php echo $row['category']?></td>
                                        <td><?php echo $row['product']?></td>
                                        <td><a target="_blank" href="<?php echo SITE_PRODUCT_IMAGE.$row['image']?>"><img src="<?php echo SITE_PRODUCT_IMAGE.$row['image']?>" alt=""></a></td>
                                        <td><?php echo $row['price']?></td>
                                        <td>
                                            <?php
                                             $date_str = strtotime($row['added_on']);
                                             echo date("d-m-Y",$date_str);
                                             ?>
                                        </td>
                            
                                        <td>
                                        <a href="manage_product.php?id=<?php echo $row['id']?>"><label class="badge badge-success cursor">Edit </label></a> &nbsp;
                                            <?php
                                            if($row['status']==1){
                                                ?>
                                                <a href="?id=<?php echo $row['id']?>&type=deactive"><label class="badge badge-danger cursor">Active</label></a> &nbsp;
                                                <?php
                                            }else{
                                                ?>
                                                <a href="?id=<?php echo $row['id']?>&type=active"><label class="badge badge-info cursor">Deactive</label></a> &nbsp;
                                                <?php
                                            }
                                            ?>
                                             <a onclick="confirm('Are you sure to delete?')" href="?id=<?php echo $row['id']?>&type=delete"><label class="badge badge-info red_danger cursor">Delete </label></a>
                                            
                                            
                                        </td>
                                    
                                    </tr>
                                <?php $i++;
                                 }
                                   } else {
                                ?>
                                <tr>
                                    <td colspan="5">No record found</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include("include/footer.php");
?>