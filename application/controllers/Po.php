<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Po extends CI_Controller {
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
        //$data['ListData']=$this->my_model->getData('po_hed', array(), $whereArr);
		$data['ListData'] = $this->my_model->genericQuery("SELECT h.*,s.sup_name FROM po_hed h , suppliers s WHERE h.sup_id = s.sup_id AND h.deleted=0 ");
		//var_dump($data['ListData']); die;
		//echo "<pre>";
		//var_dump($data); 
		//echo "</pre>";die;
		$this->load->view('Po/list_po.php', $data);
	}
	
	public function printpdf($original, $refno) {
		$whereArr = array("refno" => $refno);
		$data['PrintHeaderData']=$this->my_model->getData('po_hed', array(), $whereArr);
		$whereArr = array("refno" => $refno,"deleted" => 0);
		$data['PrintGridData']=$this->my_model->getData('po_det', array(), $whereArr);
		$data['company']=$this->my_model->getData('company', array());
		$data['original'] = $original;
		$this->load->view('Po/printpdf.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}
	
	public function addRecords(){
		$data['supplier']=$this->my_model->getData('suppliers', array());
		//$data['items']=$this->my_model->getData('items', array());
		$data['items'] = $this->my_model->genericQuery("SELECT * FROM materials WHERE deleted = 0 AND active = 1");
		//var_dump($data['items']); die;
		$this->load->view('Po/add_po.php', $data);//when click new button direct add_banks.php with data array
	}
	
	public function saveRecords(){
		
		//Duplicate row_code validation
		//$whereArr = array("item_code"=>$this->input->post("item_code"));
		//$Duplicate = $this->my_model->getData('items',array(), $whereArr);
		
		//if(count($Duplicate) > 0){
			//echo 2; die; //if duplicate ac_no found return 2 to add_items.js and die it
		//}
		$Next = $this->my_model->getNextSerialNumber("PO"); //Get next Serial number Item Master
		$refno = "PO".$Next; //Get serial code & merge "PO" into it
		//echo ($refno);	
		if($_POST['date'] == "" || $_POST['sup_id'] == "" || $_POST["total_value"] <= 0){
			echo 2;
			//die;
		}else{
				if(isset($_POST['active'])){ //variable is declared or not.should not be null
					$active = 1; //if $_POST['active'] is declared then assign 1
				}else{
					$active = 0; //if $_POST['active'] is not declared then assign 0
				}

			$insertDataArray=array(
				"refno" 		=>	$refno,
				"date" 			=>	date("Y-m-d"),
				"active"		=>	$active,
				"manual_no" 	=>	$_POST['manual_no'],
				"sup_id"		=>	$_POST['sup_id'],
				"remarks"		=>	$_POST['remarks'],		
				"total_qty"		=>	$_POST['total_qty'],		
				"total_discount"=>	$_POST['total_discount'],		
				"total_value"	=>	$_POST['total_value']
			
			);

			//print_r ($insertDataArray);die;
			//echo "<pre>";
			//var_dump($insertDataArray); 
			//echo "</pre>";
			$rets=$this->my_model->insertData("po_hed",$insertDataArray);
			
			$itemData = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data
			foreach ($itemData as $itemPackArr) {
			//echo "<pre>";
			//var_dump($itemPackArr); 
			//echo "</pre>";
				$packData = array(
					"refno" 		=> $refno,
					"item_code" 	=> $itemPackArr['item_code'],
					"qty" 			=> $itemPackArr['qty'],
					"price" 		=> $itemPackArr['price'],
					"discount" 		=> $itemPackArr['discount'],
					"value" 		=> $itemPackArr['value']
				);
				$ret1 = $this->my_model->insertData('po_det', $packData);
			}
			
			
			//echo "<pre>";
			//var_dump($rst1); 
			//echo "</pre>";
			
			if($ret1){
				$this->my_model->increaseSerialNumber("PO"); 
				echo $refno; //response send to add_items.js and sweet alert...
				
			}else{
				echo 0; //response send to add_items.js and sweet alert...
				
			}
		}
	}
	public function viewRecords($refno){
		$whereArr = array("refno" => $refno);
        $data['ViewHeaderData']=$this->my_model->getData('po_hed', array(), $whereArr);
		$data['supplier']=$this->my_model->getData('suppliers', array());
		$whereArr = array("deleted" => 0);
		$data['items']=$this->my_model->getData('materials', array(), $whereArr);

		$whereArr = array("refno" => $refno,"deleted" => 0);
		//$po_id = $_POST['data'];
		//$data['EditViewGridData']=$this->my_model->getData('po_det', array(), $whereArr);
		//$data['EditViewGridData'] = $this->my_model->genericQuery("SELECT d.*,i.item_name FROM po_det d , items i WHERE d.item_code = i.item_code AND d.deleted=0 AND refno = '$refno' ");
		$data['EditViewGridData'] = $this->my_model->genericQuery("SELECT d.*,m.row_name FROM po_det d , materials m WHERE d.item_code = m.row_code AND d.deleted=0 AND refno = '$refno' ");
		//print_r ($data['EditViewGridData']); die;
		//echo "<pre>";
		//var_dump($data['EditViewGridData']); 
		//echo "</pre>";
		//die;
		if (count($data['ViewHeaderData'])==1){
			$this->load->view('Po/view_po.php',$data);
			//echo $data['0'];
		}
	}
	public function editRecords($refno){
		$data['supplier']=$this->my_model->getData('suppliers', array());
		$data['items']=$this->my_model->getData('items', array());
		$whereArr = array("refno" => $refno);
        $data['EditViewData']=$this->my_model->getData('po_hed', array(), $whereArr);

		$whereArr = array("refno" => $refno,"deleted" => 0);
		$data['EditViewGridData']=$this->my_model->getData('po_det', array(), $whereArr);
		//print ($data['EditViewGrid1Data']);
		//echo "<pre>";
		//var_dump($data); 
		//echo "</pre>";
		//die;
		$this->load->view('Po/edit_po.php',$data);
		
	}
	public function saveEditRecords(){
		if($_POST['date'] = "" && $_POST['sup_id'] = "" && $_POST["hdnItemDetails"] != ""){
			echo 'Required fields not filled';
			//die;
		}else{
			if(isset($_POST['active'])){ //variable is declared or not.should not be null
				$active = 1; //if $_POST['active'] is declared then assign 1
			}else{
				$active = 0; //if $_POST['active'] is not declared then assign 0
			}
			$refno=$_POST['refno'];
			$updateDataArray=array(
				//print_r ($updateDataArray);
				"refno" 		=>	$_POST['refno'],
				"date" 			=>	$_POST['date'],
				"active"		=>	$active,
				"manual_no" 	=>	$_POST['manual_no'],
				"sup_id"		=>	$_POST['sup_id'],
				"remarks"		=>	$_POST['remarks']	
			
			);
			$whereArr = array("refno"=>$this->input->post("refno"));
			//print_r  ($whereArr); die;
			$rets=$this->my_model->updateData("po_hed",$updateDataArray,$whereArr);

			$delete1 = $this->my_model->deleteData("po_det", array("deleted" => 1), $whereArr);

			$itemData = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data
			foreach ($itemData as $itemPackArr) {
				$packData = array(
					"refno" 		=> $refno,
					"item_code" 	=> $itemPackArr['item_code'],
					"qty" 			=> $itemPackArr['qty'],
					"price" 		=> $itemPackArr['price'],
					"discount" 		=> $itemPackArr['discount'],
					"value" 		=> $itemPackArr['value']
				);
				$ret1 = $this->my_model->insertData('po_det', $packData);
			}
			
			
			//echo "<pre>";
			//var_dump($rst1); 
			//echo "</pre>";
			
			if($ret1){
				echo $refno; //response send to add_items.js and sweet alert...
				
			}else{
				echo 0; //response send to add_items.js and sweet alert...
				
			}
		}
		
	}
	
	public function deleteRecords(){
		$refno = $_POST['id']; //assign $id to data POST from delete_items.js data array
		//echo $item_code;die;
		$whereArr 	= array("refno1" => $refno);
		$notGrn = $this->my_model->getData('grn_hed', array(), $whereArr);
		$deleteHed = null;
		$deleteGrid = null;
		if(count($notGrn) < 1){
			$whereArr1 	= array("refno" => $refno);
			$deleteHed 	= $this->my_model->deleteData("po_hed", array("deleted" => 1), $whereArr1);
			$deleteGrid	= $this->my_model->deleteData("po_det", array("deleted" => 1), $whereArr1);
		}
		
		if($deleteHed && $deleteGrid){
			echo 1;// sending success response to delete_po.js and page reload
		}else if(count($notGrn) > 0){
			echo 2;
		}else{
			echo 0; //sending fail response to delete_po.js and sweet alert
		}
	}

	public function printpdflisting() {
		
		$data['PrintHeaderData'] = $this->my_model->genericQuery("SELECT h.*,s.sup_name FROM po_hed h , suppliers s WHERE h.sup_id = s.sup_id ");
		$data['PrintGridData'] = $this->my_model->genericQuery("SELECT d.*,m.row_name,s.sup_name FROM po_det d ,po_hed h, materials m,suppliers s WHERE d.refno=h.refno AND d.item_code = m.row_code AND h.sup_id = s.sup_id");

		$data['company']=$this->my_model->getData('company', array());
		$this->load->view('Po/printpdflisting.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}
}
