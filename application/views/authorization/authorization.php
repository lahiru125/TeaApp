<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Role Access Permissions</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/banks/add_banks.js"></script>
	<script src="<?php echo base_url() ?>theme/js/authorization/data_table.js"></script>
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
		  Role Access Permissions
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
			<div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
			<form id="permission_form">
				<div class="x_panel col-md-12" style="width:100%; background-color:#a0a0a0;" align="center">
					<br>
					<div class = "row form-group" style="background-color:#898da3;">
						<br>
						<span class="control-label col-md-3" style="margin-top:7px; text-align:right; color:white; margin-left:8%;"><b>Role : <span class="required">*</span></b></span>
						<div class="col-md-5">
							<select style="" id="permission_role" name="permission_role" onchange="getPermissionData(this.value);" class="selectpicker form-control col-md-4" data-show-subtext="true" data-live-search="true">
								<option value="" data-subtext="">Select Roll...</option>
								<?php 
									foreach ($rolls as $role){
										 echo '<option value=' . $role->role_id . '>' . $role->role_name . '</option>';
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
		
        	</div><!-- /.box --> <!--PAGE CONTENT END----------------------------------------------------------------------------------------------->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
	  <!-- Footer -->
		<?php $this->load->view("footer.php"); ?> <!-- import footer from footer.php in view folder-->
	  <!-- Footer -->
    </div><!-- ./wrapper -->
	
	<script>

		function getPermissionData(changeRole){
			
			if(changeRole != ''){
				var jqXHR = $.ajax({
					type: "POST",
					url: baseurl + "index.php/authorization/getRoleData",
					data: {role:changeRole},
					dataType: 'json',
					success: function(data) {
						//alert(data.roleData.length);
						if(data.roleData.length > 0){
							var count = data.roleData.length;
							var old = document.getElementsByClassName('permissionCheckBox');
							for(a=0; a<old.length; a++){
								old[a].checked = false;
							}
							
							for(x=0; x<count; x++){
								var index = data.roleData[x].role_index;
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


  </body>
</html>
