$(document).ready(function(){
  
  $("#data_save").submit(function(e) {
	//alert('awa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       //alert('awa awaa');
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Row_Material/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 2){
						swal('Material Code Duplicated!','Material Code duplicated. Use a different code!','error');
						$('#ac_no').val('');
					}
                    else if (data == 1){
                      //alert('A new Bank added successfully!');
					  swal('Success!','A new Row Material added successfully!','success');
					  
						$('#row_code').val('');
						$('#row_name').val('');
						$('#active').val('');
						$('#row_type').val('');
				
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