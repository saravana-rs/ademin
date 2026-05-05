<?php

namespace App\Controllers\Project\chargingstation;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\ChargingstationModel;
use App\Models\ChargingstationdbModel;
use App\Models\LogbookModel;

class Index extends Controller
{
    public function __construct()
    {
        $session    = session();
        $language   = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->contact      = new ContactModel();
        $this->site         = new SiteModel();
        $this->chargingstation  = new ChargingstationModel();
        $this->chargingstationdb= new ChargingstationdbModel();
        $this->logbook      = new LogbookModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('project/chargingstation/index',$data);
    }


    public function action($id='')
    {
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($this->request->getPost()) {
            $post       = $this->request->getPost();
            $id         = $this->chargingstation->get_chargingstationid('count',$post['chargingstation_id']);
            $results    = $this->chargingstationdb->getchargingdb('row', ['chargingstationdb'],['id' => $post['type']]);
            if (count($results) > 0) {
                $post['csmanu']     = $results['manufacturer'];
                $post['cstype']     = $results['name'];
                $post['csmaxpower'] = $results['maxpower'];
                $post['cssummary']  = $post['name'].' '.$post['csmanu'].' '.$post['cstype'];
            }
            $old_data   = $this->chargingstation->get_chargingstation_list('row', ['chargingstation'], ['id' => $post['chargingstation_id']]);
            $result     = $this->chargingstation->action($post);
            // print_r($post);exit();
            $sitedata   = $this->site->getsite('row',['site'],['site_id' => $post['site']]);
            $sitename   = $sitedata['name'];
            $typedata   = $this->chargingstationdb->getchargingdb('row', ['chargingstationdb'], ['id' => $post['type']]);
            $typename   = $typedata['name'];
            $contactdata= $this->contact->get_contact_list('row',['contact'],['id' => $post['supplier'], 'type' => '3']);
            $contactname= $contactdata['name'];
            $site_name  = (isset($old_data['site']) && ($old_data['site'] != $post['site'])) ? '<b>'.$sitename.'</b>' : $sitename;
            $name       = (isset($old_data['name']) && ($old_data['name'] != $post['name'])) ? '<b>'.$post['name'].'</b>' : $post['name'];
            $typename   = (isset($old_data['type']) && ($old_data['type'] != $post['type'])) ? '<b>'.$typename.'</b>' : $typename;
            $fuse       = (isset($old_data['fuse']) && ($old_data['fuse'] != $post['fuse'])) ? '<b>'.$post['fuse'].'</b>' : $post['fuse'];
            $supplier   = (isset($old_data['supplier']) && ($old_data['supplier'] != $post['supplier'])) ? '<b>'.$post['supplier'].'</b>' : $post['supplier'];
            $warranty_start = (isset($old_data['warranty_start']) && ($old_data['warranty_start'] != $post['warranty_start'])) ? '<b>'.$post['warranty_start'].'</b>' : $post['warranty_start'];
            $warranty_end   = (isset($old_data['warranty_end']) && ($old_data['warranty_end'] != $post['warranty_end'])) ? '<b>'.$post['warranty_end'].'</b>' : $post['warranty_end'];
            $notes      = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>'.$post['notes'].'</b>' : $post['notes'];
            $csmanu     = (isset($old_data['csmanu']) && ($old_data['csmanu'] != $post['csmanu'])) ? '<b>'.$post['csmanu'].'</b>' : $post['csmanu'];
            $cstype     = (isset($old_data['cstype']) && ($old_data['cstype'] != $post['cstype'])) ? '<b>'.$post['cstype'].'</b>' : $post['cstype'];
            $csmaxpower = (isset($old_data['csmaxpower']) && ($old_data['csmaxpower'] != $post['csmaxpower'])) ? '<b>'.$post['csmaxpower'].'</b>' : $post['csmaxpower'];
            $cssummary  = (isset($old_data['cssummary']) && ($old_data['cssummary'] != $post['cssummary'])) ? '<b>'.$post['cssummary'].'</b>' : $post['cssummary'];
            $post_data      = [
                                'chargingstation_id'=> $post['chargingstation_id'],
                                'pvsite'            => $site_name,
                                'name'              => $name,
                                'type'              => $typename,
                                'fuse'              => $fuse,
                                'supplier'          => $supplier,
                                'warranty_start'    => $warranty_start,
                                'warranty_end'      => $warranty_end,
                                'notes'             => $notes,
                                'csManu'            => $csmanu,
                                'csType'            => $cstype,
                                'csMaxpower'        => $csmaxpower,
                                'csSummary'         => $cssummary,
                            ];
            $logbook_data   = [
                                'pvsite'    => $post['site'],
                                'type'      => $post['page_type'],
                                'entry'     => json_encode($post_data, JSON_UNESCAPED_SLASHES),
                                'user_id'   => $sessionData['user_id'],
                                'mode'      => '1',
                            ];
            $log    = $this->logbook->action($logbook_data);
            $message    = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'project/chargingstation');
        }
        helper('form');
        if ($id != '') {
            $result = $this->chargingstation->get_chargingstation_list('row', ['chargingstation'], ['id' => $id]);
            if($result){
                $data['id']     = $result['chargingstation_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/chargingstation'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $chargingstation_count    = $this->chargingstation->get_chargingstationid('count','');
            $chargingstation_result   = $this->chargingstation->get_chargingstationid('row','');
            if ($chargingstation_count > 0) {
                $data['id'] = $chargingstation_result['chargingstation_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
        }
        $pv_site    = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->chargingstationdb->getchargingdb('all', ['chargingstationdb'], ['status' => '1']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact', 'type' => '3']);
        // print_r($typedata);exit();
        foreach ($sitedata as $module) {
            $pv_site[]  = [
                            'id'    => $module['site_id'],
                            'name'  => ucfirst($module['name']),
                            'date'  => $module['site_startup_date'],
                        ];
        }
        foreach ($typedata as $module) {

            $type[]     = [
                            'id'      => $module['chargingstationdb_id'],
                            'name'    => ucfirst($module['manufacturer']).' '.$module['name'],
                            'warrant' => $module['product_warranty'],
                        ];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }
        // usort($pv_site, function($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // });
        // asort($type);
        // asort($contacts);

        $data['type']           = $type;
        $data['pvsite']         = $pv_site;
        $data['contacts']       = ['' => 'Please Select']+$contacts;
        $data['site_lang']      = $site_lang;
        // $data['result'] = $result;
        // print_r($data);exit();

        return view('project/chargingstation/action', $data);
        // return view('add');
    }
    
    public function DTchargingstation()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->chargingstation->get_chargingstation_list('count', ['chargingstation','site','contact','chargingstationdb'], ['page' => 'chargingstation','status' => '1']+$post);
        $chargingstationlist    = $this->chargingstation->get_chargingstation_list('all', ['chargingstation','site','contact','chargingstationdb'], ['page' => 'chargingstation','status' => '1']+$post);
        // print_r($chargingstationlist);exit();
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($chargingstationlist as $result) {
                $alert_function = "sweetalert('".base_url()."project/chargingstation/delete','".$result['chargingstation_id']."')";
                $totalrecords[] = [
                                    'options'   => '<a href="'.base_url().'project/chargingstation/action/'.$result['chargingstation_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'project/chargingstation/copy_action/'.$result['chargingstation_id'].'" >'.lang('messages.Copy').'</a>',
                                    'chargingstation_id'  => $result['chargingstation_id'],
                                    'pvsite'        => $result['sitename'],
                                    'type'          => $result['typemanu'].' '.$result['csd_name'],
                                    'name'          => $result['name'],
                                    'fuse'          => $result['fuse'],
                                    'supplier'      => $result['contactname'],
                                    'w_start'       => $result['warranty_start'],
                                    'w_end'         => $result['warranty_end'],
                                    'notes'         => $result['notes'],
                                    'csmanu'        => $result['csmanu'],
                                    'cstype'        => $result['cstype'],
                                    'csmaxpower'    => $result['csmaxpower'],
                                    'cssummary'     => $result['cssummary'],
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

    public function copy_action($id='')
    {   
        helper('form');
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if($id != '')
        {
            $result     = $this->chargingstation->get_chargingstation_list('row', ['chargingstation'], ['id' => $id]);
            $copy_id    = $this->chargingstation->get_chargingstationid('row','');
            if($result){
                $data['id']     = $copy_id['chargingstation_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/chargingstation'); 
            }
            $data['page']       = 'Copy';
            $data['page_type']  = '4';
        }
        $pv_site    = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->chargingstationdb->getchargingdb('all', ['chargingstationdb'], ['status' => '1']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact', 'type' => '3']);
        // print_r($typedata);exit();
        foreach ($sitedata as $module) {
            $pv_site[]  = [
                            'id'    => $module['site_id'],
                            'name'  => ucfirst($module['name']),
                            'date'  => $module['site_startup_date'],
                        ];
        }
        foreach ($typedata as $module) {

            $type[]     = [
                            'id'      => $module['chargingstationdb_id'],
                            'name'    => ucfirst($module['manufacturer']).' '.$module['name'],
                            'warrant' => $module['product_warranty'],
                        ];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }
        // usort($pv_site, function($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // });
        // asort($type);
        // asort($contacts);

        $data['type']           = $type;
        $data['pvsite']         = $pv_site;
        $data['contacts']       = ['' => 'Please Select']+$contacts;
        $data['site_lang']      = $site_lang;
        return view('project/chargingstation/action',$data);
    }

    public function delete()
    {
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $post       = $this->request->getPost();
        $data       = $this->chargingstation->get_chargingstation_list('row', ['chargingstation','site','contact','chargingstationdb'], ['status' => '1', 'id' => $post['id']]);
        // print_r($data);exit();
        $result     = $this->chargingstation->delete_action($post['id']);
        $post_data      = [
                            'chargingstation_id'=> $data['chargingstation_id'],
                            'pvsite'            => $data['sitename'],
                            'name'              => $data['name'],
                            'type'              => $data['csd_name'],
                            'fuse'              => $data['fuse'],
                            'supplier'          => $data['supplier'],
                            'warranty_start'    => $data['warranty_start'],
                            'warranty_end'      => $data['warranty_end'],
                            'notes'             => $data['notes'],
                            'csManu'            => $data['csmanu'],
                            'csType'            => $data['cstype'],
                            'csMaxpower'        => $data['csmaxpower'],
                            'csSummary'         => $data['cssummary'],
                        ];
        $logbook_data   = [
                            'pvsite'    => $data['site'],
                            'type'      => '3',
                            'entry'     => json_encode($post_data),
                            'user_id'   => $sessionData['user_id'],
                            'mode'      => '1',
                        ];
        $log    = $this->logbook->action($logbook_data);
        echo "1";
    }

    public function calculation()
    {
        helper('form');
        $post   = $this->request->getPost();
        $id     = $post['id'];
        $results    = $this->chargingstationdb->getchargingdb('row', ['chargingstationdb'],['id' => $id]);
        $post['csmanu']     = $results['manufacturer'];
        $post['cstype']     = $results['name'];
        $post['csmaxpower'] = $results['maxpower'];
        echo json_encode($post);
    }

}
