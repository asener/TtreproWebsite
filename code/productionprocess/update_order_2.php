<?php
include("connection.php");
include("fetch.php");



$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");


try
{
    $incrementId = $_POST["inc"];
    $order_count_srg = "select count(entity_id) as cont from sales_flat_order where increment_id = '".$incrementId."'";
    $order_count = (int)fetchOne($mysqlitt,$order_count_srg,"cont");
    if ($order_count == 0)
    {
        echo "bu orderkaynak sitede yok";
        exit;
    }
    
    
    $subtotal = fetchOne($mysqlitt,"SELECT subtotal FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    $grand_total = fetchOne($mysqlitt,"SELECT grand_total FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    $tax_amount = fetchOne($mysqlitt,"SELECT tax_amount FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    $customer_email = fetchOne($mysqlitt,"SELECT customer_email FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    $customer_id = fetchOne($mysqlitt,"SELECT customer_id FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    
    $shipping_name = fetchOne($mysqlitt,"SELECT shipping_name,billing_name FROM sales_flat_order_grid WHERE increment_id = '".$incrementId."'");
    $billing_name = fetchOne($mysqlitt,"SELECT billing_name,billing_name FROM sales_flat_order_grid WHERE increment_id = '".$incrementId."'");
    $m2_customer_id = get_m2_customer_id($mysqli,$mysqlitt,$customer_id);
    //customer_id
    //created_at
    
    $mysqli->query("update sales_order set tax_amount = '".$tax_amount."' where increment_id = '".$incrementId."'");
    $mysqli->query("update sales_order set base_tax_amount = '".$tax_amount."' where increment_id = '".$incrementId."'");
    
    
    $mysqli->query("update sales_order set customer_id = '".$m2_customer_id."' where increment_id = '".$incrementId."'");
    $created_at = fetchOne($mysqlitt,"SELECT created_at FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    $delivery_time = fetchOne($mysqlitt,"SELECT delivery_time FROM sales_flat_order_grid WHERE increment_id = '".$incrementId."'");
    
    $mysqli->query("update sales_order set created_at = '".$created_at."' where increment_id = '".$incrementId."'");
    
    $shipping_information = fetchOne($mysqlitt,"SELECT shipping_description FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    $customer_name = fetchOne($mysqlitt,"SELECT CONCAT(customer_firstname,' ',customer_lastname)  FROM sales_flat_order WHERE increment_id = '".$incrementId."'");
    
    $billing_address = fetchOne($mysqlitt,"SELECT CONCAT(company,' , ',firstname,' ',lastname,' , ' ,street,' , ',city,' , ',postcode,' , ',country_id) FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    
    $shipping_address = fetchOne($mysqlitt,"SELECT CONCAT(company,' , ',firstname,' ',lastname,' , ' ,street,' , ',city,' , ',postcode,' , ',country_id) FROM sales_flat_order_address WHERE entity_id = (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    
   
    
    $production_day = fetchOne($mysqlitt,"SELECT production_day FROM sales_flat_order_grid WHERE increment_id = '".$incrementId."'");
    $childstore_id = fetchOne($mysqlitt,"SELECT childstore_id FROM sales_flat_order_grid WHERE increment_id = '".$incrementId."'");
    $ref_no = fetchOne($mysqlitt,"SELECT ref_no FROM sales_flat_order_grid WHERE increment_id = '".$incrementId."'");
    
    
    
    
    //shipping_name
    $mysqli->query("update sales_order_grid set shipping_name = '".$shipping_name."' where increment_id = '".$incrementId."'");
     
    //billing_name
    $mysqli->query("update sales_order_grid set billing_name = '".$billing_name."' where increment_id = '".$incrementId."'");
    
    //customer_id
    $mysqli->query("update sales_order_grid set customer_id = '".$m2_customer_id."' where increment_id = '".$incrementId."'");
    
    //base_grand_total
    $mysqli->query("update sales_order_grid set base_grand_total = '".$grand_total."' where increment_id = '".$incrementId."'");
    
    
    //grand_total
    $mysqli->query("update sales_order_grid set grand_total = '".$grand_total."' where increment_id = '".$incrementId."'");
    
    
    //shipping_information
    $mysqli->query("update sales_order_grid set shipping_information = '".$shipping_information."' where increment_id = '".$incrementId."'");
    
    //customer_name
    $mysqli->query("update sales_order_grid set customer_name = '".$customer_name."' where increment_id = '".$incrementId."'");
    
    //billing_address
    $mysqli->query("update sales_order_grid set billing_address = '".$billing_address."' where increment_id = '".$incrementId."'");
    
    //shipping_address
    $mysqli->query("update sales_order_grid set shipping_address = '".$shipping_address."' where increment_id = '".$incrementId."'");
    
    //created_at
    $mysqli->query("update sales_order_grid set created_at = '".$created_at."' where increment_id = '".$incrementId."'");
    
    //delivery_time
    $mysqli->query("update sales_order_grid set delivery_time = '".$delivery_time."' where increment_id = '".$incrementId."'");
    
    //production_day
    $mysqli->query("update sales_order_grid set production_day = '".$production_day."' where increment_id = '".$incrementId."'");
    
    //childstore_id
    $mysqli->query("update sales_order_grid set childstore_id = '".$childstore_id."' where increment_id = '".$incrementId."'");
    
    //ref_no
    $mysqli->query("update sales_order_grid set ref_no = '".$ref_no."' where increment_id = '".$incrementId."'");
    
    
    
    
    
    $tt_billing_company = fetchOne($mysqlitt,"SELECT company FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_firstname = fetchOne($mysqlitt,"SELECT firstname FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_lastname = fetchOne($mysqlitt,"SELECT lastname FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_street = fetchOne($mysqlitt,"SELECT street FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_postcode = fetchOne($mysqlitt,"SELECT postcode FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_region = fetchOne($mysqlitt,"SELECT region FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_city = fetchOne($mysqlitt,"SELECT city FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_country_id = fetchOne($mysqlitt,"SELECT country_id FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_vat_id = fetchOne($mysqlitt,"SELECT vat_id FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_telephone = fetchOne($mysqlitt,"SELECT telephone FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_prefix = fetchOne($mysqlitt,"SELECT prefix FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_middlename = fetchOne($mysqlitt,"SELECT middlename FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_billing_suffix = fetchOne($mysqlitt,"SELECT suffix FROM sales_flat_order_address WHERE entity_id = (SELECT billing_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    
    $mysqli->query("update sales_order_address 
                                        set company = '".$tt_billing_company."',
                                            email = '".$customer_email."',
                                            firstname = '".$tt_billing_firstname."',
                                            lastname = '".$tt_billing_lastname."',
                                            street = '".$tt_billing_street."',
                                            postcode = '".$tt_billing_postcode."',
                                            region = '".$tt_billing_region."',
                                            city = '".$tt_billing_city."',
                                            country_id = '".$tt_billing_country_id."',
                                            vat_id = '".$tt_billing_vat_id."',
                                            telephone = '".$tt_billing_telephone."',
                                            prefix = '".$tt_billing_prefix."',
                                            middlename = '".$tt_billing_middlename."',
                                            suffix = '".$tt_billing_suffix."'
                                            
                                            where entity_id = (SELECT billing_address_id FROM sales_order WHERE increment_id = '".$incrementId."')");
    
    $tt_shipping_company = fetchOne($mysqlitt,"SELECT company FROM sales_flat_order_address WHERE entity_id =       (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_firstname = fetchOne($mysqlitt,"SELECT firstname FROM sales_flat_order_address WHERE entity_id =    (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_lastname = fetchOne($mysqlitt,"SELECT lastname FROM sales_flat_order_address WHERE entity_id =      (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_street = fetchOne($mysqlitt,"SELECT street FROM sales_flat_order_address WHERE entity_id =          (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_postcode = fetchOne($mysqlitt,"SELECT postcode FROM sales_flat_order_address WHERE entity_id =      (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_region = fetchOne($mysqlitt,"SELECT region FROM sales_flat_order_address WHERE entity_id =          (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_city = fetchOne($mysqlitt,"SELECT city FROM sales_flat_order_address WHERE entity_id =              (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_country_id = fetchOne($mysqlitt,"SELECT country_id FROM sales_flat_order_address WHERE entity_id =  (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_vat_id = fetchOne($mysqlitt,"SELECT vat_id FROM sales_flat_order_address WHERE entity_id =          (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_telephone = fetchOne($mysqlitt,"SELECT telephone FROM sales_flat_order_address WHERE entity_id =    (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    
    $tt_shipping_prefix = fetchOne($mysqlitt,"SELECT prefix FROM sales_flat_order_address WHERE entity_id = (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_middlename = fetchOne($mysqlitt,"SELECT middlename FROM sales_flat_order_address WHERE entity_id = (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    $tt_shipping_suffix = fetchOne($mysqlitt,"SELECT suffix FROM sales_flat_order_address WHERE entity_id = (SELECT shipping_address_id FROM sales_flat_order WHERE increment_id = '".$incrementId."')");
    
    
    
    $mysqli->query("update sales_order_address 
                                 set company = '".$tt_shipping_company."',
                                            email = '".$customer_email."',
                                            firstname = '".$tt_shipping_firstname."',
                                            lastname = '".$tt_shipping_lastname."',
                                            street = '".$tt_shipping_street."',
                                            postcode = '".$tt_shipping_postcode."',
                                            region = '".$tt_shipping_region."',
                                            city = '".$tt_shipping_city."',
                                            country_id = '".$tt_shipping_country_id."',
                                            vat_id = '".$tt_shipping_vat_id."',
                                            telephone = '".$tt_shipping_telephone."',
                                                prefix = '".$tt_shipping_prefix."',
                                            middlename = '".$tt_shipping_middlename."',
                                            suffix = '".$tt_shipping_suffix."'
                                
                                
                                
                                
                                
                                
                                where entity_id = (SELECT shipping_address_id FROM sales_order WHERE increment_id = '".$incrementId."')");

    
    
    $mysqli->query("update sales_order set revised = 2 where increment_id = '".$incrementId."'");
    
    
}
catch(Exception $e)
{
	//hata var ise burada yakalanır
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}

function get_m2_customer_id($mysqli,$mysqlitt,$customer_id)
{
    $customer_email         = fetchOne($mysqlitt,"select email from customer_entity where entity_id = ".$customer_id);
    $mag_customer_entity    = fetchOne($mysqli,"select entity_id from customer_entity where email  = '".$customer_email."'"); 
    return $mag_customer_entity;
}

