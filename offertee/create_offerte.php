<style>
    .loading
    {
        cursor: progress;
    }
</style>
<script>
function show_upload_offerte(item_id)
{
    window.open(window.origin + "/code/productionprocess/fileuploadofferte/qid/" + item_id, "_blank").focus();
}


function set_fl_upload()
{
      var lnk = window.location.href;
  
   if (lnk.indexOf("/offerte") !== -1)
  {
    const currentUrl = window.location.href;  
    const url = new URL(currentUrl);  
    const params = new URLSearchParams(url.search);
    const id = params.get('id');
    var link = location.origin + "/code/productionprocess/getdat.php?numpar=" + Math.floor((Math.random() * 1000) + 1);

    ;
    jQuery.ajaxSetup({cache: false});
                  
            jQuery.post(link, {
                id: id,
                m: "gettabledata4"
    
              },
              function(data, status) {
                  
               // console.log(data);
                if (data) {
                  
                  var json = JSON.parse(data);
                  var stat = json.stat;
                  var msg  = json.msg;
                  var order_id   = json.orderid;
                  if (msg === null)
                  {
                        
                  }
                  else
                  {
                      var files = msg.split(",");
                      files.forEach(file => {  
                        //document.getElementById("btn_" + file).className = "btn btn-success";
                        document.getElementById("btn_" + file).innerHTML = "Bestanden ontvangen";
                        document.getElementById("btn_" + file).className = "btn btn-success file_upload_button";
                        document.getElementById("btn_" + file).style.color = "#fff";
                    }); 
                  }
                  
                  if (order_id > 0)
                  {
                      var buttons = document.getElementsByTagName("button");
                      for (var i = 0;i < buttons.length;i++)
                      {
                          var active_bt = buttons[i];
                          var active_bt_id = active_bt.getAttribute("id");
                         
                          console.log(active_bt_id);
                      }
                  }
                  
                  
                }
                  
                });
    
    
    
    
  }
}



</script>

<?php

$forbidden_array = ["qid","product_id","pname","Productiedagen"];


use Magento\Framework\App\Bootstrap;
//require __DIR__ . '../app/bootstrap.php';
require "/www/wwwroot/ttrepro.nl/app/bootstrap.php";
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
$resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
$connection = $resource->getConnection();


    $sql = "SELECT   
    cpv.value AS product_name  
FROM   
    catalog_product_entity AS cpe  
JOIN   
    catalog_product_entity_varchar AS cpv ON cpe.entity_id = cpv.entity_id  
JOIN   
    catalog_product_entity_int AS cpei ON cpe.entity_id = cpei.entity_id  
WHERE   
    cpv.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'name' AND entity_type_id = 4)   
AND   
    cpei.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'status' AND entity_type_id = 4)   
AND   
    cpei.value = 1;";
    $products = $connection->fetchAll($sql);
    
    echo "<input type='hidden' id='inp_products' value='".json_encode($products)."' />";


?>

<!DOCTYPE html>  
<html lang="tr">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Create Offerte</title>  
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">  
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>  
</head>  
<body>  

