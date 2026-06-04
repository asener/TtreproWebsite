document.addEventListener('DOMContentLoaded', (event) => {
    var mkDZ = new Dropzone('#dz',
        {
            // url: 'http://uploadttrepro.nl/file/upload',
            url: 'https://www.uploadttrepro.nl/file/upload',
            thumbnailWidth: 80,
            thumbnailHeight: 80,
            autoQueue: true,
            chunking: true,
            parallelUploads:4,
            chunkSize: 4000000,
            maxFilesize: 50000000
        });

    mkDZ.on("sending", (file, xhr, formData) => {
        formData.append("fileId", file.upload.uuid);
        formData.append("customerId",1000);
        formData.append("totalFileSize", file.size);

        formData.append("width", 200);
        formData.append("height", 200);
        formData.append("aspectRatio", false);
    });

    mkDZ.on("uploadprogress", function(file, progress, bytesSent) {
        progress = bytesSent / file.size * 100;
        document.querySelector('#prog').innerHTML = parseInt(progress) + "%";
        document.querySelector('#prog').style.width = progress + "%";
    });
    
    mkDZ.on("success", (file) => {
        console.log(file.xhr.response);
        document.querySelector(".result").innerHTML +=  JSON.stringify(file.xhr.response) + "<br><br>";
    });

    mkDZ.on("complete", (file) => {
        document.querySelector(".result").innerHTML +=  file.xhr.responseText + "<br><br>";
    });

    mkDZ.on("uploadprogress", (file) => {
    });
});