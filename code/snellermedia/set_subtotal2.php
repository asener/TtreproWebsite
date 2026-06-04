<?php
include("../productionprocess/connection.php");
include("../productionprocess/fetch.php");

$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");


$srg = "select increment_id,total_paid,grand_total from sales_order where total_paid <> grand_total";
$result = fetchAll($mysqli,$srg);

foreach ($result as $res)
{
  $snell_increment_id = $res["increment_id"];
  $srg1 = "select base_discount_amount,
                  base_discount_invoiced,
                  base_grand_total,
                  base_subtotal,
                  base_subtotal_invoiced,
                  base_total_invoiced,
                  base_total_paid,
                  discount_amount,
                  discount_invoiced,
                  subtotal_invoiced,
                  total_invoiced,
                  total_paid,
                  base_subtotal_incl_tax,
                  subtotal_incl_tax from sales_flat_order 
  where increment_id = '".$snell_increment_id."'";
  
  $result1 = fetchAll($sn_mysqli,$srg1);
  
  $result1 = $result1[0];
  
  $base_discount_amount   = $result1["base_discount_amount"];
  $base_discount_invoiced = $result1["base_discount_invoiced"];
  $base_grand_total       = $result1["base_grand_total"];
  $base_subtotal          = $result1["base_subtotal"];
  $base_subtotal_invoiced = $result1["base_subtotal_invoiced"];
  $base_total_invoiced    = $result1["base_total_invoiced"];
  $base_total_paid        = $result1["base_total_paid"];
  $discount_amount        = $result1["discount_amount"];
  $discount_invoiced      = $result1["discount_invoiced"];
  $subtotal_invoiced      = $result1["subtotal_invoiced"];
  $total_invoiced         = $result1["total_invoiced"];
  $total_paid             = $result1["total_paid"];
  $base_subtotal_incl_tax = $result1["base_subtotal_incl_tax"];
  $subtotal_incl_tax      = $result1["subtotal_incl_tax"];
  
  $update_srg = "update sales_order 
                        set base_discount_amount = '".$base_discount_amount."',
                            base_discount_invoiced = '".$base_discount_invoiced."',
                            base_grand_total = '".$base_grand_total."',
                            base_subtotal = '".$base_subtotal."',
                            base_subtotal_invoiced = '".$base_subtotal_invoiced."',
                            base_total_invoiced = '".$base_total_invoiced."',
                            base_total_paid = '".$base_total_paid."',
                            discount_amount = '".$discount_amount."',
                            discount_invoiced = '".$discount_invoiced."',
                            subtotal_invoiced = '".$subtotal_invoiced."',
                            total_invoiced = '".$total_invoiced."',
                            total_paid = '".$total_paid."',
                            base_subtotal_incl_tax = '".$base_subtotal_incl_tax."',
                            subtotal_incl_tax = '".$subtotal_incl_tax."'
                            
                  where increment_id = '".$snell_increment_id."'";
                  
  echo  $update_srg;               
  $mysqli->query($update_srg);
  
  exit;
  
}






?>