<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
	protected $db;

    public function __construct()
    {
		helper('custom'); 
		$request = service('request');
		
		$this->db = db_connect();
			
    }

    public function get_lang_list($type)
    {
    	$query 	= $this->db->table('multi_lang');
		$query->select('*');
		if($type=='count'){
			$result = $query->countAllResults();
		}else{
			$query 	= $query->get();
			if($type=='all') 		$result = $query->getResultArray();
			elseif($type=='row') 	$result = $query->getRowArray();
		}
		return $result;
    }
}