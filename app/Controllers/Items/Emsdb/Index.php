<?php

namespace App\Controllers\Items\Emsdb;

use CodeIgniter\Controller;
use App\Models\EmsdbModel;


class Index extends Controller
{
    public function __construct()
    {
        $session = session();
        $language = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->emsdb = new EmsdbModel();
    }

    public function index()
    {

        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['page'] = "Emsdb";
        $data['site_lang'] = $site_lang;
        // print_r($data);die;
        return view('items/emsdb/index', $data);
    }


    public function DTemsdb()
    {
        $post = $this->request->getPost();
        // print_r($post);die;
        $totalcount = $this->emsdb->getemsdb('count', ['emsdb'], ['page' => 'emsdb'] + $post);
        $results = $this->emsdb->getemsdb('all', ['emsdb'], ['page' => 'emsdb'] + $post);
        $totalrecords = [];
        foreach ($results as $result) {


            $alert_function = "sweetalert('" . base_url() . "items/emsdb/delete','" . $result['emsdb_id'] . "')";
            $totalrecords[] = [
                'options' => '<a href="' . base_url() . 'items/emsdb/action/' . $result['emsdb_id'] . '">' . lang('messages.Edit') . '</a> | <a onclick="' . $alert_function . '">' . lang('messages.Delete') . '</a> | <a href="' . base_url() . 'items/emsdb/copy_action/' . $result['emsdb_id'] . '">' . lang('messages.Copy') . '</a>',
                'emsdb_id' => $result['emsdb_id'],
                'name' => $result['name'],
                'manufacturer' => $result['manufacturer'],
                'product_warranty' => $result['product_warranty'],
                'notes' => $result['notes'],
                'status' => $result['status'],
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


        $session = session();
        $language = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $data['site_lang'] = $site_lang;
        if ($id != '') {
            $result = $this->emsdb->getemsdb('row', ['emsdb'], ['id' => $id, 'page' => 'emsdb']);

            if ($result) {
                $data['id'] = $result['emsdb_id'];
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'items/view_emsdb');
            }
            $data['page'] = 'EditEmsdb';
        } else {

            $getcdhargingdb_count = $this->emsdb->getemsdb_id('count', '');
            $getcdhargingdb_result = $this->emsdb->getemsdb_id('row', '');

            if ($getcdhargingdb_count > 0) {
                $data['id'] = $getcdhargingdb_result['emsdb_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page'] = 'ADDEmsdb';
        }
        if ($this->request->getMethod() == 'POST') {
            $post = $this->request->getPost();

            // print_r($post);die;
            $id = $this->emsdb->getemsdb_id('count', $post['emsdb_id']);

            $message = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);

            $result = $this->emsdb->action($post);
            return redirect()->to(base_url() . 'items/view_emsdb');
        }

// print_r($data);die;

        return view('items/emsdb/action', $data);
    }

    public function copy_action($id = '')
    {


        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        if ($id != '') {

            $result = $this->emsdb->getemsdb('row', ['emsdb'], ['id' => $id, 'page' => 'emsdb']);
            $copy_id = $this->emsdb->getemsdb_id('row', '');
            if ($result) {
                $data['id'] = $copy_id['emsdb_id'] + 1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'items/view_emsdb');
            }
            $data['page'] = 'CopyEmsdb';
        }
        return view('items/emsdb/action', $data);
    }

    public function delete()
    {
        $post = $this->request->getPost();
        $result = $this->emsdb->delete_action($post['id']);
        echo "1";
    }

}