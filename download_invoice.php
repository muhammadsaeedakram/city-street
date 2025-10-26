<?php
session_start();
include("include/contant.php");
include("include/dbconnect.php");
include("include/function.php");
include("vendor/autoload.php");


if(!isset($_SESSION['USER_ID'])){
    redirect(FRONT_SITE_PATH.'index');
}


if(isset($_GET['id']) && $_GET['id']>0){
    $id = get_safe($_GET['id']);
    $ordereml = orderEmail($id);

    
    $mpdf = new \Mpdf\Mpdf();
    $mpdf-> WriteHTML($ordereml);
    $file = time().'.pdf';
    $mpdf->Output($file,'D');
}
?>