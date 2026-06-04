<?php

        require_once('../../app/Mage.php'); //Path to Magento
        umask(0);
        Mage::app();  

        $class_loc = "class.phpmailer.php"; 
        require($class_loc);



          $mail = new PHPMailer();
          //$mail->IsSMTP();
          $mail->SMTPDebug = 2; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
          $mail->SMTPAuth = true;
          $mail->SMTPSecure = 'ssl'; // Güvenli baglanti icin ssl normal baglanti icin tls
          $mail->Host =  "smtp.live.com"; // Mail sunucusuna ismi
          $mail->Port = 587; // Gucenli baglanti icin 465 Normal baglanti icin 587
          
          $mail->SetLanguage("tr", "phpmailer/language");
          $mail->CharSet  ="utf-8";
          $mail->CharSet = 'UTF-8';
         // $mail->Encoding = 'base64';
          $mail->Encoding = 'quoted-printable';
          $mail->Username = "ttreprosend@outlook.com"; // Mail adresimizin kullanicı adi
          $mail->Password = "Ali5554432795"; // Mail adresimizin sifresi
          $mail->SetFrom("info@tttrepro.nl", "TTrepro B.V. "); // Mail attigimizda gorulecek ismimiz
          $mail->AddAddress("asener1980@gmail.com"); // Maili gonderecegimiz kisi yani alici
          $mail->Subject = "Mesaj Basligi"; // Konu basligi
          
          $message_content = html_entity_decode("test 123");
        
          $mail->msgHTML($message_content);
          
          $mail->IsHTML(true);
        
          //$mail->AltBody = strip_tags($message_content);
          
        /*  if (strlen($attachment_loc) > 0){
              $mail->addAttachment($attachment_loc);  
          }*/
        
          if (!$mail->Send())
          {
            echo "mail can't sent";
          }
          else
          {
            echo "mail has been sended";
          };
  
  

?>
