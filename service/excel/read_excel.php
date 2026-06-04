<?php


include "excel_reader.php";
$xlsx = SimpleXLSX::parse( '1053_pirce2.xlsx' );

$a = 0;
foreach ($xlsx->rows() as $row)
{
    if ($a > 0)
    {
        var_dump($row);
 
      
    }
    
  
  $a++;
}







?>