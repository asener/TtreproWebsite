<?php

exit;

require_once  '../vendor/autoload.php';
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();



$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);
//any errors would spoil the pdf
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$srg = "SELECT DISTINCT(order_id2) FROM infogratic_uploadfilelist where confection = 1 OR deliveredtologistic = 1 OR waitingforfile = 1 OR checkforfile = 1 OR printed = 1 ORDER BY order_id2 ";
$result = $readConnection->fetchCol($srg);



if (count($result) > 0)
{
    foreach ($result as $res)
    {
        
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [57, 76],
            'margin_left' => 1,
            'margin_right' => 0,
            'margin_top' => 3,
            'margin-bottom' => 0
        ]);
        
        
        
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
        
        $increment_id = $res;
        
        $file_result_srg = "SELECT distinct(fname) FROM infogratic_uploadfilelist WHERE order_id2 = '".$increment_id."'"; 
        $file_result = $readConnection->fetchCol($file_result_srg);
        
     
        
        $ref_main = $readConnection->fetchOne("SELECT ref_no FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");
        if (count($file_result) > 0)
        {
            foreach ($file_result as $file_res)
            {
                        $reference_no = $file_res;
                        $file_qty = (int)$readConnection->fetchOne("SELECT file_qty FROM infogratic_uploadfilelist WHERE fname = '".$reference_no."'");
                        $thumbnail = $readConnection->fetchOne("SELECT thumbnail_file_link FROM infogratic_uploadfilelist WHERE fname = '".$reference_no."'");
        
                        ////
                        
                        $size = get_size($readConnection,$reference_no);
                    
                        
                    $reference_no2 = str_replace($increment_id."_","",$reference_no);    
                    for ($i = 1 ; $i <= $file_qty;$i++)
                    {
                        $image_str = "";
                        if (strlen($thumbnail) > 0)
                        {
                           exec("wget --output-document=label/".$reference_no.".jpg ".$thumbnail);
                           $new_thumbnail = "label/".$reference_no.".jpg"; 
                           
                            if (file_exists($new_thumbnail))
                            {
                                   $__size = getimagesize($new_thumbnail);
                                   $_en = $__size[0];
                                   $_boy = $__size[1];
                                   
                                   if ($_en < $_boy)
                                   {
                                      $source = imagecreatefromjpeg($new_thumbnail);

                                        // Rotate
                                        $rotate = imagerotate($source, 90, 0);

                                        //and save it on your server...
                                        imagejpeg($rotate, $new_thumbnail);
                                   }
                            }
                          
                          
                           
                           $image_str = "<div style='width:76mm;height:20mm;float:left;margin-left:0mm;text-align:center'>
                    <img src='".$new_thumbnail."' style='max-width:76mm;max-height:20mm' /> 
                </div>";
                        }
                        
                        
                            $html = "<html>
        <head>
        <style>
        b {
            font-family: Arial;
        }
        a {
            font-family: Arial;
        }
        div
        {
            margin:0px;
        }
        tr 
        {
            margin:0;
            border:none;
        }
        tr td 
        {
            margin:0
        }
        table {
  width: 100%;
  border-collapse: collapse;
}
        </style>
        </head>
            <body style='margin:0'>
        <div style='width:76mm;height:50mm;left:0;right:0;top:0;bottom:0;'>
        ".$image_str."
            
                
                <div style='width:76mm;height:25mm;float:left;margin-top:-1mm;margin-left:2px'>
                    <h1 style='font-size:15px'>".$increment_id."</h1>
                    <table style='width:100%;' >
                    <tr>
                        <td><b style='font-size:10px'>Size</b></td>
                        <td><a>:</a></td>
                        <td><b style='font-size:10px;font-weight:normal'>".$size."</b></td>
                    </tr>
                    <tr>
                        <td><b style='font-size:9px'>Ref.</b></td>
                        <td><a>:</a></td>
                        <td><b style='font-size:9px;font-weight:normal'>".$ref_main."</b></td>
                    </tr>
                    <tr>
                        <td><b style='font-size:10px'>pr.ref</b></td>
                        <td><a>:</a></td>
                        <td><b style='font-size:10px;font-weight:normal'>".$reference_no2."</b></td>
                    </tr>
                 </table>
                 <div  style='margin-top:15px;text-align:center;width:100%'><b style='font-size:18px;'>".$i." / ".$file_qty."</b></div>
                </div>
        
        
           
        </div>
          </body>
        </html>";



        //$mpdf = new mPDF('utf-8','A4','','' , 0 , 0 , 0 , 0 , 0 , 0); 
        
        $mpdf->WriteHTML($html);
                    }
    
            }
        }








        //render the pdf on the browser

        $base_path = Mage::getBaseDir('base');
        $file_link = $base_path."/media/pdflabel/prlabel_".$increment_id.".pdf";
        if (file_exists($file_link)) {
          unlink($file_link);
          $mpdf->Output($file_link ); 
        }
        else{
          $mpdf->Output($file_link ); 
        }
        echo $file_link."<br>";
    }
}

function get_size($readConnection,$ref)
{
   
    $quote_id = $readConnection->fetchOne("SELECT quote_id  FROM infogratic_uploadfilelist WHERE fname = '".$ref."'");
     
     
    $product_options = $readConnection->fetchOne("SELECT product_options FROM sales_flat_order_item WHERE quote_item_id = ".$quote_id);
   
    $test = unserialize($product_options);
    

    $options = $test["options"];
    
    
    $width = get_value($options,"Breedte");
   
    $height = get_value($options,"Hoogte");
    $formaat = get_value($options,"Formaat");
    
    $size = "";
    if (strlen($width) > 0)
    {
        $size = $width." x ".$height."cm";
    }
    if (strlen($formaat) > 0)
    {
        $size = $formaat;
    }
    
    return $size;
}

function get_value($product_options,$wanted)
{
    $output = "";
    foreach($product_options as $option)
    {
        $__label = $option["label"];
        $__value = $option["value"];
        
        if ($__label == $wanted)
        {
            $output = $__value;
        }
    }
    return $output;
}

?>
