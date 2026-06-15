<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

//session_start();
date_default_timezone_set("Asia/Colombo");

class authorization extends CI_Controller {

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
		
		$data['rolls'] = $this->my_model->getData('user_role');
		$data['datarows'] = $this->my_model->genericQuery("SELECT * FROM controller_method WHERE hidden = 0 ORDER BY task_name ASC");
		
		$this->load->view('authorization/authorization', $data);
	}
	
	public function savePermissions(){
		$user_name = $_SESSION['user_email'];
		$permission_role = strtolower($_POST['permission_role']);
		$formdata = json_decode($_POST["hdnItemDetails"], true); //json decode data
		//$branch_code = $_SESSION['branch_code'];
		
		if($permission_role == '' || count($formdata) < 1){
			echo 0;
		}else{
			
			//$formdata = json_decode($_POST["hdnItemDetails"], true); //json decode data
			$where = array("role_id" => $permission_role);
			$rst1 = $this->my_model->permenentDelete('permissions', $where);
			
			if($rst1){ //return output success or unsucess
                
				foreach ($formdata as $itemDetailsArr) {
					$itemdata = array(
						"role_id" => $permission_role,
						"role_index" => $permission_role . '_' . $itemDetailsArr['permission_id'],
						"added_by" => $user_name
					);
					$rst2 = $this->my_model->insertData('permissions', $itemdata);
				}
				
				if($rst2){ //return output success or unsucess
					echo 1;
				}else{
					echo 0;
				}
			}else{
                echo 0;
			}
				
		}
	}
    
    
	
	
	public function getRoleData(){
		
		$role = strtolower($_POST['role']);
		
		$whereArr = array("role_id" => $role);
		$data['roleData'] = $this->my_model->getData('permissions','',$whereArr,0,0);
		echo json_encode($data);
		
	}
	
	
}

