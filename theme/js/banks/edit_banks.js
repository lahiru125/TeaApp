$(document).ready(function(){
  
  $("#edit_data_save").submit(function(e) {
//alert("awa awaa");
        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Bank/saveEditRecords",
				async: false,
                data: $("#edit_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','Bank Updated successfully!','success');
					  
						$('#bank_code').val('');
						$('#bank_name').val('');
						$('#branch_name').val('');
						$('#ac_no').val('');
						$('#cus_id').val('');
						
						window.location = baseurl + 'index.php/Bank/index';
						
                    }else{
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Bank update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});