<?php

namespace App\Controllers\Items\Gakdb;

use CodeIgniter\Controller;
use App\Models\GakdbModel;
use App\Models\SpdTypeModel;

class Index extends Controller
{


  public function __construct()
  {
    $this->gakdb = new GakdbModel();
    $this->spdtypemodel = new SpdTypeModel();
  }



  public function index()
  {



    return view('items/gakdb/index');
  }


  public function DTgakdb()
  {
      $post           = $this->request->getPost();

      $totalcount     = $this->gakdb->getgakdb('count',['gakdb'],['page' => 'gakdb']+$post);
      $results        = $this->gakdb->getgakdb('all',['gakdb'],['page' => 'gakdb']+$post);
      $totalrecords   = [];
      foreach ($results as $result) {
          $alert_function = "sweetalert('".base_url()."gakdb/delete','".$result['gakdb_id']."')";
          $totalrecords[] = [
                              'options'                => '<a href="'.base_url().'gakdb/action/'.$result['gakdb_id'].'">Edit</a> | <a onclick="'.$alert_function.'" >Delete</a> | <a href="'.base_url().'gakdb/copy_action/'.$result['gakdb_id'].'" >Copy</a>',
                              'gakdb_id'               => $result['gakdb_id'],
                              'conection_box_name'     => $result['conection_box_name'],
                              'manufacturer'           => $result['manufacturer'],
                              'spdtype_id'              => $result['spdtype_id'],
                              'product_warranty'       => $result['product_warranty'],
                              'notes'                   => $result['notes'],
                          ];
      }
      $json = array(
          "draw"            => intval($post['draw']),      
          "recordsTotal"    => intval($totalcount),  
          "recordsFiltered" => intval($totalcount),
          "data"            => $totalrecords
      );      
      echo json_encode($json);

  }



  public function action($id='')
  {
    helper('form');
    
      $data['ac_dc_type'] =$this->spdtypemodel->getspdtype('all');
      if($id != '')
      {
          $result = $this->gakdb->getgakdb('row', ['gakdb'], ['id' => $id,'page' => 'gakdb']);
          
          if($result){
              $data['id']     = $result['gakdb_id'];
              $data['result'] = $result;              
          }else{
              return redirect()->to(base_url().'items/view_gakdb'); 
          }
          $data['page']   = 'Edit';
      }else
      {   
          $gakdb_count   = $this->gakdb->getgakdb_id('count','');
          $gakdb_result  = $this->gakdb->getgakdb_id('row','');
          if ($gakdb_count > 0) {
              $data['id'] = $gakdb_result['gakdb_id'] + 1;
          }else{
              $data['id'] = 1;
          }
          $data['page']   = 'Add';
      }
      if ($this->request->getMethod()=='POST')
      {
          $post = $this->request->getPost();
          $result = $this->gakdb->action($post);
          return redirect()->to(base_url().'items/view_gakdb');
      }
      

      // $data['result']   = $result;
    return view('items/gakdb/action',$data);
  }



  public function copy_action($id='')
  {
      if($id != '')
      {
        $data['ac_dc_type'] =$this->spdtypemodel->getspdtype('all');
          $result     = $this->gakdb->getgakdb('row', ['gakdb'], ['id' => $id,'page' => 'gakdb']);
          $copy_id    = $this->gakdb->getgakdb('row','');
          if($result){
              $data['id']     = $copy_id['gakdb_id']+1;
              $data['result'] = $result;              
          }else{
              return redirect()->to(base_url().'items/view_gakdb'); 
          }
          $data['page']   = 'copy';
      }
      return view('items/gakdb/action',$data);
  }

  public function delete()
  {
      $post   = $this->request->getPost();
      $result = $this->gakdb->delete_action($post['id']);
      echo "1";
  }

}