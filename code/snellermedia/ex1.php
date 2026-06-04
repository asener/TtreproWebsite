<?php
include("../productionprocess/connection.php");
include("../productionprocess/fetch.php");
$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");

 $xmldata = simplexml_load_file("customers.xml") or die("Failed to load");
 
 $bas = 0;

  $customer_email = "";
 for ($i = 0;$i < count($xmldata);$i++)
 {
 	  $aktif_customer = $xmldata->customer[$i];
 	  
 	  $firstname = $aktif_customer->firstname;
 	  
 	  
 	  $lastname  = $aktif_customer->lastname;
 		$name      = $aktif_customer->name;
    $email      = $aktif_customer->email;
    
    $customer_email = $email;
    $billing_address = $aktif_customer->billing_address;
    
    $billing_address_firstname = $billing_address->firstname;
    $billing_address_lastname  = $billing_address->lastname;
  	$billing_address_company 	 = $billing_address->company;
    $billing_address_city 	   = $billing_address->city;
    $billing_address_postcode  = $billing_address->postcode;      
    $billing_address_country_id  = $billing_address->country_id;       
    $billing_address_telephone  = $billing_address->telephone;     
    $billing_address_street1 		= $billing_address->street1;       
    $billing_address_street2 		= $billing_address->street2;   
		$billing_address_vat_id 		= $billing_address->vat_id;
    $billing_address_entity_id 	= $billing_address->entity_id;   

  	
  	$shipping_address 				 = $aktif_customer->shipping_address;
    
    $shipping_address_firstname = $shipping_address->firstname;
    $shipping_address_lastname  = $shipping_address->lastname;
  	$shipping_address_company 	 = $shipping_address->company;
    $shipping_address_city 	   = $shipping_address->city;
    $shipping_address_postcode  = $shipping_address->postcode;      
    $shipping_address_country_id  = $shipping_address->country_id;       
    $shipping_address_telephone  = $shipping_address->telephone;     
    $shipping_address_street1 		= $shipping_address->street1;       
    $shipping_address_street2 		= $shipping_address->street2;   
		$shipping_address_vat_id 		= $shipping_address->vat_id;
    $shipping_address_entity_id 	= $shipping_address->entity_id;

		$pass = randomPassword();
		
		$customer_id_srg = "select entity_id from customer_entity where email = '".$email."'";
		$customer_id = fetchOne($sn_mysqli,$customer_id_srg);
		
		$prefix_srg = "select value from customer_entity_varchar where entity_id = ".$customer_id." and attribute_id = 4";
		$prefix = fetchOne($sn_mysqli,$prefix_srg);
		
		$json = "";
		if ((int)$shipping_address_entity_id == (int)$billing_address_entity_id)
		{
			
				$json = '{"customer" : 
													{
														"lastname" : "'.$lastname.'",
										      			"firstname" : "'.$firstname.'",
										      			"email" : "'.$email.'",
										      			"addresses" : [
										         			{
										            			"defaultBilling" : true,
										            			"defaultShipping" : true,';
										        
										        if (strlen($prefix) > 0)
										        {
										        	$json .= '"prefix" : "'.$prefix.'",';	
										        }    			
										        $json .= '"firstname" : "'.$billing_address_firstname.'",
										            			"lastname" : "'.$billing_address_lastname.'",
										            			"countryId" : "'.$billing_address_country_id.'",
										            			"postcode" : "'.$billing_address_postcode.'",
										            			"city" : "'.$billing_address_city.'",
										            			"street" : 
										            			[
										               				"'.$billing_address_street1.'"
										            			],
										            			"telephone" : "'.$billing_address_telephone.'",
										            			"company": "'.$billing_address_company.'"
										         	}
										      	]
										   			},
	   							"password" : "'.$pass.'"
							}';
							
					
	
		}	
		else
		{
			$json = '{"customer" : 
													{
														"lastname" : "'.$lastname.'",
										      			"firstname" : "'.$firstname.'",
										      			"email" : "'.$email.'",
										      			"addresses" : [
										         			{
										            			"defaultBilling" : true,
										            			"defaultShipping" : false,';
										        if (strlen($prefix) > 0)
										        {
										        	$json .= '"prefix" : "'.$prefix.'",';	
										        }    			
										        $json .= '"firstname" : "'.$billing_address_firstname.'",
										            			"lastname" : "'.$billing_address_lastname.'",
										            			"countryId" : "'.$billing_address_country_id.'",
										            			"postcode" : "'.$billing_address_postcode.'",
										            			"city" : "'.$billing_address_city.'",
										            			"street" : 
										            			[
										               				"'.$billing_address_street1.'"
										            			],
										            			"telephone" : "'.$billing_address_telephone.'",
										            			"company": "'.$billing_address_company.'"
										         			},
										         			{
										            			"defaultBilling" : false,
										            			"defaultShipping" : true,
										            			"firstname" : "'.$shipping_address_firstname.'",
										            			"lastname" : "'.$shipping_address_lastname.'",
										            			"countryId" : "'.$shipping_address_country_id.'",
										            			"postcode" : "'.$shipping_address_postcode.'",
										            			"city" : "'.$shipping_address_city.'",
										            			"street" : 
										            			[
										               				"'.$shipping_address_street1.'"
										            			],
										            			"telephone" : "'.$shipping_address_telephone.'",
										            			"company": "'.$shipping_address_company.'"
										         			 }
										      	]
										   			},
	   							"password" : "'.$pass.'"
							}';
		}
	
	
		$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => "https://".$_SERVER['SERVER_NAME']."/rest/default/V1/customers",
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
		
		sleep(1);
		//$cid = fetchOne_s($mysqli,"select entity_id from customer_entity where email = ?","asener1980@gmail.com","entity_id");
	
		//$update_srg = "update customer_entity set email = '".$customer_email."' where entity_id = ".$cid;
		//file_put_contents("upsrg.txt", $update_srg.PHP_EOL,FILE_APPEND);
		//echo $update_srg."<br>";
		
		//$mysqli->query($update_srg);

	
		//exit;


 		//print_r($aktif_customer);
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