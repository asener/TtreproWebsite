<?php

echo "123";
exit;
echo $_SERVER['DOCUMENT_ROOT'];

//IsSMTP();
/*$mail = new PHPMailer();
$mail->SMTPDebug = 1; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
$mail->SMTPAuth = true;
$mail->SMTPSecure = 'ssl'; // Güvenli baglanti icin ssl normal baglanti icin tls
$mail->Host = "185.182.56.221"; // Mail sunucusuna ismi
$mail->Port = 465; // Gucenli baglanti icin 465 Normal baglanti icin 587
$mail->IsHTML(true);
$mail->SetLanguage("tr", "phpmailer/language");
$mail->CharSet  ="utf-8";
$mail->Username = "info@tttrepro.nl"; // Mail adresimizin kullanicı adi
$mail->Password = "GuleGule0123!"; // Mail adresimizin sifresi
$mail->SetFrom("info@tttrepro.nl", "Isim"); // Mail attigimizda gorulecek ismimiz
$mail->AddAddress("asener1980@gmail.com"); // Maili gonderecegimiz kisi yani alici
$mail->Subject = "Mesaj Basligi"; // Konu basligi
$mail->Body = "Mesaj icerigi"; // Mailin icerigi
if(!$mail->Send()){
    echo "Mailer Error: ".$mail->ErrorInfo;
} else {
    echo "Mesaj gonderildi";
}*/




?>