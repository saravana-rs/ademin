<?php

namespace App\Models;

use CodeIgniter\Model;

class LogbookModel extends Model
{
	public function get_logbookid($type,$id)
    {
    	$query 	= $this->db->table('Logbook');
		$query->select('logbook_id');
		if($id !='') $query->where('logbook_id',$id);
		$query->orderBy('logbook_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }

	public function getlogbook_list($type, $querydata = [], $requestdata = [], $extras = [])
  	{
		if (!is_array($querydata)) {
			$querydata = [];
		}
		
	    $select = [];
	    $query = $this->db->table('Logbook lb');

	    if (in_array('logbook', $querydata)) {
		    $data = ['lb.*'];
		    $select[] = implode(',', $data);
	    }
	    if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		    $query->join('Site s', 's.site_id = lb.pvsite', 'left');
	    }
	    if (in_array('user', $querydata)) {
		    $data = ['u.username as u_name'];
		    $select[] = implode(',', $data);
		    $query->join('user u', 'u.user_id = lb.user_id', 'left');
	    }
	    if (isset($extras['select'])) {
	      $query->select($extras['select']);
	    } else {
	      $query->select(implode(',', $select));
	    }
		
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page']) && $requestdata['page']=='logbook'){
				$column = ['lb.logbook_id','s.name','lb.date','lb.logbookevent_id','lb.entry','u.username','lb.notes','lb.mode'];
				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}	
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			if(isset($requestdata['page'])){
				$page = $requestdata['page'];				
				$searchTerms = explode(' ', $searchvalue);			
				$query->groupStart();
					if($page=='logbook'){	
						foreach ($searchTerms as $term) {
							$query->groupStart() 
					              ->like('lb.logbook_id', $term)
					              ->orLike('s.name', $term)
					              ->orLike('lb.date', $term)
					              ->orLike('lb.entry', $term)
					              ->orLike('u.username', $term)
					              ->groupEnd();
					    }				
					}	
				$query->groupEnd();
			}			
		}
		$query->orderBy('lb.logbook_id', 'DESC');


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
		$db 	= \config\Database::connect();
		$date 	= date("Y-m-d H:i:s");
		// print_r($data);exit();

		if(isset($data['pvsite'])) 				$request['pvsite'] 				= $data['pvsite'];	
		if(isset($data['type'])) 				$request['logbookevent_id	'] 	= $data['type'];	
		if(isset($data['entry'])) 				$request['entry'] 				= $data['entry'];	
		if(isset($data['user_id'])) 			$request['user_id'] 			= $data['user_id'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['mode'])) 				$request['mode'] 				= $data['mode'];
		$request['date']  	= $date;
		$result = $this->db->table('Logbook')->insert($request);

		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('mountsyst')->update(['status' => '2'],['mountsyst_id' => $id]);
		return true;
	}

	
}