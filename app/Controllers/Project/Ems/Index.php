<?php

namespace App\Controllers\Project\Ems;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\EmsModel;
use App\Models\EmsdbModel;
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
        $this->contact  = new ContactModel();
        $this->site     = new SiteModel();
        $this->ems      = new EmsModel();
        $this->emsdb    = new EmsdbModel();
        $this->logbook  = new LogbookModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('project/ems/index',$data);
    }


    public function action($id='')
    {
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($this->request->getPost()) {
            $post       = $this->request->getPost();
            $id         = $this->ems->get_emsid('count',$post['ems_id']);
            $results    = $this->emsdb->getemsdb('row', ['emsdb'],['id' => $post['type']]);
            // print_r($results);exit();

            if (count($results) > 0) {
                $post['emmanu']     = $results['manufacturer'];
                $post['emtype']     = $results['name'];
                $post['emsummary']  = $results['manufacturer'].' '.$results['name'];
            }
            $old_data   = $this->ems->get_ems_list('row', ['ems'], ['id' => $post['ems_id']]);
            $result = $this->ems->action($post);
            $sitedata   = $this->site->getsite('row',['site'],['site_id' => $post['site']]);
            $sitename   = $sitedata['name'];
            $typedata   = $this->emsdb->getemsdb('row', ['emsdb'], ['id' => $post['type']]);
            $typename   = $typedata['name'];
            $contactdata= $this->contact->get_contact_list('row',['contact'],['id' => $post['supplier'], 'type' => '3']);
            $contactname= $contactdata['name'];
            $site_name  = (isset($old_data['site']) && ($old_data['site'] != $post['site'])) ? '<b>'.$sitename.'</b>' : $sitename;
            $typename   = (isset($old_data['type']) && ($old_data['type'] != $post['type'])) ? '<b>'.$typename.'</b>' : $typename;
            $contactname= (isset($old_data['supplier']) && ($old_data['supplier'] != $post['supplier'])) ? '<b>'.$contactname.'</b>' : $contactname;
            $warranty_start = (isset($old_data['warranty_start']) && ($old_data['warranty_start'] != $post['warranty_start'])) ? '<b>'.$post['warranty_start'].'</b>' : $post['warranty_start'];
            $warranty_end   = (isset($old_data['warranty_end']) && ($old_data['warranty_end'] != $post['warranty_end'])) ? '<b>'.$post['warranty_end'].'</b>' : $post['warranty_end'];
            $notes      = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>'.$post['notes'].'</b>' : $post['notes'];
            $emmanu     = (isset($old_data['emmanu']) && ($old_data['emmanu'] != $post['emmanu'])) ? '<b>'.$post['emmanu'].'</b>' : $post['emmanu'];
            $emtype     = (isset($old_data['emtype']) && ($old_data['emtype'] != $post['emtype'])) ? '<b>'.$post['emtype'].'</b>' : $post['emtype'];
            $emsummary  = (isset($old_data['emsummary']) && ($old_data['emsummary'] != $post['emsummary'])) ? '<b>'.$post['emsummary'].'</b>' : $post['emsummary'];
            $post_data      = [
                                'ems_id'        => $post['ems_id'],
                                'pvsite'        => $site_name,
                                'type'          => $typename,
                                'supplier'      => $contactname,
                                'warranty_start'=> $warranty_start,
                                'warranty_end'  => $warranty_end,
                                'notes'         => $notes,
                                'emManu'        => $emmanu,
                                'emType'        => $emtype,
                                'emSummary'     => $emsummary,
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
            return redirect()->to(base_url().'project/ems');
        }
        helper('form');
        if ($id != '') {
            $result = $this->ems->get_ems_list('row', ['ems'], ['id' => $id]);
            if($result){
                $data['id']     = $result['ems_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/ems'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $ems_count    = $this->ems->get_emsid('count','');
            $ems_result   = $this->ems->get_emsid('row','');
            if ($ems_count > 0) {
                $data['id'] = $ems_result['ems_id'] + 1;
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
        $typedata       = $this->emsdb->getemsdb('all', ['emsdb'], ['status' => '1']);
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
                            'id'      => $module['emsdb_id'],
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

        return view('project/ems/action', $data);
        // return view('add');
    }
    
    public function DTems()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->ems->get_ems_list('count', ['ems','site','contact','emsdb'], ['page' => 'ems','status' => '1']+$post);
        $emslist        = $this->ems->get_ems_list('all', ['ems','site','contact','emsdb'], ['page' => 'ems','status' => '1']+$post);
        // print_r($chargingstationlist);exit();
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($emslist as $result) {
                $alert_function = "sweetalert('".base_url()."project/ems/delete','".$result['ems_id']."')";
                $totalrecords[] = [
                                    'options'   => '<a href="'.base_url().'project/ems/action/'.$result['ems_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'project/ems/copy_action/'.$result['ems_id'].'" >'.lang('messages.Copy').'</a>',
                                    'ems_id'        => $result['ems_id'],
                                    'pvsite'        => $result['sitename'],
                                    'type'          => $result['typemanu'].' '.$result['emsdb_name'],
                                    'supplier'      => $result['contactname'],
                                    'w_start'       => $result['warranty_start'],
                                    'w_end'         => $result['warranty_end'],
                                    'notes'         => $result['notes'],
                                    'emmanu'        => $result['emmanu'],
                                    'emtype'        => $result['emtype'],
                                    'emsummary'     => $result['emsummary'],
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
            $result     = $this->ems->get_ems_list('row', ['ems'], ['id' => $id]);
            $copy_id    = $this->ems->get_emsid('row','');
            if($result){
                $data['id']     = $copy_id['ems_id']+1;
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/ems'); 
            }
            $data['page']       = 'Copy';
            $data['page_type']  = '4';
        }
        $pv_site    = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->emsdb->getemsdb('all', ['emsdb'], ['status' => '1']);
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
                            'id'      => $module['emsdb_id'],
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
        return view('project/ems/action',$data);
    }

    public function delete()
    {
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $post       = $this->request->getPost();
        $data       = $this->ems->get_ems_list('row', ['ems','site','contact','emsdb'], ['id' => $post['id'],'status' => '1']);
        // print_r($data);exit();
        $result     = $this->ems->delete_action($post['id']);
        $post_data      = [
                            'ems_id'        => $data['ems_id'],
                            'pvsite'        => $data['sitename'],
                            'type'          => $data['emsdb_name'],
                            'supplier'      => $data['contactname'],
                            'warranty_start'=> $data['warranty_start'],
                            'warranty_end'  => $data['warranty_end'],
                            'notes'         => $data['notes'],
                            'emManu'        => $data['emmanu'],
                            'emType'        => $data['emtype'],
                            'emSummary'     => $data['emsummary'],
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
        $results    = $this->emsdb->getemsdb('row', ['emsdb'],['id' => $id]);
        
        $post['emmanu']     = $results['manufacturer'];
        $post['emtype']     = $results['name'];
        $post['emsummary']  = $results['manufacturer'].' '.$results['name'];
        
        echo json_encode($post);
    }

}
