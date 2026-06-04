<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

  $srg = "SELECT distinct(id),COUNT(id) as count FROM exact_que2 WHERE typee = 0 GROUP BY id having (COUNT(id) > 1)";
  $result = $readConnection->fetchAll($srg);

  if (count($result) > 0){
    foreach ($result as $res)
    { 
        $id = $res["id"];
        $count = $res["count"];
        
        $sonuc_srg = "select id2 from exact_que2 where id = ".$id." and typee = 0";
        
      
      
        $sonuc = $readConnection->fetchCol($sonuc_srg);
      
        
      for ($i = 1; $i < count($sonuc);$i++ )
      {
          $sil_srg = "delete from exact_que2 where typee = 0 and id2 = $sonuc[$i]";
          $writeConnection->query($sil_srg);
          
      }
      
    }
  }


function create_credit_note($connection,$increment_id,$discount){
         
            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');
            $writeConnection = $resource->getConnection('core_write');
        
            $order_id_srg = "SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
            $order_id = $readConnection->fetchOne($order_id_srg);
      
            $credit_invoice_id = get_credit_invoice_number_from_increment_id($increment_id,$readConnection);
      

            $credit_note_tarih_srg = "SELECT created_at  FROM sales_flat_creditmemo_grid  WHERE order_increment_id = '".$increment_id."';
            $entry_date = $readConnection->fetchOne($credit_note_tarih_srg);
       
      
            $order = Mage::getModel('sales/order')->load($order_id);
            $customer_id    = $order->getCustomerId();
            $customer_email = $order->getCustomerEmail();
            
            
            
            if (strlen($customer_id) == 0){
                $customer_id  =  get_customer_id($customer_email);
            }
      
      
            $entry_date     = explode(' ',$entry_date)
           $entry_date      = $entry_date [0;

            $customer_name = $order->getCustomerName();
            $Timestamp = strtotime($entry_date );
      
            $customerData = Mage::getModel('customer/customer')->load($customer_id);
            $client_id = $customerData->getCustomerExactId();
      
            $days_to_invoice = $customerData->getDaysToInvoice();
            if (strlen($days_to_invoice) == 0){
                $days_to_invoice = 14;
            }  
      
            $TotalTimeStamp = strtotime('+ '.$days_to_invoice.' days', $Timestamp);
            $due_date =  date('Y-m-d', $TotalTimeStamp);
            
            $grand_total = $order->getGrandTotal();
      

   
            $customer_journal_code = Mage::getStoreConfig('exactonline/exactonline/exactonline6', Mage::app()->getStore());
            $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline7', Mage::app()->getStore());
      
      
            $shipping_cost = $order->getShippingAmount();
            if (strlen($client_id) == 0){

               
            }
            $Incrementid = $order->getIncrementId();
            $BTW = $customerData->getVatNo();
            $GLAccount_id = $readConnection->fetchOne('select gla_id from exact_salesentry where customer_id = '.$customer_id);
            if (strlen($GLAccount_id) == 0){
                
                $GLAccount_id = '';
            }
            $srg = 'insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values 
                          (".$order_id.'","'.$Incrementid.'","'.$customer_id.'","'.$GLAccount_id.'")';
            $writeConnection->query($srg);
            $invoiceLines = [];
            
            foreach ($order->getAllItems() as $item) {
                $options2 = $item->getProductOptions();
                $oplage = 1;
                
                foreach ($options2 as $cust_opt){
                    if ( array_key_exists('label', $cust_opt)){
                        $cust_label = trim($cust_opt["label"]);
                        if ($cust_label == 'Aantal orgineel')
                        {
                            $oplage = $cust_opt["value"];
                        }
                        if ($cust_label == 'Oplage')
                        {
                            $oplage = $cust_opt["value"];
                        }
                    }
                    
                    
                }
                
                $product_id = $item->getProductId();
                
                $product_name = $item->getName();
                $order_products[] = $product_name;
                $product_sku = $item->getSku();
                $qty = $item->getQtyOrdered() * $oplage;
                $base_price = $item->getBasePrice();// / ($item->getQtyOrdered() * $oplage);
                
              
                $product_sku = explode("-",$product_sku)[0];
                
                $product_exact_id = get_product_id($product_sku);
                if (strlen($product_exact_id) == 0){
                    $product_exact_id =  create_new_product($product_sku,$product_name,$connection);
                }
                $product = Mage::getModel('catalog/product')->load($product_id);
                $product_gla_id = $product->getProductGlaId();
                
               $row_total = 0;
              
                if ($discount == 0){
                  echo "discount sifir";
                       $row_total = -1 * $base_price * $qty;
                }
                else
                {     
                  echo "discount sifir degil";
                      $row_total =  $base_price * $qty;
                      $row_total =  -1 * ($discount / ($grand_total ) * $row_total) ;
                }
              
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  $qty;
                $lines_arr_0["AmountFC"]  =  $row_total;
                $lines_arr_0["GLAccount"] = $product_gla_id;
                $lines_arr_0["Description"] = $product_name;
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                
                $invoiceLines[] = $lines_arr_0;
            }
            
            if ($shipping_cost > 0){
                $product_exact_id = get_product_id("shipment");
                if (strlen($product_exact_id) == 0){
                    $product_exact_id =  create_new_product("shipment","Shipment",$connection);
                }
              
                $shipping_total = 0;
                if ($discount == 0){
                    $shipping_total = $shipping_cost;
                }
                else
                {
                    $shipping_total = $discount / $grand_total  * $shipping_cost;  
                }
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = -1 * $shipping_total;
                $lines_arr_0["GLAccount"] = $product_exact_id;
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
                $lines_arr_0["Description"] = "Shipping";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_0;
            }
            



            
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $Incrementid;//$credit_invoice_id;
            $SalesEntry->OrderNumber  = $Incrementid;
            $SalesEntry->InvoiceNumber  = $credit_invoice_id;
            $SalesEntry->EntryDate = $entry_date;
            $SalesEntry->DueDate =   $due_date;
            //$SalesEntry->ReportingPeriod = "15";
            $SalesEntry->ReportingYear = "2019";
            $SalesEntry->Journal = $customer_journal_code;
            //$SalesEntry->Journal = "cj-1508";;
      
            //$EntryNumber = get_start_point($readConnection);
            
            $SalesEntry->EntryNumber = $credit_invoice_id;//$EntryNumber ;
            $SalesEntry->SalesEntryLines = $invoiceLines;
            $SalesEntry->Type = 21;
              
            $snc = $SalesEntry->save();
      
      
            $EntryID =  $snc->EntryID;
      
            if (strlen($EntryID) > 0){
                $resource = Mage::getSingleton('core/resource');
                $readConnection = $resource->getConnection('core_read');
                $writeConnection = $resource->getConnection('core_write');
            
                $delete_srg = "delete from exact_que2 where typee = 2 and id = '".$increment_id."'";
                $writeConnection->query( $delete_srg);
            }
          
    }
?>