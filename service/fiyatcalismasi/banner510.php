<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
  <?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$days = [0,1,2,3,4,5,6,7];
echo "<table class='table table-bordered table-hover'>";
echo "<thead><tr>
       <th>product</th>
        <th>material</th>
        <th>day</th>
        <th>quantity</th>
        <th>tt_price</th>
        <th>probo_price</th>
     </tr></thead><tbody>";
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Banner 510' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          
         
          
          $probo_price = get_probo_price($readConnection,'Spandoek',$atr_2,$day,$atr_1);
          echo "<tr>
                    <td>Spandoek</td>    
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Spandoek' AND t1.atr_1 = 'Enkelzijdig' AND t1.atr_2 = 'Banner 510' AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_2"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Spandoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}

foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Meshdoek' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          
          $probo_price = get_probo_price($readConnection,'Spandoek',$atr_2,$day,$atr_1);
          echo "<tr>
                    <td>Spandoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Spandoek' AND t1.atr_1 = 'Enkelzijdig' AND t1.atr_2 = 'Meshdoek' AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_2"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Spandoek</td>     
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}

foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Banner 610 Enkelzijdig' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          
          $probo_price = get_probo_price($readConnection,"Spandoek","Banner 610 Enkelzijdig",$day,$atr_1);
          echo "<tr>
                    <td>Spandoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Spandoek' AND t1.atr_1 = 'Enkelzijdig' AND t1.atr_2 = 'Banner 610' AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_2"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Spandoek</td> 
                    <td>Banner 610 Enkelzijdig</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}

foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Banner 610 Dubbelzijdig' AND DAY = ".$day." and type='pp' ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          
          $probo_price = get_probo_price($readConnection,"Spandoek","Banner 610 Dubbelzijdig",$day,$atr_1);
          echo "<tr>
                    <td>Spandoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Spandoek' AND t1.atr_1 = 'Dubbelzijdig' AND t1.atr_2 = 'Banner 610' AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_2"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Spandoek</td> 
                    <td>Banner 610 Dubbelzijdig</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
   
   
   
}


//
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Meshdoek..' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          $price = $price * 335 * 175 / 10000;
          
          $probo_price = get_probo_price($readConnection,"Bouwhekdoek","Meshdoek",$day,$atr_1);
          echo "<tr>
                    <td>Bouwhekdoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Meshdoek'  AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_1"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Bouwhekdoek</td>     
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}
//
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Banner 510..' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          $price = $price * 335 * 175 / 10000;
          
          $probo_price = get_probo_price($readConnection,"Bouwhekdoek","Banner 510",$day,$atr_1);
          echo "<tr>
                    <td>Bouwhekdoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Banner 510'  AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_1"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Bouwhekdoek</td>     
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}

//
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Flag..' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          $price = $price * 335 * 175 / 10000;
          
          $probo_price = get_probo_price($readConnection,"Bouwhekdoek","Flag",$day,$atr_1);
          echo "<tr>
                    <td>Bouwhekdoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Flag'  AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_1"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Bouwhekdoek</td>     
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}


//
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Banner 510 grijze rug' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];
          $price = $price * 335 * 175 / 10000;
          
          $probo_price = get_probo_price($readConnection,"Bouwhekdoek","Banner 510 grijze rug",$day,$atr_1);
          echo "<tr>
                    <td>Bouwhekdoek</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Banner 510 grijze rug'  AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_1"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
                
                echo "<tr>
                    <td>Bouwhekdoek</td>     
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}

//
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Flag 115 grams' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];

          
          $probo_price = get_probo_price($readConnection,"Mastvlag","Flag",$day,$atr_1);
          echo "<tr>
                    <td>Mastvlag</td> 
                    <td>".$atr_2."</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Vlag (eigen formaat)' AND t1.atr_1 = 'Flag'  AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_1"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
               
                
                echo "<tr>
                    <td>Mastvlag</td>     
                    <td>Flag 115 grams</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}




