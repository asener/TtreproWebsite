<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$customers_srg = "SELECT entity_id,email FROM customer_entity WHERE store_id IN (15,0) and email not in ('johndoe@example.com')";
$customers = fetchAll($mysqlitt,$customers_srg);

foreach ($customers as $customer)
{
    $entity_id  = $customer["entity_id"];
    $email      = $customer["email"];
    
    $control_srg = "SELECT COUNT(entity_id) FROM customer_entity WHERE email = '". $email."'";
    $control = (int)fetchOne($mysqli,$control_srg); 
    
    if ($control == 0)
    {
        echo "customer yok".PHP_EOL;
        echo $email.PHP_EOL;
       
        
        $customer_data_srg = "SELECT t1.entity_id,t1.email,(SELECT value FROM customer_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = 5) as name,
        (SELECT value FROM customer_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = 7) as lastname,
        (SELECT value FROM customer_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = 287) as customer_exact_id,
        (SELECT value FROM customer_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = 308) as order_email,
        (SELECT value FROM customer_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = 309) as invoice_email,
        (SELECT value FROM customer_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = 261) as days_to_invoice
         FROM customer_entity AS t1 WHERE t1.entity_id = ".$entity_id;
         
        $customer_data = fetchAll($mysqlitt,$customer_data_srg);
        
        $customer_data = $customer_data[0];
        
        
        $name               = $customer_data["name"];
        $lastname           = $customer_data["lastname"];
        $customer_exact_id  = $customer_data["customer_exact_id"];
        $order_email        = $customer_data["order_email"];
        $invoice_email      = $customer_data["invoice_email"];
        $days_to_invoice    = $customer_data["days_to_invoice"];
        
        
        $address_ids_srg  = "SELECT entity_id FROM customer_address_entity WHERE parent_id = ".$entity_id;
        $address_ids = fetchCol($mysqlitt,$address_ids_srg,"entity_id");
        
         $pass       = randomPassword();
         
         $json = "";
            if (count($address_ids) == 0)
            {
               $json = '{"customer" : 
				{
					"lastname" : "'.$lastname.'",
	      			"firstname" : "'.$name.'",
	      			"email" : "'.$email.'"},
	                "password" : "'.$pass.'"
	            }';
            }
        
        if (count($address_ids) == 1)
        {
            $address_id = $address_ids[0];
            
            $address_name = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 20");
            $address_lastname = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 22");
            $address_company = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 24");
            $address_street = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_text WHERE entity_id = ".$address_id." AND attribute_id = 25");
            $address_city = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 26");
            $address_country = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 27");
            $address_postcode = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 30");
            $address_telephone = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 31");
            
            if (strlen($address_telephone) == 0)
            {
                $address_telephone = "0";
            }
            if (strlen($address_postcode) == 0)
            {
                $address_postcode = "0";
            }
            
           
            $json = '{"customer" : 
				{
					"lastname" : "'.$lastname.'",
	      			"firstname" : "'.$name.'",
	      			"email" : "'.$email.'",
	      			"addresses" : [
	         			{
	            			"defaultBilling" : true,
	            			"defaultShipping" : true,
	            			"firstname" : "'.$address_name.'",
	            			"lastname" : "'.$address_lastname.'",
	            			"countryId" : "'.$address_country.'",
	            			"postcode" : "'.$address_postcode.'",
	            			"city" : "'.$address_city.'",
	            			"street" : 
	            			[
	               				"'.$address_street.'"
	            			],
	            			"telephone" : "'.$address_telephone.'",
	            			"company": "'.$address_company.'"
        	         }
        	      ]
        	   },
        	   "password" : "'.$pass.'"
        	        }';
        }
        
         if (count($address_ids) > 1)
        {
            $address_id = $address_ids[0];
            
            $address_name = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 20");
            $address_lastname = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 22");
            $address_company = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 24");
            $address_street = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_text WHERE entity_id = ".$address_id." AND attribute_id = 25");
            $address_city = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 26");
            $address_country = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 27");
            $address_postcode = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 30");
            $address_telephone = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$address_id." AND attribute_id = 31");
            
            $address_telephone = str_replace("(","",$address_telephone);
                $address_telephone = str_replace(")","",$address_telephone);
                $address_telephone = str_replace("-","",$address_telephone);
            
            
            $other_addresses_str = "";
            for ($i = 1;$i < count($address_ids);$i++)
            {
                $new_address_id = $address_ids[$i];
                
                $new_address_name = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 20");
                $new_address_lastname = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 22");
                $new_address_company = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 24");
                $new_address_street = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_text WHERE entity_id = ".$new_address_id." AND attribute_id = 25");
                $new_address_city = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 26");
                $new_address_country = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 27");
                $new_address_postcode = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 30");
                $new_address_telephone = fetchOne($mysqlitt,"SELECT value FROM customer_address_entity_varchar WHERE entity_id = ".$new_address_id." AND attribute_id = 31");
                
                if (strlen($new_address_telephone) == 0)
                {
                    $new_address_telephone = "0";
                }
                
                $new_address_telephone = str_replace("(","",$new_address_telephone);
                $new_address_telephone = str_replace(")","",$new_address_telephone);
                $new_address_telephone = str_replace("-","",$new_address_telephone);
                
                $other_addresses_str .= ',{
	            			"defaultBilling" : false,
	            			"defaultShipping" : false,
	            			"firstname" : "'.$new_address_name.'",
	            			"lastname" : "'.$new_address_lastname.'",
	            			"countryId" : "'.$new_address_country.'",
	            			"postcode" : "'.$new_address_postcode.'",
	            			"city" : "'.$new_address_city.'",
	            			"street" : 
	            			[
	               				"'.$new_address_street.'"
	            			],
	            			"telephone" : "'.$new_address_telephone.'",
	            			"company": "'.$new_address_company.'"
        	         }';
            }
            
            
            $other_addresses_str ="";
            $json = '{"customer" : 
				{
					"lastname" : "'.$lastname.'",
	      			"firstname" : "'.$name.'",
	      			"email" : "'.$email.'",
	      			"addresses" : [
	         			{
	            			"defaultBilling" : true,
	            			"defaultShipping" : true,
	            			"firstname" : "'.$address_name.'",
	            			"lastname" : "'.$address_lastname.'",
	            			"countryId" : "'.$address_country.'",
	            			"postcode" : "'.$address_postcode.'",
	            			"city" : "'.$address_city.'",
	            			"street" : 
	            			[
	               				"'.$address_street.'"
	            			],
	            			"telephone" : "'.$address_telephone.'",
	            			"company": "'.$address_company.'"
        	         }'.$other_addresses_str.'
        	      ]
        	   },
        	   "password" : "'.$pass.'"
        	        }';
        }
        
            if (strlen($json) > 0)
            {
                echo $json;
               
                
                $link = "https://ttrepro.nl/rest/default/V1/customers";
                
                echo $link;
                
                	$curl = curl_init();
                	curl_setopt_array($curl, array(
                	  CURLOPT_URL => $link,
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
                echo $response;
                echo $err ;
    
                exit;
    
            }
            else
            {
                echo $email;
                echo "address cok".PHP_EOL;
                exit;
            }
            
        
        }
       
       

	 
    else
    {
        echo "customer var".PHP_EOL;
    }
    
    
    usleep(100);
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