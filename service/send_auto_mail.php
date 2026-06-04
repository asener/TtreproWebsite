<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

date_default_timezone_set('Europe/Amsterdam');    
$dt = date("Y-m-d");  
    

$srg = "SELECT increment_id FROM (SELECT t1.increment_id,t1.created_at,t2.increment_id AS inc FROM sales_flat_order_grid AS t1
LEFT JOIN infogratic_emailsend AS t2
on t2.increment_id = t1.increment_id 
WHERE t1.created_at LIKE '".$dt."%' ) AS ta WHERE ta.inc IS NULL ";



$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$incs = $readConnection->fetchCol($srg);
if (count($incs) > 0)
{
    foreach($incs as $inc)
    {
           $ch = curl_init();
                   curl_setopt($ch, CURLOPT_URL,"https://ttrepro.nl/service/orderx.php");
                  curl_setopt($ch, CURLOPT_POST, 1);
                  curl_setopt($ch, CURLOPT_POSTFIELDS, "oid=".$inc);
                  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                  $server_output = curl_exec($ch);
                  curl_close ($ch);
    }
}


?>