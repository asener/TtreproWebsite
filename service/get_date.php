<?php
      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();

      $quote_id = trim($_GET["qid"]);  
      $resource = Mage::getSingleton('core/resource');
		  $readConnection = $resource->getConnection('core_read');
    
      
      $srg = "SELECT product_options,(SELECT shipping_method FROM sales_flat_order WHERE entity_id = t1.order_id) shipping_method  FROM sales_flat_order_item AS t1 WHERE quote_item_id = ".$quote_id;
      $result = $readConnection->fetchAll($srg);
      $snc = "";
      

    
      if (count($result) > 0)  
        { 
            $res = $result[0];
            $product_options = unserialize($res["product_options"]);
        
          
        
        
        
        $product_options = $product_options["options"];
        
        
        //$product_options = $product_options["info_buyRequest"]["options"];

          
            $shipping_method = $res["shipping_method"];
        
            $leverdatum = "";
            foreach ($product_options as $opt)
            {
                $label =  $opt["label"];
                if ($label == 'leverdatum'){
                  $leverdatum = $opt["value"];
                  if (strlen($leverdatum) > 0){
                      $leverdatum = explode(" ",$leverdatum)[1];
                    
                      Mage::log($quote_id."----".$leverdatum,null,"l1.txt");
                  }
                }
            }
        

        
        $tatil_gun = ["Sun", "Sat"];
            if ($shipping_method == 'dhl2_dhl2' || $shipping_method == 'dhlstandard_dhlstandard'){
              $snc = -1;
               $order_delivery_time = explode(" ",$leverdatum)[0];
               $order_delivery_time = trim($order_delivery_time);
               
               Mage::log($quote_id."----".$order_delivery_time,null,"l1.txt");
               
              
              
              
              
              
                for ($i = 1 ;$i < 20;$i++){
                    $day_before = date( 'd-m-Y', strtotime( $order_delivery_time . ' -'.$i.' day' ) );
                    $dayname = date('D', strtotime($day_before));
                    Mage::log("dayname----".$dayname,null,"l1.txt");
                    if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun)){
                        $order_delivery_time = $day_before;
                        $snc = date("d-m-Y", strtotime($order_delivery_time));
                        $dayname = date('w', strtotime($day_before));
                        
                        Mage::log($quote_id."----".$dayname,null,"l1.txt");
                        
                        if ($dayname == 1){
                          $dayname = "Maandag";
                        }
                        if ($dayname == 2){
                          $dayname = "Dinsdag";
                        }
                        if ($dayname == 3){
                          $dayname = "Woensdag";
                        }
                        if ($dayname == 4){
                          $dayname = "Donderdag";
                        }
                        if ($dayname == 5){
                          $dayname = "Vrijdag";
                        }
                        if ($dayname == 6){
                          $dayname = "Zaterdag";
                        }
                        if ($dayname == 0){
                          $dayname = "Zondag";
                        }
                      
                       $snc  = $dayname." ".$snc;
                        
                      
                      
                      
                        break;
                    }
              }       
                  
                  
            }
            
            if ($shipping_method == 'flatrate_flatrate')
            {
              
                 $snc = date("d-m-Y", strtotime($leverdatum));
                  $dayname = date('w', strtotime($leverdatum));
                        if ($dayname == 1){
                          $dayname = "Maandag";
                        }
                        if ($dayname == 2){
                          $dayname = "Dinsdag";
                        }
                        if ($dayname == 3){
                          $dayname = "Woensdag";
                        }
                        if ($dayname == 4){
                          $dayname = "Donderdag";
                        }
                        if ($dayname == 5){
                          $dayname = "Vrijdag";
                        }
                        if ($dayname == 6){
                          $dayname = "Zaterdag";
                        }
                        if ($dayname == 0){
                          $dayname = "Zondag";
                        }
                      
                       $snc  = $dayname." ".$snc; 
            }
        
          echo $snc;
         //$this->getResponse()->setBody($snc);   
            //var_dump( $product_options);
     
        
         }


?>