
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions

require APPPATH . '/libraries/REST_Controller.php';

/**
 * This is an example of a few basic user interaction methods you could use
 * all done with a hardcoded array
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 * @author          Phil Sturgeon, Chris Kacerguis
 * @license         MIT
 * @link            https://github.com/chriskacerguis/codeigniter-restserver
 */
class User extends REST_Controller

  {
  function __construct()
    {

    // Construct the parent class

    parent::__construct();

    // Configure limits on our controller methods
    // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
    //  $this->methods['user_get']['limit'] = 500; // 500 requests per hour per user/key

    $this->methods['user_post']['limit'] = 100; // 100 requests per hour per user/key
    $this->methods['user_delete']['limit'] = 50; // 50 requests per hour per user/key
    $this->load->model('User_model');
    $this->load->helper('date');
    $this->load->helper(array('form','url'));
    $config = Array(

      'protocol' => 'sendmail',
      'mailtype' => 'html',
      'charset' => 'utf-8',
      'wordwrap' => TRUE
      
    );
    $this->load->library('email', $config);
    $this->load->library('form_validation');
    }


  function signup_post(){
    $signupVia = $this->post('signupVia');
    $signMessage = [

     'fullname' => $this->post('fullname') ,
     'email' => $this->post('email') ,
     'password' => md5($this->post('password')),
     'zipCode' => $this->post('zipCode') ,
     'promoCode' => $this->post('promoCode') ,
     'fbId' => $this->post('fbId') ,
     'profilePic' => $this->post('profilePic') ,
     'userType' => $this->post('userType') ,
     'date_created' => date('y-m-d H:i:a')          
      ];

      $loginMessage = [
      'deviceId'=> $this->post('deviceId'),
      'tokenId'=> $this->post('tokenId'),
      'date_created' => date('y-m-d H:i:a') 
      ];

    $id = $this->User_model->signup($signMessage,$loginMessage,$signupVia);
    if (!empty($id) && $id != 2) {   
      $result = array(
        "controller" => "user",
        "action" => "signup",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Registered Successfully",
        "signupResponse" => $id
      );
      }else if ($id == 2){
      $result = array(
        "controller" => "user",
        "action" => "signup",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Email and FacebookId already exists"
        
      );
      } else  {
      $result = array(
        "controller" => "user",
        "action" => "signup",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Email already exists"

      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

  function forgotpassword_post() {

    $email = $this->post('email');

    $id = $this->User_model->forgotpassword($email);

    if ($id == 0)
      {
      $result = array(
        "controller" => "user",
        "action" => "forgotpassword",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Email does not exist in our database"
      );
      } else {

  $body = "<!DOCTYPE html>
        <head>
          <meta content=text/html; charset=utf-8 http-equiv=Content-Type /> 
          <title>Feedback</title>
          <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600' rel='stylesheet' type='text/css'>
        </head>
        <body>    
          <table width=60% border=0 bgcolor=#53CBE6 style=margin:0 auto; float:none;font-family: 'Open Sans', sans-serif; padding:0 0 10px 0;>
            <tr>
           <th width=20px></th>
               <th width=20px  style=padding-top:30px;padding-bottom:30px;><img src=http://phphosting.osvin.net/WaitrRater/public/resImages/ic_logo@xd.png></th>
               <th width=20px></th>
            </tr>
            <tr>
              <td width=20px></td>
              <td bgcolor=#fff style=border-radius:10px;padding:20px;>      
                <table width=100%;>
                  <tr>
                  <th style=font-size:20px; font-weight:bolder; text-align:right;padding-bottom:10px;border-bottom:solid 1px #ddd;> Hello " . $id['fullname'] . "</th>                  
                  </tr>

                  <tr>
                    <td style=font-size:16px;>
                     <p> You have request a password retrieval for your user account at WaitrRater.To complete the process, click the link below.</p>
                      <p><a href=" . site_url('api/User/newpassword/' . $id['b_id']) . ">Change Password</a></p>
                    </td>                    
                  </tr>


                  <tr>
                    <td style=text-align:center; padding:20px;>
                      <h2 style=margin-top:50px; font-size:29px;>Best Regards,</h2>
                      <h3 style=margin:0; font-weight:100;>Customer Support</h3>
                      <h3 style=margin:0; font-weight:100;><img src='http://phphosting.osvin.net/WaitrRater/public/resImages/ic_waitr_rater_icon.png'></h3>
                    </td>
                  </tr>
                </table>
              </td>
              <td width=20px></td>
            </tr>
            <tr>
              <td width=20px></td>
              <td style=text-align:center; color:#fff; padding:10px;> Copyright © WaitrRater All Rights Reserved</td>
              <td width=20px></td>
            </tr>
          </table>
        </body>";

            $this->email->set_newline("\r\n");
            $this->email->from('mjaramillo@waitrrater.com', 'WaitrRater');
            $this->email->to($email);
            $this->email->subject('Forgot Password');
            $this->email->message($body);
            $this->email->send();
           
      $result = array(
        "controller" => "user",
        "action" => "forgotpassword",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Mail Sent Successfully"
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

  function newpassword_get($userid)
    {
    $userid = base64_decode($userid);
    $useridArr = explode("_", $userid);
    $userid = $useridArr[0];
    $data['id'] = $userid;

    // echo "<pre>";print_r($data);die;
    $data['title'] = "new Password";
    $this->load->view('template/header');
    $this->load->view('newpassword', $data);
    }

  function updateNewpassword_post()
    {

    $uid = $this->input->post('id');
    $static_key = "afvsdsdjkldfoiuy4uiskahkhsajbjksasdasdgf43gdsddsf";
    $id = $uid . "_" . $static_key;
    $id = base64_encode($id);
    $message = ['id' => $this->input->post('id') , 'password' => $this->input->post('password') , 'base64id' => $id];
    $this->load->library('form_validation');
    $this->form_validation->set_rules('password', 'Password', 'trim|required|md5');
    $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required|matches[password]|md5');
    if ($this->form_validation->run() == FALSE)
      {
      $this->session->set_flashdata('msg', '<span style="color:red">Please Enter Same Password</span>');
      redirect("api/User/newpassword/" . $message['base64id']);
      }
      else
      {
      $this->User_model->updateNewpassword($message);
      }
    }


  function changepassword_post()
    {
    $message = [
    'userId' => $this->post('userId') ,
    'oldPassword' => $this->post('oldPassword') ,
    'newPassword' => $this->post('newPassword') 
      ];

    $id = $this->User_model->changepassword($message);
    if ($id == 1)
      {
      $result = array(
        "controller" => "user",
        "action" => "changepassword",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Password Changed Successfully"
      );
      }
    elseif ($id == 0)
      {
      $result = array(
        "controller" => "user",
        "action" => "changepassword",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Incorrect Old Password"
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

  function login_post()  {
    $message = [

     'email' => $this->post('email') ,
     'password' => $this->post('password') , 
     'tokenId' => $this->post('tokenId') , 
     'deviceId' => $this->post('deviceId') , 
     'uniqueDeviceId' => $this->post('uniqueDeviceId'), 
     'loginVia' => $this->post('loginVia'),
     'fbId' => $this->post('fbId')

     ];

     $id = $this->User_model->login($message);

      if ($id == 2) { 
          $result = array(
          "controller" => "user",
          "action" => "Login",
          "ResponseCode" => false,
          "Type" => 'Manual',
          "MessageWhatHappen" => "Incorrect Username or Password"
        );
        }else if($id == 3) { 
          $result = array(
          "controller" => "user",
          "action" => "Login",
          "ResponseCode" => false,
          "Type" => 'Facebook',
          "MessageWhatHappen" => "Incorrect Username or FacebookId"
        );
      }else{
          $result = array(
          "controller" => "user",
          "action" => "Login",
          "ResponseCode" => true,
          "MessageWhatHappen" => "login successful",
          "loginResponse" => $id
        );
        }
      
    $this->set_response($result, REST_Controller::HTTP_OK);
    }

  function logout_post()
    {
    $message = [
     'userId' => $this->post('userId') ,
     'deviceId' => $this->post('deviceId') 
     ];
    $id = $this->User_model->logout($message);
    if ($id == 0)
      {
      $result = array(
        "controller" => "user",
        "action" => "Logout",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Unable to process"
      );
      }
  elseif ($id == 1) {
      $result = array(
        "controller" => "user",
        "action" => "Logout",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Logged Out Successfully"
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

 


   function file_upload($upload_path, $image) {

    $baseurl = base_url();
    $config['upload_path'] = $upload_path;
    $config['allowed_types'] = 'gif|jpg|png|jpeg';
    $config['max_size'] = '5000';
    $config['max_width'] = '5024';
    $config['max_height'] = '5068';
    $this->load->library('upload', $config);
    if (!$this->upload->do_upload($image))
      {
      $error = array(
        'error' => $this->upload->display_errors()
      );

     
      return $imagename = "";
      }
      else
      {
      $detail = $this->upload->data();
      return $imagename = $baseurl . $upload_path .'/'. $detail['file_name'];
      }
    }

   function addBusiness_post() {

    $message = [

     'buisnessName' => $this->post('buisnessName') ,
     'buisnessAddress' => $this->post('buisnessAddress'),
     'latitude' => $this->post('latitude') ,
     'longitude' => $this->post('longitude'), 
     'date_created' => date('y-m-d H:i:s')   
     ];
      $selectLatLong =  $this->db->select('*')
                                         ->from('tbl_allBuisness')
                                         ->where('latitude',$message['latitude'])
                                         ->where('longitude',$message['longitude'])
                                         ->get()->row(); 
    if(!empty($selectLatLong)){
      $result = array(
        "controller" => "user",
        "action" => "addBusiness",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Business already added at this location"
      );

    }else{
    $id = $this->User_model->addBusiness($message);
    if (empty($id)) {
      $result = array(
        "controller" => "user",
        "action" => "addBusiness",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Error adding business"
      );
      } else {
      $result = array(
        "controller" => "user",
        "action" => "addBusiness",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Business added successfully",
        "addBusinessResponse" => $id
      );
      }
    }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

       function getBusiness_post() {
    
    $message = [

     'latitude' => $this->post('latitude') ,
     'longitude' => $this->post('longitude')

     ];

    $id = $this->User_model->getBusiness($message);
    if (empty($id)) {
      $result = array(
        "controller" => "user",
        "action" => "getBusiness",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No buisness found"
      );
      } else {
      $result = array(
        "controller" => "user",
        "action" => "getBusiness",
        "ResponseCode" => true,
        "MessageWhatHappen" => "success",
        "getBusinessResponse" => $id
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

    function addJob_post() {
    
    $message = [
    
     'userId' => $this->post('userId') ,
     'businessId' => $this->post('businessId'),
     'positionId' => $this->post('positionId'),
     'active' => $this->post('active'),
     'date_created' => date('y-m-d H:i:s')

     ];

    $id = $this->User_model->addJob($message);
     if ($id == 0) {
      $result = array(
        "controller" => "user",
        "action" => "addJob",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Error adding job"
      );
      } else if($id == 2) {

      $result = array(
        "controller" => "user",
        "action" => "addJob",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Active job already exists"
      );
      } else {

      $result = array(
        "controller" => "user",
        "action" => "addJob",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Job added successfully"
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

    function updateProfile_post() {
    $userId = $this->post('userId');

    $upload_path = "public/images";
    $image = 'profilePic';
    $finalImage = $this->file_upload($upload_path, $image);	


    
    $message = [
    
     'fullname' => $this->post('fullname'),
     'zipCode' => $this->post('zipCode'),
     'profilePic'=> $finalImage
     ];

    $id = $this->User_model->updateProfile($message,$userId);
   
    if (empty($id)) {
      $result = array(
        "controller" => "user",
        "action" => "updateProfile",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Error updating profile"
      );
      } else {
      $result = array(
        "controller" => "user",
        "action" => "updateProfile",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Profile updated successfully",
        "updateProfileResponse"=>$id
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

    function userDetails_post() {
    
    $userId = $this->post('userId');

    $id = $this->User_model->userDetails($userId);
    if (empty($id)) {
      $result = array(
        "controller" => "user",
        "action" => "userDetails",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No details found"
      );
      } else {
      $result = array(
        "controller" => "user",
        "action" => "userDetails",
        "ResponseCode" => true,
        "MessageWhatHappen" => "success",
        "userDetailsResponse" => $id
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }
    function blockUnblock_post() {

     $type = $this->post('type');
     $message = [
    
     'userId' => $this->post('userId'),
     'blockEmail' => $this->post('blockEmail'),
     'blockAction'=> $this->post('blockAction')

     ];
      $select_user = $this->db->select('*')
                              ->from('tbl_users')
                              ->where('email',$message['blockEmail'])
                              ->get()->row();
      if(empty($select_user) && $type ==1){

       $result = array(
        "controller" => "user",
        "action" => "blockUnblock",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No user found"

       );
      }else{

     ($message['blockAction'] == 1)?$resi = 'blocked':$resi = 'unblocked';
      $message['blockedUserId'] = $select_user->id; 
    $id = $this->User_model->blockUnblock($message,$type);
    if($type ==1){
    if ($id == 3) {
      $result = array(
        "controller" => "user",
        "action" => "blockUnblock",
        "ResponseCode" => false,
        "MessageWhatHappen" => "You have already ".$resi." this user"
      );
      } else if ($id == 2 || $id ==4) {
      $result = array(
        "controller" => "user",
        "action" => "blockUnblock",
        "ResponseCode" => true,
        "MessageWhatHappen" => "User ".$resi." successfully"
       
      );
      }
    }else if($type == 2){

      if(!empty($id)){
       $result = array(
        "controller" => "user",
        "action" => "blockUnblock",
        "ResponseCode" => true,
        "MessageWhatHappen" => "success",
        "blockUnblockResponse" => $id
      );
     }else{
        $result = array(
        "controller" => "user",
        "action" => "blockUnblock",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No user found"

       );
      }
     }
   }
    $this->set_response($result, REST_Controller::HTTP_OK);
     
    }

    function businessDetails_post() {
    
    $businessId = $this->post('businessId');
    $userId = $this->post('userId');

    $id = $this->User_model->businessDetails($businessId,$userId);
    if (empty($id)) {

      $result = array(
        "controller" => "user",
        "action" => "businessDetails",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No details found"
       );
      } else {
      $result = array(
        "controller" => "user",
        "action" => "businessDetails",
        "ResponseCode" => true,
        "MessageWhatHappen" => "success",
        "businessDetailsResponse" => $id
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

    function addPost_post() {
    
    $type = $this->post('type');
        
    $message = [

     'userId' => $this->post('userId'),
     'jobId' => $this->post('jobId'),
     'postData'=> $this->post('postData'),
     'date_created'=>date('y-m-d H:i:s')
     ];

    $id = $this->User_model->addPost($message,$type);

    if($type ==1){
    if ($id == 0) {
      $result = array(
        "controller" => "user",
        "action" => "addPost",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Post already exists"
      );
      } else if($id == 1){
      $result = array(
        "controller" => "user",
        "action" => "addPost",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Post added successfully"
      );
      } else if($id == 2){
      $result = array(
        "controller" => "user",
        "action" => "addPost",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Post updated successfully"
      );
      }
    }else if($type == 2){
       if ($id == 0) {
      $result = array(
        "controller" => "user",
        "action" => "addPost",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No post found"
      );
      } else {
      $result = array(
        "controller" => "user",
        "action" => "addPost",
        "ResponseCode" => true,
        "MessageWhatHappen" => "success",
        "addPostResponse" => $id
      );
      }
    }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }

     function favouriteUnfavourite_post() {

     $type = $this->post('type');
     $message = [
    
     'userId' => $this->post('userId'),
     'favouriteUserId' => $this->post('favouriteUserId'),
     'favouriteAction'=> $this->post('favouriteAction'),
     'date_created'=>date('y-m-d H:i:s')   
     ];



     ($message['favouriteAction'] == 1)?$resi = 'added to favourite':$resi = 'added to unfavourite';

    $id = $this->User_model->favouriteUnfavourite($message,$type);
    if($type ==1){
    if ($id == 3) {
      $result = array(
        "controller" => "user",
        "action" => "favouriteUnfavourite",
        "ResponseCode" => false,
        "MessageWhatHappen" => "You have already ".$resi
      );
      } else if ($id == 2 || $id ==4) {
      $result = array(
        "controller" => "user",
        "action" => "favouriteUnfavourite",
        "ResponseCode" => true,
        "MessageWhatHappen" => "User ".$resi." successfully"
       
      );
      }
    }else if($type == 2){

      if(!empty($id)){
       $result = array(
        "controller" => "user",
        "action" => "favouriteUnfavourite",
        "ResponseCode" => true,
        "MessageWhatHappen" => "success",
        "favouriteUnfavouriteResponse" => $id
      );
     }else{
        $result = array(
        "controller" => "user",
        "action" => "favouriteUnfavourite",
        "ResponseCode" => false,
        "MessageWhatHappen" => "No user found"

      );
     }
    }
   
    $this->set_response($result, REST_Controller::HTTP_OK);
     
    }

    function deleteJob_post(){

     $message = [
    
     'userId' => $this->post('userId'),
     'jobId' => $this->post('jobId')   
     ];

    $id = $this->User_model->deleteJob($message);
    if ($id == 0) {
      $result = array(
        "controller" => "user",
        "action" => "deleteJob",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Unable to process"
      );
      } else if($id == 1){
      $result = array(
        "controller" => "user",
        "action" => "deleteJob",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Job deleted successfully"     
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);

    }

     function contactUs_post() {

    $message = array(
      'userId' => $this->post('userId'),
      'message' => $this->post('message'),
      'date_created' => date('y-m-d H:i:s')
      );

    $id = $this->User_model->contactUs($message);

    if ($id == 0)
      {
      $result = array(
        "controller" => "user",
        "action" => "contactUs",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Error contacting admin"
      );
      } else {
      $select_User =  $this->db->select('*')
                               ->from('tbl_users')
                               ->where('id',$message['userId'])
                               ->get()->row(); 
        
      $body = "<!DOCTYPE html>
        <head>
          <meta content=text/html; charset=utf-8 http-equiv=Content-Type /> 
          <title>Feedback</title>
          <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600' rel='stylesheet' type='text/css'>
        </head>
        <body>    
          <table width=60% border=0 bgcolor=#53CBE6 style=margin:0 auto; float:none;font-family: 'Open Sans', sans-serif; padding:0 0 10px 0;>
            <tr>
           <th width=20px></th>
               <th width=20px  style=padding-top:30px;padding-bottom:30px;><img src=http://phphosting.osvin.net/WaitrRater/public/resImages/ic_logo@xd.png></th>
               <th width=20px></th>
            </tr>
            <tr>
              <td width=20px></td>
              <td bgcolor=#fff style=border-radius:10px;padding:20px;>      
                <table width=100%;>
                  <tr>
                    <th style=font-size:20px; font-weight:bolder; text-align:right;padding-bottom:10px;border-bottom:solid 1px #ddd;> Hello Admin</th>
                  </tr>
                  <tr>
                    <td style=font-size:16px;>
                      <p><strong>Message:-</strong></p>
                      <p>".$message['message']."</p>
                    </td>                    
                  </tr>
                  <tr>
                    <td style=text-align:center; padding:20px;>
                      <h2 style=margin-top:50px; font-size:29px;>Best Regards,</h2>
                      <h3 style=margin:0; font-weight:100;>Customer Support</h3>
                      <h3 style=margin:0; font-weight:100;><img src='http://phphosting.osvin.net/WaitrRater/public/resImages/ic_waitr_rater_icon.png'></h3>
                    </td>
                  </tr>
                </table>
              </td>
              <td width=20px></td>
            </tr>
            <tr>
              <td width=20px></td>
              <td style=text-align:center; color:#fff; padding:10px;> Copyright © WaitrRater All Rights Reserved</td>
              <td width=20px></td>
            </tr>
          </table>
        </body>";

            $this->email->set_newline("\r\n");
            $this->email->from($select_User->email, 'WaitrRater');
            $this->email->to('mjaramillo@waitrrater.com, mcarr@waitrrater.com');
            $this->email->subject('Feedback');
            $this->email->message($body);
            $this->email->send();
      $result = array(
        "controller" => "user",
        "action" => "contactUs",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Mail sent successfully"
      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);
    }


      function notificationWaitrStatus_post(){

      $type = $this->post('type');
      $status = $this->post('status');
      $userId = $this->post('userId');
      $jobId = $this->post('jobId');
     ($type == 1)?$resi = 'Waiter':$resi = 'Notification';

    $id = $this->User_model->notificationWaitrStatus($userId,$type,$status,$jobId);
    if ($id == 0) {
      $result = array(
        "controller" => "user",
        "action" => "notificationWaitrStatus",
        "ResponseCode" => false,
        "MessageWhatHappen" => $resi." status already same"
      );
      } else{
      $result = array(
        "controller" => "user",
        "action" => "notificationWaitrStatus",
        "ResponseCode" => true,
        "MessageWhatHappen" => $resi." status updated successfully" 

      );
      }

    $this->set_response($result, REST_Controller::HTTP_OK);

    }

       function jobStatus_post(){

       $message = array(
     	'active' => $this->post('active'),
     	'jobId' => $this->post('jobId'),
     	'userId' => $this->post('userId'),
      'positionId' => $this->post('positionId'),
     	'businessId' => $this->post('businessId')
     	); 

      $id = $this->User_model->jobStatus($message);
      if ($id == 0) {
       $result = array(
        "controller" => "user",
        "action" => "jobStatus",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Job status already same"
       );
       }else if($id == 2){
       $result = array(
        "controller" => "user",
        "action" => "jobStatus",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Active job already exists"
       );
       }else{
      $result = array(
        "controller" => "user",
        "action" => "jobStatus",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Job status updated successfully"     
       );
       }

     $this->set_response($result, REST_Controller::HTTP_OK);

     }

       function addBuisnessRatingReviews_post(){

      $message = array(
     	'userId' => $this->post('userId'),
     	'businessId' => $this->post('businessId'),
     	'review' => $this->post('review'),
     	'rating' => $this->post('rating'),
     	'date_created' => date('y-m-d H:i:s')
     	); 

     $id = $this->User_model->addBuisnessRatingReviews($message);
     if ($id == 0) {
      $result = array(
        "controller" => "user",
        "action" => "addBuisnessRatingReviews",
        "ResponseCode" => false,
        "MessageWhatHappen" => "Error in adding review ratings"
       );
       } else{
       $result = array(
        "controller" => "user",
        "action" => "addBuisnessRatingReviews",
        "ResponseCode" => true,
        "MessageWhatHappen" => "Review ratings added successfully"     
       );
       }

      $this->set_response($result, REST_Controller::HTTP_OK);

      }


         function addUserReviewRatings_post(){

    	  $message = array(

    		'userId'=>$this->post('userId'),
    		'reviewedUserId'=>$this->post('reviewedUserId'),
    		'review'=>$this->post('review'),
    		'rating'=>$this->post('rating'),
    		'date_created'=>date('y-m-d H:i:s')    		
    		);

        	$id = $this->User_model->addUserReviewRatings($message);

    	  if($id == 0){
    		$result = array(
	        "controller" => "user",
	        "action" => "addUserReviewRatings",
	        "ResponseCode" => false,
	        "MessageWhatHappen" => "Error in adding review ratings"
    	    );
        	}else{
    		$result = array(
    		"controller" => "user",
	        "action" => "addUserReviewRatings",
	        "ResponseCode" => true,
	        "MessageWhatHappen" => "Review ratings added succesfully"
    	    );
    	    }
    	$this->set_response($result, REST_Controller::HTTP_OK);
          }


         function getUserReviewRatings_post(){
 
    	$userId = $this->post('userId');
    	$type =$this->post('type');

    	$id = $this->User_model->getUserReviewRatings($userId,$type);

    	 if(empty($id)){
           $result = array(
           	'controller'=> 'User',
           	'action'=> 'getUserReviewRatings',
           	'ResponseCode'=> false,
           	'MessageWhatHappen'=>'No review ratings found'
           	);
    	     }else{
           $result = array(

           	'controller'=> 'User',
           	'action'=> 'getUserReviewRatings',
           	'ResponseCode'=> true,
           	'MessageWhatHappen'=>'success',
           	"getUserReviewRatingsResponse" => $id
           	);
    	 }
    	 $this->set_response($result,REST_Controller::HTTP_OK);


    }

        function waitrPostReviews_post(){

    	$userId = $this->post('userId');
      $waitrId = $this->post('waitrId');
      
    	$select_User =  $this->db->select('*')
                                 ->from('tbl_users')
                                 ->where('id',$waitrId)
                                 ->where('userType',2)
                                 ->get()->row(); 
        if(empty($select_User)){
        $result = array(
       	'controller'=> 'User',
       	'action'=> 'waitrPostReviews',
       	'ResponseCode'=> false,
       	'MessageWhatHappen'=>'Waitr does not exists'
         );
        }else{

    	$id = $this->User_model->waitrPostReviews($waitrId,$userId);

    	 if(empty($id)){
           $result = array(
           	'controller'=> 'User',
           	'action'=> 'waitrPostReviews',
           	'ResponseCode'=> false,
           	'MessageWhatHappen'=>'No post reviews found'
           	);
    	 }else{
           $result = array(

           	'controller'=> 'User',
           	'action'=> 'waitrPostReviews',
           	'ResponseCode'=> true,
           	'MessageWhatHappen'=>'success',
           	"waitrPostReviewsResponse" => $id
           	);
    	 }
    	}
    	 $this->set_response($result,REST_Controller::HTTP_OK);


    }

       function getBusinessRatingsReview_post(){

       	$businessId = $this->post('businessId');
        $userId = $this->post('userId');

        $id = $this->User_model->getBusinessRatingsReview($businessId,$userId);
    	 if(empty($id)){
           $result = array(
           	'controller'=> 'User',
           	'action'=> 'getBusinessRatingsReview',
           	'ResponseCode'=> false,
           	'MessageWhatHappen'=>'Rating reviews not found'
           	);
      	   }else{
           $result = array(

           	'controller'=> 'User',
           	'action'=> 'getBusinessRatingsReview',
           	'ResponseCode'=> true,
           	'MessageWhatHappen'=>'success',
           	"getBusinessRatingsReviewResponse" => $id
           	);
    	 }
    	
    	 $this->set_response($result,REST_Controller::HTTP_OK);
       }

        function blockReviews_post(){

        $reviewId = $this->post('reviewId');
        $reviewStatus = $this->post('reviewStatus');

        $id = $this->User_model->blockReviews($reviewId,$reviewStatus);
       if(empty($id)){
           $result = array(
            'controller'=> 'User',
            'action'=> 'blockReviews',
            'ResponseCode'=> false,
            'MessageWhatHappen'=>'Error in blocking review'
            );
           }else{
           $result = array(

            'controller'=> 'User',
            'action'=> 'blockReviews',
            'ResponseCode'=> true,
            'MessageWhatHappen'=>'Review blocked successfully'
            );
       }
      
       $this->set_response($result,REST_Controller::HTTP_OK);
       }


         /*.... chat module start ....*/


       function chat_post() {
    
            $message = array(
            'toId' => $this->post('toId'),
            'fromId' => $this->post('fromId'),
            'message' => $this->post('message'),
            'type' => $this->post('type')

              );
         
        if($message['type'] == 2){ 
          $getId = $this->db->select('id')
          ->from('tbl_users')
          ->where('email',$message['toId'])
          ->get()->row();


          if(empty($getId)) {

            $result = array(
            "controller" => "user",
            "action" => "chat",
            "ResponseCode" => false,
            "MessageWhatHappen" => "User does not exists"
            );
          $this->set_response($result, REST_Controller::HTTP_OK);
            return $result;
          } else{
            $message['toId'] = $getId->id;   
          }     
        }else {
          $message['toId'] = $this->post('toId');
        }
            $id = $this->User_model->chat($message);

         
            $result = array(
                "controller" => "user",
                "action" => "chat",
                "ResponseCode" => true,
                "MessageWhatHappen" => "Message Send Successfully",
                "chatResponse" => $id
            

            );
        
        $this->set_response($result, REST_Controller::HTTP_OK);

    }

            function grpChat_post() {

     
            $grpId = $this->post('grpId');
            $fromId = $this->post('fromId');
            $message = $this->post('message');         

            $id = $this->User_model->grpChat($grpId,$fromId,$message);

            if (!empty($id)) {
                $result = array(
                    "controller" => "user",
                    "action" => "grpChat",
                    "ResponseCode" => true,
                    "MessageWhatHappen" => "Message send successfully",
                    "grpChatResponse" => $id
                );
            } else {
                $result = array(
                    "controller" => "user",
                    "action" => "grpChat",
                    "ResponseCode" => false,
                    "MessageWhatHappen" => "Error sending message",
                );
            }
    $this->set_response($result, REST_Controller::HTTP_OK);

    }


            function chatList_post() {

     
            $userId = $this->post('userId');



            $id = $this->User_model->inbox($userId);
             //print_r($id); die;

            if (!empty($id)) {
                $result = array(
                    "controller" => "user",
                    "action" => "chatList",
                    "ResponseCode" => true,
                    "chatListResponse" => $id
                );
            } else {
                $result = array(
                    "controller" => "user",
                    "action" => "chatList",
                    "ResponseCode" => false,
                    "MessageWhatHappen" => "no list found",
                );
            }
    $this->set_response($result, REST_Controller::HTTP_OK);

    }


      function myChat_post() {


         $message['fromId'] = $this->post('fromId');
         $message['type'] = $this->post('type');
         $message['toId'] = $this->post('toId');
         $message['grpId'] = $this->post('grpId');
     
        
        $id = $this->User_model->myChat($message);


        if(!empty($id)) {
            $result = array(
                "controller" => "user",
                "action" => "myChat",
                "ResponseCode" => true,
                "myChatResponse" => $id
            );
        } else {
            $result = array(
                "controller" => "user",
                "action" => "myChat",
                "ResponseCode" => false,
                "MessageWhatHappen" => "no list found"
            );
        }
        $this->set_response($result, REST_Controller::HTTP_OK);

    }

        function deleteChat_post(){
        


         $message = array(
        'fromId' => $this->post('fromId'),
        'toId' => $this->post('toId'),
        'lastId' => $this->post('lastId')
        );
        $id = $this->User_model->deleteChat($message);
       
        if($id == 1) {
              $result = array(
                "controller" => "user",
                "action" => "deleteChat",
                "ResponseCode" => true,
                "Errorcode" => "200",
                "MessageWhatHappen" => "chat deleted successfully"
                
            );
            $this->set_response($result, REST_Controller::HTTP_OK); 
        } else {
            $result = array(
                "controller" => "user",
                "action" => "deleteChat",
                "ResponseCode" => false,
                "Errorcode" => "200",
                "MessageWhatHappen" => "Something went wrong",
                
            );
            $this->set_response($result, REST_Controller::HTTP_OK); 
        }
    }

            function readMessage_post() {

        $message = array(
            'fromId' => $this->post('fromId'),
            'toId' => $this->post('toId'),
            'type' => $this->post('type'),
            'grpId' => $this->post('grpId'),
            'userId'=> $this->post('userId')
            );

        $id = $this->User_model->readMessage($message);
//print_r($id); die;
        if (!empty($id)) {
            $result = array(
                "controller" => "user",
                "action" => "readMessage",
                "ResponseCode" => true,
                "MessageWhatHappen" => "Message read Successfully"
            );
        } else {
            $result = array(
                "controller" => "user",
                "action" => "readMessage",
                "ResponseCode" => false,
                "MessageWhatHappen" => "something went wrong"
            );
        }
        $this->set_response($result, REST_Controller::HTTP_OK);

    }


    function createChatGrp_post(){

      $initialId = $this->post('userId');
      $grpName = $this->post('grpName');
      
        $id = $this->User_model->createChatGrp($initialId,$grpName);
//print_r($id); die;
        if (!empty($id)) {
            $result = array(
                "controller" => "user",
                "action" => "createChatGrp",
                "ResponseCode" => true,
                "MessageWhatHappen" => "Group created successfully"
            );
        } else {
            $result = array(
                "controller" => "user",
                "action" => "createChatGrp",
                "ResponseCode" => false,
                "MessageWhatHappen" => "something went wrong"
            );
        }
        $this->set_response($result, REST_Controller::HTTP_OK);
    }


    /*.... chat module close ....*/




        function deletePostCron_get() {

        $id = $this->User_model->deletePosts();

        if (!empty($id)) {
            echo "done";
        } else {
            echo "No Data Deleted";
        }
       

    }



        function test_get() {
          $latitude1 = '30.723383';
          $longitude1 = '76.847816';
          $latitude2 =  '30.723383';
          $longitude2 = '76.847816';

        $id = $this->User_model->get_distance_between_points($latitude1, $longitude1, $latitude2, $longitude2);

        if (!empty($id)) {
            echo "done";
        } else {
            print_r($id); die;
        }
       

    }
    








  }

?>
