<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

require_once("../../vendor/autoload.php");




$pdf = new \Jurosh\PDFMerge\PDFMerger;




$srg = "SELECT increment_id FROM sales_flat_creditmemo_grid WHERE sended = 0 ORDER BY increment_id asc";
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$result = $readConnection->fetchCol($srg);



if (count($result > 0))
    {
      $first = $readConnection->fetchOne("select increment_id FROM sales_flat_creditmemo_grid WHERE sended = 0 order by increment_id asc limit 1");
      $last =$readConnection->fetchOne("select increment_id FROM sales_flat_creditmemo_grid WHERE sended = 0 order by increment_id desc limit 1");

      
      foreach ($result as $res)
      {
          $pdffile = Mage::getBaseDir()."/media/pdf/creditfactuur_".$res.".pdf";
  
           if (file_exists($pdffile)){
             echo $pdffile."<br>";
             
             $pdf->addPDF($pdffile, 'all');
             $update_srg = "update sales_flat_creditmemo_grid set sended = 1 where increment_id = '".$res."'";
             $writeConnection->query($update_srg);
           
           
           } 
      }
  
      $invoice_backup = Mage::getBaseDir()."/media/invoice_backup/allcreditfactuur_".$first."_".$last.".pdf";
      $pdf->merge('file', $invoice_backup);
  
   

        
      $subject = "Ttrepro all credit invoices from ".$first." to ".$last;
    
      $link = Mage::getBaseUrl()."media/invoice_backup/allcreditfactuur_".$first."_".$last.".pdf";
  
      $mailBody = "<a href='".$link."' target='_blank' download>Click here to download  all credit invoices</a>";
       //send_mail($recipients,$subject,$mailBody);
  echo "send mail";
  $name = "Ali Sener from IT Department";
               $model = Mage::getModel("emailsend/infograticemailsend");
        $model->setEmail("asener1980@gmail.com");
        $model->setMailbody($mailBody);
        $model->setSubject($subject);
        $model->setIncrementId(''); 
        $model->setPdfPath($invoice_backup); 
        $model->setFilePath('');
        $model->setStat(1);
        $model->setType(7);
        $model->setTar(now());
        $snc = $model->save();
    
        $snc_id = $snc->id;
        $writeConnection->query("update infogratic_emailsend set storeid = 1 where id = ".$snc_id);
  
  
        $model = Mage::getModel("emailsend/infograticemailsend");
        $model->setEmail("administratie@ttrepro.nl");
        $model->setMailbody($mailBody);
        $model->setSubject($subject);
        $model->setIncrementId(''); 
        $model->setPdfPath($invoice_backup); 
        $model->setFilePath('');
        $model->setStat(1);
        $model->setType(7);
        $model->setTar(now());
        $snc = $model->save();
    
        $snc_id = $snc->id;
        $writeConnection->query("update infogratic_emailsend set storeid = 1 where id = ".$snc_id);
    }





?>