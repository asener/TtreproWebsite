setTimeout(function(){
  Dropzone.autoDiscover = false;
                    
  var modal5 = document.getElementById("myModal5");
  var span = document.getElementsByClassName("close5")[0];
  
  window.onclick = function(event) 
  {
    if (event.target == modal5) {
        modal5.style.display = "none";
    }
  }
  
  span.onclick = function() 
  {
      modal5.style.display = "none"; 
  }
},500);
  




 




function rev_down(obj)
{
    var value = obj.value.trim();
    if (value == '' || value == NaN){
      obj.value = 0;
    }
    set_image_count();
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



function show_double_side_menu(obj,num)
    {
        console.log("show_double_side_menu");
      
      
        removefiles();
        
        setTimeout(function()
                   {
                     
                      var srch  =  document.getElementById("inp_doubleside_count").value;
                          
                         var modal_body_width  = document.body.offsetWidth;
                         var modal_body_height = document.body.offsetHeight;
          
                           
                  
                        var modal_header_height = jQuery(".modal-header").outerHeight();
         
                        var modal_header_height1 = jQuery(".block-upload").outerHeight();
  
                        var modal_footer_height = jQuery(".modal-footer").outerHeight();
          
                        var usable_height = modal_body_height - (modal_header_height1 +   modal_header_height1) - modal_footer_height;
                  
          
                        
                        if (srch == 1){
                         
                            var div_tbl = parent.document.getElementById("div_tbl_" + num);
                            
                          
                            var double_side_div = modal_body_width / 2;
                            var dropzone_width  = (modal_body_width / 2) - 44;


                            jQuery('.div_file_right').hide();
                            document.getElementById("double_side_div").style.width = double_side_div + "px";
                            jQuery(".dropzone").width(dropzone_width);
                            jQuery(".dropzone").height(usable_height);
                          
                            jQuery("#drop_layer").width(dropzone_width);
                            jQuery("#drop_layer").height(usable_height);
                          
                            if (document.getElementById("dz"))
                            {
                                jQuery("#dz").width(dropzone_width);
                                jQuery("#dz").height(usable_height);
                            }  
                            
                          
                          
                            //alert(obj.innerHTML);
                          
                          
                            var item_element = obj.parentElement.parentElement.parentElement;
                          //alert(item_element.getElementsByTagName("td").length);
                        
                          
                          
                            item_element = item_element.getElementsByClassName("a-center").item(5);
                            var item_qty = item_element.getElementsByTagName("input").item(0).value;
                           
                          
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
                                table_html += `<tr>
                                                    <td style="width:5%">` + (i + 1) + `</td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" />       
                                                      <div class="file" style="display:none"></div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed transparent" class="td_image_front"  
ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">translate_1</a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_2</a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_3></a>


<textarea style="width:100%;height:80px;display:none"></textarea><input type="hidden" class="inp_pms_control" value="0"></div>
                                                    </td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" />  
                                                      <div class="file" style="display:none"></div>
                                                      <div  style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed transparent"  class="td_image_back" 
ondragover="allowDrop(event)" ondrop="drop(event,this)">          
                                                        <center>Achterkant<br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">translate_1</a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_2></a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_3></a>


<textarea style="width:100%;height:80px;display:none"></textarea><input type="hidden" class="inp_pms_control" value="0"></div>
                                                    </td>
                                                    <td style="text-align:center;width:15%">
                                                      <input type="text" style="width:50px;text-align:center" value="1" class="double_qty" disabled />

                                                      <div style="margin-top:10px">
                                                          <button class="glyphicon glyphicon-minus btn btn-danger" style="width:40px" onclick="btn_minus(this)"></button>
                                                          <button class="glyphicon glyphicon-plus btn btn-danger" style="width:40px" onclick="btn_plus(this)"></button>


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
                             
                            
                             
                                var mtn = active_inp_size + "|" + active_thumbnail + "|" + active_file + "|" + active_qty;
                              
                             
                             
                                var arr2 = {};
                                arr2["name"] = active_short;
                                arr2["size"] = file_size;
                             
                                var arr_20 = {};
                                arr_20["file"] = active_file;
                                arr_20["short_file"] = active_short;
                                arr_20["thumbnail"] = active_thumbnail;
                            
                                
                             if (modal_body_height > 300){
                               var n = files.includes(active_file);
                               if (n == false){
                                 files.push(active_file);
                                 arr3.push(arr2);
                                 arr4.push(arr_20);
                                 
                                 
                                 
                               }
                               
                               
                               
                               
                               
                             }
                             
                                jQuery(".div_file_right").hide();
                                jQuery("#dropzone_form .div_pms").hide();
                                arr.push(mtn);
                             
                           } 

                    
                            
                            for (var j = 0;j < arr4.length;j++)
                            {
                                var active_arr4 = arr4[j];
                                var file = active_arr4["file"];
                                var short_file = active_arr4["short_file"];
                                var thumbnail = active_arr4["thumbnail"];
                              
                              
                                setTimeout(set_thumbnail(short_file,file,thumbnail),100);
                                
                            }
                            
                          document.getElementById("step-amount").textContent = tr_length;
                              
                           for (var b = 0;b < tr_length;b++)
                            {
                               var active_front = arr[ 2  * b];
                               var back_front = arr[(2 * b) + 1];
                              
                              
                                var active_front_arr = active_front.split("|");
                                var front_file_size = active_front_arr[0];
                                var front_thumbnail = active_front_arr[1];
                                var front_file      = active_front_arr[2];
                                var front_qty       = active_front_arr[3];
                              
                      
                              
                                var front_thumbnail_str = "<img src='" + front_thumbnail + "' style='max-width:196px;max-height:196px' />";
                              
                                var back_front_arr = back_front.split("|");
                                var back_file_size = back_front_arr[0];
                                var back_thumbnail = back_front_arr[1];
                                var back_file      = back_front_arr[2];
                                var back_qty       = back_front_arr[3];
                              
                                var back_thumbnail_str = "<img src='" + back_thumbnail + "' style='max-width:196px;max-height:196px' />";
                              
                              
                              
                              
                              
                                table_html += `<tr>
                                                    <td style="width:5%">` + (b + 1) + `</td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" value= "` + front_file_size + `" />       
                                                      <div class="file" style="display:none">` + front_file + `</div>
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray;text-align:center" class="td_image_front"  
ondragover="allowDrop(event)" ondrop="drop(event,this)">` + front_thumbnail_str + `</div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">translate_1</a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_2</a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_3</a>


<textarea style="width:100%;height:80px;display:none"></textarea><input type="hidden" class="inp_pms_control" value="0"></div>
                                                    </td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" value= "` + back_file_size + `" />  
                                                      <div class="file" style="display:none">` + back_file + `</div>
                                                      <div  style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray;text-align:center"  class="td_image_back" 
ondragover="allowDrop(event)" ondrop="drop(event,this)">` + back_thumbnail_str + `</div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">translate_1</a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_2</a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_3</a>


<textarea style="width:100%;height:80px;display:none"></textarea><input type="hidden" class="inp_pms_control" value="0"></div>
                                                    </td>
                                                    <td style="text-align:center;width:15%">
                                                      <input type="text" style="width:50px;text-align:center" class="double_qty" value="` + back_qty + `" disabled />

                                                      <div style="margin-top:10px">
                                                          <button class="glyphicon glyphicon-minus btn btn-danger" style="width:40px" onclick="btn_minus(this)"></button>
                                                          <button class="glyphicon glyphicon-plus btn btn-danger" style="width:40px" onclick="btn_plus(this)"></button>


                                                      </div>
                                                      <a class="glyphicon glyphicon-trash" style="font-size: 1.4em;margin-top:10px;cursor:pointer" onclick="delete_double_side_bar(this)"></a>

                                                    </td>
                                                </tr>`;
                            } 
                            
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML = "";
                            document.getElementById("table_double_side").getElementsByTagName("tbody").item(0).innerHTML =    table_html; 
                            
                          }
                          
                          
                          
                          
                              
                          
                            
                                      
                                 jQuery(".dropzone").height(usable_height - 85);
                            jQuery("#double_side_div").height(usable_height - 85);
                
                          
                          
                          
                        }
          
                         if (srch == 0){
                             

                            var double_side_div = 0;
                            var dropzone_width  = modal_body_width - 44;
                           
                           jQuery(".dz-preview").css("border:1px dashed");
                           jQuery(".dz-preview").css("padding:5px");
                          

                           document.getElementById("double_side_div").style.width = double_side_div + "px";
                            jQuery(".dropzone").width(dropzone_width);
                            jQuery(".dropzone").height(usable_height - 85);
                           
                            jQuery("#drop_layer").width(dropzone_width);
                            jQuery("#drop_layer").height(usable_height - 85);
                           
                           
                            if (document.getElementById("dz"))
                            {
                                jQuery("#dz").width(dropzone_width);
                                jQuery("#dz").height(usable_height - 85);
                            }  
                           
                            jQuery("#double_side_div").height(usable_height - 85);
                           
                           
                            var div_tbl_html = parent.document.getElementById("div_tbl_" + num).innerHTML;
                            if (div_tbl_html.length > 0)
                            {
                              var div_tbl_table = parent.document.getElementById("div_tbl_" + num).getElementsByTagName("table").item(0);

                                          var div_tbl_table_trs =  div_tbl_table.getElementsByTagName("tr");



                                       var arr = new Array();
                                       var arr30 = new Array(); 
                                       var arr40 = new Array(); 
                                       var files = new Array(); 


                                        document.getElementById("step-amount").textContent = div_tbl_table_trs.length - 1;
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
                                            // myDropzone.emit("addedfile", arr30[i]);
                                            // myDropzone.emit("thumbnail", existingFiles[i], "/image/url");
                                            // myDropzone.emit("complete", arr30[i]);                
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


                                            setTimeout(set_thumbnail2(short_file,file,thumbnail,qty,pms_textarea,pms_case),200);
                                            
                                        }

                            }
                           
                                        
                           
                           
                        }

        },100);    
      
    }
  
  
  
 
  function check_tables(link){
    var table = document.getElementById("shopping-cart-table");
    var inputs = table.getElementsByTagName("input");
    
    var error = 0;
    for (var i = 0;i < inputs.length;i++){
      var className = inputs.item(i).className;
      if (className == 'inp_print'){
          var inp_value = parseInt(inputs.item(i).value);
          if (inp_value == 0){
              var quote_id = inputs.item(i).parentElement.getElementsByClassName("inp_quote").item(0).value;
              
            if (document.getElementById("div_tbl_" + quote_id))
            {
              var quote_table_html = parent.document.getElementById("div_tbl_" + quote_id).innerHTML;
              if (quote_table_html.length == 0){
                error = error + 1;
              }
            }
              
            
          }
      }
    }
    if (error == 0)
    {
      window.location.href = link;
    }
    else
    {
        alert('You must upload file for all printable products');
    }
      return false;
  }



  function removefiles(){
    var files = document.getElementsByClassName("dz-remove");
    for (var i = 0;i < files.length;i++){
      var obj = files.item(0);
      obj.click();
     
    }
  }
  
  
  function delete_double_side_bar(obj){
    var tr_element = obj.parentElement.parentElement;
    var table_element = document.getElementById("table_double_side");
    
    table_element.deleteRow(tr_element.rowIndex);
    
    set_image_count();
    

  }
  function show_double_side_menu2(){
      var table_width = document.getElementById("double_side_div").style.width;
      table_width = table_width.replace("px","");
      table_width = parseInt(table_width);
      
      if (table_width > 0){
          jQuery('.div_file_right').hide();
          
          jQuery(".dz-remove").addClass('dz-remove2');
        
        
        
        
      }
  }

function set_image_id(){
    
    var dz_image_s = document.getElementsByClassName("dz-image");
    for (var i = 0;i < dz_image_s.length;i++){
      var img_id = dz_image_s.item(i).getElementsByTagName("img").item(0).id;
      
      if (img_id.length == 0)
      {
          var image_name = "image_" + i + "_" + parseInt(Math.random() * 100);  
          dz_image_s.item(i).getElementsByTagName("img").item(0).id = image_name;
      }
  
    }
    
    
    
  }
  
  

  function btn_minus(obj){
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
  function btn_plus(obj){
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

  function add_percent_area(file_name){
    var dropzone_element = document.getElementById("dropzone_form");
    var dz_filenames = dropzone_element.getElementsByClassName("dz-filename");
    for (var i = 0;i < dz_filenames.length;i++)
    {
         var dz_element = dz_filenames.item(i);
         var dz_element_span =  trim(dz_element.getElementsByTagName("span").item(0).innerHTML);
         if (file_name == dz_element_span){
            var progress_html = `<div class="c100 p0" class="div_loading_progress"><span class="span_progress">0%</span>
                                    <div class="slice">
                                      <div class="bar"></div>
                                      <div class="fill"></div>
                                    </div>
                                  </div>`;
            var progress_element = dz_element.parentElement.parentElement.getElementsByClassName("dz-image").item(0);
            var progress_element_html = progress_element.innerHTML;
           
            progress_element.innerHTML = progress_element_html + progress_html;
         }
    }
  };
  
  function add_percent_area2(file_name){
    var dropzone_element = document.getElementById("dz");
    var dz_filenames = dropzone_element.getElementsByClassName("dz-filename");
    for (var i = 0;i < dz_filenames.length;i++)
    {
         var dz_element = dz_filenames.item(i);
         var dz_element_span =  trim(dz_element.getElementsByTagName("span").item(0).innerHTML);
         if (file_name == dz_element_span){
            var progress_html = `<div class="c100 p0" class="div_loading_progress"><span class="span_progress">0%</span>
                                    <div class="slice">
                                      <div class="bar"></div>
                                      <div class="fill"></div>
                                    </div>
                                  </div>`;
            var progress_element = dz_element.parentElement.parentElement.getElementsByClassName("dz-image").item(0);
            var progress_element_html = progress_element.innerHTML;
            progress_element.innerHTML = progress_element_html + progress_html;
         }
    }
  };
  
  
  
  
  function upload_percent(file_name,percent){
    var dropzone_element = document.getElementById("dropzone_form");
    var dz_filenames = dropzone_element.getElementsByClassName("dz-filename");
    for (var i = 0;i < dz_filenames.length;i++)
    {
         var dz_element = dz_filenames.item(i);
         var dz_element_span =  trim(dz_element.getElementsByTagName("span").item(0).innerHTML);
         if (file_name == dz_element_span){
            var div_loading_progress_element = dz_element.parentElement.parentElement.getElementsByClassName("c100").item(0);
            var span_progress_element = dz_element.parentElement.parentElement.getElementsByClassName("span_progress").item(0);
           
           
           
            div_loading_progress_element.className = "c100 p" + parseInt(percent);
            span_progress_element.innerHTML        = percent + "%";
         }
    }
  }
    function upload_percent2(file_name,percent){
    var dropzone_element = document.getElementById("dz");
    var dz_filenames = dropzone_element.getElementsByClassName("dz-filename");
    for (var i = 0;i < dz_filenames.length;i++)
    {
         var dz_element = dz_filenames.item(i);
         var dz_element_span =  trim(dz_element.getElementsByTagName("span").item(0).innerHTML);
         if (file_name == dz_element_span){
            var div_loading_progress_element = dz_element.parentElement.parentElement.getElementsByClassName("c100").item(0);
            var span_progress_element = dz_element.parentElement.parentElement.getElementsByClassName("span_progress").item(0);
           
           
           
            div_loading_progress_element.className = "c100 p" + parseInt(percent);
            span_progress_element.innerHTML        = percent + "%";
         }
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
  
  
    function if_images_uploaded(){
         var image_divs = document.getElementsByClassName("dz-image");
         var error = 0;
          var step_amount = parseInt(document.getElementById("step-amount").textContent);
          var total_amount = parseInt(document.getElementById("total_amount").textContent); 
        
          var double_side_div_gen = parseInt(document.getElementById("double_side_div").style.width);
      
      
          if (double_side_div_gen == 0){
              for (var i = 0;i < image_divs.length;i++){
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
               else{
                 error = error + 1;
               }
             } 
          }
      
          if (double_side_div_gen > 0){
            if (step_amount !== total_amount){
              error = 1;
            }
          }
      if (error == 0){
        return true;
      }  
      else{
        return false;
      }
    }
  
  
    function get_table_data(num){
          if (if_images_uploaded() == false){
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
              var link = 'https://sn6.alisener.com.tr/service/fileupload2/settabledata.php';
           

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
                    parent.document.getElementById("div_tbl_" + num).innerHTML = "";
                    parent.document.getElementById("div_tbl_" + num).innerHTML = obj.table_html;
                  
                  
                  
                  parent.document.getElementById("close_btn").click();
               
                 myDropzone.removeAllFiles();


                  
                }
                if (stat == "fail"){
                    var msg = obj.msg;
                    alert(msg);
                }  
              
              
                parent.document.getElementById("div_tbl_" + num).innerHTML = obj.table_html;
               
              
              });
      }
      else{
        alert("You havent added any file");
      }

      
    }
    function get_software_pms_price()
    {
        var divs = document.getElementById("shopping-cart-table").getElementsByTagName("div");
      
        var total = 0;
        
        for (var i = 0;i < divs.length;i++)
        {
            var div_id = divs.item(i).getAttribute("id");
            if (div_id)
            {
              if (div_id.indexOf("div_tbl") !== -1)
              {
                  var trs = divs.item(i).getElementsByTagName("table").item(0).getElementsByTagName("tr");
                  for (var j = 1; j < trs.length;j++)
                  {
                      var active_td = trs.item(j).getElementsByTagName("td").item(1);
                      
                      var pms_textarea = active_td.getElementsByClassName("inp_pms_textarea").item(0).value.trim();
                      var pms_case = parseInt(active_td.getElementsByClassName("inp_pms_case").item(0).value.trim());
                    
                      if (pms_textarea.length > 0)
                      {
                          if (pms_case == 0)
                          {
                              total += 15;//<?= $software_pms_price ?>;
                          }
                      }
                    
                  }
              }
            }
        }
      return total;
    }
  
    function get_hardware_pms_price()
    {
        var divs = document.getElementById("shopping-cart-table").getElementsByTagName("div");
      
        var total = 0;
        
        for (var i = 0;i < divs.length;i++)
        {
            var div_id = divs.item(i).getAttribute("id");
            if (div_id)
            {
              if (div_id.indexOf("div_tbl") !== -1)
              {
                  var trs = divs.item(i).getElementsByTagName("table").item(0).getElementsByTagName("tr");
                  for (var j = 1; j < trs.length;j++)
                  {
                      var active_td = trs.item(j).getElementsByTagName("td").item(1);
                      
                      var pms_textarea = active_td.getElementsByClassName("inp_pms_textarea").item(0).value.trim();
                      var pms_case = parseInt(active_td.getElementsByClassName("inp_pms_case").item(0).value.trim());
                    
                      if (pms_textarea.length > 0)
                      {
                          if (pms_case == 1)
                          {
                              total += 25;//<?= $hardware_pms_price ?>;
                          }
                      }
                    
                  }
              }
            }
        }
      return total;
    }
  
    function fill_cart_total_table()
    {
        var link = 'fileuploadlist/index/getcarttotaltable';
        jQuery.get(link, function(data, status){
          var json = JSON.parse(data);
          if (json)
          {
              var stat = json.stat;
              if ( stat == "ok")
              {
                  var subtotal = json.subtotal;
                  var shipping_amount = json.shipping_amount;
                  var shipping_description = json.shipping_description;
                  var grand_total = json.grand_total;
                  var tax_amount = parseFloat(json.tax_amount);
                
                  var software_pms_price = get_software_pms_price();
                  var hardware_pms_price = get_hardware_pms_price();
                
                  var total =  parseFloat(subtotal) +  parseFloat(shipping_amount) + parseFloat(software_pms_price) + parseFloat(hardware_pms_price);
                
                  var tax = 0;
                  if (tax_amount > 0)
                  {
                      tax = total * 0.21;
                  }
                  
                
                  var html = `<tfoot><tr>
                                <td style="" class="a-right" colspan="1">Subtotaal</td>
                                <td style="" class="a-right"><span class="price">€&nbsp;` + parseFloat(subtotal).toFixed(2) + `</span></td>
                            </tr>`;
                if (shipping_description.length > 0)
                {
                    html += `<tr>
                              <td style="" class="a-right" colspan="1">Verzending en verwerking (` + shipping_description + `)</td>
                              <td style="" class="a-right"><span class="price">€&nbsp;` + parseFloat(shipping_amount).toFixed(2) + `</span></td>
                          </tr>`;
                }
                 
                    html += `<tr>
                                  <td colspan="1" style="" class="a-right">Software Pms</td>
                                  <td style="" class="a-right"><span class="price">€&nbsp;` + software_pms_price.toFixed(2) + `</span></td>
                            </tr>`;
                  
                    html += `<tr>
                                  <td colspan="1" style="" class="a-right">Hardware Pms</td>
                                  <td style="" class="a-right"><span class="price">€&nbsp;` + hardware_pms_price.toFixed(2) + `</span></td>
                            </tr>`;
                
                    html += `<tr>
                                  <td style="" class="a-right" colspan="1"><strong>Totaal (excl. BTW)</strong></td>
                                  <td style="" class="a-right"><strong><span class="price">€&nbsp;` + total.toFixed(2) + `</span></strong></td>
                            </tr>`;
                
                    html += `<tr>
                                  <td style="" class="a-right" colspan="1">BTW</td>
                                  <td style="" class="a-right"><span class="price">€&nbsp;` + tax.toFixed(2) + `</span></td>
                            </tr>`;
                    html += `<tr>
                                  <td style="" class="a-right" colspan="1"><strong>Totaal (incl. BTW)</strong></td>
                                  <td style="" class="a-right"><strong><span class="price">€&nbsp;` + (tax + total ).toFixed(2) + `</span></strong></td>
                             </tr></tfoot>`;
                
                
                
                document.getElementById("shopping-cart-totals-table").innerHTML = html;
                
              }
              if (stat == "fail")
              {
                  var msg = json.msg;
                  alert(msg);
              }
          }
          
          
        });
    }
  
  


function randomInt(min,max){
    return Math.floor(Math.random() * (max - min)) + min;
}  

function initDropzones() {
  jQuery('.dropzone').each(function () {

        let dropzoneControl = jQuery(this)[0].dropzone;
        if (dropzoneControl) {
            dropzoneControl.destroy();
        }
    });
}
  

    
  
    



  var myDropzone;
    function add_file2(obj,num,num2)
  {
         
        document.getElementById("inp_knm").value = randomInt(100,900);
    
    
         document.getElementById("total_amount").textContent = num2;
         document.getElementById("step-amount").textContent = 0;
         setTimeout(show_double_side_menu3(obj,num),500);
    
          //document.getElementById("btn_modal").setAttribute("onclick","get_table_data3(" + num + ")");
         // document.getElementById("btn_finish").setAttribute("onclick","get_table_data3(" + num + ")")
    
    
    
    
              jQuery('#myModal').modal({
                      backdrop: 'static',
                      keyboard: false
                  })
  }
  document.addEventListener("DOMContentLoaded", function() {
    var qid = document.getElementById("inp_qid").value;
    var qty = document.getElementById("inp_qty").value;
    var c = document.getElementById("inp_c").value;
    
    add_file(this,qid,qty,c);
});

  
  
    function add_file(obj,num,num2,c){
      //document.getElementById("total_amount").textContent = num2;
      //document.getElementById("step-amount").textContent = 0;
      show_double_side_menu(obj,num);
        
          
          
      
          initDropzones();
            myDropzone = new Dropzone(
                ".dropzone",
                {
                    url: "https://upandconverts.com/code/fileupload.php?site=snellermedia&c=" + c,
                    method: "POST",
                    paramName:'media',
                    chunking: true,
                    forceChunking:true,
                    chunkSize: 102400, // 1M chunk size
                    addRemoveLinks: true,
                    parallelUploads: 10,
                    maxFileSize:3
                }
            );


                //document.getElementById("div_progress").innerHTML = "0%";
                //document.getElementById("div_progress").style.width = "0%";
                document.getElementById("file_name").value = num; 

                var div_tbl = "div_tbl_" + num;
                if (document.getElementById(div_tbl))
                  {
                        if (document.getElementById(div_tbl).innerHTML !== '')
                        {
                            var img = document.getElementById(div_tbl).getElementsByTagName("img")[0].src;
                            var html = "<center><img src='" + img + "?id=" + Math.random() + "' /></center>";
                            document.getElementById("div_result").innerHTML = html;
                             //document.getElementById("div_result").style.display = "inline";
                             //document.getElementById("dropzone_form").style.display = "none";
                             //document.getElementById("div_progress").style.display = "none"; 
                        }
                        else
                        {
                          document.getElementById("div_result").innerHTML = "";
                          Dropzone.forElement('.dropzone').removeAllFiles(true);

                       //   document.getElementById("dropzone_form").style.display = "inline";
                         // document.getElementById("div_progress").style.display = "block";
                        }

                  }
                  var result = document.getElementById("div_result").innerHTML;
                  if (result.length > 0){

                  }

                  //document.getElementById("btn_modal").setAttribute("onclick","get_table_data(" + num + ")");
                  //document.getElementById("btn_finish").setAttribute("onclick","get_table_data(" + num + ")")
                  //document.getElementById("btn_modal2").setAttribute("onclick","get_table_data(" + num + ")");

          //jQuery(".dz-hidden-input").prop("disabled",true);
          
    
    }
  
  
  function setFile(num,file_location,thumbnail_file_location,file_type)
  {       
          num = document.getElementById("file_name").value;
          var link = "productionprocess/index/setfilelinkx";

    
          jQuery.post(link,
          {
            qu: num,
            fl: file_location,
            tl: thumbnail_file_location,
            ex: file_type  
             
          },
          function(data, status){

            document.getElementById("btn_accepting").style.display = "block";
            
          });
  }
  
  function readFromServer(text){

     console.log(text);  
    //document.getElementById("dropzone_form").style.display = "none";
    
    var json = JSON.parse(text);
    var status = json.status;
    var file_location = json.file_location;
    var file_number   = json.file_number;
    var file_type     = json.type;
    
    
    if (status == 'success'){
        //document.getElementById("div_result").style.display = "none";
      
        var html2 = `<center><h2  style='font-size:30px'>File is uploaded successfully</h2></center>
                     <center><h4  style='font-size:25px'>Thumbnail is being created.Pls wait...
	                      <img style="width:50px;height:50px" src="media/pattern/loading.gif" /></h4>
                    </center>`;
      
       document.getElementById("div_result").innerHTML = html2;
    
         var link = "https://upandconverts.com/createthumbnail_sn.php";
         //document.getElementById("btn_modal2").style.display = "none";
        // document.getElementById("btn_modal").style.display = "none";

        jQuery.post(link,
          {
            fl: file_number,
            tp: file_type    
          },
          function(data, status){
            console.log(data);
          
          
            var json = JSON.parse(data);
          console.log(json);
          
            var status = json.stat;
            if (status == 'success'){
              
              
              var thumbnail_file_location = json.file_location;
              var html = "<center><img src='" + thumbnail_file_location + "?id=" + Math.random() + "' /></center>";
              html += `<center><h2 style='font-size:30px'>File is uploaded successfully</h2></center>
                       <center><h4 style='font-size:25px'>Thumbnail has been created.</h4></center>`;
              
              html += "<button id='btn_accepting' class='btn btn-danger' style='display:none;width:100%;margin-top:20px' onclick='accept_printing(" + file_number + ")'>Accept Printing</button>";
              
              document.getElementById("div_result").innerHTML = html;
              
     
             setFile(file_number,file_location,thumbnail_file_location,file_type);
             //document.getElementById("btn_modal2").style.display = "inline";
             //document.getElementById("btn_modal").style.display = "inline"; 
              
              
              
            }
          else{
            var message = json.message;
              document.getElementById("div_result").innerHTML = message;
          }
          });
    }
    

  }
  
  function accept_printing(num){
          var link = "productionprocess/index/acceptprinting"
          jQuery.post(link,
          {
            qu: num
          },
          function(data, status){
                jQuery('#myModal').modal('hide');
                get_table_data(num);
            
            
            //alert("Data: " + data + "\nStatus: " + status);
          });
  }
  
  function change_file(){
    Dropzone.forElement('.dropzone').removeAllFiles(true);
    
    document.getElementById("div_result").innerHTML = ""; 
 
   // document.getElementById("div_result").style.display = "none";
   // document.getElementById("dropzone_form").style.display = "block";
    
    
    //document.getElementById("div_progress").innerHTML = "0%";
    //document.getElementById("div_progress").style.width = "0%";
    
    //document.getElementById("div_progress").style.display = "block";  
    
  }
   function create_thumbnail(file){
       var qid   = document.getElementById("inp_qid").value;
       var site  = "snellermedia";
       var c     = document.getElementById("inp_c").value;
        
       var file_extension = file.name.split('.').pop();
       var uuidd = file.upload.uuid;
       var new_file_name = qid + "-" + site + "-" + c + "-" + uuidd + "." + file_extension;
     
      
       var element = document.getElementById(new_file_name); 
       var img_element = element.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);
       img_element.src = "https://sn6.alisener.com.tr/service/fileupload2/images/LoaderIcon.gif";
      
       var link = "https://upandconverts.com/code/createthumbnail.php";
      
     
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
        
        
            var json = JSON.parse(data);
        
        console.log(json);
            var status = json.stat;
            if (status == 'success'){
                      var converted_thumbnail = json.thumbnail_file_location;
                      var file_location = json.file_location;
              
                      
                      
              
                      var dz_file_element = element.getElementsByClassName("dz-filename").item(0);
                      dz_file_element.setAttribute("thumbnail_file_location",converted_thumbnail);
                      dz_file_element.setAttribute("file_location",file_location);
              
                      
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
                        
                        var c100_element = element.getElementsByClassName("c100").item(0);
                        c100_element.style.display = "none";
                      }
                      
                      img.src = converted_thumbnail;
                  
                
            }
        if (status == "fail")
        {
             var message = json.message;
             alert(message);
        }
      });
    
     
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
function trim(str)
{
  return str.trim();
}
    function set_thumbnail3(file_name,file_long_name,converted_thumbnail){

     var dz_filenames  = document.getElementsByClassName("dz-filename");

                for (var i = 0;i < dz_filenames.length;i++)
                {
                    var span_text = dz_filenames.item(i).getElementsByTagName("span").item(0).textContent;
                   
                  
                    if (span_text == file_name){
                      dz_filenames.item(i).setAttribute("file_location",file_long_name);
                      dz_filenames.item(i).setAttribute("thumbnail_file_location",converted_thumbnail);
                      var par_elem = dz_filenames.item(i).parentElement.parentElement;
                     // par_elem.parentElement.getElementsByClassName("div_file_right").item(0).style.display = "none";   
                      var img_element = par_elem.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);
                      var img_element_src = img_element.getAttribute("src");
                      
                      if (img_element_src == null || img_element_src == undefined || img_element_src.indexOf("LoaderIcon.gif") !== -1)
                     { 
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
                      
                      console.log("remove");
                      
                      var elem = dz_filenames.item(i).parentElement.parentElement;
                      elem.getElementsByClassName("c100").item(0).remove();
                      console.log("removed");
                    }
                    }
                  
                  
                }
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
   data = document.getElementById("inp_img").value;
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
        
        if (img_width < img_height){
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
    set_image_count();
}
  
    function file_uploaded(){
      //document.getElementById("div_progress").style.width = "100%";
      //document.getElementById("div_progress").innerHTML   = "100%";
      //document.getElementById("dropzone_form").style.display = "none";
      //document.getElementById("div_progress").style.display = "none";
      


        
  }
  function drag_over(){
    document.getElementById("drop_layer").style.display = "none";
    console.log("drag over");
  }
  function show_layer(){
    console.log("show_layer");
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
             
             function add_line(){
                var total_amount = parseInt(document.getElementById("total_amount").textContent);
                var table = document.getElementById("table_double_side");
                var tr_count = active_total();
               
                if (total_amount > tr_count)
                {
                    for (var i = 1;i <= total_amount;i++){
                      var src_mtn = '>' + i + '</td>';
                      var table_double_side_str = document.getElementById("table_double_side").innerHTML;
                      if (table_double_side_str.indexOf(src_mtn) == -1){
                          
                           var tr_count2 = active_total(); 
                            if (total_amount > tr_count2)
                            {
                                var row = table.insertRow(i);
                                var cell0 = row.insertCell(0);
                                var cell1 = row.insertCell(1);
                                var cell2 = row.insertCell(2);
                                var cell3 = row.insertCell(3);
                                cell3.className = "input_td";  
                              
                                cell0.innerHTML = i;
                                cell1.innerHTML = `<input type="hidden" class="tbl_size" />       
                                                      <div class="file" style="display:none"></div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray" 
                                                            class="td_image_front"  
                                                            ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
            <div class="div_pms" style="display:block;margin-top:10px">
            <a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">translate_1</a>
            <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_2</a>
            <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_3</a>



        <textarea style="width:100%;height:80px;display:none"></textarea><input type="hidden" class="inp_pms_control" value="0"></div>`;
                                cell2.innerHTML = `<input type="hidden" class="tbl_size" />       
                                                      <div class="file" style="display:none"></div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray" 
                                                            class="td_image_back"  
                                                            ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
              <div class="div_pms" style="display:block;margin-top:10px">
              <a class="btn btn-danger" style="display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">translate_1</a>
              <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_2</a>
              <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >translate_3</a>


          <textarea style="width:100%;height:80px;display:none"></textarea><input type="hidden" class="inp_pms_control" value="0"></div>`;
                                cell3.innerHTML = `<input type="text" style="width:50px;text-align:center" class="double_qty" value="1" disabled />
                                                  <div style="margin-top:10px"><button class="glyphicon glyphicon-minus btn btn-danger" 
                                                  style="width:40px" onclick="btn_minus(this)"></button>
                              
                                                  <button class="glyphicon glyphicon-plus btn btn-danger" style="width:40px" onclick="btn_plus(this)"></button>
                                                  </div><a class="glyphicon glyphicon-trash" style="font-size: 1.4em;margin-top:10px;cursor:pointer" 
                                                  onclick="delete_double_side_bar(this)"></a>`;
                                
                                
                              
                            }
                      }
                      
                      
                    }
                }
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

  
  
  function more_double_side(){
    
  }
  
  function pmscontrol(obj)
  {
      
      modal5.style.display = "block";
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
    
    
      var inp_pms_control = document.getElementById(active_pms).getElementsByTagName("input").item(0);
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
    
    
      span.click();
    
  }