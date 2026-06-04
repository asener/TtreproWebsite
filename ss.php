<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");


$srg = "select visitor_id,session_id from customer_visitor where customer_id is NULL order by visitor_id desc";
$result = fetchAll($mysqli,$srg);


foreach ($result as $res)
{
    $visitor_id = $res["visitor_id"];  
    $session_id = $res["session_id"];
    
    echo $session_id.PHP_EOL;
    $fname = "var/session/sess_".$session_id;
    if (file_exists($fname))
    {
        echo "var".PHP_EOL;
        
        unlink($fname);
        $delete_srg = "delete from customer_visitor where visitor_id = ".$visitor_id;
        $mysqli->query($delete_srg);
    }
    else 
    {
         echo "yok".PHP_EOL;
         $delete_srg = "delete from customer_visitor where visitor_id = ".$visitor_id;
        $mysqli->query($delete_srg);
    }
    //sleep(1);
}



?>