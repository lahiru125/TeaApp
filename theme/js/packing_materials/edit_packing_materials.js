$(document).ready(function(){
  
  $("#edit_data_save").submit(function(e) {
	//alert("awa awaa");
        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Packing_Material/saveEditRecords",
				async: false,
                data: $("#edit_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','Packing Material Updated successfully!','success');
					  
						$('#packing_code').val('');
						$('#packing_name').val('');
						$('#packing_type').val('');
						$('#active').val('');
						
						window.location = baseurl + 'index.php/Packing_Material/index';
						
                    }else{
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Packing Material update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});