<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | View GRNR Page</title>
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
            View Good Return Note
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
				<?php
					foreach($ViewHeaderData as $headerData){
						//print_r ($editData); //print the array at once
						$id				= $headerData->id;
						$refno 			= $headerData->refno;
						$refno1 		= $headerData->refno1;
						$date 			= $headerData->date;
						$active			= $headerData->active;
						$manual_no		= $headerData->manual_no;
						$sup_id			= $headerData->sup_id;
						$remarks		= $headerData->remarks;
						$total_qty		= $headerData->total_qty;
						$total_discount	= $headerData->total_discount;
						$total_value	= $headerData->total_value;
						//$packing_id	= $headerData->packing_id;
						//$row_id		= $headerData->row_id;
						
						//$user_role=$headerData->user_role;
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="view_data" method="post" data-parsley-validate>
				<div class="box-body">
					<div class="form-group">
						<label for="RefNo" class="col-sm-2 control-label">RefNo</label>
						<div class="col-sm-4">
							<input type="text" class="form-control" id="RefNo" name="RefNo" value ="<?php echo $refno ?>" placeholder="RefNo" readonly>
						</div>
                    </div>
                    <div class="form-group">
                      <label for="Refno1" class="col-sm-2 control-label">RefNo1</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="refno1" name="refno1" value ="<?php echo $refno1 ?>" placeholder="RefNo" readonly >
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
                        <input type="text" class="form-control" id="manual_no" name="manual_no" readonly value ="<?php echo $manual_no; ?>" placeholder="Manual No" >
                      </div>
					  <label for="sup_id" class="col-sm-1 control-label">Supplier<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="sup_id" name="sup_id" required="" disabled>
                        <option value="">Select Supplier</option>
						<?php 
						//var_dump($data['item_type']);die;
							foreach($supplier as $sup ){
								if($sup->sup_id == $headerData->sup_id){
									echo '<option selected="selected" value='.$sup->sup_id .'>'.$sup->sup_id .' - '.$sup->sup_name. '</option>';	
								}else{
									echo '<option value='.$sup->sup_id .'>'.$sup->sup_id .' - '.$sup->sup_name. '</option>';
								}
								
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<div class="form-group">
					<label for="remarks" class="col-sm-2 control-label">Remarks</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" id="remarks" name="remarks" readonly value="<?php echo $remarks; ?>" placeholder="Remarks" >
                      </div>
                    </div>
					
					<hr class="solid">

					
					
					<!-- -----------data table grid----------------------------------------------------------------- -->
					<table>
						<tr>
							<th class = "col-xs-2 col-sm-2 col-md-2">Item Code </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Item Description </th>
							<th class = "col-xs-1 col-sm-1 col-md-1">Quantity </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Price </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Discount </th>
							<th class = "col-xs-2 col-sm-2 col-md-2">Value</th>
						</tr>
					</table>

					<!-- <div class = "row"><div id = "display"></div></div><br> -->
						
					<div id='dataTablePacking'>
						<?php 
							foreach($EditViewGridData as $item_grid){
						?>
							<div class = "row child" style = "margin-top:4px"; id="itemRows0">
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" disabled value="<?php echo $item_grid->item_code; ?>" onblur="checkData(this.id);" required="required" onfocus="myFunction(this.id);" class = "form-control itemcode_check" id="itemcode0" name="itemCode0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="textbox" disabled value="<?php echo $item_grid->row_name; ?>" onblur="checkData2(this.id);" onfocus="myFunction2(this.id);" class = "form-control itemname_check" id="itemname0" name="itemname0"></div>
								<div class="col-xs-1 col-sm-1 col-md-1"><input type="number" min="1" required="required" disabled value="<?php echo $item_grid->qty; ?>" onblur="check_qty(this.id, this.value); calValue(this.id, this.value)" class = "form-control qty_check" id="qty0" name="qty0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_grid->price; ?>" onblur="check_price(this.id, this.value); calValue(this.id, this.value)" class = "form-control price_check" id="price0" name="price0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_grid->discount; ?>" class = "form-control discount_check" onblur="calValue(this.id, this.value)" id="discount0" name="discount0"></div>
								<div class="col-xs-2 col-sm-2 col-md-2"><input type="number" min="1" required="required" disabled value="<?php echo $item_grid->value; ?>" readonly class = "form-control value_check" id="value0" name="value0"></div>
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
					<div class="form-group">
					<label for="total_qty" class="col-sm-2 control-label"> Total Qty</label>
                      <div class="col-sm-2">
                        <input type="text" class="form-control" readonly id="total_qty" name="total_qty" value="<?php echo $total_qty; ?>" placeholder="Total Qty" >
                      </div>
					<label for="total_discount" class="col-sm-2 control-label"> Total Discount</label>
                      <div class="col-sm-2">
                        <input type="text" class="form-control" readonly id="total_discount" name="total_discount" value="<?php echo $total_discount; ?>" placeholder="Total Discount" >
                      </div>
					<label for="total_value" class="col-sm-2 control-label"> Total Value</label>
                      <div class="col-sm-2">
                        <input type="text" class="form-control" readonly id="total_value" name="total_value" value="<?php echo $total_value; ?>" placeholder="Total Value" >
                      </div>
                    </div>
					<hr class="solid">
					
                </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Grnr/index'">List</button>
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
