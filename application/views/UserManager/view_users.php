<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | View Users Page</title>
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
            View Users
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">View Users</h3>
                </div><!-- /.box-header -->
				<?php
					foreach($userEditViewData as $editData){
						$user_id	= $editData->user_id;
						$email		= $editData->email;
						$active		= $editData->active;
						$full_name	= $editData->full_name;
						$mobile_no	= $editData->mobile_no;
						$password	= $editData->password;
						$nic		= $editData->nic;
						$cpassword	= $editData->password;
						$cpassword	= $editData->password;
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
                      <label for="full_name" class="col-sm-2 control-label">Full Name<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $full_name; ?>" readonly placeholder="Full Name" required data-parsley-pattern="^[a-zA-Z\s]+$" data-parsley-trigger="keyup">
                      </div>
					  <label for="mobile_no" class="col-sm-2 control-label">Mobile No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control form-control-sm m-input phone-num" id="mobile_no" name="mobile_no" value="<?php echo $mobile_no; ?>" readonly placeholder="Mobile No" data-parsley-trigger="keyup" data-parsley-validation-threshold="1" 
						data-parsley-debounce="500" 
						data-parsley-type="digits" 
						data-parsley-minlength="10" 
						data-parsley-maxlength="10">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="password" class="col-sm-2 control-label">Password<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="password" class="form-control" id="password" name="password" value="<?php echo $password; ?>" readonly placeholder="Password" required data-parsley-length="[8,16]" data-parsley-trigger="keyup">
                      </div>
					  <label for="nic" class="col-sm-2 control-label">NIC No</label>
                      <div class="col-sm-4">
                        <input type="text" class="form-control" id="nic" name="nic" value="<?php echo $nic; ?>" readonly placeholder="NIC">
                      </div>
                    </div>
					<div class="form-group">
                      <label for="cpassword" class="col-sm-2 control-label">Confirm Password<span style="color:red">* </span></label>
                      <div class="col-sm-4">
                        <input type="password" class="form-control" id="cpassword" name="cpassword" value="<?php echo $cpassword; ?>" readonly placeholder="Confirm Password" required data-parsley-equalto="#password" data-parsley-trigger="keyup">
                      </div>
					  <label for="userrole" class="col-sm-2 control-label">User Role<span style="color:red">* </span></label>
					  <div class="col-sm-4">
                      <select class="form-control" id="user_role" name="user_role" disabled required >
                        <option value="">Select User Role</option>
						<?php 
						//var_dump($data['userRoleData']);die;
							foreach($userRoleData as $userrole ){
								if($userrole->role_id == $editData->user_role){ //check whether $editdata user_role_id == to userRoleData id's
									echo '<option selected="selected" value='.$userrole->role_id .'>'.$userrole->role_id .' - '.$userrole->role_name. '</option>';
								}else{
									echo '<option value='.$userrole->role_id .'>'.$userrole->role_id .' - '.$userrole->role_name. '</option>';
									//if($userrole==""){
									//echo "userrole empty";
									//}die;
								}
							}
						?>
                      </select>
					  </div>
                    </div>
					
					<div class="form-group">
					<input type="hidden" class="form-control" id="user_id" name="user_id" value="<?php echo $user_id; ?>">
					</div>
                    
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <button type="reset" id="reset" disabled class="btn btn-default">Reset</button>
					<button type="button" class="btn btn-info pull" onclick="location.href='<?php echo base_url(); ?>index.php/UserManager/index'">List</button>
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
