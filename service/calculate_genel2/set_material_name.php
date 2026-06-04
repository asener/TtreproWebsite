<?php
      $materiall = "";
        
     
    
    
      if ($materiall == ''){
          $srg1 = "select value from ttrepro_calculate2 where active = 1 and code_str = 'Materiaal' and item_id = ".$num;
         
        
          $materiall = $readConnection->fetchOne($srg1);

        }



       if ($materiall == ''){
          $srg2 = "select value from ttrepro_calculate2 where active = 1 and code_str = 'Model' and item_id = ".$num;
          
         
         
          $materiall = $readConnection->fetchOne($srg2);

        }
      if ($materiall == ''){
        
           $srg3 = "select value from ttrepro_calculate2 where active = 1 and code_str = '".$mat_name."' and item_id = ".$num;
           
            
           $materiall = $readConnection->fetchOne($srg3);


      }





        if ($materiall == '')
        {
           $materiall =  $materiallxxxx;
        } 

       


?>