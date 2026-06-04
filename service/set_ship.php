<?php

    $dbhost = 'localhost';
    $dbuser = 'ttrepron_ttrepro';
    $dbpass = 'SlylyDronesPagedShock38';
    $conn = mysql_connect($dbhost, $dbuser, $dbpass);
    
    if(! $conn ) {
        die('Could not connect: ' . mysql_error());
    }
    else{
        echo "connected";
    }

    
    mysql_select_db('ttrepron_ttrepro');
    
    $order_id = 425;
    
    
    $yeni_state = 'processing_deliveredtologist';
    
    $sql =  "update sales_flat_order set status = '".$yeni_state."' where entity_id = ".$order_id." and status <> '".$yeni_state."';";
    $update_srg2 = "update sales_flat_order_grid set status = '".$yeni_state."'  where entity_id = ".$order_id." and status <> '".$yeni_state."'";";
    
    
    $retval = mysql_query( $sql, $conn );
    var_dump($retval);
    
    
    
    
    if(! $retval ) {
        die('Could not update data: ' . mysql_error());
    }
    echo "Updated data successfully\n";
    mysql_close($conn);
    
    exit;
?>
