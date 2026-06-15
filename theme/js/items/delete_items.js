function confirmation(item_code) {
	//ev.preventDefault(); //Delete anchor functionality will continue normally
	alert("sss");
		
		swal({
		  title: "Are you sure?",
		  text: "Once deleted, you will not be able to recover this imaginary file!",
		  icon: "warning",
		  buttons: true,
		  dangerMode: true,
		})
		.then((willDelete) => {
			if (willDelete) {
			var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Item/deleteRecords",
				async: false,
                data: {item_code: item_code}, //sending data array to deleteRecords method from POST method
                //dataType: 'json',
                success: function(data) {
					if(data == 1){
						location.reload();
					}else{
						swal("Sorry! Something is wrong. Check your connection!", {
						  icon: "error",
						});
					}
					
                },
               
            });
			
			
			} 
		});
		
	 
	 
}