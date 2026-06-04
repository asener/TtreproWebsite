<?php
/*
 * jQuery File Upload Plugin PHP Example
 * https://github.com/blueimp/jQuery-File-Upload
 *
 * Copyright 2010, Sebastian Tschan
 * https://blueimp.net
 *
 * Licensed under the MIT license:
 * https://opensource.org/licenses/MIT
 */

error_reporting(E_ALL | E_STRICT);

global $sip;
global $qid;

$sip = $_GET["sip"];
$qid = $_GET["qid"];
//$file = $_GET["file"];




$server_path = $_SERVER["DOCUMENT_ROOT"];
require_once($server_path.'/app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

if ($file){
	Mage::log($sip,null,"fill.txt");
	Mage::log($qid,null,"fill.txt");
	Mage::log($file,null,"fill.txt");
}





require('UploadHandler.php');
$upload_handler = new UploadHandler();
