<?php
  $group_names_str = "SELECT t1.item_id,t1.product_id,t2.customer_id,t2.customer_email,

                          case 
                              when t3.price_group_name = 0 then 'Not logged in'
                              when t3.price_group_name = 1 then 'New Customer'
                              when t3.price_group_name = 2 then 'Gold'
                              when t3.price_group_name = 3 then 'VIP Member'
                              when t3.price_group_name = 4 then 'Probo'
                              when t3.price_group_name = 5 then 'No Price List'
                              when t3.price_group_name = 6 then 'Price not set'
                              when t3.price_group_name = 7 then 'Ttrepro'
                              when t3.price_group_name = 8 then 'Snellermedia'

                          END
                           AS group_name
                           FROM ttrepro_calcart AS t1 





                      LEFT JOIN sales_flat_quote AS t2
                      ON t2.entity_id = t1.cart_id

                      LEFT JOIN infogratic_price_for_product AS t3
                      ON t3.customer_email = t2.customer_email AND t3.product_name = t1.material_name

                      WHERE cart_id = ".$cart_id;

Mage::log($group_names_str,null,"ca2.txt");


$group_names = $readConnection->fetchAll($group_names_str);

$site = $_POST["site"];

foreach ($group_names as $grp_name){
  $item_id = $grp_name["item_id"];
  $customer_id = $grp_name["customer_id"];
  if ($site == 'snell1.ttrepro.nl' || $site == 'snellermedia.nl' || $site == 'ttreprotop.nl')
  {
      $ip = $ip = $_SERVER['HTTP_CLIENT_IP'] ? $_SERVER['HTTP_CLIENT_IP'] : ($_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);

      $ip = str_replace(".","_",$ip);
      $dmn = str_replace(".","_",$site);
      $dt = date("Y_m_d_h_i_sa");
      $rnd = rand(1000,10000);

      $customer_id = $dmn."_".$ip."_".$dt."_".$rnd;
  }
  
  
  
  $customer_email = $grp_name["customer_email"];
  if (strlen($customer_email) == 0)
  {
      $customer_email = '';
  }
  
  
  
  
  $group_name = $grp_name["group_name"];
  if ($site == 'snell1.ttrepro.nl' || $site == 'snellermedia.nl' || $site == 'ttreprotop.nl')
  {
      $group_name = 'Snellermedia';
  }
  
  
  
  
  $update_srg = "update ttrepro_calcart set customer_id = '".$customer_id."' , customer_email = '".$customer_email."' , group_name = '".$group_name."' where item_id = ".$item_id;

  Mage::log($update_srg,null,"ca3.txt");
  
  $writeConnection->query($update_srg);
  
  
  
}


  



?>
