<?php



namespace App\Models;



use CodeIgniter\Model;



class ConstructiontypeModel extends Model

{

  public function get_constructiontype_id($type,$id)

	{

		// $db 	= \config\Database::connect();

		$query 	= $this->db->table('Constructiontype ct');

		$query->select('constype_id');

		if($id !='') $query->where('constype_id',$id);

		$query->orderBy('constype_id' ,'DESC');

		if($type=='count'){

			$result = $query->countAllResults();

		}else{

			$query 	= $query->get();

			if($type=='all') 		$result = $query->getResultArray();

			elseif($type=='row') 	$result = $query->getRowArray();

		}

		return $result;

	}



  public function getconstructiontype($type, $querydata = [], $requestdata = [], $extras = [])

  {



    $select = [];

    $query = $this->db->table('Constructiontype ct');

    if (in_array('constructiontype', $querydata)) {

      $data = ['ct.*'];

      $select[] = implode(',', $data);

    }



    // Determine the select clause

    if (isset($extras['select'])) {

      $query->select($extras['select']);

    } else {

      $query->select(implode(',', $select));

    }



    if(isset($requestdata['status'])) 				$query->where('ct.status', $requestdata['status']);

    if(isset($requestdata['id'])) 				$query->where('ct.constype_id', $requestdata['id']);

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			if(isset($requestdata['page']) && $requestdata['page']=='spdtype'){

				$column = ['','ct.constype_id','ct.english_name',"ct.status"];

				$query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

			}

		}	

		$query->orderBy('constype_id');

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = $requestdata['search']['value'];

			if(isset($requestdata['page'])){

				$page = $requestdata['page'];				
				$searchTerms = explode(' ', $searchvalue);			
				$query->groupStart();
					if($page=='constructiontype'){					
						foreach ($searchTerms as $term) {
							$query->groupStart() 
			              ->like('ct.constype_id', $term)
			              ->orLike('ct.english_name', $term)
			              ->orLike('ct.status', $term)
			              ->groupEnd();
					   }
					}	

				$query->groupEnd();

			}			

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

      // echo $this->db->getLastQuery();die;

    return $result;

  }

  public function action($data)

	{	

		// print_r($data);die;

		$id  	= $this->get_constructiontype_id('count',$data['constype_id']);

		

		if(isset($data['english_name'])) 				$request['english_name'] 				= $data['english_name'];	

		if(isset($data['germany_name'])) 				$request['germany_name'] 				= $data['germany_name'];	

		if(isset($data['status'])) 		$request['status'] 		= $data['status'];	



		if ($id > '0') {

			$result = $this->db->table('Constructiontype')->update($request,['constype_id' =>$data['constype_id']]);

		

    }else{

			$request['constype_id'] = $data['constype_id'];

			$result = $this->db->table('Constructiontype')->insert($request);

		}

		if ($result) {

			return true;

		}else{

			return false;

		}

	}





}