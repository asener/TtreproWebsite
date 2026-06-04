<?php

    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
      
	  $qu = $_POST['qu'];
		$de = $_POST['de'];
    $uz = $_POST['uz'];

		$resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
		$writeConnection = $resource->getConnection('core_write');

		$srg = "select count(quote_id) from  infogratic_uploadfilelist where quote_id = ".$qu;
		$rec_count = $readConnection->fetchOne($srg);

		if ($rec_count == 0){
			$srg2 = "insert into infogratic_uploadfilelist (quote_id,file_link,uzanti1) values (:qu,:de,:uz)";
			$binds = array(
						'qu'	=>	$qu,
						'de'	=>	$de,
            'uz'  =>  $uz
		);
			$writeConnection->query($srg2,$binds);
		}
		else{
			$srg2 = "update infogratic_uploadfilelist set file_link = :de,uzanti1= :uz where quote_id = :qu";

						$binds = array(
						'qu'	=>	$qu,
						'de'	=>	$de,
            'uz'  =>  $uz
		);
			$writeConnection->query($srg2,$binds);
		}


?>