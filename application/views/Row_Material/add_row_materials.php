<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Add Row Material Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/row_materials/add_row_materials.js"></script>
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
            Add Row Materials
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
                <!-- form start -->
                <form class="form-horizontal" id="data_save" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="row_code" class="col-sm-2 control-label">Material Code<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="row_code" name="row_code" placeholder="Row Material Code" required="" data-parsley-Maxlength="4" data-parsley-type="alphanum" data-parsley-trigger="keyup">
                      </div>
					  <label for="active" class="col-sm-2 control-label"></label>
					            <div class="col-sm-4">
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" id="active" name="active" checked> Active
                          </label>
                        </div>
                      </div>
                    </div>
					<div class="form-group">
                      <label for="row_name" class="col-sm-2 control-label">Material Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="row_name" name="row_name" placeholder="Row Material Name" required="">
                      </div>
					  <label for="row_type" class="col-sm-2 control-label">Row Type<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="row_type" name="row_type" required="" >
                        <option value="">Select Material Type</option>
						<?php 
						//var_dump($data['row_type']);die;
							foreach($row_type as $type ){
								echo '<option value='.$type->type_id .'>'.$type->type_id .' - '.$type->type_name. '</option>';
							}
						?>
                      </select>
					  </div>
                    </div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" onclick="resetValidation();" class="btn btn-default">Reset</button>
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
			$('#data_save').parsley().reset();
		}
	</script>


  </body>
</html>
