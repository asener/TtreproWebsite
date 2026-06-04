<?php

    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

  
    $base_url = Mage::getBaseUrl();
    $base_url = str_replace("index.php/","",$base_url);
    $url = $base_url."production/create_invoice.php";
    $url = $base_url."production/create_invoice.php";

    $params = array(
                    "inc" => "1500000287"
                    );
    $snc = httpPost($url,$params);
    
    
    function httpPost($url,$params) {
        $postData = '';
        foreach($params as $k => $v) {
            $postData .= $k . '='.$v.'&';
        }
        rtrim($postData, '&');
        
        $ch = curl_init();
        
        curl_setopt($ch,CURLOPT_URL,$url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch,CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, count($postData));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        
        $output=curl_exec($ch);
        
        curl_close($ch);
        return $output;
    }
    
    
?>
