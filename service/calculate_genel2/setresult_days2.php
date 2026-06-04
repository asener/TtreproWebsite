<?php
  $days2_srg = "SELECT DISTINCT(dayy) FROM ttrepro_pricecalculation WHERE active = 1 and item_id = ".$num." ORDER BY dayy";
  Mage::log("SELECT DISTINCT(dayy) FROM ttrepro_pricecalculation WHERE active = 1 and item_id = ".$num." ORDER BY dayy",null,"x1.txt");

  $days2 = $readConnection->fetchCol($days2_srg);


  $days2 = implode(",",$days2);




?>