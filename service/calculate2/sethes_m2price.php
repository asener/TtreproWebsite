<?php

$update_srg = "update ttrepro_calcart set day = 0 where day is NULL and cart_id = ".$cart_id;
$writeConnection->query($update_srg);


$result = $readConnection->fetchAll("select * from ttrepro_calcart where cart_id = ".$cart_id);



foreach ($result as $res)
{
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
  
    $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
    $calculation_arr = json_decode($calculation_json,true);

  
    $required = false;
    $framed = false;
    
    foreach ($calculation_arr as $calc)
    {
        $calc_type = $calc["calc_type"];
 
        if ($calc_type == 'frame')
        {
          $framed = true;
        }
        
      
        if ($calc_type == 'metrekare')
        {
          $required = true;
        }
        if ($calc_type == 'metrekare2')
        {
          $required = true;
        }
         if ($calc_type == 'metrekare_nomat')
        {
          $required = true;
        }
        if ($calc_type == 'metrekare2_nomat')
        {
          $required = true;
        }
    }

  
    
    if ($required == true || $framed == true){
       $qty         = $res["qty"];
       $day         = $res["day"];
       $width       = $res["width"];
       $length      = $res["length"];
       $formaat     = $res["formaat"];
       $group_name  = $res["group_name"];
       
       $_width = 0;
       $_length = 0;
       if ($formaat == "0")
       {
         $_width = $width;
         $_length = $length;
       } 
       else
       {
         $_width = (int)explode("x",$formaat)[0];
         $_length = (int)explode("x",$formaat)[1];
         
       }
      
        $product = Mage::getModel('catalog/product')->load($product_id); 
        $product_type = $product->getAttributeText('product_type');
        
  
      
      
      
      if ($product_type == 'spandoekframe'){
        $_width = $_width - 14 ;
        $_length = $_length - 14;
      }
      
        
        $material_name = $res["material_name"];
      
        $qty2 = ceil($_width * $_length * $qty / 10000);
        
   
        $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped WHERE material_name = '".$material_name."'");
        Mage::log("1---".$var_mi,null,"v_1.txt");
      if ($site == 'ttrepro.nl' || $site == 'snelvlag.nextmp.net')
      {
        if ($var_mi > 0){
         
          
           $material_count = (int)$readConnection->fetchOne("SELECT COUNT(material_name) FROM ttrepro_calcart 
                                                        WHERE cart_id = ".$cart_id." AND material_name = '".$material_name."' 
                                                        AND ifgroupped = 1 and item_id not in (".$item_id.")");

          
           if ($material_count > 0){
           
             
             $top = (float)$readConnection->fetchOne("SELECT ifnull(sum(width * LENGTH * qty / 10000),0)  FROM ttrepro_calcart 
                                                WHERE cart_id = ".$cart_id." AND material_name = '".$material_name."' 
                                                AND ifgroupped = 1 AND item_id NOT IN (".$item_id.")");
             
             
             
             $qty2 = $qty2 + $top;
             
             
             
           } 
          
          
        }  
    }
      
        if ($framed == false)
        {
            $m2price_srg = "SELECT ".$qty." * CONVERT((price * ".$_width." * ".$_length." / 10000),decimal(10,2)) FROM material_product_price2 
                        WHERE atr_2 = '".$material_name."' AND customer_group = '".$group_name."' 
                        AND day = ".$day." AND atr_1 = ".ceil($qty2)." AND TYPE = 'pp'";
      
     
            $m2price = $readConnection->fetchOne($m2price_srg);
            if (strlen($m2price) == 0)
            {
                  $m2price_srg = "SELECT ".$qty." * CONVERT((price * ".$_width." * ".$_length." / 10000),decimal(10,2)) FROM material_product_price2 
                        WHERE atr_2 = '".$material_name."' AND customer_group = '".$group_name."' 
                        AND day = ".$day." AND atr_1 <  ".ceil($qty2)." AND TYPE = 'pp' order by atr_1 desc limit 1";
      
     
                  $m2price = $readConnection->fetchOne($m2price_srg);
            }
          
          
        }
        if ($framed == true)
        {
             $mat_names = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', Mage::app()->getStore());
             $mat_names = "'".str_replace(",","','",$mat_names)."'";
        
             $mat_name_srg = "SELECT value_str FROM ttrepro_calculate1 WHERE active = 1 AND item_id = ".$item_id." 
                                    AND code_str in (".$mat_names.") 
                                    AND value_str NOT IN ('".$material_name."')";
            Mage::log($mat_name_srg,null,"v100.txt");
             $mat_name = $readConnection->fetchOne($mat_name_srg);
          
             if (strlen($mat_name) == 0)
             {
                  
               //hata oluştu
                exit;
             } 
          
          
          
             $m2price_srg = "SELECT ".$qty." * CONVERT((price * ".$_width." * ".$_length." / 10000),decimal(10,2)) FROM material_product_price2 
                        WHERE atr_2 = '".$mat_name."' AND customer_group = '".$group_name."' 
                        AND day = ".$day." AND atr_1 = ".ceil($qty2)." AND TYPE = 'pp'";
          
           Mage::log($m2price_srg,null,"v1001.txt");
          
              $m2price = $readConnection->fetchOne($m2price_srg);
          
              if (strlen($m2price) == 0)
              {
                    $m2price_srg = "SELECT ".$qty." * CONVERT((price * ".$_width." * ".$_length." / 10000),decimal(10,2)) FROM material_product_price2 
                        WHERE atr_2 = '".$mat_name."' AND customer_group = '".$group_name."' 
                        AND day = ".$day."  AND TYPE = 'pp' AND atr_1 < ".ceil($qty2)." order by atr_1 desc limit 1";
                
                Mage::log($m2price_srg,null,"v1002.txt");
          
                    $m2price = $readConnection->fetchOne($m2price_srg);
              } 
          
            
        }
      
        $update_srg = "update ttrepro_calcart set m2price = '".$m2price."' where item_id = ".$item_id;
        $queries_array[] = $update_srg;
   
    
    
    }
  
}








?>