<?php

namespace App\Models;

use CodeIgniter\Model;

class StringModel extends Model
{
	public function get_stringid($type, $id)
	{
		// $Dbgroup= 'new';
		$db = \config\Database::connect();
		$query = $db->table('String');
		$query->select('string_id');
		if ($id != '')
			$query->where('string_id', $id);
		$query->orderBy('string_id', 'DESC');
		if ($type == 'count') {
			$result = $query->countAllResults();
		} else {
			$query = $query->get();
			if ($type == 'all')
				$result = $query->getResultArray();
			elseif ($type == 'row')
				$result = $query->getRowArray();
		}
		return $result;
	}

	public function get_string_list($type, $querydata = [], $requestdata = [])
	{
		$db = \config\Database::connect();
		$select = [];
		if (in_array('string', $querydata)) {
			$data = ['s.*'];
			$select[] = implode(',', $data);
		}
		if (in_array('site', $querydata)) {
			$data = ['st.name as sitename'];
			$select[] = implode(',', $data);
		}

		$query = $this->db->table('String s');
		$query->select(implode(',', $select));
		$query->join('Site st', 's.site = st.site_id ', 'left');


		if (isset($requestdata['id']))
			$query->where('s.string_id', $requestdata['id']);
		if (isset($requestdata['site']))
			$query->where('s.site', $requestdata['site']);
		if (isset($requestdata['status']))
			$query->where('s.status', $requestdata['status']);

	

			if (!empty($requestdata['string_in_inverter']) && $requestdata['string_in_inverter'] == '1') {
				$subQueryResult = $this->db->table('Inverter')
						->select('string')
						->where('inverter_id !=', $requestdata['inverter_id'])
						->where('site', $requestdata['site_linked'])
						->where('status', '1')
						->get()
						->getResultArray();
				$pvmoduleIds = implode(',', array_column($subQueryResult, 'string'));
				if (!empty($pvmoduleIds)) {
						$query->where("NOT FIND_IN_SET(s.string_id, '$pvmoduleIds')", null, false)
									->where('s.site', $requestdata['site_linked'])
									->where('s.status', '1');
				} else {
						$query->where('s.site', $requestdata['site_linked'])
									->where('s.status', '1');
				}
		  }

		  if (isset($requestdata['string_ids']) && !empty($requestdata['string_ids'])) {
			$stringIds = explode(',', $requestdata['string_ids']);
			$query->orWhereIn('s.string_id', $stringIds);

	    }

						// print_r($requestdata);die;
						if (isset($requestdata['asc'])) {
							$query->orderBy('s.string_id', 'ASC');
					} else {
							$query->orderBy('s.string_id', 'DESC');
					}
					

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
			if (isset($requestdata['page']) && $requestdata['page'] == 'string') {
				$column = ['', 's.string_id', 'st.name', 's.name', 's.notes', 's.stpower', 's.stnrmod', 's.stinv', 's.stopt', 's.stuoc', 's.stpvmodule', 's.stsummary'];
				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}


	

		// $query->orderBy('position');
		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = $requestdata['search']['value'];
			if (isset($requestdata['page'])) {
				$page = $requestdata['page'];
				$searchTerms = explode(' ', $searchvalue);

			    $query->groupStart(); 
			    foreach ($searchTerms as $term) {
			        $query->groupStart() 
			              ->like('s.string_id', $term)
			              ->orLike('s.name', $term)
			              ->orLike('st.name', $term)
			              ->orLike('s.notes', $term)
			              ->orLike('s.stpower', $term)
			              ->orLike('s.stnrmod', $term)
			              ->orLike('s.stinv', $term)
			              ->orLike('s.stopt', $term)
			              ->orLike('s.stuoc', $term)
			              ->orLike('s.stpvmodule', $term)
			              ->orLike('s.stsummary', $term)
			              ->groupEnd(); 
			    }
			    $query->groupEnd();
			}
		}



		if ($type == 'count') {
			$result = $query->countAllResults();
		} else {
			$query = $query->get();

			if ($type == 'all')
				$result = $query->getResultArray();
			elseif ($type == 'row')
				$result = $query->getRowArray();
		}	



		// $lastQuery = $this->db->getLastQuery();
		// echo $lastQuery; die;

		return $result;
	}

	public function action($data)
	{
		$db = \config\Database::connect();
		$id = $this->get_stringid('count', $data['id']);
		// print_r($id);exit();
		if (isset($data['site']))		$request['site'] 		= $data['site'];
		if (isset($data['name']))		$request['name'] 		= $data['name'];
		if (isset($data['notes']))		$request['notes'] 		= $data['notes'];
		if (isset($data['stpower']))	$request['stpower'] 	= $data['stpower'];
		if (isset($data['stnrmod']))	$request['stnrmod'] 	= $data['stnrmod'];
		if (isset($data['stinv'])) 		$request['stinv'] 		= $data['stinv'];
		if (isset($data['stopt']))  	$request['stopt'] 		= $data['stopt'];
		if (isset($data['stuoc'])) 		$request['stuoc'] 		= $data['stuoc'];
		if (isset($data['stpvmodule'])) $request['stpvmodule'] 	= $data['stpvmodule'];
		if (isset($data['stsummary']))	$request['stsummary'] 	= $data['stsummary'];
		if (isset($data['quantity']))	$request['quantity'] 	= $data['quantity'];
		if (isset($data['type']))		$request['type'] 		= $data['type'];
		if (isset($data['supplier']))	$request['supplier'] 	= $data['supplier'];
		if ($id > '0') {
			$result = $this->db->table('String')->update($request, ['string_id' => $data['id']]);
		} else {
			$request['string_id'] = $data['id'];
			$result = $this->db->table('String')->insert($request);
		}
		if ($result) {
			return true;
		} else {
			return false;
		}
	}

	public function delete_action($id = '')
	{
		$result = $this->db->table('String')->update(['status' => '2'], ['string_id' => $id]);
		$result = $this->db->table('Pvmodule')->update(['status' => '2'], ['string_id' => $id]);
		return true;
	}
}