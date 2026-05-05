<?php

namespace App\Models;

use CodeIgniter\Model;

class ChargingstationModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_chargingstationid($type,$id)
    {
    	$query 	= $this->db->table('Chargingstation');
		$query->select('chargingstation_id');
		if($id !='') $query->where('chargingstation_id',$id);
		$query->orderBy('chargingstation_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

    public function get_chargingstation_list($type,$querydata=[],$requestdata=[])
	{
		// $db 	= \config\Database::connect();
		// print_r($requestdata);exit();
		$select = [];
		if(in_array('chargingstation', $querydata)){
			$data		= 	['cs.*'];							
			$select[] 	= 	implode(',', $data);
		}
		if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		}
		if (in_array('chargingstationdb', $querydata)) {
		    $data = ['csd.manufacturer as typemanu, csd.name as csd_name'];
		    $select[] = implode(',', $data);
		}
		if (in_array('contact', $querydata)) {
		    $data = ['c.name as contactname'];
		    $select[] = implode(',', $data);
		}
		$query 	= $this->db->table('Chargingstation cs');
		if (in_array('site', $querydata)) {
		    $query = $query->join('Site s', 'cs.site = s.site_id', 'left');
		}
		if (in_array('chargingstationdb', $querydata)) {
		    $query = $query->join('chargingstationdb csd', 'cs.type = csd.chargingstationdb_id', 'left');
		}
		if (in_array('contact', $querydata)) {
		    $query = $query->join('Contact c', 'cs.supplier = c.contact_id', 'left');
		}
		$query->select(implode(',', $select));	
		if(isset($requestdata['id'])) 			$query->where('cs.chargingstation_id', $requestdata['id']);
		if(isset($requestdata['status'])) 		$query->where('cs.status', $requestdata['status']);
		if(isset($requestdata['site'])) 		$query->where('cs.site', $requestdata['site']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='chargingstation'){
				$column = ['','cs.chargingstation_id','s.name','csd.name','','cs.fuse','c.name','cs.warranty_start','cs.warranty_end','cs.notes','cs.csmanu','cs.cstype','cs.csmaxpower','cs.cssummary'];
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
					if($page=='chargingstation'){		
						foreach ($searchTerms as $term) {
					        $query->groupStart() 
					              ->like('cs.chargingstation_id', $term)
					              ->orLike('s.name', $term)
					              ->orLike('csd.name', $term)
					              ->orLike('csd.manufacturer', $term)
					              ->orLike('cs.name', $term)
					              ->orLike('c.name', $term)
					              ->orLike('cs.warranty_start', $term)
					              ->orLike('cs.warranty_end', $term)
					              ->orLike('cs.notes', $term)
					              ->orLike('cs.csmanu', $term)
					              ->orLike('cs.cstype', $term)
					              ->orLike('cs.csmaxpower', $term)
					              ->orLike('cs.cssummary', $term)
					              ->groupEnd(); 
					    }			
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('cs.chargingstation_id', 'DESC');
		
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
		$id  	= $this->get_chargingstationid('count',$data['chargingstation_id']);
		// print_r($data);exit();
		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['type'])) 				$request['type'] 				= $data['type'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['fuse'])) 				$request['fuse'] 				= $data['fuse'];	
		if(isset($data['supplier'])) 			$request['supplier'] 			= $data['supplier'];	
		if(isset($data['warranty_start'])) 		$request['warranty_start'] 		= $data['warranty_start'];	
		if(isset($data['warranty_end'])) 		$request['warranty_end'] 		= $data['warranty_end'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];		
		if(isset($data['csmanu'])) 				$request['csmanu'] 				= $data['csmanu'];		
		if(isset($data['cstype'])) 				$request['cstype'] 				= $data['cstype'];		
		if(isset($data['csmaxpower'])) 			$request['csmaxpower'] 			= $data['csmaxpower'];		
		if(isset($data['cssummary'])) 			$request['cssummary'] 			= $data['cssummary'];		

		// $result = $this->db->table('Pvmodule')->insert($request);
		if ($id > '0') {
			$result = $this->db->table('Chargingstation')->update($request,['chargingstation_id' =>$data['chargingstation_id']]);
		}else{
			$request['chargingstation_id'] = $data['chargingstation_id'];
			$result = $this->db->table('Chargingstation')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
    }


    public function delete_action($id='')
	{
		$result = $this->db->table('Chargingstation')->update(['status' => '2'],['chargingstation_id' => $id]);
		return true;
	}

}