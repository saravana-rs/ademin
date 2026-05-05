<?php

namespace App\Models;

use CodeIgniter\Model;

class ChargingstationdbModel extends Model
{
  public function getchargingdb_id($type,$id)
	{
   // $db 	= \config\Database::connect();
    $query 	= $this->db->table('chargingstationdb');
		$query->select('chargingstationdb_id');
		if($id !='') $query->where('chargingstationdb_id',$id);
		$query->orderBy('chargingstationdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;

  }


	public function getchargingdb($type, $querydata = [], $requestdata = [], $extras = [])
  {
		if (!is_array($querydata)) {
			$querydata = [$querydata];
	}
	
    $select = [];
    $query = $this->db->table('chargingstationdb chdb');
    if (in_array('chargingstationdb', $querydata)) {
      $data = ['chdb.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }


    if(isset($requestdata['id'])) 				$query->where('chdb.chargingstationdb_id', $requestdata['id']);
    if(isset($requestdata['status'])) 				$query->where("chdb.status", $requestdata['status']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='chargingstationdb'){
				$column = ['','chdb.chargingstationdb_id','chdb.name','chdb.manufacturer','chdb.maxpower','chdb.product_warranty','chdb.notes' ,"chdb.status"];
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
					if($page=='chargingstationdb'){			
						foreach ($searchTerms as $term) {
							$query->groupStart() 
			              ->like('chdb.chargingstationdb_id', $term)
			              ->orLike('chdb.name', $term)
			              ->orLike('chdb.manufacturer', $term)
			              ->orLike('chdb.maxpower', $term)
			              ->orLike('chdb.product_warranty', $term)
			              ->orLike('chdb.notes', $term)
			              ->groupEnd();
			      }
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('chdb.chargingstationdb_id', 'DESC');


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

		$id  	= $this->getchargingdb_id('count',$data['chargingstationdb_id']);

		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['manufacturer'])) 			$request['manufacturer'] 			= $data['manufacturer'];	
		if(isset($data['maxpower'])) 			$request['maxpower'] 			= $data['maxpower'];	
		if(isset($data['product_warranty'])) 				$request['product_warranty'] 				= $data['product_warranty'];	
		
		if ($id > '0') {
			$result = $this->db->table('chargingstationdb')->update($request,['chargingstationdb_id' =>$data['chargingstationdb_id']]);
		}else{
			$request['chargingstationdb_id'] = $data['chargingstationdb_id'];
			$result = $this->db->table('chargingstationdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('chargingstationdb')->update(['status' => '2'],['chargingstationdb_id' => $id]);
		return true;
	}

}