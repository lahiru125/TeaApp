<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item extends CI_Controller {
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
        //$data['ListData']=$this->my_model->getData('items', array(), $whereArr);
        $data['ListData']=$this->my_model->genericQuery("SELECT * FROM items i LEFT JOIN item_type t ON i.type_id = t.type_id LEFT JOIN item_group g ON i.group_id = g.group_id WHERE i.deleted = 0");
		//var_dump($data['ListData']); die;
		//echo "<pre>";
		//var_dump($data); 
		//echo "</pre>";die;
		$this->load->view('Item/list_items.php', $data);
	}
	public function addRecords(){
		$data['item_type']=$this->my_model->getData('item_type', array());
		$data['item_group']=$this->my_model->getData('item_group', array());
		$data['item_grade']=$this->my_model->getData('item_grade', array());
		$data['item_standard']=$this->my_model->getData('item_standard', array());
		$whereArr = array("deleted" =>0,"category_id" => 'P');
		$data['item_pack']=$this->my_model->getData('materials', array(), $whereArr);
		$whereArr = array("deleted" =>0,"category_id" => 'R');
		$data['item_row']=$this->my_model->getData('materials', array(), $whereArr);
		//var_dump($data['item_row']); die;
		$this->load->view('Item/add_items.php', $data);//when click new button direct add_banks.php with data array
	}
	
	public function saveRecords(){
		
		//Duplicate row_code validation
		//$whereArr = array("item_code"=>$this->input->post("item_code"));
		//$Duplicate = $this->my_model->getData('items',array(), $whereArr);
		
		//if(count($Duplicate) > 0){
			//echo 2; die; //if duplicate ac_no found return 2 to add_items.js and die it
		//}
		$Next = $this->my_model->getNextSerialNumber("T"); //Get next Serial number Item Master
		$item_code = "T".$Next; //Get serial code & merge "T" into it

		if($_POST['item_name'] = "" || $_POST['type_id'] = "" || $_POST['group_id'] = "" || $_POST['uom'] = "" || $_POST["hdnItemDetails"] != "" || $_POST["hdnItemDetails1"] != ""){
			echo 'Required fields not filled';
			//die;
		}else{
				if(isset($_POST['active'])){ //variable is declared or not.should not be null
					$active = 1; //if $_POST['active'] is declared then assign 1
				}else{
					$active = 0; //if $_POST['active'] is not declared then assign 0
				}

			$insertDataArray=array(
				"item_code" 	=>	$item_code,
				"active"		=>	$active,
				"item_name" 	=>	$_POST['item_name'],
				"type_id"		=>	$_POST['type_id'],
				"group_id"		=>	$_POST['group_id'],
				"uom"			=>	$_POST['uom'],
				"stand_id"		=>	$_POST['stand_id'],
				"grade_id"		=>	$_POST['grade_id'],
				"no_bags"		=>	$_POST['no_bags'],
				"lot_no"		=>	$_POST['lot_no'],
				"shelf_life"	=>	$_POST['shelf_life'],
				"net_weight"	=>	$_POST['net_weight'],
				"ppmc"			=>	$_POST['ppmc'],
				"gwpmc"			=>	$_POST['gwpmc']
				
				
			
			);


			//print_r ($insertDataArray);die;
			//echo "<pre>";
			//var_dump($insertDataArray); 
			//echo "</pre>";
			$rets=$this->my_model->insertData("items",$insertDataArray);
			
			$itemPackdata = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data
			foreach ($itemPackdata as $itemPackArr) {
				$packData = array(
					"item_code" 	=> $item_code,
					"packing_code" 	=> $itemPackArr['packing_code'],
					"packing_name" 	=> $itemPackArr['packing_name'],
					"qty" 			=> $itemPackArr['qty'],
					"length" 		=> $itemPackArr['length'],
					"width" 		=> $itemPackArr['width'],
					"height" 		=> $itemPackArr['heigth']
				);
				$ret1 = $this->my_model->insertData('item_pack', $packData);
			}
			
			
			//echo "<pre>";
			//var_dump($rst1); 
			//echo "</pre>";
			
			$itemRecipedata = json_decode($_POST["hdnItemDetails1"], true); //json decode recipe grid data
			foreach ($itemRecipedata as $itemRecipeArr) {
				$recipeData = array(
					"item_code" => $item_code,
					"row_code" 	=> $itemRecipeArr['row_code'],
					"row_name" 	=> $itemRecipeArr['row_name'],
					"qty" 		=> $itemRecipeArr['qty'],
					"uom" 		=> $itemRecipeArr['uom']
				);
				$ret2 = $this->my_model->insertData('item_recipe', $recipeData);
			}
			
			if($ret2){
				$this->my_model->increaseSerialNumber("T"); 
				echo $item_code; //response send to add_items.js and sweet alert...
				
			}else{
				echo 0; //response send to add_items.js and sweet alert...
				
			}
		}
	}
	public function viewRecords($item_code){
		$whereArr = array("item_code" => $item_code);
        $data['ViewData']=$this->my_model->getData('items', array(), $whereArr);
		$data['item_type']=$this->my_model->getData('item_type', array());
		$data['item_group']=$this->my_model->getData('item_group', array());
		$data['item_grade']=$this->my_model->getData('item_grade', array());
		$data['item_standard']=$this->my_model->getData('item_standard', array());
		$whereArr = array("deleted" =>0,"category_id" => 'P');
		$data['item_pack']=$this->my_model->getData('materials', array(), $whereArr);
		$whereArr = array("deleted" =>0,"category_id" => 'R');
		$data['item_row']=$this->my_model->getData('materials', array(), $whereArr);

		$whereArr = array("item_code" => $item_code,"deleted" => 0);
		$data['EditViewGrid1Data']=$this->my_model->getData('item_pack', array(), $whereArr);
		$data['EditViewGrid2Data']=$this->my_model->getData('item_recipe', array(), $whereArr);
		//print_r ($data['EditViewGrid2Data']);die;
		if (count($data['ViewData'])==1){
			$this->load->view('Item/view_items.php',$data);
			//echo $data['0'];
		}
	}
	public function editRecords($item_code){
		$whereArr = array("item_code" => $item_code);
        $data['EditViewData']=$this->my_model->getData('items', array(), $whereArr);
		$data['item_type']=$this->my_model->getData('item_type', array());
		$data['item_group']=$this->my_model->getData('item_group', array());
		$data['item_grade']=$this->my_model->getData('item_grade', array());
		$data['item_standard']=$this->my_model->getData('item_standard', array());
		$whereArr = array("deleted" =>0,"category_id" => 'P');
		$data['item_pack']=$this->my_model->getData('materials', array(), $whereArr);//search packing items
		$whereArr = array("deleted" =>0,"category_id" => 'R');
		$data['item_row']=$this->my_model->getData('materials', array(), $whereArr);////search recipe items

		$whereArr = array("item_code" => $item_code,"deleted" => 0);
		$data['EditViewGrid1Data']=$this->my_model->getData('item_pack', array(), $whereArr);
		$data['EditViewGrid2Data']=$this->my_model->getData('item_recipe', array(), $whereArr);
		//print_r ($data['EditViewGrid1Data']);
		//echo "<pre>";
		//var_dump($data); 
		//echo "</pre>";
		//die;
		$this->load->view('Item/edit_items.php',$data);
		
	}
	public function saveEditRecords(){
		if($_POST['item_code'] == "" || $_POST['item_name'] =="" || $_POST['type_id'] == "" || $_POST['group_id'] == "" || $_POST['uom'] == ""){
			echo 'Required fields not filled';
			//die;
		}else{
			if(isset($_POST['active'])){ //variable is declared or not.should not be null
				$active = 1; //if $_POST['active'] is declared then assign 1
			}else{
				$active = 0; //if $_POST['active'] is not declared then assign 0
			}
			$item_code=$_POST['item_code'];
			$updateDataArray=array(
				//print_r ($updateDataArray);
				"item_code" 	=>	$_POST['item_code'],
				"active"		=>	$active,
				"item_name" 	=>	$_POST['item_name'],
				"type_id"		=>	$_POST['type_id'],
				"group_id"		=>	$_POST['group_id'],
				"uom"			=>	$_POST['uom'],
				"stand_id"		=>	$_POST['stand_id'],
				"grade_id"		=>	$_POST['grade_id'],
				"no_bags"		=>	$_POST['no_bags'],
				"lot_no"		=>	$_POST['lot_no'],
				"shelf_life"	=>	$_POST['shelf_life'],
				"net_weight"	=>	$_POST['net_weight'],
				"ppmc"			=>	$_POST['ppmc'],
				"gwpmc"			=>	$_POST['gwpmc']
			
			);
			$whereArr = array("item_code"=>$this->input->post("item_code"));
			//print_r  ($whereArr); die;
			$rets=$this->my_model->updateData("items",$updateDataArray,$whereArr);

			$delete1 = $this->my_model->permenentDelete("item_pack", $whereArr);
			//$delete1 = $this->my_model->genericQuery("DELETE FROM item_pack WHERE item_code = '$item_code' ");

			$delete2 = $this->my_model->permenentDelete("item_recipe", $whereArr);
			//$delete2 = $this->my_model->genericQuery("DELETE FROM item_recipe WHERE item_code = '$item_code' ");

			$itemPackdata = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data
			foreach ($itemPackdata as $itemPackArr) {
				$packData = array(
					"item_code" 	=> $item_code,
					"packing_code" 	=> $itemPackArr['packing_code'],
					"packing_name" 	=> $itemPackArr['packing_name'],
					"qty" 			=> $itemPackArr['qty'],
					"length" 		=> $itemPackArr['length'],
					"width" 		=> $itemPackArr['width'],
					"height" 		=> $itemPackArr['heigth']
				);
				$ret1 = $this->my_model->insertData('item_pack', $packData);
			}
			
			
			//echo "<pre>";
			//var_dump($rst1); 
			//echo "</pre>";
			
			$itemRecipedata = json_decode($_POST["hdnItemDetails1"], true); //json decode recipe grid data
			$ret2 = true;
			foreach ($itemRecipedata as $itemRecipeArr) {
				$recipeData = array(
					"item_code" => $item_code,
					"row_code" 	=> $itemRecipeArr['row_code'],
					"row_name" 	=> $itemRecipeArr['row_name'],
					"qty" 		=> $itemRecipeArr['qty'],
					"uom" 		=> $itemRecipeArr['uom']
				);
				$ret2 = $this->my_model->insertData('item_recipe', $recipeData);
			}
			
			if($ret2){
				echo $item_code; //response send to add_items.js and sweet alert...
				
			}else{
				echo 0; //response send to add_items.js and sweet alert...
				
			}
		}
		
	}
	
	public function deleteRecords(){
		$item_code = $_POST['item_code']; //assign $id to data POST from delete_items.js data array
		//echo $item_code;die;
		$whereArr = array("item_code" => $item_code);
		$deleteHed = $this->my_model->deleteData("items", array("deleted" => 1), $whereArr);
		$deleteGrid1= $this->my_model->deleteData("item_pack", array("deleted" => 1), $whereArr);
		$deleteGrid2= $this->my_model->deleteData("item_recipe", array("deleted" => 1), $whereArr);
		
		if($deleteHed & $deleteGrid1 &$deleteGrid2){
			echo 1;// sending success response to delete_items.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_items.js and sweet alert
		}
	}
}
