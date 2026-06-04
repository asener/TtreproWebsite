<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

  use Magento\Framework\App\Bootstrap;

$off_id = $_POST["oid"];
//$off_id = 78;;


file_put_contents("err1.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
//exit;


$srg = "select * from sales_order_grid where offerte_id = ?";
$result = fetchAll_s($mysqli,$srg,$off_id);



if (count($result) > 0)
{
    $order_increment_id_srg = "select increment_id from sales_order_grid where offerte_id = ?";
    $order_increment_id = fetchOne_s($mysqli,$order_increment_id_srg,$off_id,"increment_id");
    
    $out = [];
    $out["stat"] = "ok";
    $out["msg"] = "already created";
    $out["oid"] = $order_increment_id;
    echo json_encode($out);
    
    //echo "Siparis zaten sistemde";
    //exit;
}
else
{
  
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);

$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

  $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
  $connection = $resource->getConnection();
  
    $orderId = 51417; // ID of the order you want to duplicate
    
    $order = $objectManager->create('Magento\Sales\Model\Order')->load($orderId);
    
    
        
    if ($order->getId()) 
    {
        
        
        payment_data_control($mysqli,$orderId);
        
        
       
        
         
        $newOrderId = duplicate_order($mysqli,$order,$objectManager,$off_id);
        
        

        
        
        //$newOrderId = 49606;
        
        $price_data = insert_payment_data($mysqli,$newOrderId,$off_id);
        
        $customer_data = set_customer_name_and_id($mysqli,$newOrderId,$off_id);
        
        add_billing_shipping_address($mysqli,$newOrderId,$off_id);
        
      
      
        
        //revise_billing_shipping_address($mysqli,$newOrderId,$off_id,$customer_data);
        
        add_products_to_order($mysqli,$newOrderId,$off_id);
        set_prices($mysqli,$newOrderId,$off_id,$price_data);
        
        set_printable($mysqli,$newOrderId,$off_id);
        
        $link = "https://fileapi.ttrepro.nl/";
        
        
        $increment_id2_srg = "select increment_id from sales_order where entity_id = ?";
    	$increment_id2 = fetchOne_s($mysqli,$increment_id2_srg,$newOrderId,"increment_id");
    
        
        $order_item_srg = "select id from infogratic_uploadfilelist where order_id2 = ? limit 1;";
        $order_item_id = fetchOne_s($mysqli,$order_item_srg,$increment_id2,"id");
      
        $link = "https://fileapi.ttrepro.nl/setfname.php";
    	$post_data = "id=".$order_item_id;
    	post_data($link,$post_data);
        
        
        
        
        //set_fnames($mysqli,$newOrderId);    
        
        
        
        $link = "https://fileapi.ttrepro.nl/code/productionprocess/offerte_accepted_email.php";
        $post_data = "id=".$off_id;
    
        post_data($link,$post_data);
        
        
        //echo "bitti";
            
            
        $out = [];
        $out["stat"] = "ok";
        $out["msg"] = "created";
        $out["oid"] = $newOrderId;
        echo json_encode($out);
            
            
            
            
        
        
    }
}


function payment_data_control($mysqli,$orderId)
{
    $srg = "SELECT * FROM sales_order_payment WHERE parent_id = ?";
    $result = fetchAll_s($mysqli,$srg,$orderId);
    
    if (count($result) == 0)
    {
        $srg = "INSERT INTO sales_order_payment (parent_id,base_shipping_captured,shipping_captured,base_amount_paid,base_shipping_amount,shipping_amount,amount_paid,base_amount_ordered,amount_ordered,method,additional_information)
                    SELECT '".$orderId."' as parent_id,base_shipping_captured,shipping_captured,base_amount_paid,base_shipping_amount,shipping_amount,amount_paid,base_amount_ordered,amount_ordered,method,additional_information  FROM sales_order_payment WHERE parent_id < ".$orderId." LIMIT 1";
        $mysqli->query($srg);
    }

    
}





function set_prices($mysqli,$newOrderId,$off_id,$price_data)
{
    //sales_order 
        //shipping_method ****
        $update_srg = "update sales_order set shipping_method = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_method"],$newOrderId);
        
        //shipping_description ****
        $update_srg = "update sales_order set shipping_description = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_description"],$newOrderId);
        
        
        //base_shipping_amount ***
        $update_srg = "update sales_order set base_shipping_amount = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_amount"],$newOrderId);
        
        
        //shipping_amount ****
        $update_srg = "update sales_order set shipping_amount = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_amount"],$newOrderId);
        
        
        //base_shipping_tax_amount ***
        $update_srg = "update sales_order set base_shipping_tax_amount = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_tax_amount"],$newOrderId);
        
        //shipping_tax_amount ****
        $update_srg = "update sales_order set shipping_tax_amount = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_tax_amount"],$newOrderId);
        
        
        //shipping_incl_tax  ****
        $update_srg = "update sales_order set shipping_incl_tax = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_incl_tax"],$newOrderId);
        
        //base_shipping_incl_tax ****
        $update_srg = "update sales_order set base_shipping_incl_tax = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_incl_tax"],$newOrderId);
        
        //total_due *****
        $update_srg = "update sales_order set total_due = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["grand_total"],$newOrderId);
        
        //base_total_due ****
        $update_srg = "update sales_order set base_total_due = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["grand_total"],$newOrderId);
        
        //base_subtotal *****
        $update_srg = "update sales_order set base_subtotal = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["subtotal"],$newOrderId);
        
        //subtotal ****
        $update_srg = "update sales_order set subtotal = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["subtotal"],$newOrderId);
        
        //subtotal_incl_tax ***
        $update_srg = "update sales_order set subtotal_incl_tax = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["subtotal_incl_tax"],$newOrderId);
        
        //base_subtotal_incl_tax ***
        $update_srg = "update sales_order set base_subtotal_incl_tax = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["subtotal_incl_tax"],$newOrderId);
        
        //total_qty_ordered ***
        $update_srg = "update sales_order set total_qty_ordered = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["total_qty"],$newOrderId);
        
        //grand_total ****
        $update_srg = "update sales_order set grand_total = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["grand_total"],$newOrderId);
        
        //base_grand_total ****
        $update_srg = "update sales_order set base_grand_total = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["grand_total"],$newOrderId);
        
        //tax_amount ***
        $update_srg = "update sales_order set tax_amount = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["tax_amount"],$newOrderId);
        
        //base_tax_amount ***
        $update_srg = "update sales_order set base_tax_amount = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["tax_amount"],$newOrderId);
        
         //um_order_reference
        $update_srg = "update sales_order set um_order_reference = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["reference"],$newOrderId);
        
        //ref_no
        $update_srg = "update sales_order set ref_no = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["reference"],$newOrderId);
        
        //toeslag
        $update_srg = "update sales_order set toeslag = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //base_toeslag
         $update_srg = "update sales_order set base_toeslag = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //extrafee
        $update_srg = "update sales_order set extrafee = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //base_extrafee
        $update_srg = "update sales_order set base_extrafee = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //hardwarepms
        $update_srg = "update sales_order set hardwarepms = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //base_hardwarepms
        $update_srg = "update sales_order set base_hardwarepms = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //softwarepms
        $update_srg = "update sales_order set softwarepms = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        //base_softwarepms
        $update_srg = "update sales_order set base_softwarepms = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,0,$newOrderId);
        
        
    //sales_order_grid 
        //base_grand_total ***
        $update_srg = "update sales_order_grid set base_grand_total = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["grand_total"],$newOrderId);
        
        //grand_total ***
        $update_srg = "update sales_order_grid set grand_total = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["grand_total"],$newOrderId);
        
        //subtotal  ***
        $update_srg = "update sales_order_grid set subtotal = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["subtotal"],$newOrderId);
        
        //shipping_and_handling ***
        $update_srg = "update sales_order_grid set shipping_and_handling = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["shipping_amount"],$newOrderId);
        
        
        //um_order_reference
        $update_srg = "update sales_order_grid set um_order_reference = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["reference"],$newOrderId);
        
        //ref_no
        
        $update_srg = "update sales_order_grid set ref_no = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["reference"],$newOrderId);
        
        $update_srg = "update sales_order_grid set delivery_time = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$price_data["delivery_date"],$newOrderId);
        
}



