function update_invoice2()
  {
      console.log("update_invoice2");
    
      var trs = document.getElementById("table_order").getElementsByTagName("tbody").item(0).getElementsByTagName("tr");
      console.log(trs);  
    

      var arr = new Array();
      var arr2 = new Array();
      console.log("trs.length" + trs.length); 
    
    
      var trs_json = document.getElementById("trs_json").value;
      console.log(trs_json);
    
    
      var jsonn = JSON.parse(trs_json);
      for (var l = 0;l < jsonn.length;l++)
      {
          var active_tr_id = jsonn[l];

          console.log("tr_name" + active_tr_id);  

                  
                      
                            var price_id = active_tr_id.replace("tr_","inp_price_");
                            var price_value = document.getElementById(price_id).value.trim();

                            var qty_id = active_tr_id.replace("tr_","inp_qty_");
                            var qty_value = document.getElementById(qty_id).value.trim();

                            var item = active_tr_id.replace("tr_","");

                            var snc = check_files_qty(item);
                            console.log(snc +"--" + snc);


                            if (snc == "fail")
                            {
                              document.getElementById("tr_" + item).style.backgroundColor = "red";
                              //alert("there is an error with " + item + ". Control and try again");
                              //return;
                            }
                            if (snc == "ok")
                            {
                               document.getElementById("tr_" + item).style.backgroundColor = "aqua";
                                    var files_table = document.getElementById("files_" + item);
                                    if (files_table)
                                    {
                                        var inputs =  files_table.getElementsByTagName("input");


                                        for (var i = 0; i < inputs.length;i++)
                                        {
                                           var input_id = inputs.item(i).id;
                                           input_id = input_id.replace("file_",""); 
                                           var input_value =  inputs.item(i).value.trim();

                                           var new_arr2 = new Array();
                                            new_arr2.push(input_id);
                                            new_arr2.push(input_value);


                                            arr2.push(new_arr2);   

                                        }

                                    }



                            }




                                   var new_arr = new Array();
                                    new_arr.push(item);
                                    new_arr.push(price_value);
                                    new_arr.push(qty_value);

                                    arr.push(new_arr);

                      
                 
                
      }

    
      var myJSON = JSON.stringify(arr);
      console.log("a1");
      console.log(myJSON);
    
      var myJSON2 = JSON.stringify(arr2);
    console.log("a2");
      console.log(myJSON2);  
    
    
    
      var shipping_amount   = document.getElementById("inp_shipping").value.trim();
      var packaging_fee     = document.getElementById("inp_packaging").value.trim();
      var toeslag           = document.getElementById("inp_toeslag").value.trim();
      var hardwarepms       = document.getElementById("inp_hardwarepms").value.trim();
      var softwarepms       = document.getElementById("inp_softwarepms").value.trim();
      
      
      
      
      
      
      var sub_total        = document.getElementById("td_subtotal").innerHTML.trim();
      var order_tax_amount = document.getElementById("td_order_tax_amount").innerHTML.trim();
    
    
      jQuery.post("https://ttrepro.nl/code/productionprocess/getdat.php",
      {
        m: "updateinvoicedata",      
        order: myJSON,
        files: myJSON2,
        sa: shipping_amount,
        pf: packaging_fee,
        sp: softwarepms,
        hp: hardwarepms,
        to: toeslag,
        
        
        
        
        
        sub_total: sub_total,
        tax_amount: order_tax_amount,
        usr: document.getElementById("a_usr").value,
        pass: document.getElementById("a_pass").value
        
      },
      function(data, status){
          if (data)
          {
              var json = JSON.parse(data);
              var stat = json.stat;
              if (stat == "ok")
              {
                  alert("Updated");
              }
              if (stat == 'fail'){
                alert(json.msg);
              }
                  
          }
          else{
            alert("An error occured.please try again");
          }
       
      });
  }  
  
  

function update_order2()
  {
      console.log("update_order2");
    
      var trs = document.getElementById("table_order").getElementsByTagName("tbody").item(0).getElementsByTagName("tr");
      console.log(trs);  
    

      var arr = new Array();
      var arr2 = new Array();
      console.log("trs.length" + trs.length);
    
    
      var trs_json = document.getElementById("trs_json").value;
      console.log(trs_json);
    
    
      var jsonn = JSON.parse(trs_json);
      for (var l = 0;l < jsonn.length;l++)
      {
          var active_tr_id = jsonn[l];

          console.log("tr_name" + active_tr_id);  

                  
                      
                            var price_id = active_tr_id.replace("tr_","inp_price_");
                            var price_value = document.getElementById(price_id).value.trim();

                            var qty_id = active_tr_id.replace("tr_","inp_qty_");
                            var qty_value = document.getElementById(qty_id).value.trim();

                            var item = active_tr_id.replace("tr_","");

                            var snc = check_files_qty(item);
                            console.log(snc +"--" + snc);


                            if (snc == "fail")
                            {
                              document.getElementById("tr_" + item).style.backgroundColor = "red";
                              //alert("there is an error with " + item + ". Control and try again");
                              //return;
                            }
                            if (snc == "ok")
                            {
                               document.getElementById("tr_" + item).style.backgroundColor = "aqua";
                                    var files_table = document.getElementById("files_" + item);
                                    if (files_table)
                                    {
                                        var inputs =  files_table.getElementsByTagName("input");


                                        for (var i = 0; i < inputs.length;i++)
                                        {
                                           var input_id = inputs.item(i).id;
                                           input_id = input_id.replace("file_",""); 
                                           var input_value =  inputs.item(i).value.trim();

                                           var new_arr2 = new Array();
                                            new_arr2.push(input_id);
                                            new_arr2.push(input_value);


                                            arr2.push(new_arr2);   

                                        }

                                    }



                            }




                                   var new_arr = new Array();
                                    new_arr.push(item);
                                    new_arr.push(price_value);
                                    new_arr.push(qty_value);

                                    arr.push(new_arr);

                      
                 
                
      }

    
      var myJSON = JSON.stringify(arr);
      console.log("a1");
      console.log(myJSON);
    
      var myJSON2 = JSON.stringify(arr2);
    console.log("a2");
      console.log(myJSON2);  
    
    
    
      var shipping_amount   = document.getElementById("inp_shipping").value.trim();
      var packaging_fee     = document.getElementById("inp_packaging").value.trim();
      var softwarepms       = document.getElementById("inp_softwarepms").value.trim();
      var hardwarepms       = document.getElementById("inp_hardwarepms").value.trim();
      var toeslag           = document.getElementById("inp_toeslag").value.trim();
      
      
      
      var sub_total        = document.getElementById("td_subtotal").innerHTML.trim();
      var order_tax_amount = document.getElementById("td_order_tax_amount").innerHTML.trim();
    
    
      jQuery.post("https://ttrepro.nl/code/productionprocess/getdat.php",
      {
        m: "updateorderdata",      
        order: myJSON,
        files: myJSON2,
        sa: shipping_amount,
        pf: packaging_fee,
        sp: softwarepms,
        hp: hardwarepms,
        to: toeslag,
        
        
        sub_total: sub_total,
        tax_amount: order_tax_amount,
        usr: document.getElementById("a_usr").value,
        pass: document.getElementById("a_pass").value
        
      },
      function(data, status){
          if (data)
          {
              var json = JSON.parse(data);
              var stat = json.stat;
              if (stat == "ok")
              {
                  alert("Updated");
              }
              if (stat == 'fail'){
                alert(json.msg);
              }
                  
          }
          else{
            alert("An error occured.please try again");
          }
       
      });
  }  
  

function up_cal()
  {
      var tablo = document.getElementById("table_order").getElementsByTagName("tbody").item(0);
      
      var total = 0;
    
      var trs = tablo.getElementsByTagName("tr");
      for (var i = 0;i < trs.length;i++)
      {
          var active_tr = trs.item(i);
          var active_tr_id = active_tr.getAttribute("id");
        
          if (active_tr_id)
          {
              if (active_tr_id.indexOf("tr_") !== -1)
              {
                    var price_id =  active_tr_id.replace("tr_","inp_price_");
                    var qty_id   =  active_tr_id.replace("tr_","inp_qty_"); 
                
                
                    var price_value = document.getElementById(price_id).value;
                    price_value = price_value.replace(",",".");
                    price_value = parseFloat(price_value);
                
                    var qty_value = document.getElementById(qty_id).value;
                    qty_value = qty_value.replace(",",".");
                    qty_value = parseFloat(qty_value);
                
                
                    total += price_value * qty_value;
                
                   
              }
          }
          
        
        
          
      }
    
    
     document.getElementById("td_subtotal").innerHTML = total.toFixed(2); 
      
    var shipping_value = document.getElementById("inp_shipping").value;
    shipping_value = shipping_value.replace(",",".");
    shipping_value = shipping_value.trim();
    if (shipping_value == "")
    {
        shipping_value = 0;
    }
    
    shipping_value = parseFloat(shipping_value);
    
    var hardwarepms_value = document.getElementById("inp_hardwarepms").value;
    hardwarepms_value = hardwarepms_value.replace(",",".");
    hardwarepms_value = hardwarepms_value.trim();
    if (hardwarepms_value == "")
    {
        hardwarepms_value = 0;
    }
    
    
    hardwarepms_value = parseFloat(hardwarepms_value);
    
    
    var softwarepms_value = document.getElementById("inp_softwarepms").value;
    softwarepms_value = softwarepms_value.replace(",",".");
    softwarepms_value = softwarepms_value.trim();
    if (softwarepms_value == "")
    {
        softwarepms_value = 0;
    }
    
    
    softwarepms_value = parseFloat(softwarepms_value);
    
    var packaging_value = document.getElementById("inp_packaging").value;
    packaging_value = packaging_value.replace(",",".");
    packaging_value = packaging_value.trim();
    if (packaging_value == "")
    {
        packaging_value = 0;
    }
    
    
    packaging_value = parseFloat(packaging_value);
    
    var toeslag_value = document.getElementById("inp_toeslag").value;
    toeslag_value = toeslag_value.replace(",",".");
    toeslag_value = toeslag_value.trim();
    if (toeslag_value == "")
    {
        toeslag_value = 0;
    }
    
    
    toeslag_value = parseFloat(toeslag_value);
    
    
    var tax_rate = 1;
    var tax_rate2 = 0;
    
    
    var tax_amount = document.getElementById("td_order_tax_amount").innerHTML;
    tax_amount = parseFloat(tax_amount);
    
    var country_id = document.getElementById("inp_country").value;   
    if (tax_amount > 0)
    {
        tax_rate = 1.21;
        tax_rate2 = 0.21;
    }
    var tot = total + shipping_value + hardwarepms_value + softwarepms_value + packaging_value + toeslag_value;
    
    var total2 = (tot) * tax_rate;
    var tax_amount = (tot) * tax_rate2;
    
    document.getElementById("td_order_tax_amount").innerHTML = tax_amount.toFixed(2); 
  
    document.getElementById("td_grand_total").innerHTML = total2.toFixed(2); 
    console.log(total);
    
    
    
  } 
function check_files_qty(item_id)
  {
      var qty = parseInt(document.getElementById("inp_qty_" + item_id).value.trim());
      var files_table = document.getElementById("files_" + item_id);
      if (files_table)
      {
          var inputs =  files_table.getElementsByTagName("input");
        
          var total = 0;  
          for (var i = 0; i < inputs.length;i++)
          {
             total = total + parseInt(inputs.item(i).value.trim());
          }
      }
    var res = "";
    
     if (total == qty)
     {
       res =  "ok";
     }
    else
    {
      res =  "fail";
    }
      
    return res;
  }


function wff1_upload_process_file(num) {
  document.getElementById("div_upload_zone_" + num).style.display = "block";
  var up_element = document.getElementById("div_upload_zone_" + num).parentElement;

  up_element.getElementsByClassName("wff_btn_2").item(0).style.display = "none";
  up_element.getElementsByClassName("wff_btn_3").item(0).style.display = "block";
}

function wff_upload_process_file(num) {
  document.getElementById("div_up_" + num).style.display = "block";
  var up_element = document.getElementById("div_up_" + num).parentElement;

  up_element.getElementsByClassName("wff_btn_2").item(0).style.display = "none";
  up_element.getElementsByClassName("wff_btn_3").item(0).style.display = "block";
}

function wff_send_to_check_for_file(num) {

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + "/code/productionprocess/getdat.php"; //ok
  jQuery.post(link, {
	  m: "wffsendtocff",
      qu: num
    },
    function(data, status) {
      get_waiting_for_file_data();
    });
}

function wff_file_quality_isnotgood(num) {

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "wffsendtofqing",
      qu: num
    },
    function(data, status) {
      get_waiting_for_file_data();
    });

}
var output;

var output_manual;


function upload_xls(obj) {
  var formData = new FormData();
  formData.append('file', jQuery('#userImage')[0].files[0]);

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "se/upload_xls.php";

  jQuery.ajax({
    url: link,
    type: 'POST',
    data: formData,
    processData: false, // tell jQuery not to process the data
    contentType: false, // tell jQuery not to set contentType
    success: function(data) {

      if (data) {
        var json = JSON.parse(data);
        var status = json.status;
        if (status == 'ok') {
          alert("You have uploaded successfully");
        }
        if (status == 'fail') {
          alert("An error occured.Please try again");
        }
      } else {
        alert("There is a problem try again");
      }

    }
  });
}



function get_order_files_data() {
  var order_id = document.getElementById("inp_order_id").value.trim();

  if (order_id.length > 0) {
    var lnk = location.protocol + "//" + window.location.hostname + "/";
    var link = lnk + "code/productionprocess/getdat.php";


    document.getElementById("div_search_result").innerHTML = '<div id="loader-icon" style="display:none;"><img src="' + lnk + 'media/thumbnail/LoaderIcon.gif"></div>'
    jQuery.post(link, {
		m: "getorderfileinfo",
        o: order_id
      },
      function(data, status) {
        var html = "";
        if (data) {

          var json = JSON.parse(data);
          var stat = json.status;
          if (stat == "ok") {
            var out = json.out;

            if (out.length > 0) {
              html += `<table  class="table table-bordered">
                                      <thead>
                                          <tr>
                                              <th>File Name</th>
                                              <th>Customer File Link</th>
                                              <th>Customer Thumbnail Link</th>
                                              <th>Processed File Link</th>
                                              <th>Processed Thumbnail Link</th>
                                          </tr>  
                                      </thead>
                                      <tbody>`;

              for (var i = 0; i < out.length; i++) {
                var file_name = out[i].file_name;


                var file_link = out[i].file_link;
                var file_link_str = "";
                if (file_link !== null) {
                  if (downloadable(file_link) == true) {
                    file_link_str = `<center><a href='` + file_link + `' download>Download File</a></center>`;
                  }

                }



                var thumbnail_file_link = out[i].thumbnail_file_link;
                var thumbnail_file_link_str = "";
                if (thumbnail_file_link !== null) {
                  if (downloadable(thumbnail_file_link) == true) {
                    thumbnail_file_link_str = `<center><img src='` + thumbnail_file_link + `' style='max-width:100px;max-height:100px' /></center>
                                                            <br>
                                                         <center><a href='` + thumbnail_file_link + `'>Download File</a></center>`;
                  }

                }


                var download_file_link = out[i].download_file_link;
                var download_file_link_str = "";

                if (download_file_link !== null) {
                  if (downloadable(download_file_link) == true) {
                    download_file_link_str = `<center><a href='` + download_file_link + `' download>Download File</a></center>`;
                  }

                }




                var download_thumbnail_link = out[i].download_thumbnail_link;
                var download_thumbnail_link_str = "";
                if (download_thumbnail_link !== null) {
                  if (downloadable(download_thumbnail_link) == true) {
                    download_thumbnail_link_str = `<center><img src='` + download_thumbnail_link + `' style='max-width:100px;max-height:100px' /></center>
                                                                    <br>
                                                                  <center><a href='` + download_thumbnail_link + `'>Download File</a></center>`;
                  }

                }


                html += `<tr>
                                          <td>` + file_name + `</td>
                                          <td>` + file_link_str + `</td>
                                          <td>` + thumbnail_file_link_str + `</td>
                                          <td>` + download_file_link_str + `</td>
                                          <td>` + download_thumbnail_link_str + `</td>
                                       </tr>`;

              }
              html += `</tbody>
                                </table>`;



              document.getElementById("div_search_result").innerHTML = html;

            }
          } else {
            alert("An error occured.Please try again");
          }

        }
      });



  } else {
    alert("You must enter an valid order id before clicking this button");
  }


}


function downloadable(link) {
  var down = false;
  if (link.length > 4 && link.slice(link.length - 1) !== "/") {
    down = true;
  }
  return down;
}



function send_customer_exact() {
  document.getElementById("div_search_result").innerHTML = "";
  var customer_id = document.getElementById("inp_customer_id").value;
  customer_id = customer_id.trim();
  var hostname = window.location.hostname;
  var protocol = location.protocol;
  var lnk = protocol + "//" + hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "getcustomerinfo",
      c: customer_id
    },
    function(data, status) {
      if (data) {
        var json = JSON.parse(data);
        var status = json.status;


        if (status == 'ok') {
          var email = json.email;
          var name = json.name;
          var client_id = json.client_id;
          var customer_exact_id = json.customer_exact_id;
          var company = json.company;
          var companies = json.companies;

          var html = `<table class ="table" style="    width: 90% !important;
									max-width: 100%;
									margin-bottom: 20px;
									float: right;
									margin-top: -50px;">
																	  <tr>
								 <td><strong>` + js_translate('Customer ID') + `: </strong></td>
								 <td>` + customer_id + `</td>
								 <td style="border-left:1px solid black"><strong>` + js_translate('Email') + ` : </strong></td>
								 <td>` + email + `</td>
																	  </tr> 
																	  <tr>
								 <td><strong>` + js_translate('Customer Name') + ` : </strong></td>
								 <td>` + name + `</td>
								 <td  style="border-left:1px solid black"><strong>` + js_translate('Company') + ` : </strong></td>
								 <td>` + company + `</td>
																	  </tr>

																	  <tr>
								 <td><strong><` + js_translate('Client ID') + ` : </strong></td>
								 <td>` + client_id + `</td>
								 <td style="border-left:1px solid black"><strong><` + js_translate('Customer Exact ID') + ` : </strong></td>
								 <td>` + customer_exact_id + `</td>
																	  </tr>
																	</table>
								<div class="btn-group" role="group" aria-label="Basic example">
								  <button type="button" class="btn btn-info" onclick="show_btn1()">Customer with a new company</button>
								  <button type="button" class="btn btn-danger" onclick="show_btn3()">Customer is a member of old company</button>
								</div>

								<div style="clear:both;margin-top:20px"></div>
								<button class="btn btn-danger" id="btn_1" style="display:none" onclick="send_customer_exact2()">` + js_translate('Send to Exact') + `</button>

								<div class="dropdown" id="btn_2" style="display:none">
								  <button onclick="myFunction()" class="dropbtn">Company List</button>
								  <div id="myDropdown" class="dropdown-content">
									<input type="text" placeholder="Search.." id="myInput" onkeyup="filterFunction()" style="width:100%" autocomplete="off">`;
          //    <a href="#about">About</a>

          for (var j = 0; j < companies.length; j++) {
            var company_value = companies[j].company_value.trim();
            var address_id = companies[j].address_id;
            html += `<a onclick="set_company_id('` + address_id + `')">` + company_value + `</a>`;

          }




          html += `  </div>
</div>
<input type="hidden" id="inp_conpany_id" value="0" />
<button class="btn btn-danger" id="btn_3" style="display:none" onclick="set_to_old_company()">` + js_translate('Set to old company') + `</button>`;



          document.getElementById("div_search_result").innerHTML = html;


        }
        if (status == 'fail') {
          alert(js_translate('There is no customer for this ID'));
        }

      }




    });


}

function set_to_old_company() {
  var company_adres_id = document.getElementById("inp_conpany_id").value;
  company_adres_id = company_adres_id.trim();

  var customer_id = document.getElementById("inp_customer_id").value;
  customer_id = customer_id.trim();


  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "setcustomercodes",
      cu: customer_id,
      co: company_adres_id
    },
    function(data, status) {
      if (data) {
        var json = JSON.parse(data);
        var status = json.status;
        var msg = json.msg;

        alert(js_translate(msg));

      }




    });




}

function send_customer_exact2() {
  var customer_id = document.getElementById("inp_customer_id").value;
  customer_id = customer_id.trim();
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
      c: customer_id,
      m: 'setcustomerguid'
    },
    function(data, status) {
      if (data) {
        var json = JSON.parse(data);
        var status2 = json.status;
        if (status2 == 'ok') {
          alert(js_translate('Customer has been created in exact'));
        } else {
          alert(js_translate('A problem has been occured.Try again'));
        }

      }
       else
       {
           alert("Some fields are empty. So I cant send customer to exact");
       } 



    });



}

function set_company_id(num) {
  document.getElementById("inp_conpany_id").value = num;
  document.getElementById("btn_3").style.display = "inline-block";
}

function show_btn1() {
  document.getElementById("btn_1").style.display = "inline-block";
  document.getElementById("btn_2").style.display = "none";
  document.getElementById("btn_3").style.display = "none";

};

function show_btn3() {
  document.getElementById("btn_1").style.display = "none";
  document.getElementById("btn_2").style.display = "inline-block";
  document.getElementById("btn_3").style.display = "none";
}

function myFunction() {
  document.getElementById("myDropdown").classList.toggle("show");
}


function filterFunction() {
  var input, filter, ul, li, a, i;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  div = document.getElementById("myDropdown");
  a = div.getElementsByTagName("a");
  for (i = 0; i < a.length; i++) {
    txtValue = a[i].textContent || a[i].innerText;
    if (txtValue.toUpperCase().indexOf(filter) > -1) {
      a[i].style.display = "";
    } else {
      a[i].style.display = "none";
    }
  }
}

function send_product_exact() {
  var product_id = document.getElementById("inp_product_id").value;
  product_id = product_id.trim();

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
      m: 'setproductexactcode',
      pr: product_id
    },
    function(data, status) {

      if (data) {
        var json = JSON.parse(data);
        var status = json.status;
        var msg = json.msg;

        if (status == 'ok') {
          alert(js_translate('Product added to exact successfully'));
        }
        if (status == 'fail') {
          alert(js_translate(msg));
        }

      }




    });




}

function search_product_relations() {
  var product_id = document.getElementById("inp_product_id").value;



}

function get_details() {
  var email = document.getElementById("usr_email").value;
  email = email.trim();

  document.getElementById("usr_company").value = "";
  document.getElementById("usr_firstname").value = "";
  document.getElementById("usr_lastname").value = "";
  document.getElementById("usr_taxnumber").value = "";
  document.getElementById("usr_street").value = "";
  document.getElementById("usr_city").value = "";
  document.getElementById("usr_state").value = "";
  document.getElementById("usr_postcode").value = "";
  document.getElementById("usr_tel").value = "";
  document.getElementById("usr_shipping_address").innerHTML = "";
  jQuery("#usr_country").val('NL');


  if (email == '') {
    alert("You must enter a valid email first");
  } else {
    var lnk = location.protocol + "//" + window.location.hostname + "/";
    jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "getmanualinvoicedetails",
        email: email
      },
      function(data, status) {
        var json = JSON.parse(data);




        var js_country_id = json.country_id;



        document.getElementById("usr_company").value = json.company;
        document.getElementById("usr_firstname").value = json.firstname;
        document.getElementById("usr_lastname").value = json.lastname;
        document.getElementById("usr_taxnumber").value = json.vat_number;
        document.getElementById("usr_street").value = json.address;
        document.getElementById("usr_city").value = json.city;
        document.getElementById("usr_state").value = json.state;
        document.getElementById("usr_postcode").value = json.postcode;
        document.getElementById("usr_tel").value = json.telefon;
        document.getElementById("usr_shipping_address").innerHTML = json.addresses;

        jQuery("#usr_country").val(js_country_id);



      });
  }

}

function add_product_line() {
  var tr_count = document.getElementById("tr_products").getElementsByTagName("tr").length;
  var table = document.getElementById("tr_products");

  // Create an empty <tr> element and add it to the 1st position of the table:
  var row_index = tr_count;

  var row = table.insertRow(row_index - 1);

  // Insert new cells (<td> elements) at the 1st and 2nd position of the "new" <tr> element:
  var cell1 = row.insertCell(0);
  var cell2 = row.insertCell(1);
  var cell3 = row.insertCell(2);
  var cell4 = row.insertCell(3);
  var cell5 = row.insertCell(4);

  // Add some text to the new cells:
  cell1.innerHTML = "<button class='btn btn-danger' onclick='delete_line(this)'>-</button>";
  cell2.innerHTML = "<input type='text' class='form-control' placeholder='Write your reference' />";
  cell3.innerHTML = "<input type='text' class='form-control' placeholder='Oplage' />";
  cell4.innerHTML = "<input type='text' class='form-control' placeholder='Write Description' />";
  cell5.innerHTML = "<input type='number' class='form-control' class='input' placeholder='Total' />";

}


function delete_line(obj) {
  var index = obj.parentNode.parentNode.rowIndex;

  document.getElementById("tr_products").deleteRow(index);
  cal_total();
}


function cal_total() {
  var tr_s = document.getElementById("tr_products").getElementsByTagName("tr");
  var gen_toplam = 0;
  for (var i = 1; i < tr_s.length; i++) {
    var tot1 = tr_s[i].getElementsByTagName("td")[4];
    if (tot1.getElementsByTagName("input").length > 0) {
      var tot = parseFloat(tot1.getElementsByTagName("input")[0].value);
      if (isNaN(tot)) {
        tot = 0;
      }


      gen_toplam += tot;
    }




  }

  document.getElementById("td_gen_toplam").innerHTML = gen_toplam.toFixed(2);
}

function create_invoice() {

  var hata = 0;
  //document.getElementById("div_modal_body").innerHTML = "";
  var xhtml = "";


  var usr_mail = document.getElementById("usr_email").value; ///
  var usr_company = document.getElementById("usr_company").value; ///
  var usr_firstname = document.getElementById("usr_firstname").value; ///   
  var usr_lastname = document.getElementById("usr_lastname").value; //
  var usr_street = document.getElementById("usr_street").value; ///  
  var usr_city = document.getElementById("usr_city").value; ///
  var usr_state = document.getElementById("usr_state").value; ///
  var usr_country = document.getElementById("usr_country").value;
  var usr_postcode = document.getElementById("usr_postcode").value;
  var usr_tel = document.getElementById("usr_tel").value;
  var usr_taxnumber = document.getElementById("usr_taxnumber").value;
  var usr_day = document.getElementById("usr_day").value;
  var usr_reference = document.getElementById("usr_reference").value;
  var usr_shipping_address = document.getElementById("usr_shipping_address").value;


  var jss = '{"email":"' + usr_mail + '","company":"' + usr_company + '","firstname":"' + usr_firstname + '","lastname":"' + usr_lastname + '",';
  jss += '"street":"' + usr_street + '","city":"' + usr_city + '","state":"' + usr_state + '","country":"' + usr_country + '","postcode":"' + usr_postcode + '","tel":"' + usr_tel + '","taxnumber":"' + usr_taxnumber + '",';
  jss += '"day":"' + usr_day + '","refana":"' + usr_reference + '",';
  jss += '"address_id":"' + usr_shipping_address + '",';

  jss += '"urunler" : [';


  var tr_s = document.getElementById("tr_products").getElementsByTagName("tr");


  if (tr_s.length == 2) {
    alert("You havent add any product.Please try again");
    document.getElementById("btn_create_invoice").disabled = false;
  } else {
    var company_str = document.getElementById("usr_company").value.trim();
    if (company_str.length == 0) {
      alert("Company field is empty.Please try again");
      hata = hata + 1;
    }
    var firstname_str = document.getElementById("usr_firstname").value.trim();
    if (firstname_str.length == 0) {
      alert("Firstname field is empty.Please try again");
      hata = hata + 1;
    }

    var lastname_str = document.getElementById("usr_lastname").value.trim();
    if (lastname_str.length == 0) {
      alert("Lastname field is empty.Please try again");
      hata = hata + 1;
    }

    var taxname_str = document.getElementById("usr_taxnumber").value.trim();
    if (taxname_str.length == 0) {
      alert("Taxnumber field is empty.Please try again");
      hata = hata + 1;
    }


    var street_str = document.getElementById("usr_street").value.trim();
    if (street_str.length == 0) {
      alert("Street field is empty.Please try again");
      hata = hata + 1;
    }

    var city_str = document.getElementById("usr_city").value.trim();
    if (city_str.length == 0) {
      alert("City field is empty.Please try again");
      hata = hata + 1;
    }

    var postcode_str = document.getElementById("usr_postcode").value.trim();
    if (postcode_str.length == 0) {
      alert("Postcode field is empty.Please try again");
      hata = hata + 1;
    }
    var tel_str = document.getElementById("usr_tel").value.trim();
    if (tel_str.length == 0) {
      alert("Telephone field is empty.Please try again");
      hata = hata + 1;
    }




    var day_str = document.getElementById("usr_day").value.trim();
    if (day_str.length == 0) {
      alert("Day field is empty.Please try again");
      hata = hata + 1;
    }
    var reference_str = document.getElementById("usr_reference").value.trim();
    if (reference_str.length == 0) {
      alert("Reference field is empty.Please try again");
      hata = hata + 1;
    }




    for (var i = 1; i < tr_s.length - 1; i++) {
      var ref_val = tr_s[i].getElementsByTagName("td")[1].getElementsByTagName("input")[0].value.trim();
      var adet_val = tr_s[i].getElementsByTagName("td")[2].getElementsByTagName("input")[0].value.trim();
      if (adet_val.length == 0) {
        hata = hata + 1;
      }
      var urun_val = tr_s[i].getElementsByTagName("td")[3].getElementsByTagName("input")[0].value.trim();
      if (urun_val.length == 0) {
        hata = hata + 1;
      }
      var satir_val = tr_s[i].getElementsByTagName("td")[4].getElementsByTagName("input")[0].value.trim();
      if (satir_val.length == 0) {
        hata = hata + 1;
      }




      var prr = '{"reference":"' + ref_val + '","adet":"' + adet_val + '","urun_adi":"' + urun_val + '","satir_toplami":"' + satir_val + '"},';
      jss += prr;
    }
    jss += ']}';
    jss = jss.replace(',]', ']');
    var lnk = location.protocol + "//" + window.location.hostname + "/";
    var link = lnk + "code/productionprocess/getdat.php";

    console.log(jss);
    if (hata == 0) {



      jQuery.post(link, {
		  m: "createmanualorder",
          data: jss
        },
        function(data, status) {
          console.log(data);
            

          if (data) {
            var json = JSON.parse(data);
            var js_status = json.status;
            var js_msg = json.msg;
            if (js_status == 'fail') {
              xhtml = js_msg;
              alert(xhtml);
            } else {
              xhtml = "order has been created.";



              alert(xhtml);
            }

          } else {
            xhtml = "An error occured . Try again";
            alert(xhtml);
          }
        });
    } else {

      document.getElementById("btn_create_invoice").disabled = false;
      alert("Something is wrong.Please control fields and try again");
    }

  }



}


