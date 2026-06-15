$(document).ready(function(){
  
  $("#login_data").submit(function(e) {
	  
        e.preventDefault();//stop submit functionality in user_data_save form
       //alert('awa awaa');
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Login/loginValidate", //action="<?php echo base_url(); ?>index.php/Login/loginValidate"
				async: false,
                data: $("#login_data").serialize(),
                //dataType: 'json',
                success: function(data) {
					//alert data;
					if (data == 1){
						$("#validation_error").text("");
						window.location = baseurl + 'index.php/Dashboard/index';
                    }else{
						$("#validation_error").text("Username or password is incorrect!");
                    }
                },
               
            });
        
    });  
    
    
});