function duplicate_order($mysqli,$order,$objectManager,$off_id)
{
    $orderData = $order->getData();

    
    
    unset($orderData['entity_id']); // Remove the entity ID to create a new order
    unset($orderData['increment_id']);
        
    $newOrder = $objectManager->create('Magento\Sales\Model\Order');
    $newOrder->setData($orderData);
    $newOrder->setStatus('pending')
                     ->setState('new');
    $payment = $order->getPayment();
    
   // var_dump($payment);
//    exit;
    
    
    $newOrder->setPayment($payment);
    $newOrder->save();
        
        
        
   // echo "Order duplicated successfully. New Order ID: " . $newOrder->getId();
    $newOrderId = $newOrder->getId();
            
    $update_srg = "update sales_order_grid set offerte_id = ? where entity_id = ?";
    insert_query_ss($mysqli,$update_srg,$off_id,$newOrderId);
    
    $update_srg2 = "UPDATE sales_order_grid SET created_at = NOW() WHERE entity_id = ".$newOrderId;
    $mysqli->query($update_srg2);
    
    return $newOrderId;
}


function insert_payment_data($mysqli,$newOrderId,$off_id)
{
    
    $shipping_fee_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_fee'";
    $shipping_fee = fetchOne_s($mysqli,$shipping_fee_srg,$off_id,"option_value");
    
    $tax_rate_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'tax_rate'";
    $tax_rate = fetchOne_s($mysqli,$tax_rate_srg,$off_id,"option_value");
    
    $select_country_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'select_country'";
    $select_country = fetchOne_s($mysqli,$select_country_srg,$off_id,"option_value");
    
    $grand_total_srg = "select sum(qty * price) as cnt from vlaggenactie_offerteitems where offerte_id = ?";
    $subtotal = fetchOne_s($mysqli,$grand_total_srg,$off_id,"cnt");
    
    
    $shipping_method_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_method'";
    $shipping_method = fetchOne_s($mysqli,$shipping_method_srg,$off_id,"option_value");
    
    
    $total_qty_ordered_srg = "select sum(qty) as cnt from vlaggenactie_offerteitems where offerte_id = ?";
    $total_qty_ordered = fetchOne_s($mysqli,$total_qty_ordered_srg,$off_id,"cnt");
    
    
    $customer_reference_srg = "select customer_reference from vlaggenactie_offerte where id = ?";
    $customer_reference = fetchOne_s($mysqli,$customer_reference_srg,$off_id,"customer_reference");
    
    $delivery_date_srg = "select delivery_date from vlaggenactie_offerte where id = ?";
    $delivery_date = fetchOne_s($mysqli,$delivery_date_srg,$off_id,"delivery_date");
    
    
    $shipping_method_str = "";
    $shipping_method_desc = "";
    
    if ($shipping_method == "0")
    {
        $shipping_method_str = "pickup_pickup";
        $shipping_method_desc = "Afhaalpunt -De Meern";
    }
    
    if ($shipping_method == "1")
    {
        $shipping_method_str = "customshipping_customshipping";
        $shipping_method_desc = "Transmission - Standaard";
    }
    
    if ($shipping_method == "2")
    {
        $shipping_method_str = "onbezorg_onbezorg";
        $shipping_method_desc = "Ttr Bezorgd - Standaard";
    }
    
    
    
    $grand_total = $subtotal + $shipping_fee;
    
    $tax_amount = 0;
    $shipping_tax_amount = 0;
    $shipping_incl_tax = $shipping_fee;
    $subtotal_incl_tax = $subtotal;
    
    if ($select_country == "NL")
    {
        $tax_amount = $grand_total * 0.21;
        $grand_total = $grand_total  * 1.21;
        $shipping_tax_amount = $shipping_fee * 0.21;
        $shipping_incl_tax = $shipping_fee * 1.21;
        $subtotal_incl_tax = $subtotal * 1.21;
         
    }
    else
    {
        if ($tax_rate == "21")
        {
            $tax_amount = $grand_total * 0.21;
            $grand_total = $grand_total  * 1.21;
            
            $shipping_tax_amount = $shipping_fee * 0.21;
            $shipping_incl_tax = $shipping_fee * 1.21;
            $subtotal_incl_tax = $subtotal * 1.21;
        }
    }
    
    $grand_total = round($grand_total,2);
    $tax_amount = round($tax_amount,2);
    
    $kaynak_srg = "select * from sales_order_payment where parent_id = ?";
    $result1 = fetchAll_s($mysqli,$kaynak_srg,$newOrderId);
    
    if (count($result1) == 0)
    {
        $alan = "parent_id,";
        $deger = $newOrderId . ",";
    
        $alan .= "base_shipping_amount,";
        $deger .= "'" . $shipping_fee . "',";
    
        $alan .= "shipping_amount,";
        $deger .= "'" . $shipping_fee . "',";
    
        $alan .= "base_amount_ordered,";
        $deger .= "'" . $grand_total . "',";
    
    
    
        $alan .= "amount_ordered,";
        $deger .= "'" . $grand_total . "',";
    
        $alan .= "method,";
        $deger .= "'banktransfer',";
    
        $alan .= "additional_information";
        $deger .= "'{\"method_title\":\"Bank Transfer Payment\",\"instructions\":\"\"}'";
    
        $insert_srg = "insert into sales_order_payment (" . $alan . ") values (" . $deger . ")";
        
        $mysqli->query($insert_srg);
    }
    
    
    
    
    
    
    
    
    
    
    $kaynak_srg = "select * from sales_order_payment where parent_id = 49600";
    $result = fetchAll($mysqli,$kaynak_srg);
    if (count($result) == 0)
    {
        $alan = "parent_id,";
        $deger = "49600,";
    
        $alan .= "base_shipping_amount,";
        $deger .= "'" . $shipping_fee . "',";
    
        $alan .= "shipping_amount,";
        $deger .= "'" . $shipping_fee . "',";
    
        $alan .= "base_amount_ordered,";
        $deger .= "'" . $grand_total . "',";
    
    
    
        $alan .= "amount_ordered,";
        $deger .= "'" . $grand_total . "',";
    
        $alan .= "method,";
        $deger .= "'banktransfer',";
    
        $alan .= "additional_information";
        $deger .= "'{\"method_title\":\"Bank Transfer Payment\",\"instructions\":\"\"}'";
    
        $insert_srg = "insert into sales_order_payment (" . $alan . ") values (" . $deger . ")";
        
        $mysqli->query($insert_srg);
    }
    
    
    
    
    
    
    $price_data = [];
    $price_data["subtotal"] = $subtotal;
    $price_data["subtotal_incl_tax"] = $subtotal_incl_tax;
    $price_data["grand_total"] = $grand_total;
    $price_data["shipping_amount"] = $shipping_fee;
    $price_data["shipping_tax_amount"] = $shipping_tax_amount;
    $price_data["shipping_incl_tax"] = $shipping_incl_tax;
    $price_data["total_qty"] = $total_qty_ordered;
    
    $price_data["tax_amount"] = $tax_amount;
    $price_data["shipping_method"] = $shipping_method_str;
    $price_data["shipping_description"] = $shipping_method_desc;
    $price_data["reference"] = $customer_reference;
    $price_data["delivery_date"] = $delivery_date;
    
    
    
    
    
    
    
    return $price_data;
}

