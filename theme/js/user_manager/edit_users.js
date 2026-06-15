
$(document).ready(function(){
  
  $("#edit_user_data_save").submit(function(e) {

        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/UserManager/saveEditUsers",
				async: false,
                data: $("#edit_user_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','User Updated successfully!','success');
					  
						$('#email').val('');
						$('#active').val('');
						$('#full_name').val('');
						$('#mobile_no').val('');
						$('#password').val('');
						$('#nic').val('');
						$('#cpassword').val('');
						$('#user_role').val('');
						
						window.location = baseurl + 'index.php/UserManager/index';
                    }
                    else
                    {
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','User update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});