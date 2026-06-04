<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


echo calculate_distance('NL','8447AW','3439LC');


function calculate_distance($country_code,$postcode1,$postcode2){
	$result = array();
	$url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=$postcode1,".$country_code."&destinations=$postcode2,".$country_code."&mode=driving&language=en-EN&sensor=false&key=AIzaSyA2b8Zh0rzAJQjwDn0_CZ_tHdPXm6G2Sjs";

	$data = @file_get_contents($url);

	$result = json_decode($data, true);

	$status = $result["status"];

	if ($status == 'OK'){
		$distance = (int)$result["rows"][0]["elements"][0]["distance"]["text"];
		Mage::log("$postcode1 => $postcode2--".$distance,null,"distance.txt");	


	}
	else
	{
		$resource = Mage::getSingleton('core/resource');
		$readConnection = $resource->getConnection('core_read');

		if ($country_code == 'NL'){
				$postcode2 = (int)$postcode2;

				$select_srg = "select distance from infogratic_shippingcalc where country_code = '".$country_code."' and postcode = '".$postcode2."'";
				$snc = $readConnection->fetchOne($select_srg);

				if (strlen($snc) == 0){
					$distance  = 200;
				}
				else{
					$distance  = (int)$snc;
				}
		}
	}
	return $distance;
}










?>
