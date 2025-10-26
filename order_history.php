<?php include("include/header.php");
$uid = $_SESSION['USER_ID'];
$sql = "SELECT order_master.*,order_status.order_status as order_status_str FROM order_master INNER JOIN order_status ON 
order_master.order_status = order_status.id WHERE order_master.user_id = '$uid'
ORDER BY id DESC";
$res = mysqli_query($conn, $sql);

?>

<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="<?php echo FRONT_SITE_PATH ?>index">Home</a></li>
                <li class="active"> Order History </li>
            </ul>
        </div>
    </div>
</div>
<div class="contact-area pt-100 pb-100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive" style="border: 1px solid #e9ecef;">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>Order Id</th>
                                <th> Address</th>
                                <th class="text-center"> Order Details</th>
                                <th> Order Price</th>
                                <th> Payment Status</th>
                                <th> Order Status</th>
                                <th> Added on</th>
                                <th> Action</th>
                                <th>Download</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($res) > 0) {

                                while ($row = mysqli_fetch_assoc($res)) {
                                    $order_id =$row['id'];
                            ?>
                                    <tr>
                                        <td>
                                            <?php echo $row['id'] ?>
                                        </td>

                                        <td>
                                            <?php echo $row['address'] ?>
                                        </td>


                                        <td>
                                            <div class="table-responsive ">
                                                <table id="order-listing" class="table ">
                                                    <thead>
                                                        <tr>

                                                            <th>Dish</th>
                                                            <th>Dish Details</th>
                                                            <th>Price</th>
                                                            <th>Quantity</th>


                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                $sqlfordish = "SELECT product.product ,product_detail.attribute , order_detail.price , order_detail.qty FROM product,product_detail,order_detail WHERE
                order_detail.order_id = $order_id AND
                order_detail.product_detail_id = product_detail.id AND
                product_detail.product_id = product.id
                ";
                $res1 = mysqli_query($conn, $sqlfordish);
                    if (mysqli_num_rows($res1) > 0) {

                    while ($rowfordish = mysqli_fetch_assoc($res1)) {
                    ?>
                        <tr>
                            <td>
                                <?php echo $rowfordish['product'] ?>
                            </td>
                        <td>
                                <?php echo $rowfordish['attribute'] ?>
                        </td>
                        <td>
                                <?php echo $rowfordish['price'] ?>
                        </td>
                        <td>
                                <?php echo $rowfordish['qty'] ?>
                        </td>




                        </tr>

                                                        <?php
                                                            }
                                                        }
                                                        ?>


                                                    </tbody>
                                                </table>


                                            </div>
                                        </td>
                                        <td>
                                            <?php echo $row['total_price'] ?>
                                        </td>
                                        <td>
                                            <div class="payment_status_<?php echo $row['payment_status'] ?>">
                                                <?php echo ucfirst($row['payment_status']) ?>
                                            </div>

                                        </td>
                                        <td>
                                            <?php echo $row['order_status_str'] ?>
                                        </td>
                                        <td>
                                            <?php
                                            $date_str = strtotime($row['added_on']);
                                            echo date("h:i d-m-Y", $date_str);

                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if($row['order_status']=='2'){
                                                ?>
                                                 <a style="opacity:50%;color:white" disabled class="btn btn-danger">Cancel</a>
                                                <?php
                                            }else{
                                                ?>
                                            <a href="order_cancel.php?id=<?php
                                            echo $row['id']?>" onclick="confirm('Are you sure to cancel this order?')" class="btn btn-danger">Cancel</a>
                                                <?php
                                            }
                                            ?>
                                           
                                            
                                        </td>
                                        <td>
                                            <a href="download_invoice.php?id=<?php echo $row['id'] ?>" >
                                            <img src="<?php echo FRONT_SITE_PATH?>/assets/img/icon-img/pdf.png" width="50px" alt="">
                                            </a>
                                           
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

<?php include("include/footer.php") ?>