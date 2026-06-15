<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index(){
		//http://localhost/VentureTea/index.php/Login/index
		$this->load->view('Login/login.php'); //if request above url load login.php file in Login folder in view
		
	}
	public function loginValidate(){
		if($_POST['username'] == "" && $_POST['pass'] = ""){
				echo ('Required fields not filled');
		}else{
			$whereArr 	= array("email"=>$this->input->post("username"),"password"=>md5($this->input->post("pass")),"deleted" => 0);
			$validLogin	= $this->my_model->getData('users',array(), $whereArr);
			//print_r ($validLogin);die;
			
			if(count($validLogin) == 1){
				//$this->load->view('Dashboard/dashboard.php'); //if login success direct to dashboard.php file
				$username =	$_POST['username'];
				$userdata['email']	= $username;
				$this->session->set_userdata($userdata); //Session creating using codeigniter set_userdate function passing $userdata array
				$_SESSION['user_email'] = $username;
				//echo $validLogin[0]->user_role; die;
				$_SESSION['user_role_id'] = $validLogin[0]->user_role;
				echo 1;
			}
			else{
				echo 0;
				//$this->load->view('Login/login.php'); 	
			}
		}
		
	}
	public function logout(){
	
		$this->session->unset_userdata($userdata);
        redirect("Login/index");
	}
}
