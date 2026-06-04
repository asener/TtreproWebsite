<?php

require_once '../../app/Mage.php';
umask(0);
Mage::app('');


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$xml = simplexml_load_file("orderlist500.xml");

foreach ($xml->order as $row)
{

  $order_id               = $row->order_id;
  $increment_id           = $row->increment_id;
  $base_grand_total       = $row->base_grand_total;
  $base_tax_amount        = $row->base_tax_amount;
  $base_shipping_amount   = $row->base_shipping_amount;
  $shipping_description   = $row->shipping_description;
  $state                  = $row->state;
  $status                 = $row->status;
  $subtotal               = $row->subtotal;
  
  
  $up_1 =  "update sales_flat_order set state = '".$state."',status = '".$status."' where increment_id = '".$increment_id."'";
  
  $up_2 =  "update sales_flat_order set grand_total = '".$base_grand_total."',base_grand_total = '".$status."' where increment_id = '".$increment_id."'";
  
  $up_3 =  "update sales_flat_order set tax_amount = '".$base_tax_amount."',base_tax_amount = '".$base_tax_amount."' where increment_id = '".$increment_id."'";
  
  $up_4 =  "update sales_flat_order set shipping_amount = '".$base_shipping_amount."',base_shipping_amount = '".$base_shipping_amount."' where increment_id = '".$increment_id."'"; 
  
  $up_5 =  "update sales_flat_order set shipping_description = '".$shipping_description."' where increment_id = '".$increment_id."'";
  
  $up_6 = "update sales_flat_order_grid set status = '".$status."' where increment_id = '".$increment_id."'";
  
  
  $up_7 = "update sales_flat_order_grid set base_grand_total = '".$base_grand_total."',base_total_paid = '".$base_grand_total."',grand_total = '".$base_grand_total."',
  total_paid = '".$base_grand_total."' where increment_id = '".$increment_id."'";
  
  $up_70 = "update sales_flat_order set subtotal = '".$subtotal."',base_subtotal = '".$subtotal."' where increment_id = '".$increment_id."'";
  $writeConnection->query($up_70);
  
  
  echo $up_70;
  
  
  $billing_address  = $row->billing_address;

  
  $billing_address_company = (string)$billing_address->company;
  $billing_address_company = str_replace("'","''",$billing_address_company);
  
  
  
  $shipping_address  = $row->shipping_address;
  $shipping_address_company = (string)$shipping_address->company;
  $shipping_address_company = str_replace("'","''",$shipping_address_company);
  
   $up_8 = "update sales_flat_order_grid set company = '".$billing_address_company."',ship_company = '".$shipping_address_company."' where increment_id = '".$increment_id."'";
  
  echo $up_1."<br>";
  $writeConnection->query($up_1);
  
  echo $up_2."<br>";
  $writeConnection->query($up_2);
  
  echo $up_3."<br>";
  $writeConnection->query($up_3);
  
  
  echo $up_4."<br>";
  $writeConnection->query($up_4);
  
  
  
  echo $up_5."<br>";
  $writeConnection->query($up_5);
  
  
  echo $up_6."<br>";
  $writeConnection->query($up_6);
  
  
  echo $up_7."<br>";
  $writeConnection->query($up_7);
  
  
  echo $up_8."<br>";
  $writeConnection->query($up_8);
  
  
  
  

  
  
 
}  




?>