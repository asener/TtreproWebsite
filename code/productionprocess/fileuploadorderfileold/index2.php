<?php
  include("../connection.php");
  include("../fetch.php");
  $qid  = $_GET["qid"];
  $site = "ttrepro";

  $c = fetchOne($mysqli,"select ifnull(customer_id,0) from quote where entity_id = (select quote_id from quote_item where item_id = ".$qid.")");
  $qty = (int)fetchOne($mysqli," select qty from quote_item where item_id = ".$qid);
  $doubleside_count = (int)fetchOne($mysqli,"SELECT COUNT(id) from alisener_quote WHERE stat = 1 and quote_item_id = ".$qid." AND upper(atr_val) LIKE '%DUBBELZIJDIG%'");


  $height = $_GET["h"];
  

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">

  
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  
  

    <link rel="stylesheet" 
     href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css"/>

    <script type="application/javascript" src="js/dropzone.js"></script>
    <title>File Dropper</title>
  <style>
    #double_side_div
    {
        overflow-y:auto;
    }
    #dropzone_form
    {
        float:left;
        overflow:auto;
    }
    .dropzone
    {
      border:none !important;
    }
    .modal-footer {
    position: absolute !important;
    bottom: 0 !important;
    width: 100% !important;
}
   .modal-footer {
    padding: 15px;
    text-align: right;
    border-top: 1px solid #e5e5e5;
} 
    .file-types-box {
    display: block;
    text-align: center;
    width: 100%;
    background-color: #fbfbfb;
}
    .file-types-box ul.file-types>li {
    width: 40px;
    height: 50px;
    display: inline-block;
    overflow: hidden;
    background: transparent url(images/file-icon.svg) 50% 50% no-repeat;
    font-size: 12px;
    line-height: 50px;
    font-weight: 700;
    padding: 2px;
    margin: 0 5px;
}
    .block-upload .left-area {
    width: 50%;
    position: absolute;
    top: 50%;
    left: auto;
    bottom: auto;
    right: auto;
    -webkit-transform: translate(0, -50%);
    -ms-transform: translate(0, -50%);
    transform: translate(0, -50%);
    padding-right: 128px;
}
    .block-upload .right-area {
    width: 50%;
    position: absolute;
    top: 50%;
    left: auto;
    bottom: auto;
    right: 0;
    -webkit-transform: translate(0, -50%);
    -ms-transform: translate(0, -50%);
    transform: translate(0, -50%);
    text-align: right;
}
.block-upload {
    position: relative;
    background: url(images/radar.svg) no-repeat center center;
    background-size: 548px 185px;
    color: #909090;
    font-size: 14px;
    height: 55px;
    border: 1px solid #ddd;
}
.dropzone, .dropzone * {
  box-sizing: border-box; }

