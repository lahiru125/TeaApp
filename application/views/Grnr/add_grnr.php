<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Add GRNR Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/grnr/add_grnr.js"></script>
	
	<!-- ---------data table & add----------------------------------------------------------------------------------------- --> 
	
	<script>
	
		<?php 
		$myData = array();
		$myData2 = array();
		
		foreach($items as $row){
			//var_dump ($row);
			$myData[] = array("label" => $row->item_code, "value" => $row->item_name);
			$myData2[] = array("value" => $row->item_code, "label" => $row->item_name);
		}
		?>
		
		var RowCompare = new Array();
		var dataArray = <?php echo json_encode($myData); ?>;
		var dataArray2 = <?php echo json_encode($myData2); ?>;
		
		//Search data in Item Code Field. Jquery autocomplete
		var currentID;
		function myFunction(myID){
			var id = myID;
			//document.write (id); 
			currentID = myID.replace( /^\D+/g, '');
			//document.write (currentID); 
			$(document).ready(function(){
				$("#itemcode"+currentID).autocomplete({
					source: dataArray, 
					select:function(event, ui){event.preventDefault();
						$(this).val(ui.item.label);
						$("#itemname"+currentID).val(ui.item.value);
				}});
			});
		}
		
		//Search data in Item Description Field. Jquery autocomplete
		var currentID2;
		function myFunction2(myID){
			var id = myID;
			//document.write (id); 
			currentID2 = myID.replace( /^\D+/g, '');
		
			$(document).ready(function(){
				$("#itemname"+currentID2).autocomplete({
					source: dataArray2, 
					select:function(event, ui){event.preventDefault();
						$(this).val(ui.item.label);
						$("#itemcode"+currentID2).val(ui.item.value);
				}});
			});
		}
		
		//in 'onfocusout' of item_code field, this set related Item name in Item description field. 
		function checkData(id){
			id_number = id.replace( /^\D+/g, '');
			var selectedData = document.getElementById(id).value;
			var dis_id = "itemname"+id_number;
			
			if(selectedData != ''){
				var dataset = <?php echo json_encode($items); ?>;
				for(x=0; x<dataset.length; x++){
					if(dataset[x]['item_code'] == selectedData){
						var item_name = dataset[x]['item_name'];
						break;
					}
				}
				
				if(typeof item_name != 'undefined'){
					document.getElementById(dis_id).value = item_name;
					
					var duplicateExists = hasDuplicates(); //check duplicate items
					if(duplicateExists == true){
						document.getElementById(id).value = '';
						document.getElementById(dis_id).value = '';
						swal("Duplicate Item found!");
					}
				}
				else if(item_name == ''){
					
				}else{
					swal("Sorry! No match found");
					document.getElementById(id).value = '';
					document.getElementById(dis_id).value = '';
					document.getElementById(id).focus();
				}
			}else if(selectedData == ''){
				document.getElementById(dis_id).value = '';
				//alert(dis_id);
			}
		}
		
		//in 'onfocusout' of item_name field, this set related Item id in Item code field. 
		function checkData2(id){
			id_number = id.replace( /^\D+/g, '');
			var selectedData = document.getElementById(id).value;
			var pro_id = "itemcode"+id_number;
			
			if(selectedData != ''){
				var dataset = <?php echo json_encode($items); ?>;
				for(x=0; x<dataset.length; x++){
					if(dataset[x]['item_name'] == selectedData){
						var item_code = dataset[x]['item_code'];
						break;
					}
				}
				
				if(typeof item_code != 'undefined'){
					document.getElementById(pro_id).value = item_code;
					
					var duplicateExists = hasDuplicates(); //check duplicate items
					if(duplicateExists == true){
						document.getElementById(id).value = '';
						document.getElementById(pro_id).value = '';
						swal("Duplicate item found!");
					}
				}
				else if(item_code == ''){
					
				}else{
					swal("Sorry! No match found");
					document.getElementById(id).value = '';
					document.getElementById(pro_id).value = '';
					document.getElementById(id).focus();
				}
			}
			else if(selectedData == ''){
				document.getElementById(pro_id).value = '';
				//alert(selectedData);
			}
		}
		
		//check duplicate items. this will call from another 2 functions
		function hasDuplicates() {
			var aa = document.getElementsByClassName("itemcode_check");
			var valuesSoFar = [];
			for (var i = 0; i < aa.length; ++i) {
				var value = aa[i].value;
				if(value != ''){ //get only fields are not = ''. Beacouse however empty item rows are need not be saved
					if (valuesSoFar.indexOf(value) !== -1) {
						return true;
					}
					valuesSoFar.push(value);
				}
			}
			return false;
		}
		
		function check_qty(id, data){
			if(data < 1){
				swal("Not a valid qty!");
				document.getElementById(id).value = '';
			}
		}
		
		function check_price(id, data){
			if(data <= 1){
				swal("Not a valid price!");
				document.getElementById(id).value = '';
			}
		}
		
		function calValue(id, data){
			//alert("hi");
			id_number = id.replace( /^\D+/g, '');
			
			qty_id = "qty" + id_number;
			//document.write(qty_id);
			price_id = "price" + id_number;
			discount_id = "discount" + id_number;
			value_id = "value" + id_number;

			var qty = Number(document.getElementById(qty_id).value);
			var price = Number(document.getElementById(price_id).value);
			var discount = Number(document.getElementById(discount_id).value);

			var  value = (qty * price) - ((qty * price) * discount / 100);
			document.getElementById(value_id).value = Number(value).toFixed(2);
			
			calGrandTotal();
			
		}

		function calGrandTotal(){
			//cal TOT
			var rowValue = document.getElementsByClassName('value_check');
			var rowQty = document.getElementsByClassName('qty_check');
			var rowDis = document.getElementsByClassName('discount_check');
			//console.log(rowValue);
			var totVal = 0;
			var totQty = 0;
			var totDis = 0;
			for(let a=0; a<rowValue.length; a++){
				totVal = totVal + Number(rowValue[a].value);
				totQty = totQty + Number(rowQty[a].value);
				totDis = totDis + (Number(rowValue[a].value) / (100 - Number(rowDis[a].value)) * Number(rowDis[a].value)); //if discount is 5% --> (950 / 95) * 5
			}

			document.getElementById('total_qty').value = Number(totQty).toFixed(2);
			document.getElementById('total_discount').value = Number(totDis).toFixed(2);
			document.getElementById('total_value').value = Number(totVal).toFixed(2);
		}

		//when select the PO number in GRN, this will run and load PO data to the GRN
		var mySupplier = '';
		function getRefno1data(id){ 
			
			var refno1 = document.getElementById(id).value;
			//console.log(refno1);
			if(refno1 == ''){ //If no PO is selected, all fields make clear
				document.getElementById('sup_id').value = '';
				document.getElementById('manual_no').value = '';
				document.getElementById('remarks').value = '';
				document.getElementById('total_qty').value = '0.00';
				document.getElementById('total_discount').value = '0.00';
				document.getElementById('total_value').value = '0.00';
				
				document.getElementById('newrecord').innerHTML = ''; //reset the item rows when change the selected PO
			}else{
				
				//alert(refno1);
				var jqXHR2 = $.ajax({
					type: "POST",
					url: baseurl + "index.php/Grnr/getRefno1data",
					//data is the product id (selectedData)
					data: {data:refno1},//po no pass to getRefno1data() as a parameter
					dataType: 'json',
					success: function(data) {
						
						//console.log(data);
						var sup_id = data.refno1_data[0].sup_id;
						mySupplier = sup_id; //this is created to stop changing PO supplier
						var manual_no = data.refno1_data[0].manual_no;
						var remarks = data.refno1_data[0].remarks;
						var total_qty = data.refno1_data[0].total_qty;
						var total_discount = data.refno1_data[0].total_discount;
						var total_value = data.refno1_data[0].total_value;
						//console.log(data.refno1_det_data[2].value);
						document.getElementById('sup_id').value = sup_id;
						document.getElementById('manual_no').value = manual_no;
						document.getElementById('remarks').value = remarks;
						document.getElementById('total_qty').value = total_qty;
						document.getElementById('total_discount').value = total_discount;
						document.getElementById('total_value').value = total_value;
						
						
						var rowCount = data.refno1_det_data.length;
						
						var countNew = 0;
						string2 = '';
						//console.log(data.refno1_det_data);
						document.getElementById('newrecord').innerHTML = ''; //reset the item rows when change the selected PO
						
						var totalBalanceVal = 0;
						for(countNew=0; countNew < rowCount; countNew++){
							
							rowValue = Number(data.refno1_det_data[countNew].balance_qty) * Number(data.refno1_det_data[countNew].purchase_price);
							totalBalanceVal = Number(totalBalanceVal) + Number(rowValue);
							
							
							string2 = ('<div class = "row childrow" style = "margin-top:4px"; id="itemRows' + countNew + '" >' +
										'<div class="col-xs-1 col-sm-1 col-md-1"><input type="textbox" value="' +data.refno1_det_data[countNew].item_code+ '" class = "form-control item_code_check" readonly id="itemcode' +countNew+ '" name="itemcode' +countNew+ '" required="required" style="text-align:center;"></div>' +
										'<div class="col-xs-3 col-sm-3 col-md-3"><input type="textbox" value="' +data.refno1_det_data[countNew].row_name+ '" class = "form-control itemname_check" id="itemname' +countNew+ '" name="itemname' +countNew+ '" readonly ></div>' + 
										'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" value="' +data.refno1_det_data[countNew].qty+ '" onblur="calValue(this.id, this.value)" class = "form-control qty_check" id="qty' +countNew+ '" min = "1" max = "'+data.refno1_det_data[countNew].qty+'" name="qty' +countNew+ '" required="required" style="text-align:right;"></div>' + 
										'<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" value="' +data.refno1_det_data[countNew].price+ '" class = "form-control price_check" id="price' +countNew+ '" name="price' +countNew+ '" readonly style="text-align:center;" ></div>' + 
										'<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="0" value="' +data.refno1_det_data[countNew].discount+ '" class = "form-control discount_check" readonly id="discount' +countNew+ '" name="discount' +countNew+ '" style="text-align:center;"></div>' +
										'<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" value="' +data.refno1_det_data[countNew].value+ '" class = "form-control value_check" readonly id="value' +countNew+ '" name="value' +countNew+ '" style="text-align:right;"></div>' +
										'<input type="button" id="btnRemove" class="btn btn-danger btn-sm" value="X" title = "Remove this item">' +

										//'<input type="button" id="btnRemove" disabled class="btn btn-danger btn-sm" value="X" title = "disabled">' +
										'</div>' 
										);
									  $("#newrecord").append(string2);
						}
						//document.getElementById('total_value').value = Number(totalBalanceVal).toFixed(2);
						
					} 
				})
			}
		}
		
	</script>

	
	</head>
  <body class="hold-transition skin-blue sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">
      <!-- Header -->
		<?php $this->load->view("header.php"); ?> <!-- import header from header.php in view folder-->
	  <!-- Header -->
      <!-- SideBar -->
		<?php $this->load->view("sidebar.php"); ?> <!-- import sidebar from sidebar.php in view folder-->
	  <!-- SideBar -->
	  <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Add Good Return Note
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">GRNR Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="data_save" method="post" data-parsley-validate>
                  <div class="box-body">
				  	<div class="form-group">
						<label for="RefNo" class="col-sm-2 control-label">RefNo</label>
						<div class="col-sm-4">
							<input type="text" class="form-control" id="RefNo" name="RefNo" placeholder="RefNo" readonly>
						</div>
                    </div>
                    <div class="form-group">
                      <label for="Refno1" class="col-sm-2 control-label">RefNo1</label>
                      <div class="col-sm-4">
						<select class="selectpicker form-control col-md-7 col-xs-12 input-sm" data-show-subtext="true" data-live-search="true" id="refno1" name="refno1" required="" onchange="getRefno1data(this.id);" >
							<option value="">Select GRN</option>
							<?php 
							//var_dump($data['item_type']);die;
								foreach($grn as $grni ){
									echo '<option value='.$grni->refno .'>'.$grni->refno. '</option>';
								}
							?>
						</select>
                      </div>
					  <label for="date" class="col-sm-1 control-label">Date<span style="color:red">* </span></label>
					  <div class="col-sm-2">
                        <input type="date" class="form-control" id="date" name="date" readonly value="<?php echo date("Y-m-d"); ?>" required="" data-parsley-trigger="keyup">
                      </div>
					  <label for="active" class="col-sm-1 control-label"></label>
					  <div class="col-sm-2">
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" id="active" name="active" checked> Active
                          </label>
                        </div>
                      </div>					  
                    </div>
					<div class="form-group">
                      <label for="manual_no" class="col-sm-2 control-label">Manual No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="manual_no" name="manual_no" placeholder="Manual No" >
                      </div>
					  <label for="sup_id" class="col-sm-1 control-label">Supplier<span style="color:red">* </span></label>
					  <div class="col-sm-4">
						<select class="form-control" id="sup_id" name="sup_id" required="" >
							<option value="">Select Supplier</option>
							<?php 
							//var_dump($data['item_type']);die;
								foreach($supplier as $sup ){
									echo '<option value='.$sup->sup_id .'>'.$sup->sup_id .' - '.$sup->sup_name. '</option>';
								}
							?>
						</select>
					  </div>
                    </div>
					
					<div class="form-group">
						<label for="remarks" class="col-sm-2 control-label">Remarks</label>
						<div class="col-sm-9">
							<input type="text" class="form-control" id="remarks" name="remarks" placeholder="Remarks" >
						</div>
                    </div>
					
					<hr class="solid">

					
					
					<!-- -----------data table grid----------------------------------------------------------------- -->
					<table>
						<tr>
							<th class = "col-xs-1 col-sm-1 col-md-1">Item Code </th>
							<th class = "col-xs-3 col-sm-3 col-md-3">Item Description </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Quantity </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Price </th>
							<th class = "col-xs-1 col-sm-1 col-md-1">Discount </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Value</th>
						</tr>
					</table>

					<!-- <div class = "row"><div id = "display"></div></div><br> -->
						
					<div id='dataTablePacking'>
						<!--			
							<div class = "row child" style = "margin-top:4px"; id="itemRows0">
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode0" name="itemcode0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname0" name="itemname0"></div>
								<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" required="required" onblur="check_qty(this.id, this.value); calValue(this.id, this.value)" class = "form-control qty_check" id="qty0" name="qty0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="check_price(this.id, this.value); calValue(this.id, this.value)" class = "form-control price_check" id="price0" name="price0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" onblur="calValue(this.id, this.value)" class = "form-control discount_check"  id="discount0" name="discount0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" readonly class = "form-control value_check" id="value0" name="value0"></div>
								<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">
							</div>
						-->		
					</div>
						
						
						
					<!-- -----------data table grid end----------------------------------------------------------------- -->
					<div id = "newrecord"></div>
					
					<div class="row" id="lastrow">
					  <br>
						<div class="col-md-8 col-sm-6 col-xs-2"></div>
						<!--<div><button style="margin-left:88px;" type="button" id="addnewitem" name="addnewitem" class="btn btn-default col-md-2 col-sm-4 col-xs-5" title = "Add new row for new new item">Add New Item</button></div><br>-->
						<div class="col-md-9 col-sm-7 col-xs-6"></div>
					</div>                   
					
					<br><br><br><br><br>
					
					
					<input type='text' hidden name='hdnCount' id='rowCount'><br>
					<input type='text' hidden name="hdnItemDetails" id='hdnItemDetails'>


					<hr class="solid">					
					<div class="form-group">
					<label for="total_qty" class="col-sm-2 control-label"> Total Qty</label>
                      <div class="col-sm-2">
                        <input type="text" class="form-control" readonly id="total_qty" name="total_qty" placeholder="Total Qty" >
                      </div>
					<label for="total_discount" class="col-sm-2 control-label"> Total Discount</label>
                      <div class="col-sm-2">
                        <input type="text" class="form-control" readonly id="total_discount" name="total_discount" placeholder="Total Discount" >
                      </div>
					<label for="total_value" class="col-sm-2 control-label"> Total Value</label>
                      <div class="col-sm-2">
                        <input type="text" class="form-control" readonly id="total_value" name="total_value" placeholder="Total Value" >
                      </div>
                    </div>
					<hr class="solid">
					
                </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" onclick="resetValidation();" class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Grnr/index'">List</button>
                    <button type="submit" class="btn btn-success pull-right">Submit</button>
                  </div><!-- /.box-footer -->
                </form>
				
            </div><!-- /.box -->
		
          </div><!-- /.box --> <!--PAGE CONTENT END----------------------------------------------------------------------------------------------->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
	  <!-- Footer -->
		<?php $this->load->view("footer.php"); ?> <!-- import footer from footer.php in view folder-->
	  <!-- Footer -->
    </div><!-- ./wrapper -->
	
	<script>
		function resetValidation() {
			$('#data_save').parsley().reset();
			location.reload();
		}
	</script>
	


  </body>
</html>
