<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

date_default_timezone_set('Europe/Amsterdam');
$tar = date("Y-m-d");
$holidays = $readConnection->fetchOne("SELECT content FROM cms_block WHERE identifier = 'holiday2'");
$holidays = explode(",",$holidays);

$dt = get_dt($tar,18,$holidays);
var_dump($dt);


function get_dt($tar,$num,$holidays)
{
    date_default_timezone_set('Europe/Amsterdam');
    $sat = date("Hi");
 
    $arr = [];
    $start = 0;
    for ($i= $start;$i < 60;$i++)
    {
        $new_arr = [];
    
        $stop_date = date('Y-m-d', strtotime($tar . ' +'.$i.' day'));
        $dayofweek = date('w', strtotime($stop_date));
        $new_arr["dt"] = $stop_date;
        $new_arr["day"] = $dayofweek;
        if ($dayofweek !== "0" && $dayofweek !== "6")
        {
            if (!in_array($stop_date,$holidays))
            {
                $arr[] = $new_arr;
            }
        }
    }
    if ($sat > 1600){
        $num = $num + 1;
    }
 
   return $arr[$num];
}

?>