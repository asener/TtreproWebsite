<?php
      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();

      
      try{
        $readConnection = Mage::getSingleton('core/resource')->getConnection('core_read');
        $writeConnection = Mage::getSingleton('core/resource')->getConnection('core_write');
        
        $json_string = Mage::app()->getRequest()->getParam('json');

        $entity_id = Mage::app()->getRequest()->getParam('productid');
        
                $myArray2 = json_decode($json_string, true);
        
        
        $new_array = get_new_array($myArray2);
        $silinecek_method = [];
        
        $keys = array_keys($new_array);
        foreach ($keys as $key){
            $k = $key;  
            $v = $new_array[$key];
          
            $method_srg = "SELECT DISTINCT(methodname) FROM ttrepro_killmethods WHERE attributename = '".$k."' AND attributevalue = '".$v."'";
            $methods = $readConnection->fetchAll($method_srg);
          
            if (count($methods) > 0)
            {
                foreach ($methods as $met)
                {
                    $silinecek_method[] = $met["methodname"];
                }  
            }
          }
        
        Mage::log($silinecek_method,null,"m501.txt");
        
        
        
        Mage::log($new_array,null,"m5.txt");

        $ek_srg = "";
        $customer_group = 'Not logged in';
         $materiall = "";
           if ($materiall == ''){
            $store_id = Mage::app()->getStore()->getStoreId();
            $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);
             
          
            $material_vals = explode(",",$material_values);
            foreach ($material_vals as $material_val){
                        if (strlen($materiall) == 0){
                            if (array_key_exists($material_val, $new_array)) {
                                $materiall = $new_array[$material_val];

                            }
                        }
              
              
            }
          Mage::log($material_values,null,"mat_values.txt");
        }
        if ($materiall == ''){
          $obj = Mage::getModel('catalog/product');
          $_product = $obj->load($entity_id); 
           $materiall =  $_product->getName();
          
          
        }
        
        Mage::log($materiall,null,"cm100.txt");

        $musteri_id = 0;
        
        
        if (Mage::getSingleton('customer/session')->isLoggedIn()) {
            $customerData = Mage::getSingleton('customer/session')->getCustomer();
            $customerid =  $customerData->getId();
            $musteri_id =  $customerid; 
          
          
            $customer_group = get_customer_group_name2($readConnection,$customerid,$materiall);
            
            Mage::log($customerid,null,"cm1.txt");
            Mage::log($customer_group,null,"cm.txt");
          
          
          
        }
        

     $total_qty = 0;
        
       
        
        $ek_number = "";
        if (array_key_exists('Aantal', $new_array)) {
            $ek_number = $new_array["Aantal"];
            
        }
        
     
        Mage::log($materiall,null,"mat_values3.txt");
        
        
        
        
        $groupped_lgc = ifgroupped($readConnection,$entity_id,$materiall);
        if ($groupped_lgc == 1){
             $total_qty = $this->get_total_qty($entity_id,$readConnection);
        }
        
        
        $extra_fee = $this->get_extra_options($entity_id,$myArray2,$readConnection);
        $__product = Mage::getModel('catalog/product')->load($entity_id);
 
        $product_type = $__product->getAttributeText('product_type');

        if (strlen($entity_id) == 0){
            $entity_id = $this->getProduct()->getId();
        }



        $options ;

        $options_arr = [];

        if (array_key_exists('Options', $new_array)) {
            $options = $new_array["Options"];
            $options_arr = explode(",",$options);
        }
        $calculation_srg = "select calculation from matrix_product_calculation where entity_id = ".$entity_id;
        $calculation_snc = $readConnection->fetchOne($calculation_srg);
        
        Mage::log($calculation_snc,null,"cs.txt");

        $spandoekframe =  false;
      
        if (strpos($calculation_snc,'spandoekframe')){
            $spandoekframe = true;
        }
        $calculation_arr = json_decode($calculation_snc,true);
        $yeni_calc = [];
        
         Mage::log($calculation_arr,null,"m502.txt");
        
        $a = 0;
        foreach ($calculation_arr as $cal_arr){
            $calc_type = $cal_arr["calc_type"];
            
            if (!in_array($calc_type,$silinecek_method)){
                $yeni_calc[$a]["item_0"] = $cal_arr["item_0"];
                $yeni_calc[$a]["item_1"] = $cal_arr["item_1"];
                $yeni_calc[$a]["item_2"] = $cal_arr["item_2"];
                $yeni_calc[$a]["item_3"] = $cal_arr["item_3"];
                $yeni_calc[$a]["calc_type"] = $cal_arr["calc_type"];
                $yeni_calc[$a]["table_name"] = $cal_arr["table_name"];
                $yeni_calc[$a]["type"] = $cal_arr["type"];
                $yeni_calc[$a]["add"] = $cal_arr["add"];
            } 
              $a++;
        }
        $calculation_arr = $yeni_calc;
        
        
         Mage::log($calculation_arr,null,"m503.txt");
       
        
        
        
        
        $tablo_adi = "matrix_indexgenel_".date("Y_m_d").date("h_i_sa")."_".rand(10,1000)."_c_".$musteri_id;
        Mage::log($tablo_adi,null,"tb.txt");

        // baslangic
        
        $yeni_tablo_sorgu = "";
