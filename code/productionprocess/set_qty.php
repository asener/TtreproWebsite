<?php

include("fetch.php");

$serialized = 'a:5:{s:4:"q_id";s:5:"78739";s:7:"options";a:13:{i:0;a:6:{s:2:"id";s:5:"90964";s:3:"atr";s:7:"product";s:7:"atr_def";s:0:"";s:7:"atr_val";s:4:"2471";s:4:"type";N;s:4:"stat";s:1:"1";}i:1;a:6:{s:2:"id";s:5:"90965";s:3:"atr";s:5:"pname";s:7:"atr_def";s:0:"";s:7:"atr_val";s:7:"Posters";s:4:"type";N;s:4:"stat";s:1:"1";}i:2;a:6:{s:2:"id";s:5:"90966";s:3:"atr";s:1:"2";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:3;a:6:{s:2:"id";s:5:"90967";s:3:"atr";s:2:"15";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:4;a:6:{s:2:"id";s:5:"90968";s:3:"atr";s:2:"32";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:5;a:6:{s:2:"id";s:5:"90969";s:3:"atr";s:3:"102";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:6;a:6:{s:2:"id";s:5:"90970";s:3:"atr";s:3:"269";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:7;a:6:{s:2:"id";s:5:"90971";s:3:"atr";s:3:"528";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:8;a:6:{s:2:"id";s:5:"90972";s:3:"atr";s:4:"1353";s:7:"atr_def";s:0:"";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:9;a:6:{s:2:"id";s:5:"90973";s:3:"atr";s:3:"qty";s:7:"atr_def";s:3:"Qty";s:7:"atr_val";s:1:"1";s:4:"type";N;s:4:"stat";s:1:"1";}i:10;a:6:{s:2:"id";s:5:"90974";s:3:"atr";s:3:"day";s:7:"atr_def";s:14:"Productiedagen";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:11;a:6:{s:2:"id";s:5:"90975";s:3:"atr";s:10:"leverdatum";s:7:"atr_def";s:10:"leverdatum";s:7:"atr_val";s:0:"";s:4:"type";N;s:4:"stat";s:1:"1";}i:12;a:6:{s:2:"id";s:5:"90976";s:3:"atr";s:4:"item";s:7:"atr_def";s:0:"";s:7:"atr_val";s:4:"2471";s:4:"type";N;s:4:"stat";s:1:"1";}}s:9:"processed";s:12:"nonprocessed";s:8:"customer";s:4:"6391";s:2:"pt";s:7:"Posters";}';

echo get_poster_qty($serialized);
function get_poster_qty($serialized)
{
   $mysqli = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");
$mysqli2 = new mysqli("localhost","fileapitt","drkGMZYneAbGEdEr","fileapitt"); 

$array = unserialize($serialized);

$forbidden = ["product","day","leverdatum","qty","pname","item"];

$item_qty;
if (isset($array["options"]))
{
    $options = $array["options"];
    foreach ($options as $option)
    {
        $atr = $option["atr"];
        $atr_def = $option["atr_def"];
        $atr_val = $option["atr_val"];
        
        if (!in_array($atr,$forbidden))
        {
            
            $srg = "select *  from product_posters where id = ".$atr;
            $result = fetchAll($mysqli2,$srg);
            if (count($result) > 0)
            {
                $result = $result[0];
                $title = $result["title"];
                if ($title == "Oplage")
                {
                    $name = $result["name"];
                    if ($name == "Gewenste Oplage")
                    {
                        $item_qty = $atr_val;
                    }
                    else
                    {
                        $item_qty = str_replace("Oplage ","",$name);
                    }
                    
                
                    
                }
                
            }
            
        }
        
    }
 
}

return $item_qty;
}




?>