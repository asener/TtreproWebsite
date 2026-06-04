<?PHP
  // Original PHP code by Chirp Internet: www.chirpinternet.eu
  // Please acknowledge use of this code by including this header.

  $url = "https://www.probo.nl/buitenreclame";
  $input = @file_get_contents($url) or die("Could not access file: $url");
  
  echo $input;           
  

?>