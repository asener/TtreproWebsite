<?php
    $alphabet = range('a', 'z');

    $sayilar = [0,1,2,3,4,5,6,7,8,9];


foreach ($sayilar as $sayi)
  foreach ($alphabet as $letter) {
  {
      $komut = "rm *".$sayi.$letter.".png";
      echo $komut.PHP_EOL;
      exec($komut);
      sleep(0.1);
  }
}


foreach ($alphabet as $letter) {
    foreach ($alphabet as $letter2) 
    {
      $komut = "rm *".$letter.$letter2.".png";
      echo $komut.PHP_EOL;
      exec($komut);
      sleep(0.1);
  }
  
}
  
  foreach ($sayilar as $sayi){
foreach ($sayilar as $sayi2)
  {
      $komut = "rm *".$sayi.$sayi2.".png";
      echo $komut.PHP_EOL;
      exec($komut);
      sleep(0.1);
  }
}


?>