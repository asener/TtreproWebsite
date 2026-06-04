<?php

header('X-Frame-Options: SAMEORIGIN');


require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  <script src="https://uploadfiles.io/assets/js/widget.js" charset="utf-8"></script>
  <link rel="stylesheet" href="https://uploadfiles.io/assets/css/widget.css" />
</head>

<body>
<div class="form-group">
<label for="exampleInputEmail1">Message</label><textarea class="form-control" rows="10" id="customer_textarea_1" name="customer_textarea_1" style="resize: none;"></textarea>
  <small id="emailHelp" class="form-text text-muted">We'll never share your email, and mesasage with anyone else.</small>
</div>


<div class="form-group">
<input type="button" class="form-control  btn btn-info" value="Add File" id="customer_buton" onclick="customer_add_file1(this)">
</div>
  
<div class="form-group" id="div_customer_1" style="display:none">
                                    <div id="uf-widget">
                                        <form class="dropzone" id="uf-dropzone"></form>
                                    </div>

                                    <script type="text/javascript">
                                    window.uploadfilesSettings = {
                                        user_id: "465469",
                                        auth_key: "f1c31ba5d573ae4882f059c9e1d3f3d8",
                                        max_files: 10, // Max 99
                                        max_file_size: 5000, // Max 50000 (50GB)
                                        show_expiry: false, // Set to true to auto append expiry date form on upload complete
                                        widget_message: "Drop file here or click to upload", // Custom text to show inside upload widget
                                        folder_id: null // Set an ID to upload all files to a specific folder, find folder IDs in your dashboard folder URL
                                        };
                                        /* Optional example for JS callback listener */
                                        var uploadComplete = function(data) {
                                            var result      = JSON.parse(data);
                                            var si      = result.status;
                                            var ti        = result.type;
                                            var di = result.destination;
                                            var oi    = "<?= $_GET["oid"] ?>";  
                                            
                                            var link = "<?= Mage::getBaseUrl() ?>service/setfilelink_customer.php";
                                          
                                                jQuery.post(link,
                                                {
                                                  oi: oi,
                                                  di: di,
                                                  ti: ti
                                                },
                                                function(data, status){
                                                  alert("Data: " + data + "\nStatus: " + status);
                                                });
                                          
                                            
                                          
                                          
                                            console.log(JSON.parse(data));
                                        };
                                    </script>
  
  
  
</div>  
  
<script>
    (function (window) {
        if (window.location !== window.top.location)
            window.top.location = window.location;
    })(this);
  function customer_add_file1(obj)
  {
        obj.style.display = "none";
        document.getElementById("div_customer_1").style.display = "block";
  };
  
  
  
</script>
  
</body>

</html>