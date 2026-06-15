var count = 1;
var string = "";
var count1 = 1;
var string1 = "";

$(document).ready(function(){
	//Remove items from grid-------------------------------------------------------------
	$("body").on("click", "#btnRemove", function () {
		this.closest("div").remove();
		//count = count - 1;
		$("#rowCount").val(count);
		calGrandTotal();
	});

	function itemDataArray() //collect and pass item grid data to the hidden 'hdnItemDetails' textbox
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
		//console.log(itemData);
		$('#hdnItemDetails').val(JSON.stringify(itemData));
	}
	
	$("#data_save").submit(function(e) {
	//alert('Aawa awaa');
        e.preventDefault();//stop submit functionality in customer_data_save form
       	//alert('aaaa awaa');
        itemDataArray();
		
            var jqXHR = $.ajax({
                type: "POST",
                url: baseurl + "index.php/Inv/saveRecords",
				async: false,
                data: $("#data_save").serialize(),
                //dataType: 'json',
                success: function(data) {
					var splitted = data.substring(0, 3);
					if(data == 2){
						swal('Sorry!','Required fields not filled!','error');
					}else if(data == 3){
						swal('Sorry!','No enough materials materials. Please check the stock!','error');
					}else if (splitted == 'INV'){
						swal({title: data, text: "INV added successfully!", type: "success"}).then(function(){ 
							window.open(baseurl+'index.php/Inv/printpdf/T/'+data,'pop1','width=1300,toolbar=0,resizable=0,scrollbars=1,height=560,top=90,left=10'); //'T' means invoice is the original copy. 
							location.reload();
						});
					}else{
						swal('Sorry!','Not inserted. Check your data','error');
                    }
                },
               
            }); 
        
    }); 
	
});	

	
