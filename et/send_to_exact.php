<?php
    include("../code/productionprocess/connection.php");
    include("../code/productionprocess/fetch.php");
    
 
    $clientId         = '{73774671-4257-4458-bcfa-0dbc665a4e11}';
    $clientSecret         = 'Ghi46YMkVz7o';
    $redirectUri         = 'https://ttrepro.nl/et/b.php';
    $division        = '653886';//eski ttrepro
    $division        = "3657882";//yeni ttrepro
    
    
    
    
    define('__REDIRECT_URL__',$redirectUri);
    define('__CLIENT_ID__',$clientId);
    define('__CLIENT_SECRET__',$clientSecret);
    
    
    
    $storage_path =  "/www/wwwroot/ttrepro.nl/et/storage.json";
    
    require '/www/wwwroot/ttrepro.nl/vendor/autoload.php';
    function getValue($key)
    {
       
        //$storage_path =  $base_path."/et/storage.json";
        $storage_path =  "/www/wwwroot/ttrepro.nl/et/storage.json";
      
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
  
        //$storage_path =  $base_path."/et/storage.json";
        $storage_path =  "/www/wwwroot/ttrepro.nl/et/storage.json";
        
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
        
        $connection->setDivision("3657882");
        
        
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
            
            

          
            $storage_json_link = "/www/wwwroot/ttrepro.nl/et/storage.json";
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
    
    
    try {
 
        echo "basla";
        //exit;
      
          //$SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
          //$sales_entry = $SalesEntry->find("f7be4a2e-752d-46ce-9a00-5f7cfaeee5b0");
      
         // var_dump($sales_entry);
          
      
      
      
          /*$sales_entries = $SalesEntry->filter('', '', 'EntryID, EntryNumber',['$top'=> 1000000]);
          $writeConnection->query("delete from ttrepro_records");
      
          foreach ($sales_entries as $sales_entry)
          {
              $sales_attribute = $sales_entry->attributes();
              $EntryID = $sales_attribute["EntryID"];
              $EntryNumber = $sales_attribute["EntryNumber"];
          
              $insert_srg = "insert into ttrepro_records (EntryID,EntryNumber) values ('".$EntryID."','".$EntryNumber."')";
              $writeConnection->query($insert_srg);
            
          }*/
      
        
      
     
      
      
     ///  exit;
       $select_srg = "SELECT DISTINCT(order_id),typee,'0' as discount  FROM alisener_exactlog WHERE typee = 0
                        UNION
                        SELECT DISTINCT(order_id),typee,discount  FROM alisener_exactlog WHERE typee = 2
                        UNION
                      SELECT DISTINCT(order_id),typee,'0' as discount  FROM alisener_exactlog WHERE typee = 1
                      UNION
                      SELECT DISTINCT(order_id),typee, discount  FROM alisener_exactlog WHERE typee = 3";
        $result = fetchAll($mysqli,$select_srg);
      
    
      
     
   
    

        if (count($result) > 0){
            foreach ($result as $res){
                $type = (int)$res["typee"];
                $id   = $res["order_id"];
                $discount = (float)$res["discount"];
              
                $order_increment_id = fetchOne($mysqli,"select increment_id from sales_order where entity_id = ".$id);

              echo "<button class='btn btn-info'>Active Order ID : ".$order_increment_id."</button>";
                
              
                $ide = $id;
                $typee = $type;
       
                if ($type == 3)
                {
                  echo "3";
               
                    control_grand_total($id,$connection);
                }
              
              
              
                if ($type == 1){
                    
                    get_credit_line($id,$connection);
                }
                if ($type == 0){
           
                   
                    $varmi = filter_salesentry($connection,$id,$mysqli);
                  
				
                  
                    if ($varmi == 'false'){
                        create_sales_entry($connection,$id,$mysqli);
                    }
                    if ($varmi == 'true')
                    {
                        update_sales_entry($connection,$id,$mysqli);
                    }
                }
                if ($type == 2){
                    $varmi = filter_creditmemo($connection,$id,$mysqli);
                    
                    if ($varmi == 'false')
                    {
                         create_credit_note($connection,$id,$discount,$mysqli); 
                    }
                    if ($varmi == 'true')
                    {
                         update_credit_note($connection,$id,$discount,$mysqli); 
                    }
                  
                  
                  
                  
                    
                }
            }
        }
    
        

      
        
    // header("Location: ".$base_url."admin_productionprocess/adminhtml_productionprocessbackend/index/key/dcfbff49fa16babcf14b94d8d5c10506/");
        
        
        
        
        
        
        
        
        
        
        
        
    } catch (\Exception $e) {
        //echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
        
        echo "<br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class='btn btn-danger'>".$e->getMessage()."</button>";
      
      
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
    
      
        $update_srg = "update alisener_exactlog set msg = '".$e->getMessage()."' where id = '".$ide."' and typee= ".$typee;
        $mysqli->query($update_srg );
    }
     function get_gla_id(){
        $srg = "select content from exact where definition = 'gla'";
        return $readConnection->fetchOne($srg);
    }

    function set_customer_exact_id($customer_id,$guid){
        
    }
    function set_client_id($mysqli,$customerId,$account_id){
        $customer = Mage::getModel('customer/customer')->load($customerId);
        $customer->setCustomerExactId($account_id);
        $customer->save();
        
        
    }
    
    function create_new_account($connection,$customer){
        $account = new \Picqer\Financials\Exact\Account($connection);
        $account->AddressLine1 = $customer['address'];
        $account->AddressLine2 = $customer['address2'];
        $account->City = $customer['city'];
        $account->Code = $customer['customerid'];
        $account->Country = $customer['country'];
        $account->IsSales = 'true';
        $account->Name = $customer['name'];
        $account->Postcode = $customer['zipcode'];
        $account->Status = 'C';
        $snc = $account->save();
        
        set_client_id($customer['customerid'],$snc->ID);
        return $snc->ID;
        
        
    }
    
    function assign_magento_invoice_with_exact($magento_order_increment_id,$exact_order_id){
        $update_srg = "update sales_invoice_grid set exact_invoice_id = '".$exact_order_id."' where order_increment_id = '".$magento_order_increment_id."'";
        $writeConnection->fetchOne($update_srg);



    }
    function getJournals($connection){
        $journals = new \Picqer\Financials\Exact\Journal($connection);
        $result   = $journals->get();
        

        //foreach ($result as $journal) {
          //  echo 'Journal: ' . $journal->Description . '<br>';
        var_dump($result);
            
            //exit;
            
        //}
    }
    function getAccounts($connection){
        $accounts = new \Picqer\Financials\Exact\Account($connection);
        $result   = $accounts->get();
        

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
        $srg = "select entity_id from customer_entity where email = '".$email."'";
        $snc = $readConnection->fetchOne($srg);
       
        return $snc;
    }
    
    function get_invoice_number_from_increment_id($increment_id,$mysqli){
        $srg = "select increment_id from sales_invoice_grid where order_increment_id = '".$increment_id."'";
        return fetchOne($mysqli,$srg);
        
    }
    function get_credit_invoice_number_from_increment_id($increment_id,$mysqli){
        $srg = "SELECT increment_id FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."'";
      

        return fetchOne($mysqli,$srg);
    }

    function get_start_point($readConnection)
    {
        $srg = "select count(customer_id) from exact_salesentry";
        return $readConnection->fetchOne($srg);
    }



    function set_point($i){
        echo $i."<br>";
    }
    
    function create_sales_entry($connection,$order_id,$mysqli)
    {
        $connection->setDivision(3657882);
        
            $increment_id_srg = "select increment_id from sales_order where entity_id = ".$order_id;
            $increment_id = fetchOne($mysqli,$increment_id_srg);


            $customer_id_srg = "select customer_id from sales_order where entity_id = ".$order_id;
            $customer_id = fetchOne($mysqli,$customer_id_srg);
            
            $customer_email_srg = "select customer_email from sales_order where entity_id = ".$order_id;
            $customer_email = fetchOne($mysqli,$customer_email_srg);
            
          
            if (strlen($customer_id) == 0){
                //$customer_id  =  get_customer_id($customer_email);
            }
            $invoice_tarihi_srg = "select created_at from sales_invoice_grid where order_increment_id = '".$increment_id."'";
            $entry_date = fetchOne($mysqli,$invoice_tarihi_srg);
            $entry_date     = explode(" ",$entry_date)[0];
      
      
      
            $customer_name_srg = "SELECT customer_name FROM sales_order_grid where entity_id = ".$order_id;
            $customer_name = fetchOne($mysqli,$customer_name_srg);
            
            
            
            
            $client_id_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'customer_exact_id')";
            $client_id = fetchOne($mysqli,$client_id_srg);     
            
            $Timestamp = strtotime($entry_date );
      
            $days_to_invoice_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'days_to_invoice')";
            $days_to_invoice = (int)fetchOne($mysqli,$days_to_invoice_srg); 
            
            if ($days_to_invoice > 0){
              
            }
            else
            {
                $days_to_invoice = 15;
            }
      
      

      
      
            $TotalTimeStamp = strtotime('+ '.$days_to_invoice.' days', $Timestamp);
            $due_date =  date('Y-m-d', $TotalTimeStamp);

           // $customer_journal_code = $customerData->getJournalCode();
            $customer_journal_code = 50;
            //echo  "customer_journal_code---".$customer_journal_code;
          // $customer_journal_code = "50";
   
            $billing_address_id_srg = "select billing_address_id from sales_order where entity_id = ".$order_id;
            $billing_address_id = fetchOne($mysqli,$billing_address_id_srg);
            
            $billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
            $billingAddress = fetchAll($mysqli,$billingAddress_srg);
            
         
            if (count($billingAddress)  > 0)
            {
                $billingAddress = $billingAddress[0];
            }
            
            $billing_country_id = $billingAddress["country_id"];
            $vatCode = "";
            
            
            $tax_amount_srg = "select tax_amount from sales_order where entity_id = ".$order_id;
        
            $tax_amount = fetchOne($mysqli,$tax_amount_srg);
            if ((float)$tax_amount > 0)
            {
                 $vatCode =  2;
            }
            else{
                $vatCode =  0;
            }
            
            
            
          
      
            $shipping_cost_srg = "select shipping_amount from sales_order where entity_id = ".$order_id;
            $shipping_cost = fetchOne($mysqli,$shipping_cost_srg);
            if (strlen($client_id) == 0){
         
                $billing_company = $billingAddress["company"];
                $billing_firstname = $billingAddress["firstname"];
                $billing_lastname =  $billingAddress["lastname"]; 
                $billing_name = "";
                if (strlen( $billing_company) > 0){
                    $billing_name = $billing_company;
                }
                else{
                    $billing_name = $billing_firstname." ". $billing_lastname;
                }
                $customer = [];
                $customer["address"]   = $billingAddress["street"];
                $customer["address2"]  = "";
                $customer["city"]           = $billingAddress["city"];
                $customer["country"]        = $billingAddress["country_id"];
                $customer["zipcode"]        = $billingAddress["postcode"];
                $customer["name"]           = $billing_name;
                $customer["customerid"]     = $customer_id;
               // $client_id = create_new_account($connection,$customer);
            }
            $Incrementid = $increment_id;
            $BTW_srg =  "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'taxvat')";
            $BTW = fetchOne($mysqli,$BTW_srg);
    
      
            $GLAccount_id = fetchOne($mysqli,"select gla_id from exact_salesentry where customer_id = ".$customer_id." limit 1");
            if (strlen($GLAccount_id) == 0){
                $GLAccount_id  = "";
                //$GLAccount_id  = create_GlAccount($connection,$customer_id,$customer_name);
            }
            $srg = "insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values ('".$order_id."','".$Incrementid."','".$customer_id."','".$GLAccount_id."')";
            $mysqli->query($srg);
            $invoiceLines = [];
            
            $order_items_srg = "select * from sales_order_item where order_id = ".$order_id;
            $order_items = fetchAll($mysqli,$order_items_srg);
            
            foreach ($order_items as $item)
            {
                $product_id = $item["product_id"];
                $product_name = $item["name"];
                $order_products[] = $product_name;
                $product_sku = $item["sku"];
                $qty = $item["qty_ordered"];
                 
                $base_price = $item["row_total"];
                $base_discount_amount = $item["discount_amount"];
                $product_sku = explode("-",$product_sku)[0];
                
                $product_exact_id = get_product_exact_id($product_id,$mysqli);
                 
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  (int)$qty;
                $amount_fc = ($base_price - $base_discount_amount);
                $amount_fc = round($amount_fc,2);
                
                $lines_arr_0["AmountFC"]  = $amount_fc;//$base_price;// ($base_price - $base_discount_amount) * $qty;
                $lines_arr_0["AmountDC"]  = $amount_fc;//$base_price;// ($base_price - $base_discount_amount) * $qty;
                $lines_arr_0["GLAccount"] = $product_exact_id;
                $lines_arr_0["Description"] = $product_name;
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                
                $invoiceLines[] = $lines_arr_0;
            }
            
            
            $digitalpms_total = (float)fetchOne($mysqli,"select softwarepms from sales_order where increment_id = '".$increment_id."'");
            $hardwarepms_total = (float)fetchOne($mysqli,"select hardwarepms from sales_order where increment_id = '".$increment_id."'");
            $packagingfee_total = (float)fetchOne($mysqli,"select extrafee from sales_order where increment_id = '".$increment_id."'");
            $toeslag_total = (float)fetchOne($mysqli,"select toeslag from sales_order where increment_id = '".$increment_id."'");
            
            
                
                
                
            
           /* if ($digitalpms_total > 0)
            {
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $digitalpms_total;
                $lines_arr_0["GLAccount"] = "f040dba5-71fe-41d6-8ed6-367934d70b5b";
                $lines_arr_0["Description"] = "Software Pms Control";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
            }  
           if ($hardwarepms_total  > 0)
            {
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $hardwarepms_total;
                $lines_arr_0["GLAccount"] = "af4dbc6f-3e2f-43c9-98b4-0b576fa58c43";
                $lines_arr_0["Description"] = "Hardware Pms Control";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
            } */
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $toeslag_total;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                //$lines_arr_0["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                $lines_arr_0["GLAccount"] = "616d3c3f-c508-4753-9b79-0d163cc61156";
              
              
              
              
                $lines_arr_0["Description"] = "Spoedtoeslag";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
                
            
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $packagingfee_total;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                //$lines_arr_0["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                $lines_arr_0["GLAccount"] = "00221eca-4ee0-42c7-96f7-8fb2f7be19bc";
              
                $lines_arr_0["Description"] = "Verpakkingkosten";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
                
            
            
            //if ($shipping_cost >= 0){
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $shipping_cost;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                //$lines_arr_0["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                $lines_arr_0["GLAccount"] = "a637a4ae-4668-4113-963f-6368c0f05ca7";
              
              
                $lines_arr_0["Description"] = "Verzendkosten";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_0;
            //}
            
            
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $digitalpms_total;
                //$lines_arr_0["GLAccount"] = "f040dba5-71fe-41d6-8ed6-367934d70b5b";
                $lines_arr_0["GLAccount"] = "b1e3150e-a654-41f0-9058-9fb5cde68e06";
                
                
                $lines_arr_0["Description"] = "Digitale PMS controle";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
                
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $hardwarepms_total;
                //$lines_arr_0["GLAccount"] = "af4dbc6f-3e2f-43c9-98b4-0b576fa58c43";
                $lines_arr_0["GLAccount"] = "5fd041b4-476d-449c-a74d-1f35f013a537";
                
                
                $lines_arr_0["Description"] = "Geprint PMS controle";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
        
        echo $connection->getDivision();
  
                
    var_dump($invoiceLines);
      //exit;
    



            $grand_total_srg = "select grand_total from sales_order where entity_id = ".$order_id;
            $grand_total = fetchOne($mysqli,$grand_total_srg);
      
    
      //exit;
      
            $invoice_number = get_invoice_number_from_increment_id($Incrementid,$mysqli);
        
        echo $invoice_number;
        echo "<br>";
        echo $client_id;
        echo "<br>";
         echo  $customer_journal_code;

        echo "<br>";
        echo $increment_id;
       echo "<br>";
       echo $invoice_number;

            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $increment_id;//$invoice_number;// $invoice_number;
            $SalesEntry->OrderNumber  = $increment_id;
            $SalesEntry->InvoiceNumber  = $invoice_number;
            $SalesEntry->EntryDate = $entry_date;
            $SalesEntry->DueDate =   $due_date;
            //$SalesEntry->ReportingPeriod = "15";
            //$SalesEntry->ReportingYear = "2020";
            $SalesEntry->Journal = $customer_journal_code;
            //$SalesEntry->Journal = "cj-1508";;
      
              
           // $EntryNumber = get_start_point($readConnection);
            
            $SalesEntry->EntryNumber        = $invoice_number;//$EntryNumber;
            $SalesEntry->SalesEntryLines    = $invoiceLines;
            $SalesEntry->AmountFC           = $grand_total;
            $SalesEntry->AmountDC           = $grand_total;
          
            $snc = $SalesEntry->save();
            var_dump($snc);
          
      
      
            $EntryID =  $snc->EntryID;
            $exact_total = round($snc->AmountFC,2);
            
                
            echo "order id : ".$order_id."<br>";
            echo "entry_id : ".$EntryID."<br>";
            echo "exact_total : ".$exact_total."<br>";
             
                
            if (strlen($EntryID) > 0){
                   $order_grand_total_srg = "SELECT round(grand_total,2) FROM sales_order WHERE entity_id = ".$order_id;
                   $order_grand_total = fetchOne($mysqli,$order_grand_total_srg);
                   
                   echo "compare : ".$exact_total."-----".$order_grand_total."<br>";
                   
                   if ($order_grand_total == $exact_total)
                   {
                       $delete_srg = "delete from alisener_exactlog where typee = 0 and order_id = '".$order_id."'";
                       echo $delete_srg;
                       $mysqli->query( $delete_srg);
                   }
                   
                   
            }
            exit;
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
      
            $increment_id = $readConnection->fetchOne("select increment_id from sales_order where entity_id = ".$id);
      
            $invoice_number = get_invoice_number_from_increment_id($increment_id,$readConnection);
          
        if ($invoice_number)
           {
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $items = $SalesEntry->filter("InvoiceNumber eq ".$invoice_number);
        
         
              $SalesEntry = $items[0];
      
              $exact_total = $SalesEntry->AmountDC;

              $update_srg = "update sales_order set exact_value = '".$exact_total."' where increment_id = '".$increment_id."'";
              $writeConnection->query($update_srg);

              $delete_srg = "delete from exact_que2 where typee= 3 and id = '".$increment_id."'";
              $writeConnection->query($delete_srg);
           }  
              

 
      
    }

    function update_sales_entry($connection,$order_id,$mysqli)
    {
        
            
            
		/*$SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $items = $SalesEntry->filter("InvoiceNumber eq 2022007787");
            $SalesEntry = $items[0];
            $snc = $SalesEntry->delete();
      exit;*/
  
            $increment_id_srg   = "select increment_id from sales_order where entity_id = ".$order_id;
            $increment_id       = fetchOne($mysqli,$increment_id_srg);

            $customer_id_srg = "select customer_id from sales_order where entity_id = ".$order_id;
            $customer_id = fetchOne($mysqli,$customer_id_srg);
            
            $customer_email_srg = "select customer_email from sales_order where entity_id = ".$order_id;
            $customer_email = fetchOne($mysqli,$customer_email_srg);
           
           
            if (strlen($customer_id) == 0){
                //$customer_id  =  get_customer_id($customer_email);
            }
            $invoice_tarihi_srg = "select created_at from sales_invoice_grid where order_increment_id = '".$increment_id."'";
            $entry_date = fetchOne($mysqli,$invoice_tarihi_srg);
            $entry_date     = explode(" ",$entry_date)[0];
      
      
      
            $customer_name_srg = "SELECT customer_name FROM sales_order_grid where entity_id = ".$order_id;
            $customer_name = fetchOne($mysqli,$customer_name_srg);
            
            $client_id_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'customer_exact_id')";
            $client_id = fetchOne($mysqli,$client_id_srg);      
            //$client_id = $customerData->getClientId(); 
      
            $Timestamp = strtotime($entry_date );
      
             $days_to_invoice_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'days_to_invoice')";
            $days_to_invoice = (int)fetchOne($mysqli,$days_to_invoice_srg); ;
            
            if ($days_to_invoice > 0){
              
            }
            else
            {
                $days_to_invoice = 15;
            }
      
      

      
      
            $TotalTimeStamp = strtotime('+ '.$days_to_invoice.' days', $Timestamp);
            $due_date =  date('Y-m-d', $TotalTimeStamp);

            echo $due_date;
  
      
      
           // $customer_journal_code = $customerData->getJournalCode();
            $customer_journal_code = 50;
            //echo  "customer_journal_code---".$customer_journal_code;
          // $customer_journal_code = "50";
            
             $billing_address_id_srg = "select billing_address_id from sales_order where entity_id = ".$order_id;
        
            $billing_address_id = fetchOne($mysqli,$billing_address_id_srg);

            $billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
            $billingAddress = fetchAll($mysqli,$billingAddress_srg);
            
            if (count($billingAddress)  > 0)
            {
                $billingAddress = $billingAddress[0];
            }
            
            
            
            
            $billing_country_id = $billingAddress["country_id"];
            
            $vatCode = "";
            
            echo $billing_country_id;
            
         
            
            $tax_amount_srg = "select tax_amount from sales_order where entity_id = ".$order_id;
        
            $tax_amount = fetchOne($mysqli,$tax_amount_srg);
            if ((float)$tax_amount > 0)
            {
                 $vatCode =  2;
            }
            else{
                $vatCode =  0;
            }
            
            
               
      
      
      
            //$shipping_cost_srg = "select shipping_amount from sales_order where entity_id = ".$order_id;
            //$shipping_cost = fetchOne($mysqli,$shipping_cost_srg);
            
            $shipping_cost = get_invoice_shipping_fee($mysqli,$order_id);
            
            
            if (strlen($client_id) == 0){
         
                $billing_company = $billingAddress["company"];
                $billing_firstname = $billingAddress["firstname"];
                $billing_lastname =  $billingAddress["lastname"]; 
                $billing_name = "";
                if (strlen( $billing_company) > 0){
                    $billing_name = $billing_company;
                }
                else{
                    $billing_name = $billing_firstname." ". $billing_lastname;
                }
                $customer = [];
                $customer["address"]   = $billingAddress["street"];
                $customer["address2"]  = "";
                $customer["city"]           = $billingAddress["city"];
                $customer["country"]        = $billingAddress["country_id"];
                $customer["zipcode"]        = $billingAddress["postcode"];
                $customer["name"]           = $billing_name;
                $customer["customerid"]     = $customer_id;
               // $client_id = create_new_account($connection,$customer);
            }
            $Incrementid = $increment_id;
            $BTW_srg =  "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'taxvat')";
            $BTW = fetchOne($mysqli,$BTW_srg);
      

      
            $GLAccount_id = fetchOne($mysqli,"select gla_id from exact_salesentry where customer_id = ".$customer_id." limit 1");
            if (strlen($GLAccount_id) == 0){
                $GLAccount_id  = "";
                //$GLAccount_id  = create_GlAccount($connection,$customer_id,$customer_name);
            }
            $srg = "insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values ('".$order_id."','".$Incrementid."','".$customer_id."','".$GLAccount_id."')";
            $mysqli->query($srg);
            $invoiceLines = [];
            
              $order_items_srg = "select * from sales_order_item where order_id = ".$order_id;
            $order_items = fetchAll($mysqli,$order_items_srg);
            
            foreach ($order_items as $item)
            {
                $product_id = $item["product_id"];
                $product_name = $item["name"];
                $order_products[] = $product_name;
                $product_sku = $item["sku"];
                $qty = $item["qty_ordered"];
                 
                 
                $base_price =  get_invoice_price($mysqli,$item["item_id"]);
               // $base_price = $item["row_total"];
                $base_discount_amount = $item["discount_amount"];
                $product_sku = explode("-",$product_sku)[0];
                
                $product_exact_id = get_product_exact_id($product_id,$mysqli);
                 
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  (int)$qty;
                $amount_fc = ($base_price - $base_discount_amount);
                $amount_fc = round($amount_fc,2);
                
                $lines_arr_0["AmountFC"]  = $amount_fc;//$base_price;// ($base_price - $base_discount_amount) * $qty;
                $lines_arr_0["AmountDC"]  = $amount_fc;//$base_price;// ($base_price - $base_discount_amount) * $qty;
                $lines_arr_0["GLAccount"] = $product_exact_id;
                $lines_arr_0["Description"] = $product_name;
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                
                $invoiceLines[] = $lines_arr_0;
            }
   
            
            $digitalpms_total = (float)fetchOne($mysqli,"select softwarepms from sales_order where increment_id = '".$increment_id."'");
            $hardwarepms_total = (float)fetchOne($mysqli,"select hardwarepms from sales_order where increment_id = '".$increment_id."'");
      
      
      
            $digitalpms_total = (float)fetchOne($mysqli,"select softwarepms from sales_order where increment_id = '".$increment_id."'");
            $hardwarepms_total = (float)fetchOne($mysqli,"select hardwarepms from sales_order where increment_id = '".$increment_id."'");
            $packagingfee_total = (float)fetchOne($mysqli,"select extrafee from sales_order where increment_id = '".$increment_id."'");
            $toeslag_total = (float)fetchOne($mysqli,"select toeslag from sales_order where increment_id = '".$increment_id."'");
            
            
                
                
                
            
           /* if ($digitalpms_total > 0)
            {
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $digitalpms_total;
                $lines_arr_0["GLAccount"] = "f040dba5-71fe-41d6-8ed6-367934d70b5b";
                $lines_arr_0["Description"] = "Software Pms Control";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
            }  
           if ($hardwarepms_total  > 0)
            {
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $hardwarepms_total;
                $lines_arr_0["GLAccount"] = "af4dbc6f-3e2f-43c9-98b4-0b576fa58c43";
                $lines_arr_0["Description"] = "Hardware Pms Control";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
            } */
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $toeslag_total;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                //$lines_arr_0["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                $lines_arr_0["GLAccount"] = "616d3c3f-c508-4753-9b79-0d163cc61156";
              
                $lines_arr_0["Description"] = "Spoedtoeslag";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
                
            
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $packagingfee_total;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                //$lines_arr_0["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                $lines_arr_0["GLAccount"] = "00221eca-4ee0-42c7-96f7-8fb2f7be19bc";
              
                $lines_arr_0["Description"] = "Verpakkingkosten";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
                
            
            
            //if ($shipping_cost >= 0){
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  = 1;
                $lines_arr_0["AmountFC"]  = $shipping_cost;
               // $lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                //$lines_arr_0["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                $lines_arr_0["GLAccount"] = "a637a4ae-4668-4113-963f-6368c0f05ca7";
              
                $lines_arr_0["Description"] = "Verzendkosten";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_0;
            //}
            
            
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $digitalpms_total;
                //$lines_arr_0["GLAccount"] = "f040dba5-71fe-41d6-8ed6-367934d70b5b";
                $lines_arr_0["GLAccount"] = "b1e3150e-a654-41f0-9058-9fb5cde68e06";
                
                
                
                $lines_arr_0["Description"] = "Digitale PMS controle";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
                
                
                $lines_arr_0              = array();
                $lines_arr_0["Quantity"]  =  1;
                $lines_arr_0["AmountFC"]  = $hardwarepms_total;
                //$lines_arr_0["GLAccount"] = "af4dbc6f-3e2f-43c9-98b4-0b576fa58c43";
                $lines_arr_0["GLAccount"] = "5fd041b4-476d-449c-a74d-1f35f013a537";
                
                $lines_arr_0["Description"] = "Geprint PMS controle";
                $lines_arr_0["VATCode"] = $vatCode;//"2";
                $invoiceLines[] = $lines_arr_0;
          
            
           
			$grand_total_srg = "select grand_total from sales_order where entity_id = ".$order_id;
            $grand_total = fetchOne($mysqli,$grand_total_srg);
      
            



            $txt = "increment_id : ".$Incrementid.PHP_EOL;
            $txt .= json_encode($invoiceLines).PHP_EOL.PHP_EOL;
            
            
            file_put_contents("update_sales_entry.txt",$txt,FILE_APPEND);
        
  
      

            
     
    
      //exit;
      
             $invoice_number = get_invoice_number_from_increment_id($Incrementid,$mysqli);
        
        echo $invoice_number;
        
        echo $client_id;
            
             $connection->setDivision(3657882);  
             
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $items = $SalesEntry->filter("InvoiceNumber eq ".$invoice_number);
            $SalesEntry = $items[0];
            
            $SalesEntryLines = $SalesEntry->SalesEntryLines;
          
            $a = 0;
            foreach ($SalesEntryLines as $SalesEntryLine)
            {
                $salesorderline               = new \Picqer\Financials\Exact\SalesEntryLine($connection);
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
      
            echo "entry date : ".$entry_date;
            
            if ($client_id == "4486f3b3-fc76-4428-a753-e42771491b54")
            {
                
                //de patronage icin
                //$client_id = "35fef1ae-8bd7-4a33-8f1c-5c0f36ea739f";
            }
      
            
            //$SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $Incrementid;//$invoice_number;// $invoice_number;
            $SalesEntry->OrderNumber  = $Incrementid;
   
            $SalesEntry->EntryDate = $entry_date;
            $SalesEntry->DueDate =   $due_date;
            //$SalesEntry->ReportingPeriod = "15";
            //$SalesEntry->ReportingYear = "2020";
            $SalesEntry->Journal = $customer_journal_code;
            //$SalesEntry->Journal = "cj-1508";;
      
              
           // $EntryNumber = get_start_point($readConnection);
            
            $SalesEntry->EntryNumber = $invoice_number;//$EntryNumber;
            //$SalesEntry->SalesEntryLines = $invoiceLines;
            $SalesEntry->AmountFC        = $grand_total;
            $SalesEntry->AmountDC        = $grand_total;
      
      
      
            $snc = $SalesEntry->save();
      

            $EntryID =  $snc->EntryID;
      
            if (strlen($EntryID) > 0){
                   $delete_srg = "delete from exact_que2 where typee = 0 and id = '".$order_id."'";
                   $mysqli->query( $delete_srg);
            }
            exit;
    }



