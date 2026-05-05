<?php

namespace App\Models;

use CodeIgniter\Model;

class BatcouplingModel extends Model
{

  
	// public function getbatcoupling($type, $querydata = [], $requestdata = [], $extras = [])
  // {

  //   $select = [];
  //   $query = $this->db->table('batcoupling batc');
  //   if (in_array('batcoupling', $querydata)) {
  //     $data = ['batc.*'];
  //     $select[] = implode(',', $data);
  //   }

  //   // Determine the select clause
  //   if (isset($extras['select'])) {
  //     $query->select($extras['select']);
  //   } else {
  //     $query->select(implode(',', $select));
  //   }


  //   if(isset($requestdata['id'])) 				$query->where('batc.batcoupling_id', $requestdata['id']);
	// 	if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
	// 		if(isset($requestdata['page']) && $requestdata['page']=='batcoupling'){
	// 			$column = ['','batc.name','batc.batcoupling_id','batc.name','gdb.status'];
	// 			$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
	// 		}
	// 	}	
	// 	// $query->orderBy('position');
	// 	if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
	// 		$searchvalue = $requestdata['search']['value'];
	// 		if(isset($requestdata['page'])){
	// 			$page = $requestdata['page'];				
	// 			$query->groupStart();
	// 				if($page=='batcoupling'){					
	// 					$query->like('batc.batcoupling_id', $searchvalue);							
	// 					$query->orLike('batc.name', $searchvalue);
	// 					$query->orLike('batc.type_id', $searchvalue);
	// 				}	
	// 			$query->groupEnd();
	// 		}			
	// 	}
	// 	$query->orderBy('batc.batcoupling_id', 'DESC');


  //   if ($type == 'count') {
  //     $result = $query->countAllResults();
  //   } else {
  //     $query = $query->get();

  //     if ($type == 'all') {
  //       $result = $query->getResultArray();
  //     } elseif ($type == 'row') {
  //       $result = $query->getRowArray();
  //     }
  //   }


  //   //   echo $this->db->getLastQuery();die;
  //   return $result;
  // }





  public function getbatcoupling($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    $query = $this->db->table('batcoupling batc');
    if (in_array('batcoupling', $querydata)) {
      $data = ['batc.*'];
      $select[] = implode(',', $data);
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }

    if(isset($requestdata['batcoupling_id'])) 					$query->where('batc.batcoupling_id', $requestdata['batcoupling_id']);
    if(isset($requestdata['name'])) 					$query->where('batc.name', $requestdata['name']);
    if(isset($requestdata['status'])) 					$query->where('batc.status', $requestdata['status']);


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



  


}