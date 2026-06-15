<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manu extends CI_Controller {
	public function __construct(){
        parent::__construct();
		if(!array_key_exists("email",$this->session->userdata)){
				redirect("/Login/index");
		}else{
			//manage user permissions---------------------------------------------------
			$role = $_SESSION['user_role_id'];//1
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
		$data['ListData'] = $this->my_model->genericQuery("SELECT h.*,c.cus_name FROM manu_hed h , customers c WHERE h.cus_id = c.cus_id AND h.deleted=0 ");
		//var_dump($data['ListData']); die;
		//echo "<pre>";
		//var_dump($data); 
		//echo "</pre>";die;
		$this->load->view('Manu/list_manu.php', $data);
	}

	public function getItemData($item_code){
		$whereArr = array("item_code" => $item_code,"deleted" => 0);
		$data['item_pack_data']=$this->my_model->getData('item_pack', array(), $whereArr);
		$data['item_recipe_data']=$this->my_model->getData('item_recipe', array(), $whereArr);
		echo json_encode($data);
	}
	
	public function printpdf($original, $refno) {
		$whereArr = array("refno" => $refno);
		$data['PrintHeaderData']=$this->my_model->getData('ord_hed', array(), $whereArr);
		$whereArr = array("refno" => $refno,"deleted" => 0);
		$data['PrintGridData']=$this->my_model->getData('ord_det', array(), $whereArr);
		$data['company']=$this->my_model->getData('company', array());
		$data['original'] = $original;
		$this->load->view('Ord/printpdf.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}
	
	public function addRecords(){
		$data['customer']=$this->my_model->getData('customers', array());
		$data['items']=$this->my_model->getData('items', array());
		//var_dump($data['items']); die;
		$this->load->view('Manu/add_manu.php', $data);//when click new button direct add_banks.php with data array
	}
	
	public function saveRecords(){

		//start Validating materials availability---------------------------------------------------------------------------------------------------------------------------------------------
		$itemData = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data

		$codes = array();
		$qtys = array();
		$materialAvailability = true; //initial availability is true. make this false if no records found for needed qty

		foreach ($itemData as $itemPackArr) { //Calculate matereal needs as a total for validating
			$fitemCode = $itemPackArr['item_code'];
			$qty = $itemPackArr['qty'];

			$whereArr = array("Item_code" => $fitemCode,"deleted" => 0);
			$itemPackData = $this->my_model->getData('item_pack', array(), $whereArr);//get item related pack data
			foreach($itemPackData as $itemPackDataArr){
				$duductPackQty = $itemPackDataArr->qty * $qty; //multiply [material requirement for one] by [finished good qty]
				$packCode = $itemPackDataArr->packing_code;
				if(array_search($packCode, $codes)){
					$qtys[array_search($packCode, $codes)] = $qtys[array_search($packCode, $codes)] + $duductPackQty; //$qtys[2] = $qtys[2] + 50;
				}else{
					array_push($codes, $packCode);
					array_push($qtys, $duductPackQty);
				}
			}
			$whereArr2 = array("item_code" => $fitemCode,"deleted" => 0);
			$itemRecipeData = $this->my_model->getData('item_recipe', array(), $whereArr2);//get item related pack data
			foreach($itemRecipeData as $itemRecipeDataArr){
				$duductRecipeQty = $itemRecipeDataArr->qty * $qty;
				$rowCode = $itemRecipeDataArr->row_code;

				if(array_search($rowCode, $codes)){ //if already exist in array, add new stock need to previouse finshed good needs
					$qtys[array_search($rowCode, $codes)] = $qtys[array_search($rowCode, $codes)] + $duductRecipeQty; //$qtys[2] = $qtys[2] + 50;
				}else{ //Still this materias have not been used for any other finish goods, add it newly for calculations
					array_push($codes, $rowCode); //material code (material code and qty matching by index in 2 arrays)
					array_push($qtys, $duductRecipeQty); //material qty (material code and qty matching by index in 2 arrays)
				}
			}
		}
		foreach($codes as $key=>$code){ //Check stock availability for calcutated material needs
			$checkingQty = $qtys[$key];
			$availabilityRes = $this->my_model->genericQuery("SELECT * FROM stock WHERE item_code = '$code' AND stock_qty >= $checkingQty");
			if(count($availabilityRes) < 1){
				$materialAvailability = false; //set stock availability to false if no records forund with enough stock
			}
		}
		//end Validating materials availability---------------------------------------------------------------------------------------------------------------------------------------------
		
		$Next = $this->my_model->getNextSerialNumber("MN"); //Get next Serial number Item Master
		$refno = "MN".$Next; //Get serial code & merge "PO" into it
		//echo ($refno);	
		if($_POST['date'] == ""){
			echo 2;
			//die;
		}else if(!$materialAvailability){
			echo 3;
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
				"cus_id"		=>	$_POST['cus_id'],
				"remarks"		=>	$_POST['remarks']
			
			);
			$rets=$this->my_model->insertData("manu_hed",$insertDataArray);

			//print_r ($insertDataArray);die;
			//echo "<pre>";
			//var_dump($insertDataArray); 
			//echo "</pre>";
			
			$itemData = json_decode($_POST["hdnItemDetails"], true); //json decode packing grid data
			foreach ($itemData as $itemPackArr) {
			//echo "<pre>";
			//var_dump($itemPackArr); 
			//echo "</pre>";
				$packData = array(
					"refno" 		=> $refno,
					"item_code" 	=> $itemPackArr['item_code'],
					"qty" 			=> $itemPackArr['qty'],
					"price" 		=> $itemPackArr['price']
				);
				$ret1 = $this->my_model->insertData('manu_det', $packData);

				$fitemCode = $itemPackArr['item_code'];
				$qty = $itemPackArr['qty'];
				$price = $itemPackArr['price'];

				//add finish goods into stock----------------------------------------------------------
				$preFix = substr($itemPackArr['item_code'], 0, 1); //Get T from finish good item code
				$data['stockAvl'] = $this->my_model->genericQuery("SELECT * FROM stock WHERE item_code = '$fitemCode' ");
				if (count($data['stockAvl']) > 0){
					$rst3 = $this->my_model->genquery("UPDATE stock SET stock_qty = stock_qty + '$qty' ,grn_no = '$refno',price='$price' WHERE item_code = '$fitemCode'");
				}else{
					$stockData = array(
						"grn_no" 		=> $refno,
						"item_code" 	=> $itemPackArr['item_code'],
						"stock_qty" 	=> $itemPackArr['qty'],
						"price" 		=> $itemPackArr['price'],
						"type" 			=> $preFix
					);
					$ret3 = $this->my_model->insertData('stock', $stockData);
				}
				//------------------------------------------------------------------------------------

				//deductmaterials from stock table----------------------------------------------------
				$whereArr = array("Item_code" => $fitemCode,"deleted" => 0);
				$itemPackData = $this->my_model->getData('item_pack', array(), $whereArr);//get item related pack data

				foreach($itemPackData as $itemPackDataArr){
					$duductPackQty = $itemPackDataArr->qty * $qty;
					$packCode = $itemPackDataArr->packing_code;
					$rst3 = $this->my_model->genquery("UPDATE stock SET stock_qty = stock_qty - '$duductPackQty' WHERE item_code = '$packCode'");
				}

				$whereArr2 = array("item_code" => $fitemCode,"deleted" => 0);
				$itemRecipeData = $this->my_model->getData('item_recipe', array(), $whereArr2);//get item related pack data

				foreach($itemRecipeData as $itemRecipeDataArr){
					$duductRecipeQty = $itemRecipeDataArr->qty * $qty;
					$rowCode = $itemRecipeDataArr->row_code;
					$rst3 = $this->my_model->genquery("UPDATE stock SET stock_qty = stock_qty - '$duductRecipeQty' WHERE item_code = '$rowCode'");
				}
				//------------------------------------------------------------------------------------


			}

			
			
			
			//echo "<pre>";
			//var_dump($rst1); 
			//echo "</pre>";
			
			if($ret1){
				$this->my_model->increaseSerialNumber("MN"); 
				echo $refno; //response send to add_items.js and sweet alert...
				
			}else{
				echo 0; //response send to add_items.js and sweet alert...
				
			}
		}
		
	}
	public function viewRecords($refno){
		$whereArr = array("refno" => $refno);
        $data['ViewHeaderData']=$this->my_model->getData('manu_hed', array(), $whereArr);
		$data['customer']=$this->my_model->getData('customers', array());
		$data['items']=$this->my_model->getData('items', array());

		$whereArr = array("refno" => $refno,"deleted" => 0);
		//$po_id = $_POST['data'];
		//$data['EditViewGridData']=$this->my_model->getData('po_det', array(), $whereArr);
		$data['EditViewGridData'] = $this->my_model->genericQuery("SELECT d.*,i.item_name FROM manu_det d , items i WHERE d.item_code = i.item_code AND d.deleted=0 AND refno = '$refno' ");
		//print_r ($data['EditViewGridData']); die;
		//echo "<pre>";
		//var_dump($data['EditViewGridData']); 
		//echo "</pre>";
		//die;
		if (count($data['ViewHeaderData'])==1){
			$this->load->view('Manu/view_manu.php',$data);
			//echo $data['0'];
		}
	}
	
	public function deleteRecords(){
		$refno = $_POST['refno']; //assign $id to data POST from delete_items.js data array
		//echo $item_code;die;
		$whereArr 	= array("refno" => $refno);
		$deleteHed 	= $this->my_model->deleteData("po_hed", array("deleted" => 1), $whereArr);
		$deleteGrid	= $this->my_model->deleteData("po_det", array("deleted" => 1), $whereArr);
		
		if($deleteHed & $deleteGrid){
			echo 1;// sending success response to delete_po.js and page reload
		}	
		else {
			echo 0; //sending fail response to delete_po.js and sweet alert
		}
	}

	public function printpdflisting() {
		//$whereArr = array("refno" => $refno);
		//$data['PrintHeaderData']=$this->my_model->getData('po_hed', array(), $whereArr);
		//$whereArr = array("refno" => $refno,"deleted" => 0);
		//$data['PrintGridData']=$this->my_model->getData('po_det', array(), $whereArr);
		//$data['printData'] = $this->my_model->genericQuery("SELECT d.*,h.*,i.item_name FROM po_det d ,po_hed h,items i WHERE d.refno=h.refno AND d.item_code = i.item_code ");
		
		$data['PrintHeaderData'] = $this->my_model->genericQuery("SELECT h.*,c.cus_name FROM ord_hed h , customers c WHERE h.cus_id = c.cus_id ");
		$data['PrintGridData'] = $this->my_model->genericQuery("SELECT d.*,i.item_name FROM ord_det d ,ord_hed h, items i WHERE d.refno=h.refno AND d.item_code = i.item_code ");

		$data['company']=$this->my_model->getData('company', array());
		$data['original'] = $original;
		$this->load->view('Ord/printpdflisting.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}
}
