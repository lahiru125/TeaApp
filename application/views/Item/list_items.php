<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | List Items Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/items/delete_items.js"></script> <!-- import delete_users.js file to this file -->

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
            List Items
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
           
			<div class="row">
				<div class="col-md-2" style="float: right;">
					<button class="btn btn-block btn-primary" onclick="location.href='<?php echo base_url(); ?>index.php/Item/addRecords'">New</button>
				</div>
			</div>
			
			<div class="box" style="padding: 10px;">
                <div class="box-header">
                  <h3 class="box-title">Items Information</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Item Group</th>
                        <th>Item Type</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
					            foreach($ListData as $row) {?>
                      <tr>
                        <td><?php echo $row->item_code; ?></td>
                        <td><?php echo $row->item_name; ?></td>
                        <td><?php echo $row->group_code; ?></td>
                        <td><?php echo $row->type_code; ?></td>
                        <td>
                        <a href="<?php echo base_url(); ?>index.php/Item/viewRecords/<?php echo $row->item_code; ?>"><i class="fa fa-info-circle fa-2x" aria-hidden="true"></a></i>&nbsp;
                        <a href="<?php echo base_url(); ?>index.php/Item/editRecords/<?php echo $row->item_code; ?>"><i class="fa fa-pencil-square-o fa-2x" aria-hidden="true"></i></a>&nbsp;
                        <a onclick="confirmation(<?php echo $row->item_code; ?>)"><i class="fa fa-trash fa-2x" aria-hidden="true"></i></a><!-- onclick event call confirmation method sending id as parameter-->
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
