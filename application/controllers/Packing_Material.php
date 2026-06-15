<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Packing_Material extends CI_Controller {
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
		$whereArr = array("deleted" =>0,"category_id" =>'P');
        $data['ListData']=$this->my_model->getData('materials', array(), $whereArr);
		//var_dump($data['ListData']); die;
		$this->load->view('Packing_Material/list_packing_materials.php', $data);
	}
	public function addRecords(){
		$data['pack_type']=$this->my_model->getData('pack_type', array());
		//var_dump($data['customer']); die;
		$this->load->view('Packing_Material/add_packing_materials.php', $data);//when click new button direct add_banks.php with data array
	}
	
	public function saveRecords(){
		
		//Duplicate row_code validation
		$whereArr = array("row_code"=>$this->input->post("packing_code"));
		$Duplicate = $this->my_model->getData('materials',array(), $whereArr);
		
		if(count($Duplicate) > 0){
			echo 2; die; //if duplicate ac_no found return 2 to add_bankss.js and die it
		}
		
		if($_POST['packing_code'] == "" && $_POST['packing_name'] = "" && $_POST['packing_type'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
				if(isset($_POST['active'])){ //variable is declared or not.should not be null
					$active = 1; //if $_POST['active'] is declared then assign 1
				}else{
					$active = 0; //if $_POST['active'] is not declared then assign 0
				}
			
			$insertDataArray=array(
				"row_code" 		=>	$_POST['packing_code'],
				"row_name" 		=>	$_POST['packing_name'],
				"type_id"		=>	$_POST['packing_type'],
				"active"		=>	$active,
				"uom"			=>	'NOS',
				"category_id"	=>	'P'
			
			);
			//print_r ($insertDataArray);die;
			$rets=$this->my_model->insertData("materials",$insertDataArray);
			if($rets){
				echo 1; //response send to add_packing_materials.js and sweet alert...
			}else{
				echo 0; //response send to add_packing_materials.js and sweet alert...
			}
			
		}
	}
	public function viewRecords($id){
		$whereArr = array("id" => $id,"category_id" =>'P');
        $data['ViewData']=$this->my_model->getData('materials', array(), $whereArr);
		$data['pack_type']=$this->my_model->getData('pack_type', array());
		//print_r ($data);
		if (count($data['ViewData'])==1){
			$this->load->view('Packing_Material/view_packing_materials.php',$data);
			//echo $data['0'];
		}
	}
	public function editRecords($id){
		$whereArr = array("id" => $id,"category_id" =>'P');
        $data['EditViewData']=$this->my_model->getData('materials', array(), $whereArr);
		$data['pack_type']=$this->my_model->getData('pack_type', array());
		//print_r ($data['pack_type']);
		if (count($data['EditViewData'])==1){
			$this->load->view('Packing_Material/edit_packing_materials.php',$data);
			//echo $data['0'];
		}
	}
	public function saveEditRecords(){
		if($_POST['packing_code'] == "" && $_POST['packing_name'] = "" && $_POST['packing_type'] = ""){
			echo 'Required fields not filled';
			//die;
		}else{
			if(isset($_POST['active'])){ //variable is declared or not.should not be null
				$active = 1; //if $_POST['active'] is declared then assign 1
			}else{
				$active = 0; //if $_POST['active'] is not declared then assign 0
			}
			$updateDataArray=array(
				//print_r ($updateDataArray);
				"row_code" 		=>	$_POST['packing_code'],
				"row_name" 		=>	$_POST['packing_name'],
				"type_id"		=>	$_POST['packing_type'],
				"active"		=>	$active,
				"uom"			=>	'NOS',
				"category_id"	=>	'P'
			
			);
			
			$whereArr = array("id"=>$this->input->post("id"));
			//print_r  ($whereArr); die;
			
			$rets=$this->my_model->updateData("materials",$updateDataArray,$whereArr);
			//print_r  ($rets); die;
			if($rets){
				echo 1;
			}else{
				echo 0;
			}
		}
		
	}
	
	public function deleteRecords(){
		$id = $_POST['id']; //assign $id to data POST from delete_packing_materials.js data array
		$whereArr = array("id" => $id);
		$rest = $this->my_model->deleteData("materials", array("deleted" => 1), $whereArr);
		
		if($rest){
			echo 1;// sending success response to delete_packing_materials.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_packing_materials.js and sweet alert
		}
	}
}
