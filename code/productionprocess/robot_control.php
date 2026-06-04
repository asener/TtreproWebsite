<?php
date_default_timezone_set('Europe/Istanbul');

    include("fetch.php");
  // MySQL veritabanı bağlantısı oluştur
    $conn =  new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

    // En son eklenen kaydın zaman damgasını al
    $result = $conn->query("SELECT timestamp FROM ws_process ORDER BY id DESC LIMIT 1");
    $row = $result->fetch_assoc();
    $lastRecordTime = $row['timestamp'];

    // Şu anki zamanı al
    $currentTime = date('Y-m-d H:i:s');
    
    echo $lastRecordTime.PHP_EOL;
    echo $currentTime.PHP_EOL;

    // Zaman farkını hesapla
    $diff = strtotime($currentTime) - strtotime($lastRecordTime);
    echo $diff.PHP_EOL;
    

    // Eğer zaman farkı 1 dakikadan az ise belirli bir işlemi gerçekleştir
    if ($diff > 65) {
        // Burada yapılacak işlemi ekleyin
        // Örnek: E-posta gönderme, loglama, vs.
        echo "Son eklenen kayıt 1 dakikadan önce eklendi!";
        
        $email = "asener1980@gmail.com";
        $email2 = "fkaya@ttrepro.nl";
        
        $subject = "Image Convert Robotu Durdu";
        $mailbody = "Image Convert Robotu durmus olabilir.Kontrol edin.Son kayit ".$lastRecordTime;
        
        //send_hata_email($email,$subject,$mailbody);
        //send_hata_email($email,$subject,$mailbody);
        
        send_telegram_message("imc","file yukleme hatasi","calismiyor");
    }
    else
    {
        echo "robot calisiyor. sorun yok";
    }

    // Veritabanı bağlantısını kapat
    $conn->close();



function send_telegram_message($site,$problem,$msg)
{
    $url = "https://fileapi.ttrepro.nl/code/telegram/sendmessage.php";
    $ch = curl_init( $url );
    # Setup request to send json via POST.
    $payload = json_encode( array( "site"=> $site , "msg" =>  $msg , "problem" => $problem) );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    # Return response instead of printing.
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    # Send request.
    $result = curl_exec($ch);
    curl_close($ch);
    
    
    
}


?>