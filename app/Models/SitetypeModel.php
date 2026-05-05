<?php

namespace App\Models;

use CodeIgniter\Model;

class SitetypeModel extends Model
{
	public function get_sitetypelist($type, $querydata = [], $requestdata = [], $extras = [])
	{
		if (!is_array($querydata)) {
			$querydata = [];
		}
		
	    $select = [];
	    $query = $this->db->table('Site_type s');

	    if (in_array('sitetype', $querydata)) {
		    $data = ['s.*'];
		    $select[] = implode(',', $data);
	    }

	    if (isset($extras['select'])) {
	      $query->select($extras['select']);
	    } else {
	      $query->select(implode(',', $select));
	    }
			
		$query->orderBy('s.sitetype_id', 'ASC');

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
	    return $result;
	}
}
