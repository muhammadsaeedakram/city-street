<?php include("include/header.php") ?>
<?php
if (isset($_GET['pid']) && $_GET['pid'] != "" && isset($_GET['category']) && $_GET['category'] != "") {

    $pid = $_GET['pid'];
    $pro_query_res = mysqli_query($conn, "SELECT * FROM `product` WHERE id='$pid'");
    if (mysqli_num_rows($pro_query_res) == 0) {
        include("page_not_found.php");
    }
    $product = mysqli_fetch_assoc($pro_query_res);
    $product_id = $product['id'];
    $product_name = $product['product'];
    $product_detail = $product['product_detail'];
    $product_image = $product['image'];
    $product_price = $product['price'];
    $product_cat_id = $product['category_id'];

} else {
    redirect("index");
}
?>

<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="index">Home</a></li>
                <?php
                $cat_query_res = mysqli_query($conn, "SELECT * FROM `category` WHERE id='$product_cat_id'");
                $rowforcatquery = mysqli_fetch_assoc($cat_query_res);
                ?>
                <li><a href="category?id=<?php echo $rowforcatquery['id'] ?> "><?php echo $rowforcatquery['category'] ?></a></li>

                <li class="active">
                    <?php echo $product_name ?>
                </li>

            </ul>
        </div>
    </div>
</div>



<div class="container my-5">
    <div class="row">
        <div class="col-lg-6">
            <img height="450px" class="w-100 shadow" src="<?php echo SITE_PRODUCT_IMAGE . $product_image ?>" />
        </div>
        <div class="col-lg-6">
            <div class="p-5 mt-2">
                <h1 class="display-4">
                    <?php echo $product_name ?>
                </h1>
                <p style="border-bottom: 1px solid #e1e1e1;font-size:18px;padding-bottom:3px">
                    Rs.
                    <?php echo $product_price ?>&nbsp;PKR
                </p>

                <p class="">
                    <?php echo $product_detail ?>
                </p>
                <label class="font-18 font-weight-medium">SIZE</label>
                <div class="radio_option mt-1 mb-3">
               
                    <?php
                    $queryfordetail = mysqli_query($conn, "SELECT * FROM `product_detail` WHERE product_id='$pid' AND status=1");
                    if (mysqli_num_rows($queryfordetail) > 0) {
                        $loop=1;
                        while ($rowfordetail = mysqli_fetch_assoc($queryfordetail)) {
                            ?>
                            <input type="radio" name="size_<?php echo  $product_id  ?>"
                            <?php
                            if($loop==1){
                                echo"checked";
                            }
                            ?>
                             value="<?php echo $rowfordetail['id'] ?>"
                             id="rad_<?php echo $rowfordetail['id'] ?>">

                            <label for="rad_<?php echo $rowfordetail['id'] ?>"><?php echo $rowfordetail['attribute'] ?></label>&nbsp;
                            <?php
                            $loop++;
                        }
                         
                    } else {
                        echo "<p>No size is available</p>";
                    }
                    ?>
                </div>
                <label class="font-18 font-weight-medium">QUANTITY</label>
                <select class="addtocart_qty" name="" id="qty_<?php echo $product_id  ?>">

                    <?php
                    for ($i = 1; $i <= 10; $i++) {
                        ?>
                        <option value="<?php echo $i ?>"><?php echo $i ?> </option>
                        <?php
                    }
                    ?>
                </select>
                <a href="javascript:void(0)" onclick="addto_cart(<?php echo $product_id ?>,'add')"
                    class="btn btn-lg btn-dark rounded mt-3 ">Add to Cart</a>
            </div>
        </div>
    </div>
</div>



<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h3>You may also like</h3>
        </div>
    </div>
    <div class="row">
        <?php
        $other_query_res = mysqli_query($conn, "SELECT * FROM `product` WHERE category_id='$product_cat_id' AND product NOT LIKE '%$product_name%' LIMIT 3");
        if (mysqli_num_rows($other_query_res) > 0) {
            while ($productforother = mysqli_fetch_assoc($other_query_res)) {
                $cat_id = $productforother['category_id'];
                $catquery = mysqli_query($conn, "SELECT url FROM category WHERE id='$cat_id'");
                $rowfor_catid = mysqli_fetch_assoc($catquery);
                ?>
                <div class="col-lg-4">
                    <a href="product_detail?pid=<?php echo $productforother['id'] ?>&category=<?php echo $rowfor_catid['url'] ?>">
                        <img height="300px" class="w-100" src="<?php echo SITE_PRODUCT_IMAGE . $productforother['image'] ?>">
                    </a>

                    <div class="product-content text-center">
                        <h4>
                            <a href="">
                                <?php echo $productforother['product'] ?>
                            </a>
                        </h4>
                        <div class="product-price-wrapper">
                            <span class="color">Rs.
                                <?php echo $productforother['price'] ?>&nbsp;PKR
                            </span>

                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12'><h5> No other Product to Display</h5></div>";
        }

        ?>






    </div>
</div>










<?php include("include/footer.php") ?>