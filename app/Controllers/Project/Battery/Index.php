<?php

namespace App\Controllers\Project\Battery;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\SiteModel;
use App\Models\BatdbModel;
use App\Models\BatteryModel;
use App\Models\InverterModel;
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
        $this->battery      = new BatteryModel();
        $this->batterydb    = new BatdbModel();
        $this->site         = new SiteModel();
        $this->inverter     = new InverterModel();
        $this->logbook      = new LogbookModel();
    }

    public function index()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('project/battery/index',$data);
    }


    public function action($id='')
    {
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        // print_r($sessionData);exit();
        if ($this->request->getPost()) {
            $post       = $this->request->getPost();
            $id         = $this->battery->get_batteryid('count',$post['battery_id']);
            $count      = $this->batterydb->getbatdb('count', ['batdb'],['id' => $post['type']]);
            $results    = $this->batterydb->getbatdb('row', ['batdb'],['id' => $post['type']]);
           
            if ($count > '0') {
                $post['bamanu']     = $results['manufacturer'];
                $post['batype']     = $results['name'];
                $post['bacap']      = ($post['nrofbat'] * $results['nominal_capacity'])/1000;
                $post['basummary']  = $post['name'].' '.$results['manufacturer'].' '.$results['name'].' '.$post['bacap'].'kWh';
            }
            $old_data = $this->battery->getbattery_list('row', ['battery'], ['id' => $post['battery_id']]);
            $result = $this->battery->action($post);
            $sitedata   = $this->site->getsite('row',['site'],['site_id' => $post['site']]);
            $sitename   = $sitedata['name'];
            $typedata   = $this->batterydb->getbatdb('row', ['batdb'], ['batdb_id' => $post['type']]);
            $typename   = $typedata['name'];
            $site_name  = (isset($old_data['site']) && ($old_data['site'] != $post['site'])) ? '<b>'.$sitename.'</b>' : $sitename;
            $name       = (isset($old_data['name']) && ($old_data['name'] != $post['name'])) ? '<b>'.$post['name'].'</b>' : $post['name'];
            $serialnumber   = (isset($old_data['serialnumber']) && ($old_data['serialnumber'] != $post['serialnumber'])) ? '<b>'.$post['serialnumber'].'</b>' : $post['serialnumber'];
            $nrofbat        = (isset($old_data['nrofbat']) && ($old_data['nrofbat'] != $post['nrofbat'])) ? '<b>'.$post['nrofbat'].'</b>' : $post['nrofbat'];
            $typename       = (isset($old_data['type']) && ($old_data['type'] != $post['type'])) ? '<b>'.$typename.'</b>' : $typename;
            $warranty_start = (isset($old_data['warranty_start']) && ($old_data['warranty_start'] != $post['warranty_start'])) ? '<b>'.$post['warranty_start'].'</b>' : $post['warranty_start'];
            $warranty_end   = (isset($old_data['warranty_end']) && ($old_data['warranty_end'] != $post['warranty_end'])) ? '<b>'.$post['warranty_end'].'</b>' : $post['warranty_end'];
            $notes          = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>'.$post['notes'].'</b>' : $post['notes'];
            $bamanu         = (isset($old_data['bamanu']) && ($old_data['bamanu'] != $post['bamanu'])) ? '<b>'.$post['bamanu'].'</b>' : $post['bamanu'];
            $batype         = (isset($old_data['batype']) && ($old_data['batype'] != $post['batype'])) ? '<b>'.$post['batype'].'</b>' : $post['batype'];
            $bacap          = (isset($old_data['bacap']) && ($old_data['bacap'] != $post['bacap'])) ? '<b>'.$post['bacap'].'</b>' : $post['bacap'];
            $basummary      = (isset($old_data['basummary']) && ($old_data['basummary'] != $post['basummary'])) ? '<b>'.$post['basummary'].'</b>' : $post['basummary'];
            $post_data      = [
                                'battery_id'    => $post['battery_id'],
                                'pvsite'        => $site_name,
                                'name'          => $name,
                                'serialnumber'  => $serialnumber,
                                'nrofbat'       => $nrofbat,
                                'type'          => $typename,
                                'warranty_start'=> $warranty_start,
                                'warranty_end'  => $warranty_end,
                                'notes'         => $notes,
                                'baManu'        => $notes,
                                'baType'        => $batype,
                                'baCap'         => $bacap,
                                'baSummary'     => $basummary,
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
            return redirect()->to(base_url().'project/view_battery');
        }
        helper('form');
        if ($id != '') {
            $result = $this->battery->getbattery_list('row', ['battery'], ['id' => $id]);
            if($result){
                $data['id']     = $result['battery_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'project/view_battery'); 
            }
            $data['page']       = 'Edit';
            $data['page_type']  = '2';
        }else {
            $battery_count    = $this->battery->get_batteryid('count','');
            $battery_result   = $this->battery->get_batteryid('row','');
            if ($battery_count > 0) {
                $data['id'] = $battery_result['battery_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
        }

        $pv_site    = [];
        $type       = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->batterydb->getbatdb('all', ['batdb'], ['delete_status' => '1']);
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
                            'id'      => $module['batdb_id'],
                            'name'    => ucfirst($module['manufacturer']).' '.$module['name'],
                            'warrant' => $module['product_warranty'],
                        ];
        }
        // usort($pv_site, function($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // });
        // asort($pv_site);

        $data['type']           = $type;
        $data['pvsite']         = $pv_site;
        $data['site_lang']      = $site_lang;

        return view('project/battery/action', $data);
    }
    
    public function DTbattery()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->battery->getbattery_list('count', ['battery','site','batterydb'], ['page' => 'battery','status' => '1']+$post);
        $batterylist    = $this->battery->getbattery_list('all', ['battery','site','batterydb'], ['page' => 'battery','status' => '1']+$post);
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($batterylist as $result) {
                $inverter_name  = [];  
                $invert_results = $this->inverter->getinverter('all', ['Inverter'],['pvmodule_id' => explode(',', $result['inverter'])]);
                foreach($invert_results as $data) {
                    array_push($inverter_name,$data['name']);
                }
                $alert_function = "sweetalert('".base_url()."project/battery/delete','".$result['battery_id']."')";
                $totalrecords[] = [
                                    'options'   => '<a href="'.base_url().'project/battery/action/'.$result['battery_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'project/battery/copy_action/'.$result['battery_id'].'" >'.lang('messages.Copy').'</a>',
                                    'battery_id'  => $result['battery_id'],
                                    'pvsite'        => $result['sitename'],
                                    'name'          => $result['name'],
                                    'serialnumber'  => $result['serial_number'],
                                    'nrofbat'       => $result['nrofbat'],
                                    'type'          => $result['typemanu'].' '.$result['typename'],
                                    'inverter'      => implode(',', $inverter_name),
                                    'w_start'       => $result['warranty_start'],
                                    'w_end'         => $result['warranty_end'],
                                    'notes'         => $result['notes'],
                                    'bamanu'        => $result['bamanu'],
                                    'batype'        => $result['batype'],
                                    'bacap'         => $result['bacap'],
                                    'basummary'     => $result['basummary'],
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
            $result     = $this->battery->getbattery_list('row', ['battery'], ['id' => $id]);
            $copy_id    = $this->battery->get_batteryid('row','');
            if($result){
                $data['id']     = $copy_id['battery_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/view_battery'); 
            }
            $data['page']       = 'Copy';
            $data['page_type']  = '4';
        }
        $pv_site    = [];
        $type       = [];

        $sitedata       = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $typedata       = $this->batterydb->getbatdb('all', ['batdb'], ['delete_status' => '1']);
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
                            'id'      => $module['batdb_id'],
                            'name'    => ucfirst($module['manufacturer']).' '.$module['name'],
                            'warrant' => $module['product_warranty'],
                        ];
        }
        // usort($pv_site, function($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // });
        // asort($pv_site);

        $data['type']           = $type;
        $data['pvsite']         = $pv_site;
        $data['site_lang']      = $site_lang;
        return view('project/battery/action',$data);
    }

    public function delete()
    {
        $session        = session();
        $sessionData    = $session->get('sitedetails');
        $post           = $this->request->getPost();
        $data           = $this->battery->getbattery_list('row', ['battery','site','batterydb'], ['status' => '1','id' => $post['id']]);
        // print_r($data);exit();
        $result = $this->battery->delete_action($post['id']);
        $post_data      = [
                            'battery_id'    => $data['battery_id'],
                            'pvsite'        => $data['sitename'],
                            'name'          => $data['name'],
                            'serialnumber'  => $data['serial_number'],
                            'nrofbat'       => $data['nrofbat'],
                            'type'          => $data['typename'],
                            'warranty_start'=> $data['warranty_start'],
                            'warranty_end'  => $data['warranty_end'],
                            'notes'         => $data['notes'],
                            'baManu'        => $data['bamanu'],
                            'baType'        => $data['batype'],
                            'baCap'         => $data['bacap'],
                            'baSummary'     => $data['basummary'],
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

    public function addinverter()
    {
        helper('form');
        $post   = $this->request->getPost();
        $id     = $post['id'];
        // print_r($post);exit();
        $inverter_list    = $this->inverter->getinverter('all',['Inverter'],['site' => $id]);
        // print_r($pvmodule_list);exit();
        $inverter     = [];
        foreach ($inverter_list as $result) {
            $inverter[$result['inverter_id']] = $result['name'];
        }

        $inverter_drop  = form_dropdown('inverter[]', $inverter , '', ['id' => 'inverter', 'class' => 'inverter chosen-select', 'multiple' => 'multiple']);

        $data['inverter_drop']    = $inverter_drop;
        echo json_encode($data);
    }

    public function calculation()
    {
        helper('form');
        $post   = $this->request->getPost();
        $id     = $post['id'];
        $results    = $this->batterydb->getbatdb('row', ['batdb'],['id' => $id]);
        $post['bamanu']     = $results['manufacturer'];
        $post['batype']     = $results['name'];
        $post['nominal']    = $results['nominal_capacity'];
        echo json_encode($post);
    }

}
