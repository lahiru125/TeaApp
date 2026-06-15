
//Create the recods for items--------------------------------------------------------
$(document).ready(function () {
	//Start of frontend validation----------------------------------------------------------------------------------------------------	
	$(function(){
		$("#permission_form").submit(function(e) {
				//If all are validated well, privent default the form and work on confermation and submission
				e.preventDefault();
				itemDataArray();
					
				var form = this;
				swal({
					title: "Notice",
					text: "You are about changing permission of the role.",
					type: "warning",
					showCancelButton: true,
					confirmButtonColor: '#ddbb54',
					confirmButtonText: 'Yes, Save it!',
					cancelButtonText: "No, Don't save!",
					closeOnConfirm: false,
					closeOnCancel: false
				}).then(function(isConfirm){
					if (isConfirm){
					//if clicked on confirm button-------------  
						var jqXHR = $.ajax({
							type: "POST",
							url: baseurl + "index.php/authorization/savePermissions",
							async: false,
							data: $("#permission_form").serialize(),
							//dataType: 'json',
							success: function(data) {
								if (data > 0)
								{
									//reload the page after sweel alert OK clicked
									swal({title: "New permissions added successfully!", type: "success"},
										function(){ 
											location.reload();
											//document.getElementById("commission_form").reset();
											//window.location.reload(true);
										}
									);
								}
								else{
									swal('Sorry!','Something went wrong. Check your data again','error');
								}
							},
						});
						//-----------------------------------------
					//if clicked on clancel button-----------------
					}else{
						swal("Cancelled", "Still your data is not saved", "error");
					}
				});
		}); 
	});
    
    
	function itemDataArray(){ //collect and pass grid data to the hidden 'hdnItemDetails' textbox
		var itemDetData = [];
		$('[id^="form_"]').each(function () {
			var elementID = $(this).attr("id");
			elementID = elementID.replace("form_", "");
			if($('#form_' + elementID)[0].checked){
				itemDetData.push
				({
					permission_id : $('#form_' + elementID).val(),
					
				});
			}
		});
		$('#hdnItemDetails').val(JSON.stringify(itemDetData));
	}   
    

  		
});
	
	