.dropzone {
  position: relative; }
  .dropzone .dz-preview {
    position: relative;
    display: inline-block;
 
    margin: 0.5em; }
    .dropzone .dz-preview .dz-progress {
      display: block;
      height: 15px;
      border: 1px solid #aaa; }
      .dropzone .dz-preview .dz-progress .dz-upload {
        display: block;
        height: 100%;
        width: 0;
        background: green; }
    .dropzone .dz-preview .dz-error-message {
      color: red;
      display: none; }
    .dropzone .dz-preview.dz-error .dz-error-message, .dropzone .dz-preview.dz-error .dz-error-mark {
      display: block; }
    .dropzone .dz-preview.dz-success .dz-success-mark {
      display: block; }
    .dropzone .dz-preview .dz-error-mark, .dropzone .dz-preview .dz-success-mark {
      position: absolute;
      display: none;
      left: 30px;
      top: 30px;
      width: 54px;
      height: 58px;
      left: 50%;
      margin-left: -27px; }
  
    .dz-preview
    {
      max-width:330px !important;
    }
    

.dropzone .dz-preview {
    border: 2px dashed !important;
    padding: 5px !important;
    border-radius: 5px !important;
}
 .dropzone .dz-preview .dz-details {
    position: relative !important;
    padding: 0 !important;
    max-width: 120px !important;
}
    .dz-progress
    {
      display:none !important;
    }
    .rect-auto,.c100.p51 .slice,.c100.p52 .slice,.c100.p53 .slice,.c100.p54 .slice,.c100.p55 .slice,.c100.p56 .slice,.c100.p57 .slice,.c100.p58 .slice,.c100.p59 .slice,.c100.p60 .slice,.c100.p61 .slice,.c100.p62 .slice,.c100.p63 .slice,.c100.p64 .slice,.c100.p65 .slice,.c100.p66 .slice,.c100.p67 .slice,.c100.p68 .slice,.c100.p69 .slice,.c100.p70 .slice,.c100.p71 .slice,.c100.p72 .slice,.c100.p73 .slice,.c100.p74 .slice,.c100.p75 .slice,.c100.p76 .slice,.c100.p77 .slice,.c100.p78 .slice,.c100.p79 .slice,.c100.p80 .slice,.c100.p81 .slice,.c100.p82 .slice,.c100.p83 .slice,.c100.p84 .slice,.c100.p85 .slice,.c100.p86 .slice,.c100.p87 .slice,.c100.p88 .slice,.c100.p89 .slice,.c100.p90 .slice,.c100.p91 .slice,.c100.p92 .slice,.c100.p93 .slice,.c100.p94 .slice,.c100.p95 .slice,.c100.p96 .slice,.c100.p97 .slice,.c100.p98 .slice,.c100.p99 .slice,.c100.p100 .slice{clip:rect(auto,auto,auto,auto)}

  .pie,.c100 .bar,.c100.p51 .fill,.c100.p52 .fill,.c100.p53 .fill,.c100.p54 .fill,.c100.p55 .fill,.c100.p56 .fill,.c100.p57 .fill,.c100.p58 .fill,.c100.p59 .fill,.c100.p60 .fill,.c100.p61 .fill,.c100.p62 .fill,.c100.p63 .fill,.c100.p64 .fill,.c100.p65 .fill,.c100.p66 .fill,.c100.p67 .fill,.c100.p68 .fill,.c100.p69 .fill,.c100.p70 .fill,.c100.p71 .fill,.c100.p72 .fill,.c100.p73 .fill,.c100.p74 .fill,.c100.p75 .fill,.c100.p76 .fill,.c100.p77 .fill,.c100.p78 .fill,.c100.p79 .fill,.c100.p80 .fill,.c100.p81 .fill,.c100.p82 .fill,.c100.p83 .fill,.c100.p84 .fill,.c100.p85 .fill,.c100.p86 .fill,.c100.p87 .fill,.c100.p88 .fill,.c100.p89 .fill,.c100.p90 .fill,.c100.p91 .fill,.c100.p92 .fill,.c100.p93 .fill,.c100.p94 .fill,.c100.p95 .fill,.c100.p96 .fill,.c100.p97 .fill,.c100.p98 .fill,.c100.p99 .fill,.c100.p100 .fill
              {position:absolute;border:.08em solid #307bbb;width:0.84em;height:0.84em;clip:rect(0em,0.5em,1em,0em);border-radius:50%;-webkit-transform:rotate(0deg);
           -moz-transform:rotate(0deg);-ms-transform:rotate(0deg);-o-transform:rotate(0deg);transform:rotate(0deg)}


.pie-fill,.c100.p51 .bar:after,.c100.p51 .fill,.c100.p52 .bar:after,.c100.p52 .fill,.c100.p53 .bar:after,.c100.p53 .fill,.c100.p54 .bar:after,.c100.p54 .fill,.c100.p55 .bar:after,.c100.p55 .fill,.c100.p56 .bar:after,.c100.p56 .fill,.c100.p57 .bar:after,.c100.p57 .fill,.c100.p58 .bar:after,.c100.p58 .fill,.c100.p59 .bar:after,.c100.p59 .fill,.c100.p60 .bar:after,.c100.p60 .fill,.c100.p61 .bar:after,.c100.p61 .fill,.c100.p62 .bar:after,.c100.p62 .fill,.c100.p63 .bar:after,.c100.p63 .fill,.c100.p64 .bar:after,.c100.p64 .fill,.c100.p65 .bar:after,.c100.p65 .fill,.c100.p66 .bar:after,.c100.p66 .fill,.c100.p67 .bar:after,.c100.p67 .fill,.c100.p68 .bar:after,.c100.p68 .fill,.c100.p69 .bar:after,.c100.p69 .fill,.c100.p70 .bar:after,.c100.p70 .fill,.c100.p71 .bar:after,.c100.p71 .fill,.c100.p72 .bar:after,.c100.p72 .fill,.c100.p73 .bar:after,.c100.p73 .fill,.c100.p74 .bar:after,.c100.p74 .fill,.c100.p75 .bar:after,.c100.p75 .fill,.c100.p76 .bar:after,.c100.p76 .fill,.c100.p77 .bar:after,.c100.p77 .fill,.c100.p78 .bar:after,.c100.p78 .fill,.c100.p79 .bar:after,.c100.p79 .fill,.c100.p80 .bar:after,.c100.p80 .fill,.c100.p81 .bar:after,.c100.p81 .fill,.c100.p82 .bar:after,.c100.p82 .fill,.c100.p83 .bar:after,.c100.p83 .fill,.c100.p84 .bar:after,.c100.p84 .fill,.c100.p85 .bar:after,.c100.p85 .fill,.c100.p86 .bar:after,.c100.p86 .fill,.c100.p87 .bar:after,.c100.p87 .fill,.c100.p88 .bar:after,.c100.p88 .fill,.c100.p89 .bar:after,.c100.p89 .fill,.c100.p90 .bar:after,.c100.p90 .fill,.c100.p91 .bar:after,.c100.p91 .fill,.c100.p92 .bar:after,.c100.p92 .fill,.c100.p93 .bar:after,.c100.p93 .fill,.c100.p94 .bar:after,.c100.p94 .fill,.c100.p95 .bar:after,.c100.p95 .fill,.c100.p96 .bar:after,.c100.p96 .fill,.c100.p97 .bar:after,.c100.p97 .fill,.c100.p98 .bar:after,.c100.p98 .fill,.c100.p99 .bar:after,.c100.p99 .fill,.c100.p100 .bar:after,.c100.p100 .fill{-webkit-transform:rotate(180deg)
      
      ;-moz-transform:rotate(180deg);-ms-transform:rotate(180deg);-o-transform:rotate(180deg);transform:rotate(180deg)}
  .c100{position:relative;font-size:120px;width:1em;height:1em;border-radius:50%;float:left;margin:0 .1em .1em 0}
  .c100 *,.c100 *:before,.c100 *:after{-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box}.c100.center{float:none;margin:0 auto}.c100.big{font-size:240px}.c100.small{font-size:80px}
  .c100>span{
    position:absolute;width:100%;
    z-index:1;left:0;top:0;width:5em;
    line-height:5em;font-size:.2em;
    display:block;text-align:center;white-space:nowrap;-webkit-transition-property:all;-moz-transition-property:all;-o-transition-property:all;transition-property:all;-webkit-transition-duration:.2s;-moz-transition-duration:.2s;-o-transition-duration:.2s;transition-duration:.2s;-webkit-transition-timing-function:ease-out;-moz-transition-timing-function:ease-out;-o-transition-timing-function:ease-out;transition-timing-function:ease-out}
  
  .c100:after{position:absolute;top:.07em;left:.07em;display:block;content:" ";border-radius:50%;background-color:#f5f5f5;width:0.86em;height:0.86em;-webkit-transition-property:all;-moz-transition-property:all;-o-transition-property:all;transition-property:all;-webkit-transition-duration:.2s;-moz-transition-duration:.2s;-o-transition-duration:.2s;transition-duration:.2s;-webkit-transition-timing-function:ease-in;-moz-transition-timing-function:ease-in;-o-transition-timing-function:ease-in;transition-timing-function:ease-in}
  
  .c100 .slice{position:absolute;width:1em;height:1em;clip:rect(0em,1em,1em,0.5em)}
  .c100.p1 .bar{-webkit-transform:rotate(3.6deg);-moz-transform:rotate(3.6deg);
    -ms-transform:rotate(3.6deg);
    -o-transform:rotate(3.6deg);
    transform:rotate(3.6deg)}
  .c100.p2 .bar{-webkit-transform:rotate(7.2deg);
    -moz-transform:rotate(7.2deg);
    -ms-transform:rotate(7.2deg);
    -o-transform:rotate(7.2deg);
    transform:rotate(7.2deg)}
  .c100.p3 .bar{-webkit-transform:rotate(10.8deg);
    -moz-transform:rotate(10.8deg);
    -ms-transform:rotate(10.8deg);
    -o-transform:rotate(10.8deg);
    transform:rotate(10.8deg)}
  .c100.p4 .bar{-webkit-transform:rotate(14.4deg);
    -moz-transform:rotate(14.4deg);
    -ms-transform:rotate(14.4deg);
    -o-transform:rotate(14.4deg);
    transform:rotate(14.4deg)}
  .c100.p5 .bar{-webkit-transform:rotate(18deg);
    -moz-transform:rotate(18deg);-ms-transform:rotate(18deg);-o-transform:rotate(18deg);transform:rotate(18deg)}
  
  
  .c100.p6 .bar{-webkit-transform:rotate(21.6deg);-moz-transform:rotate(21.6deg);-ms-transform:rotate(21.6deg);-o-transform:rotate(21.6deg);transform:rotate(21.6deg)}.c100.p7 .bar{-webkit-transform:rotate(25.2deg);-moz-transform:rotate(25.2deg);-ms-transform:rotate(25.2deg);-o-transform:rotate(25.2deg);transform:rotate(25.2deg)}.c100.p8 .bar{-webkit-transform:rotate(28.8deg);-moz-transform:rotate(28.8deg);-ms-transform:rotate(28.8deg);-o-transform:rotate(28.8deg);transform:rotate(28.8deg)}.c100.p9 .bar{-webkit-transform:rotate(32.4deg);-moz-transform:rotate(32.4deg);-ms-transform:rotate(32.4deg);-o-transform:rotate(32.4deg);transform:rotate(32.4deg)}.c100.p10 .bar{-webkit-transform:rotate(36deg);-moz-transform:rotate(36deg);-ms-transform:rotate(36deg);-o-transform:rotate(36deg);transform:rotate(36deg)}.c100.p11 .bar{-webkit-transform:rotate(39.6deg);-moz-transform:rotate(39.6deg);-ms-transform:rotate(39.6deg);-o-transform:rotate(39.6deg);transform:rotate(39.6deg)}.c100.p12 .bar{-webkit-transform:rotate(43.2deg);-moz-transform:rotate(43.2deg);-ms-transform:rotate(43.2deg);-o-transform:rotate(43.2deg);transform:rotate(43.2deg)}.c100.p13 .bar{-webkit-transform:rotate(46.800000000000004deg);-moz-transform:rotate(46.800000000000004deg);-ms-transform:rotate(46.800000000000004deg);-o-transform:rotate(46.800000000000004deg);transform:rotate(46.800000000000004deg)}.c100.p14 .bar{-webkit-transform:rotate(50.4deg);-moz-transform:rotate(50.4deg);-ms-transform:rotate(50.4deg);-o-transform:rotate(50.4deg);transform:rotate(50.4deg)}.c100.p15 .bar{-webkit-transform:rotate(54deg);-moz-transform:rotate(54deg);-ms-transform:rotate(54deg);-o-transform:rotate(54deg);transform:rotate(54deg)}.c100.p16 .bar{-webkit-transform:rotate(57.6deg);-moz-transform:rotate(57.6deg);-ms-transform:rotate(57.6deg);-o-transform:rotate(57.6deg);transform:rotate(57.6deg)}.c100.p17 .bar{-webkit-transform:rotate(61.2deg);-moz-transform:rotate(61.2deg);-ms-transform:rotate(61.2deg);-o-transform:rotate(61.2deg);transform:rotate(61.2deg)}.c100.p18 .bar{-webkit-transform:rotate(64.8deg);-moz-transform:rotate(64.8deg);-ms-transform:rotate(64.8deg);-o-transform:rotate(64.8deg);transform:rotate(64.8deg)}.c100.p19 .bar{-webkit-transform:rotate(68.4deg);-moz-transform:rotate(68.4deg);-ms-transform:rotate(68.4deg);-o-transform:rotate(68.4deg);transform:rotate(68.4deg)}.c100.p20 .bar{-webkit-transform:rotate(72deg);-moz-transform:rotate(72deg);-ms-transform:rotate(72deg);-o-transform:rotate(72deg);transform:rotate(72deg)}.c100.p21 .bar{-webkit-transform:rotate(75.60000000000001deg);-moz-transform:rotate(75.60000000000001deg);-ms-transform:rotate(75.60000000000001deg);-o-transform:rotate(75.60000000000001deg);transform:rotate(75.60000000000001deg)}.c100.p22 .bar{-webkit-transform:rotate(79.2deg);-moz-transform:rotate(79.2deg);-ms-transform:rotate(79.2deg);-o-transform:rotate(79.2deg);transform:rotate(79.2deg)}.c100.p23 .bar{-webkit-transform:rotate(82.8deg);-moz-transform:rotate(82.8deg);-ms-transform:rotate(82.8deg);-o-transform:rotate(82.8deg);transform:rotate(82.8deg)}.c100.p24 .bar{-webkit-transform:rotate(86.4deg);-moz-transform:rotate(86.4deg);-ms-transform:rotate(86.4deg);-o-transform:rotate(86.4deg);transform:rotate(86.4deg)}.c100.p25 .bar{-webkit-transform:rotate(90deg);-moz-transform:rotate(90deg);-ms-transform:rotate(90deg);-o-transform:rotate(90deg);transform:rotate(90deg)}.c100.p26 .bar{-webkit-transform:rotate(93.60000000000001deg);-moz-transform:rotate(93.60000000000001deg);-ms-transform:rotate(93.60000000000001deg);-o-transform:rotate(93.60000000000001deg);transform:rotate(93.60000000000001deg)}.c100.p27 .bar{-webkit-transform:rotate(97.2deg);-moz-transform:rotate(97.2deg);-ms-transform:rotate(97.2deg);-o-transform:rotate(97.2deg);transform:rotate(97.2deg)}.c100.p28 .bar{-webkit-transform:rotate(100.8deg);-moz-transform:rotate(100.8deg);-ms-transform:rotate(100.8deg);-o-transform:rotate(100.8deg);transform:rotate(100.8deg)}.c100.p29 .bar{-webkit-transform:rotate(104.4deg);-moz-transform:rotate(104.4deg);-ms-transform:rotate(104.4deg);-o-transform:rotate(104.4deg);transform:rotate(104.4deg)}.c100.p30 .bar{-webkit-transform:rotate(108deg);-moz-transform:rotate(108deg);-ms-transform:rotate(108deg);-o-transform:rotate(108deg);transform:rotate(108deg)}.c100.p31 .bar{-webkit-transform:rotate(111.60000000000001deg);-moz-transform:rotate(111.60000000000001deg);-ms-transform:rotate(111.60000000000001deg);-o-transform:rotate(111.60000000000001deg);transform:rotate(111.60000000000001deg)}.c100.p32 .bar{-webkit-transform:rotate(115.2deg);-moz-transform:rotate(115.2deg);-ms-transform:rotate(115.2deg);-o-transform:rotate(115.2deg);transform:rotate(115.2deg)}.c100.p33 .bar{-webkit-transform:rotate(118.8deg);-moz-transform:rotate(118.8deg);-ms-transform:rotate(118.8deg);-o-transform:rotate(118.8deg);transform:rotate(118.8deg)}.c100.p34 .bar{-webkit-transform:rotate(122.4deg);-moz-transform:rotate(122.4deg);-ms-transform:rotate(122.4deg);-o-transform:rotate(122.4deg);transform:rotate(122.4deg)}.c100.p35 .bar{-webkit-transform:rotate(126deg);-moz-transform:rotate(126deg);-ms-transform:rotate(126deg);-o-transform:rotate(126deg);transform:rotate(126deg)}.c100.p36 .bar{-webkit-transform:rotate(129.6deg);-moz-transform:rotate(129.6deg);-ms-transform:rotate(129.6deg);-o-transform:rotate(129.6deg);transform:rotate(129.6deg)}.c100.p37 .bar{-webkit-transform:rotate(133.20000000000002deg);-moz-transform:rotate(133.20000000000002deg);-ms-transform:rotate(133.20000000000002deg);-o-transform:rotate(133.20000000000002deg);transform:rotate(133.20000000000002deg)}.c100.p38 .bar{-webkit-transform:rotate(136.8deg);-moz-transform:rotate(136.8deg);-ms-transform:rotate(136.8deg);-o-transform:rotate(136.8deg);transform:rotate(136.8deg)}.c100.p39 .bar{-webkit-transform:rotate(140.4deg);-moz-transform:rotate(140.4deg);-ms-transform:rotate(140.4deg);-o-transform:rotate(140.4deg);transform:rotate(140.4deg)}.c100.p40 .bar{-webkit-transform:rotate(144deg);-moz-transform:rotate(144deg);-ms-transform:rotate(144deg);-o-transform:rotate(144deg);transform:rotate(144deg)}.c100.p41 .bar{-webkit-transform:rotate(147.6deg);-moz-transform:rotate(147.6deg);-ms-transform:rotate(147.6deg);-o-transform:rotate(147.6deg);transform:rotate(147.6deg)}.c100.p42 .bar{-webkit-transform:rotate(151.20000000000002deg);-moz-transform:rotate(151.20000000000002deg);-ms-transform:rotate(151.20000000000002deg);-o-transform:rotate(151.20000000000002deg);transform:rotate(151.20000000000002deg)}.c100.p43 .bar{-webkit-transform:rotate(154.8deg);-moz-transform:rotate(154.8deg);-ms-transform:rotate(154.8deg);-o-transform:rotate(154.8deg);transform:rotate(154.8deg)}.c100.p44 .bar{-webkit-transform:rotate(158.4deg);-moz-transform:rotate(158.4deg);-ms-transform:rotate(158.4deg);-o-transform:rotate(158.4deg);transform:rotate(158.4deg)}.c100.p45 .bar{-webkit-transform:rotate(162deg);-moz-transform:rotate(162deg);-ms-transform:rotate(162deg);-o-transform:rotate(162deg);transform:rotate(162deg)}.c100.p46 .bar{-webkit-transform:rotate(165.6deg);-moz-transform:rotate(165.6deg);-ms-transform:rotate(165.6deg);-o-transform:rotate(165.6deg);transform:rotate(165.6deg)}.c100.p47 .bar{-webkit-transform:rotate(169.20000000000002deg);-moz-transform:rotate(169.20000000000002deg);-ms-transform:rotate(169.20000000000002deg);-o-transform:rotate(169.20000000000002deg);transform:rotate(169.20000000000002deg)}.c100.p48 .bar{-webkit-transform:rotate(172.8deg);-moz-transform:rotate(172.8deg);-ms-transform:rotate(172.8deg);-o-transform:rotate(172.8deg);transform:rotate(172.8deg)}.c100.p49 .bar{-webkit-transform:rotate(176.4deg);-moz-transform:rotate(176.4deg);-ms-transform:rotate(176.4deg);-o-transform:rotate(176.4deg);transform:rotate(176.4deg)}.c100.p50 .bar{-webkit-transform:rotate(180deg);-moz-transform:rotate(180deg);-ms-transform:rotate(180deg);-o-transform:rotate(180deg);transform:rotate(180deg)}.c100.p51 .bar{-webkit-transform:rotate(183.6deg);-moz-transform:rotate(183.6deg);-ms-transform:rotate(183.6deg);-o-transform:rotate(183.6deg);transform:rotate(183.6deg)}.c100.p52 .bar{-webkit-transform:rotate(187.20000000000002deg);-moz-transform:rotate(187.20000000000002deg);-ms-transform:rotate(187.20000000000002deg);-o-transform:rotate(187.20000000000002deg);transform:rotate(187.20000000000002deg)}.c100.p53 .bar{-webkit-transform:rotate(190.8deg);-moz-transform:rotate(190.8deg);-ms-transform:rotate(190.8deg);-o-transform:rotate(190.8deg);transform:rotate(190.8deg)}.c100.p54 .bar{-webkit-transform:rotate(194.4deg);-moz-transform:rotate(194.4deg);-ms-transform:rotate(194.4deg);-o-transform:rotate(194.4deg);transform:rotate(194.4deg)}.c100.p55 .bar{-webkit-transform:rotate(198deg);-moz-transform:rotate(198deg);-ms-transform:rotate(198deg);-o-transform:rotate(198deg);transform:rotate(198deg)}.c100.p56 .bar{-webkit-transform:rotate(201.6deg);-moz-transform:rotate(201.6deg);-ms-transform:rotate(201.6deg);-o-transform:rotate(201.6deg);transform:rotate(201.6deg)}.c100.p57 .bar{-webkit-transform:rotate(205.20000000000002deg);-moz-transform:rotate(205.20000000000002deg);-ms-transform:rotate(205.20000000000002deg);-o-transform:rotate(205.20000000000002deg);transform:rotate(205.20000000000002deg)}.c100.p58 .bar{-webkit-transform:rotate(208.8deg);-moz-transform:rotate(208.8deg);-ms-transform:rotate(208.8deg);-o-transform:rotate(208.8deg);transform:rotate(208.8deg)}.c100.p59 .bar{-webkit-transform:rotate(212.4deg);-moz-transform:rotate(212.4deg);-ms-transform:rotate(212.4deg);-o-transform:rotate(212.4deg);transform:rotate(212.4deg)}.c100.p60 .bar{-webkit-transform:rotate(216deg);-moz-transform:rotate(216deg);-ms-transform:rotate(216deg);-o-transform:rotate(216deg);transform:rotate(216deg)}.c100.p61 .bar{-webkit-transform:rotate(219.6deg);-moz-transform:rotate(219.6deg);-ms-transform:rotate(219.6deg);-o-transform:rotate(219.6deg);transform:rotate(219.6deg)}.c100.p62 .bar{-webkit-transform:rotate(223.20000000000002deg);-moz-transform:rotate(223.20000000000002deg);-ms-transform:rotate(223.20000000000002deg);-o-transform:rotate(223.20000000000002deg);transform:rotate(223.20000000000002deg)}.c100.p63 .bar{-webkit-transform:rotate(226.8deg);-moz-transform:rotate(226.8deg);-ms-transform:rotate(226.8deg);-o-transform:rotate(226.8deg);transform:rotate(226.8deg)}.c100.p64 .bar{-webkit-transform:rotate(230.4deg);-moz-transform:rotate(230.4deg);-ms-transform:rotate(230.4deg);-o-transform:rotate(230.4deg);transform:rotate(230.4deg)}.c100.p65 .bar{-webkit-transform:rotate(234deg);-moz-transform:rotate(234deg);-ms-transform:rotate(234deg);-o-transform:rotate(234deg);transform:rotate(234deg)}.c100.p66 .bar{-webkit-transform:rotate(237.6deg);-moz-transform:rotate(237.6deg);-ms-transform:rotate(237.6deg);-o-transform:rotate(237.6deg);transform:rotate(237.6deg)}.c100.p67 .bar{-webkit-transform:rotate(241.20000000000002deg);-moz-transform:rotate(241.20000000000002deg);-ms-transform:rotate(241.20000000000002deg);-o-transform:rotate(241.20000000000002deg);transform:rotate(241.20000000000002deg)}.c100.p68 .bar{-webkit-transform:rotate(244.8deg);-moz-transform:rotate(244.8deg);-ms-transform:rotate(244.8deg);-o-transform:rotate(244.8deg);transform:rotate(244.8deg)}.c100.p69 .bar{-webkit-transform:rotate(248.4deg);-moz-transform:rotate(248.4deg);-ms-transform:rotate(248.4deg);-o-transform:rotate(248.4deg);transform:rotate(248.4deg)}.c100.p70 .bar{-webkit-transform:rotate(252deg);-moz-transform:rotate(252deg);-ms-transform:rotate(252deg);-o-transform:rotate(252deg);transform:rotate(252deg)}.c100.p71 .bar{-webkit-transform:rotate(255.6deg);-moz-transform:rotate(255.6deg);-ms-transform:rotate(255.6deg);-o-transform:rotate(255.6deg);transform:rotate(255.6deg)}.c100.p72 .bar{-webkit-transform:rotate(259.2deg);-moz-transform:rotate(259.2deg);-ms-transform:rotate(259.2deg);-o-transform:rotate(259.2deg);transform:rotate(259.2deg)}.c100.p73 .bar{-webkit-transform:rotate(262.8deg);-moz-transform:rotate(262.8deg);-ms-transform:rotate(262.8deg);-o-transform:rotate(262.8deg);transform:rotate(262.8deg)}.c100.p74 .bar{-webkit-transform:rotate(266.40000000000003deg);-moz-transform:rotate(266.40000000000003deg);-ms-transform:rotate(266.40000000000003deg);-o-transform:rotate(266.40000000000003deg);transform:rotate(266.40000000000003deg)}.c100.p75 .bar{-webkit-transform:rotate(270deg);-moz-transform:rotate(270deg);-ms-transform:rotate(270deg);-o-transform:rotate(270deg);transform:rotate(270deg)}.c100.p76 .bar{-webkit-transform:rotate(273.6deg);-moz-transform:rotate(273.6deg);-ms-transform:rotate(273.6deg);-o-transform:rotate(273.6deg);transform:rotate(273.6deg)}.c100.p77 .bar{-webkit-transform:rotate(277.2deg);-moz-transform:rotate(277.2deg);-ms-transform:rotate(277.2deg);-o-transform:rotate(277.2deg);transform:rotate(277.2deg)}.c100.p78 .bar{-webkit-transform:rotate(280.8deg);-moz-transform:rotate(280.8deg);-ms-transform:rotate(280.8deg);-o-transform:rotate(280.8deg);transform:rotate(280.8deg)}.c100.p79 .bar{-webkit-transform:rotate(284.40000000000003deg);-moz-transform:rotate(284.40000000000003deg);-ms-transform:rotate(284.40000000000003deg);-o-transform:rotate(284.40000000000003deg);transform:rotate(284.40000000000003deg)}.c100.p80 .bar{-webkit-transform:rotate(288deg);-moz-transform:rotate(288deg);-ms-transform:rotate(288deg);-o-transform:rotate(288deg);transform:rotate(288deg)}.c100.p81 .bar{-webkit-transform:rotate(291.6deg);-moz-transform:rotate(291.6deg);-ms-transform:rotate(291.6deg);-o-transform:rotate(291.6deg);transform:rotate(291.6deg)}.c100.p82 .bar{-webkit-transform:rotate(295.2deg);-moz-transform:rotate(295.2deg);-ms-transform:rotate(295.2deg);-o-transform:rotate(295.2deg);transform:rotate(295.2deg)}.c100.p83 .bar{-webkit-transform:rotate(298.8deg);-moz-transform:rotate(298.8deg);-ms-transform:rotate(298.8deg);-o-transform:rotate(298.8deg);transform:rotate(298.8deg)}.c100.p84 .bar{-webkit-transform:rotate(302.40000000000003deg);-moz-transform:rotate(302.40000000000003deg);-ms-transform:rotate(302.40000000000003deg);-o-transform:rotate(302.40000000000003deg);transform:rotate(302.40000000000003deg)}.c100.p85 .bar{-webkit-transform:rotate(306deg);-moz-transform:rotate(306deg);-ms-transform:rotate(306deg);-o-transform:rotate(306deg);transform:rotate(306deg)}.c100.p86 .bar{-webkit-transform:rotate(309.6deg);-moz-transform:rotate(309.6deg);-ms-transform:rotate(309.6deg);-o-transform:rotate(309.6deg);transform:rotate(309.6deg)}.c100.p87 .bar{-webkit-transform:rotate(313.2deg);-moz-transform:rotate(313.2deg);-ms-transform:rotate(313.2deg);-o-transform:rotate(313.2deg);transform:rotate(313.2deg)}.c100.p88 .bar{-webkit-transform:rotate(316.8deg);-moz-transform:rotate(316.8deg);-ms-transform:rotate(316.8deg);-o-transform:rotate(316.8deg);transform:rotate(316.8deg)}.c100.p89 .bar{-webkit-transform:rotate(320.40000000000003deg);-moz-transform:rotate(320.40000000000003deg);-ms-transform:rotate(320.40000000000003deg);-o-transform:rotate(320.40000000000003deg);transform:rotate(320.40000000000003deg)}.c100.p90 .bar{-webkit-transform:rotate(324deg);-moz-transform:rotate(324deg);-ms-transform:rotate(324deg);-o-transform:rotate(324deg);transform:rotate(324deg)}.c100.p91 .bar{-webkit-transform:rotate(327.6deg);-moz-transform:rotate(327.6deg);-ms-transform:rotate(327.6deg);-o-transform:rotate(327.6deg);
  transform:rotate(327.6deg)}.c100.p92 .bar{-webkit-transform:rotate(331.2deg);-moz-transform:rotate(331.2deg);-ms-transform:rotate(331.2deg);-o-transform:rotate(331.2deg);transform:rotate(331.2deg)}.c100.p93 .bar{-webkit-transform:rotate(334.8deg);-moz-transform:rotate(334.8deg);-ms-transform:rotate(334.8deg);-o-transform:rotate(334.8deg);transform:rotate(334.8deg)}.c100.p94 .bar{-webkit-transform:rotate(338.40000000000003deg);-moz-transform:rotate(338.40000000000003deg);-ms-transform:rotate(338.40000000000003deg);-o-transform:rotate(338.40000000000003deg);transform:rotate(338.40000000000003deg)}.c100.p95 .bar{-webkit-transform:rotate(342deg);-moz-transform:rotate(342deg);-ms-transform:rotate(342deg);-o-transform:rotate(342deg);transform:rotate(342deg)}.c100.p96 .bar{-webkit-transform:rotate(345.6deg);-moz-transform:rotate(345.6deg);-ms-transform:rotate(345.6deg);-o-transform:rotate(345.6deg);transform:rotate(345.6deg)}.c100.p97 .bar{-webkit-transform:rotate(349.2deg);-moz-transform:rotate(349.2deg);-ms-transform:rotate(349.2deg);-o-transform:rotate(349.2deg);transform:rotate(349.2deg)}
  .c100.p98 .bar{-webkit-transform:rotate(352.8deg);
    -moz-transform:rotate(352.8deg);
    -ms-transform:rotate(352.8deg);-o-transform:rotate(352.8deg);
    transform:rotate(352.8deg)}.c100.p99 .bar{-webkit-transform:rotate(356.40000000000003deg);-moz-transform:rotate(356.40000000000003deg);-ms-transform:rotate(356.40000000000003deg);-o-transform:rotate(356.40000000000003deg);transform:rotate(356.40000000000003deg)}
  .c100.p100 .bar{-webkit-transform:rotate(360deg);
    -moz-transform:rotate(360deg);-ms-transform:rotate(360deg);
    -o-transform:rotate(360deg);transform:rotate(360deg)}
  .c100:hover{cursor:default}
  .c100:hover>span{width:3.33em;line-height:3.33em;font-size:.3em;color:#307bbb}
  .c100:hover:after{top:.04em;left:.04em;width:.92em;height:.92em}
  .c100.dark{background-color:#777}
  .c100.dark .bar,.c100.dark .fill{border-color:#c6ff00!important}
  .c100.dark>span{color:#777}
  .c100.dark:after{background-color:#666}
  .c100.dark:hover>span{color:#c6ff00}
  .c100.green .bar,.c100.green .fill{border-color:#4db53c!important}
  .c100.green:hover>span{color:#4db53c}
  .c100.green.dark .bar,.c100.green.dark .fill{border-color:#5fd400!important}
  .c100.green.dark:hover>span{color:#5fd400}
  .c100.orange .bar,.c100.orange .fill{border-color:#dd9d22!important}
  .c100.orange:hover>span{color:#dd9d22}
  .c100.orange.dark .bar,.c100.orange.dark .fill{border-color:#e08833!important}
  .c100.orange.dark:hover>span{color:#e08833}
    
    .dz-image img {
    max-width: 120px;
    max-height: 120px;
    position: relative;
    -webkit-filter: none !important;
    filter: none !important;
}
 .modal5 {
    display: none;
    position: fixed;
    z-index: 99999999999999999;
    padding-top: 100px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgb(0,0,0);
    background-color: rgba(0,0,0,0.4);
}   
    
  </style>
  <script>
             function add_line(){
                var total_amount = parseInt(document.getElementById("total_amount").textContent);
                var table = document.getElementById("table_double_side");
                var tr_count = active_total();
               
                if (total_amount > tr_count)
                {
                    //for (var i = 1;i <= total_amount;i++)
                    //{
                     
var j = document.getElementById("table_double_side");
j = document.getElementsByTagName("tr").item(document.getElementsByTagName("tr").length - 1);
var td_count = j.getElementsByTagName("td").length;
if (td_count > 0)
{
    j = j.getElementsByTagName("td").item(0).innerHTML;
    j = parseInt(j) + 1;
}
else
{
    j = 1;
}


var trr_count = document.getElementById("table_double_side").getElementsByTagName("tr").length;

                      var src_mtn = '>' + j + '<\/td>';
                      var table_double_side_str = document.getElementById("table_double_side").innerHTML;
                      if (table_double_side_str.indexOf(src_mtn) == -1){
                          
                           var tr_count2 = active_total(); 
                            if (total_amount > tr_count2)
                            {
                                var row = table.insertRow(trr_count);
                                var cell0 = row.insertCell(0);
                                var cell1 = row.insertCell(1);
                                var cell2 = row.insertCell(2);
                                var cell3 = row.insertCell(3);
                                cell3.className = "input_td";  
                              
                                cell0.innerHTML = j;
                                cell1.innerHTML = `<input type="hidden" class="tbl_size" />       
                                                      <div class="file" style="display:none"><\/div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray" 
                                                            class="td_image_front"  
                                                            ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.<\/center>
                                                      <\/div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">Control Pms?<\/a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Software Pms Selected<\/a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Hardware Pms Selected<\/a>



<textarea style="width:100%;height:80px;display:none"><\/textarea><input type="hidden" class="inp_pms_control" value="0"><\/div>`;
                                cell2.innerHTML = `<input type="hidden" class="tbl_size" />       
                                                      <div class="file" style="display:none"><\/div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray" 
                                                            class="td_image_back"  
                                                            ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.<\/center>
                                                      <\/div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">Control Pms?<\/a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Software Pms Selected<\/a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Hardware Pms Selected<\/a>


<textarea style="width:100%;height:80px;display:none"><\/textarea><input type="hidden" class="inp_pms_control" value="0"><\/div>`;
                                cell3.innerHTML = `<input type="text" style="width:50px;text-align:center" class="double_qty" value="1" disabled />
                                                  <div style="margin-top:10px"><button class="glyphicon glyphicon-minus btn btn-danger" 
                                                  style="width:40px" onclick="btn_minus2(this)"><\/button>
                              
                                                  <button class="glyphicon glyphicon-plus btn btn-danger" style="width:40px" onclick="btn_plus2(this)"><\/button>
                                                  <\/div><a class="glyphicon glyphicon-trash" style="font-size: 1.4em;margin-top:10px;cursor:pointer" 
                                                  onclick="delete_double_side_bar(this)"><\/a>`;
                                
                                
                              
                            }
                      }
                      
                      
                    //}
                }
         }
    function active_total(){
                var table = document.getElementById("table_double_side");
                var tr_s = table.getElementsByTagName("tr");
                
                var total = 0;
               
                for (var i = 0; i < tr_s.length;i++)
                {
                    
                    if (tr_s.item(i).getElementsByTagName("td").length > 0)
                    {
                         var td = tr_s.item(i).getElementsByTagName("td").item(3);
                        

                         if (td.getElementsByTagName("input").length > 0){
                           total = parseInt(td.getElementsByTagName("input").item(0).value) + total;
                         } 
                    }
                    
                  
                }
               return total;
             }     
    function add_new_file(data)
    {
        if (data)
        {
          var json = JSON.parse(data);
          for (var i = 0;i < json.length;i++)
          {
            var active_json = json[i];
            var uid = active_json.uid;
            var file = active_json.file;
            var thumbnail = active_json.thumbnail;
            var filename = active_json.filename;
            var stat = active_json.stat;
            var filesize = active_json.filesize;
            var file_data = active_json.filedata;
            var width = parseFloat(file_data.width);
            var height = parseFloat(file_data.height);
            var dpi    = file_data.dpi; 
            
            
            if (document.getElementById(uid))
            {
                var element = document.getElementById(uid);
                
                var dz_file_element = element.getElementsByClassName("dz-filename").item(0);
                dz_file_element.setAttribute("thumbnail_file_location",thumbnail);
                dz_file_element.setAttribute("file_location",file);
                var img_element = element.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0); 
                var img = new Image();
                      img.onload = function() {
                        var width_rate = this.width / 120;
                        var height_rate = this.height / 120;
                        var rate = Math.max(width_rate,height_rate);
                        var width_a = (120 - (this.width / rate)) / 2;
                        var height_a = (120 - (this.height / rate)) / 2;
                        img_element.src = thumbnail;
                        img_element.style.marginLeft = width_a + "px";
                        img_element.style.marginTop = height_a + "px";
                        
                        var c100_element = element.getElementsByClassName("c100").item(0);
                        c100_element.style.display = "none";
                      }
                      
                      img.src = thumbnail;
                      
                     
                
                  var rate = width / height;
                 
                  if (dpi == null)
                  {
                      dpi = 0;
                  }
                  if (dpi == NaN)
                  {
                      dpi = 0;
                  }
                  dpi = parseInt(dpi);
                  
                  var _width = parseFloat(document.getElementById("inp_width").value);
                  var _height = parseFloat(document.getElementById("inp_height").value);
                  var _rate   = _width / _height;
                  
                  
                  var new_dpi;
                  if (width > _width)
                  {
                      
                  }
                  else
                  {
                      var w_rate = _width / width;
                      if (dpi > 0)
                      {
                          dpi = dpi / w_rate;
                      }
                      
                  }
                  var error = "";
                  if (dpi < 72)
                  {
                      error = "resolution error.dpi must be greater 72";
                  }
                  element.getElementsByClassName("div_info").item(0).style.display = "block";
                  var ht = `<ul>
                                <li><a>Width : ` + width + `cm</a></li>
                                <li><a>Height : ` + height + `cm</a></li>
                                <li><a>Dpi : ` + dpi + `</a><div class="div_error">`  + error  + `</div></li>
                                
                            </ul>`;
                  element.getElementsByClassName("div_info").item(0).innerHTML = ht;
            }
            else
            {
                  var arr3 = new Array();
                   var arr2 = {};
                   arr2["name"] = filename;
                   arr2["size"] = filesize;

                   arr3.push(arr2);
                   myDropzone.emit("addedfile", arr3[0]);
                   myDropzone.emit("thumbnail", arr3[0], thumbnail);
                   myDropzone.emit("complete", arr3[0]);
              
                  var dz_element_count = document.getElementsByClassName("dz-preview").length;
                  var son_dz_element = document.getElementsByClassName("dz-preview").item(dz_element_count - 1);
              
                  var dz_filename_element = son_dz_element.getElementsByClassName("dz-filename").item(0);
                  dz_filename_element.setAttribute("file_location",file);
                  dz_filename_element.setAttribute("thumbnail_file_location",thumbnail);
              
              
            }
            
            console.log(active_json);
          }
          
        }
       
 
    }
    
     function pmscontrol(obj)
  {
      
      document.getElementById("open_mymodal5").click();
    
      var obj2 = obj.parentElement;
      //console.log(obj2.innerHTML);

      var d = new Date();
      var n = d.getTime();  
    
      
      document.getElementById("active_pms").value = n;
      obj2.setAttribute("id",n);
    
      var active_val = document.getElementById(n).getElementsByTagName("textarea").item(0).value.trim();
      document.getElementById("modal_textarea").value = active_val;

      var active_case_val = document.getElementById(n).getElementsByTagName("input").item(0).value.trim();
    
      
      document.getElementById("active_case").value = active_case_val;
      if (active_case_val == "0")
      {
            set_software();
      }
      
      if (active_case_val == "1")
      {
            set_hardware();
      }
      
    
  }
    window.addEventListener('load', function () 
        {
        
            var height = window.innerHeight;
            
            document.getElementById("dropzone_form").style.height = (height - 244) + "px";
            document.getElementById("dropper").style.height = (height - 244) + "px";
            show_double_side_menu('<?= $qid ?>');
        })
 
   
    
    
    
  function set_software()
  {
      document.getElementById("active_case").value = "0";
      document.getElementById("a_software").className = "btn btn-info btn-size";
      document.getElementById("a_hardware").className = "btn btn-danger btn-size";
      document.getElementById("a_select").innerHTML = "Software Pms Selected";
  }
  
  function set_hardware()
  {
      document.getElementById("active_case").value = "1";
      document.getElementById("a_hardware").className = "btn btn-info btn-size";
      document.getElementById("a_software").className = "btn btn-danger btn-size";
      document.getElementById("a_select").innerHTML = "Hardware Pms Selected";
  }
  
  function update_pms(obj)
  {
      var obj2 = obj.parentElement;
      
      var active_pms = document.getElementById("active_pms").value;
      var active_case = document.getElementById("active_case").value;
      
      var val = obj2.getElementsByTagName("textarea").item(0).value.trim();
      
      var btn_software_selected = document.getElementById(active_pms).getElementsByClassName("btn_software_selected").item(0);
    
      var btn_hardware_selected = document.getElementById(active_pms).getElementsByClassName("btn_hardware_selected").item(0);
    
      var textarea = document.getElementById(active_pms).getElementsByTagName("textarea").item(0);
      textarea.value = val;
      textarea.style.display = "block";
    
    
      var inp_pms_control =  document.getElementById(active_pms).getElementsByTagName("input").item(0);
      inp_pms_control.value = active_case;
    
      active_case = parseInt(active_case);
      if (active_case == 0)
      {
          btn_software_selected.style.display = "block";
          btn_hardware_selected.style.display = "none";
      }
      if (active_case == 1)
      {
          btn_software_selected.style.display = "none";
          btn_hardware_selected.style.display = "block";
      }
    
  
    
    document.getElementById("close_btn5").click();
  }
  
  
  function countt()
  {
              var double_side_div = parseInt(document.getElementById("double_side_div").style.width);  
    if (double_side_div ==  0)
    {
        var els = document.getElementsByClassName("num_qty");
        if (els.length > 0)
        {
            var total  = 0;
            for (var i = 0; i < els.length;i++)
            {
                var selected_el = parseInt(els.item(i).value);
                if (selected_el > 0)
                {
                    total = total + selected_el;
                }
                
            }
            if (total > 0)
            {
                document.getElementById("step-amount").innerHTML = total;
            }
        }
        else
        {
            document.getElementById("step-amount").innerHTML  = 0;
        }
    }
  }
  
  
  
  
  function count_all(obj)
  {

    
    
    var element = obj.parentElement;
    element.remove();
    
    countt();

    
    
  }
  function btn_plus(obj)
  {
    var inp_element = obj.parentElement.parentElement.getElementsByClassName("num_qty").item(0);
    var value = inp_element.value.trim(); 
    if (value == '' || value == NaN){
      value = 0;
    }
    
    var plus_value = parseInt(value) + 1 ;
    var max_value = parseInt(document.getElementById("inp_qty").value);
    
    
    
    if (plus_value >= 0 && max_value >= plus_value ){
      inp_element.value = plus_value;
    }
    set_image_count();
  }

 function btn_plus2(obj)
  {
    var inp_element = obj.parentElement.parentElement.getElementsByClassName("double_qty").item(0);
    var value = inp_element.value.trim(); 
    if (value == '' || value == NaN){
      value = 0;
    }
    
    var plus_value = parseInt(value) + 1 ;
    var max_value = parseInt(document.getElementById("inp_qty").value);
    
    
    
    if (plus_value >= 0 && max_value >= plus_value ){
      inp_element.value = plus_value;
    }
    set_image_count2();
  }


  function btn_minus(obj)
  {
    var inp_element = obj.parentElement.parentElement.getElementsByTagName("input").item(0);
    var value = inp_element.value.trim();
    if (value == '' || value == NaN){
      value = 0;
    }
    
    var minus_value = parseInt(value) - 1 ;
    if (minus_value >= 0){
      inp_element.value = minus_value;
    }
    set_image_count();
    
    
  }

function btn_minus2(obj)
  {
    var inp_element = obj.parentElement.parentElement.getElementsByClassName("double_qty").item(0);
    var value = inp_element.value.trim();
    if (value == '' || value == NaN){
      value = 0;
    }
    
    var minus_value = parseInt(value) - 1 ;
    if (minus_value >= 0){
      inp_element.value = minus_value;
    }
    set_image_count2();
    
    
  }


  function if_images_uploaded()
  {
    var image_divs = document.getElementsByClassName("dz-image");
    var error = 0;
    var step_amount = parseInt(document.getElementById("step-amount").textContent);
    var total_amount = parseInt(document.getElementById("total_amount").textContent); 
        
    var double_side_div_gen = parseInt(document.getElementById("double_side_div").style.width);
      
      
    if (double_side_div_gen == 0)
    {
      for (var i = 0;i < image_divs.length;i++)
      {
        var active_img = image_divs.item(i).getElementsByTagName("img").item(0);
        var image_src = "";
        if (active_img.src)
        {
          image_src = active_img.src;
          if (image_src.indexOf("media/pattern/loading.gif") !== -1)
          {
            error = error + 1; 
          } 

        }
        else
        {
          error = error + 1;
        }
      } 
    }
      
    if (double_side_div_gen > 0)
    {
      if (step_amount !== total_amount)
      {
        error = 1;
      }
    }
    if (error == 0)
    {
      return true;
    }  
    else
    {
      return false;
    }
  }
  function rev_down(obj)
  {
      var value = obj.value.trim();
    if (value == '' || value == NaN){
      obj.value = 0;
    }
    set_image_count();
  }  
  function get_table_data(num)
  {
    if (if_images_uploaded() == false)
    {
            alert("All uploading must be finished before finishing.");
            return;
    }
      
      
      
            //window.top.location.reload();
      
           var dropzone_element = document.getElementById("dropzone_form");
           var dz_filenames = dropzone_element.getElementsByClassName("dz-filename");
            
           var double_side_div_width = parseInt(document.getElementById("double_side_div").style.width);
           
      
           var out_arr = new Array();
        
           if ( double_side_div_width == 0){
               for (var i = 0;i < dz_filenames.length;i++)
               {
                 var dz_element = dz_filenames.item(i);
                 var file_location = dz_element.getAttribute("file_location");
                 var thumbnail_file_location = dz_element.getAttribute("thumbnail_file_location");
                 var num_qty = dz_element.parentElement.parentElement.parentElement;
                 var inp_qty = num_qty.getElementsByClassName("num_qty").item(0).value;
                 var dz_size = dz_element.parentElement.getElementsByClassName("dz-size").item(0).getElementsByTagName("span").item(0).textContent;
                 
                 var pms_element = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("div_pms").item(0);
                 
                 var pms_element_textarea = pms_element.getElementsByTagName("textarea").item(0).value.trim();
                 var pms_element_case = pms_element.getElementsByClassName("inp_pms_control").item(0).value.trim();
                 
                 
                 
                 var new_arr = new Array();
                 new_arr.push(file_location);
                 new_arr.push(thumbnail_file_location);
                 new_arr.push(dz_size);
                 new_arr.push(inp_qty);
                 new_arr.push(pms_element_textarea);
                 new_arr.push(pms_element_case);
                 
                 out_arr.push(new_arr);
               } 
           }
            
           if (double_side_div_width > 0)
           {
              var table_element = document.getElementById("table_double_side");
             
              var trs =  table_element.getElementsByTagName("tr");
              for (var j = 1;j  < trs.length;j++)
              {
                  var front_image_thumb_td = trs.item(j).getElementsByTagName("td").item(1);
                  var front_pms = front_image_thumb_td.getElementsByClassName("div_pms").item(0);
                  var front_pms_textarea =  front_pms.getElementsByTagName("textarea").item(0).value.trim();
                  var front_pms_case     =  front_pms.getElementsByClassName("inp_pms_control").item(0).value.trim();   
                
                  var front_image_str = "";
                  var front_image_size = "";
                  var back_image_size = "";
                
                
                  if (front_image_thumb_td.getElementsByTagName("img").length > 0)
                  {
                      front_image_str = front_image_thumb_td.getElementsByTagName("img").item(0).src;
                  };
                  
                  var front_file_str = "";
                  if (front_image_str.length > 0){
                    front_file_str = front_image_thumb_td.getElementsByClassName("file").item(0).innerHTML;
                    front_image_size = front_image_thumb_td.getElementsByClassName("tbl_size").item(0).value;
                    
                      if (front_file_str == null){
                          front_file_str = '';
                      }  
                  }
                
                  var back_image_thumb_td  = trs.item(j).getElementsByTagName("td").item(2);
                  var back_pms = back_image_thumb_td.getElementsByClassName("div_pms").item(0);
                
                  var back_pms_textarea =  back_pms.getElementsByTagName("textarea").item(0).value.trim();
                  var back_pms_case     =  back_pms.getElementsByClassName("inp_pms_control").item(0).value.trim();  
                  
                
                  var back_image_str = "";
                  if (back_image_thumb_td.getElementsByTagName("img").length > 0)
                  {
                      back_image_str = back_image_thumb_td.getElementsByTagName("img").item(0).src;
                      back_image_size = back_image_thumb_td.getElementsByClassName("tbl_size").item(0).value;
                  };
                  
                  var back_file_str = "";
                  if (back_image_str.length > 0){
                      back_file_str = back_image_thumb_td.getElementsByClassName("file").item(0).innerHTML;
                      if (back_file_str == null){
                          back_file_str = '';
                      }
                  }
                
                  var quantity_td          = trs.item(j).getElementsByTagName("td").item(3).getElementsByTagName("input").item(0).value;
                
                 var new_arr = new Array();
                 new_arr.push(front_image_str);
                 new_arr.push(front_file_str);
                 new_arr.push(front_image_size);
                
                 new_arr.push(back_image_str);
                 new_arr.push(back_file_str);
                 new_arr.push(back_image_size);  
                
                 new_arr.push(front_pms_textarea);
                 new_arr.push(front_pms_case);
                
                 new_arr.push(back_pms_textarea);
                 new_arr.push(back_pms_case); 
                
                 new_arr.push(quantity_td); 
                
                 out_arr.push(new_arr);
                
                  
                  
              }
              
           }
      
      
      
          console.log(out_arr);

           var myJSON = JSON.stringify(out_arr);
       console.log(myJSON);
      

          
      if (myJSON !== '[]'){
              var link = location.protocol + '//' + location.host + '/code/productionprocess/fileupload/settabledata.php';
           

            jQuery.post(link,
            {
                qid: num,
                im: myJSON
                
            },
              function(data, status){
               console.log(data);
              
              
           
                var obj = JSON.parse(data);
                var stat = obj.stat;
              
     
                if (stat == "ok"){


                    //document.getElementById("div_sbl_" + num).innerHTML = '<a class="btn btn-success" style="display: block">afdrukken geaccepteerd</a></div>';
                    document.getElementById("div_tbl_" + num).innerHTML = "";
                    document.getElementById("div_tbl_" + num).innerHTML = obj.table_html;
                  
                  
                  
                 // parent.document.getElementById("close_btn").click();
               
               
window.close();

                  
                }
                if (stat == "fail"){
                    var msg = obj.msg;
                    document.getElementById("exampleModal2_body").innerHTML = "<a>" + msg + "</a>";
                    document.getElementById("btn_file_error2").click();
                }  
              
              
                document.getElementById("div_tbl_" + num).innerHTML = obj.table_html;
               
              
              });
      }
      else{
          document.getElementById("btn_file_error").click();
        //alert("You havent added any file");
      }
    }
  function set_thumbnail(file_name,file_long_name,converted_thumbnail){

     var dz_filenames  = document.getElementsByClassName("dz-filename");
      
                for (var i = 0;i < dz_filenames.length;i++)
                {
                    var span_text = dz_filenames.item(i).getElementsByTagName("span").item(0).textContent;
                   
                  
                    if (span_text == file_name){
                            dz_filenames.item(i).setAttribute("file_location",file_long_name);
                            dz_filenames.item(i).setAttribute("thumbnail_file_location",converted_thumbnail);
                            var par_elem = dz_filenames.item(i).parentElement.parentElement;
                            par_elem.parentElement.getElementsByClassName("div_file_right").item(0).style.display = "none";   
                            var img_element = par_elem.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);

                            var img = new Image();
                            img.onload = function() {
                                    var width_rate = this.width / 120;
                                    var height_rate = this.height / 120;



                                    var rate = Math.max(width_rate,height_rate);

                                    var width_a = (120 - (this.width / rate)) / 2;
                                    var height_a = (120 - (this.height / rate)) / 2;



                                    img_element.src = converted_thumbnail;
                                    img_element.style.marginLeft = width_a + "px";
                                    img_element.style.marginTop = height_a + "px";


                            }
                      img.src = converted_thumbnail;
                    }
                  
                  
                }
  }
    function delete_double_side_bar(obj)
    {
        var tr_element = obj.parentElement.parentElement;
        var table_element = document.getElementById("table_double_side");
    
        table_element.deleteRow(tr_element.rowIndex);
        set_image_count();
    } 
    function show_double_side_menu(num)
    {
      console.log("show_double_side_menu_cart1.js"); 
      
      
      removefiles();
        
        setTimeout(function()
                   {
         
                        

                        var srch = document.getElementById("inp_doubleside_count").value;
                        
                     
                          
                         var modal_body_width  = screen.availWidth ;
                         var modal_body_height = screen.availHeight;
                         var usable_height = document.getElementById("dropzone_form").offsetHeight;
                  
                    
                       var ht = document.getElementById("dropzone_form").style.height;
                          
                            
                            document.getElementById("double_side_div").style.height =  ht;
          
                        if (modal_body_height < 300){
                            show_double_side_menu(num);
                        }
                        if (srch == "1"){
                            console.log(srch);
                            var div_tbl = document.getElementById("div_tbl_" + num);
                            
                          
                            var double_side_div = modal_body_width / 2;
                            var dropzone_width  = (modal_body_width / 2) - 20;


                            jQuery('.div_file_right').hide();
                            document.getElementById("double_side_div").style.width = double_side_div + "px";
                            document.getElementById("double_side_div").style.display = "block";
                            
                            jQuery("#dropzone_form").width(dropzone_width);
                            jQuery(".dropzone").width(dropzone_width - 40);
                            
                            
                            var usable_height2 = parseInt(usable_height) - 60;
                            
                            
                            jQuery(".dropzone").height(usable_height2);
                          
                            //jQuery("#drop_layer").width(dropzone_width);
                            //jQuery("#drop_layer").height(usable_height);
                          
                          
                            //alert(obj.innerHTML);
                          
                            
                            
                            var item_qty = '<?= $qty ?>';
                            item_qty = parseInt(item_qty);
                         
                          
                          
                          
                          
                          
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML = "";
                            var table_html = "";
                            
                          if (div_tbl.innerHTML.length == 0)
                          {
                            
                            if (item_qty > 3){
                              //item_qty = 3;
                            }
                            for (var i = 0;i < item_qty;i++)
                            {
                              var translate_1 = document.getElementById("translate_1").value;
                              var translate_2 = document.getElementById("translate_2").value;
                              var translate_3 = document.getElementById("translate_3").value;
                              
                              table_html += `<tr>
                                                    <td style="width:5%">` + (i + 1) + `</td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" />       
                                                      <div class="file" style="display:none"></div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);
                                                                                border:2px dashed transparent" class="td_image_front"  
                                                                              ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
                                                        <div class="div_pms" style="display:block;margin-top:10px">
                                                            <a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">` + translate_1 + `</a>
                                                            <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_2 + `</a>
                                                            <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_3 + `</a>

                                                            <textarea style="width:100%;height:80px;display:none"></textarea>
                                                            <input type="hidden" class="inp_pms_control" value="0">
                                                        </div>
                                                    </td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" />  
                                                      <div class="file" style="display:none"></div>
                                                      <div  style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);
                                                              border:2px dashed transparent"  class="td_image_back" 
                                                              ondragover="allowDrop(event)" ondrop="drop(event,this)">          
                                                        <center>Achterkant<br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
                                                        <div class="div_pms" style="display:block;margin-top:10px;">
                                                            <a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">` + translate_1 + `</a>
                                                            <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_2 + `</a>
                                                            <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_3 + `</a>
                                                            <textarea style="width:100%;height:80px;display:none"></textarea>
                                                            <input type="hidden" class="inp_pms_control" value="0">
                                                        </div>
                                                    </td>
                                                    <td style="text-align:center;width:15%">
                                                      <input type="text" style="width:50px;text-align:center" class="double_qty" value="1" disabled />

                                                      <div style="margin-top:10px">
                                                          <button class="glyphicon glyphicon-minus btn btn-danger" style="width:40px" onclick="btn_minus2(this)"></button>
                                                          <button class="glyphicon glyphicon-plus btn btn-danger" style="width:40px" onclick="btn_plus2(this)"></button>


                                                      </div>
                                                      <a class="glyphicon glyphicon-trash" style="font-size: 1.4em;margin-top:10px;cursor:pointer" onclick="delete_double_side_bar(this)"></a>

                                                    </td>
                                                </tr>`;
                            }  
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML = "";
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML =    table_html; 
                          }
                          else
                          {
                              var div_tbl_table = div_tbl.getElementsByTagName("table").item(0);
                              
                              var div_tbl_table_trs =  div_tbl_table.getElementsByTagName("tr");
                              
                              var tr_length = (div_tbl_table_trs.length - 1) / 2;
                            
                           var arr = new Array();
                           var arr3 = new Array(); 
                           var arr4 = new Array(); 
                           var files = new Array(); 
                            
                         
                            
                           for (var d = 1;d < div_tbl_table_trs.length;d++)
                           {
                                var active_td1 =  div_tbl_table_trs.item(d).getElementsByTagName("td").item(1);
                                
                                var pms_textarea = active_td1.getElementsByClassName("inp_pms_textarea").item(0).value.trim();
                                var pms_case     = active_td1.getElementsByClassName("inp_pms_case").item(0).value.trim();
                             
                                alert(pms_textarea);
                             
                             
                                var active_inp_size = active_td1.getElementsByClassName("inp_size").item(0).value;
                                var size_type = active_inp_size.split(" ")[1].trim();
                                var size = parseFloat(active_inp_size.split(" ")[0].trim()); 
                             
                                var file_size = 0;
                                if (size_type == 'KB'){
                                    file_size = size * 1024;
                                }
                                if (size_type == 'MB'){
                                    file_size = size * 1024 * 1024;
                                }
                                   if (size_type == 'GB'){
                                    file_size = size * 1024 * 1024 * 1024;
                                }
                             
                                
                             
                                var active_thumbnail = active_td1.getElementsByTagName("img").item(0).getAttribute("src");
                                
                                if (active_thumbnail.length > 0){
                                    active_thumbnail = active_thumbnail.split("?")[0];
                                }
                                   
                             
                             
                                var active_file      = active_td1.getElementsByTagName("a").item(0).href;
                                var active_qty = div_tbl_table_trs.item(d).getElementsByTagName("td").item(2).textContent;
                              
                   
                             
                        
                                
                                
                                var active_short = active_file.split("/")[active_file.split("/").length - 1];
                             
                            
                             
                              
                                var arr_mtn = {};
                                arr_mtn["size"]         = active_inp_size;
                                arr_mtn["thumbnail"]    = active_thumbnail;
                                arr_mtn["file"]         = active_file;
                                arr_mtn["qty"]          = active_qty;
                                arr_mtn["pms_textarea"] = pms_textarea;
                                arr_mtn["pms_case"]     = pms_case;
                             
                             
                                var arr2 = {};
                                arr2["name"] = active_short;
                                arr2["size"] = file_size;
                             
                                var arr_20 = {};
                                arr_20["file"] = active_file;
                                arr_20["short_file"] = active_short;
                                arr_20["thumbnail"] = active_thumbnail;
                                arr_20["pms_textarea"] = pms_textarea;
                                arr_20["pms_case"] = pms_case;
                            
                                
                             if (modal_body_height > 300){
                               var n = files.includes(active_file);
                               if (n == false){
                                 files.push(active_file);
                                 arr3.push(arr2);
                                 arr4.push(arr_20);
                                 
                                 
                                 
                               }
                               
                               
                               
                               
                               
                             }
                             
                                jQuery(".div_file_right").hide();
                             
                                setTimeout(function(){jQuery("#dropzone_form .div_pms").hide()},300);
                             
                                arr.push(arr_mtn);
                             
                           } 
                            
                            
                            for (i = 0; i < arr3.length; i++) {
                                myDropzone.emit("addedfile", arr3[i]);
                                //myDropzone.emit("thumbnail", existingFiles[i], "/image/url");
                                myDropzone.emit("complete", arr3[i]);                
                            }
                    
                            
                            for (var j = 0;j < arr4.length;j++)
                            {
                                var active_arr4 = arr4[j];
                                var file = active_arr4["file"];
                                var short_file = active_arr4["short_file"];
                                var thumbnail = active_arr4["thumbnail"];
                                var pms_textarea = active_arr4["pms_textarea"];
                                var pms_case = active_arr4["pms_case"];
                              
                                alert(pms_textarea);
                              
                                setTimeout(set_thumbnail(short_file,file,thumbnail),100);
                                
                            }
                            
                            set_image_count2();
                            
                          //document.getElementById("step-amount").textContent = tr_length;
                           
                            console.log(arr);
                            
                           for (var b = 0;b < tr_length;b++)
                            {
                               var active_front_arr = arr[ 2  * b];
                               var back_front_arr = arr[(2 * b) + 1];
                              
                              
                                var front_file_size = active_front_arr["size"];
                                var front_thumbnail = active_front_arr["thumbnail"];
                                var front_file      = active_front_arr["file"];
                                var front_qty       = active_front_arr["qty"];
                              
                                var front_pms_textarea    = active_front_arr["pms_textarea"];
                                var front_pms_case    = active_front_arr["pms_case"];
                              
                                var front_pms_textarea_display = "none";
                                var front_software_selected_display    = "none";
                                var front_hardware_selected_display    = "none";
                              
                                if (front_pms_textarea.length > 0)
                                {
                                    if (parseInt(front_pms_case) == 0)
                                    {
                                         front_software_selected_display    = "block";
                                         front_hardware_selected_display    = "none";
                                    }
                                    if (parseInt(front_pms_case) == 1)
                                    {
                                         front_software_selected_display    = "none";
                                         front_hardware_selected_display    = "block";
                                    }
                                    front_pms_textarea_display = "block";
                                }
                              
                                var front_thumbnail_str = "<img src='" + front_thumbnail + "' style='max-width:196px;max-height:196px' />";
                              
                                var back_file_size = back_front_arr["size"];
                                var back_thumbnail = back_front_arr["thumbnail"];
                                var back_file      = back_front_arr["file"];
                                var back_qty       = back_front_arr["qty"];
                                var back_pms_textarea    = back_front_arr["pms_textarea"];
                                var back_pms_case        = back_front_arr["pms_case"];
                              
                                var back_thumbnail_str = "<img src='" + back_thumbnail + "' style='max-width:196px;max-height:196px' />";
                              
                              
                                var back_pms_textarea_display = "none";
                                var back_software_selected_display = "none";
                                var back_hardware_selected_display = "none";
                              
                                
                                
                                if (back_pms_textarea.length > 0)
                                {
                                    back_pms_textarea_display = "block";
                                     if (parseInt(back_pms_case) == 0)
                                    {
                                         back_software_selected_display    = "block";
                                         back_hardware_selected_display    = "none";
                                    }
                                    if (parseInt(back_pms_case) == 1)
                                    {
                                         back_software_selected_display    = "none";
                                         back_hardware_selected_display    = "block";
                                    } 
                                  
                                }
                              
                                var ttranslate_1 = document.getElementById("translate_1").value; 
                                var ttranslate_2 = document.getElementById("translate_2").value; 
                                var ttranslate_3 = document.getElementById("translate_3").value; 
                              
                              
                              
                              
                              
                                table_html += `<tr>
                                                    <td style="width:5%">` + (b + 1) + `</td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" value= "` + front_file_size + `" />       
                                                      <div class="file" style="display:none">` + front_file + `</div>
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray;text-align:center" class="td_image_front"  
ondragover="allowDrop(event)" ondrop="drop(event,this)">` + front_thumbnail_str + `</div>
<div class="div_pms" style="display:block;margin-top:10px">
  <a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">` + ttranslate_1 + `</a>
  <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:` + front_software_selected_display + `" >` + ttranslate_2 + `</a>
  <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:` + front_hardware_selected_display + `" >` + ttranslate_3 + `</a>
  <textarea style="width:100%;height:80px;display:` + front_pms_textarea_display +  `">` + front_pms_textarea +  `</textarea>
  <input type="hidden" class="inp_pms_control" value="` + front_pms_case +  `">
</div>
                                                    </td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" value= "` + back_file_size + `" />  
                                                      <div class="file" style="display:none">` + back_file + `</div>
                                                      <div  style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray;text-align:center"  class="td_image_back" 
ondragover="allowDrop(event)" ondrop="drop(event,this)">` + back_thumbnail_str + `</div>
<div class="div_pms" style="display:block;margin-top:10px">
  <a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">` + ttranslate_1 + `</a>
  <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:` + back_software_selected_display + `" >` + ttranslate_2 + `</a>
  <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:` + back_hardware_selected_display + `" >` + ttranslate_3 + `</a>
  <textarea style="width:100%;height:80px;display:` + back_pms_textarea_display +  `">` + back_pms_textarea +  `</textarea>
<input type="hidden" class="inp_pms_control" value="` + back_pms_case +  `"></div>
                                                    </td>
                                                    <td style="text-align:center;width:15%">
                                                      <input type="text" style="width:50px;text-align:center" class="double_qty" value="` + back_qty + `" disabled />

                                                      <div style="margin-top:10px">
                                                          <button class="glyphicon glyphicon-minus btn btn-danger" style="width:40px" onclick="btn_minus2(this)"></button>
                                                          <button class="glyphicon glyphicon-plus btn btn-danger" style="width:40px" onclick="btn_plus2(this)"></button>


                                                      </div>
                                                      <a class="glyphicon glyphicon-trash" style="font-size: 1.4em;margin-top:10px;cursor:pointer" onclick="delete_double_side_bar(this)"></a>

                                                    </td>
                                                </tr>`;
                            } 
                            
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML = "";
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML =    table_html; 
                            
                          }
                          
                          
                          
                          
                              
                          
                            
                                      
                               
                            
                
                          
                          
                          
                        }
          
                         if (srch == "0"){
                             

                            var double_side_div = 0;
                            var dropzone_width  = modal_body_width - 44;
                           
                           jQuery(".dz-preview").css("border:1px dashed");
                           jQuery(".dz-preview").css("padding:5px");
                          

                           document.getElementById("double_side_div").style.width = double_side_div + "px";
                            jQuery(".dropzone").width(dropzone_width);
                            jQuery(".dropzone").height(usable_height - 85);
                           
                            jQuery("#drop_layer").width(dropzone_width);
                            jQuery("#drop_layer").height(usable_height - 85);
                           
                            jQuery("#double_side_div").height(usable_height - 85);
                           
                           
                            var div_tbl_html = document.getElementById("div_tbl_" + num).innerHTML;
                            if (div_tbl_html.length > 0)
                            {
                              var div_tbl_table = document.getElementById("div_tbl_" + num);

                                          var div_tbl_table_trs =  div_tbl_table.getElementsByTagName("tr");



                                       var arr = new Array();
                                       var arr30 = new Array(); 
                                       var arr40 = new Array(); 
                                       var files = new Array(); 


                                        //document.getElementById("step-amount").textContent = div_tbl_table_trs.length - 1;
                                       for (var e = 1;e < div_tbl_table_trs.length;e++)
                                       {
                                            var active_td1 =  div_tbl_table_trs.item(e).getElementsByTagName("td").item(1);
                                            var active_inp_size = active_td1.getElementsByClassName("inp_size").item(0).value;
                                            var size_type = active_inp_size.split(" ")[1].trim();
                                            var size = parseFloat(active_inp_size.split(" ")[0].trim()); 

                                            var file_size = 0;
                                            if (size_type == 'KB'){
                                                file_size = size * 1024;
                                            }
                                            if (size_type == 'MB'){
                                                file_size = size * 1024 * 1024;
                                            }
                                               if (size_type == 'GB'){
                                                file_size = size * 1024 * 1024 * 1024;
                                            }



                                            var active_thumbnail = active_td1.getElementsByTagName("img").item(0).getAttribute("src");
                                            var active_file      = active_td1.getElementsByTagName("a").item(0).href;
                                            var active_qty = div_tbl_table_trs.item(e).getElementsByTagName("td").item(2).textContent;

                                            var pms_textarea_item = div_tbl_table_trs.item(e).getElementsByTagName("td").item(1).getElementsByClassName("inp_pms_textarea").item(0); 
                                            var pms_case_item = div_tbl_table_trs.item(e).getElementsByTagName("td").item(1).getElementsByClassName("inp_pms_case").item(0);

                                            var pms_textarea_value = pms_textarea_item.value;
                                            var pms_case_value = pms_case_item.value;


                                            var active_short = active_file.split("/")[active_file.split("/").length - 1];



                                            var mtn = active_inp_size + "|" + active_thumbnail + "|" + active_file + "|" + active_qty;
                                            var arr2 = {};
                                            arr2["name"] = active_short;
                                            arr2["size"] = file_size;

                                            var arr_20 = {};
                                            arr_20["file"]        = active_file;
                                            arr_20["short_file"]  = active_short;
                                            arr_20["thumbnail"]   = active_thumbnail;
                                            arr_20["qty"]         = active_qty;
                                            arr_20["pms_textarea"]     = pms_textarea_value;
                                            arr_20["pms_case"]         = pms_case_value;


                                         if (modal_body_height > 300){
                                           var n = files.includes(active_file);
                                           if (n == false){
                                             files.push(active_file);
                                             arr30.push(arr2);
                                             arr40.push(arr_20);



                                           }





                                         }


                                            arr.push(mtn);

                                       } 
                                        

                                        for (i = 0; i < arr30.length; i++) {
                                            myDropzone.emit("addedfile", arr30[i]);
                                            //myDropzone.emit("thumbnail", existingFiles[i], "/image/url");
                                            myDropzone.emit("complete", arr30[i]);                
                                        }

                                        for (var j = 0;j < arr40.length;j++)
                                        {
                                            var active_arr40 = arr40[j];
                                            var file = active_arr40["file"];
                                            var short_file = active_arr40["short_file"];
                                            var thumbnail = active_arr40["thumbnail"];
                                            var qty       = active_arr40["qty"];
                                            var pms_textarea       = active_arr40["pms_textarea"];
                                            var pms_case       = active_arr40["pms_case"];

                                            console.log(j);
                                          
                                          
                                            setTimeout(set_thumbnail2(short_file,file,thumbnail,qty,pms_textarea,pms_case),200);
                                            
                                        }
                              set_image_count();

                            }
                           
                                        
                           
                           
                        }

        },100);    
      
    }

 function set_thumbnail2(file_name,file_long_name,converted_thumbnail,qty,pms_textarea,pms_case){
    
     console.log("set_thumbnail2"); 
    
     var dz_filenames  = document.getElementsByClassName("dz-filename");
                for (var i = 0;i < dz_filenames.length;i++)
                {
                    var span_text = dz_filenames.item(i).getElementsByTagName("span").item(0).textContent;
                   
                  
                    if (span_text == file_name){
                      dz_filenames.item(i).setAttribute("file_location",file_long_name);
                      dz_filenames.item(i).setAttribute("thumbnail_file_location",converted_thumbnail);
                      
                      var pms_element = dz_filenames.item(i).parentElement.parentElement.parentElement.getElementsByClassName("div_pms").item(0);
                     if (pms_textarea){   
                      if (pms_textarea.length > 0)
                      {
                          var btn_software_selected = pms_element.getElementsByClassName("btn_software_selected").item(0);
                          var btn_hardware_selected = pms_element.getElementsByClassName("btn_hardware_selected").item(0);
                        
                          var pms_textarea_element = pms_element.getElementsByTagName("textarea").item(0);
                          pms_textarea_element.value = pms_textarea;
                          
                          var pms_case_element = pms_element.getElementsByClassName("inp_pms_control").item(0);
                          pms_case_element.value = pms_case;
                        
                          pms_element.style.display = "block";
                          pms_textarea_element.style.display = "block";
                        
                          pms_case = parseInt(pms_case);
                          
                          if (pms_case == 0)
                          {
                              btn_software_selected.style.display = "block";
                              btn_hardware_selected.style.display = "none";
                          }
                          if (pms_case == 1)
                          {
                              btn_software_selected.style.display = "none";
                              btn_hardware_selected.style.display = "block";
                          }
                      }
                     }  
                      
                      var par_elem = dz_filenames.item(i).parentElement.parentElement;
                      par_elem.parentElement.getElementsByClassName("div_file_right").item(0).getElementsByClassName("num_qty").item(0).value = qty;
                      
                      par_elem.parentElement.getElementsByClassName("div_file_right").item(0).style.display = "block";   
                      var img_element = par_elem.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);
                      
                      var img = new Image();
                      img.onload = function() {
                              var width_rate = this.width / 120;
                              var height_rate = this.height / 120;



                              var rate = Math.max(width_rate,height_rate);

                              var width_a = (120 - (this.width / rate)) / 2;
                              var height_a = (120 - (this.height / rate)) / 2;



                              img_element.src = converted_thumbnail;
                              img_element.style.marginLeft = width_a + "px";
                              img_element.style.marginTop = height_a + "px";
                        
                        
                      }
                      img.src = converted_thumbnail;
                    }
                  
                  
                }
  }
  


     function drag_over(){
    document.getElementById("drop_layer").style.display = "none";
    console.log("drag over");
  }
  
    function allowDrop(ev) {
    ev.preventDefault();
  } 
    function drop(ev,obj) {
  ev.preventDefault();
    
  var obje;  
 
  if (obj.className == 'td_image_front' || obj.className == 'td_image_back'){
    obj.innerHTML = "";
    obje = obj;
  }
  
  var obj1 = obj.parentElement;
   if (obj1.className == 'td_image_front' || obj1.className == 'td_image_back'){
    obj1.innerHTML = "";
    obje = obj1; 
  }   
  var obj2 = obj1.parentElement;
   if (obj2.className == 'td_image_front' || obj2.className == 'td_image_back'){
    obj2.innerHTML = "";
    obje = obj2; 
  }   
  
  var obj3 = obj2.parentElement;
   if (obj3.className == 'td_image_front' || obj3.className == 'td_image_back'){
    obj3.innerHTML = "";
    obje = obj3; 
  }  
    
 var data = ev.dataTransfer.getData("text");
 if (data == ''){
    if (document.getElementById("inp_img"))
    {
        data = document.getElementById("inp_img").value;
    }
   
 }   
    

    
    var img_html = "";
    
    var img = new Image();
    img.onload = function() {
        var img_width = this.width;
        var img_height = this.height;
        
        if (img_width == img_height){
          var rate = parseFloat(img_width / 196);
          
          var new_width = img_width / rate;
          var new_height = img_height / rate;
          
          img_html = "<img src='" + data + "' style='max-width:196px;max-height:196px' />";
        }
        
        if (img_width > img_height){
          var rate = parseFloat(img_width / 196);
          
          var new_width = img_width / rate;
          var new_height = img_height / rate;
          
          var diff = (196 - new_height) / 2 ;
          img_html = "<img src='" + data + "' style='max-width:196px;max-height:196px;margin-top:" + diff +  "px' />";
            
          
        }
        
        if (img_width < img_height)
        {
          var rate = parseFloat(img_height / 196);
          
          var new_width = img_width / rate;
          var new_height = img_height / rate;
          var diff = (196 - new_width) / 2 ;
          img_html = "<img src='" + data + "' style='max-width:196px;max-height:196px;margin-left:" + diff +  "px' />";
        }
      
        obje.innerHTML = img_html;
        var file_loc = get_file_location(data);
        var file_size = get_file_size(data);
       
        var obje2 = obje.parentElement.getElementsByClassName("file").item(0);
        obje2.innerHTML = file_loc;
      
        var obje3 = obje.parentElement.getElementsByClassName("tbl_size").item(0);
        obje3.value = file_size;
      
      
      }
        img.src = data;
        set_image_count2();
    }
  
     function removefiles(){
    var files = document.getElementsByClassName("dz-remove");
    for (var i = 0;i < files.length;i++){
      var obj = files.item(0);
      obj.click();
     
    }
  }
    function get_file_location(thumbnail_file_location){
      var dzs = document.getElementsByClassName("dz-filename");
      var file_location = "";
      for (var i = 0;i < dzs.length;i++)
      {
          var f_location  = dzs.item(i).getAttribute("file_location");
          var tf_location = dzs.item(i).getAttribute("thumbnail_file_location");
          if (tf_location == thumbnail_file_location){
            file_location = f_location;
          }
      }
    
      if (file_location === ''){
        alert("There is no file for thumbnail '" + thumbnail_file_location + "'");
        
        
      }
      else 
      {
          return  file_location; 
      }
    
  }
    function get_file_size(thumbnail_file_location){
      var dzs = document.getElementsByClassName("dz-filename");
      var file_size = "";
      for (var i = 0;i < dzs.length;i++)
      {
          var f_location  = dzs.item(i).getAttribute("file_location");
          var tf_location = dzs.item(i).getAttribute("thumbnail_file_location");
          if (tf_location == thumbnail_file_location){
            file_size = dzs.item(i).parentElement.getElementsByClassName("dz-size").item(0).getElementsByTagName("span").item(0).textContent;;
          }
         
      }
      return file_size;
  }
    
    function set_image_count(){
    setTimeout(function(){
            var gen = parseInt(document.getElementById("double_side_div").style.width);
            if (gen == 0){

              var count = 0;
              var num_qtys = document.getElementsByClassName("num_qty");
              for (var i = 0;i < num_qtys.length;i++){
                var qty = parseInt(num_qtys.item(i).value);

                count = count + qty;
              }
                document.getElementById("step-amount").textContent = count;

            }
            else
            {
                  var table = document.getElementById("table_double_side");
                  var img_count = 0;

                  var tr_s = table.getElementsByTagName("tr");
                  for (var i = 1;i < tr_s.length;i++)
                  {
                       var active_tr = tr_s.item(i);
                      var front_count = 0;
                      if (active_tr.getElementsByClassName("td_image_front").item(0).getElementsByTagName("img").length > 0){
                          front_count = 1;
                      }


                      var back_count = 0;
                      if (active_tr.getElementsByClassName("td_image_back").item(0).getElementsByTagName("img").length > 0){
                          back_count = 1;
                      }
                      console.log("front count----" + front_count);
                      console.log("back count----" + back_count);


                       if (front_count == 1 && back_count == 1){
                          var input_value =  parseInt(active_tr.getElementsByTagName("input").item(2).value);

                          img_count = img_count + input_value;
                          document.getElementById("step-amount").textContent = img_count;
                       } 
                  }



            }
      
      
      
    },100);
}


    function set_image_count2(){
    setTimeout(function(){
                  var table = document.getElementById("table_double_side");
                  var img_count = 0;

                  var tr_s = table.getElementsByTagName("tr");
                  for (var i = 1;i < tr_s.length;i++)
                  {
                       var active_tr = tr_s.item(i);
                      var front_count = 0;
                      if (active_tr.getElementsByClassName("td_image_front").item(0).getElementsByTagName("img").length > 0){
                          front_count = 1;
                      }


                      var back_count = 0;
                      if (active_tr.getElementsByClassName("td_image_back").item(0).getElementsByTagName("img").length > 0){
                          back_count = 1;
                      }
                      console.log("front count----" + front_count);
                      console.log("back count----" + back_count);


                       if (front_count == 1 && back_count == 1){
                          var input_value =  parseInt(active_tr.getElementsByClassName("double_qty").item(0).value);

                          img_count = img_count + input_value;
                          
                       } 
                  }

      document.getElementById("step-amount").textContent = img_count;
      
      
    },100);
}



    function clear_right()
    {
         var double_side_count = document.getElementById("inp_doubleside_count").value;
        if (double_side_count == "1")
        {
             jQuery('.div_file_right').hide();
        }
    }
    
    function add_percent_area(file_name){
        setTimeout(clear_right,100);
        
      var element           = document.getElementById(file_name);
      var progress_element  = element.getElementsByClassName("dz-image").item(0);
      
      var progress_html = `<div class='c100 p0' class='div_loading_progress'>
                                    <span class="span_progress">0%</span>
                                    <div class='slice'>
                                      <div class='bar'></div>
                                      <div class='fill'></div>
                                    </div>
                                  </div>`;
      var progress_element_html = progress_element.innerHTML;
           
      progress_element.innerHTML = progress_element_html + progress_html;
  }
    
      function upload_percent(file_name,percent){
        var element           = document.getElementById(file_name);
        
        var div_loading_progress_element  = element.getElementsByClassName("c100").item(0);
        var span_progress_element         = element.getElementsByClassName("span_progress").item(0);
        
        div_loading_progress_element.className = "c100 p" + parseInt(percent);
        span_progress_element.innerHTML        = percent + "%";
        
        

  }
  function set_info(file)
  {
    var file_name = file.upload.filename;
    var prev_el = document.getElementById(file_name);

    var dz_filename = prev_el.getElementsByClassName("dz-filename");
    if (dz_filename.length > 0)
    {
        
        var file_location = dz_filename.item(0).getAttribute("file_location");
        if (file_location !== null)
        {
          var link = location.protocol + '//' + location.host + "/code/productionprocess/getdat.php";
          prev_el.getElementsByClassName("div_info").item(0).style.display = "block";
          prev_el.getElementsByClassName("div_info").item(0).innerHTML = "getting file data.please wait";
          jQuery.post(link,
          {
            m: "getfiledata",  
            f: file_location
          },
          function(data, status)
          {
              if (data)
              {
                  var json = JSON.parse(data);
                  prev_el.getElementsByClassName("div_info").item(0).style.display = "block";
                  var width = parseFloat(json.width);
                  var height = parseFloat(json.height);
                  var rate = width / height;
                  var dpi    = json.dpi;
                  if (dpi == null)
                  {
                      dpi = 0;
                  }
                  if (dpi == NaN)
                  {
                      dpi = 0;
                  }
                  dpi = parseInt(dpi);
                  
                  var _width = parseFloat(document.getElementById("inp_width").value);
                  var _height = parseFloat(document.getElementById("inp_height").value);
                  var _rate   = _width / _height;
                  
                  
                  var new_dpi;
                  if (width > _width)
                  {
                      
                  }
                  else
                  {
                      var w_rate = _width / width;
                      if (dpi > 0)
                      {
                          dpi = dpi / w_rate;
                      }
                      
                  }
                  var error = "";
                  if (dpi < 72)
                  {
                      error = "resolution error.dpi must be greater 72";
                  }
                  var ht = `<ul>
                                <li><a>Width : ` + width + `cm</a></li>
                                <li><a>Height : ` + height + `cm</a></li>
                                <li><a>Dpi : ` + dpi + `</a><div class="div_error">`  + error  + `</div></li>
                                
                            </ul>`;
                  prev_el.getElementsByClassName("div_info").item(0).innerHTML = ht;          
              }
              
                
       
          });

        }
    }
    
  
  }
  
     function create_thumbnail(file){
        countt(); 
       var qid   = document.getElementById("inp_qid").value;
       var site  = "ttrepro";
       var c     = document.getElementById("inp_c").value;
        
       var file_extension = file.name.split('.').pop();
       var uuidd = file.upload.uuid;
       var new_file_name = qid + "-" + site + "-" + c + "-" + uuidd + "." + file_extension;
     
       
       var element = document.getElementById(new_file_name); 
       var img_element = element.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);
       
       
       
      img_element.src = location.protocol + "//" + location.host + "/code/productionprocess/fileupload/images/LoaderIcon.gif";
       var link = location.protocol + '//' + location.host + "/code/productionprocess/createthumbnail.php";
      
     
      jQuery.post(link,
          {
            c: c,
            site: site,
            qid: qid,
            fn: new_file_name,
            uid: uuidd
          },
          function(data, status){
              console.log(data);
            add_new_file(data);          
            
       
      });
    
     
   }
    
                 function imagemove(obj)
             {
               document.getElementById("inp_img").value = obj.src;
               
               
                 var double_side_div_width = document.getElementById("double_side_div").style.width;
                 double_side_div_width = parseInt(double_side_div_width); 
                 if (double_side_div_width > 0){
                    var td_image_fronts = document.getElementsByClassName("td_image_front");
                    for (var i = 0;i < td_image_fronts.length;i++)
                    {
                        var td_image_fronts_element = td_image_fronts.item(i);
                        var border = td_image_fronts_element.style.border;
                        if (border == '2px dashed transparent'){
                          td_image_fronts_element.style.border = "2px dashed gray";
                        }
                        
                    }
                   
                    var td_image_backs = document.getElementsByClassName("td_image_back");
                    for (var i = 0;i < td_image_backs.length;i++)
                    {
                        var td_image_backs_element = td_image_backs.item(i);
                        var border = td_image_backs_element.style.border;
                        if (border == '2px dashed transparent'){
                          td_image_backs_element.style.border = "2px dashed gray";
                        }
                        
                    }
                   
                   
                   
                 } 
             }
  </script>
  
</head>
<body>
<?php
    $width = fetchOne($mysqli,"SELECT atr_val FROM alisener_quote WHERE stat = 1 and quote_item_id = ".$qid." AND atr_def = 'Breedte'");
    $height = fetchOne($mysqli,"SELECT atr_val FROM alisener_quote WHERE stat = 1 and quote_item_id = ".$qid." AND atr_def = 'Hoogte'");
    
    if (strlen($width) == 0)
    {
        $size = fetchOne($mysqli,"SELECT atr_val FROM alisener_quote WHERE stat = 1 and quote_item_id = ".$qid." AND atr_def = 'Formaat'");
        $size = str_replace("cm","",$size);
        $width = trim(explode("x",$size)[0]);
        $height = trim(explode("x",$size)[1]);
    }
    
    echo "<input type='hidden' id='inp_width' value='".$width."' />";
    echo "<input type='hidden' id='inp_height' value='".$height."' />";
    
    

    $table_html = "";
    $result = fetchAll($mysqli,"SELECT * FROM infogratic_uploadfilelist WHERE quote_id =".$qid." ORDER BY id asc");
    if (count($result) > 0)
    {
        $table_html = '<table class="table table-hover table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th></th> 
                                                                <th>Image</th>
                                                                <th>Qty</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>';
           
        $i = 1;
        
        foreach ($result as $res) 
        {
            $name = $res['file_link'];
            $name = explode("/", $name);
            $name = $name[count($name) - 1];
            $type_qty = (int)$res["type_qty"];
            $file_qty = (int)$res["file_qty"];
            $file_size = $res["file_size"];
			$pms_textarea = trim($res["pms_textarea"]);
			$pms_case = trim($res["pms_case"]);		
            $_pms_case = "";
			if ($pms_case == 'Software Pms Control')
			{
				$_pms_case = "0";
			}
			if ($pms_case == 'Hardware Pms Control')
			{
				$_pms_case = "1";
			}
					
            $num_str = "";
            if ($type_qty > 0)
            {
                $num_str = $type_qty."-".$type_qty;
            }
            else
            {
                $num_str = $i;
            }

            $say = rand(10,10000);
					
			$software_display = "none";
            $hardware_display = "none";
            $textarea_display = "none";
            if (strlen($pms_textarea) > 0)
            {
                $_pms_case = "";
                if ($pms_case == 1)
                {
                    $software_display = "block";
                    $hardware_display = "none";
                    $_pms_case = "0";
                }
                if ($pms_case == 2)
                {
                    $software_display = "none";
                    $hardware_display = "block";
                    $_pms_case = "1";
                }
                $textarea_display = "block";
            }
			$translate_2 = "Software Pms Selected";
            $translate_3 = "Hardware Pms Selected";
					
			$table_html .= "<tr>
                              <td scope='col'>".$num_str."</td>
                              <td scope='col'>
									<input type='hidden' class='inp_size' value='".$file_size."' />
									<center><img style='max-width:120px;max-height:120px' src='".$res['thumbnail_file_link']."' /></center>
									<br>
									<a href='".$res['file_link']."' target='_blank' download class='btn btn-success' style='width:100%;margin-bottom:5px;color:white'>Download File</a>
									<input type='hidden' class='inp_pms_textarea' value='".$pms_textarea."' />
									<input type='hidden' class='inp_pms_case' value='".$_pms_case."' />	
                  <a class='btn btn-info' style='color:white;margin-bottom:5px;display:".$software_display.";'>".$translate_2."</a>
                  <a class='btn btn-info' style='color:white;margin-bottom:5px;display:".$hardware_display.";'>".$translate_3."</a>
                  <textarea style='display:".$textarea_display.";;width:100%;height:80px;' disabled>".$pms_textarea."</textarea>
                                                        
                                                        
                                                        
                              </td>
                             
                              <td scope='col'><center>".$file_qty."</center></td>
                        </tr>";    

            $i++;    
                        
        }
        $table_html .= '</tbody></table>'; 
    
                
        
    }
    echo '<div id="div_tbl_'.$qid.'" style="display:none">'.$table_html.'</div>';
?>
  <input type="hidden" id="translate_1" value="Pms" />
  <input type="hidden" id="translate_2" value="Software Pms" />
  <input type="hidden" id="translate_3" value="Hardware Pms" />
  <input type="hidden" id="active_pms" value="" />
  <input type="hidden" id="active_case" value="" />

  <input type="hidden" id="inp_qid" value="<?= $qid ?>" />
  <input type="hidden" id="inp_c" value="<?= $c ?>" />  
      <input type="hidden" id="inp_qty" value="<?= $qty ?>"/>
      <input type="hidden" id="inp_site" value="ttrepro"/>
    <input type="hidden" id="inp_doubleside_count" value="<?= $doubleside_count ?>"/>
  
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="get_table_data(<?= $qid ?>)" style="background-color:#5cb85c;    padding: 5px 10px;" id="">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="position:absolute">Bestanden</h4>
      </div>
  
  
  
  <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal5" style="display:none" id="open_mymodal5"></button>

<!-- Modal -->
<div id="myModal5" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" id="close_btn5">&times;</button>
        <h4 class="modal-title">Pms Control</h4>
         <button id="a_select" class="btn btn-danger" style="display=block;width:100%"></button> 
      </div>
      <div class="modal-body" style="height:350px">
        <div style="width:190px;height:300px;margin-top:10px;float:left">
            <a class="btn btn-info btn-size" onclick="set_software()" id="a_software" style="height:125px;width:190px;line-height:125px">Software Pms Control<span>(<?= $software_pms_price ?>&euro;)</span></a>
            <a class="btn btn-danger btn-size" onclick="set_hardware()" id="a_hardware"  style="height:125px;width:190px;line-height:125px">Hardware Pms Control<span>(<?= $hardware_pms_price ?>&euro;)</span></a>
        </div>
        <div style="width:350px;float:left;height:300px;margin-left:20px">
            <textarea style="width:350px;height:250px;margin-top:10px" id="modal_textarea"></textarea>
            <a class="btn btn-success" style="float:right;margin-top:10px" onclick="update_pms(this)">Update</a>
      </div>
      </div>

    </div>

  </div>
</div>

<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" style="display:none" id="btn_file_error">
  Launch demo modal
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="text-align:center">
        <h1 class="modal-title" id="exampleModalLabel">Fout in bestand</h1>
        <a style="color:gray;font-size:11px">Controleer onderstaande melding(en). Upload een aangepast bestand om door te gaan</a>
        <button type="button" class="close" style="position:absolute;right:10px;top:10px;" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="height:180px">
        <div style="padding:10px;border:1px solid gray;border-radius:10px">
        <a style="font-size:12px;font-weight:bold;color:black">Oplage klopt niet</a>
        <br>
        <a style="font-size:11px;color:black">De toegewezen oplage komt niet overeen met het bestelde aantal.Pas de oplage aan of upload meer bestanda</a>
        </div>  
         <div style="width:100%;margin-top:10px;text-align:center">
            <span style="font-size:11px">Raadpleeg de <a href="#">klantenservice </a>voor meer informatie over het opmaken en uploaden van je bestanden.</span>   
         </div>   
      </div>
      <div class="modal-footer">
        
        <button type="button" class="btn btn-primary" style="width:100%" onclick="window.close()">Sluiten</button>
      </div>
    </div>
  </div>
</div>

<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal2" style="display:none" id="btn_file_error2">
  Launch demo modal
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="text-align:center">
        <h1 class="modal-title" id="exampleModalLabel">Fout in bestand</h1>
        <a style="color:gray;font-size:11px">Controleer onderstaande melding(en). Upload een aangepast bestand om door te gaan</a>
        <button type="button" class="close" style="position:absolute;right:10px;top:10px;" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="height:180px">
        <div style="padding:10px;border:1px solid gray;border-radius:10px" id="exampleModal2_body">
       
       </div>  
          
      </div>
      <div class="modal-footer">
        
        <button type="button" class="btn btn-primary" style="width:100%" data-dismiss="modal">Sluiten</button>
      </div>
    </div>
  </div>
</div>

  
          <div class="block-upload">
  
            <div class="left-area">
                <span class="uploader-description-text">Sleep jouw bestand(en) hierheen of klik op de knop om&nbsp;bestanden te&nbsp;uploaden.</span>
                <span data-info-id="upload_help" data-action="info" class="clickable icon-info">&nbsp;</span>
            </div>
            <div class="right-area">
                  
                    <button class="btn btn-success" onclick="document.getElementById('dropzone_form').getElementsByTagName('form').item(0).click();" 
                            style="float:left;margin-left:-50px">Upload je bestanden</button>
             
                

              
                <span>Bestanden toegewezen:</span>
                <span class="amount-holder">
                    <span id="step-amount">0</span>/<span id="total_amount"><?= $qty ?></span>
                </span>
            </div>
    </div>
  
 <div id="dropzone_form">
    <form method="POST" action='/upload' class="dropzone dz-clickable"  id="dropper" enctype="multipart/form-data"></form>
  </div> 
  

  
  
  
  <div id="double_side_div" style="width: 0px; display: none; float: right; background-color: transparent; padding: 10px; border-left: 1px solid rgb(221, 221, 221); border-bottom: 1px solid rgb(221, 221, 221); height: 596px;">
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
  
 <div class="modal-footer">
            <div class="file-types-box">
                <h6>Wij ondersteunen de volgende bestandsformaten:</h6>
                <ul class="file-types"><li>.AI</li><li>.EPS</li><li>.JPG</li><li>.PDF</li><li>.PNG</li><li>.TIFF</li></ul>
            </div>
          
            <button class="btn btn-success" style="position: absolute;right: 30px;margin-top: -60px;width: 120px;" id="btn_finish" type="button" onclick="get_table_data(<?= $qid ?>)">Afronden</button>
        </div> 
  <script type="application/javascript">

  var site = document.getElementById("inp_site").value;
    
   Dropzone.autoDiscover = false;
        var myDropzone = new Dropzone("#dropper", {
      method: "POST",
        paramName: 'media',
        chunking: true,
        forceChunking: true,
        addRemoveLinks: true,
        parallelUploads: 10,
        url: 'https://upandconverts.com/code/fileupload.php?site=' +  site + '&c=<?= $c ?>',
        maxFilesize: 2048, // megabytes
        chunkSize: 1000000, // bytes
      
        init: function()
      {
         
      }
        }); 

</script>
</body>
</html>