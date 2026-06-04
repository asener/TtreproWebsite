<?php
    
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
    
    $country_code = "NL";
    $postcode1    = "3454PT";
    
    
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
    
    $srg = "select * from infogratic_shippingcalc where  distance is   NULL order by RAND() limit 100";
    $results = $readConnection->fetchAll($srg);
    
    foreach ($results as $res){
        $id         = $res["id"];
        $postcode   = $res["postcode"];
        
        $srg2 = "select post_code from postcode_list where post_code like '".$postcode." %' limit 1";
        $postcode2 = $readConnection->fetchOne($srg2);
        $postcode2 = str_replace(" ","",$postcode2);
        echo $postcode2;
        
        $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=$postcode1,".$country_code."&destinations=$postcode2,".$country_code."&mode=driving&language=en-EN&sensor=false&key=AIzaSyA2b8Zh0rzAJQjwDn0_CZ_tHdPXm6G2Sjs";
        
        
        $data = @file_get_contents($url);

   
        
        $result = json_decode($data, true);
        $status = $result["rows"][0]["elements"][0]["status"];
        
        
        if (strlen($status) ==  2){
            $distance = (int)$result["rows"][0]["elements"][0]["distance"]["text"];
            echo $postcode."-----".$distance;
            
            $update_srg = "update infogratic_shippingcalc set distance = ".$distance." where postcode = '".$postcode."'";
            echo $update_srg."<br>";
            $writeConnection->query($update_srg);
        }
       
        
    }
    
    
    
    

    
    
?>
