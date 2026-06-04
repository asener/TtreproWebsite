<?php

$out = [];
$out["q_id"] = 13563;
$out["customer"] = "fkaya@ttrepro.nl";
$out["processed"] = "processed2";


$options = [];
$new_arr = [];
$new_arr["atr"] = "width";
$new_arr["atr_def"] = "Breedte";
$new_arr["atr_val"] = "300";
$new_arr["type"] = "";
$options[] = $new_arr;

$new_arr["atr"] = "height";
$new_arr["atr_def"] = "Hoogte";
$new_arr["atr_val"] = "100";
$new_arr["type"] = "";
$options[] = $new_arr;


$new_arr["atr"] = "";
$new_arr["atr_def"] = "Materiaal";
$new_arr["atr_val"] = "Banner 510";
$new_arr["type"] = "";
$options[] = $new_arr;

$new_arr["atr"] = "";
$new_arr["atr_def"] = "Afwerking";
$new_arr["atr_val"] = "Voor alle zijden";
$new_arr["type"] = "";
$options[] = $new_arr;

$new_arr["atr"] = "";
$new_arr["atr_def"] = "Alle zijden";
$new_arr["atr_val"] = "Schoonsnijden";
$new_arr["type"] = "";
$options[] = $new_arr;

$new_arr["atr"] = "day";
$new_arr["atr_def"] = "Productiedagen";
$new_arr["atr_val"] = "1";
$new_arr["type"] = "";
$options[] = $new_arr;

$new_arr["atr"] = "qty";
$new_arr["atr_def"] = "Qty";
$new_arr["atr_val"] = "1";
$new_arr["type"] = "";
$options[] = $new_arr;

$out["options"] = $options;

echo serialize($out);

?>