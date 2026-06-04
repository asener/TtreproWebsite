<?php
include("../productionprocess/connection.php");
include("../productionprocess/fetch.php");

$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");

$srg = "select *,(select customer_email from sales_flat_order where increment_id = t2.order_increment_id) as customer_email from (select entity_id,
                base_grand_total,
                tax_amount,
                base_tax_amount,grand_total,subtotal_incl_tax,base_subtotal_incl_tax,subtotal,base_subtotal,discount_amount,
                base_discount_amount,increment_id,
                (select order_increment_id from sales_flat_invoice_grid where entity_id = t1.entity_id) as order_increment_id,
                (select billing_name from sales_flat_invoice_grid where entity_id = t1.entity_id) as billing_name
                
                from sales_flat_invoice as t1) as t2;";
$result = fetchAll($sn_mysqli,$srg);
foreach ($result as $res)
{
    $customer_email         = $res["customer_email"];
    $billing_name           = $res["billing_name"];
    $entity_id              = $res["entity_id"];
    $base_grand_total       = $res["base_grand_total"];
    $tax_amount             = $res["tax_amount"];
    $base_tax_amount        = $res["base_tax_amount"];
    $grand_total            = $res["grand_total"];
    $subtotal_incl_tax      = $res["subtotal_incl_tax"];
    $base_subtotal_incl_tax = $res["base_subtotal_incl_tax"];
    $subtotal               = $res["subtotal"];
    $base_subtotal          = $res["base_subtotal"];
    $discount_amount        = $res["discount_amount"];
    $base_discount_amount   = $res["base_discount_amount"];
    $increment_id           = $res["increment_id"];
    $order_increment_id     = $res["order_increment_id"];
    
    $invoice_id_srg = "select entity_id from sales_invoice_grid where order_increment_id = '".$order_increment_id."'";
    $invoice_id = fetchOne($mysqli,$invoice_id_srg);
    
    echo $order_increment_id."----".$invoice_id;
    
    
    $update_srg = "update sales_invoice set base_grand_total = '".$base_grand_total."',
                                            tax_amount = '".$tax_amount."',
                                            base_tax_amount = '".$base_tax_amount."',
                                            grand_total = '".$grand_total."',
                                            subtotal_incl_tax = '".$subtotal_incl_tax."',
                                            base_subtotal_incl_tax = '".$base_subtotal_incl_tax."',
                                            subtotal = '".$subtotal."',
                                            base_subtotal = '".$base_subtotal."',
                                            discount_amount = '".$discount_amount."',
                                            base_discount_amount = '".$base_discount_amount."'
                                            
                            where entity_id = ".$invoice_id;
    
    $mysqli->query($update_srg);
    echo $update_srg;
    
    
    $update_srg = "update sales_invoice_grid set customer_name = '".$billing_name."',customer_email = '".$customer_email."' where entity_id = ".$invoice_id;
      $mysqli->query($update_srg);
    echo $update_srg;
    
    sleep(1);
    
   // exit;
    
    
    
    
}


?>