<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");


$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$customers_srg = "SELECT entity_id,email FROM customer_entity";
$customers = fetchAll($mysqli,$customers_srg);

foreach ($customers as $customer)
{
    $entity_id = $customer["entity_id"];
    $email = $customer["email"];
    
    echo $entity_id."---".$email.PHP_EOL;
    
    $mag_entity_id_srg = "select entity_id from customer_entity where email = '".$email."'";
    $mag_entity_id = fetchOne($mysqlitt,$mag_entity_id_srg);
    //echo $mag_entity_id.PHP_EOL;
    
    $data_srg = "select 
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 247) as contactperson,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 265) as web_url,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 308) as order_email,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 309) as invoice_email,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 313) as register_telefonnummer,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 314) as register_kvk_nummer,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 317) as register_medewerkers,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 318) as register_functie,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 320) as register_vraag,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 297) as customer_company,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 316) as register_onderneming,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 295) as journal_code,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 289) as customer_limit,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 261) as days_to_invoice,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 15) as taxvat,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 287) as customer_exact_id,
(select value from customer_entity_varchar where entity_id = t1.entity_id and attribute_id = 246) as client_id



 from customer_entity as t1 where t1.entity_id = ".$mag_entity_id.";";
 
    $data = fetchAll($mysqlitt,$data_srg);
    $data = $data[0];
    
    $contactperson          = temizle($data["contactperson"]);          //176..
    insert_data($mysqli,176,$contactperson,$entity_id);
    
    $web_url                = temizle($data["web_url"]);                //178....
    insert_data($mysqli,178,$web_url,$entity_id);
    
    $order_email            = temizle($data["order_email"]);            //182....
    insert_data($mysqli,182,$order_email,$entity_id);
    
    $invoice_email          = temizle($data["invoice_email"]);          //183....
    insert_data($mysqli,183,$invoice_email,$entity_id);
    
    $register_telefonnummer = temizle($data["register_telefonnummer"]); //186...
    insert_data($mysqli,186,$register_telefonnummer,$entity_id);
    
    $register_kvk_nummer    = temizle($data["register_kvk_nummer"]);    //187...
    insert_data($mysqli,187,$register_kvk_nummer,$entity_id);
    
    $register_medewerkers   = temizle($data["register_medewerkers"]);   //189...
    insert_data($mysqli,189,$register_medewerkers,$entity_id);
    
    $register_functie       = temizle($data["register_functie"]);       //190..
    insert_data($mysqli,190,$register_functie,$entity_id);
    
    $register_vraag         = temizle($data["register_vraag"]);         //191....
    insert_data($mysqli,191,$register_vraag,$entity_id);
    
    $customer_company       = temizle($data["customer_company"]);       //193...
    insert_data($mysqli,193,$customer_company,$entity_id);
    
    $register_onderneming   = temizle($data["register_onderneming"]);   //188....
    insert_data($mysqli,188,$register_onderneming,$entity_id);
     
    $journal_code           = temizle($data["journal_code"]);           //185...
    insert_data($mysqli,185,$journal_code,$entity_id);
    
    $customer_limit         = temizle($data["customer_limit"]);         //180...
    insert_data($mysqli,180,$customer_limit,$entity_id);
    
    $days_to_invoice        = temizle($data["days_to_invoice"]);        //177....
    insert_data($mysqli,177,$days_to_invoice,$entity_id);
    
    $taxvat                 = temizle($data["taxvat"]);                 //17....
    insert_data($mysqli,17,$taxvat,$entity_id);
    
    $customer_exact_id      = temizle($data["customer_exact_id"]);      //175....
    insert_data($mysqli,175,$customer_exact_id,$entity_id);
    
    $client_id              = temizle($data["client_id"]);              //174....
    insert_data($mysqli,174,$client_id,$entity_id);
    
    
    usleep(100);
    
    
   // exit;
    
    
}

function insert_data($mysqli,$attribute_id,$attribute_value,$customer_id)
{
    $cnt_srg = "select count(entity_id) from customer_entity_varchar where entity_id = ".$customer_id." and attribute_id = ".$attribute_id;
    $cnt = (int)fetchOne($mysqli,$cnt_srg);
    if ($cnt == 0)
    {
        $insert_srg = "insert into customer_entity_varchar (attribute_id,entity_id,value) 
                        values ('".$attribute_id."','".$customer_id."','".$attribute_value."')";
        $mysqli->query($insert_srg);                
    }
    else
    {
        $update_srg = "update customer_entity_varchar set value = '".$attribute_value."' where entity_id = ".$customer_id." and attribute_id = ".$attribute_id;
        $mysqli->query($update_srg);
    }
};

function temizle($str)
{
    if (is_null($str))
    {
        $str = "";
    }
    return $str;
}

?>