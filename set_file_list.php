<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/connection_local.php");
include("code/productionprocess/fetch.php");

$increment_id = "2023008672";
$quote_id_srg = "select quote_id from sales_order where increment_id = ?";
$quote_id = fetchOne_s($mysqli,$quote_id_srg,$increment_id,"quote_id");

echo "quote_id :".$quote_id.PHP_EOL;

$quote_item_ids = fetchCol_s($mysqli,"select item_id from quote_item where quote_id = ?",$quote_id,"item_id");

foreach ($quote_item_ids as $quote_item_id)
{
    $file_srg = "SELECT * FROM infogratic_uploadfilelist WHERE quote_id = ?";
    $res = fetchAll_s($mysqli,$file_srg,$quote_item_id);
    

    
    echo count($res).PHP_EOL;
    if (count($res) > 0)
    {
        foreach ($res as $res1)
        {
            $id         = $res1["id"];
            $file_link  = $res1["file_link"];
            
            if (strlen($file_link) > 4)
            {
                $update_srg = "update infogratic_uploadfilelist set order_id2 = ?, status = 1,waitingforfile = 1 where id = ?";
                insert_query_ss($mysqli,$update_srg,$increment_id,$id);
                
            }
            else
            {
                $update_srg = "update infogratic_uploadfilelist set order_id2 = ?, status = 1,checkforfile = 1 where id = ?";
                insert_query_ss($mysqli,$update_srg,$increment_id,$id);
            }
            
        }
        
        
        
        
    }
    else
    {
        $qty_srg = "select qty from quote_item where item_id = ".$quote_item_id;
        $qty = (int)fetchOne($mysqli,$qty_srg);
        
        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,order_id2,status,checkforfile,file_qty) values ('".$quote_item_id."','".$increment_id."',1,1,".$qty.")";
        echo $insert_srg;
        $mysqli->query($insert_srg);
    }
    
}



//set file_name 
$item_ids = fetchCol_s($mysqli,"SELECT DISTINCT(quote_id) as dist FROM infogratic_uploadfilelist WHERE order_id2 = ?",$increment_id,"dist");
foreach ($item_ids as $item_id)
{
    
    $dubbelzijdig = (int)fetchOne($mysqli,"SELECT COUNT(item_id) FROM sales_order_item where quote_item_id = ".$item_id." AND product_options2 LIKE '%dubbelzijdig%'");
    if ($dubbelzijdig == 0)
    {
        $snc = fetchAll_s($mysqli,"select * from infogratic_uploadfilelist where quote_id = ?",$item_id);
        for ($a = 0;$a < count($snc);$a++)
        {
            $active_file = $snc[$a];
            $_id = $active_file["id"];
            
            $new_file_name = $increment_id."_".($a + 1)."_____".count($snc)."___ttr".$item_id;
            echo $new_file_name;
            
            $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
            $mysqli->query($update_srg);
        }
    }
    else
    {
        $type_qtys = fetchCol_s($mysqli,"select type_qty from infogratic_uploadfilelist where quote_id = ?",$item_id,"type_qty");
        foreach ($type_qtys as $type_qty)
        {
            $srg = "select count(type_qty) from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty;
            $count_type_qty = (int)fetchOne($mysqli,$srg);
            
            for ($i = 0;$i < $count_type_qty;$i++)
            {
                $_id = "select id from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty." limit ".$i.",1";
                
                $new_file_name = $increment_id."_".($i + 1)."-".$count_type_qty."_".$type_qty."___ttr".$item_id;
                
                $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
                $mysqli->query($update_srg);
            }
            
        }
        
    }

    
    
    
}







?>