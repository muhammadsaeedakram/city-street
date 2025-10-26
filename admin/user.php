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
    if($type=="active" || $type=='deactive'){
        $status = 1;
        if($type=='deactive'){
            $status=0;
        }
        $sql = "UPDATE user set status='$status' WHERE id='$id'";
        mysqli_query($conn,$sql);
        redirect("user.php");
    }

}

$sql = "SELECT * FROM user";
$res = mysqli_query($conn, $sql);



include("include/top.php");
?>
<div class="card">
    <div class="card-body">
        <h1 class="grid_title">User Master</h1>
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>Sr No. #</th>
                                <th>Name</th>
                                <th> Email</th>
                                <th> Mobile</th>
                                <th> Added on</th>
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
                                        <td><?php echo $row['name']?></td>
                                        <td><?php echo $row['email']?></td>
                                        <td><?php echo $row['mobile']?></td>
                                        <td>
                                            <?php
                                             $date_str = strtotime($row['added_on']);
                                             echo date("d-m-Y",$date_str);

                                            ?>
                                             </td>
                            
                                        <td>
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