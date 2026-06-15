<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Add Manufacture Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/manu/add_manu.js"></script>
	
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
			if(data < 1){
				swal("Not a valid cost price!");
				document.getElementById(id).value = '';
			}
		}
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
            Add Manufacture Note
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Manufacture Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="data_save" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="Refno" class="col-sm-2 control-label">RefNo</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="refno" name="refno" placeholder="RefNo" readonly >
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
					  <label for="cus_id" class="col-sm-1 control-label">Customer</label>
					  <div class="col-sm-4">
                      <select class="form-control" id="cus_id" name="cus_id" hidden>
                        <option value="">Select Customer</option>
						<?php 
						//var_dump($data['item_type']);die;
							foreach($customer as $cus ){
								echo '<option value='.$cus->cus_id .'>'.$cus->cus_id .' - '.$cus->cus_name. '</option>';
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
							<th class = "col-md-3">Item Code </th>
							<th class = "col-md-3">Item Description </th>
							<th class = "col-md-3">NO of Packs </th>
							<th class = "col-md-2">Cost Price </th>
						</tr>
					</table>

					<!-- <div class = "row"><div id = "display"></div></div><br> -->
						
					<div id='dataTablePacking'>
						<div class = "row child itemRow" style = "margin-top:4px"; id="itemRows0">
							<div class="col-md-3"><input type="textbox" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode0" name="itemcode0"></div>
							<div class="col-md-3"><input type="textbox" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname0" name="itemname0"></div>
							<div class="col-md-3"><input type="number" min="1" required="required" onblur="check_qty(this.id, this.value); getMaterials()" class = "form-control qty_check" id="qty0" name="qty0"></div>
							<div class="col-md-2"><input type="number" min="1" required="required" onblur="check_price(this.id, this.value); getMaterials()" class = "form-control price" id="price0" name="price0"></div>
							<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">
						</div>
					</div>
						
						
						
					<!-- -----------data table grid end----------------------------------------------------------------- -->
					<div id = "newrecord"></div>
					
					<div class="row" id="lastrow">
					  <br>
						<div class="col-md-8 col-sm-6 col-xs-2"></div>
						<!-- add_manu.js fire when click addnewitem button-->
						<div><button style="margin-left:88px;" type="button" id="addnewitem" name="addnewitem" class="btn btn-default col-md-2 col-sm-4 col-xs-5" title = "Add new row for new new item">Add New Item</button></div><br>
						<div class="col-md-9 col-sm-7 col-xs-6"></div>
					</div>                   
					
					<br><br><br>
					<div id='material_details'></div> <!-- print materials here when -->
					<br><br>
					
					
					<input type='text' hidden name='hdnCount' id='rowCount'><br>
					<input type='text' hidden name="hdnItemDetails" id='hdnItemDetails'>


					<hr class="solid">
					<hr class="solid">
					
                </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" onclick="resetValidation();" class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Manu/index'">List</button>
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
		}
	</script>
	


  </body>
</html>
