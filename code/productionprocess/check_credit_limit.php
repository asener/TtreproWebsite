<?php
   $order_number = $_GET["inc"];
   $url = $_GET["url"];
   include("connection.php");
   include("fetch.php"); 

sendto_creditok($mysqli,$order_number);
    function sendto_creditok($mysqli,$order_number){
       $orderItems = fetchAll($mysqli,"SELECT * from sales_order_item where order_id = (SELECT entity_id FROM sales_order WHERE increment_id = '".$order_number."')");
      
     
      
      
      
        foreach ($orderItems as  $sItem){
        
            $quote_item_id  = $sItem["quote_item_id"];
            $product_id     = $sItem["product_id"];
            
            $baskisiz_urun = "No";
            $baskisiz_urun_srg = "SELECT COUNT(id) FROM alisener_quote WHERE quote_item_id = ".$quote_item_id." AND atr_val = 'Alleen het frame'";
            echo $baskisiz_urun_srg."<br>";
          
            $baskisiz_urun_snc = (int)fetchOne($mysqli,$baskisiz_urun_srg);
          
            if ($baskisiz_urun_snc > 0)
            {
              $baskisiz_urun = "Yes";
            }
          
            $srg2       = "SELECT COUNT(entity_id) FROM catalog_product_entity_int WHERE entity_id = ".$product_id." AND VALUE = 1 and attribute_id = (SELECT attribute_id FROM eav_attribute  WHERE attribute_code = 'printable')";
          
             echo $srg2."<br>";
            $printable  = (int)fetchOne($mysqli,$srg2); 
          
          
            if ($printable == 1)
            {
              $baskisiz_urun = "No";
            }
            else
            {
              $baskisiz_urun = "Yes";
            }
          
           echo $baskisiz_urun."<br>";
          
          
          
            if ($baskisiz_urun == 'Yes'){
                   $update_srg = "update infogratic_uploadfilelist set packaging = 1,status = 1 where quote_id = '".$quote_item_id."'";
                   $mysqli->query($update_srg);
            }
          
  
              
              
                  if ($baskisiz_urun == 'Yes'){
                        $update_srg = "update infogratic_uploadfilelist set  packaging = 1,`status` = 1 where quote_id = '".$quote_item_id."'";
                        $mysqli->query($update_srg);
                  }
                  else{
                    $image_count_srg = "SELECT LENGTH(file_link) FROM infogratic_uploadfilelist WHERE quote_id = ".$quote_item_id;
                    $image_count = (int)fetchOne($mysqli,$image_count_srg);
                    
                    if ($image_count > 10)
                    {
                        $update_srg = "update infogratic_uploadfilelist set 
                                        
                                                        nocreditlimit       = 0, 
                                                        pendingpayment      = 0,
                                                        customerdidntupload = 0,
                                                        wewilldesign        = 0,
                                                        waitingforfile      = 1,
                                                        fileisnotgood       = 0,
                                                        checkforfile        = 0,
                                                        printed             = 0,
                                                        confection          = 0,
                                                        packaging           = 0,
                                                        delivery            = 0,
                                                        deliveredtologistic = 0,
                                                        completed           = 0,
                                                        cancel              = 0,
                                                        status              = 1
                                                where quote_id = '".$quote_item_id."'";
                    echo $update_srg;
                      
                              $mysqli->query($update_srg);
                    }
                    else
                    {
                        $update_srg = "update infogratic_uploadfilelist set 
                                        
                                                      nocreditlimit       = 0, 
                                                      pendingpayment      = 0,
                                                      customerdidntupload = 1,
                                                      wewilldesign        = 0,
                                                      waitingforfile      = 0,
                                                      fileisnotgood       = 0,
                                                      checkforfile        = 0,
                                                      printed             = 0,
                                                      confection          = 0,
                                                      packaging           = 0,
                                                      delivery            = 0,
                                                      deliveredtologistic = 0,
                                                      completed           = 0,
                                                      cancel              = 0,
                                                      status              = 1
                                where quote_id = '".$quote_item_id."'";
                      echo $update_srg;
                      
                              $mysqli->query($update_srg);
                    }
                              
        
                               
                  }
                

          

          
          
          
        }
      



        //$update_srg = "delete from exact_que2 where id = '".$order_number."'";
        //$writeConnection->query($update_srg);
      
      
      
      
      
      
    }

    echo $url;
      
      header('Location: '.$url);

?>