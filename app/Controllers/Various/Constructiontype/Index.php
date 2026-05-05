<?php



namespace App\Controllers\Various\Constructiontype;



use CodeIgniter\Controller;

use App\Models\InvdbModel;

use App\Models\ConstructiontypeModel;

use App\Models\LanguagemanagementModel;

use Config\Custom; 



class Index extends Controller

{

  public function __construct()

  {

    $session      = session();

    $language     = \Config\Services::language();

    $sessionData  = $session->get('sitedetails');

    $site_lang    = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';

    $language->setLocale($site_lang);

    $this->constructiontypemodel = new ConstructiontypeModel();

    $this->language = new LanguagemanagementModel();

    $this->config   = new Custom();

  }



  public function index()

  {

    $session = session();

    $sessionData = $session->get('sitedetails');

    $site_lang = $sessionData['language'];

    $data['site_lang'] = $site_lang;

    $data['page'] = "ListConstructiontype";

    return view('various/constructiontype/index',$data);

  }





  public function DTconstructiontype()

  {
      $session = session();

      $post           = $this->request->getPost();

      $totalcount     = $this->constructiontypemodel->getconstructiontype('count',['constructiontype'],['page' => 'constructiontype']+$post);

      $results        = $this->constructiontypemodel->getconstructiontype('all',['constructiontype'],['page' => 'constructiontype']+$post);

      $totalrecords   = [];

      $sessionData = $session->get('sitedetails');

      $site_lang = $sessionData['language'];

  

      foreach ($results as $result) {



        if($result['status']== '1'){

          $status= lang('messages.Active'); 

        }else{

          $status= lang('messages.Inactive'); 



        }


        if($site_lang  == "2"){
          $name =   $result['germany_name'];
        }else{
          $name =   $result['english_name'];
        }

     


          $totalrecords[] = [

                             'options' => '<a href="' . base_url() . 'various/constructiontype/action/' . $result['constype_id'] . '">' . lang('messages.Edit') . '</a>',

                              'constype_id'              => $result['constype_id'],

                              'name'                     => $name,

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



        $result               = $this->constructiontypemodel->getconstructiontype('row', ['constructiontype'], ['id' => $id,'page' => 'constructiontype']);

      

        $get_lang['get_lang'] = $this->language->get_language_word('row', ['language_management'], ['id' => $id,"type_id"=>"13"]);

        // print_r($get_lang);die;

        if($result){



          $data['id']        = $result['constype_id'];

          $data['get_lang']  = $get_lang['get_lang'];

          $data['result']    = $result;   



        }else{



          return redirect()->to(base_url().'various/view_constructiontype'); 



        }

          $data['page']   = 'ConstructiontypeEdit';

      }else{   



        $spdtype_count   = $this->constructiontypemodel->get_constructiontype_id('count','');

        $spdtype_result  = $this->constructiontypemodel->get_constructiontype_id('row','');

        if ($spdtype_count > 0) {



         $data['id'] = $spdtype_result['constype_id'] + 1;



        }else{



          $data['id'] = 1;

        }

        $data['page']   = 'ConstructiontypeAdd';

      }

      if ($this->request->getMethod()=='POST')

      {

          $post               = $this->request->getPost();

          $result             = $this->constructiontypemodel->action($post);

          $id = $this->constructiontypemodel->get_constructiontype_id('count', $post['constype_id']);

          $message = ($id > '0') ? 'update' : 'created';

          session()->setFlashdata('message', $message);

          return redirect()->to(base_url().'various/view_constructiontype');

      }

      $status_data = $this->config->status;

      $status 	= [];

      $status['']	= 'Please Select';	

      foreach ($status_data as $key => $value) {

        $status[$key] = $value; 

      }


      // print_r($status_data);die;
      $data['status'] = $status;



      $data['site_lang'] = $site_lang;

      

    return view('various/constructiontype/action',$data);

  }



}