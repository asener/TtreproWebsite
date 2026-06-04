<?php




$cart_id = $_POST["id"];
$site    = $_POST["site"];




require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

  Mage::log($cart_id,null,"cart_1.txt");

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

 Mage::log("0",null,"ca1.txt");

include("remove_old_item_ids.php");
Mage::log("1",null,"ca1.txt");

include("add_cart_options.php");
Mage::log("2",null,"ca1.txt");

include("set_code_str.php");
Mage::log("3",null,"ca1.txt");

include("set_value_str.php");
Mage::log("4",null,"ca1.txt");




include("remove_unnessary_field.php");
Mage::log("5",null,"ca1.txt");

include("fill_ttreprocart.php");
Mage::log("6",null,"ca1.txt");

include("set_ttreprocart_width.php");
Mage::log("7",null,"ca1.txt");


include("set_ttreprocart_length.php");
Mage::log("8",null,"ca1.txt");

include("set_ttreprocart_formaat.php");
Mage::log("9",null,"ca1.txt");

include("set_ttreprocart_atr2.php");
Mage::log("10",null,"ca1.txt");

include("set_ttreprocart_customer_id_group.php");
Mage::log("11",null,"ca1.txt");

include("sethes_three_mode.php");
Mage::log("12",null,"ca1.txt");

include("sethes_frameprice.php");
Mage::log("120",null,"ca1.txt");

include("sethes_m2price.php");
Mage::log("13",null,"ca1.txt");

include("sethes_holeprice.php");
Mage::log("14",null,"ca1.txt");



include("sethes_mtulprice.php");
Mage::log("15",null,"ca1.txt");

include("sethes_metrekare2v_price.php");
Mage::log("16",null,"ca1.txt");

include("sethes_acs.php");
Mage::log("17",null,"ca1.txt");

include("sethes_system2_price.php");
Mage::log("18",null,"ca1.txt");

include("sethes_qtyprice.php");
Mage::log("19",null,"ca1.txt");


include("set_result.php");
Mage::log("20",null,"ca1.txt");









?>