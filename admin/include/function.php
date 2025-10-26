<?php
function pr($arr){
    echo"<pre>";
    print_r($arr);
    echo"</pre>";
}

function prx($arr){
    echo"<pre>";
    print_r($arr);
    echo"</pre>";
    die();
}

function get_safe($str){
    global $conn;
    $str = mysqli_escape_string($conn,$str);
    $str = trim($str);
    return $str;
}

function redirect($link){
    ?>
    <script>
        window.location.href="<?php echo $link ?>"
    </script>
    <?php
    die();
}
?>