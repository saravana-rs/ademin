<?php

namespace App\Controllers\Project\Generatorplane;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\GeneratorplaneModel;
use App\Models\SitetypeModel;
use App\Models\PvmoduleModel;
use App\Models\LogbookModel;
use App\Models\StringModel;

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
        $this->site_type    = new SitetypeModel();
        $this->Generatorplane   = new GeneratorplaneModel();
        $this->pvmodule     = new PvmoduleModel();
        $this->logbook      = new LogbookModel();
        $this->string       = new StringModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('project/generatorplane/index',$data);
    }


    public function action($id='')
    {
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($this->request->getPost()) {
            $post       = $this->request->getPost();
            // print_r($post);die;

            $id         = $this->Generatorplane->get_generatorplaneid('count',$post['generatorplane_id']);

            $pvmod_results    = $this->pvmodule->get_pv_module_list('all', ['pv_module'],['pvmodule_id' => $post['pvmodule']]);
            // print_r($pvmod_results);exit();
            $gpyield    = 1;
            $gplist     = [];
            $gp_arr     = [];
            $pvname     = [];
            foreach ($pvmod_results as $result) {
                $gpyield += $result['pvpower'];
                $manutype = $result['pvmanu'].' '.$result['pvtype'];
                if (!in_array($manutype,$gp_arr)) {
                    $count      = $this->pvmodule->get_pv_module_list('count', ['pv_module'],['pvmodule_id' => $post['pvmodule'], 'pvmanu' => $result['pvmanu'], 'pvtype' => $result['pvtype']]);
                    $pv_mod     = $count.' x '.$result['pvmanu'].' '.$result['pvtype'];
                    array_push($gp_arr,$manutype);
                    array_push($gplist,$pv_mod);
                    array_push($pvname,$result['name']);
                }
            }
            $gpvalue    = $gpyield/1000;
            $gpmodyield = $gpvalue*$post['yield'];
            $post['gpmodyield']     = ceil($gpmodyield);
            $post['gpmodlist']      = implode(',', $gplist);
            $post['gpsummary'] = $post['name'] . ' Azimut ' . $post['azimut'] . '° Neigung ' . $post['elevation'] . '° ' . $post['gpmodlist'] . ' ' . $post['yield'] . 'kWh/kWp/a ' . $post['gpmodyield'] . 'kWh/a';
            // print_r($post);exit();
            $old_data   = $this->Generatorplane->getgeneratorplane_list('row', ['generator'], ['id' => $post['generatorplane_id']]);
            $result     = $this->Generatorplane->action($post);
            $sitedata   = $this->site->getsite('row',['site'],['site_id' => $post['pvsite']]);
            $sitename   = $sitedata['name'];
            $pv_name    = implode(',',$pvname);
            $site_name  = (isset($old_data['pvsite']) && ($old_data['pvsite'] != $post['pvsite'])) ? '<b>'.$sitename.'</b>' : $sitename;
            $name       = (isset($old_data['name']) && ($old_data['name'] != $post['name'])) ? '<b>'.$post['name'].'</b>' : $post['name'];
            $pvmodule   = (isset($old_data['pvmodule']) && ($old_data['pvmodule'] != $post['pvmodule'])) ? '<b>'.$pv_name.'</b>' : $pv_name;
            $elevation  = (isset($old_data['elevation']) && ($old_data['elevation'] != $post['elevation'])) ? '<b>'.$post['elevation'].'</b>' : $post['elevation'];
            $azimut     = (isset($old_data['azimut']) && ($old_data['azimut'] != $post['azimut'])) ? '<b>'.$post['azimut'].'</b>' : $post['azimut'];
            $yield      = (isset($old_data['yield']) && ($old_data['yield'] != $post['yield'])) ? '<b>'.$post['yield'].'</b>' : $post['yield'];
            $notes      = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>'.$post['notes'].'</b>' : $post['notes'];
            $gpmodyield = (isset($old_data['gpmodyield']) && ($old_data['gpmodyield'] != $post['gpmodyield'])) ? '<b>'.$post['gpmodyield'].'</b>' : $post['gpmodyield'];
            $gpmodlist  = (isset($old_data['gpmodlist']) && ($old_data['gpmodlist'] != $post['gpmodlist'])) ? '<b>'.$post['gpmodlist'].'</b>' : $post['gpmodlist'];
            $gpsummary  = (isset($old_data['gpsummary']) && ($old_data['gpsummary'] != $post['gpsummary'])) ? '<b>'.$post['gpsummary'].'</b>' : $post['gpsummary'];

            $post_data      = [
                                'generatorplane_id' => $post['generatorplane_id'],
                                'pvsite'        => $site_name,
                                'name'          => $name,
                                'pvmodule'      => $pvmodule,
                                'elevation'     => $elevation,
                                'azimut'        => $azimut,
                                'yield'         => $yield,
                                'notes'         => $notes,
                                'gpModyield'    => $gpmodyield,
                                'gpModlist'     => $gpmodlist,
                                'gpSummary'     => $gpsummary,
                            ];
            $logbook_data   = [
                                'pvsite'    => $post['pvsite'],
                                'type'      => $post['page_type'],
                                'entry'     => json_encode($post_data, JSON_UNESCAPED_SLASHES),
                                'user_id'   => $sessionData['user_id'],
                                'mode'      => '1',
                            ];
            $log    = $this->logbook->action($logbook_data);
            $message    = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'project/view_generatorplane');
        }
        helper('form');
        if ($id != '') {
            $result = $this->Generatorplane->getgeneratorplane_list('row', ['generator'], ['id' => $id]);
            // print_r($result);exit();
            if($result){
                $data['id']     = $result['generatorplane_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_generatorplane'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $mountsyst_count    = $this->Generatorplane->get_generatorplaneid('count','');
            $mountsyst_result   = $this->Generatorplane->get_generatorplaneid('row','');
            if ($mountsyst_count > 0) {
                $data['id'] = $mountsyst_result['generatorplane_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
        }



        $pv_site    = [];
        $sitetype   = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $sitetypedata   = $this->site_type->get_sitetypelist('all', ['sitetype'], ['status' => '1']);

        $contact_list   = $this->contact->get_contact_list('all',['mountsystdb'],['page' => 'contact', 'type' => '3']);
        // print_r($typedata);exit();
        foreach ($sitedata as $module) {
            $pv_site[$module['site_id']]            = ucfirst($module['name']);
        }
        foreach ($sitetypedata as $module) {
            $sitetype[$module['sitetype_id']]       = ucfirst($module['name']);
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }

        // asort($pv_site);
        // asort($contacts);

        $data['pvsite']         = ['' => 'Please Select']+$pv_site;
        $data['sitetype']       = ['' => 'Please Select']+$sitetype;
        $data['contacts']       = ['' => 'Please Select']+$contacts;
        $data['site_lang']      = $site_lang;


        return view('project/generatorplane/action', $data);
        // return view('add');
    }
    
    public function DTgeneratorplane()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->Generatorplane->getgeneratorplane_list('count', ['generator', 'site', 'sitetype'], ['page' => 'generatorplane','status' => '1']+$post);
        $results        = $this->Generatorplane->getgeneratorplane_list('all', ['generator', 'site', 'sitetype'], ['page' => 'generatorplane','status' => '1']+$post);
        // print_r($results);exit();
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($results as $result) {
                $pvmodule_name  = [];  
                $pvmod_results  = $this->pvmodule->get_pv_module_list('all', ['pv_module'],['pvmodule_id' => explode(',', $result['pvmodule_id'])]);
                foreach($pvmod_results as $data) {
                    array_push($pvmodule_name,$data['name']);
                }
                $alert_function = "sweetalert('".base_url()."project/generatorplane/delete','".$result['generatorplane_id']."')";
                // print_r($result['azimut']);exit();
                $azimut         = $this->directions($result['azimut']);
                // print_r($azimut);exit();
                $totalrecords[] = [
                                    'options'   => '<a href="'.base_url().'project/generatorplane/action/'.$result['generatorplane_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'project/generatorplane/copy_action/'.$result['generatorplane_id'].'" >'.lang('messages.Copy').'</a>',
                                    'generatorplane_id' => $result['generatorplane_id'],
                                    'name'              => $result['name'],
                                    'pvsite'            => $result['sitename'],
                                    'pvmodule_id'       => implode(',', $pvmodule_name),
                                    // 'site_type'         => $result['sitetypename'],
                                    'elevation'         => $result['elevation'],
                                    'azimut'            => mb_convert_encoding($azimut, 'UTF-8'),
                                    'yield'             => $result['yield'],
                                    'notes'             => $result['notes'],
                                    'gpmodyield'        => $result['gpmodyield'],
                                    'gpmodlist'         => $result['gpmodlist'],
                                    'gpsummary'         => $result['gpsummary'],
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

    public function directions($azimut='')
    {
        if($azimut=='999')
        {
            $azimut='';
        }
        else
        {
            if($azimut >= -67.4 && $azimut <= -22.5)
            {
                $azimut= $azimut."° ".lang('messages.Southeast');
            }
            else if($azimut >= -22.4 && $azimut <= 22.4)
            {
                $azimut= $azimut."° ".lang('messages.South');
            }
            else if($azimut >= 22.5 && $azimut <= 67.4)
            {
                $azimut= $azimut."° ".lang('messages.Southwest');
            }
            else if($azimut >= 67.5 && $azimut <= 112.4)
            {
                $azimut= $azimut."° ".lang('messages.West');
            }
            else if($azimut <= -67.5 && $azimut >= -112.4)
            {
                $azimut= $azimut."° ".lang('messages.East');
            }
            else if($azimut >= 112.5 && $azimut <= 157.4)
            {
                $azimut= $azimut."° ".lang('messages.Northwest');
            }
            else if($azimut <= -112.5 && $azimut >= -157.4)
            {
                $azimut= $azimut."° ".lang('messages.Northeast');
            }
            else if($azimut <= -157.5 && $azimut >= -180 || $azimut >= 157.5 && $azimut <= 180)
            {
                $azimut= $azimut."° ".lang('messages.North');
            }
            else
            {
                $azimut= $azimut;
            }
        }
        return $azimut;
    }

    public function copy_action($id='')
    {   
        helper('form');
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if($id != '')
        {
            $result     = $this->Generatorplane->getgeneratorplane_list('row', ['generator'], ['id' => $id]);
            $copy_id    = $this->Generatorplane->get_generatorplaneid('row','');
            if($result){
                $data['id']     = $copy_id['generatorplane_id']+1;
                $result['name'] = $result['name'].' copy';
                $result['pvmodule_id'] = '';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/view_generatorplane'); 
            }
            $data['page']       = 'Copy';
            $data['page_type']  = '4';
        }
        $pv_site    = [];
        $sitetype   = [];
        $type       = [];
        $contacts   = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $sitetypedata   = $this->site_type->get_sitetypelist('all', ['sitetype'], ['status' => '1']);

        $contact_list   = $this->contact->get_contact_list('all',['mountsystdb'],['page' => 'contact', 'type' => '3']);
        // print_r($typedata);exit();
        foreach ($sitedata as $module) {
            $pv_site[$module['site_id']]            = ucfirst($module['name']);
        }
        foreach ($sitetypedata as $module) {
            $sitetype[$module['sitetype_id']]       = ucfirst($module['name']);
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }

        // asort($pv_site);
        // asort($contacts);

        $data['pvsite']         = ['' => 'Please Select']+$pv_site;
        $data['sitetype']       = ['' => 'Please Select']+$sitetype;
        $data['contacts']       = ['' => 'Please Select']+$contacts;
        $data['site_lang']      = $site_lang;
        return view('project/generatorplane/action',$data);
    }

    public function addstring()
    {
        helper('form');
        $post   = $this->request->getPost();
        $id     = $post['id'];
        // print_r($post);exit();
        $string_list    = $this->string->get_string_list('all', ['string','site'], ['site' => $id,'status' => '1']);

        $stringdropdown = '<div class="check_dropdown">
                                <button type="button">Select PVmodules</button>
                                <div class="dropdown-content">';
        foreach ($string_list as $string) {
            // echo "<pre>"; print_r($string);exit();
            $stringdropdown .= '<div class="string" id="'.$string['string_id'].'">
                                    <input type="checkbox" name="string[]" class="string_list" data-id="'.$string['string_id'].'" value="'.$string['string_id'].'"> '.$string['name'].'
                                </div>
                                <div id="string_'.$string['string_id'].'"></div>';
        }
        $stringdropdown .= '     </div>
                            </div>';
        // exit();
        // echo $stringdropdown;exit();                   
        

        $data['string_drop']    = $stringdropdown;
        echo json_encode($data);
    }

    public function addpvmodule()
    {
        helper('form');
        $post   = $this->request->getPost();
        $id     = $post['id'];
        $g_id   = $post['g_id'];
        $pvmodule_list  = $this->pvmodule->get_pv_module_list('all',['pvmodule'],['id' => $id,'generator_id' => $g_id, 'generatorplane' => '1', 'page' => 'pvmodule']);
        // print_r($pvmodule_list);exit();
        $pvmoddrodown   = '';
        foreach ($pvmodule_list as $pvmodule) {
            // echo "<pre>"; print_r($string);exit();
            $pvmoddrodown   .= '<div class="pvmodule" id="'.$pvmodule['pvmodule_id'].'">
                                    <input type="checkbox" name="pvmodule[]" class="pvmodule_list" data-id="'.$pvmodule['pvmodule_id'].'" value="'.$pvmodule['pvmodule_id'].'" checked> '.$pvmodule['name'].'
                                </div>';
        }

        $data['pvmod_drop'] = $pvmoddrodown;
        echo json_encode($data);
    }

    public function delete()
    {
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $post       = $this->request->getPost();
        $data       = $this->Generatorplane->getgeneratorplane_list('row', ['generator', 'site', 'sitetype'], ['id' => $post['id']]);
        // print_r($data);exit();

        $pvmodule_name  = [];  
        $pvmod_results  = $this->pvmodule->get_pv_module_list('all', ['pv_module'],['pvmodule_id' => explode(',', $data['pvmodule_id'])]);
        foreach($pvmod_results as $data_result) {
            array_push($pvmodule_name,$data_result['name']);
        }
        $result = $this->Generatorplane->delete_action($post['id']);
        $post_data      = [
                            'generatorplane_id' => $data['generatorplane_id'],
                            'pvsite'        => $data['sitename'],
                            'name'          => $data['name'],
                            'pvmodule'      => implode(',',$pvmodule_name),
                            'elevation'     => $data['elevation'],
                            'azimut'        => $data['azimut'],
                            'yield'         => $data['yield'],
                            'notes'         => $data['notes'],
                            'gpModyield'    => $data['gpmodyield'],
                            'gpModlist'     => $data['gpmodlist'],
                            'gpSummary'     => $data['gpsummary'],
                        ];
        $logbook_data   = [
                            'pvsite'    => $data['pvsite'],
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
        $pvmod_results    = $this->pvmodule->get_pv_module_list('all', ['pv_module'],['pvmodule_id' => $id]);
        $gpyield    = 1;
        $gplist     = [];
        $gp_arr     = [];
        foreach ($pvmod_results as $result) {
            $gpyield += $result['pvpower'];
            $manutype = $result['pvmanu'].' '.$result['pvtype'];
            if (!in_array($manutype,$gp_arr)) {
                $count      = $this->pvmodule->get_pv_module_list('count', ['pv_module'],['pvmodule_id' => $post['id'], 'pvmanu' => $result['pvmanu'], 'pvtype' => $result['pvtype']]);
                $pv_mod     = $count.' x '.$result['pvmanu'].' '.$result['pvtype'];
                array_push($gp_arr,$manutype);
                array_push($gplist,$pv_mod);
            }
        }
        $gpvalue    = $gpyield/1000;
        $post['gpmodyield']     = $gpvalue;
        $post['gpmodlist']      = implode(',', $gplist);
        echo json_encode($post);
    }

}
