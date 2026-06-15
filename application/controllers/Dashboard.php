<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
	public function __construct(){
        parent::__construct();
		if(!array_key_exists("email",$this->session->userdata)){
				redirect("/Login/index");
		}
	}

	public function index(){
		//http://localhost/VentureTea/index.php/Dashboard/index
		$this->load->view('Dashboard/dashboard.php'); //if request above url load dashboard.php file in Dashboard folder in view
		
	}
	
}
