<?php
include("connection.php");
include("fetch.php");

    $no                 = $_POST["no"];
    $fn                 = $_POST["fn"];
    $width              = $_POST["width"];
    $height             = $_POST["height"];
    $uid                = $_POST["uid"];
    $realfilename       = $_POST["rfn"];
    $file_size          = $_POST["fsize"];
    
    $mb_size = (int)$file_size / 1024 / 1024;

    file_put_contents("fast3.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);

    $timeoutsecond = 50;
    if ($mb_size < 10)
    {
        $timeoutsecond = ceil($mb_size / 0.01);
        
    }
    else
    {
        $timeoutsecond = ceil($mb_size / 5);
    }
    $timeoutsecond = 10000;
    
    
    
    $data = "fn=".$fn."&site=ttrepro&width=".$width."&height=".$height."&rfn=".$realfilename."&uid=".$uid;
    //$link = "https://upandconverts.com/code/createthumbnail.php";
    $link = "https://uploadtt.ttrepro.nl/code/createthumbnailfast2.php";
    $result = post_data($link,$data,$timeoutsecond);
    
    
    echo $result;
    
    
    $arr = json_decode($result,true);
    
    $arr = $arr[0];
    
    $fff = $arr["file"];
    $ttt = $arr["thumbnail"];
    
    $update_srg = "update infogratic_uploadfilelist 
                                                    set download_file_link = '".$fff."',
                                                        download_local_link = '".$fff."', 
                                                        download_thumbnail_link = '".$ttt."',
                                                        waitingforfile = 0,
                                                        checkforfile = 1,
                                                        version = (version + 1),
                                                        productionbona_printed = 0,
                                                        file_downloaded = 0 where id = ".$no;
    $mysqli->query($update_srg);
    
    
    
    
    
    
    file_put_contents("fast3.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
    
    if (strlen($result) == 0)
    {
        $result = "response bos";
    }
    file_put_contents("fast3.txt",$result.PHP_EOL,FILE_APPEND);
        







?>