<?php

namespace App\Controllers\Project\Mountsyst;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\MountsystdbModel;
use App\Models\MountsystModel;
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
        $this->mountsyst    = new MountsystModel();
        $this->mountsystdb  = new MountsystdbModel();
        $this->contact      = new ContactModel();
        $this->site         = new SiteModel();
        $this->logbook      = new LogbookModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('project/mountsyst/index',$data);
    }


    public function action($id='')
    {
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($this->request->getPost()) {
            $post       = $this->request->getPost();
            $id         = $this->mountsyst->get_mountsystid('count',$post['mountsyst_id']);
            $count      = $this->mountsystdb->getmountsystdb('count', ['mountsystdb'],['id' => $post['type']]);
            $results    = $this->mountsystdb->getmountsystdb('row', ['mountsystdb'],['id' => $post['type']]);
           
            if ($count > '0') {
                $post['msmanu']     = $results['manufacturer'];
                $post['mstype']     = $results['name'];
                $post['mssummary']  = $post['name'].' '.$results['manufacturer'].' '.$results['name'];
            }
            $old_data   = $this->mountsyst->getmountsyst_list('row', ['mountsyst'], ['id' => $post['mountsyst_id']]);
            $result     = $this->mountsyst->action($post);
            $sitedata   = $this->site->getsite('row',['site'],['site_id' => $post['site']]);
            $sitename   = $sitedata['name'];
            $typedata   = $this->mountsystdb->getmountsystdb('row', ['Site'], ['id' => $post['type']]);
            $typename   = ucfirst($typedata['manufacturer']).' '.$typedata['name'];
            $contactdata= $this->contact->get_contact_list('row',['contact'],['id' => $post['supplier'], 'type' => '3']);
            $contactname= $contactdata['name'];
            $site_name  = (isset($old_data['site']) && ($old_data['site'] != $post['site'])) ? '<b>'.$sitename.'</b>' : $sitename;
            $typename   = (isset($old_data['type']) && ($old_data['type'] != $post['type'])) ? '<b>'.$typename.'</b>' : $typename;
            $contactname= (isset($old_data['supplier']) && ($old_data['supplier'] != $post['supplier'])) ? '<b>'.$contactname.'</b>' : $contactname;
            $name       = (isset($old_data['name']) && ($old_data['name'] != $post['name'])) ? '<b>'.$post['name'].'</b>' : $post['name'];
            $warranty_start = (isset($old_data['warranty_start']) && ($old_data['warranty_start'] != $post['warranty_start'])) ? '<b>'.$post['warranty_start'].'</b>' : $post['warranty_start'];
            $warranty_end   = (isset($old_data['warranty_end']) && ($old_data['warranty_end'] != $post['warranty_end'])) ? '<b>'.$post['warranty_end'].'</b>' : $post['warranty_end'];
            $notes      = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>'.$post['notes'].'</b>' : $post['notes'];
            $msmanu     = (isset($old_data['msmanu']) && ($old_data['msmanu'] != $post['msmanu'])) ? '<b>'.$post['msmanu'].'</b>' : $post['msmanu'];
            $mstype     = (isset($old_data['mstype']) && ($old_data['mstype'] != $post['mstype'])) ? '<b>'.$post['mstype'].'</b>' : $post['mstype'];
            $mssummary  = (isset($old_data['mssummary']) && ($old_data['mssummary'] != $post['mssummary'])) ? '<b>'.$post['mssummary'].'</b>' : $post['mssummary'];
            $post_data      = [
                                'mountsyst_id'  => $post['mountsyst_id'],
                                'pvsite'        => $site_name,
                                'type'          => $typename,
                                'name'          => $name,
                                'supplier'      => $contactname,
                                'warranty_start'=> $warranty_start,
                                'warranty_end'  => $warranty_end,
                                'notes'         => $notes,
                                'msManu'        => $msmanu,
                                'msType'        => $mstype,
                                'msSummary'     => $mstype,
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
            return redirect()->to(base_url().'project/view_mountsyst');
        }
        helper('form');
        if ($id != '') {
            $result = $this->mountsyst->getmountsyst_list('row', ['mountsyst'], ['id' => $id]);
            if($result){
                $data['id']     = $result['mountsyst_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_mountsyst'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $mountsyst_count    = $this->mountsyst->get_mountsystid('count','');
            $mountsyst_result   = $this->mountsyst->get_mountsystid('row','');
            if ($mountsyst_count > 0) {
                $data['id'] = $mountsyst_result['mountsyst_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
        }



        
        // $pvsite         = $this->string->get_pvsite('all');
        $pv_site    = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->mountsystdb->getmountsystdb('all', ['Site'], ['delete_status' => '1']);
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
                            'id'      => $module['mountsystdb_id'],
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

        return view('project/mountsyst/action', $data);
        // return view('add');
    }
    
    public function DTmountsyst()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->mountsyst->getmountsyst_list('count', ['mountsyst','site','contact','mountsystdb'], ['page' => 'mountsyst','status' => '1']+$post);
        $mountsystlist  = $this->mountsyst->getmountsyst_list('all', ['mountsyst','site','contact','mountsystdb'], ['page' => 'mountsyst','status' => '1']+$post);
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($mountsystlist as $result) {
                $alert_function = "sweetalert('".base_url()."project/mountsyst/delete','".$result['mountsyst_id']."')";
                $totalrecords[] = [
                                    'options'   => '<a href="'.base_url().'project/mountsyst/action/'.$result['mountsyst_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'project/mountsyst/copy_action/'.$result['mountsyst_id'].'" >'.lang('messages.Copy').'</a>',
                                    'mountsyst_id'  => $result['mountsyst_id'],
                                    'pvsite'        => $result['sitename'],
                                    'type'          => $result['typemanu'].' '.$result['typename'],
                                    'name'          => $result['name'],
                                    'supplier'      => $result['contactname'],
                                    'w_start'       => $result['warranty_start'],
                                    'w_end'         => $result['warranty_end'],
                                    'notes'         => $result['notes'],
                                    'msmanu'        => $result['msmanu'],
                                    'mstype'        => $result['mstype'],
                                    'mssummary'     => $result['mssummary'],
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
            $result     = $this->mountsyst->getmountsyst_list('row', ['mountsyst'], ['id' => $id]);
            $copy_id    = $this->mountsyst->get_mountsystid('row','');
            if($result){
                $data['id']     = $copy_id['mountsyst_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/view_mountsyst'); 
            }
            $data['page']       = 'Copy';
            $data['page_type']  = '4';
        }
        $pv_site    = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->mountsystdb->getmountsystdb('all', ['Site'], ['delete_status' => '1']);
        $contact_list   = $this->contact->get_contact_list('all',['mountsystdb'],['page' => 'contact', 'type' => '3']);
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
                            'id'      => $module['mountsystdb_id'],
                            'name'    => ucfirst($module['manufacturer']).' '.$module['name'] ,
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
        return view('project/mountsyst/action',$data);
    }

    public function delete()
    {
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $post       = $this->request->getPost();
        $data       = $this->mountsyst->getmountsyst_list('row', ['mountsyst','site','contact','mountsystdb'], ['id' => $post['id']]);
        // print_r($data);exit();
        $result     = $this->mountsyst->delete_action($post['id']);
        $post_data      = [
                            'mountsyst_id'  => $data['mountsyst_id'],
                            'pvsite'        => $data['sitename'],
                            'type'          => $data['typename'],
                            'name'          => $data['name'],
                            'supplier'      => $data['contactname'],
                            'warranty_start'=> $data['warranty_start'],
                            'warranty_end'  => $data['warranty_end'],
                            'notes'         => $data['notes'],
                            'msManu'        => $data['msmanu'],
                            'msType'        => $data['mstype'],
                            'msSummary'     => $data['mssummary'],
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
        $results    = $this->mountsystdb->getmountsystdb('row', ['mountsystdb'],['id' => $id]);
        $post['msmanu']     = $results['manufacturer'];
        $post['mstype']     = $results['name'];
        echo json_encode($post);
    }

}
