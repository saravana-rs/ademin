<?php

namespace App\Controllers\Project\Inverter;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\InvdbModel;
use App\Models\SpdTypeModel;
use App\Models\StringModel;
use App\Models\SiteModel;
use App\Models\InverterModel;
use App\Models\ContactModel;
use App\Models\PvmoduleModel;
use App\Models\LogbookModel;


class Index extends Controller
{
    public function __construct()
    {

        $session = session();
        $language = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->string = new StringModel();
        $this->invdb = new InvdbModel();
        $this->inverter = new InverterModel();
        $this->site = new SiteModel();
        $this->contact = new ContactModel();
        $this->logbook      = new LogbookModel();
        $this->pv_module = new PvmoduleModel();
        helper('form');


    }

    public function index()
    {

        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        $data['page'] = "Listinverter";
        // helper('form');
        return view('project/inverter/index', $data);
    }




    public function DTinverter()
    {
        helper('form');
        $post = $this->request->getPost();

        $count = $this->inverter->getinverter('count', ['Inverter','invdb','site','string','contact'], ['page' => 'inverter'] + $post);
        $results = $this->inverter->getinverter('all', ['Inverter','invdb','site','string','contact'], ['page' => 'inverter'] + $post);
        // echo "<pre>";print_r($results);exit();


        $totalrecords = [];
        $i = '1';
        foreach ($results as $result) {
            //   echo "<pre>" ;
            //  print_r($result);
            //  echo "</pre>" ;
            //  die;


           


            $string_list = explode(",", $result['string']);
            $string_names = []; 
            
            foreach ($string_list as $item) {
                $string = $this->string->get_string_list('row', ['string'], ['id' => $item, 'status' => '1'], ['page' => 'inverter']);
                if (isset($string['name'])) {
                    $string_names[] = $string['name'];
                }
            }
            $string_names = implode(",", $string_names);


            $site = $this->site->getsite('row', ['Site'], ['id' => $result['site'], 'status' => '1'], ['page' => 'inverter']);
            $type = $this->invdb->getinvdb('row', ['invdb'], ['id' => $result['type'], 'delete_status' => '1'], ['page' => 'inverter']);
            
            $contact = $this->contact->get_contact_list('row', ['contact'], ['id' => $result['supplier'], 'type' => '3'], ['page' => 'contact']);
            $alert_function = "sweetalert('" . base_url() . "project/inverter/delete','" . $result['inverter_id'] . "')";
            $totalrecords[] = [
                'options' => '<a href="' . base_url() . 'project/inverter/action/' . $result['inverter_id'] . '">' . lang('messages.Edit') . '</a> | '
                . '<a onclick="' . $alert_function . '">' . lang('messages.Delete') . '</a> | '
                . '<a href="' . base_url() . 'project/inverter/copy_action/' . $result['inverter_id'] . '">' . lang('messages.Copy') . '</a>',
                'inverter_id' => $result['inverter_id'],
                'site' => isset($site['name']) && !empty($site['name']) ? $site['name'] : '',
                'name' => $result['name'] ?? "",
                'type' => ($type['manufacturer'] ?? "") . " " . ($type['name'] ?? ""),
                'serial_number' => $result['serial_number'] ?? "",
                'string' => $string_names ?? "",
                'supplier' => (isset($contact['name']) ? $contact['name'] : '') . ' ' . (isset($contact['location']) ? $contact['location'] : ''),
                'warranty_start' => isset($result['warranty_start']) ? date("d.m.Y", strtotime($result['warranty_start'])) : '',
                'warranty_end' => isset($result['warranty_end']) ? date("d.m.Y", strtotime($result['warranty_end'])) : '',
                'notes' => $result['notes'] ?? "",
                'invManu' => $result['InvManu'] ?? "",
                'InvType' => $result['InvType'] ?? "",
                'InvPower' => $result['InvPower'] ?? "",
                'InvDcpower' => $result['InvDcpower'] ?? "",
                'InvModmanuf' => $result['InvModmanuf']?? "",
                'InvModtype' => $result['InvModtype']?? "",
                'InvModlist' => nl2br($result['InvModlist']) ?? "",
                'InvStrlist' => nl2br($result['InvStrlist'])?? "",
                'InvModuoc' => $result['InvModuoc'] ?? "",
                'InvModumpp' => $result['InvModumpp'] ?? "",
                'InvModisc' => $result['InvModisc'] ?? "",
                'InvModimpp' => $result['InvModimpp'] ?? "",
                'InvModtcvoc' => $result['InvModtcvoc'] ?? "",
                'InvOptmanuf' => $result['InvOptmanuf'] ?? "",
                'InvOpttype'  => $result['InvOpttype'] ?? "",
                'invopt'      => $result['InvOpt'] ?? "",
                'InvStrname1' => $result['InvStrname1'] ?? '',
                'InvStrname2' => $result['InvStrname2'] ?? '',
                'InvStrname3' => $result['InvStrname3'] ?? '',
                'InvStrname4' => $result['InvStrname4'] ?? '',
                'InvStrname5' => $result['InvStrname5'] ?? '',
                'InvStrname6' => $result['InvStrname6'] ?? '',
                'InvStrname7' => $result['InvStrname7'] ?? '',
                'InvStrname8' => $result['InvStrname8'] ?? '',
                'InvStrname9' => $result['InvStrname9'] ?? '',
                'InvStrname10' => $result['InvStrname10'] ?? '',
                'InvStrname11' => $result['InvStrname11'] ?? '',
                'InvStrname12' => $result['InvStrname12'] ?? '',
                'invStrnrmod1' => $result['InvStrnrmod1'] ?? '',
                'invStrnrmod2' => $result['InvStrnrmod2'] ?? '',
                'invStrnrmod3' => $result['InvStrnrmod3'] ?? '',
                'invStrnrmod4' => $result['InvStrnrmod4'] ?? '',
                'invStrnrmod5' => $result['InvStrnrmod5'] ?? '',
                'invStrnrmod6' => $result['InvStrnrmod6'] ?? '',
                'invStrnrmod7' => $result['InvStrnrmod7'] ?? '',
                'invStrnrmod8' => $result['InvStrnrmod8'] ?? '',
                'invStrnrmod9' => $result['InvStrnrmod9'] ?? '',
                'invStrnrmod10' => $result['InvStrnrmod10'] ?? '',
                'invStrnrmod11' => $result['InvStrnrmod11'] ?? '',
                'invStrnrmod12' => $result['InvStrnrmod12'] ?? '',
                'InvStrpow1' => $result['InvStrpow1'] ?? '',
                'InvStrpow2' => $result['InvStrpow2'] ?? '',
                'InvStrpow3' => $result['InvStrpow3'] ?? '',
                'InvStrpow4' => $result['InvStrpow4'] ?? '',
                'InvStrpow5' => $result['InvStrpow5'] ?? '',
                'InvStrpow6' => $result['InvStrpow6'] ?? '',
                'InvStrpow7' => $result['InvStrpow7'] ?? '',
                'InvStrpow8' => $result['InvStrpow8'] ?? '',
                'InvStrpow9' => $result['InvStrpow9'] ?? '',
                'InvStrpow10' => $result['InvStrpow10'] ?? '',
                'InvStrpow11' => $result['InvStrpow11'] ?? '',
                'InvStrpow12' => $result['InvStrpow12'] ?? '',
                'InvStruoc1' => $result['InvStruoc1'] ?? '',
                'InvStruoc2' => $result['InvStruoc2'] ?? '',
                'InvStruoc3' => $result['InvStruoc3'] ?? '',
                'InvStruoc4' => $result['InvStruoc4'] ?? '',
                'InvStruoc5' => $result['InvStruoc5'] ?? '',
                'InvStruoc6' => $result['InvStruoc6'] ?? '',
                'InvStruoc7' => $result['InvStruoc7'] ?? '',
                'InvStruoc8' => $result['InvStruoc8'] ?? '',
                'InvStruoc9' => $result['InvStruoc9'] ?? '',
                'InvStruoc10' => $result['InvStruoc10'] ?? '',
                'InvStruoc11' => $result['InvStruoc11'] ?? '',
                'InvStruoc12' => $result['InvStruoc12'] ?? '',
                'InvStrnropt1' => $result['InvStrnropt1'] ?? '',
                'InvStrnropt2' => $result['InvStrnropt2'] ?? '',
                'InvStrnropt3' => $result['InvStrnropt3'] ?? '',
                'InvStrnropt4' => $result['InvStrnropt4'] ?? '',
                'InvStrnropt5' => $result['InvStrnropt5'] ?? '',
                'InvStrnropt6' => $result['InvStrnropt6'] ?? '',
                'InvStrnropt7' => $result['InvStrnropt7'] ?? '',
                'InvStrnropt8' => $result['InvStrnropt8'] ?? '',
                'InvStrnropt9' => $result['InvStrnropt9'] ?? '',
                'InvStrnropt10' => $result['InvStrnropt10'] ?? '',
                'InvStrnropt11' => $result['InvStrnropt11'] ?? '',
                'InvStrnropt12' => $result['InvStrnropt12'] ?? '',
                'invsummary'    =>$result['InvSummary'] ?? "",
            ];


            $i++;
        }
        $json = array(
            "draw" => intval($post['draw']),
            "recordsTotal" => intval($count),
            "recordsFiltered" => intval($count),
            "data" => $totalrecords
        );
        echo json_encode($json);
    }


