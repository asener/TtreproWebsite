<?php
// Enige PHP basis functies voor TMS-Online Webservices
// Verder aan te vullen aan de hand van de TMS-Online documentie
// Dit is getest op PHP 5.2.12 met SOAP/WSDL enabled




// client object

$client = new SoapClient('http://portal.trans-mission.nl/webservices/TMSOnline.wsdl', array('soap_version' => SOAP_1_2,'trace' => 1));


// oLogin object

$oLogin = new stdClass();
$oLogin->username = 'info@ttrepro.nl';
$oLogin->password = 'TTREP345408';
$oLogin->depot = '4100';
$oLogin->verlader ='345408';


// oOpdracht object

$order_number = "ORDER009";

$oOpdracht = new stdClass();

$oOpdracht->type='T';
$oOpdracht->nrorder=$order_number;
$oOpdracht->instructie='';
$oOpdracht->rembours='';


$label_name = "label_".$order_number.".pdf";


$oOpdracht->geanaam='Ttrepro';
$oOpdracht->geanaam2='B.V.';
$oOpdracht->geastraat='Molensteijn';
$oOpdracht->geahuisnr='5d';
$oOpdracht->geapostcode='3454PT';
$oOpdracht->geaplaats='De Meern';
$oOpdracht->gealand='NL';
$oOpdracht->geatelefoon='030 666 4964';
$oOpdracht->geaemail='info@ttrepro.nl';


// oRegel object (als onderdeel van oOpdracht)

$oRegel = new stdClass();

$oRegel->nrcollo = 1; // collo volgnummer (tevens regelnummer)
$oRegel->vrzenh = 'Col';
$oRegel->gewicht = '';
$oRegel->lengte = '';
$oRegel->breedte = '';
$oRegel->hoogte = '';
$oRegel->referentie = '';
$oRegel->omsverp = '';
$oRegel->omruilen = 'N';

$oOpdracht->aRegel[$oRegel->nrcollo]=$oRegel;

$oRegel = new stdClass();

$oRegel->nrcollo = 2; // collo volgnummer (tevens regelnummer)
$oRegel->vrzenh = 'Col';
$oRegel->gewicht = '';
$oRegel->lengte = '';
$oRegel->breedte = '';
$oRegel->hoogte = '';
$oRegel->referentie = '';
$oRegel->omsverp = '';
$oRegel->omruilen = 'N';

$oOpdracht->aRegel[$oRegel->nrcollo]=$oRegel;

$oRegel = new stdClass();

$oRegel->nrcollo = 3; // collo volgnummer (tevens regelnummer)
$oRegel->vrzenh = 'Col';
$oRegel->gewicht = '';
$oRegel->lengte = '';
$oRegel->breedte = '';
$oRegel->hoogte = '';
$oRegel->referentie = '';
$oRegel->omsverp = '';
$oRegel->omruilen = 'N';

$oOpdracht->aRegel[$oRegel->nrcollo]=$oRegel;



// oGetStatus object

$oGetStatus->datum='2016-09-19';
$oGetStatus->zendingnr='';
$oGetStatus->nrorder='';



// Uitvoeren functies (uncomment)

/*adOpdracht*/
$tracking_number = addOpdracht ($client,$oLogin,$oOpdracht,$label_name);

echo "tracking number - ".$tracking_number;

/*getOpdrachtStatus*/
//getOpdrachtStatus ($client,$oLogin,$oGetStatus);

/*getDefinities*/
//getDefinities ($client,$oLogin);



// Client functions

function addOpdracht ($client,$oLogin,$oOpdracht,$label_name) {
    // addOpdracht geeft als respons het verzendlabel als pdf die hier ook meten wordt opgeslagen
    try {
        $res  = $client->addOpdracht($oLogin,$oOpdracht);
      
       
      
      
        $fp = fopen($label_name,'w');
        fwrite($fp,base64_decode($res->labels));
        fclose($fp);
        
        $tracking_number = $res->zendingnr;
        return $tracking_number;
        
        }
    catch (SoapFault $error) {
          print 'Er is een foutmelding opgetreden: ' . $error->getMessage();
        }
    }

function getOpdrachtStatus ($client,$oLogin,$oGetStatus) {
    // getOpdrachtStatus geeft de volledige historie van de opdracht(en) 
    try {
        $params=array('datum','zendingnr','nrorder');
        foreach ($params as $param) {
            if (isset($oGetStatus->{$param})) ${$param}=$oGetStatus->{$param};
            else ${$param}=null;
            }
        $res  = $client->getOpdrachtStatus($oLogin,$datum,$zendingnr,$nrorder);
        print_array($res);
        }
    catch (SoapFault $error) {
          print 'Er is een foutmelding opgetreden: ' . $error->getMessage();
        }
    }

function getDefinities ($client,$oLogin) {
    // getDefinities geeft als respons de definities van stamtabellen, zendingsoorten, plusdiensten en verzendeenheden
    try {
        $res  = $client->getDefinities($oLogin);
        print_array($res);
        }
    catch (SoapFault $error ) {
          print 'Er is een foutmelding opgetreden: ' . $error->getMessage();
        }
    }


// Helper functions

function print_array($array) {
    print '<pre>';
    print_r($array);
    print '<pre>';
    }

?>
