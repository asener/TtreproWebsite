<?php
  
$file_link = $_POST["file_link"];
$kisa_file_link = $_POST["kisa_file_link"];
$download_loc = $_POST["download_loc"];


     exec("wget ".$file_link);
     exec("mv ".$kisa_file_link ." ".$downnload_loc);
     exec("rm ".$kisa_file_link); 
    

?>