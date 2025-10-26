<?php
include("include/header.php");

?>
<div class="cart-main-area pt-95 pb-100">
            <div class="container">
                <h3 class="page-title">Your cart items</h3>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <form method="post">
                            <?php
                              $cartArr = userfullcart();
                              if(count($cartArr)>0){

                            ?>
                            <div class="table-content table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Product Name</th>
                                            <th>Unit Price</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                            <th>action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                      
                                        foreach($cartArr as $key=> $list){

                                        
                                        ?>
                                        <tr>
                                            <td class="product-thumbnail">
                                                <a href="#"><img width="80px" src="<?php echo SITE_PRODUCT_IMAGE.$list['image']?>" alt=""></a>
                                            </td>
                                            <td class="product-name"><a href="#"><?php echo $list['product']?></a></td>
                                            <td class="product-price-cart"><span class="amount"><?php echo $list['price']?>&nbsp;PKR</span></td>
                                            <td class="product-quantity">
                                                <div class="cart-plus-minus">
                                                    <input class="cart-plus-minus-box" type="text" name="qty[<?php echo $key?>][]" value="<?php echo $list['qty']?>">
                                                </div>
                                            </td>
                                            <td class="product-subtotal"><?php echo $list['price']*$list['qty']?>&nbsp;PKR</td>
                                            <td class="product-remove">
                                                
                                                <a href="javascript:void(0)" onclick="delete_cart(<?php echo $key?>,'load')"><i class="fa fa-times"></i></a>
                                           </td>
                                        </tr>
                                        <?php  }?>
                                        
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 text-right">
                                    <h4>
                                     Total Price : <span class="font-weight-bold"> Rs.&nbsp;<?php echo $totalprice?></span>
                                    </h4>
                                    
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="cart-shiping-update-wrapper">
                                        <div class="cart-shiping-update">
                                            <a href="<?php echo FRONT_SITE_PATH?>index">Continue Shopping</a>
                                        </div>
                                        <div class="cart-clear">
                                            <button name="update_cart">Update Shopping Cart</button>
                                            <a href="<?php echo FRONT_SITE_PATH?>checkout">Checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                              }else{
                                echo "Empty Cart";
                              }
                            ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<?php include("include/footer.php")?>