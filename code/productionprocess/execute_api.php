<?php

$json = $_POST["json"];
$lnk = $_POST["lnk"];


	$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => "https://".$_SERVER['SERVER_NAME']."/".$lnk,
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => "",
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 30,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => "POST",
	  CURLOPT_POSTFIELDS => $json,
	  CURLOPT_HTTPHEADER => array(
	    "cache-control: no-cache",
	    "content-type: application/json",
	    "postman-token: 852f60f2-52fd-b6b9-b840-3c8a24e0a9f8"
	  ),
	));

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

	if ($err) {
		  file_put_contents("err.txt", $err);
		} else {
		  file_put_contents("err.txt", $response);
		}



?>