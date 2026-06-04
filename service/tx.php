<html>
  <head>
    <title>Href Attribute Example</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.2.0/socket.io.js"></script>

  </head>
  <body>

    <script type="text/javascript">
      var socket = io('http://164.90.206.181:5000');

        // socket'te ki posts event'ını dinliyoruz, gelirse konsola yazdırıp bakacağız
        socket.on('posts', function (data) {
            console.log(data);
        });

        // eğer client tarafından socket'in posts event'ına daha göndermek isteseydik yine emit'i kullanacaktık
        socket.emit('posts', {
            'id': 5,
            'title': 'Test',
            'content': 'bu bir tesstir',
            'date': '2019-08-11 12:00:00'
        });
    </script>
  </body>
</html>