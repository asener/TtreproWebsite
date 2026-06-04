<?php
include("connection.php");
include("fetch.php");


$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$increment_ids_srg = "select increment_id,state,status,shipping_description,base_grand_total,base_shipping_amount,base_shipping_canceled,base_shipping_invoiced,base_shipping_refunded,base_shipping_tax_amount,base_shipping_tax_refunded,base_subtotal,base_subtotal_canceled,base_subtotal_invoiced,base_subtotal_refunded,base_tax_amount,base_tax_canceled,base_tax_invoiced,base_tax_refunded,base_total_canceled,base_total_invoiced,base_total_paid,grand_total,shipping_amount,shipping_canceled,shipping_refunded,shipping_tax_amount,shipping_tax_refunded,subtotal,subtotal_canceled,subtotal_invoiced,subtotal_refunded,tax_amount,tax_canceled,tax_invoiced,tax_refunded,total_canceled,total_invoiced,total_paid,shipping_method from sales_flat_order ";
$result = fetchAll($mysqlitt,$increment_ids_srg);


foreach ($result as $res)
{
    $increment_id               = $res["increment_id"];
    $childstore_order_id_srg = "select childstore_order_id from sales_flat_order_grid where increment_id = '".$increment_id."'";
    $childstore_order_id = fetchOne($mysqlitt,$childstore_order_id_srg,"childstore_order_id");
    $update_srg = "update sales_order_grid set child_store_id = '".$childstore_order_id."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $refno_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
    $refno = fetchOne($mysqlitt,$refno_srg,"ref_no");
    $refno = str_replace("'","''",$refno);
    $update_srg = "update sales_order_grid set ref_no = '".$refno."',um_order_reference= '".$refno."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    //ref_no
    //um_order_reference
    
    
    $status_srg = "select status from sales_flat_order_grid where increment_id = '".$increment_id."'";
    $status = fetchOne($mysqlitt,$status_srg,"status");
    
    $status = replace_status($status);
    $update_srg = "update sales_order_grid set status = '".$status."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    
    $state                      = $res["state"];
    $update_srg = "update sales_order set state = '".$state."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $status                     = $res["status"];
    $update_srg = "update sales_order set status = '".$status."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $shipping_description       = $res["shipping_description"];
    $update_srg = "update sales_order set shipping_description = '".$shipping_description."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $base_grand_total           = $res["base_grand_total"];
    $update_srg = "update sales_order set base_grand_total = '".$base_grand_total."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $base_shipping_amount       = $res["base_shipping_amount"];
    $update_srg = "update sales_order set base_shipping_amount = '".$base_shipping_amount."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $base_shipping_canceled     = $res["base_shipping_canceled"];
    $update_srg = "update sales_order set base_shipping_canceled = '".$base_shipping_canceled."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_shipping_invoiced     = $res["base_shipping_invoiced"];
    $update_srg = "update sales_order set base_shipping_invoiced = '".$base_shipping_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_shipping_refunded     = $res["base_shipping_refunded"];
    $update_srg = "update sales_order set base_shipping_refunded = '".$base_shipping_refunded."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_shipping_tax_amount   = $res["base_shipping_tax_amount"];
    $update_srg = "update sales_order set base_shipping_tax_amount = '".$base_shipping_tax_amount."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $base_shipping_tax_refunded = $res["base_shipping_tax_refunded"];
    $update_srg = "update sales_order set base_shipping_tax_refunded = '".$base_shipping_tax_refunded."' where increment_id = '".$increment_id."'";
   // $mysqli->query($update_srg);
    
    $base_subtotal              = $res["base_subtotal"];
    $update_srg = "update sales_order set base_subtotal = '".$base_subtotal."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $base_subtotal_canceled     = $res["base_subtotal_canceled"];
    $update_srg = "update sales_order set base_subtotal_canceled = '".$base_subtotal_canceled."' where increment_id = '".$increment_id."'";
   // $mysqli->query($update_srg);
    
    $base_subtotal_invoiced     = $res["base_subtotal_invoiced"];
    $update_srg = "update sales_order set base_subtotal_invoiced = '".$base_subtotal_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_subtotal_refunded     = $res["base_subtotal_refunded"];
    $update_srg = "update sales_order set base_subtotal_refunded = '".$base_subtotal_refunded."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_tax_amount            = $res["base_tax_amount"];
    $update_srg = "update sales_order set base_tax_amount = '".$base_tax_amount."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $base_tax_canceled          = $res["base_tax_canceled"];
    $update_srg = "update sales_order set base_tax_canceled = '".$base_tax_canceled."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_tax_invoiced          = $res["base_tax_invoiced"];
    $update_srg = "update sales_order set base_tax_invoiced = '".$base_tax_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_tax_refunded          = $res["base_tax_refunded"];
    $update_srg = "update sales_order set base_tax_refunded = '".$base_tax_refunded."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_total_canceled        = $res["base_total_canceled"];
    $update_srg = "update sales_order set base_total_canceled = '".$base_total_canceled."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_total_invoiced        = $res["base_total_invoiced"];
    $update_srg = "update sales_order set base_total_invoiced = '".$base_total_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $base_total_paid            = $res["base_total_paid"];
    $update_srg = "update sales_order set base_total_paid = '".$base_total_paid."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $grand_total                = $res["grand_total"];
    $update_srg = "update sales_order set grand_total = '".$grand_total."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $shipping_amount            = $res["shipping_amount"];
    $update_srg = "update sales_order set shipping_amount = '".$shipping_amount."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
   // $shipping_canceled          = $res["shipping_canceled"];
//    $update_srg = "update sales_order set shipping_canceled = '".$shipping_canceled."' where increment_id = '".$increment_id."'";
 //   $mysqli->query($update_srg);
    
    $shipping_refunded          = $res["shipping_refunded"];
    $update_srg = "update sales_order set shipping_refunded = '".$shipping_refunded."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $shipping_tax_amount        = $res["shipping_tax_amount"];
    $update_srg = "update sales_order set shipping_tax_amount = '".$shipping_tax_amount."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $shipping_tax_refunded      = $res["shipping_tax_refunded"];
    $update_srg = "update sales_order set shipping_tax_refunded = '".$shipping_tax_refunded."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $subtotal                   = $res["subtotal"];
    $update_srg = "update sales_order set subtotal = '".$subtotal."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    $subtotal_canceled          = $res["subtotal_canceled"];
    $update_srg = "update sales_order set subtotal_canceled = '".$subtotal_canceled."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $subtotal_invoiced          = $res["subtotal_invoiced"];
    $update_srg = "update sales_order set subtotal_invoiced = '".$subtotal_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $subtotal_refunded          = $res["subtotal_refunded"];
    $update_srg = "update sales_order set subtotal_refunded = '".$subtotal_refunded."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $tax_amount                 = $res["tax_amount"];
    $update_srg = "update sales_order set tax_amount = '".$tax_amount."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    //$tax_canceled               = $res["tax_canceled"];
    //$update_srg = "update sales_order set tax_canceled = '".$tax_canceled."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $tax_invoiced               = $res["tax_invoiced"];
    $update_srg = "update sales_order set tax_invoiced = '".$tax_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $tax_refunded               = $res["tax_refunded"];
    $update_srg = "update sales_order set tax_refunded = '".$tax_refunded."' where increment_id = '".$increment_id."'";
   // $mysqli->query($update_srg);
    
    $total_canceled             = $res["total_canceled"];
    $update_srg = "update sales_order set total_canceled = '".$total_canceled."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $total_invoiced             = $res["total_invoiced"];
    $update_srg = "update sales_order set total_invoiced = '".$total_invoiced."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $total_paid                 = $res["total_paid"];
    $update_srg = "update sales_order set total_paid = '".$total_paid."' where increment_id = '".$increment_id."'";
    //$mysqli->query($update_srg);
    
    $shipping_method            = $res["shipping_method"];
    $update_srg = "update sales_order set shipping_method = '".$shipping_method."' where increment_id = '".$increment_id."'";
    $mysqli->query($update_srg);
    
    echo $increment_id.PHP_EOL;
    usleep(10);
}

function replace_status($status)
{
    $new_status = "";
    if (strpos($status,"cancel"))
    {
        $new_status = "canceled";
    }
    if ($status == "new_waitingforfile")
    {
        $new_status = "processing_waitingforfile";
    }
    if ($status == "new_checkforfile")
    {
        $new_status = "processing_checkforfile";
    }
    if ($status == "new_packaging")
    {
        $new_status = "processing_packaging";
    }
    if ($status == "new_fileprinted")
    {
        $new_status = "processing_printed";
    }
    if ($status == "new_delivery")
    {
        $new_status = "processing_delivery";
    }
    if ($status == "new_confection")
    {
        $new_status = "processing_confection";
    }
    if (strpos($status,"complete"))
    {
        $new_status = "complete";
    }
    if ($status == "processing_deliveredtologist")
    {
        $new_status = "processing_deliveredtologistic";
    }
    return $new_status;
}


?>