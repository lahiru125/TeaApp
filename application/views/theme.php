<!-- CSS -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/dist/css/AdminLTE.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/dist/css/skins/_all-skins.min.css">
<!-- iCheck -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/iCheck/flat/blue.css">
<!-- DataTables -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/datatables/dataTables.bootstrap.css">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
<!-- Ionicons -->
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<!-- Morris chart -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/morris/morris.css">
<!-- jvectormap -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/jvectormap/jquery-jvectormap-1.2.2.css">
<!-- Date Picker -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/datepicker/datepicker3.css">
<!-- Daterange picker -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/daterangepicker/daterangepicker-bs3.css">
<!-- bootstrap wysihtml5 - text editor -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
<!-- Select2 -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/select2/select2.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<!-- Grid UI -->
<link rel="stylesheet" href="<?php echo base_url(); ?>theme/css/custom.css">

<!-- jQuery 2.1.4 -->
<script src="<?php echo base_url(); ?>theme/plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
<script src="<?php echo base_url(); ?>theme/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>theme/plugins/slimScroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo base_url(); ?>theme/plugins/fastclick/fastclick.min.js"></script>
<script src="<?php echo base_url(); ?>theme/dist/js/app.min.js"></script>
<script src="<?php echo base_url(); ?>theme/dist/js/demo.js"></script>
<script src="<?php echo base_url(); ?>theme/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>theme/plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>theme/Parsleyjs/dist//parsley.js"></script> 
<script src="<?php echo base_url(); ?>theme/sweetalert/dist/sweetalert.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>theme/plugins/select2/select2.full.min.js"></script>


	
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
	
<script>
	var baseurl='<?php echo base_url(); ?>';		
</script>

<script>
  $(function () {
	$("#example1").DataTable();
	$('#example2').DataTable({
	  "paging": true,
	  "lengthChange": false,
	  "searching": false,
	  "ordering": true,
	  "info": true,
	  "autoWidth": false
	});
  });
</script>


	
	
	