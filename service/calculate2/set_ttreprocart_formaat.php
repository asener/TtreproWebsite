<?php
  $srg = "select item_id from ttrepro_calcart where formaat = 0 and cart_id = ".$cart_id;
  $result = $readConnection->fetchCol($srg);

  foreach ($result as $res){
    $width_srg = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate1 WHERE active = 1 and code_str in ('Formaat','Formaat van spandoek') AND item_id = ".$res);
    $width_srg = trim($width_srg);
    $width_srg = str_replace(" ","",$width_srg);
    $width_srg = str_replace("cm","",$width_srg);
    
    if (strlen($width_srg) > 0)
    {
           $update_srg = "update ttrepro_calcart set formaat = '".$width_srg."' where item_id = ". $res;
           $writeConnection->query($update_srg); 
            
        }
        
    }

?>