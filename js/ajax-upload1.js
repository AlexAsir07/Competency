$(document).ready(function (e) {
	
	$(".frmUpload").on('submit',(function(e) {
		e.preventDefault();
		//$(".upload-msg").text('Loading...');	
		
		$.ajax({
			url: "upload1.php",        // Url to which the request is send
			type: "POST",             // Type of request to be send, called as method
			data: new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
			contentType: false,       // The content type used when sending data to the server.
			cache: false,             // To unable request pages to be cached
			processData:false,        // To send DOMDocument or non processed data file it is set to false
			success: function(data)   // A function to be called if request succeeds
			{
				
					var returnedData = JSON.parse(data);
					//alert(returnedData.fname);
				
				$(".upload-msg").html(returnedData.msg);
				var val=returnedData.fld;
				var op=returnedData.msg;
				alert(op);
				var myid = ".flnmep"+val;
				//alert(myid);
				$(myid).html(returnedData.flnme);
				
			}
		});
	}
));

// Function to preview image after validation

});