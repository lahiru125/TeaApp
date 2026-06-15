var count = 1;
var string = "";
var count1 = 1;
var string1 = "";

$(document).ready(function(){
	
	$("#addnewitem").click(function () {
		//alert('awa awaa');
		//e.preventDefault();//stop submit functionality-->Page refresh
		string = ('<div class = "row child" style = "margin-top:4px" id="itemRows'+ count +'">'+
				 '<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode'+count+'" name="itemcode'+count+'"></div>'+
				 '<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname'+count+'" name="itemname'+count+'"></div>'+
				 '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_qty(this.id, this.value); calValue(this.id, this.value)" class = "form-control qty_check" id="qty'+count+'" name="qty'+count+'"></div>'+
				 '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_price(this.id, this.value); calValue(this.id, this.value)" class = "form-control price_check" id="price'+count+'" name="price'+count+'"></div>'+
				 '<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="0" onblur="calValue(this.id, this.value)" class = "form-control discount_check" id="discount'+count+'" name="discount'+count+'"></div>'+
				 '<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" readonly class = "form-control value_check" id="value'+count+'" name="value'+count+'"></div>'+
				 '<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">'+
				 '</div>'
				 );

	
		//$("#lastrow").before(string);
		$("#newrecord").append(string);
		count++;
		
		$("#rowCount").val(count);
	});

	//Remove items from grid-------------------------------------------------------------
	$("body").on("click", "#btnRemove", function () {
		this.closest("div").remove();
		//count = count - 1;
		$("#rowCount").val(count);
		calGrandTotal();
	});

	function itemDataArray() //collect and pass packing grid data to the hidden 'hdnItemDetails' textbox
	{
		var itemData = [];
		$('[id^="itemRows"]').each(function () {
			var elementID = $(this).attr("id");
			elementID = elementID.replace("itemRows", "");

			itemData.push
					({
						//item_code : $('#item_code').val(),
						item_code : $('#itemcode' + elementID).val(),
						item_name : $('#itemname' + elementID).val(),
						qty : $('#qty' + elementID).val(),
						price : $('#price' + elementID).val(),
						discount : $('#discount' + elementID).val(),
						value : $('#value' + elementID).val()
					});
		});
		console.log(itemData);
		$('#hdnItemDetails').val(JSON.stringify(itemData));
	}
	
	$("#data_save").submit(function(e) {
	//alert('Aawa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       	//alert('aaaa awaa');
        itemDataArray();
		
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Po/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					var splitted = data.substring(0, 2);
					if(data == 2){
						swal('Sorry!','Required fields not filled!','error');
					}else if(splitted == 'PO'){
						swal({title: data, text: "PO added successfully!", type: "success"}).then(function(){ 
							window.open(baseurl+'index.php/Po/printpdf/T/'+data,'pop1','width=1300,toolbar=0,resizable=0,scrollbars=1,height=560,top=90,left=10'); //'T' means invoice is the original copy. 
							location.reload();
						});
						//   swal({title: data,text:'PO added successfully!',type:'success'});
						// 	$('#refno').val('');
						// 	$('#date').val('');
						// 	$('#manual_no').val('');
						// 	$('#sup_id').val('');
						// 	$('#remarks').val('');
						// 	$('#total_qty').val('');
						// 	$('#total_discount').val('');
						// 	$('#total_value').val('');
						// 	string = ('<div class = "row child" style = "margin-top:4px"; id="itemRows0">'+
						// 				'<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode0" name="itemcode0"></div>'+
						// 				'<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname0" name="itemname0"></div>'+
						// 				'<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" required="required" onblur="check_qty(this.id, this.value); calValue(this.id, this.value)" class = "form-control qty_check" id="qty0" name="qty0"></div>'+
						// 				'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_price(this.id, this.value); calValue(this.id, this.value)" class = "form-control price_check" id="price0" name="price0"></div>'+
						// 				'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="calValue(this.id, this.value)" class = "form-control discount_check" id="discount0" name="discount0"></div>'+
						// 				'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" readonly class = "form-control value_check" id="value0" name="value0"></div>'+
						// 				'<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">'+
						// 			 '</div>'
						// 	);
						// 	$("#dataTablePacking").html(string);
						// 	$("#newrecord").html('');
						// 	count = 1;
                    }else{
					  swal('Sorry!','Not inserted. Check your data','error');
                    }
                },
            }); 
    }); 
});	

	
