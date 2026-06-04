<?php

    require_once($_SERVER["DOCUMENT_ROOT"].'/app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();


    $clientId         = '{'. Mage::getStoreConfig('exactonline/exactonline/exactonline', Mage::app()->getStore()).'}';
    $clientSecret         = Mage::getStoreConfig('exactonline/exactonline/exactonline2', Mage::app()->getStore());
    $redirectUri         = Mage::getBaseUrl().Mage::getStoreConfig('exactonline/exactonline/exactonline3', Mage::app()->getStore());
    $division        = Mage::getStoreConfig('exactonline/exactonline/exactonline4', Mage::app()->getStore());
    
    define('__REDIRECT_URL__',$redirectUri);
    define('__CLIENT_ID__',$clientId);
    define('__CLIENT_SECRET__',$clientSecret);
    
    
    $base_path = Mage::getBaseDir('base');
    $path = $base_path."/et/";
    
    $storage_path =  $base_path."/et/storage.json";
    
    require $path .'vendor/autoload.php';
    function getValue($key)
    {
        $base_path = Mage::getBaseDir('base');
        //$storage_path =  $base_path."/et/storage.json";
        $storage_path =  $_SERVER['DOCUMENT_ROOT']."/et/storage.json";
      
        $storage = json_decode(file_get_contents($storage_path), true);
        if (array_key_exists($key, $storage)) {
            return $storage[$key];
        }
        return null;
    }
    /**
     * Function to persist some data for the example
     * @param string $key
     * @param string $value
     */
    function setValue($key, $value)
    {
        $base_path = Mage::getBaseDir('base');
        //$storage_path =  $base_path."/et/storage.json";
        $storage_path =  $_SERVER['DOCUMENT_ROOT']."/et/storage.json";
        
        $storage       = json_decode(file_get_contents($storage_path), true);
        $storage[$key] = $value;
        file_put_contents($storage_path, json_encode($storage));
    }
    /**
     * Function to authorize with Exact, this redirects to Exact login promt and retrieves authorization code
     * to set up requests for oAuth tokens
     */
    function authorize()
    {
        $connection = new \Picqer\Financials\Exact\Connection();
        $connection->setRedirectUrl(__REDIRECT_URL__);
        $connection->setExactClientId(__CLIENT_ID__);
        $connection->setExactClientSecret(__CLIENT_SECRET__);
        $connection->redirectForAuthorization();
    }
    /**
     * Callback function that sets values that expire and are refreshed by Connection.
     *
     * @param \Picqer\Financials\Exact\Connection $connection
     */
    function tokenUpdateCallback(\Picqer\Financials\Exact\Connection $connection) {
        // Save the new tokens for next connections
        setValue('accesstoken', $connection->getAccessToken());
        setValue('refreshtoken', $connection->getRefreshToken());
        // Save expires time for next connections
        setValue('expires_in', $connection->getTokenExpires());
    }
    /**
     * Function to connect to Exact, this creates the client and automatically retrieves oAuth tokens if needed
     *
     * @return \Picqer\Financials\Exact\Connection
     * @throws Exception
     */
  
    
    function connect()
    {
        $connection = new \Picqer\Financials\Exact\Connection();
        $connection->setRedirectUrl(__REDIRECT_URL__);
        $connection->setExactClientId(__CLIENT_ID__);
        $connection->setExactClientSecret(__CLIENT_SECRET__);
        // Retrieves authorizationcode from database
        if (getValue('authorizationcode')) {
            $connection->setAuthorizationCode(getValue('authorizationcode'));
        }
        // Retrieves accesstoken from database
        if (getValue('accesstoken')) {
            $connection->setAccessToken(getValue('accesstoken'));
        }
        // Retrieves refreshtoken from database
        if (getValue('refreshtoken')) {
            $connection->setRefreshToken(getValue('refreshtoken'));
        }
        // Retrieves expires timestamp from database
        if (getValue('expires_in')) {
            $connection->setTokenExpires(getValue('expires_in'));
        }
        // Set callback to save newly generated tokens
        $connection->setTokenUpdateCallback('tokenUpdateCallback');
        // Make the client connect and exchange tokens
        try {
            $connection->connect();
        } catch (\Exception $e) {
           // sendMail();
            //file_put_contents($storage_path, "");
            
            

          
            $storage_json_link = Mage::getBaseDir()."/et/storage.json";
            unlink($storage_json_link);
            echo 'Could not connect to Exact: ' . $e->getMessage();
            echo "Please go back and try again";  
          
          
        }
        return $connection;
    }
    // If authorization code is returned from Exact, save this to use for token request
    if (isset($_GET['code']) && is_null(getValue('authorizationcode'))) {
        setValue('authorizationcode', $_GET['code']);
    }
    // If we do not have a authorization code, authorize first to setup tokens
    if (getValue('authorizationcode') === null) {
        authorize();
    }
    // Create the Exact client
    $connection = connect();
    // Get the journals from our administration
    $typee;
    $ide;
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
    
    
    try {
            $invoice_number_srg = "SELECT increment_id FROM  sales_flat_invoice WHERE increment_id NOT IN (SELECT invoice_id FROM exact_mag_invoices) ORDER BY entity_id DESC LIMIT 1;";
            $invoice_number = $readConnection->fetchOne($invoice_number_srg);

            $mag_total_price = $readConnection->fetchOne("SELECT round(grand_total,2) FROM  sales_flat_invoice WHERE increment_id = '".$invoice_number."'");

            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $items = $SalesEntry->filter("InvoiceNumber eq ".$invoice_number);


            $SalesEntry = $items[0];
            //var_dump((array)$SalesEntry);

//$array = (array)$SalesEntry;

            $array = json_decode(json_encode($SalesEntry), true);

            //var_dump($array);
            
            $exact_total = $array["AmountDC"];

            $insert_srg = "insert into exact_mag_invoices (invoice_id,mag_total,exact_total) values ('".$invoice_number."','".$mag_total_price."','".$exact_total."')";
            $writeConnection->query($insert_srg);
            //var_dump($SalesEntry["attributes"]);
            exit;

 
        
      
     

        
        
        
        
        
        
        
        
        
        
    } catch (\Exception $e) {
        //echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
        
        echo "<br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class='btn btn-danger'>".$e->getMessage()."</button>";
      
      
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
        
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
      
        $update_srg = "update exact_que2 set msg = '".$e->getMessage()."' where id = '".$ide."' and typee= ".$typee;

      
      
        $writeConnection->query($update_srg );
    }
     function get_gla_id(){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $srg = "select content from exact where definition = 'gla'";
        return $readConnection->fetchOne($srg);
    }

    function set_customer_exact_id($customer_id,$guid){
        
    }
    function set_client_id($customerId,$account_id){
        $customer = Mage::getModel('customer/customer')->load($customerId);
        $customer->setCustomerExactId($account_id);
        $customer->save();
        
        
    }
    

    
    function assign_magento_invoice_with_exact($magento_order_increment_id,$exact_order_id){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');

        $update_srg = "update sales_flat_invoice_grid set exact_invoice_id = '".$exact_order_id."' where order_increment_id = '".$magento_order_increment_id."'";
        $writeConnection->fetchOne($update_srg);



    }
    function getJournals($connection){
        $journals = new \Picqer\Financials\Exact\Journal($connection);
        $result   = $journals->get();
        
        Mage::log($result,null,"journals.txt");
        //foreach ($result as $journal) {
          //  echo 'Journal: ' . $journal->Description . '<br>';
        var_dump($result);
            
            //exit;
            
        //}
    }
    function getAccounts($connection){
        $accounts = new \Picqer\Financials\Exact\Account($connection);
        $result   = $accounts->get();
        
        Mage::log($result,null,"accounts.txt");
        //foreach ($result as $journal) {
        //  echo 'Journal: ' . $journal->Description . '<br>';
        ///var_dump($journal);
        
        //exit;
        
        //}
    }
    
    function create_journal($connection,$order_increment_id,$gla_account_guid,$customer_guid){
        
        
        $Journals = new \Picqer\Financials\Exact\Journal($connection);
        $Journals->Code = $order_increment_id;
        $Journals->GLAccount = $gla_account_guid;
        $Journals->Id = $order_increment_id;
        $Journals->Description = "Order NO : ".$order_increment_id;
        //$Journals->Creator = $customer_guid;
        //$Journals->Status = 20;
        $Journals->Type = 20;
        $jx = $Journals->save();
        
        var_dump($jx);
      }
    
    function get_customer_id($email){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        
        $srg = "select entity_id from customer_entity where email = '".$email."'";
       
        $snc = $readConnection->fetchOne($srg);
       
        return $snc;
    }
    
    function get_invoice_number_from_increment_id($increment_id,$readConnection){
        $srg = "select increment_id from sales_flat_invoice_grid where order_increment_id = '".$increment_id."'";
        return $readConnection->fetchOne($srg);
        
    }
    function get_credit_invoice_number_from_increment_id($increment_id,$readConnection){
        $srg = "SELECT increment_id FROM sales_flat_creditmemo_grid WHERE order_increment_id = '".$increment_id."'";
      

        return $readConnection->fetchOne($srg);
    }

    function get_start_point($readConnection)
    {
        $srg = "select count(customer_id) from exact_salesentry";
        return $readConnection->fetchOne($srg);
    }



    function set_point($i){
        echo $i."<br>";
    }
    
    function create_sales_entry($connection,$order_id)
    {
            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');
            $writeConnection = $resource->getConnection('core_write');
        
            $increment_id_srg = "select increment_id from sales_flat_order where entity_id = ".$order_id;
            $increment_id = $readConnection->fetchOne($increment_id_srg);


            $params = array("inc" => $increment_id);
            
            $url = Mage::getBaseUrl();
            $url = str_replace("index.php/","",$url);
            
            //$url = $url."production/create_invoice.php";
            
            //httpPost($url,$params);
      
      
      
            $order = Mage::getModel('sales/order')->load($order_id);
            $customer_id    = $order->getCustomerId();
            $customer_email = $order->getCustomerEmail();
            if (strlen($customer_id) == 0){
                $customer_id  =  get_customer_id($customer_email);
            }
            $invoice_tarihi_srg = "select created_at from sales_flat_invoice_grid where order_increment_id = '".$increment_id."'";
            $entry_date = $readConnection->fetchOne($invoice_tarihi_srg);
            $entry_date     = explode(" ",$entry_date)[0];
      
      
      
            $customer_name = $order->getCustomerName();
            
            $customerData = Mage::getModel('customer/customer')->load($customer_id);
            $client_id = $customerData->getCustomerExactId();      
            //$client_id = $customerData->getClientId(); 
      
            $Timestamp = strtotime($entry_date );
      
            $days_to_invoice = (int)$customerData->getDaysToInvoice();
            if ($days_to_invoice > 0){
              
            }
            else
            {
                $days_to_invoice = 15;
            }
      
      

      
      
            $TotalTimeStamp = strtotime('+ '.$days_to_invoice.' days', $Timestamp);
            $due_date =  date('Y-m-d', $TotalTimeStamp);

      
      
      
           // $customer_journal_code = $customerData->getJournalCode();
            $customer_journal_code = Mage::getStoreConfig('exactonline/exactonline/exactonline6', Mage::app()->getStore());
            //echo  "customer_journal_code---".$customer_journal_code;
          // $customer_journal_code = "50";
   

            $billingAddress = $order->getBillingAddress();
            $billing_country_id = $billingAddress->getCountryId();
            $vatCode = "";
           if ($billing_country_id == 'NL')
            {
                $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline7', Mage::app()->getStore());
            }
            else{
                $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline8', Mage::app()->getStore());
            }
      
      
      
      
            $shipping_cost = $order->getShippingAmount();
            if (strlen($client_id) == 0){
                $billingAddress = $order->getBillingAddress();
                $billing_company = $billingAddress->getCompany();
                $billing_firstname = $billingAddress->getFirstname();
                $billing_lastname = $billingAddress->getLastname();
                $billing_name = "";
                if (strlen( $billing_company) > 0){
                    $billing_name = $billing_company;
                }
                else{
                    $billing_name = $billing_firstname." ". $billing_lastname;
                }
                $customer = [];
                $customer["address"]   = $billingAddress->getStreet()[0];
                $customer["address2"]  = "";
                $customer["city"]           = $billingAddress->getCity();
                $customer["country"]        = $billingAddress->getCountryId();
                $customer["zipcode"]        = $billingAddress->getPostcode();
                $customer["name"]           = $billing_name;
                $customer["customerid"]     = $customer_id;
               // $client_id = create_new_account($connection,$customer);
            }
            $Incrementid = $order->getIncrementId();
            $BTW = $customerData->getVatNo();
      

      
            $GLAccount_id = $readConnection->fetchOne("select gla_id from exact_salesentry where customer_id = ".$customer_id." limit 1");
            if (strlen($GLAccount_id) == 0){
                $GLAccount_id  = "";
                //$GLAccount_id  = create_GlAccount($connection,$customer_id,$customer_name);
            }
            $srg = "insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values ('".$order_id."','".$Incrementid."','".$customer_id."','".$GLAccount_id."')";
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
                //$base_price = $item->getBasePrice();// / ($item->getQtyOrdered() * $oplage);
                $base_price = $item->getRowTotal();
                
                
              
                $base_discount_amount = $item->getDiscountAmount();
              
              
                
              
                $product_sku = explode("-",$product_sku)[0];
                
                $product_exact_id = get_product_id($product_sku);
                if (strlen($product_exact_id) == 0){
                    //$product_exact_id =  create_new_product($product_sku,$product_name,$connection);
                }
                $product = Mage::getModel('catalog/product')->load($product_id);
                $product_gla_id = $product->getProductGlaId();
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  $qty;
                $lines_arr_0["AmountFC"]  = ($base_price - $base_discount_amount);//$base_price;// ($base_price - $base_discount_amount) * $qty;
                $lines_arr_0["AmountDC"]  = ($base_price - $base_discount_amount);
                $lines_arr_0["GLAccount"] = $product_gla_id;
                $lines_arr_0["Description"] = $product_name;
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                
                $invoiceLines[] = $lines_arr_0;
            }
            
             $digitalpms_total = $readConnection->fetchOne("select digitalpms_total from sales_flat_order where increment_id = '".$increment_id."'");
            $hardwarepms_total = $readConnection->fetchOne("select hardpms_total from sales_flat_order where increment_id = '".$increment_id."'");
      
            if (strlen($digitalpms_total) > 0)
            {
                $product = Mage::getModel('catalog/product')->load(2868);
                $product_gla_id = $product->getProductGlaId();
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $digitalpms_total;
                $lines_arr_0["GLAccount"] = $product_gla_id;
                $lines_arr_0["Description"] = "Software Pms Control";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
            }  
           if (strlen($hardwarepms_total) > 0)
            {
                $product = Mage::getModel('catalog/product')->load(2869);
                $product_gla_id = $product->getProductGlaId();
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $hardwarepms_total;
                $lines_arr_0["GLAccount"] = $product_gla_id;
                $lines_arr_0["Description"] = "Hardware Pms Control";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
            } 
            
            if ($shipping_cost >= 0){
                $product_exact_id = get_product_id("Shipment");
                if (strlen($product_exact_id) == 0){
                    //$product_exact_id =  create_new_product("shipment","Shipment",$connection);
                }
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $shipping_cost;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                $lines_arr_0["GLAccount"] = $product_exact_id;
              
                $lines_arr_0["Description"] = "Shipping";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_0;
            }
      
      var_dump($invoiceLines);
      
      
    //exit;
      
      
      
      
      

            
            $grand_total = $order->getGrandTotal();
      
    
      //exit;
      
            $invoice_number = get_invoice_number_from_increment_id($Incrementid,$readConnection);
      

      
            
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $Incrementid;//$invoice_number;// $invoice_number;
            $SalesEntry->OrderNumber  = $Incrementid;
            $SalesEntry->InvoiceNumber  = $invoice_number;
            $SalesEntry->EntryDate = $entry_date;
            $SalesEntry->DueDate =   $due_date;
            //$SalesEntry->ReportingPeriod = "15";
            //$SalesEntry->ReportingYear = "2020";
            $SalesEntry->Journal = $customer_journal_code;
            //$SalesEntry->Journal = "cj-1508";;
      
              
           // $EntryNumber = get_start_point($readConnection);
            
            $SalesEntry->EntryNumber = $invoice_number;//$EntryNumber;
            $SalesEntry->SalesEntryLines = $invoiceLines;
            $SalesEntry->AmountFC        = $grand_total;
            $SalesEntry->AmountDC        = $grand_total;
            
            $snc = $SalesEntry->save();
            Mage::log($snc,null,"snc.txt");
      
      
            $EntryID =  $snc->EntryID;
      
            if (strlen($EntryID) > 0){
                   $resource = Mage::getSingleton('core/resource');
                   $readConnection = $resource->getConnection('core_read');
                   $writeConnection = $resource->getConnection('core_write');
            
                   $delete_srg = "delete from exact_que2 where typee = 0 and id = '".$order_id."'";
                   $writeConnection->query( $delete_srg);
            }
    }

    function get_updated_sales_lines($invoice_lines,$gla_code)
    {
          
          foreach ($invoice_lines as $invoice_line)
          {
                $gla_account_code = $invoice_line["GLAccount"];
                if ($gla_account_code == $gla_code)
                {
                    return $invoice_line;
                }
          }
    } 
    function control_grand_total($id,$connection)
    {
            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');
            $writeConnection = $resource->getConnection('core_write');
      
            $increment_id = $readConnection->fetchOne("select increment_id from sales_flat_order where entity_id = ".$id);
      
            $invoice_number = get_invoice_number_from_increment_id($increment_id,$readConnection);
          
        if ($invoice_number)
           {
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $items = $SalesEntry->filter("InvoiceNumber eq ".$invoice_number);
        
         
              $SalesEntry = $items[0];
      
              $exact_total = $SalesEntry->AmountDC;

              $update_srg = "update sales_flat_order set exact_value = '".$exact_total."' where increment_id = '".$increment_id."'";
              $writeConnection->query($update_srg);

              $delete_srg = "delete from exact_que2 where typee= 3 and id = '".$increment_id."'";
              $writeConnection->query($delete_srg);
           }  
              

 
      
    }


