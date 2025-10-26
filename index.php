<?php include("include/header.php") ?>
<!-- ################## addition picture ################ -->
<?php
$sqlforbanner = mysqli_query($conn,"SELECT * FROM banner WHERE status=1 ORDER BY id DESC LIMIT 1");
$rowforbanner = mysqli_fetch_assoc($sqlforbanner);
?>
<div class="picture" style="background: url(<?php
if(!empty($rowforbanner['image'])){
    echo SITE_BANNER_IMAGE.$rowforbanner['image'];
}else{
    echo FRONT_SITE_PATH."assets/img/product/banner.jpg";
}
?>);position: relative;height: 70vh;background-repeat: no-repeat;background-size:cover;color:rgba(0, 0, 0, 0.4);opacity: 0.9; ">
    <div class="picture-text text-algin-left">
        <h1 class=" text-white color" style="color:#e51312 !important;"><?php
        if(!empty($rowforbanner['heading'])){
            echo $rowforbanner['heading'];
        }else{
            echo "Welcome to City Street";
        }
        ?> </h1>
        <h3 class="text-white"><?php 
         if(!empty($rowforbanner['sub_heading'])){
            echo $rowforbanner['sub_heading'];
        }else{
            echo "Look at our New Collections";
        }
        ?></h3>
        <!-- <h1 class="text-white">Flash <span class="color">60%</span> </h1> -->
        <!-- <a href="<?php echo FRONT_SITE_PATH ?>index" class="text-white but ">Shop</a> -->
    </div>
</div>

<div class="breadcrumb-area gray-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="index">Home &nbsp; /</a></li>

            </ul>
        </div>
    </div>
</div>
<div class="shop-page-area pt-100 pb-100">
    <div class="container">
        <div class="row flex-row-reverse">
            <div class="col-lg-9">
                <div class="breadcrumb-area gray-bg mb-3">
                    <div class="container">
                        <div class="breadcrumb-content">
                            <ul>
                                <li style="font-size:20px">New Arrivals</li>

                            </ul>
                        </div>
                    </div>
                </div>
                <!-- <div class="banner-area pb-30">
                    <a href="product-details.html"><img alt="" src="assets/img/pics/Grey Brown Minimalist Summer season collections Banner Landscape.jpg"></a>
                </div> -->

                <div class="grid-list-product-wrapper">
                    <div class="product-grid product-view pb-20">
                        <div class="row">

                            <?php
                            $queryforpro = mysqli_query($conn, "SELECT * FROM `product` WHERE status=1 ORDER BY id DESC LIMIT 6");
                            if (mysqli_num_rows($queryforpro) > 0) {
                                while($rowforpro = mysqli_fetch_assoc($queryforpro)){
                                    $cat_id = $rowforpro['category_id'];
                                    $catquery = mysqli_query($conn,"SELECT url FROM category WHERE id='$cat_id'");
                                    $rowfor_catid =  mysqli_fetch_assoc($catquery);
                            ?>
                                <div class="product-width col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12 mb-30">
                                    <div class="product-wrapper">
                                        <div class="product-img">
                                            <a href="product_detail?pid=<?php echo $rowforpro['id']?>&category=<?php
                                            echo $rowfor_catid['url']
                                            ?>">
                                                <img src="<?php echo SITE_PRODUCT_IMAGE.$rowforpro['image']?>" alt="">
                                            </a>
                                        </div>
                                        <div class="product-content text-center">
                                            <h4>
                                                <a href="product_detail?pid=<?php echo $rowforpro['id']?>&category=<?php
                                            echo $rowfor_catid['url']
                                            ?>"><?php echo $rowforpro['product']?> </a>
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
                                echo "<div class='product-width  col-12 mb-30'><h3>No New Products to display</h3></div>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="shop-sidebar-wrapper gray-bg-7 shop-sidebar-mrg">
                    <div class="shop-widget">
                        <h4 class="shop-sidebar-title">Shop By Categories</h4>
                        <div class="shop-catigory">
                            <ul id="faq">
                                <?php
                                $queryforcat = mysqli_query($conn,"SELECT * FROM category WHERE status=1 ORDER BY order_number ASC");
                                if (mysqli_num_rows($queryforcat) > 0) {
                                    while($rowforcat = mysqli_fetch_assoc($queryforcat)){
                                ?>
                                <li> <a href="category?id=<?php echo $rowforcat['id'] ?> "><?php echo $rowforcat['category'] ?></a> </li>
                               
                                <?php
                                } }else{
                                    echo "No Category to Display";
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ############# addition pagination ########## -->

            <!-- <div class="container self">
                <div class="pagination p12">
                    <ul>
                        <a href="#">
                            <li>Previous</li>
                        </a>
                        <a href="#" class="is-active">
                            <li>1</li>
                        </a>
                        <a href="#">
                            <li>2</li>
                        </a>

                        <a href="#">
                            <li>3</li>
                        </a>
                        <a href="#">
                            <li>Next</li>
                        </a>
                    </ul>
                </div>
            </div> -->

        </div>
    </div>
</div>

<!-- ################## addition Explore ################### -->

<div class="explore pb-3 ">
    <h1 class="text-center">Explore More</h1>
</div>

<div class="cards-list explore pb-4">

    <div class="card 2">
        <div class="card_image">
            <img src="./assets/img/product/different-type-makeup-products-black-backdrop.jpg" />
        </div>
        <div class="card_title title-white">
            <p>Cosmetics products</p>
        </div>
    </div>

    <div class="card 3">
        <div class="card_image">
            <img src="./assets/img/product/fashionable-couple-love-posing.jpg" />
        </div>
        <div class="card_title">
            <p>Couple Dressing</p>
        </div>
    </div>

    <div class="card 4">
        <div class="card_image">
            <img src="./assets/img/product/mother-father-daughter-sitting-floor.jpg" />
        </div>
        <div class="card_title title-black">
            <p>Family Dressing</p>
        </div>
    </div>

</div>

<?php include("include/footer.php") ?>