//
foreach ($days as $day)
{
   $tt_srg = "SELECT * FROM material_product_price2 WHERE customer_group = 'Ttrepro' AND atr_2 = 'Flag Longlife 115 grams' AND DAY = ".$day." ORDER BY atr_1 asc";
  
   $tt_result = $readConnection->fetchAll($tt_srg);
   
   if (count($tt_result) > 0)
   {
      foreach ($tt_result as $res)
      {
          $atr_1 = $res["atr_1"];
          $atr_10 = $res["atr_10"];
          $atr_2 = $res["atr_2"];
          $day = $res["day"];
          $price = $res["price"];

          
          $probo_price = get_probo_price($readConnection,"Mastvlag","Flag Longlife",$day,$atr_1);
          echo "<tr>
                    <td>Mastvlag</td> 
                    <td>Flag Longlife 115 grams</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td>".convert_price($price)."</td>
                    <td>".convert_price($probo_price)."</td>
                </tr>";
      }  
   }
   else
   {
       $probo_srg = "SELECT t1.atr_1,t1.atr_2,t1.say,t2.price,t2.day FROM material_calculate AS t1 
                        LEFT JOIN material_price AS t2
                        ON t2.parent_id = t1.id

                        WHERE t1.product = 'Vlag (eigen formaat)' AND t1.atr_1 = 'Flag Longlife'  AND t2.usable = 1 AND t2.day = ".$day;
                        
       $probo_result = $readConnection->fetchAll($probo_srg);
        if (count($probo_result))
        {
            foreach ($probo_result as $probo_res)
            {
                $atr_2 = $probo_res["atr_1"];
                $atr_1 = $probo_res["say"];
                $day = $probo_res["day"];
                $price = $probo_res["price"];
               
                
                echo "<tr>
                    <td>Mastvlag</td>     
                    <td>Flag Longlife 115 grams</td>
                    <td>".$day."</td>
                    <td>".$atr_1."</td>
                    <td></td>
                    <td>".convert_price($price)."</td>
                </tr>";
            }
        }
   }
   //meshdoek
   
   
}

echo "</tbody></table>";



function get_probo_price($readConnection,$product,$material,$day,$qty)
{
    
    if ($product == 'Spandoek' && $material == "Banner 510")
    {
       
        $side = "Enkelzijdig";
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Spandoek' AND t1.atr_1 = '".$side."' AND t1.atr_2 = '".$material."' AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }
    if ($product == 'Spandoek' && $material == "Meshdoek")
    {
       
        $side = "Enkelzijdig";
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Spandoek' AND t1.atr_1 = '".$side."' AND t1.atr_2 = '".$material."' AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }     
    if ($product == 'Spandoek' && $material == "Banner 610 Enkelzijdig")
    {
       
        $side = "Enkelzijdig";
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Spandoek' AND t1.atr_1 = '".$side."' AND t1.atr_2 = 'Banner 610' AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    } 
     if ($product == 'Spandoek' && $material == "Banner 610 Dubbelzijdig")
    {
       
        $side = "Dubbelzijdig";
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Spandoek' AND t1.atr_1 = '".$side."' AND t1.atr_2 = 'Banner 610' AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    } 
    
    if ($product == 'Bouwhekdoek' && $material == "Meshdoek")
    {
       
       
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Meshdoek'  AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }
    
    if ($product == 'Bouwhekdoek' && $material == "Banner 510")
    {
       
       
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Banner 510'  AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }

     if ($product == 'Bouwhekdoek' && $material == "Flag")
    {
       
       
       
        $srg = "SELECT  t2.price FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Bouwhekdoek' AND t1.atr_1 = 'Flag'  AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }

     if ($product == 'Mastvlag' && $material == "Flag")
    {
       
       
       
        $srg = "SELECT  t2.price  FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Vlag (eigen formaat)' AND t1.atr_1 = 'Flag'   AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }

    if ($product == 'Mastvlag' && $material == "Flag Longlife")
    {
       
       
       
        $srg = "SELECT  t2.price  FROM material_calculate AS t1 
            LEFT JOIN material_price AS t2
            ON t2.parent_id = t1.id

            WHERE t1.product = 'Vlag (eigen formaat)' AND t1.atr_1 = 'Flag longlife'   AND t2.usable = 1 AND t2.day = ".$day." AND t1.say <= ".$qty." ORDER BY t1.say DESC LIMIT 1 ";
        $res = $readConnection->fetchOne($srg);
    }
    
    return $res;
}

function convert_price($price)
{
    $price = round($price,2);
    $price = str_replace(".",",",$price);
    if ($price == 0)
    {
        $price = "";
    }
    
    return $price;
}
?>
</div>

</body>
</html>
