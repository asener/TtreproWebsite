<?php

   function getDaystr($date) {
        $weekday = date('w', strtotime($date));
        $weekday_str = "";
        switch ($weekday) {
          case 0:
          $weekday_str = "Zondag";
            break;
          case 1:
          $weekday_str = "Maandag";
            break;
          case 2:
          $weekday_str = "Dinsdag";
            break;
          case 3:
          $weekday_str = "Woensdag";
            break;
          case 4:
          $weekday_str = "Donderdag";
            break;
          case 5:
          $weekday_str = "Vrijdag";
            break;
          case 6:
          $weekday_str = "Zaterdag";
            break;
        }
        return $weekday_str;

}

 function getMonthstr($date){
        $month = date('m', strtotime($date));

        $month_str = "";

        switch ($month) {
          case 1:
          $month_str = "januari";
            break;
          case 2:
          $month_str = "februari";
            break;
          case 3:
          $month_str = "maart";
            break;
          case 4:
          $month_str = "april";
            break;
          case 5:
          $month_str = "mei";
            break;
          case 6:
          $month_str = "juni";
            break;
          case 7:
          $month_str = "juli";
            break;
          case 8:
          $month_str = "augustus";
            break;
          case 9:
          $month_str = "september";
            break;
          case 10:
          $month_str = "oktober";
          break;
          case 11:
          $month_str = "november";
            break;
          case 12:
          $month_str = "december";
            break;
        }
        return $month_str;
}



 function getMonth($date) {
    return date('m', strtotime($date));
}

 function getDay($date) {
    return date('d', strtotime($date));
}


 function getYear($date) {
    return date('Y', strtotime($date));
}

  
$day_definition2 = get_dates($entity_id,$days2_arr,$readConnection,$writeConnection);


function get_dates($entity_id,$gerekli_gun,$readConnection,$writeConnection){
  
      
        date_default_timezone_set("Europe/Amsterdam");
        setlocale(LC_ALL, 'nl_NL');
    
        $date = date("Y/m/d");
        $holiday_srg = "SELECT content FROM cms_block WHERE identifier =  'holiday'";
  
           
      
        $holiday_snc = $readConnection->fetchOne($holiday_srg);
        
    
        $holiday_array = explode("\n", $holiday_snc);
        

       $tarih_table_name = "holiday_time_".date("Y_m_d_H_i_sa").rand(10,10000);

        
        $day_str = date('l', strtotime($date));
     
        $insert_queries = "";
        $holiday_srg = "CREATE TABLE IF NOT EXISTS ".$tarih_table_name." (
              `tarih` date DEFAULT NULL,
              `day` int(11) DEFAULT NULL,
              `month` int(11) DEFAULT NULL,
              `year` int(11) DEFAULT NULL,
              `hour` int(11) DEFAULT NULL,
              `minute` int(11) DEFAULT NULL,
              `day_name` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
              `month_name` varchar(50) DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=latin1;";

        $insert_queries .= $holiday_srg;
     
  

        for ($i = 0;$i < 20;$i++){
          
         
          
             $i2 = $i;
            
            if ($i2 > 0)
            {
              date_default_timezone_set('Europe/Amsterdam');
              $time = date('H');
              
              
              if ($time < 15)
              {
                 // $i2 = $i - 1;
                  
              }
              
            }
          
          
            $new_date = date('Y-m-d', strtotime($date. ' + '.$i2.' days'));  
 
            $tarih =  $new_date.'<br>';

            $gun_str =  getDaystr($new_date);
            $ay_str =   getMonthstr($new_date);
            
            
            $saat = date("H");
            $dakika =  date("i");



            $day =   getDay($new_date);
            $month = getMonth($new_date);
            $year =  getYear($new_date);


            $srg = "insert into ".$tarih_table_name." (tarih,day,month,year,hour,minute,day_name,month_name) 
            values 
            ('".$new_date."','".$day."','".$month."','".$year."','".$saat."','".$dakika."','".$gun_str."','".$ay_str."');";
            
            $insert_queries .= $srg;
            
        } 
        
        if (strlen($insert_queries) > 0)
        {
            $writeConnection->query($insert_queries);
        }
  
  
        $sil_srg = "delete from ".$tarih_table_name." where day_name = 'Zondag' or day_name = 'Zaterdag'";
        $writeConnection->query($sil_srg);
        
       
        foreach ($holiday_array as $holiday_ar) {
           $hol_gun = explode("/",$holiday_ar)[0];
           $hol_ay = (int)explode("/",$holiday_ar)[1];

           $sil_srg = "delete from ".$tarih_table_name." where day = '".$hol_gun."' and month = '".$hol_ay."'";
           $writeConnection->query($sil_srg);
        }



         //continue; 

        $day_arr = [];
  
$product = Mage::getModel('catalog/product')->load($entity_id);
$last_print_time = $product->getAttributeText('last_print_time');
  

        foreach ($gerekli_gun as $gerek) {
            $day_ar_1 = [];
            $day_ar_1["which_day"] = $gerek;

            $last_print_time = (int)explode(":", $last_print_time)[0];

            $hh = (int)date('H');
            if ($last_print_time > $hh){
            
            }
            else{

                  if ($day_str !== 'Sunday' && $day_str !== 'Saturday'){
                      $gerek = $gerek + 1;
                  } 
            }

            $gun_srg = "select * from ".$tarih_table_name." limit ".$gerek.",1";
            


            $gun_snc = $readConnection->fetchAll($gun_srg);

            $kay = $gun_snc[0];

            $day_ar_1["date"] = $kay["tarih"];
            $day_ar_1["day"] = $kay["day"];
            $day_ar_1["month"] = $kay["month"];
            $day_ar_1["year"] = $kay["year"];
            $day_ar_1["day_name"] = $kay["day_name"];
            $day_ar_1["month_name"] = $kay["month_name"];

             $day_arr[] = $day_ar_1;
        }
  
   

        $drop_table = "drop table ".$tarih_table_name;
        $writeConnection->query($drop_table);
   return $day_arr;
}

?>