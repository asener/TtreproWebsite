<?php
require_once  '../../vendor/autoload.php';
$increment_id = $_POST["iid"];

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
if (!isset($_GET["is"]))
{
    //revision baslangic
  $writeConnection = $resource->getConnection('core_write');
  $insert_srg       = "insert into invoices_to_be_sent (invoice_type,increment_id,tar,stat) values ('invoice_manual','".$increment_id."',now(),'notsended')";
  $writeConnection->query($insert_srg);
  exit;
    //revisyon bitis
}
$order_id = $readConnection->fetchOne("select entity_id from sales_flat_order where increment_id = '".$increment_id."'");
include "create_snellermedia_invoice_pdf.php";
include "../dospaces/upload_pdf_snellermedia.php";


?>