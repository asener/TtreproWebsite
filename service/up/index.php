<!DOCTYPE HTML>
<html lang="en">
<!-- Bootstrap styles -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!-- Generic page styles -->
<link rel="stylesheet" href="css/style.css">
<!-- blueimp Gallery styles -->
<!-- CSS to style the file input field as button and adjust the Bootstrap progress bars -->
<link rel="stylesheet" href="css/jquery.fileupload.css">
<link rel="stylesheet" href="css/jquery.fileupload-ui.css">
<!-- CSS adjustments for browsers with JavaScript disabled -->
<noscript><link rel="stylesheet" href="css/jquery.fileupload-noscript.css"></noscript>
<noscript><link rel="stylesheet" href="css/jquery.fileupload-ui-noscript.css"></noscript>
</head>
<body>
    <?php
            $server_path = $_SERVER["DOCUMENT_ROOT"];
            require_once($server_path.'/app/Mage.php'); //Path to Magento
            umask(0);
            Mage::app();

    ?>

<div class="container">
    <form id="fileupload" action="" method="POST" enctype="multipart/form-data">
        <!-- Redirect browsers with JavaScript disabled to the origin page -->
        <noscript><input type="hidden" name="redirect" value="https://blueimp.github.io/jQuery-File-Upload/"></noscript>
        <!-- The fileupload-buttonbar contains buttons to add/delete files and start/cancel the upload -->
        <div class="row fileupload-buttonbar">
            <div class="col-lg-7">
                <!-- The fileinput-button span is used to style the file input field as button -->
                <span class="btn btn-success fileinput-button">
                    <i class="glyphicon glyphicon-plus"></i>
                    <span>Add files...</span>
                    <input type="file" name="files[]" multiple>
                </span>
                <span class="fileupload-process"></span>
            
            <?php 
                if ($_GET['sip'] > 0)
                {
                    echo '<a onclick="back_to_order()" style="float: right;cursor: pointer;" class="btn btn-success">Back to Order</a>';    
                }
                
            ?>

            </div>
            <!-- The global progress state -->
            <div class="col-lg-5 fileupload-progress fade">
                <!-- The global progress bar -->
                <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-success" style="width:0%;"></div>
                </div>
                <!-- The extended global progress state -->
                <div class="progress-extended">&nbsp;</div>
            </div>

        </div>
        <!-- The table listing the files available for upload/download -->
        <table role="presentation" class="table table-striped" id="tbl_1" style="display: none"><tbody class="files"></tbody></table>
    </form>
    <br>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">Upload Notes</h3>
        </div>
        <div class="panel-body">
            <ul>
                <li>The maximum file size for uploads in  is <strong>50 MB</strong></li>
                <li>Only files (<strong>JPG, GIF, PNG, PDF, AI</strong>) are allowed in this demo (by default there is no file type restriction).</li>
                </ul>
        </div>
    </div>
</div>
<!-- The blueimp Gallery widget -->

<!-- The template to display files available for upload -->
<script id="template-upload" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <tr class="template-upload fade">
        <td>
            <span class="preview"></span>
        </td>
        <td>
            <p class="name">{%=file.name%}</p>
            <strong class="error text-danger"></strong>
        </td>
        <td>
            <p class="size">Processing...</p>
            <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="progress-bar progress-bar-success" style="width:0%;"></div></div>
        </td>
        <td>
            {% if (!i && !o.options.autoUpload) { %}
                <button class="btn btn-primary start" disabled>
                    <i class="glyphicon glyphicon-upload"></i>
                    <span>Start</span>
                </button>
            {% } %}
            {% if (!i) { %}
                <button class="btn btn-warning cancel">
                    <i class="glyphicon glyphicon-ban-circle"></i>
                    <span>Cancel</span>
                </button>
            {% } %}
        </td>
    </tr>
{% } %}
</script>
<!-- The template to display files available for download -->
<div id="div_aa" style="display: none"><?php   

            

            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');

            $qid = $_GET["qid"];
            $sip = $_GET["sip"];
            $link_replace =  Mage::getBaseUrl()."media/order_upload/".$sip."/".$qid."/";

            $select_srg = "select replace(file_link,'$link_replace','') from infogratic_uploadfilelist where order_id = ".$sip." and quote_id = ".$qid;

            
            $result =  $readConnection->fetchCol($select_srg);
            $result_arr = implode(",",$result);
            echo $result_arr;





    ?></div>
