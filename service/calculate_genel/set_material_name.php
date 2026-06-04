<?php
      $materiall = "";
        
     
    
    
      if ($materiall == ''){
          $srg1 = "select value from ttrepro_calculate2 where active = 1 and code_str = 'Materiaal' and item_id = ".$num;
          Mage::log($srg1,null,"ss_1.txt");
        
          $materiall = $readConnection->fetchOne($srg1);

        }



       if ($materiall == ''){
          $srg2 = "select value from ttrepro_calculate2 where active = 1 and code_str = 'Model' and item_id = ".$num;
          Mage::log($srg2,null,"ss_2.txt");
         
         
          $materiall = $readConnection->fetchOne($srg2);

        }
      if ($materiall == ''){
        
           $obj = Mage::getModel('catalog/product');
           $_product = $obj->load($entity_id); 
           $mat_name =  $_product->getMatName();
        
           $srg3 = "select value from ttrepro_calculate2 where active = 1 and code_str = '".$mat_name."' and item_id = ".$num;
           Mage::log($srg3,null,"ss_3.txt"); 
            
           $materiall = $readConnection->fetchOne($srg3);


      }





        if ($materiall == '')
        {
          $obj = Mage::getModel('catalog/product');
          $_product = $obj->load($entity_id); 
           $materiall =  $_product->getName();
        } 

        Mage::log($materiall,null,"mat.txt");


?>