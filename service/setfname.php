<?php
  $increment_id = "2020002179";

  require_once('../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

  $resource = Mage::getSingleton('core/resource');
  $readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');





exit;


    $items = $readConnection->fetchAll("SELECT quote_item_id,product_options FROM sales_flat_order_item 
                                      WHERE order_id = (SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id."')");

  foreach ($items as $item){
    $quote_item_id = $item["quote_item_id"];
    $product_options = strtolower($item["product_options"]);
    
    if (strpos($product_options,'dubbelzijdig')){
      $srg = "SELECT t1.id,t1.type_qty,(SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE quote_id = t1.quote_id AND type_qty = t1.type_qty) AS `count`,
                  (SELECT refstr FROM infogratic_refnumber WHERE refnumber = t1.quote_id) AS reference
                  FROM infogratic_uploadfilelist AS t1 
                  WHERE t1.quote_id = ".$quote_item_id.";";
      $cifts = $readConnection->fetchAll($srg);  
      $ids = [];
      
            foreach ($cifts as $cift){
              $id         = $cift["id"];
              $type_qty   = $cift["type_qty"];
              $count      = $cift["count"];
              $reference  = $cift["reference"];
           
              
              

              $srch = $type_qty."|".$reference;

              $ids[] = $srch;

              //exit;
              $knm =  array_count_values($ids)[$srch];
                 $reference = strtolower($reference);
                 $reference = str_replace("&","_and_",$reference);
                 $reference = str_replace(" ","_",$reference);
                 $reference = str_replace("-","_",$reference);
                 $reference = str_replace("(","_",$reference);
                 $reference = str_replace(")","_",$reference);
                 $reference = str_replace("=","_",$reference);
                 $reference = str_replace("?","_",$reference);
                 $reference = str_replace("%","_",$reference);
                 $reference = str_replace("!","_",$reference);

              $fname = $increment_id."_".$knm."-".$count."_".$type_qty."___".$reference;
              
              $a_fname_count = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$fname."'");
              
              if ($a_fname_count == 0)
              {
                  $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
                  $writeConnection->query($update_srg);
              }
              else
              {
                  $fname = $fname.$a_fname_count;
                  $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
                  $writeConnection->query($update_srg);
              }
              

            //echo "cift---".$quote_item_id."<br>";
          }
    }
    else{
        $srg = "SELECT t1.id,t1.quote_id,(SELECT refstr FROM infogratic_refnumber WHERE refnumber = t1.quote_id) AS reference FROM infogratic_uploadfilelist AS t1 WHERE quote_id = ".$quote_item_id.";";
        $a = 1;
       $items2 = $readConnection->fetchAll($srg);
        foreach ($items2 as $item2){
          $reference = $item2["reference"];
          
            $reference = strtolower($reference);
                 $reference = str_replace("&","_and_",$reference);
                 $reference = str_replace(" ","_",$reference);
                 $reference = str_replace("-","_",$reference);
                 $reference = str_replace("(","_",$reference);
                 $reference = str_replace(")","_",$reference);
                 $reference = str_replace("=","_",$reference);
                 $reference = str_replace("?","_",$reference);
                 $reference = str_replace("%","_",$reference);
                 $reference = str_replace("!","_",$reference);
          
          $id        = $item2["id"];
           $fname = $increment_id."_".$a."___".$reference;
           
            $b_fname_count = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$fname."'");
          
            if ($b_fname_count == 0)
            {
                $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
                $writeConnection->query($update_srg); 
            }
            else
            {
                $fname = $fname.$b_fname_count;
                $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
                $writeConnection->query($update_srg); 
            }
            
          
          
          
          $a++;
          
        }
    }

  }



  



?>