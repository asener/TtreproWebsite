<?php

$srg = "
select distinct(con) as dist,count(con) as cont from (
select concat(quantity,'|',product_name,'|',ifnull(atr_1,''),'|',ifnull(atr_2,''),'|',ifnull(atr_3,''),'|',ifnull(atr_4,''),'|',ifnull(atr_5,''),'|',ifnull(atr_6,''),'|',ifnull(atr_7,''),'|',ifnull(atr_8,''),'|',ifnull(atr_9,''),'|',ifnull(atr_10,''),'|',ifnull(atr_11,''),'|',ifnull(atr_12,''),'|',ifnull(atr_13,''),'|',ifnull(atr_14,''),'|',ifnull(day,'')) con  from probo_price3) as tbl1 group by tbl1.con having count(tbl1.con) > 1";

$result = $readConnection->fetchAll($srg);

if (count($result) > 0)
{
  foreach ($result as $res)
  {
      $dist = $res["dist"];
      $cont = $res["cont"];
    
      $dis = explode("|",$dist);
      
      $quantity     = $dis[0];
      $product_name = $dis[1];
      $atr_1        = $dis[2];
      $atr_2        = $dis[3];
      $atr_3        = $dis[4];
      $atr_4        = $dis[5];
      $atr_5        = $dis[6];
      $atr_6        = $dis[7];
      $atr_7        = $dis[8];
      $atr_8        = $dis[9];
      $atr_9        = $dis[10];
      $atr_10       = $dis[11];
      $atr_11       = $dis[12];
      $atr_12       = $dis[13];
      $atr_13       = $dis[14];
      $atr_14       = $dis[15];
      $day          = $dis[16];
    
      $select_srg = "select * from probo_price3 where quantity = ".$quantity." and product_name = '".$product_name."'";
    
      if (strlen($atr_1) == 0)
      {
        $select_srg .= " and (atr_1 = '' or atr_1 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_1 = '".$atr_1."'";
      }
    
     if (strlen($atr_2) == 0)
      {
        $select_srg .= " and (atr_2 = '' or atr_2 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_2 = '".$atr_2."'";
      }
    
     if (strlen($atr_3) == 0)
      {
        $select_srg .= " and (atr_3 = '' or atr_3 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_3 = '".$atr_3."'";
      }
    
     if (strlen($atr_4) == 0)
      {
        $select_srg .= " and (atr_4 = '' or atr_4 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_4 = '".$atr_4."'";
      }
    
    
     if (strlen($atr_5) == 0)
      {
        $select_srg .= " and (atr_5 = '' or atr_5 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_5 = '".$atr_5."'";
      }
    
     if (strlen($atr_6) == 0)
      {
        $select_srg .= " and (atr_6 = '' or atr_6 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_6 = '".$atr_6."'";
      }
    
     if (strlen($atr_7) == 0)
      {
        $select_srg .= " and (atr_7 = '' or atr_7 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_7 = '".$atr_7."'";
      }
    
     if (strlen($atr_8) == 0)
      {
        $select_srg .= " and (atr_8 = '' or atr_8 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_8 = '".$atr_8."'";
      }
    
     if (strlen($atr_9) == 0)
      {
        $select_srg .= " and (atr_9 = '' or atr_9 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_9 = '".$atr_9."'";
      }
    
     if (strlen($atr_10) == 0)
      {
        $select_srg .= " and (atr_10 = '' or atr_10 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_10 = '".$atr_10."'";
      }
    
    
     if (strlen($atr_11) == 0)
      {
        $select_srg .= " and (atr_11 = '' or atr_11 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_11 = '".$atr_11."'";
      }
    
     if (strlen($atr_12) == 0)
      {
        $select_srg .= " and (atr_12 = '' or atr_12 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_12 = '".$atr_12."'";
      }
    
     if (strlen($atr_13) == 0)
      {
        $select_srg .= " and (atr_13 = '' or atr_13 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_13 = '".$atr_13."'";
      }
    
    
     if (strlen($atr_14) == 0)
      {
        $select_srg .= " and (atr_14 = '' or atr_14 is NULL)";
      }
      else
      {
        $select_srg .= " and atr_14 = '".$atr_14."'";
      }
    
      
      $select_srg .= " and day = '".$day."'";
      $result2 = $readConnection->fetchAll($select_srg);
      
      for ($i = 1;$i < count($result2);$i++)
      {
          $id = $result2[$i]["id"];
          $delete_srg = "delete from probo_price3 where id = ".$id;
          $writeConnection->query($delete_srg);
      }
    

  }
}





?>