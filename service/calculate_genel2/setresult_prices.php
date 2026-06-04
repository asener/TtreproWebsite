<?php

$prices = [];
    
$days2_arr = explode(",",$days2);

if (count($queries_array) > 0)
{
    foreach ($queries_array as $queries_arr)
    {
        $writeConnection->query($queries_arr);
    }
}


$srg_a = "SELECT atr_1 AS adet,CONCAT('price_' , dayy) AS day,(convert(m2price,decimal(18,2)) + convert(mtulprice,decimal(18,2)) + convert(systemprice,decimal(18,2)) + convert(acsprice,decimal(18,2)) + convert(qtyprice,decimal(18,2)) + convert(holeprice,decimal(18,2)) + convert(frameprice,decimal(18,2))) AS price FROM ttrepro_pricecalculation WHERE item_id = ".$num." 
            AND customer_id = '".$customer_id."' AND active = 1
            ORDER BY atr_1 ASC,day asc";

$resulta = $readConnection->fetchAll($srg_a);

$atrs = $readConnection->fetchCol("SELECT DISTINCT(atr_1) FROM ttrepro_pricecalculation WHERE item_id =  ".$num." ORDER BY atr_1");


foreach ($atrs as $atr)
{
    $arr = [];
    $arr["adet"] = $atr;
    
    $table = get_prices($resulta,$atr);
    foreach ($table as $key => $value)
    {
        $arr[$key]  =  $value;
    }
    
        
    $prices[] = $arr;
}



function get_prices($table,$adet)
{
    $snc = [];
    foreach ($table as $tab)
    {
      $ad = $tab["adet"];
      $dayy = $tab["day"];
      $price = $tab["price"];
      if ($ad == $adet)
      {
        $snc[$dayy] = $price;
      }
    
    
    }
 return $snc;   
    
}   





?>