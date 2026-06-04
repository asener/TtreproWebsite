<?php
include ("code/productionprocess/connection.php");
include ("code/productionprocess/fetch.php");

$srg = "select entity_id from quote where customer_id is NULL;";
$result = fetchAll($mysqli,$srg);

if (count($result) > 0)
{
    foreach ($result as $res)
    {
        $entity_id = $res["entity_id"];
        $komut = "php delete_quote.php ".$entity_id;
        echo $komut.PHP_EOL;
        exec($komut);
        sleep(2);
        
    }
}






?>