function confirmation(sup_id) {
	//ev.preventDefault(); //Delete anchor functionality will continue normally

		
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
                url: baseurl + "index.php/Supplier/deleteRecords",
				async: false,
                data: {sup_id: sup_id}, //sending data array to deleteRecords method from POST method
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