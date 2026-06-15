$(document).ready(function(){
  
  $("#data_save").submit(function(e) {
	//alert('awa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       //alert('awa awaa');
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Packing_Material/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 2){
						swal('Packing Code Duplicated!','Packing Code duplicated. Use a different code!','error');
						$('#Packing_code').val('');
					}
                    else if (data == 1){
                      //alert('A new Bank added successfully!');
					  swal('Success!','A new Packing Material added successfully!','success');
					  
						$('#packing_code').val('');
						$('#packing_name').val('');
						$('#active').val('');
						$('#packing_type').val('');
				
                    }
                    else
                    {
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Not inserted. Check your data','error');

                    }
                },
               
            });
        
    });  
    
    
});