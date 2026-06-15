<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier extends CI_Controller {
	public function __construct(){
        parent::__construct();
		if(!array_key_exists("email",$this->session->userdata)){
				redirect("/Login/index");
		}else{
			//manage user permissions---------------------------------------------------
			$role = $_SESSION['user_role_id']; //1
			$my_class = $this->router->fetch_class();
			$my_method = $this->router->fetch_method();
			
			$dataArr = array("index_id");
			$whereArr = array("controller_name" => $my_class, "method_name" => $my_method);
			$controler_method_arr = $this->my_model->getData('controller_method', $dataArr, $whereArr,0,0);
			
			if(count($controler_method_arr) > 0){
				
				$controler_method = $controler_method_arr[0]->index_id;
				$role_index = $role . '_' . $controler_method;
				
				$dataArr2 = array("role_id");
				$whereArr2 = array("role_index" => $role_index);
				$permissionRow = $this->my_model->getData('permissions', $dataArr2, $whereArr2,0,0);
				//$permissionUser = $permissionRow[0]->user_name;
				
				if(count($permissionRow) != 1){
					redirect("/page_401/index");
				}
			}
			//end of manage user permissions---------------------------------------------------
		}
	}

	public function index(){
		$whereArr = array("deleted" =>0);
        $data['ListData']=$this->my_model->getData('suppliers', array(), $whereArr);
		//var_dump($data['CustomerData']); die;
		$this->load->view('Supplier/list_suppliers.php', $data);
	}
	public function addRecords(){
		//$this->load->view('Customer/add_customers.php');//when click new button direct add_customers.php in page Customer folder in views
		$data['supplierCat']=$this->my_model->getData('supplier_category', array());
		$data['supplierType']=$this->my_model->getData('supplier_type', array());
		//var_dump($data['customerType']); die;
		$this->load->view('Supplier/add_Suppliers.php', $data);//when click new button direct add_customers.php with data array
	}
	
	public function saveRecords(){
		
		//Duplicate email validation
		$whereArr = array("email"=>$this->input->post("email"));
		$validEmail=$this->my_model->getData('suppliers',array(), $whereArr);
		
		if(count($validEmail) > 0){
			echo 2; die; //if duplicate email found return 2 to add_suppliers.js and die it
		}
		
		if($_POST['email'] == "" && $_POST['sup_name'] = "" && $_POST['sup_type'] = "" && $_POST['address'] = "" && $_POST['sup_cat'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
			if(isset($_POST['active'])){ //variable is declared or not.should not be null
				$active = 1; //if $_POST['active'] is declared then assign 1
			}else{
				$active = 0; //if $_POST['active'] is not declared then assign 0
			}
			
			$insertDataArray=array(
				"email" 	=>	$_POST['email'],
				"sup_name" 	=>	$_POST['sup_name'],
				"active"	=>	$active,
				"mobile_no"	=>	$_POST['mobile_no'],
				"sup_type"	=>	$_POST['sup_type'],
				"br_no"		=>	$_POST['br_no'],
				"address"	=>	$_POST['address'],
				"sup_cat"	=>	$_POST['sup_cat']
			
			);
			
			$rets=$this->my_model->insertData("suppliers",$insertDataArray);
			if($rets){
				echo 1; //response send to add_suppliers.js and sweet alert...
			}else{
				echo 0; //response send to add_suppliers.js and sweet alert...
			}
			
		}
	}
	public function viewRecords($sup_id){
		$whereArr = array("sup_id" => $sup_id);
        $data['ViewData']=$this->my_model->getData('suppliers', array(), $whereArr);
		$data['supplierType']=$this->my_model->getData('supplier_type',array());
		$data['supplierCat']=$this->my_model->getData('supplier_category',array());
		//print_r ($data);
		if (count($data['ViewData'])==1){
			$this->load->view('Supplier/view_suppliers.php',$data);
			//echo $data['0'];
		}
	}
	public function editRecords($sup_id){
		$whereArr = array("sup_id" => $sup_id);
        $data['EditViewData']=$this->my_model->getData('suppliers', array(), $whereArr);
		//print_r ($data);
		$data['supplierType']=$this->my_model->getData('supplier_type',array());
		$data['supplierCat']=$this->my_model->getData('supplier_category',array());
		//print_r ($data['supplierCat']);
		if (count($data['EditViewData'])==1){
			$this->load->view('Supplier/edit_suppliers.php',$data);
			//echo $data['0'];
		}
	}
	public function saveEditRecords(){
		if($_POST['email'] == "" && $_POST['sup_name'] = "" && $_POST['sup_type'] = "" && $_POST['address'] = "" && $_POST['sup_cat'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
			if(isset($_POST['active'])){
				$active = 1;
			}else{
				$active = 0;
			}
			
			$updateDataArray=array(
				"email" 	=>	$_POST['email'],
				"sup_name" 	=>	$_POST['sup_name'],
				"active"	=>	$active,
				"mobile_no"	=>	$_POST['mobile_no'],
				"sup_type"	=>	$_POST['sup_type'],
				"br_no"		=>	$_POST['br_no'],
				"address"	=>	$_POST['address'],
				"sup_cat"	=>	$_POST['sup_cat']
			
			);
			//print_r ($updateDataArray);
			//echo $_POST['cus_id'];
			
			$whereArr = array("sup_id"=>$this->input->post("sup_id"));
			//print_r  ($whereArr); die;
			
			$rets=$this->my_model->updateData("suppliers",$updateDataArray,$whereArr);
			//print_r  ($rets); die;
			if($rets){
				echo 1;
			}else{
				echo 0;
			}
		}
		
	}
	
	public function deleteRecords(){
		$sup_id = $_POST['sup_id']; //assign $cus_id to data POST from delete_users.js data array
		$whereArr = array("sup_id" => $sup_id);
		$rest = $this->my_model->deleteData("suppliers", array("deleted" => 1), $whereArr);
		
		if($rest){
			echo 1;// sending success response to delete_suppliers.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_suppliers.js and sweet alert
		}
	}
}
