<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$srg = "select distinct(order_id2),t2.ref_no,t2.billing_name,t2.shipping_name,t2.grand_total,t2.created_at,t2.delivery_time from infogratic_uploadfilelist as t1 
left join sales_flat_order_grid as t2
on t2.increment_id = t1.order_id2   

where nocreditlimit = 1 and completed = 0";
$result = $readConnection->fetchAll($srg);

$arr_last = [];
if (count($result) > 0){
    foreach ($result as $res){
        $arr = [];
        $arr["increment_id"]   = $res["order_id2"];
        $arr["ref_no"]         = $res["ref_no"];
        $arr["billing_name"]   = $res["billing_name"];
        $arr["shipping_name"]  = $res["shipping_name"];
        $arr["grand_total"]    = $res["grand_total"];
        $arr["created_at"]     = $res["created_at"];
        $arr["delivery_time"]   = $res["delivery_time"];
        
        $order = Mage::getModel('sales/order')->loadByIncrementId($arr["increment_id"]);
        $arr["telephone"]       = $order->getShippingAddress()->getTelephone();
        $arr["email"]           = $order->getCustomerEmail();

        $arr_last[] = $arr;

    }
}

var_dump($arr_last);



?>