function get_invoice_price($mysqli,$item_id)
{
    $srg = "SELECT row_total FROM sales_invoice_item WHERE order_item_id = ".$item_id;
    $price = fetchOne($mysqli,$srg);
return $price;

}

function get_invoice_shipping_fee($mysqli,$order_id)
{
    $srg = "SELECT shipping_amount FROM sales_invoice WHERE increment_id = (SELECT increment_id FROM sales_invoice_grid WHERE order_increment_id = (SELECT increment_id FROM sales_order WHERE entity_id = ".$order_id."))";
    
    $price = fetchOne($mysqli,$srg);
return $price;
}

function create_credit_note($connection,$credit_invoice_number,$discount,$mysqli)
{
            
            $order_increment_id_srg = "select order_increment_id from sales_creditmemo_grid where increment_id = '".$credit_invoice_number."'";   
            $order_increment_id = fetchOne($mysqli,$order_increment_id_srg);
         
              
            $order_id_srg = "SELECT entity_id FROM sales_order WHERE increment_id = '".$order_increment_id."'";
            $order_id = fetchOne($mysqli,$order_id_srg);
  
            
            
            $creditMemos_srg = "select * from sales_creditmemo_item 
            where parent_id = (select entity_id from sales_creditmemo_grid where increment_id = '".$credit_invoice_number."')";
            $creditMemos = fetchAll($mysqli,$creditMemos_srg);

            
            
            
    
            

            $credit_note_tarih_srg = "SELECT created_at  FROM sales_creditmemo_grid  WHERE increment_id = '".$credit_invoice_number."'";
            $entry_date = fetchOne($mysqli,$credit_note_tarih_srg);
      
            
            echo "order_increment_id : ".$order_increment_id;
            
            
            
            $customer_id    = fetchOne($mysqli,"select customer_id from sales_order where increment_id = '".$order_increment_id."'");
            $customer_email = fetchOne($mysqli,"select customer_email from sales_order where increment_id = '".$order_increment_id."'");
            
            echo "customer email : ".$customer_email;
            echo "customer id : ".$customer_id;
            
            if (strlen($customer_id) == 0){
                //$customer_id  =  get_customer_id($customer_email);
            }
      
      
            $entry_date     = explode(' ',$entry_date);
            $entry_date      = $entry_date [0];

            $customer_name = fetchOne($mysqli,"select customer_name from sales_order_grid where increment_id = '".$order_increment_id."'");
            $Timestamp = strtotime($entry_date );
      
            
      
            $client_id_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'customer_exact_id')";
            $client_id = fetchOne($mysqli,$client_id_srg);   
      
            $days_to_invoice_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'days_to_invoice')";
            $days_to_invoice = (int)fetchOne($mysqli,$days_to_invoice_srg); 
            
            
            
            if (strlen($days_to_invoice) == 0){
                $days_to_invoice = 14;
            }  
      
            $TotalTimeStamp = strtotime('+ '.$days_to_invoice.' days', $Timestamp);
            $due_date =  date('Y-m-d', $TotalTimeStamp);
            
            $grand_total_srg = "select grand_total from sales_order where entity_id = ".$order_id;
            $grand_total = fetchOne($mysqli,$grand_total_srg);
            
            $customer_journal_code = 50;
            
            $billing_address_id_srg = "select billing_address_id from sales_order where entity_id = ".$order_id;
            $billing_address_id = fetchOne($mysqli,$billing_address_id_srg);
            
            $billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
            $billingAddress = fetchAll($mysqli,$billingAddress_srg);
            
         
            if (count($billingAddress)  > 0)
            {
                $billingAddress = $billingAddress[0];
            }
            
            $billing_country_id = $billingAddress["country_id"];

              $vatCode = "";
           if ($billing_country_id == 'NL')
            {
                $vatCode =  2;
            }
            else{
                $vatCode =  0;
            }
  
            $shipping_cost = fetchOne($mysqli,"select shipping_amount from sales_creditmemo where increment_id = '".$credit_invoice_number."'");
  
            if (strlen($client_id) == 0){

               
            }
            $Incrementid = $increment_id;
            $BTW_srg =  "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'taxvat')";
            $BTW = fetchOne($mysqli,$BTW_srg);
            
            $GLAccount_id = fetchOne($mysqli,'select gla_id from exact_salesentry where customer_id = '.$customer_id);
            if (strlen($GLAccount_id) == 0){
                
                $GLAccount_id = '';
            }
  
  
  
  
  
  
            $srg = 'insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values 
                          ("'.$order_id.'","'.$Incrementid.'","'.$customer_id.'","'.$GLAccount_id.'")';
            $mysqli->query($srg);
            $invoiceLines = [];
  
            
  // bas 
  

        foreach ($creditMemos as $item_res)
        {
          $product_name   = $item_res["name"];
          $product_sku    = $item_res["sku"];
          $product_price  = number_format($item_res["price"],2);
          $qty            = (int)$item_res["qty"];  
          $row_total      = number_format($item_res["row_total"],2); 
          $order_item_id  = $item_res["order_item_id"];
          $product_id     = $item_res["product_id"];
          $quote_item_id  = $item_res["order_item_id"];
          
          
        
            $product_exact_id = get_product_exact_id($product_id,$mysqli);
            
            //pasif yapılacak
            //$product_exact_id = "22a90671-041b-40fc-86d4-67ba3df849ac";
            
          $lines_arr_0              = array();
          $lines_arr_0["Quantity"]  =  $qty;
          $lines_arr_0["AmountFC"]  =  $row_total * -1;
          $lines_arr_0["GLAccount"] = $product_exact_id;
          $lines_arr_0["Description"] = $product_name;
          $lines_arr_0["VATCode"] = $vatCode;//"2";


          $invoiceLines[] = $lines_arr_0;
        }
   

  
  // bit
               
                
                $lines_arr_1              = array();
                $lines_arr_1["Quantity"]  = 1;
                $lines_arr_1["AmountFC"]  = -1 * $shipping_cost;
                $lines_arr_1["GLAccount"] = "a637a4ae-4668-4113-963f-6368c0f05ca7";
                
                //pasif yapılacak
                //$lines_arr_1["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
                $lines_arr_1["Description"] = "Verzendkosten";
                $lines_arr_1["VATCode"] = $vatCode;//"2";
                
                $invoiceLines[] = $lines_arr_1;
                
                $packagingfee_total = (float)fetchOne($mysqli,"select extrafee from sales_creditmemo where increment_id = '".$credit_invoice_number."'");
                $toeslag_total = (float)fetchOne($mysqli,"select toeslag from sales_creditmemo where increment_id = '".$credit_invoice_number."'");
        
        
                $lines_arr_1              = array();
                $lines_arr_1["Quantity"]  = 1;
                $lines_arr_1["AmountFC"]  = -1 * $packagingfee_total;
                $lines_arr_1["GLAccount"] = "00221eca-4ee0-42c7-96f7-8fb2f7be19bc";
                
                //pasif yapılacak
               // $lines_arr_1["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                
                        //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                        
                      
                $lines_arr_1["Description"] = "Verpakkingkosten";
                $lines_arr_1["VATCode"] = $vatCode;//"2";
                        
                $invoiceLines[] = $lines_arr_1;
                
                $lines_arr_1              = array();
                $lines_arr_1["Quantity"]  = 1;
                $lines_arr_1["AmountFC"]  = -1 * $toeslag_total;
                $lines_arr_1["GLAccount"] = "616d3c3f-c508-4753-9b79-0d163cc61156";
                
           
                //pasif yapılacak
                //$lines_arr_1["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                
                        //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                        
                      
                $lines_arr_1["Description"] = "Spoedtoeslag";
                $lines_arr_1["VATCode"] = $vatCode;//"2";
                        
                $invoiceLines[] = $lines_arr_1;
        
        
            echo "client id :".$client_id;
           
           $connection->setDivision(3657882);
            
            $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
            $SalesEntry->BatchNumber = 1;
            //$SalesEntry->Currency = "EURO";
            $SalesEntry->Customer    = $client_id;
            // $salesInvoice->OrderedBy    = $client_id;
            $SalesEntry->YourRef      = $order_increment_id;//$credit_invoice_number;
            $SalesEntry->OrderNumber  = $order_increment_id;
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

            var_dump($snc);
      
            if (strlen($EntryID) > 0)
            {
                $delete_srg = "delete from alisener_exactlog where typee = 2 and id = '".$increment_id."'";
                $mysqli->query( $delete_srg);
            }
          
    }

