<?php

namespace App\Models;

use CodeIgniter\Model;

class InvdbModel extends Model
{
  public function get_invdb($type,$id)
	{
		// $db 	= \config\Database::connect();
		$query 	= $this->db->table('invdb ');
		$query->select('invdb_id');
		if($id !='') $query->where('invdb_id',$id);
		$query->orderBy('invdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}



  public function getinvdb($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    $query = $this->db->table('invdb iv');
    if (in_array('invdb', $querydata)) {
      $data = ['iv.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }


		if(isset($requestdata['delete_status'])) 				$query->where('iv.delete_status', $requestdata['delete_status']);
		if(isset($requestdata['id'])) 				$query->where('iv.invdb_id', $requestdata['id']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='invdb'){
				$column = ['','iv.invdb_id','iv.name','iv.manufacturer','iv.dc_max_v','iv.pac','iv.dc_spd_type','iv.ac_spd_type','iv.product_warranty','iv.notes'];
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
					if($page=='invdb'){					
						foreach ($searchTerms as $term) {
			        $query->groupStart() 
			              ->like('iv.invdb_id', $term)
			              ->orLike('iv.name', $term)
			              ->orLike('iv.manufacturer', $term)
			              ->orLike('iv.pac', $term)
			              ->orLike('iv.dc_max_v', $term)
			              ->orLike('iv.notes', $term)
			              ->groupEnd(); 
				    }	
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('iv.invdb_id', 'DESC');
    if(isset($requestdata['delete_status'])) 					$query->where('iv.delete_status', $requestdata['delete_status']);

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


    //   echo $this->db->getLastQuery();die;
    return $result;
  }


  public function action($data)
	{	

		// print_r($data);exit();
		// $db 	= \config\Database::connect();
		$id  	= $this->get_invdb('count',$data['invdb_id']);
		// print_r($id);exit();
		


		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['manufacturer'])) 		$request['manufacturer'] 		= $data['manufacturer'];	
		if(isset($data['pac'])) 				$request['pac'] 				= $data['pac'];	
		if(isset($data['delete_status'])) 				$request['delete_status'] 				= $data['delete_status'];	
		if(isset($data['dc_max_v'])) 				$request['dc_max_v'] 				= $data['dc_max_v'];	
		if(isset($data['pac'])) 				$request['pac'] 				= $data['pac'];	
		if(isset($data['dc_spd_type'])) 				$request['dc_spd_type'] 				= $data['dc_spd_type'];	
		if(isset($data['ac_spd_type'])) 			$request['ac_spd_type'] 			= $data['ac_spd_type'];	
		if(isset($data['product_warranty'])) 			$request['product_warranty'] 			= $data['product_warranty'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if ($id > '0') {
			$result = $this->db->table('invdb')->update($request,['invdb_id' =>$data['invdb_id']]);
		}else{
			$request['invdb_id'] = $data['invdb_id'];
			$result = $this->db->table('invdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('invdb')->update(['delete_status' => '2'],['invdb_id' => $id]);
		return true;
	}


}