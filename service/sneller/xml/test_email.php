<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

     
        $class_loc = Mage::getBaseDir()."/service/email/class.phpmailer.php"; 
        require($class_loc);

        $store = Mage::app()->getStore();
      try{

          $mail = new PHPMailer();
          //$mail->IsSMTP();
          $mail->SMTPDebug = 1; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
          $mail->SMTPAuth = true;
          $mail->SMTPSecure = 'ssl tls'; // Güvenli baglanti icin ssl normal baglanti icin tls
          //$mail->Host = Mage::getStoreConfig('smtppro/general/smtp_host', $store);// "185.182.56.221"; // Mail sunucusuna ismi
          $mail->Host = "smtp.office365.com";  
        
        
        $mail->Port = 587; // Gucenli baglanti icin 465 Normal baglanti icin 587
          
          $mail->SetLanguage("tr", "phpmailer/language");
          $mail->CharSet  ="utf-8";
          $mail->CharSet = 'UTF-8';
         // $mail->Encoding = 'base64';
          $mail->Encoding = 'quoted-printable';
          //$mail->Username = Mage::getStoreConfig('smtppro/general/smtp_username', $store);//"info@tttrepro.nl"; // Mail adresimizin kullanicı adi
            
          $mail->Username = "info@snellermedia.nl";
          $mail->Password = "!ttrepro123698745";
        
          //$mail->Password = Mage::getStoreConfig('smtppro/general/smtp_password', $store);//"GuleGule0123!"; // Mail adresimizin sifresi
          $mail->SetFrom("info@snellermedia.nl", "Snellermedia B.V. "); // Mail attigimizda gorulecek ismimiz
          $mail->AddAddress("asener1980@gmail.com"); // Maili gonderecegimiz kisi yani alici
          $mail->Subject = "Mesaj Basligi"; // Konu basligi
           
          $message_content = "Mesaj içerik";

          $message_content = html_entity_decode($message_content);
 
           $mail->msgHTML($message_content);
          //$mail->Body = $message_content;//"Mesaj icerigi"; // Mailin icerigi
          $mail->IsHTML(true);
        
          //$mail->AltBody = strip_tags($message_content);
          
          if (strlen($attachment_loc) > 0){
              $mail->addAttachment($attachment_loc);  
          }
        
          $mail->Send();
      }
      catch(Exception $e)
      { 
          echo $e->getMessage();
      }


?>