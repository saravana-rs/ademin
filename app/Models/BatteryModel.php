<?php

namespace App\Models;

use CodeIgniter\Model;

class BatteryModel extends Model
{
	public function get_batteryid($type,$id)
	{
		// $Dbgroup= 'new';
		$db 	= \config\Database::connect();
		$query 	= $db->table('Battery');
		$query->select('battery_id');
		if($id !='') $query->where('battery_id',$id);
		$query->orderBy('battery_id' , 'DESC');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
	}

	public function getbattery_list($type, $querydata = [], $requestdata = [], $extras = [])
  	{
		if (!is_array($querydata)) {
			$querydata = [];
		}
		
	    $select = [];
	    $query = $this->db->table('Battery b');

	    if (in_array('battery', $querydata)) {
		    $data = ['b.*'];
		    $select[] = implode(',', $data);
	    }
	    if (in_array('site', $querydata)) {
		    $data = ['s.name as sitename'];
		    $select[] = implode(',', $data);
		    $query->join('Site s', 's.site_id = b.site', 'left');
	    }
	    if (in_array('batterydb', $querydata)) {
		    $data = ['bd.manufacturer as typemanu, bd.name as typename'];
		    $select[] = implode(',', $data);
		    $query->join('batdb bd', 'bd.batdb_id = b.type', 'left');

	    }

	    if (isset($extras['select'])) {
	      $query->select($extras['select']);
	    } else {
	      $query->select(implode(',', $select));
	    }
	    if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
	    $query->join('Inverter in', 'FIND_IN_SET(in.inverter_id, b.inverter )', 'left');
	    $query->groupBy('in.inverter_id');
	    }

	    if(isset($requestdata['id'])) 				$query->where('b.battery_id', $requestdata['id']);
	    
			if(isset($requestdata['site_id'])) 				$query->where('b.site', $requestdata['site_id']);
		if(isset($requestdata['status'])) 			$query->where('b.status', $requestdata['status']);
			if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
				if(isset($requestdata['page']) && $requestdata['page']=='battery'){
					$column = ['','b.battery_id','s.name','b.name','b.serial_number','b.nrofbat','bd.name','','b.warranty_start','b.warranty_end','b.notes','b.bamanu','b.batype','bacap','b.basummary'];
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
						if($page=='battery'){				
							foreach ($searchTerms as $term) {
						        $query->groupStart() 
						              ->like('b.battery_id', $term)
						              ->orLike('s.name', $term)
						              ->orLike('b.name', $term)
						              ->orLike('bd.name', $term)
						              ->orLike('in.name', $term)
						              ->orLike('bd.manufacturer', $term)
						              ->orLike('b.serial_number', $term)
						              ->orLike('b.nrofbat', $term)
						              ->orLike('b.warranty_start', $term)
						              ->orLike('b.warranty_end', $term)
						              ->orLike('b.notes', $term)
						              ->orLike('b.bamanu', $term)
						              ->orLike('b.batype', $term)
						              ->orLike('b.bacap', $term)
						              ->orLike('b.basummary', $term)
						              ->groupEnd(); // Close the subgroup
						    }
						}	
					$query->groupEnd();
				}			
			}

		if(isset($requestdata['asc'])){
			$query->orderBy('b.battery_id', 'ASC');
		}else{
			$query->orderBy('b.battery_id', 'DESC');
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
		$db 	= \config\Database::connect();
		$id  	= $this->get_batteryid('count',$data['battery_id']);

		if(isset($data['site'])) 				$request['site'] 				= $data['site'];	
		if(isset($data['name'])) 				$request['name'] 				= $data['name'];	
		if(isset($data['serialnumber'])) 		$request['serial_number'] 		= $data['serialnumber'];
		if(isset($data['nrofbat'])) 			$request['nrofbat'] 			= $data['nrofbat'];
		if(isset($data['type'])) 				$request['type'] 				= $data['type'];	
		if(isset($data['inverter'])) 			$request['inverter'] 			= implode(',', $data['inverter']);	
		if(isset($data['warranty_start'])) 		$request['warranty_start'] 		= $data['warranty_start'];	
		if(isset($data['warranty_end'])) 		$request['warranty_end'] 		= $data['warranty_end'];	
		if(isset($data['notes'])) 				$request['notes'] 				= $data['notes'];	
		if(isset($data['bamanu'])) 				$request['bamanu'] 				= $data['bamanu'];	
		if(isset($data['batype'])) 				$request['batype'] 				= $data['batype'];	
		if(isset($data['bacap'])) 				$request['bacap'] 				= $data['bacap'];	
		if(isset($data['basummary'])) 			$request['basummary'] 			= $data['basummary'];
		if ($id > '0') {
			$result = $this->db->table('Battery')->update($request,['battery_id' =>$data['battery_id']]);
		}else{
			$request['battery_id'] = $data['battery_id'];
			$result = $this->db->table('Battery')->insert($request);
		}
		if ($result) {
			return true;
		}else{
			return false;
		}
	}

	public function delete_action($id='')
	{
		$result = $this->db->table('Battery')->update(['status' => '2'],['battery_id' => $id]);
		return true;
	}

	
}