<div class="container mt-5">  
    <h2>Offerte</h2>  
    <button id="addMainRow" class="btn btn-primary mb-3">Add Row</button>  
  
    <table class="table table-bordered" id="mainTable">  
        <thead>  
            <tr>  
                <th>#</th>  
                <th>Product Name</th>  
                <th>Options</th>  
                <th>Quantity</th>  
                <th>Price</th>  
            </tr>  
        </thead>  
        <tbody id="mainTableBody">  
            <!-- Yeni satırlar buraya eklenecek -->
            <?php
                $srg = "select * from vlaggenactie_offerteitems where offerte_id = ".$_GET["id"];
                $result = $connection->fetchAll($srg);
                if (count($result) > 0)
                {
                    $a = 0;
                    foreach ($result as $res)
                    {
                        $product_name = $res["product_name"];
                        $qty = $res["qty"];
                        $price = round($res["price"],2);
                        $entity_id = $res["entity_id"];
                        
                        echo '<tr id="tr_original_'.$entity_id.'" class="maintable">  
                    <td><button class="btn btn-danger deleteMainRow">Delete</button></td>  
                    <td><input type="text" placeholder="Product Name" value="'.$product_name.'" class="inp_product_name" />&nbsp;&nbsp;<button onclick="website_product('.$_GET["id"].')" class="btn btn-danger">Website Product</button></td>  
                    <td class="td_product_options"><button class="btn btn-info addSubRow" data-id="'.$a.'">Add row</button>  
                        <div class="mt-2 subTableContainer" id="subTableContainer'.$a.'">  
                            <table class="table table-bordered">  
                                <thead>  
                                    <tr>  
                                        <th>#</th>  
                                        <th>Option Name</th>  
                                        <th>Option Value</th>  
                                        <th>İşlemler</th>  
                                    </tr>  
                                </thead>  
                                <tbody class="subTableBody" id="subTableBody'.$a.'">'; 
                             
                                $options =     $res["options"]; 
                                if (strlen($options)> 0)
                                {
                                    $options_array = json_decode($options,true);
                                    $b = 0;
                                    foreach ($options_array as $options_arr)
                                    {
                                        $atr_def = $options_arr["atr_def"];
                                        $atr_val = $options_arr["atr_val"];
                                        
                                        if (!in_array($atr_def,$forbidden_array)){
                                        echo '<tr>  
                                                    <td>'.$b.'</td>  
                                                    <td><input type="text" placeholder="Option Name" value="'.$atr_def.'" class="option_name" /></td>  
                                                    <td><input type="text" placeholder="Option Value" value="'.$atr_val.'" class="option_value" /></td>  
                                                    <td><button class="btn btn-danger deleteSubRow">delete</button></td>  
                                                </tr>';
                                        $b++;
                                        }
                                    }
                                    
                                   
                                 
                                }
                                
                            $btn_text = "";
                            $file_count_srg = "select * from infogratic_uploadfilelistofferte where quote_id = ".$entity_id;
                            $files_count = $connection->fetchAll($file_count_srg);
                            
                            if (count($files_count) > 0)
                            {
                                 $btn_text = '<button class="btn btn-success file_upload_button" style="float: right; width: 99%; text-transform: capitalize; font-weight: bold; color: rgb(255, 255, 255);" id="btn_'.$entity_id.'" onclick="show_upload_offerte('.$entity_id.')">Bestanden ontvangen</button>';
                             
                            }
                                
                                
                            //$btn_text = '<button class="btn notuploaded" style="float:right;width: 99%;text-transform: capitalize;color:#ff6600 !important;font-weight:bold" id="btn_'.$entity_id.'" onclick="show_upload_offerte('.$entity_id.')">Bestanden uploaden</button>'; 
                            
                           
                             
                            echo    '</tbody>  
                            </table> 
                            '.$btn_text.'
                        </div> </td>  
                    <td><input type="number" placeholder="Quantity" value="'.$qty.'" class="inp_quantity" onkeyup="update_total()" /></td>  
                    <td><input type="number" placeholder="Price" value="'.$price.'" class="inp_price" onkeyup="update_total()" /></td>  
                </tr>';
                        $a++;
                    }    
                }
               
            
            
            
            ?>
        </tbody>  
    </table> 
    
    <br>
    <br>
    <?php 
        $off_id = $_GET["id"];
        
        $shipping_method = "";
        $shipping_method_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'shipping_method' and offerte_id = ".$off_id;
        $shipping_method_array = $connection->fetchAll($shipping_method_srg);
        if (count($shipping_method_array) > 0)
        {
            $shipping_method_array = $shipping_method_array[0];
            $shipping_method =  $shipping_method_array["option_value"];
        }
        
        
        $shipping_fee = "";
        $shipping_fee_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'shipping_fee' and offerte_id = ".$off_id;
        $shipping_fee_array = $connection->fetchAll($shipping_fee_srg);
        if (count($shipping_fee_array) > 0)
        {
            $shipping_fee_array = $shipping_fee_array[0];
            $shipping_fee =  $shipping_fee_array["option_value"];
        }
        
        $tax_rate = "";
        $tax_rate_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'tax_rate' and offerte_id = ".$off_id;
        $tax_rate_array = $connection->fetchAll($tax_rate_srg);
        if (count($tax_rate_array) > 0)
        {
            $tax_rate_array = $tax_rate_array[0];
            $tax_rate =  $tax_rate_array["option_value"];
        }
        
        $date_expire = "";
        $date_expire_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'date_expire' and offerte_id = ".$off_id;
        $date_expire_array = $connection->fetchAll($date_expire_srg);
        if (count($date_expire_array) > 0)
        {
            $date_expire_array = $date_expire_array[0];
            $date_expire =  $date_expire_array["option_value"];
        }
        
        $date_delivery = "";
        $date_delivery_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'date_delivery' and offerte_id = ".$off_id;
        $date_delivery_array = $connection->fetchAll($date_delivery_srg);
        if (count($date_delivery_array) > 0)
        {
            $date_delivery_array = $date_delivery_array[0];
            $date_delivery =  $date_delivery_array["option_value"];
        }
        
        
        $payment_type = "";
        $payment_type_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'payment_type' and offerte_id = ".$off_id;
       $payment_type_array = $connection->fetchAll($payment_type_srg);
        if (count($payment_type_array) > 0)
        {
            $payment_type_array = $payment_type_array[0];
            $payment_type =  $payment_type_array["option_value"];
        }
        
        $cash_amount = "";
        $cash_amount_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'cash_amount' and offerte_id = ".$off_id;
       $cash_amount_array = $connection->fetchAll($cash_amount_srg);
        if (count($cash_amount_array) > 0)
        {
            $cash_amount_array = $cash_amount_array[0];
            $cash_amount =  $cash_amount_array["option_value"];
        }
        
        $payment_description = "";
        $payment_description_srg = "select * from vlaggenactie_offerteitemoptions where option_name = 'payment_description' and offerte_id = ".$off_id;
        $payment_description_array = $connection->fetchAll($payment_description_srg);
        if (count($payment_description_array) > 0)
        {
            $payment_description_array = $payment_description_array[0];
            $payment_description =  $payment_description_array["option_value"];
        }
        
        ?>
    
    
      <table class="table table-bordered" id="table_shipping">  
        <tbody>
            <tr>
                <td>Shipping Method</td>
           
                <td><select id="select_shipping_method">
                        <option value="0" <?php if($shipping_method == "0"){echo "selected";} ?> >Pickup</option>
                        <option value="1" <?php if($shipping_method == "1"){echo "selected";} ?> >Transmission</option>
                        <option value="2" <?php if($shipping_method == "2"){echo "selected";} ?> >On bezorg</option>
                </select></td>
            </tr>
            
            <tr>
                <td>Shipping Fee</td>
             
                <td><input type="number" placeholder="Shipping fee" id="inp_shipping_fee" onkeyup="update_total()" value="<?= $shipping_fee; ?>" /></td>
            </tr>
            
             <tr>
                <td>Tax Rate</td>
             
                <td>
                    <select id="sel_tax_rate" onchange="update_total()">
                        <option value="21" <?php if($tax_rate == "21"){echo "selected";} ?> >21</option>
                        <option value="0"  <?php if($tax_rate == "0"){echo "selected";} ?> >0</option>
                    </select></td>
            </tr>
            
            
            
            
            <tr>
                <td>Grand Total</td>
             
                <td><input type="text" placeholder="Grand Total" id="inp_grand_total" disabled="" /></td>
            </tr>
            
        </tbody>
      
      </table>
      
      <br>
      <br>
      
      
            <table class="table table-bordered" id="table_shipping">  
        <tbody>
            <tr>
                <td>Expire Date</td>
           
                <td><input type="date" id="date_expire" value="<?php  if(strlen($date_expire) > 0){echo $date_expire;}  ?>" /></td>
            </tr>
            
            <tr>
                <td>Delivery Date</td>
             
                <td><input type="date" id="date_delivery"  value="<?php  if(strlen($date_delivery) > 0){echo $date_delivery;}  ?>"  /></td>
            </tr>
            
            <tr>
                <td>Payment Type</td>
                <td>
                    <select id="sel_payment_type" onchange="check_payment_type()">
                        <option value="0" <?php if($payment_type == "0"){echo "selected";} ?> >Totally cash</option>
                        <option value="1" <?php if($payment_type == "1"){echo "selected";} ?> >Partially cash</option> 
                    </select>
                </td>
            </tr>
            
            <?php 
                $display = "none";
                
               
                
                if ($payment_type == "1")
                {
                    $display = "table-row";
                };
                
                  
                ?>
            
            
            <tr id="tr_cash_amount" style="display:<?php echo $display; ?>">
                <td>Cash Amount</td>
                <td><input type="number" id="inp_cash_amount" value="<?php echo $cash_amount; ?>" /></td>
              </tr>
            
            <tr id="tr_payment_description"  style="display:<?php echo $display; ?>">
                <td>Payment Description</td>
                <td><input type="text" id="inp_payment_description" value="<?php echo $payment_description; ?>" /></td>
            </tr>
             
            
        </tbody>
      
      </table>
      
      <script>
          function check_payment_type()
          {
              const payment_type = document.getElementById("sel_payment_type").value;
              const tr_cash_amount = document.getElementById("tr_cash_amount");
              const tr_payment_description = document.getElementById("tr_payment_description");
              if (payment_type == "0")
              {
                  tr_cash_amount.style.display = "none";
                  tr_payment_description.style.display = "none";
                  
              }
              if (payment_type == "1")
              {
                  tr_cash_amount.style.display = "table-row";
                  tr_payment_description.style.display = "table-row";
                  
              }
          }
      </script>
      <br>
      <br>

    <?php
        
        $customer_email_srg = "SELECT customer_email FROM vlaggenactie_offerte WHERE id = ".$off_id;
        $customer_email = $connection->fetchOne($customer_email_srg); 
        
      
        
        $customer_id_srg = "SELECT entity_id FROM customer_entity WHERE email = '".$customer_email."'";
        $customer_id = $connection->fetchOne($customer_id_srg);
        
        $shipping_address_id = 0; 
        if (strlen($customer_id) > 0)
        {
            $shipping_address_id_srg = "SELECT default_shipping FROM customer_entity WHERE email = '".$customer_email."'";
            $shipping_address_id = (int)$connection->fetchOne($shipping_address_id_srg);
            
            if (strlen($shipping_address_id) == 0)
            {
                $shipping_address_id_srg = "SELECT entity_id FROM customer_address_entity WHERE parent_id = ".$customer_id." LIMIT 1";
                $shipping_address_id = (int)$connection->fetchOne($shipping_address_id_srg);
            }
            
        }
        
        
        $shipping_company = "";
        $shipping_company_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_company'";
      
        
        $shipping_company_array = $connection->fetchAll($shipping_company_srg);
        if (count($shipping_company_array) > 0)
        {
            $shipping_company_array = $shipping_company_array[0];
            $shipping_company = $shipping_company_array["option_value"];
        }
        
        if ($shipping_company == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_company = $connection->fetchOne("SELECT company FROM customer_address_entity WHERE entity_id = ".$shipping_address_id);
            }
            
        }
        
        $shipping_contact_name = "";
        $shipping_contact_name_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_contact_name'";
        $shipping_contact_name_array = $connection->fetchAll($shipping_contact_name_srg);
       
        if (count($shipping_contact_name_array) > 0)
        {
            $shipping_contact_name_array = $shipping_contact_name_array[0];
            $shipping_contact_name = $shipping_contact_name_array["option_value"];
        }
        
        if ($shipping_contact_name == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_contact_name = $connection->fetchOne("SELECT CONCAT(firstname,' ',lastname) FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);
            }
            
        }
        
        //shipping_street
        $shipping_street = "";
        $shipping_street_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_street'";
        $shipping_street_array = $connection->fetchAll($shipping_street_srg);
        if (count($shipping_street_array) > 0)
        {
            $shipping_street_array = $shipping_street_array[0];
            $shipping_street = $shipping_street_array["option_value"];
        }
        
        if ($shipping_street == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_street = $connection->fetchOne("SELECT street FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);
            }
            
        }
        
        //shipping_postcode
        $shipping_postcode = "";
        $shipping_postcode_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_postcode'";
        $shipping_postcode_array = $connection->fetchAll($shipping_postcode_srg);
        if (count($shipping_postcode_array) > 0)
        {
            $shipping_postcode_array = $shipping_postcode_array[0];
            $shipping_postcode = $shipping_postcode_array["option_value"];
        }
        
        if ($shipping_postcode == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_postcode = $connection->fetchOne("SELECT postcode FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);    
            }
            
        }
        
        //shipping_housenumber
        $shipping_housenumber = "";
        $shipping_housenumber_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_housenumber'";
        $shipping_housenumber_array = $connection->fetchAll($shipping_housenumber_srg);
        
        if (count($shipping_housenumber_array) > 0)
        {
             $shipping_housenumber_array = $shipping_housenumber_array[0];
            $shipping_housenumber = $shipping_housenumber_array["option_value"];
        }
        
        if ($shipping_housenumber == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_housenumber = $connection->fetchOne("SELECT house_number FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);
            }
            
        }
        
        //shipping_toevoeging
        $shipping_toevoeging = "";
        $shipping_toevoeging_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_toevoeging'";
        $shipping_toevoeging_array = $connection->fetchAll($shipping_toevoeging_srg);
        if (count($shipping_toevoeging_array) > 0)
        {
            $shipping_toevoeging_array = $shipping_toevoeging_array[0];
            $shipping_toevoeging = $shipping_toevoeging_array["option_value"];
        }
        
        if ($shipping_toevoeging == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_toevoeging = $connection->fetchOne("SELECT toevoeging FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);
            }
            
        }
        
        
        
        //shipping_city
        $shipping_city = "";
        $shipping_city_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'shipping_city'";
        $shipping_city_array = $connection->fetchAll($shipping_city_srg);
        if (count($shipping_city_array) > 0)
        {
            $shipping_city_array = $shipping_city_array[0];
            $shipping_city = $shipping_city_array["option_value"];
        }
        
        if ($shipping_city == "")
        {
            if ($shipping_address_id > 0)
            {
                $shipping_city = $connection->fetchOne("SELECT city FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);
            }
            
        }
        
        //select_country
        $select_country = "";
        $select_country_srg = "SELECT * FROM vlaggenactie_offerteitemoptions WHERE offerte_id = ".$off_id." AND option_name = 'select_country'";
        $select_country_array = $connection->fetchAll($select_country_srg);
        if (count($select_country_array) > 0)
        {
            $select_country_array = $select_country_array[0];
            $select_country = $select_country_array["option_value"];
        }
        
        if ($select_country == "")
        {
            if ($shipping_address_id > 0)
            {
                $select_country = $connection->fetchOne("SELECT country_id FROM customer_address_entity WHERE entity_id  = ".$shipping_address_id);
            }
            
        }
    ?>    
     <table class="table table-bordered" id="table_address">  
        <tbody>
            <tr>
                <td>Company</td>
                <td><input type="text" placeholder="Shipping Company" id="shipping_company" value="<?= $shipping_company ?>" /></td>
            </tr>
            
            <tr>
                <td>Contact Name</td>
                <td><input type="text" placeholder="Shipping Contact Name" id="shipping_contact_name" value="<?= $shipping_contact_name ?>" /></td>
            </tr>
          
           <tr>
                <td>Street</td>
                <td><input type="text" placeholder="Shipping Street" id="shipping_street" value="<?= $shipping_street ?>" /></td>
            </tr>
            
            <tr>
                <td>Postcode</td>
                <td><input type="text" placeholder="Shipping Postcode" id="shipping_postcode" value="<?= $shipping_postcode ?>" /></td>
            </tr>
            
            <tr>
                <td>House Number</td>
                <td><input type="text" placeholder="Shipping House Number" id="shipping_housenumber" value="<?= $shipping_housenumber ?>" /></td>
            </tr>
            
            <tr>
                <td>Toevoeging</td>
                <td><input type="text" placeholder="Shipping Toevoeging" id="shipping_toevoeging" value="<?= $shipping_toevoeging ?>" /></td>
            </tr>
            
             <tr>
                <td>City</td>
                <td><input type="text" placeholder="Shipping City" id="shipping_city" value="<?= $shipping_city ?>" /></td>
            </tr>
            
            <tr>
                <td>Country</td>
                <td><select id="select_country" onchange="update_total()">
                        <option value="NL" <?php if($select_country == "NL"){echo "selected"; } ?> >Nederland</option>
                        <option value="DE" <?php if($select_country == "DE"){echo "selected"; } ?> >Germany</option>
                        <option value="BE" <?php if($select_country == "BE"){echo "selected"; } ?> >Belgium</option>
                        <option value="ES" <?php if($select_country == "ES"){echo "selected"; } ?> >Spain</option>
                </select></td>
            </tr>
            
            
        </tbody>
      </table>
      
      <br>
      <br>
      <button class="btn btn-success" style="width:100%" onclick="save_all()" id="btn_save">Save ALL</button>
      
       <br>
      <br>
      
</div>  

<script> 
function save_all()
{
    document.getElementById("btn_save").disabled = true;
    document.getElementById("btn_save").className = "btn btn-success loading";
    let dat = [];
    let products = [];
    var trs = document.getElementById("mainTableBody").getElementsByClassName("maintable");
    
    var shipping_method = document.getElementById("select_shipping_method").value;
    var shipping_fee = document.getElementById("inp_shipping_fee").value;
    

    
    var shipping_company        = document.getElementById("shipping_company").value;
    var shipping_contact_name   = document.getElementById("shipping_contact_name").value;
    var shipping_street         = document.getElementById("shipping_street").value;
    var shipping_postcode       = document.getElementById("shipping_postcode").value;
    var shipping_housenumber    = document.getElementById("shipping_housenumber").value;
    var shipping_toevoeging     = document.getElementById("shipping_toevoeging").value;
    var shipping_city           = document.getElementById("shipping_city").value;
    var select_country          = document.getElementById("select_country").value;
    var date_expire             = document.getElementById("date_expire").value;
    var date_delivery           = document.getElementById("date_delivery").value;
    var payment_type            = document.getElementById("sel_payment_type").value;
    var payment_description     = document.getElementById("inp_payment_description").value;
    var cash_amount             = document.getElementById("inp_cash_amount").value;
    if (cash_amount == "")
    {
        cash_amount = "0";
    }
    
    
    if (isValidDate(date_expire) == false)
    {
        alert("enter valid expire date");
        return;
    }
    
    if (isValidDate(date_delivery) == false)
    {
        alert("enter valid delivery date");
        return;
    }
    
    
    for (var i = 0;i < trs.length;i++)
    {
        var aktif_tr = trs[i];
        var product_name = aktif_tr.getElementsByClassName("inp_product_name")[0]["value"];
        var inp_quantity = aktif_tr.getElementsByClassName("inp_quantity")[0]["value"];
        var inp_price = aktif_tr.getElementsByClassName("inp_price")[0]["value"];
        var td_product_options = aktif_tr.getElementsByClassName("td_product_options")[0];
        var options = [];
        
        
        var trs_ = td_product_options.getElementsByTagName("tr");
        if (trs_.length > 1)
        {
            for (var j = 1;j < trs_.length;j++)
            {
                var aktif_tr_ = trs_[j];
                var option_name = aktif_tr_.getElementsByClassName("option_name")[0].value;
                var option_value = aktif_tr_.getElementsByClassName("option_value")[0].value;
                
                let option = new Object();
                if (option_name.length > 0)
                {
                    option.atr_def = option_name; 
                    option.atr_val = option_value;
                    //console.log(JSON.stringify(option));  
                    options.push(option);
                
                    // console.log(aktif_tr_);
                }
             
            }
        
        }
        
     
        
        
        let pr                      = new Object();
        pr.name                     = product_name;
        pr.offid                    = '<?= $_GET["id"] ?>';
        pr.quantity                 = inp_quantity;  
        pr.price                    = inp_price; 
        pr.options                  = options;
        pr.shipping_method          = shipping_method;
        pr.shipping_fee             = shipping_fee;
        pr.shipping_company         = shipping_company;
        pr.shipping_contact_name    = shipping_contact_name;
        pr.shipping_street          = shipping_street;
        pr.shipping_postcode        = shipping_postcode;
        pr.shipping_housenumber     = shipping_housenumber;
        pr.shipping_toevoeging      = shipping_toevoeging;
        pr.shipping_city            = shipping_city;
        pr.select_country           = select_country;
        pr.tax_rate                 = document.getElementById("sel_tax_rate").value;
        pr.date_expire              = date_expire;
        pr.date_delivery            = date_delivery;
        pr.payment_type             = payment_type;
        pr.payment_description      = payment_description;
        pr.cash_amount              = cash_amount;
   
   

        
        products.push(pr);
    }
    
  console.log( JSON.stringify(products));
   
    // AJAX isteği ile PHP dosyasına gönder  
    fetch("save.php", {  
        method: "POST",  
        headers: {  
            "Content-Type": "application/json",  
        },  
        body: JSON.stringify(products),  
    })  
    .then(response => response.json())  
    .then(data => { 
            console.log(data);
    
            var stat = data.stat;
            var msg = data.msg;
            alert(msg);      
            
        
     
       
    })  
    .catch((error) => {  
        console.error("Hata:", error); 
        alert("Saved2");
        
  
    });  
}

function isValidDate(dateString) {  
    // Geçerli tarih formatını kontrol et (YYYY-MM-DD)  
    const regex = /^\d{4}-\d{2}-\d{2}$/;  
    if(!dateString.match(regex)) {  
        return false; // format uyumsuz  
    }  

    const date = new Date(dateString);  
    const timestamp = date.getTime();  

    // Eğer tarih geçerli değilse timestamp NaN olacaktır  
    return timestamp && timestamp > 0;  
} 

function isJSON(value) {  
  if (typeof value === 'string') {  
    try {  
      JSON.parse(value);  
      return true;  
    } catch (e) {  
      return false;  
    }  
  }  
  return false;  
}  

function isObject(value) {  
  return value && typeof value === 'object' && !Array.isArray(value);  
} 

function get_mainrow_count()
{
    var maintable_items = document.getElementsByClassName("maintable").length;
    return maintable_items;
}



$(document).ready(function() {  
    let mainRowCount = 0; // Ana tablo için sayaç  
    let subRowCount = 0;   // İç tablo için sayaç  

    // Ana tabloya yeni satır ekleme  
    $('#addMainRow').click(function() {  
        set_offerte_id('<?= $_GET["id"] ?>');
        //mainRowCount++;
        mainRowCount = get_mainrow_count();
        $('#mainTableBody').append(  
            `<tr class="maintable">  
                <td><button class="btn btn-danger deleteMainRow">Delete</button></td>  
                <td><input type="text" placeholder="Product Name" class="inp_product_name" />&nbsp;&nbsp;<button onclick="website_product(<?php echo $_GET["id"]; ?>)" class="btn btn-danger">Website Product</button></td>  
                <td class="td_product_options"><button class="btn btn-info addSubRow" data-id="${mainRowCount}">Add row</button>  
                    <div class="mt-2 subTableContainer" id="subTableContainer${mainRowCount}" style="display: none;">  
                        <table class="table table-bordered">  
                            <thead>  
                                <tr>  
                                    <th>#</th>  
                                    <th>Option Name</th>  
                                    <th>Option Value</th>  
                                    <th>İşlemler</th>  
                                </tr>  
                            </thead>  
                            <tbody class="subTableBody" id="subTableBody${mainRowCount}">  
                                <!-- İç tabloya yeni satırlar buraya eklenecek -->  
                            </tbody>  
                        </table>  
                    </div> </td>  
                <td><input type="number" placeholder="Quantity" class="inp_quantity" onkeyup="update_total()" /></td>  
                <td><input type="number" placeholder="Price" class="inp_price" onkeyup="update_total()" /></td>  
            </tr>`  
        );  
    });  

    // Ana tablodan satır silme  
    $('#mainTableBody').on('click', '.deleteMainRow', function() {
        var closestTr = $(this).closest("tr");
        closestTr.remove(); 
        
        var closestTrID = closestTr.attr("id");
        if (closestTrID !== undefined)
        {
            if (closestTrID.indexOf("tr_original_") >= 0)
            {
                delete_offerte_row(closestTrID);
            }
        }
        
        update_total();
        
        
        
    });  

    // İç tabloya yeni satır ekleme  
    $('#mainTableBody').on('click', '.addSubRow', function() {  
        const id = $(this).data('id');  
        let subRowCount = $(`#subTableBody${id} tr`).length + 1; // İç tablo için satır sayısını al  

        // İç tabloyu göster  
        $(`#subTableContainer${id}`).show();  

        $(`#subTableBody${id}`).append(  
            `<tr>  
                <td>${subRowCount}</td>  
                <td><input type="text" placeholder="Option Name" class="option_name" /></td>  
                <td><input type="text" placeholder="Option Value" class="option_value" /></td>  
                <td><button class="btn btn-danger deleteSubRow">delete</button></td>  
            </tr>`  
        );  
    });  

    // İç tablodan satır silme  
    $('#mainTableBody').on('click', '.deleteSubRow', function() {  
        $(this).closest('tr').remove();  
    });  
});

function delete_offerte_row(closestTrID)
{
    closestTrID = closestTrID.replace("tr_original_","");
    var link = location.origin + "/code/productionprocess/getdat.php?numpar=" + Math.floor((Math.random() * 1000) + 1);
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() 
    {
        
      var data = this.responseText;
      if (JSON.parse(data))
      {
          update_total();
             //window.open(window.origin, "_blank").focus();    
      }
    }

    xhttp.open("POST", link);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("m=deleteofferterow&id=" + closestTrID);
}
function set_offerte_id(offerte_id)
{
    var link = location.origin + "/code/productionprocess/getdat.php?numpar=" + Math.floor((Math.random() * 1000) + 1);
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() 
    {
        
      var data = this.responseText;
      if (JSON.parse(data))
      {
             //window.open(window.origin, "_blank").focus();    
      }
    }

    xhttp.open("POST", link);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("m=setofferteid&id=" + offerte_id);
}




function website_product(offerte_id)
{
    var link = location.origin + "/code/productionprocess/getdat.php?numpar=" + Math.floor((Math.random() * 1000) + 1);
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() 
    {
        
      var data = this.responseText;
      if (JSON.parse(data))
      {
             window.open(window.origin, "_blank").focus();    
      }
    }

    xhttp.open("POST", link);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("m=setofferteid&id=" + offerte_id);
}
window.addEventListener('load', function() {  
  setTimeout(function() {  
    // Çalıştırmak istediğiniz fonksiyon  
    update_total();  
  }, 100);  
}); 


  jQuery(document).ready(function() {
    jQuery(window).on("blur focus", function(e) {
      var prevType = jQuery(this).data("prevType");
      if (prevType != e.type) { //  reduce double fire issues
        switch (e.type) {
          case "blur":
            //console.log("blur");
            break;
          case "focus":
            console.log("focus");
            set_fl_upload();
            get_offerte_files();
            update_total();
            
            
            
            break;
        }
      }
      jQuery(this).data("prevType", e.type);
    })
  });
  
  function get_offerte_files()
  {
        var offerte_id = '<?php echo $_GET["id"] ?>';
       // console.log(offerte_id);
        var link = location.origin + "/code/productionprocess/getdat.php?numpar=" + Math.floor((Math.random() * 1000) + 1);
        const xhttp = new XMLHttpRequest();
        xhttp.onload = function() 
        {
            
          var data = this.responseText;
          if (JSON.parse(data))
          {
              var json = JSON.parse(data);
              var stat = json.stat;
              if (stat == "ok")
              {
                  var ids = [];
                  var dat = json.dat;
                  var files = json.files;
                  if (files == null)
                  {
                      files = "";
                  }
                  console.log(files);
                  var files_array = files.split(",");
                  console.log(files_array);
                  dat.forEach(item => {  
                       console.log(item);  
                        var entity_id = item.entity_id;
                        ids.push("tr_original_" + entity_id);
                        var offerte_id = item.offerte_id;
                        var options = item.options;
                        var price = parseFloat(item.price);
                        price = price.toFixed(2);
                        
                        var product_name = item.product_name;
                        var qty = item.qty;
                        
                        //console.log(options);
                        var options_json = JSON.parse(options);
                        
                        
                        var tr_id = "tr_original_" + entity_id;
                        const table = document.getElementById(tr_id);
                        if (table)
                        {
                            console.log("var");
                        }
                        else
                        {
                            var subtable = "";
                            var s = 0;
                            options_json.forEach(option => 
                            {
                                var atr_def_ = option.atr_def;
                                var atr_val_ = option.atr_val;
                                
                                if (atr_def_ != "qid" && atr_def_ != "pname" && atr_def_ != "product_id" && atr_def_ != "Productiedagen")
                                {
                                    subtable += `<tr>  
                                        <td>` + s + `</td>  
                                        <td><input type="text" placeholder="Option Name" value="` + atr_def_ + `" class="option_name" /></td>  
                                        <td><input type="text" placeholder="Option Value" value="` + atr_val_ + `" class="option_value" /></td>  
                                        <td><button class="btn btn-danger deleteSubRow">delete</button></td>  
                                    </tr>`; 
                                    s++;
                                }
                                
                                
                            });
                            
                            
                            var btn_text = "";
                            if (files_array.includes(String(entity_id)))
                            {
                                btn_text = `<button class="btn btn-success file_upload_button" style="float: right; width: 99%; text-transform: capitalize; font-weight: bold; color: rgb(255, 255, 255);" id="btn_` + entity_id + `" onclick="show_upload_offerte(` + entity_id + `)">Bestanden ontvangen</button>`;
                            }
                            
                        
                            
                            $('#mainTableBody').append(  
                                `<tr id="tr_original_` + entity_id + `" class="maintable">  
                                    <td><button class="btn btn-danger deleteMainRow">Delete</button></td>  
                                    <td><input type="text" placeholder="Product Name" value="` + product_name + `" class="inp_product_name" />&nbsp;&nbsp;<button onclick="website_product(<?php echo $_GET["id"]; ?>)" class="btn btn-danger">Website Product</button></td>  
                                    <td class="td_product_options"><button class="btn btn-info addSubRow" data-id="10">Add row</button>  
                                        <div class="mt-2 subTableContainer" id="subTableContainer10">  
                                            <table class="table table-bordered">  
                                                <thead>  
                                                    <tr>  
                                                        <th>#</th>  
                                                        <th>Option Name</th>  
                                                        <th>Option Value</th>  
                                                        <th>İşlemler</th>  
                                                    </tr>  
                                                </thead>  
                                                <tbody class="subTableBody" id="subTableBody10">` + subtable + `</tbody>  
                                            </table>  
                                        </div> ` + btn_text + ` </td>  
                                    <td><input type="number" placeholder="Quantity" value="` + qty +  `" class="inp_quantity" onkeyup="update_total()" /></td>  
                                    <td><input type="number" placeholder="Price" value="` + price +  `" class="inp_price" onkeyup="update_total()" /></td>  
                                </tr>`  
                            ); 
                            
                            
                            
                            console.log("yok");
                        }
                        
     
                        
                        
                });  
                  
                delete_olds(ids); 
                update_total();
              }
           
                
          }
        }
    
        xhttp.open("POST", link);
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhttp.send("m=getoffertefiles&id=" + offerte_id);
  }
  function findDifferentItems(array1, array2) {  
  return array1.filter(item => !array2.includes(item));  
} 
    function delete_olds(ids)
    {
        console.log(ids);
        var mainitems = document.getElementsByClassName("maintable");
        var main_array = [];
         for (var j = 0;j < mainitems.length;j++)
        {
            var active_item = mainitems.item(j);
            var active_item_id = active_item.getAttribute("id");
            if (active_item_id.indexOf("tr_original_") != -1)
            {
                main_array.push(active_item_id);
            }
          
            
        }
        
        console.log(main_array);
        var diff_items = findDifferentItems(main_array, ids);
        
        
        for (var k = 0;k < diff_items.length;k++)
        {
            var active_item_idd = diff_items[k];
            var rowToDelete = document.getElementById(active_item_idd);  
            rowToDelete.remove();
            
            console.log(active_item_idd);
            
        }
    } 

  
  function update_total()
  {
      console.log("upp");
      var cls_name = "maintable";
      var trs = document.getElementsByClassName(cls_name);
      var tot = 0;
      console.log(trs.length);
      if (trs.length > 0)
      {
          for (var i = 0;i < trs.length;i++)
          {
              var cls_name1 = "inp_quantity";
              var cls_name2 = "inp_price";
              
              var active_tr = trs.item(i);
              var qty = active_tr.getElementsByClassName(cls_name1)[0]["value"].trim();
              var price = active_tr.getElementsByClassName(cls_name2)[0]["value"].trim();
              
              if (qty.length == 0)
              {
                 qty = 1;    
              }
              if (price.length == 0)
              {
                 price = 0;    
              }
              price = parseFloat(price);
              qty = parseInt(qty);
              console.log("price : " + price + "___qty : " + qty);
              
              tot += price * qty;
              
              
              
          }
      }
      
      var shipping_fee = document.getElementById("inp_shipping_fee").value.trim();
      if (shipping_fee.length == 0)
      {
          shipping_fee = 0;
      }
      shipping_fee = parseFloat(shipping_fee);
      console.log(shipping_fee);
      var sel_tax_rate = document.getElementById("sel_tax_rate").value;
      var select_country = document.getElementById("select_country").value;
      console.log(select_country);
      var tot2  = 0;
      if (select_country == "NL")
      { 
          console.log(tot);
          console.log(shipping_fee);
          
          
          tot2 = (tot + shipping_fee) * 1.21;
      }
      else
      {
          if (sel_tax_rate == "21")
          {
               tot2 = (tot + shipping_fee) * 1.21;
          }
          else
          {
              tot2 = (tot + shipping_fee) * 1;
          }
        
          
       
      }
      console.log(tot2);
      
      document.getElementById("inp_grand_total").value = tot2.toFixed(2);
      
  }
  
</script>  

</body>  
</html>