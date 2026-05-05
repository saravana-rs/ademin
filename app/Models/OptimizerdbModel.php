<?php

namespace App\Models;

use CodeIgniter\Model;

class OptimizerdbModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }


	public function get_optimizerdb($type,$id)
	{
		// $db 	= \config\Database::connect();
		$query 	= $this->db->table('optimizerdb ');
		$query->select('optimizerdb_id');
		if($id !='') $query->where('optimizerdb_id',$id);
		$query->orderBy('optimizerdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}

	public function get_optimizer_list($type,$querydata=[],$requestdata=[])
	{
		$db 	= \config\Database::connect();
		$select = [];
		if(in_array('optimizerdb', $querydata)){
			$data		= 	['op.*'];							
			$select[] 	= 	implode(',', $data);
		}
		$query 	= $this->db->table('optimizerdb op');
		$query->select(implode(',', $select));	
		$query->where('status','1');
		
		if(isset($requestdata['id'])) 				$query->where('op.optimizerdb_id', $requestdata['id']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='optimizerdb'){
				$column = ['','op.optimizerdb_id','op.name','op.manufacturer','op.uinmin','op.uinmax','op.iinmax','op.uoutmax','op.ioutmax','op.uoutlim','op.pmax','op.product_warranty'];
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
					if($page=='optimizerdb'){		
						foreach ($searchTerms as $term) {
					        $query->groupStart() 
					              ->like('op.optimizerdb_id', $term)
					              ->orLike('op.name', $term)
					              ->orLike('op.manufacturer', $term)
					              ->orLike('op.uinmin', $term)
					              ->orLike('op.uinmax', $term)
					              ->orLike('op.iinmax', $term)
					              ->orLike('op.uoutmax', $term)
					              ->orLike('op.ioutmax', $term)
					              ->orLike('op.uoutlim', $term)
					              ->orLike('op.pmax', $term)
					              ->orLike('op.product_warranty', $term)
					              ->orLike('op.notes', $term)
					              ->groupEnd(); 
					    }				
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('op.optimizerdb_id', 'DESC');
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
		// print_r($data);exit();
		// $db 	= \config\Database::connect();
		$id  	= $this->get_optimizerdb('count',$data['optimizerdb_id']);
		// print_r($id);exit();
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['manufacturer'])) 		$request['manufacturer'] 		= $data['manufacturer'];	
		if(isset($data['uinmin'])) 				$request['uinmin'] 				= $data['uinmin'];	
		if(isset($data['uinmax'])) 				$request['uinmax'] 				= $data['uinmax'];	
		if(isset($data['iinmax'])) 				$request['iinmax'] 				= $data['iinmax'];	
		if(isset($data['uoutmax'])) 			$request['uoutmax'] 			= $data['uoutmax'];	
		if(isset($data['ioutmax'])) 			$request['ioutmax'] 			= $data['ioutmax'];	
		if(isset($data['uoutlim'])) 			$request['uoutlim'] 			= $data['uoutlim'];	
		if(isset($data['pmax'])) 				$request['pmax'] 				= $data['pmax'];	
		if(isset($data['warranty'])) 			$request['product_warranty'] 	= $data['warranty'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if ($id > '0') {
			$result = $this->db->table('optimizerdb')->update($request,['optimizerdb_id' =>$data['optimizerdb_id']]);
		}else{
			$request['optimizerdb_id'] = $data['optimizerdb_id'];
			$result = $this->db->table('optimizerdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('optimizerdb')->update(['status' => '2'],['optimizerdb_id' => $id]);
		return true;
	}
}