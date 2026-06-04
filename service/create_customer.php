<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

require_once '../xls/Excel/reader.php';


$data = new Spreadsheet_Excel_Reader();
$data->setOutputEncoding('CP1251');
$data->read('musteri1.xls');

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$email_snc = "select email from customer_entity";
$email_res = $readConnection->fetchCol($email_snc);


for ($i = 2; $i <= $data->sheets[0]['numRows']; $i++) {
	$pk 			 	= $data->sheets[0]['cells'][$i][1];
	$client_id 	 	 	= $data->sheets[0]['cells'][$i][2];
	$name 			 	= $data->sheets[0]['cells'][$i][3];
	$contactperson   	= $data->sheets[0]['cells'][$i][4];
	$attention 		 	= $data->sheets[0]['cells'][$i][5];
	$address 		 	= $data->sheets[0]['cells'][$i][6];
	$zipcode_address 	= $data->sheets[0]['cells'][$i][7];
	$city_address 	 	= $data->sheets[0]['cells'][$i][8];
	$country 		 	= $data->sheets[0]['cells'][$i][9];
	$country_type 	 	= $data->sheets[0]['cells'][$i][10];
	$pobox 			 	= $data->sheets[0]['cells'][$i][11];
	$zipcode_pobox   	= $data->sheets[0]['cells'][$i][12];
	$city_pobox 	 	= $data->sheets[0]['cells'][$i][13];
	$country_pobox    	= $data->sheets[0]['cells'][$i][14];
	$invoice_to_address = $data->sheets[0]['cells'][$i][15];
	$phone 				= $data->sheets[0]['cells'][$i][16];
	$mobile_phone 		= $data->sheets[0]['cells'][$i][17];
	$fax 				= $data->sheets[0]['cells'][$i][18];
	$creation_date		= $data->sheets[0]['cells'][$i][19];
	$updated_date 		= $data->sheets[0]['cells'][$i][20];
	$discounted_dct		= $data->sheets[0]['cells'][$i][21];
	$days_to_invoice	= $data->sheets[0]['cells'][$i][22];
	$comment_clients 	= $data->sheets[0]['cells'][$i][23];
	$old_id 			= $data->sheets[0]['cells'][$i][24];
	$km_to_location 	= $data->sheets[0]['cells'][$i][25];
	$mail_address  		= $data->sheets[0]['cells'][$i][26];
	$web_url 			= $data->sheets[0]['cells'][$i][27];
	$activity_sector 	= $data->sheets[0]['cells'][$i][28];
	$has_mantel 		= $data->sheets[0]['cells'][$i][29];
	$type_of_mantel 	= $data->sheets[0]['cells'][$i][30];
	$vip_code 			= $data->sheets[0]['cells'][$i][31];
	$user_id 			= $data->sheets[0]['cells'][$i][32];
$chamberofcommerce_no   = $data->sheets[0]['cells'][$i][33];
$chamberofcommerce_date = $data->sheets[0]['cells'][$i][34];
	$vat_no 			= $data->sheets[0]['cells'][$i][35];
	$largeformat_tarif  = $data->sheets[0]['cells'][$i][36];
	$commercial_manager = $data->sheets[0]['cells'][$i][37];
	$novatclient 		= $data->sheets[0]['cells'][$i][38];
	$client_status 		= $data->sheets[0]['cells'][$i][39];
	$nclient_color		= $data->sheets[0]['cells'][$i][40];

if (strpos($mail_address,"(")){
	$mail_address = substr($mail_address, 0,strpos($mail_address,"("));
}
if (strpos($mail_address,";")){
	$mail_address = substr($mail_address, 0,strpos($mail_address,";"));
}

$mail_address = trim($mail_address);

if ($mail_address == 'Undefined'){
	$mail_address = 'undefined_'.$client_id.'@gmail.com';
}

	try{
	
	if (email_exists($email_res,$mail_address) == false){
				$websiteId = Mage::app()->getWebsite()->getId();
				$store = Mage::app()->getStore();
			 

			 	$firstname = get_firstname($name);
			 	$lastname = get_lastname($name);

				$customer = Mage::getModel("customer/customer");
				$customer   ->setWebsiteId($websiteId)
				            ->setStore($store)
				            ->setFirstname($firstname)
				            ->setLastname($lastname)
				            ->setClientId($client_id)
				            ->setContactperson($contactperson)
				            ->setAttention($attention)
				            ->setCountryType($country_type)
				            ->setInvoiceToAddress($invoice_to_address)
				            ->setPhone($phone)
				            ->setMobilePhone($mobile_phone)
				            ->setFax($fax)
				            ->setCreationDate($creation_date)
				            ->setUpdatedDate($updated_date)
				            ->setDiscountedDct($discounted_dct)
				            ->setDaysToInvoice($days_to_invoice)
				            ->setCommentClients($comment_clients)
				            ->setOldId($old_id)
				            ->setKmToLocation($km_to_location)
				            ->setWebUrl($web_url)
				            ->setActivitySector($activity_sector)
				            ->setHasMantel($has_mantel)
				            ->setTypeOfMantel($type_of_mantel)
				            ->setVipCode($vip_code)
				            ->setUserId($user_id)
				            ->setChamberofcommerceNo($chamberofcommerce_no)
				            ->setChamberofcommerceDate($chamberofcommerce_date)
				            ->setVatNo($vat_no)
				            ->setLargeformatTarif($largeformat_tarif)
				            ->setCommercialManager($commercial_manager)
				            ->setNovatclient($novatclient)
				            ->setClientStatus($client_status)
				            ->setNclientColor($nclient_color)

				/*$address 		 	= $data->sheets[0]['cells'][$i][6];
				$zipcode_address 	= $data->sheets[0]['cells'][$i][7];
				$city_address 	 	= $data->sheets[0]['cells'][$i][8];
				$country 		 	= $data->sheets[0]['cells'][$i][9];


				$pobox 			 	= $data->sheets[0]['cells'][$i][11];
				$zipcode_pobox   	= $data->sheets[0]['cells'][$i][12];
				$city_pobox 	 	= $data->sheets[0]['cells'][$i][13];
				$country_pobox    	= $data->sheets[0]['cells'][$i][14];*/

				            ->setEmail($mail_address)
				            ->setPassword('123456x');
							$customer->save();

							$country_id = "";
							if ($country == 'Nederland'){
								$country_id = 'NL';
							}


							$address = Mage::getModel("customer/address");
							$address->setCustomerId($customer->getId())
								->setFirstname($customer->getFirstname())
								        ->setMiddleName($customer->getMiddlename())
								        ->setLastname($customer->getLastname())
								        ->setCountryId($country_id)
										//->setRegionId('1') //state/province, only needed if the country is USA
								        ->setPostcode($zipcode_address)
								        ->setCity($city_address)
								        ->setTelephone($phone)
								        ->setFax($mobile_phone)
								        ->setCompany($firstname." ".$lastname)
								        ->setStreet($address)
								        ->setIsDefaultBilling('0')
								        ->setIsDefaultShipping('1')
								        ->setSaveInAddressBook('1');
							$address->save();

							if (strlen($pobox) > 0){
								$address2 = Mage::getModel("customer/address");
								$address2->setCustomerId($customer->getId())
											->setFirstname($contactperson)
									        ->setMiddleName(' ')
									        ->setLastname(' ')
									        ->setCountryId($country_id)
											//->setRegionId('1') //state/province, only needed if the country is USA
									        ->setPostcode($zipcode_pobox)
									        ->setCity($city_pobox)
									        ->setTelephone($phone)
									        ->setFax($mobile_phone)
									        ->setCompany($firstname." ".$lastname)
									        ->setStreet($pobox)
									        ->setIsDefaultBilling('1')
									        ->setIsDefaultShipping('0')
									        ->setSaveInAddressBook('1');
								$address2->save();
							}

	}
}
	catch (Exception $e) {
	    Zend_Debug::dump($e->getMessage());
	}


}

exit;
function email_exists($email_list,$email){
		$snc = false;
		if (in_array($email, $email_list))
  		{
  			$snc = true;
  		}
  		if ($email == 'Undefined'){
  			$snc = true;	
  		}
  	return $snc;

}



function get_firstname($name){
	$firstname = explode(" ", $name)[0];
	return trim($firstname);
}
function get_lastname($name)
{
	$knm = strpos($name," ");
	$name = substr($name,$knm,strlen($name) - $knm);
	return $name;
}





?>