    public function action($id = '')
    {

        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];

        $type = $this->invdb->getinvdb('all', ['invdb'], ['delete_status' => '1'], ['page' => 'inverter']);

        $site = $this->site->getsite('all', ['Site'], ['status' => '1'], ['page' => 'inverter']);
        $string = $this->string->get_string_list('all', ['string'], ['status' => '1','asc'=>true], ['page' => 'inverter']);
        $contact = $this->contact->get_contact_list('all', ['contact'], ['type' => '3'], ['page' => 'contact']);


        // print_r($type);die;

        $string_option = [];
        // print_r($string);die;

        // Create an array of options
        foreach ($string as $s) {
            $string_option[$s['string_id']] = $s['stsummary'];
        }


        $supplier_option = [];
        foreach ($contact as $s) {
            $supplier_option[0] = lang('messages.Please select');
            $supplier_option[$s['contact_id']] = $s['name'] . ' ' . $s['location'];
        }





        $site_option = [];
        foreach ($site as $s) {

            $site_option[] = [
                'id' => $s['site_id'],
                'name' => ucfirst($s['name']),
                'date' => $s['site_startup_date'],
            ];

        }


        $type_option = [];
        foreach ($type as $s) {
            $type_option[] = [
                'invdb_id' => $s['invdb_id'],
                'name' => $s['manufacturer'] . '' . $s['name'],
                'warrant' => $s['product_warranty']
            ];

        }