<script id="template-download" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <tr class="template-download fade">
        <td>
            <span class="preview">
                {% if (file.thumbnailUrl) { %}
                    <a href="{%=file.url%}" title="{%=file.name%}" download="{%=file.name%}" data-gallery><img src="{%=file.thumbnailUrl%}"></a>
                {% } %}
            </span>
        </td>
        <td>
            <p class="name">
                {% if (file.url) { %}
                    <a href="{%=file.url%}" title="{%=file.name%}" download="{%=file.name%}" {%=file.thumbnailUrl?'data-gallery':''%}>{%=file.name%}</a>
                {% } else { %}
                    <span>{%=file.name%}</span>
                {% } %}
            </p>
            {% if (file.error) { %}
                <div><span class="label label-danger">Error</span> {%=file.error%}</div>
            {% } %}
        </td>
        <td>
            <span class="size">{%=o.formatFileSize(file.size)%}</span>
        </td>
        <td>
            {% if (file.deleteUrl) { %}
                <button class="btn btn-danger delete" data-type="{%=file.deleteType%}" onclick="delete_file('{%=file.name%}')">
                    <i class="glyphicon glyphicon-trash"></i>
                    <span>Delete</span>
                </button>
            {% } else { %}
                <button class="btn btn-warning cancel">
                    <i class="glyphicon glyphicon-ban-circle"></i>
                    <span>Cancel</span>
                </button>
            {% } %}
        </td>
    </tr>
{% } %}

</script>


<script>
    function table_fix(){
        var pictures = document.getElementById("div_aa").innerHTML.split(",");
        console.log(pictures);

        var table_tr = document.getElementById("tbl_1").getElementsByTagName("tr");
        for (var i = 0;i < table_tr.length;i++){
           


            var name_str = table_tr[i].getElementsByClassName("name")[0].getElementsByTagName("a")[0].innerHTML;
            if (pictures.indexOf(name_str) == -1){
                table_tr[i].style.display = "none";
            }

            if (name_str.indexOf(".pdf") !== -1){
                var name_str2 = name_str.replace(".pdf",".png");

                var thumbnail_src = "<?= Mage::getBaseUrl() ?>media/order_upload/<?= $_GET['sip'] ?>/<?= $_GET['qid'] ?>/thumbnail/" + name_str2;    
                var html2 = `<span class="preview">
                                <a href="<?= Mage::getBaseUrl() ?>/media/order_upload/<?= $_GET['sip'] ?>/<?= $_GET['qid'] ?>/` + name_str + `" title="` + name_str + `" download="` + name_str + `" data-gallery=""><img width="100" src="` + thumbnail_src + `"></a>
                            </span>`;


                table_tr[i].getElementsByTagName("td")[0].innerHTML = html2;
            }





        }
        document.getElementById("tbl_1").style.display = "block";
    }
    setTimeout(
       table_fix,1000);
    function delete_file(file_name) {
        var sip = '<?= $_GET["sip"] ?>';
        var qid = '<?= $_GET["qid"] ?>';

        var link = "<?= Mage::getBaseUrl() ?>service/up/server/php/deletefile.php";

        $.post(link,
          {
            sip: sip,
            qid: qid,
            filename: file_name
          },
          function(data, status){
            //alert("Data: " + data + "\nStatus: " + status);
          });




    }

function back_to_order()
{
    var sip = '<?= $_GET["sip"] ?>';
    var link = "<?= Mage::getBaseUrl() ?>sales/order/view/order_id/" + sip +"/";
    top.window.location.href= link;
}



</script>

<div class="container">
    <a class="btn btn-success" onclick="accept_printing('<?= $_GET["sip"] ?>','<?= $_GET["qid"] ?>')">ik accepteer afdrukken</a>
</div>






<script src="js/jquery.js"></script> 
<script src="js/jquery.ui.widget.js"></script>
<script src="js/tmpl.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/jquery.blueimp-gallery.js"></script>
<script src="js/jquery.fileupload.js"></script>
<script src="js/jquery.fileupload-process.js"></script>
<script src="js/jquery.fileupload-ui.js"></script>
<script src="js/main.js"></script>
<script type="text/javascript">
    function accept_printing(sip,qid){
          var link = '<?= Mage::getBaseUrl() ?>service/up/accept_printing.php';
          $.post(link,
          {
            sip: sip,
            qid: qid
          },
          function(data, status){
           
          });
    }
</script>
</body>
</html>