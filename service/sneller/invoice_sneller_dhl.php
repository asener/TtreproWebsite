<?php
require_once  '../../vendor/autoload.php';
$increment_id = $_POST["iid"];

//$increment_id = "2019001972";
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
echo $_GET["is"];

if (!isset($_GET["is"]))
{
  //revision baslangic
  $writeConnection = $resource->getConnection('core_write');
  $insert_srg       = "insert into invoices_to_be_sent (invoice_type,increment_id,tar,stat) values ('invoice_dhl','".$increment_id."',now(),'notsended')";
  $writeConnection->query($insert_srg);
  exit;
  //revisyon bitis
}

include "create_snellermedia_invoice_pdf.php";

$emails = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess/infograticproductionprocess', Mage::app()->getStore());
    $email_dizi = explode(",",$emails);


$cms = "invoice_text_dhl_sneller";
include "send_invoice_mail.php";
if ($_GET["is"] == 'test')
{
      send_invoice_mail($increment_id,$invoice_id,'asener1980@gmail.com',$name,$customer_name,$delivery_time,$reference,$shipping_company,
                        $shipping_street,$shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2,$cms);
  
      send_invoice_mail($increment_id,$invoice_id,'ttreptest2@hotmail.com',$name,$customer_name,$delivery_time,$reference,$shipping_company,
                        $shipping_street,$shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2,$cms);

}
if ($_GET["is"] == 'real')
{
      send_invoice_mail($increment_id,$invoice_id,$order_customer_mail,$name,$customer_name,$delivery_time,$reference,
                        $shipping_company,$shipping_street,$shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2,$cms);

  foreach($email_dizi as $email_d){
      send_invoice_mail($increment_id,$invoice_id,$email_d,$name,$customer_name,$delivery_time,$reference,$shipping_company,$shipping_street,
                        $shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2,$cms);
    }
}
include "../dospaces/upload_pdf_snellermedia.php";

?>