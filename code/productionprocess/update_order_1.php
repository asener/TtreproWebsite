<?php
include("connection.php");
include("fetch.php");



$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

try
{
    $incrementId    = $_POST["inc"];
     $order_count_srg = "select count(entity_id) as cont from sales_flat_order where increment_id = '".$incrementId."'";
    $order_count = (int)fetchOne($mysqlitt,$order_count_srg,"cont");
    if ($order_count == 0)
    {
        echo "bu order kaynak sitede yok";
        exit;
    }
   
    //$incrementId = "2019001832";
    $customer_email = fetchOne($mysqlitt,"SELECT customer_email FROM sales_flat_order where increment_id = '".$incrementId."'");
    
    $update_srg1 = "update sales_order set customer_email = '".$customer_email."' where increment_id = '".$incrementId."'";
    $mysqli->query($update_srg1);
    
    $mysqli->query("update sales_order_grid set customer_email = '".$customer_email."' where increment_id = '".$incrementId."'");
    
    
    
    
    $customer_firstname = fetchOne($mysqlitt,"SELECT customer_firstname FROM sales_flat_order where increment_id = '".$incrementId."'");
    $update_srg2 = "update sales_order set customer_firstname = '".$customer_firstname."' where increment_id = '".$incrementId."'";
    $mysqli->query($update_srg2);
    
    $customer_lastname = fetchOne($mysqlitt,"SELECT customer_lastname FROM sales_flat_order where increment_id = '".$incrementId."'");
    $update_srg3 = "update sales_order set customer_lastname = '".$customer_lastname."' where increment_id = '".$incrementId."'";
    $mysqli->query($update_srg3);
    
    $customer_middlename = fetchOne($mysqlitt,"SELECT customer_middlename FROM sales_flat_order where increment_id = '".$incrementId."'");
    $update_srg4 = "update sales_order set customer_middlename = '".$customer_middlename."' where increment_id = '".$incrementId."'";
    $mysqli->query($update_srg4);
    
    $customer_prefix = fetchOne($mysqlitt,"SELECT customer_prefix FROM sales_flat_order where increment_id = '".$incrementId."'");
    $update_srg5 = "update sales_order set customer_prefix = '".$customer_prefix."' where increment_id = '".$incrementId."'";
    $mysqli->query($update_srg5);
    
    
   
    
    
    $order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$incrementId."'";
    $order_id = fetchOne($mysqlitt,$order_id_srg);
    
    
    $order_id2_srg = "select entity_id from sales_order where increment_id = '".$incrementId."'";
    $order_id2 = fetchOne($mysqli,$order_id2_srg);
    
    $order_products_srg = "select * from sales_order_item where order_id = ".$order_id2." order by quote_item_id asc";

    $order_products = fetchAll($mysqli,$order_products_srg);
    
   
    
    
    $a = 0;
    
    $production_day_srg = "select production_day from sales_flat_order_grid where entity_id = ".$order_id;
    $production_day = fetchOne($mysqlitt,$production_day_srg);

    $delivery_time_srg = "select delivery_time from sales_flat_order_grid where entity_id = ".$order_id;
    $delivery_time = fetchOne($mysqlitt,$delivery_time_srg);
    
    $day_no = date("w", strtotime($delivery_time)); //0 sunday 1 monday 
    $day_number =  date("d", strtotime($delivery_time));
    $month_number = date("m", strtotime($delivery_time));
    $year_number  = date("Y", strtotime($delivery_time));
    
    $day_str = "";
    if ($day_no == 0)
    {
       $day_str = "Zondag";
    }
    if ($day_no == 1)
    {
       $day_str = "Maandag";
    }
    if ($day_no == 2)
    {
       $day_str = "Dinsdag";
    }
    if ($day_no == 3)
    {
       $day_str = "Woensdag";
    }
    if ($day_no == 4)
    {
       $day_str = "Donderdag";
    }
    if ($day_no == 5)
    {
       $day_str = "Vrijdag";
    }    
    if ($day_no == 6)
    {
       $day_str = "Zaterdag";
    }    
        
     $leverdatum = $day_str." ".$day_number."-".$month_number."-".$year_number;   
        
        
    foreach ($order_products as $order_product)
    {
       $__quote_item_id = $order_product["quote_item_id"];
       $remote_item = get_remote_item($mysqlitt,$order_id,$a);
       
    
       
       $product_option2 = $remote_item["product_options2"];

       
       if (strlen($product_option2) > 0)
       {
           $new_option_array = [];
           $option_array = unserialize($product_option2);
          
           
           

           $option_array_text = $product_option2;
           
           $new_option_array["q_id"] = $__quote_item_id;
           $option_var_mi = 0;
           if (array_key_exists("options",$option_array))
           {
               $option_array = $option_array["options"];
               $options = [];
               foreach ($option_array as $option_arr)
               {
                   $__atr_def = $option_arr["label"];
                   $__atr_val = $option_arr["value"];
                   
                   $new_arr = [];
                   if ($__atr_def == "Qty")
                   {
                        $new_arr["atr_def"] = "Aantal orgineel";
                        $new_arr["atr_val"] = "1";
                        $options[] = $new_arr;
                   }
                   else if ($__atr_def == "Productiedagen")
                   {
                        $new_arr["atr_def"] = $__atr_def;
                        $new_arr["atr_val"] = $production_day;
                        $options[] = $new_arr;
                   }
                   else if ($__atr_def == "leverdatum")
                   {
                        $new_arr["atr_def"] = $__atr_def;
                        $new_arr["atr_val"] = $leverdatum;
                        $options[] = $new_arr;
                   }
                   else
                   {
                        if ($__atr_def == "Options")
                        {
                            $option_var_mi = 1;
                        }
                        $new_arr["atr_def"] = $__atr_def;
                        $new_arr["atr_val"] = $__atr_val;
                        $options[] = $new_arr;
                   }
                }

                if (strpos($option_array_text, 'leverdatum') === false) 
                {
                    $new_arr["atr_def"] = "leverdatum";
                    $new_arr["atr_val"] = $leverdatum;
                    $options[] = $new_arr;
                }

               $new_option_array["options"] = $options;
           }
          
             
                
           $new_serialize = json_encode($new_option_array);
           $update_srg = "update sales_order_item set product_options = '".$new_serialize."',acs = '".$option_var_mi."' where quote_item_id = ".$__quote_item_id;
           $mysqli->query($update_srg);
       

            echo $update_srg.PHP_EOL;
       
            $update_srg = "update sales_order_item set product_options2 = '".serialize($new_option_array)."' where quote_item_id = ".$__quote_item_id;
            $mysqli->query($update_srg);

            echo $update_srg.PHP_EOL;
       }
       
       //$product_option  = $remote_item["product_options"];
       
       
       
       $name            = $remote_item["name"];
       $update_srg = "update sales_order_item set name = '".$name."' where quote_item_id = ".$__quote_item_id;
       
       
       
       $mysqli->query($update_srg);
       
       $qty_ordered     = $remote_item["qty_ordered"];
       $update_srg = "update sales_order_item set qty_ordered = '".$qty_ordered."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $price           = $remote_item["price"];
       $update_srg = "update sales_order_item set price = '".$price."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $base_price      = $remote_item["base_price"];
       $update_srg = "update sales_order_item set base_price = '".$base_price."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $original_price  = $remote_item["original_price"];
       $update_srg = "update sales_order_item set original_price = '".$original_price."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $base_original_price  = $remote_item["base_original_price"];
       $update_srg = "update sales_order_item set base_original_price = '".$base_original_price."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $tax_percent        = $remote_item["tax_percent"];
       $update_srg = "update sales_order_item set base_original_price = '".$base_original_price."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $tax_amount         = $remote_item["tax_amount"];
       $update_srg = "update sales_order_item set tax_amount = '".$tax_amount."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $base_tax_amount    = $remote_item["base_tax_amount"];
       $update_srg = "update sales_order_item set base_tax_amount = '".$base_tax_amount."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $row_total          = $remote_item["row_total"];
       $update_srg = "update sales_order_item set row_total = '".$row_total."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $base_row_total     = $remote_item["base_row_total"];
       $update_srg = "update sales_order_item set base_row_total = '".$base_row_total."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $price_incl_tax     = $remote_item["price_incl_tax"];
       $update_srg = "update sales_order_item set price_incl_tax = '".$price_incl_tax."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $base_price_incl_tax = $remote_item["base_price_incl_tax"];
       $update_srg = "update sales_order_item set base_price_incl_tax = '".$base_price_incl_tax."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $row_total_incl_tax = $remote_item["row_total_incl_tax"];
       $update_srg = "update sales_order_item set row_total_incl_tax = '".$row_total_incl_tax."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $base_row_total_incl_tax = $remote_item["base_row_total_incl_tax"];
       $update_srg = "update sales_order_item set base_row_total_incl_tax = '".$base_row_total_incl_tax."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $a++;
    } 

    $sales_order_srg = "select * from sales_flat_order where entity_id = ".$order_id ;
    $sales_order = fetchAll($mysqlitt,$sales_order_srg);

    if (count($sales_order) > 0)
    {
        $sales_order = $sales_order[0];

        $shipping_description       = $sales_order["shipping_description"];
        $shipping_method            = $sales_order["shipping_method"];
        if ($shipping_method == "pickup_pickup")
        {
            $shipping_method        = "flatrate_flatrate";
            $shipping_description   = "Afhalen De Meern na 16.30 uur (of volgende dag na 12.00, dit i.v.m. aangepaste tijden wegens Corona) - Afhalen De Meern";
        }    
        if ($shipping_method == "customshipping_customshipping")
        {
            $shipping_method        = "dhlstandard_dhlstandard";
            $shipping_description   = "Dhl - Dhl";
        }
        if ($shipping_method == "onbezorg_onbezorg")
        {
            $shipping_method        = "onbezorgdstandard_onbezorgdstandard";
            $shipping_description   = "TTR Bezorgd";
        }

        $update_srg = "update sales_order set shipping_method = '".$shipping_method."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        $update_srg = "update sales_order set shipping_description = '".$shipping_description."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);


        $base_grand_total           = $sales_order["base_grand_total"];
        $update_srg = "update sales_order set base_grand_total = '".$base_grand_total."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $base_shipping_amount       = $sales_order["base_shipping_amount"];
        $update_srg = "update sales_order set base_shipping_amount = '".$base_shipping_amount."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $base_shipping_tax_amount   = $sales_order["base_shipping_tax_amount"];
        $update_srg = "update sales_order set base_shipping_tax_amount = '".$base_shipping_tax_amount."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $base_subtotal              = $sales_order["base_subtotal"];
        $update_srg = "update sales_order set base_subtotal = '".$base_subtotal."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $base_tax_amount            = $sales_order["base_tax_amount"];
        $update_srg = "update sales_order set base_tax_amount = '".$base_tax_amount."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $grand_total                = $sales_order["grand_total"];
        $update_srg = "update sales_order set grand_total = '".$grand_total."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $shipping_amount            = $sales_order["shipping_amount"];
        $update_srg = "update sales_order set shipping_amount = '".$shipping_amount."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $shipping_tax_amount        = $sales_order["shipping_tax_amount"];
        $update_srg = "update sales_order set shipping_tax_amount = '".$shipping_tax_amount."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $subtotal                   = $sales_order["subtotal"];
        $update_srg = "update sales_order set subtotal = '".$subtotal."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $tax_amount                 = $sales_order["tax_amount"];
        $update_srg = "update sales_order set tax_amount = '".$tax_amount."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $base_subtotal_incl_tax     = $sales_order["base_subtotal_incl_tax"];
        $update_srg = "update sales_order set base_subtotal_incl_tax = '".$base_subtotal_incl_tax."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $subtotal_incl_tax          = $sales_order["subtotal_incl_tax"];
        $update_srg = "update sales_order set subtotal_incl_tax = '".$subtotal_incl_tax."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $shipping_incl_tax          = $sales_order["shipping_incl_tax"];
        $update_srg = "update sales_order set shipping_incl_tax = '".$shipping_incl_tax."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

        $base_shipping_incl_tax     = $sales_order["base_shipping_incl_tax"];
        $update_srg = "update sales_order set base_shipping_incl_tax = '".$base_shipping_incl_tax."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);

    }
    $sales_order_grid_srg = "select * from sales_order_grid where entity_id = ".$order_id;
    $sales_order_grid = fetchAll($mysqlitt,$sales_order_grid_srg);

    if (count($sales_order_grid) > 0)
    {
        $sales_order_grid = $sales_order_grid[0];
   
            
            
        $base_grand_total       = $sales_order_grid["base_grand_total"];
        $update_srg = "update sales_order_grid set base_grand_total = '".$base_grand_total."' where increment_id = '".$incrementId."'";
        $writeConnection->query($update_srg);
        
        $grand_total            = $sales_order_grid["grand_total"];
        $update_srg = "update sales_order_grid set grand_total = '".$grand_total."' where increment_id = '".$incrementId."'";
        $writeConnection->query($update_srg);
        
        
        $subtotal               = $sales_order_grid["subtotal"];
 
        
        $shipping_and_handling  = $sales_order_grid["shipping_and_handling"];
        $ref_no                 = $sales_order_grid["ref_no"];

        $ref_no = str_replace("'","''",$ref_no);
        
        $update_srg = "update sales_order_grid set ref_no = '".$ref_no."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        
        $delivery_time          = $sales_order_grid["delivery_time"];
        $update_srg = "update sales_flat_order_grid set delivery_time = '".$delivery_time."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        
        $production_day         = $sales_order_grid["production_day"];
        $update_srg = "update sales_order_grid set production_day = '".$production_day."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
    }
    
    $items_srg = "SELECT DISTINCT(quote_item_id) FROM sales_flat_order_item WHERE order_id = ".$order_id." ORDER BY quote_item_id asc";
    $items = fetchAll($mysqlitt,$items_srg);
    if (count($items) > 0)
    {
        $a = 0;
        foreach ($items as $item)
        {
            $item = $item["quote_item_id"];
            $files_srg = "SELECT * FROM infogratic_uploadfilelist WHERE quote_id  = ".$item;
            $files = fetchAll($mysqlitt,$files_srg);
            if (count($files) > 0)
            {
                $local_quote_item_id_srg = "SELECT quote_item_id FROM sales_order_item 
                                        WHERE order_id = (SELECT  entity_id FROM sales_order WHERE increment_id = '".$incrementId."') ORDER BY quote_item_id ASC LIMIT ".$a.",1";
                                        
               
               echo  $local_quote_item_id_srg.PHP_EOL;
               
                $local_quote_item_id = fetchOne($mysqli,$local_quote_item_id_srg); 
                echo $local_quote_item_id;
                
                $delete_srg = "delete from  infogratic_uploadfilelist WHERE quote_id = ".$local_quote_item_id;
                $mysqli->query($delete_srg);
                
                foreach ($files as $file)
                {
                   
                    
                    $file_link              = $file["file_link"];
                    $thumbnail_file_link    = $file["thumbnail_file_link"];
                    $status                 = $file["status"];
                    $order_id2              = $file["order_id2"];
                    $uzanti1                = $file["uzanti1"];
                    $file_qty               = $file["file_qty"];
                    $type_qty               = $file["type_qty"];
                    $fname                  = $file["fname"];
                    $file_size              = $file["file_size"];
                    $pms_textarea           = $file["pms_textarea"];
                    $pms_case               = $file["pms_case"];
                    $_fid                   = $file["id"];
                    
                    if (strlen($pms_case) == 0)
                    {
                        $pms_case = 0;
                    }
                    
                    if ($pms_case == "Software Pms Control")
                    {
                        $pms_case = 0;
                    }
                    
                    if ($pms_case == "Hardware Pms Control")
                    {
                        $pms_case = 1;
                    }
                    
                    if (strlen($pms_textarea) == 0)
                    {
                        $update_srg = "update sales_order set softwarepms = 0,hardwarepms = 0, base_softwarepms = 0,base_hardwarepms = 0 where increment_id = '".$incrementId."'";
                        
                        $mysqli->query($update_srg);
                    }
                    
                    $fname = "|".$fname;
                    $fname = str_replace("|".$order_id2."_",$incrementId."_",$fname);





                    if (strlen($file_link) > 0)
                    {
                        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,file_link,thumbnail_file_link,status,order_id2,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case,waitingforfile,tt_id)
                        values ('".$local_quote_item_id."','".$file_link."','".$thumbnail_file_link."','".$status."','".$incrementId."','".$uzanti1."','".$file_qty."','".$type_qty."',
                        '".$fname."','".$file_size."','".$pms_textarea."','".$pms_case."',1,'".$_fid."')";
                    
                        echo $insert_srg;
                        $mysqli->query($insert_srg);
                    }
                    else
                    {
                        $status = 1;
                        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,file_link,thumbnail_file_link,status,order_id2,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case,checkforfile,tt_id)
                        values ('".$local_quote_item_id."','".$file_link."','".$thumbnail_file_link."','".$status."','".$incrementId."','".$uzanti1."','".$file_qty."','".$type_qty."',
                        '".$fname."','".$file_size."','".$pms_textarea."','".$pms_case."',1,'".$_fid."')";
                    
                         echo $insert_srg;
                        $mysqli->query($insert_srg);
                    }    

                    //hatalı dosya adlarını revize et
                    $srg = "select id from infogratic_uploadfilelist where fname = '|0' and order_id2 = ".$incrementId;
                    $___result = fetchCol($mysqli,$srg,"id");

                    foreach ($___result as $___res)
                    {
                        $update_srg = "update infogratic_uploadfilelist set fname = '".$incrementId."_ttr".$___res."' where id = ".$___res;
                        $mysqli->query($update_srg);
                    }
                    
                    
                    
                }
            }
         
          $a++;
        }
    }
    
    //$link = "https://api.ttrepro.nl/code/productionprocess/set_leverdatum.php";
    //$post_data = "i=1";

    //post_data($link,$post_data);

    $mysqli->query("update sales_order set revised = 1 where increment_id = '".$incrementId."'");
}
catch(Exception $e)
{
	//hata var ise burada yakalanır
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}




function get_remote_item($mysqlitt,$order_id,$knm)
{
    $srg = "select * from sales_flat_order_item where order_id = ".$order_id." order by quote_item_id asc limit ".$knm.",1";
    $result = fetchAll($mysqlitt,$srg);
    return $result[0];
}






    
?>