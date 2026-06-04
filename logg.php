<?php
    $domain = "ttrepro.nl";
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://'.$domain.'/rest/V1/integration/admin/token',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => array('username' => 'alisener2','password' => 'qgHXiOH43xky0Yh6rGMhnYQy1'),
      CURLOPT_HTTPHEADER => array(''),
      CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false
    ));
    
    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);
    
    echo $token;
    
    $customer_email = "asener1980@gmail.com";
    $customer_pass = "A0134625675";
    $lnk = "https://".$domain."/rest/V1/customers/authenticate/".$customer_email."/".$customer_pass;
    
    echo $lnk;
    
    
    
     $ch = curl_init($lnk);
     curl_setopt($ch,CURLOPT_CUSTOMREQUEST,"GET");
     
     curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
     
         curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Authorization: Bearer " . json_decode($token)));

     
     curl_setopt($ch,CURLOPT_SSL_VERIFYPEER,false);
     
     $result = curl_exec($ch);
     var_dump($result);
     curl_close($ch);
     
     
     




?>