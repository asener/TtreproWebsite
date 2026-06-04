<?php

use Magento\Framework\App\Bootstrap;
//require __DIR__ . '../app/bootstrap.php';
require "/www/wwwroot/ttrepro.nl/app/bootstrap.php";
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
$resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
$connection = $resource->getConnection();

$offerte_id = $_POST["id"];
//$offerte_id = 3;

$email_srg = "select customer_email from vlaggenactie_offerte where id = ".$offerte_id;
$email = $connection->fetchOne($email_srg);

$customers_srg = "select * from customer_entity where email = '".$email."'";
$customers = $connection->fetchAll($customers_srg);

if (count($customers) == 0)
{
    $customer_name_srg = "select customer_name from vlaggenactie_offerte where id = ".$offerte_id;
    $customer_name = $connection->fetchOne($customer_name_srg);
    $customer_name = trim($customer_name);
    
    
    $customer_lastname_srg = "select customer_lastname from vlaggenactie_offerte where id = ".$offerte_id;
    $customer_lastname = $connection->fetchOne($customer_lastname_srg);
    $customer_lastname = trim($customer_lastname);
    
    if (strlen($customer_lastname) == 0)
    {
        $customer_lastname = ".";
    }
    

    
    $billing_firstName = $customer_name;
    $billing_surname = $customer_lastname;
    

    

    

    $billing_email      = $email;         
    
    
    $pass       = randomPassword();
    
   
    
    
        	$json = '{"customer" : 
    				{
    					"lastname" : "'.$billing_surname.'",
    	      			"firstname" : "'.$billing_firstName.'",
    	      			"email" : "'.$billing_email.'",
    	      			"addresses" : []
    	   },
    	   "password" : "'.$pass.'"
    	}';
    	
    	$curl = curl_init();
    	curl_setopt_array($curl, array(
    	  CURLOPT_URL => "https://ttrepro.nl/rest/default/V1/customers",
    	  CURLOPT_RETURNTRANSFER => true,
    	  CURLOPT_ENCODING => "",
    	  CURLOPT_MAXREDIRS => 10,
    	  CURLOPT_TIMEOUT => 30,
    	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    	  CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER =>  false,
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
        echo "musteri yaratildi";
    }
    else
    {
        echo "customer zaten var";
    }





function randomPassword() {
    $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 16; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
    return "Aa01".implode($pass); //turn the array into a string
}
   
?>