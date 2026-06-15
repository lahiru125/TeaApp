<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller {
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
	public function index()
	{
		$whereArr = array("deleted" =>0);
        $data['CustomerData']=$this->my_model->getData('customers', array(), $whereArr);
		//var_dump($data['CustomerData']); die;
		$this->load->view('Customer/list_customers.php', $data);
	}
	public function addCustomers(){
		//$this->load->view('Customer/add_customers.php');//when click new button direct add_customers.php in page Customer folder in views
		$data['customerCat']=$this->my_model->getData('customer_category', array());
		$data['customerType']=$this->my_model->getData('customer_type', array());
		//var_dump($data['customerType']); die;
		$this->load->view('Customer/add_customers.php', $data);//when click new button direct add_customers.php with data array
	}
	
	public function saveCustomers(){
		
		//Duplicate email validation
		$whereArr = array("email"=>$this->input->post("email"));
		$validEmail=$this->my_model->getData('customers',array(), $whereArr);
		
		if(count($validEmail) > 0){
			echo 2; die; //if duplicate email found return 2 to add_customers.js and die it
		}
		
		if($_POST['email'] == "" && $_POST['cus_name'] = "" && $_POST['cus_type'] = "" && $_POST['address'] = "" && $_POST['cus_cat'] = ""){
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
				"cus_name" 	=>	$_POST['cus_name'],
				"active"	=>	$active,
				"mobile_no"	=>	$_POST['mobile_no'],
				"cus_type"	=>	$_POST['cus_type'],
				"br_no"		=>	$_POST['br_no'],
				"address"	=>	$_POST['address'],
				"cus_cat"	=>	$_POST['cus_cat']
			
			);
			
			$rets=$this->my_model->insertData("customers",$insertDataArray);
			if($rets){
				echo 1; //response send to add_customers.js and sweet alert...
			}else{
				echo 0; //response send to add_customers.js and sweet alert...
			}
			
		}
	}
	public function viewCustomers($cus_id){
		$whereArr = array("cus_id" => $cus_id);
        $data['cusViewData']=$this->my_model->getData('customers', array(), $whereArr);
		$data['customerType']=$this->my_model->getData('customer_type',array());
		$data['customerCat']=$this->my_model->getData('customer_category',array());
		//print_r ($data);
		if (count($data['cusViewData'])==1){
			$this->load->view('Customer/view_customers.php',$data);
			//echo $data['0'];
		}
	}
	public function editCustomers($cus_id){
		$whereArr = array("cus_id" => $cus_id);
        $data['cusEditViewData']=$this->my_model->getData('customers', array(), $whereArr);
		//print_r ($data);
		$data['customerType']=$this->my_model->getData('customer_type',array());
		$data['customerCat']=$this->my_model->getData('customer_category',array());
		//print_r ($data['customerCat']);
		if (count($data['cusEditViewData'])==1){
			$this->load->view('Customer/edit_customers.php',$data);
			//echo $data['0'];
		}
	}
	public function saveEditCustomers(){
		if($_POST['email'] == "" && $_POST['cus_name'] = "" && $_POST['cus_type'] = "" && $_POST['address'] = "" && $_POST['cus_cat'] = ""){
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
				"cus_name" 	=>	$_POST['cus_name'],
				"active"	=>	$active,
				"mobile_no"	=>	$_POST['mobile_no'],
				"cus_type"	=>	$_POST['cus_type'],
				"br_no"		=>	$_POST['br_no'],
				"address"	=>	$_POST['address'],
				"cus_cat"	=>	$_POST['cus_cat']
			
			);
			//print_r ($updateDataArray);
			//echo $_POST['cus_id'];
			
			$whereArr = array("cus_id"=>$this->input->post("cus_id"));
			//print_r  ($whereArr); die;
			
			$rets=$this->my_model->updateData("customers",$updateDataArray,$whereArr);
			//print_r  ($rets); die;
			if($rets){
				echo 1;
			}else{
				echo 0;
			}
		}
		
	}
	
	public function deleteCustomers(){
		$cus_id = $_POST['cus_id']; //assign $cus_id to data POST from delete_users.js data array
		$whereArr = array("cus_id" => $cus_id);
		$rest = $this->my_model->deleteData("customers", array("deleted" => 1), $whereArr);
		
		if($rest){
			echo 1;// sending success response to delete_customers.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_customers.js and sweet alert
		}
	}
}
