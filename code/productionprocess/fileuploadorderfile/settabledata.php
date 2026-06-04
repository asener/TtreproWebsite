<?php

include("../connection.php");
include("../fetch.php");

try {
$quote_id = $_POST["qid"];
$images  = $_POST["im"];
$ac      = $_POST["ac"];

file_put_contents("log/".$quote_id.".txt","-----------------".PHP_EOL,FILE_APPEND);
file_put_contents("log/".$quote_id.".txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
file_put_contents("log/".$quote_id.".txt","-----------------".PHP_EOL,FILE_APPEND);
file_put_contents("log/".$quote_id.".txt"," ".PHP_EOL,FILE_APPEND); 
file_put_contents("log/".$quote_id.".txt"," ".PHP_EOL,FILE_APPEND); 



$delete_srg = "delete from  infogratic_uploadfilelist where quote_id = ".$quote_id;
$mysqli->query($delete_srg);

$quote_qty = (int)fetchOne($mysqli,"select qty_ordered from sales_order_item WHERE quote_item_id = ".$quote_id);
$order_id = fetchOne($mysqli,"select order_id from sales_order_item WHERE quote_item_id = ".$quote_id." order by item_id desc limit 1");
file_put_contents("log1.txt","order id :".$order_id.PHP_EOL,FILE_APPEND); 

$inc = fetchOne($mysqli,"select increment_id from sales_order where entity_id = ".$order_id);
file_put_contents("log1.txt","inc :".$inc.PHP_EOL,FILE_APPEND);

$total_qty = 0;
$output = [];



        
$images_array = json_decode($images,true);
$side = $images_array[0]["side"];



        
if ($side == "single"){
  foreach ($images_array as $img)
    {
      $file_location = $img["file_location"];
      $thumbnail_file_location  = $img["thumbnail_file_location"];
      $qty  = (int)$img["qty"];
      $total_qty += $qty;
    }
      if ($total_qty > $quote_qty)
      {
         //image sayıları daha buyuk
         $output["stat"] = "fail";
         $output["msg"] = "Afbeeldings hoeveelheid is hoger dan hoeveelheid winkelwagentje.Totale hoeveelheid moet ".$quote_qty." zijn.";
      }
      if ($total_qty < $quote_qty)
      {
         //image sayiları daha kucuk
         $output["stat"] = "fail";
         $output["msg"] = "Afbeeldings hoeveelheid is lager dan hoeveelheid winkelwagentje.Totale hoeveelheid moet ".$quote_qty." zijn.";
      }
     if ($total_qty == $quote_qty)
      {
         //image sayiları daha esit
         $table_html = "<table class='table table-bordered table-hover'>
                                                        <thead>
                                                            <tr>
                                                                <th></th> 
                                                                <th>Image</th>
                                                                <th>Qty</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        ";
         $b = 1;
                              foreach ($images_array as $ima){
                                  $file_location = $ima["file_location"];
                                  $thumbnail_file_location  = $ima["thumbnail_file_location"];
                                  $file_size = $ima["size"];
                                  $qty  = (int)$ima["qty"];
                                
                                  $li_name      = clear_file_name($ima["li_name"]);
                                  $li_size      = $ima["li_size"];
                                  $li_width     = $ima["li_width"];
                                  $li_height    = $ima["li_height"];
                                  $li_dpi    = $ima["li_dpi"];
                                  
                                  
                                  
                                  $pms_textarea = $ima["pms_textarea"];
                                  $pms_case = $ima["pms_case"];
                                  $_pms_case;
                                
                                  if ($pms_case == "0")
                                  {
                                    $_pms_case = 1;
                                  }
                                else{
                                
                                    $_pms_case = 2;
                                  }
                                

                                  $ext = pathinfo($file_location, PATHINFO_EXTENSION);
                                
          
                                  
                                    $alan = "quote_id,";
                                    $deger = "'".$quote_id."',"; 
                                    
                                    $alan .= "status,";
                                    $deger .= "1,"; 
                                    
                                    $alan .= "order_id2,";
                                    $deger .= "'".$inc."',";
                                    
                                    $alan .= "waitingforfile,";
                                    $deger .= "1,";
                                
                                    $alan .= "li_name,";
                                    $deger .= "'".clear_file_name($li_name)."',";
                                    
                                    $alan .= "li_size,";
                                    $deger .= "'".$li_size."',";
                                    
                                    $alan .= "li_width,";
                                    $deger .= "'".$li_width."',";
                                    
                                    $alan .= "li_height,";
                                    $deger .= "'".$li_height."',";
                                    
                                    $alan .= "li_dpi,";
                                    $deger .= "'".$li_dpi."',";
                                    
                                    
                                    $alan .= "file_link,";
                                    $deger .= "'".$file_location."',";
                                
                                    $alan .= "local_link,";
                                    $deger .= "'',";
                                
                                    $alan .= "download_local_link,";
                                    $deger .= "'',";
                                    
                                    $alan .= "thumbnail_file_link,";
                                    $deger .= "'".$thumbnail_file_location."',";
                                
                                    $alan .= "uzanti1,";
                                    $deger .= "'".$ext."',";
                                
                                    $alan .= "uzanti2,";
                                    $deger .= "'',";
                                
                                    $alan .= "file_qty,";
                                    $deger .= "'".$qty."',";
                                
                                    $alan .= "file_size,";
                                    $deger .= "'".$file_size."',";
                                
                                    $alan .= "pms_textarea,";
                                    $deger .= "'".$pms_textarea."',";
                                
                                    $alan .= "pms_case,";
                                    $deger .= "'".$_pms_case."',";
                                    
                                    $alan .= "accept";
                                    $deger .= "'".$ac."'";
                                    
                                    $insert_srg = "insert into infogratic_uploadfilelist (".$alan.") values (".$deger.")";
                                
                                    $mysqli->query($insert_srg);
                                 
                                  $software_display = "none";
                                  $hardware_display = "none";
                                  $textarea_display = "none";
                                if (strlen($pms_textarea) > 0)
                                {
                                      if ((int)$pms_case == 0)
                                        {
                                            $software_display = "block";
                                            $hardware_display = "none";
                                        }
                                        if ((int)$pms_case == 1)
                                        {
                                            $software_display = "none";
                                            $hardware_display = "block";
                                        }
                                  $textarea_display = "block";
                                }
                                   
                                    
                                  
                                
                                  $table_html .= "<tr>
                                                    <td>".$b."</td>
                                                    <td>
                                                        <input type='hidden' class='inp_size' value='".$file_size."' />
                                                        <center><img src='".$thumbnail_file_location."' style='max-height:120px;max-width:120px' /></center>
                                                        <br>
                                                        <a href='".$file_location."' class='btn btn-success' download style='width:100%;margin-bottom:5px;color:white'>Download File</a>
                                                        <input type='hidden' class='inp_pms_textarea' value='".$pms_textarea."' />
                                                        <input type='hidden' class='inp_pms_case' value='".$pms_case."' />
                                                        <a class='btn btn-info' style='color:white;margin-bottom:5px;display:".$software_display.";'>Software Pms Selected</a>
                                                        <a class='btn btn-info' style='color:white;margin-bottom:5px;display:".$hardware_display.";'>Hardware Pms Selected</a>
                                                        <textarea style='display:".$textarea_display.";;width:100%;height:80px;' disabled>".$pms_textarea."</textarea>
                                                    </td>
                                                    <td>".$qty."</td>
                                                 </tr>";
                                
                                
                                
                                
                                
                                
                                $b++;

                              }  

                                $table_html .= "</tbody></table>";
                                $output["table_html"] = $table_html;

                                $output["stat"] = "ok";

                            }
                     }
                     if ($side == "double")
                     {
                            foreach ($images_array as $img)
                            {
                              $qty  = (int)$img["qty"];
                              $total_qty += $qty;
                            } 
                            $err = 0;
                        
                            
                            
                           foreach ($images_array as $img)
                            {
                              $front_thumbnail    = $img["front_image_str"];
                              $front_file         = $img["front_file_str"];
                              $front_file_size    = $img["front_image_size"]; 
                             
                             
                             
                              $back_thumbnail     = $img["back_image_str"];
                              $back_file          = $img["back_file_str"];
                              $back_file_size     = $img["back_image_size"];
                             
                             
                              $front_pms_textarea = $img["front_pms_textarea"];
                              $front_pms_case     = $img["front_pms_case"];
                                
                              $back_pms_textarea  = $img["back_pms_textarea"];
                              $back_pms_case      = $img["back_pms_case"];
                             
                             
                              $_front_pms_case;
                              $_back_pms_case;
                             
                              if ($front_pms_case == "0")
                              {
                                  $_front_pms_case = 1;
                              }
                             else
                             {
                                  $_front_pms_case = 2;
                             }
                             
                              if ($back_pms_case == "0")
                              {
                                  $_back_pms_case = 1;
                              }
                               else
                               {
                                    $_back_pms_case = 2;
                               }
                             
                             
                              $qty                = $img["qty"];
                              
                              if ($front_thumbnail == ''){
                                $err++;
                              }
                              if ($front_file == ''){
                                $err++;
                              }
                              if ($back_thumbnail == ''){
                                $err++;
                              }
                              if ($back_file == ''){
                                $err++;
                              }
                             
                            } 

                           if ($err > 0)
                           {
                              $output["stat"] = "fail";
                              $output["msg"] = "You havent sent all images.Pls try again";
                           }   
                           else
                           {
                             
                                if ($total_qty > $quote_qty){
                                    //image sayıları daha buyuk
                                    $output["stat"] = "fail";
                                    $output["msg"] = "Afbeeldings hoeveelheid is hoger dan hoeveelheid winkelwagentje.Totale hoeveelheid moet ".$quote_qty." zijn.";

                                  }
                                  if ($total_qty < $quote_qty){
                                    //image sayiları daha kucuk
                                    $output["stat"] = "fail";
                                    $output["msg"] = "Afbeeldings hoeveelheid is lager dan hoeveelheid winkelwagentje.Totale hoeveelheid moet ".$quote_qty." zijn.";
                                  }
                                  if ($total_qty == $quote_qty)
                                  {
                                     $table_html = "<table class='table'>
                                                        <thead>
                                                            <tr>
                                                                <th>ID</th>  
                                                                <th>Image</th>
                                                                <th>Qty</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        ";
                                    
                                    
                                    $a = 1;
                                    
                                    foreach ($images_array as $ima)
                                    {
                                        $front_thumbnail   = $ima["front_image_str"];
                                        $front_file        = $ima["front_file_str"];
                                        $front_file_size   = $ima["front_image_size"];
                                        $front_pms_textarea = $ima["front_pms_textarea"];
                                        $front_pms_case     = $ima["front_pms_case"];
                                         
                                        $front_file_li_name   = clear_file_name($ima["front_file_li_name"]);
                                        $front_file_li_size   = $ima["front_file_li_size"];
                                        $front_file_li_width  = $ima["front_file_li_width"];    
                                        $front_file_li_height = $ima["front_file_li_height"];
                                        $front_file_li_dpi = $ima["front_file_li_dpi"];
                                        
                 
                                        $back_thumbnail    = $ima["back_image_str"];
                                        $back_file         = $ima["back_file_str"];
                                        $back_file_size    = $ima["back_image_size"];
                                        $back_pms_textarea = $ima["back_pms_textarea"];
                                        $back_pms_case     = $ima["back_pms_case"];
                                        
                                        $back_file_li_name   = clear_file_name($ima["back_file_li_name"]);
                                        $back_file_li_size   = $ima["back_file_li_size"];
                                        $back_file_li_width  = $ima["back_file_li_width"];    
                                        $back_file_li_height = $ima["back_file_li_height"];
                                        $back_file_li_dpi = $ima["back_file_li_dpi"];


                                        $_front_pms_case;
                                        $_back_pms_case;

                                        if ($front_pms_case == "0")
                                        {
                                            $_front_pms_case = 1;
                                        }
                                       else
                                       {
                                            $_front_pms_case = 2;
                                       }

                                        if ($back_pms_case == "0")
                                        {
                                            $_back_pms_case = 1;
                                        }
                                         else
                                         {
                                              $_back_pms_case = 2;
                                         }
                                        
                                      
                                      
                                      
                                      
                                      
                                      
                                         $qty = $ima["qty"];
                                         if (strlen($qty) == 0){
                                           $qty = 0;
                                         }
                                      
                                  $front_software_display = "none";
                                  $front_hardware_display = "none";
                                  $front_textarea_display = "none";

                                  $back_software_display = "none";
                                  $back_hardware_display = "none";
                                  $back_textarea_display = "none";
                                      
                                if (strlen($front_pms_textarea) > 0)
                                {
                                      if ((int)$front_pms_case == 0)
                                        {
                                            $front_software_display = "block";
                                            $front_hardware_display = "none";
                                        }
                                        if ((int)$front_pms_case == 1)
                                        {
                                            $front_software_display = "none";
                                            $front_hardware_display = "block";
                                        }
                                  $front_textarea_display = "block";
                                }
                               
                               if (strlen($back_pms_textarea) > 0)
                                {
                                      if ((int)$back_pms_case == 0)
                                        {
                                            $back_software_display = "block";
                                            $back_hardware_display = "none";
                                        }
                                        if ((int)$back_pms_case == 1)
                                        {
                                            $back_software_display = "none";
                                            $back_hardware_display = "block";
                                        }
                                  $back_textarea_display = "block";
                                }       
                                      
                                      
                                      
                                      
                                          
                                        $ext1 = pathinfo($front_file, PATHINFO_EXTENSION);
                                        $ext2 = pathinfo($back_file, PATHINFO_EXTENSION);
                                       
                                        
                                        
                                        $alan1  = "quote_id,";
                                        $deger1 = "'".$quote_id."',";
                                        
                                        $alan1  .= "status,";
                                        $deger1 .= "1,";
                                      
                                        $alan1 .= "order_id2,";
                                        $deger1 .= "'".$inc."',";
                                        
                                        $alan1 .= "waitingforfile,";
                                        $deger1 .= "1,";
                                      
                                        $alan1  .= "li_name,";
                                        $deger1 .= "'".clear_file_name($front_file_li_name)."',";
                                        
                                        $alan1  .= "li_size,";
                                        $deger1 .= "'".$front_file_li_size."',";
                                        
                                        $alan1  .= "li_width,";
                                        $deger1 .= "'".$front_file_li_width."',";
                                        
                                        $alan1  .= "li_height,";
                                        $deger1 .= "'".$front_file_li_height."',";
                                        
                                       $alan1  .= "li_dpi,";
                                        $deger1 .= "'".$front_file_li_dpi."',";
                                        
                                        $alan1  .= "file_link,";
                                        $deger1 .= "'".$front_file."',";
                                      
                                        $alan1  .= "local_link,";
                                        $deger1 .= "'',";
                                      
                                        $alan1  .= "download_local_link,";
                                        $deger1 .= "'',";
                              
                                        $alan1  .= "thumbnail_file_link,";
                                        $deger1 .= "'".$front_thumbnail."',";
                                      
                                        $alan1  .= "uzanti1,";
                                        $deger1 .= "'".$ext1."',";
                                      
                                        $alan1  .= "uzanti2,";
                                        $deger1 .= "'',";
                                          
                                        $alan1  .= "type_qty,";
                                        $deger1 .= "'".$a."',";
                                            
                                        $alan1  .= "file_qty,";
                                        $deger1 .= "'".$qty."',";
                                      
                                        $alan1  .= "file_size,";
                                        $deger1 .= "'".$front_file_size."',";
                                      
                                        $alan1  .= "pms_case,";
                                        $deger1 .= "'".$_front_pms_case."',";
                                      
                                        $alan1  .= "pms_textarea,";
                                        $deger1 .= "'".$front_pms_textarea."',";    
                                        
                                        $alan1 .= "accept";
                                        $deger1 .= "'".$ac."'";
                                        
                                  
                                      
                                        $insert_srg1 = "insert into infogratic_uploadfilelist (".$alan1.") values (".$deger1.")";
                                      
                                        
                                        $mysqli->query($insert_srg1);
                                      
                                            
                                      
                                        $alan2  = "quote_id,";
                                        $deger2 = "'".$quote_id."',";
                                        
                                        $alan2  .= "status,";
                                        $deger2 .= "1,";
                                        
                                        $alan2 .= "order_id2,";
                                        $deger2 .= "'".$inc."',";
                                        
                                        $alan2 .= "waitingforfile,";
                                        $deger2 .= "1,";
                                        
                                        $alan2  .= "li_name,";
                                        $deger2 .= "'".clear_file_name($back_file_li_name)."',";
                                        
                                        $alan2  .= "li_size,";
                                        $deger2 .= "'".$back_file_li_size."',";
                                        
                                        $alan2  .= "li_width,";
                                        $deger2 .= "'".$back_file_li_width."',";
                                        
                                        $alan2  .= "li_height,";
                                        $deger2 .= "'".$back_file_li_height."',";
                                           
                                         $alan2  .= "li_dpi,";
                                        $deger2 .= "'".$back_file_li_dpi."',";
                                        
                                        
                                      
                                        $alan2  .= "file_link,";
                                        $deger2 .= "'".$back_file."',";
                                      
                                        $alan2  .= "local_link,";
                                        $deger2 .= "'',";
                                      
                                        $alan2  .= "download_local_link,";
                                        $deger2 .= "'',";
                                      
                                        $alan2  .= "thumbnail_file_link,";
                                        $deger2 .= "'".$back_thumbnail."',";
                                      
                                        $alan2  .= "uzanti1,";
                                        $deger2 .= "'".$ext2."',";
                                      
                                        $alan2  .= "uzanti2,";
                                        $deger2 .= "'',";
                                      
                                        $alan2  .= "type_qty,";
                                        $deger2 .= "'".$a."',";
                                      
                                        $alan2  .= "file_qty,";
                                        $deger2 .= "'".$qty."',";
                                      
                                        $alan2  .= "file_size,";
                                        $deger2 .= "'".$back_file_size."',";
                                      
                                        $alan2  .= "pms_case,";
                                        $deger2 .= "'".$_back_pms_case."',";
                                      
                                        $alan2  .= "pms_textarea,";
                                        $deger2 .= "'".$back_pms_textarea."',";
                                        
                                        $alan2 .= "accept";
                                        $deger2 .= "'".$ac."'";
                                      
                                      
                                        $insert_srg2 = "insert into infogratic_uploadfilelist (".$alan2.") values (".$deger2.")";
                                        
                                        
                                        $mysqli->query($insert_srg2);
                                        

                                        
                                            $table_html .= "<tr>
                                                                <td>".$a."-1</td>
                                                                <td>  
                                                                      <input type='hidden' class='inp_size' value='".$front_file_size."' />
                                                                      <center><img src='".$front_thumbnail."' style='max-height:120px;max-width:120px' /></center>
                                                                      <br>
                                                                      <a href='".$front_file."' class='btn btn-success' style='width:100%' download>Download File</a>
                                                                      <input type='hidden' class='inp_pms_textarea' value='".$front_pms_textarea."' />      
                                                                      <input type='hidden' class='inp_pms_case' value='".$front_pms_case."' />
                                                                      <a class='btn btn-info' style='display:".$front_software_display.";'>Software Pms Selected</a>
                                                                      <a class='btn btn-info' style='display:".$front_hardware_display.";'>Hardware Pms Selected</a>
                                                                      <textarea style='display:".$front_textarea_display.";;width:100%;height:80px;' disabled>".$front_pms_textarea."</textarea>
                                                   
                                                                </td>
                                                                      
                                                                <td>".$qty."</td>  
                                                            </tr>
                                                            <tr>
                                                                <td>".$a."-2</td>
                                                                <td>
                                                                    <input type='hidden' class='inp_size' value='".$back_file_size."' />
                                                                    <center><img src='".$back_thumbnail."' style='max-height:120px;max-width:120px' /></center>
                                                                      <br>
                                                                      <a href='".$back_file."' class='btn btn-success' style='width:100%' download>Download File</a>
                                                                      <input type='hidden' class='inp_pms_textarea' value='".$back_pms_textarea."' />      
                                                                      <input type='hidden' class='inp_pms_case' value='".$back_pms_case."' />
                                                                      <a class='btn btn-info' style='display:".$back_software_display.";'>Software Pms Selected</a>
                                                                      <a class='btn btn-info' style='display:".$back_hardware_display.";'>Hardware Pms Selected</a>
                                                                      <textarea style='display:".$back_textarea_display.";;width:100%;height:80px;' disabled>".$back_pms_textarea."</textarea>
                                                   
                                                                </td>
                                                                <td>".$qty."</td> 
                                                            </tr>
                                                            ";
                                        
                                      
                                      
                                      
                                        $a++;
                                      
                                      
                                      
                                      
                                     }
                                    
                                    $table_html .= "</tbody></table>";
                                    
                                    
                                    
                                    
                                      $output["table_html"] = $table_html;
                                      $output["stat"] = "ok";
                                  }
                             
                             
                           }
                       
                       
                       
                         
                     }




$output["software_pms"] = 0;

$output["hardware_pms"] = 0;





echo json_encode($output);
} catch (Exception $ex) {
	// jump to this part
	// if an exception occurred

   
}


function clear_file_name($name)
{
    $name = str_replace("'","’",$name);
    $name = str_replace("&","",$name);
    $name = preg_replace('/[^[:ascii:]]/', '', $name);
    
    return $name;
}

?>