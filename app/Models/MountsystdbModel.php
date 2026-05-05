<?php

namespace App\Models;

use CodeIgniter\Model;

class MountsystdbModel extends Model
{

  public function getmountsystdb_id($type,$id)
	{

    $query 	= $this->db->table('mountsystdb');
		$query->select('mountsystdb_id');
		if($id !='') $query->where('mountsystdb_id',$id);
		$query->orderBy('mountsystdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;

  }

	public function getmountsystdb($type, $querydata = [], $requestdata = [], $extras = [])
  {
		if (!is_array($querydata)) {
			$querydata = [];
	} if (!is_array($querydata)) {
		$querydata = [];
}
		
    $select = [];
    $query = $this->db->table('mountsystdb mbd');

    if (in_array('mountsystdb', $querydata)) {
      $data = ['mbd.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }


    if(isset($requestdata['id'])) 				$query->where('mbd.mountsystdb_id', $requestdata['id']);
		if(isset($requestdata['delete_status'])) 				$query->where('mbd.delete_status', $requestdata['delete_status']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='mountsystdb'){
				$column = ['','mbd.mountsystdb_id','mbd.name','mbd.manufacturer','mbd.product_warranty','mbd.notes'];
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
					if($page=='mountsystdb'){					
						foreach ($searchTerms as $term) {
			        $query->groupStart() 
			              ->like('mbd.mountsystdb_id', $term)
			              ->orLike('mbd.name', $term)
			              ->orLike('mbd.manufacturer', $term)
					          ->orLike('mbd.product_warranty', $term)
					          ->orLike('mbd.notes', $term)
			              ->groupEnd(); 
				    }	
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('mbd.mountsystdb_id', 'DESC');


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
		$id  	= $this->getmountsystdb_id('count',$data['mountsystdb_id']);
		// print_r($id);exit();
		if(isset($data['delete_status'])) 				$request['delete_status'] 				= $data['delete_status'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['manufacturer'])) 		$request['manufacturer'] 		= $data['manufacturer'];	
		if(isset($data['product_warranty'])) 			$request['product_warranty'] 			= $data['product_warranty'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['delete_status'])) 				$request['delete_status'] 				= $data['delete_status'];	
		if ($id > '0') {
			$result = $this->db->table('mountsystdb')->update($request,['mountsystdb_id' =>$data['mountsystdb_id']]);
		}else{
			$request['mountsystdb_id'] = $data['mountsystdb_id'];
			$result = $this->db->table('mountsystdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('mountsystdb')->update(['delete_status' => '2'],['mountsystdb_id' => $id]);
		return true;
	}

}