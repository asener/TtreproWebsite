<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <title></title>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <meta name="robots" content="noindex, nofollow">
  <meta name="googlebot" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1">

 <link rel="stylesheet" type="text/css" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
 <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
 <script type="text/javascript" src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  
  

  <style id="compiled-css" type="text/css">
      html,body{width:100%;height:100%}
html,body,div{margin:0px;padding:0px;}

#ui-browser,#canvas,#property-browser{

  display:inline-block;
  box-sizing:border-box;
  position:relative;
}

#ui-browser{
  width:20%;
  background-color:#eee;
  float: left;
  overflow:hidden;
}

#canvas{
  width:100%;
  right: 2;
  height:auto;
}

#property-browser{
  width:20%;
  background-color:#eee;
}


/*Anchor CSS*/
.anchor{
  opacity:0.5;
  width: 10px;
  height: 100%;
  background-color: #0ebeff;
  position: absolute;
  transition: width ease-in-out 0.2s;
}

#ui-browser:hover > .anchor, #property-browser:hover > .anchor{
  background-color: #ffbe00;
  width: 10px;
  opacity:1;
}

#ui-browser .anchor{
  right:0px;
}

.ui-item{
  postion:absolute;
  width:50px;
  height:50px;

  top:-2px;
  left:-2px;
  border:1px solid gray;
  background-color:#ecec;
}

.ui-itema{

  width:200px !important;
  height:auto !important;
 
  top:-2px;
  left:-2px;
  padding:5px;
}

.con_anchor{
    width: 8px;
    height: 8px;
    background-color: #47cf73;
    border-radius: 50%;
    z-index:5;
}
.con_anchor2{
    width: 8px;
    height: 8px;
    background-color: #47cf73;
    border-radius: 50%;
    z-index:5;
	float:right;
}

#connector_canvas{
  position:absolute;
  width:100%;
  height:100%;
  stroke:#5c96bc;
  stroke-width:2
}

.library{
  border-left:10px solid #5c96bc;
  background-color:white;
  color:#0ebeff;
  padding-bottom: 1px;
}

.library ul{
  list-style-type:none;
}

.library .name-title{
  text-align:center;
  padding-top:5px;
}

.library ul li{
  border-bottom:1px solid #eee;
  margin-right:20px;
  color:#4c4545;
  padding: 5px;
  margin-left: 15px;
  cursor: pointer;
  transition: all ease-out 0.1s; 
}