function set_customer_name_and_id($mysqli,$newOrderId,$off_id)
{
    $customer_email_srg = "select customer_email from vlaggenactie_offerte where id = ?";
    $customer_email = fetchOne_s($mysqli,$customer_email_srg,$off_id,"customer_email");
    
    $customer_id_srg = "select entity_id from customer_entity where email = ?";
    $customer_id = fetchOne_s($mysqli,$customer_id_srg,$customer_email,"entity_id");
    
    $customer_firstname_srg = "select firstname from customer_entity where entity_id = ?";
    $customer_firstname = fetchOne_s($mysqli,$customer_firstname_srg,$customer_id,"firstname");
    
    $customer_lastname_srg = "select lastname from customer_entity where entity_id = ?";
    $customer_lastname = fetchOne_s($mysqli,$customer_lastname_srg,$customer_id,"lastname");
    
    $customer_name = trim($customer_firstname." ".$customer_lastname);
    
    //sales_order
    ///customer_id
    ///customer_email
    ///customer_firstname
    ///customer_lastname
    
    
    $update_srg = "update sales_order set customer_id = ? , customer_email = ?, customer_firstname = ? ,customer_lastname = ?  where entity_id = ?";
    insert_query_sssss($mysqli,$update_srg,$customer_id,$customer_email,$customer_firstname,$customer_lastname,$newOrderId);
    
    //sales_order_grid
    ////customer_id
    ////customer_email
    ////customer_name 
    
    $update_srg = "update sales_order_grid set customer_id = ?, customer_email = ?, customer_name = ? where entity_id = ?";
    insert_query_ssss($mysqli,$update_srg,$customer_id,$customer_email,$customer_name,$newOrderId);
    
    
    $customer_data = [];
    $customer_data["id"] = $customer_id;
    $customer_data["email"] = $customer_email;
    $customer_data["firstname"] = $customer_firstname;
    $customer_data["lastname"] = $customer_lastname;
    $customer_data["name"] = $customer_name;
    
    return $customer_data;
    
}
function add_billing_shipping_address($mysqli,$newOrderId,$off_id)
{
	$_shipping_company_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_company'";
    $_shipping_company = fetchOne_s($mysqli,$_shipping_company_srg,$off_id,"option_value");
    
    $shipping_contact_bol = explode(" ",$_shipping_contact_name);
    $_shipping_firstname = $shipping_contact_bol[0];
    $_shipping_lastname = "";
    
    
    for ($i = 1;$i < count($shipping_contact_bol);$i++)
    {
        $_shipping_lastname .= $shipping_contact_bol[$i]." ";
    }
    
    
    $_shipping_lastname = trim($_shipping_lastname);
    
        //shipping_street
    $_shipping_street_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_street'";;
    $_shipping_street = fetchOne_s($mysqli,$_shipping_street_srg,$off_id,"option_value");
    
    //shipping_postcode
    $_shipping_postcode_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_postcode'";;
    $_shipping_postcode = fetchOne_s($mysqli,$_shipping_postcode_srg,$off_id,"option_value");
    
    //shipping_housenumber
    $_shipping_housenumber_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_housenumber'";;
    $_shipping_housenumber = fetchOne_s($mysqli,$_shipping_housenumber_srg,$off_id,"option_value");
    
    //shipping_toevoeging
    $_shipping_toevoeging_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_toevoeging'";;
    $_shipping_toevoeging = fetchOne_s($mysqli,$_shipping_toevoeging_srg,$off_id,"option_value");
    
    //shipping_city
    $_shipping_city_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_city'";;
    $_shipping_city = fetchOne_s($mysqli,$_shipping_city_srg,$off_id,"option_value");
    
    //select_country
    $_select_country_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'select_country'";;
    $_select_country = fetchOne_s($mysqli,$_select_country_srg,$off_id,"option_value");
    
   
    
    $__shipping_telephone_srg = "select customer_phone from vlaggenactie_offerte where id = ?";
    $_shipping_telephone = clear(fetchOne_s($mysqli,$__shipping_telephone_srg,$off_id,"customer_phone"));
    
    if ($_shipping_telephone == "")
    {
        $_shipping_telephone = "0";
    }
    
    
    $customer_email_srg = "select customer_email from vlaggenactie_offerte where id = ?";
    $customer_email = fetchOne_s($mysqli,$customer_email_srg,$off_id,"customer_email");
    
	$customer_id_srg = "select entity_id from customer_entity where email = ?";
    $customer_id = fetchOne_s($mysqli,$customer_id_srg,$customer_email,"entity_id");

	$billing_addresses_srg = "select * from customer_address_entity where parent_id = ?";
	$billing_addresses = fetchAll_s($mysqli,$billing_addresses_srg,$customer_id);
	
	$_billing_postcode = "";
	$_billing_lastname = "";
	$_billing_street = "";
	$_billing_city = "";
	$_billing_telephone = "";
	$_billing_country = "";
	$_billing_firstname = "";
	$_billing_company = "";
	$_billing_housenumber = "";
	$_billing_toevoeging = "";
	if (count($billing_addresses) == 0)
	{
		$_billing_postcode = $_shipping_postcode; 
		$_billing_lastname = $_shipping_lastname;
		$_billing_street = $_shipping_street;
		$_billing_city = $_shipping_city;
		$_billing_telephone = $_shipping_telephone;
		$_billing_country = $_select_country;
		$_billing_firstname = $_shipping_firstname;
		$_billing_company = $_shipping_company;
		$_billing_housenumber = $_shipping_housenumber;
		$_billing_toevoeging = $_shipping_toevoeging;
	}
	if (count($billing_addresses) == 1)
	{
		$billing_addresses_data = $billing_addresses[0];
		$_billing_postcode = $billing_addresses_data["postcode"]; 
		$_billing_lastname = $billing_addresses_data["lastname"]; 
		$_billing_street = $billing_addresses_data["street"]; 
		$_billing_city = $billing_addresses_data["city"]; 
		$_billing_telephone = $billing_addresses_data["telephone"];
		$_billing_country = $billing_addresses_data["country_id"];
		$_billing_firstname = $billing_addresses_data["firstname"];
		$_billing_company = $billing_addresses_data["company"];
		$_billing_housenumber = $billing_addresses_data["house_number"];
		$_billing_toevoeging = $billing_addresses_data["toevoeging"];
	}
	if (count($billing_addresses) > 1)
	{
		$default_billing_srg = "select ifnull(default_billing,0) as dft  FROM customer_entity where entity_id = ?";
		$default_billing_id = (int)fetchOne_s($mysqli,$default_billing_srg,$customer_id,"dft");
		if ($default_billing_id == 0)
		{
			$billing_addresses_data = $billing_addresses[0];
			$_billing_postcode = $billing_addresses_data["postcode"]; 
			$_billing_lastname = $billing_addresses_data["lastname"]; 
			$_billing_street = $billing_addresses_data["street"]; 
			$_billing_city = $billing_addresses_data["city"]; 
			$_billing_telephone = $billing_addresses_data["telephone"];
			$_billing_country = $billing_addresses_data["country_id"];
			$_billing_firstname = $billing_addresses_data["firstname"];
			$_billing_company = $billing_addresses_data["company"];
			$_billing_housenumber = $billing_addresses_data["house_number"];
			$_billing_toevoeging = $billing_addresses_data["toevoeging"];
		}
		else
		{
			$billing_addresses_srg = "select * from customer_address_entity where entity_id = ?";
			$billing_addresses_def = fetchAll_s($mysqli,$billing_addresses_srg,$default_billing_id);
			
			if (count($billing_addresses_def) > 0)
			{
				$billing_addresses_data = $billing_addresses_def[0];
				$_billing_postcode = $billing_addresses_data["postcode"]; 
				$_billing_lastname = $billing_addresses_data["lastname"]; 
				$_billing_street = $billing_addresses_data["street"]; 
				$_billing_city = $billing_addresses_data["city"]; 
				$_billing_telephone = $billing_addresses_data["telephone"];
				$_billing_country = $billing_addresses_data["country_id"];
				$_billing_firstname = $billing_addresses_data["firstname"];
				$_billing_company = $billing_addresses_data["company"];
				$_billing_housenumber = $billing_addresses_data["house_number"];
				$_billing_toevoeging = $billing_addresses_data["toevoeging"];
				
			}
		}
		
		
		
	}

	$srg = "INSERT INTO sales_order_address (parent_id,customer_address_id,quote_address_id,postcode,lastname,street,city,email,telephone,country_id,firstname,address_type,company,house_number,toevoeging)
        SELECT '".$newOrderId."' as parent_id,
        customer_address_id,
        quote_address_id,
        '".$_billing_postcode."' as postcode,
        '".$_billing_lastname."' as lastname,
        '".$_billing_street."' as street,
        '".$_billing_city."' as city,
        '".$customer_email."' as email,
        '".$_billing_telephone."' as telephone,
        '".$_billing_country."' as country_id,
        '".$_billing_firstname."' as firstname,
        'billing' as address_type,
        '".$_billing_company."' as company,
        '".$_billing_housenumber."' as house_number,
        '".$_billing_toevoeging."' as toevoeging
        FROM sales_order_address WHERE parent_id = 49600 and address_type = 'billing'";
    $mysqli->query($srg);
    
    
    
    
    
    
    
    $srg = "INSERT INTO sales_order_address (parent_id,customer_address_id,quote_address_id,postcode,lastname,street,city,email,telephone,country_id,firstname,address_type,company,house_number,toevoeging)
        SELECT '".$newOrderId."' as parent_id,
        customer_address_id,
        quote_address_id,
        '".$_shipping_postcode."' as postcode,
        '".$_shipping_lastname."' as lastname,
        '".$_shipping_street."' as street,
        '".$_shipping_city."' as city,
        '".$customer_email."' as email,
        '".$_shipping_telephone."' as telephone,
        '".$_select_country."' as country_id,
        '".$_shipping_firstname."' as firstname,
        'shipping' as address_type,
        '".$_shipping_company."' as company,
        '".$_shipping_housenumber."' as house_number,
        '".$_shipping_toevoeging."' as toevoeging
        FROM sales_order_address WHERE parent_id = 49600  and address_type = 'shipping'";
    $mysqli->query($srg);
    
    $shipping_address_id_srg = "select entity_id from sales_order_address where address_type = 'shipping' and parent_id = ?";
    $shipping_address_id = fetchOne_s($mysqli, $shipping_address_id_srg,$newOrderId,"entity_id");
    
    $update_srg = "update sales_order set shipping_address_id = ? where entity_id = ?";
    insert_query_ss($mysqli,$update_srg,$shipping_address_id,$newOrderId);
    
    $billing_address_id_srg = "select entity_id from sales_order_address where address_type = 'billing' and parent_id = ?";
    $billing_address_id = fetchOne_s($mysqli, $billing_address_id_srg,$newOrderId,"entity_id");
    
    $update_srg = "update sales_order set billing_address_id = ? where entity_id = ?";
    insert_query_ss($mysqli,$update_srg,$billing_address_id_srg,$newOrderId);
    
    
    
    
              
        $update_srg = "update sales_order_grid set billing_name = '' where entity_id = ?";
        insert_query_s($mysqli,$update_srg,$newOrderId);
        
        
        $billing_name = "";
            if (strlen($_billing_company) > 1)
            {
                $billing_name = $_billing_company;
            }
            else
            {
                $billing_name = $_billing_firstname." ".$_billing_lastname;
            }
            
            
            $billing_name = clear($billing_name);
            
            
            $update_srg = "update sales_order_grid set billing_name = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_name,$newOrderId);
            
            
            $update_srg = "update sales_order_grid set billing_address = '' where entity_id = ?";
            insert_query_s($mysqli,$update_srg,$newOrderId);
            
            
            $billing_address_text = clear($billing_name.",".$_shipping_street.",".$_shipping_city.",".$_shipping_postcode);
            
            $update_srg = "update sales_order_grid set billing_address = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_address_text,$newOrderId);
    
    
     $shipping_name = "";
            if (strlen($_billing_company) > 1)
            {
                $shipping_name = $_billing_company;
            }
            else
            {
                $shipping_name = $_shipping_firstname." ".$_shipping_lastname;
            }
            
            
            $shipping_name = clear($shipping_name);
    		$update_srg = "update sales_order_grid set shipping_name = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$shipping_name,$newOrderId);
    
    
    
    
    
    
    
    
    
}
/*onceki hali
function add_billing_shipping_address($mysqli,$newOrderId,$off_id)
{
    $srg = "INSERT INTO sales_order_address (parent_id,customer_address_id,quote_address_id,postcode,lastname,street,city,email,telephone,country_id,firstname,address_type,company,house_number,toevoeging)
        SELECT '".$newOrderId."' as parent_id,customer_address_id,quote_address_id,postcode,lastname,street,city,email,telephone,country_id,firstname,address_type,company,house_number,toevoeging
        FROM sales_order_address WHERE parent_id = 49600";
    $mysqli->query($srg);
}*/

