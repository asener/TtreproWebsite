<?php


    $update_srg = "update ttrepro_calculate2 set active = 0 where customer_id = '".$customer_id."'";
    $writeConnection->query($update_srg);



?>