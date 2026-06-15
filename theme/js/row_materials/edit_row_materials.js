$(document).ready(function(){
  
  $("#edit_data_save").submit(function(e) {
//alert("awa awaa");
        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Row_Material/saveEditRecords",
				async: false,
                data: $("#edit_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','Row Material Updated successfully!','success');
					  
						$('#row_code').val('');
						$('#row_name').val('');
						$('#row_type').val('');
						$('#active').val('');
						
						window.location = baseurl + 'index.php/Row_Material/index';
						
                    }else{
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Row Material update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});