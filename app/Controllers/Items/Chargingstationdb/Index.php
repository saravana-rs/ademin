<?php

namespace App\Controllers\Items\Chargingstationdb;

use CodeIgniter\Controller;
use App\Models\ChargingstationdbModel;


class Index extends Controller
{
  public function __construct()
  {

      $session    = session();
      $language   = \Config\Services::language();
      $sessionData = $session->get('sitedetails');
      $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
      $language->setLocale($site_lang);
      $this->chargingstationdbModel     = new ChargingstationdbModel();
  }

  public function index()
  {
    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;
    $data['page'] = "ChargingstationDB";
    return view('items/chargingstationdb/index',$data);
  }


  public function DTchargingstationdb()
  {

   
      $post           = $this->request->getPost();
      // print_r($post);die;
      $totalcount     = $this->chargingstationdbModel->getchargingdb('count',['chargingstationdb'],['page' => 'chargingstationdb']+$post);
      $results        = $this->chargingstationdbModel->getchargingdb('all',['chargingstationdb'],['page' => 'chargingstationdb']+$post);
      $totalrecords   = [];
      foreach ($results as $result) {
        $alert_function = "sweetalert('".base_url()."items/chargingstationdb/delete','".$result['chargingstationdb_id']."')";
        $totalrecords[] = [
                      'options' => '<a href="' . base_url() . 'items/chargingstationdb/action/' . $result['chargingstationdb_id'] . '">' . lang('messages.Edit') . '</a> | <a onclick="' . $alert_function . '">' . lang('messages.Delete') . '</a> | <a href="' . base_url() . 'items/chargingstationdb/copy_action/' . $result['chargingstationdb_id'] . '">' . lang('messages.Copy') . '</a>',

                              'chargingstationdb_id'        => $result['chargingstationdb_id'],
                              'name'                        => $result['name'],
                              'manufacturer'                => $result['manufacturer'],
                              'maxpower'                    => $result['maxpower'],
                              'product_warranty'            => $result['product_warranty'],
                              'notes'                       => $result['notes'],
                              'status'                       => $result['status'],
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
    
    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;

      if($id != '')
      {
          $result = $this->chargingstationdbModel->getchargingdb('row', ['chargingstationdb'], ['id' => $id,'page' => 'chargingstationdb']);
          
          if($result){
              $data['id']     = $result['chargingstationdb_id'];
              $data['result'] = $result;              
          }else{
              return redirect()->to(base_url().'items/chargingstationdb'); 
          }
          $data['page']   = 'EditChargingstationdb';
      }else
      {  

          $getcdhargingdb_count = $this->chargingstationdbModel->getchargingdb_id('count', ''); 
          $getcdhargingdb_result = $this->chargingstationdbModel->getchargingdb_id('row', ''); 

          if ($getcdhargingdb_count > 0) {
              $data['id'] = $getcdhargingdb_result['chargingstationdb_id'] + 1;
          }else{
              $data['id'] = 1;
          }
          $data['page']   = 'AddChargingstationdb';
      }
      if ($this->request->getMethod()=='POST')
      {
          $post = $this->request->getPost();
          $result = $this->chargingstationdbModel->action($post);
          $id = $this->chargingstationdbModel->getchargingdb_id('count', $post['chargingstationdb_id']);
          $message = ($id > '0') ? 'update' : 'created';
          session()->setFlashdata('message', $message);
          return redirect()->to(base_url().'items/view_chargingstationdb');
      }
      


    return view('items/chargingstationdb/action',$data);
  }


  public function copy_action($id='')
  {


    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;

      if($id != '')
      {
       
          $result     = $this->chargingstationdbModel->getchargingdb('row', ['chargingstationdb'], ['id' => $id,'page' => 'chargingstationdb']);
          $copy_id    = $this->chargingstationdbModel->getchargingdb('row','');
          if($result){
              $data['id']     = $copy_id['chargingstationdb_id']+1;
              $result['name'] = $result['name'].' copy';
              $data['result'] = $result;              
          }else{
              return redirect()->to(base_url().'items/view_chargingstationdb'); 
          }
          $data['page']   = 'CopyChargingstationdb';
      }
      return view('items/chargingstationdb/action',$data);
  }

  public function delete()
  {
      $post   = $this->request->getPost();
      $result = $this->chargingstationdbModel->delete_action($post['id']);
      echo "1";
  }

}