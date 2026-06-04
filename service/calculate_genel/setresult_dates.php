<?php
Mage::log("1501",null,"ppa.txt");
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
Mage::log("1502",null,"ppa.txt");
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

Mage::log("1503",null,"ppa.txt");

 function getMonth($date) {
    return date('m', strtotime($date));
}
Mage::log("1504",null,"ppa.txt");
 function getDay($date) {
    return date('d', strtotime($date));
}
Mage::log("1505",null,"ppa.txt");

 function getYear($date) {
    return date('Y', strtotime($date));
}
Mage::log("1506",null,"ppa.txt");
  
$day_definition2 = get_dates($entity_id,$days2_arr,$readConnection,$writeConnection);

function get_dates($entity_id,$gerekli_gun,$readConnection,$writeConnection){
  
        Mage::log("1507",null,"ppa.txt");
        date_default_timezone_set("Europe/Amsterdam");
        setlocale(LC_ALL, 'nl_NL');
    
        $date = date("Y/m/d");
        $holiday_srg = "SELECT content FROM cms_block WHERE identifier =  'holiday'";
  
        Mage::log("1508---".$holiday_srg,null,"ppa.txt");    
      
        $holiday_snc = $readConnection->fetchOne($holiday_srg);
        Mage::log("1509---".$holiday_snc,null,"ppa.txt");
    
        $holiday_array = explode("\n", $holiday_snc);
         Mage::log($holiday_array,null,"ppa.txt");
        Mage::log("1510",null,"ppa.txt");


        $product = Mage::getModel('catalog/product')->load($entity_id);
        $last_print_time = $product->getAttributeText('last_print_time');

        $tarih_table_name = "holiday_time_".date("Y_m_d_H_i_sa").rand(10,10000);

        
        $day_str = date('l', strtotime($date));
     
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
 Mage::log($holiday_srg,null,"ppa.txt");
  Mage::log("1511",null,"ppa.txt");
  
        $writeConnection->query($holiday_srg);

        for ($i = 0;$i < 50;$i++){
          
          Mage::log("1512-".$i,null,"ppa.txt");
          
             $i2 = $i;
            
            if ($i2 > 0)
            {
              date_default_timezone_set('Europe/Amsterdam');
              $time = date('H');
              Mage::log($time,null,"tt.txt");
              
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

            $writeConnection->query($srg);
        } 

        $sil_srg = "delete from ".$tarih_table_name." where day_name = 'Zondag' or day_name = 'Zaterdag'";
        $writeConnection->query($sil_srg);
        
        foreach ($holiday_array as $holiday_ar) {
           $hol_gun = explode("/",$holiday_ar)[0];
           $hol_ay = (int)explode("/",$holiday_ar)[1];

           $sil_srg = "delete from ".$tarih_table_name." where day = '".$hol_gun."' and month = '".$hol_ay."'";
           $writeConnection->query($sil_srg);
        }


 Mage::log("1520",null,"ppa.txt");
         //continue; 

        $day_arr = [];
  
  Mage::log($gerekli_gun,null,"ppa.txt");
  Mage::log("1521",null,"ppa.txt");
  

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
  
   Mage::log("1530",null,"ppa.txt");

        $drop_table = "drop table ".$tarih_table_name;
        $writeConnection->query($drop_table);
   return $day_arr;
}

?>