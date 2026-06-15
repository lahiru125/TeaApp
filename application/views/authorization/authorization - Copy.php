<?php 
//session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>User Access Permissions</title>

	<?php $this->load->view("theme.php"); ?>

	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
			<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->

	<script src="<?php echo base_url() ?>js/authorization/data_table.js"></script>
	
</head>


<body class="nav-md">

  <div class="container body">
	<div class="main_container">
		
		
		<!-- side bar -->
		<div>
			<?php $this->load->view("sidebar"); ?>
		</div>
		<!-- side bar -->
	  
	  
	  
		<!-- top navigation -->
		<div>
			<?php $this->load->view("top_navigation"); ?>
		</div>
		<!-- /top navigation -->
	  
	  
	  
<!-- page content****************************************************************************************************************************************************************** -->
      
	  
	  <div class="right_col" role="main">

        <div>
          <div class="page-title">
            <div class="title_left">
              <h3>User Access Permissions</h3>
            </div>
          </div>
          <div class="clearfix"></div>

          <div class="row">
            
			<div class="x_panel" style="background-color:#ededed;">

<!-- *************************Put your content from here********************************************************************************************* -->
	
	<br><br>
			<div class="col-md-2"></div>
			
			<script>
			
				function getPermissionData(changeUser){
					if(changeUser != ''){
						var jqXHR = $.ajax({
							type: "POST",
							url: baseurl + "index.php/authorization/getUserData",
							data: {user:changeUser},
							dataType: 'json',
							success: function(data) {
								//alert(data.userData.length);
								if(data.userData.length > 0){
									var count = data.userData.length;
									var old = document.getElementsByClassName('permissionCheckBox');
									for(a=0; a<old.length; a++){
										old[a].checked = false;
									}
									
									for(x=0; x<count; x++){
										var index = data.userData[x].login_index;
										var res = index.split("_");
										var id = 'form_' + res[1];
										document.getElementById(id).checked = true;
									}
									
									
								}else{
									var old = document.getElementsByClassName('permissionCheckBox');
									
									for(a=0; a<old.length; a++){
										old[a].checked = false;
									}
									document.getElementById("all").checked = false;
								}
							},
						});
					}else{
						var old = document.getElementsByClassName('permissionCheckBox');
						
						for(a=0; a<old.length; a++){
							old[a].checked = false;
						}
						document.getElementById("all").checked = false;
					}
				}
				
				
				
				function selectAll(id){
					var myVal = document.getElementById(id);
					
					if(myVal.checked == true){
						var status = document.getElementsByClassName('permissionCheckBox');
						for(a=0; a<status.length; a++){
							status[a].checked = true;
						}
					}else{
						var status = document.getElementsByClassName('permissionCheckBox');
						for(a=0; a<status.length; a++){
							status[a].checked = false;
						}
					}
				}
			
			</script>
			
			
			
			<form id="permission_form">
				<div class="x_panel col-md-12" style="width:60%; background-color:#a0a0a0;" align="center">
					<br>
					<div class = "row form-group" style="background-color:#898da3;">
						<br>
						<span class="control-label col-md-3" style="margin-top:7px; text-align:right; color:white; margin-left:8%;"><b>User Name : <span class="required">*</span></b></span>
						<div class="col-md-5">
							<select style="" id="permission_user" name="permission_user" onchange="getPermissionData(this.value);" class="selectpicker form-control col-md-4" data-show-subtext="true" data-live-search="true">
								<option value="" data-subtext="">Select username...</option>
								<?php 
									foreach ($users as $user){
										 echo '<option value=' . $user->user_name . '>' . $user->user_name . '</option>';
									}
								?>
							</select><span class="error_form validate_color" id="customer_error_msg"></span>
							
						</div>
						<br><br><br>
					</div>
					<br>
					
					
					<script>
					
						//search invoice numbers in grid table
						function myFunction() {
						  var input, filter, table, tr, td, i;
						  input = document.getElementById("myInput");
						  filter = input.value.toUpperCase();
						  table = document.getElementById("table_rows");
						  tr = table.getElementsByTagName("tr");
						  for (i = 0; i < tr.length; i++) {
							td = tr[i].getElementsByTagName("td")[0];
							if (td) {
							  if (td.innerHTML.toUpperCase().indexOf(filter) > -1) {
								tr[i].style.display = "";
							  } else {
								tr[i].style.display = "none";
							  }
							}       
						  }
						  var selectAll = document.getElementById("myInput").value.length;
						  if(selectAll > 0){
							  document.getElementById("all").disabled = true;
						  }else{
							  document.getElementById("all").disabled = false;
						  }
						}
						
					</script>
					
					

					
					
					<table border=0 style="width:70%; margin-left:50px;">
						
					</table>

					
					<table id="table_rows" border=0 style="width:70%; margin-left:50px;">
						
						<tr style="height:50px;">
							<th style="text-align:left; color:#dddbdb;"><input type="text" placeholder="Search..." onkeyup="myFunction()" id="myInput" style="color:black; background-color:#c9c7c7; border:none;" /> &nbsp; &nbsp;</th>
							<th style="text-align:right;">
								<span style="color:#dddbdb;">Select / Unselect All &nbsp; &nbsp;</span>
								<span><input type="checkbox" style="transform:scale(1.2);" name = "all" id = "all" onclick="selectAll(this.id);" value="1" class="" /></span>
							</th>
						</tr>
						
						<?php
						$controller = '';
						//$count = 1;
						foreach($datarows as $row){
							if($controller != $row->controller_name){
								echo "<tr><td><hr></td><td><hr></td></tr>";
							}
						?>	
							
							<tr>
								<td style="text-align:left;"><label style="color:white;" for="<?php echo 'form_'.$row->index_id; ?>"><b><?php echo $row->task_name; ?></b></label></td>
								<td style="text-align:right;"><input type="checkbox" style="transform:scale(1.2);" name = "<?php echo 'form_'.$row->index_id; ?>" id = "<?php echo 'form_'.$row->index_id; ?>" value="<?php echo $row->index_id; ?>" class="permissionCheckBox" /></td>	
							</tr>
							
						<?php
						$controller = $row->controller_name;	
						//$count++;
						}
						?>
					
						<tr>
							<td><hr></td>
							<td><hr></td>
						</tr>
					</table>
					<input type="text" hidden id="hdnItemDetails" name="hdnItemDetails" />
					
					<br>
					<input type="submit" value="Save Permissions" class="btn btn-primary" style="margin-left:58%;" />
					<br><br>
				</div>
			</form>
		
		
		<?php
			//echo "<pre>";
			//var_dump($datarows);
			//echo "</pre>";
		?>
		
	
	<br><br>





 </div>				
				
			
				
				
				

