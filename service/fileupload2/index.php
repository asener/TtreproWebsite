<?php
  include("../connection.php");
  include("../fetch.php");
  $qid  = $_GET["qid"];
  $site = "snellermedia";

  $c = fetchOne($mysqli,"select ifnull(customer_id,0) from quote where entity_id = (select quote_id from quote_item where item_id = ".$qid.")");
  $qty = (int)fetchOne($mysqli," select qty from quote_item where item_id = ".$qid);
  $doubleside_count = (int)fetchOne($mysqli,"SELECT COUNT(id) from alisener_quote WHERE quote_item_id = ".$qid." AND upper(atr_val) LIKE '%DUBBELZIJDIG%'");


  

?>

<html>
  <head>
     <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="js/js.js"></script>
    <link rel="stylesheet" href="https://rawgit.com/enyo/dropzone/master/dist/dropzone.css">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="get_table_data(<?= $qid ?>)" style="background-color:#5cb85c;    padding: 5px 10px;" id="">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="position:absolute">File Upload</h4>
      </div>
    <?php
      $translate_1 = "Pms";
      $translate_2 = "Software Pms";
      $translate_3 = "Hardware Pms";
      $software_pms_price = 15;
      $hardware_pms_price = 25;
    
    
      
    ?>
    <div id="div_images" style="display:none"><?= json_encode($images) ?></div>

    <input type="hidden" id="active_pms" />
    <input type="hidden" id="active_case" value="0" />
    <input type="hidden" id="translate_1" value="<?= $translate_1 ?>" />
    <input type="hidden" id="translate_2" value="<?= $translate_2 ?>" />
    <input type="hidden" id="translate_3" value="<?= $translate_3 ?>" />
    
    
    <input type="hidden" id="inp_qid" value="<?= $qid ?>" />
    <input type="hidden" id="inp_c" value="<?= $c ?>"/>
    <input type="hidden" id="inp_qty" value="<?= $qty ?>"/>
    <input type="hidden" id="inp_doubleside_count" value="<?= $doubleside_count ?>"/>
    
    <div id="myModal5" class="modal5">
  
  <!-- Modal content -->
  <div class="modal-content5">
    <span class="close5">&times;</span>
    <div class="modal5_header" style="border-bottom: 1px solid #ccc;height:60px">
      <h1 style="float:left">Pms Control</h1><a class="btn btn-success" id="a_select" style="float:left;margin-left:60px"></a>
    </div>
    <div style="width:100%;">
        <div style="width:190px;height:300px;margin-top:10px;float:left">
            <a class="btn btn-info btn-size" onclick="set_software()" id="a_software">Software Pms Control<br><span>(<?= $software_pms_price ?>&euro;)</span></a>
            <a class="btn btn-danger btn-size" onclick="set_hardware()" id="a_hardware">Hardware Pms Control<br><span>(<?= $hardware_pms_price ?>&euro;)</span></a>
        </div>
        <div style="width:380px;float:left;height:300px">
            <textarea style="width:380px;height:250px;margin-top:10px" id="modal_textarea"></textarea>
            <a class="btn btn-success" style="float:right;margin-top:10px" onclick="update_pms(this)">Update</a>
      </div>
      
    </div>
  
  
  </div>

</div>
    
    <script>
  var mkDZ;


</script>
 <input type="hidden" id="inp_img" />

<?php
  function Search($search, $string){ 
    $position = strpos($string, $search, 5);   
    if ($position == true){ 
        return "1"; 
    } 
    else{ 
        return "0"; 
    } 
}
   

?>

    
    <input type="hidden" id="inp_order_idd" value="" />

<input type="hidden" id="tar" value="<?php echo date("Y_m_d_H_i_s") ?>" />




        <div class="block-upload">
  
            <div class="left-area">
                <span class="uploader-description-text">Sleep jouw bestand(en) hierheen of klik op de knop om&nbsp;bestanden te&nbsp;uploaden.</span>
                <span data-info-id="upload_help" data-action="info" class="clickable icon-info">&nbsp;</span>
            </div>
            <div class="right-area">
                  
                    <button class="btn btn-success" onclick="document.getElementById('dropzone_form').getElementsByTagName('form').item(0).click();" 
                            style="float:left;margin-left:-50px">Upload File</button>
             
                

              
                <span>Bestanden toegewezen:</span>
                <span class="amount-holder">
                    <span id="step-amount">0</span>/<span id="total_amount"><?= $qty ?></span>
                </span>
            </div>
    </div>
                 <script src="js/dropzone.js"></script>
          
          
          
          
          
          

          
          <div id="div_result" style="display:none"></div>
          <div style="background-color:transparent;position:absolute" id="drop_layer" ondragover="drag_over()"></div>
          
          
                <div id="dropzone_form" style="float:left" ondrop="show_layer()">
                    <form action="https://upandconverts.com/code/fileupload.php?<?= "site=".$site."&c=".$c ?>" class="dropzone"></form>
                </div>
      

          
          
          
          
          <div id="double_side_div" style="width:0px;display:none;float:right;background-color:transparent;padding:10px;border-left:1px solid #ddd;border-bottom:1px solid #ddd" >
            <table class="table" id="table_double_side">
                <thead>
                    <tr>
                        <th></th>
                        <th>Voorkant</th>
                        <th>Achterkant</th>
                        <th>Aantal</th>
                    </tr>
                </thead> 
                <tbody>
              
              </tbody>
            </table>      
       
           <button class="btn btn-success" style="display:block;width:100%" onclick="add_line()">Add File</button> 
            
          </div>
 
          
          
          
          
      
<div class="w3-light-grey" style="display:none">
  <div class="w3-container w3-red w3-center" style="width:0%" id="div_progress">0.0%</div>
</div>
          
          <style>
          
            .dz-progress{
              display:none !important;
            }
            .dropzone .dz-preview .dz-details .dz-filename {
                /* overflow: hidden; */
                text-overflow: none !important;

            }
          </style>
          
          
           <script>
             
        
        </script>
          
          <input type="hidden" id="file_name" />
          <input type="hidden" id="file_type" />
          
        </div>
        <div class="modal-footer">
            <div class="file-types-box">
                <h6>Wij ondersteunen de volgende bestandsformaten:</h6>
                <ul class="file-types"><li>.AI</li><li>.EPS</li><li>.JPG</li><li>.PDF</li><li>.PNG</li></ul>
            </div>
          
            <button class='btn btn-success' style="position: absolute;right: 30px;margin-top: -60px;width: 120px;" id="btn_finish" type="button" onclick="get_table_data(<?= $qid ?>)">Finish</button>
        </div>
      </div>
    </div>
  </div>

</div>
  </body>
</html>

