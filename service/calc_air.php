
<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();
	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');
	
	$customer_group = 'Not logged in';

	$gunler_srg = "select distinct(day) from matrix_product_price where entity_id = 1007 and customer_group = 'Not logged in';";
	$gunler = $readConnection->fetchCol($gunler_srg);

	$tablo_adi = "matrix_deneme_".date("Y_m_d").date("h_i_sa")."_".rand(10,1000);

	var_dump($gunler);

	$yeni_tablo_sorgu = "create table ".$tablo_adi." (adet int,atr_1 int";
    

    foreach ($gunler  as $gun) {
            $yeni_tablo_sorgu  .= ",price_".$gun." decimal(18,4),frame_".$gun." decimal(18,4)";

    }

    	$insert_str = "insert into ".$tablo_adi." (adet) values 
    	(1)
    	,(2)
    	,(3)
    	,(4)
    	,(5)
    	,(6)
    	,(7)
    	,(8)
    	,(9)
    	,(10)
    	,(20)
    	,(30)
    	,(40)
    	,(50)
    	,(75)
    	,(100)
    	,(200)
    	,(300)
    	,(400)
    	,(500)
    	,(600)
    	,(700)
    	,(800)
    	,(900)
    	,(1000)

    	";

    $yeni_tablo_sorgu .= ")";
    $writeConnection->query($yeni_tablo_sorgu);
    $writeConnection->query($insert_str);

    $en = 300;
    $boy = 80;

   $result = $readConnection->fetchCol("select adet from ".$tablo_adi);

   var_dump($result);
   echo "<br><br>";
   foreach ($result as $res) {

   		$adet = (int)$res;
   		echo $adet;
   		echo "<br>";


   		foreach ($gunler as $gun) {
   			$hangi_price = $adet * $en * $boy / 10000;
   			$price_srg = "select price * ".$hangi_price." from matrix_product_price where entity_id = 1007 and customer_group = 'Not logged in' and atr_1 = '".round($hangi_price)."' and day = ".$gun;
   			$price_res = $readConnection->fetchOne($price_srg);

   			if (strlen($price_res) == 0){
   				 			$price_srg = "select price * ".$hangi_price." from matrix_product_price where entity_id = 1007 and customer_group = 'Not logged in' and day = ".$gun." order by atr_1 desc limit 1";
   				 			$price_res = $readConnection->fetchOne($price_srg);
   			}



   			$update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
   			echo $update_srg."<br>"; 

   			$writeConnection->query($update_srg);
   			
   		}

   }







    echo $tablo_adi;









?>