function view_forms() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_search_result").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var order_id = document.getElementById("inp_order_id").value;


  jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "viewforms",
		orderid: order_id
    },
    function(data, status) {


      var json = JSON.parse(data);
      var status = json.status;
      output = json.output;

      var quote_id = json.quote_id;
      var id = json.id;




      var html = "";
      if (status == 'fail') {
        html = js_translate('no record found.try again');
      }
      if (status == 'ok') {
        var order_yolu = json.order_yolu;
        var pakbona_yolu = json.pakbona_yolu;

        if (order_yolu !== '') {
          html += "<a class='btn btn-success' href='" + order_yolu + "' download>" + js_translate('Download Order Pdf') + "</a>";
        }

        if (pakbona_yolu !== '') {
          html += "&nbsp;&nbsp;<a class='btn btn-success' href='" + pakbona_yolu + "' download>" + js_translate('Download Pakbon Pdf') + "</a>";
        }
        if (quote_id !== '') {
          var onclick_str = "print_picklist_tek(" + quote_id + ")";

          html += "&nbsp;&nbsp;<a class='btn btn-success' onclick='" + onclick_str + "' >" + js_translate('Print Production List') + "</a>";
        }



      }

      document.getElementById("div_search_result").innerHTML = html;



    });
}


function search_print() {
  document.getElementById("div_search_result").innerHTML = "";
  var invoice_id = document.getElementById("inp_invoice_id").value;
  var order_id = document.getElementById("inp_order_id").value;

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "search",
      invoiceid: invoice_id,
      orderid: order_id
    },
    function(data, status) {
      var json = JSON.parse(data);
      var status = json.status;
      var html = "";
      if (status == 'ok') {
        var order_yol = json.order_yol;
        var invoice_yol = json.invoice_yol;
        var step = json.step;

        if (order_yol !== '') {
          html += "<a class='btn btn-success' href='" + order_yol + "' download>" + js_translate('Download Order Pdf') + "</a>";
        }

        if (invoice_yol !== '') {
          html += "&nbsp;&nbsp;<a class='btn btn-success' href='" + invoice_yol + "' download>" + js_translate('Download Invoice Pdf') + "</a>";
        }
        if (step !== '') {
          html += "<br><br>" + js_translate('This order has these steps ') + "&nbsp : " + step;
        }

      }
      if (status == 'fail') {
        html += js_translate('There is no record with this search criteria');

      }
      document.getElementById("div_search_result").innerHTML = html;


    });



}

function set_admin_action() {
  var act_id = document.getElementById("act_id").value.trim();

  //rev bas
  act_id = act_id.replace("-", "_");
  //rev bit

  var sel_value = document.getElementById("sel1").value.trim();
  act_id = act_id.trim();


  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "getadminactions",
      acid: act_id,
      sel: sel_value
    },
    function(data, status) {
	console.log(data);	
      var json = JSON.parse(data);
      var status = json.status;
	
      var w ;
      if (status == 'ok') {
		  
		json = json.output;  
        var pos = json.pos;
		w = json.w;
        var pos_str = "";
        switch (pos) {
          case 'nocreditlimit':
            pos_str = js_translate(w + ` is in No Credit Limit step now.\n Are you sure to change status?`);
            break;
          case 'pendingpayment':
            pos_str = js_translate(w + ` is in Pending Payment step now.\n Are you sure to change status?`);
            break;
          case 'customerdidntupload':
            pos_str = js_translate(w + ` is in Customer didnt upload  step now.\n Are you sure to change status?`);
            break;
          case 'wewilldesign':
            pos_str = js_translate(w + ` is in We will design  step now.\n Are you sure to change status?`);
            break;
          case 'waitingforfile':
            pos_str = js_translate(w + ` is in Waiting for File  step now.\n Are you sure to change status?`);
            break;
          case 'fileisnotgood':
            pos_str = js_translate(w + ` is in File is not good  step now.\n Are you sure to change status?`);
            break;
          case 'checkforfile':
            pos_str = js_translate(w + ` is in Check for file  step now.\n Are you sure to change status?`);
            break;
          case 'printed':
            pos_str = js_translate(w + ` is in Printed  step now.\n Are you sure to change status?`);
            break;
          case 'confection':
            pos_str = js_translate(w + ` is in Confection finished  step now.\n Are you sure to change status?`);
            break;
          case 'packaging':
            pos_str = js_translate(w + ` is in Packaging  step now.\n Are you sure to change status?`);
            break;
          case 'delivery':
            pos_str = js_translate(w + ` is in Delivery  step now.\n Are you sure to change status?`);
            break;
          case 'deliveredtologistic':
            pos_str = js_translate(w + ` is in Delivered to Logistic  step now. Are you sure to change status?`);
            break;
          case 'completed':
            pos_str = js_translate(w + ` is in Completed  step now. Are you sure to change status?`);
            break;

        }
        var r = confirm(pos_str);
        var txt;
        if (r == true) {
          txt = "update";
          var lnk = location.protocol + "//" + window.location.hostname + "/";

          jQuery.post(lnk + "code/productionprocess/getdat.php", {
			  m: "setadminactions",
              acid: act_id,
              sel: sel_value,
              which: w
            },
            function(data, status) {
			  console.log(data);	
              var json = JSON.parse(data);
              var status = json.status;

              if (status == 'ok') {
                location.reload();
              } else if (status == 'wait') {

                var act_id = document.getElementById("act_id").value;
                var total = json.total;
                act_id = act_id.split("_")[0];

                // parent.resizeIframe();


                alert("Order id added to list for creating creditmemo");
                jQuery.post(lnk + "code/productionprocess/getdat.php", {
					m: "addtocreditmemo",
                    id: act_id
                  },
                  function(data, status) {
                    //alert("Data: " + data + "\nStatus: " + status);
                  });


              } else {
                location.reload();
              }

            });


        } else {
          txt = "not";
        }




      }
      if ((status == 'failx')) {
        alert(js_translate('This order has already credit note'));
      }


      if ((status == 'fail')) {
        alert(js_translate('This order number is wrong. please try again'));
      }




    });


}

function change_ref(total, sel) {
  if (sel == 0) {
    document.getElementById("btn_credit").style.display = "none";
  }
  if (sel == 1) {
    document.getElementById("reff_val").style.display = "none";
    document.getElementById("reff_val").value = "0";
    document.getElementById("btn_credit").style.display = "block";
  }
  if (sel == 2) {

    document.getElementById("reff_val").style.display = "block";
    document.getElementById("reff_val").value = "";
    document.getElementById("btn_credit").style.display = "block";
  }
}


function create_credit_memo() {
  var ref_value = document.getElementById("reff_val").value;

  var act_id = document.getElementById("act_id").value;
  act_id = act_id.split("_")[0];
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  jQuery.post(lnk + "service/credit_memo.php", {
      incid: act_id,
      ref: ref_value
    },
    function(data, status) {
      var json = JSON.parse(data);
      var status = json.status;
      if (status == "ok") {
        jQuery.post(lnk + "service/cm_pdf.php", {
            oid: act_id,
            dis: ref_value
          },
          function(data, status) {

            location.reload();

          });
      } else {
        var message = json.msg;
        alert(js_translate('An error occured. please try again'));
      }




    });



}


function show_credit() {
  var order_id = document.getElementById("inp_order_id").value.trim();
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var show_credit_link = lnk + "code/productionprocess/getdat.php";

  jQuery.post(show_credit_link, {
	  m: "showcredit",
      oid: order_id
    },
    function(data, status) {
      if (data) {

        console.log(data);
        var json = JSON.parse(data);
        var stat = json.status;
        if (stat == 'ok') {


          var billing = json.billing;
          var billing_email = billing["billing_email"];
          var billing_firstname = billing["billing_firstname"];
          var billing_lastname = billing["billing_lastname"];
          var billing_company = billing["billing_company"];
          var billing_street = billing["billing_street"];
          var billing_postcode = billing["billing_postcode"];
          var billing_city = billing["billing_city"];
          var billing_region = billing["billing_region"];
          var billing_telephone = billing["billing_telephone"];
          var billing_country_id = billing["billing_country_id"];

          var shipping = json.shipping;
          var shipping_firstname = shipping["shipping_firstname"];
          var shipping_lastname = shipping["shipping_lastname"];
          var shipping_company = shipping["shipping_company"];
          var shipping_street = shipping["shipping_street"];
          var shipping_postcode = shipping["shipping_postcode"];
          var shipping_city = shipping["shipping_city"];
          var shipping_region = shipping["shipping_region"];
          var shipping_telephone = shipping["shipping_telephone"];
          var shipping_country_id = shipping["shipping_country_id"];

          var products = json.products;
          var subtotal = parseFloat(json.subtotal);
          var tax_amount = json.tax_amount;
          var discount_amount = json.discount_amount;
          var grand_total = json.grand_total;
          var shipping_amount = parseFloat(json.shipping_amount);
          var increment_id = json.increment_id;



          var html = "<table class='table'><thead><tr><th>Billing Address</th><th>Shipping Address</th></tr></thead><tbody>";
          html += "<tr><td>Email : " + billing_email + "<br>";
          html += billing_company + "<br>";
          html += billing_firstname + " " + billing_lastname + "<br>";
          html += billing_street + "<br>";
          html += billing_city + " " + billing_postcode + " ," + billing_country_id + "<br>";
          html += "Telephone : " + billing_telephone + "</td>";

          html += "<td>" + shipping_company + "<br>";
          html += shipping_firstname + " " + shipping_lastname + "<br>";
          html += shipping_street + "<br>";
          html += shipping_city + " " + shipping_postcode + " ," + shipping_country_id + "<br>";
          html += "Telephone : " + shipping_telephone + "</td>";

          html += "</tr></tbody></table>"

          var credit_product_hata = 0;
          for (var j = 0; j < products.length; j++) {
            var qtyInvoiced = parseInt(products[j]["qtyInvoiced"]);
            var qtyRefunded = parseInt(products[j]["qtyRefunded"]);
            var qtyCanceled = parseInt(products[j]["qtyCanceled"]);

            var qty = qtyInvoiced - (qtyRefunded + qtyCanceled);
            if (qty > 0) {
              credit_product_hata = credit_product_hata + 1;
            }


          }

          if (credit_product_hata > 0) {

            html += "<h2>Products</h2>"

            html += `<table class='table table-bordered' id='tr_products'>
                                      <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Product Name</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Base Discount</th>
                                            <th>Row Total</th>

                                        </tr>
                                      </thead>
                                      <tbody>`;
            for (var i = 0; i < products.length; i++) {
              var product_id = products[i]["productId"];
              var itemId = products[i]["itemId"];
              var itemName = products[i]["itemName"];
              var itemSku = products[i]["itemSku"];
              var itemPrice = products[i]["itemPrice"];
              var itemDiscountAmount = products[i]["itemDiscountAmount"];
              var qtyInvoiced = parseInt(products[i]["qtyInvoiced"]);
              var qtyRefunded = parseInt(products[i]["qtyRefunded"]);
              var qtyCanceled = parseInt(products[i]["qtyCanceled"]);

              var qty = qtyInvoiced - (qtyRefunded + qtyCanceled);
              var current_price = (parseFloat(itemPrice) - parseFloat(itemDiscountAmount)) * qty;

              html += `<tr>
                                      <td>` + itemId + `</td>  
                                      <td>` + itemName + `</td>
                                      <td><input type='number' value='` + qty + `' style ='text-align:center' min='0' max='` + qty + `' onkeyup="assign_numbers(this,` + qty + `)" /></td> 
                                      <td><input type='text' value='` + itemPrice + `' onkeyup="assign_numbers2(this,'` + itemPrice + `')"  /></td>  
                                      <td>` + itemDiscountAmount + `</td> 
                                      <td>` + current_price + `</td> 
                                  </tr>`;

            }


            html += `<tr>
                                      <td colspan='5'>Shipping Fee</td>
                               
                                      <td><input type='text' id='inp_shipping_fee' value='` + shipping_amount + `' max='` + shipping_amount + `' onkeyup="assign_numbers2(this,'` + shipping_amount + `')" /></td> 
                                  </tr>`;




            html += "</tbody></table>";
            html += "<br>";

            html += `<table class='table  table-bordered' style='width:250px;float:right'>
                                             <tr>
                                                  
                                                  <td>Adjustment Fee</td>
                                                  <td>:</td>
                                                  <td><input type='text' value='0'  style='text-align:right' id="inp_adjustment_fee" onkeyup='calculate()' /></td>
                                            </tr>
                                            <tr>
                                                  
                                                  <td>Subtotal</td>
                                                  <td>:</td>
                                                  <td style='text-align:right' id="td_subtotal_fee">` + subtotal + `</td>
                                            </tr>
                                            <tr>
                                                  
                                                  <td>Tax %21</td>
                                                  <td>:</td>
                                                  <td style='text-align:right' id="td_tax_amount_fee">` + tax_amount + `</td>
                                            </tr>
                                              <tr>
                                                  
                                                  <td>Grand Total</td>
                                                  <td>:</td>
                                                  <td style='text-align:right' id="td_grand_total_fee">` + grand_total + `</td>
                                            </tr>
                                      
                                </table>
                               <div style='clear:both'></div>
                               <button type="button" onclick="create_credit_invoice(` + increment_id + `);this.disabled=true" class="btn btn-success" style='float:right'>Create Credit Invoice</button>`;




          } else {
            html += "You cant create credit invoice for this order";
          }




          document.getElementById("div_credit_result").innerHTML = html;




        }
        if (stat == 'fail') {
          var msg = json.msg;
          document.getElementById("div_credit_result").innerHTML = msg;
        }




      } else {

        document.getElementById("div_search_result").innerHTML = "An error occured . Try again";
      }



    });
}


function create_credit_invoice(increment_id) {
  var r = confirm("Are u sure that You want to create credit invoice with these values?");
  if (r == true) {
    var tr_products = document.getElementById("tr_products");
    var trs = tr_products.getElementsByTagName("tr");


    var products = [];
    var json_text = '{"increment_id":"' + increment_id + '","products":[';
    for (var j = 1; j < trs.length - 1; j++) {
      var id = trs.item(j).getElementsByTagName("td").item(0).innerHTML;
      var qty = trs.item(j).getElementsByTagName("td").item(2).getElementsByTagName("input").item(0).value;
      var price = trs.item(j).getElementsByTagName("td").item(3).getElementsByTagName("input").item(0).value;

      json_text += '{"id":"' + id + '","qty":"' + qty + '","price":"' + price + '"},';

    }
    var shipping_fee = document.getElementById("inp_shipping_fee").value;
    var inp_adjustment_fee = document.getElementById("inp_adjustment_fee").value;

    json_text += '],"shipping_fee":"' + shipping_fee + '","adjustment_fee":"' + inp_adjustment_fee + '"}';
    json_text = json_text.replace(",]", "]");

    var lnk = location.protocol + "//" + window.location.hostname + "/";
    jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "createcreditinvoice",
        json: json_text
      },
      function(data, status) {
        alert("Data: " + data + "\nStatus: " + status);
      });
  } else {
    alert("You pressed Cancel!");
  }
}



function assign_numbers(obj, numbers) {

  var val = obj.value;
  if (val.length > 0) {
    val = parseInt(val);
    if (val > numbers) {
      obj.value = numbers;
    }
    calculate();
  }

}


function assign_numbers2(obj, numbers) {
  var val = obj.value;
  if (val.length > 0) {
    numbers = parseFloat(numbers);
    val = val.replace(",", ".");



    if (val > numbers) {

      val = numbers;
    } else {

    }

    obj.value = val;

    calculate();
  }

}


function calculate() {
  var products_table = document.getElementById("tr_products");
  var trs = products_table.getElementsByTagName("tr");
  var total = 0;
  for (var i = 1; i < trs.length - 1; i++) {
    var quantity = trs.item(i).getElementsByTagName("td").item(2).getElementsByTagName("input").item(0).value;
    var price = trs.item(i).getElementsByTagName("td").item(3).getElementsByTagName("input").item(0).value;
    var base_discount = trs.item(i).getElementsByTagName("td").item(4).innerHTML;

    total += (parseFloat(price) - parseFloat(base_discount)) * parseInt(quantity);



  }
  var shipping_fee = document.getElementById("inp_shipping_fee").value;
  total += parseFloat(shipping_fee);

  var adjustment_fee = document.getElementById("inp_adjustment_fee").value;
  total = total - parseFloat(adjustment_fee);

  document.getElementById("td_subtotal_fee").innerHTML = total.toFixed(2);
  document.getElementById("td_tax_amount_fee").innerHTML = (total * 0.21).toFixed(2);
  document.getElementById("td_grand_total_fee").innerHTML = (total * 1.21).toFixed(2);

}

function get_customer_html(quote_id) {
  var res = "";
  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    if (qu_id == quote_id) {
      res = output[i].html;
    }
  }
  get_status_count();
  return res;


}



function get_customer_table(quote_id) {
  var res = "";
  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    if (qu_id == quote_id) {
      res = output[i].table;
    }
  }
  get_status_count();
  return res;

}

function send_invoice_to_exact(order_id) {
  get_status_count();
  var document_url = window.parent.document.URL;

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var language = document.getElementById("inp_language").value;

  var frame_link = lnk + "et/send_to_exact.php?id=" + order_id + "&lan=" + language + "&url=" + document_url;
  window.parent.location = frame_link;
}


function check_customer_limit(increment_id) {
  get_status_count();
  var document_url = window.parent.document.URL;
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var language = document.getElementById("inp_language").value;
  var frame_link = lnk + "code/productionprocess/check_credit_limit.php?inc=" + increment_id + "&lan=" + language + "&url=" + document_url;
  window.parent.location = frame_link;
}

function check_risky(increment_id) {
  get_status_count();
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "checkrisk",
      incid: increment_id
    },
    function(data, status) {
      get_status_count();
      get_nocreditlimit_data();
    });



}



function show_quote_details_wewilldesign(num, obj) {
  document.getElementById("div_error").innerHTML = "";
  var table = document.getElementById("dtWewilldesign");
  var eklenecek_row_id = tr_index("dtWewilldesign", obj);


  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 16;
  cell.id = "td_" + num;
  var note = get_note(num);


  note = note.replace('/<br /\>/gi', '');
  var html = "<textarea id='tx_" + num + "'  cols='100' rows='15'>" + note + "</textarea>&nbsp;<button class='btn btn-danger' style='vertical-align: bottom;' onclick='save_note(" + num + ")'>Save</button>";

  html += "<div style='position:absolute;right:20px;margin-top:-30px'><button class='btn btn-danger' onclick='send_to_customer_didnt_upload(" + num + ")'>" + js_translate('My file is ready.Send to Customer didnt upload') + "</button></div>";
  document.getElementById(cell.id).innerHTML = html;

  // get_status_count();

}



function send_to_customer_didnt_upload(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + 'code/productionprocess/getdat.php';
  jQuery.post(link, {
	  m: "customerdidntuploadtek",
      qu: num
    },
    function(data, status) {
      var obj = JSON.parse(data);
      if (obj.status == 'ok') {
        boot_alert(js_translate('info'), js_translate('Updated successfully'));
        get_wewilldesign_data();
        get_status_count();
      }

      if (obj.status == 'fail') {
        alert(js_translate('An error has occured'));
      }



    });
  get_status_count();
}


function get_note(num) {
  var out = "";
  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    if (num == qu_id) {
      out = output[i].note;
    }
  }
  get_status_count();
  return out;
}


function save_note(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + 'code/productionprocess/getdat.php';
  var tx_value = document.getElementById("tx_" + num).value;

  jQuery.post(link, {
	  m: "savenote",
      qu: num,
      val: tx_value
    },
    function(data, status) {
      boot_alert(js_translate('info'), js_translate('Updated successfully'));
    });
  get_status_count();
}

function show_chat(chat_id) {
  chat_id = chat_id.split("/")[0];

  parent.document.getElementById("txt_pro_id").value = chat_id;
  parent.document.getElementById("txt_search").value = chat_id;
  parent.document.getElementById("div_member_list").innerHTML = "";
  parent.document.getElementById("ul_chat").innerHTML = "";

  parent.open_modal();
  setTimeout(function() {
    alert("You must select one to talk");
  }, 500);

}


function reload_waiting_for_dtp() {
  var files = new Array();

  for (var i = 0; i < output.length; i++) {
    var out = output[i];
    var quote_id = out.quote_id;
    var id = out.id;
    var td_element = document.getElementById("td_" + id);
    if (td_element) {
      files.push(id);
    }
  }
  var myJsonString = JSON.stringify(files);

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setdwlink",
      dat: myJsonString
    },
    function(data, status) {
console.log(data);
      var json = JSON.parse(data);
      if (json.status == "ok") {
        get_waiting_for_file_data();
        get_status_count();
      } else {
        alert(js_translate('A file or more waiting for upload.Pls try again late'));
      }

    });


}

function cancel(num) {
  var td_element = document.getElementById("td_" + num);
  var tr_element = td_element.parentElement;

  tr_element.outerHTML = "";
  1
}

window.addEventListener('load', function () {
 get_status_count();
})


setInterval(get_status_count, 60000);


function send_to_confection(chk_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setconfection",
      qu: chk_id

    },
    function(data, status) {
      boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
    });

  get_printed_data();
  get_status_count();
}


function setas_confection_finished(chk_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setconfectionfinished",
      qu: chk_id

    },
    function(data, status) {
		if (data)
		{
			var json = JSON.parse(data);
			var stat = json.status;
			
			if (stat == "ok")
			{
				boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
				get_confection_data();
				get_status_count();
			}
		}
		
    
    });

  get_status_count();

}

function setas_confection_finished2(chk_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setconfectionfinished2",
      qu: chk_id

    },
    function(data, status) {
      boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
      get_confection_data();
      get_status_count();
    });

  get_status_count();

}

function print_label(quoteid, obj) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "createlabelpdf",
      inc: quoteid

    },
    function(data, status) {
	   if (data)
	   {
		   var json = JSON.parse(data);
		   var stat = json.status;
		   if (stat == "ok")
		   {
				var space_link = json.spaces_link;
				obj.href = space_link;
				obj.setAttribute("onclick", "");
				obj.click();
		   }
	   }		
      


      //window.open(space_link);

    });
}

function send_to_packaging(chk_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setpackaging",
      qu: chk_id

    },
    function(data, status) {
      boot_alert(js_translate('Attention'), js_translate('File status has been changed'));

      get_status_count();
    });

  get_status_count();
}





function download(url, filename) {
  fetch(url).then(function(t) {
    return t.blob().then((b) => {
      var a = document.createElement("a");
      a.href = URL.createObjectURL(b);
      a.setAttribute("download", filename);
      a.click();
    });
  });
}



function print_package_bona(chk_id) {
  var table = document.getElementById("dtPackaging");
  var html = "";
  var no_html = "";

  document.getElementById("div_printable_area").innerHTML = "";

  var l = 0;
  var printable_order = new Array();

  var order_id = get_order_id_by_quote_id(chk_id);
  printable_order.push(order_id);



  for (var m = 0; m < printable_order.length; m++) {

    var print_order_id = printable_order[m];

    for (var n = 0; n < output.length; n++) {
      var o_id = output[n].increment_id;
      o_id = o_id.split("_")[0];

      if (print_order_id == o_id) {

        if (printable_order.indexOf(o_id) !== -1) {

          var html_text = `<h2>` + js_translate('Package Contents for #') + o_id + `</h2>`;
          if (html.indexOf(html_text) == -1) {
            html += `<h2>` + js_translate('Package Contents for #') + o_id + `</h2><br>`;

          }
        }


        var shipping_name = output[n].shipping_name;
        var product_name = output[n].name;
        var breedte = output[n].Breedte;
        var hoogte = output[n].Hoogte;
        var materiaal = output[n].Materiaal;
        var oplage = output[n].Oplage;
        var options = output[n].Options;
        var leverdatum = output[n].leverdatum;
        var Option_ext = output[n].Option_ext;
        var increment_ids = output[n].increment_ids;
        increment_ids = increment_ids.split(",");

        var inc_id = output[n].increment_id;


        var html2 = `<div class='container'><table class='table table-bordered'>
                                    <tbody>
                                    <tr>
                                            <td>` + js_translate('Package') + `</td>
                                            <td>:</td>
                                            <td>#` + inc_id + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Shipping Name') + `</td>
                                            <td>:</td>
                                            <td>` + shipping_name + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Product Name') + `</td>
                                            <td>:</td>
                                            <td>` + product_name + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Breedte') + `</td>
                                            <td>:</td>
                                            <td>` + breedte + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Hoogte') + `</td>
                                            <td>:</td>
                                            <td>` + hoogte + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Materiaal') + `</td>
                                            <td>:</td>
                                            <td>` + materiaal + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Oplage') + `</td>
                                            <td>:</td>
                                            <td>` + oplage + `</td>
                                        </tr>

                                        <tr>
                                            <td>` + js_translate('leverdatum') + `</td>
                                            <td>:</td>
                                            <td>` + leverdatum + `</td>
                                        </tr>

                                    </tbody>                                
                                </table></div>`;

        var accessories = "<h4>" + js_translate('Accessories') + "</h4><table class='table table-bordered'><tbody>";



        if (options.length > 0) {
          for (var o = 0; o < options.length; o++) {
            var opt_label = options[o]["label"];
            var opt_value = options[o]["value"];
            if (forbidden_opts.indexOf(opt_label) == -1) {
              if (opt_value !== '0') {
                accessories += "<tr><td>" + opt_label + "</td><td>:</td><td>" + opt_value + "</td></tr>";
              }

            }
          }
        }



        accessories += "</tbody></table><hr>";
        html += html2 + accessories;



        for (var p = 0; p < increment_ids.length; p++) {
          var a = increment_ids[p];
          var dtPackaginghtml = document.getElementById("dtPackaging").innerHTML;
          if (dtPackaginghtml.indexOf(a) == -1 && html.indexOf(a) == -1) {
            html += "<h5 style='background-color:red'>#" + a + js_translate('BACKORDER') + "</h5>";
          }
        }


      }
    }
  }

  document.getElementById("div_printable_area").innerHTML = html;
  newWin = window.open("");
  newWin.document.write(html);
  newWin.print();
  newWin.close();


}



function set_as_package_finished(chk_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setpackagingfinished",
      qu: chk_id

    },
    function(data, status) {
		console.log(data);
		
      boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
      get_packaging_data();
      get_status_count();
    });

  get_status_count();
}




function set_as_package_finished2(chk_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setpackagingfinished2",
      qu: chk_id

    },
    function(data, status) {
      boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
      get_packaging_data();
      get_status_count();
    });

  get_status_count();
}

function show_dhl(increment_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/dhl_barcode.php?i=" + increment_id;
  var top = (screen.height - 500) / 2;
  var left = (screen.width - 500) / 2;

  window.open(link, 'targetWindow', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=500,height=500,top=' + top + ',left = ' + left);
}


function set_complete(quote_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "setcomplete",
      qu: quote_id
    },
    function(data, status) {
      get_deliveredtologistic_data();

      get_status_count();
    });
}

function show_quote_details_print(quote_id, num, obj) {
  document.getElementById("div_error").innerHTML = "";


  var table = document.getElementById("dtPrint");
  var eklenecek_row_id = tr_index("dtPrint", obj);

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 15;
  cell.id = "td_" + num;
  //fill_quote_detail(tr_id,"td_" + num);

  parse_output2(quote_id, num);

  get_status_count();
}


function show_quote_details_customerdidntupload(num, obj2, obj, file_link, thumbnail_file_link) {


  document.getElementById("div_error").innerHTML = "";
  var eklenecek_row_id = tr_index("dtCustomerdidntupload", obj);
  var table = document.getElementById("dtCustomerdidntupload");

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 9;
  cell.id = "td_" + num;


  if (file_link.length < 5) {

    document.getElementById("modal-title").innerHTML = "Waiting for file +++ File Id = " + num;
    var frame_link = "customerdidntupload.php?quote=" + num + "&file=" + obj2 + "&lan=<?= jQuerylanguage + `";
    var iframe_str = "<iframe name='iframe1' id='iframe_" + num + "' src='" + frame_link + "' frameborder='0' border='0' cellspacing='0' style='border-style: none;width: 100%; height: 300px;'></iframe>";
    document.getElementById("modal-body").innerHTML = iframe_str;
    // jQuery('#myModal').modal({backdrop: 'static', keyboard: false})

    iframe_str += `<div><button class='btn btn-danger' onclick="send_to_waiting_for_file_tek(` + num + `,'` + obj2 + `')">` + js_translate("Send to 'Waiting for file'") + `</button>
                                &nbsp;&nbsp;
                                <button class='btn btn-danger' onclick="send_to_we_will_design_tek(` + num + `,'` + obj2 + `')">` + js_translate("Send to 'We will design file'") + `</button></div>`;

    document.getElementById(cell.id).innerHTML = iframe_str;
  }
  if (file_link.length > 5) {
    var htm = get_customer_html(num);
    var tbl = get_customer_table(num);



    var html = `<div style='width:50%;float:left' >` + htm + `<br>` + tbl + `</div><div style='float:left;margin-left:1%'>
                        <img src='` + thumbnail_file_link + `' style='max-width:400px;max-height:400px' />&nbsp;&nbsp;
                        <button class='btn btn-success' onclick="accept_file(` + num + `)">` + js_translate('Accept File') + `</button>
                        </div>`;


    document.getElementById(cell.id).innerHTML = html;
  }

  get_status_count();
}

function send_to_waiting_for_file_tek(num) {

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "waitingforfiletek",
      qu: num
    },
    function(data, status) {


      var myObj = JSON.parse(data);
      if (myObj.status == 'ok') {
        boot_alert(js_translate('info'), js_translate('File processed'));
        get_customer_didnt_upload_data();
        get_status_count();
      }
      if (myObj.status == 'fail') {
        alert(js_translate('You couldnt upload a file.So you cant send it to Waiting for DTP'));
      }
    });
  get_status_count();
}



