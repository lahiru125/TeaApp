<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {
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

	public function stock_report(){
		
		$whereArr = array("deleted" =>0);
		$data['items']=$this->my_model->getData('items', array(), $whereArr);//finish good
		$data['item_type']=$this->my_model->getData('item_type', array());
		$data['item_group']=$this->my_model->getData('item_group', array());
		$data['item_grade']=$this->my_model->getData('item_grade', array());
		$data['item_standard']=$this->my_model->getData('item_standard', array());
		$data['item_pack']=$this->my_model->getData('materials', array(), $whereArr); //materials
		
		$this->load->view('/reports/stock_report/index', $data);
		
	}
	
	public function stock_report_material(){
		
		$whereArr = array("deleted" =>0);
		$data['material']=$this->my_model->getData('materials', array(), $whereArr); //materials
		
		$this->load->view('/reports/stock_report/index_material', $data);
		
	}
	
	public function stock_report_pdf(){
		$grade = $_POST["grade"];
		$item = $_POST["item"];
		$type = $_POST["type"];
		$group = $_POST["group"];
		
		if($grade != '' || $item != '' || $type != '' | $group != ''){
			$WHERE = "WHERE stock.add_date <> ''"; //this condition is use as dummy for next AND operators
		}else{
			$WHERE = '';
		}
		
		if($grade != ''){
			$WHERE = $WHERE . " AND item_grade.grade_id = '$grade'";
		}
		if($item != ''){
			$WHERE = $WHERE . " AND items.item_code = '$item'";
		}
		if($type != ''){
			$WHERE = $WHERE . " AND item_type.type_id = '$type'";
		}
		if($group != ''){
			$WHERE = $WHERE . " AND item_group.group_id = '$group'";
		}
		
		//$sql = "SELECT f_branch.branch_name, f_badge.product_id, f_products.product_name, sum(f_badge.stock_qty) AS qty, max(f_badge.last_modidied) AS last_modified FROM f_badge LEFT JOIN f_branch ON f_badge.branch_code = f_branch.branch_code LEFT JOIN f_products ON f_badge.product_id = f_products.product_id $WHERE GROUP BY f_badge.branch_code, f_badge.product_id ORDER BY f_badge.product_id ASC";
		$sql = "SELECT stock.Item_code,items.item_name,stock.stock_qty,stock.price,stock.grn_no,stock.last_modified FROM stock INNER JOIN items ON stock.Item_code = items.item_code $WHERE";
		//echo $sql; die;
		$data['reportData'] = $this->my_model->genericQuery($sql);
		//$data['companyData']=$this->my_model->getData('f_company_profile', array(), array("branch_code" => $_SESSION['branch_code']));
		$data['company']=$this->my_model->getData('company', array());
		$this->load->view('/reports/stock_report/data_pdf', $data);
		
		
	}
	
	public function stock_report_material_pdf(){
		$row_code = $_POST["row_code"];
		//echo $row_code ;die;
		if($row_code != ''){
			$WHERE = "WHERE stock.add_date <> ''"; //this condition is use as dummy for next AND operators
		}else{
			$WHERE = '';
		}
		
		if($row_code != ''){
			$WHERE = $WHERE . " AND materials.row_code = '$row_code'";
		}
		
		$sql = "SELECT stock.Item_code,materials.row_name,stock.stock_qty,stock.price,stock.grn_no,stock.last_modified FROM stock INNER JOIN materials ON stock.Item_code = materials.row_code $WHERE";
		//echo $sql; die;
		$data['reportData'] = $this->my_model->genericQuery($sql);
		$data['company']=$this->my_model->getData('company', array());
		$this->load->view('/reports/stock_report/material_pdf', $data);
		
		
	}

	public function po_grn() {
		
		$data['PrintHeaderData'] = $this->my_model->genericQuery("SELECT h.*,s.sup_name FROM po_hed h LEFT JOIN  grn_hed d ON h.refno=d.refno1 INNER JOIN suppliers s ON h.sup_id=s.supid");
		$data['company']=$this->my_model->getData('company', array());
		$this->load->view('Reports/po_vs_grn_report.php', $data);
		// echo '<pre>';
		// var_dump($data);
		// echo '</pre>';
	}

}
