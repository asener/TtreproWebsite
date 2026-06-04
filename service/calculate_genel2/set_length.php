<?php
  $width_srg = $readConnection->fetchOne("select value_str from ttrepro_calculate2 where active = 1 and code_str in ('Hoogte','Formaat','Formaat van spandoek') and item_id = ".$num);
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
          
           $update_srg = "update ttrepro_pricecalculation set length = '".$width."' where active = 1 and item_id = ". $num;
  
          
           $writeConnection->query($update_srg); 
            
        }
        
    }
?>