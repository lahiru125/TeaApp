
	
		<!-- Left side column. contains the sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="<?php echo base_url(); ?>theme/dist/img/user.jpg" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
              <p><?php echo $_SESSION['user_email'] ?></p>
            </div>
          </div>
         
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header">MAIN NAVIGATION</li>
			<li class="treeview">
              <a href="#">
                <i class="fa fa-dashboard"></i> <span>Home</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Dashboard/index"><i class="fa fa-circle-o"></i> Dashboard</a></li>
              </ul>
            </li>
			<li class="treeview active">
              <a href="#">
                <i class="fa fa-folder"></i> <span>Master Data</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
				        <!-- directly not call to view file .call to controller method and come to view file -->
                <li class="active"><a href="<?php echo base_url(); ?>index.php/UserManager/index"><i class="fa fa-circle-o"></i>User Manager</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Authorization/index"><i class="fa fa-circle-o"></i>Authorization</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Customer/index"><i class="fa fa-circle-o"></i>Customer Master</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Supplier/index"><i class="fa fa-circle-o"></i>Supplier Master</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Bank/index"><i class="fa fa-circle-o"></i>Bank Master</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Row_Material/index"><i class="fa fa-circle-o"></i>Row Material Master</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Packing_Material/index"><i class="fa fa-circle-o"></i>Packing Material Master</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Item/index"><i class="fa fa-circle-o"></i>Item Master</a></li>
              </ul>
			        <a href="#">
                <i class="fa fa-folder"></i> <span>Transactions</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
              <li class="active"><a href="<?php echo base_url(); ?>index.php/Po/index"><i class="fa fa-circle-o"></i>Purchase Order Entry</a></li>
              <li class="active"><a href="<?php echo base_url(); ?>index.php/Grn/index"><i class="fa fa-circle-o"></i>Good Received Note</a></li>
              <li class="active"><a href="<?php echo base_url(); ?>index.php/Grnr/index"><i class="fa fa-circle-o"></i>Good Return Note</a></li>
              <li class="active"><a href="<?php echo base_url(); ?>index.php/Ord/index"><i class="fa fa-circle-o"></i>Sales Order</a></li>
              <li class="active"><a href="<?php echo base_url(); ?>index.php/Inv/index"><i class="fa fa-circle-o"></i>Invoice Entry</a></li>
              <li class="active"><a href="<?php echo base_url(); ?>index.php/Manu/index"><i class="fa fa-circle-o"></i>Manufacture Note</a></li>
              </ul>
			        <a href="#">
                <i class="fa fa-folder"></i> <span>Reports</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Po/printpdflisting"><i class="fa fa-circle-o"></i>Purchase Order Listing Report</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Grn/printpdflisting"><i class="fa fa-circle-o"></i>Good Received Note Listing Report</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Grnr/printpdflisting"><i class="fa fa-circle-o"></i>Good Return Note Listing Report</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Ord/printpdflisting"><i class="fa fa-circle-o"></i>Sales Order Listing Report</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Inv/printpdflisting"><i class="fa fa-circle-o"></i>Invoice Listing Report</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Reports/stock_report"><i class="fa fa-circle-o"></i>Stock Report-Finish Good</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Reports/stock_report_material"><i class="fa fa-circle-o"></i>Stock Report-Materials</a></li>
                <li class="active"><a href="<?php echo base_url(); ?>index.php/Reports/po_grn"><i class="fa fa-circle-o"></i>Stock Report-Materials</a></li>
              </ul>
            </li>
            
          </ul>
        </section>
        <!-- /.sidebar -->
      </aside>
	  
