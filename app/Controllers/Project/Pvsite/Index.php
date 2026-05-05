<?php

namespace App\Controllers\Project\Pvsite;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\StringModel;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\ConstructiontypeModel;
use App\Models\ContacttypeModel;
use App\Models\LogbookModel;
use Config\Custom;

class Index extends Controller
{
    public function __construct()
    {
        $session = session();
        $language = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->config = new Custom();
        $this->contact = new ContactModel();
        $this->string = new StringModel();
        $this->site = new SiteModel();
        $this->logbook      = new LogbookModel();
        $this->constructiontype = new ConstructiontypeModel();
        $this->contacttypeModel = new ContacttypeModel();

        helper(['text', 'url']);
        session();
    }

    public function index()
    {

        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        $data['page'] = "listpvsite";
        return view('project/pvsite/index', $data);

    }



    public function DTpvsite()
    {
        helper('form');
        $post = $this->request->getPost();

        $count = $this->site->getsite('count', ['Site','const_type'], ['page' => 'pvsite'] + $post);
        $results = $this->site->getsite('all', ['Site','const_type'], ['page' => 'pvsite'] + $post);
        // echo "<pre>";print_r($results);exit();
        $totalrecords = [];
        $i = '1';
        foreach ($results as $result) {

            $controller = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['controller'], 'page' => 'contact']);
            $customer = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['customer'], 'page' => 'contact']);
            $admin = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['admin'], 'page' => 'contact']);
            $vendor = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['vendor'], 'page' => 'contact']);
            $location = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['location'], 'page' => 'contact']);
            $responsible = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['responsible'], 'page' => 'contact']);
            $partner = $this->contact->get_contact_list('all', ['contact'], ["id" => $result['partner'], 'page' => 'contact']);
            // print_r($partner);exit();
            // Safely concatenate $location fields
            if (is_array($location)) {
                $location = (isset($location['street']) ? $location['street'] : '') . ' ' . (isset($location['location']) ? $location['location'] : '');
            } else {
                $location = "";
            }

            // Safely concatenate $customer fields
       

            if (is_array($customer)) {
                $customer = trim(
                    // Add name if it exists
                    (isset($customer['name']) && $customer['name'] ? $customer['name'] : '') .
                    // Add first name only if it exists and name is not empty
                    (isset($customer['first_name']) && $customer['first_name'] ? ($customer['name'] ? ', ' : '') . $customer['first_name'] : '') .
                    // Add surname only if it exists and first name is not empty
                    (isset($customer['surname']) && $customer['surname'] ? ($customer['first_name'] ? ' ' : '') . $customer['surname'] : '') .
                    // Add location only if it exists
                    (isset($customer['location']) && $customer['location'] ? ($customer['surname'] || $customer['first_name'] ? ', ' : '') . $customer['location'] : '')
                );
            } else {
                $customer = "";
            }

            // Safely concatenate $responsible fields
            if (is_array($responsible)) {
                $responsible = (isset($responsible['first_name']) ? $responsible['first_name'] : '') . ' ' . (isset($responsible['surname']) ? $responsible['surname'] : '');
            } else {
                $responsible = "";
            }


            // Safely concatenate $responsible fields
            if (is_array($controller)) {
                $controller = (isset($controller['first_name']) ? $controller['first_name'] : '') . ' ' . (isset($controller['surname']) ? $controller['surname'] : '');
            } else {
                $controller = "";
            }



            if (is_array($admin)) {
                $admin = (isset($admin['first_name']) ? $admin['first_name'] : '') . ' ' . (isset($admin['surname']) ? $admin['surname'] : '');
            } else {
                $admin = "";
            }



            if (is_array($vendor)) {
                $vendor = (isset($vendor['first_name']) ? $vendor['first_name'] : '') . ' ' . (isset($vendor['surname']) ? $vendor['surname'] : '');
            } else {
                $vendor = "";
            }


 

            $partner_val = explode(',', $result['partner']);
            foreach ($partner_val as $key => $value) {
                    $partner = $this->contact->get_contact_list('row', ['contact'], ["id" => $result['partner'], 'page' => 'contact']);
                $partner_name = (isset($partner['name']) ? $partner['name'] : '') . ' ' . (isset($partner['location']) ? $partner['location'] : '');
                $partner_val[$key] = $partner_name; // Update $partner_val at the same index
            }


            $alert_function = "sweetalert('" . base_url() . "project/pvsite/delete','" . $result['site_id'] . "')";
            $totalrecords[] = [
                'options' => '<a href="' . base_url() . 'project/pvsite/action/' . $result['site_id'] . '">' . lang('messages.Edit') . '</a> | '
                    . '<a onclick="' . $alert_function . '">' . lang('messages.Delete') . '</a> | '
                    . '<a href="' . base_url() . 'project/pvsite/copy_action/' . $result['site_id'] . '">' . lang('messages.Copy') . '</a>',
                'site_id' => $result['site_id'],
                'eturnity_id' => $result['eturnity_id'],
                'eturnity_variant' => $result['eturnity_variant'],
                'abacus_id' => $result['abacus_id'],
                'name' => $result['name'],
                'responsible' => $responsible,
                'vendor' => $vendor,
                'admin' => $admin,
                'partner' => $partner_val,
                'controller' => $controller,
                'location' => $location,
                'customer' => $customer,
                'lot_number' => $result['lot_number'],
                'longitude' => $result['longitude'],
                'latitude' => $result['latitude'],
                'altitude' => $result['altitude'],
                'height_correction' => $result['height_correction'],
                'status_eturnity' => $result['status_eturnity'],
                'status_abacus' => $result['status_abacus'],
                'revenue_abacus' => $result['revenue_abacus'],
                'site_startup_date' => $result['site_startup_date'],
                'revenue' => $result['revenue'],
                'notes' => $result['notes'],
                'SiAcpower' => $result['SiAcpower'],
                'SiDcpower' => $result['SiDcpower'],
                'SiNuofinv' => $result['SiNuofinv'],
                'SiYield' => $result['SiYield'],
                'SiNuofmod' => $result['SiNuofmod'],
                'SiNuofstrings' => $result['SiNuofstrings'],
                'SiSurface' => $result['SiSurface'],
                'SiElev' => $result['SiElev'],
                'SiAzim' => $result['SiAzim'],
                'SiBatcap' => $result['SiBatcap'],
                'SiBattype' => $result['SiBattype'],
                'SiNominvpower' => $result['SiNominvpower'],
                'SiInvtype' => $result['SiInvtype'],
                'SiInvserial' => $result['SiInvserial'],
                'SiModtype' => $result['SiModtype'],
                'SiMountsystype' => $result['SiMountsystype'],
                'SiString' => $result['SiString'],
                'SiOpttype' => $result['SiOpttype'],
                'SiCstype' => $result['SiCstype'],
                'SiEmstype' => $result['SiEmstype'],
                'SiModlength' => $result['SiModlength'],
                'SiModwidth' => $result['SiModwidth'],
                'SiModheight' => $result['SiModheight'],
                'SiConstype' => $result['SiConstype'],
                'SiCorrection' => $result['SiCorrection'],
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

    public function action($id = "")
    {
        $session = session();
        $data['admin_id'] = $session->get('adminId');
        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;

        // Get company projects data
        $projects = $this->get_company_projects();
      
        $sitedetails = session()->get('sitedetails');
       

        if(!empty($projects['detail'])){

            $session = session();
            $session->destroy();
            return redirect()->to('/');
        }

        helper('form');
        $data['projects'] = array_merge(
            array_map(function ($project) {
                return [
                    'api_reference_id' => htmlspecialchars($project['api_reference_id'], ENT_QUOTES, 'UTF-8'),
                    'display_text' => htmlspecialchars($project['reference'] . ' - ' . $project['name'], ENT_QUOTES, 'UTF-8'),
                    'project_name' => htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'),
                    'reference' => htmlspecialchars($project['reference'], ENT_QUOTES, 'UTF-8'),
                ];
            }, $projects)
        );

        $language_id = $session->get('get_language');

        $data['contact']  = $this->contact->get_contact_list('all', ['contact'], ["roles" => ["1", "2", "5", "6", "4"], 'page' => 'contact']);

  
   


        $site_lang    = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $contact_type = $this->contacttypeModel->get_contact_type_list('all', ['contact_type'], ['page' => 'pvsite']);

        $contacttype = [];
        foreach ($contact_type as $s) {
            if ($site_lang == "ge") {
                $contacttype[$s['contacttype_id']] = $s['german_name'];
            } else {
                $contacttype[$s['contacttype_id']] = $s['name'];
            }
        }
        

        $constructiontype = $this->constructiontype->getconstructiontype('all',['constructiontype'],['page' => 'pvsite']);
        

        $constructiontype_option = [];
        foreach ($constructiontype as $s) {

            $constructiontype_option[] = [
      'value' => $s['constype_id'],
      'label' => $site_lang == "ge" ? $s['germany_name'] : $s['english_name']
      ];

        }
        

        $data['language_id'] = $language_id;




        $contact_count = $this->contact->get_contactid('count', '');
        $contact_result = $this->contact->get_contactid('row', '');
        if ($contact_count > 0) {
            $data['contact_id'] = $contact_result['contact_id'] + 1;
        } else {
            $data['contact_id'] = 1;
        }

        if ($id != '') {
            $result = $this->site->getsite('row', ['Site'], ['id' => $id, 'page' => 'pvdsite']);

            if ($result) {
                $data['id'] = $result['site_id'];
                $data['result'] = $result;
            } else {
                return redirect()->to(base_url() . 'project/view_site');
            }
           

            $projects = $this->get_company_projects(); // Fetch the list of projects

            $api_reference_key = $result['api_reference_key'];

            // Fetch the list of projects
            $projects = $this->get_company_projects();

          
            // Initialize an array to hold selected projects
            $selected_projects = [];

            // Loop through the projects to filter by api_reference_key
            foreach ($projects as $project) {
                if ($project['api_reference_id'] === $api_reference_key) {
                    // Add structured project data to selected_projects
                    $selected_projects = [
                        'api_reference_id' => htmlspecialchars($project['api_reference_id'], ENT_QUOTES, 'UTF-8'),
                        'display_text' => htmlspecialchars($project['reference'] . ' - ' . $project['name'], ENT_QUOTES, 'UTF-8'),
                        'project_name' => htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'),
                        'reference' => htmlspecialchars($project['reference'], ENT_QUOTES, 'UTF-8'),
                    ];
                }
            }



            $data['eturnity_selected'] = $selected_projects;
            $data['page'] = "pvsite_edit";
            $data['page_type']  = '2';
        } else {
            $site_count = $this->site->get_site_id('count', '');
            $site_result = $this->site->get_site_id('row', '');
            if ($site_count > 0) {
                $data['id'] = $site_result['site_id'] + 1;
            } else {
                $data['id'] = 1;
            }
            $data['page_type']  = '1';
            $data['page'] = "pvsite_add";
         
        }



        if ($this->request->getMethod() == 'POST') {
            $post = $this->request->getPost();

            // echo "<pre>";
            // print_r($post);
            // // echo "\n";
            // // // echo "<pre>";
            // // // print_r($post['contact']);
            // die;


           

            if($post['contact'][0]['true_customer_form'] ==  "1"  || !empty($post['contact'][0]['first_name']) ){
                $post['contact'][0]['type'] = implode(",", $post['contact'][0]['type']);
                $post['contact'][0]['location'] = $post['location'][0]['location_name'];
                $contact = $this->contact->action($post['contact'][0]);
            }

            if($post['customer_location_inter_same']  =='0' ){

              if($post['location'][0]['true_location_form'] ==  "1"  ||  !empty($post['location'][0]['first_name']) ){
                $post['location'][0]['type'] = implode(",", $post['location'][0]['type']);
                $post['location'][0]['location'] = $post['location'][0]['location_name'];
                $result  = $this->contact->action($post['location'][0]);
              }
            
           
            }
           
        
            if (isset($post['partner'])) {
                $post['partner'] = implode(',', $post['partner']);
            }

            
            
            // $partner_name=[];
            // foreach($post['partner'] as $item_p){
                //     $partner = $this->contact->get_contact_list('row', ['contact'], ['id' => $item_p], ['page' => 'contact']);
                //     $partner_name[]=$partneritem['name'] . ' ' . $partneritem['location'];
                // }

                // $partner_names = implode(',', $partner_name);

            $customer = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['customer']], ['page' => 'contact']);
            $vendor = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['vendor']], ['page' => 'contact']);
            $admin = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['admin']], ['page' => 'contact']);
            $location = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['locations']], ['page' => 'contact']);
            $controller = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['controller']], ['page' => 'contact']);
            $responsible = $this->contact->get_contact_list('row', ['contact'], ['id' => $post['responsible']], ['page' => 'contact']);
            
            // Extracting and processing contact details
            $name_c = !empty($customer['name']) ? $customer['name'] : '';
            $first_name_c = !empty($customer['first_name']) ? $customer['first_name'] : '';
            $surname_c = !empty($customer['surname']) ? $customer['surname'] : '';
            $location_c = !empty($customer['location']) ? $customer['location'] : '';
            
            $location_l = !empty($location['location']) ? $location['location'] : '';
            $street_l = !empty($location['street']) ? $location['street'] : '';
            
            $surname_v = !empty($vendor['surname']) ? $vendor['surname'] : '';
            $first_name_v = !empty($vendor['first_name']) ? $vendor['first_name'] : '';
            
            $surname_a = !empty($admin['surname']) ? $admin['surname'] : '';
            $first_name_a = !empty($admin['first_name']) ? $admin['first_name'] : '';
            
            $first_name_r = !empty($responsible['first_name']) ? $responsible['first_name'] : '';
            $surname_r = !empty($responsible['surname']) ? $responsible['surname'] : '';
            
            // Combining names for display
            $customer_name = $name_c . ' ' . $first_name_c . ' ' . $surname_c . ' ' . $location_c;
            $locations_name = $street_l . ' ' . $location_l;
            $vendor_name = $first_name_v . ' ' . $surname_v;
            $admin_name = $first_name_a . ' ' . $surname_a;
            $controller_name = $name_c . ' ' . $location_c;
            $responsible_name = $first_name_r . ' ' . $surname_r;
            
            // Fetching old site data and construction type
            $old_data = $this->site->getsite('row', ['Site'], ['id' => $post['site_id'], 'page' => 'pvdsite']);
            
            // print_r($old_data);die;
            $constructiontype_name = $this->constructiontype->getconstructiontype('row', ['constructiontype'], ['id' => $post            ['constructiontype'], 'page' => 'pvsite']);
            
            // Applying bold formatting for changed fields
            $site_id = (isset($old_data['site_id']) && ($old_data['site_id'] != $post['site_id'])) ? '<b>' . $post['site_id'] . '</b>' : $post            ['site_id'];
            $eturnity_id = (isset($old_data['eturnity_id']) && ($old_data['eturnity_id'] != $post['eturnity_id'])) ? '<b>' . $post            ['eturnity_id'] . '</b>' : $post['eturnity_id'];
            $eturnity_variant = (isset($old_data['eturnity_variant']) && ($old_data['eturnity_variant'] != $post['eturnity_variant'])) ? '<b>' .             $post['eturnity_variant'] . '</b>' : $post['eturnity_variant'];
            $project_name = (isset($old_data['name']) && ($old_data['name'] != $post['project_name'])) ? '<b>' . $post['project_name'] . '</b>'             : $post['project_name'];
            $altitude = (isset($old_data['altitude']) && ($old_data['altitude'] != $post['altitude'])) ? '<b>' . $post['altitude'] . '</b>' :             $post['altitude'];
            $notes = (isset($old_data['notes']) && ($old_data['notes'] != $post['notes'])) ? '<b>' . $post['notes'] . '</b>' : $post['notes'];
            $revenue = (isset($old_data['revenue']) && ($old_data['revenue'] != $post['revenue'])) ? '<b>' . $post['revenue'] . '</b>' : $post            ['revenue'];
            $site_startup_date = (isset($old_data['site_startup_date']) && ($old_data['site_startup_date'] != $post['site_startup_date'])) ?             '<b>' . $post['site_startup_date'] . '</b>' : $post['site_startup_date'];
            $status_eturnity = (isset($old_data['status_eturnity']) && ($old_data['status_eturnity'] != $post['status_eturnity'])) ? '<b>' .             $post['status_eturnity'] . '</b>' : $post['status_eturnity'];
            $customer_named = (isset($old_data['customer']) && ($old_data['customer'] != $post['customer'])) ? '<b>' . $customer_name . '</b>' :             $customer_name;
            $locations_named = (isset($old_data['location']) && ($old_data['location'] != $post['locations'])) ? '<b>' . $locations_name . '</b>' :             $locations_name;
            $height_correction = (isset($old_data['height_correction']) && ($old_data['height_correction'] != $post['height_correction'])) ?             '<b>' . $post['height_correction'] . '</b>' : $post['height_correction'];
            $longitude = (isset($old_data['longitude']) && ($old_data['longitude'] != $post['longitude'])) ? '<b>' . $post['longitude'] . '</b>'             : $post['longitude'];
            $latitude = (isset($old_data['latitude']) && ($old_data['latitude'] != $post['latitude'])) ? '<b>' . $post['latitude'] . '</b>' :             $post['latitude'];
            $lot_number = (isset($old_data['lot_number']) && ($old_data['lot_number'] != $post['lot_number'])) ? '<b>' . $post['lot_number'] .             '</b>' : $post['lot_number'];
            $construction_name = (isset($old_data['constructiontype']) && ($old_data['constructiontype'] != $post['constructiontype'])) ?             '<b>' . $constructiontype_name['germany_name'] . '</b>' : $constructiontype_name['germany_name'];
            $responsible = (isset($old_data['responsible']) && ($old_data['responsible'] != $post['responsible'])) ? '<b>' . $responsible_name .             '</b>' : $responsible_name;
            $vendor = (isset($old_data['vendor']) && ($old_data['vendor'] != $post['vendor'])) ? '<b>' . $vendor_name . '</b>' : $vendor_name;
            $controller = (isset($old_data['controller']) && ($old_data['controller'] != $post['controller'])) ? '<b>' . $controller_name . '</            b>' : $controller_name;
            $admin = (isset($old_data['admin']) && ($old_data['admin'] != $post['admin'])) ? '<b>' . $admin_name . '</b>' : $admin_name;
            
            // Final post data
            $post_data = [
                'site_id' => $site_id,
                'eturnity_id' => $eturnity_id,
                'eturnity_variant' => $eturnity_variant,
                'project_name' => $project_name,
                'site_startup_date' => $site_startup_date,
                'admin' => $admin,
                'controller' => $controller,
                'vendor' => $vendor,
                'customer' => $customer_named,
                'locations' => $locations_named,
                'responsible' => $responsible,
                'status_eturnity' => $status_eturnity,
                'constructiontype' => $construction_name,
                'longitude' => $longitude,
                'latitude' => $latitude,
                'lot_number' => $lot_number,
                'altitude' => $altitude,
                'height_correction' => $height_correction,
                'revenue' => $revenue,
                'notes' => $notes
            ];
            
            // Debug output (remove in production)
            
            

            // print_r($post);
            // print_r($post['page_type']);die;
            // Log data
            $logbook_data = [
                'pvsite' => $post['site_id'],
                'type' => $post['page_type'],
                'entry' => json_encode($post_data, JSON_UNESCAPED_SLASHES),
                'user_id' => $sessionData['user_id'],
                'mode' => '1',
            ];
            
            // echo "<pre>";
            // print_r($post);
            // die;
            
            $result = $this->site->action($post);
            // Action logbook
            $log = $this->logbook->action($logbook_data);
            

            $id = $this->site->get_site_id('count', $post['site_id']);
            $message = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url() . 'project/view_pvsite');
        }
        // echo "1";die;
        // print_r($result);die;

    
        
        $data['constructiontype_option'] = $constructiontype_option;
        $data['contacttype'] = $contacttype;
        

        return view('project/pvsite/action', $data);
    }



    public function get_company_projects()
    {
        $eternityConfig = get_eternity_config();
        $baseUrl = $eternityConfig['baseUrl'];
        $url = $baseUrl . 'company/projects/?all';

        $sitedetails = session()->get('sitedetails');

        $jwtToken = $sitedetails["token"];

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: JWT ' . $jwtToken,
            'Accept: application/json',
            'application/json;version=1.0'
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = 'Error:' . curl_error($ch);
            curl_close($ch);
            return $error;
        }

        curl_close($ch);
        $responseData = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return 'JSON decode error: ' . json_last_error_msg();
        }

        // Return the decoded data
        return $responseData;
    }



    public function copy_action($id='')
    {
        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;

        // Get company projects data
        $projects = $this->get_company_projects();

        $sitedetails = session()->get('sitedetails');
        // print_r($sitedetails);die;

        helper('form');
        $data['projects'] = array_merge(
            array_map(function ($project) {
                return [
                    'api_reference_id' => htmlspecialchars($project['api_reference_id'], ENT_QUOTES, 'UTF-8'),
                    'display_text' => htmlspecialchars($project['reference'] . ' - ' . $project['name'], ENT_QUOTES, 'UTF-8'),
                    'project_name' => htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'),
                    'reference' => htmlspecialchars($project['reference'], ENT_QUOTES, 'UTF-8'),
                ];
            }, $projects)
        );



        $site_lang    = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $contact_type = $this->contacttypeModel->get_contact_type_list('all', ['contact_type'], ['page' => 'pvsite']);

        $contacttype = [];
        foreach ($contact_type as $s) {
            if ($site_lang == "ge") {
                $contacttype[$s['contacttype_id']] = $s['german_name'];
            } else {
                $contacttype[$s['contacttype_id']] = $s['name'];
            }
        }
        

        $constructiontype = $this->constructiontype->getconstructiontype('all',['constructiontype'],['page' => 'pvsite']);
        

        $constructiontype_option = [];
        foreach ($constructiontype as $s) {

            $constructiontype_option[] = [
      'value' => $s['constype_id'],
      'label' => $site_lang == "ge" ? $s['germany_name'] : $s['english_name']
      ];

        }

        if($id != '')
        {

          $result = $this->site->getsite('row', ['Site'], ['id' => $id, 'page' => 'pvdsite']);
            $copy_id    = $this->site->get_site_id('row','');


            $projects = $this->get_company_projects(); // Fetch the list of projects

            $api_reference_key = $result['api_reference_key'];

            // Fetch the list of projects
            $projects = $this->get_company_projects();

            // Initialize an array to hold selected projects
            $selected_projects = [];

            // Loop through the projects to filter by api_reference_key
            foreach ($projects as $project) {
                if ($project['api_reference_id'] === $api_reference_key) {
                    // Add structured project data to selected_projects
                    $selected_projects = [
                        'api_reference_id' => htmlspecialchars($project['api_reference_id'], ENT_QUOTES, 'UTF-8'),
                        'display_text' => htmlspecialchars($project['reference'] . ' - ' . $project['name'], ENT_QUOTES, 'UTF-8'),
                        'project_name' => htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8'),
                        'reference' => htmlspecialchars($project['reference'], ENT_QUOTES, 'UTF-8'),
                    ];
                }
            }

            $data['eturnity_selected'] = $selected_projects;

            $language_id = $session->get('get_language');

            $data['contact'] = $this->contact->get_contact_list('all', ['contact'], ["type" => ["1", "2", "5", "6", "4"], 'page' => 'contact']);
            // print_r($data['contact']);die;
            // $data['contacttype'] = [' ' => 'Select contacttype'] + $this->config->contacttype;
    
            $data['language_id'] = $language_id;


            if($result){
                $data['id']     = $copy_id['site_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] =     $result;              
            }else{
                return redirect()->to(base_url().'project/view_pvsite'); 
            }
            $data['page_type']  = '3';
            $data['page']   = 'pvsite_copy';
        }

        $data['constructiontype_option'] = $constructiontype_option;
        $data['contacttype'] = $contacttype;

        return view('project/pvsite/action',$data);
    }



    public function delete()
    {
        $post = $this->request->getPost();
        $session = session();
        $sessionData = $session->get('sitedetails');
        // print_r($post);die;
        $result = $this->site->delete_action($post['id']);     
        // echo "<pre>";
        // // print_r($post);die;
        $data =  $this->site->getsite('row', ['Site'], ['id' => $post['id'], 'page' => 'pvdsite']);

        $customer = $this->contact->get_contact_list('row', ['contact'], ['id' => $data['customer']], ['page' => 'contact']);
        $vendor= $this->contact->get_contact_list('row', ['contact'], ['id' => $data['vendor']], ['page' => 'contact']);
        $admin= $this->contact->get_contact_list('row', ['contact'], ['id' => $data['admin']], ['page' => 'contact']);
        $location= $this->contact->get_contact_list('row', ['contact'], ['id' => $data['location']], ['page' => 'contact']);
        $controller= $this->contact->get_contact_list('row', ['contact'], ['id' => $data['controller']], ['page' => 'contact']);
        $responsible= $this->contact->get_contact_list('row', ['contact'], ['id' => $data['responsible']], ['page' => 'contact']);

        $name_c       = isset($customer['name']) && !empty($customer['name']) ? $customer['name'] : '';
        $first_name_c = isset($customer['first_name']) && !empty($customer['first_name']) ? $customer['first_name'] : '';
        $surname_c    = isset($customer['surname']) && !empty($customer['surname']) ? $customer['surname'] : '';
        $location_c   = isset($customer['location']) && !empty($customer['location']) ? $customer['location'] : '';

        $location_l   = isset($location['location']) && !empty($location['location']) ? $location['location'] : '';
        $street_l     = isset($location['street']) && !empty($location['street']) ? $location['street'] : '';


        $surname_v    = isset($vendor['surname']) && !empty($vendor['surname']) ? $vendor['surname'] : '';
        $first_name_v = isset($vendor['first_name']) && !empty($vendor['first_name']) ? $vendor['first_name'] : '';


        $surname_a   = isset($admin['surname']) && !empty($admin['surname']) ? $admin['surname'] : '';
        $first_name_a = isset($admin['first_name']) && !empty($admin['first_name']) ? $admin['first_name'] : '';
 

        $name_cn      = isset($customer['name']) && !empty($customer['name']) ? $customer['name'] : '';
        $location_cn  = isset($location['location']) && !empty($location['location']) ? $location['location'] : '';


        
        $first_name_r = isset($responsible['first_name']) && !empty($responsible['first_name']) ? $responsible['first_name'] : '';
        $surname_r  = isset($responsible['surname']) && !empty($responsible['surname']) ? $responsible['surname'] : '';

        $customer_name=$name_c.''.$first_name_c.''.$surname_c.''.$location_c;
        $locations_name=$street_l.''.$location_l;
        $vendor_name=$first_name_v.''.$surname_v;
        $admin_name=$first_name_a.''.$surname_a;
        $controller_name=$name_cn.''.$location_cn;
        
        $responsible_name=$first_name_r.''.$surname_r;

        $post_data      = [
                            'site_id'                   => $post['id'],
                            'eturnity_id'               => $data['eturnity_id'],
                            'eturnity_variant'          => $data['eturnity_variant'],
                            'project_name'              => $data['name'],
                            'site_startup_date'         => $data['site_startup_date'],
                            'admin'                     => $admin_name,
                            'controller'                => $controller_name,
                            'vendor'                    => $vendor_name,
                            'customer'                  => $customer_name,
                            'locations'                 => $locations_name,
                            'responsible'               => $responsible_name,
                            'status_eturnity'           => $data['status_eturnity'],
                            'constructiontype'          => $data['constructiontype'],
                            'longitude'                 => $data['longitude'],
                            'latitude'                  => $data['latitude'],
                            'lot_number'                => $data['lot_number'],
                            'altitude'                  => $data['altitude'],
                            'height_correction'         => $data['height_correction'],
                            'revenue'                   => $data['revenue'],
                            'notes'                     => $data['notes']
                        ];
        $logbook_data   = [
                            'pvsite'    => $post['id'],
                            'type'      => '3',
                            'entry'     => json_encode($post_data, JSON_UNESCAPED_SLASHES),
                            'user_id'   => $sessionData['user_id'],
                            'mode'      => '1',
                        ];

                        $log    = $this->logbook->action($logbook_data);

        echo "1";
    }




    public function site2_powerbi()
    {

        return view("powerbi_next");

    }













}



