<?php

namespace App\Models;

use CodeIgniter\Model;

class PvmoduleModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_pvmoduleid($type,$id)
    {
    	$query 	= $this->db->table('Pvmodule');
		$query->select('pvmodule_id');
		if($id !='') $query->where('pvmodule_id',$id);
		$query->orderBy('pvmodule_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

    public function get_pv_module_list($type,$querydata=[],$requestdata=[])
	{
		// $db 	= \config\Database::connect();
		// print_r($requestdata);exit();
		$select = [];
		if(in_array('pv_module', $querydata)){
			$data		= 	['p.*'];							
			$select[] 	= 	implode(',', $data);
		}
		if (in_array('site', $querydata)) {
		    $data = ['s.name as s_name'];
		    $select[] = implode(',', $data);
		}
		if (in_array('pvmoduledb', $querydata)) {
		    $data = ['pv.name as pv_name, pv.manufacturer'];
		    $select[] = implode(',', $data);
		}
		if (in_array('contact', $querydata)) {
		    $data = ['c.name as c_name, c.location'];
		    $select[] = implode(',', $data);
		}
		if (in_array('string', $querydata)) {
		    $data = ['st.name as stringname'];
		    $select[] = implode(',', $data);
		}
		if (in_array('optimizer', $querydata)) {
		    $data = ['opt.name as optimizername'];
		    $select[] = implode(',', $data);
		}
		$query 	= $this->db->table('Pvmodule p');
		if (in_array('site', $querydata)) {
		    $query = $query->join('Site s', 'p.site = s.site_id', 'left');
		}
		if (in_array('pvmoduledb', $querydata)) {
		    $query = $query->join('Pvmoduledb pv', 'p.type = pv.pvmoduledb_id', 'left');
		}
		if (in_array('contact', $querydata)) {
		    $query = $query->join('Contact c', 'p.supplier = c.contact_id', 'left');
		}
		if (in_array('string', $querydata)) {
		    $query = $query->join('String st', 'p.string_id = st.string_id', 'left');
		}
		if (in_array('optimizer', $querydata)) {
		    $query = $query->join('optimizerdb opt', 'p.optimizer = opt.optimizerdb_id', 'left');
		}
		if (isset($requestdata['generatorplane']) && $requestdata['generatorplane'] == '1') {
		    $subQueryResult = $this->db->table('Generatorplane')->select('pvmodule_id')->where('generatorplane_id !=',$requestdata['generator_id'])->get()->getResultArray();

		    $pvmoduleIds = implode(',', array_column($subQueryResult, 'pvmodule_id'));
		    if (!empty($pvmoduleIds)) {
		        $query->where("NOT FIND_IN_SET(p.pvmodule_id, '$pvmoduleIds')", null, false);
		    }
		}
		$query->select(implode(',', $select));	
		$query->where('p.status','1');
		if(isset($requestdata['id'])) 			$query->where('p.string_id', $requestdata['id']);
		if(isset($requestdata['site'])) 		$query->where('p.site', $requestdata['site']);
		if(isset($requestdata['pvmanu'])) 		$query->where('p.pvmanu', $requestdata['pvmanu']);
		if(isset($requestdata['pvtype'])) 		$query->where('p.pvtype', $requestdata['pvtype']);
		if(isset($requestdata['pv_mod_id'])) 	$query->where('p.pvmodule_id', $requestdata['pv_mod_id']);
		if(isset($requestdata['pvmodule_id'])) 	$query->whereIn('p.pvmodule_id', $requestdata['pvmodule_id']);
		if(isset($requestdata['opt'])) 			$query->where('p.optimizer !=', '0');
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='pv_module'){
				$column = ['','p.pvmodule_id','p.type','p.site','p.name','p.supplier','p.warranty_start','p.warranty_end','p.note','p.pvmanu','p.pvtype','p.pvstring','p.pvpower','p.pvumpp','p.pvimpp','p.pvuoc','p.pvisc','p.pvtcvoc','p.pvlen','p.pvwid','p.pvhei','p.pvopttype','p.pvoptmanu','p.pvsummary'];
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
			    foreach ($searchTerms as $term) {
			        $query->groupStart() 
			              ->like('p.pvmodule_id', $term)
			              ->orLike('p.name', $term)
			              ->orLike('s.name', $term)
			              ->orLike('pv.manufacturer', $term)
			              ->orLike('c.name', $term)
			              ->orLike('c.location', $term)
			              ->orLike('p.pvmanu', $term)
			              ->orLike('p.pvtype', $term)
			              ->orLike('p.pvstring', $term)
			              ->orLike('p.warranty_start', $term)
			              ->orLike('p.warranty_end', $term)
			              ->orLike('p.pvpower', $term)
			              ->orLike('p.pvumpp', $term)
			              ->orLike('p.pvimpp', $term)
			              ->orLike('p.pvuoc', $term)
			              ->orLike('p.pvisc', $term)
			              ->orLike('p.pvtcvoc', $term)
			              ->orLike('p.pvlen', $term)
			              ->orLike('p.pvwid', $term)
			              ->orLike('p.pvhei', $term)
			              ->orLike('p.pvopttype', $term)
			              ->orLike('p.pvoptmanu', $term)
			              ->orLike('p.pvsummary', $term)
			              ->groupEnd(); // Close the subgroup
			    }
			    $query->groupEnd();
			}			
		}

		if(isset($requestdata['asc'])){
      $query->orderBy('p.pvmodule_id', 'ASC');

    }else{
			$query->orderBy('p.pvmodule_id', 'DESC');
    }
	
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query = $query->get();
			
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();				
		}
		// echo $this->db->getLastQuery();
		return $result;	
	}

    public function action($data)
    {	
    	// print_r($data['type']);exit();
    	if(isset($data['type'])) 				$request['type'] 				= $data['type'];	
		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['string_id'])) 			$request['string_id'] 			= $data['string_id'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['supplier'])) 			$request['supplier'] 			= $data['supplier'];	
		if(isset($data['optimizer'])) 			$request['optimizer'] 			= $data['optimizer'];	
		if(isset($data['warranty_start'])) 		$request['warranty_start'] 		= $data['warranty_start'];	
		if(isset($data['warranty_end'])) 		$request['warranty_end'] 		= $data['warranty_end'];	
		if(isset($data['note'])) 				$request['note'] 				= $data['note'];		
		if(isset($data['pvmanu'])) 				$request['pvmanu'] 				= $data['pvmanu'];
		if(isset($data['pvtype'])) 				$request['pvtype'] 				= $data['pvtype'];
		if(isset($data['pvstring'])) 			$request['pvstring'] 			= $data['pvstring'];
		if(isset($data['pvpower'])) 			$request['pvpower'] 			= $data['pvpower'];
		if(isset($data['pvumpp'])) 				$request['pvumpp'] 				= $data['pvumpp'];
		if(isset($data['pvimpp'])) 				$request['pvimpp'] 				= $data['pvimpp'];
		if(isset($data['pvuoc'])) 				$request['pvuoc'] 				= $data['pvuoc'];
		if(isset($data['pvisc'])) 				$request['pvisc'] 				= $data['pvisc'];
		if(isset($data['pvtcvoc'])) 			$request['pvtcvoc'] 			= $data['pvtcvoc'];
		if(isset($data['pvlen'])) 				$request['pvlen'] 				= $data['pvlen'];
		if(isset($data['pvwid'])) 				$request['pvwid'] 				= $data['pvwid'];
		if(isset($data['pvhei'])) 				$request['pvhei'] 				= $data['pvhei'];
		if(isset($data['pvopttype'])) 			$request['pvopttype'] 			= $data['pvopttype'];
		if(isset($data['pvoptmanu'])) 			$request['pvoptmanu'] 			= $data['pvoptmanu'];
		if(isset($data['pvsummary'])) 			$request['pvsummary'] 			= $data['pvsummary'];

		$result = $this->db->table('Pvmodule')->insert($request);

		if ($result) {
			// print_r($result);exit();
			return true;
		}
    }

    public function pv_module_action($data)
    {	
		$id  	= $this->get_pvmoduleid('count',$data['pvmodule_id']);

    	if(isset($data['type'])) 				$request['type'] 				= $data['type'];	
		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['string_id'])) 			$request['string_id'] 			= $data['string_id'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['supplier'])) 			$request['supplier'] 			= $data['supplier'];	
		if(isset($data['optimizer'])) 			$request['optimizer'] 			= $data['optimizer'];	
		if(isset($data['warranty_start'])) 		$request['warranty_start'] 		= $data['warranty_start'];	
		if(isset($data['warranty_end'])) 		$request['warranty_end'] 		= $data['warranty_end'];	
		if(isset($data['note'])) 				$request['note'] 				= $data['note'];		
		if(isset($data['pvmanu'])) 				$request['pvmanu'] 				= $data['pvmanu'];
		if(isset($data['pvtype'])) 				$request['pvtype'] 				= $data['pvtype'];
		if(isset($data['pvstring'])) 			$request['pvstring'] 			= $data['pvstring'];
		if(isset($data['pvpower'])) 			$request['pvpower'] 			= $data['pvpower'];
		if(isset($data['pvumpp'])) 				$request['pvumpp'] 				= $data['pvumpp'];
		if(isset($data['pvimpp'])) 				$request['pvimpp'] 				= $data['pvimpp'];
		if(isset($data['pvuoc'])) 				$request['pvuoc'] 				= $data['pvuoc'];
		if(isset($data['pvisc'])) 				$request['pvisc'] 				= $data['pvisc'];
		if(isset($data['pvtcvoc'])) 			$request['pvtcvoc'] 			= $data['pvtcvoc'];
		if(isset($data['pvlen'])) 				$request['pvlen'] 				= $data['pvlen'];
		if(isset($data['pvwid'])) 				$request['pvwid'] 				= $data['pvwid'];
		if(isset($data['pvhei'])) 				$request['pvhei'] 				= $data['pvhei'];
		if(isset($data['pvopttype'])) 			$request['pvopttype'] 			= $data['pvopttype'];
		if(isset($data['pvoptmanu'])) 			$request['pvoptmanu'] 			= $data['pvoptmanu'];
		if(isset($data['pvsummary'])) 			$request['pvsummary'] 			= $data['pvsummary'];

		// $result = $this->db->table('Pvmodule')->insert($request);
		if ($id > '0') {
			$result = $this->db->table('Pvmodule')->update($request,['pvmodule_id' =>$data['pvmodule_id']]);
		}else{
			$request['pvmodule_id'] = $data['pvmodule_id'];
			$result = $this->db->table('Pvmodule')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
    }

    public function update_data($data, $id)
    {
    	$result = $this->db->table('Pvmodule')->update($data,['pvmodule_id' =>$id]);
    }

    public function delete_data($id='')
    {	
    	$db 	= \config\Database::connect();
    	$result = $this->db->table('Pvmodule')->delete(['string_id' => $id]);
    }

    public function update_string($id)
    {
    	$result = $this->db->table('Pvmodule')->update(['string_id' => $id],['string_id' => '0']);
    }

    public function delete_action($id='')
	{
		$result = $this->db->table('Pvmodule')->update(['status' => '2'],['pvmodule_id' => $id]);
		return true;
	}

}