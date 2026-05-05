<?php

namespace App\Controllers\Project\Pvmodule;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\SiteModel;
use App\Models\StringModel;
use App\Models\PvmoduledbModel;
use App\Models\OptimizerdbModel;
use App\Models\PvmoduleModel;
use App\Models\ContactModel;
use App\Models\LogbookModel;
use App\Models\GeneratorplaneModel;

class Index extends Controller
{
    public function __construct()
    {
        $session    = session();
        $language   = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->string       = new StringModel();
        $this->pvmodule     = new PvmoduledbModel();
        $this->optimizer    = new OptimizerdbModel();
        $this->pv_module    = new PvmoduleModel();
        $this->contact      = new ContactModel();
        $this->site         = new SiteModel();
        $this->logbook      = new LogbookModel();
        $this->generator    = new GeneratorplaneModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('project/pvmodule/index',$data);
    }

    public function DTpvmodule()
    {
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        helper('form');
        $post       = $this->request->getPost();
        
        $count      = $this->pv_module->get_pv_module_list('count', ['pv_module','site','pvmoduledb','contact'],['page' => 'pv_module']+$post);
        $results    = $this->pv_module->get_pv_module_list('all', ['pv_module','site','pvmoduledb','contact'],['page' => 'pv_module']+$post);
        // echo "<pre>";print_r($results);exit();
        $totalrecords   = [];
        $i  = '1';
        foreach ($results as $result) {
            // print_r($result);exit();
            $alert_function = "sweetalert('".base_url()."project/pvmodule/delete','".$result['pvmodule_id']."')";
            $totalrecords[] = [
                                'options'   => '<a href="'.base_url().'project/pvmodule/action/'.$result['pvmodule_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'project/pvmodule/copy_action/'.$result['pvmodule_id'].'" >'.lang('messages.Copy').'</a>',
                                'pvmodule'  => $result['pvmodule_id'],
                                'type'      => $result['pv_name'].' '.$result['manufacturer'],
                                'site'      => $result['s_name'],
                                'name'      => $result['name'],
                                'supplier'  => $result['c_name'].' '.$result['location'],
                                'w_start'   => $result['warranty_start'],
                                'w_end'     => $result['warranty_end'],
                                'notes'     => $result['note'],
                                'pvmanu'    => $result['pvmanu'],
                                'pvtype'    => $result['pvtype'],
                                'pvstring'  => $result['pvstring'],
                                'pvpower'   => $result['pvpower'],
                                'pvumpp'    => $result['pvumpp'],
                                'pvimpp'    => $result['pvimpp'],
                                'pvuoc'     => $result['pvuoc'],
                                'pvisc'     => $result['pvisc'],
                                'pvtcvoc'   => $result['pvtcvoc'],
                                'pvlen'     => $result['pvlen'],
                                'pvwid'     => $result['pvwid'],
                                'pvhei'     => $result['pvhei'],
                                'pvopttype' => $result['pvopttype'],
                                'pvoptmanu' => $result['pvoptmanu'],
                                'pvsummary' => $result['pvsummary'],
                                
                            ];
            $i++;
        }
        $json = array(
            "draw"            => intval($post['draw']),      
            "recordsTotal"    => intval($count),  
            "recordsFiltered" => intval($count),
            "data"            => $totalrecords
        );      
        echo json_encode($json);
    }

    public function action($id='')
    {   
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        helper('form');
        if ($id != '') {
            $result    = $this->pv_module->get_pv_module_list('row', ['pv_module','pvmoduledb','contact'],['pv_mod_id' => $id, 'page' => 'pv_module']);
            // print_r($result);exit();

            // $result = $this->string->get_string_list('row', ['string'], ['id' => $id,'page' => 'string']);
            if($result){
                $data['id']     = $result['pvmodule_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_pvmodule'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $pv_count   = $this->pv_module->get_pvmoduleid('count','');
            $pv_result = $this->pv_module->get_pvmoduleid('row','');
            if ($pv_count > 0) {
                $data['id'] = $pv_result['pvmodule_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
        }
        if ($this->request->getMethod()=='POST')
        {
            $post = $this->request->getPost();
            // print_r($post);die;
            $id         = $this->pv_module->get_pvmoduleid('count',$post['pvmodule_id']);
            $post['pvsummary']  = $post['name'].' '.$post['pvmanu'].' '.$post['pvtype'];
            $old_data   = $this->pv_module->get_pv_module_list('row', ['pv_module','site','pvmoduledb','contact','string','optimizer'],['pv_mod_id' => $post['pvmodule_id']]);
            // print_r($old_data);exit();
            
            $pvmoduledb = $this->pv_module->pv_module_action($post);
            $data       = $this->pv_module->get_pv_module_list('row', ['pv_module','site','pvmoduledb','contact','string','optimizer'],['pv_mod_id' => $post['pvmodule_id']]);
            if ($post['page_type'] == '2') {
                if ($old_data['string_id'] != $post['string_id']) {
                    $string1    = $this->updatestring($old_data['string_id']);    
                    $string2    = $this->updatestring($post['string_id']);    
                }
                $site2      = $this->updatesite($post['site']);
                if ($old_data['site'] != $post['site']) {
                    $site1      = $this->updatesite($old_data['site']);
                }
            }
            $stringct   = $this->pv_module->get_pv_module_list('count', ['pv_module','site','pvmoduledb','contact','string','optimizer'],['id' => $post['string_id'],'opt' => '0']);
            $stringdata = [
                            'id'    => $post['string_id'],
                            'stopt' => $stringct,
                        ];
            $optupdate  = $this->string->action($stringdata);
            $site_name  = (isset($old_data['s_name']) && ($old_data['s_name'] != $data['s_name'])) ? '<b>'.$data['s_name'].'</b>' : $data['s_name'];
            $pv_name    = (isset($old_data['pv_name']) && ($old_data['pv_name'] != $data['pv_name'])) ? '<b>'.$data['pv_name'].'</b>' : $data['pv_name'];
            $stringname = (isset($old_data['stringname']) && ($old_data['stringname'] != $data['stringname'])) ? '<b>'.$data['stringname'].'</b>' : $data['stringname'];
            $c_name     = (isset($old_data['c_name']) && ($old_data['c_name'] != $data['c_name'])) ? '<b>'.$data['c_name'].'</b>' : $data['c_name'];
            $op_name    = (isset($old_data['optimizername']) && ($old_data['optimizername'] != $data['optimizername'])) ? '<b>'.$data['optimizername'].'</b>' : $data['optimizername'];
            $warranty_start     = (isset($old_data['warranty_start']) && ($old_data['warranty_start'] != $data['warranty_start'])) ? '<b>'.$data['warranty_start'].'</b>' : $data['warranty_start'];
            $warranty_end       = (isset($old_data['warranty_end']) && ($old_data['warranty_end'] != $data['warranty_end'])) ? '<b>'.$data['warranty_end'].'</b>' : $data['warranty_end'];
            $note       = (isset($old_data['note']) && ($old_data['note'] != $data['note'])) ? '<b>'.$data['note'].'</b>' : $data['note'];
            $pvmanu     = (isset($old_data['pvmanu']) && ($old_data['pvmanu'] != $data['pvmanu'])) ? '<b>'.$data['pvmanu'].'</b>' : $data['pvmanu'];
            $pvtype     = (isset($old_data['pvtype']) && ($old_data['pvtype'] != $data['pvtype'])) ? '<b>'.$data['pvtype'].'</b>' : $data['pvtype'];
            $pvstring   = (isset($old_data['pvstring']) && ($old_data['pvstring'] != $data['pvstring'])) ? '<b>'.$data['pvstring'].'</b>' : $data['pvstring'];
            $pvpower    = (isset($old_data['pvpower']) && ($old_data['pvpower'] != $data['pvpower'])) ? '<b>'.$data['pvpower'].'</b>' : $data['pvpower'];
            $pvpower    = (isset($old_data['pvpower']) && ($old_data['pvpower'] != $data['pvpower'])) ? '<b>'.$data['pvpower'].'</b>' : $data['pvpower'];
            $pvumpp     = (isset($old_data['pvumpp']) && ($old_data['pvumpp'] != $data['pvumpp'])) ? '<b>'.$data['pvumpp'].'</b>' : $data['pvumpp'];
            $pvimpp     = (isset($old_data['pvimpp']) && ($old_data['pvimpp'] != $data['pvimpp'])) ? '<b>'.$data['pvimpp'].'</b>' : $data['pvimpp'];
            $pvuoc      = (isset($old_data['pvuoc']) && ($old_data['pvuoc'] != $data['pvuoc'])) ? '<b>'.$data['pvuoc'].'</b>' : $data['pvuoc'];
            $pvisc      = (isset($old_data['pvisc']) && ($old_data['pvisc'] != $data['pvisc'])) ? '<b>'.$data['pvisc'].'</b>' : $data['pvisc'];
            $pvtcvoc    = (isset($old_data['pvtcvoc']) && ($old_data['pvtcvoc'] != $data['pvtcvoc'])) ? '<b>'.$data['pvtcvoc'].'</b>' : $data['pvtcvoc'];
            $pvlen      = (isset($old_data['pvlen']) && ($old_data['pvlen'] != $data['pvlen'])) ? '<b>'.$data['pvlen'].'</b>' : $data['pvlen'];
            $pvwid      = (isset($old_data['pvwid']) && ($old_data['pvwid'] != $data['pvwid'])) ? '<b>'.$data['pvwid'].'</b>' : $data['pvwid'];
            $pvhei      = (isset($old_data['pvhei']) && ($old_data['pvhei'] != $data['pvhei'])) ? '<b>'.$data['pvhei'].'</b>' : $data['pvhei'];
            $pvopttype  = (isset($old_data['pvopttype']) && ($old_data['pvopttype'] != $data['pvopttype'])) ? '<b>'.$data['pvopttype'].'</b>' : $data['pvopttype'];
            $pvoptmanu  = (isset($old_data['pvoptmanu']) && ($old_data['pvoptmanu'] != $data['pvoptmanu'])) ? '<b>'.$data['pvoptmanu'].'</b>' : $data['pvoptmanu'];
            $pvsummary  = (isset($old_data['pvsummary']) && ($old_data['pvsummary'] != $data['pvsummary'])) ? '<b>'.$data['pvsummary'].'</b>' : $data['pvsummary'];

            $post_data      = [
                                'pvmodule_id'   => $data['pvmodule_id'],
                                'pvsite'        => $site_name,
                                'type'          => $pv_name,
                                'string'        => $stringname,
                                'supplier'      => $c_name,
                                'optimizer'     => $op_name,
                                'warranty_start'=> $warranty_start,
                                'warranty_end'  => $warranty_end,
                                'notes'         => $note,
                                'pvmanu'        => $pvmanu,
                                'pvtype'        => $pvtype,
                                'pvstring'      => $pvstring,
                                'pvpower'       => $pvpower,
                                'pvumpp'        => $pvumpp,
                                'pvimpp'        => $pvimpp,
                                'pvuoc'         => $pvuoc,
                                'pvisc'         => $pvisc,
                                'pvtcvoc'       => $pvtcvoc,
                                'pvlen'         => $pvlen,
                                'pvwid'         => $pvwid,
                                'pvhei'         => $pvhei,
                                'pvopttype'     => $pvopttype,
                                'pvoptmanu'     => $pvoptmanu,
                                'pvsummary'     => $pvsummary,
                            ];
            $logbook_data   = [
                                'pvsite'    => $data['site'],
                                'type'      => $post['page_type'],
                                'entry'     => json_encode($post_data, JSON_UNESCAPED_SLASHES),
                                'user_id'   => $sessionData['user_id'],
                                'mode'      => '1',
                            ];
            $log    = $this->logbook->action($logbook_data);

            $message    = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'project/view_pvmodule');
        }
        $pv_site    = [];
        $pvmodule   = [];
        $optimizer  = [];
        $contacts   = [];
        // $listupdate     = $this->pv_module->delete_data();
        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $pvmoduledb     = $this->pvmodule->get_module_list('all', ['pvmodule'], ['page' => 'pvmoduledb']);
        $optmizerdb     = $this->optimizer->get_optimizer_list('all',['optimizerdb'],['page' => 'optimizerdb']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact','type' => '3']);
        foreach ($pvmoduledb as $module) {
            $pvmodule[]     = [
                                'id'      => $module['pvmoduledb_id'],
                                'name'    => ucfirst($module['manufacturer']).' '.$module['name'],
                                'warrant' => $module['product_warranty'],
                            ];
        }
        foreach ($optmizerdb as $module) {
            $optimizer[]  = [
                            'id'        => $module['optimizerdb_id'],
                            'value'     => ucfirst($module['manufacturer']).' '.$module['name'],
                            'manufacturer' => $module['manufacturer'],
                            'name'      => $module['name'],
                        ];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }
        foreach ($sitedata as $module) {
            $pv_site[]  = [
                            'id'    => $module['site_id'],
                            'name'  => ucfirst($module['name']),
                            'date'  => $module['site_startup_date'],
                        ];
        }

        $data['pvmodule']     = $pvmodule;
        $data['pvsite']       = $pv_site;
        $data['optimizer']    = $optimizer;
        $data['contact']      = ['' => 'Please Select']+$contacts;
        $data['site_lang']    = $site_lang;

        return view('project/pvmodule/action', $data);

    }

    public function copy_action($id='')
    {   
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        helper('form');
        if($id != '')
        {
            $result     = $this->pv_module->get_pv_module_list('row', ['pv_module','pvmoduledb','contact'],['pv_mod_id' => $id, 'page' => 'pv_module']);
            $copy_id    = $this->pv_module->get_pvmoduleid('row','');
            if($result){
                $data['id']     = $copy_id['pvmodule_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_pvmodule'); 
            }            
            $data['page']       = 'Copy';
            $data['copy_id']    = $copy_id['pvmodule_id'];
            $data['page_type']  = '4';
        }
        $pv_site    = [];
        $pvmodule   = [];
        $optimizer  = [];
        $contacts   = [];
        // $listupdate     = $this->pv_module->delete_data();
        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $pvmoduledb     = $this->pvmodule->get_module_list('all', ['pvmodule'], ['page' => 'pvmoduledb']);
        $optmizerdb     = $this->optimizer->get_optimizer_list('all',['optimizerdb'],['page' => 'optimizerdb']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact']);
        foreach ($pvmoduledb as $module) {
            $pvmodule[]     = [
                                'id'      => $module['pvmoduledb_id'],
                                'name'    => ucfirst($module['manufacturer']).' '.$module['name'],
                                'warrant' => $module['product_warranty'],
                            ];
        }
        foreach ($optmizerdb as $module) {
            $optimizer[]  = [
                            'id'        => $module['optimizerdb_id'],
                            'value'     => ucfirst($module['manufacturer']).' '.$module['name'],
                            'manufacturer' => $module['manufacturer'],
                            'name'      => $module['name'],
                        ];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }
        foreach ($sitedata as $module) {
            $pv_site[]  = [
                            'id'    => $module['site_id'],
                            'name'  => ucfirst($module['name']),
                            'date'  => $module['site_startup_date'],
                        ];
        }

        $data['pvmodule']     = $pvmodule;
        $data['pvsite']       = $pv_site;
        $data['optimizer']    = $optimizer;
        $data['contact']      = ['' => 'Please Select']+$contacts;
        $data['site_lang']    = $site_lang;
        return view('project/pvmodule/action',$data);
    }

    public function addstring()
    {
        helper('form');
        $post   = $this->request->getPost();
        $id     = $post['id'];
        // print_r($post);exit();
        $string_list    = $this->string->get_string_list('all',['string'],['site' => $id, 'page' => 'string','status' => '1']);
        // print_r($string_list);exit();
        $string     = [];
        $string[''] = 'Please Select';
        foreach ($string_list as $result) {
            $string[$result['string_id']] = $result['name'];
        }

        $string_drop  = form_dropdown('string_id', $string , '', ['id' => 'string_id', 'class' => 'string_id']);

        $data['string_drop']    = $string_drop;
        echo json_encode($data);
    }

    public function addpvmoduledb()
    {
        $post   = $this->request->getPost();
        $id     = $post['id'];
        $pvmoduledb     = $this->pvmodule->get_module_list('row', ['pvmodule'], ['id' => $id, 'page' => 'pvmoduledb']);
        $data['pvmoduledb'] = $pvmoduledb;
        echo json_encode($data);
    }

    public function delete()
    {
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $post       = $this->request->getPost();
        $data       = $this->pv_module->get_pv_module_list('row', ['pv_module','site','pvmoduledb','contact','string','optimizer'],['pv_mod_id' => $post['id']]);
        $result     = $this->pv_module->delete_action($post['id']);
        $string     = $this->updatestring($data['string_id']);          
        $site2      = $this->updatesite($data['site']);
        $generator  = $this->updategeneratorplane($post['id']);          
        $post_data      = [
                            'pvmodule_id'   => $data['pvmodule_id'],
                            'pvsite'        => $data['s_name'],
                            'type'          => $data['pv_name'],
                            'string'        => $data['stringname'],
                            'supplier'      => $data['c_name'],
                            'optimizer'     => $data['optimizername'],
                            'warranty_start'=> $data['warranty_start'],
                            'warranty_end'  => $data['warranty_end'],
                            'notes'         => $data['note'],
                            'pvmanu'        => $data['pvmanu'],
                            'pvtype'        => $data['pvtype'],
                            'pvstring'      => $data['pvstring'],
                            'pvpower'       => $data['pvpower'],
                            'pvumpp'        => $data['pvumpp'],
                            'pvimpp'        => $data['pvimpp'],
                            'pvuoc'         => $data['pvuoc'],
                            'pvisc'         => $data['pvisc'],
                            'pvtcvoc'       => $data['pvtcvoc'],
                            'pvlen'         => $data['pvlen'],
                            'pvwid'         => $data['pvwid'],
                            'pvhei'         => $data['pvhei'],
                            'pvopttype'     => $data['pvopttype'],
                            'pvoptmanu'     => $data['pvoptmanu'],
                            'pvsummary'     => $data['pvsummary'],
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

    public function updatestring($stringid)
    {
        
        $count      = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $stringid]);
        $results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $stringid]);
        $string     = $this->string->get_string_list('row',['string'],['id' => $stringid, 'status' => '1']);
        $pvmodule   = [];
        // $pvmodule['']   = 'Please Select'; 
        $pvpower    = 0;
        $pvuoc      = 0; 
        $opt        = 0;
        // print_r($results);exit();
        $i =1;
        $pvmod_arr  = [];
        $pvmod_list = [];
        foreach($results as $result) {
            $pvpower    += (float)$result['pvpower'];
            $pvuoc      += (float)$result['pvuoc'];
            if ($result['optimizer'] != '0') {
                $opt        += 1;   
            }
            $pvmod = $count.' x '.$result['pvmanu'].' '.$result['pvtype'];
            if (!in_array($pvmod,$pvmod_arr)) {
                $count_arr  = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $stringid, 'site' => $string['site'], 'pvmanu' => $result['pvmanu'], 'pvtype' => $result['pvtype']]);
                $pv_mod     = $count_arr.' x '.$result['pvmanu'].' '.$result['pvtype'];
                array_push($pvmod_arr,$pvmod);
                array_push($pvmod_list,$pv_mod);
            }
            $i++;
        }
        $pvmodules          = implode(',', $pvmod_list);
        $data['id']         = $stringid;
        $data['stnrmod']    = $count;
        $data['stpower']    = number_format($pvpower/1000 ,2) ;
        $data['stuoc']      = number_format($pvuoc ,2) ;
        $data['stopt']      = $opt;
        $data['stpvmodule'] = $pvmodules;
        if ($string['stinv'] != '') {
            $data['stsummary']  = $string['name'].' '.$pvmodules.' '.$data['stpower'].'kWp '.$string['stinv'];
        }else {
            $data['stsummary']  = $string['name'].' '.$pvmodules.' '.$data['stpower'].'kWp';
        }      
        $stringaction = $this->string->action($data);
        return 1;
    }

    public function updatesite($id)
    {
        $pv_module = $this->pv_module->get_pv_module_list('all', ['pv_module', 'site', 'pvmoduledb', 'contact'], ['site' => $id,'asc'=>true, 'status' => '1'], ['page' => 'pv_module']);

        if (!empty($pv_module)) {
            $Modtypecount   = [];
            $Opttypecount   = [];
            $totalSurface   = 0;
            $SiModlength    = [];
            $SiModwidth     = [];
            $SiModheight    = [];
            $SiSurface      = 0;
            $test_totalsurface=0;
            // Process PV Modules
            foreach ($pv_module as $module) {
                if (isset($module['pvlen']) && isset($module['pvwid'])) {
                    $sisurface_number = ($module['pvlen'] / 1000) * ($module['pvwid'] / 1000);
                    $totalSurface += $sisurface_number;
                    $test_totalsurface=$totalSurface;
                    $SiSurface = round($totalSurface, 1);
                }

                if (isset($module['pvmanu']) || isset($module['pvtype']) || isset($module['pvlen']) || isset($module['pvwid'])) {

                    $Modtype = trim(
                        $module['pvmanu'] . "  " .                
                        $module['pvtype'] . " " .               
                        $module['pvlen'] . " x " .               
                        $module['pvwid'] . " x " .               
                        $module['pvhei'] . 'mm'      
                    );
                    
                    if (isset($Modtypecount[$Modtype])) {
                        $Modtypecount[$Modtype]++;
                    } else {
                        $Modtypecount[$Modtype] = 1;
                    }
                
                }


                
                if (isset($module['pvoptmanu']) || isset($module['pvopttype'])) {
                    if ($module['pvoptmanu'] != '' || $module['pvopttype'] != '') {
                        $Opttype = trim($module['pvoptmanu'] . " " . $module['pvopttype']);
                        if (isset($Opttypecount[$Opttype])) {
                            $Opttypecount[$Opttype]++;
                        } else {
                            $Opttypecount[$Opttype] = 1;
                        }
                    }
                }

                if (isset($module['pvlen']) && !in_array($module['pvlen'],$SiModlength,true)) {
                    if ($module['pvlen'] != 0) {
                        $SiModlength[] = $module['pvlen'];
                    }
                }

                if (isset($module['pvwid']) && !in_array($module['pvwid'],$SiModwidth,true)) {
                    if ($module['pvwid'] != 0) {
                        $SiModwidth[] = $module['pvwid'];
                    }
                }

                if (isset($module['pvhei']) && !in_array($module['pvhei'],$SiModheight,true)) {
                    if ($module['pvhei'] != 0) {
                        $SiModheight[] = $module['pvhei'];
                    }
                }
            }
            $Opttypecountformatted = [];
            foreach ($Opttypecount as $Opttype => $count) {
               $Opttypecountformatted[] = $count . "x " . $Opttype;
            }


            $Modtypecountformatted = [];
            foreach ($Modtypecount as $Modtype => $count) {
               $Modtypecountformatted[] = $count . "x " . $Modtype;
            }
            $data = [
                'site_id' => $id,
                'SiModtype' => !empty($Modtypecountformatted) ? implode(",\n",$Modtypecountformatted) : '',
                'SiModlength' => !empty($SiModlength) ? implode(',', $SiModlength) : '',
                'SiModwidth' => !empty($SiModwidth) ? implode(',', $SiModwidth) : '',
                'SiModheight' => !empty($SiModheight) ? implode(',', $SiModheight) : '',
                'SiOpttype' => !empty($Opttypecountformatted) ? implode(',', $Opttypecountformatted) : ''
            ];
            $this->site->action($data);
        }
    }

    public function updategeneratorplane($id)
    {
        // print_r($id);exit();
        $data       = $this->generator->getgeneratorplane_list('row', ['generator'],['pvmodule_id' => $id]);
        if (!empty($data)) {
            $pvmodule   = explode(',', $data['pvmodule_id']);
            $pvmod_results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['pvmodule_id' => $pvmodule]);
            $gpyield    = 1;
            $gplist     = [];
            $gp_arr     = [];
            $pvname     = [];
            foreach ($pvmod_results as $result) {
                $gpyield += $result['pvpower'];
                $manutype = $result['pvmanu'].' '.$result['pvtype'];
                if (!in_array($manutype,$gp_arr)) {
                    $count      = $this->pv_module->get_pv_module_list('count', ['pv_module'],['pvmodule_id' => $pvmodule, 'pvmanu' => $result['pvmanu'], 'pvtype' => $result['pvtype']]);
                    $pv_mod     = $count.' x '.$result['pvmanu'].' '.$result['pvtype'];
                    array_push($gp_arr,$manutype);
                    array_push($gplist,$pv_mod);
                    array_push($pvname,$result['name']);
                }
            }
            $gpvalue    = $gpyield/1000;
            $gpmodyield = $gpvalue*$data['yield'];
            $post['gpmodyield']     = ceil($gpmodyield);
            $post['gpmodlist']      = implode(',', $gplist);
            $post['gpsummary'] = $data['name'] . ' Azimut ' . $data['azimut'] . '° Neigung ' . $data['elevation'] . '° ' . $post['gpmodlist'] . ' ' . $data['yield'] . 'kWh/kWp/a ' . $post['gpmodyield'] . 'kWh/a';
            $post['generatorplane_id'] = $data['generatorplane_id'];
            // print_r($post);exit();
            $results    = $this->generator->action($post);

            return 1;
            // echo "<pre>";print_r($pvmod_results);exit();
        }
        // print_r($results);exit();
    }

    // public function update_pvsummary()
    // {

    //     $this->db   = db_connect();
    //     $pvmodule   = $this->db->table('Pvmodule p')
    //                 ->select('*')
    //                 ->orderBy('pvmodule_id' , 'DESC')
    //                 ->get()->getResultArray();
    //     echo "<pre>";print_r($pvmodule);exit();
    //     foreach($pvmodule as $module) {
    //         $data['pvsummary'] = $module['name'].' '.$module['pvmanu'].' '.$module['pvtype'];
    //         $result = $this->db->table('Pvmodule')->update($data,['pvmodule_id' =>$module['pvmodule_id']]);
    //     }
    // }
}
