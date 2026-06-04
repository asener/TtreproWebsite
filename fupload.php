<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Dropzone S3 Upload</title>  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.js"></script>  
    <script src="https://sdk.amazonaws.com/js/aws-sdk-2.283.1.js"></script> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        body
        {
            margin: 0;
            
        }
        .dropzone .dz-message 
        {
            margin: 5.3em 0 !important;
            border: none !important;
        }
        .dropzone
        {
            border: none !important;
        }
    </style>
</head>  
<body>  
    <!-- Dropzone Form -->  
    <form action="/" class="dropzone" id="myDropzone"></form>  

    <ul id="fileList"></ul>  

    <script>  
        // Configure AWS SDK  
        function formatDate() {  
            const now = new Date();  
        
            // Gün, ay, yıl, saat, dakika ve saniyeyi al  
            const day = String(now.getDate()).padStart(2, '0'); // Gün  
            const month = String(now.getMonth() + 1).padStart(2, '0'); // Ay (0'dan başladığı için +1 ekliyoruz)  
            const year = now.getFullYear(); // Yıl  
            const hours = String(now.getHours()).padStart(2, '0'); // Saat  
            const minutes = String(now.getMinutes()).padStart(2, '0'); // Dakika  
            const seconds = String(now.getSeconds()).padStart(2, '0'); // Saniye  
        
            // Formatı birleştir  
            const formattedDate = `${day}_${month}_${year}_${hours}_${minutes}_${seconds}`;  
            return formattedDate;  
        }  



          function generateUUID() {  
            return (formatDate() + '_xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx').replace(/[xy]/g, function(c) {  
                var r = Math.random() * 16 | 0,  
                    v = c === 'x' ? r : (r & 0x3 | 0x8);  
                return v.toString(16);  
            });  
        }  
  
        const accessKey = 'DO009266L848K2LVEGQM';
        const secretKey = '2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI';
        const spacesEndpoint = new AWS.Endpoint('ams3.digitaloceanspaces.com'); // DigitalOcean Spaces'in bölge URL'si
        const s3 = new AWS.S3({
                    endpoint: spacesEndpoint,
                    accessKeyId: accessKey,
                    secretAccessKey: secretKey
                  });
                  
      
        const bucketName = 'otherspaces';  

        // Initialize Dropzone  
        Dropzone.options.myDropzone = {  
            autoProcessQueue: false, // Prevent Dropzone from auto-submitting the file  y
            addRemoveLinks: true,
            init: function() {  
                var myDropzone = this;  

                myDropzone.on("addedfile", function(file) {  
                    // Handle added file  
                    myDropzone.processFile(file); // Process the file manually  
                });  

                myDropzone.on("sending", function(file, xhr, formData) {  
                    // Prevent submitting the form  
                    xhr.abort();  
                });  

                myDropzone.on("processing", function(file) {  
                    // Customize AWS S3 upload parameters 
                    //const uuid = generateUUID();
                    
                    const uuid = file.upload.uuid;
                    const fileExtension = file.name.split('.').pop(); // Dosya uzantısını al  
                    const newFileName = `${uuid}.${fileExtension}`; // UUID ile yeni dosya adı  
                    
                    console.log(file);
                    
                    
                    const params = {  
                        Bucket: bucketName,  
                        Key: "offertefiles/" + newFileName,  
                        Body: file,  
                        ContentType: file.type,  
                        ACL: 'public-read'  
                    };  

                    s3.upload(params, (err, data) => { 
                        console.log(data);
                        
                        if (err) {  
                            console.error('Upload failed', err);  
                        } else {  
                            console.log('Upload succeeded', data.Location);  
                            //const fileList = document.getElementById('fileList');  
                            //const listItem = document.createElement('li');  
                            //listItem.textContent = `Uploaded: ${file.name} - ${data.Location}`;  
                            //fileList.appendChild(listItem); 
                            
                             const previewElement = file.previewElement;  
                            previewElement.setAttribute('id', uuid);
                            
                            dz_add_file(uuid,data.Location);
                            
                            
                            const removeLink = previewElement.querySelector('.dz-remove');  
                            removeLink.addEventListener('click', function() {  
                            const previewId = previewElement.getAttribute('id');  
                            console.log('Removed file ID:', previewId);
                            dz_remove_file(previewId);
    });  
    
                        }  
                    });  

                });  
            }  
        }; 
        
function  dz_add_file(uuid,location)
{
    var code = '<?= $_GET["code"];?>';
    $.ajax({  
  type: "POST",  
  url: "https://ttrepro.nl/code/productionprocess/getdat.php",  
  data: {  
    m: "dzaddfile",  
    c: code,
    u: uuid,
    l: location
    
  },  
  success: function(response) {  
    // Handle the successful response here  
    console.log(response);  
  },  
  error: function(xhr, status, error) {  
    // Handle the error response here  
    console.error(error);  
  }  
}); 
}       


function dz_remove_file(uuid)
{
    var code = '<?= $_GET["code"];?>';
    $.ajax({  
  type: "POST",  
  url: "https://ttrepro.nl/code/productionprocess/getdat.php",  
  data: {  
    m: "dzremovefile",  
    c: code,
    u: uuid
    
  },  
  success: function(response) {  
    // Handle the successful response here  
    console.log(response);  
  },  
  error: function(xhr, status, error) {  
    // Handle the error response here  
    console.error(error);  
  }  
}); 
}        

        
    </script>  
</body>  
</html>