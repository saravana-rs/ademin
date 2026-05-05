<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_contactid($type,$id)
    {
    	$query 	= $this->db->table('Contact');
		$query->select('contact_id');
		if($id !='') $query->where('contact_id',$id);
		$query->orderBy('contact_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

    public function get_contact_list($type,$querydata=[],$requestdata=[])
	{
		$db 	= \config\Database::connect();
		$select = [];
		if(in_array('contact', $querydata)){
			$data		= 	['c.*'];							
			$select[] 	= 	implode(',', $data);
		}
		$query 	= $this->db->table('Contact c');
		$query->select(implode(',', $select));	
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
		$query->join('Contacttype ct', 'FIND_IN_SET(ct.contacttype_id, c.type )', 'left');
		$query->groupBy('c.contact_id');
		}
		$query->where('c.status','1');

		if(isset($requestdata['id'])) 				$query->where('c.contact_id', $requestdata['id']);
		if(isset($requestdata['sync'])) 			$query->where('c.sync', $requestdata['sync']);
		
		
		if (isset($requestdata['type'])) {
			if (is_array($requestdata['type'])) {
					$query->whereIn('c.type', $requestdata['type']);
			} else {
					$query->where('c.type', $requestdata['type']);
			}
		}


		// if (isset($requestdata['contact_asc'])) {
		// }



		if (isset($requestdata['roles']) && is_array($requestdata['roles'])) {
			$query->distinct();
			$query->groupStart(); 
			$roles = array_map('intval', $requestdata['roles']); 
			foreach ($roles as $role) {
					$query->orWhere("FIND_IN_SET('$role', c.type) >", 0);
			}
			$query->groupEnd(); 
			
	  }
	


		
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='contact'){
				$column = ['','c.contact_id','c.type','c.name','c.first_name','c.surname','c.street','c.zipcode','c.location','c.telnumber','c.email'];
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
					if($page=='contact'){					
						foreach ($searchTerms as $term) {
							$query->groupStart() 
					              ->like('c.contact_id', $term)
					              ->orLike('c.name', $term)
					              ->orLike('c.first_name', $term)
					              ->orLike('c.surname', $term)
					              ->orLike('c.street', $term)
					              ->orLike('c.zipcode', $term)
					              ->orLike('c.location', $term)
					              ->orLike('ct.name', $term)
					              ->orLike('c.telnumber', $term)
					              ->orLike('c.email', $term)
					              ->orLike('c.notes', $term)
					              ->groupEnd();
					    }
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('c.contact_id', 'DESC');
	


		// echo $query->getCompiledSelect(); // This will show the SELECT part of the query
    // die;

		if($type=='count'){
			$result = $query->countAllResults();
		} else {
			$query = $query->get();
			if($type=='all') $result = $query->getResultArray();
			elseif($type=='row') $result = $query->getRowArray();
		}
	


		return $result;	
	}

    public function action($data)
	{	
		// print_r($data);exit();
		$datetime=('Y-m-d H:i:s');
		$id  	= $this->get_contactid('count',$data['contact_id']);
		if(isset($data['type'])) 				$request['type'] 				= $data['type'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['first_name'])) 			$request['first_name'] 			= $data['first_name'];	
		if(isset($data['surname'])) 			$request['surname'] 			= $data['surname'];	
		if(isset($data['street'])) 				$request['street'] 				= $data['street'];	
		if(isset($data['zipcode'])) 			$request['zipcode'] 			= $data['zipcode'];	
		if(isset($data['location'])) 			$request['location'] 			= $data['location'];	
		if(isset($data['telnumber'])) 			$request['telnumber'] 			= $data['telnumber'];	
		if(isset($data['email'])) 				$request['email'] 				= $data['email'];		
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if ($id > '0') {
			$request['sync'] 		= '0';
			$request['updated_at']=$datetime;
			$result = $this->db->table('Contact')->update($request,['contact_id' =>$data['contact_id']]);
		}else{
			$request['created_at']=$datetime;
			$request['contact_id'] 	= $data['contact_id'];
			$result = $this->db->table('Contact')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('Contact')->update(['status' => '2'],['contact_id' => $id]);
		return true;
	}
}