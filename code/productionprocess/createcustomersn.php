<?php

include ("connection.php");
include ("fetch.php");
$output = [];

try 
{

	file_put_contents("ff.txt", json_encode($_POST));

	$lastname 			= clear_text($_POST["lastname"]);
	$firstname 			= clear_text($_POST["firstname"]);
	$email 					= clear_text($_POST["email"]);
	$country_id 		= clear_text($_POST["country_id"]);
	$postcode				= clear_text($_POST["postcode"]);
	$city						= clear_text($_POST["city"]);
	$street 				= clear_text($_POST["street"]);
	$telephone 			= clear_text($_POST["telephone"]);
	$company   			= clear_text($_POST["company"]);
	$house_number   = clear_text($_POST["house_number"]);
	$toevoeging   	= clear_text($_POST["toevoeging"]);
	
	//$street = $street." ".$house_number." ".$toevoeging;
	
	$forbidden_domain = "qq.com";
	
	if (strpos($email,$forbidden_domain) !== false)
	{
	    exit;
	}
	
	
	
	
	
  $street = trim($street);  	

	if (strlen($company) == 0)
	{
		$company = ".";
	}

/*$lastname = "Sener";
$firstname 	= "Ali";
$email 	= "asener@ttrepro.nl";
$country_id = "NL";
$postcode   = "3551BW";
$city       =  "Utrecht";
$street     = "Ondiep-zuidzijde";
$telephone  = "324324324234";
$company    = "Ttrepro";
*/
if ($country_id == "Netherlands")
{
	$country_id = "NL";
}
elseif ($country_id == "Belgium") 
{
	$country_id = "BE";
}
elseif ($country_id == "Belgium") 
{
	$country_id = "BE";
}
elseif ($country_id == "Austria") 
{
	$country_id = "AT";
}
elseif ($country_id == "Spain") 
{
	$country_id = "ES";
}
elseif ($country_id == "Germany") 
{
	$country_id = "DE";
}
elseif ($country_id == "France") 
{
	$country_id = "FR";
} 
elseif ($country_id == "Italy") 
{
	$country_id = "IT";
}
else
{
  
	//$country_id = "NL";
} 
 

	$pass       = randomPassword();

	$json = '{"customer" : 
				{
					"lastname" : "'.$lastname.'",
	      			"firstname" : "'.$firstname.'",
	      			"email" : "'.$email.'",
	      			"addresses" : [
	         			{
	            			"defaultBilling" : true,
	            			"defaultShipping" : true,
	            			"firstname" : "'.$firstname.'",
	            			"lastname" : "'.$lastname.'",
	            			"countryId" : "'.$country_id.'",
	            			"postcode" : "'.$postcode.'",
	            			"city" : "'.$city.'",
	            			"street" : 
	            			[
	               				"'.$street.'"
	            			],
	            			"telephone" : "'.$telephone.'",
	            			"company": "'.$company.'"
	         }
	      ]
	   },
	   "password" : "'.$pass.'"
	}';

	$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => "https://".$_SERVER['SERVER_NAME']."/rest/default/V1/customers",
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




$cid = fetchOne_s($mysqli,"select entity_id from customer_entity where email = ?",$email,"entity_id");
	 	
$contactperson = $firstname." ".$lastname;


$lnk = "https://apisn.snellermedia.nl/code/productionprocess/sendaccountmail.php";
$data = "cid=".$cid;

$resp = post_data($lnk,$data);

file_put_contents("sncc.txt",$resp);

echo $resp;
			
			
			
		$last_added_address_id_srg = "select entity_id from customer_address_entity where parent_id = ? order by entity_id desc limit 1";
		$last_added_address_id = fetchOne_s($mysqli,$last_added_address_id_srg,$cid,"entity_id");	
		
		if ($last_added_address_id)
		{
			$update_srg = "update customer_address_entity set house_number = ?,toevoeging = ? where entity_id = ?";
			insert_query_sss($mysqli,$update_srg,$house_number,$toevoeging,$last_added_address_id);
		}



}
catch(Exception $e)
{
	file_put_contents("hat.txt", $e->getMessage());
	//hata var ise burada yakalanır
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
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

function clear_text($str)
{
		$str = preg_replace('/[^\00-\255]+/u', '', $str);
		$str = str_replace("'","’",$str);
		return $str;
}

?>