<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | List Manufacture Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/ord/delete_ord.js"></script> <!-- import delete_users.js file to this file -->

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
            List MN's
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
           
			<div class="row">
				<div class="col-md-2" style="float: right;">
					<button class="btn btn-block btn-primary" onclick="location.href='<?php echo base_url(); ?>index.php/Manu/addRecords'">New</button>
				</div>
			</div>
			
			<div class="box" style="padding: 10px;">
                <div class="box-header">
                  <h3 class="box-title">Nanufacture Information</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Ref No</th>
                        <th>Customer Name</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
					            foreach($ListData as $row) {?>
                      <tr>
                        <td><?php echo $row->refno; ?></td>
                        <td><?php echo $row->cus_name; ?></td>
                        <td><?php echo $row->manual_no; ?></td>
                        <td><?php echo $row->date; ?></td>
                        <td>
                        <a href="<?php echo base_url(); ?>index.php/Manu/viewRecords/<?php echo $row->refno; ?>"><i class="fa fa-info-circle fa-2x" aria-hidden="true"></a></i>&nbsp;
                        <a href="<?php echo base_url(); ?>index.php/Manu/printpdf/F/<?php echo $row->refno; ?>"><i class="fa fa-print fa-2x" aria-hidden="true"></i></a>&nbsp;
                        </td>
                      </tr>
					            <?php }?>
                    </tbody>
                  </table>
                </div><!-- /.box-body -->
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
