<?php

namespace App\Models;

use CodeIgniter\Model;

class BatdbModel extends Model
{

  public function getbatdb_id($type,$id)
	{
// $db 	= \config\Database::connect();
    $query 	= $this->db->table('batdb');
		$query->select('batdb_id');
		if($id !='') $query->where('batdb_id',$id);
		$query->orderBy('batdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;

  }


	public function getbatdb($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    $query = $this->db->table('batdb bt');
    if (in_array('batdb', $querydata)) {
      $data = ['bt.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }


    if(isset($requestdata['id'])) 				$query->where('bt.batdb_id', $requestdata['id']);
		if(isset($requestdata['delete_status'])) 				$query->where('bt.delete_status', $requestdata['delete_status']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='batdb'){
				$column = ['','bt.batdb_id','bt.name','bt.manufacturer','bt.voltage','bt.product_warranty','bt.nominal_capacity','bt.notes'
			   ];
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
					if($page=='batdb'){					
						foreach ($searchTerms as $term) {
			        $query->groupStart() 
			              ->like('bt.batdb_id', $term)
			              ->orLike('bt.name', $term)
			              ->orLike('bt.manufacturer', $term)
			              ->orLike('bt.nominal_capacity', $term)
			              ->orLike('bt.voltage', $term)
			              ->orLike('bt.product_warranty', $term)
			              ->orLike('bt.notes', $term)
			              ->groupEnd(); 
				    }	
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('bt.batdb_id', 'DESC');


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
		$id  	= $this->getbatdb_id('count',$data['batdb_id']);
		// print_r($id);exit();
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['manufacturer'])) 		$request['manufacturer'] 		= $data['manufacturer'];	
		if(isset($data['delete_status'])) 				$request['delete_status'] 				= $data['delete_status'];	
		if(isset($data['nominal_capacity'])) 				$request['nominal_capacity'] 				= $data['nominal_capacity'];	
		if(isset($data['voltage'])) 				$request['voltage'] 				= $data['voltage'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['product_warranty'])) 				$request['product_warranty'] 				= $data['product_warranty'];	
		if ($id > '0') {
			$result = $this->db->table('batdb')->update($request,['batdb_id' =>$data['batdb_id']]);
		}else{
			$request['batdb_id'] = $data['batdb_id'];
			$result = $this->db->table('batdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{ 
		// print_r($id);die;
		$result = $this->db->table('batdb')->update(['delete_status' => '0'],['batdb_id' => $id]);
		// print_r($result);die;
		return true;
	}



}