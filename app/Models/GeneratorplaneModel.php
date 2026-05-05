<?php

namespace App\Models;

use CodeIgniter\Model;

class GeneratorplaneModel extends Model
{
	public function get_generatorplaneid($type,$id)
	{
		// $Dbgroup= 'new';
		$db 	= \config\Database::connect();
		$query 	= $db->table('Generatorplane');
		$query->select('generatorplane_id');
		if($id !='') $query->where('generatorplane_id',$id);
		$query->orderBy('generatorplane_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}

	public function getgeneratorplane_list($type, $querydata = [], $requestdata = [], $extras = [])
  	{
		if (!is_array($querydata)) {
			$querydata = [];
		}
		
	    $select = [];
	    $query = $this->db->table('Generatorplane g');

	    if (in_array('generator', $querydata)) {
		    $data = ['g.*'];
		    $select[] = implode(',', $data);
	    }
	    if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		    $query->join('Site s', 's.site_id = g.pvsite', 'left');
	    }
	    if (in_array('sitetype', $querydata)) {
		    $data = ['st.name as sitetypename'];
		    $select[] = implode(',', $data);
		    $query->join('Site_type st', 'st.sitetype_id = g.site_type', 'left');

	    }

	    if (isset($extras['select'])) {
	      $query->select($extras['select']);
	    } else {
	      $query->select(implode(',', $select));
	    }
	    if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
		$query->join('Pvmodule p', 'FIND_IN_SET(p.pvmodule_id, g.pvmodule_id )', 'left');
		$query->groupBy('g.pvmodule_id');
		}
	    $pvmodule_id 	= isset($requestdata['pvmodule_id']) ? $requestdata['pvmodule_id'] : '';
	    // return $pvmodule_id;
	    if(isset($requestdata['id'])) 				$query->where('g.generatorplane_id', $requestdata['id']);
		if(isset($requestdata['site_id'])) 			$query->where('g.pvsite', $requestdata['site_id']);
		if($pvmodule_id != '') 						$query->where("FIND_IN_SET( '$pvmodule_id',g.pvmodule_id)");
		if(isset($requestdata['status'])) 			$query->where('g.status', $requestdata['status']);
			if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
				if(isset($requestdata['page']) && $requestdata['page']=='generatorplane'){
					$column = ['','g.generatorplane_id','g.name','s.name','','g.elevation','g.azimut','g.yield','g.notes','g.gpmodyield','g.gpmodlist','g.gpsummary'];
					$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
				}
			}	
			// $query->orderBy('position');
			if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
				// print($requestdata);die;
				$searchvalue = $requestdata['search']['value'];
				if(isset($requestdata['page'])){
					$page = $requestdata['page'];	
					$searchTerms = explode(' ', $searchvalue);

				    $query->groupStart(); 
				    foreach ($searchTerms as $term) {
				        $query->groupStart() 
				              ->like('g.generatorplane_id', $term)
				              ->orLike('s.name', $term)
				              ->orLike('p.name', $term)
				              ->orLike('g.name', $term)
				              ->orLike('g.elevation', $term)
				              ->orLike('g.azimut', $term)
				              ->orLike('g.yield', $term)
				              ->orLike('g.notes', $term)
				              ->orLike('g.gpmodyield', $term)
				              ->orLike('g.gpmodlist', $term)
				              ->orLike('g.gpsummary', $term)
				              ->groupEnd(); 
				    }
				    $query->groupEnd();		
						// if($page=='generatorplane'){					
							
						// }	
				}			
			}
		   
			if(isset($requestdata['asc'])){
				$query->orderBy('g.generatorplane_id', 'ASC');
			}else{
				$query->orderBy('g.generatorplane_id', 'DESC');
			}		
			
		

	    if ($type == 'count') {
	      $result = $query->countAllResults();
	    } else {
	      $query = $query->get();

	      if ($type == 'all') {
	        $result = $query->getResultArray();
	      } elseif ($type == 'row') {
	        $result = $query->getRowArray();
	      }
	    }


	      // echo $this->db->getLastQuery();die;
	    return $result;
  	}

	public function action($data)
	{
		$db 	= \config\Database::connect();
		$id  	= $this->get_generatorplaneid('count',$data['generatorplane_id']);
	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['pvsite'])) 				$request['pvsite'] 				= $data['pvsite'];	
		if(isset($data['string'])) 				$request['string_id'] 			= implode(',',$data['string']);	
		if(isset($data['pvmodule'])) 			$request['pvmodule_id'] 		= implode(',',$data['pvmodule']);	
		if(isset($data['site_type'])) 			$request['site_type'] 			= $data['site_type'];	
		if(isset($data['elevation'])) 			$request['elevation'] 			= $data['elevation'];	
		if(isset($data['azimut'])) 				$request['azimut'] 				= $data['azimut'];	
		if(isset($data['yield'])) 				$request['yield'] 				= $data['yield'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];
		if(isset($data['gpmodyield'])) 			$request['gpmodyield'] 			= $data['gpmodyield'];
		if(isset($data['gpmodlist'])) 			$request['gpmodlist'] 			= $data['gpmodlist'];
		if(isset($data['gpsummary'])) 			$request['gpsummary'] 			= $data['gpsummary'];
		if ($id > '0') {
			$result = $this->db->table('Generatorplane')->update($request,['generatorplane_id' =>$data['generatorplane_id']]);
		}else{
			$request['generatorplane_id'] = $data['generatorplane_id'];
			$result = $this->db->table('Generatorplane')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('Generatorplane')->update(['status' => '2'],['generatorplane_id' => $id]);
		return true;
	}

	
}