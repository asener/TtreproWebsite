<?php
$spreadsheet_url="https://docs.google.com/spreadsheets/d/e/2PACX-1vSbcBDfAOOZsg_clpL0qJG9OaMYEs2zLqex0kC3VtccLNA6YCgr5uPOcSajc8UvFSiEelTPPpFIGx8z/pub?gid=0&single=true&output=csv";

if(!ini_set('default_socket_timeout', 15)) echo "<!-- unable to change socket timeout -->";

if (($handle = fopen($spreadsheet_url, "r")) !== FALSE) {
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
      
        $dat = [];
        $dat[] = $data[0];
        $dat[] = $data[1];
        
        $spreadsheet_data[] = $dat;
    }
    fclose($handle);
}
else
    die("Problem reading csv");

foreach ($spreadsheet_data as $spreadsheet_dat)
{
  
  $con = $spreadsheet_dat[1];
  if ($con !== 'ok')
  {
    echo  $spreadsheet_dat[0]."-----".$spreadsheet_dat[1]."<br>";
  }
  
}


?>