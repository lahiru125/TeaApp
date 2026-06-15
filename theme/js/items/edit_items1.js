$(document).ready(function(){
  
  $("#edit_data_save").submit(function(e) {
	//alert("awa awaa");
        e.preventDefault();//stop submit
       
        
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Item/saveEditRecords",
				async: false,
                data: $("#edit_data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 1){
                      //alert('User Updated successfully!');
					  swal('Success!','Item Updated successfully!','success');
					  
						$('#item_code').val('');
						$('#active').val('');
						$('#item_name').val('');
						$('#type_id').val('');
						$('#group_id').val('');
						$('#uom').val('');
						$('#stand_id').val('');
						$('#grade_id').val('');
						$('#no_bags').val('');
						$('#lot_no').val('');
						$('#shelf_life').val('');
						$('#net_weight').val('');
						$('#ppmc').val('');
						$('#gwpmc').val('');
						
						
						window.location = baseurl + 'index.php/Item/index';
						
                    }else{
                      //alert('Sorry! Not inserted. Check your data');
					  swal('Sorry!','Item update Failed','error');

                    }
                },
               
            });
        
    });  
    
    
});