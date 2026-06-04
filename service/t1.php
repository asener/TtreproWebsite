<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$wsdl_link = "http://portal.trans-mission.nl/webservices/TMSOnline.wsdl";
$client = new SoapClient($wsdl_link);


var_dump($client->__getFunctions()); 

class OLogin
{
    public $username;
    public $password;
    public $depot;
    public $verlader;
    public $versleuteld;
}

class Opdracht
{
  public $type;
  public $nrorder;//order number
  public $datum;// date
  public $afzender;//sender
  public $afznaam;// sender name
  public $afznaam2;//sender name2
  public $afzastraat;//sender street
  public $afzhuisnr;//sender house number
  public $afzpostcode;//sender post code
  public $afzplaats;// sender city
  public $afzland;//sender country id
  public $geanaam;// receiver name
  public $geanaam2;//receiver name2
  public $geastraat;//receiver street
  public $geahuisnr;// receiver house number
  public $geapostcode;// receiver post code
  public $geaplaats; // receiver city
  public $gealand; // receiver country id
  public $geatelefoon;//receiver telephone
  public $geaemail;// receiver email
  public $instructie;//instrucitions
  public $rembours;//Cash on delivery
  public $aPlus = array();
  public $aRegel = array();
  public $zaterdag; 
  public $labels;
}
class Regel
{
  public $nrcollo;
  public $vrzenh;
  public $gewicht;
  public $lengte;
  public $breedte;
  public $hoogte;
  public $referentie;
  public $omsverp;
  public $omruilen;
}



$OLogin = new OLogin();
$OLogin->username = "info@ttrepro.nl";
$OLogin->password = "TTREP345408";
$OLogin->depot = "4100";
$OLogin->verlader =  "345408";
$OLogin->versleuteld = "345408";

var_dump($OLogin);

$Opdracht = new Opdracht();
$Opdracht->type = "T";
$Opdracht->nrorder = "2020001000";
$Opdracht->datum = "13.08.2020";
$Opdracht->afzender = "Fatih Kaya";
$Opdracht->afznaam = "Fatih";
$Opdracht->afznaam2 = "Kaya";
$Opdracht->afzastraat = "Molensteijn";
$Opdracht->afzhuisnr = "5d";
$Opdracht->afzpostcode = "3454PT";
$Opdracht->afzplaats = "De Meern";
$Opdracht->afzland = "NL";

$Opdracht->geanaam = "Ali";
$Opdracht->geanaam2 = "Sener";
$Opdracht->geastraat = "Ondiep-Zuidzijde";
$Opdracht->geahuisnr = "6";
$Opdracht->geapostcode = "3551BW";
$Opdracht->geaplaats = "Utrecht";
$Opdracht->gealand = "NL";
$Opdracht->geatelefoon = "+31857731968";
$Opdracht->geaemail = "asener1980@gmail.com";

$Opdracht->instructie = "";
$Opdracht->rembours = "";
$ar1 = [];
$ar1["Plus"] = "kode";
$ar2 = [];

$Regel = new Regel();
$Regel->nrcollo = "1";
$Regel->vrzenh = "COL";
$Regel->gewicht = "1";
$Regel->lengte = "50";
$Regel->breedte = "50";
$Regel->hoogte = "50";
$Regel->referentie = "";
$Regel->omsverp = "";
$Regel->omruilen = "";


$Opdracht->aPlus = $ar1;
$Opdracht->aRegel = $Regel;
$Opdracht->zaterdag = "";
$Opdracht->labels = "";

 
$snc = $client->addOpdracht($OLogin, $Opdracht);

///$snc = $client->getDefinities($OLogin);

//$snc = $client->getPkgebied($OLogin);
var_dump($snc);
?>