function send_to_we_will_design_tek(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "wewilldesigntek",
      qu: num
    },
    function(data, status) {

      var myObj = JSON.parse(data);
      if (myObj.status == 'ok') {
        boot_alert(js_translate('info'), js_translate('File processed'));
        get_customer_didnt_upload_data();
        get_status_count();
      }
      if (myObj.status == 'fail') {
        alert(js_translate('You couldnt upload a file.So you cant send it to We Will Design'));
      }
    });


  get_status_count();

}



function accept_file(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "acceptprinting2",
      qu: num
    },
    function(data, status) {
      alert(js_translate('File accepted'));
      //boot_alert(js_translate('info'),js_translate('File accepted'));
      get_customer_didnt_upload_data();
    });
  get_status_count();
}


function show_quote_details_printed(num, obj) {
  document.getElementById("div_error").innerHTML = "";
  var table = document.getElementById("dtPrinted");
  var eklenecek_row_id = tr_index("dtPrinted", obj);

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 16;
  cell.id = "td_" + num;

  //var tr_id = table.getElementsByTagName("tr")[eklenecek_row_id - 1].id;

  //fill_quote_detail(tr_id,"td_" + num);


  get_status_count();
}



function show_quote_details_checkforfile(num2, num, inccode, obj) {
  document.getElementById("div_error").innerHTML = "";

  var eklenecek_row_id = tr_index("dtCheckforfile", obj);
  var table = document.getElementById("dtCheckforfile");

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 15;
  cell.id = "td_" + num;

  parse_output3(num2, num, inccode);

  get_status_count();



}


function show_quote_details_fileisnotgood(num, obj) {
  document.getElementById("div_error").innerHTML = "";

  var table = document.getElementById("dtFileisnotgood");
  var eklenecek_row_id = tr_index("dtFileisnotgood", obj);

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 15;
  cell.id = "td_" + num;

  fill_fileisnotgood(cell.id, num);
  get_status_count();


}


function show_quote_details_confection(num, obj) {
  document.getElementById("div_error").innerHTML = "";

  var table = document.getElementById("dtConfection");
  var eklenecek_row_id = tr_index("dtConfection", obj);;

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 16;
  cell.id = "td_" + num;


  get_status_count();

}





function iframe_resizee(num) {
  var td_element = document.getElementById("td_" + num).offsetHeight;
  var iframe_element = document.getElementById("iframe_" + num).offsetHeight;

  if (td_element > iframe_element) {
    document.getElementById("iframe_" + num).style.height = (td_element + 10) + "px";
  }
}

function updatepercent(file_name, percentage) {
  var dz_filenames = document.getElementsByClassName("dz-filename");
  for (var i = 0; i < dz_filenames.length; i++) {
    var span_content = dz_filenames.item(i).getElementsByTagName("span").item(0).innerHTML.trim();
    if (span_content == file_name) {
      var top_element_id = dz_filenames.item(i).parentElement.parentElement.parentElement.id;
      top_element_id = top_element_id.replace("dropzone_", "div_progress_");

      document.getElementById(top_element_id).innerHTML = percentage + "%";
      document.getElementById(top_element_id).style.width = percentage + "%";
    }

  }

}



function file_uploaded(file_id) {
  document.getElementById("div_progress").style.width = "100%";
  document.getElementById("div_progress").innerHTML = "100%";
  document.getElementById("dropzone_form").style.display = "none";
  document.getElementById("div_progress").style.display = "none";


  document.getElementById("div_result").style.display = "block";

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var html2 = `<center><h2  style='font-size:30px'>File is uploaded successfully</h2></center>
                     <center><h4  style='font-size:25px'>Thumbnail is being created.Pls wait...
	                      <img style="width:50px;height:50px" src="` + lnk + `media/pattern/loading.gif" /></h4>
                    </center>`;

  document.getElementById("div_result").innerHTML = html2;

  var link = "https://" + document.getElementById("inp_upload_url").value + "/createthumbnailx.php";

  var file_number = file_id;
  var file_type = document.getElementById("file_type").value;
  var file_name = document.getElementById("file_name").value;
  // file_name = file_name + "." + file_type;



  jQuery.post(link, {
      fn: file_number,
      fl: file_name
    },
    function(data, status) {


      var json = JSON.parse(data);
      var status = json.status;
      if (status == 'ok') {


        var thumbnail_file_location = json.file_location;




        var rand_number = Math.floor(Math.random() * 10000);

        var html = "<center><img src='" + thumbnail_file_location + "?r=" + rand_number + "' style='max-width:150px;max-height:150px' /></center>";
        html += `<center><h2 style='font-size:30px'>File is uploaded successfully</h2></center>
                       <center><h4 style='font-size:25px'>Thumbnail has been created.</h4></center>`;


        //html += "<button id='btn_accepting' class='btn btn-danger' style='display:none;width:100%;margin-top:20px' onclick='accept_printing(" + file_number + ")'>Accept Printing</button>";

        document.getElementById("div_result").innerHTML = html;

        var file_location = document.getElementById("inp_upload_url").value + "/media/pdfdownload/" + file_name;
        setFile2(file_number, file_location, thumbnail_file_location, file_type);




      } else {
        var message = json.message;
        document.getElementById("div_result").innerHTML = message;
      }
    });

}




function setFile2(num, file_location, thumbnail_file_location, file_type) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  cn: "1000",
	  m: "setdownloadlinkx2",
      num: num,
      fl: file_location,
      tfl: thumbnail_file_location,
      ex: file_type

    },
    function(data, status) {
		
		document.getElementById("div_reload").style.display = "block";
		console.log(data);
		/*if (data)
		{
			var json = JSON.parse(data);
			var stat = json.status;
			
			document.getElementById("div_reload").style.display = "block";
			if (stat == "ok")
			{
				 document.getElementById("div_reload").style.display = "block";
			}
			else
			{
				var msg = json.msg;
				alert(msg);
			}
			
		}
     */


    });
}




function setFile20(num, file_location, thumbnail_file_location, file_type) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "setdownloadlinkx20",
      num: num,
      fl: file_location,
      tfl: thumbnail_file_location,
      ex: file_type

    },
    function(data, status) {

      document.getElementById("div_reload").style.display = "block";


    });
}


function file_uploaded_linux(fl) {
  var file_name = fl.name;
  var upload_file_name = fl.upload.filename;
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var dz_filenames = document.getElementsByClassName("dz-filename");
  for (var i = 0; i < dz_filenames.length; i++) {
    var dz_filename = dz_filenames.item(i).getElementsByTagName("span").item(0).innerHTML.trim();
    if (dz_filename == file_name) {
      var form_file_id = dz_filenames.item(i).parentElement.parentElement.parentElement.id;
      var num = form_file_id.replace("dropzone_", "");
      var div_upload_zone_id = form_file_id.replace("dropzone_", "div_upload_zone_");


      var html2 = `<center><h2  style='font-size:30px'>File is uploaded successfully</h2></center>
                     <center><h4  style='font-size:25px'>Thumbnail is being created.Pls wait...
	                      <img style="width:50px;height:50px" src="` + lnk + `code/images/ajax-loader.gif" /></h4>
                    </center>`;


      document.getElementById(div_upload_zone_id).innerHTML = html2;


      // thumbnail will be created begin

      var link =  document.getElementById("inp_upload_url").value + "/file_upload/createthumbnail.php?ac=123";
        

      var file_number = num;
      var file_type = upload_file_name.split(".");
      file_type = file_type[file_type.length - 1];
      var file_name = upload_file_name;

      jQuery.post(link, {
		  cn: "1000",
          fn: file_number,
          fl: file_name,
		  loc: "thumbnail"
        },
        function(data, status) {
console.log(data);

          var json = JSON.parse(data);
          var status = json.stat;
          if (status == 'success') {
				

            var thumbnail_file_location = json.file_location;
            var rand_number = Math.floor(Math.random() * 10000);

            var html = "<center><img src='" + thumbnail_file_location + "?r=" + rand_number + "' style='max-width:150px;max-height:150px' /></center>";
            html += `<center><h2 style='font-size:30px'>File is uploaded successfully</h2></center>
                           <center><h4 style='font-size:25px'>Thumbnail has been created.</h4></center>`;


            //html += "<button id='btn_accepting' class='btn btn-danger' style='display:none;width:100%;margin-top:20px' onclick='accept_printing(" + file_number + ")'>Accept Printing</button>";

            document.getElementById("div_upload_zone_" + num).innerHTML = html;

            var file_location = document.getElementById("inp_upload_url").value + "/file/1000/" + file_name;
            setFile2(file_number, file_location, thumbnail_file_location, file_type);




          } else {
            var message = json.message;
            alert(message);
           
          }
        });


      // thumbnail will be created end

    }
  }




}



function print_picklist_tek2(num) {

}
function download_product_list(incrementid, obj) {
  obj.innerHTML = js_translate('Print Production List') + " - Please Wait. File is being prepared.";
  var lnk = location.protocol + "//" + window.location.hostname + "/code/productionprocess/getdat.php";
  
  

  jQuery.post(lnk, {
      inc: incrementid,
	  m: "createproductionlistpdf"
    },
    function(data, status) {
		if (data)
		{
			var json = JSON.parse(data);
			var stat = json.status;
			if (stat == "ok")
			{
				var link = json.link;
				obj.innerHTML = js_translate('Print Production List') + " - File is ready.";
				obj.href = link;
				obj.removeAttribute("onclick");
				obj.setAttribute("target","_blank");
				obj.click();
				
			}
		}
	});

}



function parse_output3(num2, num, inccode) {
  var tablo_html2 = "<div class='container-fluid' style='float:left'><table class='table table-bordered' style='max-width:100%;float:left'><tbody>";

  for (var i = 0; i < output.length; i++) {
    var quote_id = output[i].id;
    if (quote_id == num) {
      var quote_id = output[i].id;
      var download_file_link = output[i].download_file_link;
      var error_message = output[i].error_message;
      var customer_note = output[i].customer_note;

      var options = output[i].Options;
	  console.log(options);
	  var pmstext = output[i].pmstext;
	  
	  options = options.split("<br>");
	  console.log(options);
		

		for (var k = 0;k < options.length;k++)
		{
			var option = options[k];
			if (option.length > 0)
			{
				if  (option.indexOf(":") !== -1)
				{
					var bol = option.split(":");
					var opt_label	= bol[0].trim();
					var opt_value	= bol[1].trim();	
					tablo_html2 += "<tr><td>" + opt_label + "</td><td>:</td><td>" + opt_value + "</td></tr>";
					
				}
				else
				{
					tablo_html2 += "<tr><td></td><td></td><td>" + option + "</td></tr>";
				}
			}
		}

      tablo_html2 += "</tbody></table>" + pmstext + "</div><br>";
      tablo_html2 += "<button class='btn btn-danger' style='float:left' onclick='file_can_be_printed(" + num + ")'>" + js_translate('Everything is OK . File can be printed') + "</button>";



      if (download_file_link) {
        tablo_html2 += "<a target='_blank' href='" + download_file_link + "' class='btn btn-success' style='float:left;margin-left:10px' download>" + js_translate('Download Processed File') + "</a>";
      }

      tablo_html2 += "<a class='btn btn-danger' onclick='download_product_list(" + inccode + ",this)' style='float:left;margin-left:10px;'>" + js_translate('Print Production List') + "</a><br><br>";
      
      tablo_html2 += "<div style='clear:both;height:10px'></div>";
      tablo_html2 += "<div style='width:calc(100% - 20px);border:1px solid #ccc;padding:10px;clear:both'><textarea id='textarea_" + num + "' style='width:400px;height:150px' placeholder='" + js_translate('Write your problem here') + "'></textarea><button class='btn btn-danger' style='float:right;margin:5px' onclick='send_file_to_waiting_for_file(" + num + ")'>" + js_translate('Send') + "</button></div>";



      var download_thumbnail_link = output[i].download_thumbnail_link;
      var thumbnail_file_link = output[i].thumbnail_file_link;

      var html = `<div class='container-fluid'><table class='table table-bordered'>
                            <thead>
                                <th>` + js_translate('Options') + `</th>
                                <th>` + js_translate('Processed File') + `</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style='width:50%'><center>` + tablo_html2 + `</center></td>

                                    <td style='width:50%'><center>`;
      if (download_thumbnail_link) {
        html += "<img  style='max-width:500px;max-height:500px' src='" + download_thumbnail_link + "?id=" + Math.random() + "' />";
      }




      html += `</center></td>
                                </tr>
                            </tbody>
                        </table></div>`;
      if (customer_note === null) {

      } else

      {
        html += '<div class="panel panel-danger">';
        html += '<div class="panel-heading">' +  js_translate(`Customer Note`) + '</div>';
        html += '<div class="panel-body">' + customer_note + '</div>';
        html += '</div>';
      }



      document.getElementById("td_" + num).innerHTML = html;
    }

  }
  get_status_count();

}




function file_can_be_printed(num) {

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "setfilewillbeprinted",
      qu: num
    },
    function(data, status) {
      //var obj = JSON.parse(data);
      boot_alert(js_translate('info'), js_translate('File status changed'));
      get_checkforfile_data();
      get_status_count();




    });

  get_status_count();

}


function send_file_to_waiting_for_file(num) {
  if (document.getElementById("textarea_" + num)) {
    var message = document.getElementById("textarea_" + num).value;

    var lnk = location.protocol + "//" + window.location.hostname + "/";

    jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "setsomeproblem",
        qu: num,
        me: message

      },
      function(data, status) {

        boot_alert(js_translate('Attention'), js_translate('File status has been changed'));

        get_checkforfile_data();
        get_status_count();
      });
  } else {
    alert(js_translate('Pls click show details and write that what wrong is'));

  }

  get_status_count();

}

function show_error_message(obj) {
  var element = obj.parentElement.getElementsByTagName("textarea")[0];
  element.style.display = "block";


}



function parse_output2(quote_id, num) {
  var yasakli_alan = new Array();
  yasakli_alan.push("Calculate");
  yasakli_alan.push("leverdatum");
  yasakli_alan.push("Klittenband (zelfklevend) met haken - wit - 25mm - rol 25m");
  yasakli_alan.push("Productiedagen");
  yasakli_alan.push("Aantal orgineel");
  yasakli_alan.push("Klittenband (zelfklevend) met lussen - wit - 25mm - rol 25m");
  yasakli_alan.push("Klittenband (zelfklevend) met haken - wit - 50mm - rol 25m (acs)");
  yasakli_alan.push("Klittenband (zelfklevend) met lussen - wit - 50mm - rol 25m");
  yasakli_alan.push("Tiewraps geel - set van 20 stuks");
  yasakli_alan.push("Tiewrap groen - set van 20 stuks");
  yasakli_alan.push("Tiewrap rood - set van 20 stuks");
  yasakli_alan.push("Tiewrap blauw - set van 20 stuks");
  yasakli_alan.push("Tiewrap wit - set van 20 stuks");
  yasakli_alan.push("Tiewrap zwart - set van 20 stuks");
  yasakli_alan.push("Stormfix spanner");
  yasakli_alan.push("Zwanenhals-rekker");
  yasakli_alan.push("Rubberring + S-haak");
  yasakli_alan.push("Spanner met Spinhaak");
  yasakli_alan.push("uit standaard formaten of voer zelf je formaat in (B x H cm)");
  yasakli_alan.push("Formaat");
  yasakli_alan.push("Options");
  yasakli_alan.push("go on");
  yasakli_alan.push("Breedte");
  yasakli_alan.push("Hoogte");

  var incrementid = "";
  var billing_name = "";
  var shipping_name = "";
  var breedte = "";
  var hoogte = "";
  var aantal = "";
  var materiaal = "";
  var created_at = "";
  var leverdatum = "";
  var Productiedagen = "";

  var tablo_html = "";
  var tablo_html2 = "";
  if (output.length > 0) {
    var html = "<div class='container' style='float:left;width:30%'>";
    tablo_html = "<table class='table table-bordered'><thead><th>Label</th><th></th><th>Value</th></thead><tbody>";
    var file_link = "";
    for (var i = 0; i < output.length; i++) {
      var file_id = output[i].file_id;

      if (file_id == num) {

        incrementid = output[i].increment_id;
        billing_name = output[i].billing_name;
        shipping_name = output[i].shipping_name;

        breedte = output[i].Breedte;
        hoogte = output[i].Hoogte;
        aantal = output[i].Oplage;
        materiaal = output[i].Materiaal;
        created_at = output[i].created_at;
        leverdatum = output[i].leverdatum;
        Productiedagen = output[i].Productiedagen;



        file_link = output[i].download_file_link;
        var options = output[i].Options;
        for (var j = 0; j < options.length; j++) {
          var opt_label = options[j].label.trim();
          var opt_value = options[j].value;

          if (yasakli_alan.indexOf(opt_label) == -1) {
            if (opt_value !== '0') {
              tablo_html2 += "<tr><td>" + opt_label + "</td><td>:</td><td>" + opt_value + "</td></tr>";
            }

          }



        }
      }

    }
    tablo_html = tablo_html + tablo_html2 + "</tbody></table>";

    html = html + tablo_html + "</div>";
    html += "<div style='float:left;width:30%;margin-left:1%'><center><a href='" + file_link + "' style='line-height' download>" + js_translate('Download File') + "</a></center></div>";

    //document.getElementById("td_" + num).innerHTML = html + print_bone + `<button class="btn btn-success" onclick="printDiv('print_bone')">` + js_translate('Print Werkbona') + `</button>`;

    html += "<hr style='clear:both'><button class='btn btn-danger' onclick='print_picklist_tek(" + quote_id + ")'>" + js_translate('Print Picklist') + "</button>&nbsp;&nbsp;<button class='btn btn-danger' onclick='set_as_printed_tek(" + quote_id + ")'>" + js_translate('Set as Printed') + "</button>";



    document.getElementById("td_" + num).innerHTML = html;
  }

}



function get_other_quotes(quote_id) {

  var inc_id = "";
  alert(quote_id);

  alert(output.length);

  for (var i = 0; i < output.length; i++) {
    var quoteid = output[i].quote_id;
    var increment_id = output[i].increment_id;
    if (quote_id == quoteid) {
      inc_id = increment_id;
      inc_id = inc_id.split("_")[0];
    }
  }

  var quotes = new Array();
  for (var j = 0; j < output.length; j++) {
    var increment_id = output[j].increment_id;
    increment_id = increment_id.split("_")[0];

    if (increment_id == inc_id) {
      quotes.push(output[j].quote_id);
    }
  }

  return quotes;

}

function print_picklist_tek(quote_id) {
  var table = document.getElementById("dtPrint");
  document.getElementById("div_printable_area").innerHTML = "";


  var quotes = get_other_quotes(quote_id);
  var html = "";

  for (var i = 0; i < quotes.length; i++) {

    html += get_print_print_data2(quotes[i], 0);
  }

  document.getElementById("div_printable_area").innerHTML = html;

  var mywindow = window.open();
  var is_chrome = Boolean(mywindow.chrome);
  mywindow.document.write(html);
  mywindow.document.close();

  if (is_chrome) {
    mywindow.onload = function() { // wait until all resources loaded
      mywindow.focus(); // necessary for IE >= 10
      mywindow.print(); // change window to mywindow
      mywindow.close(); // change window to mywindow
    };
  } else {
    mywindow.document.close(); // necessary for IE >= 10
    mywindow.focus(); // necessary for IE >= 10
    mywindow.print();
    mywindow.close();
  }

  /*newWin= window.open("");
  newWin.document.write(html);
  newWin.print();
  newWin.close();*/

  get_status_count();
}

function set_as_printed_tek(quote_id) {
  set_printed_remote(quote_id);
  get_print_data();
  get_status_count();

}



function printDiv(divName) {

  var printContents = document.getElementById(divName).innerHTML;
  var originalContents = document.body.innerHTML;

  document.body.innerHTML = printContents;


  window.print();

  document.body.innerHTML = originalContents;
}

function printDiv2(divName) {

  w = window.open();
  w.document.write(jQuery('#' + divName).html());
  w.print();
  w.close();

}

function fill_quote_detail(tr_id, td_id) {
  var tr_el = document.getElementById(tr_id).getElementsByTagName("td").item(13).getElementsByTagName("a").item(0).href;

  var tr_el_html = "<img src='" + tr_el + "' style='max-width:400px;max-height:400px' />&nbsp;&nbsp;<a href='" + tr_el + "' download>" + js_translate('Click to download') + "</a>";
  document.getElementById(td_id).innerHTML = tr_el_html;

  get_status_count();

}



function execute(obj) {
  var element = obj.parentElement.getElementsByTagName("select")[0];
  var val = element.value;

  if (val == 1) {
    set_processed_file_uploaded();
  }
  if (val == 2) {
    set_printed();
  }
  if (val == 3) {
    set_fileisnotgood();
  }
  if (val == 4) {
    set_sendtowaitingforfile();
  }
  if (val == 5) {
    set_confection();
  }

  if (val == 7) {
    set_sendtopackaging();
  }
  if (val == 8) {
    set_packagingfinished();
  }
  if (val == 10) {
    set_file_will_be_printed();
  }
  if (val == 11) {
    set_someproblem();
  }
  if (val == 12) {
    print_picklist();
  }
  if (val == 13) {
    print_packagebona();
  }
  if (val == 20) {
    sendtowaitingforfile();
  }
  if (val == 21) {
    sendtowewilldesign();
  }
  if (val == 30) {
    sendtocustomerdidntupload();
  }
  if (val == 31) {
    set_as_delivered();
  }
  if (val == 41) {
    set_as_completed();
  }

  get_status_count();
}



function sendtocustomerdidntupload() {
  var numberOfChecked = jQuery('input:checkbox:checked').length;
  var secililer = secili_wewilldesign();

  if (numberOfChecked == 0) {
    alert("You havent selected anything");
  } else {
    for (var i = 0; i < secililer.length; i++) {
      var secili = secililer[i];
      var lnk = location.protocol + "//" + window.location.hostname + "/";

      var link = lnk + "code/productionprocess/getdat.php";
      jQuery.post(link, {
		  m: "sendtocustomerdidntupload2",
          qu: secili
        },
        function(data, status) {
          boot_alert(js_translate('info'), js_translate('File status changed'));
        });

    }

    get_wewilldesign_data();
  }

}


function boot_alert(word1, word2) {
  var msg = `<div class="alert alert-danger" role="alert">
            <strong>` + word1 + `!</strong> ` + word2 + `</div>`;
  document.getElementById("div_error").innerHTML = msg;;
}


