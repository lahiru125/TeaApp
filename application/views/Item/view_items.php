<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | View Item Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	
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
            View Item
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Item Information</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($ViewData as $editData){
						//print_r ($editData); //print the array at once
						$id			= $editData->id;
						$item_code 	= $editData->item_code;
						$active		= $editData->active;
						$item_name	= $editData->item_name;
						$type_id	= $editData->type_id;
						$uom		= $editData->uom;
						$group_id	= $editData->group_id;
						$stand_id	= $editData->stand_id;
						$grade_id	= $editData->grade_id;
						$no_bags	= $editData->no_bags;
						$lot_no		= $editData->lot_no;
						$shelf_life	= $editData->shelf_life;
						$net_weight	= $editData->net_weight;
						$ppmc		= $editData->ppmc;
						$gwpmc		= $editData->gwpmc;
						//$packing_id	= $editData->packing_id;
						//$row_id		= $editData->row_id;
						
						//$user_role=$editData->user_role;
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="view_data" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="item_code" class="col-sm-2 control-label">Item Code<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="item_code" name="item_code" placeholder="Item Code Length(4)" readonly value ="<?php echo $item_code; ?>" required="" data-parsley-Maxlength="4" data-parsley-type="alphanum" data-parsley-trigger="keyup">
                      </div>
					  <label for="active" class="col-sm-2 control-label"></label>
					  <div class="col-sm-4">
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" id="active" name="active" disabled value ="<?php echo $active; ?>" checked> Active
                          </label>
                        </div>
                      </div>
                    </div>
					<div class="form-group">
                      <label for="item_name" class="col-sm-2 control-label">Item Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="item_name" name="item_name" placeholder="Item Name" readonly value ="<?php echo $item_name; ?>" required="" data-parsley-type="alphanum" data-parsley-trigger="keyup">
                      </div>
					  <label for="type_id" class="col-sm-2 control-label">Item Type<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="type_id" name="type_id" disabled required="" >
                        <option value="">Select Item Type</option>
						<?php 
						//var_dump($data['item_type']);die;
							foreach($item_type as $type ){
								if($type->type_id == $editData->type_id){
									echo '<option selected="selected" value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_code. '</option>';
								}else{
									echo '<option value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_code. '</option>';
								}
								
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<div class="form-group">
                      <label for="uom" class="col-sm-2 control-label">UOM<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="uom" name="uom" placeholder="Unit Of Measure" readonly value ="<?php echo $uom; ?>" required="" data-parsley-pattern="^[a-zA-Z\s-]+$" data-parsley-trigger="keyup">
                      </div>
					  <label for="group_id" class="col-sm-2 control-label">Item Group<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="group_id" name="group_id" disabled required="" >
                        <option value="">Select Item Group</option>
						<?php 
						//var_dump($data['item_group']);die;
							foreach($item_group as $group ){
								if($group->group_id == $editData->group_id){
									echo '<option selected="selected" value='.$group->group_id .'>'.$group->group_id .' - '.$group->group_code. '</option>';
								}else{
										echo '<option value='.$group->group_id .'>'.$group->group_id .' - '.$group->group_code. '</option>';
								}
								
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<hr class="solid">
	
					<div class="form-group">
					<label for="stand_id" class="col-sm-2 control-label">Standard</label>
					  <div class="col-sm-4">
                      <select class="form-control" id="stand_id" name="stand_id" disabled>
                        <option value="">Select Standard</option>
						<?php 
						//var_dump($data['item_standard']);die;
							foreach($item_standard as $standard ){
								if($standard->stand_id == $editData->stand_id){
									echo '<option selected="selected" value='.$standard->stand_id .'>'.$standard->stand_id .' - '.$standard->stand_code. '</option>';
								}else{
									echo '<option value='.$standard->stand_id .'>'.$standard->stand_id .' - '.$standard->stand_code. '</option>';
								}
								
							}
						?>
                      </select>
					  </div>
					  <label for="grade_id" class="col-sm-2 control-label">Grade</label>
					  <div class="col-sm-4">
                      <select class="form-control" id="grade_id" name="grade_id" disabled>
                        <option value="">Select Grade</option>
						<?php 
						//var_dump($data['item_grade']);die;
							foreach($item_grade as $grade ){
								if($grade->grade_id == $editData->grade_id){
									echo '<option selected="selected" value='.$grade->grade_id .'>'.$grade->grade_id .' - '.$grade->grade_code. '</option>';
								}else{
									echo '<option value='.$grade->grade_id .'>'.$grade->grade_id .' - '.$grade->grade_code. '</option>';
								}
								
							}
						?>
                      </select>
					  </div>
					</div>
                    
					<div class="form-group">
                      <label for="no_bags" class="col-sm-2 control-label">No Of Bags</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="no_bags" name="no_bags" readonly value ="<?php echo $no_bags; ?>" placeholder="No Of Bags" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
					  <label for="lot_no" class="col-sm-2 control-label">Lot No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="lot_no" name="lot_no" readonly value ="<?php echo $lot_no; ?>" placeholder="Lot No" data-parsley-type="alphanum" data-parsley-trigger="keyup">
                      </div>
                    </div>
					
					<div class="form-group">
                      <label for="shelf_life" class="col-sm-2 control-label">Shelf Life</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="shelf_life" name="shelf_life" readonly value ="<?php echo $shelf_life; ?>" placeholder="Shelf Life" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
					  <label for="net_weight" class="col-sm-2 control-label">Net Weight</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="net_weight" name="net_weight" readonly value ="<?php echo $net_weight; ?>" placeholder="Net Weight 0.00" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
                    </div>
					
					<div class="form-group">
                      <label for="ppmc" class="col-sm-2 control-label">Packing Per M/C</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="ppmc" name="ppmc" placeholder="Packing Per M/C 0.00" readonly value ="<?php echo $ppmc; ?>" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
					  <label for="gwpmc" class="col-sm-2 control-label">Gross Weight Per M/C</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="gwpmc" name="gwpmc" placeholder="Gross Weight Per M/C 0.00" readonly value ="<?php echo $gwpmc; ?>" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
                    </div>
					
					<hr class="solid">
					
					<!-- -----------data table grid----------------------------------------------------------------- -->
					<table>
						<tr>
							<th class = "col-xs-2 col-sm-2 col-md-2">Packing Code </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Packing Description </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">No Of Qty </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Length </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Width </th>
							<th class = "col-xs-1 col-sm-1 col-md-1">Height</th>
						</tr>
					</table>

					<!-- <div class = "row"><div id = "display"></div></div><br> -->
						
					<div id='dataTablePacking'>
						<?php 
							foreach($EditViewGrid1Data as $item_pack){
						?>
							<div class = "row child" style = "margin-top:4px"; id="itemRows0">
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" disabled value="<?php echo $item_pack->packing_code; ?>" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control pack_code_check" id="packCode0" name="packCode0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" disabled value="<?php echo $item_pack->packing_name; ?>"onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control pack_des_check" id="packDes0" name="packDes0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_pack->qty; ?>" onblur="check_qty(this.id, this.value);" class = "form-control pack_qty_check" id="packQty0" name="packQty0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_pack->length; ?>" onblur="check_length(this.id, this.value);" class = "form-control pack_length_check" id="packLength0" name="packLength0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_pack->width; ?>" onblur="check_width(this.id, this.value);" class = "form-control pack_width_check" id="packWidth0" name="packWidth0"></div>
								<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" required="required" disabled value="<?php echo $item_pack->height; ?>" onblur="check_heigth(this.id, this.value);" class = "form-control pack_heigth_check" id="packHeigth0" name="packHeigth0"></div>
								<input type="button" class="btn btn-danger btn-sm" id="btnRemove" value="X" title = "Remove this item">
							</div>
						<?php } ?>
					</div>
						
						
						
   					<!-- -----------data table grid end----------------------------------------------------------------- -->
					<div id = "newrecord"></div>
					
					<div class="row" id="lastrow">
					  <br>
						<div class="col-md-8 col-sm-6 col-xs-2"></div>
						<div><button style="margin-left:88px;" type="button" id="addnewitem" name="addnewitem" class="btn btn-default col-md-2 col-sm-4 col-xs-5" title = "Add new row for new new item">Add New Item</button></div><br>
						<div class="col-md-9 col-sm-7 col-xs-6"></div>
					</div>                   
					
					<br><br><br><br><br>
					
					
					<input type='text' hidden name='hdnCount' id='rowCount'><br>
					<input type='text' hidden name="hdnItemDetails" id='hdnItemDetails'>


					<hr class="solid">
									
					<!-- -----------data table grid----------------------------------------------------------------- -->
					<table>
						<tr>
							<th class = "col-xs-3 col-sm-3 col-md-3">Row Code </th>
							<th class = "col-xs-5 col-sm-6 col-md-6">Row Description </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Quantity </th>
							<th class = "col-xs-1 col-sm-2 col-md-2">UOM</th>
						</tr>
					</table>

					<!-- <div class = "row"><div id = "display"></div></div><br> -->
						
					<div id='dataTableRecipe'>
						<?php 
							foreach($EditViewGrid2Data as $item_recipe){
						?>
							<div class = "row child" style = "margin-top:4px"; id="itemRowRecipe0">
								<div class="col-xs-3 col-sm-3 col-md-3"><input type="textbox" disabled value="<?php echo $item_recipe->row_code; ?>" onblur="checkData3(this.id);" required="required" onfocus="myFunction3(this.id);" class = "form-control row_code_check" id="rowCode0" name="rowCode0"></div>
								<div class="col-xs-5 col-sm-5 col-md-5"><input type="textbox" disabled value="<?php echo $item_recipe->row_name; ?>" onblur="checkData4(this.id);" onfocus="myFunction4(this.id);" class = "form-control row_des_check" id="rowDes0" name="rowDes0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_recipe->qty; ?>" onblur="check_qty1(this.id, this.value);" class = "form-control row_qty_check" id="rowQty0" name="rowQty0"></div>
								<div class="col-xs-1 col-sm-1 col-md-1"><input type="text" required="required" disabled value="<?php echo $item_recipe->uom; ?>" class = "form-control row_uom_check" id="rowUom0" name="rowUom0"></div>
								<input type="button" class="btn btn-danger btn-sm" id="btnRemove1" value="X" title = "Remove this item">
							</div>
						<?php } ?>
					</div>
						
						
						
   					<!-- -----------data table grid end----------------------------------------------------------------- -->
					<div id = "newrecord1"></div>
					
					<div class="row" id="lastrow">
					  <br>
						<div class="col-md-8 col-sm-6 col-xs-2"></div>
						<div><button style="margin-left:88px;" type="button" id="addnewitem1" name="addnewitem1" class="btn btn-default col-md-2 col-sm-4 col-xs-5" title = "Add new row for new new item">Add New Item</button></div><br>
						<div class="col-md-9 col-sm-7 col-xs-6"></div>
					</div>                   
					
					<br><br><br><br><br>
					
					
					<input type='text' hidden name='hdnCount1' id='rowCount1'><br>
					<input type='text' hidden name="hdnItemDetails1" id='hdnItemDetails1'>
					
					<hr class="solid">
					
					
					
					<div class="form-group">
					<input type="hidden" class="form-control" id="id" name="id" value="<?php echo $id; ?>">
					</div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Item/index'">List</button>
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
