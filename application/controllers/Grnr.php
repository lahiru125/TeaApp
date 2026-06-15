<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grnr extends CI_Controller {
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
        //$data['ListData']=$this->my_model->getData('grn_hed', array(), $whereArr);
		$data['ListData'] = $this->my_model->genericQuery("SELECT h.*,s.sup_name FROM grnr_hed h , suppliers s WHERE h.sup_id = s.sup_id AND h.deleted=0 ");
		//var_dump($data['ListData']); die;
		//echo "<pre>";
		//var_dump($data); 
		//echo "</pre>";die;
		$this->load->view('Grnr/list_grnr.php', $data);
	}
	
	public function printpdf($original, $refno) {
		$whereArr = array("refno" => $refno);
		//$data['PrintHeaderData']=$this->my_model->getData('grnr_hed', array(), $whereArr);
		$data['PrintHeaderData'] = $this->my_model->genericQuery("SELECT h.*,s.sup_name FROM grnr_hed h , suppliers s WHERE h.sup_id = s.sup_id AND h.deleted=0 AND refno = '$refno' ");
		$whereArr = array("refno" => $refno,"deleted" => 0);
		$data['PrintGridData']=$this->my_model->getData('grnr_det', array(), $whereArr);
		$data['company']=$this->my_model->getData('company', array());
		$data['original'] = $original;
		$this->load->view('Grnr/printpdf.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}
	
	public function addRecords(){
		$data['supplier']=$this->my_model->getData('suppliers', array());
		$whereArr = array("grnr_status" => 0, "deleted" => 0);
		$data['grn']=$this->my_model->getData('grn_hed', array(), $whereArr);
		$data['items']=$this->my_model->getData('items', array());
		//var_dump($data['po']); die;
		$this->load->view('Grnr/add_grnr.php', $data);//when click new button direct add_banks.php with data array
	}
	
	public function getRefno1data(){ // when select po no retrieve head , det data & pass to ajax in add grn
		
		$refno1 = $_POST['data'];
		//var_dump($refno1);die;
		//print_r  ($refno1); die;
		$refno1_data = $this->my_model->genericQuery("SELECT refno, manual_no, sup_id, remarks, total_qty,total_discount,total_value FROM grn_hed WHERE refno = '$refno1'");
		$refno1_det_data = $this->my_model->genericQuery("SELECT * FROM grn_det INNER JOIN materials ON grn_det.item_code = materials.row_code WHERE grn_det.refno = '$refno1' ORDER BY grn_det.id ASC");
		
		//$refno1_data is created as a object inside a array. This will create it as associative array which can easy to access
		// print_r  ($refno1_data); die;
		
		if(count($refno1_data) > 0){

			$data['refno1_data'] = $refno1_data;
			$data['refno1_det_data'] = $refno1_det_data;
			
			echo json_encode($data);
			
		}
		
		
		//var_dump($refno1_data);
		//echo count($refno1_data);
	}

	public function saveRecords(){

		$itemData = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data
		//start check stock availability---------------------------------------------------------------------
		$stockAvailability = true;
		foreach ($itemData as $itemPackArr) {
			$itemCode 	= $itemPackArr['item_code'];
			$qty 		= $itemPackArr['qty'];
			$price 		= $itemPackArr['price'];

			$data['stockAvl'] = $this->my_model->genericQuery("SELECT * FROM stock WHERE item_code = '$itemCode' AND stock_qty >= '$qty' ");
			if (count($data['stockAvl']) < 1){
				$stockAvailability = false;
			}
		}
		//end check stock availability----------------------------------------------------------------------

		$Next = $this->my_model->getNextSerialNumber("GRNR"); //Get next Serial number Good Received Note
		$refno = "GRNR".$Next; //Get serial code & merge "GRN" into it
		//echo ($refno);	
		if($_POST['date'] == "" || $_POST['sup_id'] == "" || $_POST["total_value"] <= 0){
			echo 2;
			//die;
		}else if(!$stockAvailability){
			echo 3;
		}else{
				if(isset($_POST['active'])){ //variable is declared or not.should not be null
					$active = 1; //if $_POST['active'] is declared then assign 1
				}else{
					$active = 0; //if $_POST['active'] is not declared then assign 0
				}

			$refno1=$_POST['refno1'];
			$insertDataArray=array(
				"refno" 		=>	$refno,
				"refno1" 		=>	$_POST['refno1'],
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
			$rets=$this->my_model->insertData("grnr_hed",$insertDataArray);
			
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
				$ret1 = $this->my_model->insertData('grnr_det', $packData);

				$preFix = substr($itemPackArr['item_code'], 0, 1);
				$itemCode = $itemPackArr['item_code'];
				$qty = $itemPackArr['qty'];

				$rst3 = $this->my_model->genquery("UPDATE stock SET stock_qty = stock_qty - '$qty', grn_no = '$refno1' WHERE item_code = '$itemCode'");
				

			}
			
			//echo "<pre>";
			//var_dump($rst1); 
			//echo "</pre>";
			
			if($ret1){
				$this->my_model->increaseSerialNumber("GRNR"); 
				$p_order = $_POST['refno1'];
				$rst2 = $this->my_model->genquery("UPDATE grn_hed SET grnr_status = 1 WHERE refno = '$p_order'");
				echo $refno; //response send to add_items.js and sweet alert...
			}else{
				echo 0; //response send to add_items.js and sweet alert...
			}
		}
	}
	public function viewRecords($refno){
		$whereArr = array("refno" => $refno);
        $data['ViewHeaderData']=$this->my_model->getData('grnr_hed', array(), $whereArr);
		$data['supplier']=$this->my_model->getData('suppliers', array());
		$data['items']=$this->my_model->getData('items', array());

		$whereArr = array("refno" => $refno,"deleted" => 0);
		//$data['EditViewGridData']=$this->my_model->getData('grn_det', array(), $whereArr);
		$data['EditViewGridData'] = $this->my_model->genericQuery("SELECT d.*,m.row_name FROM grnr_det d , materials m WHERE d.item_code = m.row_code AND d.deleted=0 AND refno = '$refno' ");
		//print_r ($data['EditViewGridData']); die;
		//echo "<pre>";
		//var_dump($data['EditViewGridData']);
		//"</pre>";
		//die;
		if (count($data['ViewHeaderData'])==1){
			$this->load->view('Grnr/view_grnr.php',$data);
			//echo $data['0'];
		}
	}
	
	
	public function deleteRecords(){
		$refno = $_POST['refno']; //assign $id to data POST from delete_items.js data array
		//echo $item_code;die;
		$whereArr 	= array("refno" => $refno);
		$deleteHed 	= $this->my_model->deleteData("grn_hed", array("deleted" => 1), $whereArr);
		$deleteGrid	= $this->my_model->deleteData("grn_det", array("deleted" => 1), $whereArr);
		
		if($deleteHed & $deleteGrid){
			echo 1;// sending success response to delete_po.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_po.js and sweet alert
		}
	}

	public function printpdflisting() {
		
		$data['PrintHeaderData'] = $this->my_model->genericQuery("SELECT h.*,s.sup_name FROM grnr_hed h , suppliers s WHERE h.sup_id = s.sup_id");
		$data['PrintGridData'] = $this->my_model->genericQuery("SELECT d.*,m.row_name,s.sup_name FROM grnr_det d ,grnr_hed h, materials m, suppliers s WHERE d.refno=h.refno AND d.item_code = m.row_code AND h.sup_id = s.sup_id ");

		$data['company']=$this->my_model->getData('company', array());
		$this->load->view('Grnr/printpdflisting.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}
}
