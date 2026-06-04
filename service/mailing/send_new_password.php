
<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$srg = "select customer_id from send_newmail WHERE sended = 0 LIMIT 10";
$result = $readConnection->fetchCol($srg);



foreach ($result as $res){
         
            $customer_id = $res;
            $customer = Mage::getModel('customer/customer')->load($customer_id);


            $customerData = $customer->getData();

            $email = $customerData["email"];
            $firstName = $customerData["firstname"];
            $lastName  = $customerData["lastname"];
            $customer_name = trim($firstName." ".$lastName);



            $password = generateRandomString();
              $customer->setPassword($password);
                $customer->save();

            $mailBody = "<meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
            <center><img src='https://dev.ttrepro.nl/media/mail/mail_top.jpg' style='width:720px;height:120px' /></center>


            <center><h2 style='margin-right: 0cm;
                margin-left: 0cm;
                font-size: 18.0pt;
                font-family: 'Calibri',sans-serif;
                font-weight: bold;'><span style='color:black'>je nieuwe inloggegevens voor TTREPRO.NL</span></h2>




                        <h3  style='margin-right: 0cm;
                margin-left: 0cm;
                font-size: 13.5pt;
                font-family: 'Calibri',sans-serif;
                font-weight: bold'>Hallo <span style='color:black'>".$customer_name.",</span></h3> 
                        <br>
                         <span style='color:#000;font-size:12.0pt'>Log in met de volgende gegevens en ga direct aan de slag in onze webshop.</span>
                         <br>
                       <p style='margin-bottom:12.0pt'>
                            <b><span style='font-size:12.0pt'>Email :</span></b>

                              <span style='font-size:12.0pt'>
                              <a href='mailto:".$email."' target='_blank'>".$email."</a>
                              <br>
                              <b>Wachtwoord : </b>".$password."</span></p>

                 <p>
                    <span style='font-size:12.0pt;color:black;background:white'>Je kun je wachtwoord op ieder gewenst moment aanpassen wanneer je</span>
                    <span style='font-size:12.0pt'>
                          <a href='https://dev.ttrepro.nl/customer/account/' target='_blank'>
                              <span style='color:#337ab7;text-decoration:none'>inlogt</span></a>
                              <span style='color:black;background:white'>op onze webshop.</span></span>
                </p>

                <p><span style='font-size:12.0pt'>Het TT Repro-team<u></u><u></u></span></p>
                <p><b><u><span style='font-size:14.0pt'>CONTACT<u></u><u></u></span></u></b></p>
                <p><span style='font-size:12.0pt'>Hulp nodig bij bestellen? Andere vragen?<u></u><u></u></span></p>




            <p>
                <b><span style='font-size:12.0pt'>E-mail:</span></b>
                <span style='font-size:12.0pt'>
                    <a href='mailto:info@ttrepro.nl' target='_blank'>info@ttrepro.nl</a>&nbsp; / <b>Tel.:</b> +31 30 666 49 64</span>
            </p>
            </center>
                <center><img src='https://dev.ttrepro.nl/media/mail/mail_bottom.jpg'  style='width:720px' /></center>        


                        ";




            $store_name = 'Ttrepro B.V.';
            $name = 'Ttrepro B.V.';
            $subject = "info@ttrepro.nl -  je nieuwe inloggegevens voor dev.ttrepro.nl";


  
      $email_type = get_customer_email_type($email);
    if ($email_type == 'gmail')
    {
        send_local_mail($email,"",$subject,$mailBody,"");
    }  
    else if ($email_type == 'hotmail'){
        //send_local_mail($email,$increment_id,$subject,$mailBody,$pdf_path);
        send_smtp_email($email,$mailBody,$subject,"","");
    }
    else if ($email_type == 'outlook'){
        //send_local_mail($email,$increment_id,$subject,$mailBody,$pdf_path);
        send_smtp_email($email,$mailBody,$subject,"","");
    }
    else
    {
        send_smtp_email($email,$mailBody,$subject,"","");
    }
  
  
  
  
  
  
  
  
  
  
  
      $update_srg = "update send_newmail set sended = 1 where customer_id = ".$res;

      $writeConnection->query($update_srg);
  
}




