  //var site = document.getElementById("inp_site").value.trim();
  //var inp_c =  document.getElementById("inp_c").value.trim(); 
  
  var site = "ttrepro";
  var inp_c = 1000;
   
    function dosya_yukle(s3,fileName, file, folderName,new_file_name)
    {
        
        const params = {
         Bucket: "ttrepro",
         Key: folderName + new_file_name,
         Body: file,
         ContentType: file.type
       };
       return s3.upload(params, function(err, data) {
    
         if (err) {
           console.log('There was an error uploading your file: ', err);
           return false;
         }
         console.log('Successfully uploaded file.', data);
         
          const aclParams = {
              Bucket: 'ttrepro',
              Key: folderName + new_file_name,
              ACL: 'public-read'
            };
            s3.putObjectAcl(aclParams, (aclErr, aclData) => {
              if (aclErr) {
                console.error("Error setting object ACL:", aclErr);
              } else {
                console.log("Object ACL set to public read");
              }
            });
         
         
         return true;
       });
    }
    Dropzone.autoDiscover = false;
        var do_url = "https://otherspaces.ams3.digitaloceanspaces.com";
        
        const myDropzone = new Dropzone('#dropper', {
        url: do_url,
        paramName: 'file',
        maxFilesize: 20000, // Maksimum dosya boyutu (MB cinsinden)

  //acceptedFiles: 'image/*', // Sadece belirli tÃ¼rdeki dosyalarÄ± kabul etmek iÃ§in
  
              init: function() {
                this.on('sending', function(file, xhr, formData) {
                  // DigitalOcean Spaces ile gerekli ayarlarÄ± yapÄ±n
                  const accessKey = 'DO009266L848K2LVEGQM';
                  const secretKey = '2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI';
                  const spacesEndpoint = new AWS.Endpoint('ams3.digitaloceanspaces.com'); // DigitalOcean Spaces'in bÃ¶lge URL'si
                  const s3 = new AWS.S3({
                    endpoint: spacesEndpoint,
                    accessKeyId: accessKey,
                    secretAccessKey: secretKey
                  });
            
                    
                    console.log(file.upload.uuid);
                    
                    file.previewElement.id = file.upload.uuid;
                    
                    add_percent_area(file.upload.uuid);
                    
                    var qid = document.getElementById("inp_qid").value;
                    
                    var uuid = file.upload.uuid;
                    //uuid = uuid.replace(/-/g, "_");
                    var ext = file.upload.filename.split('.').pop();
                    const d = new Date();
                    let t = d.getTime()
                    
                    var realfilename = file.upload.filename;
        
                    //var new_file_name =  uuid + "____" + t + "." + ext;
                    var new_file_name =  uuid + "." + ext;
                    
                    
                    var thumb_file_location = do_url + "/files/" + site + "/" + inp_c + "/" + qid + "/" + new_file_name;
                    let thumbcreated = false;
                    
                    dosya_yukle(s3,file.name, file, "files/" + site + "/" + inp_c + "/" + qid + "/",new_file_name).on('httpUploadProgress', function(progress) {
                           let progressPercentage = progress.loaded / progress.total * 100;
                           progressPercentage = Math.round(progressPercentage * 10) / 10;
                           
                           console.log(file.upload.uuid + "______" + progressPercentage);
                           //progressBar.style.width = progressPercentage + "%";
                          
                          upload_percent(file.upload.uuid,progressPercentage);
                           if (progressPercentage < 100) {
                             //fileUpload.progressStatus = progressPercentage;
                           
                             
                             //upload_percent(file.upload.uuid,progressPercentage);
             
                             
                             //file.previewElement.innerHTML = "<span>" + progressPercentage + "</span>";
                             
                           
                           } else if (progressPercentage == 100) {
                             //fileUpload.progressStatus = progressPercentage;
                    
                            console.log("create_thumbnail");    
                    
                             //fileUpload.status = "Uploaded";
                             if (thumbcreated == false)
                             {
                                 create_thumbnail(file,thumb_file_location,realfilename);
                                 thumbcreated = true;
                             }
                             
                           
                               
                               
                           }
                           
                });
                //  s3.upload(params, function(err, data) {
                      
             
             
            
            


            
            
            
                });
                
                
                
       
                
                
              }});
   
   
   

          var switcher = document.getElementsByClassName('switcher');
    for(let s = 0; s<switcher.length; s++){
        switcher[s].addEventListener('click', function() {
            setTimeout(() => {
                this.classList.toggle('switcherActive');
            }, 150);
        });
    }
    
    
    
    
    
    
function show_waarschuwing()
{
  document.getElementById("btn_myModalWaarschuwing").click();
}    
function dropperOnen()
{
    document.getElementById("dropper").click();
}
function add_line()
{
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
                                                   <input type="hidden" class="li_name" />
                                                   <input type="hidden" class="li_size" />
                                                   <input type="hidden" class="li_width" />
                                                   <input type="hidden" class="li_height" />
                                                    <input type="hidden" class="li_dpi" />
                                                  
                                                    <div class="file" style="display:none"><\/div>    
                                                    <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray" 
                                                            class="td_image_front"  
                                                            ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.<\/center>
                                                      <\/div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger div_pms_a" onclick="pmscontrol(this)">Control Pms?<\/a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Software Pms Selected<\/a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Hardware Pms Selected<\/a>



<textarea style="width:100%;height:80px;display:none"><\/textarea><input type="hidden" class="inp_pms_control" value="0"><\/div>`;
                                
                
                cell2.innerHTML = `<input type="hidden" class="tbl_size" /> 
                                    <input type="hidden" class="li_name" />
                                    <input type="hidden" class="li_size" />
                                    <input type="hidden" class="li_width" />
                                    <input type="hidden" class="li_height" />
                                    <input type="hidden" class="li_dpi" />
                                    
                                    <div class="file" style="display:none"><\/div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);border:2px dashed gray" 
                                                            class="td_image_back"  
                                                            ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Achterkant
                                                        <br>
                                                        Sleep hier uw bestand heen.<\/center>
                                                      <\/div>
