<?php
  $width_srg = "select value_str from ttrepro_calculate2 where active = 1 and  code_str in ('Breedte','Formaat','Formaat van spandoek') and item_id = ".$num;
  $width_srg = $readConnection->fetchOne($width_srg);

  $width_srg = trim($width_srg);

  if (strlen($width_srg) > 0)
    {
        $bol = explode("x",$width_srg);
      
        if (count($bol) == 1 || count($bol) == 2){
           $width = trim($bol[0]);
           $width = str_replace("cm","",$width);
          
           $update_srg = "update ttrepro_pricecalculation set width = '".$width."' where active = 1 and  item_id = ". $num;
  
          
           $writeConnection->query($update_srg); 
            
        }
        
    }
?>