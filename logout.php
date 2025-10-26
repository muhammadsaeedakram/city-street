<?php
include("include/function.php");
include("include/contant.php");
session_start();
unset($_SESSION['USER_ID']);
unset($_SESSION['NAME']);
session_destroy();
redirect(FRONT_SITE_PATH."login_register");

?>