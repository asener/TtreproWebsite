<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$delete_srg = "delete from probo_price3";
$writeConnection->query($delete_srg);

$update_srg = "update probo_price set pricecheck = 0";
      $writeConnection->query($update_srg);

?>

<html>
  <head>
    <title>Get Probo Prices Api</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
      p
      {
        width:350px;
        padding:5px;
        margin:5px;
        border:1px solid #ddd;
        float:left;
      }
      progress
      {
        width:180px;
        height:50px;
      }
      progress {
  text-align: center;
}
progress:after {
  content: attr(value)'%';
  position:absolute;
  margin-top:15px;
}
      
      button
      {
        height: 30px;
    margin-top: 10px;
    position: absolute;
    width: 150px;
    margin-left: 10px;
    font-size: 11px !important;
}
      
   
    </style>
  </head>
  <body>
    <h1>Get Probo Prices Api</h1>
      <p>
        <progress id="progress_airtex" value="0" max="100"></progress>
        <button id="button1" class="btn btn-danger" onclick="get_prices('airtex')">Get Airtex Prices</button>
      </p>
    <input type="hidden" id="inp_airtex" value="0" /> 
      <p>
        <progress id="progress_baniervlag" value="0" max="100"></progress>
        <button id="button2" class="btn btn-danger" onclick="get_prices('baniervlag')">Get Baniervlag Prices</button>
        <input type="hidden" id="inp_baniervlag" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_beachflag" value="0" max="100"></progress>
        <button id="button3" class="btn btn-danger" onclick="get_prices('beachflag')">Get Beachflag Prices</button>
        <input type="hidden" id="inp_beachflag" value="0" /> 
      </p>
      <p>
        <progress id="progress_blockout" value="0" max="100"></progress>
        <button id="button4" class="btn btn-danger" onclick="get_prices('blockout')">Get Blockout Prices</button>
        <input type="hidden" id="inp_blockout" value="0" /> 
      </p>
      <p>
        <progress id="progress_bouwhekdoek" value="0" max="100"></progress>
        <button id="button5" class="btn btn-danger" onclick="get_prices('bouwhekdoek')">Get Bouwhekdoek Prices</button>
        <input type="hidden" id="inp_bouwhekdoek" value="0" /> 
      </p>
      <p>
        <progress id="progress_dekostof" value="0" max="100"></progress>
        <button id="button6" class="btn btn-danger" onclick="get_prices('dekostof')">Get Dekostof Prices</button>
        <input type="hidden" id="inp_dekostof" value="0" /> 
      </p>
      <p>
        <progress id="progress_dranghekdoek" value="0" max="100"></progress>
        <button id="button16" class="btn btn-danger" onclick="get_prices('dranghekdoek')">Get Dranghekdoek Prices</button>
        <input type="hidden" id="inp_dranghekdoek" value="0" /> 
      </p>
      <p>
        <progress id="progress_flag" value="0" max="100"></progress>
        <button id="button7" class="btn btn-danger" onclick="get_prices('flag')">Get Flag Prices</button>
        <input type="hidden" id="inp_flag" value="0" /> 
      </p>
      <p>
        <progress id="progress_gevelvlaggen" value="0" max="100"></progress>
        <button id="button8" class="btn btn-danger" onclick="get_prices('gevelvlaggen')">Get Gevelvlaggen Prices</button>
        <input type="hidden" id="inp_gevelvlaggen" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_grondpin" value="0" max="100"></progress>
        <button id="button9" class="btn btn-danger" onclick="get_prices('grondpin')">Get Grondpin Prices</button>
        <input type="hidden" id="inp_grondpin" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_mastvlaggen" value="0" max="100"></progress>
        <button id="button10" class="btn btn-danger" onclick="get_prices('mastvlaggen')">Get Mastvlaggen Prices</button>
        <input type="hidden" id="inp_mastvlaggen" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_rollup" value="0" max="100"></progress>
        <button id="button11" class="btn btn-danger" onclick="get_prices('rollup')">Get Rollup Prices</button>
        <input type="hidden" id="inp_rollup" value="0" /> 
      </p>
      
      <p>
        <progress id="progress_spandoek" value="0" max="100"></progress>
        <button id="button12" class="btn btn-danger" onclick="get_prices('spandoek')">Get Spandoek Prices</button>
        <input type="hidden" id="inp_spandoek" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_speakerdoek" value="0" max="100"></progress>
        <button id="button13" class="btn btn-danger" onclick="get_prices('speakerdoek')">Get Speakerdoek Prices</button>
        <input type="hidden" id="inp_speakerdoek" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_watervoet" value="0" max="100"></progress>
        <button id="button14" class="btn btn-danger" onclick="get_prices('watervoet')">Get Watervoet Prices</button>
        <input type="hidden" id="inp_watervoet" value="0" /> 
      </p>
    
      <p>
        <progress id="progress_frame" value="0" max="100"></progress>
        <button id="button17" class="btn btn-danger" onclick="get_prices('frame')">Get Spandoekframe Prices</button>
        <input type="hidden" id="inp_frame" value="0" /> 
      </p>
    
          <p>
        <progress id="progress_framed" value="0" max="100"></progress>
        <button id="button18" class="btn btn-danger" onclick="get_prices('framed')">Get Spandoekframed Prices</button>
        <input type="hidden" id="inp_framed" value="0" />    
      </p>
    
  <script>
      function get_prices(material)
    {
      document.getElementById("inp_" + material).value = "1";
      document.getElementById("div_files_area").innerHTML = "";
      document.getElementById("progress_" + material).value = "0";
        var rnd = Math.floor(Math.random() * 1000) + 1;
        jQuery.get("https://ttrepro.nl/service/probo/check_" + material + "_prices.php?id=" + rnd, 
                   function(data, status){});
    }
    
    setInterval(get_probo_status, 5000);
    
    function get_probo_status()
    {
        var airtex_value = document.getElementById("progress_airtex").value; 
        var airtex_inp   =   document.getElementById("inp_airtex").value; 
      
        console.log(airtex_value + "---" + airtex_inp);
    
      
        var baniervlag_value = document.getElementById("progress_baniervlag").value; 
        var baniervlag_inp   =   document.getElementById("inp_baniervlag").value; 
      
        var beachflag_value = document.getElementById("progress_beachflag").value; 
        var beachflag_inp   =   document.getElementById("inp_beachflag").value;
        
        var blockout_value = document.getElementById("progress_blockout").value; 
        var blockout_inp   =   document.getElementById("inp_blockout").value;
      
        var bouwhekdoek_value = document.getElementById("progress_bouwhekdoek").value; 
        var bouwhekdoek_inp   =   document.getElementById("inp_bouwhekdoek").value;
      
        var dekostof_value = document.getElementById("progress_dekostof").value; 
        var dekostof_inp   =   document.getElementById("inp_dekostof").value;
        
        var dranghekdoek_value = document.getElementById("progress_dranghekdoek").value; 
        var dranghekdoek_inp   =   document.getElementById("inp_dranghekdoek").value;
      
        var flag_value = document.getElementById("progress_flag").value; 
        var flag_inp   =   document.getElementById("inp_flag").value;
      
        var gevelvlaggen_value = document.getElementById("progress_gevelvlaggen").value; 
        var gevelvlaggen_inp   =   document.getElementById("inp_gevelvlaggen").value;
      
        var grondpin_value = document.getElementById("progress_grondpin").value; 
        var grondpin_inp   =   document.getElementById("inp_grondpin").value;
      
        var mastvlaggen_value = document.getElementById("progress_mastvlaggen").value; 
        var mastvlaggen_inp   =   document.getElementById("inp_mastvlaggen").value;
      
        var rollup_value = document.getElementById("progress_rollup").value; 
        var rollup_inp   =   document.getElementById("inp_rollup").value;
      
        var spandoek_value = document.getElementById("progress_spandoek").value; 
        var spandoek_inp   =   document.getElementById("inp_spandoek").value;
      
        var speakerdoek_value = document.getElementById("progress_speakerdoek").value; 
        var speakerdoek_inp   =   document.getElementById("inp_speakerdoek").value;
      
        var watervoet_value = document.getElementById("progress_watervoet").value; 
        var watervoet_inp   =   document.getElementById("inp_watervoet").value;
      
        var frame_value = document.getElementById("progress_frame").value; 
        var frame_inp   =   document.getElementById("inp_frame").value;
      
        var framed_value = document.getElementById("progress_framed").value; 
        var framed_inp   =   document.getElementById("inp_framed").value;
      
        
        var atrs = [];
        if (airtex_inp == 1 && airtex_value !== 100)
        {
            atrs.push("airtex");
        }
        if (baniervlag_inp == 1 && baniervlag_value !== 100)
        {
            atrs.push("baniervlag");
        }
        if (beachflag_inp == 1 && beachflag_value !== 100)
        {
            atrs.push("beachflag");
        }
        if (blockout_inp == 1 && blockout_value !== 100)
        {
            atrs.push("blockout");
        }
        if (bouwhekdoek_inp == 1 && bouwhekdoek_value !== 100)
        {
            atrs.push("bouwhekdoek");
        }
        if (dekostof_inp == 1 && dekostof_value !== 100)
        {
            atrs.push("dekostof");
        }
        if (dranghekdoek_inp == 1 && dranghekdoek_value !== 100)
        {
            atrs.push("dranghekdoek");
        }
        if (flag_inp == 1 && flag_value !== 100)
        {
            atrs.push("flag");
        }
      
        if (gevelvlaggen_inp == 1 && gevelvlaggen_value !== 100)
        {
            atrs.push("gevelvlaggen");
        }
        if (grondpin_inp == 1 && grondpin_value !== 100)
        {
            atrs.push("grondpin");
        }
        if (mastvlaggen_inp == 1 && mastvlaggen_value !== 100)
        {
            atrs.push("mastvlaggen");
        }
        if (rollup_inp == 1 && rollup_value !== 100)
        {
            atrs.push("rollup");
        }
        if (spandoek_inp == 1 && spandoek_value !== 100)
        {
            atrs.push("spandoek");
        }
        if (speakerdoek_inp == 1 && speakerdoek_value !== 100)
        {
            atrs.push("speakerdoek");
        }
        if (watervoet_inp == 1 && watervoet_value !== 100)
        {
            atrs.push("watervoet");
        }
        if (frame_inp == 1 && frame_value !== 100)
        {
            atrs.push("frame");
        }
          if (framed_inp == 1 && framed_value !== 100)
        {
            atrs.push("framed");
        }
      
        var atrs_json = JSON.stringify(atrs);
        console.log(atrs_json);
      
      if (atrs.length > 0)
      {
           var rnd = Math.floor(Math.random() * 1000) + 1;
            var link = "https://ttrepro.nl/matrixprice/index/getprobostatus?id=" + rnd;

            jQuery.post(link,
            {
              atrs: atrs_json
            },
            function(data, status){
              console.log(data);
                if (data)
                {
                    var json = JSON.parse(data);
                    for (var i = 0;i < json.length;i++)
                    {
                        var material = json[i].material;
                        var total = parseInt(json[i].total);
                        var processed = parseInt(json[i].processed);
                      
                        var rate = processed / total * 100;
                        if (rate > 100)
                        {
                            rate = 100;
                        }
                      rate = rate.toFixed(2);
                           if (material == "roll-up-banner")
                            {
                              material = "rollup";
                            }
                            if (document.getElementById("progress_" + material))
                            {
                              document.getElementById("progress_" + material).value = rate;
                            }
                }
                }
            });
      }
      
       
      

    }
    
    function create_xls()
    {
      document.getElementById("div_files_area").innerHTML = "";
      
                        var rnd = Math.floor(Math.random() * 1000) + 1;
        jQuery.get("https://ttrepro.nl/service/probo/create_xls.php?id=" + rnd, function(data, status){
            if (data)
            { 
                var json = JSON.parse(data);
                var file1 = json.file1;
                var file2 = json.file2;
                var file3 = json.file3;
                
                document.getElementById("div_files_area").innerHTML = "<a class='btn btn-success' href='https://ttrepro.nl/service/probo/"  + file1  + "' download='" + file1 + "'>Download file1</a>&nbsp;<a  class='btn btn-success' href='https://ttrepro.nl/service/probo/"  + file2  + "'  download='" + file2 + "'>Download file2</a>&nbsp;<a  class='btn btn-success' href='https://ttrepro.nl/service/probo/"  + file3  + "'  download='" + file3 + "'>Download file3</a>";
                   
            }});
    }
    
  </script>
    
    <div class="col col-lg-12 col-xl-12" >
      <div style="float:left;width:200px;height:50px">
        <button class="btn btn-info" onclick="create_xls()">Create xlsx files</button>
      </div>
      <div id="div_files_area">
        
      </div>
    </div>
    
    
    
  </body>
</html>