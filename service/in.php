<?php
      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();


?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Title of the document</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  
</head>

<body>
 <div class="form-group">
  <label for="usr_email">Company Email Address for Invoice:</label>
  <input type="text" class="form-control" id="usr_email">
</div>

  <label for="usr_company">Company:</label>
  <input type="text" class="input" id="usr_company">

  
 
  <label for="usr_firstname">Firstname:</label>
  <input type="text" class="input" id="usr_firstname">

  <label for="usr_lastname">Lastname:</label>
  <input type="text" class="input" id="usr_lastname">  
  
  
  <label for="usr_taxnumber">Tax Number:</label>
  <input type="text" class="input" id="usr_taxnumber">  
  <br>
    <br>
  
  <label for="usr_street">Street:</label>
  <input type="text" class="input" id="usr_street" style="width:30%">  
  
    <label for="usr_city">City:</label>
  <input type="text" class="input" id="usr_city">  
  
    <label for="usr_country">Country:</label>
  <select id="usr_country">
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
  
  
    <label for="usr_postcode">Postcode:</label>
  <input type="text" class="input" id="usr_postcode">  
  
      <label for="usr_tel">Telephone:</label>
  <input type="text" class="input" id="usr_tel"> 
  
  <br>
  
  
  
 <div class="form-group">
  <label for="usr_products">Products :</label>
</div>
  
<div id="div_products">
    <table class="table" id="tr_products">
      <thead>
         <tr>
            <th></th>
            <th>Referentie</th>
            <th>Oplage</th>
            <th>Omschrijving</th>
            <th>Bedrag</th>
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
   
<button class="btn btn-danger" onclick="add_product_line()">Add Product Line</button> 
  
