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
        $sql = "DELETE FROM contact_us WHERE id ='$id'";
        mysqli_query($conn,$sql);
        redirect("contact_us.php");
    }
    

}

$sql = "SELECT * FROM contact_us ORDER BY id desc";
$res = mysqli_query($conn, $sql);



include("include/top.php");
?>
<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Contact us</h1>
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>Sr No. #</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Action</th>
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
                                        <td><?php echo $row['subject']?></td>
                                        <td><?php echo $row['message']?></td>
                            
                                        <td>
                                            
                                    
                                            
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