.library ul li:hover{
  background-color:#4c4545;
  color:white;
  text-align:center;
  font-size:1.2em;
}
.ui-item a{
	font-size:12px;	
}
  </style>


  <!-- TODO: Missing CoffeeScript 2 -->

  <script type="text/javascript">//<![CDATA[

    window.onload=function(){
      
!function(a){function f(a,b){if(!(a.originalEvent.touches.length>1)){a.preventDefault();var c=a.originalEvent.changedTouches[0],d=document.createEvent("MouseEvents");d.initMouseEvent(b,!0,!0,window,1,c.screenX,c.screenY,c.clientX,c.clientY,!1,!1,!1,!1,0,null),a.target.dispatchEvent(d)}}if(a.support.touch="ontouchend"in document,a.support.touch){var e,b=a.ui.mouse.prototype,c=b._mouseInit,d=b._mouseDestroy;b._touchStart=function(a){var b=this;!e&&b._mouseCapture(a.originalEvent.changedTouches[0])&&(e=!0,b._touchMoved=!1,f(a,"mouseover"),f(a,"mousemove"),f(a,"mousedown"))},b._touchMove=function(a){e&&(this._touchMoved=!0,f(a,"mousemove"))},b._touchEnd=function(a){e&&(f(a,"mouseup"),f(a,"mouseout"),this._touchMoved||f(a,"click"),e=!1)},b._mouseInit=function(){var b=this;b.element.bind({touchstart:a.proxy(b,"_touchStart"),touchmove:a.proxy(b,"_touchMove"),touchend:a.proxy(b,"_touchEnd")}),c.call(b)},b._mouseDestroy=function(){var b=this;b.element.unbind({touchstart:a.proxy(b,"_touchStart"),touchmove:a.proxy(b,"_touchMove"),touchend:a.proxy(b,"_touchEnd")}),d.call(b)}}}(jQuery);

 

var prev_item = "";
var next_item = "";      
var prev_item_position = 0;

$('.con_anchor').on('mousedown',function(){
	var id = this.id;	
	prev_item = id;	
	
	prev_item_position = $("#"+ prev_item).position().top;

}
);

$('.anchor').on('click',function(){
   		
   var width = parseInt($(this).parent().css('width'));
   if(width==10){
     $(this).parent().css('width','20%');
     $('#canvas').css('width','100%');
   }else{
      $(this).parent().css('width','10px');
      $('#canvas').css('width','calc( 80% - 10px)');
   }
});

$('.con_anchor ').on('mousemove',function(){
    if ((this.id !== prev_item) && (this.id.indexOf("con_") !== -1 )) {
      next_item = this.id;
    }
  
    
});
      
      
$('.ui-item').draggable({
  containment: "#canvas",
  drag: function( event, ui ) {
           var lines = $(this).data('lines');
           var con_item =$(this).data('connected-item');
           var con_lines = $(this).data('connected-lines');
  
           if(lines) {
             lines.forEach(function(line,id){
					//console.log($(this).position().top);	
					var new_y1 = prev_item_position + $(this).position().top;
					//alert(new_y1);		
			 
             		//$(line).attr('x1',$(this).position().left).attr('y1',$(this).position().top+1); 
				
					$(line).attr('x1',$(this).position().left).attr('y1',new_y1); 	
					
             }.bind(this));
           }
    
           if(con_lines){
               con_lines.forEach(function(con_line,id){
                  $(con_line).attr('x2',$(this).position().left+5)
				  
				  
				  
                        .attr('y2',$(this).position().top+(parseInt($(this).css('height'))/2)+(id*5));
               }.bind(this));
              
           }
           
	   }
});

$('.ui-item').droppable({
  accept: '.con_anchor',
  drop: function(event,ui){
     var item = ui.draggable.closest('.ui-item');
     $(this).data('connected-item',item);
     ui.draggable.css({top:-2,left:-2});
     item.data('lines').push(item.data('line'));
    
     if($(this).data('connected-lines')){
        $(this).data('connected-lines').push(item.data('line'));
        
         var y2_ = parseInt(item.data('line').attr('y2'));
		 
		 
         item.data('line').attr('y2',y2_+$(this).data('connected-lines').length*5);
        
     }else $(this).data('connected-lines',[item.data('line')]);
    
     item.data('line',null);
	 var itt = document.getElementById(prev_item).offsetTop;
	  set_y1(itt);	  
	  
      jQuery.post("http://snelvlag.nextmp.net/productionprocess/index/setlines",
      {
        first: prev_item,
        second: next_item,
        pid: <?= $_GET['id'] ?>
      },
      function(data, status){
        alert("Data: " + data + "\nStatus: " + status);
      });
    
    prev_item = "";
    next_item = "";
    
    console.log('dropped');
  }
});

function set_y1(num)
{
	var svg_item = document.getElementById("connector_canvas");
	var lines = svg_item.getElementsByTagName("line");
	var last_line = lines.item(lines.length - 1);
	
	var last_line_y1 = parseInt(last_line.getAttribute("y1"));
	last_line.setAttribute("y1",last_line_y1 + num);
	
	
		

}



$('.con_anchor').draggable({
     containment: "#canvas",
     drag: function( event, ui ) {
       var _end = $(event.target).parent().position();
       var end = $(event.target).position();
       if(_end&&end) 	
	   
			
	   
       $(event.target).parent().data('line')
                                .attr('x2',end.left+_end.left+5).attr('y2',end.top+_end.top+2);
			},
  	 stop: function(event,ui) {
        if(!ui.helper.closest('.ui-item').data('line')) return;
        ui.helper.css({top:-2,left:-2});
        ui.helper.closest('.ui-item').data('line').remove();
        ui.helper.closest('.ui-item').data('line',null);
        console.log('stopped');
      }
});


$('.con_anchor').on('mousedown',function(e){
    var cur_ui_item = $(this).closest('.ui-item');

    
    next_item = cur_ui_item[0].id;
  
    
	
	
    var connector = $('#connector_canvas');
    var cur_con;
  
  if(!$(cur_ui_item).data('lines')) $(cur_ui_item).data('lines',[]);
  
  if(!$(cur_ui_item).data('line')){
         cur_con = $(document.createElementNS('http://www.w3.org/2000/svg','line'));
         cur_ui_item.data('line',cur_con);
    } else cur_con = cur_ui_item.data('line');
  
    connector.append(cur_con);
    var start = cur_ui_item.position();
	//console.log(start.top);
	
	
     cur_con.attr('x1',start.left).attr('y1',start.top+1);
     cur_con.attr('x2',start.left+1).attr('y2',start.top+1);
	 

});

    }

  //]]></script>