function print_packagebona() {
  var table = document.getElementById("dtPackaging");
  var checks = table.getElementsByTagName("input");
  var html = "";
  var no_html = "";

  document.getElementById("div_printable_area").innerHTML = "";

  var l = 0;
  var printable_order = new Array();

  var numberOfChecked = jQuery('input:checkbox:checked').length;

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");

      var order_id = get_order_id_by_quote_id(chk_id);
      if (printable_order.indexOf(order_id) == -1) {
        printable_order.push(order_id);

      }
    }
  }
  if (numberOfChecked == 0) {


    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {

    for (var m = 0; m < printable_order.length; m++) {

      var print_order_id = printable_order[m];

      for (var n = 0; n < output.length; n++) {
        var o_id = output[n].increment_id;
        o_id = o_id.split("_")[0];




        if (print_order_id == o_id) {

          if (printable_order.indexOf(o_id) !== -1) {

            var html_text = `<h2>` + js_translate('Package Contents for #') + o_id + `</h2>`;
            if (html.indexOf(html_text) == -1) {
              html += `<h2>` + js_translate('Package Contents for #') + o_id + `</h2><br>`;

            }
          }


          var shipping_name = output[n].shipping_name;
          var product_name = output[n].name;
          var breedte = output[n].Breedte;
          var hoogte = output[n].Hoogte;
          var materiaal = output[n].Materiaal;
          var oplage = output[n].Oplage;
          var options = output[n].Options;
          var leverdatum = output[n].leverdatum;
          var Option_ext = output[n].Option_ext;
          var increment_ids = output[n].increment_ids;
          increment_ids = increment_ids.split(",");

          var inc_id = output[n].increment_id;


          var html2 = `<table class='table table-bordered'>
                                    <tbody>
                                    <tr>
                                            <td>` + js_translate('Package') + `</td>
                                            <td>:</td>
                                            <td>#` + inc_id + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Shipping Name') + `</td>
                                            <td>:</td>
                                            <td>` + shipping_name + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Product Name') + `</td>
                                            <td>:</td>
                                            <td>` + product_name + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Breedte') + `</td>
                                            <td>:</td>
                                            <td>` + breedte + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Hoogte') + `</td>
                                            <td>:</td>
                                            <td>` + hoogte + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Materiaal') + `</td>
                                            <td>:</td>
                                            <td>` + materiaal + `</td>
                                        </tr>
                                        <tr>
                                            <td>` + js_translate('Oplage') + `</td>
                                            <td>:</td>
                                            <td>` + oplage + `</td>
                                        </tr>

                                        <tr>
                                            <td>` + js_translate('leverdatum') + `</td>
                                            <td>:</td>
                                            <td>` + leverdatum + `</td>
                                        </tr>

                                    </tbody>                                
                                </table>`;

          var accessories = "<h4>" + js_translate('Accessories') + "</h4><table class='table table-bordered'><tbody>";



          if (Option_ext == 0) {
            for (var o = 0; o < options.length; o++) {
              var opt_label = options[o]["label"];
              var opt_value = options[o]["value"];
              if (forbidden_opts.indexOf(opt_label) == -1) {
                if (opt_value !== '0') {
                  accessories += "<tr><td>" + opt_label + "</td><td>:</td><td>" + opt_value + "</td></tr>";
                }

              }
            }
          }
          if (Option_ext == 1) {
            var option_arr = options_arr(options);

            for (var o = 0; o < options.length; o++) {
              var opt_label = options[o]["label"];
              var opt_value = options[o]["value"];
              var option_id = options[o]["option_id"];

              if (option_arr.indexOf(option_id) !== -1) {
                if (opt_value !== '0') {
                  accessories += "<tr><td>" + opt_label + "</td><td>:</td><td>" + opt_value + "</td></tr>";
                }
              }
            }
          }


          accessories += "</tbody></table><hr>";
          html += html2 + accessories;



          for (var p = 0; p < increment_ids.length; p++) {
            var a = increment_ids[p];
            var dtPackaginghtml = document.getElementById("dtPackaging").innerHTML;
            if (dtPackaginghtml.indexOf(a) == -1 && html.indexOf(a) == -1) {
              html += "<h5 style='background-color:red'>#" + a + js_translate('BACKORDER') + "</h5>";
            }
          }


        }
      }
    }
  }



  if (numberOfChecked > 0) {




    document.getElementById("div_printable_area").innerHTML = html;
    newWin = window.open("");
    newWin.document.write(html);
    newWin.print();
    newWin.close();
  }



}




function options_arr(options) {
  var res;
  for (var o = 0; o < options.length; o++) {
    var opt_label = options[o]["label"];
    var opt_value = options[o]["value"];

    if (opt_label == 'Options') {
      res = opt_value.split(",");
    }

  }
  return res;
}


function get_order_id_by_quote_id(qu_id) {
  var res = "";
  for (var i = 0; i < output.length; i++) {
    var quote_id = output[i].quote_id;
    if (qu_id == quote_id) {
      var order_id = output[i].increment_id;
      order_id = order_id.split("_")[0];
      res = order_id;
    }
  }
  return res;
}

function set_as_completed() {
  var table = document.getElementById("dtDeliveredtologistic");
  var checks = table.getElementsByTagName("input");

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");

      var lnk = location.protocol + "//" + window.location.hostname + "/";

      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "setcompleted",
          qu: chk_id

        },
        function(data, status) {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        });
    }
  }
  get_deliveredtologistic_data();
  get_status_count();
}


function print_picklist() {
  var table = document.getElementById("dtPrint");
  var checks = table.getElementsByTagName("input");
  var html = "";
  document.getElementById("div_printable_area").innerHTML = "";

  var l = 0;
  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");

      html += get_print_print_data(chk_id, l);
      l++;

    }

  }

  document.getElementById("div_printable_area").innerHTML = html;

  newWin = window.open("");
  newWin.document.write(html);
  newWin.print();
  newWin.close();

}



function get_package_package_data(quote_id, order) {
  var output2;


  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    if (qu_id == quote_id) {
      output2 = output[i];
    }
  }




  var file_name = output2.file_name;
  if (file_name) {

  }


  var html = "<h3>" + js_translate('Package Content for #') + file_name + "<h3>";


  return html;


}



function get_print_print_data(quote_id, order) {

  var output2;

  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    if (qu_id == quote_id) {
      output2 = output[i];
    }
  }
  var incrementid = output2.increment_id;
  var billing_name = output2.billing_name;
  var shipping_name = output2.shipping_name;
  var created_at = output2.created_at;
  var leverdatum = output2.leverdatum;
  var Afleveringsdatum = output2.afleverdatum;
  var Productiedagen = output2.Productiedagen;
  var breedte = output2.Breedte;
  var hoogte = output2.Hoogte;
  var materiaal = output2.Materiaal;
  var Oplage = output2.Oplage;
  var Options = output2.Options;
  var thumbnail_link = output2.download_thumbnail_link;

  var tablo_html2 = "<table border='1' cellspacing='5' class='table table-bordered' style='border-collapse: collapse;width:48%;float:right;height:210px'><tbody>";

  for (var j = 0; j < Options.length; j++) {
    var label = Options[j].label;
    var value = Options[j].value;

    if (yasakli_alan.indexOf(label) == -1) {
      tablo_html2 += "<tr><td>" + label + "</td><td>:</td><td>" + value + "</td></tr>";
    }

  }
  tablo_html2 += "<tbody></table>";




  var print_bone = `<div id="div_print_` + order + `">
                            <table width="100%" style="background-color:white">
                                <tr>   
                                    <td style='width:33%'></td>
                                    <td style='width:33%'><a>` + js_translate('Werkbona') + `</a></td>
                                    <td style='width:33%'>` + js_translate('Order') + `:&nbsp;&nbsp;&nbsp;` + incrementid + `</td>
                                </tr>
                            </table>
                        <div style='clear:both'></div>                       

                        <div style='width:95%;
                                    margin-left:2.5%;
                                    margin-right:2.5%;
                                    border:1px solid black;
                                    margin-top:10px;
                                    margin-bottom:10px;
                                    min-height:50px;
                                    padding:10px;'>
                               <div style='width:50%;float:left'>
                               <a>` + js_translate('Factuuradres') + `</a>
                               <br>
                               ` + billing_name + `
                               </div>
                               <div style='width:50%;float:left'>
                               <a>` + js_translate('Afleveradres') + `</a>
                               <br>
                               
                               ` + shipping_name + `
                               </div> 
                        </div>
                        
                        <div style='width:95%;
                                    margin-left:2.5%;
                                    margin-right:2.5%;
                                    border:1px solid black;
                                    margin-top:10px;
                                    margin-bottom:10px;
                                    min-height:50px;
                                    padding:10px;'>
                            <table style='width:100%'>
                                <tr>
                                    <td>
                                        <a>` + js_translate('Order Ontvangsdatum') + `</a>
                                        <br>
                                        <b>` + created_at + `</b>
                                    </td>
                                    <td>
                                        <a>` + js_translate('Datum Verzending') + `</a>
                                        <br>
                                        <b>` + leverdatum + `</b>
                                    </td>
                                    <td>
                                        <a>` + js_translate('Afleveringsdatum') + `</a>
                                        <br>
                                        <b>` + Afleveringsdatum + `</b>
                                    </td>
                                    <td>
                                        <a>` + js_translate('Productie Dagen') + `</a>
                                        <br>
                                        <b>` + Productiedagen + `</b>
                                    </td>
                                </tr>
                            </table>           
                        </div>
                        <div style='width:95%;
                                    margin-left:2.5%;
                                    margin-right:2.5%;
                                    border:1px solid black;
                                    margin-top:10px;
                                    margin-bottom:10px;
                                    height:230px;
                                    padding:10px;'>
                            <table border='1' cellspacing='5' class='table table-bordered' style='border-collapse: collapse;width:48%;float:left;height:210px'>
                            <tr>
                                <td>` + js_translate('Breedte') + `</td>
                                <td>x</td>
                                <td>` + js_translate('Hoogte') + `</td>
                            </tr>
                            <tr>
                                <td>` + breedte + `</td>
                                <td></td>
                                <td>` + hoogte + `</td>
                            </tr>
                            <tr>
                                <td>` + js_translate('Materiaal') + `</td>
                                <td>:</td>
                                <td>` + materiaal + `</td>
                            </tr>
                            <tr>
                                <td>` + js_translate('Oplage') + `</td>
                                <td>:</td>
                                <td>` + Oplage + `</td>
                            </tr>
                            </table>
                            ` + tablo_html2 + `
            </div>
            <div style='width:95%;
                                    margin-left:2.5%;
                                    margin-right:2.5%;
                                    border:1px solid black;
                                    margin-top:10px;
                                    margin-bottom:10px;
                                    min-height:50px;
                                    padding:10px;
                                    height:100px'>
                            <a>` + js_translate('Order Note') + `</a></div>
                            <div style='width:95%;
                                    margin-left:2.5%;
                                    margin-right:2.5%;
                                    border:1px solid black;
                                    margin-top:10px;
                                    margin-bottom:10px;
                                    min-height:50px;
                                    padding:10px;
                                    height:400px'>
                            <center>`;
  if (thumbnail_link.length > 0) {
    print_bone += `<img src='` + thumbnail_link + `' style='max-width:1000px;max-height:380px' />`;
  }

  print_bone += `</center>
                            </div></div>`;
  return print_bone;

}



function inArray(needle, haystack) {
  var length = haystack.length;
  for (var i = 0; i < length; i++) {
    if (haystack[i] == needle) return true;
  }
  return false;
}


function get_print_print_data2(quote_id, order) {
  var output2;



  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    if (qu_id == quote_id) {
      output2 = output[i];



    }
  }



  var incrementid = output2.increment_id;
  var file_name = incrementid.split("/")[0] + ".pdf";

  var created_at = output2.created_at;
  var leverdatum = output2.leverdatum;
  var Afleveringsdatum = output2.afleverdatum;
  var Productiedagen = output2.Productiedagen;
  var breedte = output2.Breedte;
  var hoogte = output2.Hoogte;
  var formaat = output2.Formaat;
  var materiaal = output2.Materiaal;
  var Oplage = output2.Oplage;
  var Options = output2.Options;
  var shipping_method = output2.shipping_method;

  var secili = new Array();
  for (var m = 0; m < Options.length; m++) {
    var label = Options[m].label;
    if (label == "Options") {
      secili = Options[m].value.split(",");
    }
  }




  var date2 = "";

  if (shipping_method == 'flatrate_flatrate') {
    shipping_method = 'Pick Up';
    date2 = leverdatum;
  } else {
    shipping_method = 'Verzenddatum';
    date2 = leverdatum;
  }

  var product_area_1 = "";
  var product_area_2 = "";

  var extra_alan_1 = "";
  var extra_alan_2 = "";
  var extra_alan_3 = "";


  var k = 0;
  var l = 0;

  for (var j = 0; j < Options.length; j++) {
    var label = Options[j].label;
    var value = Options[j].value;
    // afwerking_alan
    var option_id = Options[j].option_id;




    //var label2 = label.toLowerCase();
    var label2 = label.toUpperCase();

    if (afwerking_alan.indexOf(label2) !== -1) {

      if (value !== '0') {
        k = k + 1;

        if (k <= 8) {
          product_area_1 += "<a style='width:100%;display:block;font-size:11px;line-height:18px'>" + label + " : " + value + "</a>";

        }
        if (k > 8) {
          product_area_2 += "<a style='width:100%;display:block;;font-size:11px;line-height:18px'>" + label + " : " + value + "</a>";
        }
      }


    }


    if (inArray(option_id, secili)) {
      if (aksesuar_alan.indexOf(label) !== -1) {
        l = l + 1;

        if (l <= 3) {
          extra_alan_1 += "<a style='width:100%;display:block'>" + label + " : " + value + "</a>";
        }
        if (l > 3 && l < 6) {
          extra_alan_2 += "<a style='width:100%;display:block'>" + label + " : " + value + "</a>";
        }
        if (l > 6) {
          extra_alan_3 += "<a style='width:100%;display:block'>" + label + " : " + value + "</a>";
        }


      }
    }


  }




  var thumbnail_link = output2.download_thumbnail_link;

  var customer_company = output2.customer_company;
  var billing_name = output2.billing_name;
  var customer_email = output2.customer_email;
  var customer_name = output2.customer_name;
  var customer_telephone = output2.customer_telephone;
  var billing_address = output2.billing_address;
  var billing_city = output2.billing_city;
  var billing_country = output2.billing_country;
  var billing_postcode = output2.billing_postcode;

  var shipping_company = output2.shipping_company;
  var shipping_customername = output2.shipping_customername;
  var shipping_name = output2.shipping_name;
  var shipping_address = output2.shipping_address;
  var shipping_city = output2.shipping_city;
  var shipping_telephone = output2.shipping_telephone;
  var shipping_country = output2.shipping_country;
  var shipping_postcode = output2.shipping_postcode;

  var customer_details = "<center>" + customer_company + "</center>";
  customer_details += "<center>" + customer_name + "</center>";
  customer_details += "<center>" + billing_address + "</center>";
  customer_details += "<center>" + billing_postcode + " " + billing_city + " " + billing_country + "</center>";
  customer_details += "<center>" + customer_telephone + "</center>";
  customer_details += "<center>" + customer_email + "</center>";

  var delivery_details = "<center>" + shipping_company + "</center>";
  delivery_details += "<center>" + shipping_customername + "</center>";
  delivery_details += "<center>" + shipping_address + "</center>";
  delivery_details += "<center>" + shipping_postcode + " " + shipping_city + " " + shipping_country + "</center>";
  delivery_details += "<center>" + shipping_telephone + "</center>";

  var ref_no = output2.ref_no;
  if (ref_no == null) {
    ref_no = '';
  }
  var ref_no2 = output2.ref_no2;



  var name = output2.name;
  var customer_note = output2.customer_note;
  if (customer_note == null) {
    customer_note = '';
  }


  var tablo_html2 = "<table border='1' cellspacing='5' class='table table-bordered' style='border-collapse: collapse;width:48%;float:right;height:210px'><tbody>";

  for (var j = 0; j < Options.length; j++) {
    var label = Options[j].label;
    var value = Options[j].value;

    if (yasakli_alan.indexOf(label) == -1) {
      tablo_html2 += "<tr><td>" + label + "</td><td>:</td><td>" + value + "</td></tr>";
    }

  }
  tablo_html2 += "<tbody></table>";

  var size_str = `<a>` + js_translate('Width') + ` : ` + breedte + `cm</a>
                      <br>
                     <a>` + js_translate('Height') + ` : ` + hoogte + `cm</a>`;

  var format_bol = formaat.split("x");
  if (format_bol.length >= 3) {
    size_str = `<a>` + js_translate('Formaat') + ` : ` + formaat + `</a>`;
  }


  var print_bone = `<div style="width:100%">
                        <center style="margin-top:10px"><h1><strong>` + incrementid + `</strong></h1></center>
                        <div style="width:100%;height:150px;margin-top:-55px;margin-bottom:30px">
                            <div style="width:28.5%;margin-left:4%;margin-right:2.87%;float:left">
                                <div style="width:100%;height:30px;"><center><h2>` + js_translate('Customer Details') + `</h2></center></div>
                                <div style="width:100%;height:110px;border:1px solid black;border-radius:29px">
                                    <div style="line-height:18px;font-size:12px;font-weight:bold">
                                    ` + customer_details + `
                                    </div>
                                </div>
                            </div>
    
                            <div style="width:24.4%;margin-right:2%;float:left">
                                <div style="width:100%;height:30px"><center><h2></h2></center></div>
                                <div style="width: 100%;height: 110px;border: 1px solid black;border-radius: 29px">
                                    <div style="line-height:25px;font-size:15px;font-weight:bold;margin-top:20px">
    <center style="font-size:20px">` + shipping_method + `</center>
                                        <br>
                                        <center>` + date2 + `</center>
                                    </div>
                                </div>
                            </div>
    
    
                            <div style="width: 30.6%;float:left;margin-left: 0.84%;">
                                <div style="width:100%;height:30px"><center><h2>` + js_translate('Delivery Details') + `</h2></center></div>
                                <div style="width:100%;height: 110px;border:1px solid black;border-radius: 28px;">
                                    <div style="line-height:20px;font-size:12px;margin:10px;font-weight:bold">
                                        ` + delivery_details + `
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div style="width: 89.2%;height: 43px;border:1px solid black;margin-left: 4%;margin-top: 5px;border-radius: 50px;line-height:43px;font-size:15px">
                            <div style="float:left;margin-left:30px"><a>` + js_translate('Referance No') + ` : ` + ref_no2 + `</a></div>
                            <div style="position:absolute;float:left;left:350px"><a>` + js_translate('Production Day') + ` : ` + Productiedagen + `</a></div>  
                            <div style="float:right;margin-right:30px"><a>` + js_translate('File Name') + ` : ` + file_name + ` </a></div>
                        </div>
    
                        <div style="width:89.2%;height: 325px;margin-top: 16px;margin-left: 4%;">
                            <div style="width: 32.7%;height: 325px;float:left">
                                <div style="width:100%;height:103px;border:1px solid black;border-radius:29px">
                                    <div style="margin-top:5px;margin-left:30px;line-height:25px;font-size:12px">`;

  print_bone += size_str;
  print_bone += `<br>
                                        <a>` + js_translate('Material') + ` : ` + materiaal + `</a>
                                        <br>
                                        <a>` + js_translate('Quantity') + ` : ` + Oplage + `</a>
                                    </div>
                                </div>
    
                                <div style="width: 100%;height: 200px;border: 1px solid black;border-radius: 29px;margin-top: 19px;">
                                    <div style="margin-left:30px;margin-top:20px;font-size:15px"><a>` + js_translate('Order Note') + ` : ` + customer_note + `</a></div>
                                </div>
                            </div>
                        <div style="width: 64.02%;height: 325px;border:1px solid black;float:left;margin-left: 20px;border-radius:29px">
                            <div style="font-size:16px;font-weight:bold;margin-top:10px"><center>` + name + `</center><br></div>
                              
                          <div style="width:100%;height:250px">
                              <div style="width:49.5%;height:250px;border-right:1px solid black;font-size:12px;float:left">
                                  <div style="margin:10px;line-height:25px">
                                     ` + product_area_1 + `
                                  </div>
                              </div>

                              <div style="margin:0.25%;width:49.5%;height:250px;font-size:12px;float:left">
                                  <div style="margin:10px;line-height:25px">
                                  ` + product_area_2 + `
                                  </div>
                              </div>
                            </div>
    
                        </div>
                    </div>
                <div style="width:89.2%;height: 120px;margin-left: 4%;margin-top: 20px;border-radius: 29px;">
                    <div style="width: 86.4%;height:120px;border:1px solid black;float:left;border-radius: 29px;">
                        <center style="font-size:14px;font-weight:bold;line-height:30px;height:30px">` + js_translate('Accessories') + `</center>
                        <div style="width:33.3%;border-right:1px solid black;height:70px;float:left;font-size:11px;padding-left:30px"> ` + extra_alan_1 + `</div>
                        <div style="width:33.3%;border-right:1px solid black;height:70px;float:left;font-size:11px"> ` + extra_alan_2 + `</div>
                        <div style="width:33.3%;height:70px;float:left;font-size:11px"> ` + extra_alan_3 + `</div>
                    </div>
                    <div style="width: 11.0%;height: 120px;border:1px solid black;float:left;margin-left: 10px;border-radius: 29px;">
                        <center>` + js_translate('Print.') + `</center>
                        <center style="margin:5px"><div style="width:25px;height:25px;border:1px solid black"></div></center>
                        <center>` + js_translate('Afwerking.') + `</center>
                        <center style="margin:5px"><div style="width:25px;height:25px;border:1px solid black"></div></center>
                    </div>
                </div>
                <div style="width:89.2%;height: 345px;margin-left: 4%;margin-top: 20px;border-radius: 29px;border:1px solid black">
    <a style='font-size:15px;margin-top:5px;margin-left:25px'>Ref : ` + ref_no + ` </a>
    <center><img src='` + thumbnail_link + `?id=` + Math.random() + `' style='max-height:260px;max-width:87%;margin-top:35px' /></center>
    </div>
            </div>`;
  return print_bone;
}



function secili_wewilldesign() {
  var sec = new Array();
  var table = document.getElementById("dtWewilldesign");
  var checks = table.getElementsByTagName("input");


  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");
      sec.push(chk_id);
    }
  }
  return sec;
}


function secili_customer_didntupload() {
  var sec = new Array();
  var table = document.getElementById("dtCustomerdidntupload");
  var checks = table.getElementsByTagName("input");


  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");
      sec.push(chk_id);
    }
  }
  return sec;
}


function sendtowewilldesign() {
  var numberOfChecked = jQuery('input:checkbox:checked').length;
  var secililer = secili_customer_didntupload();
  for (var j = 0; j < secililer.length; j++) {
    var secili_el = secililer[j];
    var lnk = location.protocol + "//" + window.location.hostname + "/";

    jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "sendtowewilldesign",
        qu: secili_el

      },
      function(data, status) {

        var obj = JSON.parse(data);
        if (obj.status == 'ok') {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        } else {
          alert(js_translate('You havent uploaded file for') + secili_el + " . " + js_translate('So you cant change status of this file'));
        }

      });

  }

  if (numberOfChecked > 0) {
    get_customer_didnt_upload_data();
  }


}

function sendtowaitingforfile() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var customer_didnt_upload_link = lnk + "productionprocess/index/customerdidntupload";


  var table_data = "";
  var say = 0;
  var secili = 0;

  var obje;


  var numberOfChecked = jQuery('input:checkbox:checked').length;
  var secililer = secili_customer_didntupload();

  if (numberOfChecked == 0) {
    alert(js_translate('You havent selected anything'));
  } else {
    for (var j = 0; j < secililer.length; j++) {
      var secili_el = secililer[j];
      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "sendtowaitingforfile",
          qu: secili_el

        },
        function(data, status) {

          var obj = JSON.parse(data);
          if (obj.status == 'ok') {
            boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
          } else {
            alert(js_translate('You havent uploaded file for') + secili_el + " . " + js_translate('So you cant change status of this file'));
          }

        });




    }
    get_customer_didnt_upload_data();
  }




}

function set_packagingfinished() {
  var table = document.getElementById("dtPackaging");
  var checks = table.getElementsByTagName("input");

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");

      var lnk = location.protocol + "//" + window.location.hostname + "/";
      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "setpackagingfinished",
          qu: chk_id

        },
        function(data, status) {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        });
    }
  }
  get_packaging_data();
}



function set_as_delivered() {

}


function set_sendtopackaging() {
  var table = document.getElementById("dtConfection");
  var checks = table.getElementsByTagName("input");

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");

      var lnk = location.protocol + "//" + window.location.hostname + "/";
      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "setpackaging",
          qu: chk_id

        },
        function(data, status) {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        });
    }
  }
  get_confection_data();
}


function printHTML(divName) {
  var pdf = new jsPDF('p', 'pt', 'letter')

    // source can be HTML-formatted string, or a reference
    // to an actual DOM element from which the text will be scraped.
    ,
    source = jQuery('#' + divName)[0]

    // we support special element handlers. Register them with jQuery-style 
    // ID selector for either ID or node name. ("#iAmID", "div", "span" etc.)
    // There is no support for any other type of selectors 
    // (class, of compound) at this time.
    ,
    specialElementHandlers = {
      // element with id of "bypass" - jQuery style selector
      '#bypassme': function(element, renderer) {
        // true = "handled elsewhere, bypass text extraction"
        return true
      },
      '.hide': function(element, renderer) {
        // true = "handled elsewhere, bypass text extraction"
        return true
      }
    }

  margins = {
    top: 5,
    bottom: 5,
    left: 5,
    width: 722
  };
  // all coords and widths are in jsPDF instance's declared units
  // 'inches' in this case
  pdf.fromHTML(
    source // HTML string or DOM elem ref.
    , margins.left // x coord
    , margins.top // y coord
    , {
      'width': margins.width // max width of content on PDF
        ,
      'elementHandlers': specialElementHandlers
    },
    function(dispose) {
      // dispose: object with X, Y of the last line add to the PDF 
      //          this allow the insertion of new lines after html
      pdf.save('Test.pdf');
    },
    margins
  )
}


function send_message(num) {
  var quote_id = num;
  var message = document.getElementById("form_message").value;

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + "code/productionprocess/getdat.php";

  jQuery.post(link, {
	  m: sendmessage,
      qu: quote_id,
      me: message
    },
    function(data, status) {

      var obj = JSON.parse(data);
      var message = obj.message;
      document.getElementById("div_mail_snc").innerHTML = message;
    });




}



function fill_fileisnotgood(tdid, num2) {
  var customer_data = "";
  var mail_send_time = "";
  for (var i = 0; i < output.length; i++) {
    var quote_id = output[i].quote_id;

    var id = output[i].id;
    if (quote_id == num2) {
      customer_data = output[i].customer_data;
      mail_send_time = output[i].mail_send_time;
    }
  }


  var html = `<div style="float: left;
    width: calc(30% - 20px);
    border: 1px solid #ddd;
    padding: 10px;
    margin: 5px;
    background-color: white;
    border-radius: 5px;">` + customer_data + `</div>`;

  var mail_send_str = "";


  if (mail_send_time) {
    mail_send_str = js_translate('Mail sended successfully on') + " " + mail_send_time;
  }


  html += `<div class="form-group" style="float:left;width:70%">
                                    <label for="form_message">Message *</label>
                                    <textarea id="form_message" name="message" class="form-control" placeholder="` + js_translate('Message for me *') + `" rows="4" required="required" data-error="` + js_translate('Please, leave us a message.') + `"></textarea>
                                    <div class="help-block with-errors"></div>
                                  <div style="float:left;" id="div_mail_snc">` + mail_send_str + `</div> <button style="float:right" class="btn btn-success" onclick="send_message('` + num2 + `')" >` + js_translate('Send message') + `</button>
                                </div>`;
  document.getElementById(tdid).innerHTML = html;


}



function set_printed_remote(quote_id) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + 'code/productionprocess/getdat.php';
//m:
  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      //document.getElementById("demo").innerHTML = this.responseText;
    }
  };
  xhttp.open("POST", link, true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("m="+ setprinted +"&id=" + quote_id);


}


function set_fileisnotgood() {
  var table = document.getElementById("dtWaitingforfile");
  var checks = table.getElementsByTagName("input");

  var numberOfChecked = jQuery('input:checkbox:checked').length;


  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");


      var file_res = get_file_link(chk_id);

      if (file_res == true) {
        var lnk = location.protocol + "//" + window.location.hostname + "/";
        jQuery.post(lnk + "code/productionprocess/getdat.php", {
			m: "setfileisnotgood",
            qu: chk_id

          },
          function(data, status) {

            boot_alert(js_translate('Attention'), js_translate('File has been setted as quality is not good enough'));
          });
      } else {
        alert(js_translate(`Customer hasn't uploaded file for`) + ` ` + chk_id + js_translate(`So You can't change status of this file `));
      }


    }

  }
  if (numberOfChecked == 0) {
    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {

    get_waiting_for_file_data();

  }

  //get_print_data();
}



function set_sendtowaitingforfile() {
  var table = document.getElementById("dtFileisnotgood");
  var checks = table.getElementsByTagName("input");
  var numberOfChecked = jQuery('input:checkbox:checked').length;
  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");

      var lnk = location.protocol + "//" + window.location.hostname + "/";
      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "setwaitingforfile",
          qu: chk_id

        },
        function(data, status) {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        });




    }

  }
  if (numberOfChecked == 0) {
    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {
    //get_printed_data();
    get_fileisnotgood_data();
  }
}


function set_confection() {
  var table = document.getElementById("dtPrinted");
  var checks = table.getElementsByTagName("input");
  var numberOfChecked = jQuery('input:checkbox:checked').length;

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");
      var lnk = location.protocol + "//" + window.location.hostname + "/";

      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "setconfection",
          qu: chk_id

        },
        function(data, status) {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        });




    }

  }
  if (numberOfChecked == 0) {
    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {
    get_printed_data();
  }


}



function set_printed() {
  var table = document.getElementById("dtPrint");
  var checks = table.getElementsByTagName("input");

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");


      set_printed_remote(chk_id);
    }
  }

  var numberOfChecked = jQuery('input:checkbox:checked').length;
  if (numberOfChecked == 0) {
    alert(js_translate('You havent selected anything'));
  } else {
    get_print_data();
  }
}




function get_file_link(quote_id) {
  var snc = false;
  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    var file_link = output[i].file_link;
    if (qu_id == quote_id) {
      if (file_link) {
        snc = true;
      }
    }
  }
  return snc;

}




function get_file_link2(quote_id, output) {
  var snc = false;
  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].quote_id;
    var file_link = output[i].file_link;
    if (qu_id == quote_id) {
      if (file_link) {
        snc = true;
      }
    }
  }
  return snc;

}




function set_processed_file_uploaded() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var table = document.getElementById("dtWaitingforfile");
  var checks = table.getElementsByTagName("input");

  var hata_mesaj = "";
  var ok = 0;
  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      chk_id = chk_id.replace("chk_", "");



      var file_res = get_file_link(chk_id);
      if (file_res == true) {
        ok++;
        jQuery.post(lnk + "code/productionprocess/getdat.php", {
			m: "setfileprocessed",
            qu: chk_id

          },
          function(data, status) {
            boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
          });
      } else {
        alert(js_translate('Customer hasnt uploaded file for') + ` ` + chk_id + js_translate('Then You cant change status of this file'));
      }




    }

  }

  var numberOfChecked = jQuery('input:checkbox:checked').length;

  if (numberOfChecked == 0) {
    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {
    // if (ok > 0){
    get_waiting_for_file_data();
    // }

  }


}




function set_file_will_be_printed() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var table = document.getElementById("dtCheckforfile");
  var checks = table.getElementsByTagName("input");
  var check_id = "";

  var numberOfChecked = jQuery('input:checkbox:checked').length;


  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;
      check_id = chk_id;
      chk_id = chk_id.replace("chk_", "");


      jQuery.post(lnk + "code/productionprocess/getdat.php", {
		  m: "setfilewillbeprinted",
          qu: chk_id

        },
        function(data, status) {
          boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
        });
    }

  }


  if (numberOfChecked == 0) {
    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {
    get_checkforfile_data();
  }

}




function set_someproblem() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var table = document.getElementById("dtCheckforfile");
  var checks = table.getElementsByTagName("input");
  var numberOfChecked = jQuery('input:checkbox:checked').length;
  var hata = 0;

  for (var k = 0; k < checks.length; k++) {
    var drm = checks[k].checked;
    if (drm == true) {
      var chk_id = checks[k].id;

      chk_id = chk_id.replace("chk_", "");


      if (document.getElementById("textarea_" + chk_id)) {
        var message = document.getElementById("textarea_" + chk_id).value;


        jQuery.post(lnk + "code/productionprocess/getdat.php", {
			m: "setsomeproblem",
            qu: chk_id,
            me: message

          },
          function(data, status) {
            boot_alert(js_translate('Attention'), js_translate('File status has been changed'));
          });
      } else {
        alert(js_translate('Pls click show details and write that what wrong is'));
        hata++;
      }



    }
  }
  if (numberOfChecked == 0) {
    boot_alert(js_translate('Attention'), js_translate('You havent selected anything'));
  } else {
    //if (hata == 0){
    get_checkforfile_data();
    // }

  }

}

function wff_file_quality_isnotgood(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "wffsendtofqing",
      qu: num
    },
    function(data, status) {
      get_waiting_for_file_data();
    });

}

function wff_send_to_check_for_file(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "wffsendtocff",
      qu: num
    },
    function(data, status) {
      get_waiting_for_file_data();
    });
}




