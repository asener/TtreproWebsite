<?php

include("../connection.php");
include("../fetch.php");

$quote_id = $_POST["qid"];
$images  = $_POST["im"];  

$delete_srg = "delete from  infogratic_uploadfilelist where quote_id = ".$quote_id;
$mysqli->query($delete_srg);

$quote_qty = (int)fetchOne($mysqli,"select qty from quote_item WHERE item_id = ".$quote_id);

$total_qty = 0;
$output = [];
        
$images_array = json_decode($images,true);
$column_count = (int)array_map("count", $images_array)[0];
        
if ($column_count == 6){
  foreach ($images_array as $img)
    {
      $file_location = $img[0];
      $thumbnail_file_location  = $img[1];
      $qty  = (int)$img[3];
      $total_qty += $qty;
    }
      if ($total_qty > $quote_qty)
      {
         //image sayıları daha buyuk
         $output["stat"] = "fail";
         $output["msg"] = "Image quantities higher than cart quantity.Total quantity must be ".$quote_qty;
      }
      if ($total_qty < $quote_qty)
      {
         //image sayiları daha kucuk
         $output["stat"] = "fail";
         $output["msg"] = "Image quantities lower than cart quantity.Total quantity must be ".$quote_qty;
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
                                  $file_location = $ima[0];
                                  $thumbnail_file_location  = $ima[1];
                                  $file_size = $ima[2];
                                  $qty  = (int)$ima[3];
                                
                                  $pms_textarea = $ima[4];
                                  $pms_case = $ima[5];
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
                                
                                    $alan .= "pms_case";
                                    $deger .= "'".$_pms_case."'";
                                    
                                    $insert_srg = "insert into infogratic_uploadfilelist (".$alan.") values (".$deger.")";
                                file_put_contents("2000.txt",$insert_srg);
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
                                                        <a href='".$file_location."' class='btn btn success' download>Download File</a>
                                                        <input type='hidden' class='inp_pms_textarea' value='".$pms_textarea."' />
                                                        <input type='hidden' class='inp_pms_case' value='".$pms_case."' />
                                                        <a class='btn btn-info' style='display:".$software_display.";'>Software Pms Selected</a>
                                                        <a class='btn btn-info' style='display:".$hardware_display.";'>Hardware Pms Selected</a>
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
                     if ($column_count == 11)
                     {
                            foreach ($images_array as $img)
                            {
                              $qty  = (int)$img[10];
                              $total_qty += $qty;
                            } 
                            $err = 0;
                            
                           foreach ($images_array as $img)
                            {
                              $front_thumbnail    = $img[0];
                              $front_file         = $img[1];
                              $front_file_size    = $img[2]; 
                             
                             
                             
                              $back_thumbnail     = $img[3];
                              $back_file          = $img[4];
                              $back_file_size     = $img[5];
                             
                             
                              $front_pms_textarea = $img[6];
                              $front_pms_case     = $img[7];
                                
                              $back_pms_textarea  = $img[8];
                              $back_pms_case      = $img[9];
                             
                             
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
                             
                             
                              $qty                = $img[10];
                              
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
                                    $output["msg"] = "Image quantities higher than cart quantity.Total quantity must be ".$quote_qty;

                                  }
                                  if ($total_qty < $quote_qty){
                                    //image sayiları daha kucuk
                                    $output["stat"] = "fail";
                                    $output["msg"] = "Image quantities lower than cart quantity.Total quantity must be ".$quote_qty;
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
                                     $linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');
                                    
                                    foreach ($images_array as $ima)
                                    {
                                         $front_thumbnail = $ima[0];
                                         $front_file = $ima[1];
                                        
                                         $front_file_size = $ima[2];
                                      
                                      
                                         $back_thumbnail = $ima[3];
                                         $back_file = $ima[4];
                                        
                                         $back_file_size = $ima[5];
                                      
                                        $front_pms_textarea = $ima[6];
                                        $front_pms_case     = $ima[7];

                                        $back_pms_textarea  = $ima[8];
                                        $back_pms_case      = $ima[9];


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
                                        
                                      
                                      
                                      
                                      
                                      
                                      
                                         $qty = $ima[10];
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
                                      
                                        $alan1  .= "pms_textarea";
                                        $deger1 .= "'".$front_pms_textarea."'";    
                                        
                                  
                                      
                                        $insert_srg1 = "insert into infogratic_uploadfilelist (".$alan1.") values (".$deger1.")";
                                        $mysqli->query($insert_srg1);
                                      
                                      
                                        $alan2  = "quote_id,";
                                        $deger2 = "'".$quote_id."',";
                                      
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
                                      
                                        $alan2  .= "pms_textarea";
                                        $deger2 .= "'".$back_pms_textarea."'";
                                      
                                      
                                        $insert_srg2 = "insert into infogratic_uploadfilelist (".$alan2.") values (".$deger2.")";
                                        $mysqli->query($insert_srg2);
                                        

                                        $writeConnection->query($insert_srg2,$bind2);
                                            $table_html .= "<tr>
                                                                <td>".$a."-1</td>
                                                                <td>  
                                                                      <input type='hidden' class='inp_size' value='".$front_file_size."' />
                                                                      <center><img src='".$front_thumbnail."' style='max-height:120px;max-width:120px' /></center>
                                                                      <br>
                                                                      <a href='".$front_file."' class='btn btn success' download>Download File</a>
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
                                                                      <a href='".$back_file."' class='btn btn success' download>Download File</a>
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

echo json_encode($output);

?>