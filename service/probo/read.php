<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$writeConnection->query("delete from probo_dibond");

$handle = fopen("1.txt", "r");
if ($handle) {
   $a = 1;
    while (($line = fgets($handle)) !== false) {
      echo $a."<br>";
        // process the line read.
      $line = trim($line);    
      $line2 = str_replace(",{","{",trim($line));
      
      $items = explode("}",$line2);
      $atr_0 = "";
      $atr_1 = "";
      $atr_2 = "";
      $atr_3 = "";
      $atr_4 = "";
      $atr_5 = "";
      $atr_6 = "";
      $atr_7 = "";
      $atr_8 = "";
      
      for ($i = 0; $i <  count($items);$i++)
      {
       
        $item = $items[$i];
     
        $itt = explode(",",$item)[0];
        if (strpos($itt,":"))
        {
            $itt = explode(":",$itt)[1];
            $itt = str_replace('"','',$itt);
            ${"atr_$i"} = $itt;
        }
      }
      $line =   '{"code": "width","value":100},
                      {"code": "height","value":100},
                      {"code": "amount","value":1},'.$line;
      $curl = curl_init();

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
               "products":[
                               {"code": "dibond",
                               "options":
                               [
                                    '.$line.'

                               ]
                               }

                      ]
            }
            ';
      
      echo $json."<br><br><br>";
      
      
      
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
            
            if ($response)
            {
              $prices = json_decode($response,true)["prices"];
             
              foreach ($prices as $price)
              {
                  $production_hours = $price["production_hours"];
                  $product = $price["products"][0]["prices_total"]["purchase_price"];
               
                  $srg = "insert into probo_dibond (production_hours,price,atr_0,atr_1,atr_2,atr_3,atr_4,atr_5,atr_6,atr_7,atr_8) 
                            values 
                          ('".$production_hours."',
                          '".$product."',
                          '".$atr_0."',
                          '".$atr_1."',
                          '".$atr_2."',
                          '".$atr_3."',
                          '".$atr_4."',
                          '".$atr_5."',
                          '".$atr_6."',
                          '".$atr_7."',
                          '".$atr_8."'
                          )";  
                    $writeConnection->query($srg);
                
                  echo $production_hours."----".$product."<br><br>";
              }  
                
              
            }
      
      
        
    sleep(1);
      $a++;
    }

    fclose($handle);
} else {
    // error opening the file.
} 

?>