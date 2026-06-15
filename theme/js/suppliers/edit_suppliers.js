$(document).ready(function(){
  
  $("#edit_data_save").submit(function(e) {
//alert("awa awaa");
        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Supplier/saveEditRecords",
				async: false,
                data: $("#edit_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','Supplier Updated successfully!','success');
					  
						$('#email').val('');
						$('#sup_name').val('');
						$('#active').val('');
						$('#mobile_no').val('');
						$('#sup_type').val('');
						$('#br_no').val('');
						$('#address').val('');
						$('#sup_cat').val('');
						
						window.location = baseurl + 'index.php/Supplier/index';
                    }
                    else
                    {
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Supplier update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});