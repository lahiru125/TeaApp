<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | View Customers Page</title>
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
            View Customers
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">View Customers</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($cusViewData as $editData){
						$cus_id		= $editData->cus_id;
						$email		= $editData->email;
						$active		= $editData->active;
						$cus_name	= $editData->cus_name;
						$mobile_no	= $editData->mobile_no;
						$cus_type	= $editData->cus_type;
						$br_no		= $editData->br_no;
						$address	= $editData->address;
						$cus_cat	= $editData->cus_cat;
						//$user_role=$editData->user_role;
						
						//print_r ($editData); print the array at onece
					}
				
				?> 
                <!-- form start -->
                <form class="form-horizontal" id="view_user" method="post" data-parsley-validate>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="email" class="col-sm-2 control-label">Email<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" readonly placeholder="Email" required="" data-parsley-trigger="change">
                      </div>
					  <label for="active" class="col-sm-2 control-label"></label>
					  <div class="col-sm-4">
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" id="active" name="active" value="<?php echo $active; ?>" disabled checked> Active
                          </label>
                        </div>
                      </div>
                    </div>
					<div class="form-group">
                      <label for="cus_name" class="col-sm-2 control-label">Customer Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="cus_name" name="cus_name" value="<?php echo $cus_name; ?>" readonly placeholder="Customer Name" required data-parsley-pattern="^[a-zA-Z\s]+$" data-parsley-trigger="keyup">
                      </div>
					  <label for="mobile_no" class="col-sm-2 control-label">Mobile No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control form-control-sm m-input phone-num" id="mobile_no" name="mobile_no" value="<?php echo $mobile_no; ?>" readonly placeholder="Mobile No" data-parsley-trigger="keyup" data-parsley-validation-threshold="1" 
						data-parsley-debounce="500" 
						data-parsley-type="digits">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="cus_type" class="col-sm-2 control-label">Customer Type<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <select class="form-control" id="cus_type" name="cus_type" disabled value="<?php echo $cus_type; ?>" required>
                        <option value="">Select Customer Type</option>
						<?php 
						//print_r($data['customerType']);die;
							foreach($customerType as $type ){
								if($type->type_id == $editData->cus_type){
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
                        <input type="text" class="form-control" id="br_no" name="br_no" readonly value="<?php echo $br_no; ?>" placeholder="BR">
                      </div>
                    </div>
					<div class="form-group">
                      <label for="address" class="col-sm-2 control-label">Delivery Address<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <textarea name="address" id="address" rows ="4" cols="53" placeholder="Delivery Address" disabled required><?php echo $address; ?></textarea>
                      </div>
					  <label for="cus_cat" class="col-sm-2 control-label">Customer Category<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="cus_cat" name="cus_cat" disabled value="<?php echo $cus_cat; ?>" required >
                        <option value="">Select Customer Category</option>
						<?php 
						//var_dump($data['CustomerCat']);die;
							foreach($customerCat as $category ){
								if($category->category_id == $editData->cus_cat){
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
					<input type="hidden" class="form-control" id="cus_id" name="cus_id" value="<?php echo $cus_id; ?>">
					</div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/Customer/index'">List</button>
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
