<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");

$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$in = trim($_GET["inc"]);

//$in = "2022008308";

$srg = "SELECT t1.entity_id,t1.state,t1.status,t1.shipping_description,

          t1.customer_id,t2.email AS customer_email,


          t1.base_grand_total,t1.base_shipping_amount,t1.base_subtotal,t1.base_tax_amount,t1.billing_address_id,t1.shipping_address_id,t1.increment_id,t1.quote_id FROM sales_flat_order AS t1 
          LEFT JOIN customer_entity AS t2
          on t2.entity_id = t1.customer_id

          where t1.entity_id = (select entity_id from sales_flat_order where increment_id = '".$in."')
          
          ORDER BY entity_id asc limit 1";
          
       

$result = fetchAll($mysqlitt,$srg);



if (count($result) > 0)
{
    $xml = new SimpleXMLElement('<xml/>');
  
    foreach ($result as $res)
    {
          $track = $xml->addChild('order');    
      
      
          $order_id             = $res["entity_id"];
          
          
          $email                = $res["customer_email"];
          
          $base_grand_total     = $res["base_grand_total"];
          $base_shipping_amount = $res["base_shipping_amount"];
          $shipping_description = $res["shipping_description"];
          $state                = $res["state"];
          $status               = $res["status"];
          $base_tax_amount      = $res["base_tax_amount"];
      
          $track->addChild('subtotal', $res["base_subtotal"]);
          $track->addChild('base_grand_total', $base_grand_total);
          $track->addChild('base_shipping_amount', $base_shipping_amount);
          $track->addChild('shipping_description', $shipping_description);
          $track->addChild('state', $state);
          $track->addChild('status', $status);
          $track->addChild('base_tax_amount', $base_tax_amount);
      
          
          $base_subtotal        = $res["base_subtotal"];
          
          $billing_address_id   = $res["billing_address_id"];
          $shipping_address_id  = $res["shipping_address_id"];
          $increment_id         = $res["increment_id"];
          $quote_id             = $res["quote_id"];
      
          $track->addChild('order_id', $order_id);
          $track->addChild('increment_id', $increment_id); 
          $track->addChild('email', $email);
          $track->addChild('state', $state);
          $track->addChild('status', $status);
      
          
          $billing_address_id_srg = "select billing_address_id from sales_flat_order where entity_id = ".$order_id; 
          $billing_address_id =fetchOne($mysqlitt,$billing_address_id_srg,"billing_address_id");
          
          $billing_address_srg = "select * from sales_flat_order_address where entity_id = ".$billing_address_id;
          $billing_address = fetchAll($mysqlitt,$billing_address_srg);
          if (count($billing_address) > 0)
          {
              $billing_address = $billing_address[0];
          }
      
          $billing_address_prefix     = $billing_address["prefix"];
          $billing_address_firstname  = $billing_address["firstname"];
          $billing_address_lastname   = $billing_address["lastname"];
          $billing_address_company    = $billing_address["company"];
          $billing_address_city       = $billing_address["city"];
          $billing_address_country_id = $billing_address["country_id"];
          $billing_address_postcode   = $billing_address["postcode"];
          $billing_address_telephone  = $billing_address["telephone"];
          $billing_address_vat_id     = $billing_address["vat_id"];
          $billing_address_region_id  = $billing_address["region_id"];
          $billing_address_street     = $billing_address["street"];
      
      
          $billing_address_track = $track->addChild('billing_address');
          $billing_address_track->addChild('prefix', $billing_address_prefix);
          $billing_address_track->addChild('firstname', $billing_address_firstname);
          $billing_address_track->addChild('lastname', $billing_address_lastname);
          $billing_address_track->addChild('company', $billing_address_company);
          $billing_address_track->addChild('city', $billing_address_city);
          $billing_address_track->addChild('country_id', $billing_address_country_id);
          $billing_address_track->addChild('postcode', $billing_address_postcode);
          $billing_address_track->addChild('telephone', $billing_address_telephone);
          $billing_address_track->addChild('vat_id', $billing_address_vat_id);
          $billing_address_track->addChild('region_id', $billing_address_region_id);
          $billing_address_track->addChild('street', $billing_address_street);
      
          $shipping_address_id_srg = "select shipping_address_id from sales_flat_order where entity_id = ".$order_id; 
          $shipping_address_id =fetchOne($mysqlitt,$shipping_address_id_srg,"shipping_address_id");
          
          $shipping_address_srg = "select * from sales_flat_order_address where entity_id = ".$shipping_address_id;
          $shipping_address = fetchAll($mysqlitt,$shipping_address_srg);
          if (count($shipping_address) > 0)
          {
              $shipping_address = $shipping_address[0];
          }
          
          $shipping_address_prefix     = $shipping_address["prefix"];
          $shipping_address_firstname  = $shipping_address["firstname"];
          $shipping_address_lastname   = $shipping_address["lastname"];
          $shipping_address_company    = $shipping_address["company"];
          $shipping_address_city       = $shipping_address["city"];
          $shipping_address_country_id = $shipping_address["country_id"];
          $shipping_address_postcode   = $shipping_address["postcode"];
          $shipping_address_telephone  = $shipping_address["telephone"];
          $shipping_address_vat_id     = $shipping_address["vat_id"];
          $shipping_address_region_id  = $shipping_address["region_id"];
          $shipping_address_street     = $shipping_address["street"];
      
      
          $shipping_address_track = $track->addChild('shipping_address');
          $shipping_address_track->addChild('prefix', $shipping_address_prefix);
          $shipping_address_track->addChild('firstname', $shipping_address_firstname);
          $shipping_address_track->addChild('lastname', $shipping_address_lastname);
          $shipping_address_track->addChild('company', $shipping_address_company);
          $shipping_address_track->addChild('city', $shipping_address_city);
          $shipping_address_track->addChild('country_id', $shipping_address_country_id);
          $shipping_address_track->addChild('postcode', $shipping_address_postcode);
          $shipping_address_track->addChild('telephone', $shipping_address_telephone);
          $shipping_address_track->addChild('vat_id', $shipping_address_vat_id);
          $shipping_address_track->addChild('region_id', $shipping_address_region_id);
          $shipping_address_track->addChild('street', $shipping_address_street);
      
          $products = fetchAll($mysqli,"SELECT order_id,item_id,product_id,product_options,sku,name,qty_ordered,base_price,tax_amount,row_total,discount_amount FROM sales_order_item WHERE order_id = ".$order_id);
      
           $track_products = $track->addChild('products');
           foreach ($products as $product)
           {
              $track_product = $track_products->addChild('product');
              
              $product_item_id =  $product["item_id"];
              $product_product_id =  $product["product_id"];
              $product_product_options = $product["product_options"];
              $product_sku = $product["sku"];
              $product_name = $product["name"];
              $product_qty = $product["qty_ordered"];
              $product_price = $product["base_price"]; 
              $product_tax = $product["tax_amount"];
              $product_row_total = $product["row_total"];
              $product_discount_amount = $product["discount_amount"];
             
              $track_product->addChild('item_id', $product_item_id);
              $track_product->addChild('product_id', $product_product_id);
              $track_product->addChild('product_options', $product_product_options);
              $track_product->addChild('sku', $product_sku);
              $track_product->addChild('name', $product_name);
              $track_product->addChild('qty_ordered', $product_qty);
              $track_product->addChild('base_price', $product_price);
              $track_product->addChild('tax_amount', $product_tax);
              $track_product->addChild('row_total', $product_row_total);
              $track_product->addChild('discount_amount', $product_discount_amount);
             
              
           } 
      
            
      
      
      

    }
    Header('Content-type: text/xml');
print($xml->asXML());
}





?>