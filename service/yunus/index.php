<?php
    require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  
  
</head>
<body>

<div class="jumbotron text-center">
  <h1>Emrenin Deneme Ekranı</h1>

</div>
  
<div class="container">
    <script>
      function sil(num)
      {
          var link = "https://dev.ttrepro.nl/service/yunus/sil.php"; 
          jQuery.post(link,
            {
              id: num
              
            },
            function(data, status){
              alert("Data: " + data + "\nStatus: " + status);
            });
      }
      
      function duzenle(num)
      {
          var active_td = document.getElementById("name_" + num);
          var val = active_td.innerHTML;
          
          active_td.innerHTML = "<input type='text' value='" + val + "' id='inp_" + num +  "' />"
          document.getElementById("inp_" + num).focus();
      }
  
  
  </script>
  
    <?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
  
  
  
  
        $resource = Mage::getSingleton('core/resource');
	      $readConnection = $resource->getConnection('core_read');
	      $writeConnection = $resource->getConnection('core_write');
  


        $srg = "select * from yunus_kategori where active = 1";
        $result = $readConnection->fetchAll($srg);
      

  
        if (count($result) > 0)
        
        {
            $html = "<table class='table bordered'>
                          <tbody>
                              <tr>
                                  <th>Kategori ID</th>
                                  <th>Kategori Name</th>
                                  <th>Sil</th>
                                  <th>Güncelle</th>
                              </tr>";
          
          
            foreach ($result as $res)
            {
                 $cat_name = $res["cat_name"];
                 $cat_id   = $res["cat_id"];
                 
                 $html .= "<tr>
                                <td>".$cat_id."</td>
                                <td id='name_".$cat_id."'>".$cat_name."</td>
                                <td><a class='btn btn-danger ' onclick='sil(".$cat_id.")'>Sil</a></td>
                                <td><a class='btn btn-info' onclick='duzenle(".$cat_id.")'>Güncelle</a></td>
                           </tr>"; 
              
              
            }
          
            $html .= "<tbdoy></table>";
            
          
            echo $html;
            
        }
        else
        {
            echo "dwewqdwqd";
        }
        
        
  
          
  
    ?>

  
</div>

</body>
</html>