</head>
<body>
    <div id="ui-browser"><div class="anchor"></div>

</div>
 <div
  
  
  
<?php
      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();
    
      $resource = Mage::getSingleton('core/resource');
	    $readConnection = $resource->getConnection('core_read');
	    $writeConnection = $resource->getConnection('core_write');
  
        
        $lines_srg = "SELECT row_id as rid ,children FROM optionextended_value WHERE product_id = ".trim($_GET["id"]);
        $lines = $readConnection->fetchAll($lines_srg);
        //var_dump($lines);
        
        echo "<div id='div_lines' style='display:none'>";
        echo json_encode($lines);
echo "</div><br>";
     
        
  
      $srg = "SELECT * FROM (SELECT t1.entity_id,(SELECT value FROM catalog_product_entity_varchar WHERE attribute_id = 71 AND entity_id = t1.entity_id LIMIT 1) val 
                FROM catalog_product_entity AS t1) as t2 
      WHERE t2.val IS NOT NULL ORDER BY t2.val asc;";
      
      $result = $readConnection->fetchAll($srg);
  
      echo "<select id='sel_detail'>";
          foreach ($result as $res)
          {
              $entity_id = $res["entity_id"];
              $val = $res["val"];
            
              echo "<option value='".$entity_id."'>".$val."</option>";
            
            
          }
  
      echo "</select>&nbsp;<button class='btn btn-success' onclick='go_details()'>Get Details</button>";
      
       echo "&nbsp;<button class='btn btn-success' onclick='go_save()'>Save</button>";
  
  ?>  
  
  
  
