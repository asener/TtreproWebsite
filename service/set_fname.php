<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

//$increment_id = "2020002012";
$increment_id = $_POST["oid"];

echo $increment_id;





$items = $readConnection->fetchAll("SELECT quote_item_id,product_options FROM sales_flat_order_item 
                                      WHERE order_id = (SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id."')");




  foreach ($items as $item)
  {
    $quote_item_id = $item["quote_item_id"];
    $product_options = strtolower($item["product_options"]);
    
    if (strpos($product_options,'dubbelzijdig')){
      $srg = "SELECT t1.id,t1.type_qty,(SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE quote_id = t1.quote_id AND type_qty = t1.type_qty) AS `count`,
                  (SELECT product_refno FROM sales_flat_order_item  WHERE quote_item_id = t1.quote_id) AS reference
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

        $reference = strtolower(trim($reference));
        $reference = str_replace("&","and",$reference);
        $reference = preg_replace("/[^a-zA-Z0-9 ]+/", "", $reference);
        $reference = str_replace(" ","_",$reference);
        $reference = str_replace("____","_",$reference);
        $reference = str_replace("___","_",$reference);
        $reference = str_replace("__","_",$reference);
          
          if (strlen($reference) > 20)
          {
             $reference =  substr($reference, 0, 20);  
          }
        

        $fname = $increment_id."_".$knm."-".$count."_".$type_qty."___".$reference;
        $d_fname_count = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$fname."'");
        
        if ($d_fname_count == 0)
        {
            $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
            $writeConnection->query($update_srg);
        }
        else
        {
            $fname = $fname.$d_fname_count;
            $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
            $writeConnection->query($update_srg);
        }
        
        
      
      //echo "cift---".$quote_item_id."<br>";
    }
    }
    else{
        $srg = "SELECT t1.id,t1.quote_id,(SELECT product_refno FROM sales_flat_order_item  WHERE quote_item_id = t1.quote_id) AS reference
        
        
        
        
        
        FROM infogratic_uploadfilelist AS t1 
                  WHERE quote_id = ".$quote_item_id.";";
        $a = 1;
       $items2 = $readConnection->fetchAll($srg);
        foreach ($items2 as $item2)
        {
                  $reference = $item2["reference"]; 
          
                  $reference = strtolower(trim($reference));
                  $reference = str_replace("&","and",$reference);
                  $reference = preg_replace("/[^a-zA-Z0-9 ]+/", "", $reference);
                  $reference = str_replace(" ","_",$reference);
                  $reference = str_replace("____","_",$reference);
                  $reference = str_replace("___","_",$reference);
                  $reference = str_replace("__","_",$reference);
                 
                 if (strlen($reference) > 20)
                   {
                     $reference =  substr($reference, 0, 20);  
                   } 

                 $id    = $item2["id"];
                 $fname = $increment_id."_".$a."___".$reference;
          
                 $fname_count = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$fname."'"); 
          
                 if ($fname_count == 0)
                 {
                      $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
                      $writeConnection->query($update_srg);
                 }
                 else
                 {
                      $fname = $fname.$fname_count;
                      $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',order_id2='".$increment_id."',status=1 where id = ".$id;
                      $writeConnection->query($update_srg);
                 }
          
           
                  
          
          
          
          $a++;
          
        }
    }
    
    // bas 1
          $srg = "select product_options from sales_flat_order_item where quote_item_id = ".$quote_item_id;
          $snc = $readConnection->fetchOne($srg);

          $product_id_srg = "select product_id from sales_flat_order_item where quote_item_id = ".$quote_item_id;
          $product_id = $readConnection->fetchOne($product_id_srg);

          //echo $snc;

          $serialized_arr = unserialize($snc);
          //var_dump($serialized_arr);

          //var_dump($serialized_arr["options"]);

          $yeni_options = [];
          $eski_options = $serialized_arr["options"];



          $forbidden_title_srg = "select atr from forbidden_title";
          $forbidden_title = $readConnection->fetchCol($forbidden_title_srg);
    
    
    
              $opt = option_varmi($serialized_arr["options"]);
   
              if ($opt == 0){
                  foreach ($eski_options as $eski_opt){
                      $label          = $eski_opt["label"];
                      $value          = $eski_opt["value"];
                      $print_value    = $eski_opt["print_value"];
                      $option_id      = $eski_opt["option_id"];
                      $option_type    = $eski_opt["option_type"];
                      $option_value   = $eski_opt["option_value"];
                      $custom_view    = $eski_opt["custom_view"];
                      if (!in_array($label,$forbidden_title) &&  ($value !== "0")){
                          $arr = [];
                          $arr["label"]           = $eski_opt["label"];
                          $arr["value"]           = $eski_opt["value"];
                          $arr["print_value"]     = $eski_opt["print_value"];
                          $arr["option_id"]       = $eski_opt["option_id"];
                          $arr["option_type"]     = $eski_opt["option_type"];
                          $arr["option_value"]    = $eski_opt["option_value"];
                          $arr["custom_view"]     =  $eski_opt["custom_view"];
                          $yeni_options[] = $arr;
                      }
                  }
              }
    
                  if ($opt == 1){
                  $dizi = [];
                  for ($i = 1000; $i < 1090;$i++)
                  {
                      $dizi[] = $i;
                  }
                  $dizi_ar = implode(",", $dizi);
                  $forbidden_title_arr = implode("','",$forbidden_title);

                  $srg = "select t1.title from catalog_product_option_title as t1 left join catalog_product_option as t2 on t1.option_id = t2.option_id where t2.sort_order not in (".$dizi_ar.") and  t1.store_id = 0 and t2.product_id = ".$product_id." and t1.title not in ('".$forbidden_title_arr."') order by t2.sort_order";


                  $izinli_title = $readConnection->fetchCol($srg);






                  foreach ($eski_options as $eski_opt){
                      $label          = $eski_opt["label"];
                      $value          = $eski_opt["value"];
                      $print_value    = $eski_opt["print_value"];
                      $option_id      = $eski_opt["option_id"];
                      $option_type    = $eski_opt["option_type"];
                      $option_value   = $eski_opt["option_value"];
                      $custom_view    = $eski_opt["custom_view"];
                      if (in_array($label,$izinli_title) || in_array($option_id,option_value($serialized_arr["options"]))){
                          $arr = [];
                          $arr["label"]           = $eski_opt["label"];
                          $arr["value"]           = $eski_opt["value"];
                          $arr["print_value"]     = $eski_opt["print_value"];
                          $arr["option_id"]       = $eski_opt["option_id"];
                          $arr["option_type"]     = $eski_opt["option_type"];
                          $arr["option_value"]    = $eski_opt["option_value"];
                          $arr["custom_view"]     =  $eski_opt["custom_view"];
                          $yeni_options[] = $arr;
                      }
                  }

              }
    
    
                $serialized_arr["options"] = $yeni_options;
                $last_serialized =  serialize($serialized_arr);

                $last_serialized = str_replace("'","''",$last_serialized);


           // echo $last_serialized;
                $update_srg = "update sales_flat_order_item set product_options2 = '".$last_serialized."' where quote_item_id = ".$quote_item_id;



                $writeConnection->query($update_srg);
    
    // bas 2
    
    
    
    
  }


    function option_varmi($arr){
        $snc = 0;
        foreach ($arr as $ar){
            $label = $ar["label"];
            $value = $ar["value"];
            $option_id = $ar["option_id"];
            
            if ($label == 'Options'){
                $snc = 1;
            }
            
        }
        return $snc;
    }
    
     function option_value($arr){
        
        $val = "";
        foreach ($arr as $ar){
            $label = $ar["label"];
            $value = $ar["value"];
            $option_id = $ar["option_id"];
            
            if ($label == 'Options'){
                $val = $value;
            }
            
        }
        
        return explode(",",$val);
        
    }



?>