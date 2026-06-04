<?php

    $c                  = $_POST["c"];
    $site               = $_POST["site"];
    $qid                = $_POST["qid"];
    $fn                 = $_POST["fn"];
    $uid                = $_POST["uid"];


    $data = "c=".$c."&site=".$site."&qid=".$qid."&fn=".$fn."&uid=".$uid;
    $link = "https://upandconverts.com/code/createthumbnail.php";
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