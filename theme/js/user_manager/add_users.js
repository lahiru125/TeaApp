
$(document).ready(function(){
  
  $("#user_data_save").submit(function(e) {

        e.preventDefault();//stop submit functionality in user_data_save form
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/UserManager/saveUsers",
				async: false,
                data: $("#user_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					
					if (data == 2){
						swal('Email Duplicated!','Email is duplicated. Use a different email address!','error');
						$('#email').val('');
					}
                    else if (data == 1){
                      //alert('A new user added successfully!');
					  swal('Success!','A new user added successfully!','success');
					  
						$('#email').val('');
						$('#active').val('');
						$('#full_name').val('');
						$('#mobile_no').val('');
						$('#password').val('');
						$('#nic').val('');
						$('#cpassword').val('');
						$('#user_role').val('');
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