<?php
require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app(); 

require("class.phpmailer.php");


$mail = new PHPMailer();
//$mail->IsSMTP();
$mail->SMTPDebug = 1; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
$mail->SMTPAuth = true;
$mail->SMTPSecure = 'ssl'; // Güvenli baglanti icin ssl normal baglanti icin tls
$mail->Host = "smtp.gmail.com"; // Mail sunucusuna ismi

//$mail->Host = "mailsender.ttrepro.nl"; // Mail sunucusuna ismi


$mail->Port = 587; // Gucenli baglanti icin 465 Normal baglanti icin 587
$mail->IsHTML(true);
$mail->SetLanguage("tr", "phpmailer/language");
$mail->CharSet  ="utf-8";
$mail->Username = "ttrepromail2@gmail.com"; // Mail adresimizin kullanicı adi
$mail->Password = "Ali5554432795"; // Mail adresimizin sifresi
$mail->SetFrom("ttrepromail@gmail.com", "Isim"); // Mail attigimizda gorulecek ismimiz
$mail->AddAddress("asener1980@gmail.com"); // Maili gonderecegimiz kisi yani alici
$mail->Subject = "test"; // Konu basligi
$mail->Body = "test"; // Mailin icerigi
if(!$mail->Send()){
    echo "Mailer Error: ".$mail->ErrorInfo;
} else {
    echo "Mesaj gonderildi";
}



?>