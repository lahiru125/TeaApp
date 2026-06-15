var count = 1;
var string = "";
var count1 = 1;
var string1 = "";

$(document).ready(function(){
	
	$("#addnewitem").click(function () {
		//alert('awa awaa');
		//e.preventDefault();//stop submit functionality-->Page refresh
		string = ('<div class = "row childrow" id="itemRows' + count + '" style = "margin-top:3px";>' +
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" class = "form-control pack_code_check" id="packCode' +count+ '" name="packCode' +count+ '" required="required" onfocus="myFunction(this.id)" onblur="checkData(this.id)"></div>' +
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" class = "form-control pack_des_check" id="packDes' +count+ '" name="packDes' +count+ '" onfocus="myFunction2(this.id)" onblur="checkData2(this.id)"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control pack_qty_check" id="packQty' +count+ '" name="packQty' +count+ '" required="required" onblur="check_qty(this.id, this.value);"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control pack_length_check" id="packLength' +count+ '" name="packLength' +count+ '" required="required" onblur="check_length(this.id, this.value);"></div>' + 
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
		string1 = ('<div class = "row childrow" id="itemRowRecipe' + count1 + '" style = "margin-top:3px";>' +
				  '<div class="col-xs-3 col-sm-3 col-md-3"><input type="textbox" class = "form-control row_code_check" id="rowCode' +count1+ '" name="rowCode' +count1+ '" required="required" onfocus="myFunction3(this.id)" onblur="checkData3(this.id)"></div>' +
				  '<div class="col-xs-5 col-sm-5 col-md-5"><input type="textbox" class = "form-control row_des_check" id="rowDes' +count1+ '" name="rowDes' +count1+ '" onfocus="myFunction4(this.id)" onblur="checkData4(this.id)"></div>' + 
				  '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" class = "form-control row_qty_check" id="rowQty' +count1+ '" name="rowQty' +count1+ '" required="required" onblur="check_qty1(this.id, this.value);"></div>' + 
				  //'<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" class = "form-control row_uom_check" id="rowUom' +count1+ '" name="rowUom' +count1+ '" required="required" ></div>' +
				  '<div class="col-xs-1 col-sm-1 col-md-1"><select class="form-control row_uom_check" id="rowUom' +count1+ '" name="rowUom' +count1+ '" required="" ><option value="G">G</option><option value="KG">KG</option><option value="PCS">PCS</option></select></div>' + 
				  '<input type="button" id="btnRemove1" class="btn btn-danger btn-sm" value="X" title = "Remove this item">' +
				  '</div>' 
				 ); 
	
		//$("#lastrow").before(string);
		$("#newrecord1").append(string1);
		count1++;
		
		$("#rowCount1").val(count1);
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
		$("#rowCount1").val(count1);
	});

	function itemPackDataArray() //collect and pass packing grid data to the hidden 'hdnItemDetails' textbox
	{
		var itemPackData = [];
		$('[id^="itemRows"]').each(function () {
			var elementID = $(this).attr("id");
			elementID = elementID.replace("itemRows", "");

			itemPackData.push
					({
						//item_code : $('#item_code').val(),
						packing_code : $('#packCode' + elementID).val(),
						packing_name : $('#packDes' + elementID).val(),
						qty : $('#packQty' + elementID).val(),
						length : $('#packLength' + elementID).val(),
						width : $('#packWidth' + elementID).val(),
						heigth : $('#packHeigth' + elementID).val()
					});
		});
		$('#hdnItemDetails').val(JSON.stringify(itemPackData));
	}
	
	function itemRecipeDataArray() //collect and pass packing grid data to the hidden 'hdnItemDetails' textbox
	{	
		var itemRecipeData = [];
		$('[id^="itemRowRecipe"]').each(function () {
			//alert('test');
			var elementID = $(this).attr("id");
			elementID = elementID.replace("itemRowRecipe", "");

			itemRecipeData.push
					({
						//item_code : $('#item_code').val(),
						row_code : $('#rowCode' + elementID).val(),
						row_name : $('#rowDes' + elementID).val(),
						qty : $('#rowQty' + elementID).val(),
						uom : $('#rowUom' + elementID).val()
					});
		});
		$('#hdnItemDetails1').val(JSON.stringify(itemRecipeData));
		//console.log(itemRecipeData);
	}
	
	$("#data_save").submit(function(e) {
	//alert('awa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       //alert('awa awaa');
        itemPackDataArray();
		itemRecipeDataArray();
		
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Item/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					if (data == 2){
						swal('Item Code Duplicated!','Item Code duplicated. Use a different code!','error');
						$('#item_code').val('');
					}
					
					else 
					var splitted = data.substring(0, 1);
					if (splitted == 'T'){
                      //alert('A new Bank added successfully!');
					  swal({title: data,text:'Item added successfully!',type:'success'});
					  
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
						//location.reload();
						
						string = ('<div class = "row child" style = "margin-top:4px"; id="itemRows0">'+
									'<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control pack_code_check" id="packCode0" name="packCode0"></div>'+
									'<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control pack_des_check" id="packDes0" name="packDes0"></div>'+
									'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_qty(this.id, this.value);" class = "form-control pack_qty_check" id="packQty0" name="packQty0"></div>'+
									'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_length(this.id, this.value);" class = "form-control pack_length_check" id="packLength0" name="packLength0"></div>'+
									'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_width(this.id, this.value);" class = "form-control pack_width_check" id="packWidth0" name="packWidth0"></div>'+
									'<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" required="required" onblur="check_heigth(this.id, this.value);" class = "form-control pack_heigth_check" id="packHeigth0" name="packHeigth0"></div>'+
									'<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">'+
								'</div>'
						);
						$("#dataTablePacking").html(string);
						$("#newrecord").html('');
						count = 1;

						string2 = ('<div class = "row child" style = "margin-top:4px"; id="itemRowRecipe0">'+
									'<div class="col-xs-3 col-sm-3 col-md-3"><input type="textbox" onblur="checkData3(this.id);" required="required" onfocus="myFunction3(this.id);" class = "form-control row_code_check" id="rowCode0" name="rowCode0"></div>'+
									'<div class="col-xs-5 col-sm-5 col-md-5"><input type="textbox" onblur="checkData4(this.id);" onfocus="myFunction4(this.id);" class = "form-control row_des_check" id="rowDes0" name="rowDes0"></div>'+
									'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_qty1(this.id, this.value);" class = "form-control row_qty_check" id="rowQty0" name="rowQty0"></div>'+
									//'<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" required="required" class = "form-control row_uom_check" id="rowUom0" name="rowUom0"></div>'+
									'<div class="col-xs-1 col-sm-1 col-md-1"><select class="form-control row_uom_check" id="rowUom0" name="rowUom0" required="" ><option value="G">G</option><option value="KG">KG</option><option value="PCS">PCS</option></select></div>' + 
									'<input type="button" class="btn btn-danger btn-sm" id="btnRemove1" value="X" title = "Remove this item">'+
								'</div>'
						);
						$("#dataTableRecipe").html(string2);
						$("#newrecord1").html('');
						count1 = 1;
				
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

	
