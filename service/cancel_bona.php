<?php

	$increment_id = $_POST["oid"];

	require_once  '../vendor/autoload.php';
	$mpdf = new \Mpdf\Mpdf();



	$html = "	<div style='width:100%;text-align:center'><center style='font-size:50px;font-weight:bold'>C A N C E L</center></div>
				<br>
				<br>
				<br>
				<b style='font-size:40px'>Order ".$increment_id." iptal</b>";
	$mpdf->WriteHTML($html);

	$mpdf->Output('cancel/test_cancel_bona_'.$increment_id.'.pdf','F');

	$out = [];
	$out["out_path"] = 'https://ttrepro.nl/service/cancel/test_cancel_bona_'.$increment_id.'.pdf';
	echo json_encode($out);

	//echo "https://ttrepro.nl/service/test_cancel_bona.pdf";


?>