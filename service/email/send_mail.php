<!DOCTYPE html>
<html>
<head>
<title>Send email</title>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
      <h2>Send Mail</h2>
      <form class="form-inline" action="/action_page.php">
          <div class="form-group">
            <label for="email">Order ID:</label>
            <input type="email" class="form-control" id="order_id">
          </div>
    
          <button type="button" class="btn btn-danger" onclick="prepare_order_mail()">Prepare Order PDF</button>
        </form>
  </div>

  <div class="container" id="div_result">
  
  
  </div>

  <script>
      function prepare_order_mail()
    {
        document.getElementById("div_result").innerHTML = "";
      
        var order_id = document.getElementById("order_id").value.trim();
        var link = "https://ttrepro.nl/service/orderx.php";
      
        
         $.post(link,
          {
            oid: order_id
          },
          function(data, status){
           if (data)
           {
             var html = "<a class='btn btn-success' href='https://ttrepro.nl/media/pdf/order_" + order_id + ".pdf' download>Download Order PDF</a>";
             html += "&nbsp;&nbsp;<a onclick='send_email()' class='btn btn-success'>Send Mail</a>";
             document.getElementById("div_result").innerHTML = html;
           }

          });
      
      
    }
    
    function send_email()
    {
       
        var order_id = document.getElementById("order_id").value.trim();
        var link = "https://ttrepro.nl/emailsend/index/sendelasticordermail";
      
        
         $.post(link,
          {
            oid: order_id
          },
          function(data, status){
           
             var html = "Email has been sended";
             document.getElementById("div_result").innerHTML = html;
         

          });
    }
  
  
  </script>
  
  
  
  
</body>
</html>