function tr_index(tablename, obj) {

  var obje = obj.parentElement.parentElement.parentElement.id;


  var table = document.getElementById(tablename);
  var knm = 0;


  for (var j = 0; j < table.getElementsByTagName("tr").length; j++) {
    if (table.getElementsByTagName("tr")[j].id.length == 0) {
      table.deleteRow(j);
    }


    if (table.getElementsByTagName("tr")[j]) {
      if (table.getElementsByTagName("tr")[j].id == obje) {
        knm = j;
      }
    }
  }

  knm = knm + 1;

  return knm;
}

function tr_index2(tablename, obj) {

  var obje = obj.parentElement.parentElement.parentElement.id;


  var table = document.getElementById(tablename);
  var knm = 0;


  for (var j = 0; j < table.getElementsByTagName("tr").length; j++) {
    if (table.getElementsByTagName("tr")[j].id.length == 0) {
      // table.deleteRow(j);
    }


    if (table.getElementsByTagName("tr")[j]) {
      if (table.getElementsByTagName("tr")[j].id == obje) {
        knm = j;
      }
    }
  }

  knm = knm + 1;

  return knm;
}

function tr_index3(tablename, obj) {

  var obje = obj.parentElement.parentElement.parentElement.id;



  var table = document.getElementById(tablename);
  var knm = 0;

  var a = 0;
  for (var j = 0; j < table.getElementsByTagName("tr").length; j++) {
    if (table.getElementsByTagName("tr")[j]) {

      console.log(table.getElementsByTagName("tr")[j].getAttribute("role"));
      if (table.getElementsByTagName("tr")[j].getAttribute("role") == "row") {
        if (table.getElementsByTagName("tr")[j].id == obje)

        {
          knm = a;

        }
        a++;
      }
    }
  }

  knm = knm + 1;

  return knm;
}


function selectfiles_savechanges() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var table = document.getElementById("table_selectfiles");

  var inputs = table.getElementsByTagName("input");

  var arr = new Array();


  for (var i = 0; i < inputs.length; i++) {
    var aktif_in = inputs[i];
    var aktif_in_id = aktif_in.id;
    if (aktif_in_id.indexOf("inp_qty") !== -1) {
      var aktif_in_value = document.getElementById(aktif_in_id).value.trim();
      if (aktif_in_value.length == 0) {
        aktif_in_value = 0;
      }

      var arr_1 = new Array();
      var el_s = aktif_in_id.split("_");

      var order_id = el_s[2];
      var quote_id = el_s[3];
      var item_id = el_s[4];
      var double_side = el_s[5];
      var qty = el_s[6];

      arr_1.push(order_id);
      arr_1.push(quote_id);
      arr_1.push(item_id);
      arr_1.push(double_side);
      arr_1.push(qty);
      arr_1.push(aktif_in_value);

      if (double_side == 'true') {
        var sel_value = document.getElementById("sel_" + item_id).value;
        var num_value = document.getElementById("double_" + item_id).value.trim();
        if (num_value.length == 0) {
          num_value = 0;
        }

        arr_1.push(sel_value);
        arr_1.push(num_value);

      } else {
        arr_1.push(0);
        arr_1.push(0);
      }
      arr.push(arr_1);
    }
  }
  var myJSON = JSON.stringify(arr);
  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "setselectedfiles",
      js: myJSON
    },
    function(data, status) {
      alert("Data: " + data + "\nStatus: " + status);
    });
}


function check_file_link(quote_id) {
  var snc = false;



  for (var i = 0; i < output.length; i++) {
    var qu_id = output[i].id;
    var file_link = output[i].file_link;
    if (qu_id == quote_id) {
      if (file_link) {
        snc = true;
      }
    }
  }

  get_status_count();


  return snc;

}


function show_quote_details_deliveredtologistic(num, obj) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_error").innerHTML = "";

  var table = document.getElementById("dtDeliveredtologistic");
  var eklenecek_row_id = tr_index("dtDeliveredtologistic", obj);;

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 16;
  cell.id = "td_" + num;

  get_status_count();

}

function ship_manu(num, shipping_type) {
    document.getElementById("div_ship_by_transmission").style.display = "none";
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + 'code/productionprocess/getdat.php';
  jQuery.post(link, {
	  m: "shipmanu",
      qu: num,
    },
    function(data, status) {
      boot_alert("info", "Order can be shipped by manually");

      var tr_element = document.getElementById("chk_" + num).parentElement.parentElement;
      if (tr_element.getElementsByTagName("td").item(15)) {
        var td_element = tr_element.getElementsByTagName("td").item(15);
        td_element.innerHTML = ".";
      }

      document.getElementById("div_ship_by_manualy").style.display = "block";
      document.getElementById("div_ship_by_dhl").style.display = "none";

    });


  get_status_count();

}

function ship_pickup(num, shipping_type) {
   //reload_shipping();	
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_ship_by_manualy").style.display = "none";
  document.getElementById("div_ship_by_dhl").style.display = "none";

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
      qu: num,
	  m: "shippickup"
    },
    function(data, status) {
      boot_alert("info", "Order can be pickup by the client");

      var tr_element = document.getElementById("chk_" + num).parentElement.parentElement;
      if (tr_element.getElementsByTagName("td").item(15)) {
        var td_element = tr_element.getElementsByTagName("td").item(15);
        td_element.innerHTML = "pickup";
      }


      get_status_count();

      get_delivery_data();

    });



}

function reload_shipping()
{
	setTimeout(get_delivery_data, 12000);
}



function ship_dhl(num, shipping_type) {

  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + 'code/productionprocess/getdat.php';
  jQuery.post(link, {
	  m: "shipdhl",
      qu: num
    },
    function(data, status) {
      boot_alert(js_translate('info'), js_translate('Order can be shipped by dhl'));
      var tr_element = document.getElementById("chk_" + num).parentElement.parentElement;
      if (tr_element.getElementsByTagName("td").item(15)) {
        var td_element = tr_element.getElementsByTagName("td").item(15);
        td_element.innerHTML = js_translate('DHL Parcel');
      }
      document.getElementById("div_ship_by_manualy").style.display = "none";
      document.getElementById("div_ship_by_dhl").style.display = "block";
      document.getElementById("div_ship_by_transmission").style.display = "none";
    });

  get_status_count();


}

function ship_transmission(num, shipping_type) {
	//reload_shipping();
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + 'code/productionprocess/getdat.php';
  jQuery.post(link, {
	  m: "shiptransmission",
      qu: num,
    },
    function(data, status) {
      boot_alert(js_translate('info'), js_translate('Order can be shipped by trans-mission'));
      var tr_element = document.getElementById("chk_" + num).parentElement.parentElement;
      if (tr_element.getElementsByTagName("td").item(15)) {
        var td_element = tr_element.getElementsByTagName("td").item(15);
        td_element.innerHTML = js_translate('Trans-mission');
      }
      document.getElementById("div_ship_by_manualy").style.display = "none";
      document.getElementById("div_ship_by_dhl").style.display = "none";
      document.getElementById("div_ship_by_transmission").style.display = "block";




    });

  get_status_count();


}


function shipbydhl(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var dhl_shipping_fee = document.getElementById("dhl_shipping_fee").value;

  var link = lnk + "code/productionprocess/getdat.php";
  var sel_1_id = "select_" + num + "_1";
  var sel_2_id = "select_" + num + "_2";

  var size = document.getElementById(sel_1_id).value;
  var qty = document.getElementById(sel_2_id).value;


jQuery.post(link, {
	  m: "shipdhl",
      qid: num,
      size: size,
      qty: qty,
      fee: dhl_shipping_fee
    },
    function(data, status) {
      get_delivery_data();
    });

  get_status_count();
}


function shipbytransmission(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var transmission_shipping_fee = document.getElementById("transmission_shipping_fee").value.trim();
  transmission_shipping_fee = transmission_shipping_fee.replace(",",".");
  
  if (transmission_shipping_fee.length == 0)
  {
      alert("please enter shipping fee");
      return;
  }
  var link = lnk + "code/productionprocess/getdat.php";

  var qty_ = document.getElementById("select_" + num + "_10").value;
  var nrcollo = document.getElementById("select_" + num + "_11").value;
  var gewicht   = document.getElementById("transmission_gewicht").value.trim();
  var lengte    = document.getElementById("transmission_lengte").value.trim();
  var breedte   = document.getElementById("transmission_breedte").value.trim();
  var hoogte    = document.getElementById("transmission_hoogte").value.trim();
  
    
   var numm = "";
    
    var reg = /^\d*\.?\d+$/;
    if(reg.test(transmission_shipping_fee))
    {
        numm = "number";
        
    }
    else
    {
        numm = "not number";    
        alert("invalid price");
        return;
    }

  if (numm == "number")
  {
      jQuery.post(link, {
	  m: "shiptransmission",
      qid: num,
      qty: qty_,
      nrcollo: nrcollo,
      gewicht: gewicht,
      lengte: lengte,
      breedte: breedte,
      hoogte: hoogte,
      fee: transmission_shipping_fee
    },
    function(data, status) {
      var json = JSON.parse(data);
      var stat = json.status;

      if (stat == "ok") {
        get_delivery_data();
      }
      if (stat == "fail") {
        var msg = json.msg;
        alert(msg)
        return;

      }
    });

  get_status_count();
  }
  
}




function ship_order(obj, num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var par_element = obj.parentElement.parentElement.parentElement;
  var inp = par_element.getElementsByTagName("input");
  var inp_1 = inp.item(0).value;
  var inp_2 = inp.item(1).value;
  var manual_shipping_fee = document.getElementById("manual_shipping_fee").value;
  manual_shipping_fee = manual_shipping_fee.trim();
  manual_shipping_fee = manual_shipping_fee.replace(",",".");

  if (inp_1.length == 0) {
    alert(js_translate("Please enter shipping method"));
  }
  if (inp_2.length == 0) {
    alert(js_translate("Please enter tracking number"));
  }
  if (manual_shipping_fee.length == 0) {
    alert(js_translate("Please enter shipping fee"));
    return;
  }
  
var numm = "";
  
var reg = /^\d*\.?\d+$/;
if(reg.test(manual_shipping_fee))
{
    numm = "number";
    
}
else
{
    numm = "not number";    
    alert("invalid price");
    return;
}

 

 
  if (inp_1.length > 0 && inp_2.length > 0 && manual_shipping_fee.length > 0 && numm == "number") {
	
//reload_shipping();  
    var link = lnk + "code/productionprocess/getdat.php";


    jQuery.post(link, {
		m: "shipcustom",
        qid: num,
        val1: inp_1,
        val2: inp_2,
        val3: manual_shipping_fee
      },
      function(data, status) 
	  {

        get_delivery_data();
        get_status_count();
      });
  }


  get_status_count();

}


function get_ship_permission(num) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "getshippermission",
      quote_id: num
    },
    function(data, status) {
      var json = JSON.parse(data);
      var ship = json.status;
      if (ship == "ok") {
        alert(js_translate("This order can be shipped from now on.Pls click 'Show Details' button again "));
      }

    }

  );
}

