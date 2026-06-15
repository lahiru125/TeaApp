<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Home</title>
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
   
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
            Home
            <small></small>
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
		  
            <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3>150</h3>
                  <p>New Orders</p>
                </div>
                <div class="icon">
                  <i class="ion ion-bag"></i>
                </div>
                <span href="#" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></span>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3>53<sup style="font-size: 20px">%</sup></h3>
                  <p>Bounce Rate</p>
                </div>
                <div class="icon">
                  <i class="ion ion-stats-bars"></i>
                </div>
                <span href="#" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></span>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3>44</h3>
                  <p>User Registrations</p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <span href="#" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></span>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3>65</h3>
                  <p>Unique Visitors</p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <span href="#" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></span>
              </div>
            </div><!-- ./col -->
          </div><!-- /.row --> 
            
		<!-- Main row -->
          <style>
            .tile_span{
              background-color: #6b6b6b;
              height: 200px;
              /* opacity: 0.5; */
              color: #ffffff;
              font-size: 20px;
              text-align: center;
              padding: 5%;
              margin: 1px;
              width: 33%;
            }
            .tile_span:hover{
              background-color: #5c5c5c !important;
            }
          </style>
          <div>
            <div class="" style="width: 100%">
              <a href="<?php echo base_url(); ?>index.php/Po/addRecords" class="col-md-4 tile_span"><span><i class="fa fa-arrow-circle-right fa-3x"></i> <br>Purchase Order Entry</span></a>
              <a href="<?php echo base_url(); ?>index.php/Grn/addRecords" class="col-md-4 tile_span"><span><i class="fa fa-arrow-circle-right fa-3x"></i> <br>Good Received Note</span></a>
              <a href="<?php echo base_url(); ?>index.php/Grnr/addRecords" class="col-md-4 tile_span"><span><i class="fa fa-arrow-circle-right fa-3x"></i> <br>Good Return Note</span></a>
            </div>
            <div class="" style="width: 100%">
              <a href="<?php echo base_url(); ?>index.php/Ord/addRecords" class="col-md-4 tile_span"><span><i class="fa fa-arrow-circle-right fa-3x"></i> <br>Sales Order Entry</span></a>
              <a href="<?php echo base_url(); ?>index.php/Inv/addRecords" class="col-md-4 tile_span"><span><i class="fa fa-arrow-circle-right fa-3x"></i> <br>Invoice Entry</span></a>
              <a href="<?php echo base_url(); ?>index.php/Manu/addRecords" class="col-md-4 tile_span"><span><i class="fa fa-arrow-circle-right fa-3x"></i> <br>Manufacture Note</span></a>
            </div>

          </div> 
	
		
			
			
			
          <!--PAGE CONTENT END----------------------------------------------------------------------------------------------->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
	  <!-- Footer -->
		<?php $this->load->view("footer.php"); ?> <!-- import footer from footer.php in view folder-->
	  <!-- Footer -->
    </div><!-- ./wrapper -->
	
		<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
		<script src="<?php echo base_url(); ?>theme/dist/js/pages/dashboard.js"></script>
		<!-- Morris.js charts -->
		<script src="<?php echo base_url(); ?>theme/ajax/libs/raphael/raphael-min.js"></script>
		<script src="<?php echo base_url(); ?>theme/plugins/morris/morris.min.js"></script>
		<!-- Sparkline -->
		<script src="<?php echo base_url(); ?>theme/plugins/sparkline/jquery.sparkline.min.js"></script>
		<!-- jvectormap -->
		<script src="<?php echo base_url(); ?>theme/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
		<script src="<?php echo base_url(); ?>theme/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
		<!-- jQuery Knob Chart -->
		<script src="<?php echo base_url(); ?>theme/plugins/knob/jquery.knob.js"></script>
		<!-- daterangepicker -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>
		<script src="<?php echo base_url(); ?>theme/plugins/daterangepicker/daterangepicker.js"></script>
		<!-- datepicker -->
		<script src="<?php echo base_url(); ?>theme/plugins/datepicker/bootstrap-datepicker.js"></script>
		<!-- Bootstrap WYSIHTML5 -->
		<script src="<?php echo base_url(); ?>theme/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
		<!-- ChartJS 1.0.1 -->
		<script src="<?php echo base_url(); ?>theme/plugins/chartjs/Chart.min.js"></script>
		<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
		<script src="<?php echo base_url(); ?>theme/dist/js/pages/dashboard2.js"></script>

  </body>
</html>
