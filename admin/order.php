<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");

$sql = "SELECT order_master.*,order_status.order_status as order_status_str FROM order_master INNER JOIN order_status ON 
order_master.order_status = order_status.id
ORDER BY id DESC";
$res = mysqli_query($conn, $sql);



include("include/top.php");
?>
<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Order Master</h1>
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th width="5%" >Order Id</th>
                                <th width="5%" >Name</th>
                                <th width="10%" > Email</th>
                                <th width="10%" > Address</th>
                                <th width="10%" > Mobile</th>
                                <th width="10%" > Order Details</th>
                                <th width="10%" > Order Price</th>
                                <th width="10%" > Payment Status</th>
                                <th width="10%" > Order Status</th>
                                <th width="10%" > Added on</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($res) > 0){
                    
                                while ($row = mysqli_fetch_assoc($res)) {
                            ?>
                                    <tr>
                                        <td><?php echo $row['id']?></td>
                                        <td><?php echo $row['name']?></td>
                                        <td><?php echo $row['email']?></td>
                                        <td><?php echo $row['address']?></td>
                                       
                                        <td><?php echo $row['mobile']?></td>
                                        <td><a href="order_details.php?order_id=<?php echo $row['id']?>" class="btn btn-success px-3 py-2">View </a></td>
                                        <td><?php echo $row['total_price']?></td>
                                        <td>
                                        <div class="payment_status_<?php echo $row['payment_status']?>">
                                        <?php echo ucfirst($row['payment_status'])?>
                                        </div>
                                       
                                        </td>
                                        <td>
                                        <div class="order_status_<?php echo $row['order_status_str']?>">
                                        <?php echo $row['order_status_str']?>
                                        </div>    
                                        </td>
                                        <td>
                                            <?php
                                             $date_str = strtotime($row['added_on']);
                                             echo date("h:i d-m-Y",$date_str);

                                            ?>
                                             </td>
                            
                                    
                                    
                                    </tr>
                                <?php 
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