<?php
      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();


    	$resource = Mage::getSingleton('core/resource');
	    $readConnection = $resource->getConnection('core_read');
      $writeConnection = $resource->getConnection('core_write');

      $ship_mat_srg = "select * from ship_mat";
      $ship_mat = $readConnection->fetchAll($ship_mat_srg);

      $mat_weight = [];
      foreach ($ship_mat as $ship_m){
          $m_name   = $ship_m["material_name"];
          $m_weight = $ship_m["weight"];
        
          $mat_weight[$m_name] = $m_weight;
      }
      
      $birinci_kucuk = 7.45;
      $ikinci_kucuk = 14.90;
      $ucuncu_kucuk = 22.35;
      $dorduncu_kucuk = 29.80;
      $besinci_kucuk = 37.25;
      $altinci_kucuk = 44.70;
      $yedinci_kucuk = 52.15; 
      $sekizinci_kucuk = 59.60; 

      $birinci_buyuk = 17.75;
      $ikinci_buyuk =  35.50;
      $ucuncu_buyuk =  53.25;
      

      $price = 0;
      $palet = 0;
      $rollup_price = 0;  

    $tablo_adi = "shipping_2019_06_19_09_56_15pm_1942436323";
     
      
      
      $aktif_gunler = $readConnection->fetchCol(" SELECT DISTINCT(day) FROM ".$tablo_adi." ORDER BY DAY asc");

  foreach ($aktif_gunler as $aktif_gun){
      $sql = "SELECT * FROM ".$tablo_adi." WHERE ship_atr = 'Just Material' and day = ".$aktif_gun."
                  UNION 
              SELECT * FROM ".$tablo_adi." WHERE ship_atr = 'Roll up'  and day = ".$aktif_gun."";
      $result = $readConnection->fetchAll($sql);
        

      $product_count = $readConnection->fetchOne("SELECT count(material_name) FROM ".$tablo_adi);


      echo $product_count."<br>";
   
  


  
      $buyuk_paket_srg = "SELECT (material_count + system_count) AS say FROM ( SELECT (SELECT COUNT(material_name) FROM ".$tablo_adi." 
      WHERE ship_atr = 'Just Material' AND en >= 175 OR boy >= 175) AS material_count, (SELECT COUNT(material_name) FROM ".$tablo_adi." WHERE ship_atr = 'Roll up' AND en >= 175) AS system_count  FROM ".$tablo_adi." LIMIT 1) AS t2";
      $buyuk_paket = (int)$readConnection->fetchOne($buyuk_paket_srg);
      
      $kalan = 0;

      foreach ($result as $res){
          $id             = $res["id"];
          $product_id     = $res["product_id"];
          $shipping_price = $res["shipping_price"];
          $material_name  = $res["material_name"];
          $en             = (int)$res["en"];
          $boy            = (int)$res["boy"];
          $adet           = (int)$res["adet"];
          $ship_atr       = $res["ship_atr"];
          $weight = $mat_weight[$material_name];
          $system = $res["sistem"];
          //echo "<br>".$weight."<br>";
      
          
          if ($ship_atr == 'Just Material'){
                    $min = min($en,$boy);
            
                    if ($min < 175){
                        $paket_basina_urun  =   paket_basina_urun($material_name,$en,$boy);
                        
                       if ($adet >= $paket_basina_urun){
                          $pac_adet = ceil($adet / $paket_basina_urun);
                        }
                        else{
                          $pac_adet = $adet / $paket_basina_urun * 100;
                        }
                      
                        $agirlik_hesapla = $en * $boy * $weight * $adet / 10000;
                      
                        $update_srg = "update ".$tablo_adi." set kucuk_paket = '".$pac_adet."',agirlik = '".$agirlik_hesapla."' where id = '".$id."'";
                         $writeConnection->query($update_srg); 
                      //exit;
                    }
            
                                if ($min >= 175){
                        $paket_basina_urun  =   paket_basina_urun($material_name,$en,$boy);
                        
                       if ($adet >= $paket_basina_urun){
                          $pac_adet = ceil($adet / $paket_basina_urun);
                        }
                        else{
                          $pac_adet = $adet / $paket_basina_urun * 100;
                        }
                      
                        $agirlik_hesapla = $en * $boy * $weight * $adet / 10000;
                      
                        $update_srg = "update ".$tablo_adi." set buyuk_paket = '".$pac_adet."',agirlik = '".$agirlik_hesapla."' where id = '".$id."'";
                         $writeConnection->query($update_srg); 
                      //exit;
                    }
  
            
            $kucuk_paket_toplam = ceil($readConnection->fetchOne("SELECT  SUM(agirlik) / 1000 / 29 FROM ".$tablo_adi." WHERE kucuk_paket > 0"));
            $buyuk_paket_toplam = ceil($readConnection->fetchOne("SELECT  SUM(agirlik ) / 1000 / 29 FROM ".$tablo_adi." WHERE buyuk_paket > 0"));
            $price = ($kucuk_paket_toplam * 7.45) + ($buyuk_paket_toplam * 17.75);

        echo "price ...".$price."<br>";
            

        
           // $price = $price + $pr;

          }
        if ($ship_atr == 'Roll up'){
             $free_shipping =  (int)if_shipping_free($product_id,$shipping_price,$readConnection);
          $free_shipping = 0;
            
          echo $free_shipping;
          
             if ($product_count > 1  && $free_shipping == 1){
               
             }
          else{
                $system = explode("<",$system)[0];
            
            echo $system;
          
                    $ortalama = min($en,$boy);
                    $rollup_srg = "SELECT fiyat FROM (SELECT *, abs(en - ".$ortalama.") AS orta from rollup_ship 
                                  WHERE  sistem = '".$system."' AND material = '".$material_name."' AND adet = ".$adet.") AS t2 ORDER BY orta ASC LIMIT 1";
                  
            
            
                    $rollup_fiyat = $readConnection->fetchOne($rollup_srg);
            
                  if ($rollup_fiyat > 0){
         
                          echo "Roll up fiyat : ".$rollup_fiyat."<br>";

                          $max_adet_srg = "SELECT MAX(adet) FROM rollup_ship WHERE material = '".$material_name."' AND sistem = '".$system."' AND en = ".$ortalama." AND fiyat = '".$rollup_fiyat."'";
                          $max_adet = $readConnection->fetchOne($max_adet_srg);
                        echo "Max Adet : ".$max_adet."<br>";
                          $alan = $adet * 100 / $max_adet;
                        echo "Alan : ".$alan."<br>";

                        echo "Kalan : ".$kalan."<br>";
                        if ($kalan >= $alan){
                          $kalan = $kalan - $alan;
                        }
                        else{
                          $rollup_price = $rollup_price + $rollup_fiyat;
                        }
                  }
            else{
            
               $rollup_price = $rollup_price + 59.95;
               echo "Roll up fiyat : ".$rollup_price."<br>";
            }
            
          
          }
            echo "price -----".$rollup_price."<br>";
        }
echo "price -----".$rollup_price."<br>";
        

        }
  }
// 

$price = $price + $rollup_price;

        if ($price > 59.95){
          $price = 59.95;
        }

echo "Roll up price : ".$rollup_price."<br>";
 echo "Toplam Fiyat : ".$price;


function if_shipping_free($product_id,$product_price,$readConnection){
    return $readConnection->fetchOne("select count(product_id) from ship_limit WHERE product_id = ".$product_id." and limit_price <= ".$product_price);
  
}

function paket_basina_urun($material_name,$en,$boy){
    $sq = 0;
  	$resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
  
    $sq = $readConnection->fetchOne("select sq from ship_sq where material_name = '".$material_name."'");

    $paket_basina_urun =   floor($sq / ($en * $boy / 10000));
    return $paket_basina_urun;
  
}
function toplam($en,$boy,$material_name,$mat_weight,$adet,$price){
 
    $toplam_agirlik = (float)($en * $boy * $mat_weight[$material_name] * $adet / 10000000);

  
    if ($toplam_agirlik >= 145){
      return 59.95;
    }
    else
    {
         return $price;
    }
  
  
  
}



?>