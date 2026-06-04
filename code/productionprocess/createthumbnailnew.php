<?php

    $c                  = $_POST["c"];
    $site               = $_POST["site"];
    $qid                = $_POST["qid"];
    $fn                 = $_POST["fn"];
    $uid                = $_POST["uid"];
    $rn                 = $_POST["rn"];
    $width              = $_POST["width"];
    $height             = $_POST["height"];


    $data = "c=".$c."&site=".$site."&qid=".$qid."&fn=".$fn."&uid=".$uid."&rn=".$rn."&width=".$width."&height=".$height;
    //$link = "https://upandconverts.com/code/createthumbnail.php";
    $link = "https://uploadtt.ttrepro.nl/code/createthumbnailnew.php";
    $result = post_data($link,$data);

echo $result;


function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}




?>