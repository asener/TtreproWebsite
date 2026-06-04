<?php

$customer_id = $_POST["cid"];
$ip = $_POST["ip"];
   

$files1 = scandir("var/session");
foreach ($files1 as $f)
{
    
    
    $file_data = file_get_contents("var/session/".$f);
    
    $srch0 = '"remote_addr";s:'.strlen($ip).':"'.$ip.'"';
    if (strpos($file_data,$srch0) !== false)
    {
        echo $f.PHP_EOL;
        //unlink("var/session/".$f);
    }
    
    $customer_id_length = strlen($customer_id);
    
    $srch = '"customer_id";s:'.$customer_id_length.':"'.$customer_id.'"';
    if (strpos($file_data,$srch) !== false)
    {
        echo $f.PHP_EOL;
        //unlink("var/session/".$f);
    }
    
    
 
  
}




?>