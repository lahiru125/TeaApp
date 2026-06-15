<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>IMS | List Sales Order Page</title>
	<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	
	<?php $this->load->view("theme.php"); ?> <!-- import css,js from theme.php -->
	<script src="<?php echo base_url() ?>theme/js/ord/delete_ord.js"></script> <!-- import delete_users.js file to this file -->

  <script>
    function deleteConfirmation(refno) {
      //ev.preventDefault(); //Delete anchor functionality will continue normally
      //alert("sss");
        
        swal({
          title: "Are you sure?",
          text: "Once deleted, you will not be able to recover this imaginary file!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
          var jqXHR = $.ajax({
                    type: "POST",
                    url: baseurl + "index.php/Ord/deleteRecords",
                    async: false,
                    data: {refno: refno}, //sending data array to deleteRecords method from POST method
                    //dataType: 'json',
                    success: function(data) {
                      if(data == 1){
                        location.reload();
                      }else if(data == 2){
                        swal("Sorry! Already Invoiced. Check your data!", {
                          icon: "error",
                        });
                      }else{
                        swal("Sorry! Something is wrong. Check your connection!", {
                          icon: "error",
                        });
                      }
                    },
                });
          } 
        });
    }
  </script>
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
            List SO's
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box"> <!--PAGE CONTENT START----------------------------------------------------------------------------------------------->
            
           
			<div class="row">
				<div class="col-md-2" style="float: right;">
					<button class="btn btn-block btn-primary" onclick="location.href='<?php echo base_url(); ?>index.php/Ord/addRecords'">New</button>
				</div>
			</div>
			
			<div class="box" style="padding: 10px;">
                <div class="box-header">
                  <h3 class="box-title">Order Information</h3>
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
                        <td><?php echo $row->total_value; ?></td>
                        <td><?php echo $row->date; ?></td>
                        <td>
                        <a href="<?php echo base_url(); ?>index.php/Ord/viewRecords/<?php echo $row->refno; ?>"><i class="fa fa-info-circle fa-2x" aria-hidden="true"></a></i>&nbsp;
                        <a href="<?php echo base_url(); ?>index.php/Ord/printpdf/F/<?php echo $row->refno; ?>"><i class="fa fa-print fa-2x" aria-hidden="true"></i></a>&nbsp;
                        <a onclick="deleteConfirmation('<?php echo $row->refno; ?>')"><i class="fa fa-trash fa-2x" aria-hidden="true"></i></a><!-- onclick event call confirmation method sending id as parameter-->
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
