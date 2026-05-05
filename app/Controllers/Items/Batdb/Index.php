<?php

namespace App\Controllers\Items\Batdb;

use CodeIgniter\Controller;
use App\Models\BattechModel;
use App\Models\DecisionModel;
use App\Models\BatcouplingModel;
use App\Models\BatdbModel;

class Index extends Controller
{
    public function __construct()
    {
        $this->batcoupling = new BatcouplingModel();
        $this->battech = new BattechModel();
        $this->decision = new DecisionModel();
        $this->batdt = new BatdbModel();
        $session = session();
        $language = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);

    }

    public function index()
    {



        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        $data['page'] = "Batdb";
        return view('items/batdb/index',$data);
    }


    public function DTbatdb()
    {
        $post = $this->request->getPost();
        // print_r($post);die;
        $totalcount = $this->batdt->getbatdb('count', ['batdb'], ['page' => 'batdb'] + $post);
        $results = $this->batdt->getbatdb('all', ['batdb'], ['page' => 'batdb'] + $post);
        $totalrecords = [];
        foreach ($results as $result) {
            $alert_function = "sweetalert('" . base_url() . "items/batdb/delete','" . $result['batdb_id'] . "')";
            //  print_r($result);die;
            $totalrecords[] = [
               'options' => '<a href="' . base_url() . 'items/batdb/action/' . $result['batdb_id'] . '">' . lang('messages.Edit') . '</a> | ' 
            . '<a onclick="' . $alert_function . '">' . lang('messages.Delete') . '</a> | ' 
            . '<a href="' . base_url() . 'items/batdb/copy_action/' . $result['batdb_id'] . '">' . lang('messages.Copy') . '</a>',
                'batdb_id' => $result['batdb_id'],
                'name' => $result['name'],
                'manufacturer' => $result['manufacturer'],
                'nominal_capacity' => $result['nominal_capacity'],
                'voltage' => $result['voltage'],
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
        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;

        // print_r($id);die;
        helper('form');

        $data['battech'] = $this->battech->getbattech('all');
        // print_r($data);die;
        $data['batcoupling'] = $this->batcoupling->getbatcoupling('all');
        $data['decision'] = $this->decision->getdecision('all');

        if ($id != '') {
            $result = $this->batdt->getbatdb('row', ['batdb'], ['id' => $id, 'page' => 'batdb']);

            if ($result) {
                $data['id'] = $result['batdb_id'];
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'items/view_batdb');
            }
            $data['page'] = 'EditBatterydb';
        } else {

            $batdb_count = $this->batdt->getbatdb_id('count', '');
            $batdb_result = $this->batdt->getbatdb_id('row', '');

            if ($batdb_count > 0) {
                $data['id'] = $batdb_result['batdb_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page'] = 'Addbatterydb';
        }
        if ($this->request->getMethod() == 'POST') {
            $post = $this->request->getPost();



            $post = $this->request->getPost();
            $id = $this->batdt->getbatdb_id('count', $post['batdb_id']);
            $result = $this->batdt->action($post);
            $message = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url() . 'items/view_batdb');
        }



        return view('items/batdb/action', $data);
    }



    public function copy_action($id = '')
    {

        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;


        if ($id != '') {
            $data['battech'] = $this->battech->getbattech('all');
            $data['batcoupling'] = $this->batcoupling->getbatcoupling('all');
            $data['decision'] = $this->decision->getdecision('all');
            $result = $this->batdt->getbatdb('row', ['batdb'], ['id' => $id, 'page' => 'batdb']);
            $batdb_result = $this->batdt->getbatdb_id('row', '');
            if ($result) {
                $data['id'] = $batdb_result['batdb_id'] + 1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'items/view_invdb');
            }
            $data['page'] = 'CopybatteryDB';
        }
        return view('items/batdb/action', $data);
    }

    public function delete()
    {
        $post = $this->request->getPost();
        $result = $this->batdt->delete_action($post['id']);
        echo "1";
    }

}