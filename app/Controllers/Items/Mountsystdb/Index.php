<?php

namespace App\Controllers\Items\Mountsystdb;

use CodeIgniter\Controller;
use App\Models\MountsystdbModel;
use App\Models\SpdTypeModel;

class Index extends Controller
{


  public function __construct()
  {
    // helper('custom_helper');
    $this->mountsystdb = new MountsystdbModel();
    $this->spdtypemodel = new SpdTypeModel();
  
    $session    = session();
    $language   = \Config\Services::language();
    $sessionData = $session->get('sitedetails');
    $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
    $language->setLocale($site_lang);

  }



  public function index()
  {


    $session     = session();
    $sessionData = $session->get('sitedetails');
    $site_lang   = $sessionData['language'];
    $data['site_lang'] = $site_lang;
    $data['page']="Mountsystdb";
    return view('items/mountsystdb/index',$data);
  }


  public function DTmountsystdb()
  {
      $post           = $this->request->getPost();  
      $totalcount     = $this->mountsystdb->getmountsystdb('count',['mountsystdb'],['page' => 'mountsystdb']+$post);
      $results        = $this->mountsystdb->getmountsystdb('all',['mountsystdb'],['page' => 'mountsystdb']+$post);
      $totalrecords   = [];
      foreach ($results as $result) {
          $alert_function = "sweetalert('".base_url()."items/mountsystdb/delete','".$result['mountsystdb_id']."')";
          $totalrecords[] = [
                              'options'                   =>'<a href="'.base_url().'items/mountsystdb/action/'.$result['mountsystdb_id'].'">'.lang('messages.Edit').'</a> | 
 <a href="#" onclick="'.$alert_function.'">'.lang('messages.Delete').'</a> | 
 <a href="'.base_url().'items/mountsystdb/copy_action/'.$result['mountsystdb_id'].'">'.lang('messages.Copy').'</a>',
                              'mountsystdb_id'            => $result['mountsystdb_id'],
                              'manufacturer'              => $result['manufacturer'],
                              'name'                      => $result['name'],
                              'product_warranty'          => $result['product_warranty'],
                              'notes'                     => $result['notes'],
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


      
    $language   = \Config\Services::language();
    $session    = session();
    $sessionData= $session->get('sitedetails');
    $site_lang  = $sessionData['language'];

  
      if($id != '')
      {
          $result = $this->mountsystdb->getmountsystdb('row', ['mountsystdb'], ['id' => $id,'page' => 'mountsystdb']);
          
          if($result){
              $data['id']     = $result['mountsystdb_id'];
              $data['result'] = $result;              
          }else{
              return redirect()->to(base_url().'items/view_mountsystdb'); 
          }
          $data['page']   = 'EditMountsystdb';
      }else
      {   
          $mountsystdb_count   = $this->mountsystdb->getmountsystdb_id('count','');
          $mountsystdb_result  = $this->mountsystdb->getmountsystdb_id('row','');
          if ($mountsystdb_count > 0) {
              $data['id'] = $mountsystdb_result['mountsystdb_id'] + 1;
          }else{
              $data['id'] = 1;
          }
          $data['page']   = 'AddMountsystdb';
      }
      if ($this->request->getMethod()=='POST')
      {
          $post = $this->request->getPost();
          $id     = $this->mountsystdb->getmountsystdb_id('count',$post['mountsystdb_id']);
          $result = $this->mountsystdb->action($post);
          $message    = ($id > '0') ? 'update' : 'created';
          session()->setFlashdata('message', $message);
          return redirect()->to(base_url().'items/view_mountsystdb');
      }
      $data['site_lang'] = $site_lang;
    //   print_r($data['site_lang']);die;
    return view('items/mountsystdb/action',$data);
  }



  public function copy_action($id='')
  {


    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;

      if($id != '')
      {
        $data['ac_dc_type'] =$this->spdtypemodel->getspdtype('all');
          $result     = $this->mountsystdb->getmountsystdb('row', ['mountsystdb'], ['id' => $id,'page' => 'mountsystdb']);
          $copy_id    = $this->mountsystdb->getmountsystdb('row','');
          if($result){
              $data['id']     = $copy_id['mountsystdb_id']+1;
              $result['name'] = $result['name'].' copy';
              $data['result'] = $result;              
          }else{
              return redirect()->to(base_url().'items/view_mountsystdb'); 
          }
          $data['page']   = 'CopyMountsystdb';
      }
      return view('items/mountsystdb/action',$data);
  }

  public function delete()
  {
      $post   = $this->request->getPost();
      $result = $this->mountsystdb->delete_action($post['id']);
      echo "1";
  }

}