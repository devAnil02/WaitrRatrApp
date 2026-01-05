<?php
class Admin_model extends CI_Model {

	function login($email, $password){
		$this ->db-> select('id, email');
		$this ->db-> from('tbl_users');
		$this ->db-> where('email', $email);
		$this->db->where('password', md5($password));
        $this->db->where('UserType', 1);
		$this ->db-> limit(1);
		$query = $this -> db -> get();
		if($query -> num_rows() == 1){
			return $query->result();
		} else {
			return false;
		}
	}

	/* Dashboard */
	function dashboard_details(){
		$select_user = $this->db->get_where('tbl_users');
		$get_user= $select_user->result();

	}
	

	
	/* Users */
	function users_list(){
		$query = $this->db->get_where('tbl_users',array('userType!='=>1));
		//print_r($this->db->last_query()); die;	
		$resi = $query->result();
		
			return $resi;
	}





	    function WaiterList() {
    	$query = $this->db->get_where('tbl_users',array('userType =' =>2));	
    	
		$resu = $query->result();	    
		
			return $resu;
    }	
    
   
   	    function RaterList() {
    	$query = $this->db->get_where('tbl_users',array('userType ='=>3));	
 
		$ress = $query->result();
		
			return $ress;
    }	



	    
	    function AllBusiness() {
	   $selectBuisness = $this->db->get('tbl_allBuisness');
		$getBuisness = $selectBuisness->result();
		return $getBuisness;

    }

        function businessDelete($id) {

		$this->db->where('id', $id);
		$this->db->delete('tbl_allBuisness'); 

	}


        function alljobs() {

        $postData = $this->db->select('tbl_jobs.*,tbl_positions.positionName,tbl_users.fullname,
        	                        tbl_allBuisness.buisnessName,tbl_allBuisness.buisnessAddress')
					         ->from('tbl_jobs')
					         ->join('tbl_users','tbl_users.id = tbl_jobs.userId')
					         ->join('tbl_positions','tbl_positions.id = tbl_jobs.positionId')
					         ->join('tbl_allBuisness','tbl_allBuisness.id = tbl_jobs.businessId')
					         ->get()->result();
       
		return $postData;
	}
	   function jobListDelete($id)	{
	

        $this->db->where('id', $id);
		$this->db->delete('tbl_jobs'); 

	}


	   function allpositions()	{
	

		$selectPosition = $this->db->get_where('tbl_positions');
		$getPositions= $selectPosition->result();
		return $getPositions;
	}

	function positionDelete($id) {

        $this->db->where('id', $id);
		$this->db->delete('tbl_positions'); 

	}


    function addPosition($positionName){
	   $this->db->insert('tbl_positions',array('positionName'=>$positionName));
     }




	function Changepassword($attribute){

		//print_r($attribute);
		$data = array(
			'password' => md5($attribute['password'])
			);
		$this->db->where('id', $attribute['id']);

		$query = $this->db->update('tbl_users', $data); 
		if($query){
			$this->session->set_flashdata('msg', 'Password Updated Successfully');  
			redirect("Updatepassword/Updatepassword");			
		} else {
			$this->session->set_flashdata('msg', 'Error in Updating Password');  
			redirect("Updatepassword/Updatepassword");
		}
	}

	function checkpassword($id, $password){
		$this -> db -> select('email');
		$this -> db -> from('tbl_users');
		$this -> db -> where('id', $id);
		$this -> db -> where('password', md5($password));
		$this -> db -> limit(1);
		$query = $this -> db -> get();
		if($query -> num_rows() == 1){
			return $query->result();
		} else {
			return false;
		}
	}

     function userDelete($id){

	 $this->db->where('id', $id);
     $this->db->delete('tbl_users');

     $this->db->where('userId', $id);
     $this->db->delete('tbl_businessReviewRatings');

     $this->db->where('userId', $id);
     $this->db->delete('tbl_userReviewRatings');

     $this->db->where('reviewedUserId', $id);
     $this->db->delete('tbl_userReviewRatings');

     $this->db->where('userId', $id);
     $this->db->delete('tbl_posts');

     $this->db->where('userId', $id);
     $this->db->delete('tbl_jobs');

	}


	 	function singleUser_info($id)
	{
	
		$this->db->select('*');
		$this->db->from('tbl_users');
		$this->db->where('id', $id); 
		$query = $this->db->get();
		return $query->row();

	}

}

?>