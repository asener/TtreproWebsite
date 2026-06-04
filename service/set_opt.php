<?php
	
	require_once('../app/Mage.php'); //Path to Magento
	umask(0);
	Mage::app();


	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

	$srg = "select * from optionextended_value where children <> ''";
	$snc = $readConnection->fetchAll($srg);

	foreach ($snc as $sn) {
		$children = $sn["children"];
		$row_id = $sn["row_id"];
        $product_id = $sn["product_id"];
        $option_type_id = $sn["option_type_id"];

        echo "option_type_id--".$option_type_id."<br>";




		$eklenecek_opt = [];

		$child_arr = explode(",", $children);
		foreach ($child_arr as $child) 
		{
			$get_option_type_id = "select option_type_id from optionextended_value where row_id = ".$child." and product_id = ".$product_id;



			$type_id = $readConnection->fetchOne($get_option_type_id);
			echo "option_type_id2--".$type_id."<br>";
      
			if ($type_id){
				      echo  "select option_type_id from optionextended_value where row_id = ".$child."<br>";
      //echo  "type_id---".$type_id."<br><br><br>";


				$eklenecek_opt[] = "optionextended_v_image_".$type_id;
			}
			else{

				$srg = "select option_id from optionextended_option where row_id = ".$child." and product_id = ".$product_id;
				$opt_id = $readConnection->fetchOne($srg);
				$eklenecek_opt[] = "options_".$opt_id."_text";
			}
			
		}
		$eklenecek = implode(",", $eklenecek_opt);

		$update_srg = "update optionextended_value set children_opt = '".$eklenecek."' where row_id = ".$row_id." and product_id = ".$product_id;
		$writeConnection->query($update_srg);

	}



$srg = "select option_type_id,children_opt from optionextended_value where product_id = 957";
$sonuc = $readConnection->fetchAll($srg);



echo json_encode($sonuc);

?>