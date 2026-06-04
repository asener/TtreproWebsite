<?php
$total = $readConnection->fetchOne("SELECT SUM(m2price + mtulprice + acsprice + systemprice + qtyprice + frameprice) as total FROM ttrepro_calcart WHERE cart_id = ".$cart_id);
echo "<h1>Total ".$total." euro</h1>";



?>