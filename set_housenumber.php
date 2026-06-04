<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/connection_local.php");
include("code/productionprocess/fetch.php");

$order_id = 42395;
$billing_address_id = fetchOne($mysqli,"SELECT entity_id FROM sales_order_address WHERE parent_id = ".$order_id." AND address_type = 'billing'");
$billing_customer_id = fetchOne($mysqli,"SELECT customer_address_id FROM sales_order_address WHERE parent_id = ".$order_id." AND address_type = 'billing'");

$billing_house_number = fetchOne($mysqli,"SELECT house_number FROM customer_address_entity WHERE entity_id = ".$billing_customer_id);
$billing_toevoeging = fetchOne($mysqli,"SELECT toevoeging FROM customer_address_entity WHERE entity_id = ".$billing_customer_id);

$update_srg = "update sales_order_address set house_number = '".$billing_house_number."',toevoeging = '".$billing_toevoeging."' where entity_id = ".$billing_address_id;
$mysqli->query($update_srg);

?>