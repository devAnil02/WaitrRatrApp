
<?php
class User_model extends CI_Model

{
  public

  function signup($signMessage, $loginMessage, $signupVia)
  {
    $selectUser = $this->db->select('*')->from('tbl_users')->where('email', $signMessage['email'])->where('userType !=', '1')->get()->row();
    if (empty($selectUser))
    {
      if ($signupVia == 1)
      { // case:manual signup
        $signMessage['signupManual'] = 1;
        $signMessage['fbId'] = '';
        $loginMessage['status'] = 1;
        $insertUser = $this->db->insert('tbl_users', $signMessage);
        $loginMessage['userid'] = $this->db->insert_id();
        $insertLogin = $this->db->insert('tbl_login', $loginMessage);
        $QRarray = array(
          'QRCode' => 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=userid=' . $loginMessage['userid']
        );
        $updateQr = $this->db->where('id', $loginMessage['userid']);
        $this->db->update('tbl_users', $QRarray);
        $select11s = $this->db->select('*')->from('tbl_users')->where('id', $loginMessage['userid'])->get()->row();
        return $select11s;
      }
      else
      if ($signupVia == 2)
      { // case:fb signup
        $signMessage['signupFb'] = 1;
        $signMessage['password'] = '';
        $loginMessage['status'] = 1;
        $insertUser = $this->db->insert('tbl_users', $signMessage);
        $loginMessage['userid'] = $this->db->insert_id();
        $insertLogin = $this->db->insert('tbl_login', $loginMessage);
        $QRarray = array(
          'QRCode' => 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=userid=' . $loginMessage['userid']
        );
        $updateQr = $this->db->where('id', $loginMessage['userid']);
        $this->db->update('tbl_users', $QRarray);
        $select11s = $this->db->select('*')->from('tbl_users')->where('id', $loginMessage['userid'])->get()->row();
        return $select11s;
      }
    }
    else
    if (!empty($selectUser) && $signupVia == 2 && !empty($signMessage['fbId']))
    { // case: fb signup after manual
      if ($selectUser->signupFb == 0)
      {
        $this->db->where('email', $signMessage['email']);
        $this->db->update('tbl_users', array(
          'fbId' => $signMessage['fbId'],
          'signupFb' => 1,
          'profilePic' => $signMessage['profilePic']
        ));
        $update = $this->db->where('userId', $selectUser->id);
        $this->db->update('tbl_login', array(
          'status' => 0
        ));
        $loginMessage['status'] = 1;
        $loginMessage['userid'] = $selectUser->id;
        $insertLogin = $this->db->insert('tbl_login', $loginMessage);
        $select101s = $this->db->select('*')->from('tbl_users')->where('email', $signMessage['email'])->get()->row();
        return $select101s;
      }
      else
      {
        return 2;
      }
    }
    else
    {
      return '';
    }
  }

  public

  function forgotpassword($email)
  {
    $select_user = $this->db->select('*')->from('tbl_users')->where('email', $email)->get()->row();
    if (empty($select_user->id))
    {
      return 0;
    }
    else
    {
      $static_key = "afvsdsdjkldfoiuy4uiskahkhsajbjksasdasdgf43gdsddsf";
      $id = $select_user->id . "_" . $static_key;
      $result['b_id'] = base64_encode($id);
      $result['userid'] = $select_user->id;
      $result['fullname'] = $select_user->fullname;
      return $result;
    }
  }

  public

