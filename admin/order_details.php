<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");
include("include/contant.php");


if(isset($_GET['order_id']) && $_GET['order_id'] ){
    $order_id = get_safe($_GET['order_id']);

    if(isset($_GET['order_status'])){
        $order_status = get_safe($_GET['order_status']);
        mysqli_query($conn, "update order_master set    order_status='$order_status' where id='$order_id'");
        redirect("http://localhost/city_street/admin/order_details.php?order_id=". $order_id); 
    }

    if(isset($_GET['payment_status'])){
        $payment_status = get_safe($_GET['payment_status']);
        mysqli_query($conn, "update order_master set    payment_status='$payment_status' where id='$order_id'");
        redirect("http://localhost/city_street/admin/order_details.php?order_id=". $order_id); 
    }


   

    // query for order_Status
    $sqlfor_status= mysqli_query($conn,"SELECT order_master.order_status ,order_master.payment_status as payment_status_str, order_status.order_status as order_status__str FROM order_master INNER JOIN order_status ON
    order_master.order_status = order_status.id WHERE order_master.id = '$order_id'
    ");
    $rowforst = mysqli_fetch_assoc($sqlfor_status);
    $st = $rowforst['order_status__str'];
    $payemt_st = $rowforst['payment_status_str'];
    

   

    $sql = "SELECT product.product ,product_detail.attribute , order_detail.qty , order_detail.price FROM product,product_detail,order_detail
    WHERE
    order_detail.order_id = $order_id AND
    order_detail.product_detail_id = product_detail.id AND
    product_detail.product_id = product.id
    ";
    $res = mysqli_query($conn, $sql);
    if(mysqli_num_rows($res)>0){

    }else{
        redirect("index.php");
    }
}else{
    redirect("index.php");
}




include("include/top.php");
?>

<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Order Details</h1>
     
        <div class="grid-box row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>Order Id</th>
                                <th>Product</th>
                                <th>Product Detail</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                           
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($res) > 0){
                           
                                while ($row = mysqli_fetch_assoc($res)) {
                            ?>
                                    <tr>
                                        <td><?php echo $order_id?></td>
                                        <td><?php echo $row['product']?></td>
                                        <td><?php echo $row['attribute']?></td>
                                        <td><?php echo $row['price']?></td>
                                      
                                        <td><?php echo $row['qty']?></td>
                                        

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
                    <?php
                     $order_status = mysqli_query($conn,"SELECT * FROM order_status ORDER BY order_status");
                    ?>
                    
                    <div style="width:30%;margin:20px 1px;">
                    <div style="margin:7px 0px">
                       <h4>Order Status : <?php echo $st  ?></h4> 
                    </div>
                        <select name="" id="order_sttus" onchange="order_sttus()" class="form-control">
                        <option value="">Update Order Status</option>
                            <?php 
                           
                            while($rowforsttus = mysqli_fetch_assoc($order_status)){
                                ?>
                                <option value="<?php echo $rowforsttus['id']?>"><?php echo $rowforsttus['order_status']?></option>
                                <?php
                            }
                            ?>
                         
                        </select>
                    </div>



                    <div style="width:30%;margin:20px 1px;">
                    <div style="margin:7px 0px">
                       <h4>Payment Status :  <?php echo $payemt_st ?></h4> 
                    </div>
                        <select name="" id="payment_status" onchange="payment_status()" class="form-control">
                        <option value="">Update Payment Status</option>
                            <?php 
                                ?>
                                <option value="Success">Success</option>
                                <option value="Pending">Pending</option>
                                <?php
                            
                            ?>
                         
                        </select>
                    </div>
                    


                    <div><a href="order.php" class="btn btn-primary">Back</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function order_sttus(){
        var order_status = $("#order_sttus").val();
        if(order_status !=""){
            var oid = "<?php echo $order_id ?>";

            window.location.href ="http://localhost/city_street/admin/order_details.php?order_id="+ oid+"&order_status="+order_status;
        }
        
    }

    function payment_status(){
        var payment_status = $("#payment_status").val();
        if(payment_status !=""){
            var oid = "<?php echo $order_id ?>";

            window.location.href ="http://localhost/city_street/admin/order_details.php?order_id="+ oid+"&payment_status="+payment_status;
        }
        
    }
</script>
<?php
include("include/footer.php");
?>