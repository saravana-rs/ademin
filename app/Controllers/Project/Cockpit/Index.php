<?php

namespace App\Controllers\Project\Cockpit;

use CodeIgniter\Controller;

use App\Models\Common\Users;
use App\Models\InvdbModel;
use App\Models\SpdTypeModel;
use App\Models\StringModel;
use App\Models\SiteModel;
use App\Models\InverterModel;
use App\Models\ContactModel;
use App\Models\PvmoduleModel;
use App\Models\MountsystModel;
use App\Models\GeneratorplaneModel;
use App\Models\BatteryModel;
use App\Models\ChargingstationModel;
use App\Models\EmsModel;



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
        $this->pv_module = new PvmoduleModel();
        $this->mountsyst = new MountsystModel();
        $this->Generatorplane = new GeneratorplaneModel();
        $this->battery = new BatteryModel();
        $this->chargingstation = new ChargingstationModel();
        $this->ems = new EmsModel();

        helper('form');

    }



    public function index()
    {


        $session = session();
        $sessionData = $session->get('sitedetails');
        $site_lang = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        $data['page'] = "ProjectMenu";
        $site = $this->site->getsite('all', ['Site'], ['status' => '1'], ['page' => 'cockpit']);
        $site_option = [];
        
        foreach ($site as $s) {

            $site_option[] = [
                'id' => $s['site_id'],
                'name' => ucfirst($s['name']),
                'date' => $s['site_startup_date'],
            ];
        }
        $data['site_option'] = $site_option;
        // print_r($data);die;
        return view('project/cockpit/index', $data);

    }


    public function overview_project()
    {

        helper('form');
        $post = $this->request->getPost();
        $site_detail = $this->site->getsite('row', ['Site'], ['id' => $post['site_id'], 'status' => '1'], ['page' => 'cockpit']);
        $responsible = $this->contact->get_contact_list('row', ['contact'], ['id' => $site_detail['responsible']], ['page' => 'contact']);
        $admin = $this->contact->get_contact_list('row', ['contact'], ['id' => $site_detail['admin']], ['page' => 'contact']);
        $customer = $this->contact->get_contact_list('row', ['contact'], ['id' => $site_detail['customer']], ['page' => 'contact']);
        $controller = $this->contact->get_contact_list('row', ['contact'], ['id' => $site_detail['controller']], ['page' => 'contact']);
        $location = $this->contact->get_contact_list('row', ['contact'], ['id' => $site_detail['location']], ['page' => 'contact']);
        $partner_ids = explode(",", $site_detail['partner']);
        $partner_names = [];

        foreach ($partner_ids as $partner_id) {
            $contact = $this->contact->get_contact_list('row', ['contact'], ['id' => $partner_id], ['page' => 'contact']);
            $partner_names[] = $contact['name'];
           
        }
        $electrician=implode(",", $partner_names);

        $strings = $this->string->get_string_list('all', ['string'], ['site' => $post['site_id'],'status' => '1'], ['page' => 'cockpit']);
        $inverters = $this->inverter->getinverter('all', ['inverter'], ['site' => $post['site_id'],'status' => ['1']],['page' => 'cockpit']);
        $batteries = $this->battery->getbattery_list('all', ['battery'], ['site_id' => $post['site_id'],'status' => '1'], ['page' => 'cockpit']);
        $chargingstations = $this->chargingstation->get_chargingstation_list('all', ['chargingstation'], ['site' => $post['site_id'],'status' => '1'], ['page' => 'contact']);
        $emsList = $this->ems->get_ems_list('all', ['ems'], ['site' => $post['site_id'],'status' => '1'], ['page' => 'contact']);
        $mountsysts = $this->mountsyst->getmountsyst_list('all', ['mountsyst'], ['site_id' => $post['site_id'],'status' => '1']);
        $generatorplane = $this->Generatorplane->getgeneratorplane_list('all', ['generator'], ['site_id' => $post['site_id'],'status' => '1']);
        // print_r($string);
        // print_r($inverter);
        // print_r($chargingstation);
        // print_r($battery);
        // print_r($mountsyst);
        // print_r($site_detail);die;

        $data = [
            'responsible' => (is_array($responsible) ? ($responsible['first_name'] ?? '') . ' ' . ($responsible['surname'] ?? '') : ''),
            'admin' => (is_array($admin) ? ($admin['first_name'] ?? '') . ' ' . ($admin['surname'] ?? '') : ''),
            'customer' => (is_array($customer) ? ($customer['name'] ?? '').','.($customer['first_name'] ?? '') . ' ' . ($customer['surname'] ?? '') : ''),
            // 'controller' => (is_array($controller) ? ($controller['first_name'] ?? '') . ' ' . ($controller['surname'] ?? '') : ''),
            'location' => (is_array($location) ? ($location['street'] ?? '') . ', ' . ($location['location'] ?? '').' ,'.($location['zipcode'] ?? '') : ''),
            'electrician' => (is_array($partner_names) && !empty($partner_names)) ? ($electrician ?? '') : '',
            'status_eturnity' => $site_detail['status_eturnity'] ?? '',
            'status_abacus' => $site_detail['status_abacus'] ?? '',
            'site_startup_date' => $site_detail['site_startup_date'] ?? '',
            'revenue' => $site_detail['revenue'] ?? '',
            'SiAcpower' => $site_detail['SiAcpower'] ?? '',
            'SiDcpower' => $site_detail['SiDcpower'] ?? '',
            'SiSurface' => $site_detail['SiSurface'] ?? '',
            'SiModtype' => $site_detail['SiModtype'] ?? '',
            'SiOpttype' => $site_detail['SiOpttype'] ?? '',
            'site_id' => $post['site_id'] ?? '',

            // Convert each entity's rows to array data if they exist
            'string' => array_map(function ($string) {
                return [
                    'StSummary' => $string['stsummary'] ?? '',
                    'string_id' => $string['string_id'] ?? ''
                ];
            }, $strings ?? []),

            'inverter' => array_map(function ($inverter) {
                return [
                    'InvSummary' => $inverter['InvSummary'] ?? '',
                    'inverter_id' => $inverter['inverter_id'] ?? ''
                ];
            }, $inverters ?? []),

            'mountsyst' => array_map(function ($mountsyst) {
                return [
                    'MsSummary' => $mountsyst['mssummary'] ?? '',
                    'mountsyst_id' => $mountsyst['mountsyst_id'] ?? ''
                ];
            }, $mountsysts ?? []),

            'generatorplane' => array_map(function ($generatorplane) {
                return [
                    'GPSummary' => $generatorplane['gpsummary'] ?? '',
                    'generatorplane_id' => $generatorplane['generatorplane_id'] ?? ''
                ];
            }, $generatorplane ?? []),

            'battery' => array_map(function ($battery) {
                return [
                    'BaSummary' => $battery['basummary'] ?? '',
                    'battery_id' => $battery['battery_id'] ?? ''
                ];
            }, $batteries ?? []),

            'chargingstation' => array_map(function ($chargingstation) {
                return [
                    'CsSummary' => $chargingstation['cssummary'] ?? '',
                    'chargingstation_id' => $chargingstation['chargingstation_id'] ?? ''
                ];
            }, $chargingstations ?? []),

            'ems' => array_map(function ($ems) {
                return [
                    'EmSummary' => $ems['emsummary'] ?? '',
                    'ems_id' => $ems['ems_id'] ?? ''
                ];
            }, $emsList ?? [])
        ];
        // Send JSON response
        return $this->response->setJSON($data);
    }

}







