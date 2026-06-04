<?php

    $domain = $_SERVER['HTTP_HOST'];
    if ($domain == 'dev.ttrepro.nl')
    {
            exec("rm *.zip");
            echo "zipler silindi<br>";
            exec("zip -r ttrepro_var.zip ../../var/");
            echo "ttrepro_var.zip oluşturuldu<br>";

            exec("rm ../../backup/ttrepro_var.zip");
            echo "backup klasorundeki ttrepro_var.zip silindi<br>";

            exec("mv ttrepro_var.zip ../../backup/ttrepro_var.zip");
            echo "backup klasorune ttrepro_var.zip tasindi<br>";

            exec("php upload_tt.php");
            echo "ttreprospaces e upload edildi<br>";
    }
  
    if ($domain == 'snellermedia.nl' || $domain == 'snell1.ttrepro.nl')
    {
        exec("wget https://ttreprospaces.fra1.digitaloceanspaces.com/backup/ttrepro_var.zip --no-check-certificate");
         echo "var zip indirildi<br>";
        exec("mv ttrepro_var.zip ../../ttrepro_var.zip");
          echo "0<br>";
      
        exec("rm ../../var/");
      echo "1<br>";
      
        exec("unzip ../../ttrepro_var.zip");
      echo "2<br>";
    }




?>
