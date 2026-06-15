<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserManager extends CI_Controller {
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
        $data['UserManager']=$this->my_model->getData('users', array(), $whereArr);
		//var_dump($data['UserManager']); die;
		$this->load->view('UserManager/list_users.php', $data);
	}
	public function addUsers(){
		$data['userRoleData']=$this->my_model->getData('user_role',array());
		//var_dump($data['userRoleData']);die;
		$this->load->view('UserManager/add_users.php',$data);//when click new user button userRoleData array pass add_users.php	 page
	}
	
	public function saveUsers(){
		//foreach ($_POST as $key => $value)
		//echo $key.'='.$value.'<br />'; die;
		
		//Duplicate email validation
		$whereArr = array("email"=>$this->input->post("email"));
		$validEmail=$this->my_model->getData('users',array(), $whereArr);
		
		if(count($validEmail) > 0){
			echo 2; die; //if duplicate email found return 2 to add_users.js and die it
		}
		
		if($_POST['email'] == "" && $_POST['full_name'] = "" && $_POST['password'] = "" && $_POST['cpassword'] = "" && $_POST['user_role'] = ""){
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
				"full_name" =>	$_POST['full_name'],
				"active"	=>	$active,
				"mobile_no"	=>	$_POST['mobile_no'],
				"password"	=>	md5($_POST['password']),
				"nic"		=>	$_POST['nic'],
				"user_role"	=>	$_POST['user_role']
			
			);
			
			$rets=$this->my_model->insertData("users",$insertDataArray);
			if($rets){
				echo 1;
			}else{
				echo 0;
			}
			
		}
	}
	public function viewUsers($userid){
		$whereArr = array("user_id" => $userid);
        $data['userEditViewData']=$this->my_model->getData('users', array(), $whereArr);
		//print_r ($data);
		$data['userRoleData']=$this->my_model->getData('user_role',array());
		//print_r ($data);
		if (count($data['userEditViewData'])==1){
			$this->load->view('UserManager/view_users.php',$data);
			//echo $data['0'];
		}
	}
	public function editUsers($userid){
		$whereArr = array("user_id" => $userid);
        $data['userEditViewData']=$this->my_model->getData('users', array(), $whereArr);
		//print_r ($data);
		$data['userRoleData']=$this->my_model->getData('user_role',array());
		//print_r ($data);
		if (count($data['userEditViewData'])==1){
			$this->load->view('UserManager/edit_users.php',$data);
			//echo $data['0'];
		}
	}
	public function saveEditUsers(){
		if($_POST['email'] == "" && $_POST['full_name'] = "" && $_POST['password'] = "" && $_POST['cpassword'] = "" && $_POST['user_role'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
			if(isset($_POST['active'])){
				$active = 1;
			}else{
				$active = 0;
			}
			
			$updateDataArray=array(
				"user_id" 	=> 	$_POST['user_id'],
				"email" 	=>	$_POST['email'],
				"full_name" =>	$_POST['full_name'],
				"active"	=>	$active,
				"mobile_no"	=>	$_POST['mobile_no'],
				"password"	=>	md5($_POST['password']),
				"nic"		=>	$_POST['nic'],
				"user_role"	=>	$_POST['user_role']
			
			);
			//print_r ($updateDataArray);
			//echo $_POST['user_id'];
			
			$whereArr = array("user_id"=>$this->input->post("user_id"));
			//print_r  ($whereArr); die;
			
			$rets=$this->my_model->updateData("users",$updateDataArray,$whereArr);
			//print_r  ($rets); die;
			if($rets){
				echo 1;
			}else{
				echo 0;
			}
		}
		
	}
	
	public function deleteUsers(){
		$userid = $_POST['user_id']; //assign $userid to data POST from delete_users.js data array
		$whereArr = array("user_id" => $userid);
		$rest = $this->my_model->deleteData("users", array("deleted" => 1), $whereArr);
		
		if($rest){
			echo 1;
			//echo '<script>alert("User deleted successfully")</script>'; 
			//echo ('User deleted successfully');
			//redirect("UserManager/index");
		}	
		else {
			echo 0;
		}
	}
}
