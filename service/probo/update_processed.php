<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');


  $srg = "select * from probo_hie  as t1
where t1.product_name = 'spandoek' and t1.level = 9 and t1.processed = 0 and t1.son = 0";

$result = $readConnection->fetchAll($srg);

if (count($result) > 0)
{
  foreach ($result as $res)
  {
    $id = $res["id"];
    
    $child_count_srg = "select count(id) from probo_hie where parent_id = ".$id;
    $child_count = (int)$readConnection->fetchOne($child_count_srg);
    
    if ($child_count > 0)
    {
        $update_srg = "update probo_hie set processed = 1 where id = ".$id;
        $writeConnection->query($update_srg);
    }
    
  }
}

?>