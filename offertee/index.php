<?php
    use Magento\Framework\App\Bootstrap;
//require __DIR__ . '../app/bootstrap.php';
require "/www/wwwroot/ttrepro.nl/app/bootstrap.php";
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
$resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
$connection = $resource->getConnection();
$srg = "SELECT * FROM vlaggenactie_offerte ORDER BY created_date desc";
$result = $connection->fetchAll($srg);

//$stat_array = ["istek alindi","offerte yapildi","siparis yapildi"];
$stat_array = ["Verzoek ontvangen","Offerte opgesteld","Offerte geaccepteerd","Offerte afgewezen - Reden: Te duur","Offerte afgewezen - Reden: Te late levering","Offerte afgewezen - Reden: Iets anders"];


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Offerte List</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container">
  <h2>Offerte List</h2>
           
  <table class="table table-hover table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Reference</th>
        <th>Customer Email</th>
        <th>Customer FirstName</th>
        <th>Customer LastName</th>
        <th>Customer Phone</th>
        <th>Offerte Content</th>
        <th>Created Date</th>
        <th>Expire Date</th>
        <th>Files</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
        <?php  
        
        
            if (count($result) > 0)
            {
                foreach ($result as $res)
                {
                    $id = $res["id"];
                    $customer_email     = $res["customer_email"];
                    $customer_name      = $res["customer_name"];
                    $customer_lastname  = $res["customer_lastname"];
                    $customer_reference = $res["customer_reference"];
                    
                    $customer_phone     = $res["customer_phone"];
                    $offer_content      = $res["offer_content"];
                    $created_date       = $res["created_date"];
                    $expire_date        = $res["expire_date"];
                    $stat               = $res["stat"];
                    $code               = $res["code"];
                    
                    
                    $increment_id_srg = "select * from sales_order_grid where offerte_id = ".$id;
                    $increment_id = $connection->fetchAll($increment_id_srg);
                    
                    
                    $st = $stat_array[$stat];
                    
                    if (count($increment_id) > 0)
                    {
                        $st = "Offerte geaccepteerd";   
                    }
                    
                    
                    
                    $files_txt = "";
                    
                        if (strlen($code) > 0)
                        {
                                $files_srg = "select * from vlaggenactie_offertefiles where code = '".$code."' and active = 1";
                       
                      
                            //exit;
                            $files = $connection->fetchAll($files_srg);
                            
                            
                            foreach ($files as $file)
                            {
                                $file_location = $file["file_location"];
                                
                                if (strpos($file_location, 'https://') !== 0) {  
                                     
                                    $file_location = 'https://' . ltrim($file_location, 'http://');  
                                }  

                                
                                $files_txt .= "<a href='".$file_location."' download target='_blank'>Download File</a>&nbsp;";
                            }
                        }
                    
                    
                    
                    
                    $link = "https://ttrepro.nl/offertee/create_offerte.php?id=".$id;
                    
                    echo "<tr>
                            <td><a href='".$link."' target='_blank'>".$id."</a></td>
                            <td><a href='".$link."' target='_blank'>".$customer_reference."</a></td>
                            <td><a href='".$link."' target='_blank'>".$customer_email."</a></td>
                            <td><a href='".$link."' target='_blank'>".$customer_name."</a></td>
                            <td><a href='".$link."' target='_blank'>".$customer_lastname."</a></td>
                            <td><a href='".$link."' target='_blank'>".$customer_phone."</a></td>
                            <td><a href='".$link."' target='_blank'>".$offer_content."</a></td>
                            <td><a href='".$link."' target='_blank'>".$created_date."</a></td>
                            <td><a href='".$link."' target='_blank'>".$expire_date."</a></td>
                            <td>".$files_txt."</td>
                            <td><a href='".$link."' target='_blank'>".$st."</a></td>
                          </tr>";
                    
                }
            }
            
        
        ?>
      
    </tbody>
  </table>
</div>

</body>
</html>
