<?php


$op =  new mysqli("195.201.203.24","op","2jdxh85k67DNafmF","op");;

function get_big_name($mysqli,$table_id)
{
    $srg = "select product_type_big from product_type_file_assign where id = '".$table_id."' and typee = 'normal'";
    file_put_contents("op.txt",$srg.PHP_EOL,FILE_APPEND);
    
    $table_name = fetchOne($mysqli,$srg);
    
    file_put_contents("op.txt","snc : ".$table_name.PHP_EOL,FILE_APPEND);
    return $table_name;
}

function get_table_name($mysqli,$bigpname)
{
    $srg = "select table_name from product_type_file_assign where product_type_big = '".$bigpname."' and typee = 'normal'";
    echo  $srg.PHP_EOL;
    $table_name = fetchOne($mysqli,$srg);
    return $table_name;
}

include("connection.php");
include("fetch.php");
  
$cart_id    = $_POST["c"];
//$cart_id = 2074;
//$cart_id = 66839;

file_put_contents("c1.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
//exit;


try {
    
 
   $srg = "select item_id,product_id from quote_item as t1 where t1.quote_id  = ? and (t1.pt is NULL or t1.pt = '')";
    $result = fetchAll_s($mysqli,$srg,$cart_id);
    
    foreach ($result as $res)
    {
        $item_id    = $res["item_id"];
        $product_id = $res["product_id"];
        
        
        $producttype =  fetchOne_s($mysqli,"SELECT (SELECT value FROM eav_attribute_option_value WHERE option_id = t1.value ) as pr FROM catalog_product_entity_int AS t1 
        WHERE t1.entity_id = ? AND t1.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'producttype')",$product_id,"pr");
        
        $producttype = strtoupper($producttype);
        $producttype = str_replace(" ","",$producttype);
        $producttype = str_replace("-","",$producttype);
        $producttype = str_replace("(","",$producttype);
        $producttype = str_replace(")","",$producttype);
        $producttype = str_replace(")","",$producttype);
        $producttype = str_replace(",","",$producttype);
        $producttype = str_replace("/","",$producttype);
        $producttype = str_replace("+","",$producttype);
        $producttype = str_replace(",","",$producttype);
        $producttype = str_replace(".","",$producttype);
        $producttype = trim($producttype);
        
        $update_srg = "update quote_item set pt = ? where item_id = ?";
        insert_query_ss($mysqli,$update_srg,$producttype,$item_id);
    }
    

    
    
    
    
    
    

//add_acs_to_cart($mysqli,$cart_id);

$items_srg = "select t1.item_id,t1.pt,t2.value as p_options from quote_item as t1
                left join quote_item_option as t2
                on t1.item_id = t2.item_id



where t1.quote_id = ? and t2.code = 'info_buyRequest' and t2.value like '%options%'";


$items = fetchAll_s($mysqli,$items_srg,$cart_id);





$forbidden_array = ["product","pname","amount","qty","day","leverdatum","item"];

if (count($items) > 0)
{
    foreach ($items as $item)
    {
        
        $p_options = $item["p_options"];
        $item_id = $item["item_id"];
        


        

        if (strpos($p_options,"revizegerekli"))
        {
            
            $p_options_array = json_decode($p_options,true);
            if (array_key_exists("options",$p_options_array))
            {
                $new_array = [];
                
               
                
                
                $p_options_arr = $p_options_array["options"];
                
                $pt = "";
                
                foreach ($p_options_arr as $p_options_a)
                {
                    
                    
                    $_label = $p_options_a["label"];
                    $_value = $p_options_a["value"];
                    
                    $_label = str_replace("'","",$_label);
                    
                     if (strpos($_label,"P"))
                        {
                            $bol = explode("P",$_label);
                            $bol_0 = $bol[0];
                            $bol_1 = $bol[1];
                            
                            $pt = get_big_name($op,$bol_0);
                      }
                }
                
                
                
                foreach ($p_options_arr as $p_options_a)
                {
                    echo json_encode($p_options_a).PHP_EOL;
                    
                    $_label = $p_options_a["label"];
                    $_value = $p_options_a["value"];
                    
                    $_label = str_replace("'","",$_label);
                   
                    if (!in_array($_label,$forbidden_array))
                    {
                        
                        if (strpos($_label,"P"))
                        {
                            $bol = explode("P",$_label);
                            $bol_0 = $bol[0];
                            $bol_1 = $bol[1];
                            
                        
                            
                            
                            
                            
                            $update_srg = "update quote_item set pt = '".$pt."' where item_id = ".$item_id;
                            $mysqli->query($update_srg);
                            
                            $table_name = get_table_name($op,$pt);
                            
                            $option_title_srg = "select title from ".$table_name." where id = ".$bol_1;
                            echo $option_title_srg.PHP_EOL;
                            
                            file_put_contents("op.txt",$option_title_srg.PHP_EOL,FILE_APPEND);
                            
                            
                            
                            $option_title = fetchOne($op,$option_title_srg);
                            
                            echo $option_title.PHP_EOL;
                            
                            
                            $option_name_srg = "select name from ".$table_name." where id = ".$bol_1;
                            $option_name = fetchOne($op,$option_name_srg);
                            
                            if (strlen($_value) > 0)
                            {
                                $option_name =  $option_name." : ".$_value;
                            }
                            
                             echo $option_name.PHP_EOL;
                            
                            if (strpos($_label,")") == false)
                            {
                            
                                $new_arr = [];
                                $new_arr["atr"] = $_label;
                                $new_arr["atr_def"] = $option_title;
                                $new_arr["atr_val"] = $option_name;
                                
                             
                                
                                $new_array[] = $new_arr;
                            }
                            
                            
                            
                        }
                        else
                        {
                            if (strpos($_label,")") == false)
                            {
                            
                                $new_arr = [];
                                $new_arr["atr"] = $_label;
                                
                                
                                if ($_label == "width")
                                {
                                    $_label = "Breedte";
                                }
                                if ($_label == "height")
                                {
                                    $_label = "Hoogte";
                                }
                                
                                if ($_label == "durum")
                                {
                                    $_value = "success";
                                }
                                
                                //$new_arr["atr"] = $_label;
                                $new_arr["atr_def"] = $_label;
                                $new_arr["atr_val"] = $_value;
                              
                                
                                $new_array[] = $new_arr;
                            }
                        }
                    } 
                    
                }
                
                $op_array = [];
                $op_array["options"] = $new_array;
                
                $optext = json_encode($op_array);
                $optext = str_replace("xrevizex",$item_id,$optext);
                
                
                $update_srg = "update quote_item_option set value = '".$optext."' where item_id = ".$item_id." and code = 'info_buyRequest'";
               
                echo $update_srg;
                
                if (strlen($optext) > 10)
                {
                     $mysqli->query($update_srg);
                     file_put_contents("item_update.txt",$update_srg.PHP_EOL.PHP_EOL,FILE_APPEND);
                }
                
                
                
                $update_srg2 = "update quote_item_option2 set stat = 0 where item_id = ".$item_id;
                $mysqli->query($update_srg);
                
                if (strpos($insert_srg,"uenc") !== false)
                {
                    $insert_srg = "insert into quote_item_option2 (item_id,value,stat,tar) values (?,?,1,now())";
                    insert_query_ss($mysqli,$insert_srg,$item_id,$optext);
                }
                
                
            
                
                
                
            }
           
        }
    }
    
}




$items2_srg = "select t1.item_id,t1.pt,t2.value as p_options from quote_item as t1
                left join quote_item_option as t2
                on t1.item_id = t2.item_id
            where  t1.quote_id = ? and t2.code = 'custom_option' and t2.value like '%atr_def%'";

$items2 = fetchAll_s($mysqli,$items_srg,$cart_id);
if (count($items2) > 0)
{
    foreach ($items2 as $item2)
    {
        $item_id = $item2["item_id"];
       
       $var_mi_srg = "select value from quote_item_option where item_id = ".$item_id." and code = 'info_buyRequest' and value like '%atr_def%'";
       $var_mi = fetchAll($mysqli,$var_mi_srg);
       
       if (count($var_mi) == 0)
       {
             $___p_options =  $item2["p_options"];
        //echo $p_options;
        //exit;
        
        

        
        
            $update_srg = "update quote_item_option set value = '".$___p_options."' where item_id = ".$item_id." and code = 'info_buyRequest'";
           // echo $update_srg;
         //   exit;
            
            if ($___p_options !== false)
            {
                $mysqli->query($update_srg);
                file_put_contents("item_update2.txt",$update_srg.PHP_EOL.PHP_EOL,FILE_APPEND);
            }
          
                    
            $update_srg2 = "update quote_item_option2 set stat = 0 where item_id = ".$item_id;
            $mysqli->query($update_srg);
                 
                 
            if (strpos($insert_srg,"uenc") !== false)
            {
                $insert_srg = "insert into quote_item_option2 (item_id,value,stat,tar) values (?,?,1,now())";
                insert_query_ss($mysqli,$insert_srg,$item_id,$p_options);
            }        
            
       }
       
       
       
      
        
    }
}


    //width , height,formaat bos ise
    $srg2 = "SELECT * FROM quote_item WHERE quote_id = ? AND (width = '' OR width IS NULL OR height = '' OR height is NULL OR formaat = '' OR formaat IS NULL or material = '' or material is NULL)";
    $result2 = fetchAll_s($mysqli,$srg2,$cart_id);
    
    if (count($result2) > 0)
    {
        foreach ($result2 as $res2)
        {
            $_item_id = $res2["item_id"];
            $srg3 = "select value from quote_item_option where item_id = ? and code = 'info_buyRequest'";
            $res3 = fetchOne_s($mysqli,$srg3,$_item_id,"value");
            
            $res3_array = json_decode($res3,true);
            if (array_key_exists("options",$res3_array))
            {
                $res3_options = $res3_array["options"];
                $width = get_array_value2($res3_options,"Breedte");
                $height = get_array_value2($res3_options,"Hooghte");
                $formaat1 = get_array_value2($res3_options,"formaat");
                $formaat2 = get_array_value2($res3_options,"Formaat");
                $material = get_array_value2($res3_options,"Materiaal");
                
                $formaat_text = "";
                if (strlen($formaat1) > 0)
                {
                    $formaat_text = $formaat1;
                }
                if (strlen($formaat2) > 0)
                {
                    $formaat_text = $formaat2;
                }
                
                //$update_srg = "update quote_item set width = ?, height = ?, formaat = ?, material = ?  where item_id = ? and code = 'info_buyRequest'";
                //insert_query_sssss($mysqli,$update_srg,$width,$height,$formaat_text,$material,$_item_id);
                
                
                $update_srg = "update quote_item set width = ?, height = ?, formaat = ?, material = ?  where item_id = ?";
                insert_query_sssss($mysqli,$update_srg,$width,$height,$formaat_text,$material,$_item_id);
            }
            
        }
    }
       //width , height,formaat bos ise
    


 echo "success";


} catch (Exception $e) {

    echo $e->getMessage();
} 

  
 
function get_array_value2($array,$txt)
{
    $snc = "";
    foreach ($array as $arr)
    {
        $atr_def = $arr["atr_def"];
        $atr_val = $arr["atr_val"];
        
        if ($atr_def == $txt)
        {
            $snc = $atr_val;
        }
    }
    return $snc;
}   
    

    
    
    

function get_producttype($mysqli,$productId)
{
   
   
   $producttype =  fetchOne($mysqli,"SELECT (SELECT value FROM eav_attribute_option_value WHERE option_id = t1.value ) FROM catalog_product_entity_int AS t1 
    WHERE t1.entity_id = ".$productId." AND t1.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'producttype')");
    
    return $producttype;
}

          
?>