<button class="btn btn-danger" onclick="cal_total()">Calculate total</button>  
<button class="btn btn-success" style="float:right" onclick="create_invoice()">Create  Invoice</button>  
  
  
<script>
  function add_product_line(){
      var tr_count = document.getElementById("tr_products").getElementsByTagName("tr").length;
      var table = document.getElementById("tr_products");

        // Create an empty <tr> element and add it to the 1st position of the table:
        var row_index = tr_count;

        var row = table.insertRow( row_index - 1);

        // Insert new cells (<td> elements) at the 1st and 2nd position of the "new" <tr> element:
        var cell1 = row.insertCell(0);
        var cell2 = row.insertCell(1);
        var cell3 = row.insertCell(2);
        var cell4 = row.insertCell(3);
        var cell5 = row.insertCell(4);

        // Add some text to the new cells:
        cell1.innerHTML = "<button class='btn btn-danger' onclick='delete_line(this)'>-</button>";
        cell2.innerHTML = "<input type='text' class='form-control input-lg' placeholder='Write your reference' />";
        cell3.innerHTML = "<input type='text' placeholder='Oplage' />";
        cell4.innerHTML = "<input type='text' class='form-control input-lg' placeholder='Write Description' />";
        cell5.innerHTML = "<input type='number' class='input' placeholder='Total' />";
    
  }
  function delete_line(obj){
        var index = obj.parentNode.parentNode.rowIndex;
    
        document.getElementById("tr_products").deleteRow(index);
        cal_total();
  }
  function cal_total(){
        var tr_s = document.getElementById("tr_products").getElementsByTagName("tr");
        var gen_toplam = 0;
        for (var i = 1;i < tr_s.length;i++){
               var tot1 =  tr_s[i].getElementsByTagName("td")[4]; 
               if (tot1.getElementsByTagName("input").length > 0){
                 var tot = parseFloat(tot1.getElementsByTagName("input")[0].value);
                               if (isNaN(tot)){
                tot = 0;
              }
               

                gen_toplam += tot;
               } 
              
          
          

          
        }

      document.getElementById("td_gen_toplam").innerHTML = gen_toplam.toFixed(2);
  }
  
  function create_invoice(){

      var hata = 0;
    
     
    
      var usr_mail = document.getElementById("usr_email").value; ///
  var usr_company = document.getElementById("usr_company").value;  ///
  var usr_firstname = document.getElementById("usr_firstname").value; ///   
  var usr_lastname = document.getElementById("usr_lastname").value; //
  var usr_street = document.getElementById("usr_street").value;///  
  var usr_city = document.getElementById("usr_city").value;  ///
  var usr_country = document.getElementById("usr_country").value;  
  var usr_postcode = document.getElementById("usr_postcode").value;   
  var usr_tel = document.getElementById("usr_tel").value; 
  var usr_taxnumber =   document.getElementById("usr_taxnumber").value; 
    
    
       var jss = '{"email":"' + usr_mail + '","company":"' + usr_company + '","firstname":"' + usr_firstname + '","lastname":"' + usr_lastname + '",';
           jss += '"street":"' + usr_street + '","city":"' + usr_city + '","country":"' + usr_country + '","postcode":"' + usr_postcode + '","tel":"' + usr_tel + '","taxnumber":"' + usr_taxnumber + '",';    
       
       
       jss += '"urunler" : [';
      
      if (usr_mail.length == 0){
          hata = hata + 1;
      }
      if (usr_company.length == 0){
          hata = hata + 1;
      }
      if (usr_street.length == 0){
          hata = hata + 1;
      }
      if (usr_city.length == 0){
          hata = hata + 1;
      }
      if (usr_postcode.length == 0){
          hata = hata + 1;
      }
    
       var tr_s = document.getElementById("tr_products").getElementsByTagName("tr");
        for (var i = 1;i < tr_s.length - 1;i++){
            var ref_val =   tr_s[i].getElementsByTagName("td")[1].getElementsByTagName("input")[0].value;
            var adet_val = tr_s[i].getElementsByTagName("td")[2].getElementsByTagName("input")[0].value;
            if (adet_val.length == 0){
                hata = hata + 1;
            }
            var urun_val = tr_s[i].getElementsByTagName("td")[3].getElementsByTagName("input")[0].value;
            if (urun_val.length == 0){
                hata = hata + 1;
            }
            var satir_val = tr_s[i].getElementsByTagName("td")[4].getElementsByTagName("input")[0].value;
            if (satir_val.length == 0){
                hata = hata + 1;
            }
            var prr = '{"reference":"' + ref_val + '","adet":"' + adet_val + '","urun_adi":"' + urun_val + '","satir_toplami":"' + satir_val + '"},';
            jss += prr;
       }
    
    if (usr_country !== 'NL'){
        if (usr_taxnumber.length == 0){
              alert("Tax number is required for the countries except Netherlands");
        }
      else{
                        if (hata > 0){
              alert("You have some errors. Please control fields and create invoice again");
            }
    
   
            if (hata == 0){



              jss += ']}';
              jss = jss.replace(',]',']');

           

                var link = "<?php $baseurl = Mage::getBaseUrl();echo $baseurl; ?>productionprocess/index/createmanualinvoice";




                jQuery.post(link,
                    {
                      data: jss
                    },
                    function(data, status){
                      alert("Data: " + data + "\nStatus: " + status);
                    });


            }
      } 
    }
    else{
      if (hata > 0){
           alert("You have some errors. Please control fields and create invoice again");
      }
    
   
      if (hata == 0){
        
        
        
        jss += ']}';
        jss = jss.replace(',]',']');
        
  
        
          var link = "<?php $baseurl = Mage::getBaseUrl();echo $baseurl; ?>productionprocess/index/createmanualinvoice";
        
     
        
        
          jQuery.post(link,
              {
                data: jss
              },
              function(data, status){
                alert("Data: " + data + "\nStatus: " + status);
              });
        
        
      }

    }
    

    
    
    
      
    
    
    
  }
  
  
  
</script>  
</body>

</html>