        if ($id != '') {
            $result = $this->inverter->getinverter('row', ['Inverter'], ['id' => $id, 'page' => 'inverter']);
            // print_r($result);die;
            if ($result) {
                $data['id'] = $result['inverter_id'];
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'project/view_inverter');
            }
            $data['page_type']  = '2';
            $data['page'] = 'Editinverter';
        } else {
            $inverter_count = $this->inverter->get_inverter_id('count', '');
            $inverter_result = $this->inverter->get_inverter_id('row', '');
            // print_r($inverter_count);die;
            if ($inverter_count > 0) {
                $data['id'] = $inverter_result['inverter_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page_type']  = '1';
            $data['page'] = 'Addinverter';

        }


        if ($this->request->getMethod() == 'POST') {
            $post = $this->request->getPost();

            // echo "<pre>";
            // echo "post data: ";
            // print_r($post);
            // die;

            $string_val = [];
            $pvmodule_val = [];
            sort($post['string']);
            foreach ($post['string'] as $item) {
                // Use only one call to get the string data
                $string_data    = $this->string->get_string_list('row', ['string'], ['id' => $item,'asc'=>true,'status' => '1']);
                $pvmodule_val[] = $this->pv_module->get_pv_module_list('all', ['pv_module'], ['id' => $item,'asc'=>true,'page' => 'inverter']);
                if ($string_data) { // Check if data is not null or empty
                    $string_val[] = $string_data;
                }
                $data   = [ 
                    'id'        => $item,
                    'stinv'     => $post['name']
                ];
                $subsequent     = $this->string->action($data);

            }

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
            $formatted_values=[];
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
                    $strlist[] = $val['stinv']." ". $val['stpvmodule'] ." ".$val['stpower']."kWp";
                }
                if (!empty($val['stopt'])) {
                    $stopt[] = $val['stopt'];
                }


                if (!empty($val['stsummary'])) {

                    $string     = $this->updatestring($val['string_id']);       
                }
                

             


            }

            // print_r($strlist);die;

            // print_r($string_val);die;

            // print_r($string_val);die;

            $totalStopt = array_sum($stopt);
            $stpower_sum = array_map('floatval', $stpower_sum);

            $totalstpower_sum = array_sum($stpower_sum);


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


            if (isset($post['string'])) {
                $post['string'] = implode(',', $post['string']);
            }

            $timestamp = strtotime($post['warranty_st']);
            $post['warranty_start'] = date('Y-m-d', $timestamp);

            $timestamps = strtotime($post['warranty_ed']);
            $post['warranty_end'] = date('Y-m-d', $timestamps);
            $invdb = $this->invdb->getinvdb('row', ['invdb'], ['id' => $post['type'], 'delete_status' => '1'], ['page' => 'inverter']);


            $post['InvManu'] = $invdb['manufacturer'];
            $post['InvType'] = $invdb['name'];
            $post['InvPower'] = $invdb['pac'] / 1000;
            $post['InvDcpower'] = $totalstpower_sum;
            $post['InvModmanuf'] = $InvModmanuf;
            $post['InvModtype'] = $InvModtype;
            $post['InvModlist'] = $InvModlist;
            $post['InvStrlist'] = $InvStrlist;
            $post['InvModuoc'] = $InvModuoc;
            $post['InvModumpp'] = $InvModumpp;
            $post['InvModisc'] = $InvModisc;
            $post['InvModimpp'] = $InvModimpp;
            $post['InvModtcvoc'] = $InvModtcvoc;
            $post['InvOptmanuf'] = $InvOptmanuf;
            $post['InvOpttype'] = $InvOpttype;
            $post['InvOpt'] = $totalStopt;
            // print_r($post['name']);
            // print_r($invdb['manufacturer']);
            // print_r( $invdb['name']);
            // print_r($post['InvPower']);
            // print_r($post['InvPower']);
            $post['InvSummary'] = $post['name'].' '.$invdb['manufacturer'] .' '.$invdb['name'].' '.$post['InvPower'] . 'kVA ' .$totalstpower_sum. 'kWp';

            $type_name = $this->invdb->getinvdb('row', ['invdb'], ['id' => $post['type'], 'delete_status' => '1'], ['page' => 'inverter']);
            $old_data = $this->inverter->getinverter('row', ['Inverter'], ['id' => $post['inverter_id'], 'page' => 'inverter']);
            

            // echo "<pre>";
            // print_r($post);die;
           
            $sitedata   = $this->site->getsite('row',['site'],['site_id' => $post['site_id']]);
           
            $contact_name = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['supplier'], 'type' => '3'], ['page' => 'contact']);
      
          
            $supplier_named = (isset($contact_name['name']) ? $contact_name['name'] : '') . ' ' . (isset($contact_name['location']) ? $contact_name['location'] : '');
           
            // print_r($supplier_named);die;
           
            $typename =(isset($type_name['manufacturer']) ? $type_name['manufacturer'] : '') . ' '.(isset($type_name['name']) ? " " . $type_name['name'] : '');
          
            $sitename   = $sitedata['name'];
            $site_name  = (isset($old_data['site']) && ($old_data['site'] != $post['site_id'])) ? '<b>'.$sitename.'</b>' : $sitename;
            $name       = (isset($old_data['name']) && ($old_data['name'] != $post['name'])) ? '<b>'.$post['name'].'</b>' : $post['name'];
            $serial_number  = (isset($old_data['serial_number']) && ($old_data['serial_number'] != $post['serial_number'])) ? '<b>'.$post['serial_number'].'</b>' : $post['serial_number'];
            $type     = (isset($old_data['type']) && ($old_data['type'] != $post['type'])) ? '<b>'.$typename.'</b>' : $typename;

            $supplier_name      = (isset($old_data['supplier']) && ($old_data['supplier'] != $post['supplier'])) ? '<b>'. $supplier_named.'</b>' :  $supplier_named;
        
            $notes      = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>'.$post['notes'].'</b>' : $post['notes'];
            $warranty_end   = (isset($old_data['warranty_end']) && ($old_data['warranty_end'] != $post['warranty_end'])) ? '<b>'.$post['warranty_end'].'</b>' : $post['warranty_end'];            
            $warranty_start   = (isset($old_data['warranty_start']) && ($old_data['warranty_start'] != $post['warranty_start'])) ? '<b>'.$post['warranty_start'].'</b>' : $post['warranty_start'];            
            $InvSummary  = (isset($old_data['InvSummary']) && ($old_data['InvSummary'] != $post['InvSummary'])) ? '<b>'.$post['InvSummary'].'</b>' : $post['InvSummary'];

            $post_data      = [
                                'inverter_id' => $post['inverter_id'],
                                'sitename'        => $site_name,
                                'name'          => $name,
                                'type'          => $typename,
                                'serial_number' => $serial_number,
                                'supplier'      => $supplier_name,
                                'warranty_start'=> $warranty_start,
                                'warranty_end'  => $warranty_end,
                                'notes'         => $notes,
                                'InvSummary'    => $InvSummary,
                            ];
            $logbook_data   = [
                                'pvsite'    => $post['site_id'],
                                'type'      => $post['page_type'],
                                'entry'     => json_encode($post_data, JSON_UNESCAPED_SLASHES),
                                'user_id'   => $sessionData['user_id'],
                                'mode'      => '1',
                            ];

                            $log    = $this->logbook->action($logbook_data);


                            // echo  "<pre>";
                            // print_r($post);die;
                            $result = $this->inverter->action($post);
                            // print_r($logbook_data);die;
         
            $id = $this->inverter->get_inverter_id('count', $post['inverter_id']);
            $message = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url() . 'project/view_inverter');
        }

        $data['site_option'] = $site_option;
        $data['type_option'] = $type_option;
        $data['supplier_option'] = $supplier_option;
        $data['site_lang'] = $site_lang;
        $data['string_option'] = $string_option;

        return view('project/inverter/action', $data);
    }

    public function copy_action($id = '')
    {

        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];

        $type = $this->invdb->getinvdb('all', ['invdb'], ['delete_status' => '1'], ['page' => 'inverter']);

        $site = $this->site->getsite('all', ['Site'], ['status' => '1'], ['page' => 'inverter']);
        $string = $this->string->get_string_list('all', ['string'], ['status' => '1'], ['page' => 'inverter']);
        $contact = $this->contact->get_contact_list('all', ['contact'], ['type' => '3'], ['page' => 'contact']);


        $string_option = [];
        // print_r($string);die;

        // Create an array of options
        foreach ($string as $s) {
            $string_option[$s['string_id']] = $s['stsummary'];
        }






        $supplier_option = [];
        foreach ($contact as $s) {
            $supplier_option[0] = lang('messages.Please select');
            $supplier_option[$s['contact_id']] = $s['name'] . ' ' . $s['location'];
        }



        $site_option = [];
        foreach ($site as $s) {

            $site_option[] = [
                'id' => $s['site_id'],
                'name' => ucfirst($s['name']),
                'date' => $s['site_startup_date'],
            ];

        }





        $type_option = [];
        foreach ($type as $s) {
            $type_option[] = [
                'invdb_id' => $s['invdb_id'],
                'name' => $s['manufacturer'] . '' . $s['name'],
                'warrant' => $s['product_warranty']
            ];

        }

        helper('form');
        if ($id != '') {
            $result = $this->inverter->getinverter('row', ['Inverter'], ['id' => $id, 'page' => 'inverter']);
            $copy_id = $this->inverter->get_inverter_id('row', '');

            if ($result) {
                $data['id'] = $copy_id['inverter_id'] + 1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'project/view_inverter');
            }
            $data['page_type']  = '4';
            $data['page'] = 'Copyinverter';
            $data['copy_id'] = $copy_id['inverter_id'];
        }

        $data['site_option'] = $site_option;
        $data['type_option'] = $type_option;
        $data['supplier_option'] = $supplier_option;
        $data['site_lang'] = $site_lang;
        $data['string_option'] = $string_option;

        return view('project/inverter/action', $data);
    }



    public function delete()
    {   
        $session = session();
        $sessionData = $session->get('sitedetails');
        $post = $this->request->getPost();
        $result = $this->inverter->delete_action($post['id']);
       
        $data = $this->inverter->getinverter('row', ['Inverter'], ['id' => $post['id'], 'page' => 'inverter']);
    //   print_r($data);

        $string_list = explode(",",$data['string']);

        foreach($string_list as $item){
            $datas   = [ 
                'id'        => $item,
                'stinv'     => '',
            ];
            $subsequent     = $this->string->action($datas);
            $string     = $this->updatestring($item);  
        }

        // print_r($data['type']);die;
        $type_name = $this->invdb->getinvdb('row', ['invdb'], ['id' => $data['type'], 'delete_status' => '1'], ['page' => 'inverter']);
        $sitedata   = $this->site->getsite('row',['site'],['site_id' => $data['site']]);
        $contact_name = $this->contact->get_contact_list('row', ['contact'], ['id' => $data['supplier'], 'type' => '3'], ['page' => 'contact']);
        $supplier_named = (isset($contact_name['name']) ? $contact_name['name'] : '') . ' ' . (isset($contact_name['location']) ? $contact_name['location'] : '');

        $typename      =(isset($type_name['manufacturer']) ? $type_name['manufacturer'] : '') . ' '.(isset($type_name['name']) ? " " . $type_name['name'] : '');
        $sitename   = $sitedata['name'];
        // print_r($data);die;
        $post_data      = [
            'inverter_id'   => $post['id'],
            'sitename'      => $sitename,
            'name'          => $data['name'],
            'type'          => $typename,
            'supplier'      => $supplier_named,
            'warranty_start'=> $data['warranty_start'],
            'warranty_end'  => $data['warranty_end'],
            'InvSummary'    => $data['InvSummary'],
        ];
$logbook_data   = [
            'pvsite'    => $data['site'],
            'type'      => '3',
            'entry'     => json_encode($post_data, JSON_UNESCAPED_SLASHES),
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
        if (!empty($string)) {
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
        }
        
        return 1;
    }

}



