<?php

namespace App\Models;

use CodeIgniter\Model;

class LanguagemanagementModel extends Model
{

  public function get_language_word($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    $query = $this->db->table('language_management lm');
    if (in_array('language_management', $querydata)) {
      $data = ['lm.*'];
      $select[] = implode(',', $data);
    }
    if(isset($requestdata['language_id'])) 					$query->where('lm.language_id', $requestdata['language_id']);
    if(isset($requestdata['type_id'])) 					$query->where('lm.type_id', $requestdata['type_id']);
    if(isset($requestdata['status'])) 					$query->where('lm.status', $requestdata['status']);
    if(isset($requestdata['english_language_name'])) 					$query->where('lm.english_language_name', $requestdata['english_language_name']);
    if(isset($requestdata['german_language_name'])) 					$query->where('lm.german_language_name', $requestdata['german_language_name']);
    // Determine the select german_language_name
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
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
    //   echo $this->db->getLastQuery();die;
    return $result;
  }



  public function action($data)
	{	
		$id  	                 =   $request['language_id']    = $data['language_id'];
		if(isset($data['name'])) 	 $request['name'] 		      = $data['name'];	
		if(isset($data['status'])) $request['status'] 	      = $data['status'];	
		if(isset($data['type_id']))   $request['type_id'] 	        = $data['type_id'];	
		if(isset($data['german_language_name']))   $request['german_language_name'] 	        = $data['german_language_name'];	
		if(isset($data['english_language_name']))   $request['english_language_name'] 	        = $data['english_language_name'];	
		if ($id > '0') {
			$result = $this->db->table('language_management')->update($request,['language_id' =>$data['language_id']]);
		}else{
			$request['language_id'] = $data['language_id'];
			$result = $this->db->table('language_management')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

}