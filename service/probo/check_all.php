<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();
require_once(Mage::getBaseDir()."/xls/xlsx_writer_class.php");

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$delete_srg = "delete from probo_price3";
$writeConnection->query($delete_srg);

echo "airtex fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_airtex_prices.php");
echo "airtex fiyatlari bitti".date('H:i:s')."<br>";


echo "baniervlag fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_baniervlag_prices.php");
echo "baniervlag fiyatlari bitti".date('H:i:s')."<br>";

echo "beachflag fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_beachflag_prices.php");
echo "beachflag fiyatlari bitti".date('H:i:s')."<br>";


echo "blockout fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_blockout_prices.php");
echo "blockout fiyatlari bitti".date('H:i:s')."<br>";



echo "bouwhekdoek fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_bouwhekdoek_prices.php");
echo "bouwhekdoek fiyatlari bitti".date('H:i:s')."<br>";

echo "dekostof fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_dekostof_prices.php");
echo "dekostof fiyatlari bitti".date('H:i:s')."<br>";


echo "dranghekdoek fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_dranghekdoek_prices.php");
echo "dranghekdoek fiyatlari bitti".date('H:i:s')."<br>";

echo "flag fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_flag_prices.php");
echo "flag fiyatlari bitti".date('H:i:s')."<br>";

echo "gevelvlaggen fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_gevelvlaggen_prices.php");
echo "gevelvlaggen fiyatlari bitti".date('H:i:s')."<br>";

echo "grondpin fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_grondpin_prices.php");
echo "grondpin fiyatlari bitti".date('H:i:s')."<br>";

echo "mastvlaggen fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_mastvlaggen_prices.php");
echo "mastvlaggen fiyatlari bitti".date('H:i:s')."<br>";

echo "meshdoek fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_meshdoek_prices.php");
echo "meshdoek fiyatlari bitti".date('H:i:s')."<br>";

echo "rollup fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_rollup_prices.php");
echo "rollup fiyatlari bitti".date('H:i:s')."<br>";

echo "spandoek fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_spandoek_prices.php");
echo "spandoek fiyatlari bitti".date('H:i:s')."<br>";

echo "spandoekframe fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_spandoekframe_prices.php");
echo "spandoekframe fiyatlari bitti".date('H:i:s')."<br>";

echo "speakerdoek fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_speakerdoek_prices.php");
echo "speakerdoek fiyatlari bitti".date('H:i:s')."<br>";


echo "watervoet fiyatlari cekiliyor....".date('H:i:s')."<br>";
include("check_watervoet_prices.php");
echo "watervoet fiyatlari bitti".date('H:i:s')."<br>";



include("remove_duplicates.php");
echo "all duplicates deleted".date('H:i:s')."<br>";

exec("rm *.xlsx");
$file_1_name = date('h_i_s')."_file1.xlsx";;
$file_2_name = date('h_i_s')."_file2.xlsx";;

include("xls1.php");
echo "birinci excel olusturuldu<br>";


include("xls2.php");
echo "birinci excel olusturuldu<br>";

echo "<h1>The End</h1>";
  
 echo "<a href='https://ttrepro.nl/service/probo/".$file_1_name."' download='".$file_1_name."'>Download first excel</a><br><br>";

 echo "<a href='https://ttrepro.nl/service/probo/".$file_2_name."' download='".$file_2_name."'>Download second excel</a><br><br>";

  
  

?>