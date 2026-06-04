<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');




$srg = "select distinct(`order_id2`) from infogratic_uploadfilelist where deliveredtologistic = 1 order by order_id2 asc";
$result = $readConnection->fetchCol($srg);
if (count($result) > 0)
{
	foreach ($result as $res) {
		$link = "https://ttrepro.nl/service/transmission/transmission_status.php";
		$post_data = "inc=".$res;
		$snc = post_data($link,$post_data);

		if (strpos($snc, "Afgehandeld"))
		{
			echo $res.PHP_EOL;
			$update_srg = "update infogratic_uploadfilelist set deliveredtologistic = 0,completed = 1 where deliveredtologistic = 1 and order_id2 = '".$res."'";
			echo $update_srg.PHP_EOL;

			$company_srg = "select count(company) from sales_flat_order_grid where increment_id = '".$res."' and UPPER(company) like '%SNELLERMEDIA%'";
			$company = $readConnection->fetchOne($company_srg);



		
			if ($company == "1")
			{

				$writeConnection->query($update_srg);

				
				echo "SNELLERMEDIA set et";


				$link = "https://apisn.snellermedia.nl/code/productionprocess/prepare_mail/thanks_mail.php";
				$childstore_order_id_srg = "select childstore_order_id from sales_flat_order_grid where increment_id = '".$res."'";
				$childstore_order_id = $readConnection->fetchOne($childstore_order_id_srg);

				$post_data = "om=".$childstore_order_id;
				post_data($link,$post_data);

			}
			else
			{
				$writeConnection->query($update_srg);
			}	
		}
		

	}
}


function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}


?>
