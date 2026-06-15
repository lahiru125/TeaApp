<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Edit Row Materials Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/row_materials/edit_row_materials.js"></script>
	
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
            Edit Row Materials
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Row Materials Information</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($EditViewData as $editData){
						//print_r ($editData); //print the array at once
						$id			= $editData->id;
						$row_code 	= $editData->row_code;
						$row_name	= $editData->row_name;
						$type_id	= $editData->type_id;
						$active		= $editData->active;
						//echo $row_type;die;
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="edit_data_save" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="row_code" class="col-sm-2 control-label">Material Code<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="row_code" name="row_code" placeholder="Row Material Code" value="<?php echo $row_code; ?>" required="" data-parsley-Maxlength="4" data-parsley-type="alphanum" data-parsley-trigger="keyup">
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
                      <label for="row_name" class="col-sm-2 control-label">Material Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="row_name" name="row_name" placeholder="Row Material Name" value="<?php echo $row_name; ?>" required="" >
                      </div>
					  <label for="row_type" class="col-sm-2 control-label">Row Type<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="row_type" name="row_type" required="" >
                        <option value="">Select Material Type</option>
						<?php 
						//print_r ($row_type);
							foreach($row_type as $type ){
								//print_r ($type);
								if($type->type_id == $editData->type_id){
										echo '<option selected="selected" value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_name. '</option>';
								}else{
										echo '<option value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_name. '</option>';
								}
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<div class="form-group">
					<input type="hidden" class="form-control" id="id" name="id" value="<?php echo $id; ?>">
					</div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled onclick="resetValidation();" class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Row_Material/index'">List</button>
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