function show_quote_details_delivery(num, obj, shipping_type) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_error").innerHTML = "";

  var table = document.getElementById("dtDelivery");
  var eklenecek_row_id = tr_index("dtDelivery", obj);

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 18;
  cell.id = "td_" + num;

  jQuery.post(lnk + "code/productionprocess/getdat.php", {
	  m: "canbeshipped",
      quote_id: num
    },
    function(data, status) {
		if (data)
		{
        
			var json = JSON.parse(data);
			var stat = json.status;
            var shipping_amount = json.shipping_amount;
			if (stat == "ok")
			{
					var ship = json.output;

				  if (ship == 'notship') 
				  {

					var html = `<div style="float:left;width:100%">
							 <center><h3>` + js_translate("This order has been setted that it has payment risk") + `</h3></center>     
							 <center><h3>` + js_translate("You must get permission from your manager to dispatch this order") + `</h3></center>  
							<br>
							<center><button class="btn btn-success" onclick="get_ship_permission('` + num + `')">` + js_translate("I got permission from my manager") + `</button></center>;
				
						</div>`;

					document.getElementById(cell.id).innerHTML = html;
				  }
				  			  if (ship == 'ship') 
			  {
				var html = `<div style="float:left">
									<button type="button" class="btn btn-danger" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Processing Shipment" 
								  onclick="ship_dhl(` + num + `,'` + shipping_type + `')">` + js_translate("Ship by Dhlparcel") + `</button>&nbsp;&nbsp;&nbsp;

									<button type="button" class="btn btn-danger" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Processing Shipment" 
								  onclick="ship_transmission(` + num + `,'` + shipping_type + `')">` + js_translate("Ship by Trans-mission") + `</button>&nbsp;&nbsp;&nbsp;


									  <button type="button" 
									class="btn btn-danger"   
								  onclick="ship_manu(` + num + `,'` + shipping_type + `')">` + js_translate('Ship manually') + `</button>&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-danger" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Processing Shipment" onclick="this.disabled = true;;ship_pickup(` + num + `,'` + shipping_type + `')">` + js_translate('Pickup') + `</button>
                                  <br>
                                  <label>Default shipping amount for this order : ` + shipping_amount +  `</label>
                                  
                                  </div>`;

				html += `<div style="width:600px;height:auto;float:left;margin-left:20px;padding:30px;border:1px solid #ddd;display:none" id="div_ship_by_manualy">
						<center><h3>` + js_translate("Ship Manually") + `</h3></center>
						<div class="form-group" style="height:50px">
						<label class="control-label col-sm-3" for="email">` + js_translate("Shipping Method") + `:</label>
							<div class="col-sm-10">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Shipping Method") + `" id="manual_shipping_method">
							</div>
						</div>
						
						<div class="form-group" style="height:50px">
							<label class="control-label col-sm-3" for="pwd">` + js_translate("Tracking Number") + `:</label>
							<div class="col-sm-10">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Tracking Number") + `" id="manual_tracking_number">
							</div>
						</div>

						<div class="form-group" style="height:50px">
							<label class="control-label col-sm-3" for="pwd">` + js_translate("Custom Shipping Fee") + `:</label>
							<div class="col-sm-10">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Shipping Fee") + `" id="manual_shipping_fee">
							</div>
						</div>
						  
						
						<div class="form-group">
							<div class="col-sm col-sm-12">
							<button type="submit" class="btn btn-danger" onclick="this.disabled = true;ship_order(this,'` + num + `')" style="width:100%">` + js_translate("Ship the Order") + `</button>
							</div>
						</div>
			<br>
                                  <label>Default shipping amount for this order : ` + shipping_amount +  `</label>
					</div>`;
				html += `<div style="width:600px;height:auto;float:left;margin-left:20px;padding:30px;border:1px solid #ddd;display:none" id="div_ship_by_dhl">
			<center><h3>` + js_translate("Ship by DHL Parcel") + `</h3></center>
		 
					
					<div class="form-group">
					<div class="col-sm col-sm-12">
					<div class="form-group">
					<label for="select_` + num + `_1">` + js_translate("Select Size") + ` :</label>
						<select class="form-control" id="select_` + num + `_1">
							<option value="SMALL">Small (0-20 kg, 50x80x35 cm) </option>
							<option value="MEDIUM">Medium (20-31 kg, 100x240x200 cm) </option>
							<option value="LARGE">Large (31-50 kg, 100x240x200 cm) </option>
							<option value="PALLET">Pallet (50-1000 kg, 100x240x200 cm) </option></select>
					</div>
					<div class="form-group">
						<label for="select_` + num + `_2">` + js_translate("Select Package Quantity") + ` :</label>
							<select class="form-control" id="select_` + num + `_2">
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6">6</option>
								<option value="7">7</option>
								<option value="8">8</option>
								<option value="9">9</option>
								<option value="10">10</option>
							</select>
					</div>
						<div class="form-group" style="height:40px;margin-bottom:30px">
							<label class="control-label" for="dhl_shipping_fee">` + js_translate("Custom Shipping Fee") + `:</label>
							<div class="">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Shipping Fee") + `" id="dhl_shipping_fee">
							</div>
						</div>
					  

			
							<button type="submit" class="btn btn-danger" onclick="this.disabled = true;shipbydhl(` + num + `)" style="width:100%">` + js_translate("Please click to ship by dhl") + `</button>
					</div>



					</div>
					
                    
                    
                    <br>
                                  <label>Default shipping amount for this order : ` + shipping_amount +  `</label>
					</div>`;

				html += `<div style="width:600px;height:auto;float:left;margin-left:20px;padding:30px;border:1px solid #ddd;display:none" id="div_ship_by_transmission">
			<center><h3>` + js_translate("Ship by Trans-mission") + `</h3></center>
		 
					
					<div class="form-group">
					<div class="col-sm col-sm-12">

					 <div class="form-group">
						<label for="select_` + num + `_11">` + js_translate("Select Package Type") + ` :</label>
							<select class="form-control" id="select_` + num + `_11">
								<option value="BPH">1/2 Blokplt</option>
								<option value="PLH">1/2 Pallet</option>
								<option value="BP">Blokpallet</option>
								<option value="COL">COLLI</option>
								<option value="EP">Europallet</option>
								<option value="MP">Mini Pallet</option>
								<option value="SP">Outsize plt</option>
								<option value="PL">PALLET</option>
							</select>
					</div>


					<div class="form-group">
						<label for="select_` + num + `_10">` + js_translate("Select Package Quantity") + ` :</label>
							<select class="form-control" id="select_` + num + `_10">
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6">6</option>
								<option value="7">7</option>
								<option value="8">8</option>
								<option value="9">9</option>
								<option value="10">10</option>
							</select>
					</div>
					   
					   <div class="form-group" style="height:40px;margin-bottom:30px">
							<label class="control-label" for="transmission_gewicht">` + js_translate("Gewicht") + `:</label>
							<div class="">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Gewicht)") + `" id="transmission_gewicht">
							</div>
						</div>
			
						<div class="form-group" style="height:40px;margin-bottom:30px">
							<label class="control-label" for="transmission_lengte">` + js_translate("Lengte") + `:</label>
							<div class="">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Lengte)") + `" id="transmission_lengte">
							</div>
						</div>

						<div class="form-group" style="height:40px;margin-bottom:30px">
							<label class="control-label" for="transmission_breedte">` + js_translate("Breedte") + `:</label>
							<div class="">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Breedte)") + `" id="transmission_breedte">
							</div>
						</div>

						<div class="form-group" style="height:40px;margin-bottom:30px">
							<label class="control-label" for="transmission_hoogte">` + js_translate("Hoogte") + `:</label>
							<div class="">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Hoogte)") + `" id="transmission_hoogte">
							</div>
						</div>

				  
						<div class="form-group" style="height:40px;margin-bottom:30px">
							<label class="control-label" for="transmission_shipping_fee">` + js_translate("Custom Shipping Fee") + `:</label>
							<div class="">
								<input type="text" class="form-control"  placeholder="` + js_translate("Enter Shipping Fee") + `" id="transmission_shipping_fee">
							</div>
						</div>
					  

			
							<button type="submit" class="btn btn-danger" onclick="this.disabled = true;shipbytransmission(` + num + `)" style="width:100%">` + js_translate("Please click to ship by transmission") + `</button>
					</div>



					</div>
					
                    
                    <br>
                                  <label>Default shipping amount for this order : ` + shipping_amount +  `</label>
                                  
                                  
                                  
					</div>`;
				document.getElementById(cell.id).innerHTML = html;
			  }
			}
			else
			{
				var msg = json.msg;
				alert(msg);
			}
			

		}
      

    });
  get_status_count();
}

function show_quote_details_packaging(num, obj) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_error").innerHTML = "";

  var table = document.getElementById("dtPackaging");
  var eklenecek_row_id = tr_index("dtPackaging", obj);

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:200px";
  var cell = row.insertCell(0);
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = 16;
  cell.id = "td_" + num;

  get_status_count();

}

function get_status_count() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + 'code/productionprocess/getdat.php';
  //
  
 jQuery.post(link,
  {
    m:"statuscount"
  },
  function(data, status){
	  console.log(data);
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		if (stat == "ok")
		{
			if (json.output.length > 0)
			{
				var myObj = json.output[0];
			
				var pendingpayment_count = myObj.pendingpayment_count;
				var nocreditlimit_count = myObj.nocreditlimit_count;
				var waitingforfile_count = myObj.waitingforfile_count;
				var customerdidntupload_count = myObj.customerdidntupload_count;
				var wewilldesign_count = myObj.wewilldesign_count;
				var fileisnotgood_count = myObj.fileisnotgood_count;
				var checkforfile_count = myObj.checkforfile_count;
				var print_count = myObj.print_count;
				var printed_count = myObj.printed_count;
				var confection_count = myObj.confection_count;
				var packaging_count = myObj.packaging_count;
				var delivery_count = myObj.delivery_count;
				var deliveredtologistic_count = myObj.deliveredtologistic_count;
				var completed_count = myObj.completed_count;
				var exactpendinginvoices_count = myObj.exactpendinginvoices;
				var cancel_count = myObj.cancel_count;
				var return_count = myObj.return_count;
				var manualcreditinvoice_count = myObj.manualcreditinvoice_count;
				var emailque_count = myObj.emailque_count;
				
				if (document.getElementById("span_pendingpayment")) {
				  document.getElementById("span_pendingpayment").innerHTML = pendingpayment_count;
				}
				if (document.getElementById("span_nocreditlimit")) {
				  document.getElementById("span_nocreditlimit").innerHTML = nocreditlimit_count;
				}


				if (document.getElementById("span_waitingforfile")) {
				  document.getElementById("span_waitingforfile").innerHTML = waitingforfile_count;
				}

				if (document.getElementById("span_customerdidntupload")) {
				  document.getElementById("span_customerdidntupload").innerHTML = customerdidntupload_count;
				}
				if (document.getElementById("span_wewilldesign")) {
				  document.getElementById("span_wewilldesign").innerHTML = wewilldesign_count;
				}
				if (document.getElementById("span_fileisnotgood")) {
				  document.getElementById("span_fileisnotgood").innerHTML = fileisnotgood_count;
				}
				if (document.getElementById("span_checkforfile")) {
				  document.getElementById("span_checkforfile").innerHTML = checkforfile_count;
				}
				if (document.getElementById("span_print")) {
				  document.getElementById("span_print").innerHTML = print_count;
				}
				if (document.getElementById("span_printed")) {
				  document.getElementById("span_printed").innerHTML = printed_count;
				}
				if (document.getElementById("span_confection")) {
				  document.getElementById("span_confection").innerHTML = confection_count;
				}
				if (document.getElementById("span_packaging")) {
				  document.getElementById("span_packaging").innerHTML = packaging_count;
				}
				if (document.getElementById("span_delivery")) {
				  document.getElementById("span_delivery").innerHTML = delivery_count;
				}
				if (document.getElementById("span_deliveredtologistic")) {
				  document.getElementById("span_deliveredtologistic").innerHTML = deliveredtologistic_count;
				}
				if (document.getElementById("span_completed")) {
				  document.getElementById("span_completed").innerHTML = completed_count;
				}
				if (document.getElementById("span_exactpendinginvoices")) {
				  document.getElementById("span_exactpendinginvoices").innerHTML = exactpendinginvoices_count;
				}
				if (document.getElementById("span_cancel")) {
				  document.getElementById("span_cancel").innerHTML = cancel_count;
				}
				if (document.getElementById("span_return")) {
				  document.getElementById("span_return").innerHTML = return_count;
				}
				if (document.getElementById("span_manualcreditinvoice")) {
				  document.getElementById("span_manualcreditinvoice").innerHTML = manualcreditinvoice_count;
				}
				if (document.getElementById("span_emailque")) {
				  document.getElementById("span_emailque").innerHTML = emailque_count;
				}
			}
			
		}
	}
  });

}

function get_nocreditlimit_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  document.getElementById("div_content_1").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var nocreditlimit_link = lnk + "code/productionprocess/getdat.php";
  var table_data = "";
  
  
  jQuery.post(nocreditlimit_link,
  {
    m: "nocreditlimit"
  },
  function(data, status){
	if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		if (stat == "ok")
		{
			var myObj = json.output;
			output = myObj;
			
			  if (myObj.length > 0) {

					table_data += `
						  <table id="dtNocreditlimit" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
							<thead>
							  <tr id="tr_header">
								
								<th>` + js_translate('Increment ID') + `</th>
								<th>` + js_translate('Ref NO') + `</th>
								<th>` + js_translate('Billing Name') + `</th>
								<th>` + js_translate('Shipping Name') + `</th>
								<th>` + js_translate('Email') + `</th>
								<th>` + js_translate('Telephone') + `</th>
								<th>` + js_translate('Grand Total') + `</th>
								<th>` + js_translate('Created at') + `</th>
								<th>` + js_translate('Delivery Time') + `</th>
								<th></th>
							  </tr>
							</thead>
							<tbody>`;
					  for (var i = 0; i < myObj.length; i++) {

						var increment_id = myObj[i].increment_id;
						var ref_no = myObj[i].ref_no;
						var billing_name = myObj[i].billing_name;
						var shipping_name = myObj[i].shipping_name;
						var grand_total = myObj[i].grand_total;
						var created_at = myObj[i].created_at;
						var delivery_time = myObj[i].delivery_time;
						var email = myObj[i].email;
						var telephone = myObj[i].telephone;

						var increment_id2 = increment_id.split("_")[0];

						table_data += `<tr id="tr_` + i + `">
									
									<td>` + increment_id + `</td>
									<td>` + ref_no + `</td>
									<td>` + billing_name + `</td>
									<td>` + shipping_name + `</td>
									<td>` + email + `</td>
									<td>` + telephone + `</td>
									<td>` + grand_total + `</td>
									<td>` + created_at + `</td>
									<td>` + delivery_time + `</td>
									<td>
				<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>
				<br>
				<center><button class='btn btn-success' onclick="check_customer_limit('` + increment_id + `')">` + js_translate("Check Customer Limit Again") + `</button></center>
				<br>
				<center><button class='btn btn-info' onclick="check_risky('` + increment_id2 + `')">` + js_translate('Risky Customer') + `</button></center>    
					
					
					</td>
								 </tr>`;
					  }
				  table_data += `</tbody></table>`;
				  document.getElementById("div_content_1").innerHTML = table_data;
				  
				  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
                    $(document).ready(function() {
                			  $('#dtNocreditlimit').DataTable({
                					"order": [
                					  [4, "asc"]
                					],
                					"lengthMenu": [
                					  [1000, -1],
                					  [1000, "All"]
                					]
                				  });
                    })
				  });
				  
				  
				  
				  
			} 
			else 
			{
				document.getElementById("div_content_1").innerHTML = js_translate('There is no record');
			}

		}
		else
		{
			document.getElementById("div_content_1").innerHTML = js_translate(json.msg);
		}	
	}
    
  });
  
  get_status_count();
}
function get_selectfiles_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = lnk + "code/productionprocess/getdat.php";

 jQuery.post(link,
  {
    m: "getselectfiles"
  },
  function(data, status){
	if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var obj = json.output;
			
			 if (obj.length > 0) {
        html += `<button class="btn btn-danger" onclick='selectfiles_savechanges()'>Save Changes</button><br><table class="table table-hover table-bordered" id="table_selectfiles">
                            <thead>
                                <tr><th>Order ID</th><th>Quote ID</th><th><center>Thumbnail File Link</center></th><th>Type</th><th>Qty</th><th>Double Side</th><th><center>Process</center></th>
                                </tr>
                            </thead>
                            <tbody>`;


        var order_ids = new Array();
        var item_ids = new Array();

					for (var i = 0; i < obj.length; i++) {
					  var out_ = obj[i];
					  var id = out_.id;
					  var order_id = out_.order_id2;
					  var quote_id = out_.quote_id;
					  var id = out_.id;
					  var thumbnail_file_link = out_.thumbnail_file_link;
					  var qty = out_.qty_ordered;
					  var double_side = out_.double_side;
					  var order_count = out_.order_count;
					  var quote_count = out_.quote_count;

					  var select_str;
					  if (double_side == 'false') {
						select_str = `<select id="sel_` + id + `"><option value="0">Front</option></select>`;
					  }
					  if (double_side == 'true') {
						select_str = `<select id="sel_` + id + `" style='float:left'><option value="0">Front</option><option value="1">Back</opton></select>
											   <input type='text' id='double_` + id + `' style='float:left;margin-left:10px;width:100px' placeholder='Number' />`;
					  }
					  var order_td_str = "";
					  var n = order_ids.includes(order_id);

					  if (n == false) {
						order_ids.push(order_id);
						order_td_str = `<td rowspan="` + order_count + `"><a>` + order_id + `</a></td>`;
					  }

					  var quote_td_str = "";
					  var n2 = item_ids.includes(quote_id);

					  if (n2 == false) {
						item_ids.push(quote_id);
						quote_td_str = `<td rowspan="` + quote_count + `"><a>` + quote_id + `</a></td>`;
					  }



								  html += `<tr>
														` + order_td_str + `
														` + quote_td_str + `
														<td><center><img src='` + thumbnail_file_link + `' style='max-width:100px;max-height:100px' /></center></td>
														<td>` + select_str + `</td>  
														<td><center>` + qty + `</center></td>
														<td><center>` + double_side + `</center></td>
														<td><center><input type='text' id='inp_qty_` + order_id + "_" + quote_id + "_" + id + "_" + double_side + "_" + qty + `' placeholder='Write the qty for this product' class="col col-sm-6" /></center></td>  
													</tr>`;

								}

					html += `</tbody>
								  </table>
			<br>
			<button class="btn btn-danger" onclick='selectfiles_savechanges()'>Save Changes</button>

			`;

      } 
	  else 
	  {
		document.getElementById("div_content_2").innerHTML = "There is no record";
      }

		}
		else
		{
			document.getElementById("div_content_2").innerHTML = json.msg;
		}
	}  	
  });
}



function get_pendingpayment_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var d = new Date();
  var n = d.getTime();


  document.getElementById("div_content_0").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var pendingpayment_link = lnk + "code/productionprocess/getdat.php";
  var table_data = "";


 jQuery.post(pendingpayment_link,
  {
    m: "pendingpayment"
  },
  function(data1, status)
  {
	  console.log(data1);
	  var json = JSON.parse(data1);
	  
	  var stat = json.status;
	  if (stat == "ok")
	  {
		   var myObj = json.output;
		   output = myObj;
		   
		      if (myObj.length > 0) {

					  var d1 = new Date();
					  var n1 = d1.getTime();

					  console.log(n1);

					  table_data += `<table id="dtPendingpayment" 
														  class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
												  <thead>
													<tr id="tr_header">

													  <th>` + js_translate('Increment ID') + `</th>
													  <th>` + js_translate('Ref NO') + `</th>
													  <th>` + js_translate('Billing Name') + `</th>
													  <th>` + js_translate('Shipping Name') + `</th>
													  <th>` + js_translate('Grand Total') + `</th>
													  <th>` + js_translate('Created at') + `</th>
													  <th>` + js_translate('Delivery Time') + `</th>
													  <th></th>
													</tr>
												  </thead>
												  <tbody>`;
					  for (var i = 0; i < myObj.length; i++) {

						var increment_id = myObj[i].increment_id;
						var ref_no = myObj[i].ref_no;
						var billing_name = myObj[i].billing_name;
						var shipping_name = myObj[i].shipping_name;
						var grand_total = myObj[i].grand_total;
						var created_at = myObj[i].created_at;
						var delivery_time = myObj[i].delivery_time;

						table_data += `<tr id="tr_` + i + `">

														  <td>` + increment_id + `</td>
														  <td>` + ref_no + `</td>
														  <td>` + billing_name + `</td>
														  <td>` + shipping_name + `</td>
														  <td>` + grand_total + `</td>
														  <td>` + created_at + `</td>
														  <td>` + delivery_time + `</td>
														  <td>
									  <center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>
									  <center><button class='btn btn-success' onclick="check_customer_limit('` + increment_id + `')">` + js_translate('Check Customer Limit') + `</button></center></td>
													   </tr>`;



					  }
					  table_data += `</tbody></table>`;
					  document.getElementById("div_content_0").innerHTML = table_data;
					  
					  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
    					  $('#dtPendingpayment').DataTable({
    						"order": [
    						  [4, "asc"]
    						],
    						"lengthMenu": [
    						  [1000, -1],
    						  [1000, "All"]
    						]
    					  });
        				})
				  });		  
    					  
    					  
    					  
				
					  
					  
					} else {
					  document.getElementById("div_content_0").innerHTML = js_translate('There is no record');
					}


	  }
	  else
	  {
		  var msg = json.msg;
		  document.getElementById("div_content_0").innerHTML = js_translate(msg);
	  }
  });

  get_status_count();
}

function get_customer_note(num2) {

  for (var i = 0; i < output.length; i++) {
    var increment_id = output[i].increment_id;
    var customer_note = output[i].customer_note;
    if (increment_id == num2) {
      return customer_note;
    }
  }

}


function show_image(num, tablename, row_number, obj) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var td_element = document.getElementById("td_" + num);
  if (td_element) {
    var tr_element = td_element.parentElement;
    tr_element.outerHTML = "";
  }
  var eklenecek_row_id = tr_index2(tablename, obj);


  var table = document.getElementById(tablename);

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:auto";
  var cell = row.insertCell(0);
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = row_number;
  cell.id = "td_" + num;

  var link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(link, {
	  m: "getthumbnailimage",
      number: num
    },
    function(data, status) {
		console.log(data);
		if(data)
		{
			var json = JSON.parse(data);
			var stat = json.status;
			if(stat == "ok")
			{
				var output = json.output;
				var html = "<center><img src='" + output + "'?id=" + Math.random() + "' style='max-height:300px' /></center>";
				document.getElementById(cell.id).innerHTML = html;
			}
			else
			{
				var msg = json.msg;
				document.getElementById(cell.id).innerHTML = msg;
			}
			
			
		}
      
    });





}


function show_image2(num, tablename, row_number, obj) {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var td_element = document.getElementById("td_" + num);
  if (td_element) {
    var tr_element = td_element.parentElement;
    tr_element.outerHTML = "";
  }
  var eklenecek_row_id = tr_index2(tablename, obj);


  var table = document.getElementById(tablename);

  var row = table.insertRow(eklenecek_row_id);
  row.style = "height:300px";
  var cell = row.insertCell(0);
  cell.innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  cell.colSpan = row_number;
  cell.id = "td_" + num;

  var link = lnk + "code/productionprocess/getdat.php";



  jQuery.post(link, {
	  m: "getthumbnailimage2",
      number: num
    },
    function(data, status) {

      var json = JSON.parse(data);
      var images = json.images;

      var html = "<center>";
      for (var j = 0; j < images.length; j++) {



        html += "<img src='" + images[j] + "'?id=" + Math.random() + "' style='max-height:300px;margin-left:20px' />";
      }
      html += "</center>";

      document.getElementById(cell.id).innerHTML = html;
    });





}


function cancel_uploading(obj) {
  var el = obj.parentElement.parentElement.parentElement.parentElement;
  el.remove();
}


function get_fatherchildrelations_data() {
  var html = `<div class="form-group">
                    <label for="act_id">` + js_translate('Product ID') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_product_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Product ID') + `">
                   
                </div>
               


<button type="button" class="btn btn-primary" onclick="search_product_relations()">` + js_translate('Submit') + `</button>
    <div style='clear:both'></div>
<br>
<div style='width:100%;height:200px;' id="div_fatherchild_result"></div>

<div id="draggable" class="ui-widget-content">
  <p>Drag me around</p>
</div>
    
    
    
    </div>`;
  document.getElementById("div_content_26").innerHTML = html;
  jQuery("#draggable").draggable();
}

function get_manualcreditinvoice_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
//

 jQuery.post(link,
  {
    m: "getcreditwaiting"
  },
  function(data, status){
     if (data) 
	 {
      var json = JSON.parse(data);
      var stat = json.status;

      var orders_html = "";
		  if (stat == 'ok') 
		  {
			 var orders = json.output;

			if (orders.length > 0) {
			  for (var i = 0; i < orders.length; i++) {
				orders_html += "<button type='button' class='btn btn-danger' style='margin-right:10px'>" + orders[i] + "</button>";
			  }
			  
				      var html = orders_html + `<br><br>
									<div class="form-group">
										<label for="act_id">` + js_translate('Order Number') + ` : </label>
										<input type="text" autocomplete="off" class="form-control" id="inp_order_id" 
												  aria-describedby="emailHelp" placeholder="` + js_translate('Enter Order No') + `">
									   
									</div>


									<button type="button" class="btn btn-primary" onclick="show_credit()">` + js_translate('Submit') + `</button>
										<div style='clear:both'></div>
									<br>
									<div style='width:100%' id="div_credit_result"></div>`;
					document.getElementById("div_content_25").innerHTML = html;
			  
			  
			}
			else
			{
				document.getElementById("div_content_25").innerHTML = "There is no record";
			}			
		  }
		  else
		  {
			  document.getElementById("div_content_25").innerHTML = json.msg;
		  }
	
	  }
  });

}



function get_searchfile_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var html = `<div class="form-group" style="width:400px;float:left">
							<label for="act_id" style="float:left;    line-height: 30px;
							  margin-right: 10px;">Order ID : </label>
							<input type="text" autocomplete="off" class="form-control" id="inp_order_id" aria-describedby="" 
								  placeholder="Enter Order ID"               style="width:200px;float:left">
						   <button type="button" class="btn btn-primary" onclick="get_order_files_data()" style="float:left;margin-left:5px">Submit</button>
						</div>
					   
					   <div id="div_search_result" style="width:100%;height:auto;float:left;margin-left:20px;clear:both">
						   <div id="loader-icon" style="display:none;"><img src="` + lnk + `media/thumbnail/LoaderIcon.gif"></div>
					   </div>`;
  document.getElementById("div_content_24").innerHTML = html;

}

function get_cartupdate_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var html = `<div class="form-group" style="width:400px;float:left">
							<label for="act_id" style="float:left;    line-height: 30px;
							  margin-right: 10px;">Customer Email : </label>
							<input type="text" autocomplete="off" class="form-control" id="inp_cart_email" aria-describedby="" 
								  placeholder="Enter customer email" style="width:200px;float:left">
						   <button type="button" class="btn btn-primary" onclick="get_cart_data()" style="float:left;margin-left:5px">Submit</button>
						</div>
					   
					   <div id="div_cart_result" style="width:100%;height:auto;float:left;margin-left:20px;clear:both">
						   <div id="loader-icon" style="display:none;"><img src="` + lnk + `media/thumbnail/LoaderIcon.gif"></div>
					   </div>`;
  document.getElementById("div_content_27").innerHTML = html;
}

function get_orderupdate_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var html = `<div class="form-group" style="width:400px;float:left">
							<label for="act_id" style="float:left;    line-height: 30px;
							  margin-right: 10px;">Order ID : </label>
							<input type="text" autocomplete="off" class="form-control" id="inp_increment_id" aria-describedby="" 
								  placeholder="Enter Order Id" style="width:200px;float:left">
						   <button type="button" class="btn btn-primary" onclick="get_order_data()" style="float:left;margin-left:5px">Submit</button>
						</div>
					   
					   <div id="div_cart_result" style="width:100%;height:auto;float:left;margin-left:20px;clear:both">
						   <div id="loader-icon" style="display:none;"><img src="` + lnk + `media/thumbnail/LoaderIcon.gif"></div>
					   </div>`;
  document.getElementById("div_content_28").innerHTML = html;
}


function get_invoiceupdate_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var html = `<div class="form-group" style="width:400px;float:left">
							<label for="act_id" style="float:left;    line-height: 30px;
							  margin-right: 10px;">Invoice ID : </label>
							<input type="text" autocomplete="off" class="form-control" id="inp_increment_id" aria-describedby="" 
								  placeholder="Enter Invoice Id" style="width:200px;float:left">
						   <button type="button" class="btn btn-primary" onclick="get_invoice_data()" style="float:left;margin-left:5px">Submit</button>
						</div>
					   
					   <div id="div_cart_result" style="width:100%;height:auto;float:left;margin-left:20px;clear:both">
						   <div id="loader-icon" style="display:none;"><img src="` + lnk + `media/thumbnail/LoaderIcon.gif"></div>
					   </div>`;
    document.getElementById("div_content_29").style.display = "block";					   
    document.getElementById("div_content_29").innerHTML = html;
}

function get_order_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  var increment_id = document.getElementById("inp_increment_id").value.trim();

  jQuery.post(link, {
	  m: "getorderdata",
      incid: increment_id,
      usr: document.getElementById("a_usr").value,
      pass: document.getElementById("a_pass").value
    },
    function(data, status) {
      if (data) {
        var json = JSON.parse(data);

        var subtotal = json.subtotal;
        var shipping_amount = json.shipping_amount;
        var verpakkingkosten = json.extrafee;
        var softwarepms = json.softwarepms;
        var hardwarepms = json.hardwarepms;
        var toeslag = json.toeslag;
        
        var order_tax_amount = json.order_tax_amount;
        var grand_total = json.grand_total;
        var discount_amount = json.discount_amount;
        var country_id = json.country_id;

        var products = json.products;
        var trs_array = new Array();

        for (var j = 0; j < products.length; j++)

        {
          var item_id = products[j].item_id;
          trs_array.push("tr_" + item_id);
        }

        var trs_json = JSON.stringify(trs_array);


        var html = `<input type='hidden' id='trs_json' value='` + trs_json + `' />
                      <input type='hidden' id='inp_country' value='` + country_id + `' />
                        <table class='table  table-bordered' id='table_order'>
                           <thead>
                              <th>ID</th>
                              <th>Product Name & Options</th>     
                              <th>Price</th>
                              <th>Quantity</th>
                              <th>Row Total</th>
                           </thead>
                           <tbody>
                        `;



        for (var i = 0; i < products.length; i++) {
          var item_id = products[i].item_id;
          var name = products[i].name;
          var price = products[i].price;
          var qty = products[i].qty;
          var row_total = products[i].row_total;

          var files = products[i].files;
          var options = products[i].options;
          var options_str = `<br><br>` + options;

          var files_str = "";
          if (files) {
            files_str = `<br><table class='table table-bordered' id='files_` + item_id + `'>
                             `;
            for (var a = 0; a < files.length; a++) {
              var file_id = files[a].id;
              var thumbnail_file_link = files[a].thumbnail_file_link;
              var file_qty = files[a].file_qty;

              if (thumbnail_file_link !== "") {
                var image_str = "<img src='" + thumbnail_file_link + "' style='max-width:100px;max-height:100px' />";

                files_str += `<tr>
                                        <td>` + file_id + `</td>
                                        <td>` + image_str + `</td>
                                        <td><input type='text' value='` + file_qty + `' id='file_` + file_id + `' /></td>
                                    </tr>`;
              }


            }
            files_str += `</table>`;
          }




          if (options.length > 0) {
            name = name + options_str + files_str;
          }


          html += `<tr id='tr_` + item_id + `'>
                        <td>` + item_id + `</td>
                        <td>` + name + `</td>
                        <td><center><input type='text' id='inp_price_` + item_id + `' onkeyup='up_cal()' value='` + price + `' /></center></td>
                        <td><center><input type='text' id='inp_qty_` + item_id + `'  onkeyup='up_cal()' value='` + qty + `' /></center></td>
                        <td><center>` + row_total + `<center></td>
                    </tr>`;



        }

        html += `<tr>
                        <td colspan='4'><a style='float:right'>Spoedtoeslag : </a></td>
                        <td><input type='text' id='inp_toeslag'  onkeyup='up_cal()' value='` + toeslag + `' /></td>
                    </tr>`;
        
                    
         html += `<tr>
                        <td colspan='4'><a style='float:right'>Verpakkingkosten : </a></td>
                     
                        <td><input type='text' id='inp_packaging'  onkeyup='up_cal()' value='` + verpakkingkosten + `' /></td>
                    </tr>`;            
                    
                    
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Verzendkosten : </a></td>
                     
                        <td><input type='text' id='inp_shipping'  onkeyup='up_cal()' value='` + shipping_amount + `' /></td>
                    </tr>`;
                    
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Digitale PMS controle : </a></td>
                     
                        <td><input type='text' id='inp_softwarepms'  onkeyup='up_cal()' value='` + softwarepms + `' /></td>
                    </tr>`;            
                    
        
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Geprint PMS controle : </a></td>
                     
                        <td><input type='text' id='inp_hardwarepms'  onkeyup='up_cal()' value='` + hardwarepms + `' /></td>
                    </tr>`; 
                    
                    
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Discount Amount : </a></td>
                     
                        <td>` + discount_amount + `</td>
                    </tr>`;
                    
                    
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Subtotal : </a></td>
                     
                        <td id='td_subtotal'>` + subtotal + `</td>
                    </tr>`;            
                    
                    
                    

        html += `<tr>
                        <td colspan='4'><a style='float:right'>Tax Amount : </a></td>
                     
                        <td id='td_order_tax_amount'>` + order_tax_amount + `</td>
                    </tr>`;
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Grand Total : </a></td>
                     
                        <td id='td_grand_total'>` + grand_total + `</td>
                    </tr>`;


        html += `</tbody>
              </table>
<br>

<a class='btn btn-danger' onclick='update_order2()'>Update order</a>
        `;

        document.getElementById("div_cart_result").innerHTML = html;
      }


    });

}

function get_invoice_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var link = lnk + "code/productionprocess/getdat.php";
  var increment_id = document.getElementById("inp_increment_id").value.trim();

  jQuery.post(link, {
	  m: "getinvoicedata",
      incid: increment_id,
      usr: document.getElementById("a_usr").value,
      pass: document.getElementById("a_pass").value
    },
    function(data, status) {
      if (data) {
        var json = JSON.parse(data);

        var subtotal = json.subtotal;
        var shipping_amount = json.shipping_amount;
        var packaging_fee   = json.extrafee;
        var softwarepms   = json.softwarepms;
        var hardwarepms   = json.hardwarepms;
        var toeslag   = json.toeslag;
        
        var order_tax_amount = json.order_tax_amount;
        var grand_total = json.grand_total;
        var discount_amount = json.discount_amount;
        var country_id = json.country_id;

        var products = json.products;
        var trs_array = new Array();

        for (var j = 0; j < products.length; j++)

        {
          var item_id = products[j].item_id;
          trs_array.push("tr_" + item_id);
        }

        var trs_json = JSON.stringify(trs_array);


        var html = `<input type='hidden' id='trs_json' value='` + trs_json + `' />
                      <input type='hidden' id='inp_country' value='NL' />
                        <table class='table  table-bordered' id='table_order'>
                           <thead>
                              <th>ID</th>
                              <th>Product Name & Options</th>     
                              <th>Price</th>
                              <th>Quantity</th>
                              <th>Row Total</th>
                           </thead>
                           <tbody>
                        `;



        for (var i = 0; i < products.length; i++) {
          var item_id = products[i].item_id;
          var name = products[i].name;
          var price = products[i].price;
          var qty = products[i].qty;
          var row_total = products[i].row_total;

          var files = products[i].files;
          var options = products[i].options;
          var options_str = `<br><br>`;

          var files_str = "";
          if (files) {
            files_str = `<br><table class='table table-bordered' id='files_` + item_id + `'>
                             `;
            for (var a = 0; a < files.length; a++) {
              var file_id = files[a].id;
              var thumbnail_file_link = files[a].thumbnail_file_link;
              var file_qty = files[a].file_qty;

              if (thumbnail_file_link !== "") {
                var image_str = "<img src='" + thumbnail_file_link + "' style='max-width:100px;max-height:100px' />";

                files_str += `<tr>
                                        <td>` + file_id + `</td>
                                        <td>` + image_str + `</td>
                                        <td><input type='text' value='` + file_qty + `' id='file_` + file_id + `' /></td>
                                    </tr>`;
              }


            }
            files_str += `</table>`;
          }




          if (options.length > 0) {
            name = name + options_str + files_str;
          }


          html += `<tr id='tr_` + item_id + `'>
                        <td>` + item_id + `</td>
                        <td>` + name + `</td>
                        <td><center><input type='text' id='inp_price_` + item_id + `' onkeyup='up_cal()' value='` + price + `' /></center></td>
                        <td><center><input type='text' id='inp_qty_` + item_id + `'  onkeyup='up_cal()' value='` + qty + `' /></center></td>
                        <td><center>` + row_total + `<center></td>
                    </tr>`;



        }


        html += `<tr>
                        <td colspan='4'><a style='float:right'>Subtotal : </a></td>
                     
                        <td id='td_subtotal'>` + subtotal + `</td>
                    </tr>`;
                    
        
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Spoedtoeslag : </a></td>
                     
                        <td><input type='text' id='inp_toeslag'  onkeyup='up_cal()' value='` + toeslag + `' /></td>
                    </tr>`;
        
        
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Verpakkingkosten : </a></td>
                     
                        <td><input type='text' id='inp_packaging'  onkeyup='up_cal()' value='` + packaging_fee + `' /></td>
                    </tr>`;
                    
                    
                                
                    
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Verzendkosten : </a></td>
                     
                        <td><input type='text' id='inp_shipping'  onkeyup='up_cal()' value='` + shipping_amount + `' /></td>
                    </tr>`;
                    
        
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Digitale Pms controle : </a></td>
                     
                        <td><input type='text' id='inp_softwarepms'  onkeyup='up_cal()' value='` + softwarepms + `' /></td>
                    </tr>`;
                    
        
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Geprint Pms controle : </a></td>
                     
                        <td><input type='text' id='inp_hardwarepms'  onkeyup='up_cal()' value='` + hardwarepms + `' /></td>
                    </tr>`;
                                
                    
                    
                    
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Discount Amount : </a></td>
                     
                        <td>` + discount_amount + `</td>
                    </tr>`;

        html += `<tr>
                        <td colspan='4'><a style='float:right'>Tax Amount : </a></td>
                     
                        <td id='td_order_tax_amount'>` + order_tax_amount + `</td>
                    </tr>`;
        html += `<tr>
                        <td colspan='4'><a style='float:right'>Grand Total : </a></td>
                     
                        <td id='td_grand_total'>` + grand_total + `</td>
                    </tr>`;


        html += `</tbody>
              </table>
<br>

<a class='btn btn-danger' onclick='update_invoice2()'>Update invoice</a>
        `;

        document.getElementById("div_cart_result").innerHTML = html;
      }


    });

}





function get_shippingdetail_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var html = "";
  var link = lnk + "code/productionprocess/getdat.php";
 jQuery.post(link,
  {
    m: "getshippingdetail"
  },
  function(data, status){
	if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		if (stat == "ok")
		{
			var materials = json.output;
			if (materials.length > 0) {
				html += "<div style='width:50%;height:auto;float:left'>";
				for (var i = 0; i < materials.length; i++) {
				  html += materials[i] + "<br>";
				}
				html += "</div>";
			  } else {
				html = "There is no record";
			  }
		}
		else
		{
			html = json.msg;
		}
		
	}  
	html += `<div id='div_search_result' style='width:50%;height:auto;float:left'>
                  <form id="uploadForm" action="` + lnk + `se/upload_xls.php" method="post">
                    <div>
                    <label>Upload File:</label>
                    <input name="userImage" id="userImage" type="file" class="demoInputBox"> 
                    <input type="button" id="btnSubmit" value="Submit" class="btnSubmit btn btn-info" onclick="upload_xls(this)">
                    </div>

                    <div id="progress-div"><div id="progress-bar"></div></div>
                    <div id="targetLayer"></div>
                    </form>
<div id="loader-icon" style="display:none;"><img src="` + lnk + `media/thumbnail/LoaderIcon.gif"></div>
    </div>`;


    document.getElementById("div_content_23").innerHTML = html;  
	  
    alert("Data: " + data + "\nStatus: " + status);
  });
}



function get_productexact_data() {
  var html = `
                <div class="form-group">
                    <label for="act_id">` + js_translate('Product ID') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_product_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Product ID') + `">
                   
                </div>


                <button type="button" class="btn btn-primary" onclick="send_product_exact()">` + js_translate('Submit') + `</button>
                    <div style='clear:both'></div>
                <br>
                <div style='width:100%;height:200px;' id="div_search_result"></div>

              `;
  document.getElementById("div_content_22").innerHTML = html;
}

function get_noneedprintproducts_data() {
  var html = `<div class="col-xs-2">
                        <label for="usr_email">` + js_translate('Email Address') + ` :</label>
                        <input type="text" class="form-control" id="usr_email">
                      </div>

<div class="col-xs-1">
                     
                        <button class="btn btn-danger" onclick="get_details()" style="font-size:12px">` + js_translate('Get Details') + `</button>
                      </div>



<div class="col-xs-1">
  <label for="usr_company" style="float:left">` + js_translate('Company') + ` :</label>
  <input type="text"  class="form-control col-xs-2" id="usr_company"  style="float:left;width:%20">
</div>
  
 <div class="col-xs-1">
  <label for="usr_firstname"  style="float:left">` + js_translate('Firstname') + ` :</label>
  <input type="text"  class="form-control" id="usr_firstname"  style="float:left">
</div>

 <div class="col-xs-1">
  <label for="usr_lastname"  style="float:left">` + js_translate('Lastname') + ` :</label>
  <input type="text"  class="form-control" id="usr_lastname"  style="float:left">  
 </div>
  <div class="col-xs-1">
  <label for="usr_taxnumber"  style="float:left">` + js_translate('Tax Number') + ` :</label>
  <input type="text"  class="form-control" id="usr_taxnumber"  style="float:left">  
</div>

  
 <div class="col-xs-2">
  <label for="usr_street"  style="float:left">` + js_translate('Street') + ` :</label>
  <input type="text"  class="form-control" id="usr_street" > 

</div>
   <div class="col-xs-1">
    <label for="usr_city"   style="float:left">` + js_translate('City') + ` :</label>
  <input type="text"  class="form-control" id="usr_city"  style="float:left">  
</div>


   <div class="col-xs-1">
    <label for="usr_state"   style="float:left">` + js_translate('State') + ` :</label>
  <input type="text"  class="form-control" id="usr_state"  style="float:left">  
</div>

  <div class="col-xs-2">
          <label for="usr_country" style="float:left">` + js_translate('Country') + ` :</label>
        <select id="usr_country" class="form-control" style="float:left">
       <option value="NL">Netherlands</option>
       <option value="DE">Germany</option>
       <option value="BE">Belgium</option>
       <option value="FR">France</option>  
      <option value="GB">United Kingdom</option>  

       <option value="AL">Albania</option>  
       <option value="AD">Andorra</option> 
       <option value="AM">Armenia</option> 
       <option value="AT">Austria</option> 
      <option value="AT">Austria</option> 
          <option value="BY">Belarus</option> 
          <option value="BA">Bosnia and Herzegovina</option> 
          <option value="BG">Bulgaria</option> 
          <option value="CH">Switzerland</option> 
          <option value="CY">Cyprus</option> 
          <option value="CZ">Czech Republic</option> 
          <option value="DK">Denmark</option> 
          <option value="EE">Estonia</option> 
          <option value="ES">Spain</option> 
          <option value="FO">Faeroe Islands</option> 
          <option value="FI">Finland</option> 
      </select>
  </div>


  <div class="col-xs-1">
    <label for="usr_postcode">` + js_translate('Postcode') + ` :</label>
    <input type="text"  id="usr_postcode"  class="form-control"  style="float:left">  
  </div>

<div class="col-xs-1">
      <label for="usr_tel"  style="float:left">` + js_translate('Telephone') + ` :</label>
      <input type="text" class="form-control" id="usr_tel"> 
  </div>



<div class="col-xs-1">
      <label for="usr_day"  style="float:left">` + js_translate('Day') + ` :</label>
      <input type="text" class="form-control" id="usr_day" /> 
</div>

<div class="col-xs-1">
      <label for="usr_reference"  style="float:left">` + js_translate('Reference') + ` :</label>
      <input type="text" class="form-control" id="usr_reference" /> 
</div>

  <br>
  
  <div style="clear:both"></div>
  <hr>
<div class="col-xs-12">
      <label for="usr_reference"  style="float:left">` + js_translate('Select Shipping Address') + ` :</label>
      <select id="usr_shipping_address" class="form-control" style="float:left">
      



      </select>
</div>

  
<div id="div_products">
    <table class="table" id="tr_products">
      <thead>
         <tr>
            <th></th>
            <th>` + js_translate('Reference') + `</th>
            <th>` + js_translate('Oplage') + `</th>
            <th>` + js_translate('Omschrijving') + `</th>
            <th>` + js_translate('Bedrag') + `</th>
        </tr>
      </thead>
 <tfoot>
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td id="td_gen_toplam"></td>
    </tr>
  </tfoot>
  </table>  
</div>
   
<button class="btn btn-danger" onclick="add_product_line()">` + js_translate('Add Product Line') + `</button> 
  
<button class="btn btn-danger" onclick="cal_total()">` + js_translate('Calculate total') + `</button>  



<button class="btn btn-success" style="float:right" id="btn_create_invoice" onclick="this.disabled = true;create_invoice()">` + js_translate('Create invoice') + `</button>`;
  document.getElementById("div_content_20").innerHTML = html;
}

function get_customerexact_data() {
  var html = `
                <div class="form-group">
                    <label for="act_id">` + js_translate('Customer ID') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_customer_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Customer ID') + `">
                   
                </div>


                <button type="button" class="btn btn-primary" onclick="send_customer_exact()">` + js_translate('Submit') + `</button>
                    <div style='clear:both'></div>
                <br>
                <div style='width:100%;height:200px;' id="div_search_result"></div>
              `;
  document.getElementById("div_content_21").innerHTML = html;
}



function get_viewforms_data() {
  var html = `
                <div class="form-group">
                    <label for="act_id">` + js_translate('Order Number') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_order_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Order No') + `">
                   
                </div>


                <button type="button" class="btn btn-primary" onclick="view_forms()">` + js_translate('Submit') + `</button>
                    <div style='clear:both'></div>
                <br>
                <div style='width:100%;height:200px;' id="div_search_result"></div>
    `;
  document.getElementById("div_content_19").innerHTML = html;
}


function get_dat(num) {

  for (var i = 0; i <= 33; i++) {
    if (document.getElementById("div_col_" + i)) {
      if (i == num) {
        document.getElementById("div_col_" + i).style.backgroundColor = "aliceblue";
        document.getElementById("div_col_" + i).style.color = "#000";
      } else {
        if (document.getElementById("div_col_" + i)) {
          document.getElementById("div_col_" + i).style.backgroundColor = "#2590ef";
          document.getElementById("div_col_" + i).style.color = "#fff";
        }

      }
    }

  }

  document.getElementById("div_error").innerHTML = "";
  for (var j = 0; j < 33; j++) {
    if (document.getElementById("div_content_" + j))
    {
      document.getElementById("div_content_" + j).style.display = "none";
    }
    
  }

  document.getElementById("div_content_" + num).style.display = "block";

  if (num == 0) {

    get_pendingpayment_data();
  }
  if (num == 1) {
    get_nocreditlimit_data();
  }
  if (num == 2) {
    get_selectfiles_data();
  }
  if (num == 3) {
    get_waiting_for_file_data();
  }
  if (num == 4) {
    get_customer_didnt_upload_data();
  }
  if (num == 5) {
    get_wewilldesign_data();
  }
  if (num == 6) {
    get_fileisnotgood_data();
  }
  if (num == 7) {
    get_checkforfile_data();
  }
  if (num == 8) {
    get_printed_data();
  }
  if (num == 9) {
    get_confection_data();
  }
  if (num == 10) {
    get_packaging_data();
  }
  if (num == 11) {
    get_delivery_data();
  }
  if (num == 12) {
    get_deliveredtologistic_data();
  }
  if (num == 13) {
    get_completed_data();
  }
  if (num == 14) {
    get_exactpendinginvoices_data();
  }
  if (num == 15) {
    get_adminactions_data();
  }
  if (num == 16) {
    get_cancel_data();
  }
  if (num == 17) {
    get_return_data();
  }
  if (num == 18) {
    get_searchandprint_data();
  }
  if (num == 19) {
    get_viewforms_data();
  }
  if (num == 20) {
    get_noneedprintproducts_data();
  }
  if (num == 21) {
    get_customerexact_data();
  }
  if (num == 22) {
    get_productexact_data();
  }
  if (num == 23) {
    get_shippingdetail_data();
  }
  if (num == 24) {
    get_searchfile_data();
  }
  if (num == 25) {
    get_manualcreditinvoice_data();
  }
  if (num == 26) {
    get_fatherchildrelations_data();
  }
  if (num == 27) {
    get_cartupdate_data();
  }
  if (num == 28) {
    get_orderupdate_data();
  }
  if (num == 29) {
    //get_emailque_data();
    get_invoiceupdate_data();
  }
  
  if (num == 30) {
    get_blockorderemail_data();
  }
  
  if (num == 31) 
  {
    get_sendorderemail_data();
  }
   
  if (num == 32) 
  {
    get_allow_order_data();
  }
   
   
}


function get_allow_order_data()
{
        var lnk = location.protocol + "//" + window.location.hostname + "/";

      document.getElementById("div_search_result2").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
      var customer_id = document.getElementById("inp_customer_id").value;
    
    
      jQuery.post(lnk + "code/productionprocess/getdat.php", {
    		m: "allowedorder",
    		customerid: customer_id
        },
        function(data, status) {
    
    
          var json = JSON.parse(data);
          var status = json.stat;
        
          var htm = "";
          if (status == 'fail') {
            document.getElementById("div_search_result2").innerHTML =  json.msg;
          }
          if (status == 'ok') {
                document.getElementById("div_search_result2").innerHTML =  json.msg;;
    
    
          }
    });
}






function block_orderemail()
{
    //inp_customer_id
      var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_search_result2").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var customer_id = document.getElementById("inp_customer_id").value;


  jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "blockorderemail",
		customerid: customer_id
    },
    function(data, status) {


      var json = JSON.parse(data);
      var status = json.stat;
    
      var htm = "";
      if (status == 'fail') {
        document.getElementById("div_search_result2").innerHTML =  json.msg;
      }
      if (status == 'ok') {
            document.getElementById("div_search_result2").innerHTML =  json.msg;;


      }
    });
}

function send_orderemail()
{
    var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_search_result3").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var order_id = document.getElementById("inp_order_id").value;


  jQuery.post(lnk + "code/productionprocess/getdat.php", {
		m: "sendorderemail",
		inc: order_id
    },
    function(data, status) {


      var json = JSON.parse(data);
      var status = json.status;
    
      var htm = "";
      if (status == 'fail') {
        document.getElementById("div_search_result3").innerHTML =  json.msg;
      }
      if (status == 'ok') {
            document.getElementById("div_search_result3").innerHTML =  json.msg;;


      }
    });
}



function get_blockorderemail_data()
{
    
    var block_id = document.getElementById("inp_block_id").value;
    
    var html = `
                <div class="form-group">
                    <label for="act_id">` + js_translate('Customer ID') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_customer_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Customer ID') + `" value="` + block_id  +  `" />
                   
                </div>


                <button type="button" class="btn btn-primary" onclick="block_orderemail()">` + js_translate('Submit') + `</button>
                    <div style='clear:both'></div>
                <br>
                <div style='width:100%;height:200px;' id="div_search_result2"></div>
    `;
  document.getElementById("div_content_30").innerHTML = html;
}

function get_sendorderemail_data()
{
    var html = `<div class="form-group">
                    <label for="act_id">` + js_translate('Order ID') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_order_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Order ID') + `"  />
                   
                </div>


                <button type="button" class="btn btn-primary" onclick="send_orderemail()">` + js_translate('Submit') + `</button>
                    <div style='clear:both'></div>
                <br>
                <div style='width:100%;height:200px;' id="div_search_result3"></div>
    `;
  document.getElementById("div_content_31").innerHTML = html;
}


function get_emailque_data()
{
	  var table_data = "";
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_content_29").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var waiting_for_file_link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(waiting_for_file_link,
  {
    m: "emailque"
  },
  function(data, status){
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			output = myObj;
			
			    if (myObj.length > 0) {
      /* table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                       <select class="form-control" style="width:auto;float:left">
                         <option value="0">` + js_translate('Select Action') + `</option>
                         <option value="1">` + js_translate('Processed filed uploaded') + `</option>
                         <option value="3">` + js_translate('File quality is not good') + `</option>
                       </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` + js_translate('Execute') + `</button></div>`;*/

      table_data += `<div id="div_reload" class="container" style="display:none"></div>
<table id="dtEmailque" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                           
							<th>` + js_translate('Type') + `</th>
                            <th>` + js_translate('Store') + `</th>
							<th>` + js_translate('Order ID') + `</th>
							<th>` + js_translate('Email') + `</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {
       
	    var id 				= myObj[i].id;
        var type 			= myObj[i].type;
        var store 			= myObj[i].storeid;
        var increment_id 	= myObj[i].increment_id;
		if (increment_id == null)
		{
			increment_id = "";
			}
		var email		 	= myObj[i].email;	
		

        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + id + `"></td>
                                
								<td>` + type + `</td>
                                <td>` + store + `</td>
                                <td>` + increment_id + `</td>
								<td>` + email + `</td>
                                <td>
<center><a onclick="show_email_detail('` + id + `',this)" class="btn btn-info btn-lg"  style='font-size:13px'>
                                    <span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
                                </a></center></td>
                             </tr>`;



      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_29").innerHTML = table_data;
      
      require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
     
     
     
     
                             
                              $('#dtEmailque').DataTable({
                                "order": [
                                  [4, "asc"]
                                ],
                                "lengthMenu": [
                                  [1000, -1],
                                  [1000, "All"]
                                ]
                              });
                              
      
      
      
        				})
				  });	
			        
			        
			        
			    } else {
      document.getElementById("div_content_29").innerHTML = js_translate('There is no record');
    }
		}
		else
		{
			document.getElementById("div_content_29").innerHTML = js_translate(json.msg);
		}
		
	}
	
	get_status_count();
  });
}
function show_pdf(link)
{	
	document.getElementById("pdf_frame").src = link;
	jQuery("#myModal3").modal();
	document.getElementById("ok_print").style.display = "block";
	document.getElementById("ok_noprint").style.display = "block";
}
function sendemail(id)
{
	var lnk = location.protocol + "//" + window.location.hostname + "/code/productionprocess/getdat.php";
		  jQuery.post(lnk,
	  {
	 	m: "sendspecificmail",  
		id: id
	  },
	  function(data, status){
		console.log(data);
		if (data)
		{
			
		}
		
		
		jQuery(".modal:visible").modal('toggle');
		get_emailque_data();
	  });
}
function dontsendmail(id)
{
		var lnk = location.protocol + "//" + window.location.hostname + "/code/productionprocess/getdat.php";
		  jQuery.post(lnk,
	  {
		m:"dontsendmail",  
		id: id
	  },
	  function(data, status){
		console.log(data);
		if (data)
		{
			
		}
		
		
		jQuery(".modal:visible").modal('toggle');
		get_emailque_data();
	  });
}
function show_email_detail(id,obj)
{
	document.getElementById("span_subject").innerHTML = "";
	document.getElementById("span_store").innerHTML = "";
	document.getElementById("span_type").innerHTML = "";
	document.getElementById("span_content").innerHTML = "";
	
	var table_data = "";
	var lnk = location.protocol + "//" + window.location.hostname + "/code/productionprocess/getdat.php"; //ok
	  jQuery.post(lnk,
	  {
		m: "getemaildetail",  
		pr1: id
	  },
	  function(data, status){
		console.log(data);
		if (data)
		{
			json = JSON.parse(data);
			var stat = json.status;
			if (stat == "ok")
			{
				json = json.output[0];
			var noneedpdf = 0;	
			var type    = json.type;

			if (type.indexOf("payment request") !== -1)
			{
				noneedpdf = 1;
			}
            if (type == 'Forgotten Email')
			{
				noneedpdf = 1;
			}			
			var subject = json.subject;
			var type = json.type;
			var storeid = json.storeid;
			
			var mailbody = json.mailbody;
			var file_path = json.pdf_path;
			var increment_id = json.increment_id;
			if (noneedpdf == 0)
			{
				if (file_path)
				{
					var file_link 		= "show_pdf('" + file_path + "')";
					var print_link 		= "sendemail('" + id + "')";
					var noprint_link 	= "dontsendmail('" + id + "')";
					var html = '<span>Pdf file : </span><a onclick=' + file_link + ' class="btn btn-danger">Show pdf file</a><a onclick = ' + noprint_link + ' id="ok_noprint"  class="btn btn-danger" style="float:right;display:none">stop, problem.inform developer</a><a onclick=' + print_link + ' id="ok_print" class="btn btn-success" style="float:right;display:none">ok, can send email</a>';
					document.getElementById("div_pdfpath").innerHTML = html;
				}
				else
				{
					var html = 'There is no pdf file.Contact to the developer';
					document.getElementById("div_pdfpath").innerHTML = html;
				}
				
			}
			else
			{
				
					var print_link 		= "sendemail('" + id + "')";
					var noprint_link 	= "dontsendmail('" + id + "')";
					var html = '<a onclick = ' + noprint_link + ' id="ok_noprint"  class="btn btn-danger" style="float:right;">stop, problem.inform developer</a><a onclick=' + print_link + ' id="ok_print" class="btn btn-success" style="float:right;">ok, can send email</a>';
					document.getElementById("div_pdfpath").innerHTML = html;
				
				
			}
			document.getElementById("span_subject").innerHTML = subject;
			document.getElementById("span_store").innerHTML = storeid;
			document.getElementById("span_type").innerHTML = type;
			document.getElementById("span_content").innerHTML = mailbody;
			}
			
			
			
			
			
			
			
			
			
			
			
			
		}
		
		
		jQuery("#myModal2").modal();
	  });
}

var stringConstructor = "test".constructor;
var arrayConstructor = [].constructor;
var objectConstructor = ({}).constructor;
function whatIsIt(object) {
    if (object === null) {
        return "null";
    }
    if (object === undefined) {
        return "undefined";
    }
    if (object.constructor === stringConstructor) {
        return "String";
    }
    if (object.constructor === arrayConstructor) {
        return "Array";
    }
    if (object.constructor === objectConstructor) {
        return "Object";
    }
    {
        return "don't know";
    }
}


function get_waiting_for_file_data() {

  var table_data = "";
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var link = location.protocol + "//" + window.location.hostname + "/code/productionprocess/getdat.php"; //ok

  document.getElementById("div_content_3").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  jQuery.post(link,
  {
    m: "waitingforfile"
  },
  function(data, status){
	console.log(data);
	if (data)
	{
		 var obj = JSON.parse(data);
		 var stat = obj.status;
		 if (stat == "ok")
		 {
		 
			var  myObj = obj.output;
		
			output = myObj;
			
			    if (myObj.length > 0) {


      table_data += `<div id="div_reload" class="container" style="display:none"><button class="btn btn-success" style="float:right" onclick="reload_waiting_for_dtp()">` + js_translate('Reload Waiting for DTP') + `</button></div>
<table id="dtWaitingforfile" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
							<th>` + js_translate('Billing Company') + `</th>
                            <th>` + js_translate('Image NO') + `</th>
                            <th>` + js_translate('Product Name') + `</th>
                            <th>` + js_translate('Material') + `</th>
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            <th>` + js_translate('Delivery Date') + `</th>
                            <th>` + js_translate('Shipping Method') + `</th>
                  
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {
        var id = myObj[i].id;
        var increment_id = myObj[i].increment_id;
        var customer_note = myObj[i].customer_note;
        var quote_item_id = myObj[i].quote_id;
        var file_link = myObj[i].file_link;
        var thumbnail_file_link = myObj[i].thumbnail_file_link;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var file_id = myObj[i].file_id;
        var file_name = myObj[i].file_name;
        var count = myObj[i].count;
        var product_name = myObj[i].product_name;
        var material = myObj[i].Materiaal;
        var leverdatum = myObj[i].leverdatum;
        var billing_name = myObj[i].billing_name;
        var pmstext = myObj[i].pmstext;
        var shipping_method = myObj[i].shippingmethod;

        if (file_name) {

        }
        file_name = file_name.replace("_", "-");

        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + quote_item_id + `"></td>
                                <td>` + file_name + `/` + count + `</td>
								                <td>` + billing_name + `</td>
                                <td>` + file_name + `</td>
                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>
                                <td>` + leverdatum + `</td>
                                <td>` + shipping_method + `</td>
                         
                                <td>
<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>

<center><a onclick="show_quote_details2(` +  id + `,'` + increment_id + `',this)" class="btn btn-info btn-lg"  style='font-size:13px'>
                                    <span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
                                </a></center></td>
                             </tr>`;



      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_3").innerHTML = table_data;
      
      require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        $(document).ready(function() {
              $('#dtWaitingforfile').DataTable({
                "order": [
                  [4, "asc"]
                ],
                "lengthMenu": [
                  [1000, -1],
                  [1000, "All"]
                ]
              });
     
        })
				  });	
      
      
      
    } else {
		
      document.getElementById("div_content_3").innerHTML = js_translate('There is no record');
    }
		 }
	}
	
  }); 	

  get_status_count();
}

