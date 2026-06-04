<?php
require_once  '../vendor/autoload.php';
include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");

      $increment_id = $_POST["inc"];
//$increment_id = "2023010768";
        
        
        
        $file_list = [];
        
        
        
        $___item_ids_srg = "select distinct(quote_id) as quote_ids from infogratic_uploadfilelist where order_id2 = '".$increment_id."'";
        $___item_ids = fetchCol($mysqli,$___item_ids_srg,"quote_ids");
       
        foreach ($___item_ids as $___item_id)
        {
            $mpdf = new \Mpdf\Mpdf(
                [
                    'mode' => 'utf-8',
                    'format' => [57, 76],
                    'margin_left' => 1,
                    'margin_right' => 0,
                    'margin_top' => 3,
                    'margin-bottom' => 0
                ]);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
            
            
            $file_result_srg = "SELECT distinct(fname) as fnamex FROM infogratic_uploadfilelist WHERE order_id2 = '".$increment_id."' and quote_id = ".$___item_id; 
            $file_result = fetchCol($mysqli,$file_result_srg,"fnamex");
            
            $ref_main = fetchOne($mysqli,"SELECT ref_no FROM sales_order_grid WHERE increment_id = '".$increment_id."'");
            if (count($file_result) > 0)
            {
                foreach ($file_result as $file_res)
                {
                            $reference_no = $file_res;
                            $file_qty = (int)fetchOne($mysqli,"SELECT file_qty FROM infogratic_uploadfilelist WHERE fname = '".$reference_no."'");
                            $thumbnail = fetchOne($mysqli,"SELECT thumbnail_file_link FROM infogratic_uploadfilelist WHERE fname = '".$reference_no."'");
                            
            
                            ////
                            
                            $size = get_size($mysqli,$reference_no);
                            $sku = get_sku($mysqli,$reference_no);
                        
                            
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
                
                    
                    <div style='width:76mm;height:20mm;float:left;margin-top:-2mm;margin-left:2px'>
                        <h2 style='font-size:14px'>".$increment_id."</h2>
                        <table style='width:100%;margin-top:-2px' >
                        <tr>
                            <td><b style='font-size:9px'>Sku</b></td>
                            <td><a>:</a></td>
                            <td><b style='font-size:9px;font-weight:normal'>".$sku."</b></td>
                        </tr>";
    
    if (strlen($size) > 0)
    {
                        
     $html .=                    "<tr>
                            <td><b style='font-size:9px'>Size</b></td>
                            <td><a>:</a></td>
                            <td><b style='font-size:9px;font-weight:normal'>".$size."</b></td>
                        </tr>";
    }                    
                        
    $html .=        "<tr>
                            <td><b style='font-size:9px'>Ref.</b></td>
                            <td><a>:</a></td>
                            <td><b style='font-size:9px;font-weight:normal'>".$ref_main."</b></td>
                        </tr>
                        <tr>
                            <td><b style='font-size:9px'>pr.ref</b></td>
                            <td><a>:</a></td>
                            <td><b style='font-size:9px;font-weight:normal'>".$reference_no2."</b></td>
                        </tr>
                     </table>
                     <div  style='margin-top:5px;text-align:center;width:100%'><b style='font-size:15px;'>".$i." / ".$file_qty."</b></div>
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
    
        
            $file_link = "/www/wwwroot/ttrepro.nl/service/media/pdflabel/prlabel_".$increment_id."___".$___item_id.".pdf";
            if (file_exists($file_link)) {
              unlink($file_link);
              $mpdf->Output($file_link ); 
            }
            else{
              $mpdf->Output($file_link ); 
            }
            
            $file_list[] = "https://ttrepro.nl/service/media/pdflabel/prlabel_".$increment_id."___".$___item_id.".pdf";
            
            
            
            
        }
        
        echo json_encode($file_list);
        
        
        
       

function get_sku($mysqli,$ref)
{
        $quote_id = fetchOne($mysqli,"SELECT quote_id  FROM infogratic_uploadfilelist WHERE fname = '".$ref."'");
        $sku_srg = "select sku from sales_order_item where quote_item_id = ".$quote_id;
        $sku = fetchOne($mysqli,$sku_srg);
        return $sku;
}

function get_size($mysqli,$ref)
{
   
    $quote_id = fetchOne($mysqli,"SELECT quote_id  FROM infogratic_uploadfilelist WHERE fname = '".$ref."'");
    $item_id_srg = "select item_id from sales_order_item where quote_item_id = ".$quote_id;
    $item_id = fetchOne($mysqli,$item_id_srg);
    
  
    
    $option_array = get_option_array($item_id,$mysqli);
  
    
    $width = get_array_value($option_array,"Breedte");
    $height = get_array_value($option_array,"Hoogte");
    $formaat = get_array_value($option_array,"Formaat");
    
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


function get_option_array($_item_id,$mysqli)
{
    $srg = "select product_options2 from sales_order_item where item_id = ".$_item_id;
    
    $res = fetchOne($mysqli,$srg);
    $res= unserialize($res);
    $res = $res["options"];
    return $res;
}

function get_array_value($array,$txt)
{
    $snc = "";
    foreach ($array as $arr)
    {
        $atr_def = $arr["atr_def"];
        $atr_val = $arr["atr_val"];
        
        if ($atr_def == $txt)
        {
            $snc = $atr_val;
        }
    }
    return $snc;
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
