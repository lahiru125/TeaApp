<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | Stock Report - materials</title>
	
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
            Stock Report - Materials
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
            
			
          <form target="_blank" action="<?php echo base_url(); ?>index.php/reports/stock_report_material_pdf" method="POST">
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
                <span class="control-label col-md-1" style="margin-top:8px; text-align:right;">Material <span class="required"></span></span>
                  <div class="col-md-2 col-sm-4 col-xs-5">
                  <select name="row_code" id="row_code" class="form-control selectpicker" data-live-search="true">
                      <option value="">ALL</option>
                      <?php foreach($material as $mat){ ?>
                        <option value="<?php echo $mat->row_code; ?>"><?php echo $mat->row_code . '  |  ' . $mat->row_name; ?></option>
                      <?php } ?>
                    </select>
                  </div>
              
              </div>
              
              <br><br><br><br>
              <div class="col-md-6"></div><input type="submit" class="btn btn-primary" value="Generate Report" />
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
  </body>
</html>
