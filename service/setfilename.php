<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$srg = "SELECT t1.id,t1.quote_id,t2.qty_ordered,t2.order_id FROM infogratic_uploadfilelist as t1 
left join sales_flat_order_item as t2
on t2.quote_item_id = t1.quote_id
where t1.file_qty = 0 and t1.order_id2 like '202%';";

$result = $readConnection->fetchAll($srg);
if (count($result) > 0)
{
	foreach ($result as $res)
	{
		$_id 	= $res["id"];
		$_qty 	= (int)$res["qty_ordered"];
		$update_srg = "update infogratic_uploadfilelist set file_qty = ".$_qty." where id = ".$_id;
		$writeConnection->query($update_srg);
	}
}


                    $packs = $readConnection->fetchCol("SELECT DISTINCT(order_id2) FROM infogratic_uploadfilelist WHERE  (fname IS NULL or fname = 0) and order_id2 > 0 and cancel = 0 and order_id2 like '2021%'");
                    if (count($packs) > 0)
                    {

                      foreach ($packs as $pack)
                      {
                          $pack_srg = "SELECT id  FROM infogratic_uploadfilelist WHERE order_id2 = '".$pack."'";
                          $picks = $readConnection->fetchCol($pack_srg);



                          $i = 1;
                          foreach ($picks as $pick){
                            $file_name = $pack."_1___".$i;
                            
                            $d_fname_count = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$file_name."'");
                            
                            if ($d_fname_count == 0)
                            {
                                $update_srg =   "update infogratic_uploadfilelist set fname = '".$file_name."' where id = ".$pick;
                                $writeConnection->query($update_srg);
                            }
                            else
                            {
                                $file_name = $file_name.$d_fname_count;
                                $update_srg =   "update infogratic_uploadfilelist set fname = '".$file_name."' where id = ".$pick;
                                $writeConnection->query($update_srg);
                            }
                            

                            $i++;
                          }




                      }
                    }


?>