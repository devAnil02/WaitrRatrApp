
<?php
class User_model extends CI_Model

  {
    
  public function signup($signMessage,$loginMessage,$signupVia)
    {
     $selectUser = $this->db->select('*')
                      ->from('tbl_users')
                      ->where('email',$signMessage['email'])
                      ->where('userType !=','1')
                      ->get()->row();
    
      if (empty($selectUser)) {
       if($signupVia == 1) {                             // case:manual signup 
          $signMessage['signupManual'] = 1;   
          $signMessage['fbId'] = '';
          $loginMessage['status'] = 1;

                 $insertUser = $this->db->insert('tbl_users',$signMessage);    
                 $loginMessage['userid'] = $this->db->insert_id();
                 $insertLogin =$this->db->insert('tbl_login',$loginMessage);
                 $QRarray = array(
                  'QRCode'=> 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=userid='.$loginMessage['userid']
                  );
                 $updateQr = $this->db->where('id',$loginMessage['userid']);
                        $this->db->update('tbl_users',$QRarray);
                 $select11s = $this->db->select('*')
                      ->from('tbl_users')
                      ->where('id',$loginMessage['userid'])
                      ->get()->row();
    
            return $select11s;
        }else if($signupVia == 2){                       // case:fb signup 
          $signMessage['signupFb'] = 1;
          $signMessage['password'] = '';
          $loginMessage['status'] = 1;

                 $insertUser = $this->db->insert('tbl_users',$signMessage);    
                 $loginMessage['userid'] = $this->db->insert_id();
                 $insertLogin =$this->db->insert('tbl_login',$loginMessage);
                 $QRarray = array(
                  'QRCode'=> 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=userid='.$loginMessage['userid']
                  );
                 $updateQr = $this->db->where('id',$loginMessage['userid']);
                        $this->db->update('tbl_users',$QRarray);
                 $select11s = $this->db->select('*')
                      ->from('tbl_users')
                      ->where('id',$loginMessage['userid'])
                      ->get()->row();
    
            return $select11s;
        
        }          
       }else if(!empty($selectUser)  && $signupVia == 2  && !empty($signMessage['fbId'])){   // case: fb signup after manual

        if($selectUser->signupFb == 0){
               $this->db->where('email',$signMessage['email']);
               $this->db->update('tbl_users',array('fbId' => $signMessage['fbId'],'signupFb'=> 1,'profilePic' => $signMessage['profilePic']));
               $update = $this->db->where('userId',$selectUser->id);
               $this->db->update('tbl_login',array('status' => 0));
               $loginMessage['status'] = 1;
               $loginMessage['userid'] = $selectUser->id;
               $insertLogin =$this->db->insert('tbl_login',$loginMessage);
                $select101s = $this->db->select('*')
                                       ->from('tbl_users')
                                       ->where('email',$signMessage['email'])
                                       ->get()->row();
    
                return $select101s;
              }else{
                return 2;
              }       
              }else{
                 return '';
              }
    }

  public function forgotpassword($email)
    {
    $select_user = $this->db->select('*')
                            ->from('tbl_users')
                            ->where('email',$email)
                            ->get()->row();

      if (empty($select_user->id)) {

      return 0;

      } else {

      $static_key = "afvsdsdjkldfoiuy4uiskahkhsajbjksasdasdgf43gdsddsf";
      $id = $select_user->id . "_" . $static_key;
      $result['b_id'] = base64_encode($id);
      $result['userid'] = $select_user->id;
      $result['fullname'] = $select_user->fullname;
      return $result;
      }
    }

  
  public function updateNewpassword($message)
    {
    $update_pwd = $this->db->where('id',$message['id']);
                  $this->db->update("tbl_users",array('password'=>md5($message['password'])));

    if ($update_pwd)
      {
      $this->session->set_flashdata('msg', '<span style="color:green">Password Changed Successfully</span>');
      redirect("api/User/newpassword/" . $message['base64id']);
      }
      else
      {
      $this->session->set_flashdata('msg', '<span style="color:red">Error in Updating Password</span>');
      redirect("api/User/newpassword/" . $message['base64id']);
      }
    }

 
  public function changepassword($message)
    {

    $select_pwd = $this->db->select('*')
                          ->from('tbl_users')
                          ->where('id',$message['userId'])
                          ->where('password',md5($message['oldPassword']))
                          ->get()->row();
                         
    if (!empty($select_pwd)) {

                  $this->db->where('id',$message['userId']);
                  $this->db->update('tbl_users',array('password'=>md5($message['newPassword'])));
              
      return 1;
      } else {
      return 0;
      }
    }



  public function login($message) {
  
    if($message['loginVia'] == 1) {                   // case: login Manual
     $select_user = $this->db->select('*')
                    ->from('tbl_users')
                    ->where('email',$message['email'])
                    ->where('password',md5($message['password']))
                    ->get()->row();
           $resp = 2;
   }else if($message['loginVia'] == 2){              // case: login facebook
     $select_user = $this->db->select('*')
                    ->from('tbl_users')
                    ->where('email',$message['email'])
                    ->where('fbId',$message['fbId'])
                    ->get()->row();
           $resp = 3;        
     }
   
     if (empty($select_user)) {    
       return $resp;

      } else {
     $update = $this->db->where('userId',$select_user->id);
                $this->db->update('tbl_login',array('status' => 0));

      $insiData = array(
        'userId' => $select_user->id,
        'uniqueDeviceId' => $message['uniqueDeviceId'],
        'deviceId' => $message['deviceId'],
        'tokenId' => $message['tokenId'],
        'status' => 1,         
         );
      $insert = $this->db->insert("tbl_login",$insiData);
    }

       $selectRes = $this->db->select('*')
                             ->from('tbl_users')
                             ->where('id',$select_user->id)
                             ->get()->row();   

      return $selectRes;
      }



  public function logout($message) {
      
           $select_user = $this->db->select('*')
                                   ->from('tbl_login')
                                   ->where('userid',$message['userId'])
                                   ->get()->result();   


           if (empty($select_user)) {
            return 0;

           } else {
            $this->db->where("userid",$message['userId']);
            $this->db->update("tbl_login",array('status'=>0));

            return 1;
           }
       }


       public function addBusiness($message){
           $insertBuisness = $this->db->insert("tbl_allBuisness",$message);
            $retId = $this->db->insert_id();
            if($insertBuisness ==1){
             $selectBusiness =  $this->db->select('*')
                                         ->from('tbl_allBuisness')
                                         ->where('id',$retId)
                                         ->get()->row(); 
              $selectBusiness->distance = "";                           
      
              return $selectBusiness;
       }
     }

       public function getBusiness($message){

        if(empty($message['latitude']) && empty($message['longitude']) || empty($message['latitude']) || empty($message['longitude']) ){
            $selectBusiness['Business'] = $this->db->select('*')
                                                   ->from('tbl_allBuisness')
                                                   ->get()->result(); 

            $selectBusiness['Positions'] =  $this->db->select('*')
                                                     ->from('tbl_positions')
                                                     ->get()->result(); 

            return $selectBusiness;    


        }else if(!empty($message['latitude']) && !empty($message['longitude']) || !empty($message['latitude']) || !empty($message['longitude']) ){


            $lat = $message['latitude'];
            $long = $message['longitude'];

          
           $selectBusiness['Business'] = $this->db->select("*, ( 3959 * acos( cos( radians($lat) ) * cos( radians( latitude ) ) * cos( radians(longitude) - radians($long) ) + sin( radians($lat) ) * sin( radians( latitude ) ) ) ) AS distance FROM tbl_allBuisness")                         
              ->having('distance <= 50')                     
              ->order_by('distance', 'DESC')                   
              ->limit(20, 0)
              ->get()->result(); 
    

            $selectBusiness['Positions'] =  $this->db->select('*')
                                                     ->from('tbl_positions')
                                                     ->get()->result(); 
            return $selectBusiness;


        }

       }


       public function addJob($message){

         $checkJob = $this->db->select('*')
                              ->from('tbl_jobs')
                              ->where('userId',$message['userId'])
                              ->where('businessId',$message['businessId'])
                              ->where('active',1)
                              ->get()->row();
         if(empty($checkJob)){                     
         $insertJob = $this->db->insert("tbl_jobs",$message);

         return($insertJob ==1)?1:0;
          } else{
            return 2;
          }
           

       }

       public function updateProfile($message,$userId) {

       $newMessage = array_filter($message);
 
       $updateProfile=  $this->db->where('id',$userId);
                        $this->db->update('tbl_users',$newMessage);

       //return($this->db->affected_rows() == 1)?1:0;
       $select_user = $this->db->select('*')
                               ->from('tbl_users')
                               ->where('id',$userId)
                               ->get()->row();
          
      return $select_user;
       }

       public function userDetails($userId) {

          $select_user['details'] = $this->db->select('tbl_users.*,(select AVG(rating) from tbl_userReviewRatings
                                                   where reviewedUserId = "'.$userId.'" ) as avgRatings')
                                             ->from('tbl_users')
                                             ->where('id',$userId)
                                             ->get()->row();      
           $select_user['details']->avgRatings = (empty($select_user['details']->avgRatings))?"":$select_user['details']->avgRatings;

          $select_user['jobs'] =  $this->db->select('tbl_jobs.*,tbl_allBuisness.buisnessName,tbl_allBuisness.buisnessAddress,
                                                   tbl_positions.positionName,(select AVG(rating) from tbl_businessReviewRatings
                                                   where businessId = tbl_allBuisness.id ) as avgRatings')
                                           ->from('tbl_jobs')
                                           ->join('tbl_allBuisness','tbl_allBuisness.id = tbl_jobs.businessId')
                                           ->join('tbl_positions','tbl_positions.id = tbl_jobs.positionId')
                                           ->where('userId',$userId)
                                           ->get()->result();
           foreach($select_user['jobs'] as $dataa){
            $dataa->avgRatings = (empty($dataa->avgRatings))?"":$dataa->avgRatings;      
           }    
              
          return $select_user;  
       }

       public function blockUnblock($message,$type) {
         $message['date_created'] = date('y-m-d h:i:s');
                
         if($type == 1){
         $select_blockedUser =  $this->db->select('*')
                                        ->from('tbl_block')
                                        ->where('userId',$message['userId'])
                                        ->where('blockEmail',$message['blockEmail'])
                                        ->get()->row(); 
         if(empty($select_blockedUser))  {  
       
          $this->db->insert('tbl_block',$message);
          return 2;
        }else{
         if($select_blockedUser->blockAction == $message['blockAction']){
          return 3;
          }else{
            $this->db->where('id',$select_blockedUser->id);
            $this->db->update('tbl_block',array('blockAction'=>$message['blockAction']));
          }
          return 4;
        }

         }else if($type == 2){

           $select_blockedUser =  $this->db->select('*')
                                        ->from('tbl_block')
                                        ->where('userId',$message['userId'])
                                        ->where('blockAction',1)
                                        ->get()->result(); 
           return $select_blockedUser;

         }
                                          
       }

       public function businessDetails($businessId) {

               $select_business['details'] = $this->db->select('buisnessName,buisnessAddress,latitude,longitude,
                                                              (select AVG(rating) from tbl_businessReviewRatings
                                                          where businessId = "'.$businessId.'" ) as avgRatings')
                                        ->from('tbl_allBuisness')
                                        ->where('id',$businessId)
                                        ->get()->row(); 
               $select_business['details']->avgRatings = (empty($select_business['details']->avgRatings))?"":$select_business['details']->avgRatings;
               $select_business['jobs'] =  $this->db->select('*')
                                                    ->from('tbl_jobs')
                                                    ->where('businessId',$businessId)
                                                    ->get()->result(); 
                foreach( $select_business['jobs'] as $allBuisness){
                  $userDetail= $this->db->select('tbl_users.*,(select AVG(rating) from tbl_userReviewRatings
                                          where reviewedUserId = "'.$allBuisness->userId.'" ) as avgRatings')
                                        ->from('tbl_users')
                                        ->where('id',$allBuisness->userId)
                                        ->get()->row(); 
                  $jobDetail= $this->db->select('*')
                                        ->from('tbl_posts')
                                        ->where('userId',$allBuisness->userId)
                                        ->where('jobId',$allBuisness->id)
                                        ->get()->row(); 

                    $allBuisness->name = $userDetail->fullname;
                    $allBuisness->profilePic = $userDetail->profilePic;
                    $allBuisness->post = $jobDetail->postData;
                    $allBuisness->avgRatings = (empty($userDetail->avgRatings))?"":$userDetail->avgRatings;
                    }


           return $select_business;

       }

       public function addPost($message,$type){

        $postDetail= $this->db->select('*')
                              ->from('tbl_posts')
                              ->where('jobId',$message['jobId'])
                              ->where('userId',$message['userId'])
                              ->get()->row(); 
                             // print_r($this->db->last_query()); die;
        if($type == 1){                  
                    
                  if(empty($postDetail)){
                    $this->db->insert('tbl_posts',$message);
                    return 1;
                  }else{
                   
                    return 0;
                  }

        }else if($type ==2){
                 if(empty($postDetail)){
                   return 0;
                  }else{
                   return $postDetail;
                  }
        }

       }

      public function favouriteUnfavourite($message,$type) {
     
                
         if($type == 1){
         $select_favouriteUser =  $this->db->select('*')
                                        ->from('tbl_favorites')
                                        ->where('userId',$message['userId'])
                                        ->where('favouriteUserId',$message['favouriteUserId'])
                                        ->get()->row(); 
         if(empty($select_favouriteUser))  {  
       
          $this->db->insert('tbl_favorites',$message);
          return 2;
        }else{
         if($select_favouriteUser->favouriteAction == $message['favouriteAction']){
          return 3;
          }else{
            $this->db->where('id',$select_favouriteUser->id);
            $this->db->update('tbl_favorites',array('favouriteAction'=>$message['favouriteAction']));
          }
          return 4;
        }

         }else if($type == 2){

           $select_favouriteUser =  $this->db->select('tbl_favorites.*,tbl_users.fullname,tbl_users.profilePic,tbl_users.waiterAvailability,(select AVG(rating) 
                                                      from tbl_userReviewRatings where reviewedUserId
                                                      = tbl_favorites.favouriteUserId ) as avgRatings')
                                             ->from('tbl_favorites')
                                             ->join('tbl_users','tbl_users.id = tbl_favorites.favouriteUserId')
                                             ->where('userId',$message['userId'])
                                             ->where('favouriteAction',1)
                                             ->get()->result();
          foreach ($select_favouriteUser as $deta) {

           $deta->avgRatings = (empty($deta->avgRatings))?"":$deta->avgRatings;                 
            } 
                                            
           return $select_favouriteUser;

         }
                                          
       }

       public function deleteJob($message){
            $this->db->where(array('id' => $message['jobId'], 'userId' => $message['userId']));
            $this->db->delete('tbl_jobs');
            return($this->db->affected_rows() == 1)?1:0;
       }


       public function contactUs($message) {

        $this->db->insert('tbl_contactUs',$message);
        return($this->db->affected_rows() == 1)?1:0;

       }



       public function notificationWaitrStatus($userId,$type,$status) {

               if($type == 1){

                $this->db->where(array('id' => $userId, 'userType' => 2));                            // In case of waiter
                $this->db->update('tbl_users',array('waiterAvailability'=> $status));                 // Turns availability on
                return($this->db->affected_rows() == 1)?1:0;

               }else if($type == 2){


                $this->db->where('id',$userId);                                                       // In case of waiter
                $this->db->update('tbl_users',array('notificationsStatus'=> $status));                // Turns notifications off
                return($this->db->affected_rows() == 1)?1:0;

               }
          
       }

       public function jobStatus($message){

             if($message['active'] == 1){        
                $selectJobStatus = $this->db->select('*')
                                  ->from('tbl_jobs')
                                  ->where('userId',$message['userId'])
                                  ->where('businessId',$message['businessId'])
                                  ->where('active',1)
                                  ->get()->result();
             if(empty($selectJobStatus)){
             $this->db->where(array('id' =>$message['jobId'], 'businessId' => $message['businessId']));                 
             $this->db->update('tbl_jobs',array('active'=> $message['active']));                
              return($this->db->affected_rows() == 1)?1:0;
             }else{
              return 2;
             }
        
             }else{
              $this->db->where('id',$message['jobId']);                                                       
              $this->db->update('tbl_jobs',array('active'=> $message['active']));                
              return($this->db->affected_rows() == 1)?1:0;
             }
       }

       public function addBuisnessRatingReviews($message){

        $this->db->insert('tbl_businessReviewRatings',$message);
        return($this->db->affected_rows() == 1)?1:0;

       }

       public function addUserReviewRatings($message){

        $this->db->insert('tbl_userReviewRatings',$message);
        return($this->db->affected_rows() == 1)?1:0;

       }

       public function getUserReviewRatings($userId,$type){
        if($type == 1){

          $myReviews = $this->db->select('tbl_userReviewRatings.*,tbl_users.fullname,tbl_users.email,tbl_users.profilePic')
                                ->from('tbl_userReviewRatings')
                                ->join('tbl_users','tbl_users.id = tbl_userReviewRatings.userId')
                                ->where('reviewedUserId',$userId)
                                ->get()->result();
                      
            
             return $myReviews;
     
        }else if($type == 2){

          $givenReviews = $this->db->select('tbl_userReviewRatings.*,tbl_users.fullname,tbl_users.email,
                                             tbl_users.profilePic,tbl_users.waiterAvailability')
                                   ->from('tbl_userReviewRatings')
                                   ->join('tbl_users','tbl_users.id = tbl_userReviewRatings.reviewedUserId')
                                   ->where('userId',$userId)
                                   ->get()->result();

         
             return $givenReviews;

          }
       }


       public function waitrPostReviews($userId){

         $select_User['details'] = $this->db->select('fullname,profilePic,tbl_users.waiterAvailability,(select AVG(rating)
                                                    from tbl_userReviewRatings where userId = "'.$userId.'" ) as avgRatings')
                                            ->from('tbl_users')
                                            ->where('id',$userId)
                                            ->get()->row();
         $select_User['details']->avgRatings = (empty($select_User['details']->avgRatings))?"":$select_User['details']->avgRatings;
         
         $select_User['posts'] = $this->db->select('*')
                                          ->from('tbl_posts')
                                          ->where('userId',$userId)
                                          ->get()->result();
         $select_User['reviews'] = $this->db->select('*')
                                            ->from('tbl_userReviewRatings')
                                            ->where('reviewedUserId',$userId)
                                            ->get()->result();

          return $select_User;                       
       }

       public function getBusinessRatingsReview($businessId){

          $businessReviews = $this->db->select('tbl_businessReviewRatings.*,tbl_users.fullname,tbl_users.email,
                                             tbl_users.profilePic,tbl_users.waiterAvailability')
                                   ->from('tbl_businessReviewRatings')
                                   ->join('tbl_users','tbl_users.id = tbl_businessReviewRatings.userId')
                                   ->where('tbl_businessReviewRatings.businessId',$businessId)
                                   ->get()->result();

       
             return $businessReviews;
       }

      

    
  }

?>
