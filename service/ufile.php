<?php
   require_once('../app/Mage.php'); //Path to Magento
   umask(0);
   Mage::app();

   $base_path = Mage::getBaseUrl();
   $base_path = str_replace("index.php/","",$base_path);


?>
<!DOCTYPE html>
 
<html>
	<head>
		<script src="https://code.jquery.com/jquery-2.2.0.min.js"></script>
		<script src="http://oss.maxcdn.com/jquery.form/3.50/jquery.form.min.js"></script>
		<link rel='stylesheet' href='style.css' />
	</head>
	<body>
 
		<div class='formarea'>
			<h2>File Upload Progress Bar Example</h2>
			<form method='post' action='<?= $base_path ?>service/upload.php' enctype='multipart/form-data'>
				<input type='file' name='file' />
				<button>Upload</button>
			</form>
			<div id="bararea">
				<div id="bar"></div>
			</div>
			<div id='percent'></div>
			<div id='status'></div>
		</div>
		
		
		<script>
		
			$(function() {
				$(document).ready(function(){
					var bar = $('#bar')
					var percent = $('#percent');
					var status = $('#status');
					
					$('form').ajaxForm({
							beforeSend: function() {
							status.empty();
							var percentVal = '0%';
							bar.width(percentVal);
							percent.html(percentVal);
						},
							uploadProgress: function(event, position, total, percentComplete) {
							var percentVal = percentComplete + '%';
							percent.html(percentVal);
							bar.width(percentVal);
						},
							complete: function(xhr) {
							status.html(xhr.responseText);
						}
					});
				});
			});
		</script>
	</body>
</html>