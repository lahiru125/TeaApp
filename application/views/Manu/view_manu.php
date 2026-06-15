<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | View Manu Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	

	<script>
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
            View Manufacture Note
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">MN Information</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($ViewHeaderData as $headerData){
						//print_r ($editData); //print the array at once
						$id				= $headerData->id;
						$refno 			= $headerData->refno;
						$date 			= $headerData->date;
						$active			= $headerData->active;
						$manual_no		= $headerData->manual_no;
						$cus_id			= $headerData->cus_id;
						$remarks		= $headerData->remarks;
						//$packing_id	= $headerData->packing_id;
						//$row_id		= $headerData->row_id;
						
						//$user_role=$headerData->user_role;
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="view_data" method="post" data-parsley-validate>
				<div class="box-body">
				<div class="form-group">
                      <label for="Refno" class="col-sm-2 control-label">RefNo</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="refno" name="refno" placeholder="RefNo" value='<?php echo $refno; ?>'disabled >
                      </div>
					  <label for="date" class="col-sm-1 control-label">Date<span style="color:red">* </span></label>
					  <div class="col-sm-2">
                        <input type="date" class="form-control" id="date" name="date" readonly value="<?php echo date("Y-m-d"); ?>" required="" data-parsley-trigger="keyup">
                      </div>
					  <label for="active" class="col-sm-1 control-label"></label>
					  <div class="col-sm-2">
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" id="active" name="active" checked disabled> Active
                          </label>
                        </div>
                      </div>					  
                    </div>
					<div class="form-group">
                      <label for="manual_no" class="col-sm-2 control-label">Manual No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="manual_no" name="manual_no" placeholder="Manual No" value='<?php echo $manual_no; ?>' disabled>
                      </div>
					  <label for="cus_id" class="col-sm-1 control-label">Customer</label>
					  <div class="col-sm-4">
                      <select class="form-control" id="cus_id" name="cus_id" disabled>
                        <option value="">Select Customer</option>
						<?php 
						//var_dump($data['item_type']);die;
							foreach($customer as $cus ){
								if($cus->cus_id == $headerData->cus_id){
									echo '<option selected="selected" value='.$cus->cus_id .'>'.$cus->cus_id .' - '.$cus->cus_name. '</option>';
								}else{
									echo '<option value='.$cus->cus_id .'>'.$cus->cus_id .' - '.$cus->cus_name. '</option>';
								}
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<div class="form-group">
					<label for="remarks" class="col-sm-2 control-label">Remarks</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" id="remarks" name="remarks" placeholder="Remarks" value='<?php echo $remarks; ?>' disabled >
                      </div>
                    </div>
					
					<hr class="solid">

					
					
					<!-- -----------data table grid----------------------------------------------------------------- -->
					<table>
						<tr>
							<th class = "col-md-3">Item Code </th>
							<th class = "col-md-3">Item Description </th>
							<th class = "col-md-3">NO of Packs </th>
							<th class = "col-md-2">Cost Price</th>
						</tr>
					</table>

					<!-- <div class = "row"><div id = "display"></div></div><br> -->
						
					<div id='dataTablePacking'>
						<?php 
							foreach($EditViewGridData as $item_grid){
						?>
							<div class = "row child itemRow" style = "margin-top:4px"; id="itemRows0">
								<div class="col-md-3"><input type="textbox" disabled value="<?php echo $item_grid->item_code; ?>" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode0" name="itemcode0"></div>
								<div class="col-md-3"><input type="textbox" disabled value="<?php echo $item_grid->item_name; ?>" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname0" name="itemname0"></div>
								<div class="col-md-3"><input type="number" disabled value="<?php echo $item_grid->qty; ?>" min="1" required="required" onblur="check_qty(this.id, this.value); getMaterials()" class = "form-control qty_check" id="qty0" name="qty0"></div>
								<div class="col-md-2"><input type="number" disabled value="<?php echo $item_grid->price; ?>" min="1" required="required" onblur="check_price(this.id, this.value); getMaterials()" class = "form-control price_check" id="price0" name="price0"></div>
								<input type="button" disabled class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">
							</div>
						<?php } ?>
					</div>
						
						
						
					<!-- -----------data table grid end----------------------------------------------------------------- -->
					<div id = "newrecord"></div>
					
					<div class="row" id="lastrow">
					  <br>
						<div class="col-md-8 col-sm-6 col-xs-2"></div>
						<!-- add_manu.js fire when click addnewitem button-->
						<div><button style="margin-left:88px;" type="button" id="addnewitem" name="addnewitem" onclick=getMaterials(); class="btn btn-default col-md-2 col-sm-4 col-xs-5" title = "Add new row for new new item">view Materials</button></div><br>
						<div class="col-md-9 col-sm-7 col-xs-6"></div>
					</div>                   
					
					<br><br><br>
					<div id='material_details'></div>
					<br><br>
					
					
					<input type='text' hidden name='hdnCount' id='rowCount'><br>
					<input type='text' hidden name="hdnItemDetails" id='hdnItemDetails'>


					<hr class="solid">
					<hr class="solid">
					
                </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Manu/index'">List</button>
                    <button type="submit" disabled class="btn btn-success pull-right">Submit</button>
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

  </body>
</html>