<div id="canvas">
     <svg id='connector_canvas'></svg>
  
 
    <?php
    $de = $_GET["id"];
    if ($de){
      if (strlen($de) > 0)
      {
         $options_srg = "SELECT t1.option_id,t1.`type`,t1.sort_order, t2.title FROM catalog_product_option AS t1
                            LEFT JOIN catalog_product_option_title AS t2
                            ON t2.option_id = t1.option_id
                        WHERE t1.product_id = ".$de." ORDER BY sort_order;";
         $result_options = $readConnection->fetchAll($options_srg);
       
        
          foreach ($result_options as $res_opt)
          {
            $opt_title      = $res_opt["title"];
            $opt_sort_order = $res_opt["sort_order"];
            $opt_type       = $res_opt["type"];
            $opt_option_id  = $res_opt["option_id"];
            
            $style_srg = "select style from ttrepro_diagramposition where option_id = ".$opt_option_id;
           
            
            $style = $readConnection->fetchOne($style_srg);
              
            if ($opt_type == 'field'){
              
              $row_id = $readConnection->fetchOne("SELECT row_id FROM optionextended_option WHERE product_id = ".$_GET['id']." AND option_id = ".$opt_option_id);
              
              echo '<div class="ui-item ui-itema item-2" id="div_'.$opt_option_id.'" style="'.$style.'">
				                '.$opt_title.'<input type="text" value="'.$opt_sort_order.'" style="width:40px;float:right"  id="sort_'.$opt_option_id.'" />
			                  <div class="con_anchor" id="con_'.$opt_option_id.'" row_id="'.$row_id.'"></div>
                      </div>';
            }
           
            else{
              
                
              
                 echo '<div class="ui-item ui-itema item-1"  id="div_'.$opt_option_id.'"  style="'.$style.'">
			                      <p style="background-color:aqua;padding:2px;border-radius:5px"><a>'.$opt_title.'</a><input type="text" value="'.$opt_sort_order.'" style="width:40px;float:right"  id="sort_'.$opt_option_id.'" /></p>';
              
              
                $options = $readConnection->fetchAll("SELECT t1.option_type_id,t2.title FROM catalog_product_option_type_value AS t1 
                                                        LEFT JOIN catalog_product_option_type_title AS t2
                                                        ON t2.option_type_id = t1.option_type_id

                                                        WHERE t1.option_id = ".$opt_option_id);
                foreach ($options as $opti)
                {
                    $opti_id = $opti["option_type_id"];
                    $opti_title = $opti["title"];
                  
                    $row_id = $readConnection->fetchOne("SELECT row_id FROM optionextended_value WHERE product_id = ".$_GET['id']." AND option_type_id = ".$opti_id);
                    
                    echo '<div class="con_anchor" id="con_'.$opti_id.'" style="margin-bottom:10px;background-color:#ccc;" row_id="'.$row_id.'"></div><a style="height:30px">'.$opti_title.'</a>';
                } 
              
                
              
              
              
              
			        echo              '	
		                   </div>';
                
            }
           
            
          }
        
      }
      
    }

  
  
  ?>

   </div><!--
--><div id="property-browser"></div>

  
  <script>
    function get_con_id(rowid)
    {
        var id = "";
        var cons = document.getElementsByClassName("con_anchor");
        for (var a = 0;a < cons.length;a++)
        {
          var row_id = cons.item(a).getAttribute("row_id");
          if (row_id == rowid)
          {
            id = cons.item(a).id;
            id = id.replace("con_","");

          }
          
        }
      return id;
    }
    
    function draw_lines(){
      var lines = document.getElementById("div_lines").innerHTML;
      var json = JSON.parse(lines);
      
      var con_arr = [];
      var cons = document.getElementsByClassName("con_anchor");
      for (var a = 0;a < cons.length;a++)
      {
        var row_id = cons.item(a).getAttribute("row_id");
        con_arr.push(row_id);
      }
      
      
      for (var i = 0;i < json.length;i++)
      {
        var jsonn = json[i];
        var first = jsonn.rid;
        var children = jsonn.children;
        
        var chldrns = children.split(",");
        for (var j = 0;j < chldrns.length;j++){
          var second = chldrns[j];
              if (con_arr.indexOf(first) !== -1)
              {
                  if (con_arr.indexOf(second) !== -1){
                      
                      var first_con_id = get_con_id(first);
                      var second_con_id = get_con_id(second);
                    
                      var _1knm = $("#con_" + first_con_id).offset();
                      var _2knm = $("#con_" + second_con_id).offset();
                      
                      var x1 = _1knm.left;
                      var y1 = _1knm.top;
                    
                      var x2 = _2knm.left;
                      var y2 = _2knm.top;
                    
                      var newLine = document.createElementNS('http://www.w3.org/2000/svg','line');
                      newLine.setAttribute('id','line_' + first + '__' + second);
                      newLine.setAttribute('x1',x1);
                      newLine.setAttribute('y1',y1);
                      newLine.setAttribute('x2',x2);
                      newLine.setAttribute('y2',y2);
                      $("#connector_canvas").append(newLine);
                     
                  }
              }
            
            
        }
      }
      
      
      console.log(lines);
    }
    function var_mi(row_number)
    {
              
    }
    
    
    
    
    
    function go_save()
    {
        var div_classes = document.getElementsByClassName("ui-item");
        
        
      
      
        var classes = '{"items":[';
      
        for (var i = 0;i < div_classes.length;i++)
        {
            var item = div_classes.item(i);
            var item_id = item.id;
            var item_idd = item_id.replace("div_","");
          
            var style = div_classes.item(i).getAttribute("style");
          
            classes += '{"id":"' + item_idd + '","style":"' + style + '"},';
          
        }
        
      classes += ']}';
      classes = classes.replace("},]","}]");
      
        $.post("<?= Mage::getBaseUrl() ?>productionprocess/index/saveknm",
        {
          knm: classes
        },
        function(data, status){
          alert("Data: " + data + "\nStatus: " + status);
        });

      
    }
    
    function go_details()
    {
      var id = document.getElementById("sel_detail").value;
      var link = "http://snelvlag.nextmp.net/service/or.php?id=" + id;
      window.location.replace(link);
    }
    
    
    // tell the embed parent frame the height of the content
    if (window.parent && window.parent.parent){
      window.parent.parent.postMessage(["resultsFrame", {
        height: document.body.getBoundingClientRect().height,
        slug: "kgfamo4b"
      }], "*")
    }

    // always overwrite window.name, in case users try to set it manually
    window.name = "result"
  </script>
</body>
</html>
