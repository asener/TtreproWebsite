<?php
    $userId = "280fdc81-e57c-4ba3-b3c1-c4be98f6ecda";
    $key = "4cf4506b-bb0f-4a46-a745-d1a1d4e0dfeb";
    
    //$userId = Mage::getStoreConfig('carriers/dhlparcel/api_user', Mage::app()->getStore());
    //$key = Mage::getStoreConfig('carriers/dhlparcel/api_key', Mage::app()->getStore());


    $labelId = $_GET["l"];



    $aut = [];
    $aut["userId"] = $userId;
    $aut["key"] = $key;
    
    $auth = json_encode($aut);
    
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, 'https://api-gw.dhlparcel.nl/authenticate/api-key');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $auth);
    curl_setopt($ch, CURLOPT_POST, 1);
    
    $headers = array();
    $headers[] = 'Accept: application/json';
    $headers[] = 'Content-Type: application/json';
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);


    
    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
    }
    curl_close($ch);
    
    $json = json_decode($result,true);


    
    $accessToken =  $json["accessToken"];

        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://api-gw.dhlparcel.nl/labels/'.$labelId);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        
        
        $headers = array();
        $headers[] = 'Accept: application/json';
        $headers[] = 'Authorization: Bearer '.$accessToken;
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);


        
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);

        $json = json_decode($result,true);

        $data = base64_decode($json["pdf"]);
        header('Content-Type: application/pdf');
        echo $data;





?>