<?php
include("connection.php");
include("fetch.php");


    $fn                 = $_POST["fn"];
    $width              = $_POST["width"];
    $height             = $_POST["height"];
    $uid                = $_POST["uid"];
    $realfilename       = $_POST["rfn"];
    $file_size          = $_POST["fsize"];
    
    $mb_size = (int)$file_size / 1024 / 1024;

    file_put_contents("fast2.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);

    $timeoutsecond = 50;
    if ($mb_size < 10)
    {
        $timeoutsecond = ceil($mb_size / 0.01);
        
    }
    else
    {
        $timeoutsecond = ceil($mb_size / 5);
    }
    $timeoutsecond = 3000;
    
    
    
    $data = "fn=".$fn."&site=ttrepro&width=".$width."&height=".$height."&rfn=".$realfilename."&uid=".$uid;
    //$link = "https://upandconverts.com/code/createthumbnail.php";
    $link = "https://uploadtt.ttrepro.nl/code/createthumbnailfast2.php";
    $result = post_data($link,$data,$timeoutsecond);
    
    
    echo $result;
    
    
    
    
    file_put_contents("fast2.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
    
    if (strlen($result) == 0)
    {
        $result = "response bos";
    }
    file_put_contents("fast2.txt",$result.PHP_EOL,FILE_APPEND);
        







?>