<!-- *************************Put your content to here********************************************************************************************* -->				
				
				
          </div>
        </div>

        <!-- footer content -->
        <footer>
          <div class="copyright-info">
            <p class="pull-right"> Chamara Radiator House (Pvt) Ltd. 
            </p>
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->

      </div>	  	
</div>
	
	
	
<!-- page content***************************************************************************************************************************************************************** -->



        </div>



  <script src="<?php echo base_url(); ?>theme/js/bootstrap.min.js"></script>

  <!-- bootstrap progress js -->
  <script src="<?php echo base_url(); ?>theme/js/progressbar/bootstrap-progressbar.min.js"></script>
  <script src="<?php echo base_url(); ?>theme/js/nicescroll/jquery.nicescroll.min.js"></script>
  <!-- icheck -->
  <script src="<?php echo base_url(); ?>theme/js/icheck/icheck.min.js"></script>
  
  <!-- Datatables -->
  <script src="<?php echo base_url(); ?>theme/js/datatables/js/jquery.dataTables.js"></script>
  <script src="<?php echo base_url(); ?>theme/js/datatables/tools/js/dataTables.tableTools.js"></script>

  <script src="<?php echo base_url(); ?>theme/js/custom.js"></script>
  <!-- pace -->
  <script src="<?php echo base_url(); ?>theme/js/pace/pace.min.js"></script>

  </body>

</html>
