<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");

if(!isset($_SESSION['is_login'])){
    redirect("login.php");
  }


if(isset($_GET['type']) && $_GET['type'] !=="" && isset($_GET['id']) && $_GET['id'] !=="" ){
    $type = get_safe($_GET['type']) ;
    $id = get_safe($_GET['id']);
    if($type=='delete'){
        $sql = "DELETE FROM category WHERE id ='$id'";
        mysqli_query($conn,$sql);
        redirect("category.php");
    }
    if($type=="active" || $type=='deactive'){
        $status = 1;
        if($type=='deactive'){
            $status=0;
        }
        $sql = "UPDATE category set status='$status' WHERE id='$id'";
        mysqli_query($conn,$sql);
        redirect("category.php");
    }

}

$sql = "SELECT * FROM category ORDER BY order_number";
$res = mysqli_query($conn, $sql);



include("include/top.php");
?>

<?php
if(isset($_SESSION['ADD']) || isset($_SESSION['EDIT'])){
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
           <?php 
           if(isset( $_SESSION['ADD'])){
            echo $_SESSION['ADD'];
           }
           if(isset( $_SESSION['EDIT'])){
            echo $_SESSION['EDIT'];
           } 
           ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php
    if(isset($_SESSION['ADD'])){
        unset($_SESSION['ADD']);
    }
    if(isset($_SESSION['EDIT'])){
        unset($_SESSION['EDIT']);
    }
}
?>

<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Category Master</h1>
        <a href="manage_category.php" class="add_link">Add Category</a>
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>Sr No. #</th>
                                <th>Category</th>
                                <th>Category Number</th>
                                <th>Actions</th>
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
                                        <td><?php echo $row['order_number']?></td>
                            
                                        <td>
                                            <a href="manage_category.php?id=<?php echo $row['id']?>"><label class="badge badge-success cursor">Edit </label></a> &nbsp;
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