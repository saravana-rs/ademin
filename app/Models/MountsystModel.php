<?php

namespace App\Models;

use CodeIgniter\Model;

class MountsystModel extends Model
{
	public function get_mountsystid($type,$id)
	{
		// $Dbgroup= 'new';
		$db 	= \config\Database::connect();
		$query 	= $db->table('mountsyst');
		$query->select('mountsyst_id');
		if($id !='') $query->where('mountsyst_id',$id);
		$query->orderBy('mountsyst_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}

	public function getmountsyst_list($type, $querydata = [], $requestdata = [], $extras = [])
  	{
		if (!is_array($querydata)) {
			$querydata = [];
		}
		
	    $select = [];
	    $query = $this->db->table('mountsyst mt');

	    if (in_array('mountsyst', $querydata)) {
		    $data = ['mt.*'];
		    $select[] = implode(',', $data);
	    }
	    if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		    $query->join('Site s', 's.site_id = mt.site', 'left');
	    }
	    if (in_array('mountsystdb', $querydata)) {
		    $data = ['mbd.manufacturer as typemanu,mbd.name as typename'];
		    $select[] = implode(',', $data);
		    $query->join('mountsystdb mbd', 'mbd.mountsystdb_id = mt.type', 'left');

	    }
	    if (in_array('contact', $querydata)) {
		    $data = ['c.name as contactname'];
		    $select[] = implode(',', $data);
		    $query->join('Contact c', 'c.contact_id = mt.supplier', 'left'); 
	    }

	    if (isset($extras['select'])) {
	      $query->select($extras['select']);
	    } else {
	      $query->select(implode(',', $select));
	    }
			
	    if(isset($requestdata['id'])) 				$query->where('mt.mountsyst_id', $requestdata['id']);
			if(isset($requestdata['site_id'])) 				$query->where('mt.site', $requestdata['site_id']);
		if(isset($requestdata['status'])) 			$query->where('mt.status', $requestdata['status']);
			if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
				if(isset($requestdata['page']) && $requestdata['page']=='mountsyst'){
					$column = ['','mt.mountsyst_id','s.name','mbd.name','mt.name','c.name','mt.warranty_start','mt.warranty_end','mt.notes','mt.msmanu','mt.mstype','mt.mssummary'];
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
				    foreach ($searchTerms as $term) {
				        $query->groupStart() 
				              ->like('mt.mountsyst_id', $term)
				              ->orLike('s.name', $term)
				              ->orLike('mbd.name', $term)
				              ->orLike('mbd.manufacturer', $term)
				              ->orLike('mt.name', $term)
				              ->orLike('c.name', $term)
				              ->orLike('mt.warranty_start', $term)
				              ->orLike('mt.warranty_end', $term)
				              ->orLike('mt.notes', $term)
				              ->orLike('mt.msmanu', $term)
				              ->orLike('mt.mstype', $term)
				              ->orLike('mt.mssummary', $term)
				              ->groupEnd(); // Close the subgroup
				    }
				    $query->groupEnd();			
				}			
			}
		$query->orderBy('mt.mountsyst_id', 'DESC');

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
		$id  	= $this->get_mountsystid('count',$data['mountsyst_id']);

		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['type'])) 				$request['type'] 				= $data['type'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['supplier'])) 			$request['supplier'] 			= $data['supplier'];	
		if(isset($data['warranty_start'])) 		$request['warranty_start'] 		= $data['warranty_start'];	
		if(isset($data['warranty_end'])) 		$request['warranty_end'] 		= $data['warranty_end'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['msmanu'])) 				$request['msmanu'] 				= $data['msmanu'];	
		if(isset($data['mstype'])) 				$request['mstype'] 				= $data['mstype'];	
		if(isset($data['mssummary'])) 			$request['mssummary'] 			= $data['mssummary'];
		if ($id > '0') {
			$result = $this->db->table('mountsyst')->update($request,['mountsyst_id' =>$data['mountsyst_id']]);
		}else{
			$request['mountsyst_id'] = $data['mountsyst_id'];
			$result = $this->db->table('mountsyst')->insert($request);
		}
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