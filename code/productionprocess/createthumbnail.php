<?php

    $c                  = $_POST["c"];
    $site               = $_POST["site"];
    $qid                = $_POST["qid"];
    $fn                 = $_POST["fn"];
    $uid                = $_POST["uid"];


    $data = "c=".$c."&site=".$site."&qid=".$qid."&fn=".$fn."&uid=".$uid;
    $link = "https://uploadtt.ttrepro.nl/code/createthumbnail.php";
    
    file_put_contents("111.txt",$data.PHP_EOL,FILE_APPEND);
    file_put_contents("111.txt",$link.PHP_EOL,FILE_APPEND);
    
    
    $ext = pathinfo($fn, PATHINFO_EXTENSION);
    
    
    file_put_contents("111.txt",$ext.PHP_EOL,FILE_APPEND);
    
    
    if ($ext == "pdf")
    {
        
        file_put_contents("111.txt",time().PHP_EOL,FILE_APPEND);
        $result = post_data2($link,$data);
        file_put_contents("111.txt",$result.PHP_EOL,FILE_APPEND);
        file_put_contents("111.txt",time().PHP_EOL,FILE_APPEND);
        $result_array = json_decode($result,true);
        $result_array_0 = $result_array[0];
        $stat = $result_array_0["stat"];
        file_put_contents("111.txt","stat ----".$stat.PHP_EOL,FILE_APPEND);
        
        
        if ($stat == "fail")
        {
            $fname = $result_array_0["file"];
            $uid = $result_array_0["uid"];
            
            $post_data = "uid=".$uid."&filename=".$fname;
            file_put_contents("111.txt",$post_data.PHP_EOL,FILE_APPEND);
            $thumbnail_make_link = "https://uploadtt.ttrepro.nl/pdfjpg/index.php";
            file_put_contents("111.txt",$thumbnail_make_link.PHP_EOL,FILE_APPEND);
            
            $result2 = post_data($thumbnail_make_link,$post_data);
            file_put_contents("111.txt",$result2.PHP_EOL,FILE_APPEND);
            
            $result2_array = json_decode($result2,true);
            $thumbnail_link2 = $result2_array["thumbnail_link"];
            
            $result_array_0["thumbnail"] = $thumbnail_link2;
            $result = [];
            $result[] = $result_array_0;
            $result = json_encode($result);
        }

        echo $result;
    }
    else
    {
        $result = post_data2($link,$data);
        file_put_contents("111.txt",$result.PHP_EOL,FILE_APPEND);

        echo $result;
    }
    
    
    
    
    
    
    


function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}
function post_data2($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch,CURLOPT_TIMEOUT,60000);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}



?>