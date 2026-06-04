<?php
	include("connection.php");
	include("fetch.php");
	$site    = $_POST["site"];
	$cart_id = $_POST["cart_id"];
	$m 		 = $_POST["m"];
	
	$params = "m=getcartprice&site=".$site."&cart_id=".$cart_id;
	$link   = "https://apisn.alisener.com.tr/code/getcartpricem2/calculate_cart.php"; 
	$snc = post_data($link,$params);
	echo $snc;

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
