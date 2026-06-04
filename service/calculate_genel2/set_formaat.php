<?php
  $result = $readConnection->fetchCol("select value_str from ttrepro_calculate2 where active = 1 and code_str in  ('Formaat','Formaat van spandoek') and item_id = ".$num);
 
  if (count($result) > 0)
  {
      $form_str = trim($result[0]);
      $form_str = str_replace(" ","",$form_str);
    $update_srg = "update ttrepro_pricecalculation set formaat = '".$form_str."' where active = 1 and item_id = ".$num;
    $writeConnection->query($update_srg);  
  }
?>