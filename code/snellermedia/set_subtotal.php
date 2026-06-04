<?php

include("../productionprocess/connection.php");
include("../productionprocess/fetch.php");
$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");


$srg = "select increment_id,subtotal,tax_amount,subtotal_incl_tax,created_at,updated_at from sales_flat_order 
where increment_id in (100004922,100004924,100004925,100004926,100004927,100004928,100004929,100004930)";
$result = fetchAll($sn_mysqli,$srg);


foreach ($result as $res)
{
  $increment_id       = $res["increment_id"];
  $subtotal           = $res["subtotal"];
  $tax_amount         = $res["tax_amount"];
  $subtotal_incl_tax  = $res["subtotal_incl_tax"];
  $created_at         = $res["created_at"];
  $updated_at         = $res["updated_at"];
  
  
  $update_srg = "update sales_order 
                                set subtotal = '".$subtotal."',
                                base_subtotal = '".$subtotal."',
                                tax_amount    = '".$tax_amount."',
                                base_tax_amount = '".$tax_amount."',
                                subtotal_incl_tax = '".$subtotal_incl_tax."',
                                base_subtotal_incl_tax = '".$subtotal_incl_tax."',
                                created_at = '".$created_at."',
                                updated_at = '".$updated_at."'
                                
                                
                                
                                
                                where increment_id =  '".$increment_id."'";
  
  
  echo $update_srg.PHP_EOL;
  
  $mysqli->query($update_srg);
  
  $update_srg2 = "update sales_order_grid set 
                       
                                created_at = '".$created_at."',
                                updated_at = '".$updated_at."'
                                
                                
                                
                                
                                where increment_id =  '".$increment_id."'";
  
  
    $mysqli->query($update_srg2);
      echo $update_srg2.PHP_EOL;
   
  
}






?>