function revise_billing_shipping_address($mysqli,$newOrderId,$off_id,$customer_data)
{
    $billing_address_text = "";
    $shipping_address_text = "";
    
    $customer_id = $customer_data["id"];
    
    $shipping_address_id_srg = "select entity_id from sales_order_address where address_type = 'shipping' and parent_id = ?";
    $shipping_address_id = fetchOne_s($mysqli, $shipping_address_id_srg,$newOrderId,"entity_id");
    
    $update_srg = "update sales_order set shipping_address_id = ? where entity_id = ?";
    insert_query_ss($mysqli,$update_srg,$shipping_address_id,$newOrderId);
    
    
    
    $billing_address_id_srg = "select entity_id from sales_order_address where address_type = 'billing' and parent_id = ?";
    $billing_address_id = fetchOne_s($mysqli, $billing_address_id_srg,$newOrderId,"entity_id");
    
    $update_srg = "update sales_order set billing_address_id = ? where entity_id = ?";
    insert_query_ss($mysqli,$update_srg,$billing_address_id_srg,$newOrderId);
    
    $__billing_address_id_srg = "select default_billing from customer_entity where entity_id = ?";
    $__billing_address_id = fetchOne_s($mysqli,$__billing_address_id_srg,$customer_id,"default_billing");
    
    
    $_shipping_company_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_company'";
    $_shipping_company = fetchOne_s($mysqli,$_shipping_company_srg,$off_id,"option_value");
    
    $_shipping_contact_name_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_contact_name'";;
    $_shipping_contact_name = fetchOne_s($mysqli,$_shipping_contact_name_srg,$off_id,"option_value");
    
    
    $shipping_contact_bol = explode(" ",$_shipping_contact_name);
    $_shipping_firstname = $shipping_contact_bol[0];
    $_shipping_lastname = "";
    
    
    for ($i = 1;$i < count($shipping_contact_bol);$i++)
    {
        $_shipping_lastname .= $shipping_contact_bol[$i]." ";
    }
    
    
    $_shipping_lastname = trim($_shipping_lastname);

    
    
    //shipping_street
    $_shipping_street_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_street'";;
    $_shipping_street = fetchOne_s($mysqli,$_shipping_street_srg,$off_id,"option_value");
    
    //shipping_postcode
    $_shipping_postcode_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_postcode'";;
    $_shipping_postcode = fetchOne_s($mysqli,$_shipping_postcode_srg,$off_id,"option_value");
    
    //shipping_housenumber
    $_shipping_housenumber_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_housenumber'";;
    $_shipping_housenumber = fetchOne_s($mysqli,$_shipping_housenumber_srg,$off_id,"option_value");
    
    //shipping_toevoeging
    $_shipping_toevoeging_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_toevoeging'";;
    $_shipping_toevoeging = fetchOne_s($mysqli,$_shipping_toevoeging_srg,$off_id,"option_value");
    
    //shipping_city
    $_shipping_city_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_city'";;
    $_shipping_city = fetchOne_s($mysqli,$_shipping_city_srg,$off_id,"option_value");
    
    //select_country
    $_select_country_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'select_country'";;
    $_select_country = fetchOne_s($mysqli,$_select_country_srg,$off_id,"option_value");
    
   
    
    $__shipping_telephone_srg = "select customer_phone from vlaggenactie_offerte where id = ?";
    $_shipping_telephone = clear(fetchOne_s($mysqli,$__shipping_telephone_srg,$off_id,"customer_phone"));
    
    if ($_shipping_telephone == "")
    {
        $_shipping_telephone = "0";
    }
    
    file_put_contents("billing.txt","__billing_address_id srg :".$__billing_address_id.PHP_EOL,FILE_APPEND);
    
    if (strlen($__billing_address_id) > 0)
    {
        $billing_address_srg = "SELECT * FROM customer_address_entity WHERE entity_id = ?";
        $billing_address = fetchAll_s($mysqli,$billing_address_srg,$__billing_address_id);
        if (count($billing_address) > 0)
        {
            $billing_address = $billing_address[0];
            
            $_city          = clear($billing_address["city"]);
            $_company       = clear($billing_address["company"]);
            $_country_id    = clear($billing_address["country_id"]);
            $_firstname     = clear($billing_address["firstname"]);
            $_lastname      = clear($billing_address["lastname"]);
            $_postcode      = clear($billing_address["postcode"]);
            $_street        = clear($billing_address["street"]);
            $_telephone     = clear($billing_address["telephone"]);
            $_house_number  = clear($billing_address["house_number"]);
            $_toevoeging    = clear($billing_address["toevoeging"]);
            
            $update_srg = "update sales_order_address set city = '".$_city."',
                                                            company = '".$_company."',
                                                            country_id = '".$_country_id."',
                                                            firstname = '".$_firstname."',
                                                            lastname = '".$_lastname."',
                                                            postcode = '".$_postcode."',
                                                            street = '".$_street."',
                                                            telephone = '".$_telephone."',
                                                            house_number = '".$_house_number."',
                                                            toevoeging = '".$_toevoeging."'
                                                            
            
                                    where entity_id = ".$billing_address_id;
            $mysqli->query($update_srg);
            
            $update_srg = "update sales_order_grid set billing_name = '' where entity_id = ?";
            insert_query_s($mysqli,$update_srg,$newOrderId);
            
            $billing_name = "";
            if (strlen($_company) > 1)
            {
                $billing_name = $_company;
            }
            else
            {
                $billing_name = $_firstname." ".$_lastname;
            }
            
            
            $billing_name = clear($billing_name);
            
            
            $update_srg = "update sales_order_grid set billing_name = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_name,$newOrderId);
            
            $update_srg = "update sales_order_grid set billing_address = '' where entity_id = ?";
            insert_query_s($mysqli,$update_srg,$newOrderId);
            
            
            $billing_address_text = clear($billing_name.",".$_street.",".$_city.",".$_postcode);
            
            $update_srg = "update sales_order_grid set billing_address = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_address_text,$newOrderId);
            
            
        }
        
    }
    else
    {
       $update_srg = "update sales_order_address set city = '".$_shipping_city."',
                                                            company = '".$_shipping_company."',
                                                            country_id = '".$_select_country."',
                                                            firstname = '".$_shipping_firstname."',
                                                            lastname = '".$_shipping_lastname."',
                                                            postcode = '".$_shipping_postcode."',
                                                            street = '".$_shipping_street."',
                                                            telephone = '".$_shipping_telephone."',
                                                            house_number = '".$_shipping_housenumber."',
                                                            toevoeging = '".$_shipping_toevoeging."'
                                                            
            
                                    where entity_id = ".$billing_address_id;
        file_put_contents("billing.txt","update srg : ".$update_srg.PHP_EOL,FILE_APPEND);
            $mysqli->query($update_srg);
            
        $update_srg = "update sales_order_grid set billing_name = '' where entity_id = ?";
        insert_query_s($mysqli,$update_srg,$newOrderId);
        
        
        $billing_name = "";
            if (strlen($_shipping_company) > 1)
            {
                $billing_name = $_shipping_company;
            }
            else
            {
                $billing_name = $_shipping_firstname." ".$_shipping_lastname;
            }
            
            
            $billing_name = clear($billing_name);
            
            
            $update_srg = "update sales_order_grid set billing_name = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_name,$newOrderId);
            
            
            $update_srg = "update sales_order_grid set billing_address = '' where entity_id = ?";
            insert_query_s($mysqli,$update_srg,$newOrderId);
            
            
            $billing_address_text = clear($billing_name.",".$_shipping_street.",".$_shipping_city.",".$_shipping_postcode);
            
            $update_srg = "update sales_order_grid set billing_address = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_address_text,$newOrderId);
            
            
    }
    
   
    $update_srg = "update sales_order_address set city = '".$_shipping_city."',
                                                            company = '".$_shipping_company."',
                                                            country_id = '".$_select_country."',
                                                            firstname = '".$_shipping_firstname."',
                                                            lastname = '".$_shipping_lastname."',
                                                            postcode = '".$_shipping_postcode."',
                                                            street = '".$_shipping_street."',
                                                            telephone = '".$_shipping_telephone."',
                                                            house_number = '".$_shipping_housenumber."',
                                                            toevoeging = '".$_shipping_toevoeging."'
                                                            
            
                                    where entity_id = ".$shipping_address_id;
    $mysqli->query($update_srg);
           
    //echo $update_srg;
    
    
    $update_srg = "update sales_order_grid set shipping_name = '' where entity_id = ?";
    insert_query_s($mysqli,$update_srg,$newOrderId);
        
        
    $billing_name = "";
    if (strlen($_shipping_company) > 1)
            {
                $billing_name = $_shipping_company;
            }
            else
            {
                $billing_name = $_shipping_firstname." ".$_shipping_lastname;
            }
            
            
            $billing_name = clear($billing_name);
            
            
            $update_srg = "update sales_order_grid set shipping_name = ? where entity_id = ?";
            insert_query_ss($mysqli,$update_srg,$billing_name,$newOrderId);
    
    
    $update_srg = "update sales_order_grid set shipping_address = '' where entity_id = ?";
    insert_query_s($mysqli,$update_srg,$newOrderId);
    
    
    $shipping_address_text = clear($billing_name.",".$_shipping_street.",".$_shipping_city.",".$_shipping_postcode);
            
    $update_srg = "update sales_order_grid set shipping_address = ? where entity_id = ?";
    insert_query_ss($mysqli,$update_srg,$shipping_address_text,$newOrderId);
}