function get_customer_didnt_upload_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_content_4").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var customer_didnt_upload_link = lnk + "code/productionprocess/getdat.php";
  var table_data = "";
   jQuery.post(customer_didnt_upload_link,
  {
    m: "customerdidntupload"
  },
  function(data, status){
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			output = myObj;
			
			    if (myObj.length > 0) {

				  table_data += `<table id="dtCustomerdidntupload" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
						<thead>
						  <tr id="tr_header">
							<th></th>
							<th>` + js_translate('Order NO') + `</th>
							<th>` + js_translate('Image NO') + `</th>
						 
							<th>` + js_translate('Product Name') + `</th>
							<th>` + js_translate('Material') + `</th>
							<th>` + js_translate('Breedte') + `</th>
							<th>` + js_translate('Hoogte') + `</th>
							<th>` + js_translate('Status') + `</th>
							<th></th>
						  </tr>
						</thead>
						<tbody>`;
				  for (var i = 0; i < myObj.length; i++) 
				  {

					var increment_id = myObj[i].increment_id;
					var quote_item_id = myObj[i].quote_id;
					var file_no = myObj[i].file_no;
					var file_link = myObj[i].file_link;
					var thumbnail_file_link = myObj[i].thumbnail_file_link;
					var breedte = myObj[i].Breedte;
					var hoogte = myObj[i].Hoogte;
					var file_id = myObj[i].file_id;
					var file_name = myObj[i].file_name;
					var count = myObj[i].count;
					var status2 = myObj[i].status2;
					var html = myObj[i].html;
					var tbl = myObj[i].table;
					var product_name = myObj[i].product_name;
					var Materiaal = myObj[i].Materiaal;

					if (file_name) {

					}

					var durum_str = "";
					if (file_link == null) {
					  durum_str = js_translate('File is not uploaded');

					} else {
					  if (file_link.length > 5) {
						durum_str = js_translate('File is not accepted by client');
					  } else {
						durum_str = js_translate('File is not uploaded');
					  }




					}



					table_data += `<tr id="tr_` + i + `">
								<td><input type="checkbox" class="form-check-input" id="chk_` + quote_item_id + `"></td>
								<td>` + file_name + `/` + count + `</td>
								<td>` + file_name + `</td>
						   
								<td>` + product_name + `</td>
								<td>` + Materiaal + `</td>
								<td>` + breedte + `</td>
								<td>` + hoogte + `</td>
								<td>` + durum_str + `</td>
								<td><center><a 
				onclick="show_quote_details_customerdidntupload(` + quote_item_id + `,'` + increment_id + `',this,'` + file_link + `','` + thumbnail_file_link + `')" class="btn btn-info btn-lg">
									<span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
								</a></center></td>
							 </tr>`;



				  }
			  table_data += `</tbody></table>`;
			  document.getElementById("div_content_4").innerHTML = table_data;
			  
			  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
			  
                			  $('#dtCustomerdidntupload').DataTable({
                				"order": [
                				  [4, "asc"]
                				],
                				"lengthMenu": [
                				  [1000, -1],
                				  [1000, "All"]
                				]
                			  });
			  
			  })
				  });	
			  
			} 
			else {
			  document.getElementById("div_content_4").innerHTML = js_translate('There is no record');
			}
		}
		else
		{
			document.getElementById("div_content_4").innerHTML = js_translate(json.msg);
		}
	}
  });
  get_status_count();
}




function get_wewilldesign_data() {

  var lnk = location.protocol + "//" + window.location.hostname + "/";
  document.getElementById("div_content_5").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var wewilldesign_link = lnk + "code/productionprocess/getdat.php";
//m:wewilldesign
  var table_data = "";
  
   jQuery.post(wewilldesign_link,
  {
    m: "wewilldesign"
  },
  function(data, status){
	if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			output = myObj;
			    if (myObj.length > 0) 
				{
					  table_data += `<div class='container'>
						  <table id="dtWewilldesign" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
							<thead>
							  <tr id="tr_header">
								<th></th>
								<th>` + js_translate('Order NO') + `</th>
								<th>` + js_translate('Image NO') + `</th>
								<th>` + js_translate('Quote Item Id') + `</th>
								<th>` + js_translate('Breedte') + `</th>
								<th>` + js_translate('Hoogte') + `</th>
								<th></th>
							  </tr>
							</thead>
							<tbody>`;
					  for (var i = 0; i < myObj.length; i++) 
					  {

						var increment_id = myObj[i].increment_id;
						var file_no = myObj[i].file_no;
						var quote_item_id = myObj[i].quote_id;
						var file_link = myObj[i].file_link;
						var thumbnail_file_link = myObj[i].thumbnail_file_link;
						var breedte = myObj[i].Breedte;
						var hoogte = myObj[i].Hoogte;
						var file_id = myObj[i].file_id;
						var file_name = myObj[i].file_name;
						var count = myObj[i].count;
				   
						table_data += `<tr id="tr_` + i + `">
									<td><input type="checkbox" class="form-check-input" id="chk_` + quote_item_id + `"></td>
									<td>` + file_name + `/` + count + `</td>
									<td>` + file_name + `</td>
					   
									<td>` + quote_item_id + `</td>
									<td>` + breedte + `</td>
									<td>` + hoogte + `</td>
									<td><center><a onclick="show_quote_details_wewilldesign(` + quote_item_id + `,this)" class="btn btn-info btn-lg">
										<span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
									</a></center></td>
								 </tr>`;



					  }
				  table_data += `</tbody></table></div>`;
				  document.getElementById("div_content_5").innerHTML = table_data;
				  
				  
			require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
        				    
        				    
				  $('#dtWewilldesign').DataTable({
					"order": [
					  [4, "asc"]
					],
					"lengthMenu": [
					  [1000, -1],
					  [1000, "All"]
					]
				  });
				  
				  
        				})
				  });	
				  
				  
				  
				  
			} 
			else {
				document.getElementById("div_content_5").innerHTML = js_translate('There is no record');
			}
		}
		else
		{
			document.getElementById("div_content_5").innerHTML = js_translate(json.msg);
		}
	}
  }); 
  get_status_count();
}



function get_fileisnotgood_data() {

  var table_data = "";
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  document.getElementById("div_content_6").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var waiting_for_file_link = lnk + "code/productionprocess/getdat.php";
  jQuery.post(waiting_for_file_link,
  {
    m: "fileisnotgood"
  },
  function(data, status){
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			output = myObj;
			    if (myObj.length > 0) {
      table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` + js_translate('Select Action') + `</option>
                              <option value="4">` + js_translate('Send file to Waiting for file') + `</option>
                            </select>
                            <button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` + js_translate('Execute') + `</button></div>`;

      table_data += `<table id="dtFileisnotgood" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Product Name') + `</th>
                            <th>` + js_translate('Material') + `</th>
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            <th></th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var count = myObj[i].count;
        var quote_item_id = myObj[i].quote_id;
        var id = myObj[i].id;
        var file_no = myObj[i].file_no;
        var file_link = myObj[i].file_link;
        var thumbnail_file_link = myObj[i].thumbnail_file_link;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var file_id = myObj[i].file_id;
        var product_name = myObj[i].product_name;
        var material = myObj[i].Materiaal;



        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + id + `"></td>
                                <td>` + increment_id + `/` + count + `</td>
                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>
                                <td><center><a class='btn btn-danger' onclick="show_image(` + id + `,'dtFileisnotgood',16,this)" >` + js_translate("Show Image") + `</a></center></td>
                                <td><center><a onclick="show_quote_details_fileisnotgood(` + id + `,this)" class="btn btn-info btn-lg">
                                    <span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
                                </a></center></td>
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_6").innerHTML = table_data;

  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
    
    
    
    
                              $('#dtFileisnotgood').DataTable({
                                "order": [
                                  [4, "asc"]
                                ],
                                "lengthMenu": [
                                  [1000, -1],
                                  [1000, "All"]
                                ]
                              });
        				})
				  });	
      
      
    } else {
      document.getElementById("div_content_6").innerHTML = js_translate('There is no file to process');
    }
			
		}
		else
		{
			document.getElementById("div_content_6").innerHTML = js_translate('There is no record');
		}
	}
  }); 
  get_status_count();
}





function get_checkforfile_data() {
  var table_data = "";
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  document.getElementById("div_content_7").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var link = lnk + "code/productionprocess/getdat.php";

  jQuery.post(link,
  {
    m: "checkforfile"
  },
  function(data1, status){
	  console.log(data1);
	if (data1)
	{
		data1 = data1.trim();
		var json = JSON.parse(data1);
	
		var stat = json.status;
		if (stat == "ok")
		{
			var myObj = json.output;
			output = myObj;
			    if (myObj.length > 0) {
      table_data += `<table id="dtCheckforfile" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order No') + `</th>
                            <th>` + js_translate('Quote Item Id') + `</th>
                            <th>` + js_translate('Ref No') + `</th>
                           
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            <th>` + js_translate('Product Name') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
                            <th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {
        var id = myObj[i].id;
        var file_no = myObj[i].file_no;
        var increment_id = myObj[i].increment_id;
        var inccode = myObj[i].inccode;
        var customer_note = myObj[i].customer_note;
        var quote_item_id = myObj[i].quote_id;
        var file_link = myObj[i].file_link;
        var thumbnail_file_link = myObj[i].thumbnail_file_link;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var file_id = myObj[i].file_id;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var title = myObj[i].title;
        var ref_no = myObj[i].ref_no;
        var leverdatum = myObj[i].leverdatum;
        var Materiaal = myObj[i].Materiaal;
        var Oplage = myObj[i].Oplage;
        var Productiedagen = myObj[i].Productiedagen;
        var pmstext = myObj[i].pmstext;


        increment_id = increment_id.replace("_", "-");
        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + quote_item_id + `"></td>
                                <td>` + increment_id + `</td>
                                <td>` + id + `</td>
                                <td>` + ref_no + `</td>
                              
                                <td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>
                                <td>` + title + `</td>
                                <td>` + Materiaal + `</td>
                                <td>` + Oplage + `</td>
                                <td>` + created_at + `</td>
                                <td>` + leverdatum + `</td>
                                <td>` + Productiedagen + `</td>
                                



                                <td><center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center><center>

                                  <a  style='font-size:13px' onclick="show_quote_details_checkforfile('` + increment_id + `',` + id + `,` + inccode + `,this)" class="btn btn-info btn-lg">
                                    <span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
                                </a>
                                 
                                
                          </center></td>
                             </tr>`;


      }
      table_data += `</tbody></table>`;



      document.getElementById("div_content_7").innerHTML = table_data;

require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
        				    
        				    
                              $('#dtCheckforfile').DataTable({
                                "order": [
                                  [4, "asc"]
                                ],
                                "lengthMenu": [
                                  [1000, -1],
                                  [1000, "All"]
                                ]
                              });
        				})
				  });	
  
      
      
    } else {
      document.getElementById("div_content_7").innerHTML = js_translate('There is no record');
    }

		}
		else
		{
			var msg  = json.msg;
			document.getElementById("div_content_7").innerHTML = js_translate(msg);
		}
		
	}
    
  });

 
  get_status_count();
}



function get_printed_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var print_ready_link = lnk + "code/productionprocess/getdat.php?id=" + Math.random();
  document.getElementById("div_content_8").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";
  
   jQuery.post(print_ready_link,
  {
    m: "printed"
  },
  function(data1, status)
  {
	  data1 = data1.trim();
	  console.log(data1);
	var json = JSON.parse(data1);

	var stat = json.status;
	if (stat == "ok")
	{
		var myObj = json.output;
		 if (myObj.length > 0) {

      table_data += `<table id="dtPrinted" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%" >
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Ref No<') + `/th>
                            
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Product Name') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
							<th>` + js_translate('Shipping Type') + `</th>
							<th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                           
                             <th></th>
                            <th></th>
                            
                            
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var ref_no = myObj[i].ref_no;
        if (ref_no == null) {
          ref_no = "";
        }
        var quote_id = myObj[i].quote_id;
        var file_no = myObj[i].file_no;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var leverdatum = myObj[i].leverdatum;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var productiadagen = myObj[i].Productiedagen;
        var oplage = myObj[i].Oplage;
        var id = myObj[i].id;
        var product_name = myObj[i].name;
        var material = myObj[i].Materiaal;
        var download_file_link = myObj[i].download_file_link;
        var print_time = myObj[i].print_time;

        increment_id = increment_id.replace("_", "-");

        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + quote_id + `"></td>
                                <td>` + increment_id + `</td>
                                <td>` + ref_no + `</td>
								<td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>
								<td>` + product_name + `</td>
                                <td>` + material + `</td>
                                <td>` + oplage + `</td>
                                <td>` + created_at + `</td>
								<td>` + print_time + `</td>
								<td>` + leverdatum + `</td>
                                <td>` + productiadagen + `</td>
                                
                                <td>
                                    <center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>
                                    <center><a class='btn btn-danger' onclick="show_image(` + id + `,'dtPrinted',16,this)">` + js_translate('Show Image') + `</a></center></td>
                                <td><button class='btn btn-danger' onclick='send_to_confection(` + id + `)'>` + js_translate('Send to Confection') + `</button></td>
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_8").innerHTML = table_data;
      
   require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
      
                              $('#dtPrinted').DataTable({
                                "order": [
                                  [4, "asc"]
                                ],
                                "lengthMenu": [
                                  [1000, -1],
                                  [1000, "All"]
                                ]
                              });
    
        				})
				  });	

      
      
    } else {
      document.getElementById("div_content_8").innerHTML = js_translate('There is record');
    }
  
	}
	else
	{	
		var msg = json.msg;
		document.getElementById("div_content_8").innerHTML = js_translate(msg);
	}
	
  });
  get_status_count();

}




function get_confection_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_9").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";

jQuery.post(print_ready_link,
  {
    m: "confection"
  },
  function(data, status){
		if (data)
		{
			var json = JSON.parse(data); 
			var stat = json.status;
			if (stat == "ok")
			{
				var myObj = json.output;
				
					if (myObj.length > 0) 
					{

					  table_data += `<table id="dtConfection" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
										<thead>
										  <tr id="tr_header">
											<th></th>
											<th>` + js_translate('Order NO') + `</th>
											<th>` + js_translate('Ref No') + `</th>
											
											<th>` + js_translate('Billing Name') + `</th>
											<th>` + js_translate('Shipping Name') + `</th>
											
											<th>` + js_translate('Breedte') + `</th>
											<th>` + js_translate('Hoogte') + `</th>
											
											<th>` + js_translate('Title') + `</th>
											<th>` + js_translate('Materiaal') + `</th>
											<th>` + js_translate('Oplage') + `</th>
											<th>` + js_translate('Created At') + `</th>
											<th>` + js_translate('Shipping Type') + `</th>
											<th>` + js_translate('Leverdatum') + `</th>
											<th>` + js_translate('PD') + `</th>
											
											<th></th>
											<th></th>
										  </tr>
										</thead>
										<tbody>`;
					  for (var i = 0; i < myObj.length; i++) {

						var increment_id = myObj[i].increment_id;
						var ref_no = myObj[i].ref_no;
						if (ref_no == null) {
						  ref_no = "";
						}
						var file_no = myObj[i].file_no;
						var quote_id = myObj[i].quote_id;
						var billing_name = myObj[i].billing_name;
						var shipping_name = myObj[i].shipping_name;
						var created_at = myObj[i].created_at;
						var leverdatum = myObj[i].leverdatum;
						var breedte = myObj[i].Breedte;
						var hoogte = myObj[i].Hoogte;
						var productiadagen = myObj[i].Productiedagen;
						var oplage = myObj[i].Oplage;
						var id = myObj[i].id;
						var product_name = myObj[i].name;
						var material = myObj[i].Materiaal;
						var download_file_link = myObj[i].download_file_link;
						var print_time = myObj[i].print_time;
						var file_number = myObj[i].filenumber;

						var show_image_str = "show_image";

						if (file_number == 2) {
						  show_image_str = "show_image2";
						}
						var confection_finished_str = "setas_confection_finished";
						if (file_number == 2) {
						  confection_finished_str = "setas_confection_finished2";
						}
						increment_id = increment_id.replace("_", "-");

						table_data += `<tr id="tr_` + i + `">
												<td><input type="checkbox" class="form-check-input" id="chk_` + quote_id + `"></td>
												<td>` + increment_id + `</td>
												<td>` + ref_no + `</td>
											  
												<td>` + billing_name + `</td>
												<td>` + shipping_name + `</td>
												
												<td>` + breedte + `</td>
												<td>` + hoogte + `</td>

												<td>` + product_name + `</td>
												<td>` + material + `</td>
												
												<td>` + oplage + `</td>
												<td>` + created_at + `</td>
				<td>` + print_time + `</td>
				<td>` + leverdatum + `</td>
												<td>` + productiadagen + `</td>
												<td>
													<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>
													<center><a class='btn btn-danger' onclick="` + show_image_str + `(` + id + `,'dtConfection',16,this)" >` + js_translate("Show Image") + `</a></center></td>
												
												<td>
													<button class='btn btn-danger' onclick="` + confection_finished_str + `(` + id + `)">` + js_translate("Set as 'Confection finished'") + `</button>
												</td>
												
											 </tr>`;


					  }
					  table_data += `</tbody></table>`;
					  document.getElementById("div_content_9").innerHTML = table_data;
					  
					  
					 require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
					      
					      
        					  $('#dtConfection').DataTable({
        						"order": [
        						  [4, "asc"]
        						],
        						"lengthMenu": [
        						  [1000, -1],
        						  [1000, "All"]
        						]
        					  });
			
        				})
				  });	
					  
					  
					  
					} 
					else 
					{
					  document.getElementById("div_content_9").innerHTML = js_translate('There is record');
					}
			}
			else
			{
				var msg = json.msg;
				document.getElementById("div_content_9").innerHTML = js_translate(msg);
			}
		}
  });
 get_status_count();

}





function get_packaging_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_10").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";

jQuery.post(print_ready_link,
  {
    m: "packaging"
  },
  function(data, status){
	  if (data)
	  {
		  var json = JSON.parse(data);
		  var stat = json.status;
		  if (stat == "ok")
		  {
			var myObj = json.output;
			output = myObj;
			
			   if (myObj.length > 0) {
      table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` + js_translate('Select Action') + `</option>
                              <option value="13">` + js_translate('Print Package Bona') + `</option>
                              <option value="8">` + js_translate('Set as Packaging finished') + `</option>

                            </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` + js_translate('Execute') + `</button></div>`;

      table_data += `<table id="dtPackaging" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th><` + js_translate('Order NO') + `</th>
                            <th style='max-width:100px'>` + js_translate('Ref No') + `</th>
                           
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Title') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
                            <th>` + js_translate('Shipping Type') + `</th>
                            <th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            
                            <th></th>
                            <th></th>
                            <th></th>
              
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var ref_no = myObj[i].ref_no;
        if (ref_no == null) {
          ref_no = "";
        }
        var id = myObj[i].id;
        var file_no = myObj[i].file_no;
        var quote_id = myObj[i].quote_id;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var leverdatum = myObj[i].leverdatum;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var productiadagen = myObj[i].Productiedagen;
        var oplage = myObj[i].Oplage;
        var product_name = myObj[i].name;
        var material = myObj[i].Materiaal;
        var download_file_link = myObj[i].download_file_link;
        var print_time = myObj[i].print_time;
        var filenumber = myObj[i].filenumber;
        var show_image_str = "show_image";
        if (filenumber == 2) {
          show_image_str = "show_image2";
        }

        var set_as_package_finished_str = "set_as_package_finished";
        if (filenumber == 2) {
          set_as_package_finished_str = "set_as_package_finished2";
        }



        var inc2 = increment_id.split("_")[0];


        increment_id = increment_id.replace("_", "-");

        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + quote_id + `"></td>
                                <td style='max-width:200px;overflow:hidden'>` + increment_id + `</td>
                                <td>` + ref_no + `</td>
                               
                                <td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>

                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                
                                <td>` + oplage + `</td>
                                <td>` + created_at + `</td>
								<td>` + print_time + `</td>
								<td>` + leverdatum + `</td>
                                <td>` + productiadagen + `</td>
                                <td>

<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>

<center><a class='btn btn-danger' onclick="` + show_image_str + `(` + id + `,'dtPackaging',17,this)" >` + js_translate("Show Image") + `</a></center></td>
                                
                                <td>
<a class="btn btn-danger" onclick="download_pakbona('` + inc2 + `',this)">` + js_translate('Print Pack List') + `</a>
    <br />
<a class="btn btn-danger" style="margin:5px" target="_blank" onclick="print_label('` + inc2 + `',this)">Print Label</a>
    
    
    </td>
                                <td><button class="btn btn-danger" onclick="` + set_as_package_finished_str + `(` + id + `)">` + js_translate('Set as Package Finished') + `</button></td>
                                
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_10").innerHTML = table_data;
      
      
	  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
        				    
        				    
      $('#dtPackaging').DataTable({
        "order": [
          [4, "asc"]
        ],
        "lengthMenu": [
          [1000, -1],
          [1000, "All"]
        ]
      });
        				})
				  });	
      
      
      
      
    } else {
      document.getElementById("div_content_10").innerHTML = js_translate('There is record');
    }
 

		  }
		  else
		  {
			var msg = json.msg;
			document.getElementById("div_content_10").innerHTML =   msg;
		  }
	  }
	  
	  

  });

  get_status_count();
}

