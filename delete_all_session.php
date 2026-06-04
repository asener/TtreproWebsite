<?php
$files1 = scandir("/www/wwwroot/ttrepro.nl/var/session");
foreach ($files1 as $f)
{
    if (strlen($f) > 2)
    {
       $file_loc = "/www/wwwroot/ttrepro.nl/var/session/".$f;
       if (file_exists($file_loc))
       {
           unlink($file_loc);
            echo $f.PHP_EOL;
       }
       else
       {
           echo "yok".PHP_EOL;
       }
        
    }
}
?>