function create_credit_note($connection,$increment_id,$discount)
{
         
            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');
            $writeConnection = $resource->getConnection('core_write');
        
            $order_id_srg = "SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
            $order_id = $readConnection->fetchOne($order_id_srg);
  
            $order = Mage::getModel("sales/order")->load($order_id);
            
            $creditMemos = Mage::getResourceModel('sales/order_creditmemo_collection');
            $creditMemos->addFieldToFilter('order_id', $order->getId());
            $creditMemos->setOrder('created_at','DESC');
            $creditMemos->load();

    
            $credit_invoice_number = get_credit_invoice_number_from_increment_id($increment_id,$readConnection);

  
  
      
            $credit_note_tarih_srg = "SELECT created_at  FROM sales_flat_creditmemo_grid  WHERE order_increment_id = '".$increment_id."'";
            $entry_date = $readConnection->fetchOne($credit_note_tarih_srg);
      
            $order = Mage::getModel('sales/order')->load($order_id);
            $customer_id    = $order->getCustomerId();
            $customer_email = $order->getCustomerEmail();
            
            
            
            if (strlen($customer_id) == 0){
                $customer_id  =  get_customer_id($customer_email);
            }
      
      
            $entry_date     = explode(' ',$entry_date);
            $entry_date      = $entry_date [0];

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
            
            $billingAddress = $order->getBillingAddress();
            $billing_country_id = $billingAddress->getCountryId();
            echo $billing_country_id;

              $vatCode = "";
           if ($billing_country_id == 'NL')
            {
                $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline7', Mage::app()->getStore());
            }
            else{
                $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline8', Mage::app()->getStore());
            }
  
      
      
            $shipping_cost = $readConnection->fetchOne("select shipping_amount from sales_flat_creditmemo where increment_id = '".$credit_invoice_number."'");
  
  
  
  
  
  
            if (strlen($client_id) == 0){

               
            }
            $Incrementid = $order->getIncrementId();
            $BTW = $customerData->getVatNo();
            $GLAccount_id = $readConnection->fetchOne('select gla_id from exact_salesentry where customer_id = '.$customer_id);
            if (strlen($GLAccount_id) == 0){
                
                $GLAccount_id = '';
            }
  
  
  
  
  
  
            $srg = 'insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values 
                          ("'.$order_id.'","'.$Incrementid.'","'.$customer_id.'","'.$GLAccount_id.'")';
            $writeConnection->query($srg);
            $invoiceLines = [];
  
            
  // bas 
  
    foreach ($creditMemos as $item)
{
    
      $id             = $item->getEntityId();
    
  
      $item_result = $readConnection->fetchAll("SELECT name,sku,price,qty,row_total,order_item_id,product_id FROM sales_flat_creditmemo_item WHERE parent_id = ".$id);
      
      if (count($item_result) == 0)
      {
        
      }
      else
      {
        foreach ($item_result as $item_res)
        {
          $product_name   = $item_res["name"];
          $product_sku    = $item_res["sku"];
          $product_price  = number_format($item_res["price"],2);
          $qty            = (int)$item_res["qty"];  
          $row_total      = number_format($item_res["row_total"],2); 
          $order_item_id  = $item_res["order_item_id"];
          $product_id     = $item_res["product_id"];
          $quote_item_id  = $item_res["order_item_id"];
          
          $product = Mage::getModel('catalog/product')->load($product_id);
          $product_gla_id = $product->getProductGlaId();
        
          $lines_arr_0              = array();
          $lines_arr_0["Quantity"]  =  $qty;
          $lines_arr_0["AmountFC"]  =  $row_total * -1;
          $lines_arr_0["GLAccount"] = $product_gla_id;
          $lines_arr_0["Description"] = $product_name;
          $lines_arr_0["VATCode"] = $vatCode;//"2";


          $invoiceLines[] = $lines_arr_0;
        }
      }
}
  
  // bit
                $product_exact_id = get_product_id("shipment");
                
                $lines_arr_1              = array();
                $lines_arr_1["Quantity"]  = 1;
                $lines_arr_1["AmountFC"]  = -1 * $shipping_cost;
                $lines_arr_1["GLAccount"] = $product_exact_id;
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
                $lines_arr_1["Description"] = "Shipping";
                $lines_arr_1["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_1;
           

            
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $Incrementid;//$credit_invoice_number;
            $SalesEntry->OrderNumber  = $Incrementid;
            $SalesEntry->InvoiceNumber  = $credit_invoice_number;
            $SalesEntry->EntryDate = $entry_date;
            $SalesEntry->DueDate =   $due_date;
            //$SalesEntry->ReportingPeriod = "15";
            //$SalesEntry->ReportingYear = "2020";
            $SalesEntry->Journal = $customer_journal_code;
            //$SalesEntry->Journal = "cj-1508";;
      
            //$EntryNumber = get_start_point($readConnection);
            
            $SalesEntry->EntryNumber = $credit_invoice_number;//$EntryNumber ;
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

function update_credit_note($connection,$increment_id,$discount)
{
         
            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');
            $writeConnection = $resource->getConnection('core_write');
        
            $order_id_srg = "SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
            $order_id = $readConnection->fetchOne($order_id_srg);
  
            $order = Mage::getModel("sales/order")->load($order_id);
            
            $creditMemos = Mage::getResourceModel('sales/order_creditmemo_collection');
            $creditMemos->addFieldToFilter('order_id', $order->getId());
            $creditMemos->setOrder('created_at','DESC');
            $creditMemos->load();

    
            $credit_invoice_number = get_credit_invoice_number_from_increment_id($increment_id,$readConnection);

  
  
      
            $credit_note_tarih_srg = "SELECT created_at  FROM sales_flat_creditmemo_grid  WHERE order_increment_id = '".$increment_id."'";
            $entry_date = $readConnection->fetchOne($credit_note_tarih_srg);
      
            $order = Mage::getModel('sales/order')->load($order_id);
            $customer_id    = $order->getCustomerId();
            $customer_email = $order->getCustomerEmail();
            
            
            
            if (strlen($customer_id) == 0){
                $customer_id  =  get_customer_id($customer_email);
            }
      
      
            $entry_date     = explode(' ',$entry_date);
            $entry_date      = $entry_date [0];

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
            
            $billingAddress = $order->getBillingAddress();
            $billing_country_id = $billingAddress->getCountryId();
            echo $billing_country_id;

              $vatCode = "";
           if ($billing_country_id == 'NL')
            {
                $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline7', Mage::app()->getStore());
            }
            else{
                $vatCode =  Mage::getStoreConfig('exactonline/exactonline/exactonline8', Mage::app()->getStore());
            }
  
      
      
            $shipping_cost = $readConnection->fetchOne("select shipping_amount from sales_flat_creditmemo where increment_id = '".$credit_invoice_number."'");
  
  
  
  
  
  
            if (strlen($client_id) == 0){

               
            }
            $Incrementid = $order->getIncrementId();
            $BTW = $customerData->getVatNo();
            $GLAccount_id = $readConnection->fetchOne('select gla_id from exact_salesentry where customer_id = '.$customer_id);
            if (strlen($GLAccount_id) == 0){
                
                $GLAccount_id = '';
            }
  
  
  
  
  
  
            $srg = 'insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values 
                          ("'.$order_id.'","'.$Incrementid.'","'.$customer_id.'","'.$GLAccount_id.'")';
            $writeConnection->query($srg);
            $invoiceLines = [];
  
            
  // bas 
  
    foreach ($creditMemos as $item)
{
    
      $id             = $item->getEntityId();
    
  
      $item_result = $readConnection->fetchAll("SELECT name,sku,price,qty,row_total,order_item_id,product_id FROM sales_flat_creditmemo_item WHERE parent_id = ".$id);
      
      if (count($item_result) == 0)
      {
        
      }
      else
      {
          foreach ($item_result as $item_res)
          {
              
              $product_name   = $item_res["name"];
              $product_sku    = $item_res["sku"];
              $product_price  = number_format($item_res["price"],2,",","");
              $product_price = str_replace(",",".",$product_price);
            
            
              $qty            = (int)$item_res["qty"];  
              $row_total      = number_format($item_res["row_total"],2,",",""); 
              $row_total = str_replace(",",".",$row_total);
            
            
              
              $order_item_id  = $item_res["order_item_id"];
              $product_id     = $item_res["product_id"];
              $quote_item_id  = $item_res["order_item_id"];

              $product = Mage::getModel('catalog/product')->load($product_id);
              $product_gla_id = $product->getProductGlaId();

              $lines_arr_0              = array();
              $lines_arr_0["Quantity"]  =  $qty;
              $lines_arr_0["AmountFC"]  =  $row_total * -1;
            
            
              //$lines_arr_0["AmountFC"] = -2594.60;
              $lines_arr_0["GLAccount"] = $product_gla_id;
              $lines_arr_0["Description"] = $product_name;
              $lines_arr_0["VATCode"] = $vatCode;//"2";


              $invoiceLines[] = $lines_arr_0;
          }
          
        
        
        
        
        
      }
}
  
  // bit
                $product_exact_id = get_product_id("shipment");
                
                $lines_arr_1              = array();
                $lines_arr_1["Quantity"]  = 1;
                $lines_arr_1["AmountFC"]  = -1 * $shipping_cost;
                $lines_arr_1["GLAccount"] = $product_exact_id;
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
                $lines_arr_1["Description"] = "Shipping";
                $lines_arr_1["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_1;
  
  
  var_dump($invoiceLines);


           
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $items = $SalesEntry->filter("InvoiceNumber eq ".$credit_invoice_number);
            $SalesEntry = $items[0];
            
            
           // $SalesEntry->delete();

            
            $SalesEntryLines = $SalesEntry->SalesEntryLines;
          
            $a = 0;
            foreach ($SalesEntryLines as $SalesEntryLine)
            {
              $salesorderline        = new \Picqer\Financials\Exact\SalesEntryLine($connection);
              $s                     = $salesorderline->find($SalesEntryLine->ID);
              
              $GLAccountCode = $s->GLAccount;
              $get_invoice_line = $invoiceLines[$a];
          
              $p_price = $get_invoice_line["AmountFC"];
              $p_VATCode = (int)$get_invoice_line["VATCode"];
              
             
              $s->EntryID = $s->EntryID;
              $s->GLAccount = $get_invoice_line["GLAccount"];
              $s->VATBaseAmountDC = $p_price;
              $s->VATBaseAmountFC = $p_price;
              $s->AmountDC = $p_price;
              $s->AmountFC = $p_price;
              
              $s->Description = $get_invoice_line["Description"];
                
                  if ($p_VATCode == 0)
                  {
                    $s->VATAmountDC = 0;
                    $s->VATAmountFC = 0;
                  }
                  
                  if ($p_VATCode == 2)
                  {
                    $s->VATAmountDC = $p_price * 0.21;
                    $s->VATAmountFC = $p_price * 0.21;
                  }
                  
                  $snc2 = $s->save();
              $a++;
            }
  //exit;
  //
  
  $salesorderline        = new \Picqer\Financials\Exact\SalesEntryLine($connection);
  $salesorderline->EntryID = "";
              
              $GLAccountCode = $salesorderline->GLAccount;
              $get_invoice_line = $invoiceLines[2];
          
              $p_price = $get_invoice_line["AmountFC"];
              $p_VATCode = (int)$get_invoice_line["VATCode"];
              
             
        
              $salesorderline->GLAccount = $get_invoice_line["GLAccount"];
              $salesorderline->VATBaseAmountDC = $p_price;
              $salesorderline->VATBaseAmountFC = $p_price;
              $salesorderline->AmountDC = $p_price;
              $salesorderline->AmountFC = $p_price;
              
              $salesorderline->Description = $get_invoice_line["Description"];
                
                  if ($p_VATCode == 0)
                  {
                    $salesorderline->VATAmountDC = 0;
                    $salesorderline->VATAmountFC = 0;
                  }
                  
                  if ($p_VATCode == 2)
                  {
                    $salesorderline->VATAmountDC = $p_price * 0.21;
                    $salesorderline->VATAmountFC = $p_price * 0.21;
                  }
                  
                  $snc2 = $salesorderline->save();
  
  //
  
  
  
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $Incrementid;//$credit_invoice_number;
            $SalesEntry->OrderNumber  = $Incrementid;
           // $SalesEntry->InvoiceNumber  = $credit_invoice_number;
            $SalesEntry->EntryDate = $entry_date;
            $SalesEntry->DueDate =   $due_date;
            //$SalesEntry->ReportingPeriod = "15";
            //$SalesEntry->ReportingYear = "2020";
            $SalesEntry->Journal = $customer_journal_code;
            //$SalesEntry->Journal = "cj-1508";;
      
            //$EntryNumber = get_start_point($readConnection);
            
            $SalesEntry->EntryNumber = $credit_invoice_number;//$EntryNumber ;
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



    
    function httpPost($url,$params) {
        $postData = '';
        foreach($params as $k => $v) {
            $postData .= $k . '='.$v.'&';
        }
        rtrim($postData, '&');
        
        $ch = curl_init();
        
        curl_setopt($ch,CURLOPT_URL,$url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch,CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, count($postData));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        
        $output=curl_exec($ch);
        
        curl_close($ch);
       
    }
    

    
    function filter_salesentry($connection,$order_id,$readConnection,$writeConnection)
    {
        $snc;
          $increment_id_srg = "SELECT increment_id FROM sales_flat_invoice_grid WHERE order_increment_id = (SELECT increment_id FROM sales_flat_order WHERE entity_id = ".$order_id.")";
        $increment_id = $readConnection->fetchOne($increment_id_srg);
        echo $increment_id;
        
        $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
        $items = $SalesEntry->filter("InvoiceNumber eq ".$increment_id);

        $item_count = count($items);

        if ($item_count == 1)
        {
            $delete_srg = "delete from exact_que2 where typee = 0 and id = ".$order_id;
            $writeConnection->query($delete_srg);
            $snc = "true";
        }
        else
        {
            $snc = "false";
        }
        return $snc;
        
        
    }

    function filter_creditmemo($connection,$order_id,$readConnection,$writeConnection)
    {
        $snc;
          $increment_id_srg = "SELECT increment_id FROM sales_flat_creditmemo_grid WHERE order_increment_id = '".$order_id."'";
        $increment_id = $readConnection->fetchOne($increment_id_srg);
        echo $increment_id;
        
        $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
        $items = $SalesEntry->filter("InvoiceNumber eq ".$increment_id);

        $item_count = count($items);

        if ($item_count == 1)
        {
            $delete_srg = "delete from exact_que2 where typee = 2 and id = '".$order_id."'";
            $writeConnection->query($delete_srg);
            $snc = "true";
        }
        else
        {
            $snc = "false";
        }
        return $snc;
        
        
    }



    
    function set_product_exact_id($sku,$guid){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'";
        $id = $readConnection->fetchOne($srg );

        $update_srg = "update catalog_product_entity_varchar set value = '".$guid."'  where entity_id = ".$id ." and attribute_id = 288";
        $writeConnection->query($update_srg);
        

    }
    function create_new_product($productcode,$name,$connection){
        $item = new \Picqer\Financials\Exact\Item($connection);
        $item->Code = $productcode;
        $item->CostPriceStandard = "100";
        $item->Description = $name;
        $item->IsSalesItem = true;
        //$item->SalesVatCode = 'VH';
        $snc = $item->save();
        $ID = $snc->ID;
        Mage::log($ID,null,"new9.txt");
        set_product_exact_id($productcode,$ID);
     
    }
    
    
    
    function get_product_id($sku){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $sku = explode("-",$sku)[0];
        $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'";
        $id = $readConnection->fetchOne($srg );
        
        $_product = Mage::getModel('catalog/product')->load($id);
        return $_product->getProductGlaId();
    }
    
    function get_credit_line($order_id,$connection){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $order = Mage::getModel('sales/order')->loadByIncrementId($order_id);
        $customer_id = $order->getCustomerId();
        $customerData = Mage::getModel('customer/customer')->load($customer_id);
        $client_id = $customerData->getClientId();
        
        $account = new \Picqer\Financials\Exact\Account($connection);
        $acc = $account->find($client_id);
        $limit = (float)$acc->CreditLinePurchase;
        
        $grand_total = (float)$order->getGrandTotal();
        
        if ($limit >= $grand_total){
            sendto_creditok($order_id);
        }
        if ($limit < $grand_total){
            sendto_nocreditlimit($order_id);
        }
        
        $delete_srg = "delete from exact_que2 where typee=1 and id = '".$order_id."'";
        $writeConnection->query($delete_srg);
        
    }
    
    function sendto_nocreditlimit($order_number){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $update_srg = "update infogratic_uploadfilelist set nocreditlimit = 1 where order_id2 = '".$order_number."'";
        $writeConnection->query($update_srg);
    }
    function sendto_creditok($order_number){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $update_srg = "update infogratic_uploadfilelist set waitingforfile = 1 where order_id2 = '".$order_number."' and status = 1";
        $writeConnection->query($update_srg);
        
        $update_srg = "update infogratic_uploadfilelist set customerdidntupload = 1 where order_id2 = '".$order_number."' and status = 0";
        $writeConnection->query($update_srg);
    }
    
    function create_GeneralJournalEntryLines($connection){
        echo "1".PHP_EOL;
        
        $GeneralJournalEntryLines = new \Picqer\Financials\Exact\GeneralJournalEntryLines($connection);
        echo "2".PHP_EOL;
        $GeneralJournalEntryLines->AmountFC = "150";
        echo "3".PHP_EOL;
        $GeneralJournalEntryLines->Quantity = 1;
        $GeneralJournalEntryLines->OurRef = "12345";
        $snc = $GeneralJournalEntryLines->save();
        var_dump($snc);
        
    }
    
    function create_GlAccount($connection,$customer_id,$customer_name){
        
        $GLAccounts = new \Picqer\Financials\Exact\GLAccount($connection);
        $GLAccounts->Code           = $customer_id;
        $GLAccounts->Description    = $customer_name;
        $GLAccounts->Type           = 90;
        $GLAccounts->IsBlocked      = false;
       // $GLAccounts->VATCode      = $BTW;
        $snc = $GLAccounts->save();
        return $snc->ID();
        
    }
    
    

    
    

?>
