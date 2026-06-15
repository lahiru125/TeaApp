var count = 1;
var string = "";
var count1 = 1;
var string1 = "";
//Create the recods for items--------------------------------------------------------
$(document).ready(function () {
	$("#addnewitem").click(function () {
		//e.preventDefault();//stop submit functionality-->Page refresh
		string = ('<div class = "row childrow" id="itemRows' + count + '" style = "margin-top:3px";>' +
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" class = "form-control pack_code_check" id="packCode' +count+ '" name="packCode' +count+ '" required="required" onfocus="myFunction(this.id)" onblur="checkData(this.id)"></div>' +
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" class = "form-control pack_des_check" id="packDes' +count+ '" name="packDes' +count+ '" onfocus="myFunction2(this.id)" onblur="checkData2(this.id)"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control pack_qty_check" id="packQty' +count+ '" name="packQty' +count+ '" required="required" onblur="check_qty(this.id, this.value);"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control pack_length_check" id="packLegth' +count+ '" name="packLength' +count+ '" required="required" onblur="check_length(this.id, this.value);"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control pack_width_check" id="packWidth' +count+ '" name="packWidth' +count+ '" required="required" onblur="check_width(this.id, this.value);"></div>' + 
				  '<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" class = "form-control pack_heigth_check" id="packHeigth' +count+ '" name="packHeigth' +count+ '" required="required" onblur="check_heigth(this.id, this.value);"></div>' + 
				  '<input type="button" id="btnRemove" class="btn btn-danger btn-sm" value="X" title = "Remove this item">' +
				  '</div>' 
				 ); 
	
		//$("#lastrow").before(string);
		$("#newrecord").append(string);
		count++;
		
		$("#rowCount").val(count);
	});

	$("#addnewitem1").click(function () {
		//e.preventDefault();//stop submit functionality-->Page refresh
		string = ('<div class = "row childrow" id="itemRow' + count + '" style = "margin-top:3px";>' +
				  '<div class="col-xs-3 col-sm-3 col-md-3"><input type="textbox" class = "form-control row_code_check" id="rowCode' +count+ '" name="rowCode' +count+ '" required="required" onfocus="myFunction3(this.id)" onblur="checkData3(this.id)"></div>' +
				  '<div class="col-xs-5 col-sm-5 col-md-5"><input type="textbox" class = "form-control row_des_check" id="rowDes' +count+ '" name="rowDes' +count+ '" onfocus="myFunction4(this.id)" onblur="checkData4(this.id)"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control row_qty_check" id="rowQty' +count+ '" name="rowQty' +count+ '" required="required" onblur="check_qty1(this.id, this.value);"></div>' + 
				  '<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" class = "form-control row_uom_check" id="rowUom' +count+ '" name="rowUom' +count+ '" required="required" onblur="check_uom(this.id, this.value);"></div>' + 
				  '<input type="button" id="btnRemove1" class="btn btn-danger btn-sm" value="X" title = "Remove this item">' +
				  '</div>' 
				 ); 
	
		//$("#lastrow").before(string);
		$("#newrecord1").append(string);
		count++;
		
		$("#rowCount1").val(count);
	});


	//Remove items from grid-------------------------------------------------------------
	$("body").on("click", "#btnRemove", function () {
		this.closest("div").remove();
		//count = count - 1;
		$("#rowCount").val(count);
	});

	$("body").on("click", "#btnRemove1", function () {
		this.closest("div").remove();
		//count = count - 1;
		$("#rowCount1").val(count);
	});

	

	$("#free_items_form").submit(function(e) {

		e.preventDefault();
		itemDataArray();
		
		var form = this;
		swal({
			title: "Are you sure?",
			text: "Note that you cannot undone this entry after added",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: '#ddbb54',
			confirmButtonText: 'Yes, Save it!',
			cancelButtonText: "No, Don't save!",
			closeOnConfirm: false,
			closeOnCancel: false
		},
		function(isConfirm){
			if (isConfirm){
			//if iclickd confirm ------------------------------------------------------------------------------------------------------------------------------------------    
				
				var jqXHR = $.ajax({
					type: "POST",
					url: baseurl + "index.php/free_items/saveFreestock",
					async: false,
					data: $("#free_items_form").serialize(),
					//dataType: 'json',
					success: function(data) {
						var splitted = data.substring(0, 2);
						if (splitted == 'FR'){
							//reload the page after sweel alert OK clicked
							swal({title: data, text: "New free stock added successfully!", type: "success"},
								function(){ 
									location.reload();
									//window.location.reload(true);
								}
							);
						}
						
						else{
						  swal('Sorry!','Something went wrong. Check your data again','error');
						}
					},
				});
				//--------------------------------------------------------------------------------------------------------------------------------------------------------
				
			//if clickd clancel ------------------------------------------------------------------------------------------------------------------------------------------
			} else {
				swal("Cancelled", "Still your stock data is not saved", "error");
			}
		});
	}); 

    
 
	function itemDataArray() //collect and pass grid data to the hidden 'hdnItemDetails' textbox
	{
		var itemDetData = [];
		$('[id^="itemRows"]').each(function () {
			var elementID = $(this).attr("id");
			elementID = elementID.replace("itemRows", "");

			itemDetData.push
					({
						mf_no : $('#refno').val(),
						product_id : $('#itemCode' + elementID).val(),
						qty : $('#itemQty' + elementID).val()
					});
		});
		$('#hdnItemDetails').val(JSON.stringify(itemDetData));
	}   
 
 
});


