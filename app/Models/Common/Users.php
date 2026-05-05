<?php

namespace App\Models\Common;

use CodeIgniter\Model;

class Users extends Model
{


  public function getUsers($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
      $query = $this->db->table('user u');
      if (in_array('user', $querydata)) {
          $data = ['u.*'];
          $select[] = implode(',', $data);
      }
  
      // Determine the select clause
      if (isset($extras['select'])) {
        $query->select($extras['select']);
    } else {
        $query->select(implode(',', $select));
    }
  
     
      if (isset($requestdata['user_id'])) {
          $query->where('u.user_id', $requestdata['user_id']);
      }
      if (isset($requestdata['status'])) {
          $query->where('u.status', $requestdata['status']);
      }
      if (isset($requestdata['contact_type'])) {
          $query->where('u.contact_type', $requestdata['contact_type']);
      }
      if (isset($requestdata['logged_in'])) {
          $query->where('u.logged_in', $requestdata['logged_in']);
      }
      if (isset($requestdata['username'])) {
          $query->where('u.username', $requestdata['username']);
      }
      if (isset($requestdata['password'])) {
          $query->where('u.password', $requestdata['password']);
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
  
  public function action($data){

   
    $this->db->transStart();

   
    $request = [];

  
    if(isset($data['status']))              $request['status'] = $data['status'];
    if(isset($data['contact_type']))         $request['contact_type'] = $data['contact_type'];
    if(isset($data['logged_in']))           $request['logged_in'] = $data['logged_in'];

    $actionid = isset($data['user_id']) ? $data['user_id'] : "";


    if($actionid !== ''){
        // echo "!";
        // print_r($data);die;
        $this->db->table('user')->update($request, ['user_id' => $actionid]);
        $insertid = $actionid;
    } else {
         $insertid = $this->db->table('user')->insert($request);
         // $insertid = null;
    }

    $this->db->transComplete();
    return $insertid;
  }


}