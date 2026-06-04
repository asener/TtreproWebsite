<?php
  $days = $readConnection->fetchOne("select product_template from matrix_product_template where entity_id = ".$entity_id);
  $days = json_decode($days,true);

  $days = $days[0]["productiagen"];


  



?>