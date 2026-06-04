<?php
//exit;
echo "calisiyor";
	
	include("../code/productionprocess/connection.php");
    include("../code/productionprocess/fetch.php");
 
 
 
    $sel_srg = "select id,fname from  infogratic_uploadfilelist where LENGTH(file_link) > 0 and (download_file_link is NULL  or download_file_link = '')  and (checkforfile = 1 or printed = 1 or confection = 1)";
    $result = fetchAll($mysqli,$sel_srg);
    
    if (count($result)  > 0)
    {
        foreach ($result as $res)
        {
            $__id    = $res["id"];
            $__fname = $res["fname"];
            
            $action_srg = "select download_file_link,download_thumbnail_link from uploadfilelist_action where fname = '".$__fname."' and LENGTH(download_file_link) > 0  order by id desc limit 1";
            $actions = fetchAll($mysqli,$action_srg);
            if (count($actions) > 0)
            {
                $action = $actions[0];
                
                $___download_file_link = $action["download_file_link"];
                $___download_thumbnail_link = $action["download_thumbnail_link"];
                
        
                
                $update_srg2 = "update infogratic_uploadfilelist set productionbona_printed = 0 where print_time is NULL and  id = ".$__id;
                $mysqli->query($update_srg2);
                
            }
            else
            {
                $update_srg = "update infogratic_uploadfilelist set waitingforfile = 1,checkforfile = 0,printed = 0 , confection = 0 where id = ".$__id;
                echo $update_srg;
                $mysqli->query($update_srg);
            }
        }
    }
    
    
    //$mysqli->query($update_srg);   
    
    $update_srg = "update  infogratic_uploadfilelist 
                        SET `status` = 1,checkforfile = 1
                    WHERE productionbona_printed = 0 AND (cancel = 0 AND completed = 0 AND waitingforfile = 0 AND checkforfile = 0 AND printed = 0) AND order_id2 > 0 AND (file_link IS NULL OR file_link = '');";
                    
    $mysqli->query($update_srg);                
    
    $srg = "SELECT id FROM infogratic_uploadfilelist WHERE (checkforfile = 1 OR packaging = 1) AND productionbona_printed = 0 LIMIT 1";
    
    $srg = "SELECT id FROM infogratic_uploadfilelist WHERE productionbona_printed = 0 AND order_id2 > 0 AND cancel = 0 AND completed = 0 AND (printed = 1 or confection = 1 or packaging = 1 or delivery = 1 OR deliveredtologistic = 1 or checkforfile = 1) and ((LENGTH(file_link) > 0 and LENGTH(download_file_link) > 0) or ((LENGTH(file_link) = 0 or file_link is NULL) and (LENGTH(download_file_link) = 0 or download_file_link is NULL)))";
    
	$snc = fetchCol($mysqli,$srg,"id");

    foreach ($snc as $sn)
    {
        echo $sn;
		$link = "http://websocket.ttrepro.nl/code/orderinfo/post.php";
	    $post_data = "is=print_productbona&oid=".$sn;
	    $snc2 = post_data($link,$post_data);
	    echo $snc2;
	    sleep(10);
    }

	/*if (strlen($snc) > 0)
	{

        echo $snc;
		$link = "http://websocket.ttrepro.nl/code/orderinfo/post.php";
	    $post_data = "is=print_productbona&oid=".$snc;
	    $snc2 = post_data($link,$post_data);
	    echo $snc2;
	    
	}*/



?>