  function updateNewpassword($message)
  {
    $update_pwd = $this->db->where('id', $message['id']);
    $this->db->update("tbl_users", array(
      'password' => md5($message['password'])
    ));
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

  public

  function changepassword($message)
  {
    $select_pwd = $this->db->select('*')->from('tbl_users')->where('id', $message['userId'])->where('password', md5($message['oldPassword']))->get()->row();
    if (!empty($select_pwd))
    {
      $this->db->where('id', $message['userId']);
      $this->db->update('tbl_users', array(
        'password' => md5($message['newPassword'])
      ));
      return 1;
    }
    else
    {
      return 0;
    }
  }

  public

  function login($message)
  {
    if ($message['loginVia'] == 1)
    { // case: login Manual
      $select_user = $this->db->select('*')->from('tbl_users')->where('email', $message['email'])->where('password', md5($message['password']))->get()->row();
      $resp = 2;
    }
    else
    if ($message['loginVia'] == 2)
    { // case: login facebook
      $select_user = $this->db->select('*')->from('tbl_users')->where('email', $message['email'])->where('fbId', $message['fbId'])->get()->row();
      $resp = 3;
    }

    if (empty($select_user))
    {
      return $resp;
    }
    else
    {
      $update = $this->db->where('userId', $select_user->id);
      $this->db->update('tbl_login', array(
        'status' => 0
      ));
      $insiData = array(
        'userId' => $select_user->id,
        'uniqueDeviceId' => $message['uniqueDeviceId'],
        'deviceId' => $message['deviceId'],
        'tokenId' => $message['tokenId'],
        'status' => 1,
      );
      $insert = $this->db->insert("tbl_login", $insiData);
    }

    $selectRes = $this->db->select('*')->from('tbl_users')->where('id', $select_user->id)->get()->row();
    return $selectRes;
  }

  public

  function logout($message)
  {
    $select_user = $this->db->select('*')->from('tbl_login')->where('userid', $message['userId'])->get()->result();
    if (empty($select_user))
    {
      return 0;
    }
    else
    {
      $this->db->where("userid", $message['userId']);
      $this->db->update("tbl_login", array(
        'status' => 0
      ));
      return 1;
    }
  }

  public

  function addBusiness($message)
  {
    $insertBuisness = $this->db->insert("tbl_allBuisness", $message);
    $retId = $this->db->insert_id();
    if ($insertBuisness == 1)
    {
      $selectBusiness = $this->db->select('*')->from('tbl_allBuisness')->where('id', $retId)->get()->row();
      $selectBusiness->distance = "";
      return $selectBusiness;
    }
  }

  public

  function getBusiness($message)
  {
    if (empty($message['latitude']) && empty($message['longitude']) || empty($message['latitude']) || empty($message['longitude']))
    {
      $selectBusiness['Business'] = $this->db->select('*')->from('tbl_allBuisness')->get()->result();
      foreach($selectBusiness['Business'] as $businessAll)
      {
        $ratingsAll = $this->db->select('AVG(rating) as bRating')->from('tbl_businessReviewRatings')->where('businessId', $businessAll->id)->get()->row();
        $businessAll->avgRatings = empty($ratingsAll->bRating) ? "" : $ratingsAll->bRating;
      }

      $selectBusiness['Positions'] = $this->db->select('*')->from('tbl_positions')->get()->result();
      return $selectBusiness;
    }
    else
    if (!empty($message['latitude']) && !empty($message['longitude']) || !empty($message['latitude']) || !empty($message['longitude']))
    {
      $lat = $message['latitude'];
      $long = $message['longitude'];
      $selectBusiness['Business'] = $this->db->select("*, ( 3959 * acos( cos( radians($lat) ) * cos( radians( latitude ) ) * cos( radians(longitude) - radians($long) ) + sin( radians($lat) ) * sin( radians( latitude ) ) ) ) AS distance FROM tbl_allBuisness")->having('distance <= 50')->order_by('distance', 'DESC')->limit(20, 0)->get()->result();
      foreach($selectBusiness['Business'] as $businessAll)
      {
        $ratingsAll = $this->db->select('AVG(rating) as bRating')->from('tbl_businessReviewRatings')->where('businessId', $businessAll->id)->get()->row();
        $businessAll->avgRatings = empty($ratingsAll->bRating) ? "" : $ratingsAll->bRating;
      }

      $selectBusiness['Positions'] = $this->db->select('*')->from('tbl_positions')->get()->result();
      return $selectBusiness;
    }
  }

  public

  function addJob($message)
  {
    $checkJob = $this->db->select('*')->from('tbl_jobs')->where('userId', $message['userId'])->where('businessId', $message['businessId'])->where('active', 1)->get()->row();
    if (empty($checkJob))
    {
      $insertJob = $this->db->insert("tbl_jobs", $message);
      $insiId = $this->db->insert_id();
      if ($message['active'] == 1)
      {
        $checkCurrentJob = $this->db->select('*')->from('tbl_currentJob')->where('userId', $message['userId'])->get()->row();
        if (empty($checkCurrentJob))
        {
          $insertData = array(
            'userId' => $message['userId'],
            'jobId' => $insiId,
            'positionId' => $message['positionId'],
            'date_created' => date('Y-m-d H:i:s')
          );
          $this->db->insert('tbl_currentJob', $insertData);
        }
        else
        {
          $updateData = array(
            'jobId' => $insiId,
            'positionId' => $message['positionId'],
            'date_created' => date('Y-m-d H:i:s')
          );
          $this->db->where('userId', $message['userId']);
          $this->db->update('tbl_currentJob', $updateData);
        }
      }

      return ($insertJob == 1) ? 1 : 0;
    }
    else
    {
      return 2;
    }
  }

  public

  function updateProfile($message, $userId)
  {
    $newMessage = array_filter($message);
    $updateProfile = $this->db->where('id', $userId);
    $this->db->update('tbl_users', $newMessage);

    // return($this->db->affected_rows() == 1)?1:0;

    $select_user = $this->db->select('*')->from('tbl_users')->where('id', $userId)->get()->row();
    return $select_user;
  }

  public

  function userDetails($userId)
  {
    $select_user['details'] = $this->db->select('tbl_users.*,(select count(*) from tbl_jobs where userId = "
                                           ' . $userId . '" and currentAvailability = 1 )as waiterAvailability,(select 
                                           AVG(rating) from tbl_userReviewRatings where reviewedUserId = "' . $userId . '" ) as avgRatings')->from('tbl_users')->where('id', $userId)->get()->row();
    $getPosition = $this->db->select('tbl_currentJob.positionId,
                                            tbl_positions.positionName')->from('tbl_currentJob')->join('tbl_positions', 'tbl_positions.id = tbl_currentJob.positionId')->where('userId', $userId)->get()->row();
    $select_user['details']->currentPosition = (empty($getPosition->positionName)) ? "" : $getPosition->positionName;
    $select_user['details']->avgRatings = (empty($select_user['details']->avgRatings)) ? "" : $select_user['details']->avgRatings;
    $select_user['jobs'] = $this->db->select('tbl_jobs.*,tbl_allBuisness.buisnessName,tbl_allBuisness.buisnessAddress,
                                                   tbl_positions.positionName,(select AVG(rating) from tbl_businessReviewRatings
                                                   where businessId = tbl_allBuisness.id ) as avgRatings')->from('tbl_jobs')->join('tbl_allBuisness', 'tbl_allBuisness.id = tbl_jobs.businessId')->join('tbl_positions', 'tbl_positions.id = tbl_jobs.positionId')->where('userId', $userId)->order_by('tbl_jobs.date_created', desc)->get()->result();
    foreach($select_user['jobs'] as $dataa)
    {
      $dataa->avgRatings = (empty($dataa->avgRatings)) ? "" : $dataa->avgRatings;
    }

    return $select_user;
  }

  public

  function blockUnblock($message, $type)
  {
    $message['date_created'] = date('Y-m-d H:i:s');
    if ($type == 1)
    {
      $select_blockedUser = $this->db->select('*')->from('tbl_block')->where('userId', $message['userId'])->where('blockEmail', $message['blockEmail'])->get()->row();
      if (empty($select_blockedUser))
      {
        $this->db->insert('tbl_block', $message);
        return 2;
      }
      else
      {
        if ($select_blockedUser->blockAction == $message['blockAction'])
        {
          return 3;
        }
        else
        {
          $this->db->where('id', $select_blockedUser->id);
          $this->db->update('tbl_block', array(
            'blockAction' => $message['blockAction']
          ));
        }

        return 4;
      }
    }
    else
    if ($type == 2)
    {
      $select_blockedUser = $this->db->select('*')->from('tbl_block')->where('userId', $message['userId'])->where('blockAction', 1)->get()->result();
      return $select_blockedUser;
    }
  }

  public

  function businessDetails($businessId, $userId)
  {
    $select_business['details'] = $this->db->select('buisnessName,buisnessAddress,latitude,longitude,
                                                              (select AVG(rating) from tbl_businessReviewRatings
                                                          where businessId = "' . $businessId . '" ) as avgRatings')->from('tbl_allBuisness')->where('id', $businessId)->get()->row();
    $select_business['details']->avgRatings = (empty($select_business['details']->avgRatings)) ? "" : $select_business['details']->avgRatings;
    $select_initialBusiness = $this->db->select('*')->from('tbl_jobs')->where('businessId', $businessId)->where('active', 1)->get()->result();
    foreach($select_initialBusiness as $residata)
    {
      $blockCheck = $this->db->select('*')->from('tbl_block')->group_start()->where('userId', $userId)->where('blockedUserId', $residata->userId)->where('blockAction', 1)->group_end()->or_group_start()->where('userId', $residata->userId)->where('blockedUserId', $userId)->where('blockAction', 1)->group_end()->get()->row();
      if (empty($blockCheck))
      {
        $select_business['jobs'][] = $residata;
      }
    }

    // print_r($select_business['jobs']); die;

    foreach($select_business['jobs'] as $allBuisness)
    {
      $userDetail = $this->db->select('tbl_users.*,(select AVG(rating) from tbl_userReviewRatings where 
                                               reviewedUserId = "' . $allBuisness->userId . '" ) as avgRatings,(select 
                                               positionName from tbl_positions where id = "' . $allBuisness->positionId . '")
                                                as position,(select count(*) from tbl_jobs where userId = " ' . $allBuisness->userId . '"
                                                and businessId = "' . $allBuisness->businessId . '" and currentAvailability = 1 )as waiterAvailability')->from('tbl_users')->where('id', $allBuisness->userId)->get()->row();
      $jobDetails = $this->db->select('*')->from('tbl_posts')->where('userId', $allBuisness->userId)->where('jobId', $allBuisness->id)->get()->row();

      //  print_r($this->db->last_query());

      $frndDetail = $this->db->select('*')->from('tbl_favorites')->where('userId', $userId)->where('favouriteUserId', $allBuisness->userId)->where('favouriteAction', 1)->get()->row();
      $getPosition = $this->db->select('tbl_currentJob.positionId,
                                            tbl_positions.positionName')->from('tbl_currentJob')->join('tbl_positions', 'tbl_positions.id = tbl_currentJob.positionId')->where('userId', $allBuisness->userId)->get()->row();
      $allBuisness->currentPosition = (empty($getPosition->positionName)) ? "" : $getPosition->positionName;
      $allBuisness->isFavourite = (empty($frndDetail)) ? 0 : 1;
      $allBuisness->position = $userDetail->position;
      $allBuisness->name = $userDetail->fullname;
      $allBuisness->profilePic = $userDetail->profilePic;
      $allBuisness->email = $userDetail->email;
      $allBuisness->profilePic = $userDetail->profilePic;
      $allBuisness->waiterAvailability = empty($userDetail->waiterAvailability) ? "" : $userDetail->waiterAvailability;
      $allBuisness->post = empty($jobDetails->postData) ? "" : $jobDetails->postData;
      $allBuisness->avgRatings = (empty($userDetail->avgRatings)) ? "" : $userDetail->avgRatings;
    }

    // die;

    return $select_business;
  }

  public

  function addPost($message, $type)
  {
    $postDetail = $this->db->select('*')->from('tbl_posts')->where('jobId', $message['jobId'])->where('userId', $message['userId'])->get()->row();
    if ($type == 1)
    {
      if (empty($postDetail))
      {
        $this->db->insert('tbl_posts', $message);
        return 1;
      }
      else
      {
        $deita = array(
          'postData' => $message['postData'],
          'date_created' => $message['date_created']
        );
        $this->db->where(array(
          'userId' => $message['userId'],
          'jobId' => $message['jobId']
        ));
        $this->db->update('tbl_posts', $deita);

        //   print_r($this->db->last_query()); die;

        return 2;
      }
    }
    else
    if ($type == 2)
    {
      if (empty($postDetail))
      {
        return 0;
      }
      else
      {
        return $postDetail;
      }
    }
  }

  public

  function favouriteUnfavourite($message, $type)
  {
    if ($type == 1)
    {
      $select_favouriteUser = $this->db->select('*')->from('tbl_favorites')->where('userId', $message['userId'])->where('favouriteUserId', $message['favouriteUserId'])->get()->row();
      if (empty($select_favouriteUser))
      {
        $this->db->insert('tbl_favorites', $message);
        return 2;
      }
      else
      {
        if ($select_favouriteUser->favouriteAction == $message['favouriteAction'])
        {
          return 3;
        }
        else
        {
          $this->db->where('id', $select_favouriteUser->id);
          $this->db->update('tbl_favorites', array(
            'favouriteAction' => $message['favouriteAction']
          ));
        }

        return 4;
      }
    }
    else
    if ($type == 2)
    {
      $select_favouriteUser = $this->db->select('tbl_favorites.*,tbl_users.fullname,tbl_users.profilePic,tbl_users.email,(select count(*) from tbl_jobs where userId = tbl_favorites.favouriteUserId and currentAvailability = 1 )as waiterAvailability
                                                  ,(select AVG(rating) from tbl_userReviewRatings where reviewedUserId = tbl_favorites.favouriteUserId ) as avgRatings, (select tbl_positions.positionName 
                                                  from tbl_currentJob join tbl_positions on tbl_positions.id = tbl_currentJob.positionId where tbl_currentJob.userId = tbl_favorites.favouriteUserId ) as currentPosition')->from('tbl_favorites')->join('tbl_users', 'tbl_users.id = tbl_favorites.favouriteUserId')->where('userId', $message['userId'])->where('favouriteAction', 1)->order_by('date_created', desc)->get()->result();

      //  print_r($this->db->last_query()); die;

      foreach($select_favouriteUser as $deta)
      {
        $blockCheck = $this->db->select('*')->from('tbl_block')->group_start()->where('userId', $message['userId'])->where('blockedUserId', $deta->favouriteUserId)->where('blockAction', 1)->group_end()->or_group_start()->where('userId', $deta->favouriteUserId)->where('blockedUserId', $message['userId'])->where('blockAction', 1)->group_end()->get()->row();
        $jobDetails = $this->db->select('*,(select tbl_allBuisness.latitude from tbl_jobs join tbl_allBuisness on tbl_allBuisness.id = tbl_jobs.businessId where tbl_jobs.id = tbl_currentJob.jobId) as myLatitude,(select tbl_allBuisness.longitude from tbl_jobs join tbl_allBuisness on tbl_allBuisness.id = tbl_jobs.businessId where tbl_jobs.id = tbl_currentJob.jobId) as myLongitude,(select tbl_posts.postData from tbl_posts where tbl_posts.jobId = tbl_currentJob.jobId) as postData')->from('tbl_currentJob')->join('tbl_jobs', 'tbl_jobs.id = tbl_currentJob.jobId')->where('tbl_currentJob.userId', $deta->favouriteUserId)->get()->row();

        // print_r($this->db->last_query());
        // print_r($jobDetails);

        if (empty($blockCheck))
        {
          $deta->latitude = (empty($jobDetails->myLatitude)) ? "" : $jobDetails->myLatitude;
          $deta->longitude = (empty($jobDetails->myLongitude)) ? "" : $jobDetails->myLongitude;
          $deta->post = (empty($jobDetails->postData)) ? "" : $jobDetails->postData;
          $deta->currentPosition = (empty($deta->currentPosition)) ? "" : $deta->currentPosition;
          $deta->avgRatings = (empty($deta->avgRatings)) ? "" : $deta->avgRatings;
          $myResult[] = $deta;
        }
      }

      return $myResult;
    }
  }

  public

  function deleteJob($message)
  {
    $this->db->where(array(
      'id' => $message['jobId'],
      'userId' => $message['userId']
    ));
    $this->db->delete('tbl_jobs');
    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  public

  function contactUs($message)
  {
    $this->db->insert('tbl_contactUs', $message);
    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  public

  function notificationWaitrStatus($userId, $type, $status, $jobId)
  {
    if ($type == 1)
    {
      $this->db->where('userId', $userId); // In case of waiter
      $this->db->update('tbl_jobs', array(
        'currentAvailability' => 0
      )); // Turns availability on
      if ($status == 1)
      {
        $this->db->where('id', $jobId); // turn off availabity regarding other active jobs
        $this->db->update('tbl_jobs', array(
          'currentAvailability' => $status
        ));
      }

      return ($this->db->affected_rows() == 1) ? 1 : 0;
    }
    else
    if ($type == 2)
    {
      $this->db->where('id', $userId); // In case of waiter
      $this->db->update('tbl_users', array(
        'notificationsStatus' => $status
      )); // Turns notifications off
      return ($this->db->affected_rows() == 1) ? 1 : 0;
    }
  }

  public

  function jobStatus($message)
  {
    if ($message['active'] == 1)
    {
      $selectJobStatus = $this->db->select('*')->from('tbl_jobs')->where('userId', $message['userId'])->where('businessId', $message['businessId'])->where('active', 1)->get()->result();
      if (empty($selectJobStatus))
      {
        $this->db->where(array(
          'id' => $message['jobId'],
          'businessId' => $message['businessId']
        ));
        $this->db->update('tbl_jobs', array(
          'active' => $message['active'],
          'date_created' => date('Y-m-d H:i:s')
        ));
        $checkCurrentJob = $this->db->select('*')->from('tbl_currentJob')->where('userId', $message['userId'])->get()->row();
        if (empty($checkCurrentJob))
        {
          $insertData = array(
            'userId' => $message['userId'],
            'jobId' => $message['jobId'],
            'positionId' => $message['positionId'],
            'date_created' => date('Y-m-d H:i:s')
          );
          $this->db->insert('tbl_currentJob', $insertData);
        }
        else
        {
          $updateData = array(
            'jobId' => $message['jobId'],
            'positionId' => $message['positionId'],
            'date_created' => date('Y-m-d H:i:s')
          );
          $this->db->where('userId', $message['userId']);
          $this->db->update('tbl_currentJob', $updateData);
        }

        return ($this->db->affected_rows() == 1) ? 1 : 0;
      }
      else
      {
        return 2;
      }
    }
    else
    {
      $this->db->delete('tbl_currentJob', array(
        'jobId' => $id
      ));
      $this->db->where('id', $message['jobId']);
      $this->db->update('tbl_jobs', array(
        'active' => $message['active']
      ));
      return ($this->db->affected_rows() == 1) ? 1 : 0;
    }
  }

  public

  function addBuisnessRatingReviews($message)
  {
    $this->db->insert('tbl_businessReviewRatings', $message);
    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  public function androidPush($pushData=null)
  {
    
    $action = $pushData['action'];
    $mytime = date("Y-m-d H:i:s");
    $api_key = "AIzaSyDMf-Xs8VvkDTO5IKBaabiB6XmwQDyzCpg";
    $fcm_url = 'https://fcm.googleapis.com/fcm/send';
    $fields = array(
      'registration_ids' => array(
        $pushData['getID']
      ) ,
      'data' => array(
        "message" => urldecode($pushData['message1']) ,
        "action" => $pushData['action'],
        'fromId' => $pushData['userId'],
        'fromName' => $pushData['get_query']->fullname,
        'fromPic' => $pushData['get_query']->profilePic,
        "time" => $mytime
      ) ,
    );
    $headers = array(
      'Authorization: key=' . $api_key,
      'Content-Type: application/json'
    );
    $curl_handle = curl_init();

    // set CURL options

    curl_setopt($curl_handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($curl_handle, CURLOPT_URL, $fcm_url);
    curl_setopt($curl_handle, CURLOPT_POST, true);
    curl_setopt($curl_handle, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl_handle, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl_handle, CURLOPT_POSTFIELDS, json_encode($fields));
    $response = curl_exec($curl_handle);
    curl_close($curl_handle);
  }

  public function iosPush($pushData=null)
  {

    $deviceToken = $pushData['getID'];
    $passphrase = '';
    $ctx = stream_context_create();
    stream_context_set_option($ctx, 'ssl', 'local_cert', './certs/WaiterRaterDevelopment.pem');
    stream_context_set_option($ctx, 'ssl', 'passphrase', $passphrase);

    // Open a connection to the APNS server

    $fp = stream_socket_client('ssl://gateway.sandbox.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT, $ctx);
    if (!$fp) exit("Failed to connect: $err $errstr" . PHP_EOL);
    $body['aps'] = array(
      'action' => $pushData['action'],
      'fromId' => $pushData['get_query']->id,
      'fromName' => $pushData['get_query']->fullname,
      'message' => urldecode($pushData['message1']) ,
      'alert' => $pushData['message1'],
      'sound' => 'default'
    );

    // Encode the payload as JSON

    $payload = json_encode($body);

    // Build the binary notification

    $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;

    // Send it to the server

    $result = fwrite($fp, $msg, strlen($msg)); //echo "<pre>"; print_r($result);die;
    fclose($fp);
  }

  public

  function addUserReviewRatings($message)
  {
    $get_query = $this->db->select('id,fullname,profilePic')->from('tbl_users')->where('id', $message['userId'])->get()->row();
    $rowsdata = $this->db->select('*')->from('tbl_login')->where('userId', $message['reviewedUserId'])->where('status', 1)->order_by('id', 'desc')->get()->result();

    $toUser = $this->db->select('notificationsStatus')->from('tbl_users')->where('id', $message['reviewedUserId'])->get()->row();

    $pushData['userId'] = $message['userId'];
    $pushData['get_query'] = $get_query;
    // print_r($toUser);die;
    if ($toUser->notificationsStatus==1) {
      foreach($rowsdata as $each)
      {
        $pushData['getID'] = $each->tokenId;
        $pushData['message1'] = $get_query->fullname . " has posted a review";
        $pushData['action'] = "userReviews";
        if ($each->deviceId == 0)
        {
          $this->androidPush($pushData);
        }
        elseif ($each->deviceId == 1)
        {
          $this->iosPush($pushData);
        }
      }
    }

    $this->db->insert('tbl_userReviewRatings', $message);
    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  public

  function getUserReviewRatings($userId, $type)
  {
    $resi1 = array();
    $resi2 = array();
    if ($type == 1)
    {
      $myReviews = $this->db->select('tbl_userReviewRatings.*,tbl_users.fullname,tbl_users.email,tbl_users.profilePic')->from('tbl_userReviewRatings')->join('tbl_users', 'tbl_users.id = tbl_userReviewRatings.userId')->where('reviewedUserId', $userId)->order_by('date_created', desc)->get()->result();
      foreach($myReviews as $reviewsData)
      {
        $blockCheck = $this->db->select('*')->from('tbl_block')->group_start()->where('userId', $userId)->where('blockedUserId', $reviewsData->userId)->where('blockAction', 1)->group_end()->or_group_start()->where('userId', $reviewsData->userId)->where('blockedUserId', $userId)->where('blockAction', 1)->group_end()->get()->row();
        if (empty($blockCheck))
        {
          $resi1[] = $reviewsData;
        }
      }

      return $resi1;
    }
    else
    if ($type == 2)
    {
      $givenReviews = $this->db->select('tbl_userReviewRatings.*,tbl_users.fullname,tbl_users.email,
                                             tbl_users.profilePic,(select count(*) from tbl_jobs where userId = "
                                           ' . $userId . '" and currentAvailability = 1 )as waiterAvailability')->from('tbl_userReviewRatings')->join('tbl_users', 'tbl_users.id = tbl_userReviewRatings.reviewedUserId')->where('userId', $userId)->order_by('date_created', desc)->get()->result();
      foreach($givenReviews as $reviewsData)
      {
        $blockCheck = $this->db->select('*')->from('tbl_block')->group_start()->where('userId', $userId)->where('blockedUserId', $reviewsData->reviewedUserId)->where('blockAction', 1)->group_end()->or_group_start()->where('userId', $reviewsData->reviewedUserId)->where('blockedUserId', $userId)->where('blockAction', 1)->group_end()->get()->row();
        if (empty($blockCheck))
        {
          $resi2[] = $reviewsData;
        }
      }

      return $resi2;
    }
  }

  public

  function waitrPostReviews($waitrId, $userId)
  {
    $select_User['details'] = $this->db->select('fullname,profilePic,(select count(*) from tbl_jobs where userId = "
                                           ' . $waitrId . '" and currentAvailability = 1 )as waiterAvailability,(select AVG(rating)
                                                    from tbl_userReviewRatings where userId = "' . $waitrId . '" ) as avgRatings')->from('tbl_users')->where('id', $waitrId)->get()->row();
    $getPosition = $this->db->select('tbl_currentJob.positionId,
                                            tbl_positions.positionName')->from('tbl_currentJob')->join('tbl_positions', 'tbl_positions.id = tbl_currentJob.positionId')->where('userId', $userId)->get()->row();
    $frndDetail = $this->db->select('*')->from('tbl_favorites')->where('userId', $userId)->where('favouriteUserId', $waitrId)->where('favouriteAction', 1)->get()->row();
    $select_User['details']->isFavourite = (empty($frndDetail)) ? 0 : 1;
    $select_User['details']->currentPosition = (empty($getPosition->positionName)) ? "" : $getPosition->positionName;
    $selectCurrentPost = $this->db->select('tbl_jobs.*,tbl_posts.postData')->from('tbl_jobs')->join('tbl_posts', 'tbl_posts.jobId = tbl_jobs.id', left)->where('tbl_jobs.userId', $waitrId)->where('tbl_jobs.active', 1)->order_by('tbl_jobs.date_created', desc)->limit('1')->get()->row();
    $select_User['details']->latestPost = (empty($selectCurrentPost->postData)) ? "" : $selectCurrentPost->postData;
    $select_User['posts'] = $this->db->select('*')->from('tbl_posts')->where('userId', $waitrId)->get()->result();
    $select_User['reviews'] = $this->db->select('tbl_userReviewRatings.*,tbl_users.fullname,tbl_users.profilePic')->from('tbl_userReviewRatings')->join('tbl_users', 'tbl_users.id = tbl_userReviewRatings.userId')->where('reviewedUserId', $waitrId)->where('reviewStatus', 0)->get()->result();
    return $select_User;
  }

  public

  function getBusinessRatingsReview($businessId, $userId)
  {
    $finalData = array();
    $businessReviews = $this->db->select('tbl_businessReviewRatings.*,tbl_users.fullname,tbl_users
                                               .email,tbl_users.profilePic,(select count(*) from tbl_jobs where userId = tbl_users.id
                                                and currentAvailability = 1 )as waiterAvailability')->from('tbl_businessReviewRatings')->join('tbl_users', 'tbl_users.id = tbl_businessReviewRatings.userId')->where('tbl_businessReviewRatings.businessId', $businessId)->order_by('date_created', desc)->get()->result();

    // print_r($businessReviews); die;

    foreach($businessReviews as $value)
    {
      $blockCheck = $this->db->select('*')->from('tbl_block')->group_start()->where('userId', $userId)->where('blockedUserId', $value->userId)->where('blockAction', 1)->group_end()->or_group_start()->where('userId', $value->userId)->where('blockedUserId', $userId)->where('blockAction', 1)->group_end()->get()->row();
      if (empty($blockCheck))
      {
        $finalData[] = $value;
      }
    }

    return $finalData;
  }

  public

  function blockReviews($reviewId, $reviewStatus)
  {
    $this->db->where('id', $reviewId);
    $this->db->update('tbl_userReviewRatings', array(
      'reviewStatus' => $reviewStatus
    ));
    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  /*.... chat module start ....*/
  public

  function chat($message)
  {
    $get_query = $this->db->select('fullname,profilePic,email')->from('tbl_users')->where('id', $message['fromId'])->get()->row();
    $rowsdata = $this->db->select('*')->from('tbl_login')->where('userId', $message['toId'])->where('status', 1)->order_by('id', 'desc')->get()->result();

    $toUser = $this->db->select('notificationsStatus')->from('tbl_users')->where('id', $message['toId'])->get()->row();
    if ($toUser->notificationsStatus==0) {
      foreach($rowsdata as $each)
      {
        $getID = $each->tokenId;
        $message1 = $message['message'];
        if ($each->deviceId == 0)
        {
          $action = "chatting";
          $mytime = date("Y-m-d H:i:s");
          $api_key = "AIzaSyDMf-Xs8VvkDTO5IKBaabiB6XmwQDyzCpg";
          $fcm_url = 'https://fcm.googleapis.com/fcm/send';
          $fields = array(
            'registration_ids' => array(
              $getID
            ) ,
            'data' => array(
              "message" => urldecode($message1) ,
              "action" => $action,
              'fromId' => $message['fromId'],
              'fromName' => $get_query->fullname,
              'fromPic' => $get_query->profilePic,
              'email' => $get_query->email,
              "time" => $mytime,
              'grpId' => "",
              "chatType" => 1
            ) ,
          );
          $headers = array(
            'Authorization: key=' . $api_key,
            'Content-Type: application/json'
          );
          $curl_handle = curl_init();

          // set CURL options

          curl_setopt($curl_handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
          curl_setopt($curl_handle, CURLOPT_URL, $fcm_url);
          curl_setopt($curl_handle, CURLOPT_POST, true);
          curl_setopt($curl_handle, CURLOPT_HTTPHEADER, $headers);
          curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($curl_handle, CURLOPT_SSL_VERIFYPEER, false);
          curl_setopt($curl_handle, CURLOPT_POSTFIELDS, json_encode($fields));
          $response = curl_exec($curl_handle);
          curl_close($curl_handle);
        }
        elseif ($each->deviceId == 1)
        {
          $deviceToken = $getID;
          $passphrase = '';
          $ctx = stream_context_create();
          stream_context_set_option($ctx, 'ssl', 'local_cert', './certs/WaiterRaterDevelopment.pem');
          stream_context_set_option($ctx, 'ssl', 'passphrase', $passphrase);

          // Open a connection to the APNS server

          $fp = stream_socket_client('ssl://gateway.sandbox.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT, $ctx);
          if (!$fp) exit("Failed to connect: $err $errstr" . PHP_EOL);
          $body['aps'] = array(
            'action' => "chatting",
            'fromId' => $message['fromId'],
            'fromName' => $get_query->fullname,
            'fromImage' => $get_query->profilePic,
            'alert' => urldecode($message1) ,
            'sound' => 'default',
            'grpId' => "",
            "chatType" => 1
          );

          // Encode the payload as JSON

          $payload = json_encode($body);

          // Build the binary notification

          $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;

          // Send it to the server

          $result = fwrite($fp, $msg, strlen($msg)); //echo "<pre>"; print_r($result);die;
          fclose($fp);
        }
      }
    }

    $currenttym = date("Y-m-d H:i:s");
    $data = array(
      'fromId' => $message['fromId'],
      'toId' => $message['toId'],
      'message' => $message['message'],
      'chatType' => 1,
      'date_created' => $currenttym
    );
    $success = $this->db->insert('tbl_chat', $data);
    return $data;
  }

  public

  function inbox($userId)
  {
    $myQuery = $this->db->query("SELECT fromId as chat_uid FROM tbl_chat WHERE fromId = '" . $userId . "'or toId = '" . $userId . "' and chatType = 1  UNION SELECT toId as chat_uid FROM tbl_chat WHERE fromId = '" . $userId . "' or toId = '" . $userId . "' and chatType = 1");
    $my_res = $myQuery->result_array();

    // print_r($my_res);

    foreach($my_res as $re)
    {
      if ($re['chat_uid'] != $userId)
      {
        $check_query = $this->db->select('*')->from('tbl_chatDeleted')->where('fromId', $userId)->where('toId', $re['chat_uid'])->order_by('id', desc)->limit('1')->get()->row();
        $my_res1 = $this->db->select('*')->from('tbl_users')->where('id', $re['chat_uid'])->get()->row();
        if (!empty($check_query))
        {
          $myQuery2 = $this->db->query("SELECT * from tbl_chat where id > " . $check_query->lastId . " and ((fromId='" . $re['chat_uid'] . "' and toId = '" . $userid . "' and chatType = 1) or (toId = '" . $re['chat_uid'] . "' and fromId = '" . $userid . "' and chatType = 1 ))  order by id desc limit 1");
        }
        else
        {
          $myQuery2 = $this->db->query("SELECT * from tbl_chat where (fromId='" . $re['chat_uid'] . "' and toId = '" . $userId . "' and chatType = 1) or (toId = '" . $re['chat_uid'] . "' and fromId = '" . $userId . "' and chatType = 1 )order by id desc limit 1");
        }

        $my_res2 = $myQuery2->row();
        $count_query = $this->db->query("select count(*) as mycount from tbl_chat where (fromId='" . $re['chat_uid'] . "' and toId = '" . $userId . "') and chatType = 1 and message_status = 0");
        $count_row = $count_query->row();
        $m_id = (!empty($my_res2->id)) ? $my_res2->id : '';
        $mymessage = (!empty($my_res2->message)) ? $my_res2->message : '';
        $mydate = (!empty($my_res2->date_created)) ? $my_res2->date_created : '';
        if (!empty($my_res2) && empty($blockCheck) && !empty($my_res1))
        {
          $respon[] = array(
            'id' => $re['chat_uid'],
            'name' => $my_res1->fullname,
            'profile_pic' => $my_res1->profilePic,
            'email' => $my_res1->email,
            'message' => $mymessage,
            'messageId' => $m_id,
            'chatType' => 1,
            'grpName' => "",
            'count' => $count_row->mycount,
            'grpId' => "",
            'date_created' => $mydate
          );
        }
      }
    }

    /*group module*/
    $detaa = array();
    $selectGrp = $this->db->select('grpId')->from('tbl_grpUsers')->where('userId', $userId)->get()->result();
    foreach($selectGrp as $grpData)
    {
      $selectGrpChat = $this->db->select('tbl_chat.fromId as id,tbl_users.fullname as name,tbl_users.profilePic,tbl_users.email,tbl_chat.message,tbl_chat.id as messageId,tbl_chat.chatType,tbl_groups.grpName,(select count(*) from tbl_allgrpCount where (grpId="' . $grpData->grpId . '" and userId = "' . $userId . '") and status = 0) as count ,tbl_chat.grpId,tbl_chat.date_created')->from('tbl_chat')->join('tbl_groups', 'tbl_groups.id = tbl_chat.grpId')->join('tbl_users', 'tbl_users.id = tbl_chat.fromId')->where('grpId', $grpData->grpId)->where('chatType', 2)->order_by('tbl_chat.id', desc)->limit(1)->get()->row();

      // print_r($this->db->last_query()); die;

      if (!empty($selectGrpChat))
      {
        $selectGrpChat->chatType = 2;
        $detaa[] = $selectGrpChat;
      }
    }

    if (empty($respon))
    {
      $respon = array();
    }

    $mainRes = array_merge($respon, $detaa);
    return $mainRes;
  }

  public

  function myChat($data)
  {

    // print_r($data); die;

    if ($data['type'] == 1)
    {
      $query = $this->db->select('*')->from('tbl_chat')->group_start()->where('fromId', $data['fromId'])->where('toId', $data['toId'])->where('chatType', 1)->group_end()->or_group_start()->where('fromId', $data['toId'])->where('toId', $data['fromId'])->where('chatType', 1)->group_end()->order_by('id', 'asc')->get()->result();
      return $query;
    }
    else
    if ($data['type'] == 2)
    {
      $secQuery = $this->db->select('tbl_chat.*,tbl_users.fullname')->from('tbl_chat')->join('tbl_users', 'tbl_users.id = tbl_chat.fromId')->where('grpId', $data['grpId'])->where('chatType', 2)->order_by('id', 'asc')->get()->result();
      return $secQuery;
    }
  }

  public

  function deleteChat($message)
  {
    $chat_delete = $this->db->insert('tbl_chatDeleted', $message);
    return ($chat_delete == 1) ? 1 : 0;
  }

  public

  function readMessage($message)
  {
    if ($message['type'] == 1)
    {
      $this->db->where(array(
        'toId' => $message['fromId'],
        'fromId' => $message['toId']
      ));
      $update_query = $this->db->update('tbl_chat', array(
        'message_status' => 1
      ));
      return ($this->db->affected_rows() == 1) ? 1 : 0;
    }
    else
    if ($message['type'] == 2)
    {
      $this->db->where(array(
        'userId' => $message['userId'],
        'grpId' => $message['grpId']
      ));
      $update_query1 = $this->db->update('tbl_allgrpCount', array(
        'status' => 1
      ));
      return ($this->db->affected_rows() == 1) ? 1 : 0;
    }
  }

  public

  function createChatGrp($initialId, $grpName)
  {
    $userId = (explode(',', $initialId));
    $insertData = array(
      'grpName' => $grpName,
      'date_created' => date('Y-m-d H:i:s')
    );
    $this->db->insert('tbl_groups', $insertData);
    $grpId = $this->db->insert_id();
    foreach($userId as $valueId)
    {
      $insertData1 = array(
        'grpId' => $grpId,
        'userId' => $valueId,
        'date_created' => date('Y-m-d H:i:s')
      );
      $this->db->insert('tbl_grpUsers', $insertData1);
      $insertGrp = array(
        'fromId' => $valueId,
        'message' => "",
        'chatType' => 2,
        'grpId' => $grpId,
        'date_created' => date('Y-m-d H:i:s')
      );
      $this->db->insert('tbl_chat', $insertGrp);
    }

    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  public

  function grpChat($grpId, $fromId, $message)
  {
    $get_query = $this->db->select('fullname,profilePic,email')->from('tbl_users')->where('id', $fromId)->get()->row();
    $getGroupName = $this->db->select('grpName')->from('tbl_groups')->where('id', $grpId)->get()->row();
    $selectUserGrp = $this->db->select('userId')->from('tbl_grpUsers')->where('grpId', $grpId)->get()->result();
    foreach($selectUserGrp as $UserGrp)
    {
      if ($UserGrp->userId != $fromId)
      {
        $rowsdata = $this->db->select('*')->from('tbl_login')->where('userId', $UserGrp->userId)->where('status', 1)->order_by('id', 'desc')->get()->result();

        $toUser = $this->db->select('notificationsStatus')->from('tbl_users')->where('id', $UserGrp->userId)->get()->row();
        if ($toUser->notificationsStatus==1) {
          foreach($rowsdata as $each)
          {
            $getID = $each->tokenId;
            $message1 = $message;
            if ($each->deviceId == 0)
            {
              $action = "chatting";
              $mytime = date("Y-m-d H:i:s");
              $api_key = "AIzaSyDMf-Xs8VvkDTO5IKBaabiB6XmwQDyzCpg";
              $fcm_url = 'https://fcm.googleapis.com/fcm/send';
              $fields = array(
                'registration_ids' => array(
                  $getID
                ) ,
                'data' => array(
                  "message" => urldecode($message1) ,
                  "action" => $action,
                  'fromId' => $fromId,
                  'fromName' => $get_query->fullname,
                  'fromPic' => $get_query->profilePic,
                  'email' => $get_query->email,
                  "time" => $mytime,
                  'grpId' => $grpId,
                  'grpName' => $getGroupName->grpName,
                  "chatType" => 2
                ) ,
              );
              $headers = array(
                'Authorization: key=' . $api_key,
                'Content-Type: application/json'
              );
              $curl_handle = curl_init();

              // set CURL options

              curl_setopt($curl_handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
              curl_setopt($curl_handle, CURLOPT_URL, $fcm_url);
              curl_setopt($curl_handle, CURLOPT_POST, true);
              curl_setopt($curl_handle, CURLOPT_HTTPHEADER, $headers);
              curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, true);
              curl_setopt($curl_handle, CURLOPT_SSL_VERIFYPEER, false);
              curl_setopt($curl_handle, CURLOPT_POSTFIELDS, json_encode($fields));
              $response = curl_exec($curl_handle);
              curl_close($curl_handle);
            }
            elseif ($each->deviceId == 1)
            {
              $deviceToken = $getID;
              $passphrase = '';
              $ctx = stream_context_create();
              stream_context_set_option($ctx, 'ssl', 'local_cert', './certs/WaiterRaterDevelopment.pem');
              stream_context_set_option($ctx, 'ssl', 'passphrase', $passphrase);

              // Open a connection to the APNS server

              $fp = stream_socket_client('ssl://gateway.sandbox.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT, $ctx);
              if (!$fp) exit("Failed to connect: $err $errstr" . PHP_EOL);
              $body['aps'] = array(
                'action' => "chatting",
                'fromId' => $fromId,
                'fromName' => $get_query->fullname,
                'fromImage' => $get_query->profilePic,
                'alert' => urldecode($message1) ,
                'sound' => 'default',
                'grpId' => $grpId,
                'grpName' => $getGroupName->grpName,
                "chatType" => 2
              );

              // Encode the payload as JSON

              $payload = json_encode($body);

              // Build the binary notification

              $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;

              // Send it to the server

              $result = fwrite($fp, $msg, strlen($msg)); //echo "<pre>"; print_r($result);die;
              fclose($fp);
            }
          }

        }
      }
    }

    $insertGrp = array(
      'fromId' => $fromId,
      'message' => $message,
      'chatType' => 2,
      'grpId' => $grpId,
      'date_created' => date('Y-m-d H:i:s')
    );

    // print_r($insertGrp); die;

    $this->db->insert('tbl_chat', $insertGrp);

    //  print_r($this->db->last_query()); die;

    $msgId = $this->db->insert_id();
    foreach($selectUserGrp as $value)
    {
      $inCount = array(
        'fromId' => $fromId,
        'msgId' => $msgId,
        'grpId' => $grpId,
        'userId' => $value->userId,
        'date_created' => date('Y-m-d H:i:s')
      );
      $this->db->insert('tbl_allgrpCount', $inCount);
    }

    return $insertGrp;
  }

  /*.... chat module close ....*/
  public

  function deletePosts()
  {
    $dtime = date('Y-m-d H:i:s');
    $whereC = "date_created < DATE_SUB( '" . $dtime . "', INTERVAL 4 HOUR )";
    $this->db->where($whereC);
    $this->db->delete('tbl_posts');
    return ($this->db->affected_rows() == 1) ? 1 : 0;
  }

  /*inbox backup*/
  public

  function inbox_old($userId)
  {

    //  print_r($message['user_Id']); die;

    $myQuery = $this->db->query("SELECT fromId as chat_uid FROM tbl_chat WHERE fromId = '" . $userId . "'or toId = '" . $userId . "' UNION SELECT toId as chat_uid FROM tbl_chat WHERE fromId = '" . $userId . "' or toId = '" . $userId . "'");
    $my_res = $myQuery->result_array();
    foreach($my_res as $re)
    {
      $check_query = $this->db->select('*')->from('tbl_chatDeleted')->where('fromId', $userId)->where('toId', $re['chat_uid'])->order_by('id', desc)->limit('1')->get()->row();
      if ($re['chat_uid'] != $userId)
      {
        $my_res1 = $this->db->select('*')->from('tbl_users')->where('id', $re['chat_uid'])->get()->row();
        if (!empty($check_query))
        {
          $myQuery2 = $this->db->query("SELECT * from tbl_chat where id > " . $check_query->lastId . " and ((fromId='" . $re['chat_uid'] . "' and toId = '" . $userid . "') or (toId = '" . $re['chat_uid'] . "' and fromId = '" . $userid . "'))  order by id desc limit 1");
        }
        else
        {
          $myQuery2 = $this->db->query("SELECT * from tbl_chat where (fromId='" . $re['chat_uid'] . "' and toId = '" . $userId . "') or (toId = '" . $re['chat_uid'] . "' and fromId = '" . $userId . "')order by id desc limit 1");
        }

        $my_res2 = $myQuery2->result_array();
        $blockCheck = $this->db->select('*')->from('tbl_block')->group_start()->where('userId', $userId)->where('blockedUserId', $re['chat_uid'])->where('blockAction', 1)->group_end()->or_group_start()->where('userId', $re['chat_uid'])->where('blockedUserId', $userId)->where('blockAction', 1)->group_end()->get()->row();
      }

      $count_query = $this->db->query("select count(*) as mycount from tbl_chat where (fromId='" . $re['chat_uid'] . "' and toId = '" . $userId . "') and message_status = 0");
      $count_row = $count_query->row();
      $m_id = (!empty($my_res2[0]['id'])) ? $my_res2[0]['id'] : '';
      $mymessage = (!empty($my_res2[0]['message'])) ? $my_res2[0]['message'] : '';
      $mydate = (!empty($my_res2[0]['date_created'])) ? $my_res2[0]['date_created'] : '';
      if (!empty($my_res2) && empty($blockCheck) && !empty($my_res1))
      {
        $respon[] = array(
          'id' => $re['chat_uid'],
          'name' => $my_res1->fullname,
          'profile_pic' => $my_res1->profilePic,
          'email' => $my_res1->email,
          'message' => $mymessage,
          'messageId' => $m_id,
          'count' => $count_row->mycount,
          'date_created' => $mydate
        );
      }
    }

    return $respon;
  }







  function get_distance_between_points($latitude1, $longitude1, $latitude2, $longitude2) {
    $theta = $longitude1 - $longitude2;
    //print_r($theta);
    $miles = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta)));
    $miles = acos($miles);
    $miles = rad2deg($miles);
    $miles = $miles * 60 * 1.1515;
    $kilometers = $miles * 1.609344;
    print_r($kilometers); die;
    return $kilometers;

  }

  /*inbox backup done*/
}

?>
