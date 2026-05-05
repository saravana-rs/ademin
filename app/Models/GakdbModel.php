<?php

namespace App\Models;

use CodeIgniter\Model;

class GakdbModel extends Model
{

  public function getgakdb_id($type,$id)
	{


    $query 	= $this->db->table('gakdb');
		$query->select('gakdb_id');
		if($id !='') $query->where('gakdb_id',$id);
		$query->orderBy('gakdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;

  }

	public function getgakdb($type, $querydata = [], $requestdata = [], $extras = [])
  {
		if (!is_array($querydata)) {
			$querydata = [];
	  } if (!is_array($querydata)) {
		$querydata = [];
    } 
		
    $select = [];
    $query = $this->db->table('gakdb gdb');

    if (in_array('gakdb', $querydata)) {
      $data = ['gdb.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }


    if(isset($requestdata['gakdb_id'])) 				$query->where('gdb.gakdb_id', $requestdata['gakdb_id']);
    if(isset($requestdata['delete_status'])) 				$query->where('gdb.delete_status', $requestdata['delete_status']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='gakdb'){
				$column = ['','gdb.gakdb_id','gdb.conection_box_name','gdb.manufacturer','gdb.spdtype_id','gdb.product_warranty','gdb.notes'];
				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}	
		// $query->orderBy('position');
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			// print($requestdata);die;
			$searchvalue = $requestdata['search']['value'];
			if(isset($requestdata['page'])){
				$page = $requestdata['page'];				
				$query->groupStart();
					if($page=='gakdb'){					
						$query->like('gdb.gakdb_id', $searchvalue);							
						$query->orLike('gdb.conection_box_name', $searchvalue);
						$query->orLike('gdb.manufacturer', $searchvalue);
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('gdb.gakdb_id', 'DESC');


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
		$db 	= \config\Database::connect();
		$id  	= $this->getgakdb_id('count',$data['gakdb_id']);
		if(isset($data['conection_box_name'])) 				$request['conection_box_name'] 				= $data['conection_box_name'];	
		if(isset($data['manufacturer'])) 		$request['manufacturer'] 		= $data['manufacturer'];	
		if(isset($data['spdtype_id'])) 				$request['spdtype_id'] 				= $data['spdtype_id'];	
		if(isset($data['product_warranty'])) 			$request['product_warranty'] 			= $data['product_warranty'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if ($id > '0') {
			$result = $this->db->table('gakdb')->update($request,['gakdb_id' =>$data['gakdb_id']]);
		}else{
			$request['gakdb_id'] = $data['gakdb_id'];
			$result = $this->db->table('gakdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('gakdb')->update(['delete_status' => '2'],['gakdb_id' => $id]);
		return true;
	}

}