Mage::log("1",null,"m4.txt");
       // $days = "select distinct(day) from  material_product_price  as t1 where atr_2 = '".$materiall."' and type='pp' and customer_group = '".$customer_group."' order by day asc";
        $days = "select distinct(day) from  material_product_price  as t1 where atr_2 = '".$materiall."' and customer_group = '".$customer_group."' order by day asc";
        
        
        
        Mage::log($days,null,"m4.txt");
        $days_snc = $readConnection->fetchCol($days);
        
        
        $days2 = implode(",", $days_snc);

        $yeni_tablo_sorgu = "create table ".$tablo_adi." (adet int,atr_1 int";

        foreach ($days_snc  as $day) {
            $yeni_tablo_sorgu  .= ",price_".$day." decimal(18,2),frame_".$day." decimal(18,2)";
        }
        $ek_number_str = ",(".$ek_number.",".$ek_number.")";
        $ek_number_str = str_replace(",(,)","",$ek_number_str);

                    $insert_str = "insert into ".$tablo_adi." (adet,atr_1) values 
                                    (1,1)
                                    ,(2,2)
                                    ,(3,3)
                                    ,(4,4)
        ,(5,5)".$ek_number_str;

        
        
        
        
        
        
        $yeni_tablo_sorgu .= ")";

        //$writeConnection->query($yeni_tablo_sorgu);
        $this->execute_query($yeni_tablo_sorgu);
    	//$writeConnection->query($insert_str);
        $this->execute_query($insert_str);

        $alter_srg = "ALTER TABLE `".$tablo_adi."` ADD INDEX `material_deneme_2019_1_idx_1` (`atr_1`);";
        foreach ($days_snc  as $day) {
            $alter_srg .= "ALTER TABLE `".$tablo_adi."` ADD INDEX `material_deneme_2019_1_idx_adet_1_".$day."` 
            (`adet`,`atr_1`,`price_".$day."`);";
            

        }
        $writeConnection->query($alter_srg);
        //$this->execute_query($alter_srg);
        // bitis

        $ekle_srg = "";

        $minus_cm = 14;
        foreach ($calculation_arr as $calc_a){
            $calc_type = $calc_a["calc_type"];
            $table_name = $calc_a["table_name"];
          
          Mage::log($calc_type,null,"m3.txt");
            switch ($calc_type){
                case "system":
                
                
                
                
                break;
                case "system2":
                $item_0 = "";
                $item_1 = "";
                if (isset($new_array[$calc_a["item_0"]])){
                    $item_0 = $new_array[$calc_a["item_0"]]; 
                 }
                  if (strlen($item_0) == 0){
                    $item_0 = $__product->getName();
                  }
                
                 if (isset($new_array[$calc_a["item_1"]])){
                    $item_1 = $new_array[$calc_a["item_1"]]; 
                 }
                  $item_1 = str_replace("cm","",$item_1);
                
                  
                  
                   foreach ($days_snc  as $day) {
                      for ($k= 1 ;$k <=5;$k++){
                          
                          $format_3 = $item_1;
                          $format_3 = str_replace("cm","",$format_3);
                          $format_3 = trim($format_3);
                          $format_bol = explode("x",$format_3);
                          $wi = $format_bol[0];
                          $le = $format_bol[1];  
                        
                          $tot = (int)$this->get_total_qty4($item_0,$wi,$le,$customer_group);
                         
                          $qty2 = $k  + $tot;
                            
                        
                          $price_system_srg = "select price from material_product_price where atr_1 = ".$qty2." and  type='sys' and  atr_2 = '".$item_0."' and format2 = '".$item_1."' and customer_group = '".$customer_group."'";
                          $price_system = (float)$readConnection->fetchOne($price_system_srg);
                 
                          Mage::log($price_system_srg,null,"503.txt");
                        
                          $update_s = "update ".$tablo_adi ." set price_".$day ." = price_".$day ." + (". $k ." * ".$price_system.") where atr_1 = ".$k;
                          $writeConnection->query($update_s);
                        
                        Mage::log($update_s,null,"m2.txt");
                      }     
                   }
                
                break;
                
                case "system2v":
                $item_0 = "";
                $item_1 = "";
                if (isset($new_array[$calc_a["item_0"]])){
                    $item_0 = $new_array[$calc_a["item_0"]]; 
                 }
                 if (isset($new_array[$calc_a["item_1"]])){
                    $item_1 = $new_array[$calc_a["item_1"]]; 
                 }
                  $item_1 = str_replace("cm","",$item_1);
                
                  
                  
                   foreach ($days_snc  as $day) {
                      for ($k= 1 ;$k <=5;$k++){
                          $price_system = (float)$readConnection->fetchOne("select price from material_product_price where atr_1 = ".$k." and  type='sysv' and  atr_2 = '".$item_0."' and format2 = '".$item_1."' and customer_group = '".$customer_group."'");
                 
                          
                        
                          $update_s = "update ".$tablo_adi ." set price_".$day ." = price_".$day ." + (". $k ." * ".$price_system.") where atr_1 = ".$k;
                          $writeConnection->query($update_s);
                        
                        Mage::log($update_s,null,"m2.txt");
                      }     
                   }
                
                break;
                
                
                
                case "metrekare":
             
                if (array_key_exists($calc_a["item_0"], $new_array)){
                    $item_0 = "";  
                    $item_1 = ""; 
                    $item_2 = "";  

                  
                    if (isset($new_array[$calc_a["item_0"]])){
                        $item_0 = $new_array[$calc_a["item_0"]]; 
                        if (strlen($item_0) == 0 && $calc_a["item_0"] == 'Materiaal'){
                                $store_id = Mage::app()->getStore()->getStoreId();
                                $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                $material_vals = explode(",",$material_values);
                                foreach ($material_vals as $material_val){
                                         
                                                if (array_key_exists($material_val, $new_array)) {
                                                    $item_0 = $new_array[$material_val];
                                                  }
                                }
                              if (strlen($item_0) == 0){
                                   $obj = Mage::getModel('catalog/product');
                                   $_product = $obj->load($entity_id); 
                                   $item_0 =  $_product->getName();
                              }
                          
                          
                        }

                    }
                    if (isset($new_array[$calc_a["item_1"]])){
                        $item_1 = $new_array[$calc_a["item_1"]];
                        
                                                if (strlen($item_1) == 0 && $calc_a["item_1"] == 'Materiaal'){
                                $store_id = Mage::app()->getStore()->getStoreId();
                                $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                $material_vals = explode(",",$material_values);
                                foreach ($material_vals as $material_val){
                                         
                                                if (array_key_exists($material_val, $new_array)) {
                                                    $item_1 = $new_array[$material_val];
                                                  }
                                }
                              if (strlen($item_0) == 0){
                                   $obj = Mage::getModel('catalog/product');
                                   $_product = $obj->load($entity_id); 
                                   $item_1 =  $_product->getName();
                              }
                          
                          
                        }
                    }
                  //  if (isset($new_array[$calc_a["item_2"]])){
                        $item_2 = $new_array[$calc_a["item_2"]]; 
                              if (strlen($item_2) == 0 && $calc_a["item_2"] == 'Materiaal'){
                                $store_id = Mage::app()->getStore()->getStoreId();
                                $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                $material_vals = explode(",",$material_values);
                                foreach ($material_vals as $material_val){
                                         
                                                if (array_key_exists($material_val, $new_array)) {
                                                    $item_2 = $new_array[$material_val];
                                                  }
                                }
                              if (strlen($item_2) == 0){
                                   $obj = Mage::getModel('catalog/product');
                                   $_product = $obj->load($entity_id); 
                                   $item_2 =  $_product->getName();
                              }
                          
                          
                        }
                      
                      
                      
                   // }
                $err = 0;
                $yeni_tablo_sorgu = "";

                                
                if ($spandoekframe){
                 
                    $item_0 = $item_0 - $minus_cm;
                   
                    $item_1 = $item_1 - $minus_cm;
                    //exit;
                }
                $days = "select distinct(day) from  material_product_price  as t1 where  atr_2 = '".$item_2."'   and type='pp' and customer_group = '".$customer_group."' order by day asc";
  
                  Mage::log($days,null,"op1.txt");
                  
                  

                $days_snc = $readConnection->fetchCol($days);

                $days2 = implode(",", $days_snc);

         
                $price_str = "";
                $ara_str = "";
                $day_str = "";

         

                $width = $item_0;
                $height = $item_1;

                // sonradan ekledim
                $result = $readConnection->fetchCol("select adet from ".$tablo_adi);
           
							   foreach ($result as $res) {

                                       $adet = (int)$res;
                                      

							   		foreach ($days_snc as $gun) {
                                    
                                        $hangi_price    = $adet * $width * $height / 10000;
                                        $hangi_price2 = ceil($hangi_price + $total_qty);
                                        
							   			$price_srg = "select price * ".$hangi_price." from material_product_price where type = 'pp' and  customer_group = '".$customer_group."' and atr_1 ='".$hangi_price2."' and atr_2 = '".$item_2."' and day = ".$gun;
                                      
                                        $price_res = $readConnection->fetchOne($price_srg);
                                        
							   			if (strlen($price_res) == 0){
							   				$price_srg = "select price * ".$hangi_price." from material_product_price where type = 'pp' and atr_2 = '".$item_2."' and  customer_group = '".$customer_group."' and day = ".$gun." order by atr_1 desc limit 1";
                            	 			$price_res = $readConnection->fetchOne($price_srg);
                                        }
                                        $price_adet = number_format(($price_res / $adet),2) * $adet ;
                                        
                                        //$update_srg = "update ".$tablo_adi." set price_".$gun." = round(".$price_res." / ".$adet.",2) * ".$adet." where adet = ".$adet;


                                        $price_set = round($price_res /$adet,2) * $adet;

                                        $update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_set."' where adet = ".$adet;

                                 
							   			$writeConnection->query($update_srg);
                                        //$this->execute_query($update_srg);
							   			
							   		}

							   }









  }
                break;
                case "metrekare_nomat":
                if (array_key_exists($calc_a["item_0"], $new_array)){
                    $item_0 = "";  
                    $item_1 = ""; 
                  
                    if (isset($new_array[$calc_a["item_0"]])){
                        $item_0 = $new_array[$calc_a["item_0"]]; 
                    }
                    if (isset($new_array[$calc_a["item_1"]])){
                        $item_1 = $new_array[$calc_a["item_1"]]; 
                    }
                $err = 0;
                $yeni_tablo_sorgu = "";

                                
                if ($spandoekframe){
                    $item_0 = $item_0 - $minus_cm;
                    $item_1 = $item_1 - $minus_cm;
                }
                $days = "select distinct(day) from  material_product_price  as t1 where type='pp' and atr_2 = '".$materiall."' and customer_group = '".$customer_group."' order by day asc";


                
                $days_snc = $readConnection->fetchCol($days);

                $days2 = implode(",", $days_snc);

                $ilk_day = $days_snc[0];

                $price_str = "";
                $ara_str = "";
                $day_str = "";

                $price_str2 = "adet,atr_1,price_".$ilk_day;

                $width = $item_0;
                $height = $item_1;

                // sonradan ekledim

                 							   $result = $readConnection->fetchCol("select adet from ".$tablo_adi);

							   foreach ($result as $res) {

							   		$adet = (int)$res;
							   		foreach ($days_snc as $gun) {
							   			$hangi_price = $adet * $width * $height / 10000;
                      Mage::log($total_qty,null,"p100");
                                        $hangi_price2 =  $total_qty + $hangi_price;
                                        
                         
                      $hangi_say = floor($hangi_price2);
                      if ($hangi_say == 0){
                          $hangi_say = ceil($hangi_price2);
                      }
                      
                      $price_srg = "select price * ".$hangi_price." from material_product_price where type = 'pp' and customer_group = '".$customer_group."' and atr_1 = ".$hangi_say." and atr_2 = '".$materiall."' and day = ".$gun;
               
                                        
							   			$price_res = $readConnection->fetchOne($price_srg);

							   			if (strlen($price_res) == 0){
							   				 			$price_srg = "select price * ".$hangi_price." from material_product_price where type = 'pp' and customer_group = '".$customer_group."' and atr_2 = '".$materiall."' and day = ".$gun." order by atr_1 desc limit 1";

                                            
                                            
							   				 			$price_res = $readConnection->fetchOne($price_srg);
							   			}
                                           $update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;

                                        $this->execute_query($update_srg);
							   			
							   		}

							   }





  }
                                break;

                case "metrekare2v":

                    if (array_key_exists($calc_a["item_0"],$new_array)){
                              $m_value = "";                                    
                              $item_2 = "";
      Mage::log("0",null,"100.txt");

                              if (isset($new_array[$calc_a["item_0"]])){
                                    $item_0 = $new_array[$calc_a["item_0"]];
                                    
                                    if (strlen($m_value) == 0 && $calc_a["item_0"] == 'Materiaal'){
                                            $store_id = Mage::app()->getStore()->getStoreId();
                                            $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                            $material_vals = explode(",",$material_values);
                                            foreach ($material_vals as $material_val){

                                                            if (array_key_exists($material_val, $new_array)) {
                                                                $item_0 = $new_array[$material_val];
                                                              }
                                            }
                                          if (strlen($m_value) == 0){
                                               $obj = Mage::getModel('catalog/product');
                                               $_product = $obj->load($entity_id); 
                                               $item_0 =  $_product->getName();
                                          }


                                    }
                                
                                
                                  
                              }

                              //if (isset($new_array[$calc_a["item_2"]])){
                                    $item_2 = $new_array[$calc_a["item_2"]]; 
                                     Mage::log($item_2 ,null,"m8.txt");
                                     Mage::log($calc_a["item_2"],null,"m9.txt"); 
                                    if (strlen($item_2) == 0 && $calc_a["item_2"] == 'Materiaal'){
                                            $store_id = Mage::app()->getStore()->getStoreId();
                                            $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                            $material_vals = explode(",",$material_values);
                                            foreach ($material_vals as $material_val){
                                                      Mage::log($material_val,null,"m7.txt");
                                                            if (array_key_exists($material_val, $new_array)) {
                                                                $item_2 = $new_array[$material_val];
                                                              }
                                            }
                         


                                    }
                                    
                            //  }
                      
                      
                                       if (strlen($item_2) == 0){
                                               $obj = Mage::getModel('catalog/product');
                                               $_product = $obj->load($entity_id); 
                                               $item_2 =  $_product->getName();
                                          }
                      
                      
                                              // sonradan ekledim
                              $days = "select distinct(day) from  material_product_price  as t1 where  atr_2 = '".$item_2."'  and type='pv' and customer_group = '".$customer_group."' order by day asc";

                              Mage::log($days,null,"m6.txt");
                        
                        
                            $days_snc = $readConnection->fetchCol($days);
                       
                        
                              $days2 = implode(",", $days_snc);
     

                            $result = $readConnection->fetchCol("select adet from ".$tablo_adi);
                      
                      
                       Mage::log($result,null,"m60.txt");
                      
                      
                               foreach ($result as $res) {
							   		$adet = (int)$res;
							   		foreach ($days_snc as $gun) {
							   			  $item_0 = str_replace("cm","",$item_0);
                        $item_0 = trim($item_0);
                        
                      $bol_item = explode("x",$item_0);
                      $wi = $bol_item[0];
                      $le = $bol_item[1];
                      
                       $tot = $this->get_total_qty4($item_2,$wi,$le,$customer_group);
     
                        
                                        
                        $total =   $tot + $adet; 
                      
                       
                      
                      
                      Mage::log($total,null,"500.txt");
							   			  $price_srg = "select price * ".$adet." from material_product_price where type = 'pv' and atr_2 = '".$item_2."' and customer_group = '".$customer_group."' and format2 ='".$item_0."' and day = ".$gun." and atr_1 = '".$total."'";

                           Mage::log($price_srg,null,"501.txt");             
                                        
                                        
							   			$price_res = $readConnection->fetchOne($price_srg);
                      
                      Mage::log($price_res,null,"502.txt");  

							   			if (strlen($price_res) == 0){
							   				 			$price_srg = "select price * ".$adet." from material_product_price where type = 'pv' and atr_2 = '".$item_2."' and customer_group = '".$customer_group."' and format2 ='".$item_0."' and day = ".$gun." order by atr_1 desc limit 1";
							   				 			$price_res = $readConnection->fetchOne($price_srg);
                                           }
                                           $price_res = round(($price_res / $adet),2) * $adet;
							   			$update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
                                           //$writeConnection->query($update_srg);
                                           
                 
                               
                                        $this->execute_query($update_srg);
							   		}
							   }
                        }
                break;
                
                
                
                
                                case "metrekare2":

                    if (array_key_exists($calc_a["item_0"],$new_array)){
                              $m_value = "";                                    
                              $item_2 = "";
      Mage::log("0",null,"100.txt");

                              if (isset($new_array[$calc_a["item_0"]])){
                                    $m_value = $new_array[$calc_a["item_0"]];
                                    
                                    if (strlen($m_value) == 0 && $calc_a["item_0"] == 'Materiaal'){
                                            $store_id = Mage::app()->getStore()->getStoreId();
                                            $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                            $material_vals = explode(",",$material_values);
                                            foreach ($material_vals as $material_val){

                                                            if (array_key_exists($material_val, $new_array)) {
                                                                $m_value = $new_array[$material_val];
                                                              }
                                            }
                                          if (strlen($m_value) == 0){
                                               $obj = Mage::getModel('catalog/product');
                                               $_product = $obj->load($entity_id); 
                                               $m_value =  $_product->getName();
                                          }


                                    }
                                
                                
                                  
                              }

                              //if (isset($new_array[$calc_a["item_2"]])){
                                    $item_2 = $new_array[$calc_a["item_2"]]; 
                                     Mage::log($item_2 ,null,"m8.txt");
                                     Mage::log($calc_a["item_2"],null,"m9.txt"); 
                                    if (strlen($item_2) == 0 && $calc_a["item_2"] == 'Materiaal'){
                                            $store_id = Mage::app()->getStore()->getStoreId();
                                            $material_values = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', $store_id);

                                            $material_vals = explode(",",$material_values);
                                            foreach ($material_vals as $material_val){
                                                      Mage::log($material_val,null,"m7.txt");
                                                            if (array_key_exists($material_val, $new_array)) {
                                                                $item_2 = $new_array[$material_val];
                                                              }
                                            }
                                          if (strlen($item_2) == 0){
                                               $obj = Mage::getModel('catalog/product');
                                               $_product = $obj->load($entity_id); 
                                               $item_2 =  $_product->getName();
                                          }


                                    }
                                    
                            //  }
                      
                      
                      
                      
                              $exp = explode("x", $m_value);

                              $width = $exp[0];
                              $width = str_replace("cm", "", $width);
                              $width = trim($width);

                              $height = $exp[1];
                              $height = str_replace("cm", "", $height);
                              $height = trim($height);

                              if ($spandoekframe){
                                    $width = $width - $minus_cm;
                                    $height = $height - $minus_cm;
                              }
                                              // sonradan ekledim
                              $days = "select distinct(day) from  material_product_price  as t1 where type = 'pp' and atr_2 = '".$item_2."'  and type='pp' and customer_group = '".$customer_group."' order by day asc";

                              Mage::log($days,null,"m6.txt");
                        
                        
                            $days_snc = $readConnection->fetchCol($days);
                       
                        
                              $days2 = implode(",", $days_snc);
     

                            $result = $readConnection->fetchCol("select adet from ".$tablo_adi);
                               foreach ($result as $res) {
							   		$adet = (int)$res;
							   		foreach ($days_snc as $gun) {
							   			$hangi_price = $adet * $width * $height / 10000;
                                        $hangi_price2 = ceil($total_qty + $hangi_price);
                                        
                                        
							   			$price_srg = "select price * ".$hangi_price." from material_product_price where type = 'pp' and  atr_2 = '".$item_2."' and customer_group = '".$customer_group."' and atr_1 ='".$hangi_price2."' and day = ".$gun;
                      Mage::log($price_srg,null,"a1.txt");
                                        
                                        
                                        
							   			$price_res = $readConnection->fetchOne($price_srg);

							   			if (strlen($price_res) == 0){
							   				 			$price_srg = "select price * ".$hangi_price." from material_product_price where  atr_2 = '".$item_2."'  and customer_group = '".$customer_group."'and day = ".$gun." order by atr_1 desc limit 1";
							   				 			$price_res = $readConnection->fetchOne($price_srg);
                                           }
                                           $price_res = round(($price_res / $adet),2) * $adet;
							   			$update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
                                           //$writeConnection->query($update_srg);
                                           
                     Mage::log("metrekare2-----".$update_srg,null,"m1.txt");
                               
                                        $this->execute_query($update_srg);
							   		}
							   }
                        }
                break;
                
                
                case "metrekare2_nomat":
                    if (array_key_exists($calc_a["item_0"],$new_array)){
                              $m_value = "";                                    
                       

                              if (isset($new_array[$calc_a["item_0"]])){
                                    $m_value = $new_array[$calc_a["item_0"]];
                              }
                              $exp = explode("x", $m_value);

                              $width = $exp[0];
                              $width = str_replace("cm", "", $width);
                              $width = trim($width);

                              $height = $exp[1];
                              $height = str_replace("cm", "", $height);
                              $height = trim($height);

                              if ($spandoekframe){
                                    $width = $width - $minus_cm;
                                    $height = $height - $minus_cm;
                              }

                                              // sonradan ekledim
                              $days = "select distinct(day) from  material_product_price  as t1 where  type='pp' and atr_2 = '".$materiall."' and customer_group = '".$customer_group."' order by day asc";
                              $days_snc = $readConnection->fetchCol($days);
                              

 							   $result = $readConnection->fetchCol("select adet from ".$tablo_adi);

							   foreach ($result as $res) {

							   		$adet = (int)$res;
							   		foreach ($days_snc as $gun) {
							   			$hangi_price = $adet * $width * $height / 10000;
                                        $hangi_price2 = $total_qty + $hangi_price;
                       
                      $hangi_say = floor($hangi_price2);
                      if ($hangi_say == 0){
                          $hangi_say = ceil($hangi_price2);    
                      }
                      
                      
							   			$price_srg = "select price * ".$hangi_price." from material_product_price where  customer_group = '".$customer_group."' and atr_2 = '".$materiall."' and atr_1 = ".$hangi_say." and day = ".$gun;
							   			Mage::log($price_srg,null,"air1.txt");
                      
                      $price_res = $readConnection->fetchOne($price_srg);

							   			if (strlen($price_res) == 0){
							   				 			$price_srg = "select price * ".$hangi_price." from material_product_price where customer_group = '".$customer_group."' and atr_2 = '".$materiall."' and day = ".$gun." order by atr_1 desc limit 1";
							   				      	Mage::log($price_srg,null,"air2.txt"); 			
                        
                        $price_res = $readConnection->fetchOne($price_srg);
							   			}
							   			$update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
							   			//$writeConnection->query($update_srg);
                                        $this->execute_query($update_srg);
							   			
							   		}

							   }
                                                  }
                break;
                case "acs":
                    $top_acs = 0;

                    $calculated_acs = [];
                                  

                    if ($product_type == 'spandoekframe'){
                        $possible_atrs = ["Kniestuk","Leuningdrager","Koppelmof","Stormfix Spanner","Spanner met Spinhaak"];

                    
                        $new_atrs = [];
                        foreach ($possible_atrs as $myArr)
                        {
                            if (array_key_exists($myArr, $new_array)) {
                                $opt_value = $new_array[$myArr];
                                $opt_name = $myArr;
                              

                                        if (!in_array($opt_name, $calculated_acs)){


                                           $srg = "select (select price * ".$opt_value." from catalog_product_option_price where option_id = t2.option_id) as acs_price 
                                               from (
                                              select t1.option_id , (select product_id from catalog_product_option where option_id = t1.option_id) as entity_id from catalog_product_option_title as t1 where title = '".$opt_name."') as t2 
                                              where t2.entity_id = ".$entity_id; 
                                          $acs_price = $readConnection->fetchOne($srg);

                                          $top_acs = $top_acs +  $acs_price; 
                                           $calculated_acs[] = $opt_name;

                                      }
                        } 
                       }
                    }
                    else {  

                        if (array_key_exists("Options", $new_array)){

                            
                            $options = $new_array["Options"];
                       
                        $options_arr = explode(",", $options);

                        foreach ($options_arr as $options_) {
                            $option_qty = $this->get_acs_value($myArray2,$options_);

                            
                              if (!in_array($options_, $calculated_acs)){
                                    $srg = "select price from catalog_product_option_price where option_id = ".$options_;
                                    $opt_price = $readConnection->fetchOne($srg);
                                    $top_acs =  $top_acs + ($opt_price * $option_qty) ;

                                    $calculated_acs[] = $options_;

                               }
                        }
                            
                        }

                 }
                break;
              case "two_mode":
                $days = "select distinct(day) from  material_product_price  as t1 where type='pp' and customer_group = '".$customer_group."' order by day asc";
   
                              $days_snc = $readConnection->fetchCol($days);
                              

 							   $result = $readConnection->fetchCol("select adet from ".$tablo_adi);

							   foreach ($result as $res) {

							   		$adet = (int)$res;
							   		foreach ($days_snc as $gun) {
                                        $hangi_price = $adet * $width * $height / 10000;
                                        $hangi_price2 = $total_qty + $hangi_price;
                        
                      $hangi_say = floor($hangi_price2);
                      if ($hangi_say == 0){
                          $hangi_say = ceil($hangi_price2);
                      }
                      
							   			$price_srg = "select price * ".$hangi_price." from material_product_price where  customer_group = '".$customer_group."' and atr_1 = ".$hangi_say." and day = ".$gun;
							   			$price_res = $readConnection->fetchOne($price_srg);

							   			if (strlen($price_res) == 0){
							   				 			$price_srg = "select price * ".$hangi_price." from material_product_price where  customer_group = '".$customer_group."'and day = ".$gun." order by atr_1 desc limit 1";
							   				 			$price_res = $readConnection->fetchOne($price_srg);
							   			}
							   			$update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
							   			//$writeConnection->query($update_srg);
                                        $this->execute_query($update_srg);
							   			
							   		}

							   }
 
                break;  
              case "three_mode":

                $err = 0;
            

               $days = "select distinct(day) from  material_product_price  as t1 where  type='pp' and customer_group = '".$customer_group."' and atr_2 = '".$item_2."' order by day asc";
               $days_snc = $readConnection->fetchCol($days);
                              
				$result = $readConnection->fetchCol("select adet from ".$tablo_adi);

							   foreach ($result as $res) {

							   		$adet = (int)$res;
							   		foreach ($days_snc as $gun) {
							   			$hangi_price = $adet * $width * $height / 10000;
                                        $hangi_price2 = $total_qty + $hangi_price;
                      
                      $hangi_say = floor($hangi_price2);
                      if ($hangi_say == 0){
                          $hangi_say = ceil($hangi_price2);
                      }
                      
                      
							   			$price_srg = "select price * ".$hangi_price." from material_product_price where atr_2 = '".$item_2."' and customer_group = '".$customer_group."' and atr_1 = ".$hangi_say." and day = ".$gun;
							   			$price_res = $readConnection->fetchOne($price_srg);

							   			if (strlen($price_res) == 0){
							   				 			$price_srg = "select price * ".$hangi_price." from material_product_price where atr_2 = '".$item_2."' and customer_group = '".$customer_group."'and day = ".$gun." order by atr_1 desc limit 1";
							   				 			$price_res = $readConnection->fetchOne($price_srg);
							   			}
							   			$update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
							   			//$writeConnection->query($update_srg);
                                        $this->execute_query($update_srg);
							   			
							   		}

							   }


                break;
            case "four_mode":
                
                                $item_1 = $new_array[$calc_a["item_1"]];
                $item_2 = $new_array[$calc_a["item_2"]];
                $item_3 = $new_array[$calc_a["item_3"]];
                
                
                   $days = "select distinct(day) from  material_product_price  as t1 where  type='pp' and  atr_2 = '".$item_1."' and customer_group = '".$customer_group."' order by day asc";
                   $days_snc = $readConnection->fetchCol($days);
                   $result = $readConnection->fetchCol("select adet from ".$tablo_adi);




                    
                    
                    
                    $total_qty = 0;
                    if ($groupped_lgc == 1){
                        $total_qty = $this->get_total_qty2($readConnection,$entity_id,$item_1,$item_2);
                    }
                    
                    


                 foreach ($result as $res) {

                                    $adet = (int)$res;
                                    foreach ($days_snc as $gun) {
                                        
                                        $adet2 = $adet + $total_qty;
                                        $price_srg = "select price * ".$adet."  from material_product_price where  atr_2 = '".$item_1."' and atr_3 = '".$item_2."' and atr_4 = '".$item_3."' and customer_group = '".$customer_group."' and atr_1 = '".$adet2."' and day = ".$gun;

                                   
                                        $price_res = $readConnection->fetchOne($price_srg);




                                        if (strlen($price_res) == 0){
                                                        $price_srg = "select price * ".$adet."  from material_product_price where  atr_2 = '".$item_1."' and atr_3 = '".$item_2."' and atr_4 = '".$item_3."' and customer_group = '".$customer_group."' and atr_1 = '".$adet."' and day = ".$gun." order by atr_1 desc limit 1";
                                                        $price_res = $readConnection->fetchOne($price_srg);
                                        }
                                        $update_srg = "update ".$tablo_adi." set price_".$gun." = '".$price_res."' where adet = ".$adet;
                                        //$writeConnection->query($update_srg);
                                        $this->execute_query($update_srg);
                                        
                                    }

                               }
            break;        




              case 'metretul':
                  if (array_key_exists($calc_a["item_0"],$new_array)){
                //if (isset($item_0)){
                          $item_0 = "";
                          $item_1 = "";
                          $item_2 = "";
                      
                      if (array_key_exists($calc_a["item_0"],$new_array)){
                                $item_0 = $new_array[$calc_a["item_0"]]; 
                           }
                      if (array_key_exists($calc_a["item_1"],$new_array)){
                                $item_1 = $new_array[$calc_a["item_1"]]; 
                           }

                      if (array_key_exists($calc_a["item_2"],$new_array)){
                                $item_2 = $new_array[$calc_a["item_2"]]; 
                        }
                       $product = Mage::getModel('catalog/product')->load($entity_id); 
                       $pipe_diameter =  $product->getAttributeText('pipe');
                        Mage::log($pipe_diameter,null,"pipe0.txt");
                    
                       foreach ($days_snc  as $day) {
                          
                         

                          $breedte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where atr_2 = '".$pipe_diameter."' and type = 'pm' and customer_group = '".$customer_group."' and day = ".$day." and atr_1 = ".$item_0;
                          $breedte_price = round($readConnection->fetchOne($breedte_srg),2);

                            Mage::log($breedte_srg,null,"pipe10.txt");

                         
                          if ($breedte_price == 0){
                              $breedte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where atr_2 = '".$pipe_diameter."' and type = 'pm' and customer_group = '".$customer_group."' and day = ".$day." order by atr_1 desc limit 1";
                              $breedte_price = round($readConnection->fetchOne($breedte_srg),2);
                          }
                         
                         

                          $hoogte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where  atr_2 = '".$pipe_diameter."' and  type = 'pm' and customer_group = '".$customer_group."' and day = ".$day." and atr_1 = ".$item_1;
                          $hoogte_price = round($readConnection->fetchOne($hoogte_srg),2);
                         
                         if ($hoogte_price == 0){
                            $hoogte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where  atr_2 = '".$pipe_diameter."' and  type = 'pm' and customer_group = '".$customer_group."' and day = ".$day." order by atr_1 desc limit 1";
                            $hoogte_price = round($readConnection->fetchOne($hoogte_srg),2);
                         
                         }
                         
                         
                          $bre_hoo_price = $breedte_price + $hoogte_price;
                         
                          $update_srg = "update ".$tablo_adi." set price_".$day." = (price_".$day." + ( atr_1 * ".$bre_hoo_price."))";
                          //$writeConnection->query($update_srg);
                     
                           $this->execute_query($update_srg);
                       }
                }
               
                break;
                
              case 'metretul2':
                     
                     if (array_key_exists($calc_a["item_0"],$new_array)){
                              $m_value = $new_array[$calc_a["item_0"]];

                              $item_2 = "";

                               if (array_key_exists($calc_a["item_2"],$new_array)){ 
                                    $item_2 = $new_array[$calc_a["item_2"]];
                               }


                              $exp = explode("x", $m_value);

                              $width = $exp[0];
                              $width = str_replace("cm", "", $width);
                              $width = trim($width);

                              $height = $exp[1];
                              $height = str_replace("cm", "", $height);
                              $height = trim($height);
                      
                              $product = Mage::getModel('catalog/product')->load($entity_id); 
                       $pipe_diameter =  $product->getAttributeText('pipe');
                        Mage::log($pipe_diameter,null,"pipe1.txt");
                      
                              foreach ($days_snc  as $day) {
                                   $breedte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where  type = 'pm' and atr_2 = '".$pipe_diameter."' and customer_group = '".$customer_group."' and day = ".$day." and atr_1 = ".$width;
                                   $breedte_price = round($readConnection->fetchOne($breedte_srg),2);
                                   Mage::log($breedte_srg,null,"pipe10.txt");

                                   if ($breedte_price == 0)
                                   {
                                      $breedte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where  type = 'pm' and atr_2 = '".$pipe_diameter."' and customer_group = '".$customer_group."' and day = ".$day." order by atr_1 desc limit 1";
                                      $breedte_price = round($readConnection->fetchOne($breedte_srg),2);
                                   } 
                                
                                
                                
                                   $hoogte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where  type = 'pm' and atr_2 = '".$pipe_diameter."' and customer_group = '".$customer_group."' and day = ".$day." and atr_1 = ".$height;
                                   $hoogte_price = round($readConnection->fetchOne($hoogte_srg),2);
                                   
                                   if ($hoogte_price == 0){
                                      $hoogte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where  type = 'pm' and atr_2 = '".$pipe_diameter."' and customer_group = '".$customer_group."' and day = ".$day." order by atr_1 desc limit 1";
                                      $hoogte_price = round($readConnection->fetchOne($hoogte_srg),2);
                                   } 
                                  
                                   $bre_hoo_price = $breedte_price + $hoogte_price;
                         
                                   $update_srg = "update ".$tablo_adi." set price_".$day." = (price_".$day." + ( atr_1 * ".$bre_hoo_price."))";
                                   //$writeConnection->query($update_srg);

                                   
                                  $this->execute_query($update_srg);
                              }
                    }
                break;
                
            }


        }


        if ($extra_fee > 0){
            foreach ($days_snc  as $day) {
                $update_srg2 = "update ".$tablo_adi." set price_".$day." = price_".$day." + (".$extra_fee." * atr_1) where price_".$day." > 0;";
                $this->execute_query($update_srg2);
            }
        }
        if ($top_acs > 0){
            foreach ($days_snc  as $day) {
                $update_srg2 = "update ".$tablo_adi." set price_".$day." = price_".$day." + (".$top_acs." * atr_1) where price_".$day." > 0;";
                $this->execute_query($update_srg2);
            }
        }
 

        $select_srg = "select distinct(adet),";

      
        foreach ($days_snc  as $day) {
            //$select_srg .= "(select price_".$day." from ".$tablo_adi." where adet = t1.adet order by price_".$day." limit 1) as price_".$day.",";   
            $select_srg .= "(select price_".$day." from ".$tablo_adi." where adet = t1.adet order by atr_1 asc limit 1) as price_".$day.",";      
        }    
        $select_srg = substr($select_srg, 0,strlen($select_srg) - 1);
        
        $select_srg .= " from ".$tablo_adi." as t1 where adet > 0 order by adet asc";
        
        $sonuc = $readConnection->fetchAll($select_srg);

        $sorgu = "select product_template from matrix_product_template where entity_id = ".$entity_id;
        $snc = $readConnection->fetchOne($sorgu);
        $json = json_decode($snc);

        $day_definition = $json[0]->productiagen;
        $day_arr2 = [];
        
        $day_def = explode(",",$day_definition);

        foreach ($day_def as $day_de) {
            $day_de = explode("|", $day_de)[0];
            $day_arr2[] = $day_de;
        }

        //$drop_table_srg = "drop table ".$tablo_adi;
        //$writeConnection->query($drop_table_srg);
        //$this->execute_query($drop_table_srg);


        $day_definition2 = $this->get_dates($entity_id,$day_arr2,$readConnection);

        $dizi = array();
        $dizi["days"] = $day_definition;
        $dizi["days2"] = $days2;
        $dizi["prices"] = $sonuc;
        $dizi["day_definition"] = $day_definition2;

         $json_dizi = Mage::helper('core')->jsonEncode($dizi);


        $jsonData = $json_dizi;

        return $this->getResponse()->setBody($jsonData);
      
      }catch(Exception $e){
	//hata var ise burada yakalanır
        Mage::log($e->getMessage(),null,"gen_hata.txt");


}
      
  function get_new_array($old_array){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');

        $new_array = [];
        if ($old_array){
        foreach ($old_array as $old_el){
           if (isset( $old_el["name"])){
            $name = $old_el["name"];
            $value = $old_el["value"];
            $name = str_replace("select_","",$name);
            $name = str_replace("options_","",$name);
            $name = str_replace("_text","",$name);
                  

                  if ($name !== 'toogle-event'){
                       if (is_numeric($name)){
                            if ($name !== 'ids') {
                                $qry = "select title from catalog_product_option_title where option_id = ".$name." and store_id = 0";
                                $name = $readConnection->fetchOne($qry);
                                $new_array[$name] = $value;
                            } 
                         

                       
                       
                       }
       
                  }

                    
            

            }
        }
    }

        return $new_array ;
    }      
   function get_customer_group_name2($readConnection,$customerid,$product_name){
        $srg = "SELECT (SELECT group_name FROM infogratic_pricegroups WHERE id = (t1.price_group_name + 1)) AS name FROM infogratic_price_for_product AS t1 
                    WHERE product_name = '".$product_name."' AND customer_email = (SELECT email FROM customer_entity WHERE entity_id = ".$customerid.")";
        Mage::log( $srg,null,"cm4.txt");
        $snc = $readConnection->fetchOne($srg);
        return $snc;

    }
    function ifgroupped($readConnection,$entity_id,$material){
        $srg = "";
        
        if (strlen($material) == 0){
            $srg = "select count(product_id) from infogratic_ifgroupped where product_id = ".$entity_id."  and groupped = 1";
        }
        else
        {
            $srg = "select count(product_id) from infogratic_ifgroupped where product_id = ".$entity_id." and material_name = '".$material."' and groupped = 1";
        }
        
      
        
        
        return $readConnection->fetchOne($srg);
    }

  function get_total_qty4($model,$width,$length,$customer_group){
          $readConnection = Mage::getSingleton('core/resource')->getConnection('core_read');
    
           $cart = Mage::getModel('checkout/cart')->getQuote();
           $quote_id = $cart->getId();
                          
           $tot = 0; 
           if ($quote_id > 0){
               $qty2_srg = "SELECT ifnull(SUM(qty),0) FROM sales_flat_quote_item WHERE quote_id = ".$quote_id." AND width = '".$width."' and length = '".$length."' AND model = '".$model."' AND groupped = 1";
               $tot = (int)$readConnection->fetchOne($qty2_srg);
           }
           return  $tot;
  }


?>