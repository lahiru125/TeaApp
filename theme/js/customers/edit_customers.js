
$(document).ready(function(){
  
  $("#edit_cus_data_save").submit(function(e) {
//alert("awa awaa");
        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Customer/saveEditCustomers",
				async: false,
                data: $("#edit_cus_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','Customer Updated successfully!','success');
					  
						$('#email').val('');
						$('#cus_name').val('');
						$('#active').val('');
						$('#mobile_no').val('');
						$('#cus_type').val('');
						$('#br_no').val('');
						$('#address').val('');
						$('#cus_cat').val('');
						
						window.location = baseurl + 'index.php/Customer/index';
                    }
                    else
                    {
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Customer update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});