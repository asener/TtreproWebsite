<?php
      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();

      $order_delivery_time = trim($_POST["tar"]); 
      $extra =  trim($_POST["ex"]); 

      $resource = Mage::getSingleton('core/resource');
		  $readConnection = $resource->getConnection('core_read');

      $holidays = $readConnection->fetchCol("SELECT tarih FROM holiday_time");


        $tatil_gun = ["Sat", "Sun"];
         $tarih ;  


        for ($i = 1 ;$i < 20;$i++){
            $day_before = date( 'Y-m-d', strtotime( $order_delivery_time . ' +'.$i.' day' ) );
            $dayname = date('D', strtotime($day_before));
            if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun)){
                $order_delivery_time = $day_before;
                $tarih = date("Y-m-d", strtotime($order_delivery_time));
                break;
            }

      }

    $tarih = date( 'Y-m-d', strtotime( $tarih . ' +'.$extra.' day' ) );  
           for ($i = 0 ;$i < 20;$i++){
            $day_before = date( 'Y-m-d', strtotime( $tarih . ' +'.$i.' day' ) );
            $dayname = date('D', strtotime($day_before));
            if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun)){
                $tarih = $day_before;
                $tarih = date("d-m-Y", strtotime($tarih));
                break;
            }

      }              
   
           
        
          echo $tarih;
         //$this->getResponse()->setBody($snc);   
            //var_dump( $product_options);
     



?>