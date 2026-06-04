<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');

    $srg = "SELECT distinct(CONCAT(entity_id,'|',atr_1,'|',atr_2,'|',atr_3,'|',atr_4,'|',customer_group,'|',day)) AS a,COUNT(CONCAT(entity_id,'|',atr_1,'|',atr_2,'|',atr_3,'|',atr_4,'|',customer_group,'|',day)) AS b  from matrix_product_price   GROUP BY a HAVING b > 1";
    $result = $readConnection->fetchAll($srg);

    if (count($result) > 0){
        foreach ($result as $res){
            $txt = $res["a"];

            $bol = explode("|",$txt);
            $entity_id = $bol[0];
            $atr_1 = $bol[1];
            $atr_2 = $bol[2];
            $atr_3 = $bol[3];
            $atr_4 = $bol[4];
            $customer_group = $bol[5];
            $day = $bol[6];

            echo "Entity_id :".$entity_id.",atr_1 : ".$atr_1.",atr_2 :".$atr_2.",atr_3 :".$atr_3.",atr_4 :".$atr_4.",customer_group :".$customer_group.",day :".$day;
            exit;


        }
    }

?>