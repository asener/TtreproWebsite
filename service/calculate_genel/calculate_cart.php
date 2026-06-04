<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


Mage::log($_POST["json"],null,"pp1.txt");

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');



$domain = Mage::getBaseUrl();
$domain = str_replace("https://","",$domain);
$domain = str_replace("http://","",$domain);
$domain = str_replace("/","",$domain);


Mage::log($domain,null,"dmn.txt");



$json           = $_POST["json"];
$entity_id      = $_POST["productId"];
$customer_id    = $_POST["customerId"];
$customer_email = $_POST["customerEmail"];
$numm           = $_POST["num"];
$type           = $_POST["type"];
$ex_num         = $_POST["exNum"];
$site           = $_POST["site"];

 Mage::log($_POST,null,"dmn1.txt");

  $ip = $_SERVER['HTTP_CLIENT_IP'] ? $_SERVER['HTTP_CLIENT_IP'] : ($_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);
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




Mage::log($_POST,null,"post.txt");

Mage::log($ex_num,null,"ppc.txt");

$num = rand(10,999999);
Mage::log("0",null,"ppa.txt");
include ("remove_customer_old_calculation.php");
Mage::log("0-",null,"ppa.txt");
include ("fill_calculate2.php");
Mage::log("0--",null,"ppa.txt");

include ("set__code_str.php");
Mage::log("0---",null,"ppa.txt");

include ("remove_unnecessary_fields.php");
Mage::log("1",null,"ppa.txt");

include ("set_material_name.php");
Mage::log("2",null,"ppa.txt");

include ("set_customer_group.php");
Mage::log("3",null,"ppa.txt");

include ("fill_price_calculation.php");
Mage::log("4",null,"ppa.txt");

include ("fill_price_calculation_three_mode.php");

include ("set_width.php");
Mage::log("5",null,"ppa.txt");

include ("set_length.php");
Mage::log("6",null,"ppa.txt");

include ("set_formaat.php");
Mage::log("7",null,"ppa.txt");

include ("set_three_mode_nodes.php");
Mage::log("70",null,"ppa.txt");

include ("sethes_frameprice.php");
Mage::log("700",null,"ppa.txt");

include ("sethes_m2price.php");
Mage::log("8",null,"ppa.txt");
  
  include ("sethes_three_mode.php");
Mage::log("80",null,"ppa.txt");

include ("set_metrekare2v_price.php");
Mage::log("800",null,"ppa.txt");

include ("sethes_holeprice.php");
Mage::log("8000",null,"ppa.txt");


include ("sethes_mtulprice.php");
Mage::log("9",null,"ppa.txt");

include ("sethes_acs.php");
Mage::log("10",null,"ppa.txt");

include ("set_system_text.php");
Mage::log("11",null,"ppa.txt");

include ("sethes_system2_price.php");
Mage::log("12",null,"ppa.txt");
include ("sethes_qtyprice.php");



include ("setresult_days.php");
Mage::log("13",null,"ppa.txt");

include ("setresult_days2.php");
Mage::log("14",null,"ppa.txt");

include ("setresult_prices.php");
Mage::log("15",null,"ppa.txt");

include ("setresult_dates.php");
Mage::log("16",null,"ppa.txt");

include ("result.php");
Mage::log("17",null,"ppa.txt");




?>
