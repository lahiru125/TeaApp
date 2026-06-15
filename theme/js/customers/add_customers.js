$(document).ready(function(){
  
  $("#customer_data_save").submit(function(e) {
	alert('awa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       //alert('awa awaa');
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Customer/saveCustomers",
				async: false,
                data: $("#customer_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 2){
						swal('Email Duplicated!','Email is duplicated. Use a different email address!','error');
						$('#email').val('');
					}
                    else if (data == 1){
                      //alert('A new user added successfully!');
					  swal('Success!','A new customer added successfully!','success');
					  
						$('#email').val('');
						$('#cus_name').val('');
						$('#active').val('');
						$('#mobile_no').val('');
						$('#cus_type').val('');
						$('#br_no').val('');
						$('#address').val('');
						$('#cus_cat').val('');
				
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