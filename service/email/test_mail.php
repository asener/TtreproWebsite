<?php
require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app(); 

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";

require("class.phpmailer.php");


$mail = new PHPMailer();
//$mail->IsSMTP();
$mail->SMTPDebug = 1; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
$mail->SMTPAuth = true;
$mail->SMTPSecure = 'ssl'; // Güvenli baglanti icin ssl normal baglanti icin tls
$mail->Host = "185.182.56.221"; // Mail sunucusuna ismi

//$mail->Host = "mailsender.ttrepro.nl"; // Mail sunucusuna ismi


$mail->Port = 465; // Gucenli baglanti icin 465 Normal baglanti icin 587
$mail->IsHTML(true);
$mail->SetLanguage("tr", "phpmailer/language");
$mail->CharSet  ="utf-8";
$mail->Username = "info@tttrepro.nl"; // Mail adresimizin kullanicı adi
$mail->Password = "GuleGule0123!"; // Mail adresimizin sifresi
$mail->SetFrom("info@tttrepro.nl", "Isim"); // Mail attigimizda gorulecek ismimiz
$mail->AddAddress("asenersneller@gmail.com"); // Maili gonderecegimiz kisi yani alici
$mail->Subject = "test"; // Konu basligi
$mail->Body = "test"; // Mailin icerigi
if(!$mail->Send()){
    echo "Mailer Error: ".$mail->ErrorInfo;
} else {
    echo "Mesaj gonderildi";
}



?>