<div class="div_pms" style="display:block;margin-top:10px">
<a class="btn btn-danger div_pms_a"  onclick="pmscontrol(this)">Control Pms?<\/a>
<a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Software Pms Selected<\/a>
<a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >Hardware Pms Selected<\/a>


<textarea style="width:100%;height:80px;display:none"><\/textarea><input type="hidden" class="inp_pms_control" value="0"><\/div>`;
                               
                
                                cell3.innerHTML = `<div style="margin-top:10px; display: flex">
													  <span style="-webkit-box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%);
    box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%); display: flex; border-radius: 13px;">
                                                          <button class="glyphicon glyphicon-minus text-center" style="width:30px;" onclick="btn_minus2(this)"></button>
															
															<input type="text" style="width:30px; text-align:center; background-color: #fff; border:none; border-left: 1px solid rgb(0, 65, 97); border-right: 1px solid rgb(0, 65, 97); " class="double_qty" value="1" disabled="">

														  <button class="glyphicon glyphicon-plus  text-center" style="width:30px" onclick="btn_plus2(this)"></button>
														</span>
													<span style="-webkit-box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%);
    box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%); display: flex; border-radius: 5px; margin: 0 0 0 10px; padding: 5px;">
														<a class="glyphicon glyphicon-trash" style="font-size: 1em;cursor:pointer" onclick="delete_double_side_bar(this)"></a>
			                                        </span>
                                                      </div> `;                 
                                
                                
                              
                            }
                      }
                      
                      
                    //}
                }
         }

function active_total()
{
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
              setTimeout(function()
              {
                console.log("Executed after 1 second");
              }, 1000);

            var active_json = json[i];
            var uid = active_json.uid;
            var file = active_json.file;
            var thumbnail = active_json.thumbnail;
            var filename = active_json.filename;
            var filename2 = active_json.filename2;
            var stat = active_json.stat;
            var filesize = active_json.filesize;
            var file_data = active_json.filedata;
            var width = parseFloat(file_data[0].width);
            var height = parseFloat(file_data[0].height);
            var dpi    = file_data[0].dpi; 
            
            
             console.log(active_json);
             console.log(uid);
             
            
            if (document.getElementById(uid) && uid.indexOf("_") == -1)
            {
                
                
                console.log("var");
                var element = document.getElementById(uid);
                
                console.log("uid : " + uid);
                console.log("file : " + file);
                console.log("thumbnail : " + thumbnail);
                
                
                var dz_file_element = element.getElementsByClassName("dz-filename").item(0);
                dz_file_element.setAttribute("thumbnail_file_location",thumbnail);
                dz_file_element.setAttribute("file_location",file);
                var img_element = element.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0); 
                var img = new Image();
                      img.onload = function() {
                        
                        if (thumbnail.split("_").length > 1)
                        {
                            //var thumb_split0 = thumbnail.split("_")[0];
                            //var thumb_split1 = thumbnail.split("_")[1];
                            //var thumb_ext = thumb_split1.split(".")[1];
                            //thumbnail = thumb_split0 + "_0." + thumb_ext;
                
                
                            //var file_split0     = file.split("_")[0];
                            //var file_split1     = file.split("_")[1];
                            //var file_ext        = file_split1.split(".")[1];
                            //file                = file_split0 + "_0." + file_ext;
                        }
                        
                          
                        
                  
                        
                          
                          
                        var width_rate = this.width / 220;
                        var height_rate = this.height / 220;
                        var rate = Math.max(width_rate,height_rate);
                        var width_a = (220 - (this.width / rate)) / 2;
                        var height_a = (220 - (this.height / rate)) / 2;
                   
                        
                        var img_element_src = img_element.getAttribute("src");
                        if (img_element_src.indexOf("LoaderIcon.gif") !== -1)
                        {
                            img_element.src = thumbnail;
                        }
                        
                        
                        
                        img_element.style.marginLeft = width_a + "px";
                        img_element.style.marginTop = height_a + "px";
                        
                        
                        if (this.width > this.height)
                        {
                            img_element.style.width = "220px";
                            img_element.style.height = (this.height  / width_rate) + "px";
                        }
                        
                        if (this.height > this.width)
                        {
                            img_element.style.height = "220px";
                            img_element.style.width = (this.width / height_rate) + "px";
                        }
                        if (this.height == this.width)
                        {
                            img_element.style.height = "220px";
                            img_element.style.width = "220px";
                        }
                        
                        
                     
                        
                        var c100_element = element.getElementsByClassName("pie-wrapper").item(0);
                        c100_element.style.display = "none";
                      }
                      
                      if (thumbnail.split("_").length > 1)
                        {
                           // var thumb_split0 = thumbnail.split("_")[0];
                        //    var thumb_split1 = thumbnail.split("_")[1];
                         //   var thumb_ext = thumb_split1.split(".")[1];
                          //  thumbnail = thumb_split0 + "_0." + thumb_ext;
                
                        }
                        var img_element_src = img_element.getAttribute("src");
                        if (img_element_src.indexOf("LoaderIcon.gif") !== -1)
                        {
                            img_element.src = thumbnail;
                        }
                        
                        var img_src = img.getAttribute("src");
                        //if (img_src.indexOf("LoaderIcon.gif") !== -1)
                        //{
                           // img__.src = thumbnail;
                            img.src = thumbnail;
                        //}
                        
                        
                      
                      
                     
                
                  var rate = width / height;
                 
                  
                  
                  var _width = parseFloat(document.getElementById("inp_width").value);
                  var _height = parseFloat(document.getElementById("inp_height").value);
                  var _rate   = _width / _height;
                  
                
                  
                  
                  var error = "";
                  if (dpi < 72)
                  {
                      error = "resolution error.dpi must be greater 72";
                      //element.getElementsByClassName("div_file_error").item(0).style.display = "block";
                  }
                  
                  element.getElementsByClassName("div_info").item(0).style.display = "block";
                  
                  var name = element.getElementsByClassName("dz-filename").item(0).getElementsByTagName("span").item(0).textContent;
                
                  var size = element.getElementsByClassName("dz-size").item(0).getElementsByTagName("span").item(0).textContent;
                  
                  
                  
                  var ht = `<ul>
                                <li class="li_name"><a>Name : ` + filename2 + `</a></li>
                                <li class="li_size"><a>Size : ` + filesize + `</a></li>
                                <li class="li_width"><a>Width : ` + width + `cm</a></li>
                                <li class="li_height"><a>Height : ` + height + `cm</a></li>
                                <li class="li_dpi"><a>Dpi : ` + dpi + `</a></li>
                                
                            </ul>`;
                  element.getElementsByClassName("div_info").item(0).innerHTML = ht;
            }
            else
            {
                console.log("yok");
                  var arr3 = new Array();
                   var arr2 = {};
                   arr2["name"] = uid;
                   arr2["size"] = filesize;
                   

                   arr3.push(arr2);
                   myDropzone.emit("addedfile", arr3[0]);
                   myDropzone.emit("thumbnail", arr3[0], thumbnail);
                   myDropzone.emit("complete", arr3[0]);
                   
                   set_image_count();
                   set_div_info_alt(uid,filename,filesize,width,height,dpi,file,thumbnail,"");
              
                  
            }
            
           
          }
          
        }
       
 
    }
    
  function set_div_info_alt(uid,filename,size,width,height,dpi,file,thumbnail,error)
  {
        console.log("uid : " + uid);
        console.log("file_name : " + filename);
        console.log("file : " + file);
        console.log("thumbnail : " + thumbnail);
      
      size = size.toString();
      width = width.toString();
      height = height.toString();
      dpi = dpi.toString();
      
      
      var dz_element_count = document.getElementsByClassName("dz-preview").length;
                  for (var i = 0; i < dz_element_count;i++)
                  {
                       var active_dz = document.getElementsByClassName("dz-preview").item(i);
                       var active_img = active_dz.getElementsByTagName("img").item(0);
                       var active_img_alt = active_img.getAttribute("alt");
                       if (active_img_alt == uid)
                       {
                          active_dz.setAttribute("id",uid);
                          var rate = width / height;
                 
                              if (dpi < 72)
                                {
                                    error = "resolution error.dpi must be greater 72";
                                    //active_dz.getElementsByClassName("div_file_error").item(0).style.display = "block";
                                    dpi_text = `<a>Dpi : ` + dpi + `</a>`;
                                }
                                else
                                {
                                    dpi_text = dpi;
                                }
                            
                            
                            
                            if (filename.indexOf("Name : ") !== -1)
                            {
                                filename = filename.replace("Name : ","");
                                filename = filename.replace("<a>","");
                                filename = filename.replace("</a>","");
                            }
                           
                             if (size.indexOf("Size : ") !== -1)
                            {
                                size = size.replace("Size : ","");
                                size = size.replace("<a>","");
                                size = size.replace("</a>","");
                            }
                            if (width.indexOf("Width : ") !== -1)
                            {
                                width = width.replace("Width : ","");
                                width = width.replace("<a>","");
                                width = width.replace("</a>","");
                            }
                            if (height.indexOf("Height : ") !== -1)
                            {
                                height = height.replace("Height : ","");
                                height = height.replace("<a>","");
                                height = height.replace("</a>","");
                            }
                            
                             if (dpi.indexOf("Dpi : ") !== -1)
                            {
                                dpi = dpi.replace("Dpi : ","");
                                dpi = dpi.replace("<a>","");
                                dpi = dpi.replace("</a>","");
                            }
                          
                            
                            
                            active_dz.getElementsByClassName("li_name").item(0).innerHTML = `<a>Name : ` + filename + `</a>`;
                            active_dz.getElementsByClassName("li_size").item(0).innerHTML = `<a>Size : ` + size + `</a>`;
                            active_dz.getElementsByClassName("li_width").item(0).innerHTML = `<a>Width : ` + width + `</a>`;  
                            active_dz.getElementsByClassName("li_height").item(0).innerHTML = `<a>Height : ` + height + `</a>`; 
                            
                            active_dz.getElementsByClassName("li_dpi").item(0).innerHTML =  dpi_text ;  
                            
                            
                            
                            var dz_filename_element = active_dz.getElementsByClassName("dz-filename").item(0);
                            dz_filename_element.setAttribute("file_location",file);
                            dz_filename_element.setAttribute("thumbnail_file_location",thumbnail);
                        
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
      
  function set_software()
  {
      document.getElementById("active_case").value = "0";
      document.getElementById("a_software").className = "btn active-modal-btn btn-size";
      document.getElementById("a_hardware").className = "btn deactive-modal-btn btn-size";
      document.getElementById("a_select").innerHTML = "Software Pms Selected";
  }
  
  function set_hardware()
  {
      document.getElementById("active_case").value = "1";
      document.getElementById("a_hardware").className = "btn active-modal-btn btn-size";
      document.getElementById("a_software").className = "btn deactive-modal-btn btn-size";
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
    set_image_count();
  }
  function rev_down(obj)
  {
      var value = obj.value.trim();
    if (value == '' || value == NaN){
      obj.value = 0;
    }
    set_image_count();
  }  
  function get_table_data(num,ac)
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
                 file_location = file_location.split("?")[0];
                 
                 
                 var thumbnail_file_location = dz_element.getAttribute("thumbnail_file_location");
                 thumbnail_file_location = thumbnail_file_location.split("?")[0];
                 
                 var num_qty = dz_element.parentElement.parentElement.parentElement;
                 var inp_qty = num_qty.getElementsByClassName("num_qty").item(0).value;
                 var dz_size = dz_element.parentElement.getElementsByClassName("dz-size").item(0).getElementsByTagName("span").item(0).textContent;
                 
                 var pms_element = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("div_pms").item(0);
                 
                 var pms_element_textarea = pms_element.getElementsByTagName("textarea").item(0).value.trim();
                 var pms_element_case = pms_element.getElementsByClassName("inp_pms_control").item(0).value.trim();
                
                 var li_name = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("li_name").item(0).innerHTML;
                 var li_size = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("li_size").item(0).innerHTML;
                 var li_width = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("li_width").item(0).innerHTML;
                 var li_height = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("li_height").item(0).innerHTML;
                 
                 var li_dpi = dz_element.parentElement.parentElement.parentElement.getElementsByClassName("li_dpi").item(0).innerHTML;
                 
                 var new_arr = new Array();
                 new_arr.push(file_location);
                 new_arr.push(thumbnail_file_location);
                 new_arr.push(dz_size);
                 new_arr.push(inp_qty);
                 new_arr.push(pms_element_textarea);
                 new_arr.push(pms_element_case);
                 
                 new_arr.push(li_name);
                 new_arr.push(li_size);
                 new_arr.push(li_width);
                 new_arr.push(li_height);
                 new_arr.push(li_dpi);
                  
                 //out_arr.push(new_arr);
                 
                 var new_arr = {};
                 new_arr.side = "single";
                 new_arr.file_location = file_location;
                 new_arr.thumbnail_file_location = thumbnail_file_location;
                 new_arr.size = dz_size;
                 new_arr.qty = inp_qty;
                 new_arr.pms_textarea = pms_element_textarea;
                 new_arr.pms_case = pms_element_case;
                 
                 new_arr.li_name = li_name;
                 new_arr.li_size = li_size;
                 new_arr.li_width = li_width;
                 new_arr.li_height = li_height;
                 new_arr.li_dpi = li_dpi;
                 
                 
                 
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
                      front_image_str = front_image_str.split("?")[0];
                  };
                  
                  var front_file_str = "";
                  var front_file_li_name = "";
                  var front_file_li_size = "";
                  var front_file_li_width = "";
                  var front_file_li_height = "";
                  var front_file_li_dpi = "";
    
                  if (front_image_str.length > 0){
                    front_file_str = front_image_thumb_td.getElementsByClassName("file").item(0).innerHTML;
                    front_file_str = front_file_str.split("?")[0];
                    
                    front_image_size = front_image_thumb_td.getElementsByClassName("tbl_size").item(0).value;
                    
                    front_file_li_name = front_image_thumb_td.getElementsByClassName("li_name").item(0).value;
                    front_file_li_size = front_image_thumb_td.getElementsByClassName("li_size").item(0).value;
                    front_file_li_width = front_image_thumb_td.getElementsByClassName("li_width").item(0).value;
                    front_file_li_height = front_image_thumb_td.getElementsByClassName("li_height").item(0).value;
                   
                    front_file_li_dpi = front_image_thumb_td.getElementsByClassName("li_dpi").item(0).value;
                    
                    
                      if (front_file_str == null){
                          front_file_str = '';
                      }  
                  }
                
                  var back_image_thumb_td  = trs.item(j).getElementsByTagName("td").item(2);
                  var back_pms = back_image_thumb_td.getElementsByClassName("div_pms").item(0);
                
                  var back_pms_textarea =  back_pms.getElementsByTagName("textarea").item(0).value.trim();
                  var back_pms_case     =  back_pms.getElementsByClassName("inp_pms_control").item(0).value.trim();  
                  
                
                  var back_image_str = "";
                  
                var back_file_li_name = "";
                var back_file_li_size = "";
                var back_file_li_width = "";
                var back_file_li_height = "";
                var back_file_li_dpi = "";
                  
                  if (back_image_thumb_td.getElementsByTagName("img").length > 0)
                  {
                      back_image_str = back_image_thumb_td.getElementsByTagName("img").item(0).src;
                      back_image_str = back_image_str.split("?")[0];
                      
                      back_image_size = back_image_thumb_td.getElementsByClassName("tbl_size").item(0).value;
                      
                      back_file_li_name = back_image_thumb_td.getElementsByClassName("li_name").item(0).value;
                      back_file_li_size = back_image_thumb_td.getElementsByClassName("li_size").item(0).value;
                      back_file_li_width = back_image_thumb_td.getElementsByClassName("li_width").item(0).value;
                      back_file_li_height = back_image_thumb_td.getElementsByClassName("li_height").item(0).value;
                      
                      back_file_li_dpi = back_image_thumb_td.getElementsByClassName("li_dpi").item(0).value;
                      
                  };
                  
                  var back_file_str = "";
                  if (back_image_str.length > 0){
                      back_file_str = back_image_thumb_td.getElementsByClassName("file").item(0).innerHTML;
                      if (back_file_str == null){
                          back_file_str = '';
                      }
                  }
                  
                  back_file_str = back_file_str.split("?")[0];
                
                  var quantity_td          = trs.item(j).getElementsByTagName("td").item(3).getElementsByTagName("input").item(0).value;
                
                var new_arr = {};
                 new_arr.side               = "double";
                 new_arr.front_image_str    = front_image_str;
                 new_arr.front_file_str     = front_file_str;
                 new_arr.front_image_size   =  front_image_size;
                 new_arr.front_pms_textarea =  front_pms_textarea;
                 new_arr.front_pms_case     = front_pms_case;
                 new_arr.front_file_li_name = front_file_li_name;
                 new_arr.front_file_li_size = front_file_li_size;
                 new_arr.front_file_li_width = front_file_li_width; 
                 new_arr.front_file_li_height = front_file_li_height; 
                 new_arr.front_file_li_dpi  = front_file_li_dpi;
                 
               
                 new_arr.back_image_str     = back_image_str;
                 new_arr.back_file_str      = back_file_str;
                 new_arr.back_image_size    = back_image_size;
                 new_arr.back_pms_textarea  = back_pms_textarea;
                 new_arr.back_pms_case      = back_pms_case;
                 new_arr.back_file_li_name  = back_file_li_name;
                 new_arr.back_file_li_size  = back_file_li_size;
                 new_arr.back_file_li_width = back_file_li_width;
                 new_arr.back_file_li_height = back_file_li_height;    
                 new_arr.back_file_li_dpi   = back_file_li_dpi;
                 
                 new_arr.qty = quantity_td;
                
                 out_arr.push(new_arr);
                
                  
                  
              }
              
           }
      
      
      set_image_count();
          console.log(out_arr);

           var myJSON = JSON.stringify(out_arr);
         
       console.log(myJSON);
      

          
      if (myJSON !== '[]'){
              var link = location.protocol + '//' + location.host + '/code/productionprocess/fileupload20/settabledata.php';
           

            jQuery.post(link,
            {
                qid: num,
                im: myJSON,
                ac: ac
                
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
               
               
//window.close();
close_window();

                  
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
      function set_thumbnail(file_name,file_long_name,converted_thumbnail)
      {

              var dz_filenames  = document.getElementsByClassName("dz-filename");
      
                for (var i = 0;i < dz_filenames.length;i++)
                {
                    var span_text = dz_filenames.item(i).getElementsByTagName("span").item(0).textContent;
                   
                  
                    if (span_text == file_name){
                            dz_filenames.item(i).setAttribute("file_location",file_long_name);
                            dz_filenames.item(i).setAttribute("thumbnail_file_location",converted_thumbnail);
                            var par_elem = dz_filenames.item(i).parentElement.parentElement;
                            //par_elem.parentElement.getElementsByClassName("div_file_right").item(0).style.display = "none";   
                            var img_element = par_elem.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);

                            var img = new Image();
                            img.onload = function() {
                                    var width_rate = this.width / 220;
                                    var height_rate = this.height / 220;



                                    var rate = Math.max(width_rate,height_rate);

                                    var width_a = (220 - (this.width / rate)) / 2;
                                    var height_a = (220 - (this.height / rate)) / 2;



                                    img_element.src = converted_thumbnail;
                                    img_element.style.width = this.width + "px";
                                    img_element.style.width = this.height + "px";
                                    
                                    img_element.style.marginLeft = width_a + "px";
                                    img_element.style.marginTop = height_a + "px";


                            }
                      img.src = converted_thumbnail;
                    }
                  
                  
                }
                set_image_count();
  }
    function delete_double_side_bar(obj)
    {
        //var tr_element = obj.parentElement.parentElement;
        //var table_element = document.getElementById("table_double_side");
    
        //table_element.deleteRow(tr_element.rowIndex);
        
        jQuery(obj).closest('tr').remove();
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
                            document.body.className = "double_side";
                            console.log(srch);
                            var div_tbl = document.getElementById("div_tbl_" + num);
                            
                          
                            var double_side_div = modal_body_width / 2;
                            var dropzone_width  = (modal_body_width / 2) - 20;


                            //jQuery('.div_file_right').hide();
                            document.getElementById("double_side_div").style.width = double_side_div + "px";
                            document.getElementById("double_side_div").style.display = "block";
                            
                            jQuery("#dropzone_form").width(dropzone_width);
                            jQuery(".dropzone").width(dropzone_width - 40);
                            
                            
                            var usable_height2 = parseInt(usable_height) - 60;
                            
                            
                            jQuery(".dropzone").height(usable_height2);
                          
                            //jQuery("#drop_layer").width(dropzone_width);
                            //jQuery("#drop_layer").height(usable_height);
                          
                          
                            //alert(obj.innerHTML);
                          
                            
                            
                            var item_qty = document.getElementById("inp_qty").value.trim();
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
                                                      <input type="hidden" class="li_name" />
                                                      <input type="hidden" class="li_size" />
                                                      <input type="hidden" class="li_width" />
                                                      <input type="hidden" class="li_height" />
                                                      <input type="hidden" class="li_dpi" />
                        
                                                      <div class="file" style="display:none"></div>    
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);
                                                                                border:2px dashed gray" class="td_image_front"  
                                                                              ondragover="allowDrop(event)" ondrop="drop(event,this)">
                                                        <center>Voorkant
                                                        <br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
                                                        <div class="div_pms" style="display:block;margin-top:10px">
                                                            <a class="btn btn-danger div_pms_a" onclick="pmscontrol(this)">` + translate_1 + `</a>
                                                            <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_2 + `</a>
                                                            <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_3 + `</a>

                                                            <textarea style="width:100%;height:80px;display:none"></textarea>
                                                            <input type="hidden" class="inp_pms_control" value="0">
                                                        </div>
                                                    </td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" />
                                                      
                                                      <input type="hidden" class="li_name" />
                                                      <input type="hidden" class="li_size" />
                                                      <input type="hidden" class="li_width" />
                                                      <input type="hidden" class="li_height" />
                                                      <input type="hidden" class="li_dpi" />
                                                        
                                                      <div class="file" style="display:none"></div>
                                                      <div  style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);
                                                              border:2px dashed gray"  class="td_image_back" 
                                                              ondragover="allowDrop(event)" ondrop="drop(event,this)">          
                                                        <center>Achterkant<br>
                                                        Sleep hier uw bestand heen.</center>
                                                      </div>
                                                        <div class="div_pms" style="display:block;margin-top:10px;">
                                                            <a class="btn btn-danger div_pms_a"  onclick="pmscontrol(this)">` + translate_1 + `</a>
                                                            <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_2 + `</a>
                                                            <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:none" >` + translate_3 + `</a>
                                                            <textarea style="width:100%;height:80px;display:none"></textarea>
                                                            <input type="hidden" class="inp_pms_control" value="0">
                                                        </div>
                                                    </td>
                                                    <td style="text-align:center;width:15%">
                                                        <div style="margin-top:10px; display: flex">
                                                            <span style="-webkit-box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%);box-shadow:0px 0px  5px -1px rgb(0 0 0 / 52%); display: flex; border-radius: 13px;">
                                                                <button class="glyphicon glyphicon-minus text-center" style="width:30px;" onclick="btn_minus2(this)"></button>
                                                                <input type="text" style="width:30px; text-align:center; background-color: #fff; border:none; border-left: 1px solid rgb(0, 65, 97); border-right: 1px solid rgb(0, 65, 97); " class="double_qty" value="1" disabled="">
                                                                <button class="glyphicon glyphicon-plus  text-center" style="width:30px" onclick="btn_plus2(this)"></button>
                                                            </span>
                                                            <span style="-webkit-box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%);box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%); display: flex; border-radius: 5px; margin: 0 0 0 10px; padding: 5px;">
								<a class="glyphicon glyphicon-trash" style="font-size: 1em;cursor:pointer" onclick="delete_double_side_bar(this)"></a>
			                                    </span>
                                                        </div>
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
                              //var tr_length = div_tbl_table_trs.length;
                              //alert(tr_length);
                            
                           var arr = new Array();
                           var arr3 = new Array(); 
                           var arr4 = new Array(); 
                           var files = new Array(); 
                            
                            
                            
                           for (var d = 1;d < div_tbl_table_trs.length;d++)
                           {
                                var active_td1 =  div_tbl_table_trs.item(d).getElementsByTagName("td").item(1);
                                
                                var pms_textarea = active_td1.getElementsByClassName("inp_pms_textarea").item(0).value.trim();
                                var pms_case     = active_td1.getElementsByClassName("inp_pms_case").item(0).value.trim();
                             
                               // alert(pms_textarea);
                             
                             
                                var active_inp_size = active_td1.getElementsByClassName("inp_size").item(0).value;
                                var li_name = active_td1.getElementsByClassName("li_name").item(0).value;
                                var li_size = active_td1.getElementsByClassName("li_size").item(0).value;
                                var li_width = active_td1.getElementsByClassName("li_width").item(0).value;
                                var li_height = active_td1.getElementsByClassName("li_height").item(0).value;
                                var li_dpi = active_td1.getElementsByClassName("li_dpi").item(0).value;
                                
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
                                arr_mtn["li_name"]     = li_name;
                                arr_mtn["li_size"]     = li_size;
                                arr_mtn["li_width"]     = li_width;
                                arr_mtn["li_height"]     = li_height;
                                arr_mtn["li_dpi"]     = li_dpi;
                             
                          
                                
                                var arr2 = {};
                                arr2["name"] = active_short;
                                arr2["size"] = file_size;
                                arr2["li_name"] = li_name;
                                arr2["li_size"] = li_size;
                                arr2["li_width"] = li_width;
                                arr2["li_height"] = li_height;
                                arr2["li_dpi"] = li_dpi;
                                
                             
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
                             
                                //jQuery(".div_file_right").hide();
                             
                                setTimeout(function(){jQuery("#dropzone_form .div_pms").hide()},300);
                             
                                arr.push(arr_mtn);
                             
                           } 
                            
                            
                            for (i = 0; i < arr3.length; i++) {
                                var thumb =  arr3[i].name;
                                var parc = thumb.split("/");
                                thumb = parc[parc.length - 1];
                                
                                myDropzone.emit("addedfile", arr3[i]);
                                myDropzone.emit("thumbnail", arr3[i], thumb);
                                myDropzone.emit("complete", arr3[i]); 
                                set_image_count();
                                set_div_info_alt(thumb,li_name,li_size,li_width,li_height,li_dpi,active_file,thumb,"");
                            }
                    
                            
                            for (var j = 0;j < arr4.length;j++)
                            {
                                var active_arr4 = arr4[j];
                                var file = active_arr4["file"];
                                var short_file = active_arr4["short_file"];
                                var thumbnail = active_arr4["thumbnail"];
                                var pms_textarea = active_arr4["pms_textarea"];
                                var pms_case = active_arr4["pms_case"];
                              
                                //alert(pms_textarea);
                              
                                setTimeout(set_thumbnail(short_file,file,thumbnail),100);
                                
                            }
                            
                            set_image_count2();
                            
                          //document.getElementById("step-amount").textContent = tr_length;
                           
                            console.log(arr);
                         
                            
                           for (var b = 0;b < tr_length;b++)
                            {
                               var active_front_arr = arr[ 2  * b];
                               var back_front_arr = arr[(2 * b) + 1];
                               
                               console.log(arr);
                              
                              
                                var front_file_size = active_front_arr["size"];
                                var front_thumbnail = active_front_arr["thumbnail"];
                                var front_file      = active_front_arr["file"];
                                var front_qty       = active_front_arr["qty"];
                              
                                var front_pms_textarea    = active_front_arr["pms_textarea"];
                                var front_pms_case    = active_front_arr["pms_case"];
                                
                                var front_file_li_name   = active_front_arr["li_name"];
                                var front_file_li_size   = active_front_arr["li_size"];
                                var front_file_li_width  = active_front_arr["li_width"];    
                                var front_file_li_height = active_front_arr["li_height"];
                                var front_file_li_dpi = active_front_arr["li_dpi"];
                                
                                
                              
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
                                var back_qty                = back_front_arr["qty"];
                                var back_pms_textarea    = back_front_arr["pms_textarea"];
                                var back_pms_case        = back_front_arr["pms_case"];
                                
                                var back_file_li_name   = back_front_arr["li_name"];
                                var back_file_li_size   = back_front_arr["li_size"];
                                var back_file_li_width  = back_front_arr["li_width"];    
                                var back_file_li_height = back_front_arr["li_height"];
                                var back_file_li_dpi = back_front_arr["li_dpi"];
                                        
                              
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
                                                      <input type="hidden" class="li_name" value="` + front_file_li_name + `" />
                                                      <input type="hidden" class="li_size" value="` + front_file_li_size + `" />
                                                      <input type="hidden" class="li_width" value="` + front_file_li_width + `" />
                                                      <input type="hidden" class="li_height" value="` + front_file_li_height + `" />
                                                      <input type="hidden" class="li_dpi" value="` + front_file_li_dpi + `" />
                                                      
                                                      
                        
                                                      <div class="file" style="display:none">` + front_file + `</div>
                                                      <div style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2);text-align:center; border-radius: 5px; webkit-box-shadow: 0px 0px 10px -1px rgb(0 65 97 / 52%);
    box-shadow: 0px 0px 10px -1px rgb(0 65 97 / 52%);" class="td_image_front"  