function download_pakbona(increment_id, obj) 
{
    obj.innerHTML = "Please wait";

    jQuery.ajaxSetup({
        cache: false,
    });
	var lnk = location.protocol + "//" + window.location.hostname + "/code/productionprocess/getdat.php";	
    jQuery.post(lnk, {
            inc: increment_id,
			m: "createpakbonapdf"
        },
        function(data, status) {
			if (data)
			{
				var json = JSON.parse(data);
				var stat = json.status;
				if (stat == "ok")
				{
					var spaces_link = json.link;
					obj.innerHTML = "File has been created.";
					obj.href = spaces_link;
					obj.setAttribute("target","_blank");
					obj.removeAttribute("onclick");
					obj.click();
				}
			}
	    });
}

function get_delivery_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_11").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";


  jQuery.post(print_ready_link,
  {
    m: "delivery"
  },
  function(data, status){
	  if (data)
	  {
		  var json = JSON.parse(data);
		  var stat = json.status;
		  
		  if (stat == "ok")
		  {
			  var myObj = json.output;
			      if (myObj.length > 0) {
      table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` + js_translate('Select Action') + `</option>
                              <option value="31">` + js_translate('Set as delivered') + `</option>
                            </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` + js_translate('Execute') + `</button></div>`;

      table_data += `<table id="dtDelivery" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Ref No') + `</th>
                            
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Title') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
							<th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            
                            <th>` + js_translate('Postcode') + `</th>
                            <th>` + js_translate('City') + `</th>
                            <th>` + js_translate('Delivery Type') + `</th>
                            <th></th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var ref_no = myObj[i].ref_no;
        if (ref_no == null) {
          ref_no = "";
        }
        var file_no = myObj[i].file_no;
		
        var quote_id = myObj[i].quote_id;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var leverdatum = myObj[i].leverdatum;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var productiadagen = myObj[i].Productiedagen;
        var oplage = myObj[i].Oplage;
        var id = myObj[i].id;
        var product_name = myObj[i].name;
        var material = myObj[i].Materiaal;
        var download_file_link = myObj[i].download_file_link;
        var print_time = myObj[i].print_time;
        var postcode = myObj[i].postcode;
        var city = myObj[i].city;
        var delivery_type = myObj[i].shipping_method;
        var shipping_type = myObj[i].shipping_type;

        if (delivery_type == 'dhl2_dhl2') {
          delivery_type = 'childstore';
        }

        if (delivery_type == 'dhlparcel_DOOR') {
          delivery_type = 'Dhl Parcel';
        }

        if (delivery_type == 'flatrate_flatrate') {
          delivery_type = 'Pickup';
        }
        var filenumber = myObj[i].filenumber;
        var show_image_str = "show_image";
        if (filenumber == 2) {
          show_image_str = "show_image2";
        }

        increment_id = increment_id.replace("_", "-");

        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + id + `"></td>
                                <td style="font-size:11px">` + increment_id + `</td>
                                <td>` + ref_no + `</td>
                         
                                <td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>

                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                
                                <td>` + oplage + `</td>
                                <td>` + created_at + `</td>
 <td>` + leverdatum + `</td>
                                <td>` + productiadagen + `</td>
                               
                                <td>` + postcode + `</td>
                                <td>` + city + `</td>
                                <td>` + delivery_type + `</td>
                                <td>
<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>
                                    <center><a class='btn btn-danger' onclick="` + show_image_str + `(` + id + `,'dtDelivery',18,this)" >` + js_translate("Show Image") + `</a></center></td>
                                <td><center><a onclick="show_quote_details_delivery(` + id  + `,this,'` + shipping_type + `')" class="btn btn-info btn-lg">
                                    <span class="glyphicon glyphicon-menu-down"></span> ` + js_translate('Show Details') + `
                                </a></center></td>
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_11").innerHTML = table_data;
      
      require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
          
      $('#dtDelivery').DataTable({
        "order": [
          [4, "asc"]
        ],
        "lengthMenu": [
          [1000, -1],
          [1000, "All"]
        ]
      });
      
			 })
				  });	
      
      
    } else {
      document.getElementById("div_content_11").innerHTML = js_translate('There is no printed file');
    }
  
  
		  }
		  else
		  {
			   document.getElementById("div_content_11").innerHTML = json.msg;
		  }
	  }

  });



  get_status_count();

}


function get_deliveredtologistic_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_12").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";
  jQuery.post(print_ready_link,
  {
    m: "deliveredtologistic"
  },
  function(data, status){
	if (data)
	{
        
        console.log(data);
		var json = JSON.parse(data);
		var stat = json.status;
		if (stat == "ok")
		{
			var myObj = json.output;
      console.log(myObj);
			
			    if (myObj.length > 0) 
				{
						table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` + js_translate('Select Action') + `</option>
                              <option value="41">` + js_translate('Set as completed') + `</option>
                            </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` + js_translate('Execute') + `</button></div>`;

						table_data += `<table id="dtDeliveredtologistic" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Ref No') + `</th>
                           
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Title') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('City') + `</th>
                            <th>` + js_translate('Postcode') + `</th>
  	                      
                            <th>` + js_translate('Created At') + `</th>
                            
                            <th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            
                            <th></th>
                            <th></th>
                            <th></th>
                       
                                                    </tr>
                        </thead>
                        <tbody>`;
		for (var i = 0; i < myObj.length; i++) 
		{

			var increment_id = myObj[i].increment_id;

			var increment_id2 = increment_id.split("/")[0];

			var ref_no = myObj[i].ref_no;
			if (ref_no == null) {
			  ref_no = "";
			}

			var file_no = myObj[i].file_no;
      var id = myObj[i].id;
			var quote_id = myObj[i].quote_id;
			var billing_name = myObj[i].billing_name;
			var shipping_name = myObj[i].shipping_name;
			var created_at = myObj[i].created_at;
			var leverdatum = myObj[i].leverdatum;
			var breedte = myObj[i].Breedte;
			var hoogte = myObj[i].Hoogte;
			var productiadagen = myObj[i].Productiedagen;
			var oplage = myObj[i].Oplage;
			var id = myObj[i].id;
			var product_name = myObj[i].name;
			var material = myObj[i].Materiaal;
			var download_file_link = myObj[i].download_file_link;
			var print_time = myObj[i].print_time;
			var shipping_method = myObj[i].shipping_method;
			var city = myObj[i].city;
			var postcode = myObj[i].postcode;

			var dhl_barcode = "";
			var complete_str = "";


			if (shipping_method == 'dhl') {
			  var onclick_dhl = "show_dhl('" + increment_id2 + "')";
			  dhl_barcode = "<button class='btn btn-danger' onclick=" + onclick_dhl + ">DHL Barcode</button>";
			}

			if (shipping_method == 'transmission') {
              var lnk = "https://apisn.alisener.com.tr/code/ship/transmission/transmissionlabel_" + increment_id2 + ".pdf"; 
             
			  //var lnk = location.protocol + "//" + window.location.hostname + "/service/transmission/label_" + increment_id2 + ".pdf";
			  dhl_barcode = "<a class='btn btn-danger' href='" + lnk + "' download>Transmission Barcode</a>";
			}

			if (shipping_method == 'dhl2_dhl2') {
			  complete_str = `<button class="btn btn-success" onclick="set_complete('` + id + `')">` + js_translate('Manuel complete') + `</button>`;
			}
			if (shipping_method == 'pickup') {
			  complete_str = `<button class="btn btn-success" onclick="set_complete('` + id + `')">` + js_translate('Pickup complete') + `</button>`;
			}
			var filenumber = myObj[i].filenumber;
			var show_image_str = "show_image";

			if (filenumber == 2) {
			  show_image_str = "show_image2";
			}

			increment_id = increment_id.replace("_", "-");

			table_data += `<tr id="tr_` + i + `">
									<td><input type="checkbox" class="form-check-input" id="chk_` + quote_id + `"></td>
									<td>` + increment_id + `</td>
									<td>` + ref_no + `</td>
									
									<td>` + billing_name + `</td>
									<td>` + shipping_name + `</td>
									
									<td>` + breedte + `</td>
									<td>` + hoogte + `</td>

									<td>` + product_name + `</td>
									<td>` + material + `</td>
									
									<td>` + oplage + `</td>
									<td>` + city + `</td>
									<td>` + postcode + `</td>
									
									<td>` + created_at + `</td>
								   
									<td>` + leverdatum + `</td>
									<td>` + productiadagen + `</td>
				   <td>
					<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>
					<center><a class='btn btn-danger' onclick="` + show_image_str + `(` + id + `,'dtDeliveredtologistic',18,this)" >` + js_translate("Show Image") + `</a></center></td>
									<td>` + dhl_barcode + `</td>
									<td>` + complete_str + `</td>
								   
								 </tr>`;


      }
		  table_data += `</tbody></table>`;
		  document.getElementById("div_content_12").innerHTML = table_data;
		  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {

		      
		  $('#dtDeliveredtologistic').DataTable({
			"order": [
			  [4, "asc"]
			],
			"lengthMenu": [
			  [1000, -1],
			  [1000, "All"]
			]
		  });
        				})
				  });	
		  
    } 
	else 
	{
      document.getElementById("div_content_12").innerHTML = js_translate('There is no record');
  
		}
		}
	}
  });
  get_status_count();

}




function get_completed_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";
  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_13").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";
  jQuery.post(print_ready_link,
  {
    m: "completed"
  },
  function(data, status){
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			
			    if (myObj.length > 0) {
      /*  table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` + js_translate('Select Action') + `</option>
                              <option value="41">`  + js_translate('Set as completed') + `</option>
                            </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` + js_translate('Execute') + `</button></div>`;*/

      table_data += `<table id="dtCompleted" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Ref No') + `</th>
                          
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Title') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
							<th>` + js_translate('Shipping Type') + `</th>
							<th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            <th></th>
                            
                            
                          
                                                    </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var ref_no = myObj[i].ref_no;
        if (ref_no == null) {
          ref_no = "";
        }
        var file_no = myObj[i].file_no;

        var id = myObj[i].id;
        var quote_id = myObj[i].quote_id;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var leverdatum = myObj[i].leverdatum;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var productiadagen = myObj[i].Productiedagen;
        var oplage = myObj[i].Oplage;
        var id = myObj[i].id;
        var product_name = myObj[i].name;
        var material = myObj[i].Materiaal;
        var download_file_link = myObj[i].download_file_link;
        var print_time = myObj[i].print_time;
        var filenumber = myObj[i].filenumber;
        var show_image_str = "show_image";
        if (filenumber == 2) {
          show_image_str = "show_image2";
        }


        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + id + `"></td>
                                <td>` + increment_id + `</td>
                                <td>` + ref_no + `</td>
                           
                                <td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>

                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                
                                <td>` + oplage + `</td>
                                <td>` + created_at + `</td>
								<td>` + print_time + `</td>
								<td>` + leverdatum + `</td>
                                <td>` + productiadagen + `</td>
                               
                               <td>
<center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center>

<center><a class='btn btn-danger' onclick="` + show_image_str + `(` + id + `,'dtCompleted',16,this)" >` + js_translate("Show Image") + `</a></center></td> 
                               
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_13").innerHTML = table_data;
      
     	  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {

          
      $('#dtCompleted').DataTable({
        "order": [
          [4, "asc"]
        ],
        "lengthMenu": [
          [1000, -1],
          [1000, "All"]
        ]
      });
			 })
				  });	
      
      
    } else {
      document.getElementById("div_content_13").innerHTML = js_translate('There is no record');
    }
		}
		else
		{
			document.getElementById("div_content_13").innerHTML = js_translate(json.msg);
		}
	}
  });
  get_status_count();
}




function get_exactpendinginvoices_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  document.getElementById("div_content_14").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";
  var pendingpayment_link = lnk + "code/productionprocess/getdat.php";

  var table_data = "";
  jQuery.post(pendingpayment_link,
  {
    m: "exactpendinginvoices"
  },
  function(data, status){
	if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		if (stat == "ok")
		{
			myObj = json.output;
			output = myObj; 
			    if (myObj.length > 0) {

					  table_data += `<table id="dtPendinginvoices" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
							<thead>
							  <tr id="tr_header">
								<th>` + js_translate('ID') + `</th>
								<th>` + js_translate('Increment ID') + `</th>
								<th>` + js_translate('Type') + `</th>
								<th>` + js_translate('Discount') + `</th>
								<th></th>
							  </tr>
							</thead>
							<tbody>`;
					  for (var i = 0; i < myObj.length; i++) {

						var increment_id = myObj[i].increment_id;
						if (increment_id == null) {
						  increment_id = "";
						}

						var id = myObj[i].id;
						var typee = myObj[i].typee;
						var discount = myObj[i].discount;
						var type_str = "";
						if (typee == "0") {
						  type_str = "Sales Invoice";
						}
						if (typee == "1") {
						  type_str = "Credit Limit";
						}
						if (typee == "2") {
						  type_str = "Credit Invoice";
						}

						table_data += `<tr id="tr_` + i + `">
									<td>` + id + `</td>
									<td>` + increment_id + `</td>
									<td>` + type_str + `</td>
									<td>` + discount + `</td>
									<td><center><button class='btn btn-success' onclick="send_invoice_to_exact('` + id + `')">` + js_translate('Send Sales Enty to Exact Directly') + `</button></center></td>
								 </tr>`;
					  }
					  table_data += `</tbody></table>`;
					  document.getElementById("div_content_14").innerHTML = table_data;
					  
					    require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
					  $('#dtExactpendinginvoices').DataTable({
						"order": [
						  [4, "asc"]
						],
						"lengthMenu": [
						  [1000, -1],
						  [1000, "All"]
						]
					  });
					  
					  
					  
        				 })
				  });	
				
					  
			} else 
			{
				document.getElementById("div_content_14").innerHTML = js_translate('There is record');
			}
			
		}
		else
		{
			document.getElementById("div_content_14").innerHTML = js_translate(json.msg);
		}
	}  
  });
  get_status_count();
}



function get_adminactions_data() {
  var html = `<div style='width:300px'><div class="form-group">
                    <label for="act_id">ID : </label>
                    <input type="text" autocomplete="off" class="form-control" id="act_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Id') + `">
                   
                </div>
                <div class="form-group">
                <label for="sel1">Status : </label>
                        <select class="form-control" id="sel1">
                            <option value="0">` + js_translate('Pending Payment') + `</option>
                            <option value="1">` + js_translate('No Credit Limit') + `</option>
                            <option value="2">` + js_translate('Waiting for DTP') + `</option>
                            <option value="3">` + js_translate('Not uploaded/Not accepted') + `</option>
                            <option value="4">` + js_translate('We will design') + `</option>
                            <option value="5">` + js_translate('Bad File Quality') + `</option>
                            <option value="6">` + js_translate('Check for file') + `</option>
                            <option value="7">` + js_translate('Printed') + `</option>
                            <option value="8">` + js_translate('Confection') + `</option>
                            <option value="9">` + js_translate('Packaging') + `</option>
                            <option value="10">` + js_translate('Delivery') + `</option>
                            <option value="11">` + js_translate('Delivered to Logistics') + `</option>
                            <option value="12">` + js_translate('Cancel') + `</option>
                            <option value="13">` + js_translate('Completed') + `</option>
                        </select>
                </div>
                <button type="button" class="btn btn-primary" onclick="set_admin_action()">` + js_translate('Submit') + `</button></div>`;
  document.getElementById("div_content_15").innerHTML = html;
}


function get_cancel_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_16").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";

  jQuery.post(print_ready_link,
  {
    m: "cancel"
  },
  function(data, status){
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			
			    if (myObj.length > 0) {
      /*  table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` +  js_translate('Select Action') + `</option>
                              <option value="41">` +  js_translate('Set as completed') + `</option>
                            </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` +  js_translate('Execute') + `</button></div>`;*/

      table_data += `<table id="dtCancel" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Ref No') + `</th>
                           
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Title') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
                            <th>` + js_translate('Shipping Type') + `</th>
                            <th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            <th></th>
                          
                                                    </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var ref_no = myObj[i].ref_no;
        if (ref_no == null) {
          ref_no = "";
        }
        var quote_id = myObj[i].quote_id;
        var file_no = myObj[i].file_no;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var leverdatum = myObj[i].leverdatum;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var productiadagen = myObj[i].Productiedagen;
        var oplage = myObj[i].Oplage;
        var id = myObj[i].id;
        var product_name = myObj[i].name;
        var material = myObj[i].Materiaal;
        var download_file_link = myObj[i].download_file_link;
        var print_time = myObj[i].print_time;



        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + quote_id + `"></td>
                                <td>` + increment_id + `</td>
                                <td>` + ref_no + `</td>
                             
                                <td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>

                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                
                                <td>` + oplage + `</td>
                                <td>` + created_at + `</td>
								<td>` + print_time + `</td>
								<td>` + leverdatum + `</td>
                                <td>` + productiadagen + `</td>
                                
                                <td><center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center></td>
                               
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_16").innerHTML = table_data;
  
  
  
  
  	  require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
        				    
      $('#dtCancel').DataTable({
        "order": [
          [4, "asc"]
        ],
        "lengthMenu": [
          [1000, -1],
          [1000, "All"]
        ]

      });
        				})
				  });	
      
    } else {
      document.getElementById("div_content_16").innerHTML = js_translate('There is record');
    }
		}
		else
		{
			document.getElementById("div_content_16").innerHTML = js_translate(json.msg);
		}
	}
  });
  get_status_count();
}




function get_return_data() {
  var lnk = location.protocol + "//" + window.location.hostname + "/";

  var print_ready_link = lnk + "code/productionprocess/getdat.php";
  document.getElementById("div_content_17").innerHTML = "<center style='line-height:200px'><img src='" + lnk + "code/images/ajax-loader.gif' /></center>";

  var table_data = "";
  
   jQuery.post(print_ready_link,
  {
    m: "return"
  },
  function(data, status){
    if (data)
	{
		var json = JSON.parse(data);
		var stat = json.status;
		
		if (stat == "ok")
		{
			var myObj = json.output;
			
			    
    if (myObj.length > 0) {
      /*  table_data += `<div style="float:right;margin:10px;clear:both;width:auto;">
                            <select class="form-control" style="width:auto;float:left">
                              <option value="0">` +  js_translate('Select Action') + `</option>
                              <option value="41">` +  js_translate('Set as completed') + `</option>
                            </select><button class="btn btn-success" onclick="execute(this)" style="width:auto;float:right">` +  js_translate('Execute') + `</button></div>`;*/

      table_data += `<table id="dtReturn" class="table table-hover table-striped table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                          <tr id="tr_header">
                            <th></th>
                            <th>` + js_translate('Order NO') + `</th>
                            <th>` + js_translate('Ref No') + `</th>
                           
                            <th>` + js_translate('Billing Name') + `</th>
                            <th>` + js_translate('Shipping Name') + `</th>
                            
                            <th>` + js_translate('Breedte') + `</th>
                            <th>` + js_translate('Hoogte') + `</th>
                            
                            <th>` + js_translate('Title') + `</th>
                            <th>` + js_translate('Materiaal') + `</th>
                            <th>` + js_translate('Oplage') + `</th>
                            <th>` + js_translate('Created At') + `</th>
							<th>` + js_translate('Shipping Type') + `</th>
							<th>` + js_translate('Leverdatum') + `</th>
                            <th>` + js_translate('PD') + `</th>
                            <th></th>
                            
                          
                                                    </tr>
                        </thead>
                        <tbody>`;
      for (var i = 0; i < myObj.length; i++) {

        var increment_id = myObj[i].increment_id;
        var ref_no = myObj[i].ref_no;
        if (ref_no == null) {
          ref_no = "";
        }
        var file_no = myObj[i].file_no;
        var quote_id = myObj[i].quote_id;
        var billing_name = myObj[i].billing_name;
        var shipping_name = myObj[i].shipping_name;
        var created_at = myObj[i].created_at;
        var leverdatum = myObj[i].leverdatum;
        var breedte = myObj[i].Breedte;
        var hoogte = myObj[i].Hoogte;
        var productiadagen = myObj[i].Productiedagen;
        var oplage = myObj[i].Oplage;
        var id = myObj[i].id;
        var product_name = myObj[i].name;
        var material = myObj[i].Materiaal;
        var download_file_link = myObj[i].download_file_link;
        var print_time = myObj[i].print_time;



        table_data += `<tr id="tr_` + i + `">
                                <td><input type="checkbox" class="form-check-input" id="chk_` + quote_id + `"></td>
                                <td>` + increment_id + `</td>
                                <td>` + ref_no + `</td>
                               
                                <td>` + billing_name + `</td>
                                <td>` + shipping_name + `</td>
                                
                                <td>` + breedte + `</td>
                                <td>` + hoogte + `</td>

                                <td>` + product_name + `</td>
                                <td>` + material + `</td>
                                
                                <td>` + oplage + `</td>
                                <td>` + created_at + `</td>
								<td>` + print_time + `</td>
								<td>` + leverdatum + `</td>
                                <td>` + productiadagen + `</td>
                                <td><center><a class='btn btn-success' style='margin-bottom:10px' onclick="show_chat('` + increment_id + `')">Chat</a></center></td>
                                
                               
                             </tr>`;


      }
      table_data += `</tbody></table>`;
      document.getElementById("div_content_17").innerHTML = table_data;
      
      
    require(['jquery','Alisener_Productionprocess/js/jquery.dataTables.min'], function($, $t){
        				$(document).ready(function() {
        				    
        				    
          $('#dtReturn').DataTable({
            "order": [
              [4, "asc"]
            ],
            "lengthMenu": [
              [1000, -1],
              [1000, "All"]
            ]
          });
          
        				})
				  });	
      
      
    } else {
      document.getElementById("div_content_17").innerHTML = js_translate('There is no printed file');
    }
	
	
		}
		else
		{
			 document.getElementById("div_content_17").innerHTML = js_translate(json.msg);
		}
	}
  });
  get_status_count();
}

function get_searchandprint_data() {
  var html = `<div class="form-group">
                    <label for="act_id">` + js_translate('Invoice Number') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_invoice_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Invoice No') + `">
                   
                </div>
                <div class="form-group">
                    <label for="act_id">` + js_translate('Order Number') + ` : </label>
                    <input type="text" autocomplete="off" class="form-control" id="inp_order_id" aria-describedby="emailHelp" placeholder="` + js_translate('Enter Order No') + `">
                   
                </div>
					<button type="button" class="btn btn-primary" onclick="search_print()">` + js_translate('Submit') + `</button>
						<div style='clear:both'></div>
					<br>
					<div style='width:100%;height:200px;' id="div_search_result"></div>
						
						
						
						</div>`;
  document.getElementById("div_content_18").innerHTML = html;
}
