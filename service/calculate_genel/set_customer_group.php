<?php
            
        $customer_group_srg = "SELECT CASE price_group_name
                                                          when 0 then 'Not logged in'
                                                          when 1 then 'New Customer'
                                                          when 2 then 'Gold'
                                                          when 3 then 'VIP Member'
                                                          when 4 then 'Probo'
                                                          when 5 then 'No Price List'
                                                          when 6 then 'Price not set'
                                                          when 7 then 'Ttrepro'
                                                          end
                                                         FROM infogratic_price_for_product WHERE customer_email = '".$customer_email."' AND product_name = '".$materiall."'";

Mage::log($customer_group_srg,null,"m2.txt");


        $customer_group = $readConnection->fetchOne($customer_group_srg);



?>