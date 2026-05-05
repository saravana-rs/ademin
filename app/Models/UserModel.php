<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_userid($type,$id)
    {
    	$query 	= $this->db->table('user');
		$query->select('user_id');
		if($id !='') $query->where('user_id',$id);
		$query->orderBy('user_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

    public function get_user_list($type,$querydata=[],$requestdata=[])
	{
		// $db 	= \config\Database::connect();
		$query 	= $this->db->table('user u');
		$select = [];
		if(in_array('user', $querydata)){
			$data		= 	['u.*'];							
			$select[] 	= 	implode(',', $data);
		}
		if(in_array('contact', $querydata)){
			$data		= 	['c.*'];							
			$select[] 	= 	implode(',', $data);
			$query->join('Contact c', 'u.staff_name = c.contact_id', 'left');
		}
		$query->select(implode(',', $select));	
		// $query->where('status','1');
		
		if(isset($requestdata['id'])) 				$query->where('u.user_id', $requestdata['id']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='user'){
				$column = ['','u.user_id','u.username','u.logged_in','u.status'];
				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}	
		// $query->orderBy('position');
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			if(isset($requestdata['page'])){
				$page = $requestdata['page'];				
				$searchTerms = explode(' ', $searchvalue);			
				$query->groupStart();
					if($page=='user'){					
						foreach ($searchTerms as $term) {
							$query->groupStart() 
					              ->like('u.user_id', $term)
					              ->orLike('u.username', $term)
					              ->groupEnd();
					    }
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('u.user_id', 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query = $query->get();
			
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();				
		}
		return $result;	
	}

	public function action($data)
	{	
		$id  	= $this->get_userid('count',$data['id']);
		// print_r($id);exit();
		if(isset($data['staff_name'])) 			$request['staff_name'] 			= $data['staff_name'];	
		if(isset($data['username'])) 			$request['username'] 			= $data['username'];	
		if(isset($data['password'])) 			$request['password'] 			= $data['password'];	
		if(isset($data['status'])) 				$request['status'] 				= $data['status'];	
		if(isset($data['language'])) 			$request['language'] 			= $data['language'];
		if ($id > '0') {
			$result = $this->db->table('user')->update($request,['user_id' =>$data['id']]);
		}else{
			$request['user_id'] = $data['id'];
			$result = $this->db->table('user')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}
}