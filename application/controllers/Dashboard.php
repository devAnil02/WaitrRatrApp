<?php
class Dashboard extends CI_Controller { 
  function __construct(){
    parent::__construct();
    $this->load->model('Admin_model','',TRUE);
    $session_data = $this->session->userdata('logged_in');
    if(!$session_data){
      redirect('Login');
    }
  }
  function index(){
    $data['totalUsers'] = count($this->Admin_model->users_list());
    $data['waiters'] = count($this->Admin_model->WaiterList());
    $data['raters'] = count($this->Admin_model->RaterList());
 
    $this->load->view('template/header');
    $this->load->view('header');     
    $this->load->view('left-sidebar');     
    $this->load->view('dashboard_view',$data);
    $this->load->view('footer');          
    
  }

  function privacypolicy(){

      $this->load->view('privacypolicy');
  }
   function termsandcondition(){
      $this->load->view('termsandcondition');
  }
}
?>