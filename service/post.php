<!DOCTYPE html>
<html>
<head>
	<title></title>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
</head>
<body>
	entity_id : <input type="text" id="product_id" value = "962" />
	<br>
	jsonstring : <textarea id="jsonstring" style="width: 300px;height: 270px">[{"name":"select_223","value":"Kies uit standaard formaten (BxH cm)"},{"name":"select_219","value":"300x100cm"},{"name":"select_218","value":"Banner 510"},{"name":"select_217","value":"Rechts"},{"name":"select_216","value":"Met band en haken"},{"name":"options_215_text","value":"0"},{"name":"options_214_text","value":"0"},{"name":"options_240_text","value":"0"},{"name":"options_239_text","value":"0"},{"name":"options_238_text","value":"0"},{"name":"options_237_text","value":"0"},{"name":"options_236_text","value":"0"},{"name":"options_235_text","value":"0"},{"name":"options_234_text","value":"0"},{"name":"options_233_text","value":"0"},{"name":"options_232_text","value":"0"},{"name":"options_231_text","value":"0"},{"name":"options_230_text","value":"0"},{"name":"options_229_text","value":"0"}]</textarea>
	<input type="button" value="json_getir" onclick="json_getir()" />
<script type="text/javascript">
	function json_getir() {
		// body...
	
	 var product_id = document.getElementById("product_id").value;
	 var jsonstring = document.getElementById("jsonstring").value;

	 jQuery.post("http://snelvlag.nextmp.net/matrixprice/index/generalcalculate",
    {
        productid: product_id,
        json: jsonstring
    },
    function(data, status){
        alert("Data: " + data + "\nStatus: " + status);
    });
	 }
</script>

</body>
</html>