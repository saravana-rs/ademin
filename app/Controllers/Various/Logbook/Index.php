<?php

namespace App\Controllers\Various\Logbook;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\LogbookModel;
use App\Models\SiteModel;
use Config\Custom; 

class Index extends Controller
{
    public function __construct()
    {
        $session    = session();
        $language   = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->config       = new Custom();
        $this->site         = new SiteModel();
        $this->logbook      = new LogbookModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('various/logbook/index',$data);
    }

    public function action()
    {
        helper('form');
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($this->request->getPost()) { 
            $post   = $this->request->getPost();
            $logbook_data   = [
                                'pvsite'    => $post['pvsite'],
                                'type'      => $post['page_type'],
                                'entry'     => $post['entry'],
                                'notes'     => $post['notes'],
                                'user_id'   => $sessionData['user_id'],
                                'mode'      => '2',
                            ];
            $result     = $this->logbook->action($logbook_data);
            $message    = 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'various/view_logbook');
        }
        $pv_site    = [];
        $sitedata   = $this->site->getsite('all', ['Site'], ['status' => '1']);

        foreach ($sitedata as $module) {

            $pv_site[$module['site_id']]  = ucfirst($module['name']);
        }
        asort($pv_site);
        $data['pvsite']     = ['' => 'Please Select']+$pv_site;
        $data['page']       = 'Add';
        $data['page_type']  = '1';
        $data['site_lang']  = $site_lang;
        return view('various/logbook/action', $data);
    }

    public function DTlogbook()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->logbook->getlogbook_list('count', ['logbook','site','user'], ['page' => 'logbook']+$post);
        $loglist        = $this->logbook->getlogbook_list('all', ['logbook','site','user'], ['page' => 'logbook']+$post);
        // print_r($loglist);exit();
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($loglist as $result) {
                
                $totalrecords[] = [
                                    'logbook_id'    => $result['logbook_id'],
                                    'pvsite'        => $result['sitename'],
                                    'date'          => $result['date'],
                                    'event'         => $this->config->eventname[$result['logbookevent_id']],
                                    'formattedentry'=> $result['entry'],
                                    'user'          => $result['u_name'],
                                    'notes'         => $result['notes'],
                                    'mode'          => $this->config->mode[$result['mode']]
                                ];
            }
        }
        $json = array(
            "draw"            => intval($post['draw']),      
            "recordsTotal"    => intval($totalcount),  
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecords
        );      
        echo json_encode($json);
    }

}
