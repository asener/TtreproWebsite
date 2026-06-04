<?php
include("connection.php");
include("fetch.php");



$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$srg = "select * from sales_flat_creditmemo_grid where order_increment_id like '20%' and increment_id <> '2002000004'   order by entity_id asc";
$result = fetchAll($mysqlitt,$srg);

foreach ($result as $res)
{
    $tt_id              = $res["entity_id"];
    $increment_id       = $res["increment_id"];
    $order_increment_id = $res["order_increment_id"];
    $created_at         = $res["created_at"];
    $order_created_at   = $res["order_created_at"];
    $base_grand_total   = $res["base_grand_total"];
    $grand_total        = $res["grand_total"];
    $billing_name       = $res["billing_name"];
    
    $gtotal = 0;
    if ($grand_total > $base_grand_total)
    {
        $gtotal = $grand_total;
    }
    if ($grand_total < $base_grand_total)
    {
        $gtotal = $base_grand_total;
    }
    if ($grand_total == $base_grand_total)
    {
        $gtotal = $base_grand_total;
    } 
    
    $update_srg = "update sales_creditmemo_grid 
                            set
                            created_at = '".$created_at."',
                            order_created_at = '".$order_created_at."',
                            base_grand_total = '".$gtotal."',
                            billing_name = '".$billing_name."'
    
    where increment_id = '".$increment_id."'";
    
    echo $update_srg.PHP_EOL;
    $mysqli->query($update_srg);
    
    echo $tt_id.PHP_EOL;
 
    
    $srg = "select shipping_tax_amount,base_shipping_tax_amount,tax_amount,base_tax_amount,grand_total,base_grand_total,shipping_amount,base_shipping_amount,
subtotal_incl_tax,base_subtotal_incl_tax,subtotal,base_subtotal,shipping_incl_tax,base_shipping_incl_tax from sales_flat_creditmemo where entity_id = ".$tt_id;
    
    $result = fetchAll($mysqlitt,$srg);
    if (count($result) > 0)
    {
        $result = $result[0];
        
        $new_tt_id_srg = "select entity_id from sales_creditmemo_grid where increment_id = '".$increment_id."'";
        $new_tt_id = fetchOne($mysqli,$new_tt_id_srg,"entity_id");
        
        echo $new_tt_id.PHP_EOL; 
        
        $shipping_tax_amount        = $result["shipping_tax_amount"];
        $base_shipping_tax_amount   = $result["base_shipping_tax_amount"];
        if ($shipping_tax_amount == 0)
        {
            $shipping_tax_amount = $base_shipping_tax_amount;
        }
        if ($base_shipping_tax_amount == 0)
        {
            $base_shipping_tax_amount = $shipping_tax_amount;
        }
        
        
        $tax_amount                 = $result["tax_amount"];
        $base_tax_amount            = $result["base_tax_amount"];
        if ($tax_amount == 0)
        {
            $tax_amount = $base_tax_amount;
        }
        if ($base_tax_amount == 0)
        {
            $base_tax_amount = $tax_amount;
        }
        
        
        $grand_total                = $result["grand_total"];
        $base_grand_total           = $result["base_grand_total"];
        if ($grand_total == 0)
        {
            $grand_total = $base_grand_total;
        }
         if ($base_grand_total == 0)
        {
            $base_grand_total = $grand_total;
        }
        
        $shipping_amount            = $result["shipping_amount"];
        $base_shipping_amount       = $result["base_shipping_amount"];
        if ($shipping_amount == 0)
        {
            $shipping_amount = $base_shipping_amount;
        }
        
        if ($base_shipping_amount == 0)
        {
            $base_shipping_amount = $shipping_amount;
        }
        
        
        $subtotal_incl_tax          = $result["subtotal_incl_tax"];
        $base_subtotal_incl_tax     = $result["base_subtotal_incl_tax"];
        if ($subtotal_incl_tax == 0)
        {
            $subtotal_incl_tax = $base_subtotal_incl_tax;
        }
        if ($base_subtotal_incl_tax == 0)
        {
            $base_subtotal_incl_tax = $subtotal_incl_tax;
        }
        
        $subtotal                   = $result["subtotal"];
        $base_subtotal              = $result["base_subtotal"];
       
      
        if ($subtotal == 0)
        {
            $subtotal = $base_subtotal;
        }
        if ($base_subtotal == 0)
        {
            $base_subtotal = $subtotal;
        }
       
        $shipping_incl_tax          = $result["shipping_incl_tax"];
        $base_shipping_incl_tax     = $result["base_shipping_incl_tax"];
        if ($shipping_incl_tax == 0)
        {
            $shipping_incl_tax = $base_shipping_incl_tax;
        }
        if ($base_shipping_incl_tax == 0)
        {
            $base_shipping_incl_tax = $shipping_incl_tax;
        }
        
        $update_srg = "update sales_creditmemo 
                            set shipping_tax_amount = '".$shipping_tax_amount."',
                                base_shipping_tax_amount = '".$base_shipping_tax_amount."',
                                tax_amount = '".$tax_amount."',
                                base_tax_amount = '".$base_tax_amount."',
                                grand_total = '".$grand_total."',
                                base_grand_total = '".$base_grand_total."',
                                shipping_amount = '".$shipping_amount."',
                                base_shipping_amount = '".$base_shipping_amount."',
                                subtotal_incl_tax = '".$subtotal_incl_tax."',
                                base_subtotal_incl_tax = '".$base_subtotal_incl_tax."',
                                subtotal = '".$subtotal."',
                                base_subtotal = '".$base_subtotal."',
                                shipping_incl_tax = '".$shipping_incl_tax."',
                                base_shipping_incl_tax = '".$base_shipping_incl_tax."',
                                increment_id = '".$increment_id."'
      where entity_id = ".$new_tt_id;
      $mysqli->query($update_srg);
      
      echo $update_srg.PHP_EOL; 
      
      $tt_items_srg = "select * from sales_flat_creditmemo_item where parent_id = ".$tt_id;
      $tt_items = fetchAll($mysqlitt,$tt_items_srg);
      
      $a = 0;
      foreach ($tt_items as $tt_item)
      {
          $price                    = $tt_item["price"];
          $base_price               = $tt_item["base_price"];
          if ($price == 0)
          {
              $price = $base_price;
          }
          if ($base_price == 0)
          {
              $base_price = $price;
          }
          
          
          $price_incl_tax           = $tt_item["price_incl_tax"];
          $base_price_incl_tax      = $tt_item["base_price_incl_tax"];
          if ($price_incl_tax == 0)
          {
              $price_incl_tax = $base_price_incl_tax;
          }
          if ($base_price_incl_tax == 0)
          {
              $base_price_incl_tax = $price_incl_tax;
          }
          
          
          $tax_amount               = $tt_item["tax_amount"];
          $base_tax_amount          = $tt_item["base_tax_amount"];
          if ($tax_amount == 0)
          {
              $tax_amount = $base_tax_amount;
          }
           if ($base_tax_amount == 0)
          {
              $base_tax_amount = $tax_amount;
          }
          
          
          $row_total                = $tt_item["row_total"];
          $base_row_total           = $tt_item["base_row_total"];
          if ($row_total == 0)
          {
              $row_total = $base_row_total;
          }
          if ($base_row_total == 0)
          {
              $base_row_total = $row_total;
          }
          
          
          
          $qty                      = $tt_item["qty"];
          $base_row_total_incl_tax  = $tt_item["base_row_total_incl_tax"];
          $row_total_incl_tax       = $tt_item["row_total_incl_tax"];
          if ($row_total_incl_tax == 0)
          {
              $row_total_incl_tax = $base_row_total_incl_tax;
          }
          
          if ($base_row_total_incl_tax == 0)
          {
              $base_row_total_incl_tax = $row_total_incl_tax;
          }
          
          $name                     = $tt_item["name"]; 
          
          $new_item_id_srg = "select entity_id from sales_creditmemo_item where parent_id = ".$new_tt_id." limit ".$a.",1";
          $new_item_id = fetchOne($mysqli,$new_item_id_srg,"entity_id");
          
          if (strlen($new_item_id) == 0)
          {
              echo "hata var ----".$increment_id;
              exit;
          }
          
          $update_srg = "update sales_creditmemo_item 
                                    set price = '".$price."',
                                        base_price = '".$base_price."',
                                        price_incl_tax = '".$price_incl_tax."',
                                        base_price_incl_tax = '".$base_price_incl_tax."',
                                        tax_amount = '".$tax_amount."',
                                        base_tax_amount = '".$base_tax_amount."',
                                        row_total = '".$row_total."',
                                        base_row_total = '".$base_row_total."',
                                        qty = '".$qty."',
                                        base_row_total_incl_tax = '".$base_row_total_incl_tax."',
                                        row_total_incl_tax = '".$row_total_incl_tax."',
                                        name = '".$name."'
          where entity_id = ".$new_item_id;
          $mysqli->query($update_srg);
      
      echo $update_srg.PHP_EOL; 
          $a++;
      }
        
    }
    
    
    sleep(1);
    
    
 
    //usleep(400);
}




?>