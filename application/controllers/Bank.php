<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bank extends CI_Controller {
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
        $data['ListData']=$this->my_model->getData('banks', array(), $whereArr);
		//var_dump($data['ListData']); die;
		$this->load->view('Bank/list_banks.php', $data);
	}
	public function addRecords(){
		//$this->load->view('Bank/add_banks.php');//when click new button direct add_banks.php in page Bank folder in views
		$whereArr = array("deleted" =>0);
		$data['customer']=$this->my_model->getData('customers', array(),$whereArr);
		//var_dump($data['customer']); die;
		$this->load->view('Bank/add_banks.php', $data);//when click new button direct add_banks.php with data array
	}
	
	public function saveRecords(){
		
		//Duplicate ac_no validation
		$whereArr = array("ac_no"=>$this->input->post("ac_no"));
		$validAC = $this->my_model->getData('banks',array(), $whereArr);
		
		if(count($validAC) > 0){
			echo 2; die; //if duplicate ac_no found return 2 to add_bankss.js and die it
		}
		
		if($_POST['bank_code'] == "" && $_POST['bank_name'] = "" && $_POST['branch_name'] = "" && $_POST['cus_id'] = "" && $_POST['ac_no'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
			
			$insertDataArray=array(
				"bank_code" 	=>	$_POST['bank_code'],
				"bank_name" 	=>	$_POST['bank_name'],
				"branch_name"	=>	$_POST['branch_name'],
				"cus_id"		=>	$_POST['cus_id'],
				"ac_no"			=>	$_POST['ac_no']
			
			);
			//print_r ($insertDataArray);die;
			$rets=$this->my_model->insertData("banks",$insertDataArray);
			if($rets){
				echo 1; //response send to add_banks.js and sweet alert...
			}else{
				echo 0; //response send to add_banks.js and sweet alert...
			}
			
		}
	}
	public function viewRecords($id){
		$whereArr = array("id" => $id);
        $data['ViewData']=$this->my_model->getData('banks', array(), $whereArr);
		$data['customer']=$this->my_model->getData('customers', array());
		//print_r ($data);
		if (count($data['ViewData'])==1){
			$this->load->view('Bank/view_banks.php',$data);
			//echo $data['0'];
		}
	}
	public function editRecords($id){
		$whereArr = array("id" => $id);
        $data['EditViewData']=$this->my_model->getData('banks', array(), $whereArr);
		$data['customer']=$this->my_model->getData('customers', array());
		//print_r ($data['customer']);
		if (count($data['EditViewData'])==1){
			$this->load->view('Bank/edit_banks.php',$data);
			//echo $data['0'];
		}
	}
	public function saveEditRecords(){
		if($_POST['bank_code'] == "" && $_POST['bank_name'] = "" && $_POST['branch_name'] = "" && $_POST['cus_id'] = "" && $_POST['ac_no'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
			$updateDataArray=array(
				//print_r ($updateDataArray);
				"bank_code" 	=>	$_POST['bank_code'],
				"bank_name" 	=>	$_POST['bank_name'],
				"branch_name"	=>	$_POST['branch_name'],
				"cus_id"		=>	$_POST['cus_id'],
				"ac_no"			=>	$_POST['ac_no']
			
			);
			
			$whereArr = array("id"=>$this->input->post("id"));
			//print_r  ($whereArr); die;
			
			$rets=$this->my_model->updateData("banks",$updateDataArray,$whereArr);
			//print_r  ($rets); die;
			if($rets){
				echo 1;
			}else{
				echo 0;
			}
		}
		
	}
	
	public function deleteRecords(){
		$id = $_POST['id']; //assign $id to data POST from delete_banks.js data array
		$whereArr = array("id" => $id);
		$rest = $this->my_model->deleteData("banks", array("deleted" => 1), $whereArr);
		
		if($rest){
			echo 1;// sending success response to delete_banks.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_banks.js and sweet alert
		}
	}
}
