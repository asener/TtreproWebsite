<?php
  include("connection.php");
  include("fetch.php");

  
	$params = $_POST;	


	$methodname = $_POST["m"];
    $methodname = preg_replace("/[^a-z0-9]/", "", $methodname);
	
	$srg = "SELECT * FROM productionprocess_methods WHERE methodname = '".$methodname."'";
	file_put_contents("met.txt",$srg.PHP_EOL,FILE_APPEND);

	$result = fetchAll($mysqli,$srg);

file_put_contents("met.txt",json_encode($result).PHP_EOL,FILE_APPEND);


	if (count($result) == 0)
	{
		$arr = [];
		$arr["status"] = "fail";
		$arr["msg"] = "method name is wrong";
		 echo json_encode($arr);
	
	}
	else
	{
    
		$type       = $result[0]["type"];
        $methodlink = $result[0]["methodlink"];
        $ara = strpos($methodlink,"http");
        
        
        if ($ara !== false)
        {
           
        }
        else
        {
            
           $methodlink = "https://fileapi.ttrepro.nl/".$result[0]["methodlink"]; 
        }
		

		
		$username = "asener1980@gmail.com";
		$password = "Ali27952795";
		
     
		$post_array = [];
		foreach($params as $key => $val) {
		  if ($key !== "m")
		  {
			  $post_array[] = $key."=".$val;
		  }
		}
    
     
    
		$post_str = implode("&",$post_array);

		$post_data = "username=".$username."&password=".$password;
		if (strlen($post_str) > 0)
		{
			$post_data .= "&".$post_str ;
		}
    
    file_put_contents("met.txt", $methodlink.PHP_EOL,FILE_APPEND);
    file_put_contents("met.txt", $post_data.PHP_EOL,FILE_APPEND);
    
        
        /*if ($methodname == "legen")
        {
            $link = "https://ttrepro.nl/clearcart.php";
            post_data($link,"p=1");
        }
        else
        {*/
            $result = trim(post_data($methodlink,$post_data));
        //}
        
        
	    file_put_contents("met.txt", $result.PHP_EOL,FILE_APPEND);	
    
	  echo $result;
		
	}



?>
