<?php
$url = 'https://api.elasticemail.com/v2/email/send';
$filename = "order_2020001226.pdf";


$file_name_with_full_path = "/home/424728.cloudwaysapps.com/pnanxnhhxn/public_html/media/pdf/order_2020001226.pdf";
$filetype = "application/pdf"; // Change correspondingly to the file type

try{
        $post = array('from' => 'info@ttrepro.nl',
                      'fromName' => 'TTrepro B.V.',
                      'apikey' => 'BE49F205AAD68F716C56E676A972407D8452080EEEA0E57A19BFE726BAEABEF6123C3A52B729B3DFC1593AA09A68BE2B',
                      'subject' => 'Ttrepro B.V. - Onze ordernr.: 2020001226 jouw referentie: straightflag',
                      'bodyHtml' => '<style>.tooltip {
            position: relative;
            display: inline-block;
            border-bottom: 1px dotted black;
          }

          .tooltip .tooltiptext {
            visibility: hidden;
            width: 120px;
            background-color: red;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
          }

          .tooltip:hover .tooltiptext {
            visibility: visible;
          }
          </style>
        <div width:100%><img alt="Ttrepro Digital Printing" src="https://dev.ttrepro.nl/skin/frontend/sm_market/default/images/yellow/logo.png"></div><h2>Beste Richard Nieboer,</h2>
<p><br />Bedankt voor je bestelling met <a href="https://dev.ttrepro.nl/sales/order/view/order_id/10184/"> ordernummer 2020001226</a> bij dev.ttrepro.nl</p>
<p>In deze mail lees je wat je kunt verwachten voor de levering.</p>
<p>We nemen jouw order nu in productie. De actuele statussen kun je stap voor stap volgen in <a href="https://dev.ttrepro.nl/sales/order/view/order_id/10184/">Mijn TT Repro</a>.</p>
<p>Zodra de bestelling verzonden is, krijg je een verzendbevestiging met daarin je factuur.</p>
<p>Jouw bestelling bezorgen we op 9-6-2020.</p>
<p><a href="https://dev.ttrepro.nl/sales/order/view/order_id/10184/">Bekijk je bestelstatus</a></p>
<p></p>
<p></p>
<p>Jouw besteling wordt bezorgd op :</p>
<p>Adventure City</p>
<p>Dion Stuyt</p>
<p>Dorpslaan 428</p>
<p>3084 LL   ROTTERDAM,NL</p>
<p>0</p>
<div class="tooltip">Neem contact op om je aflever adres te wijzigen.<span style="font-size: medium; color: #0000ff;">+31 (0) 30 666 49 64</span></div>
<p></p>
<p><strong>Heb je verder nog vragen?</strong></p>
<p>Bel 030 6664964 of stuur een mailtje naar info@ttrepro.nl. We helpen je graag!</p>
<p></p>
<p>Veel plezier met je aankoop!</p>
<p></p>
<p>Met vriendelijke groet,</p>
<p><strong>TT Repro</strong></p>',
                      'bodyText' => 'Text Body',
                      'to' => 'fkaya@ttrepro.nl',
                      'isTransactional' => false,
                      'file_1' => new CurlFile($file_name_with_full_path, $filetype, $filename));
        
        $ch = curl_init();
            
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $post,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_SSL_VERIFYPEER => false
        ));
        
        $result=curl_exec ($ch);
        curl_close ($ch);
        
        echo $result;    
}
catch(Exception $ex){
    echo $ex->getMessage();
}
?>