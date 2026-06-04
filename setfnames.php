<?php
//include("code/productionprocess/connection.php");
//include("code/productionprocess/fetch.php");

echo "setfnames";
$srg = "select distinct(order_id2) as order_id2 from infogratic_uploadfilelist where (fname = '0' or fname = '|0') and  order_id2 like '2025%'";
$result = fetchCol($mysqlitt,$srg,"order_id2");

if (count($result) > 0)
{
    foreach ($result as $increment_id2)     
    {
        //
        //set file_name 
        $item_ids = fetchCol_s($mysqlitt,"SELECT DISTINCT(quote_id) as dist FROM infogratic_uploadfilelist WHERE order_id2 = ?",$increment_id2,"dist");
        foreach ($item_ids as $item_id)
        {
            
            $dubbelzijdig = (int)fetchOne($mysqlitt,"SELECT COUNT(item_id) FROM sales_order_item where quote_item_id = ".$item_id." AND product_options2 LIKE '%dubbelzijdig%'");
            if ($dubbelzijdig == 0)
            {
                $snc = fetchAll_s($mysqlitt,"select * from infogratic_uploadfilelist where quote_id = ?",$item_id);
                for ($a = 0;$a < count($snc);$a++)
                {
                    $active_file = $snc[$a];
                    $_id = $active_file["id"];
                    
                    $new_file_name = $increment_id2."_".($a + 1)."_____".count($snc)."___ttr".$item_id;
                    echo $new_file_name.PHP_EOL;
                    
                    $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
                    echo $update_srg.PHP_EOL;
                    $mysqlitt->query($update_srg);
                }
            }
            else
            {
                $type_qtys = fetchCol_s($mysqlitt,"select type_qty from infogratic_uploadfilelist where quote_id = ?",$item_id,"type_qty");
                
                
                foreach ($type_qtys as $type_qty)
                {
                    $srg = "select count(type_qty) from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty;
                    $count_type_qty = (int)fetchOne($mysqlitt,$srg);
                    
                    for ($i = 0;$i < $count_type_qty;$i++)
                    {
                        $_id_srg = "select id from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty." limit ".$i.",1";
                        
                        $_id = fetchOne($mysqlitt,$_id_srg);
                        
                        $new_file_name = $increment_id2."_".($i + 1)."-".$count_type_qty."_".$type_qty."___ttr".$item_id;
                        
                        $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
                        echo $update_srg.PHP_EOL;
                        $mysqlitt->query($update_srg);
                    }
                    
                }
                
            }
        }
        //
    }
}



//set file_name 
$item_ids = fetchCol_s($mysqlitt,"SELECT DISTINCT(quote_id) as dist FROM infogratic_uploadfilelist WHERE order_id2 = ?",$increment_id2,"dist");
foreach ($item_ids as $item_id)
{
    
    $dubbelzijdig = (int)fetchOne($mysqlitt,"SELECT COUNT(item_id) FROM sales_order_item where quote_item_id = ".$item_id." AND product_options2 LIKE '%dubbelzijdig%'");
    if ($dubbelzijdig == 0)
    {
        $snc = fetchAll_s($mysqlitt,"select * from infogratic_uploadfilelist where quote_id = ?",$item_id);
        for ($a = 0;$a < count($snc);$a++)
        {
            $active_file = $snc[$a];
            $_id = $active_file["id"];
            
            $new_file_name = $increment_id2."_".($a + 1)."_____".count($snc)."___ttr".$item_id;
            echo $new_file_name.PHP_EOL;
            
            $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
            echo $update_srg.PHP_EOL;
            $mysqlitt->query($update_srg);
        }
    }
    else
    {
        $type_qtys = fetchCol_s($mysqlitt,"select type_qty from infogratic_uploadfilelist where quote_id = ?",$item_id,"type_qty");
        
        
        foreach ($type_qtys as $type_qty)
        {
            $srg = "select count(type_qty) from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty;
            $count_type_qty = (int)fetchOne($mysqlitt,$srg);
            
            for ($i = 0;$i < $count_type_qty;$i++)
            {
                $_id_srg = "select id from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty." limit ".$i.",1";
                
                $_id = fetchOne($mysqlitt,$_id_srg);
                
                $new_file_name = $increment_id2."_".($i + 1)."-".$count_type_qty."_".$type_qty."___ttr".$item_id;
                
                $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
                echo $update_srg.PHP_EOL;
                $mysqlitt->query($update_srg);
            }
            
        }
        
    }
}


?>