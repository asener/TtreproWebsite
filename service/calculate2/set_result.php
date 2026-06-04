<?php

Mage::log($queries_array,null,"result2.txt");

if (count($queries_array) > 0)
{
    foreach ($queries_array as $queries_arr)
    {
        $writeConnection->query($queries_arr);
    }
}


$total = $readConnection->fetchOne("SELECT SUM(m2price + mtulprice + acsprice + systemprice + qtyprice + frameprice) as total FROM ttrepro_calcart WHERE cart_id = ".$cart_id);
echo "<h1>Total ".$total." euro</h1>";



?>