<?php
  $days2_srg = "SELECT DISTINCT(dayy) FROM ttrepro_pricecalculation WHERE active = 1 and item_id = ".$num." ORDER BY dayy";
Mage::log($days2_srg,null,"d200.txt");

  $days2 = $readConnection->fetchCol($days2_srg);
Mage::log($days2,null,"d20.txt");

  $days2 = implode(",",$days2);
Mage::log($days2,null,"d21.txt");



?>