<?php

namespace App\Controllers\Project\String;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\StringModel;
use App\Models\PvmoduledbModel;
use App\Models\OptimizerdbModel;
use App\Models\ContactModel;
use App\Models\PvmoduleModel;
use App\Models\SiteModel;
use App\Models\LogbookModel;
use App\Models\InverterModel;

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
        $this->contact      = new ContactModel();
        $this->pv_module    = new PvmoduleModel();
        $this->site         = new SiteModel();
        $this->logbook      = new LogbookModel();
        $this->inverter     = new InverterModel();
    }

    public function view_string()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('string/view_string',$data);
    }


    public function action($id='')
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if ($this->request->getPost()) {
            // print_r($this->request->getPost());exit();
            $post       = $this->request->getPost();
            $id         = $this->string->get_stringid('count',$post['string_id']);
            $count      = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $post['string_id']]);
            $results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $post['string_id']]);
            // print_r($results);exit();
            $inv_data   = $this->inverter->getinverter('row', ['Inverter'], ['string' => $post['string_id'], 'page' => 'inverter']);
            if ($inv_data){
                $update_inv = $this->updateinverter($post['string_id'],$inv_data,'2');
            }  
            $data       = [ 
                            'id'        => $post['string_id'],
                            'site'      => $post['pvsite'],
                            'name'      => $post['string_name'],
                            'notes'     => $post['notes'],
                            'stpower'   => $post['stpower'],
                            'stnrmod'   => $count,
                            'stinv'     => $post['stinv'],
                            'stopt'     => $post['stopt'],
                            'stuoc'     => $post['stuoc'],
                            'quantity'  => $post['quantity'],
                            'type'      => $post['type'],
                            'supplier'  => $post['supplier'],
                        ];
            if ($count > '0') {
                $i =1;
                $pvmod_arr = [];
                foreach($results as $result) {
                    $pvmod = $count.' x '.$result['pvmanu'].' '.$result['pvtype'];
                    if (!in_array($pvmod,$pvmod_arr)) {
                        array_push($pvmod_arr,$pvmod);
                    }
                    $i++;
                }
                $stpvmodule = implode(',', $pvmod_arr);
                $data['stpvmodule'] = $stpvmodule;
                if ($post['stinv'] != '') {
                    $data['stsummary']  = $post['string_name'].' '.$stpvmodule.' '.$post['stpower'].'kWp '.$post['stinv'];
                }else {
                    $data['stsummary']  = $post['string_name'].' '.$stpvmodule.' '.$post['stpower'].'kWp';
                }
                // print_r($data);exit();

            }
            $old_data   = $this->string->get_string_list('row', ['string','site'], ['id' => $post['string_id']]);
            $result     = $this->string->action($data);
            $data       = $this->string->get_string_list('row', ['string','site'], ['id' => $post['string_id']]);
            $string_id  = (isset($old_data['string_id']) && ($old_data['string_id'] != $data['string_id'])) ? '<b>'.$data['string_id'].'</b>' : $data['string_id'];
            $sitename   = (isset($old_data['sitename']) && ($old_data['sitename'] != $data['sitename'])) ? '<b>'.$data['sitename'].'</b>' : $data['sitename'];
            $name       = (isset($old_data['name']) && ($old_data['name'] != $data['name'])) ? '<b>'.$data['name'].'</b>' : $data['name'];
            $notes      = (isset($old_data['notes']) && ($old_data['notes'] != $data['notes'])) ? '<b>'.htmlspecialchars($data['notes']).'</b>' : $data['notes'];
            $stpower    = (isset($old_data['stpower']) && ($old_data['stpower'] != $data['stpower'])) ? '<b>'.$data['stpower'].'</b>' : $data['stpower'];
            $stnrmod    = (isset($old_data['stnrmod']) && ($old_data['stnrmod'] != $data['stnrmod'])) ? '<b>'.$data['stnrmod'].'</b>' : $data['stnrmod'];
            $stinv      = (isset($old_data['stinv']) && ($old_data['stinv'] != $data['stinv'])) ? '<b>'.$data['stinv'].'</b>' : $data['stinv'];
            $stopt      = (isset($old_data['stopt']) && ($old_data['stopt'] != $data['stopt'])) ? '<b>'.$data['stopt'].'</b>' : $data['stopt'];
            $stuoc      = (isset($old_data['stuoc']) && ($old_data['stuoc'] != $data['stuoc'])) ? '<b>'.$data['stuoc'].'</b>' : $data['stuoc'];
            $stpvmodule = (isset($old_data['stpvmodule']) && ($old_data['stpvmodule'] != $data['stpvmodule'])) ? '<b>'.$data['stpvmodule'].'</b>' : $data['stpvmodule'];
            $stsummary  = (isset($old_data['stsummary']) && ($old_data['stsummary'] != $data['stsummary'])) ? '<b>'.$data['stsummary'].'</b>' : $data['stsummary'];
            $post_data      = [
                                'string_id'     => $string_id,
                                'pvsite'        => $sitename,
                                'name'          => $name,
                                'notes'         => $notes,
                                'stpower'       => $stpower,
                                'stnrmod'       => $stnrmod,
                                'stinv'         => $stinv,
                                'stopt'         => $stopt,
                                'stuoc'         => $stuoc,
                                'stpvmodule'    => $stpvmodule,
                                'stsummary'     => $stsummary,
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
            return redirect()->to(base_url().'project/view_string');
        }
        helper('form');
        if ($id != '') {
            // print_r($id);exit();
            $result = $this->string->get_string_list('row', ['string'], ['id' => $id,'page' => 'string']);
            // print_r($result);exit();
            if($result){
                $data['id']     = $result['string_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_string'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $string_count = $this->string->get_stringid('count','');
            $string_result = $this->string->get_stringid('row','');
            if ($string_count > 0) {
                $data['id'] = $string_result['string_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
            $listupdate     = $this->pv_module->delete_data($data['id']);
        }



        
        // $pvsite         = $this->string->get_pvsite('all');
        $pv_site    = [];
        $pvmodule   = [];
        $optimizer  = [];
        $contacts   = [];

        $listupdate     = $this->pv_module->delete_data('0');
        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $pvmoduledb     = $this->pvmodule->get_module_list('all', ['pvmodule'], ['page' => 'pvmoduledb']);
        $optmizerdb     = $this->optimizer->get_optimizer_list('all',['optimizerdb'],['page' => 'optimizerdb']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact','type' => '3']);
        foreach ($sitedata as $module) {
            $pv_site[$module['site_id']]              = ucfirst($module['name']);
        }
        foreach ($pvmoduledb as $module) {
            $pvmodule[$module['pvmoduledb_id']]     = ucfirst($module['manufacturer']).' '.$module['name'];
        }
        foreach ($optmizerdb as $module) {
            $optimizer[$module['optimizerdb_id']]   = ucfirst($module['manufacturer']).' '.$module['name'];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }
        $data['pvmodule']     = ['' => 'Please Select']+$pvmodule;
        $data['optimizer']    = ['' => 'Please Select']+$optimizer;
        $data['pvsite']       = ['' => 'Please Select']+$pv_site;
        $data['contact']      = ['' => 'Please Select']+$contacts;
        $data['site_lang']    = $site_lang;
        // $data['result'] = $result;
        // print_r($data);exit();

        return view('string/add_string', $data);
        // return view('add');
    }
    
    public function DTstring()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->string->get_string_list('count', ['string','site'], ['page' => 'string','status' =>'1']+$post);
        $stringlist     = $this->string->get_string_list('all', ['string','site'], ['page' => 'string','status' =>'1']+$post);
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($stringlist as $result) {
                $alert_function = "sweetalert('".base_url()."project/string/delete','".$result['string_id']."')";
                $totalrecords[] = [
                                    'options'   => '<a href="'.base_url().'project/string/action/'.$result['string_id'].'">Edit</a> | <a onclick="'.$alert_function.'" >Delete</a> | <a href="'.base_url().'project/string/copy_action/'.$result['string_id'].'" >Copy</a>',
                                    'string_id' => $result['string_id'],
                                    'site'      => $result['sitename'],
                                    'name'      => $result['name'],
                                    'notes'     => $result['notes'],
                                    'stpower'   => $result['stpower'],
                                    'stnrmod'   => $result['stnrmod'],
                                    'stinv'     => $result['stinv'],
                                    'stopt'     => $result['stopt'],
                                    'stuoc'     => $result['stuoc'],
                                    'stpvmodule'=> $result['stpvmodule'],
                                    'stsummary' => $result['stsummary']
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

    public function DTpvmodule()
    {
        helper('form');
        $post       = $this->request->getPost();
        $id         = $post['id'];
        $pvmodule   = [];
        $optimizer  = [];
        $contacts   = [];

        $pvmoduledb     = $this->pvmodule->get_module_list('all', ['pvmodule'], ['page' => 'pvmoduledb']);
        $optmizerdb     = $this->optimizer->get_optimizer_list('all',['optimizerdb'],['page' => 'optimizerdb']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact']);
        foreach ($pvmoduledb as $module) {
            $pvmodule[$module['pvmoduledb_id']]     = ucfirst($module['manufacturer']).' '.$module['name'];
        }
        foreach ($optmizerdb as $module) {
            $optimizer[$module['optimizerdb_id']]   = ucfirst($module['manufacturer']).' '.$module['name'];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = ucfirst($module['name']).', '.$module['location'];
        }
        $pvmodule     = ['' => 'Please Select']+$pvmodule;
        $optimizer    = ['' => 'Please Select']+$optimizer;
        $contacts     = ['' => 'Please Select']+$contacts;

        $string_id  = $this->string->get_stringid('row',$id);
        // print_r($string_id);exit();

        if (empty($string_id)) {
            $id = 0;
        }
        $count      = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $id]);
        $results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $id]);
        $totalrecords   = [];
        $i  = '1';
        foreach ($results as $result) {
            // print_r($result);exit();
            $name       = '<input type="text" name="name" class="name" id="name" data-id="'.$result['pvmodule_id'].'" value="'.$result['name'].'" >';

            $pvmodules  = form_dropdown('type', $pvmodule , $result['type'], ['id' => 'type'.$result['pvmodule_id'], 'class' => 'type','data-type' => 'type', 'data-id' => $result['pvmodule_id']]);
            $contact    = form_dropdown('supplier', $contacts , $result['supplier'], ['id' => 'supplier'.$result['pvmodule_id'], 'class' => 'supplier','data-type' => 'supplier', 'data-id' => $result['pvmodule_id']]);
            $optimizers = form_dropdown('optimizer', $optimizer , $result['optimizer'], ['id' => 'optimizer'.$result['pvmodule_id'], 'class' => 'optimizer','data-type' => 'optimizer', 'data-id' => $result['pvmodule_id']]);
            if ($count == $i) {
                $button = '<button class="add_pvm">Add Pvmodule</button>';
            }else {
                $button = '';
            }
            $totalrecords[] = [
                                'name'      => $name,
                                'type'      => $pvmodules,
                                'supplier'  => $contact,
                                'optimizer' => $optimizers,
                                'action'    => $button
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

    public function update_pvmodule()
    {
        $post       = $this->request->getPost();

        $data[$post['type']]    = $post['value'];
        if ($post['type'] == 'optimizer' && $post['value'] != '') {
            $optmizerdata   = $this->optimizer->get_optimizer_list('row',['optimizerdb'],['id' => $post['value'],'page' => 'optimizerdb']);
            $data['pvoptmanu']  = $optmizerdata['manufacturer'];
            $data['pvopttype']  = $optmizerdata['name'];
        }elseif ($post['type'] == 'optimizer' && $post['value'] == '') {
            $data['pvoptmanu']  = '';
            $data['pvopttype']  = '';
        }
        // print_r($post);exit;
        $result     = $this->pv_module->update_data($data,$post['id']);
        $site2      = $this->updatesite($post['site']);
    }

    public function pvmodule_dropdown()
    {
        helper('form');
        $post       = $this->request->getPost();

        $id         = $post['id'];
        if ($post['update'] == '1') {
            $update = $this->pv_module->update_string($id);
        }
        $count      = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $id, 'site' => $post['site']]);
        $results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $id, 'site' => $post['site']]);
        // print_r($results);exit();

        if (empty($results)) {
            $string_id  = $this->string->get_stringid('row',$id);
            if (empty($string_id)) {
                $id = 0;
            }
            $results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $id, 'site' => $post['site']]);
        }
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
                $count_arr  = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $id, 'site' => $post['site'], 'pvmanu' => $result['pvmanu'], 'pvtype' => $result['pvtype']]);
                $pv_mod     = $count_arr.' x '.$result['pvmanu'].' '.$result['pvtype'];
                array_push($pvmod_arr,$pvmod);
                array_push($pvmod_list,$pv_mod);
            }
            $i++;
        }
        $pvmodules        = implode(',', $pvmod_list);
        $data['pvpower']  = number_format($pvpower/1000 ,2) ;
        $data['pvuoc']    = number_format($pvuoc ,2) ;
        $data['opt']      = $opt;
        $data['pvmodule'] = $pvmodules;

        echo json_encode($data);
    }

    public function pvmodule()
    {
        $post       = $this->request->getPost();
        $data       = [];
        parse_str($post['data'], $data);
        // print_r($data);exit();
        $quantity   = $data['quantity'];
        $type       = $data['type'];
        $supplier   = $data['supplier'];
        $string_id  = $this->string->get_stringid('row',$post['id']);
        if (empty($string_id)) {
            $stringid = 0;
        }else {
            $stringid = $post['id'];
        }
        $pv_data    = [
                        'id'    => $stringid,
                        'quantity'  => $quantity,
                        'type'      => $type,
                        'supplier'  => $supplier,
                    ];
        // $pv_result  = $this->string->action($pv_data);
        $pvmoduledb = $this->pvmodule->get_module_list('row', ['pvmodule'], ['id' => $type, 'page' => 'pvmoduledb']);
        $pv_count   = $this->pv_module->get_pv_module_list('count',['pv_module'],['id' => $stringid] );
        $sitedata   = $this->site->getsite('row',['site'],['id' => $post['site']]);
        $warranty   = intval($pvmoduledb['product_warranty']);
        $warrantyst   = date('Y-m-d',strtotime($sitedata['site_startup_date']));
        $warrantyend= date('Y-m-d',strtotime($sitedata['site_startup_date']."$warranty years"));
        if ($pvmoduledb != '') {
            $request_data = [
                            'type'      => $type,
                            'site'      => $post['site'],
                            'string_id' => $stringid,
                            'supplier'  => $data['supplier'],
                            'pvmanu'    => $pvmoduledb['manufacturer'],
                            'pvtype'    => $pvmoduledb['name'],
                            'pvstring'  => $post['name'],
                            'warranty_start'=> $warrantyst,
                            'warranty_end'  => $warrantyend,
                            'pvpower'   => $pvmoduledb['pmpp'],
                            'pvumpp'    => $pvmoduledb['umpp'],
                            'pvimpp'    => $pvmoduledb['impp'],
                            'pvuoc'     => $pvmoduledb['uoc'],
                            'pvisc'     => $pvmoduledb['isc'],
                            'pvtcvoc'   => $pvmoduledb['tcvoc'],
                            'pvlen'     => $pvmoduledb['length'],
                            'pvwid'     => $pvmoduledb['width'],
                            'pvhei'     => $pvmoduledb['height'],
                            'pvsummary' => $pvmoduledb['manufacturer'].' '.$pvmoduledb['name'],
                        ];
        }else {
            $request_data = [
                            'type'      => $type,
                            'site'      => $post['site'],
                            'string_id' => $post['id'],
                            'supplier'  => $data['supplier'],

                        ];
        }
        
        $count  = $pv_count+1;
        for ($i=0; $i < $quantity ; $i++) { 
            $request_data['name']       = $post['name'].$count;
            $request_data['pvsummary']  = $request_data['name'].' '.$request_data['pvsummary'];
            // print_r($request_data);exit();
            $result = $this->pv_module->action($request_data);
            // print_r($request_data['name']);
            $count  = $count+1;
        }
    }

    public function copy_action($id='')
    {   
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        helper('form');
        if($id != '')
        {
            $result     = $this->string->get_string_list('row', ['string'], ['id' => $id,'page' => 'string']);
            $copy_id    = $this->string->get_stringid('row','');
            if($result){
                $data['id']     = $copy_id['string_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_string'); 
            }
            $listupdate = $this->pv_module->delete_data('0');
            $pvmodule   = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $id]);
            foreach ($pvmodule as $request) {
                $request_data   =   [
                                        'type'      => $request['type'],
                                        'site'      => $request['site'],
                                        'string_id' => '',
                                        'name'      => $request['name'],
                                        'supplier'  => $request['supplier'],
                                        'optimizer' => $request['optimizer'],
                                        'note'      => $request['note'],
                                        'pvmanu'    => $request['pvmanu'],
                                        'pvtype'    => $request['pvtype'],
                                        'pvstring'  => $request['pvstring'],
                                        'pvpower'   => $request['pvpower'],
                                        'pvumpp'    => $request['pvumpp'],
                                        'pvimpp'    => $request['pvimpp'],
                                        'pvuoc'     => $request['pvuoc'],
                                        'pvisc'     => $request['pvisc'],
                                        'pvtcvoc'   => $request['pvtcvoc'],
                                        'pvlen'     => $request['pvlen'],
                                        'pvwid'     => $request['pvwid'],
                                        'pvhei'     => $request['pvhei'],
                                        'pvopttype' => $request['pvopttype'],
                                        'pvoptmanu' => $request['pvoptmanu'],
                                        'pvsummary' => $request['pvsummary'],
                                    ]; 

                $result = $this->pv_module->action($request_data);
            }
            $data['page']       = 'Copy';
            $data['page_type']  = '4';
            $data['copy_id']    = $copy_id['string_id'];
            $listupdate         = $this->pv_module->delete_data('0');

        }
        $pv_site    = [];
        $pvmodule   = [];
        $optimizer  = [];
        $contacts   = [];
        $pv_site['']    = 'Please Select';
        $pvmodule['']   = 'Please Select';
        $optimizer['']  = 'Please Select';
        $contacts['']   = 'Please Select';
        $pvmoduledb     = $this->pvmodule->get_module_list('all', ['pvmodule'], ['page' => 'pvmoduledb']);
        $optmizerdb     = $this->optimizer->get_optimizer_list('all',['optimizerdb'],['page' => 'optimizerdb']);
        $contact_list   = $this->contact->get_contact_list('all',['contact'],['page' => 'contact']);
        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        foreach ($sitedata as $module) {
            $pv_site[$module['site_id']]              = ucfirst($module['name']);
        }
        foreach ($pvmoduledb as $module) {
            $pvmodule[$module['pvmoduledb_id']]     = $module['manufacturer'].' '.$module['name'];
        }
        foreach ($optmizerdb as $module) {
            $optimizer[$module['optimizerdb_id']]   = $module['manufacturer'].' '.$module['name'];
        }
        foreach ($contact_list as $module) {
            $contacts[$module['contact_id']]        = $module['name'].', '.$module['location'];
        }
        $data['pvmodule']     = ['' => 'Please Select']+$pvmodule;
        $data['optimizer']    = ['' => 'Please Select']+$optimizer;
        $data['pvsite']       = ['' => 'Please Select']+$pv_site;
        $data['contact']      = ['' => 'Please Select']+$contacts;
        $data['site_lang']    = $site_lang;
        return view('string/add_string',$data);
    }

    public function delete()
    {
        $session        = session();
        $sessionData    = $session->get('sitedetails');
        $post   = $this->request->getPost();
        $data       = $this->string->get_string_list('row', ['string','site'], ['id' => $post['id']]);
        $inv_data   = $this->inverter->getinverter('row', ['Inverter'], ['string' => $post['id'], 'page' => 'inverter']);
        // print_r($inv_data);exit();
        if ($inv_data){
            $update_inv = $this->updateinverter($post['id'],$inv_data,'3');
        }   
        // echo "string";exit();
        $result = $this->string->delete_action($post['id']);
        $post_data      = [
                            'string_id'     => $data['string_id'],
                            'pvsite'        => $data['sitename'],
                            'name'          => $data['name'],
                            'notes'         => $data['notes'],
                            'stpower'       => $data['stpower'],
                            'stnrmod'       => $data['stnrmod'],
                            'stinv'         => $data['stinv'],
                            'stopt'         => $data['stopt'],
                            'stuoc'         => $data['stuoc'],
                            'stpvmodule'    => $data['stpvmodule'],
                            'stsummary'     => $data['stsummary'],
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

    public function updateinverter($string_id, $inv_data, $type)
    {
        $string_ids     = explode(',',$inv_data['string']);
        // echo "<pre>";print_r($string_ids);exit();
        $string_val     = [];
        $pvmodule_val   = [];
        $id = [];
        // sort($post['string']);
        foreach ($string_ids as $item) {
            // print_r($item);exit();
            if ($type == '3') {
                if ($item != $string_id) {
                    $string_data    = $this->string->get_string_list('row', ['string'], ['id' => $item,'asc'=>true,'status' => '1']);
                    $pvmodule_val[] = $this->pv_module->get_pv_module_list('all', ['pv_module'], ['id' => $item,'asc'=>true,'page' => 'inverter']);
                    if ($string_data) { // Check if data is not null or empty
                        $string_val[] = $string_data;
                    }
                    // $data   = [ 
                    //     'id'        => $item,
                    //     'stinv'     => ''
                    // ];
                    // $subsequent     = $this->string->action($data);
                    $id[]   = $item;
                }
            }else {
                $string_data    = $this->string->get_string_list('row', ['string'], ['id' => $item,'asc'=>true,'status' => '1']);
                    $pvmodule_val[] = $this->pv_module->get_pv_module_list('all', ['pv_module'], ['id' => $item,'asc'=>true,'page' => 'inverter']);
                    if ($string_data) { // Check if data is not null or empty
                        $string_val[] = $string_data;
                    }
                    // $data   = [ 
                    //     'id'        => $item,
                    //     'stinv'     => ''
                    // ];
                    // $subsequent     = $this->string->action($data);
                    $id[]   = $item;
            }
            
        }
        // print_r($string_val);exit();
        $pvpower_values = [];
        $pvmanu = [];
        $pvtype = [];
        $pvuoc = [];
        $pvumpp = [];
        $pvisc = [];
        $pvimpp = [];
        $pvtcvoc = [];
        $pvoptmanu = [];
        $pvopttype = [];
        
        // Process pvmodule_val
        foreach ($pvmodule_val as $module_group) {
            foreach ($module_group as $module) {
                if (!empty($module['pvmanu']) && !in_array($module['pvmanu'], $pvmanu, true)) {
                    $pvmanu[] = $module['pvmanu'];
                }
        
                if (!empty($module['pvpower'])) {
                    $pvpower_values[] = $module['pvpower'];
                }
        
                if (!empty($module['pvtype']) && !in_array($module['pvtype'], $pvtype, true)) {
                    $pvtype[] = $module['pvtype'];
                }
        
                if (!empty($module['pvuoc']) && !in_array($module['pvuoc'], $pvuoc, true)) {
                    $pvuoc[] = $module['pvuoc'];
                }
        
                if (!empty($module['pvumpp']) && !in_array($module['pvumpp'], $pvumpp, true)) {
                    $pvumpp[] = $module['pvumpp'];
                }
        
                if (!empty($module['pvisc']) && !in_array($module['pvisc'], $pvisc, true)) {
                    $pvisc[] = $module['pvisc'];
                }
        
                if (!empty($module['pvimpp']) && !in_array($module['pvimpp'], $pvimpp, true)) {
                    $pvimpp[] = $module['pvimpp'];
                }
        
                if (!empty($module['pvtcvoc']) && !in_array($module['pvtcvoc'], $pvtcvoc, true)) {
                    $pvtcvoc[] = $module['pvtcvoc'];
                }
        
                if (!empty($module['pvoptmanu']) && !in_array($module['pvoptmanu'], $pvoptmanu, true)) {
                    $pvoptmanu[] = $module['pvoptmanu'];
                }
        
                if (!empty($module['pvopttype']) && !in_array($module['pvopttype'], $pvopttype, true)) {
                    $pvopttype[] = $module['pvopttype'];
                }
            }
        }

        // echo "<pre>";
        // print_r($pvmodule_val);
        // print_r($pvtcvoc);die;
        
        // Convert arrays to strings for final output
        $InvModmanuf = !empty($pvmanu) ? implode(' , ', $pvmanu) : '';
        $InvModtype = !empty($pvtype) ? implode(' , ', $pvtype) : '';
        $InvModuoc = !empty($pvuoc) ? implode(' , ', $pvuoc) : '';
        $InvModumpp = !empty($pvumpp) ? implode(' , ', $pvumpp) : '';
        $InvModisc = !empty($pvisc) ? implode(' , ', $pvisc) : '';
        $InvModimpp = !empty($pvimpp) ? implode(' , ', $pvimpp) : '';
        $InvModtcvoc = !empty($pvtcvoc) ? implode(' , ', $pvtcvoc) : '';
        $InvOptmanuf = !empty($pvoptmanu) ? implode(' , ', $pvoptmanu) : '';
        $InvOpttype = !empty($pvopttype) ? implode(' , ', $pvopttype) : '';
        
        // Print debug outputs (optional)
        // print_r($InvModmanuf);
        // print_r($InvModtype);
        // print_r($InvModuoc);
        // print_r($InvModisc);
        // print_r($InvModimpp);
        // print_r($InvModtcvoc);
        // print_r($InvOptmanuf);
        // print_r($InvOpttype);
        // exit();
        $formatted_values   = [];
        foreach ($pvpower_values as $power) {
            $formatted_values[] = $power;
        }
        $pvpower_string = '(' . implode(' + ', $formatted_values) . ')';

        $stpower_sum = [];
        $stpvmodule = [];
        $strlist = [];

        $stopt = [];
        foreach ($string_val as $val) {
            if (isset($val['stpower']) && is_numeric($val['stpower'])) {
                $stpower_sum[] =$val['stpower'];
            }

            if (!empty($val['stpvmodule'])) {
                $stpvmodule[] = $val['stpvmodule'];
            }

            if (!empty($val['stpower'])) {
                $strlist[] = $inv_data['name'] . $val['stpvmodule'] ." ".$val['stpower']."kWp";
            }
            if (!empty($val['stopt'])) {
                $stopt[] = $val['stopt'];
            }
            if (!empty($val['stsummary'])) {

                $string     = $this->updatestring($val['string_id']);       
            }
        }

        // print_r($string_val);die;

        // print_r($stopt);die;

        // print_r($string_val);die;

        $totalStopt = array_sum($stopt);
        $stpower_sum = array_map('floatval', $stpower_sum);

        $totalstpower_sum = array_sum($stpower_sum);

        $stringcount    = count($string_val);
        if ($stringcount > 0) {
            foreach ($string_val as $index => $val) {  
                $InvStrname = 'InvStrname' . ($index + 1);
                $InvStrnrmod = 'InvStrnrmod' . ($index + 1);
                $InvStrpow = 'InvStrpow' . ($index + 1);
                $InvStruoc = 'InvStruoc' . ($index + 1);
                $InvStrnropt = 'InvStrnropt' . ($index + 1);

                $post[$InvStrname] = isset($val['name']) ? $val['name'] : '';
                $post[$InvStrnrmod] = isset($val['stnrmod']) ? $val['stnrmod'] : '';
                $post[$InvStrpow] = isset($val['stpower']) ? $val['stpower'] : '';
                $post[$InvStruoc] = isset($val['stuoc']) ? $val['stuoc'] : '';  
                $post[$InvStrnropt] = isset($val['stopt']) ? $val['stopt'] : '';
            }
        }
        $stringcount= $stringcount + 1;
        for ($i=$stringcount; $i <= 12; $i++) { 
            // $i  = ($i == 0) ? $i+1 : $i;
            $InvStrname = 'InvStrname' . ($i);
            $InvStrnrmod = 'InvStrnrmod' . ($i);
            $InvStrpow = 'InvStrpow' . ($i);
            $InvStruoc = 'InvStruoc' . ($i);
            $InvStrnropt = 'InvStrnropt' . ($i);

            $post[$InvStrname] = '';
            $post[$InvStrnrmod] = '';
            $post[$InvStrpow] = '';
            $post[$InvStruoc] = '';  
            $post[$InvStrnropt] = '';
        }

        $InvModlist = !empty($stpvmodule) ? implode("\n", $stpvmodule) : '';
        $InvStrlist = !empty($strlist) ? implode("\n", $strlist) : '';
        
        // $InvOpt;

        // print_r($InvModlist);


        // echo "\n";
        // echo "<pre>";
        // echo "pvmodule_val data: ";
        // print_r($pvmodule_val);
        // echo "<br>";
        // die;


        if (isset($id)) {
            $post['string'] = implode(',', $id);
        }

        // $timestamp = strtotime($post['warranty_st']);
        // $post['warranty_start'] = date('Y-m-d', $timestamp);

        // $timestamps = strtotime($post['warranty_ed']);
        // $post['warranty_end'] = date('Y-m-d', $timestamps);
        // $invdb = $this->invdb->getinvdb('row', ['invdb'], ['id' => $post['type'], 'delete_status' => '1'], ['page' => 'inverter']);


        // $post['InvManu'] = $invdb['manufacturer'];
        // $post['InvType'] = $invdb['name'];
        // $post['InvPower'] = $invdb['pac'] / 1000;
        $post['InvDcpower']     = $totalstpower_sum;
        $post['InvModmanuf']    = $InvModmanuf;
        $post['InvModtype']     = $InvModtype;
        $post['InvModlist']     = $InvModlist;
        $post['InvStrlist']     = $InvStrlist;
        $post['InvModuoc']      = $InvModuoc;
        $post['InvModumpp']     = $InvModumpp;
        $post['InvModisc']      = $InvModisc;
        $post['InvModimpp']     = $InvModimpp;
        $post['InvModtcvoc']    = $InvModtcvoc;
        $post['InvOptmanuf']    = $InvOptmanuf;
        $post['InvOpttype']     = $InvOpttype;
        $post['InvOpt']         = $totalStopt;
        $post['inverter_id']    = $inv_data['inverter_id'];

        $result = $this->inverter->action($post);
    }

    public function updatestring($stringid)
    {
        $count      = $this->pv_module->get_pv_module_list('count', ['pv_module'],['id' => $stringid]);
        $results    = $this->pv_module->get_pv_module_list('all', ['pv_module'],['id' => $stringid]);
        $string     = $this->string->get_string_list('row',['string'],['id' => $stringid]);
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
        // return 1;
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
}
