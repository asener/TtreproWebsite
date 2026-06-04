<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');



get_jsonlevel(8,"banner-610","blockout",$readConnection,$writeConnection);

function get_parent_json($id,$readConnection)
{
    
      
      $srg = "select * from probo_hie where id = ".$id." and son = 0";
      $result = $readConnection->fetchAll($srg);
  
      
  
      foreach ($result as $res)
      {
            var_dump($res); 
        
            $codee = $res["codee"];
            $valuee = $res["valuee"];
            $parent_id = $res["parent_id"];
          
        
            if ($valuee)
            {
                $insert_srg = "insert into probo_sira (codee,valuee) values ('".$codee."','".$valuee."')";
                 
              
              //$writeConnection->query($insert_srg);
            }
            else
            {
                $insert_srg = "insert into probo_sira (codee) values ('".$codee."')";
              
                
                //$writeConnection->query($insert_srg);
            }
         
        echo $insert_srg."<br>";
        	$resource = Mage::getSingleton('core/resource');

	$writeConnection = $resource->getConnection('core_write');
        
        $writeConnection->query($insert_srg);
            $parents = explode(",",$parent_id);
            foreach ($parents as $parent)
            {
                 if ($parent > 0)
                {
                      get_parent_json($parent,$readConnection);
                      
                }
            }
            
           
            
      }
  
      
  
}




function get_jsonlevel($level,$code,$productname,$readConnection,$writeConnection)
{
      //$delete_srg = "delete from probo_hie where level = ".($level + 1)." and product_name = '".$productname."'";
      //$writeConnection->query($delete_srg);  
      
      $srg = "select * from probo_hie where level = ".$level." and processed = 0 and son = 0 and product_name = '".$productname."' limit 1000";
      $result = $readConnection->fetchAll($srg);
  

  
      foreach ($result as $res)
      {
        
          $curl = curl_init();
        
          $json = '{
        "products": [	
                {"code": "'.$code.'",

        "options": [';
        
        
          $codee  = $res["codee"];
          $value = $res["valuee"];
          $id    = $res["id"];
          $parent_id = $res["parent_id"];
    
        
          $parents = explode(",",$parent_id);
          $delete_srg = "delete from probo_sira";
          $writeConnection->query($delete_srg);
          
          foreach ($parents as $parent)
          {    get_parent_json($parent,$readConnection);
           
          }
            
        
          $srg1 = "select * from probo_sira  order by id desc"; 
          $result1 = $readConnection->fetchAll($srg1);
        
          if (count($result1) > 0)
          {
              foreach ($result1 as $res1)
              {
                  $code3  = $res1["codee"];
                  $value3 = $res1["valuee"];
                
                  $json .= '{"code":"'.$code3.'"';
                  if ($value3)
                  {
                       $json .= ',"value":"'.$value3.'"},';
                  }
                  else
                  {
                       $json .=  '},';
                  }
                  
              }
          }
          
          
          
          $json .= '{"code":"'.$codee.'"';
          if ($value)
          {
               $json .= ',"value":"'.$value.'"},';
          }
          else
          {
               $json .=  '},';
          }
                $json .= ']}]}';
  $json = str_replace(",]","]",$json);
         echo $json."<br>";
               
        

 

 

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.proboprints.com/products/configure",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $json,
          CURLOPT_HTTPHEADER => array(
            "Authorization: Basic ZDkzZGZiZTFmNmYwNGRlZTg1OGRjOGNhMWQ4MDNjZDg6MzU4YzFBOGIwMzE1NGIyNEFkRGMxZDBkMGUwNTI2OTM=",
            "Content-Type: application/json"
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        echo $response;
   
      
        
        $array = json_decode($response,true);


        $available_options = $array["products"][0]["available_options"];

        $son = 0;  
        if (array_key_exists("prices_total",$array["products"][0]))
        {
        $son = 1;
        }
      
 
 
        
        
        echo "son------".$son."<br><br>";

        if ($son == 1)
        {
          $update_srg = "update probo_hie set son = 1 where id = ".$id;
          $writeConnection->query($update_srg);
          
              $update_srg = "update probo_hie set processed = 1 where id = ".$id;
              $writeConnection->query($update_srg);
        }
        
        
        foreach ($available_options as $available_option)
        {
          $children = $available_option["children"];

          foreach ($children as $child)
          {
            $codee = $child["code"];
            $default_value = $child["default_value"];
            $name          =  $child["name"];
            
            $alan = "product_name,";
            $deger = "'".$productname."',";
            
            $alan .= "codee,";
            $deger .= "'".$codee."',";
            
            if ($default_value)
            {
                $alan .= "valuee,";
                $deger .= "'".$default_value."',";
            }
            
              $alan .= "name,";
                $deger .= "'".$name."',";
            
            
            
                $alan .= "level,";
                $deger .= "'".($level + 1)."',";
            
                $alan .= "parent_id,";
                $deger .= "'".$id."',";
            
                 $alan .= "processed2,";
                $deger .= "0,";
                
                 $alan .= "son";
                $deger .= "'".$son."'";
            
            if ($son == 0){
                $insert_srg = "insert into probo_hie (".$alan.") values (".$deger.")";
                echo $insert_srg."<br><br>";
                $writeConnection->query($insert_srg);
              
              $update_srg = "update probo_hie set processed = 1 where id = ".$id;
              $writeConnection->query($update_srg);
            }
        
            
          }


        }
        
        
        
      }
       




        $selected_options  = $array["products"][0]["selected_options"];
        foreach ($selected_options as $selected_option)
        {
            $code = $child["code"];
            $value = $child["value"];

            echo "Selected : ".$code." and value : ".$value."<br>";
        }
}











?>