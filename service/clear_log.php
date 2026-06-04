<?php
    $link = $_SERVER["DOCUMENT_ROOT"];
    $file_loc1 = $link."var/log/amfpccrawler_debug_url_content.log";
    unlink($file_loc1);
    
    $file_loc2 = $link."var/log/amfpccrawler_debug.log";
    unlink($file_loc2);


?>