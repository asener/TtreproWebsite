<?php
  $inc = "100000127";
  
  $base_url = $_SERVER["SERVER_NAME"];
  $xml_link = "http://".$base_url."/service/order_list.php?inc=".$inc;
  $xml = simplexml_load_file($xml_link);
  

  
  $order  = $xml->order;
  
  $subtotal               = $order->subtotal;
  $base_grand_total       = $order->base_grand_total;
  $base_shipping_amount   = $order->base_shipping_amount;
  $shipping_description   = $order->shipping_description;
  $state                  = $order->state;
  $status                 = $order->status;
  $base_tax_amount        = $order->base_tax_amount;
  $order_id               = $order->order_id;
  $increment_id           = $order->increment_id;
  $email                  = $order->email;
  $billing_address        = $order->billing_address;
  
  $billing_prefix                 = $billing_address->prefix;
  $billing_firstname              = $billing_address->firstname;
  $billing_lastname               = $billing_address->lastname;
  $billing_company                = $billing_address->company;
  $billing_city                   = $billing_address->city;
  $billing_country_id             = $billing_address->country_id;
  $billing_postcode               = $billing_address->postcode;
  $billing_telephone              = $billing_address->telephone;
  $billing_street                 = $billing_address->street;
  
  
  $shipping_address                = $order->shipping_address;
  $shipping_prefix                 = $shipping_address->prefix;
  $shipping_firstname              = $shipping_address->firstname;
  $shipping_lastname               = $shipping_address->lastname;
  $shipping_company                = $shipping_address->company;
  $shipping_city                   = $shipping_address->city;
  $shipping_country_id             = $shipping_address->country_id;
  $shipping_postcode               = $shipping_address->postcode;
  $shipping_telephone              = $shipping_address->telephone;
  $shipping_street                 = $shipping_address->street;
  
  $products               = $order->products;
  
  foreach ($products as $product)
  {
    $aktif_product = $product->product;
   // var_dump($aktif_product);
    
    echo $aktif_product->product_options;
  }
  
  

?>