<?php
include("connection.php");
include("fetch.php");

$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");


$srg = "select * from infogratic_uploadfilelist";
$result = fetchAll($mysqlitt,$srg);


foreach ($result as $res)
{
    //nocreditlimit ***
    //pendingpayment ***
    //customerdidntupload ****
    //wewilldesign ***
    //waitingforfile ***
    //fileisnotgood ****
    //checkforfile ***
    //printed ****
    //confection ***
    //packaging ***
    //delivery ***
    //deliveredtologistic ***
    //completed ***
    //cancel ***
    //return ***
    //file_qty ***
    //fname ***
    //file_link ***
    //thumbnail_file_link ***
    //download_file_link ***
    //download_thumbnail_file_link ***
    //local_link ***
    //download_local_link
    
    
    $nocreditlimit                  = $res["nocreditlimit"];
    $pendingpayment                 = $res["pendingpayment"];
    $customerdidntupload            = $res["customerdidntupload"];
    $wewilldesign                   = $res["wewilldesign"];
    $waitingforfile                 = $res["waitingforfile"];
    $fileisnotgood                  = $res["fileisnotgood"];
    $checkforfile                   = $res["checkforfile"];
    $printed                        = $res["printed"];
    $confection                     = $res["confection"];
    $packaging                      = $res["packaging"];
    $delivery                       = $res["delivery"];
    $deliveredtologistic            = $res["deliveredtologistic"];
    $completed                      = $res["completed"];
    $cancel                         = $res["cancel"];
    $return                         = $res["return"];
    $file_qty                       = $res["file_qty"];
    $fname                          = $res["fname"];
    $file_link                      = $res["file_link"];
    $thumbnail_file_link            = $res["thumbnail_file_link"];
    $download_file_link             = $res["download_file_link"];
    $download_thumbnail_file_link   = $res["download_thumbnail_link"];
    $local_link                     = $res["local_link"];
    $download_local_link            = $res["download_local_link"];
    $id                             = $res["id"];
    $productionbona_printed         = $res["productionbona_printed"];
    $file_downloaded                = $res["file_downloaded"];
    
    $update_srg = "update infogratic_uploadfilelist 
                            set nocreditlimit = '".$nocreditlimit."',
                                pendingpayment = '".$pendingpayment."',
                                customerdidntupload = '".$customerdidntupload."',
                                wewilldesign = '".$wewilldesign."',
                                waitingforfile = '".$waitingforfile."',
                                fileisnotgood = '".$fileisnotgood."',
                                checkforfile = '".$checkforfile."',
                                printed = '".$printed."',
                                confection = '".$confection."',
                                packaging = '".$packaging."',
                                delivery = '".$delivery."',
                                deliveredtologistic = '".$deliveredtologistic."',
                                completed = '".$completed."',
                                cancel = '".$cancel."',
                                `return` = '".$return."',
                                file_qty = '".$file_qty."',
                                fname = '".$fname."',
                                file_link = '".$file_link."',
                                thumbnail_file_link = '".$thumbnail_file_link."',
                                download_file_link = '".$download_file_link."',
                                download_thumbnail_link = '".$download_thumbnail_file_link."',
                                local_link = '".$local_link."',
                                download_local_link = '".$download_local_link."',
                                productionbona_printed = '".$productionbona_printed."',
                                file_downloaded = '".$file_downloaded."'
                                
                                
                                
    where tt_id = ".$id;
    
    echo $update_srg.PHP_EOL;
    $mysqli->query($update_srg);
    
    usleep(10);
    //exit;
    
}

?>