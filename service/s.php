<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    
    $configArray = Mage::getSingleton('core/resource')->getConnection('core_write')->getConfig();
    
    $servername = $configArray["host"];
    $username   = $configArray["username"];
    $password   = $configArray["password"];
    $dbname     = $configArray["dbname"];
    
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $sql = "set @entity_id     = 957;set @item_2         = 'Banner 510';set @customer_group = 'Not logged in';select distinct(day) from  matrix_product_price  as t1 where entity_id = @entity_id and atr_2 = @item_2  and type='pp' and customer_group = @customer_group order by day asc";
    $result = $conn->query($sql);
    
    var_dump($result);
    exit;
    
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
        }
    } else {
        echo "0 results";
    }
    $conn->close();
    
    
    
    

    ?>
