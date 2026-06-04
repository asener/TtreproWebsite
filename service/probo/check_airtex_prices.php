<?php
try{

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$srg1 = "select count(id) from probo_price where product_name = 'airtex'  and atr_2_code = 'cut'";
$count = $readConnection->fetchOne($srg1);



$update_srg = "update probo_price set pricecheck = 0 where product_name = 'airtex'";
$writeConnection->query($update_srg);

$delete_srg = "delete from probo_price3 where product_name = 'airtex'";
$writeConnection->query($delete_srg);

for ($i = 0;$i < $count;$i++)
{
  airtex_getir("airtex",$readConnection,$writeConnection);
}
  


    $arr = [];
    $arr["stat"] = "ok";

    
    echo json_encode($arr);
}

catch(Exception $e)
{
    $arr = [];
    $arr["stat"] = "fail";
    $arr["msg"] = $e->getMessage();
    
    echo json_encode($arr);

}


function airtex_getir($product_name,$readConnection,$writeConnection)
{
  $srg = "select * from probo_price where product_name = 'airtex' and    atr_2_code = 'cut' and pricecheck = 0  limit 1";
$result = $readConnection->fetchAll($srg);

//$numbers = [1,2,3,4,5,10,20,30,40,50,60,70,80,90,100,1000];
$numbers = [1, 11, 26, 101, 251];


if (count($result) > 0)
{
  $id;
  foreach ($numbers as $number){
    $json = '{
	"error_email_addresses": ["info@ttrepro.nl"],
	"callback_urls": ["https://ttrepro.nl/service/probo/response.php"],
	"deliveries": [{
			"address": {
				"company_name": "Companyx",
				"first_name": "Johnx",
				"last_name": "Doex",
				"street": "Straatnaamx",
				"house_number": "1",
				"addition": "A",
				"postal_code": "1000AA",
				"city": "Amsterdam",
				"country": "NL",
				"phone": "31612345678",
				"email": "info@test.nl"
			}
		}
	],
	"products": [{
			"code": "'.$product_name.'",
			"options": [';
    $json .= '{"code":"width","value":"100"},';
    $json .= '{"code":"height","value":"100"},';
    $json .= '{"code":"amount","value":"'.$number.'"},';
  foreach ($result as $res)
  {
     $id = $res["id"]; 
     $atr_1_code = $res["atr_1_code"];  
     $atr_1_label = $res["atr_1_label"]; 
     $atr_1_value = $res["atr_1_value"];
     $atr_1_id = (int)$res["atr_1_id"];
    
    if ($atr_1_id  > 0)
    {
        if (strlen($atr_1_value) > 0)
        {
           $atr_1_value = $number * $atr_1_value;
           $json .= '{"code":"'.$atr_1_code.'","value":"'.$atr_1_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_1_code.'"},';
        }
    }
    

     $atr_2_code = $res["atr_2_code"];  
     $atr_2_label = $res["atr_2_label"]; 
     $atr_2_value = $res["atr_2_value"]; 
     $atr_2_id = $res["atr_2_id"];
    
    if ($atr_2_id  > 0)
    {
        if (strlen($atr_2_value) > 0)
        {
           $atr_2_value = $number * $atr_2_value;
           $json .= '{"code":"'.$atr_2_code.'","value":"'.$atr_2_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_2_code.'"},';
        }
    }
    
    
     $atr_3_code = $res["atr_3_code"];  
     $atr_3_label = $res["atr_3_label"]; 
     $atr_3_value = $res["atr_3_value"];
     $atr_3_id = $res["atr_3_id"];
    
    if ($atr_3_id  > 0)
    {
        if (strlen($atr_3_value) > 0)
        {
           $atr_3_value = $number * $atr_3_value;
           $json .= '{"code":"'.$atr_3_code.'","value":"'.$atr_3_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_3_code.'"},';
        }
    }
    
     $atr_4_code = $res["atr_4_code"];  
     $atr_4_label = $res["atr_4_label"]; 
     $atr_4_value = $res["atr_4_value"];
     $atr_4_id = $res["atr_4_id"];
    
    
    if ($atr_4_id  > 0)
    {
        if (strlen($atr_4_value) > 0)
        {
           $atr_4_value = $number * $atr_4_value;
           $json .= '{"code":"'.$atr_4_code.'","value":"'.$atr_4_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_4_code.'"},';
        }
    }
    
     $atr_5_code = $res["atr_5_code"];  
     $atr_5_label = $res["atr_5_label"]; 
     $atr_5_value = $res["atr_5_value"];
     $atr_5_id = $res["atr_5_id"];
    
    if ($atr_5_id  > 0)
    {
        if (strlen($atr_5_value) > 0)
        {
           $atr_5_value = $number * $atr_5_value;
           $json .= '{"code":"'.$atr_5_code.'","value":"'.$atr_5_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_5_code.'"},';
        }
    }
    
    
     $atr_6_code = $res["atr_6_code"];  
     $atr_6_label = $res["atr_6_label"]; 
     $atr_6_value = $res["atr_6_value"];
     $atr_6_id = $res["atr_6_id"];
    
    if ($atr_6_id  > 0)
    {
        if ($atr_6_value)
        {
           $atr_6_value = $number * $atr_6_value;
           $json .= '{"code":"'.$atr_6_code.'","value":"'.$atr_6_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_6_code.'"},';
        }
    }
    
     $atr_7_code = $res["atr_7_code"];  
     $atr_7_label = $res["atr_7_label"]; 
     $atr_7_value = $res["atr_7_value"];
     $atr_7_id = $res["atr_7_id"];
    
    if ($atr_7_id  > 0)
    {
        if (strlen($atr_7_value) > 0)
        {
           $atr_7_value = $number * $atr_7_value;
           $json .= '{"code":"'.$atr_7_code.'","value":"'.$atr_7_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_7_code.'"},';
        }
    }
    
     $atr_8_code = $res["atr_8_code"];  
     $atr_8_label = $res["atr_8_label"]; 
     $atr_8_value = $res["atr_8_value"];
     $atr_8_id = $res["atr_8_id"];
    
    if ($atr_8_id  > 0)
    {
        if (strlen($atr_8_value) > 0)
        {
           $atr_8_value = $number * $atr_8_value;
           $json .= '{"code":"'.$atr_8_code.'","value":"'.$atr_8_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_8_code.'"},';
        }
    }
    
     $atr_9_code = $res["atr_9_code"];  
     $atr_9_label = $res["atr_9_label"]; 
     $atr_9_value = $res["atr_9_value"];
     $atr_9_id = $res["atr_9_id"];
    
    if ($atr_9_id  > 0)
    {
        if (strlen($atr_9_value) > 0)
        {
           $atr_9_value = $number * $atr_9_value;
           $json .= '{"code":"'.$atr_9_code.'","value":"'.$atr_9_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_9_code.'"},';
        }
    }
    
     $atr_10_code = $res["atr_10_code"];  
     $atr_10_label = $res["atr_10_label"]; 
     $atr_10_value = $res["atr_10_value"];
     $atr_10_id = $res["atr_10_id"];
    
    if ($atr_10_id  > 0)
    {
        if (strlen($atr_10_value) > 0)
        {
           $atr_10_value = $number * $atr_10_value;
           $json .= '{"code":"'.$atr_10_code.'","value":"'.$atr_10_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_10_code.'"},';
        }
    }
    
     $atr_11_code = $res["atr_11_code"];  
     $atr_11_label = $res["atr_11_label"]; 
     $atr_11_value = $res["atr_11_value"];
     $atr_11_id = $res["atr_11_id"];
    
    if ($atr_11_id  > 0)
    {
        if (strlen($atr_11_value) > 0)
        {
           $atr_11_value = $number * $atr_11_value;
           $json .= '{"code":"'.$atr_11_code.'","value":"'.$atr_11_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_11_code.'"},';
        }
    }
    
     $atr_12_code = $res["atr_12_code"];  
     $atr_12_label = $res["atr_12_label"]; 
     $atr_12_value = $res["atr_12_value"];
     $atr_12_id = $res["atr_12_id"];
        if ($atr_12_id  > 0)
    {
        if (strlen($atr_12_value) > 0)
        {
           $atr_12_value = $number * $atr_12_value;
           $json .= '{"code":"'.$atr_12_code.'","value":"'.$atr_12_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_12_code.'"},';
        }
    }
    
     $atr_13_code = $res["atr_13_code"];  
     $atr_13_label = $res["atr_13_label"]; 
     $atr_13_value = $res["atr_13_value"];
     $atr_13_id = $res["atr_13_id"];
    
    if ($atr_13_id  > 0)
    {
        if (strlen($atr_13_value) > 0)
        {
           $atr_13_value = $number * $atr_13_value;
           $json .= '{"code":"'.$atr_13_code.'","value":"'.$atr_13_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_13_code.'"},';
        }
    }
    
     $atr_14_code = $res["atr_14_code"];  
     $atr_14_label = $res["atr_14_label"]; 
     $atr_14_value = $res["atr_14_value"];
     $atr_14_id = $res["atr_14_id"];
        if ($atr_14_id  > 0)
    {
        if (strlen($atr_14_value) > 0)
        {
           $atr_14_value = $number * $atr_14_value;
           $json .= '{"code":"'.$atr_14_code.'","value":"'.$atr_14_value.'"},'; 
        }
        else
        {
            $json .= '{"code":"'.$atr_14_code.'"},';
        }
    }
   
  }
  
  $json .= ']}]}';
   $json = str_replace(",]","]",$json);  
   
    
  
  
    $curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.proboprints.com/price",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => $json,
  CURLOPT_HTTPHEADER => array(
    "Authorization: Basic ZDkzZGZiZTFmNmYwNGRlZTg1OGRjOGNhMWQ4MDNjZDg6MzU4YzFBOGIwMzE1NGIyNEFkRGMxZDBkMGUwNTI2OTM=",
    "Content-Type: application/json"
  ),
));

$response = curl_exec($curl);

curl_close($curl);
    
$response_array = json_decode($response,true);

    
   
    
    $prices = $response_array["prices"];
    
    foreach ($prices as $price)
    {
        $alan = "product_name,";
        $deger = "'".$product_name."',";
      
        $alan .= "width,";
        $deger .= "'100',";
        
        $alan .= "height,";
        $deger .= "'100',";
      
        $alan .= "quantity";
        $deger .= $number;
      
        if ($atr_1_id  > 0)
        {
            $alan .= ",atr_1";
            $deger .= ",'".$atr_1_label."'";
        }
        if ($atr_2_id  > 0)
        {
            $alan .= ",atr_2";
            $deger .= ",'".$atr_2_label."'";
        }
        if ($atr_3_id  > 0)
        {
            $alan .= ",atr_3";
            $deger .= ",'".$atr_3_label."'";
        }
      
        if ($atr_4_id  > 0)
        {
            $alan .= ",atr_4";
            $deger .= ",'".$atr_4_label."'";
        }
      
        if ($atr_5_id  > 0)
        {
            $alan .= ",atr_5";
            $deger .= ",'".$atr_5_label."'";
        }
        if ($atr_6_id  > 0)
        {
            $alan .= ",atr_6";
            $deger .= ",'".$atr_6_label."'";
        }
      
        if ($atr_7_id  > 0)
        {
            $alan .= ",atr_7";
            $deger .= ",'".$atr_7_label."'";
        }
      
        if ($atr_8_id  > 0)
        {
            $alan .= ",atr_8";
            $deger .= ",'".$atr_8_label."'";
        }
      
        if ($atr_9_id  > 0)
        {
            $alan .= ",atr_9";
            $deger .= ",'".$atr_9_label."'";
        }
        if ($atr_10_id  > 0)
        {
            $alan .= ",atr_10";
            $deger .= ",'".$atr_10_label."'";
        }
        if ($atr_11_id  > 0)
        {
            $alan .= ",atr_11";
            $deger .= ",'".$atr_11_label."'";
        }
           if ($atr_12_id  > 0)
        {
            $alan .= ",atr_12";
            $deger .= ",'".$atr_12_label."'";
        }
           if ($atr_13_id  > 0)
        {
            $alan .= ",atr_13";
            $deger .= ",'".$atr_13_label."'";
        }
           if ($atr_14_id  > 0)
        {
            $alan .= ",atr_14";
            $deger .= ",'".$atr_14_label."'";
        }
        
      $products_purchase_price = $price["products_purchase_price"];
      $production_hours = $price["production_hours"];
      
      $alan .= ",price";
      $deger .= ",'".$products_purchase_price."'";
      
      $alan .= ",day";
      $deger .= ",'".($production_hours / 24)."'";
        
      $insert_srg = "insert into probo_price3 (".$alan.") values (".$deger.")";

      $writeConnection->query($insert_srg);
     
      
      
    }
    
 
   
  }
     $update_srg = "update probo_price set pricecheck = 1 where id = ".$id;
      $writeConnection->query($update_srg);
  }
}

?>