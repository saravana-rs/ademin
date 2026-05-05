<?php

namespace App\Models;

use CodeIgniter\Model;

class SpdTypeModel extends Model
{
  public function get_spdtype_id($type,$id)
	{
		// $db 	= \config\Database::connect();
		$query 	= $this->db->table('spd_type sp');
		$query->select('spdtype_id');
		if($id !='') $query->where('spdtype_id',$id);
		$query->orderBy('spdtype_id' ,'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}

  public function getspdtype($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    $query = $this->db->table('spd_type sp');
    if (in_array('spd_type', $querydata)) {
      $data = ['sp.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }

    if(isset($requestdata['status'])) 				$query->where('sp.status', $requestdata['status']);
    if(isset($requestdata['id'])) 				$query->where('sp.spdtype_id', $requestdata['id']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='spdtype'){
				$column = ['','sp.spdtype_id','sp.name',"sp.status"];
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
					if($page=='spdtype'){					
						foreach ($searchTerms as $term) {
							$query->groupStart() 
			              ->like('sp.spdtype_id', $term)
			              ->orLike('sp.name', $term)
			              ->orLike('sp.status', $term)
			              ->orLike('sp.spdtype_id', $term)
			              ->groupEnd();
					   }
					}	
				$query->groupEnd();
			}			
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
	
		$id  	= $this->get_spdtype_id('count',$data['spdtype_id']);
			// print_r($id);die;
		if(isset($data['english_name'])) 				$request['name'] 				= $data['english_name'];	
		if(isset($data['germany_name'])) 				$request['germany_name'] 				= $data['germany_name'];	
		if(isset($data['status'])) 		$request['status'] 		= $data['status'];	
		if(isset($data['type'])) 		$request['type_id'] 		= $data['type'];	
		if ($id > '0') {
			$result = $this->db->table('spd_type')->update($request,['spdtype_id' =>$data['spdtype_id']]);
		
    }else{
			$request['spdtype_id'] = $data['spdtype_id'];
			$result = $this->db->table('spd_type')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}


}