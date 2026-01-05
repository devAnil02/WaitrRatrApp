<?php
class Users extends CI_Controller{
	function __construct() {
    parent::__construct();
    $this->load->model('Admin_model','',TRUE);
    $this->load->library('Email');
    $session_data = $this->session->userdata('logged_in');
    if(!$session_data){
      redirect('Login');
    }
  }
  public function usersList(){
  
   //public function index(){
 		//$this->load->model('Admin_model');
   $data['users_list'] = $this->Admin_model->users_list();
   $this->load->view('template/header');
   $this->load->view('header');
   $this->load->view('left-sidebar');    
   $this->load->view('usersList',$data);
   $this->load->view('footer');
 }


public function info($id){
  $data['singleUser_info'] = $this->Admin_model->singleUser_info($id);
  $this->load->view('template/header');
  $this->load->view('header');
  $this->load->view('left-sidebar');      
  $this->load->view('viewuser',$data);     
  $this->load->view('footer'); 
}

 public function WaiterList(){
  $data['WaiterList'] = $this->Admin_model->WaiterList(); 
  $this->load->view('template/header');
  $this->load->view('header');     
  $this->load->view('left-sidebar');     
  $this->load->view('waitrList',$data);
  $this->load->view('footer');
}
 public function RaterList(){
  $data['RaterList'] = $this->Admin_model->RaterList(); 
  $this->load->view('template/header');
  $this->load->view('header');     
  $this->load->view('left-sidebar');     
  $this->load->view('RaterList',$data);
  $this->load->view('footer');
}

 public function AllBusiness(){
  $data['AllBusiness'] = $this->Admin_model->AllBusiness(); 
  $this->load->view('template/header');
  $this->load->view('header');     
  $this->load->view('left-sidebar');     
  $this->load->view('AllBusiness',$data);
  $this->load->view('footer');
}

 public function Alljobs(){
  $data['alljobs'] = $this->Admin_model->alljobs(); 
  $this->load->view('template/header');
  $this->load->view('header');     
  $this->load->view('left-sidebar');     
  $this->load->view('alljobs',$data);
  $this->load->view('footer');
}
 	



function AllPositions() {
  $data['allpositions'] = $this->Admin_model->allpositions(); 
  $this->load->view('template/header');
  $this->load->view('header');     
  $this->load->view('left-sidebar');     
  $this->load->view('allpositions',$data);
  $this->load->view('footer');
}



function AddPosition() {
 if (isset($_POST['dname'])) {
      $positionName = $this->input->post('pname');
   
        $data['addPosition'] = $this->Admin_model->addPosition($positionName); 
    }

  $this->load->view('template/header');
  $this->load->view('header');     
  $this->load->view('left-sidebar');     
  $this->load->view('addPosition');
  $this->load->view('footer');

}

public function edit($id){
  if(isset($_POST['cname'])){
   $data['update_users'] = $this->Admin_model->update_users($id);
  }
  $data['singleUser_info'] = $this->Admin_model->singleUser_info($id);
  $this->load->view('template/header');
  $this->load->view('header');
  $this->load->view('left-sidebar');      
  $this->load->view('edit_user',$data);     
  $this->load->view('footer'); 
  //redirect("users/users_list");
}


function deleteall($id){

    if($_GET['action']=="BusinessList"){
      
        
        $this->Admin_model->businessDelete($id);
        redirect("users/AllBusiness");
   
    }
      if($_GET['action']=="jobList"){
      
        $this->Admin_model->jobListDelete($id);
        redirect("users/alljobs");
    }
 
    if($_GET['action']=="positionList"){
    
        $this->Admin_model->positionDelete($id);
        redirect("users/AllPositions");
    }


    if($_GET['action']=="users_list"){
      $this->Admin_model->userDelete($id);
     redirect("users/usersList");
    }
   
 

}



}
?>