<?php

    $dizi = [];
        $dizi["days"] = $days;
        $dizi["days2"] = $days2;
        $dizi["prices"] = $prices;
        $dizi["day_definition"] = $day_definition2;

        $json = json_encode($dizi);
echo $json;
Mage::log($json,null,"cikti1.txt");



?>