<?php

namespace App\Models;

use CodeIgniter\Model;

class EmsModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_emsid($type,$id)
    {
    	$query 	= $this->db->table('Ems');
		$query->select('ems_id');
		if($id !='') $query->where('ems_id',$id);
		$query->orderBy('ems_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

    public function get_ems_list($type,$querydata=[],$requestdata=[])
	{
		// $db 	= \config\Database::connect();
		// print_r($requestdata);exit();
		$select = [];
		if(in_array('ems', $querydata)){
			$data		= 	['e.*'];							
			$select[] 	= 	implode(',', $data);
		}
		if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		}
		if (in_array('emsdb', $querydata)) {
		    $data = ['ed.manufacturer as typemanu, ed.name as emsdb_name'];
		    $select[] = implode(',', $data);
		}
		if (in_array('contact', $querydata)) {
		    $data = ['c.name as contactname'];
		    $select[] = implode(',', $data);
		}
		$query 	= $this->db->table('Ems e');
		if (in_array('site', $querydata)) {
		    $query = $query->join('Site s', 'e.site = s.site_id', 'left');
		}
		if (in_array('emsdb', $querydata)) {
		    $query = $query->join('Emsdb ed', 'e.type = ed.emsdb_id', 'left');
		}
		if (in_array('contact', $querydata)) {
		    $query = $query->join('Contact c', 'e.supplier = c.contact_id', 'left');
		}
		$query->select(implode(',', $select));	
		if(isset($requestdata['id'])) 			$query->where('e.ems_id', $requestdata['id']);
		if(isset($requestdata['status'])) 		$query->where('e.status', $requestdata['status']);
		if(isset($requestdata['site'])) 		$query->where('e.site', $requestdata['site']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='ems'){
				$column = ['','e.ems_id','s.name','ed.name','c.name','e.warranty_start','e.warranty_end','e.notes','e.emmanu','e.emtype','e.emsummary'];
				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}	
		// // $query->orderBy('position');
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			if(isset($requestdata['page'])){
				$page = $requestdata['page'];		
				$searchTerms = explode(' ', $searchvalue);		
				$query->groupStart();
					if($page=='ems'){	
						foreach ($searchTerms as $term) {
					        $query->groupStart() 
					              ->like('e.ems_id', $term)
					              ->orLike('s.name', $term)
					              ->orLike('ed.name', $term)
					              ->orLike('ed.manufacturer', $term)
					              ->orLike('c.name', $term)
					              ->orLike('e.warranty_start', $term)
					              ->orLike('e.warranty_end', $term)
					              ->orLike('e.notes', $term)
					              ->orLike('e.emmanu', $term)
					              ->orLike('e.emtype', $term)
					              ->orLike('e.emsummary', $term)
					              ->groupEnd(); 
					    }				
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('e.ems_id', 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query = $query->get();
			
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();				
		}
		// echo $this->db->getLastQuery(); exit();
		return $result;	
	}


    public function action($data)
    {	
		$id  	= $this->get_emsid('count',$data['ems_id']);
		// print_r($data);exit();
		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['type'])) 				$request['type'] 				= $data['type'];		
		if(isset($data['supplier'])) 			$request['supplier'] 			= $data['supplier'];	
		if(isset($data['warranty_start'])) 		$request['warranty_start'] 		= $data['warranty_start'];	
		if(isset($data['warranty_end'])) 		$request['warranty_end'] 		= $data['warranty_end'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];		
		if(isset($data['emmanu'])) 				$request['emmanu'] 				= $data['emmanu'];		
		if(isset($data['emtype'])) 				$request['emtype'] 				= $data['emtype'];				
		if(isset($data['emsummary'])) 			$request['emsummary'] 			= $data['emsummary'];		

		// $result = $this->db->table('Pvmodule')->insert($request);
		if ($id > '0') {
			$result = $this->db->table('Ems')->update($request,['ems_id' =>$data['ems_id']]);
		}else{
			$request['ems_id'] = $data['ems_id'];
			$result = $this->db->table('Ems')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
    }


    public function delete_action($id='')
	{
		$result = $this->db->table('Ems')->update(['status' => '2'],['ems_id' => $id]);
		return true;
	}

}