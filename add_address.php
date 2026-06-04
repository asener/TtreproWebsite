<?php

use Magento\Framework\App\Bootstrap;
if ($_POST)
{
if (isset($_POST["param0"]))
{
 
require __DIR__ . '/app/bootstrap.php';
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
 
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');
$customer_email = $_POST["param10"];


$resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
$connection = $resource->getConnection();
	
	
$customer_id_srg = "select entity_id from customer_entity where email = '".$customer_email."'";
$customerId = $connection->fetchOne($customer_id_srg);
    
$firstname     = temizle($_POST["param0"]);
$lastname      = temizle($_POST["param1"]);
$company       = temizle($_POST["param2"]);      
$street        = temizle($_POST["param3"]);     
$postcode      = temizle($_POST["param4"]);     
$house_number  = temizle($_POST["param5"]);      
$toevoeging    = temizle($_POST["param6"]);          
$city          = temizle($_POST["param7"]);         
$country_id    = temizle($_POST["param8"]);         
$telephone     = temizle($_POST["param9"]); 

if (strlen($firstname) == 0)
{
    $firstname = ".";
}
if (strlen($lastname) == 0)
{
    $lastname = ".";
}

if (strlen($company) == 0)
{
    $company = ".";
}
    
    
    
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
    	
    if (strlen($country_id)  > 2)	
    {	
        $country_id = "NL";	
    }
    
	
} 
              
    if (strlen($company) == 0)
    {
      $company = ".";
    }
      
      
      
$add = $street;

	        $cnt = (int)get_address_count($connection,$customerId,$city,$company,$country_id,$firstname,$lastname,$postcode,$street,$telephone,$house_number,$toevoeging);	
        	
        if ($cnt >0)	
        {	
            exit;	
        }
        
        
$addresss = $objectManager->get('\Magento\Customer\Model\AddressFactory');

		$address = $addresss->create();

		$address->setCustomerId($customerId)
		
		->setFirstname($firstname)
		
		->setLastname($lastname)
		
		->setCountryId($country_id)
		
		->setPostcode($postcode)
		
		->setCity($city)
		
		->setTelephone($telephone)
		
		->setCompany($company)
		
		->setStreet($add)
		

		

		
		->setIsDefaultBilling(0)
		
		->setIsDefaultShipping(0)
		
		->setSaveInAddressBook('1');
		
		
		try 	
		{	
    		$address->save();	
    			
    		$last_added_address_id_srg = "select entity_id from customer_address_entity where parent_id = ".$customerId." order by entity_id desc limit 1";	
    		$last_added_address_id = $connection->fetchOne($last_added_address_id_srg);		
    			
    		if ($last_added_address_id)	
    		{	
    		 	$update_srg = "update customer_address_entity set country_id = '".$country_id."', house_number = '".$house_number."',toevoeging = '".$toevoeging."' where entity_id = ".$last_added_address_id;	
    				
    			
    			$connection->query($update_srg);	
    				
    		}	
		} 	
		catch (Exception $e) 	
		{	
            //return __('We can\'t save the customer address.');	
        }
}
}

	function get_address_count($connection,$customerId,$city,$company,$country_id,$firstname,$lastname,$postcode,$street,$telephone,$house_number,$toevoeging)	
{	
    $srg = "select count(entity_id) from customer_address_entity 	
					where parent_id = ".$customerId." and 	
								city = '".$city."' and 	
								company = '".$company."' and 	
								country_id = '".$country_id."' and 	
								firstname = '".$firstname."' and 	
								lastname = '".$lastname."' and 	
								postcode = '".$postcode."' and 	
								street = '".$street."' and	
								telephone = '".$telephone."' and 	
								house_number = '".$house_number."' and	
								toevoeging = '".$toevoeging."'";	
	$cnt = (int)$connection->fetchOne($srg);	
	return $cnt;	
}



function temizle($str)
{
    $str = preg_replace('/[^\00-\255]+/u', '', $str);
    $str = str_replace("'","’",$str);
    return $str;
}


?>