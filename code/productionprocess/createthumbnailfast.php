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

    file_put_contents("fast.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);

    $timeoutsecond = 50;
    if ($mb_size < 10)
    {
        $timeoutsecond = ceil($mb_size / 0.01);
        
    }
    else
    {
        $timeoutsecond = ceil($mb_size / 5);
    }
    $timeoutsecond = 1000;
    
    
    
    $data = "fn=".$fn."&width=".$width."&height=".$height."&rfn=".$realfilename."&uid=".$uid;
    //$link = "https://upandconverts.com/code/createthumbnail.php";
    $link = "https://uploadtt.ttrepro.nl/code/createthumbnailfast.php";
    $result = post_data($link,$data,$timeoutsecond);
    
    file_put_contents("fast.txt",$result.PHP_EOL,FILE_APPEND);
    
    $srg = "select incoming_json from file_conversion where source_file = '".$fn."' order by id desc limit 1";
    $result = fetchOne($mysqli,$srg);

    
    
    $result_array2 = [];
    if (strlen($result) > 0)
    {
        $result_array = json_decode($result,true);
        
        foreach ($result_array as $result_arr)
        {
            $file       =   $result_arr["file"];
            $filedata   =   $result_arr["filedata"];
            $thumbnail  =   $result_arr["thumbnail"];
            
            $filename   =   $result_arr["filename"];
            $filename2  =   $result_arr["filename2"];
            $uid        =   $result_arr["uid"];
            $filesize   =   $result_arr["filesize"];
            $stat       =   $result_arr["stat"];
            
            $new_arr = [];
            $new_arr["file"] = $file;
            $new_arr["filedata"] = $filedata;
            $new_arr["thumbnail"] = $thumbnail;
            $new_arr["filename"] = $filename;
            $new_arr["filename2"] = $filename2;
            $new_arr["uid"] = $uid;
            $new_arr["filesize"] = $filesize;
            $new_arr["stat"] = $stat;
            
            $result_array2[] = $new_arr;
        }
        echo json_encode($result_array2);
    }
    
    
    
    
    
    
    
    file_put_contents("fast.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
    
    if (strlen($result) == 0)
    {
        $result = "response bos";
    }
    file_put_contents("fast.txt",$result.PHP_EOL,FILE_APPEND);
        







?>