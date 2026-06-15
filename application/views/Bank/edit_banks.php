<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Edit Banks Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/banks/edit_banks.js"></script>
	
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
            Edit Banks
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Bank Information</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($EditViewData as $editData){
						//print_r ($editData); print the array at once
						$id			= $editData->id;
						$bank_code 	= $editData->bank_code;
						$bank_name	= $editData->bank_name;
						$branch_name= $editData->branch_name;
						$ac_no		= $editData->ac_no;
						$cus_id		= $editData->cus_id;
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="edit_data_save" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="bank_code" class="col-sm-2 control-label">Bank Code<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="bank_code" name="bank_code" placeholder="Bank Code" value="<?php echo $bank_code; ?>" required="" data-parsley-Maxlength="4" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
					  <label for="ac_no" class="col-sm-2 control-label">Account No<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="ac_no" name="ac_no" placeholder="A/C No" value="<?php echo $ac_no; ?>" required="" data-parsley-Maxlength="12" data-parsley-type="digits" data-parsley-trigger="keyup">
                      </div>
                    </div>
					<div class="form-group">
                      <label for="bank_name" class="col-sm-2 control-label">Bank Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Bank Name" value="<?php echo $bank_name; ?>" required="" data-parsley-pattern="^[a-zA-Z\s]+$" data-parsley-trigger="keyup">
                      </div>
					  <label for="cus_id" class="col-sm-2 control-label">Customer<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="cus_id" name="cus_id" required="">
                        <option value="">Select Customer</option>
						<?php 
						//var_dump($data['customer']);die;
							foreach($customer as $cus ){
								if($cus->cus_id == $editData->cus_id){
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
                      <label for="branch_name" class="col-sm-2 control-label">Branch Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="branch_name" name="branch_name" placeholder="Branch Name" value="<?php echo $branch_name; ?>" required="" data-parsley-pattern="^[a-zA-Z\s]+$" data-parsley-trigger="keyup">
                      </div>
                    </div>
					
					<div class="form-group">
					<input type="hidden" class="form-control" id="id" name="id" value="<?php echo $id; ?>">
					</div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled onclick="resetValidation();" class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Bank/index'">List</button>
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
