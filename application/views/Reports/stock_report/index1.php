<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Sales Report - Chamara Radiator House (Pvt) Ltd.</title>
	
<!-- ---------themes attach--------------------------------------------------------------------------------------------- --> 
	<?php $this->load->view("theme.php"); ?>
<!-- ---------themes attach end----------------------------------------------------------------------------------------- --> 

	
	<style>
		label {
			color: #161616;
		}
		.star {
			color: red;
		}	
		table {
			border-collapse: collapse;
			width: 91.6%;  /* data table header length */
		}
		th, td {
			text-align: center; /* data table header word's allignments */
			padding: 8px;
		}	
		th {
			background-color: #0D3B4A; /* data table header background color */
			color: #E8E8E8;
		}
		.modal-backdrop {
			background-color: #483D8B;
		}
	</style>   
	
	
	<script>
		
	</script>
	
	
	
</head>


<body class="nav-md">
    <noscript>Sorry, your browser does not support JavaScript!</noscript>
    
    <div class="container body">
        <div class="main_container">

            <div> <!-- side bar -------------------------------------------------------------------------------------------------- -->
                <?php $this->load->view("sidebar"); ?>
            </div> <!-- side bar end------------------------------------------------------------------------------------------------ -->
		
                
            <div> <!-- top navigation---------------------------------------------------------------------------------------------- -->
				<?php $this->load->view("top_navigation"); ?>
            </div> <!-- /top navigation end----------------------------------------------------------------------------------------- -->
		
	  
	  
	  
<!-- page content****************************************************************************************************************************************************************** -->
      
	  
			<div class="right_col" role="main">

				<div class="">
					<div class="page-title">
						<div class="title_left">
							<h3 style="margin-left:2.5%;">Sales Report</h3>
						</div>
					</div>
				  
					<div class="clearfix"></div>

					<div class="row">
						<div class="">
							<div class="x_panel" style="border-color:#848484; background-color:#ffffff; width: 95%; margin-left:2.5%; margin-top:1.0%;">

		<!-- *************************Put your content from here********************************************************************************************* -->
								
								<form target="_blank" action="<?php echo base_url(); ?>index.php/reports/stock_report_pdf" method="POST">
									<div class = "row form-group">
										<br>
										<p style="font-size:16px; font-weight:bold;"></p>
										<br><br>
										
										
										<style>
											th{
												background-color:white;
												color:black;
											}
										</style>
										<script>
										$('.mydatepicker').datepicker({
											format: 'yyyy-mm-dd',
											//startDate: '-1m',
											endDate: 'd'
										});
										</script>
										
										<div class="row">
										<div class="col-md-1 col-sm-1 col-xs-1"></div>
										<span class="control-label col-md-1" style="margin-top:8px; text-align:right;">Branch <span class="required"></span></span>
										<div class="col-md-2 col-sm-4 col-xs-5">
											<select name="branch" name="branch" <?php //if($_SESSION['branch_code'] != 1){echo 'disabled';} ?> class="form-control selectpicker" data-live-search="true">
												<option value="">ALL</option>
												<?php foreach($branches as $branch){ ?>
													<option value="<?php echo $branch->branch_code; ?>" <?php if($_SESSION['branch_code'] == $branch->branch_code){echo 'selected';} ?>><?php echo $branch->branch_name; ?></option>
												<?php } ?>
											</select>
										</div>
										
										
										<span class="control-label col-md-1" style="margin-top:8px; text-align:right;">Product <span class="required"></span></span>
										<div class="col-md-2 col-sm-4 col-xs-5">
											<select name="product2" id="product2" class="form-control selectpicker" data-live-search="true">
												<option value="">ALL</option>
												<?php foreach($products as $product){ ?>
													<option value="<?php echo $product->product_id; ?>"><?php echo $product->product_id . '  |  ' . $product->product_name; ?></option>
												<?php } ?>
											</select>
										</div>
										</div>
										
										
										<br>
										
										
										<div class="row">
										<div class="col-md-1 col-sm-1 col-xs-1"></div>
										<span class="control-label col-md-1" style="margin-top:8px; text-align:right;">Product Type <span class="required"></span></span>
										<div class="col-md-2 col-sm-4 col-xs-5">
											<select name="type" name="type" <?php //if($_SESSION['branch_code'] != 1){echo 'disabled';} ?> class="form-control selectpicker" data-live-search="true">
												<option value="">ALL</option>
												<?php foreach($product_types as $type){ ?>
													<option value="<?php echo $type->product_type_id; ?>"><?php echo $type->product_type; ?></option>
												<?php } ?>
											</select>
										</div>
										
										
										<span class="control-label col-md-1" style="margin-top:8px; text-align:right;">Product Group<span class="required"></span></span>
										<div class="col-md-2 col-sm-4 col-xs-5">
											<select name="group" name="group" <?php //if($_SESSION['branch_code'] != 1){echo 'disabled';} ?> class="form-control selectpicker" data-live-search="true">
												<option value="">ALL</option>
												<?php foreach($product_groups as $group){ ?>
													<option value="<?php echo $group->product_group_id; ?>"><?php echo $group->product_group; ?></option>
												<?php } ?>
											</select>
										</div>
										
										
										
										</div>
										
										<br><br><br><br>
										<div class="col-md-6"></div><input type="submit" class="btn btn-primary" value="Generate Report" />
										<br><br>
									</div>
								</form>
		
		
		
		
						
						
				

		<!-- *************************Put your content to here********************************************************************************************* -->				
						
							</div>	
						</div>
					</div>

					<!-- footer content -->
					<footer>
						<div class="copyright-info">
							<p class="pull-right"> Chamara Radiator House (Pvt) Ltd. </p>
						</div>
						<div class="clearfix"></div>
					</footer>
					<!-- /footer content -->

				</div>	  	
			</div>
	
	
	
<!-- page content***************************************************************************************************************************************************************** -->


		</div>
	</div>
  

<!-- ---------sidebar themes attach--------------------------------------------------------------------------------------------- --> 
	<?php $this->load->view("sidebar_themes.php"); ?>
<!-- ---------sidebar themes attach end----------------------------------------------------------------------------------------- --> 	
	

  
   
  
</body>

</html>
