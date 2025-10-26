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
        $sql = "DELETE FROM banner WHERE id ='$id'";
        mysqli_query($conn,$sql);
        redirect("banner.php");
    }
    if($type=="active" || $type=='deactive'){
        $status = 1;
        if($type=='deactive'){
            $status=0;
        }
        $sql = "UPDATE banner set status='$status' WHERE id='$id'";
        mysqli_query($conn,$sql);
        redirect("banner.php");
    }

}

$sql = "SELECT * FROM banner ORDER BY id DESC";
$res = mysqli_query($conn, $sql);



include("include/top.php");
?>

<?php
if(isset($_SESSION['BANNER_ADD']) || isset($_SESSION['BANNER_EDIT'])){
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
           <?php 
           if(isset( $_SESSION['BANNER_ADD'])){
            echo $_SESSION['BANNER_ADD'];
           }
           if(isset( $_SESSION['BANNER_EDIT'])){
            echo $_SESSION['BANNER_EDIT'];
           } 
           ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php
    if(isset($_SESSION['BANNER_ADD'])){
        unset($_SESSION['BANNER_ADD']);
    }
    if(isset($_SESSION['BANNER_EDIT'])){
        unset($_SESSION['BANNER_EDIT']);
    }
}
?>


<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Banner Master</h1>
        <a href="manage_banner.php" class="add_link">Add banner</a>
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>Sr No. #</th>
                                <th>Image</th>
                                <th>Heading</th>
                                <th>Sub Heading</th>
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
                                        <td><a target="_blank" href="<?php echo SITE_BANNER_IMAGE.$row['image']?>"><img src="<?php echo SITE_BANNER_IMAGE.$row['image']?>" > </a></td>
                                        <td><?php echo $row['heading']?></td>
                                        <td><?php echo $row['sub_heading']?></td>
                            
                                        <td>
                                            <a href="manage_banner.php?id=<?php echo $row['id']?>"><label class="badge badge-success cursor">Edit </label></a> &nbsp;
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
                                            
                                            <a href="?id=<?php echo $row['id']?>&type=delete"><label class="badge badge-info red_danger cursor">Delete </label></a>
                                            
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