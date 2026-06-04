<?php
include("connection.php");
include("fetch.php");


$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");


$increment_id = $_POST["inc"];//"2021004993";

$credit_count = (int)fetchOne($mysqlitt,"select count(entity_id) from sales_flat_creditmemo_grid where order_increment_id = '".$increment_id."'");

if ($credit_count == 1)
{
    $srg1 = "select entity_id from sales_flat_creditmemo_grid where order_increment_id = '".$increment_id."'";
    $tt_credit_entity_id = fetchOne($mysqlitt,$srg1);  
    
    $tt_increment_id_srg = "select increment_id from sales_flat_creditmemo_grid where order_increment_id = '".$increment_id."'";
    $tt_increment_id = fetchOne($mysqlitt,$tt_increment_id_srg);
    
    $srg2 = "select entity_id from sales_creditmemo_grid where order_increment_id = '".$increment_id."'";
    $m2_credit_entity_id = fetchOne($mysqli,$srg2); 
    
    
    $items_srg = "select * from sales_creditmemo_item where parent_id = ".$m2_credit_entity_id;
    $items = fetchAll($mysqli,$items_srg);
    
    for ($i = 0;$i < count($items);$i++)
    {
        $item = $items[$i];
    
        
        $m2_item_id = $item["entity_id"];
        $remote_data = get_remote_data($mysqlitt,$tt_credit_entity_id,$i);
        
        $tt_price               = $remote_data["price"];
        $tt_price_incl_tax      = $remote_data["price_incl_tax"];
        $tt_tax_amount          = $remote_data["tax_amount"];
        $tt_row_total           = $remote_data["row_total"];
        $tt_row_total_incl_tax  = $remote_data["row_total_incl_tax"];
       
       
        $update_srg0 = "update sales_creditmemo_item
                            set price = '".$tt_price."',
                            base_price = '".$tt_price."',
                            price_incl_tax = '".$tt_price_incl_tax."',
                            base_price_incl_tax = '".$tt_price_incl_tax."',
                            tax_amount = '".$tt_tax_amount."',
                            base_tax_amount = '".$tt_tax_amount."',
                            row_total = '".$tt_row_total."',
                            base_row_total = '".$tt_row_total."',
                            row_total_incl_tax = '".$tt_row_total_incl_tax."',
                            base_row_total_incl_tax = '".$tt_row_total_incl_tax."'
                            
                            
                            
                             WHERE entity_id = ".$m2_item_id;
                            
        echo $update_srg0.PHP_EOL;
        $mysqli->query($update_srg0);
    }
    
    $data_srg = "select * from sales_flat_creditmemo where entity_id = ".$tt_credit_entity_id;
    $data = fetchAll($mysqlitt,$data_srg);
    $data = $data[0];
    
    $data2_srg = "select * from sales_flat_creditmemo_grid where entity_id = ".$tt_credit_entity_id;
    $data2 = fetchAll($mysqlitt,$data2_srg);
    $data2 = $data2[0];
    
    $grid_created_at        = $data2["created_at"];
    $grid_order_created_at  = $data2["order_created_at"];
    //created_at
    //order_created_at
    
    
    

    
    $tt_grand_total         = $data["grand_total"];
    $tt_subtotal            = $data["subtotal"];
    $tt_subtotal_incl_tax   = $data["subtotal_incl_tax"];
    $tt_tax                 = $data["tax_amount"];
    $tt_created_at          = $data["created_at"];
    $tt_updated_at          = $data["updated_at"];
    
    //created_at
    //updated_at
    
    $update_srg1 = "UPDATE sales_creditmemo
                        SET grand_total = '".$tt_grand_total."',
                            base_grand_total = '".$tt_grand_total."',
                            subtotal_incl_tax = '".$tt_subtotal_incl_tax."',
                            base_subtotal_incl_tax = '".$tt_subtotal_incl_tax."',
                            subtotal = '".$tt_subtotal."',
                            base_subtotal = '".$tt_subtotal."',
                            tax_amount = '".$tt_tax."',
                            base_tax_amount = '".$tt_tax."',
                            created_at = '".$tt_created_at."',
                            updated_at = '".$tt_updated_at."'
                            
                            WHERE entity_id = ".$m2_credit_entity_id;
    
    echo $update_srg1.PHP_EOL;
    $mysqli->query($update_srg1);
    
    $update_srg2 = "UPDATE sales_creditmemo_grid
                        SET
                        increment_id        = '".$tt_increment_id."',
                        base_grand_total    = '".$tt_grand_total."',
                        created_at          = '".$grid_created_at."',
                        order_created_at    = '".$grid_order_created_at."'
                        
                        WHERE entity_id = ".$m2_credit_entity_id;
                        
    echo $update_srg2.PHP_EOL; 
    
    $mysqli->query($update_srg2);
    
}



function get_remote_data($mysqli,$credit_entity_id,$knm)
{
    $srg = "select * from sales_flat_creditmemo_item where parent_id  = ".$credit_entity_id." limit ".$knm.",1";
    $result = fetchAll($mysqli,$srg);
    return $result[0];
}




?>