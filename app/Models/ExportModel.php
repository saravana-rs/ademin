<?php

namespace App\Models;

use CodeIgniter\Model;

class ExportModel extends Model
{

	public function getexport_list($type, $querydata = [], $requestdata = [], $extras = [])
  	{
		if (!is_array($querydata)) {
			$querydata = [];
		}
		
	    $select = [];
	    $query = $this->db->table('Logbook_download l');

	    if (in_array('logbook', $querydata)) {
		    $data = ['l.*'];
		    $select[] = implode(',', $data);
	    }
	    if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		    $query->join('Site s', 's.site_id = l.site', 'left');
	    }
	    if (in_array('user', $querydata)) {
		    $data = ['u.username as u_name'];
		    $select[] = implode(',', $data);
		    $query->join('user u', 'u.user_id = l.userid', 'left');

	    }

	    if (isset($extras['select'])) {
	      $query->select($extras['select']);
	    } else {
	      $query->select(implode(',', $select));
	    }


			if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
				if(isset($requestdata['page']) && $requestdata['page']=='export'){
					$column = ['l.logdown_id ','s.name','u.username','l.filegeneratedtime'];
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
						if($page=='export'){					
							$query->like('l.logdown_id', $searchvalue);							
							$query->orLike('s.name', $searchvalue);
							$query->orLike('u.username', $searchvalue);
						}	
					$query->groupEnd();
				}			
			}
		$query->orderBy('l.logdown_id', 'DESC');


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
	
		if(isset($data['userid'])) 				$request['userid'] 				= $data['userid'];	
		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['date'])) 				$request['filegeneratedtime'] 	= $data['date'];	
		
		$result = $this->db->table('Logbook_download')->insert($request);
		
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	
}