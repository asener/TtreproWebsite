<?php
    
    include("connection.php");
    include("fetch.php");
   
    $mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

    $srg = "select increment_id,childstore_order_id from sales_flat_order_grid where childstore_order_id is not NULL order by increment_id desc";
    $result = fetchAll($mysqlitt,$srg);
    
    foreach ($result as $res)
    {
        $increment_id           = $res["increment_id"];
        $childstore_order_id    = $res["childstore_order_id"];
        
        $update_srg = "update sales_order_grid set child_store_id = '".$childstore_order_id."' where increment_id = '".$increment_id."'";
        echo $update_srg.PHP_EOL;
        $mysqli->query($update_srg);
        
    }
    

?>