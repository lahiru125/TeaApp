var count = 1;
var string = "";

$(document).ready(function(){
	
	$("#addnewitem").click(function () {
		//alert('awa awaa');
		//e.preventDefault();//stop submit functionality-->Page refresh
		string = ('<div class = "row child itemRow" style = "margin-top:4px" id="itemRows'+ count +'">'+
				 '<div class="col-md-3"><input type="textbox" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode'+count+'" name="itemcode'+count+'"></div>'+
				 '<div class="col-md-3"><input type="textbox" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname'+count+'" name="itemname'+count+'"></div>'+
				 '<div class="col-md-3"><input type="number" min="1" required="required" onblur="check_qty(this.id, this.value); getMaterials()" class = "form-control qty_check" id="qty'+count+'" name="qty'+count+'"></div>'+
				 '<div class="col-md-2"><input type="number" min="1" required="required" onblur="check_price(this.id, this.value); getMaterials()" class = "form-control price_check" id="price'+count+'" name="price'+count+'"></div>'+
				 '<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">'+
				 '</div>'
				 );

	
		//$("#lastrow").before(string);
		$("#dataTablePacking").append(string);
		count++;
		
		$("#rowCount").val(count);
	});

	//Remove items from grid-------------------------------------------------------------
	$("body").on("click", "#btnRemove", function () {
		this.closest("div").remove();
		//count = count - 1;
		$("#rowCount").val(count);
		//calGrandTotal();
		getMaterials();
	});

	async function getMaterials() {
		var materials = '';
		var rows = document.getElementsByClassName('itemRow');
		
		for(let a=0; a<rows.length; a++){
			myid = rows[a].id;
			idNo = myid.replace( /^\D+/g, '');
			itemId = "itemcode" + idNo;
			qtyId = "qty" + idNo;
			itemcodeId = "itemcode" + idNo;
			itemnameId = "itemname" + idNo;

			var item = $('#'+itemId).val();
			var qty = $('#'+qtyId).val();
			var itemcode = $('#'+itemcodeId).val();
			var itemname = $('#'+itemnameId).val();
			
			if(item && qty){
				var jqXHR2 = await $.ajax({
					type: "POST",
					url: baseurl + "index.php/manu/getItemData/"+item,
					//data: {itemCode: item},
					dataType: 'json',
					success: function(data) {
						//console.log(data.item_pack_data[1].packing_name);
						materials = materials + '<div style="font-weight:bold;">' + itemcode + ' | ' + itemname + ': </div>';
						for(let b=0; b<data.item_pack_data.length; b++){
							materials = materials + '<div> &emsp; '+ data.item_pack_data[b].packing_code + ' | ' + data.item_pack_data[b].packing_name+': <b>'+Number(data.item_pack_data[b].qty) * Number(qty) +'</b> <span style="color:gray;">(Packing)</span></div>';
						}
						for(let c=0; c<data.item_recipe_data.length; c++){
							materials = materials + '<div> &emsp; '+ data.item_recipe_data[c].row_code + ' | ' + data.item_recipe_data[c].row_name+': <b>'+Number(data.item_recipe_data[c].qty) * Number(qty) +'</b> <span style="color:gray;">(Recipe) <span></div>';
						}
					} 
				});
			}
		materials = materials + '<br>';
		}
		//materials = materials + '<div></div>';
		$('#material_details').html(materials);
	}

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
                url: baseurl + "index.php/Manu/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					var splitted = data.substring(0, 2);
					if(data == 2){
						swal('Sorry!','Required fields not filled!','error');
					}else if(data == 3){
						swal('Sorry!','No enough materials materials. Please check the stock!','error');
					}else if(splitted == 'MN'){
						swal({title: data, text: "MN added successfully!", type: "success"}).then(function(){ 
							window.open(baseurl+'index.php/Manu/printpdf/T/'+data,'pop1','width=1300,toolbar=0,resizable=0,scrollbars=1,height=560,top=90,left=10'); //'T' means invoice is the original copy. 
							location.reload();
						});
						
                    }else{
					  swal('Sorry!','Not inserted. Check your data','error');
                    }
                },
            }); 
    }); 
});	

	
