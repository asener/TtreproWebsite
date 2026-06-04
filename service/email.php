<?php

  require_once('../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

  file_get_contents("https://dev.ttrepro.nl/emailsend/index/emailsend");

?>