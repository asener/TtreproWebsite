<?php
  $systems = "'Cassette'";

  $system_txt = $readConnection->fetchOne("select value from ttrepro_calculate2 where code_str in (".$systems.") and active = 1 and item_id = ".$num);
  if (strlen($system_txt) > 0){
    $update_srg = "update ttrepro_pricecalculation set system = '".$system_txt."' where active = 1 and item_id = ".$num;
    
    $writeConnection->query($update_srg);
  }




?>