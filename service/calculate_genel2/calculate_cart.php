<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$queries_array = [];



$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');



$domain = Mage::getBaseUrl();
$domain = str_replace("https://","",$domain);
$domain = str_replace("http://","",$domain);
$domain = str_replace("/","",$domain);


Mage::log($_POST,null,"x2.txt");


$json           = $_POST["json"];
$entity_id      = $_POST["productId"];
$customer_id    = $_POST["customerId"];
$customer_email = $_POST["customerEmail"];
$numm           = $_POST["num"];
$type           = $_POST["type"];
$ex_num         = $_POST["exNum"];
$site           = $_POST["site"];


$product = Mage::getModel('catalog/product')->load($entity_id);
$last_print_time = $product->getAttributeText('last_print_time');
$mat_name =  $product->getMatName();
$materiallxxxx =  $product->getName();
$product_type = $product->getAttributeText('product_type');
$pipe_diameter =  $product->getAttributeText('pipe');

$basl = round(microtime(true) * 1000);

Mage::log("0--".round(microtime(true) * 1000),null,"time.txt");


       function get_client_ip() 
       {
              $ipaddress = '';
              if (getenv('HTTP_CLIENT_IP'))
                  $ipaddress = getenv('HTTP_CLIENT_IP');
              elseif(getenv('HTTP_X_FORWARDED_FOR'))
                  $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
              elseif(getenv('HTTP_X_FORWARDED'))
                  $ipaddress = getenv('HTTP_X_FORWARDED');
              else if(getenv('HTTP_FORWARDED_FOR'))
                  $ipaddress = getenv('HTTP_FORWARDED_FOR');
              else if(getenv('HTTP_FORWARDED'))
                  $ipaddress = getenv('HTTP_FORWARDED');
              else if(getenv('REMOTE_ADDR'))
                  $ipaddress = getenv('REMOTE_ADDR');
              else
                  $ipaddress = 'UNKNOWN';

              return $ipaddress;  
       }


  $ip = get_client_ip();
  $ip = str_replace(".","_",$ip);
  $dmn = str_replace(".","_",$site);
  $dt = date("Y_m_d_h_i_sa");
  $rnd = rand(1000,10000);
  



if ($site == 'snellermedia.nl')
{
  $customer_id = $dmn."_".$ip."_".$dt."_".$rnd;
}
if ($site == 'snell1.ttrepro.nl')
{
  $customer_id = $dmn."_".$ip."_".$dt."_".$rnd;
}
if ($site == 'ttreprotop.nl')
{
  $customer_id = $dmn."_".$ip."_".$dt."_".$rnd;
}

Mage::log($customer_id,null,"x0.txt");

$num = rand(10,999999);
include ("remove_customer_old_calculation.php");
Mage::log("1--".round(microtime(true) * 1000),null,"time.txt");



include ("fill_calculate2.php");
Mage::log("2--".round(microtime(true) * 1000),null,"time.txt");



include ("set__code_str.php");
Mage::log("3--".round(microtime(true) * 1000),null,"time.txt");

include ("remove_unnecessary_fields.php");
Mage::log("4--".round(microtime(true) * 1000),null,"time.txt");



include ("set_material_name.php");
Mage::log("5--".round(microtime(true) * 1000),null,"time.txt");



include ("set_customer_group.php");
Mage::log("6--".round(microtime(true) * 1000),null,"time.txt");




include ("fill_price_calculation.php");
Mage::log("7--".round(microtime(true) * 1000),null,"time.txt");



include ("fill_price_calculation_three_mode.php");
Mage::log("8--".round(microtime(true) * 1000),null,"time.txt");




include ("set_width.php");
Mage::log("9--".round(microtime(true) * 1000),null,"time.txt");




include ("set_length.php");
Mage::log("10--".round(microtime(true) * 1000),null,"time.txt");



include ("set_formaat.php");
Mage::log("11--".round(microtime(true) * 1000),null,"time.txt");



include ("set_three_mode_nodes.php");
Mage::log("12--".round(microtime(true) * 1000),null,"time.txt");


include ("sethes_frameprice.php");
Mage::log("13--".round(microtime(true) * 1000),null,"time.txt");


include ("sethes_m2price.php");
Mage::log("14--".round(microtime(true) * 1000),null,"time.txt");


  
  include ("sethes_three_mode.php");
Mage::log("15--".round(microtime(true) * 1000),null,"time.txt");



include ("set_metrekare2v_price.php");
Mage::log("16--".round(microtime(true) * 1000),null,"time.txt");

include ("sethes_holeprice.php");
Mage::log("17--".round(microtime(true) * 1000),null,"time.txt");


include ("sethes_mtulprice.php");
Mage::log("18--".round(microtime(true) * 1000),null,"time.txt");



include ("sethes_acs.php");
Mage::log("19--".round(microtime(true) * 1000),null,"time.txt");




include ("set_system_text.php");
Mage::log("20--".round(microtime(true) * 1000),null,"time.txt");


include ("sethes_system2_price.php");
Mage::log("21--".round(microtime(true) * 1000),null,"time.txt");


include ("sethes_qtyprice.php");
Mage::log("22--".round(microtime(true) * 1000),null,"time.txt");



include ("setresult_days.php");
Mage::log("23--".round(microtime(true) * 1000),null,"time.txt");



include ("setresult_days2.php");
Mage::log("24--".round(microtime(true) * 1000),null,"time.txt");



include ("setresult_prices.php");
Mage::log("25--".round(microtime(true) * 1000),null,"time.txt");



include ("setresult_dates.php");
Mage::log("26--".round(microtime(true) * 1000),null,"time.txt");



include ("result.php");
Mage::log("27--".round(microtime(true) * 1000),null,"time.txt");




?>
