<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

exec("rm *.xlsx");

require_once(Mage::getBaseDir()."/xls/xlsx_writer_class.php");

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$file_1_name = date("h_i_s")."_file1.xlsx";
$file_2_name = date("h_i_s")."_file2.xlsx";
$file_3_name = date("h_i_s")."_frame.xlsx";

include("remove_duplicates.php");

include("xls1.php");
include("xls2.php");
include("xls3.php");

$arr = [];

$arr["file1"] = $file_1_name;
$arr["file2"] = $file_2_name;
$arr["file3"] = $file_3_name;

echo json_encode($arr);

?>