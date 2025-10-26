<?php
session_start();
include("include/contant.php");
include("include/dbconnect.php");
include("include/function.php");


 $attr = get_safe ($_POST['attr']);
 $type = get_safe ($_POST['type']);


if($type=="add"){
    $qty = get_safe ($_POST['qty']);

    if(isset($_SESSION['USER_ID'])){
        $user_id = $_SESSION['USER_ID'];
        manageUserCart($user_id,$attr,$qty);
    }else{
        $_SESSION['cart'][$attr]['qty']=$qty;
     
    }

    $userfullcart = userfullcart();
    $totalprice = 0;
    foreach ($userfullcart as $list) {
        $totalprice = $totalprice + ($list['qty']*$list['price']);
    }

    $getproductdetail = getproductdetailbyid($attr);
	$price =$getproductdetail['price'];
	$product=$getproductdetail['product'];
	$image =$getproductdetail['image'];

    $totalproduct = count(userfullcart());

    $arr = array("totalCartproduct"=> $totalproduct , "totalprice"=>$totalprice, "price"=>$price, "product"=>$product, "image"=>$image);
    echo json_encode($arr);
    
}



if($type=="delete"){
    removeproductfromcart($attr);
    $userfullcart = userfullcart();
    $totaldish = count($userfullcart);
    $totalprice = 0;
    foreach ($userfullcart as $list) {
        $totalprice = $totalprice + ($list['qty']*$list['price']);
    }

    $arr = array("totalCartdish"=> $totaldish , "totalprice"=>$totalprice);
    echo json_encode($arr);
}


?>