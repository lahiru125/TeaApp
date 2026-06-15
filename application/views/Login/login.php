<!DOCTYPE html>
<html lang="en">
<head>
	<title>Login Venture Tea</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="<?php echo base_url(); ?>theme/login/images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/css/util.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>theme/login/css/main.css">
<!--===============================================================================================-->
<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100 p-l-85 p-r-85 p-t-55 p-b-55">
				<form class="login100-form validate-form flex-sb flex-w" id="login_data" method="post" data-parsley-validate>
					<span class="login100-form-title p-b-32">
						User Login
					</span>

					<span class="txt1 p-b-11">
						Username
					</span>
					<div class="wrap-input100 validate-input m-b-36" data-validate = "Username is required">
						<input class="input100" type="email" name="username" placeholder="Email" required="" data-parsley-trigger="change">
						<span class="focus-input100"></span>
					</div>
					
					<span class="txt1 p-b-11">
						Password
					</span>
					<div class="wrap-input100 validate-input m-b-12" data-validate = "Password is required">
						<span class="btn-show-pass">
							<i class="fa fa-eye"></i>
						</span>
						<input class="input100" type="password" name="pass" id="pass" placeholder="Password" required="" data-parsley-length="[8,16]" data-parsley-trigger="keyup">
						<span class="focus-input100"></span>
					</div>
					
					<div class="container-login100-form-btn" style="margin-bottom: 20px;">
						<button class="login100-form-btn">
							Login
						</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						
						<!--<button class="login100-form-btn" type="reset">
							Cancel
						</button>-->
					</div>

					<span style="margin-left: 20%;"><p id="validation_error" style="color: #ff0000; margin-bottom: -20px; font-weight: bold;"></p></span>
				</form>
				
			</div>

		</div>
		
	</div>
	

	<div id="dropDownSelect1"></div>
	<script src="<?php echo base_url(); ?>theme/Parsleyjs/dist/parsley.js"></script>
	<script src="<?php echo base_url(); ?>theme/Parsleyjs/dist/parsley.min.js"></script>
	<script src="<?php echo base_url(); ?>theme/login/vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="<?php echo base_url() ?>theme/js/login/login_validate.js"></script>
	
<!--===============================================================================================-->
<!-- <script src="theme/login/vendor/jquery/jquery-3.2.1.min.js"></script> -->
<!--===============================================================================================-->
<!-- <script src="theme/login/vendor/animsition/js/animsition.min.js"></script> -->
<!--===============================================================================================-->
<!-- <script src="theme/login/vendor/bootstrap/js/popper.js"></script>
	<script src="theme/login/vendor/bootstrap/js/bootstrap.min.js"></script> -->
<!--===============================================================================================-->
<!-- <script src="theme/login/vendor/select2/select2.min.js"></script> -->
<!--===============================================================================================-->
<!-- <script src="theme/login/vendor/daterangepicker/moment.min.js"></script>
	<script src="theme/login/vendor/daterangepicker/daterangepicker.js"></script> -->
<!--===============================================================================================-->
<!-- <script src="theme/login/vendor/countdowntime/countdowntime.js"></script> -->
<!--===============================================================================================-->
	<script src="theme/login/js/main.js"></script>

</body>
</html>