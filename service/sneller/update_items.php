<?php

$result = [$inc2];


foreach ($result as $res)
{
     
  
    $srg = "SELECT t1.item_id as item_id2,t3.* FROM sales_flat_order_item AS t1 
      LEFT JOIN sales_flat_order AS t2 
      ON t2.entity_id = t1.order_id

      LEFT JOIN sneller_orders AS t3
    ON t3.inc1 = t2.increment_id AND  t1.product_id = t3.pid
      WHERE t2.increment_id = '".$res."'";
  

  
    $result2 = $readConnection->fetchAll($srg);
  
    foreach ($result2 as $res2)
    {
        $item_id = $res2["item_id2"];
        $price = (float)$res2["price"];
        $tax_amount = (float)$res2["tax_amount"];
        $row_total = (float)$res2["row_total"];
        $discount_amount = (float)$res2["discount_amount"];
        $product_options = $res2["product_options"];
        $name = $res2["name"];
      
        $up_1_srg = "update sales_flat_order_item 
                        set price = '".$price."',
                            base_price = '".$price."',
                            original_price = '".$price."',
                            base_original_price = '".$price."',
                            price_incl_tax = '".($price * 1.21)."',
                            base_price_incl_tax = '".($price * 1.21)."'
                where item_id = ".$item_id;
        
        
             $up_2_srg = "update sales_flat_order_item 
                        set tax_amount = '".$tax_amount."',
                            base_tax_amount = '".$tax_amount."',
                            tax_invoiced = '".$tax_amount."',
                            base_tax_invoiced = '".$tax_amount."'
                where item_id = ".$item_id;

             $up_3_srg = "update sales_flat_order_item 
                        set discount_amount = '".$discount_amount."',
                            base_discount_amount = '".$discount_amount."',
                            discount_invoiced = '".$discount_amount."',
                            base_discount_invoiced = '".$discount_amount."'
                where item_id = ".$item_id;

             $up_4_srg = "update sales_flat_order_item 
                        set row_total = '".$row_total."',
                            base_row_total = '".$row_total."',
                            row_invoiced = '".$row_total."',
                            base_row_invoiced = '".$row_total."',
                            row_total_incl_tax = '".($row_total * 1.21)."',
                            base_row_total_incl_tax = '".($row_total * 1.21)."'
                where item_id = ".$item_id;

             $up_5_srg = "update sales_flat_order_item 
                        set name = '".$name."'
                where item_id = ".$item_id;
            
             $up_6_srg = "update sales_flat_order_item 
                        set product_options = '".$product_options."'
                where item_id = ".$item_id; 

             $writeConnection->query($up_1_srg);     
             $writeConnection->query($up_2_srg); 
             $writeConnection->query($up_3_srg); 
             $writeConnection->query($up_4_srg); 
             $writeConnection->query($up_5_srg); 
             $writeConnection->query($up_6_srg);  
      
      
              echo $up_1_srg."<br>";
              echo $up_2_srg."<br>";
              echo $up_3_srg."<br>";
              echo $up_4_srg."<br>";
              echo $up_5_srg."<br>";
              echo $up_6_srg."<br>";
          
          
          
          
        
      
      
    }
    
  
  
  
  
}











?>