function update_credit_note($connection,$credit_invoice_number,$discount,$mysqli)
{
    $order_increment_id_srg = "select order_increment_id from sales_creditmemo_grid where increment_id = '".$credit_invoice_number."'";
    $order_increment_id = fetchOne($mysqli,$order_increment_id_srg);
    

    
    
    $order_id_srg = "SELECT entity_id FROM sales_order WHERE increment_id = '".$order_increment_id."'";
    $order_id = fetchOne($mysqli,$order_id_srg);
  
    $creditMemos_srg = "select * from sales_creditmemo_item 
            where parent_id = (select entity_id from sales_creditmemo_grid where increment_id = '".$credit_invoice_number."')";
    $creditMemos = fetchAll($mysqli,$creditMemos_srg);        
    
   

    $credit_note_tarih_srg = "SELECT created_at  FROM sales_creditmemo_grid  WHERE order_increment_id = '".$order_increment_id."'";
    $entry_date = fetchOne($mysqli,$credit_note_tarih_srg);
      
    $customer_id    = fetchOne($mysqli,"select customer_id from sales_order where increment_id = '".$order_increment_id."'");
    $customer_email = fetchOne($mysqli,"select customer_email from sales_order where increment_id = '".$order_increment_id."'");
            
            
    if (strlen($customer_id) == 0)
    {
                //$customer_id  =  get_customer_id($customer_email);
    }
      
    $entry_date     = explode(' ',$entry_date);
    $entry_date      = $entry_date [0];

    $customer_name = fetchOne($mysqli,"select customer_name from sales_order_grid where increment_id = '".$order_increment_id."'");
    $Timestamp = strtotime($entry_date );
      
    $client_id_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'customer_exact_id')";
    $client_id = fetchOne($mysqli,$client_id_srg); 

    $days_to_invoice_srg = "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'days_to_invoice')";
    $days_to_invoice = (int)fetchOne($mysqli,$days_to_invoice_srg); 
      
    $TotalTimeStamp = strtotime('+ '.$days_to_invoice.' days', $Timestamp);
    $due_date =  date('Y-m-d', $TotalTimeStamp);
            
    $grand_total_srg = "select grand_total from sales_order where entity_id = ".$order_id;
    $grand_total = fetchOne($mysqli,$grand_total_srg);
      
    $customer_journal_code = 50;
    
    $billing_address_id_srg = "select billing_address_id from sales_order where entity_id = ".$order_id;
    $billing_address_id = fetchOne($mysqli,$billing_address_id_srg);
            
    $billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
    $billingAddress = fetchAll($mysqli,$billingAddress_srg);
            
    if (count($billingAddress)  > 0)
    {
        $billingAddress = $billingAddress[0];
    }
    $billing_country_id = $billingAddress["country_id"];
            
    $vatCode = "";
    if ($billing_country_id == 'NL')
    {
        $vatCode =  2;
    }
    else
    {
        $vatCode =  0;
    }
  
  $vatCode = 2;
    $shipping_cost = fetchOne($mysqli,"select shipping_amount from sales_creditmemo where increment_id = '".$credit_invoice_number."'");
  
    if (strlen($client_id) == 0)
    {
    }
    $Incrementid = $increment_id;
    $BTW_srg =  "SELECT value FROM customer_entity_varchar WHERE entity_id = ".$customer_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'taxvat')";
    $BTW = fetchOne($mysqli,$BTW_srg);
            
    $GLAccount_id = fetchOne($mysqli,'select gla_id from exact_salesentry where customer_id = '.$customer_id);
    if (strlen($GLAccount_id) == 0)
    {
        $GLAccount_id = '';
    }
  
    $srg = 'insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values 
                          ("'.$order_id.'","'.$Incrementid.'","'.$customer_id.'","'.$GLAccount_id.'")';
    $mysqli->query($srg);
    $invoiceLines = [];
  
            
  // bas 
  
    foreach ($creditMemos as $item_res)
    {
        $product_name   = $item_res["name"];
        $product_sku    = $item_res["sku"];
        $product_price  = (float)$item_res["price"];
            
        $qty            = (int)$item_res["qty"];  
        $row_total      = (float)$item_res["row_total"]; 
            
        $order_item_id  = $item_res["order_item_id"];
        $product_id     = $item_res["product_id"];
        $quote_item_id  = $item_res["order_item_id"];

        $product_exact_id = get_product_exact_id($product_id,$mysqli);

        $lines_arr_0              = array();
        $lines_arr_0["Quantity"]  =  $qty;
        $lines_arr_0["AmountFC"]  =  $row_total * -1;
             // $lines_arr_0["AmountFC"]  = -8.62;
          
              
        $lines_arr_0["GLAccount"] = $product_exact_id;
        $lines_arr_0["Description"] = $product_name;
        $lines_arr_0["VATCode"] = $vatCode;//"2";


        $invoiceLines[] = $lines_arr_0;
    }
    
    
          
        $lines_arr_1              = array();
        $lines_arr_1["Quantity"]  = 1;
        $lines_arr_1["AmountFC"]  = -1 * $shipping_cost;
        $lines_arr_1["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
        $lines_arr_1["Description"] = "Verzendkosten";
        $lines_arr_1["VATCode"] = $vatCode;//"2";
                
        $invoiceLines[] = $lines_arr_1;
        
        
        
        $packagingfee_total = (float)fetchOne($mysqli,"select extrafee from sales_creditmemo where increment_id = '".$credit_invoice_number."'");
        $toeslag_total = (float)fetchOne($mysqli,"select toeslag from sales_creditmemo where increment_id = '".$credit_invoice_number."'");
        
        
        $lines_arr_1              = array();
        $lines_arr_1["Quantity"]  = 1;
        $lines_arr_1["AmountFC"]  = -1 * $packagingfee_total;
        $lines_arr_1["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
        $lines_arr_1["Description"] = "Verpakkingkosten";
        $lines_arr_1["VATCode"] = $vatCode;//"2";
                
        $invoiceLines[] = $lines_arr_1;
        
        $lines_arr_1              = array();
        $lines_arr_1["Quantity"]  = 1;
        $lines_arr_1["AmountFC"]  = -1 * $toeslag_total;
        $lines_arr_1["GLAccount"] = "cdd74fd9-aeb2-4cb8-885c-8603ee95c614";
                //$lines_arr_0["GLAccount"] = "afd238a1-39e9-4161-bef1-44715a7470f9";//"4e88abdf-f91a-421e-bbbb-730573f846a4";
                
              
        $lines_arr_1["Description"] = "Spoedtoeslag";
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
            echo $GLAccountCode."<br>";
            
            
            $get_invoice_line = $invoiceLines[$a];
            var_dump($get_invoice_line);
          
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
  
  
  /*$salesorderline        = new \Picqer\Financials\Exact\SalesEntryLine($connection);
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
                  
                  $snc2 = $salesorderline->save();*/
  
  //
  
  
  
        $SalesEntry->BatchNumber = 1;
        //$SalesEntry->Currency = "EURO";
        $SalesEntry->Customer    = $client_id;
        // $salesInvoice->OrderedBy    = $client_id;
        $SalesEntry->YourRef      = $order_increment_id;//$credit_invoice_number;
        $SalesEntry->OrderNumber  = $order_increment_id;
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
      
        if (strlen($EntryID) > 0)
        {
            $delete_srg = "delete from exact_que2 where typee = 2 and id = '".$increment_id."'";
            $mysqli->query( $delete_srg);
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
    

    
    function filter_salesentry($connection,$order_id,$mysqli)
    {
        
     
        $snc;
        $increment_id_srg = "SELECT increment_id FROM sales_invoice_grid WHERE order_increment_id = (SELECT increment_id FROM sales_order WHERE entity_id = ".$order_id.")";
        
 
        
        $increment_id = fetchOne($mysqli,$increment_id_srg);
        
        $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
        $items = $SalesEntry->filter("InvoiceNumber eq ".$increment_id);

        $item_count = count($items);

        if ($item_count == 1)
        {
            $delete_srg = "delete from alisener_exactlog where typee = 0 and order_id = ".$order_id;
            $mysqli->query($delete_srg);
            $snc = "true";
        }
        else
        {
            $snc = "false";
        }
        return $snc;
        
        
    }

    function filter_creditmemo($connection,$credit_invoice_id,$mysqli)
    {
        $snc;
      
        
        $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
        $items = $SalesEntry->filter("InvoiceNumber eq ".$credit_invoice_id);

        $item_count = count($items);

        if ($item_count == 1)
        {
            $delete_srg = "delete from exact_que2 where typee = 2 and id = '".$credit_invoice_id."'";
            $mysqli->query($delete_srg);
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

        set_product_exact_id($productcode,$ID);
     
    }
    
    
    
    function get_product_exact_id($product_id,$mysqli){
        //exact_code
            $exact_id_srg = "SELECT value FROM catalog_product_entity_varchar WHERE entity_id = ".$product_id." AND attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'product_exact_code')";
      
            
            $exact_id = fetchOne($mysqli,$exact_id_srg);   
         return $exact_id;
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
