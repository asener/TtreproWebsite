<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


		$resource = Mage::getSingleton('core/resource');
		$readConnection = $resource->getConnection('core_read');
		$writeConnection = $resource->getConnection('core_write');



    $materials = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10');
$materials_a =explode(",",$materials);
$materials = "'".implode("','",$materials_a)."'";

$sql = "SELECT *  FROM 
        (SELECT t1.option_id,(SELECT title FROM catalog_product_option_title WHERE option_id = t1.option_id) AS option_title,t1.option_type_id,
        (SELECT title FROM catalog_product_option_type_title WHERE option_type_id =  t1.option_type_id) value
        from catalog_product_option_type_value AS t1 ) AS t2 
            WHERE t2.option_title IN (".$materials.") ORDER BY option_id asc";

$result = $readConnection->fetchAll($sql);

$option_id_arr = [];
$material_arr = [];

foreach ($result as $res){
    $option_id  = $res["option_id"];
    $value      = $res["value"];
    $option_id_arr[] = $option_id;
    $material_arr[]  = trim($value);
}
    $option_id_arr = array_unique($option_id_arr);
    $material_arr = array_unique($material_arr);

    $option_ids = implode(",",$option_id_arr);


$sql_2 = "SELECT * FROM (SELECT (SELECT VALUE FROM catalog_product_entity_varchar WHERE entity_id = t2.entity_id AND attribute_id = 71) name FROM catalog_product_entity AS t2 WHERE entity_id NOT IN (

SELECT product_id FROM catalog_product_option WHERE option_id IN (".$option_ids."))) AS t3 WHERE t3.NAME <> 'Shipment'";

$names = $readConnection->fetchCol($sql_2);
foreach ($names as $name){
  $material_arr[] = trim($name);
}

$material_arr = array_unique($material_arr);




		
		$srg = "SELECT email FROM customer_entity";
		$emails = $readConnection->fetchCol($srg);

    $email_mats = [];
    
    foreach ($emails as $email){
      foreach ($material_arr as $material){
          $email_mats[] = $email."|".$material;
        
      }
    }

		$srg1 = "SELECT concat(customer_email,'|',product_name) FROM infogratic_price_for_product";
		$email_mats2 = $readConnection->fetchCol($srg1); 

    $diff1 =   array_diff($email_mats, $email_mats2);
    $diff2 =   array_diff($email_mats2, $email_mats);

    foreach ($diff2 as $dff2){
        $dff2_bol = explode("|",$dff2);
        $email = $dff2_bol[0];
        $mat   = $dff2_bol[1];
        $delete_srg = "delete from infogratic_price_for_product where customer_email = '".$email."' and product_name = '".$mat."'";
        $writeConnection->query($delete_srg);
 
    }

    foreach ($diff1 as $dff1){
        $dff1_bol = explode("|",$dff1);
        $dff1_email = $dff1_bol[0];
        $dff1_mat = $dff1_bol[1];
       
        $company_name_srg = "SELECT value FROM customer_entity_varchar WHERE  attribute_id = 297 AND entity_id = (SELECT entity_id FROM customer_entity WHERE email = '".$dff1_email."')";
			  $company_name 		= $readConnection->fetchOne($company_name_srg);
			  $company_name = str_replace("'","''",$company_name);
        
        $customer_group_id = 6;
      	$insert_srg = "insert into infogratic_price_for_product (customer_name,customer_email,product_name,price_group_name) values ('".$company_name."','".$dff1_email."','".$dff1_mat."','".$customer_group_id."')";
        $writeConnection->query($insert_srg);
      
      
	
    }

    




?>