<?php

namespace App\Models;

use CodeIgniter\Model;

class ContacttypeModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_contacttype_id($type,$id)
    {
    	$query 	= $this->db->table('Contacttype');
		$query->select('contacttype_id');
		if($id !='') $query->where('contacttype_id',$id);
		$query->orderBy('contacttype_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

    public function get_contact_type_list($type,$querydata=[],$requestdata=[])
    {
    	$select = [];
		if(in_array('contact_type', $querydata)){
			$data		= 	['c.*'];							
			$select[] 	= 	implode(',', $data);
		}
		$query 	= $this->db->table('Contacttype c');

		$query->select(implode(',', $select));	
		// $query->where('c.status','1');
		
		if(isset($requestdata['id'])) 			$query->where('c.contacttype_id', $requestdata['id']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='contact_type'){
				$column = ['c.contacttype_id','c.name','c.status',''];
				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}	
		// // // $query->orderBy('position');
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			if(isset($requestdata['page'])){
				$page = $requestdata['page'];				
				$searchTerms = explode(' ', $searchvalue);			
				$query->groupStart();
					if($page=='contact_type'){					
						foreach ($searchTerms as $term) {
							$query->groupStart() 
					              ->like('c.contacttype_id', $term)
					              ->orLike('c.name', $term)
					              ->groupEnd();
					    }
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('c.contacttype_id', 'ASC');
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
    	$id  	= $this->get_contacttype_id('count',$data['contact_type_id']);

    	if(isset($data['english_name'])) 		$request['name'] 				= $data['english_name'];	
    	if(isset($data['german_name'])) 		$request['german_name'] 		= $data['german_name'];	
		if(isset($data['status'])) 				$request['status'] 				= $data['status'];	

		if ($id > '0') {
			$result = $this->db->table('Contacttype')->update($request,['contacttype_id' =>$data['contact_type_id']]);
		}else{
			$request['contacttype_id'] = $data['contact_type_id'];
			$request['type_id']			= '9';
			$result = $this->db->table('Contacttype')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
    }
}