ondragover="allowDrop(event)" ondrop="drop(event,this)">` + front_thumbnail_str + `</div>
<div class="div_pms" style="display:block;margin-top:10px">
  <a class="btn" style="color: #fff; font-weight: bold; background-color: rgb(255,128,34); display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">Control ` + ttranslate_1 + `?</a>
  <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:` + front_software_selected_display + `" >` + ttranslate_2 + `</a>
  <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:` + front_hardware_selected_display + `" >` + ttranslate_3 + `</a>
  <textarea style="width:100%;height:80px;display:` + front_pms_textarea_display +  `">` + front_pms_textarea +  `</textarea>
  <input type="hidden" class="inp_pms_control" value="` + front_pms_case +  `">
</div>
                                                    </td>
                                                    <td style="width:40%">
                                                      <input type="hidden" class="tbl_size" value= "` + back_file_size + `" />  
                                                      <input type="hidden" class="li_name" value="` + back_file_li_name + `" />
                                                      <input type="hidden" class="li_size" value="` + back_file_li_size + `" />
                                                      <input type="hidden" class="li_width" value="` + back_file_li_width + `" />
                                                      <input type="hidden" class="li_height" value="` + back_file_li_height + `" />
                                                      
                                                      <input type="hidden" class="li_dpi" value="` + back_file_li_dpi + `" />
                                                     
                        
                                                      <div class="file" style="display:none">` + back_file + `</div>
                                                      <div  style="width: 200px;height: 200px;margin-left: calc((100% - 200px) / 2); border-radius: 5px; webkit-box-shadow: 0px 0px 10px -1px rgb(0 65 97 / 52%);
    box-shadow: 0px 0px 10px -1px rgb(0 65 97 / 52%);text-align:center"  class="td_image_back" 
