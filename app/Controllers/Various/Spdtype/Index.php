<?php

namespace App\Controllers\Various\Spdtype;

use CodeIgniter\Controller;
use App\Models\InvdbModel;
use App\Models\SpdTypeModel;
use App\Models\LanguagemanagementModel;

class Index extends Controller
{
  public function __construct()
  {
    $session      = session();
    $language     = \Config\Services::language();
    $sessionData  = $session->get('sitedetails');
    $site_lang    = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
    $language->setLocale($site_lang);
    $this->spdtypemodel = new SpdTypeModel();
    $this->language = new LanguagemanagementModel();
  }

  public function index()
  {
    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;
    $data['page'] = "ListingSPDType";
    return view('various/spdtype/index',$data);
  }


  public function DTspdtype()
  {
      $post           = $this->request->getPost();
      $totalcount     = $this->spdtypemodel->getspdtype('count',['spdtype'],['page' => 'spdtype']+$post);
      $results        = $this->spdtypemodel->getspdtype('all',['spdtype'],['page' => 'spdtype']+$post);
      $totalrecords   = [];
      foreach ($results as $result) {

        if($result['status']== '1'){
          $status= lang('messages.Active'); 
        }else{
          $status= lang('messages.Inactive'); 

        }

          $totalrecords[] = [
                             'options' => '<a href="' . base_url() . 'various/spdtype/action/' . $result['spdtype_id'] . '">' . lang('messages.Edit') . '</a>',
                              'spdtype_id'               => $result['spdtype_id'],
                              'name'                     => $result['name'],
                              'status'                   => $status,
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
    
      if($id != ''){

        $result               = $this->spdtypemodel->getspdtype('row', ['spdtype'], ['id' => $id,'page' => 'spdtype']);
      
        $get_lang['get_lang'] = $this->language->get_language_word('row', ['language_management'], ['id' => $id,"type_id"=>"13"]);
        // print_r($get_lang);die;
        if($result){

          $data['id']        = $result['spdtype_id'];
          $data['get_lang']  = $get_lang['get_lang'];
          $data['result']    = $result;   

        }else{

          return redirect()->to(base_url().'various/view_spdtype'); 

        }
          $data['page']   = 'SPDTypeEdit';
      }else{   

        $spdtype_count   = $this->spdtypemodel->get_spdtype_id('count','');
        $spdtype_result  = $this->spdtypemodel->get_spdtype_id('row','');
        if ($spdtype_count > 0) {

         $data['id'] = $spdtype_result['spdtype_id'] + 1;

        }else{

          $data['id'] = 1;
        }
        $data['page']   = 'SPDTypeAdd';
      }
      if ($this->request->getMethod()=='POST')
      {
          $post               = $this->request->getPost();
          $post['type']       = "13";
          $result             = $this->spdtypemodel->action($post);
          $post['language_id']= $post['spdtype_id'];
          $id = $this->spdtypemodel->get_spdtype_id('count', $post['spdtype_id']);
          $message = ($id > '0') ? 'update' : 'created';
          session()->setFlashdata('message', $message);
          return redirect()->to(base_url().'various/view_spdtype');
      }


      $data['site_lang'] = $site_lang;
      
    return view('various/spdtype/action',$data);
  }

}