function add_products_to_order($mysqli,$newOrderId,$off_id)
{
    $cart_id = get_cart_id($mysqli);
    
    
    if (strlen($cart_id) > 0)
    {
        $delete_srg = "delete FROM quote_item WHERE quote_id = " . $cart_id;
        $mysqli->query($delete_srg);
    }
    
    $offerte_products_srg = "select * from vlaggenactie_offerteitems where offerte_id = ? order by entity_id asc";
    $offerte_products = fetchAll_s($mysqli,$offerte_products_srg,$off_id);
    foreach ($offerte_products as $offerte_product)
    {
        $product_name       = $offerte_product["product_name"];
        $qty                = $offerte_product["qty"];
        $price              = $offerte_product["price"];
        $offerte_entity_id  = $offerte_product["entity_id"];
        $options            = $offerte_product["options"];
        
        
        
        $tt_product_id = get_product_id($mysqli,$product_name);
        $tt_sku = get_sku($mysqli, $tt_product_id);
        add_to_cart($mysqli, $tt_sku, $qty, $cart_id);
        //echo "urun sepete eklendi";
        
        $update_srg = "update quote_item set it_id = ".$offerte_entity_id.",offerte_id = ".$off_id." where it_id is NULL and quote_id =  " . $cart_id;
        $mysqli->query($update_srg);
        
        $quote_item_id_srg = "select item_id from quote_item where it_id = ? and offerte_id = ?";
        $quote_item_id = fetchOne_ss($mysqli, $quote_item_id_srg,$offerte_entity_id,$off_id,"item_id");
        
      
        
   
        
        $sn_row_total = (float)$price * (int)$qty;
        
        $country_srg = "select option_value from vlaggenactie_offerteitemoptions where option_name = 'select_country' and offerte_id = ?";
        $country = fetchOne_s($mysqli,$country_srg,$off_id,"option_value");
        
        $tax_rate_srg = "select option_value from vlaggenactie_offerteitemoptions where  offerte_id = ? and option_name = 'tax_rate'";
        $tax_rate = fetchOne_s($mysqli,$tax_rate_srg,$off_id,"option_value");
        
        $sn_tax_percent = 0;
        $sn_tax_amount = 0;
        $sn_price_incl_tax = $price;
        $sn_row_total_incl_tax = $sn_row_total;
        if ($country == "NL")
        {
            $sn_tax_percent = 21;
            $sn_tax_amount = $sn_row_total * 0.21;
            $sn_price_incl_tax = $price * 1.21;
            $sn_row_total_incl_tax = $sn_row_total * 1.21;
        }
        else
        {
            if ($tax_rate = "21")
            {
                $sn_tax_percent = 21;
                $sn_tax_amount = $sn_row_total * 0.21;
                $sn_price_incl_tax = $price * 1.21;
                $sn_row_total_incl_tax = $sn_row_total * 1.21;
            
            }
           
        }
        
        
        $sn_price_incl_tax = round($sn_price_incl_tax,2);
        $sn_row_total_incl_tax = round($sn_row_total_incl_tax,2);
        $sn_row_total = round($sn_row_total,2);
        $sn_tax_amount = round($sn_tax_amount,2);
        
        
        
        $array = [];
        $array["qty"] = $qty;
        $array["options"] = json_decode($options,true);
        $array["q_id"] = $quote_item_id;
        $array["pt"] = $product_name;
        $sn_product_options2 = serialize($array);
        $sn_product_options = json_encode($array);
            
            
            
        
        $alan4 = "order_id,";
        $deger4 = $newOrderId . ",";

        $alan4 .= "quote_item_id,";
        $deger4 .= $quote_item_id . ",";

        $alan4 .= "store_id,";
        $deger4 .=  "19,";
    
        $alan4 .= "created_at,";
        $deger4 .= "NOW(),";
    
    
        $alan4 .= "updated_at,";
        $deger4 .= "NOW(),";

        $alan4 .= "product_id,";
        $deger4 .= $tt_product_id . ",";

        $alan4 .= "product_type,";
        $deger4 .= "'simple',";

        $alan4 .= "product_options,";
        $deger4 .= "'" . $sn_product_options . "',";

        $alan4 .= "product_options2,";
        $deger4 .= "'" . $sn_product_options2 . "',";

        $alan4 .= "is_virtual,";
        $deger4 .= "0,";

        $alan4 .= "sku,";
        $deger4 .= "'" . $tt_sku . "',";

        $alan4 .= "`name`,";
        $deger4 .= "'" . $product_name . "',";

        $alan4 .= "qty_ordered,";
        $deger4 .= "'" . $qty . "',";

        $alan4 .= "price,";
        $deger4 .= "'" . $price . "',";
    
        $alan4 .= "base_price,";
        $deger4 .= "'" . $price . "',";
    
        $alan4 .= "original_price,";
        $deger4 .= "'" . $price . "',";
    
        $alan4 .= "base_original_price,";
        $deger4 .= "'" . $price . "',";

        $alan4 .= "tax_percent,";
        $deger4 .= "'" . $sn_tax_percent . "',";
    
        $alan4 .= "tax_amount,";
        $deger4 .= "'" . $sn_tax_amount . "',";
    
        $alan4 .= "base_tax_amount,";
        $deger4 .= "'" . $sn_tax_amount . "',";
    
        $alan4 .= "discount_amount,";
        $deger4 .= "0,";
    
        $alan4 .= "base_discount_amount,";
        $deger4 .= "0,";

        $alan4 .= "row_total,";
        $deger4 .= "'" . $sn_row_total . "',";
    
        $alan4 .= "base_row_total,";
        $deger4 .= "'" . $sn_row_total . "',";
    
        $alan4 .= "price_incl_tax,";
        $deger4 .= "'" . $sn_price_incl_tax . "',";
    
        $alan4 .= "base_price_incl_tax,";
        $deger4 .= "'" . $sn_price_incl_tax . "',";
    
    
        $alan4 .= "row_total_incl_tax,";
        $deger4 .= "'" . $sn_row_total_incl_tax . "',";
    
        $alan4 .= "base_row_total_incl_tax,";
        $deger4 .= "'" . $sn_row_total_incl_tax . "',";
    
        $alan4 .= "it_id,";
        $deger4 .= "'" . $offerte_entity_id . "',";
        
        $alan4 .= "offerte_id,";
        $deger4 .= "'" . $off_id . "',";
    
        $alan4 .= "processed";
        $deger4 .= "1";
        
        $insert_srg4 = "insert into sales_order_item (" . $alan4 . ") values (" . $deger4 . ")";
        $mysqli->query($insert_srg4);
        
        
        
        
        
    }
    //echo "bitti";
   
    
    
}

