<?php 


header('X-Frame-Options: SAMEORIGIN');


    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
      
	  $oi = $_POST['oi'];
		$di = $_POST['di'];
    $ti = $_POST['ti'];

		$resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
		$writeConnection = $resource->getConnection('core_write');


			$srg2 = "insert into infogratic_uploadfilelist (quote_id,file_link,uzanti1) values (:qu,:de,:uz)";
			$binds = array(
						'qu'	=>	$qu,
						'de'	=>	$de,
            'uz'  =>  $uz
		);
			$writeConnection->query($srg2,$binds);

?>