<?php
  require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app(); 


  $email = "ttreptest2@hotmail.com";
  $message_content = '<img alt="Ttrepro Digital Printing" src="https://dev.ttrepro.nl/skin/frontend/sm_market/default/images/yellow/logo.png"></div>
                      <h2>Beste test test,</h2>
<p><br>Bedankt voor je bestelling met <a href="https://dev.ttrepro.nl/sales/order/view/order_id/1341/" target="_blank"> ordernummer 2019002986</a> bij <a href="http://dev.ttrepro.nl" target="_blank">dev.ttrepro.nl</a></p>
<p>In deze mail lees je wat je kunt verwachten voor de levering.</p>
<p>We nemen jouw order nu in productie. De actuele statussen kun je stap voor stap volgen in <a href="https://dev.ttrepro.nl/sales/order/view/order_id/1341/" target="_blank">Mijn TT Repro</a>.</p>
<p>Zodra de bestelling klaar is, krijg je een ophaalbevestiging met daarin je factuur.</p>
<p>Jouw bestelling kan opgehaald worden op&nbsp;11-12-2019.</p>
<p><a href="https://dev.ttrepro.nl/sales/order/view/order_id/1341/" target="_blank" >Bekijk je bestelstatus</a></p>
<p></p>
<p></p>
<p>Jouw besteling kan opgehaald worden op :</p>
<p></p>
<p><strong>Ophaaladres</strong></p>
<p>TT Repro bv</p>
<p>Molensteijn 5D</p>
<p>3454 PT, De Meern</p>
<p></p>
<p><strong>Heb je verder nog vragen?</strong></p>
<p>Bel 030 6664964 of stuur een mailtje naar <a href="mailto:info@ttrepro.nl" target="_blank">info@ttrepro.nl</a>. We helpen je graag!</p>
<p></p>
<p>Veel plezier met je aankoop!</p>
<p></p>
<p>Met vriendelijke groet,</p>
<p><strong>TT Repro</strong></p></div>';
  $subject = "Ttrepro B.V. - Onze ordernr.: 2019002987 jouw referentie: banier";
  $order_id = "2019002982";
  $attachment_loc = Mage::getBaseDir()."/media/pdfdownload/2019002740_1.pdf";

 send_email($email,$message_content,$subject,$order_id,$attachment_loc);

    function send_email($email,$message_content,$subject,$order_id,$attachment_loc){
         $data = array(
                        'type'            => 'Order',
                        'subject'         => $subject,
                        'email'           => $email,
                        'order_id'        => $order_id,
                        'attachment_loc'  => $attachment_loc,
                        'message_content' => $message_content);

    $params = '';
    foreach($data as $key=>$value)
    {
        $params .= $key.'='.$value.'&';
    }
                
     $params = trim($params, '&');


     $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://dev.ttrepro.nl/emailsend/index/emailsend'); //Remote Location URL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); //Return data instead printing directly in Browser
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 7); //Timeout after 7 seconds
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1)");
        curl_setopt($ch, CURLOPT_HEADER, 0);

        //We add these 2 lines to create POST request
        curl_setopt($ch, CURLOPT_POST, count($data)); //number of parameters sent
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params); //parameters data
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        $result = curl_exec($ch);
        curl_close($ch);
      
      
      
    }





?>