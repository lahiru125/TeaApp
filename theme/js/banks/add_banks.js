$(document).ready(function(){
  
  $("#data_save").submit(function(e) {
	//alert('awa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       //alert('awa awaa');
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Bank/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 2){
						swal('A/C No Duplicated!','A/C No is duplicated. Use a different A/C No!','error');
						$('#ac_no').val('');
					}
                    else if (data == 1){
                      //alert('A new Bank added successfully!');
					  swal('Success!','A new Bank added successfully!','success');
					  
						$('#bank_code').val('');
						$('#bank_name').val('');
						$('#branch_name').val('');
						$('#ac_no').val('');
						$('#cus_id').val('');
				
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