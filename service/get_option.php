<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();    

    $quote_id = $_POST["qid"];
    
    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
    
    $yasak_srg = "select TRIM(upper(word)) from infogratic_unwantedwords";
    $yasak = $readConnection->fetchCol($yasak_srg);

    $option_srg = "SELECT product_options FROM sales_flat_order_item WHERE quote_item_id = ".$quote_id;
    $options = $readConnection->fetchOne($option_srg); 
    
    $options = unserialize($options);
    $options = $options["options"];

    $product_type_srg = "SELECT product_type FROM sales_flat_order_item WHERE quote_item_id = ".$quote_id;
    $product_type     = $readConnection->fetchOne($product_type_srg);

  $option_idler = [];

    foreach ($options as $opt)
  {
      $label =  $opt["label"];
      if ($label == 'Options'){
        $option_idler = explode(",",$opt["value"]);
      }
  }

$leverdatum = "";
  foreach ($options as $opt){
           $opt_label = $opt["label"];
           $opt_value = $opt["value"];
        
        if ($opt_label == 'leverdatum'){
            $leverdatum = $opt_value;
        }
   
    
  }


    $options_str = "";

    foreach ($options as $opt)
    {
          $label = $opt["label"];
          $value = $opt["value"];
          $option_id = $opt["option_id"];
      
          $value2 = strlen($opt["value"]);
            
          $label2 = trim(strtoupper($label));
      
              if (!in_array($label2,$yasak))
              {
                  Mage::log("|".$label."| yasaklı degil",null,"yasak2.txt");
                    if ($value2 > 0 && $value !== '0'){
                     $izin =  izinli_mi($option_id,$product_type,$option_idler);

                      if ($izin == 'yes'){
                        $options_str .= $label." : ".$value.",";
                      }

                    }
            }  
      
    }    
//$options_str .= "leverdatum : ".$leverdatum;
echo $options_str;
    

   // var_dump($options);


function izinli_mi($option_id,$product_type,$option_id_ler)
{
  $snc = "";
  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  
  $sort_srg = "select sort_order from catalog_product_option where option_id  = ".$option_id;
  $sort = (int)$readConnection->fetchOne($sort_srg);
  
  if ($sort < 1000){
      $snc = 'yes';
  }
  else{
               if ($product_type == 'spandoekframe'){
                  $snc = 'yes';
                }
            else{

       
                if (count($option_id_ler) > 0){
                    if (in_array($option_id,$option_id_ler)){
                         $snc = 'yes';
                      }

            }
      



                if ($option_id_ler == ''){
                   $snc =  'yes';
                }
            }
  }
      return  $snc; 
  
}
  

?>