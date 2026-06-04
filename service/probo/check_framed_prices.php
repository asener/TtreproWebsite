<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$delete_srg = "delete from probo_frame42d_price";
$writeConnection->query($delete_srg);

for ($i = 5;$i <= 500;$i++)
{
  $y = $i * 10;
  get_frame($y,$y,$readConnection,$writeConnection);
} 

    
function get_frame($width,$height,$readConnection,$writeConnection)
{
          $curl = curl_init();

        $json = '{
        "products": [	{"code": "bannerframe",

        "options": [

              {"code":"width","value":"'.$width.'"},
              {"code":"height","value":"'.$height.'"},
              {"code":"amount","value":"1"},
              {"code":"frame"},
              {"code":"sheet-piling"}

          ]
        }
        ]
        }
        ';

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.proboprints.com/products/configure",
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


        $array = json_decode($response,true);

        $purchase_price = $array["products"][0]["prices_total"][48]["purchase_price"];
        $purchase_price = $purchase_price / 2;
        $purchase_price = (float)$purchase_price;
  
  echo $width."--".$purchase_price."<br>";

  $insert_srg = "insert into probo_frame42d_price (width,price) values ('".$width."','".$purchase_price."');";
 $writeConnection->query($insert_srg);

}


?>