function get_sku($mysqlitt, $pr_id)
{
    $srg = "SELECT sku FROM catalog_product_entity WHERE entity_id = ".$pr_id;
    $sku = fetchOne($mysqlitt, $srg);

    return $sku;
}


function get_product_id($mysqlitt,$name)
{
    $srg = "select entity_id from catalog_product_entity_varchar where attribute_id = 70 and value = ?";
    $pr_id = fetchOne_s($mysqlitt, $srg,$name,"entity_id");
    if (strlen($pr_id) == 0)
    {
        $pr_id = 2371;
    }
    $pr_id = 2371;
    return $pr_id;
}




function clear($text)
{
    $text = str_replace("'","''",$text);
    $text = trim($text);
    return $text;
}

function add_to_cart($mysqlitt, $sku, $acs_count, $cart_id)
{
    $curl = curl_init();
    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/customer/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"username":"info@snellermedia.nl" ,"password":"As5070995"}',
            CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
                ),
        )
    );

    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);


    $quote_json = '{
                    "cartItem":{"sku":"' . $sku . '","qty":' . (int)$acs_count . ',"quote_id":' . $cart_id . '}

                   }';

    $link = 'https://ttrepro.nl/rest/V1/carts/mine/items';


    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $link,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $quote_json,
        CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,
        'Content-Type: application/json'
      ),
    ));

    $resp = curl_exec($curl);
    curl_close($curl);
    
    
 


}

     
function set_printable($mysqli,$order_id,$offerte_id)
{
    $srg = "SELECT value FROM catalog_product_entity_varchar WHERE  attribute_id = 70 AND entity_id IN (
    SELECT entity_id FROM catalog_product_entity_int WHERE attribute_id = 173 AND VALUE = 1) ORDER BY VALUE asc";

    $result = fetchCol($mysqli,$srg,"value");
   
    $items_srg = "select item_id,product_options2,name,quote_item_id from sales_order_item where order_id = ?";
    $items = fetchAll_s($mysqli,$items_srg,$order_id);
    
    $order_id2_srg = "select increment_id from sales_order where entity_id = ?";
     $order_id2 = fetchOne_s($mysqli,$order_id2_srg,$order_id,"increment_id");
    

    
    if (count($items) > 0)
    {
        $b = 0;
        foreach ($items as $item)
        {
            $item_id            = $item["item_id"];
            $product_options2   = $item["product_options2"];
            $name               = $item["name"];
            $quote_item_id      = $item["quote_item_id"];
            
            $printable = 0;
            if (in_array($name,$result))
            {
                $product_options2_array = unserialize($product_options2);
                if (array_key_exists("options",$product_options2_array))
                {
                    $options = $product_options2_array["options"];
                    $options_json = json_encode($options);
                    if (strpos($options_json,"Frame") !== false)
                    {
                        $printable = 0;
                    }
                    else
                    {
                        $printable = 1;
                    }
                }
               
            }
            else
            {
                $printable  = 0;
            }
            $update_srg = "update sales_order_item set printable = ".$printable." where item_id = ".$item_id;
            $mysqli->query($update_srg);
            
            
            $off_entity_id_srg = "SELECT entity_id FROM vlaggenactie_offerteitems WHERE offerte_id = ? LIMIT ".$b.",1;";
            $off_entity_id = fetchOne_s($mysqli,$off_entity_id_srg,$offerte_id,"entity_id");
            
            $delete_srg = "delete from infogratic_uploadfilelist where quote_id = ?";
            insert_query_s($mysqli,$delete_srg,$quote_item_id);
            
            
            
            
            $srg = "insert into infogratic_uploadfilelist (order_id2,quote_id,file_link,thumbnail_file_link,uzanti1,uzanti2,file_qty,type_qty,fname,file_size,li_name,li_size,li_width,li_height,li_dpi)
                    select '".$order_id2."' as order_id2,'".$quote_item_id."' as quote_id,file_link,thumbnail_file_link,uzanti1,uzanti2,file_qty,type_qty,fname,file_size,li_name,li_size,li_width,li_height,li_dpi FROM infogratic_uploadfilelistofferte WHERE quote_id = ?";
            insert_query_s($mysqli,$srg,$off_entity_id);
            
            $b++;
            
        }
    }
}