function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

//begin

function get_customer_email_type($email){
    $email_a = explode("@",$email);
    $email_domain = $email_a[1];
    return trim(explode(".",$email_domain)[0]);
}





function send_local_mail($email,$invoice_id,$subject,$mailBody,$pdf_path)
{
    $mail = new Zend_Mail('utf-8');
  
    $recipients = [];
    $recipients[] = $email;
  
  
    $attachment = file_get_contents($pdf_path);
    $mail->setBodyHtml($mailBody)
        ->setSubject($subject)
        ->addTo($recipients)
    ->setFrom(Mage::getStoreConfig('trans_email/ident_general/email'), $name);
  

  
      try {
        $mail->send();
      
    } catch (Exception $e) {
      echo $e->getMessage();
        Mage::logException($e);
    }
  
}
function send_smtp_email($email,$message_content,$subject,$invoice_id,$attachment_loc){
  
  
        $class_loc = Mage::getBaseDir()."/service/email/class.phpmailer.php"; 
      require($class_loc);
     
      $model = Mage::getModel("emailsend/infograticemailsend");

      
      $store = Mage::app()->getStore();
      try{

          $mail = new PHPMailer();
          //$mail->IsSMTP();
          $mail->SMTPDebug = 1; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
          $mail->SMTPAuth = true;
          $mail->SMTPSecure = 'ssl'; // Güvenli baglanti icin ssl normal baglanti icin tls
          $mail->Host = Mage::getStoreConfig('smtppro/general/smtp_host', $store);// "185.182.56.221"; // Mail sunucusuna ismi
          $mail->Port = Mage::getStoreConfig('smtppro/general/smtp_port', $store);//465; // Gucenli baglanti icin 465 Normal baglanti icin 587
          
          $mail->SetLanguage("tr", "phpmailer/language");
          $mail->CharSet  ="utf-8";
          $mail->CharSet = 'UTF-8';
         // $mail->Encoding = 'base64';
          $mail->Encoding = 'quoted-printable';
          $mail->Username = Mage::getStoreConfig('smtppro/general/smtp_username', $store);//"info@tttrepro.nl"; // Mail adresimizin kullanicı adi
          $mail->Password = Mage::getStoreConfig('smtppro/general/smtp_password', $store);//"GuleGule0123!"; // Mail adresimizin sifresi
          $mail->SetFrom("info@tttrepro.nl", "Ttrepro B.V. "); // Mail attigimizda gorulecek ismimiz
          $mail->AddAddress($email); // Maili gonderecegimiz kisi yani alici
          $mail->Subject = $subject;//"Mesaj Basligi"; // Konu basligi
          Mage::log($message_content,null,"ma1.txt");  
          
        //$message_content = html_entity_decode($message_content);
         Mage::log($message_content,null,"ma1.txt");
       // $message_content = str_replace("&","",$message_content);
          
          Mage::log($message_content,null,"message.txt");
           $mail->msgHTML($message_content);
          //$mail->Body = $message_content;//"Mesaj icerigi"; // Mailin icerigi
          $mail->IsHTML(true);
        
          //$mail->AltBody = strip_tags($message_content);
          
          if (strlen($attachment_loc) > 0){
              $mail->addAttachment($attachment_loc);  
          }
        
        
          if(!$mail->Send()){
              $model->setType($type);
              $model->setIncrementId($invoice_id);
              $model->setTar(now());
              $model->setMessage($mail->ErrorInfo);
              $model->setStat(1);
              $model->save();
            
            
          } else {
              $model->setType($type);
              $model->setIncrementId($invoice_id);
              $model->setTar(now());
              $model->setStat(0);
              $model->save();
          }
      }
      catch(Exception $e)
      { 
          $error =  $e->getMessage();
              $model->setType($type);
              $model->setIncrementId($invoice_id);
              $model->setTar(now());
              $model->setMessage($error);
              $model->setStat(1);
              $model->save();
      }

      
      
      
    }



//end








?>