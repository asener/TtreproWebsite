<?php
    include("connection.php");
    include("fetch.php");

    $srg = "select *  from customer_address_entity where house_number is NULL and country_id = 'NL'";
    $result = fetchAll($mysqli,$srg);
    
    if (count($result) > 0)
    {
        foreach ($result as $res)
        {
            $entity_id = $res["entity_id"];
            $street = trim($res["street"]);
            $street_array = explode(" ",$street);
            if (count($street_array) == 2)
            {
                $street_name = $street_array[0];
                $house_number = $street_array[1];
                
                if (is_numeric($house_number))
                {
                    if ($street_name == "Postbus")
                    {
                        $update_srg = "update customer_address_entity set house_number = '' where entity_id = ".$entity_id.";";
                    
                        echo $update_srg."<br>";
                    }
                    else
                    {
                        $update_srg = "update customer_address_entity set house_number = '".$house_number."',street = '".$street_name."' where entity_id = ".$entity_id.";";
                    
                        echo $update_srg."<br>";
                    }
                    
                }
                
                //exit;
            }
           
        }
    }


?>