ondragover="allowDrop(event)" ondrop="drop(event,this)">` + back_thumbnail_str + `</div>
<div class="div_pms" style="display:block;margin-top:10px">
  <a class="btn" style="color: #fff; font-weight: bold; background-color: rgb(255,128,34); display:block;clear:both;margin-bottom:10px;cursor:pointer" onclick="pmscontrol(this)">Control ` + ttranslate_1 +`?</a>
  <a class="btn btn-info btn_software_selected" style="display:block;clear:both;margin-bottom:10px;display:` + back_software_selected_display + `" >` + ttranslate_2 + `</a>
  <a class="btn btn-info btn_hardware_selected" style="display:block;clear:both;margin-bottom:10px;display:` + back_hardware_selected_display + `" >` + ttranslate_3 + `</a>
  <textarea style="width:100%;height:80px;display:` + back_pms_textarea_display +  `">` + back_pms_textarea +  `</textarea>
<input type="hidden" class="inp_pms_control" value="` + back_pms_case +  `"></div>
                                                    </td>
                                                    <td style="text-align:center;width:15%">
                                                      
                                                      <div style="margin-top:10px; display: flex">
													  <span style="-webkit-box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%);
    box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%); display: flex; border-radius: 13px;">
                                                          <button class="glyphicon glyphicon-minus text-center" style="width:30px;" onclick="btn_minus2(this)"></button>
															
															<input type="text" style="width:30px; text-align:center; background-color: #fff; border:none; border-left: 1px solid rgb(0, 65, 97); border-right: 1px solid rgb(0, 65, 97); " class="double_qty" value="` + back_qty + `" disabled />

														  <button class="glyphicon glyphicon-plus  text-center" style="width:30px" onclick="btn_plus2(this)"></button>
														</span>
													<span style="-webkit-box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%);
    box-shadow: 0px 0px 5px -1px rgb(0 0 0 / 52%); display: flex; border-radius: 5px; margin: 0 0 0 10px; padding: 5px;">
														<a class="glyphicon glyphicon-trash" style="font-size: 1em;cursor:pointer" onclick="delete_double_side_bar(this)"></a>
			                                        </span>
                                                      </div>
                                                      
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
                                            var li_name     = active_td1.getElementsByClassName("li_name").item(0).value.trim();
                                            var li_size     = active_td1.getElementsByClassName("li_size").item(0).value.trim();
                                            var li_width    = active_td1.getElementsByClassName("li_width").item(0).value.trim();
                                            var li_height   = active_td1.getElementsByClassName("li_height").item(0).value.trim();
                                           
                                            var li_dpi   = "";
                                            if (active_td1.getElementsByClassName("li_dpi"))
                                            {
                                                if (active_td1.getElementsByClassName("li_dpi").length > 0)
                                                {
                                                    li_dpi = active_td1.getElementsByClassName("li_dpi").item(0).value.trim();
                                                }
                                            }
                                            
                                            
                                            
                                            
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
                                            
                                            arr_20["li_name"]       = li_name;
                                            arr_20["li_size"]       = li_size;
                                            arr_20["li_width"]      = li_width;
                                            arr_20["li_height"]     = li_height;
                                             arr_20["li_dpi"]     = li_dpi;
                                            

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
                                            
                                            set_image_count();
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
                                            var _li_name    = active_arr40["li_name"];
                                            var _li_size    = active_arr40["li_size"];
                                            var _li_width   = active_arr40["li_width"];
                                            var _li_height   = active_arr40["li_height"];
                                            var _li_dpi   = active_arr40["li_dpi"];
                                        

                                            console.log(j);
                                            var div_info_content = `<ul>
                                                                        <li class="li_name">` + _li_name + `</li>
                                                                        <li class="li_size">` + _li_size + `</li>
                                                                        <li class="li_width">` + _li_width + `</li>
                                                                        <li class="li_height">` + _li_height + `</li>
                                                                        <li class="li_dpi">` + _li_dpi + `</li>
                                                                    </ul>`;
                                          
                                          
                                          
                                          
                                            setTimeout(set_div_info(short_file,div_info_content),200);
                                            setTimeout(set_thumbnail2(short_file,file,thumbnail,qty,pms_textarea,pms_case),200);
                                            
                                        }
                              set_image_count();

                            }
                           
                                        
                           
                           
                        }

        },100);    
      
    }
 function set_div_info(file_name,div_info_content)
 {
    var dz_filenames  = document.getElementsByClassName("dz-filename");
    for (var i = 0;i < dz_filenames.length;i++)
    {
        var span_text = dz_filenames.item(i).getElementsByTagName("span").item(0).textContent;
        if (span_text == file_name)
        {
            var div_info_element = dz_filenames.item(i).parentElement.parentElement.parentElement.getElementsByClassName("div_info").item(0);
            div_info_element.innerHTML = div_info_content;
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
                              var width_rate = this.width / 220;
                              var height_rate = this.height / 220;



                              var rate = Math.max(width_rate,height_rate);

                              var width_a = (220 - (this.width / rate)) / 2;
                              var height_a = (220 - (this.height / rate)) / 2;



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
 console.log(data);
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
        
        var inpli_uid = document.getElementById("inpli_uid").value.trim();
        var top_element = obje.parentElement;
       
        
        var li_name = document.getElementById(inpli_uid).getElementsByClassName("li_name").item(0).innerHTML;
        
        
        var li_size = document.getElementById(inpli_uid).getElementsByClassName("li_size").item(0).innerHTML;
        var li_width = document.getElementById(inpli_uid).getElementsByClassName("li_width").item(0).innerHTML;
        var li_height = document.getElementById(inpli_uid).getElementsByClassName("li_height").item(0).innerHTML;
        var li_dpi = document.getElementById(inpli_uid).getElementsByClassName("li_dpi").item(0).innerHTML;
        
        top_element.getElementsByClassName("li_name").item(0).value = li_name;
        top_element.getElementsByClassName("li_size").item(0).value = li_size;
        top_element.getElementsByClassName("li_width").item(0).value = li_width;
        top_element.getElementsByClassName("li_height").item(0).value = li_height;
        top_element.getElementsByClassName("li_dpi").item(0).value = li_dpi;
        
        obje.style.border = "2px solid transparent";
      
      }
        img.src = data;
        set_image_count2();
    }
  function close_window() {
  //if (confirm("Close Window?")) {
     
     window.close();
 /// }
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
                           
                           
                          //var input_value =  parseInt(active_tr.getElementsByTagName("input").item(2).value);
                          var input_value =  parseInt(active_tr.getElementsByClassName("double_qty").item(0).value);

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
             //jQuery('.div_file_right').hide();
        }
    }
    
        function add_percent_area(file_name){
        setTimeout(clear_right,100);
        
      var element           = document.getElementById(file_name);
      var progress_element  = element.getElementsByClassName("dz-image").item(0);
      
      var progress_html = `<div class="set-size charts-container">
                            <div class="pie-wrapper progress-0 style-2">
                                <span class="label"><span class="smaller">%</span>0.00</span>
                                    <div class="pie">
                                        <div class="left-side half-circle"></div>
                                        <div class="right-side half-circle"></div>
                                    </div>
                                <div class="shadow"></div>
                            </div>
                        </div>`;
      var progress_element_html = progress_element.innerHTML;
           
      progress_element.innerHTML = progress_element_html + progress_html;
  }
    
      function upload_percent(file_name,percent){
        var element           = document.getElementById(file_name);
        console.log("fname : " + file_name);
        
        
        if (element)
        {
            console.log("percentage : " + percent);
          var div_loading_progress_element  = element.getElementsByClassName("pie-wrapper").item(0);
          div_loading_progress_element.className = "pie-wrapper progress-" + Math.floor(parseFloat(percent)) + " style-2";
          var span_progress_element         = element.getElementsByClassName("label").item(0);
            
          //div_loading_progress_element.className = "c100 p" + parseInt(percent);
          span_progress_element.innerHTML        = "<span class='smaller'>%</span>" + percent;
        }
        
        
        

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
                  var dpi = parseFloat(json.dpi);
                  var rate = width / height;
                  
                  
                  var _width = parseFloat(document.getElementById("inp_width").value);
                  var _height = parseFloat(document.getElementById("inp_height").value);
                  var _rate   = _width / _height;
                  
                  
                 
                  var error = "";
                  
                  var name = element.getElementsByClassName("dz-filename").item(0).getElementsByTagName("span").item(0).textContent;
                
                  var size = element.getElementsByClassName("dz-size").item(0).getElementsByTagName("span").item(0).textContent;
                  
                  var ht = `<ul>
                                <li class="li_name"><a>Name : ` + name + `</a></li>
                                <li class="li_size"><a>Size : ` + size + `</a></li>
                                <li class="li_width"><a>Width : ` + width + `cm</a></li>
                                <li class="li_height"><a>Height : ` + height + `cm</a></li>
                                <li class="li_dpi"><a>Dpi : ` + dpi + `cm</a></li>
                                
                            </ul>`;
                  prev_el.getElementsByClassName("div_info").item(0).innerHTML = ht;          
              }
              
                
       
          });

        }
    }
    
  
  }
  
     function create_thumbnail(file,file_location,realfilename){
        
        countt(); 
       
       var uuidd = file.upload.uuid;
       
       var element = document.getElementById(uuidd); 
       var img_element = element.getElementsByClassName("dz-image").item(0).getElementsByTagName("img").item(0);
       
       
       
      img_element.src = location.protocol + "//" + location.host + "/code/productionprocess/fileupload/images/LoaderIcon.gif";
      
      img_element.style.width = "220px";
      img_element.style.height = "220px";
      
      
      
       var link = location.protocol + '//' + location.host + "/code/productionprocess/createthumbnailfast2.php";
      
      var desired_width = document.getElementById("inp_width").value.trim();
      var desired_height = document.getElementById("inp_height").value.trim();
     
      jQuery.post(link,
          {
            fn: file_location,
            width: desired_width,
            height: desired_height,
            uid: uuidd,
            rfn: realfilename,
            fsize: file.size
          },
          function(data, status){
             // console.log(data);
            add_new_file(data);          
            
       
      });
    
     
   }
    
                 function imagemove(obj)
             {
                    var top_element = obj.parentElement.parentElement.parentElement;
                    var uuid = top_element.getAttribute("id");
                    document.getElementById("inpli_uid").value = uuid;
                    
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
function close_table()
{
  var checked = 0;
  if (document.getElementById("file_accept").checked == true)
  {
    checked = 1;
  }
  else
  {
    checked = 0;
  }
  
  var qid = document.getElementById("inp_qid").value;
    get_table_data(qid, checked);
}
 window.addEventListener('load', function () 
        {
        
            var height = window.innerHeight;
            
            document.getElementById("dropzone_form").style.height = (height - 244) + "px";
            document.getElementById("dropper").style.height = (height - 244) + "px";
            var qid = document.getElementById("inp_qid").value.trim();
            show_double_side_menu(qid);
        })


