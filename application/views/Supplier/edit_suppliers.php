<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Edit Suppliers Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/suppliers/edit_suppliers.js"></script>
	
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
            Edit Suppliers
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Edit Suppliers</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($EditViewData as $editData){
						$sup_id		= $editData->sup_id;
						$email		= $editData->email;
						$active		= $editData->active;
						$sup_name	= $editData->sup_name;
						$mobile_no	= $editData->mobile_no;
						$sup_type	= $editData->sup_type;
						$br_no		= $editData->br_no;
						$address	= $editData->address;
						$sup_cat	= $editData->sup_cat;
						//echo $cus_cat;
						//echo $address;
						
						//print_r ($editData); print the array at once
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="edit_data_save" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="email" class="col-sm-2 control-label">Email<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" placeholder="Email" required="" data-parsley-trigger="change">
                      </div>
					  <label for="active" class="col-sm-2 control-label"></label>
					  <div class="col-sm-4">
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" id="active" name="active" value="<?php echo $active; ?>" checked> Active
                          </label>
                        </div>
                      </div>
                    </div>
					<div class="form-group">
                      <label for="sup_name" class="col-sm-2 control-label">Supplier Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="sup_name" name="sup_name" value="<?php echo $sup_name; ?>" placeholder="Supplier Name" required data-parsley-pattern="^[a-zA-Z\s]+$" data-parsley-trigger="keyup">
                      </div>
					  <label for="mobile_no" class="col-sm-2 control-label">Mobile No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control form-control-sm m-input phone-num" id="mobile_no" name="mobile_no" value="<?php echo $mobile_no; ?>" placeholder="Mobile No" data-parsley-trigger="keyup" data-parsley-validation-threshold="1" 
						data-parsley-debounce="500" 
						data-parsley-type="digits">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="sup_type" class="col-sm-2 control-label">Supplier Type<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <select class="form-control" id="sup_type" name="sup_type" value="<?php echo $sup_type; ?>" required>
                        <option value="">Select Supplier Type</option>
						<?php 
						//print_r($data['customerType']);die;
							foreach($supplierType as $type ){
								if($type->type_id == $editData->sup_type){
										echo '<option selected="selected" value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_name. '</option>';
								}else{
										echo '<option value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_name. '</option>';
								}
								
							}
						?>
                      </select>
                      </div>
					  <label for="br_no" class="col-sm-2 control-label">BR No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="br_no" name="br_no" value="<?php echo $br_no; ?>" placeholder="BR">
                      </div>
                    </div>
					<div class="form-group">
                      <label for="address" class="col-sm-2 control-label">Delivery Address<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <textarea name="address" id="address" rows ="4" cols="53" placeholder="Delivery Address" required><?php echo $address; ?></textarea>
                      </div>
					  <label for="sup_cat" class="col-sm-2 control-label">Supplier Category<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="sup_cat" name="sup_cat" value="<?php echo $sup_cat; ?>" required >
                        <option value="">Select Supplier Category</option>
						<?php 
						//var_dump($data['supplierCat']);die;
							foreach($supplierCat as $category ){
								if($category->category_id == $editData->sup_cat){
										echo '<option selected="selected" value='.$category->category_id .'>'.$category->category_id .' - '.$category->category_name. '</option>';
								}else{
										echo '<option value='.$category->category_id .'>'.$category->category_id .' - '.$category->category_name. '</option>';
								}
								
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<div class="form-group">
					<input type="hidden" class="form-control" id="sup_id" name="sup_id" value="<?php echo $sup_id; ?>">
					</div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled onclick="resetValidation();" class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Supplier/index'">List</button>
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
			$('#edit_data_save').parsley().reset();
		}
	</script>

  </body>
</html>
