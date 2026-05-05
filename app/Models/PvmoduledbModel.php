<?php

namespace App\Models;

use CodeIgniter\Model;

class PvmoduledbModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }
	public function get_Pvmoduledb($type,$id)
	{
		$db 	= \config\Database::connect();
		$query 	= $db->table('Pvmoduledb');
		$query->select('pvmoduledb_id');
		if($id !='') $query->where('pvmoduledb_id',$id);
		$query->orderBy('pvmoduledb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}

	public function get_module_list($type,$querydata=[],$requestdata=[])
	{
		$db 	= \config\Database::connect();
		$select = [];
		if(in_array('pvmoduledb', $querydata)){
			$data		= 	['pv.*'];							
			$select[] 	= 	implode(',', $data);
		}
		$query 	= $this->db->table('Pvmoduledb pv');
		$query->select(implode(',', $select));	
		$query->where('status','1');
		
		if(isset($requestdata['id'])) 				$query->where('pv.pvmoduledb_id', $requestdata['id']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='pvmoduledb'){
				$column = ['','pv.pvmoduledb_id','pv.name','pv.manufacturer','pv.umpp','pv.impp','pv.uoc','pv.isc','pv.pmpp','pv.tcvoc','pv.length','pv.width','pv.height','pv.product_warranty'];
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
					if($page=='pvmoduledb'){
						foreach ($searchTerms as $term) {
					        $query->groupStart() 
					              ->like('pv.pvmoduledb_id', $term)
					              ->orLike('pv.name', $term)
					              ->orLike('pv.manufacturer', $term)
					              ->orLike('pv.umpp', $term)
					              ->orLike('pv.impp', $term)
					              ->orLike('pv.uoc', $term)
					              ->orLike('pv.isc', $term)
					              ->orLike('pv.pmpp', $term)
					              ->orLike('pv.tcvoc', $term)
					              ->orLike('pv.length', $term)
					              ->orLike('pv.width', $term)
					              ->orLike('pv.height', $term)
					              ->orLike('pv.product_warranty', $term)
					              ->orLike('pv.notes', $term)
					              ->groupEnd(); 
					    }						
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('pv.pvmoduledb_id', 'DESC');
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
		$db 	= \config\Database::connect();
		$id  	= $this->get_Pvmoduledb('count',$data['Pvmoduledb_id']);
		// print_r($id);exit();
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['manufacturer'])) 		$request['manufacturer'] 		= $data['manufacturer'];	
		if(isset($data['umpp'])) 				$request['umpp'] 				= $data['umpp'];	
		if(isset($data['impp'])) 				$request['impp'] 				= $data['impp'];	
		if(isset($data['uoc'])) 				$request['uoc'] 				= $data['uoc'];	
		if(isset($data['isc'])) 				$request['isc'] 				= $data['isc'];	
		if(isset($data['pmpp'])) 				$request['pmpp'] 				= $data['pmpp'];	
		if(isset($data['tcvoc'])) 				$request['tcvoc'] 				= $data['tcvoc'];	
		if(isset($data['length'])) 				$request['length'] 				= $data['length'];	
		if(isset($data['width'])) 				$request['width'] 				= $data['width'];	
		if(isset($data['height'])) 				$request['height'] 				= $data['height'];	
		if(isset($data['warranty'])) 			$request['product_warranty'] 	= $data['warranty'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if ($id > '0') {
			$result = $this->db->table('Pvmoduledb')->update($request,['Pvmoduledb_id' =>$data['Pvmoduledb_id']]);
		}else{
			$request['Pvmoduledb_id'] = $data['Pvmoduledb_id'];
			$result = $this->db->table('Pvmoduledb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('Pvmoduledb')->update(['status' => '2'],['pvmoduledb_id' => $id]);
		return true;
	}
}