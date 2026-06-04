<?php
    $fields = "'uit standaard formaten of voer zelf je formaat in (B x H cm)','go on','Calculate'";
  
    $delete_srg = "delete from ttrepro_calculate2 where item_id = ".$num." and code_str in (".$fields.")";



    $writeConnection->query($delete_srg);


?>