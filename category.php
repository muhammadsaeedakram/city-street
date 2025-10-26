<?php include("include/header.php") ?>
<?php
if(isset($_GET['id']) && $_GET['id'] !=""){
    $cat_id = $_GET['id'];
    $cat_query_res = mysqli_query($conn, "SELECT * FROM `category` WHERE id='$cat_id'");
    if (mysqli_num_rows($cat_query_res) == 0) {
        include("page_not_found.php");
    }

}else{
    redirect("index");
}
?>

<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="index">Home</a></li>
                <?php
                 $queryforcat = mysqli_query($conn,"SELECT category FROM category WHERE status=1 AND id = '$cat_id'");
                 $rowforcat = mysqli_fetch_assoc($queryforcat);
                ?>
                <li class="active"><?php echo $rowforcat['category']?> </li>

            </ul>
        </div>
    </div>
</div>
<div class="shop-page-area pt-100 pb-100">
    <div class="container">
        <div class="row flex-row-reverse">
            <div class="col-lg-12">
                

                <div class="grid-list-product-wrapper">
                    <div class="product-grid product-view pb-20">
                        <div class="row">

                            <?php
                            $queryforpro = mysqli_query($conn, "SELECT * FROM `product` WHERE category_id='$cat_id' AND status=1 ORDER BY id DESC ");
                            if (mysqli_num_rows($queryforpro) > 0) {
                                while($rowforpro = mysqli_fetch_assoc($queryforpro)){
                                    $cat_id = $rowforpro['category_id'];
                                    $catquery = mysqli_query($conn,"SELECT url FROM category WHERE id='$cat_id'");
                                    $rowfor_catid =  mysqli_fetch_assoc($catquery);
                            ?>
                                <div class="product-width col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-30">
                                    <div class="product-wrapper">
                                        <div class="product-img">

                                            <a href="product_detail?pid=<?php echo $rowforpro['id']?>&category=<?php echo $rowfor_catid['url']?>">

                                                <img src="<?php echo SITE_PRODUCT_IMAGE.$rowforpro['image']?>" alt="">
                                            </a>
                                        </div>
                                        <div class="product-content text-center">
                                            <h4>
                                                <a href=""><?php echo $rowforpro['product']?> </a>
                                            </h4>
                                            <div class="product-price-wrapper">
                                                <span class="color">Rs.<?php echo $rowforpro['price']?>&nbsp;PKR</span>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php
                                }
                            } else {
                                echo "<div class='product-width col-12 mb-30'>
                                <h3>No New Products to display</h3></div>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            

           

        </div>
    </div>
</div>





<?php include("include/footer.php") ?>