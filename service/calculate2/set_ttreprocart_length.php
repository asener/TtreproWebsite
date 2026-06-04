<?php
  $srg = "select item_id from ttrepro_calcart where length = 0 and cart_id = ".$cart_id;
  $result = $readConnection->fetchCol($srg);

  foreach ($result as $res){
    $width_srg = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate1 WHERE active = 1 and (code_str = 'Hoogte' OR code_str = 'Formaat') AND item_id = ".$res);
    $width_srg = trim($width_srg);
    
    if (strlen($width_srg) > 0)
    {
        $bol = explode("x",$width_srg);
      
        if (count($bol) == 1 || count($bol) == 2){
           $width = "";
           if (count($bol) == 1){
             $width = trim($bol[0]);
           }
           if (count($bol) == 2){
             $width = trim($bol[1]);
           }
          
           
           $width = str_replace("cm","",$width);
          
           $update_srg = "update ttrepro_calcart set length = '".$width."' where item_id = ". $res;
        
          
           $writeConnection->query($update_srg); 
            
        }
        
    }
    
  }



?>