function get_cart_id($mysqlitt)
{
    $curl = curl_init();

    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/customer/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"username":"info@snellermedia.nl" ,"password":"As5070995"}',
            CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
                ),
        )
    );

    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);
    
   
   


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ttrepro.nl/rest/V1/carts/mine',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"customerId":6326}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer '.$token,
    'Cookie: PHPSESSID=th2pblk9o2e36eo00qvf092sfh; X_CACHE_KEY=6782fb5f8c47a7a859f22f0ccd5d75b2'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

return $response;
    
  //  $response_array = json_decode($response, true);
//    $cart_id = $response_array["id"];

    
}

function set_fnames($mysqli,$newOrderId)
{
    $increment_id2_srg = "select increment_id from sales_order where entity_id = ?";
    $increment_id2 = fetchOne_s($mysqli,$increment_id2_srg,$newOrderId,"increment_id");
    
    
    $item_ids = fetchCol_s($mysqli,"SELECT DISTINCT(quote_id) as dist FROM infogratic_uploadfilelist WHERE order_id2 = ?",$increment_id2,"dist");
 
   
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
            
            $new_file_name = $increment_id2."_".($a + 1)."_____".count($snc)."___ttr".$item_id;
            //echo $new_file_name.PHP_EOL;
            
            $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
           // echo $update_srg.PHP_EOL;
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
                $_id_srg = "select id from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty." limit ".$i.",1";
                
                $_id = fetchOne($mysqli,$_id_srg);
                
                $new_file_name = $increment_id2."_".($i + 1)."-".$count_type_qty."_".$type_qty."___ttr".$item_id;
                
                $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
               // echo $update_srg.PHP_EOL;
                $mysqli->query($update_srg);
            }
            
        }
        
    }
}
}



?>