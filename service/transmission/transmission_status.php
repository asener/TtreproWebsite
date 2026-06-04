<?php
$client = new SoapClient('http://portal.trans-mission.nl/webservices/TMSOnline.wsdl', array('soap_version' => SOAP_1_2,'trace' => 1));
$oLogin = new stdClass();
$oLogin->username = 'info@ttrepro.nl';
$oLogin->password = 'TTREP345408';
$oLogin->depot = '4100';
$oLogin->verlader ='345408';


require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');







try {


	$res = $_POST["inc"];
	

	$zendingnr = "";
	$datum = "31-03-2022";

	$resu  = $client->getOpdrachtStatus($oLogin,$datum,$zendingnr,$res);
	if ($resu)
	{


		$post_code_srg = "select postcode from sales_flat_order_address where entity_id = (select shipping_address_id from sales_flat_order where increment_id = '".$res."');";
		$post_code = $readConnection->fetchOne($post_code_srg);
		$post_code = strtoupper($post_code);
		$post_code = str_replace(" ", "", $post_code);

		
		$resu = $resu[0];
		$Zendingnummer = $resu->Zendingnummer;
		$aOpdrachtStatusRegel = $resu->aOpdrachtStatusRegel;

		foreach ($aOpdrachtStatusRegel as $package)
		{
			$Barcode = $package->Barcode;
			$Referentie = $package->Referentie;

			$aRegelHistorie = $package->aRegelHistorie;
			if ($aRegelHistorie)

			{
				foreach ($aRegelHistorie as $package_history)
				{

					$package_history_description = $package_history->Omschrijving;
					$package_history_datum       = $package_history->Dtprocessed;
					echo $res."|".$Zendingnummer."|".$post_code."|".$Barcode."|".$Referentie."|".$package_history_description."|".$package_history_datum."<br>";
				}
			}
			

			

		}


	}
	



}
catch(Exception $e){

	//hata var ise burada yakalanır
echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}




?>