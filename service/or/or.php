<?php
      require_once('../../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();
    
      $product_id = 2915;

      $resource = Mage::getSingleton('core/resource');
	    $readConnection = $resource->getConnection('core_read');
	    $writeConnection = $resource->getConnection('core_write');
      $accessories_srg = "SELECT IFNULL(CONCAT('d_',t3.row_id),CONCAT('de_',t1.option_id))  AS row_id FROM catalog_product_option AS t1
                            LEFT JOIN catalog_product_option_title AS t2
                            ON t2.option_id = t1.option_id
                            
                               				LEFT JOIN optionextended_option AS t3
   				ON t3.option_id = t2.option_id
                        WHERE t1.product_id = ".$product_id." and t1.sort_order >= 1000 ORDER BY sort_order;";


       $accessories = $readConnection->fetchCol($accessories_srg);   

    function record_count($array,$start,$end)
    { 
        $count = 0;
        foreach ($array as $arr)
        {
            $st = $arr["start"];
            $en = $arr["end"];
          
            if ($start == $st && $end == $en)
            {
                $count++;
            }
        }
      
      return $count; 
    }

?>

<html>
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" type="text/css" href="domarrow.css" />
  <script type="text/javascript" src="domarrow.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  
  <style>
 
	.item
	{
		position: absolute;
		width: auto;
		height: auto;
		padding:10px;
		border:1px dashed;
		min-width:150px;
		cursor:anchor;
	}
  
    .item2{
      padding:5px;
      margin:5px;
      border:1px dashed red;
      background-color:aqua
    }
    .item3
    {
      min-width: 250px;
      width: auto;
      height: auto;
      padding: 5px;
      border: 1px dashed;
      margin-bottom: 10px;
      font-size: 13px;
    }
	
  </style>
  <script>
  
	
		function dragElement(elmnt) {
  var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
  if (document.getElementById(elmnt.id + "header")) {
    /* if present, the header is where you move the DIV from:*/
    document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;
  } else {
    /* otherwise, move the DIV from anywhere inside the DIV:*/
    elmnt.onmousedown = dragMouseDown;
  }

  function dragMouseDown(e) {
    e = e || window.event;
    e.preventDefault();
    // get the mouse cursor position at startup:
    pos3 = e.clientX;
    pos4 = e.clientY;
    document.onmouseup = closeDragElement;
    // call a function whenever the cursor moves:
    document.onmousemove = elementDrag;
  }

  function elementDrag(e) {
    e = e || window.event;
    e.preventDefault();
    // calculate the new cursor position:
    pos1 = pos3 - e.clientX;
    pos2 = pos4 - e.clientY;
    pos3 = e.clientX;
    pos4 = e.clientY;
    // set the element's new position:
    elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
    elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
  }

  function closeDragElement() {
    /* stop moving when mouse button is released:*/
    document.onmouseup = null;
    document.onmousemove = null;
  }
}	
			
  
  </script>
</head>
<body style='height:2000px;width:5000px'>
  <button class='btn btn-danger' onclick='save_positions()' style='float:left'>Save</button>
  <button class='btn btn-danger' onclick='draw_lines()'  style='float:left'>Draw Lines</button>
  <div style="width:auto;height:auto;border:2px dashed;float:left;margin-left:20px">
    <table class="table">
        <tbody>
            <tr>
              <td>First</td>
              <td id='td_first' row_id=""></td>
            </tr>
           <tr>
              <td>Second</td>
              <td id='td_second' row_id=""></td>
            </tr>
           <tr>
              <td></td>
              <td>
                  <button type="btn btn-success" onclick="add_row()">Add</button>
                  <button type="btn btn-success" onclick="delete_row()">Delete</button>
                  <button type="btn btn-success" onclick="clear_first_second()">Clear</button>
             
             </td>
            </tr>
        </tbody>
    </table>
  </div>
  
  
  
  <script>
     function clear_first_second()
    {
        document.getElementById("td_first").innerHTML = "";
        document.getElementById("td_first").setAttribute("row_id","");
      
        document.getElementById("td_second").innerHTML = "";
        document.getElementById("td_second").setAttribute("row_id","");
        b = 0;
    }
    function add_row()
    {
          var first =  document.getElementById("td_first").getAttribute("row_id");
          var second =  document.getElementById("td_second").getAttribute("row_id");
      
   
      
          var c1 = '<connection from="#' + first + '" to="#' + second + '" color="red" tail></connection>';
          jQuery("#div_connection2").append(c1);
        
    }
    
    
    
    
    
    
    function delete_row()
    {
        var first_row = document.getElementById("td_first").getAttribute("row_id");
        var second_row = document.getElementById("td_second").getAttribute("row_id");
 
      

      
        var connections =   document.getElementsByTagName("connection");
        
        var knm = 0;
        for (var i = 0;i < connections.length;i++)
        {
           
            console.log(i);
            var connection = connections.item(i);
            var from = connection.getAttribute("from");
            var to = connection.getAttribute("to");
          
            if (((from == '#' + first_row) && (to == '#' + second_row)) || ((from == '#' + second_row) && (to == '#' + first_row)))
            {
              knm = i;
                jQuery(connection).remove();
            }
        }
      
        if (knm == 0)
        {
            var parent_div = document.getElementById(second_row).parentElement.id;
            
                    
        
                 
                      for (var i = 0;i < connections.length;i++)
                      {

                          console.log(i);
                          var connection = connections.item(i);
                          var from = connection.getAttribute("from");
                          var to = connection.getAttribute("to");

                          if (((from == '#' + first_row) && (to == '#' + parent_div)) || ((from == '#' + parent_div) && (to == '#' + first_row)))
                          {
                           
                              jQuery(connection).remove();
                          }
                      }
          
          
        }
      
      
        
                document.getElementById("td_first").setAttribute("row_id","");
                document.getElementById("td_second").setAttribute("row_id","");

                document.getElementById("td_first").innerHTML = "";
                document.getElementById("td_second").innerHTML = ""; 
                b = 0;
        
    }
    
      function save_positions()
    {
        var items = document.getElementsByClassName("item");
       
        var classes = '{"items":[';
      
        for (var i = 0;i < items.length;i++)
        {
            var item = items.item(i);
            var item_id = item.id;
            var item_idd = item_id.replace("d_","");
             item_idd = item_id.replace("de_","");
          
            var style = items.item(i).getAttribute("style");
          if (style !== null){
          
            classes += '{"id":"' + item_idd + '","style":"' + style + '"},';
          }
          
        }
        
      classes += ']}';
      classes = classes.replace("},]","}]");
      
        $.post("<?= Mage::getBaseUrl() ?>productionprocess/index/saveknm",
        {
          knm: classes,
          pid: '<?= $product_id ?>'
        },
        function(data, status){
          alert("Saved");
        });
        
        
      
      
      
    }
  
  </script>
  
  <?php
          // bas
          $srg = "SELECT t1.option_type_id,t1.row_id,t1.children,t2.option_id FROM optionextended_value AS t1 
              LEFT JOIN catalog_product_option_type_value AS t2 
              ON t2.option_type_id = t1.option_type_id

              WHERE t1.product_id = ".$product_id." AND length(children) > 1  ORDER BY row_id;";

          $result = $readConnection->fetchAll($srg);
          $result3 = [];

          $rows = $readConnection->fetchCol("SELECT row_id FROM  optionextended_value WHERE product_id = ".$product_id); 
          $lines2 = [];
          
        foreach ($result as $res)
        {
            $option_type_id = $res["option_type_id"];
            $row_id = $res["row_id"];
            $children = $res["children"];
            $option_id = $res["option_id"];
          
            $childs =  explode(",",$children);
          
          
            $lines = [];
            
            foreach ($childs as $child)
            {
                if (!in_array($child,$rows)){
                    $new_arr = [];
                  
                  
                    if (in_array("d_".$child,$accessories))
                    {
                          $new_arr["start"] = "d_".$row_id;
                          $new_arr["end"] = "div_accessories";
                      
                      
                    }
                    else{
                             $new_arr["start"] = "d_".$row_id;
                             $new_arr["end"] = "d_".$child;
                    }
                  
                  
           
                    
                  
                  $lines2[] = $new_arr;
                  
                  $key = array_search($child, $childs);
                    if (false !== $key) {
                        unset($childs[$key]);
                    }
                  
                }
            }
          
        
            $srg = $readConnection->fetchOne("SELECT group_concat(t2.option_id) FROM optionextended_value AS t1 
              LEFT JOIN catalog_product_option_type_value AS t2 
              ON t2.option_type_id = t1.option_type_id

              WHERE t1.product_id = ".$product_id." AND row_id IN (".implode(",",$childs).")  ORDER BY option_id; ");
          
           
         
          if (strlen($srg) > 0)
          {
                       $result2 = explode(",",$srg);


                       $result2 = array_unique($result2);



                    if (count($result2) == 1)
                    {
                              $new_arr = [];
                      
                                   if (in_array("d_".$child,$accessories))
                                  {
                                        $new_arr["start"] = "d_".$row_id;
                                        $new_arr["end"] = "div_accessories";


                                  }
                                  else{
                                           $new_arr["start"] = "d_".$row_id;
                                           $new_arr["end"] = "de_".$result2[0];
                                  }
                      
                      

                      
                      
                      
                      
                            
                      $lines2[] = $new_arr;
                    }
                    else
                    {
                          foreach ($childs as $child)
                      {
                          if (in_array($child,$rows)){
                              $new_arr = [];
                            
                                   if (in_array("d_".$child,$accessories))
                                    {
                                          $new_arr["start"] = "d_".$row_id;
                                          $new_arr["end"] = "div_accessories";


                                    }
                                    else{
                                             $new_arr["start"] = "d_".$row_id;
                                             $new_arr["end"] = "d_".$child;
                                    }
                            
                            
                            
                              

                          
                            $lines2[] = $new_arr;



                          }
                      }
                    }
            
          }
        }
  
  
   $lines3 = [];
   $line_src = [];
  
    foreach ($lines2 as $l2)
    {
      $l2_start = $l2["start"];
      $l2_end = $l2["end"];
      
      $l2_bir = $l2_start."|".$l2_end;
      
      $new_arr = [];
      $new_arr["start"] = $l2_start;
      $new_arr["end"] = $l2_end;
      
      if (!in_array($l2_bir,$line_src))
      {
         $lines3[] = $new_arr;
      }
        
      $line_src[] = $l2_bir;
    }
  
  
  
  
  
  
          // bit
  
  // a
    $ends = $readConnection->fetchCol("SELECT DISTINCT(endd) FROM ttrepro_lines WHERE endd LIKE '%de_%' OR endd LIKE '%div_%'  ORDER BY endd");
    foreach ($ends as $end)
    {
        $endds = $readConnection->fetchAll("SELECT * FROM ttrepro_lines WHERE endd = '".$end."'");
        if (count($endds) >  1)
        {
                $end_childs = [];
                $father = $end;
                $father = str_replace("de_","",$father); 
          
          
          foreach ($endds as $exnd)
          {
                $e_start = $exnd["start"];
                $e_start = str_replace("d_","",$e_start);
                $end_childs[] = $e_start;
            
            
          }
        }
      
      
    }
  
  
    
  
  
  // a
  
 
  $ip = "";
  if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
    $ip = $_SERVER['REMOTE_ADDR'];
}
    
  $delete_srg = "delete from ttrepro_lines where ip = '".$ip."' and product_id = ".$product_id;
  $writeConnection->query($delete_srg);
  
  foreach ($lines3 as $ln3)
  {
        $insert_srg = "insert into ttrepro_lines (ip,product_id,startt,endd) values ('".$ip."','".$product_id."','".$ln3["start"]."','".$ln3["end"]."')";
    
        $writeConnection->query($insert_srg);
  }
  
  
  
  
  
  
  
              $options_srg = "SELECT t1.option_id,t1.`type`,t1.sort_order, t2.title FROM catalog_product_option AS t1
                            LEFT JOIN catalog_product_option_title AS t2
                            ON t2.option_id = t1.option_id
                        WHERE t1.product_id = ".$product_id." and t1.sort_order < 1000 ORDER BY sort_order;";
               
               
                 
            $result_options = $readConnection->fetchAll($options_srg);
  
      
  $a  = 0;
       
                foreach ($result_options as $res_opt)
          {
            $opt_title      = $res_opt["title"];
            $opt_sort_order = $res_opt["sort_order"];
            $opt_type       = $res_opt["type"];
            $opt_option_id  = $res_opt["option_id"];
            
            
              
            if ($opt_type == 'field'){
              
              $row_id = $readConnection->fetchOne("SELECT row_id FROM optionextended_option WHERE product_id = ".$product_id." AND option_id = '".$opt_option_id."'");
              
            $style_srg = "select style from ttrepro_diagramposition where product_id = ".$product_id." and option_id = 'd_".$row_id."'";
            $style = $readConnection->fetchOne($style_srg);
         
                
                  
              
              echo '<div id="d_'.$row_id.'" ondblclick="get_action(this,event)" ondragover="clear()" class="item" style="'.$style.'">'.$opt_title.'<input type="text" value="'.$opt_sort_order.'" 
              style="float:right;width:40px" class="inp_sort" /></div>';
            }
           
            else{
               $style_srg = "select style from ttrepro_diagramposition where product_id = ".$product_id." and option_id = '".$opt_option_id."'";
            $style = $readConnection->fetchOne($style_srg);
                   $style = $readConnection->fetchOne($style_srg);
      
              
               echo '<div id="de_'.$opt_option_id.'" ondblclick="get_action(this,event)" ondragover="clear()" class="item" style="'.$style.'">'.$opt_title.'<input type="text" value="'.$opt_sort_order.'" 
              style="float:right;width:40px" class="inp_sort" />'; 
              
              
              
                $options = $readConnection->fetchAll("SELECT t1.option_type_id,t2.title FROM catalog_product_option_type_value AS t1 
                                                        LEFT JOIN catalog_product_option_type_title AS t2
                                                        ON t2.option_type_id = t1.option_type_id

                                                        WHERE t1.option_id = ".$opt_option_id);
              
               
              
                foreach ($options as $opti)
                {
                    $opti_id = $opti["option_type_id"];
                    $opti_title = $opti["title"];
                  
                    $row_id = $readConnection->fetchOne("SELECT row_id FROM optionextended_value WHERE product_id = ".$product_id." AND option_type_id = ".$opti_id);
                  
                     echo '<div id="d_'.$row_id.'" ondblclick="get_action(this,event)" ondragover="clear()" class="item2">'.$opti_title.'</div>'; 
                    
                    //echo '<div class="con_anchor" id="con_'.$opti_id.'" style="margin-bottom:10px;background-color:#ccc;" row_id="'.$row_id.'"></div><a style="height:30px">'.$opti_title.'</a>';
                } 
              
                
              
              
              
              
			        echo              '</div>';
                
            }
           
            $a++;
          }
            $style_srg = "select style from ttrepro_diagramposition where product_id = ".$product_id." and option_id = 'div_accessories'";
            $style = $readConnection->fetchOne($style_srg);
            
            echo "<div id='div_accessories' class='item' style='".$style."'>Accessories";
  
  
              $options_srg = "SELECT t1.option_id,t1.`type`,t1.sort_order, t2.title FROM catalog_product_option AS t1
                            LEFT JOIN catalog_product_option_title AS t2
                            ON t2.option_id = t1.option_id
                        WHERE t1.product_id = ".$product_id." and t1.sort_order >= 1000 ORDER BY sort_order;";
               
               
                 
            $result_options2 = $readConnection->fetchAll($options_srg);
  
  
                            foreach ($result_options2 as $res_opt)
          {
            $opt_title      = $res_opt["title"];
            $opt_sort_order = $res_opt["sort_order"];
            $opt_type       = $res_opt["type"];
            $opt_option_id  = $res_opt["option_id"];
            
            
              
            if ($opt_type == 'field'){
              
              $row_id = $readConnection->fetchOne("SELECT row_id FROM optionextended_option WHERE product_id = ".$product_id." AND option_id = '".$opt_option_id."'");
              
            $style_srg = "select style from ttrepro_diagramposition where product_id = ".$product_id." and option_id = 'd_".$row_id."'";
            $style = $readConnection->fetchOne($style_srg);
         
                
                  
              
              echo '<div id="d_'.$row_id.'" ondblclick="get_action(this,event)" ondragover="clear()"  class="item3">'.$opt_title.'<input type="text" value="'.$opt_sort_order.'" 
              style="float:right;width:40px" class="inp_sort" /></div>';
            }
           
            else{
               $style_srg = "select style from ttrepro_diagramposition where product_id = ".$product_id." and option_id = '".$opt_option_id."'";
            $style = $readConnection->fetchOne($style_srg);
                   $style = $readConnection->fetchOne($style_srg);
      
              
               echo '<div id="de_'.$opt_option_id.'" ondblclick="get_action(this,event)" ondragover="clear()"  class="item3"  >'.$opt_title.'<input type="text" value="'.$opt_sort_order.'" 
              style="float:right;width:40px" class="inp_sort" />'; 
              
              
              
                $options = $readConnection->fetchAll("SELECT t1.option_type_id,t2.title FROM catalog_product_option_type_value AS t1 
                                                        LEFT JOIN catalog_product_option_type_title AS t2
                                                        ON t2.option_type_id = t1.option_type_id

                                                        WHERE t1.option_id = ".$opt_option_id);
              
               
              
                foreach ($options as $opti)
                {
                    $opti_id = $opti["option_type_id"];
                    $opti_title = $opti["title"];
                  
                    $row_id = $readConnection->fetchOne("SELECT row_id FROM optionextended_value WHERE product_id = ".$product_id." AND option_type_id = ".$opti_id);
                  
                     echo '<div id="d_'.$row_id.'" ondblclick="get_action(this,event)" ondragover="clear()" class="item2">'.$opti_title.'</div>'; 
                    
                    //echo '<div class="con_anchor" id="con_'.$opti_id.'" style="margin-bottom:10px;background-color:#ccc;" row_id="'.$row_id.'"></div><a style="height:30px">'.$opti_title.'</a>';
                } 
              
                
              
              
              
              
			        echo              '</div>';
                
            }
           
            $a++;
          }
  echo "</div>";
  
  
  ?>
  
  
  
  <div id="div_connection" style="display:none"><?php
      echo json_encode($lines3);
    
    ?></div>
  <div id="div_connection2"></div>

  <script>
  function clear2(){
		console.log("clear2");
		first = "";
		second = "";
  }
  
  function clear()
  {
		console.log("clear");
		first = "";
		second = "";	
  }
  function check (i1,i2)
  {
	var c1 = '<connection from="#' + i1 + '" to="#' + i2 + '" color="red" tail></connection>';
	var c2 = '<connection from="#' + i2 + '" to="#' + i1 + '" color="red" tail></connection>';
	

	var count = 0;
	if (connection2.indexOf(c1) !== -1)
	{
		count = 1;
	}
		if (connection2.indexOf(c2) !== -1)
	{
		count = 2;
	}
	
	if (count == 0)
	{
		connection2 +=  c1;
		document.getElementById("div_connection").innerHTML = connection2;
		first = "";
		second = "";
	}
	if (count == 1)
	{
		connection2 =  connection2.replace(c1,'');
		document.getElementById("div_connection").innerHTML = connection2;
		first = "";
		second = "";
	}
	
	if (count == 2)
	{
		connection2 =  connection2.replace(c2,'');
		document.getElementById("div_connection").innerHTML = connection2;
		first = "";
		second = "";
	}
	
	
	
  }
  
    var b = 0;
  
  function check_connection(obj_id)
    {
        var knm = 0;
        var connections = document.getElementsByTagName("connection");
        for (var i = 0;i < connections.length;i++)
        {
            var to = connections.item(i).getAttribute("to");
            if (to == ("#" + obj_id))
            {
              knm = i;
            }
            
        }
      
      return knm;
        
    }  
    
  function get_action(obj,e){
      var id = obj.id;
      var first = document.getElementById("td_first").innerHTML;
      
    
    
      console.log(b);
     
     if (b % 2 == 0){
      if (first == '')
      {
    
                  
                    document.getElementById("td_first").setAttribute("row_id",obj.id); 
                    document.getElementById("td_first").innerHTML = obj.innerHTML;
         
      }
      else
      {
         
                 var connection_control = check_connection(obj.id);
        
                  if (connection_control > 0)
                  {
                      document.getElementById("td_second").setAttribute("row_id",obj.id); 
                  }
                  else
                  {
                      //document.getElementById("td_second").setAttribute("row_id",obj.parentElement.id);
                  }
                
                  document.getElementById("td_second").setAttribute("row_id",obj.id);
                  document.getElementById("td_second").innerHTML = obj.innerHTML;
              
      }
  }
	  b++;
	
		e.preventDefault();

  }
  

  var first = "";
  var second = "";
  
    var items = document.getElementsByClassName("item");
    for (var i = 0;i < items.length;i++)
    {
      var item_id = items.item(i).id;
      if (item_id.indexOf("da_"))
      {
          dragElement(document.getElementById(item_id));
      }
      
    }
  


  
 //var  connection2 = `<connection from="#d_120" to="#d_121" color="red" tail></connection>`;
  var  connection2 = ""; 
  
 // document.getElementById("div_connection").innerHTML = connection2;
    
    function randomInt(min, max) {
	return min + Math.floor((max - min) * Math.random());
}

    
    

    
    
    
    function draw_lines()
    {
      
        var colors = ["red","blue","black","green","purple","brown","pink"]; 
      
        var dat = JSON.parse(document.getElementById("div_connection").innerHTML);
      
        var connection2 = ""
      
        for (var i = 0;i < dat.length;i++)
        {
            var datt = dat[i];
            var start = datt.start;
            var end = datt.end;
            
            var num = randomInt(0,6);
            var color = colors[num];
          
          
 
              connection2 += '<connection from="#' + start + '" to="#' + end + '" color="' + color  + '" tail></connection>';
        
          
            
        }
       
       document.getElementById("div_connection2").innerHTML = connection2;
    }
    //draw_lines();
    
    
    
  
  </script>

</body>
</html>

