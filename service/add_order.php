<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

//add_invoice_exact_que('3236365323132');

$base_path = Mage::getBaseDir('base');
$xml_path = $base_path."/app/etc/local.xml";
$xml=simplexml_load_file($xml_path);

var_dump($xml);

function add_invoice_exact_que($order_id){
    $servername = "localhost";
    $username = "ttrepron_ttrepro";
    $password = "SlylyDronesPagedShock38";
    $dbname = "ttrepron_ttrepro";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } 

    $sql = "INSERT INTO exact_que (type, id, date) VALUES ('invoice', '".$order_id."', now())";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}



?>