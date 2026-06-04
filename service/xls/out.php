<?php

    require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
	  $writeConnection = $resource->getConnection('core_write');

    $srg = "select distinct(atr_2) from material_product_price2 where length(atr_2) > 0";
    $result = $readConnection->fetchCol($srg);

    $a = 1;
    foreach ($result as $res)
    {
      
        $srg1 = "select * from material_product_price2 where atr_2= '".$res."'";
           $table_html = "<html>
                      <table>
                        <thead>
                          <tr>
                            <th>format</th>
                            <th>format2</th>
                            <th>size</th>
                            <th>material</th>
                            <th>Atr_3</th>
                            <th>Atr_4</th>
                            <th>Atr_5</th>
                            <th>productiagen</th>
                            <th>price</th>
                            <th>type</th>
                            <th>customer_group</th>
                          </tr>
                          </thead>
                          <tbody>";
      
      
          $result1 = $readConnection->fetchAll($srg1);
      
          foreach ($result1 as $rec)
          {
                 $format = $rec['atr_1']."|".$rec['atr_10'];
              if (strlen($rec['atr_10']) == 0 )
              {
                  $format = $rec['atr_1'];
              }
            
              $price = str_replace(".",",",$rec['price']);
                
               $format2 = "";
              if (strlen($rec['format2']) > 0)
              {
                  $format2 = $rec['format2'];
              }
              
              $size = "";
              if (strlen($rec['size']) > 0)
              {
                  $size = $rec['size'];
              }
          
              $material = $res;
          
              $atr_3 = "";
              if (strlen($rec['atr_3']) > 0)
              {
                  $atr_3 = $rec['atr_3'];
              }
        
              $atr_4 = "";
              if (strlen($rec['atr_4']) > 0)
              {
                  $atr_4 = $rec['atr_4'];
              }
        
        
               $atr_5 = "";
              if (strlen($rec['atr_5']) > 0)
              {
                  $atr_5 = $rec['atr_5'];
              }
        
              $day = "";
              if (strlen($rec['day']) > 0)
              {
                  $day = $rec['day'];
              }
        
              $type = "";
              if (strlen($rec['type']) > 0)
              {
                  $type = $rec['type'];
              }
        
               $customer_group = "";
              if (strlen($rec['type']) > 0)
              {
                  $customer_group = $rec['customer_group'];
              }
        
               $table_html2 = "<tr>
                                  <td>".$format."</td>
                                  <td>".$format2."</td>
                                  <td>".$size."</td>
                                  <td>".$material."</td>
                                  <td>".$atr_3."</td>
                                  <td>".$atr_4."</td>
                                  <td>".$atr_5."</td>
                                  <td>".$day."</td>
                                  <td>".$price."</td>
                                  <td>".$type."</td>
                                  <td>".$customer_group."</td>
                                </tr>";
        
        
        
              $table_html .= $table_html2;
          }
        
          $table_html .= "</tbody></table></html>";
      
          file_put_contents($a.".xls",$table_html);
      $a++;
    }

?>