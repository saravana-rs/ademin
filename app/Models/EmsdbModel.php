<?php

namespace App\Models;

use CodeIgniter\Model;

class EmsdbModel extends Model
{
  public function getemsdb_id($type,$id)
	{
   // $db 	= \config\Database::connect();
    $query 	= $this->db->table('Emsdb');
		$query->select('emsdb_id');
		if($id !='') $query->where('emsdb_id',$id);
		$query->orderBy('emsdb_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;

  }


	public function getemsdb($type, $querydata = [], $requestdata = [], $extras = [])
  {
		if (!is_array($querydata)) {
			$querydata = [$querydata];
	  }
	
    $select = [];
    $query = $this->db->table('Emsdb em');
    if (in_array('emsdb', $querydata)) {
      $data = ['em.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }

    if(isset($requestdata['id'])) 				$query->where('em.emsdb_id', $requestdata['id']);
    if(isset($requestdata['status'])) 				$query->where("em.status", $requestdata['status']);
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='emsdb'){
				$column = ['','em.emsdb_id','em.name','em.manufacturer','em.product_warranty','em.notes' ,"em.status"];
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
					if($page=='emsdb'){					
						foreach ($searchTerms as $term) {
							$query->groupStart() 
			              ->like('em.emsdb_id', $term)
			              ->orLike('em.name', $term)
			              ->orLike('em.manufacturer', $term)
			              ->orLike('em.product_warranty', $term)
			              ->orLike('em.notes', $term)
			              ->groupEnd();
			      }
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('em.emsdb_id', 'DESC');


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

		// print_r($data);die;
		$id  	= $this->getemsdb_id('count',$data['emsdb_id']);

		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['manufacturer'])) 			$request['manufacturer'] 			= $data['manufacturer'];	
		if(isset($data['maxpower'])) 			$request['maxpower'] 			= $data['maxpower'];	
		if(isset($data['product_warranty'])) 				$request['product_warranty'] 				= $data['product_warranty'];	
		
		if ($id > '0') {
			$result = $this->db->table('Emsdb')->update($request,['emsdb_id' =>$data['emsdb_id']]);
		}else{
			$request['emsdb_id'] = $data['emsdb_id'];
			$result = $this->db->table('Emsdb')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('Emsdb')->update(['status' => '2'],['emsdb_id' => $id]);
		return true;
	}

}