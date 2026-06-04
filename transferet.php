<?php

//include("code/productionprocess/connection.php");
//include("code/productionprocess/fetch.php");


//$mysqli2 = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");

try
{
    
    //$entity_id      = $_POST["entity"];//remote_entity_id
    //$incrementId    = $_POST["inc"]; //local_increment_id
    
    //inc=2022006169&entity=13604
    
    //$incrementId = "2022008453";
    //$entity_id = 14281;
    
    
    $local_entity_id_srg = "select entity_id from sales_order where increment_id = ?";
    $local_entity_id = fetchOne_s($mysqli,$local_entity_id_srg,$incrementId,"entity_id");
    
    $billing_address_id_srg = "select billing_address_id from sales_order where increment_id = ?";
    $billing_address_id = fetchOne_s($mysqli,$billing_address_id_srg,$incrementId,"billing_address_id");
    
    $update_srg = "update sales_order_address set firstname = 'Snellermedia',
                                                  lastname = 'B.V.',
                                                  company = 'Snellermedia B.V.',
                                                  street = 'Ondiep-Zuidzijde',
                                                  house_number = '6',
                                                  postcode = '3551BW',
                                                  city = 'Utrecht',
                                                  country_id = 'NL',
                                                  telephone = '0857731968'
                    where entity_id = ".$billing_address_id;
    $mysqli->query($update_srg);
    
    
    $shipping_address_id_srg = "select shipping_address_id from sales_order where increment_id = ?";
    $shipping_address_id = fetchOne_s($mysqli,$shipping_address_id_srg,$incrementId,"shipping_address_id");
    
    
    
    $update_srg = "update sales_order_address set house_number = '".$shipping_address_house_number."',
                                                  toevoeging = '".$shipping_address_toevoeging."'
                    where entity_id = ".$shipping_address_id;
    $mysqli->query($update_srg);
            
    
    
    $toeslag_srg = "select toeslag from sales_order where entity_id = '".$entity_id."'";
    echo $toeslag_srg.PHP_EOL;
    $toeslag = fetchOne($mysqli2,$toeslag_srg,"toeslag");
    
    
    $discount_srg = "select discount_amount from sales_order where entity_id = '".$entity_id."'";
    echo $discount_srg.PHP_EOL;
    $discount = fetchOne($mysqli2,$discount_srg,"discount_amount");
    
    
    $extrafee_srg = "select extrafee from sales_order where entity_id = '".$entity_id."'";
    echo $extrafee_srg.PHP_EOL;
    $extrafee = fetchOne($mysqli2,$extrafee_srg,"toeslag");
    
    
    
    $softwarepms_srg = "select softwarepms from sales_order where entity_id = '".$entity_id."'";
    echo $softwarepms_srg.PHP_EOL;
    $softwarepms = fetchOne($mysqli2,$softwarepms_srg,"softwarepms");
    
    $base_softwarepms_srg = "select base_softwarepms from sales_order where entity_id = '".$entity_id."'";
    echo $base_softwarepms_srg.PHP_EOL;
    $base_softwarepms = fetchOne($mysqli2,$base_softwarepms_srg,"base_softwarepms");
    
    $hardwarepms_srg = "select hardwarepms from sales_order where entity_id = '".$entity_id."'";
    echo $hardwarepms_srg.PHP_EOL;
    $hardwarepms = fetchOne($mysqli2,$hardwarepms_srg,"hardwarepms");
    
    $base_hardwarepms_srg ="select base_hardwarepms from sales_order where entity_id =  '".$entity_id."'";
    echo $base_hardwarepms_srg.PHP_EOL;
    $base_hardwarepms = fetchOne($mysqli2,$base_hardwarepms_srg,"base_hardwarepms");
    
    $ref_no_srg ="select ref_no from sales_order where entity_id = '".$entity_id."'";
    echo $ref_no_srg.PHP_EOL;
    $ref_no = fetchOne($mysqli2,$ref_no_srg,"ref_no");
    $ref_no = str_replace("'","''",$ref_no);
    
    $update_1 = "update sales_order set softwarepms = '".$softwarepms."' where increment_id = '".$incrementId."'";
    echo $update_1.PHP_EOL;
    $mysqli->query($update_1);
    
    $update_2 = "update sales_order set base_softwarepms = '".$base_softwarepms."' where increment_id = '".$incrementId."'";
    echo $update_2.PHP_EOL;
    $mysqli->query($update_2);
    
    $update_3 = "update sales_order set hardwarepms = '".$hardwarepms."' where increment_id = '".$incrementId."'";
    echo $update_3.PHP_EOL;
    $mysqli->query($update_3);
    
    $update_4 = "update sales_order set base_hardwarepms = '".$base_hardwarepms."' where increment_id = '".$incrementId."'";
    echo $update_4.PHP_EOL;
    $mysqli->query($update_4);
    
    $update_5 = "update sales_order set discount_amount = '".$discount."' where increment_id = '".$incrementId."'";
    echo $update_5.PHP_EOL;
    $mysqli->query($update_5);
    
    $update_6 = "update sales_order set base_discount_amount = '".$discount."' where increment_id = '".$incrementId."'";
    echo $update_6.PHP_EOL;
    $mysqli->query($update_6);
    
    
    
    $update_40 = "update sales_order set toeslag = '".$toeslag."',base_toeslag = '".$toeslag."' where increment_id = '".$incrementId."'";
    echo $update_40.PHP_EOL;
    $mysqli->query($update_40);
    
    $update_41 = "update sales_order set extrafee = '".$extrafee."',base_extrafee = '".$extrafee."' where increment_id = '".$incrementId."'";
    echo $update_41.PHP_EOL;
    $mysqli->query($update_41);
    
    
    $update_5 = "update sales_order set ref_no = '".$ref_no."' where increment_id = '".$incrementId."'";
    echo $update_5.PHP_EOL;
    
    $mysqli->query($update_5);

    $update_6 = "update sales_order_grid set store_id = '19',billing_name = 'Snellermedia B.V.' where increment_id = '".$incrementId."'";
    echo $update_6.PHP_EOL;
    $mysqli->query($update_6);
    
    $update_7 = "update sales_order set store_id = '19' where increment_id = '".$incrementId."'";
    echo $update_7.PHP_EOL;
    $mysqli->query($update_7);
    




    





  
    
    
    
    echo 'Order number '.$incrementId.' created  successfully.';
               
    $order_id_srg = "select entity_id from sales_order where increment_id = '".$incrementId."'";
    $order_id = fetchOne($mysqli,$order_id_srg,"entity_id");
    
    $order_products_srg = "select * from sales_order_item where order_id = ".$order_id." order by quote_item_id asc";

    $order_products = fetchAll($mysqli,$order_products_srg);
    
    $a = 0;
    
    $production_day_srg = "select production_day from sales_order_grid where entity_id = ".$entity_id;
    $production_day = fetchOne($mysqli2,$production_day_srg,"production_day");


    
    $delivery_time_srg = "select delivery_time from sales_order_grid where entity_id = ".$entity_id;
    $delivery_time = fetchOne($mysqli2,$delivery_time_srg,"delivery_time");
    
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
        
        $year_number = 2026;
        
     $leverdatum = $day_str." ".$day_number."-".$month_number."-".$year_number;   
        
        
    
  
    
    
    foreach ($order_products as $order_product)
    {
       $__quote_item_id = $order_product["quote_item_id"];
       
       //revision 1
       $__quote_item_id_count_srg = "select count(item_id) from sales_order_item where quote_item_id = ".$__quote_item_id;
       $__quote_item_id_count = fetchOne($mysqli,$__quote_item_id_count_srg);
       
       if ((int)$__quote_item_id_count > 1)
       {
           
           send_hata_email("asener1980@gmail.com","quote_item_id den 1 den fazla var.","quote_item_id den 1 den fazla var.order : ".$incrementId);
           exit;
       }
       
       
       $remote_item = get_remote_item($mysqli2,$entity_id,$a);
       
       $product_option2 = $remote_item["product_options2"];
       if (strlen($product_option2) > 0)
       {
           $new_option_array = [];
           $option_array = unserialize($product_option2);

           $option_array_text = $product_option2;
           
           $new_option_array["q_id"] = $__quote_item_id;
           if (array_key_exists("options",$option_array))
           {
               $option_array = $option_array["options"];
               $options = [];
               foreach ($option_array as $option_arr)
               {
                   $__atr_def = $option_arr["atr_def"];
                   $__atr_val = $option_arr["atr_val"];
                   
                   $new_arr = [];
                   if ($__atr_def == "Qty")
                   {
                        //$new_arr["atr_def"] = "Aantal orgineel";
                        //$new_arr["atr_val"] = "1";
                        //$options[] = $new_arr;
                   }
                   else if ($__atr_def == "Productiedagen")
                   {
                        //$new_arr["atr_def"] = $__atr_def;
                        //$new_arr["atr_val"] = $production_day;
                        //$options[] = $new_arr;
                   }
                   else if ($__atr_def == "leverdatum")
                   {
                        //$new_arr["atr_def"] = $__atr_def;
                        //$new_arr["atr_val"] = $leverdatum;
                        //$options[] = $new_arr;
                   }
                   else
                   {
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
                
            $new_json = json_encode($new_option_array);    
                
           $new_serialize = serialize($new_option_array);
           $update_srg = "update sales_order_item set product_options = '".$new_json."' where quote_item_id = ".$__quote_item_id;
           $mysqli->query($update_srg);
       

            echo $update_srg.PHP_EOL;
       
            $update_srg = "update sales_order_item set product_options2 = '".$new_serialize."' where quote_item_id = ".$__quote_item_id;
            $mysqli->query($update_srg);

            echo $update_srg.PHP_EOL;
       }
       
       //$product_option  = $remote_item["product_options"];
       
       
       
       $name            = $remote_item["name"];
       $update_srg = "update sales_order_item set name = '".$name."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $discount_amount = $remote_item["discount_amount"];
       $update_srg = "update sales_order_item set discount_amount = '".$discount_amount."' where quote_item_id = ".$__quote_item_id;
       $mysqli->query($update_srg);
       
       $discount_percent = $remote_item["discount_percent"];
       $update_srg = "update sales_order_item set discount_percent = '".$discount_percent."' where quote_item_id = ".$__quote_item_id;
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

    $sales_order_srg = "select * from sales_order where entity_id = ".$entity_id ;
    $sales_order = fetchAll($mysqli2,$sales_order_srg);

    if (count($sales_order) > 0)
    {
        $sales_order = $sales_order[0];

        $shipping_description       = $sales_order["shipping_description"];
        $shipping_method            = $sales_order["shipping_method"];
        if ($shipping_method == "pickup_pickup")
        {
            $shipping_method        = "pickup_pickup";
            $shipping_description   = "Afhalen De Meern na 16.30 uur (of volgende dag na 12.00, dit i.v.m. aangepaste tijden wegens Corona) - Afhalen De Meern";
        }    
        if ($shipping_method == "customshipping_customshipping")
        {
            $shipping_method        = "customshipping_customshipping";
            $shipping_description   = "Dhl - Dhl";
        }
        if ($shipping_method == "onbezorg_onbezorg")
        {
            $shipping_method        = "onbezorg_onbezorg";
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
    $sales_order_grid_srg = "select * from sales_order_grid where entity_id = ".$entity_id;
    $sales_order_grid = fetchAll($mysqli2,$sales_order_grid_srg);

    if (count($sales_order_grid) > 0)
    {
        $sales_order_grid = $sales_order_grid[0];
        $snell_increment_id_srg = "select increment_id from sales_order where entity_id = ".$entity_id;
        $snell_increment_id     = fetchOne($mysqli2,$snell_increment_id_srg); 
 
            
            
        $base_grand_total       = $sales_order_grid["base_grand_total"];
        $update_srg = "update sales_order_grid set base_grand_total = '".$base_grand_total."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        $grand_total            = $sales_order_grid["grand_total"];
        $update_srg = "update sales_order_grid set grand_total = '".$grand_total."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        
        $subtotal               = $sales_order_grid["subtotal"];
        $update_srg = "update sales_order_grid set subtotal = '".$subtotal."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        $shipping_and_handling  = $sales_order_grid["shipping_and_handling"];
        $ref_no                 = $sales_order_grid["ref_no"];

        $ref_no = str_replace("'","''",$ref_no);
        
        $update_srg = "update sales_order_grid set ref_no = '".$ref_no."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        
        $delivery_time          = $sales_order_grid["delivery_time"];
        $update_srg = "update sales_order_grid set delivery_time = '".$delivery_time."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
        
        
        $production_day         = $sales_order_grid["production_day"];
        $update_srg = "update sales_order_grid set production_day = '".$production_day."' where increment_id = '".$incrementId."'";
        $mysqli->query($update_srg);
    }
    
    $items_srg = "SELECT DISTINCT(quote_item_id) FROM sales_order_item WHERE order_id = ".$entity_id." ORDER BY quote_item_id asc";
    $items = fetchAll($mysqli2,$items_srg);
    if (count($items) > 0)
    {
        $a = 0;
        foreach ($items as $item)
        {
            $item = $item["quote_item_id"];
            $files_srg = "SELECT * FROM infogratic_uploadfilelist WHERE quote_id  = ".$item;
            $files = fetchAll($mysqli2,$files_srg);
            if (count($files) > 0)
            {
                $local_quote_item_id_srg = "SELECT quote_item_id FROM sales_order_item 
                                        WHERE order_id = (SELECT  entity_id FROM sales_order WHERE increment_id = '".$incrementId."') ORDER BY quote_item_id ASC LIMIT ".$a.",1";
                $local_quote_item_id = fetchOne($mysqli,$local_quote_item_id_srg); 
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
                    
                    
                    $fname = "|".$fname;
                    $fname = str_replace("|".$order_id2."_",$incrementId."_",$fname);





                    if (strlen($file_link) > 0)
                    {
                        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,file_link,thumbnail_file_link,status,order_id2,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case,waitingforfile)
                        values ('".$local_quote_item_id."','".$file_link."','".$thumbnail_file_link."','".$status."','".$incrementId."','".$uzanti1."','".$file_qty."','".$type_qty."',
                        '".$fname."','".$file_size."','".$pms_textarea."','".$pms_case."',1)";
                    
                        $mysqli->query($insert_srg);
                    }
                    else
                    {
                        $status = 1;
                        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,file_link,thumbnail_file_link,status,order_id2,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case,checkforfile)
                        values ('".$local_quote_item_id."','".$file_link."','".$thumbnail_file_link."','".$status."','".$incrementId."','".$uzanti1."','".$file_qty."','".$type_qty."',
                        '".$fname."','".$file_size."','".$pms_textarea."','".$pms_case."',1)";
                    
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
    
    //olmayan dosyaları set et
    $quote_id_srg = "select quote_id from sales_order where increment_id = ?";
    $quote_id = fetchOne_s($mysqli,$quote_id_srg,$increment_id,"quote_id");
    
    $quote_item_ids = fetchCol_s($mysqli,"select quote_item_id from sales_order_item where order_id = ?",$local_entity_id,"item_id");

foreach ($quote_item_ids as $quote_item_id)
{
    $file_srg = "SELECT * FROM infogratic_uploadfilelist WHERE quote_id = ?";
    $res = fetchAll_s($mysqli,$file_srg,$quote_item_id);

    if (count($res) == 0)
    {
        $qty_srg = "select qty_ordered from sales_order_item where quote_item_id = ".$quote_item_id;
        $qty = (int)fetchOne($mysqli,$qty_srg);
        
        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,order_id2,status,checkforfile,file_qty) values ('".$quote_item_id."','".$increment_id."',1,1,".$qty.")";
        echo $insert_srg;
        $mysqli->query($insert_srg);
    }
}    
    //$delete_srg = "delete from sn_sira";
    //$mysqli->query($delete_srg);
    
    
    
    
    //$link = "https://api.ttrepro.nl/code/productionprocess/set_leverdatum.php";
    //$post_data = "i=1";
    //post_data($link,$post_data);
    
    
    
    $tekrarli_child_store_id_srg = "select distinct(child_store_id),count(child_store_id) from sales_order_grid  where child_store_id <> '' group by child_store_id having(count(child_store_id)) > 1;";
    
    $tekrarli_child_store_ids = fetchAll($mysqli,$tekrarli_child_store_id_srg);
    if (count($tekrarli_child_store_ids) > 0)
    {
        $ilk_kayit = $tekrarli_child_store_ids[0];
        $ilk_child_store_id = $ilk_kayit["child_store_id"];
        
        $ilk_increment_id_srg = "select entity_id,increment_id from sales_order_grid where ";
        
        
        
        $hata_email = "asener1980@gmail.com";
                $subject = "snellermedia order id :".$increment_id." tekrarli kayit. kontrol eder misin";
                $mailbody = $subject;
                send_hata_email($hata_email,$subject,$mailbody);
                send_hata_email("fkaya@ttrepro.nl",$subject,$mailbody);
                
                
        
    }



    
    
    exit;


}
catch(Exception $e)
{
	//hata var ise burada yakalanır
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}










    
?>