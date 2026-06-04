<?php
require_once  '../vendor/autoload.php';

$pdf = new Spatie\PdfToImage\Pdf("https://uploadfiles.io/84o1d");
$pdf->setOutputFormat('jpg');
$pdf->setCompressionQuality(30);
$pdf->saveImage("aaa.jpg");

?>