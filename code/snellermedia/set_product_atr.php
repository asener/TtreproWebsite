<?php
include("../productionprocess/connection.php");
include("../productionprocess/fetch.php");

$inc = $_POST["inc"];


$base_url = $_SERVER["SERVER_NAME"];
$xml_link = "http://".$base_url."/service/order_list.php?inc=".$inc;
$xml = simplexml_load_file($xml_link);

$order_id_srg = "select entity_id from sales_order where increment_id  = ?";
$order_id = fetchOne_s($mysqli,$order_id_srg,$inc,"entity_id");
echo $order_id;


$order                = $xml->order;
$subtotal             = $order->subtotal;
$base_grand_total     = (float)$order->base_grand_total;
$shipping_description = $order->shipping_description;
$shipping_amount = (float)$order->base_shipping_amount;

$subtotal_incl_tax = $base_grand_total - ($shipping_amount * 1.21);

$update_srg1 = "update sales_order set shipping_description = '".$shipping_description."' where entity_id = ".$order_id;
$update_srg2 = "update sales_order set subtotal = '".$subtotal."', base_sub_total = '".$subtotal."' where entity_id = ".$order_id;
$update_srg3 = "update sales_order set grand_total = '".$base_grand_total."', base_grand_total = '".$base_grand_total."' where entity_id = ".$order_id;
$update_srg4 = "update sales_order set shipping_amount = '".$shipping_amount."',base_shipping_amount = '".$shipping_amount."' where entity_id = ".$order_id;
$update_srg5 = "update sales_order set softwarepms = '0',base_softwarepms = '0' where entity_id = ".$order_id;
$update_srg6 = "update sales_order set hardwarepms = '0',base_hardwarepms = '0' where entity_id = ".$order_id;
$update_srg7 = "update sales_order set subtotal_incl_tax = '".$subtotal_incl_tax."',base_subtotal_incl_tax = '".$subtotal_incl_tax."' where entity_id = ".$order_id;

$update_srg8 = "update sales_order_grid set grand_total = '".$base_grand_total."',base_grand_total = '".$base_grand_total."' where entity_id = ".$order_id;
$update_srg9 = "update sales_order_grid set subtotal = '".$subtotal."', base_sub_total = '".$subtotal."' where entity_id = ".$order_id;



$mysqli->query($update_srg1);
$mysqli->query($update_srg2);
$mysqli->query($update_srg3);
$mysqli->query($update_srg4);
$mysqli->query($update_srg5);
$mysqli->query($update_srg6);
$mysqli->query($update_srg7);
$mysqli->query($update_srg8);
$mysqli->query($update_srg9);


$products = $order->products;
$products = $products->product;

$out = "";

$a = 0;
foreach ($products as $product)
{
  $item_id = $product->item_id;
  $product_id = $product->product_id;
  $product_options = $product->product_options;
  $sku = $product->sku;
  $name = $product->name;
  $qty_ordered = $product->qty_ordered;
  $base_price = $product->base_price;
  $tax_amount = $product->tax_amount;
  $row_total = $product->row_total;
  
  $price = (float)$base_price;
  $tax = (float)$tax_amount;
  $row = (float)$row_total;
  
  $price_incl_tax = 0;
  if ($tax == 0)
  {
    $price_incl_tax = $price;
  }
  else
  {
    $price_incl_tax = $price * 1.21;
  }
  $price_incl_tax = round($price_incl_tax,2);
  
  
  $row_total_incl_tax = 0;
  if ($tax == 0)
  {
    $row_total_incl_tax = $row;
  }
  else
  {
    $row_total_incl_tax = $row * 1.21;
  }
  $row_total_incl_tax = round($row_total_incl_tax,2);
  
  $__item_id_srg = "select item_id from sales_order_item where order_id = ".$order_id." limit ".$a.",1";
  $__item_id = fetchOne($mysqli,$__item_id_srg);
  
  if (strlen($product_options) > 0)
  {
    $option_serial = unserialize($product_options);
    if (array_key_exists("options", $option_serial))
    {
      $option_array = $option_serial["options"];
      
      
      
      $out_array = [];
      $out_array["q_id"] = $__item_id;
      $out_array["processed"] = "processed2";
      $out_array["customer"] = "";
      
      $options = [];
      
      foreach ($option_array as $option_arr)
      {
        $label = $option_arr["label"];
        $value = $option_arr["value"];
        
        $atr = "";
        if ($label == "Oplage")
        {
          $atr = "qty";
        }
        if ($label == "Productiedagen")
        {
          $atr = "day";
        }
        
        $new_arr = [];
        $new_arr["atr"] = $atr;
        $new_arr["atr_def"] = $label;
        $new_arr["atr_val"] = $value;
        $new_arr["type"] = "";
        
        $options[] = $new_arr;
      }
      $out_array["options"] = $options;
      $out_array["pt"] = "Spandoek";
      
      $out = serialize($out_array);
    }
  }
  
  $update_srg = "update sales_order_item 
  set name = '".$name."',
      qty_ordered = '".$qty_ordered."',
      price = '".$base_price."',
      base_price = '".$base_price."',
      original_price = '".$base_price."',
      base_original_price = '".$base_price."',
      tax_amount = '".$tax_amount."',
      base_tax_amount = '".$tax_amount."',
      row_total = '".$row_total."',
      base_row_total = '".$row_total."',
      price_incl_tax = '".$price_incl_tax."',
      base_price_incl_tax = '".$price_incl_tax."',
      row_total_incl_tax = '".$row_total_incl_tax."',
      base_row_total_incl_tax = '".$row_total_incl_tax."',
      product_options2 = '".$out."'
  
  
  where item_id = ".$__item_id;
  
  echo $update_srg;
  $mysqli->query($update_srg);
 
  //echo $product_options;
  
  
  $a++;
}


?>