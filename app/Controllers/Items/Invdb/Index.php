<?php

namespace App\Controllers\Items\Invdb;

use CodeIgniter\Controller;
use App\Models\InvdbModel;
use App\Models\SpdTypeModel;

class Index extends Controller
{
  public function __construct()
  {


    $session = session();
    $language = \Config\Services::language();
    $sessionData = $session->get('sitedetails');
    $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
    $language->setLocale($site_lang);
    $this->invdb = new InvdbModel();
    $this->spdtypemodel = new SpdTypeModel();
  }

  public function index()
  {


    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;
    $data['page'] = "Mountsystdb";
    return view('items/invdb/index',$data);
  }


  public function DTinvdb()
  {
    $post = $this->request->getPost();
    // print_r($post);die;
    $totalcount = $this->invdb->getinvdb('count', ['invdb'], ['page' => 'invdb'] + $post);
    $results = $this->invdb->getinvdb('all', ['invdb'], ['page' => 'invdb'] + $post);
    $totalrecords = [];
    foreach ($results as $result) {
      $alert_function = "sweetalert('" . base_url() . "items/invdb/delete','" . $result['invdb_id'] . "')";
      //   print_r($result);die;
      $ac_dc_type = $this->spdtypemodel->getspdtype('row', ['invdb'], ['id' => $result['ac_spd_type']]);
      //   print_r($ac_dc_type);die;
      $dc_spd_type = $this->spdtypemodel->getspdtype('row', ['invdb'], ['id' => $result['dc_spd_type']]);

 

      if ($result['ac_spd_type'] == 0) {
        $ac_dc_type['name'] = lang('messages.Select SPD Type');
      } elseif ($result['ac_spd_type'] == 1) {
        $ac_dc_type['name'] = lang('messages.None');
      }elseif ($result['ac_spd_type'] == 2) {
        $ac_dc_type['name'] = lang('messages.I');
      }
      elseif ($result['ac_spd_type'] == 3) {
        $ac_dc_type['name'] = lang('messages.II');
      }
      elseif ($result['ac_spd_type'] == 4) {
        $ac_dc_type['name'] = lang('messages.III');
      }
      elseif ($result['ac_spd_type'] == 5) {
        $ac_dc_type['name'] = lang('messages.I+II');
      }
      elseif ($result['ac_spd_type'] == 6) {
        $ac_dc_type['name'] = lang('messages.I+II+III');
      }


      if ($result['dc_spd_type'] == 0) {
        $dc_spd_type['name'] = lang('messages.Select SPD Type');
      } elseif ($result['dc_spd_type'] == 1) {
        $dc_spd_type['name'] = lang('messages.None');
      }elseif ($result['dc_spd_type'] == 2) {
        $dc_spd_type['name'] = lang('messages.I');
      }
      elseif ($result['dc_spd_type'] == 3) {
        $dc_spd_type['name'] = lang('messages.II');
      }
      elseif ($result['dc_spd_type'] == 4) {
        $dc_spd_type['name'] = lang('messages.III');
      }
      elseif ($result['dc_spd_type'] == 5) {
        $dc_spd_type['name'] = lang('messages.I+II');
      }
      elseif ($result['dc_spd_type'] == 6) {
        $dc_spd_type['name'] = lang('messages.I+II+III');
      }



      $totalrecords[] = [
        'options' => '<a href="' . base_url() . 'items/invdb/action/' . $result['invdb_id'] . '">' . lang('messages.Edit') . '</a> | <a onclick="' . $alert_function . '">' . lang('messages.Delete') . '</a> | <a href="' . base_url() . 'items/invdb/copy_action/' . $result['invdb_id'] . '">' . lang('messages.Copy') . '</a>',
        'invdb_id' => $result['invdb_id'],
        'name'          => $result['name'],
        'manufacturer' => $result['manufacturer'],
        'dc_max_v'    => $result['dc_max_v'],
        'pac'         => $result['pac'],
        'dc_spd_type' => $dc_spd_type['name'],
        'ac_spd_type' => $ac_dc_type['name'],
        'product_warranty' => $result['product_warranty'],
        'notes' => $result['notes'],
      ];
    }
    $json = array(
      "draw" => intval($post['draw']),
      "recordsTotal" => intval($totalcount),
      "recordsFiltered" => intval($totalcount),
      "data" => $totalrecords
    );
    echo json_encode($json);

  }



  public function action($id = '')
  {
    helper('form');


    $language = \Config\Services::language();
    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];


    $data['ac_dc_type'] = $this->spdtypemodel->getspdtype('all');




    foreach ($data['ac_dc_type'] as &$type) {
      if ($type['spdtype_id'] == 0) {
        $type['name'] = lang('messages.Select SPD Type');
      } elseif ($type['spdtype_id'] == 1) {
        $type['name'] = lang('messages.None');
      }elseif ($type['spdtype_id'] == 2) {
        $type['name'] = lang('messages.I');
      }
      elseif ($type['spdtype_id'] == 3) {
        $type['name'] = lang('messages.II');
      }
      elseif ($type['spdtype_id'] == 4) {
        $type['name'] = lang('messages.III');
      }
      elseif ($type['spdtype_id'] == 5) {
        $type['name'] = lang('messages.I+II');
      }
      elseif ($type['spdtype_id'] == 6) {
        $type['name'] = lang('messages.I+II+III');
      }

    }

    // print_r($data);
    // die;

    if ($id != '') {
      $result = $this->invdb->getinvdb('row', ['invdb'], ['id' => $id, 'page' => 'invdb']);

      if ($result) {
        $data['id'] = $result['invdb_id'];
        $data['result'] = $result;
        // print_r($result);die;   
      } else {
        return redirect()->to(base_url() . 'items/view_invdb');
      }
      $data['page'] = 'EditInvdb';
    } else {
      $invdb_count = $this->invdb->get_invdb('count', '');
      $invdb_result = $this->invdb->get_invdb('row', '');
      if ($invdb_count > 0) {
        $data['id'] = $invdb_result['invdb_id'] + 1;
      } else {
        $data['id'] = 1;
      }
      $data['page'] = 'AddInvdb';
    }
    if ($this->request->getMethod() == 'POST') {
      $post = $this->request->getPost();
      $id = $this->invdb->get_invdb('count', $post['invdb_id']);
      $result = $this->invdb->action($post);
      $message = ($id > '0') ? 'update' : 'created';
      session()->setFlashdata('message', $message);
      return redirect()->to(base_url() . 'items/view_invdb');
    }
    $data['site_lang'] = $site_lang;

    // $data['result']   = $result;
    return view('items/invdb/action', $data);
  }


  public function copy_action($id = '')
  {

    $session = session();
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;


    if ($id != '') {
      $data['ac_dc_type'] = $this->spdtypemodel->getspdtype('all');
      $result = $this->invdb->getinvdb('row', ['invdb'], ['id' => $id, 'page' => 'invdb']);

      $copy_id = $this->invdb->get_invdb('row', '');
      if ($result) {
        $data['id'] = $copy_id['invdb_id'] + 1;
        $result['name'] = $result['name'].' copy';
        $data['result'] = $result;
      } else {
        return redirect()->to(base_url() . 'items/view_invdb');
      }
      $data['page'] = 'CopyInvdb';
    }


    //   print_r($data['result']);die;
    return view('items/invdb/action', $data);
  }

  public function delete()
  {
    $post = $this->request->getPost();
    $result = $this->invdb->delete_action($post['id']);
    echo "1";
  }

}