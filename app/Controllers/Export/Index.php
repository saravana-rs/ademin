<?php

namespace App\Controllers\Export;

use CodeIgniter\Controller;
use Config\Custom; 
use App\Models\SiteModel;
use App\Models\InverterModel;
use App\Models\ContactModel;
use App\Models\UserModel;
use App\Models\GeneratorplaneModel;
use App\Models\ExportModel;
use App\Models\MountsystModel;
use App\Models\PvmoduleModel;
use App\Models\ChargingstationModel;
use App\Models\EmsModel;
use App\Models\BatteryModel;
use App\Models\StringModel;

class Index extends Controller
{
	public function __construct()
	{
		$session    	= session();
        $language   	= \Config\Services::language();
        $sessionData 	= $session->get('sitedetails');
        $site_lang   	= (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
		$this->config   = new Custom();
        $this->site     = new SiteModel();
        $this->inverter = new InverterModel();
        $this->contact  = new ContactModel();
        $this->user     = new UserModel();
        $this->generator= new GeneratorplaneModel();
        $this->export   = new ExportModel();
        $this->mountsyst= new MountsystModel();
        $this->pvmodule = new PvmoduleModel();
        $this->cstation = new ChargingstationModel();
        $this->ems      = new EmsModel();
        $this->battery  = new BatteryModel();
        $this->string   = new StringModel();
	}

	public function index()
	{
		// print_r('export');exit();
		helper('form');
		$session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if ($this->request->getPost()) {
            $post       = $this->request->getPost();
            $pvsite 	= $post['pvsite'];
            $inverter   = isset($post['inverter']) ? $post['inverter'] : '';
            $string     = isset($post['string']) ? $post['string'] : '';
            $pvmodule   = isset($post['pvmodule']) ? $post['pvmodule'] : '';
            $generator   = isset($post['generator']) ? $post['generator'] : '';
            $mountsyst  = isset($post['mountsyst']) ? $post['mountsyst'] : '';
            $battery    = isset($post['battery']) ? $post['battery'] : '';
            $c_station  = isset($post['c_station']) ? $post['c_station'] : '';
            $ems 	    = isset($post['ems']) ? $post['ems'] : '';
            $word_file 	= $_FILES["word_file"]["name"];
            $pic_loc 	= $_FILES['word_file']['tmp_name'];
            $imageFileType = pathinfo($word_file,PATHINFO_EXTENSION);
			$folder 	= "assets/templates/";
			move_uploaded_file($pic_loc,$folder.$word_file);

            $sitedata   = $this->site->getsite('row', ['Site','const_type'], ['id' => $pvsite ,'status' => '1']);
            // print_r($sitedata);exit();
            $data       = [];
            if ($sitedata != '') {
                $customerdata   = $this->contact->get_contact_list('row',['contact'],['id' => $sitedata['customer']]);
                $CuName         = isset($customerdata['name']) ? $customerdata['name'] : '';
                $CuFirstname    = isset($customerdata['first_name']) ? $customerdata['first_name'] : '';
                $CuSurname      = isset($customerdata['surname']) ? $customerdata['surname'] : '';
                $CuStreet       = isset($customerdata['street']) ? $customerdata['street'] : '';
                $CuZipcode      = isset($customerdata['zipcode']) ? $customerdata['zipcode'] : '';
                $CuLocation     = isset($customerdata['location']) ? $customerdata['location'] : '';
                $CuTelnumber    = isset($customerdata['telnumber']) ? $customerdata['telnumber'] : '';
                $CuEmail        = isset($customerdata['email']) ? $customerdata['email'] : '';
                $partnervalue   = isset($sitedata['partner']) ? explode(',', $sitedata['partner']) : '';

                $partnerdata    = $this->contact->get_contact_list('row',['contact'],['id' => $partnervalue[0]]);
                $ElName         = isset($partnerdata['name']) ? $partnerdata['name'] : '';
                $ElStreet       = isset($partnerdata['street']) ? $partnerdata['street'] : '';
                $ElZipcode      = isset($partnerdata['zipcode']) ? $partnerdata['zipcode'] : '';
                $ElLocation     = isset($partnerdata['location']) ? $partnerdata['location'] : '';
                $ElTelnumber    = isset($partnerdata['telnumber']) ? $partnerdata['telnumber'] : '';
                $ElEmail        = isset($partnerdata['email']) ? $partnerdata['email'] : '';

                $userdata       = $this->user->get_user_list('row',['user','contact'],['id' => $sessionData['user_id']]);
                $UsFirstname    = isset($userdata['first_name']) ? $userdata['first_name'] : '';
                $UsSurname      = isset($userdata['surname']) ? $userdata['surname'] : '';
                $UsTelnumber    = isset($userdata['telnumber']) ? $userdata['telnumber'] : '';
                $UsEmail        = isset($userdata['email']) ? $userdata['email'] : '';    

                $vendordata     = $this->contact->get_contact_list('row',['contact'],['id' => $sitedata['vendor']]);
                $VeFirstname    = isset($vendordata['first_name']) ? $vendordata['first_name'] : '';
                $VeSurname      = isset($vendordata['surname']) ? $vendordata['surname'] : '';
                $VeTelnumber    = isset($vendordata['telnumber']) ? $vendordata['telnumber'] : '';
                $VeEmail        = isset($vendordata['email']) ? $vendordata['email'] : '';

                $admindata      = $this->contact->get_contact_list('row',['contact'],['id' => $sitedata['admin']]);
                $AdFirstname    = isset($admindata['first_name']) ? $admindata['first_name'] : '';
                $AdSurname      = isset($admindata['surname']) ? $admindata['surname'] : '';
                $AdTelnumber    = isset($admindata['telnumber']) ? $admindata['telnumber'] : '';
                $AdEmail        = isset($admindata['email']) ? $admindata['email'] : '';

                $responsibledata= $this->contact->get_contact_list('row',['contact'],['id' => $sitedata['responsible']]);
                $ReFirstname    = isset($responsibledata['first_name']) ? $responsibledata['first_name'] : '';
                $ReSurname      = isset($responsibledata['surname']) ? $responsibledata['surname'] : '';
                $ReTelnumber    = isset($responsibledata['telnumber']) ? $responsibledata['telnumber'] : '';
                $ReEmail        = isset($responsibledata['email']) ? $responsibledata['email'] : '';

                $locationdata   = $this->contact->get_contact_list('row',['contact'],['id' => $sitedata['location']]);
                $SiStreet       = isset($locationdata['street']) ? $locationdata['street'] : '';
                $SiZipcode      = isset($locationdata['zipcode']) ? $locationdata['zipcode'] : '';
                $SiLocation     = isset($locationdata['location']) ? $locationdata['location'] : '';

                $generatordata  = $this->generator->getgeneratorplane_list('row',['generator','site','sitetype'],['site_id' => $pvsite,'id' => $generator]);
                $GpName         = isset($generatordata['name']) ? $generatordata['name'] : '';
                $GpYield        = isset($generatordata['yield']) ? $generatordata['yield'] : '';
                $GpModyield     = isset($generatordata['gpmodyield']) ? $generatordata['gpmodyield'] : '';
                $GpAzimut       = isset($generatordata['azimut']) ? $generatordata['azimut'] : '';
                $GpElevation    = isset($generatordata['elevation']) ? $generatordata['elevation'] : '';
                $GpModlist      = isset($generatordata['gpmodlist']) ? $generatordata['gpmodlist'] : '';
                $GpSummary      = isset($generatordata['gpsummary']) ? $generatordata['gpsummary'] : '';

                $SiYieldwinter  = isset($generatordata['gpmodyield']) ? $generatordata['gpmodyield'] : '';
                $SiYieldsummer  = isset($generatordata['gpmodlist']) ? $generatordata['gpmodlist'] : '';

                $mountsystdata  = $this->mountsyst->getmountsyst_list('row',['mountsyst'],['site_id' => $pvsite,'id' => $mountsyst]);
                $MsName         = isset($mountsystdata['name']) ? $mountsystdata['name'] : '';
                $MsManu         = isset($mountsystdata['msmanu']) ? $mountsystdata['msmanu'] : '';
                $MsType         = isset($mountsystdata['mstype']) ? $mountsystdata['mstype'] : '';
                $MsSummary      = isset($mountsystdata['mssummary']) ? $mountsystdata['mssummary'] : '';

                $pvmoduledata   = $this->pvmodule->get_pv_module_list('row',['pv_module'],['site' => $pvsite,'pv_mod_id' => $pvmodule]);
                $PvName         = isset($pvmoduledata['name']) ? $pvmoduledata['name'] : '';
                $PvManu         = isset($pvmoduledata['pvmanu']) ? $pvmoduledata['pvmanu'] : '';
                $PvType         = isset($pvmoduledata['pvtype']) ? $pvmoduledata['pvtype'] : '';
                $PvString       = isset($pvmoduledata['pvstring']) ? $pvmoduledata['pvstring'] : '';
                $PvPower        = isset($pvmoduledata['pvpower']) ? $pvmoduledata['pvpower'] : '';
                $PvUmpp         = isset($pvmoduledata['pvumpp']) ? $pvmoduledata['pvumpp'] : '';
                $PvImpp         = isset($pvmoduledata['pvimpp']) ? $pvmoduledata['pvimpp'] : '';
                $PvUoc          = isset($pvmoduledata['pvuoc']) ? $pvmoduledata['pvuoc'] : '';
                $PvIsc          = isset($pvmoduledata['pvisc']) ? $pvmoduledata['pvisc'] : '';
                $PvTcvoc        = isset($pvmoduledata['pvtcvoc']) ? $pvmoduledata['pvtcvoc'] : '';
                $PvLen          = isset($pvmoduledata['pvlen']) ? $pvmoduledata['pvlen'] : '';
                $PvWid          = isset($pvmoduledata['pvwid']) ? $pvmoduledata['pvwid'] : '';
                $PvHei          = isset($pvmoduledata['pvhei']) ? $pvmoduledata['pvhei'] : '';
                $PvOpttype      = isset($pvmoduledata['pvopttype']) ? $pvmoduledata['pvopttype'] : '';
                $PvOptmanu      = isset($pvmoduledata['pvoptmanu']) ? $pvmoduledata['pvoptmanu'] : '';
                $PvSummary      = isset($pvmoduledata['pvsummary']) ? $pvmoduledata['pvsummary'] : '';

                $cstationdata   = $this->cstation->get_chargingstation_list('row',['chargingstation'],['site' => $pvsite,'id' => $c_station]);
                $CsName         = isset($cstationdata['name']) ? $cstationdata['name'] : '';
                $CsManu         = isset($cstationdata['csmanu']) ? $cstationdata['csmanu'] : '';
                $CsType         = isset($cstationdata['cstype']) ? $cstationdata['cstype'] : '';
                $CsFuse         = isset($cstationdata['fuse']) ? $cstationdata['fuse'] : '';
                $CsMaxpower     = isset($cstationdata['csmaxpower']) ? $cstationdata['csmaxpower'] : '';
                $CsSummary      = isset($cstationdata['cssummary']) ? $cstationdata['cssummary'] : '';

                $emsdata        = $this->ems->get_ems_list('row',['ems'],['site' => $pvsite,'id' => $ems]);
                $EmManu         = isset($emsdata['emmanu']) ? $emsdata['emmanu'] : '';
                $EmType         = isset($emsdata['emtype']) ? $emsdata['emtype'] : '';
                $EmSummary      = isset($emsdata['emsummary']) ? $emsdata['emsummary'] : '';

                $batterydata    = $this->battery->getbattery_list('row',['battery'],['site_id' => $pvsite,'id' => $battery]);
                $BaName         = isset($batterydata['name']) ? $batterydata['name'] : '';
                $BaManu         = isset($batterydata['bamanu']) ? $batterydata['bamanu'] : '';
                $BaType         = isset($batterydata['batype']) ? $batterydata['batype'] : '';
                $BaCap          = isset($batterydata['bacap']) ? $batterydata['bacap'] : '';
                $BaSummary      = isset($batterydata['basummary']) ? $batterydata['basummary'] : '';

                $stringdata     = $this->string->get_string_list('row',['string'],['site' => $pvsite,'id' => $string]);
                $StName         = isset($stringdata['name']) ? $stringdata['name'] : '';
                $StPower        = isset($stringdata['stpower']) ? $stringdata['stpower'] : '';
                $StNrmod        = isset($stringdata['stnrmod']) ? $stringdata['stnrmod'] : '';
                $StInv          = isset($stringdata['stinv']) ? $stringdata['stinv'] : '';
                $StOpt          = isset($stringdata['stopt']) ? $stringdata['stopt'] : '';
                $StUoc          = isset($stringdata['stuoc']) ? $stringdata['stuoc'] : '';
                $StPvmodule     = isset($stringdata['stpvmodule']) ? $stringdata['stpvmodule'] : '';
                $StSummary      = isset($stringdata['stsummary']) ? $stringdata['stsummary'] : '';

                $SiId           = isset($sitedata['site_id']) ? $sitedata['site_id'] : '';
                $SiLot          = isset($sitedata['lot_number']) ? $sitedata['lot_number'] : '';
                $SiStartup      = isset($sitedata['site_startup_date']) ? $sitedata['site_startup_date'] : '';
                $SiLongitude    = isset($sitedata['longitude']) ? $sitedata['longitude'] : '';
                $SiLatitude     = isset($sitedata['latitude']) ? $sitedata['latitude'] : '';
                $SiAltitude     = isset($sitedata['altitude']) ? $sitedata['altitude'] : '';
                $SiCorrection   = isset($sitedata['height_correction']) ? $sitedata['height_correction'] : '';
                $SiName         = isset($sitedata['name']) ? $sitedata['name'] : '';
                $SiNotes        = isset($sitedata['notes']) ? $sitedata['notes'] : '';
                $SiAcpower      = isset($sitedata['SiAcpower']) ? $sitedata['SiAcpower'] : '';
                $SiDcpower      = isset($sitedata['SiDcpower']) ? $sitedata['SiDcpower'] : '';
                $SiNuofinv      = isset($sitedata['SiNuofinv']) ? $sitedata['SiNuofinv'] : '';
                $SiNuofmod      = isset($sitedata['SiNuofmod']) ? $sitedata['SiNuofmod'] : '';
                $SiNuofstrings  = isset($sitedata['SiNuofstrings']) ? $sitedata['SiNuofstrings'] : '';
                $SiSurface      = isset($sitedata['SiSurface']) ? $sitedata['SiSurface'] : '';
                $SiYield        = isset($sitedata['SiYield']) ? $sitedata['SiYield'] : '';
                $SiElev         = isset($sitedata['SiElev']) ? $sitedata['SiElev'] : '';
                $SiAzim         = isset($sitedata['SiAzim']) ? $sitedata['SiAzim'] : '';
                $SiBatcap       = isset($sitedata['SiBatcap']) ? $sitedata['SiBatcap'] : '';
                $SiBattype      = isset($sitedata['SiBattype']) ? $sitedata['SiBattype'] : '';
                $SiNominvpower  = isset($sitedata['SiNominvpower']) ? $sitedata['SiNominvpower'] : '';
                $SiInvtype      = isset($sitedata['SiInvtype']) ? $sitedata['SiInvtype'] : '';
                $SiInvserial    = isset($sitedata['SiInvserial']) ? $sitedata['SiInvserial'] : '';
                $SiModtype      = isset($sitedata['SiModtype']) ? $sitedata['SiModtype'] : '';
                $SiMountsystype = isset($sitedata['SiMountsystype']) ? $sitedata['SiMountsystype'] : '';
                $SiString       = isset($sitedata['SiString']) ? $sitedata['SiString'] : '';
                $SiOpttype      = isset($sitedata['SiOpttype']) ? $sitedata['SiOpttype'] : '';
                $SiCstype       = isset($sitedata['SiCstype']) ? $sitedata['SiCstype'] : '';
                $SiEmstype      = isset($sitedata['SiEmstype']) ? $sitedata['SiEmstype'] : '';
                $SiModlength    = isset($sitedata['SiModlength']) ? $sitedata['SiModlength'] : '';
                $SiModwidth     = isset($sitedata['SiModwidth']) ? $sitedata['SiModwidth'] : '';
                $SiModheight    = isset($sitedata['SiModheight']) ? $sitedata['SiModheight'] : '';
                $ItNominvpower  = isset($sitedata['SiNominvpower']) ? $sitedata['SiNominvpower'] : '';
                $ItInvtype      = isset($sitedata['SiInvtype']) ? $sitedata['SiInvtype'] : '';
                $ItInvserial    = isset($sitedata['SiInvserial']) ? $sitedata['SiInvserial'] : '';
                $ItModtype      = isset($sitedata['SiModtype']) ? $sitedata['SiModtype'] : '';
                $ItMountsystype = isset($sitedata['SiMountsystype']) ? $sitedata['SiMountsystype'] : '';
                $ItString       = isset($sitedata['SiString']) ? $sitedata['SiString'] : '';
                $SiConstype     = isset($sitedata['const_typename']) ? $sitedata['const_typename'] : '';

                $inverterdata   = $this->inverter->getinverter('row',['inverter'],['site' => $pvsite,'id' => $inverter]);
                $InvName        = isset($inverterdata['name']) ? $inverterdata['name'] : '';
                $InvManu        = isset($inverterdata['InvManu']) ? $inverterdata['InvManu'] : '';
                $InvType        = isset($inverterdata['InvType']) ? $inverterdata['InvType'] : '';
                $InvSerial      = isset($inverterdata['serial_number']) ? $inverterdata['serial_number'] : '';
                $InvPower       = isset($inverterdata['InvPower']) ? $inverterdata['InvPower'] : '';
                $InvDcpower     = isset($inverterdata['InvDcpower']) ? $inverterdata['InvDcpower'] : '';
                $InvModmanuf    = isset($inverterdata['InvModmanuf']) ? $inverterdata['InvModmanuf'] : '';
                $InvModtype     = isset($inverterdata['InvModtype']) ? $inverterdata['InvModtype'] : '';
                $InvModlist     = isset($inverterdata['InvModlist']) ? $inverterdata['InvModlist'] : '';
                $InvStrlist     = isset($inverterdata['InvStrlist']) ? $inverterdata['InvStrlist'] : '';
                $InvModuoc      = isset($inverterdata['InvModuoc']) ? $inverterdata['InvModuoc'] : '';
                $InvModumpp     = isset($inverterdata['InvModumpp']) ? $inverterdata['InvModumpp'] : '';
                $InvModisc      = isset($inverterdata['InvModisc']) ? $inverterdata['InvModisc'] : '';
                $InvModimpp     = isset($inverterdata['InvModimpp']) ? $inverterdata['InvModimpp'] : '';
                $InvModtcvoc    = isset($inverterdata['InvModtcvoc']) ? $inverterdata['InvModtcvoc'] : '';
                $InvOptmanuf    = isset($inverterdata['InvOptmanuf']) ? $inverterdata['InvOptmanuf'] : '';
                $InvOpttype     = isset($inverterdata['InvOpttype']) ? $inverterdata['InvOpttype'] : '';
                $InvOpt         = isset($inverterdata['InvOpt']) ? $inverterdata['InvOpt'] : '';
                $InvStrname1    = isset($inverterdata['InvStrname1']) ? $inverterdata['InvStrname1'] : '';
                $InvStrname2    = isset($inverterdata['InvStrname2']) ? $inverterdata['InvStrname2'] : '';
                $InvStrname3    = isset($inverterdata['InvStrname3']) ? $inverterdata['InvStrname3'] : '';
                $InvStrname4    = isset($inverterdata['InvStrname4']) ? $inverterdata['InvStrname4'] : '';
                $InvStrname5    = isset($inverterdata['InvStrname5']) ? $inverterdata['InvStrname5'] : '';
                $InvStrname6    = isset($inverterdata['InvStrname6']) ? $inverterdata['InvStrname6'] : '';
                $InvStrname7    = isset($inverterdata['InvStrname7']) ? $inverterdata['InvStrname7'] : '';
                $InvStrname8    = isset($inverterdata['InvStrname8']) ? $inverterdata['InvStrname8'] : '';
                $InvStrname9    = isset($inverterdata['InvStrname9']) ? $inverterdata['InvStrname9'] : '';
                $InvStrname10   = isset($inverterdata['InvStrname10']) ? $inverterdata['InvStrname10'] : '';
                $InvStrname11   = isset($inverterdata['InvStrname11']) ? $inverterdata['InvStrname11'] : '';
                $InvStrname12   = isset($inverterdata['InvStrname12']) ? $inverterdata['InvStrname12'] : '';
                $InvStrnrmod1   = isset($inverterdata['InvStrnrmod1']) ? $inverterdata['InvStrnrmod1'] : '';
                $InvStrnrmod2   = isset($inverterdata['InvStrnrmod2']) ? $inverterdata['InvStrnrmod2'] : '';
                $InvStrnrmod3   = isset($inverterdata['InvStrnrmod3']) ? $inverterdata['InvStrnrmod3'] : '';
                $InvStrnrmod4   = isset($inverterdata['InvStrnrmod4']) ? $inverterdata['InvStrnrmod4'] : '';
                $InvStrnrmod5   = isset($inverterdata['InvStrnrmod5']) ? $inverterdata['InvStrnrmod5'] : '';
                $InvStrnrmod6   = isset($inverterdata['InvStrnrmod6']) ? $inverterdata['InvStrnrmod6'] : '';
                $InvStrnrmod7   = isset($inverterdata['InvStrnrmod7']) ? $inverterdata['InvStrnrmod7'] : '';
                $InvStrnrmod8   = isset($inverterdata['InvStrnrmod8']) ? $inverterdata['InvStrnrmod8'] : '';
                $InvStrnrmod9   = isset($inverterdata['InvStrnrmod9']) ? $inverterdata['InvStrnrmod9'] : '';
                $InvStrnrmod10  = isset($inverterdata['InvStrnrmod10']) ? $inverterdata['InvStrnrmod10'] : '';
                $InvStrnrmod11  = isset($inverterdata['InvStrnrmod11']) ? $inverterdata['InvStrnrmod11'] : '';
                $InvStrnrmod12  = isset($inverterdata['InvStrnrmod12']) ? $inverterdata['InvStrnrmod12'] : '';
                $InvStrpow1     = isset($inverterdata['InvStrpow1']) ? $inverterdata['InvStrpow1'] : '';
                $InvStrpow2     = isset($inverterdata['InvStrpow2']) ? $inverterdata['InvStrpow2'] : '';
                $InvStrpow3     = isset($inverterdata['InvStrpow3']) ? $inverterdata['InvStrpow3'] : '';
                $InvStrpow4     = isset($inverterdata['InvStrpow4']) ? $inverterdata['InvStrpow4'] : '';
                $InvStrpow5     = isset($inverterdata['InvStrpow5']) ? $inverterdata['InvStrpow5'] : '';
                $InvStrpow6     = isset($inverterdata['InvStrpow6']) ? $inverterdata['InvStrpow6'] : '';
                $InvStrpow7     = isset($inverterdata['InvStrpow7']) ? $inverterdata['InvStrpow7'] : '';
                $InvStrpow8     = isset($inverterdata['InvStrpow8']) ? $inverterdata['InvStrpow8'] : '';
                $InvStrpow9     = isset($inverterdata['InvStrpow9']) ? $inverterdata['InvStrpow9'] : '';
                $InvStrpow10    = isset($inverterdata['InvStrpow10']) ? $inverterdata['InvStrpow10'] : '';
                $InvStrpow11    = isset($inverterdata['InvStrpow11']) ? $inverterdata['InvStrpow11'] : '';
                $InvStrpow12    = isset($inverterdata['InvStrpow12']) ? $inverterdata['InvStrpow12'] : '';
                $InvStruoc1     = isset($inverterdata['InvStruoc1']) ? $inverterdata['InvStruoc1'] : '';
                $InvStruoc2     = isset($inverterdata['InvStruoc2']) ? $inverterdata['InvStruoc2'] : '';
                $InvStruoc3     = isset($inverterdata['InvStruoc3']) ? $inverterdata['InvStruoc3'] : '';
                $InvStruoc4     = isset($inverterdata['InvStruoc4']) ? $inverterdata['InvStruoc4'] : '';
                $InvStruoc5     = isset($inverterdata['InvStruoc5']) ? $inverterdata['InvStruoc5'] : '';
                $InvStruoc6     = isset($inverterdata['InvStruoc6']) ? $inverterdata['InvStruoc6'] : '';
                $InvStruoc7     = isset($inverterdata['InvStruoc7']) ? $inverterdata['InvStruoc7'] : '';
                $InvStruoc8     = isset($inverterdata['InvStruoc8']) ? $inverterdata['InvStruoc8'] : '';
                $InvStruoc9     = isset($inverterdata['InvStruoc9']) ? $inverterdata['InvStruoc9'] : '';
                $InvStruoc10    = isset($inverterdata['InvStruoc10']) ? $inverterdata['InvStruoc10'] : '';
                $InvStruoc11    = isset($inverterdata['InvStruoc11']) ? $inverterdata['InvStruoc11'] : '';
                $InvStruoc12    = isset($inverterdata['InvStruoc12']) ? $inverterdata['InvStruoc12'] : '';
                $InvStrnropt1   = isset($inverterdata['InvStrnropt1']) ? $inverterdata['InvStrnropt1'] : '';
                $InvStrnropt2   = isset($inverterdata['InvStrnropt2']) ? $inverterdata['InvStrnropt2'] : '';
                $InvStrnropt3   = isset($inverterdata['InvStrnropt3']) ? $inverterdata['InvStrnropt3'] : '';
                $InvStrnropt4   = isset($inverterdata['InvStrnropt4']) ? $inverterdata['InvStrnropt4'] : '';
                $InvStrnropt5   = isset($inverterdata['InvStrnropt5']) ? $inverterdata['InvStrnropt5'] : '';
                $InvStrnropt6   = isset($inverterdata['InvStrnropt6']) ? $inverterdata['InvStrnropt6'] : '';
                $InvStrnropt7   = isset($inverterdata['InvStrnropt7']) ? $inverterdata['InvStrnropt7'] : '';
                $InvStrnropt8   = isset($inverterdata['InvStrnropt8']) ? $inverterdata['InvStrnropt8'] : '';
                $InvStrnropt9   = isset($inverterdata['InvStrnropt9']) ? $inverterdata['InvStrnropt10'] : '';
                $InvStrnropt10  = isset($inverterdata['InvStrnropt10']) ? $inverterdata['InvStrnropt10'] : '';
                $InvStrnropt11  = isset($inverterdata['InvStrnropt11']) ? $inverterdata['InvStrnropt11'] : '';
                $InvStrnropt12  = isset($inverterdata['InvStrnropt12']) ? $inverterdata['InvStrnropt12'] : '';
                $InvSummary     = isset($inverterdata['InvSummary']) ? $inverterdata['InvSummary'] : '';

                require_once APPPATH . 'ThirdParty/tbs_class.php'; // Path to your TBS library
                require_once APPPATH . 'ThirdParty/tbs_plugin_opentbs.php'; // Path to OpenTBS plugin
                $TBS = new \clsTinyButStrong();
                $TBS->Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
             
                $template="assets/templates/".$word_file;
                // print_r($template);exit();
                // Disable caching explicitly

//                 echo "Template file: " . $template;
// exit();

                // $TBS->Plugin(TBS_INSTALL, TBS_CACHE, ''); // Disable caching by passing empty string
                $TBS->LoadTemplate($template, OPENTBS_ALREADY_UTF8);

                if ($this->request->getPost('debug') === 'current') {
                    $TBS->Plugin(OPENTBS_DEBUG_XML_CURRENT, true);
                }
                if ($this->request->getPost('debug') === 'info') {
                    $TBS->Plugin(OPENTBS_DEBUG_INFO, true);
                }
                if ($this->request->getPost('debug') === 'show') {
                    $TBS->Plugin(OPENTBS_DEBUG_XML_SHOW);
                }
                $data[] = array('rank'=> 'A',
                            'CuName' => $CuName,'CuFirstname' => $CuFirstname,'CuSurname' => $CuSurname,'CuStreet' => $CuStreet,'CuZipcode' => $CuZipcode,'CuLocation' => $CuLocation,'CuTelnumber' => $CuTelnumber,'CuEmail' => $CuEmail,
                            'ElName' => $ElName,'ElStreet' => $ElStreet,'ElZipcode' => $ElZipcode,'ElLocation' => $ElLocation,'ElTelnumber' => $ElTelnumber,'ElEmail' => $ElEmail,
                            'UsFirstname' => $UsFirstname,'UsSurname' => $UsSurname,'UsTelnumber' => $UsTelnumber,'UsEmail' => $UsEmail,
                            'VeFirstname' => $VeFirstname,'VeSurname' => $VeSurname,'VeTelnumber' => $VeTelnumber, 'VeEmail' => $VeEmail,
                            'AdFirstname' => $AdFirstname,'AdSurname' => $AdSurname,'AdTelnumber' => $AdTelnumber, 'AdEmail' => $AdEmail,
                            'ReFirstname' => $ReFirstname,'ReSurname' => $ReSurname,'ReTelnumber' => $ReTelnumber, 'ReEmail' => $ReEmail,
                            'MsName' => $MsName,'MsManu' => $MsManu,'MsType' => $MsType,'MsSummary' => $MsSummary,
                            'PvName' => $PvName,'PvManu' => $PvManu,'PvType' => $PvType,'PvString' => $PvString,'PvPower' => $PvPower,'PvUmpp' => $PvUmpp,'PvImpp' => $PvImpp,'PvUoc' => $PvUoc,'PvIsc' => $PvIsc,'PvTcvoc' => $PvTcvoc,'PvLen' => $PvLen,'PvWid' => $PvWid,'PvHei' => $PvHei,'PvOpttype' => $PvOpttype,'PvOptmanu' => $PvOptmanu,'PvSummary' => $PvSummary,
                            'GpName' => $GpName,'GpYield' => $GpYield,'GpModyield' => $GpModyield,'GpAzimut' => $GpAzimut,'GpElevation' => $GpElevation,'GpModlist' => $GpModlist,'GpSummary' => $GpSummary,
                            'CsName' => $CsName,'CsManu' => $CsManu,'CsType' => $CsType,'CsFuse' => $CsFuse,'CsMaxpower' => $CsMaxpower,'CsSummary' => $CsSummary,
                            'EmManu' => $EmManu,'EmType' => $EmType,'EmSummary' => $EmSummary,
                            'BaName' => $BaName,'BaManu' => $BaManu,'BaType' => $BaType,'BaCap' => $BaCap,'BaSummary' => $BaSummary,
                            'StName' => $StName,'StPower' => $StPower,'StNrmod' => $StNrmod,'StInv' => $StInv,'StOpt' => $StOpt,'StUoc' => $StUoc,'StPvmodule' => $StPvmodule,'StSummary' => $StSummary,
                            'SiId' => $SiId,'SiStreet' => $SiStreet,'SiZipcode' => $SiZipcode,'SiLocation' => $SiLocation,'SiLot' => $SiLot,'SiStartup' => $SiStartup, 'SiLongitude' => $SiLongitude,'SiLatitude' => $SiLatitude,'SiAltitude' => $SiAltitude,'SiCorrection' => $SiCorrection,'SiName' => $SiName,'SiNotes' => $SiNotes,'SiAcpower' => $SiAcpower,'SiDcpower' => $SiDcpower,'SiYieldwinter'=>$SiYieldwinter,'SiYieldsummer'=>$SiYieldsummer,'SiNuofinv' => $SiNuofinv,'SiNuofmod' => $SiNuofmod,'SiNuofstrings' => $SiNuofstrings,'SiSurface' => $SiSurface,'SiYield' => $SiYield,'SiElev' => $SiElev,'SiAzim' => $SiAzim,'SiBatcap' => $SiBatcap,'SiBattype' => $SiBattype,'SiNominvpower' => $SiNominvpower,'SiInvtype' => $SiInvtype,'SiInvserial' => $SiInvserial,'SiModtype' => $SiModtype,'SiMountsystype' => $SiMountsystype,'SiString' => $SiString,'SiOpttype' => $SiOpttype,'SiCstype' => $SiCstype,'SiEmstype' => $SiEmstype,'SiModlength' => $SiModlength,'SiModwidth' => $SiModwidth,'SiModheight' => $SiModheight,'ItNominvpower' => $ItNominvpower,'ItInvtype' => $ItInvtype,'ItInvserial' => $ItInvserial,'ItModtype' => $ItModtype,'ItMountsystype' => $ItMountsystype,'ItString' => $ItString,'SiConstype' => $SiConstype,
                            'InvName' => $InvName,'InvManu' => $InvManu,'InvType' => $InvType,'InvSerial' => $InvSerial,'InvPower' => $InvPower,'InvDcpower' => $InvDcpower,'InvModmanuf' => $InvModmanuf,'InvModtype' => $InvModtype,'InvModlist' => $InvModlist,'InvStrlist' => $InvStrlist, 'InvModuoc' => $InvModuoc,'InvModumpp' => $InvModumpp,'InvModisc' => $InvModisc,'InvModimpp' => $InvModimpp,'InvModtcvoc' => $InvModtcvoc,'InvOptmanuf' => $InvOptmanuf,'InvOpttype' => $InvOpttype,'InvOpt' => $InvOpt,'InvStrname1' => $InvStrname1,'InvStrname2' => $InvStrname2,'InvStrname3' => $InvStrname3,'InvStrname4' => $InvStrname4,'InvStrname5' => $InvStrname5,'InvStrname6' => $InvStrname6,'InvStrname7' => $InvStrname7,'InvStrname8' => $InvStrname8,'InvStrname9' => $InvStrname9,'InvStrname10' => $InvStrname10,'InvStrname11' => $InvStrname11,'InvStrname12' => $InvStrname12,'InvStrnrmod1' => $InvStrnrmod1,'InvStrnrmod2' => $InvStrnrmod2,'InvStrnrmod3' => $InvStrnrmod3,'InvStrnrmod4' => $InvStrnrmod4,'InvStrnrmod5' => $InvStrnrmod5,'InvStrnrmod6' => $InvStrnrmod6,'InvStrnrmod7' => $InvStrnrmod7,'InvStrnrmod8' => $InvStrnrmod8,'InvStrnrmod9' => $InvStrnrmod9,'InvStrnrmod10' => $InvStrnrmod10,'InvStrnrmod11' => $InvStrnrmod11,'InvStrnrmod12' => $InvStrnrmod12,'InvStrpow1' => $InvStrpow1,'InvStrpow2' => $InvStrpow2,'InvStrpow3' => $InvStrpow3,'InvStrpow4' => $InvStrpow4,'InvStrpow5' => $InvStrpow5,'InvStrpow6' => $InvStrpow6,'InvStrpow7' => $InvStrpow7,'InvStrpow8' => $InvStrpow8,'InvStrpow9' => $InvStrpow9,'InvStrpow10' => $InvStrpow10,'InvStrpow11' => $InvStrpow11,'InvStrpow12' => $InvStrpow12,'InvStruoc1' => $InvStruoc1,'InvStruoc2' => $InvStruoc2,'InvStruoc3' => $InvStruoc3,'InvStruoc4' => $InvStruoc4,'InvStruoc5' => $InvStruoc5,'InvStruoc6' => $InvStruoc6,'InvStruoc7' => $InvStruoc7,'InvStruoc8' => $InvStruoc8,'InvStruoc9' => $InvStruoc9,'InvStruoc10' => $InvStruoc10,'InvStruoc11' => $InvStruoc11,'InvStruoc12' => $InvStruoc12,'InvStrnropt1' => $InvStrnropt1,'InvStrnropt2' => $InvStrnropt2,'InvStrnropt3' => $InvStrnropt3,'InvStrnropt4' => $InvStrnropt4,'InvStrnropt5' => $InvStrnropt5,'InvStrnropt6' => $InvStrnropt6,'InvStrnropt7' => $InvStrnropt7,'InvStrnropt8' => $InvStrnropt8,'InvStrnropt9' => $InvStrnropt9,'InvStrnropt10' => $InvStrnropt10,'InvStrnropt11' => $InvStrnropt11,'InvStrnropt12' => $InvStrnropt12,'InvSummary' => $InvSummary,
                            'ItNomivpower'=>'','Surname'=>'','UsFrst'=>'','ltBatterytype'=>'');

                            // echo "<pre>";
                            // print_r($data); // Check the data passed to the template
                            // exit();
                            
                
                $TBS->MergeBlock('a', $data);

                $TBS->Plugin(OPENTBS_DELETE_COMMENTS);

                $output_file_name = $SiName.'_'. $word_file;
                $date   = date("Y-m-d H:i:s");
                $exportdata =[
                                'userid'    => $sessionData['user_id'],
                                'site'      => $SiId,
                                'date'      => $date,
                            ];
                $result = $this->export->action($exportdata);
                $TBS->Show(OPENTBS_DOWNLOAD, $output_file_name);
                
                exit();
            }
            
        }
        $sitedata    = $this->site->getsite('all', ['Site'], ['status' => '1']);
        $pv_site     = [];
        foreach ($sitedata as $module) {
            $pv_site[$module['site_id']]  = ucfirst($module['name']);              
        }
        // asort($pv_site);
        // print_r($pv_site);exit();
        $data['pv_site']  	= ['' => 'Select Site']+$pv_site;
        $data['site_lang'] 	= $site_lang;
		return view('export/index',$data);
	}

	public function add_type()
    {
        helper('form');
        $post   = $this->request->getPost();
        // print_r($post);exit();
        $id     = $post['id'];
        $inverter       = [];
        $string         = [];
        $pvmodule       = [];
        $mountsyst      = [];
        $generator      = [];
        $battery        = [];
        $c_station      = [];
        $ems            = [];
        $generator        = [];
        $inverter_list      = $this->inverter->getinverter('all',['Inverter'],['site' => $id,'status' => '1']);
        $string_list        = $this->string->get_string_list('all',['string'],['site' => $id,'status' =>'1']);
        $pvmodule_list      = $this->pvmodule->get_pv_module_list('all',['pv_module'],['site' => $id]);
        $mountsyst_list     = $this->mountsyst->getmountsyst_list('all',['mountsyst'],['site_id' => $id,'status' => '1']);
        $battery_list       = $this->battery->getbattery_list('all',['battery'],['site_id' => $id,'status' => '1']);
        $cstation_list      = $this->cstation->get_chargingstation_list('all',['chargingstation'],['site' => $id,'status' => '1']);
        $ems_list           = $this->ems->get_ems_list('all',['ems'],['site' => $id,'status' => '1']);
        $generator_list  = $this->generator->getgeneratorplane_list('all',['generator'],['site_id' => $id,'status' => '1']);




        if (count($generator_list) > 0) {
            foreach ($generator_list as $result) {
                $generator[$result['generatorplane_id']]   = $result['gpsummary'];
            }
        }
        
        if (count($inverter_list) > 0) {
            foreach ($inverter_list as $result) {
                $inverter[$result['inverter_id']]   = $result['InvSummary'];
            }
        }
        if (count($string_list) > 0) {
            foreach ($string_list as $result) {
                $string[$result['string_id']]       = $result['name'];
            }
        }
        if (count($pvmodule_list) > 0) {
            foreach ($pvmodule_list as $result) {
                $pvmodule[$result['pvmodule_id']]   = $result['pvsummary'];
            }
        }
        if (count($mountsyst_list) > 0) {
            foreach ($mountsyst_list as $result) {
                $mountsyst[$result['mountsyst_id']] = $result['mssummary'];
            }
        }
        if (count($battery_list) > 0) {
            foreach ($battery_list as $result) {
                $battery[$result['battery_id']]     = $result['basummary'];
            }
        }
        if (count($cstation_list) > 0) {
            foreach ($cstation_list as $result) {
                $c_station[$result['chargingstation_id']] = $result['cssummary'];
            }
        }
        if (count($ems_list) > 0) {
            foreach ($ems_list as $result) {
                $ems[$result['ems_id']]             = $result['emsummary'];
            }
        }
        $inverter_drop  = form_dropdown('inverter', $inverter , '', ['id' => 'inverter', 'class' => 'inverter']);
        $string_drop    = form_dropdown('string', $string , '', ['id' => 'string', 'class' => 'string']);
        $pvmodule_drop  = form_dropdown('pvmodule', $pvmodule , '', ['id' => 'pvmodule', 'class' => 'pvmodule']);
        $generator_drop = form_dropdown('generator', $generator , '', ['id' => 'generator', 'class' => 'generator']);
        $mountsyst_drop = form_dropdown('mountsyst', $mountsyst , '', ['id' => 'mountsyst', 'class' => 'mountsyst']);
        $ems_drop       = form_dropdown('ems', $ems , '', ['id' => 'ems', 'class' => 'ems']);
        $battery_drop   = form_dropdown('battery', $battery , '', ['id' => 'battery', 'class' => 'battery']);
        $c_station_drop = form_dropdown('c_station', $c_station , '', ['id' => 'c_station', 'class' => 'c_station']);
        $ems_drop       = form_dropdown('ems', $ems , '', ['id' => 'ems', 'class' => 'ems']);
        $data['inverter_drop']  = $inverter_drop;
        $data['string_drop']    = $string_drop;
        $data['pvmodule_drop']  = $pvmodule_drop;
        $data['mountsyst_drop'] = $mountsyst_drop;
        $data['generator_drop']  = $generator_drop;
        $data['battery_drop']   = $battery_drop;
        $data['c_station_drop'] = $c_station_drop;
        $data['ems_drop']       = $ems_drop;
        echo json_encode($data);
    }

    public function view_history()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang']  = $site_lang;
        return view('export/view_history',$data);
    }

    public function DThistory()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->export->getexport_list('count', ['logbook','site','user'], ['page' => 'export']+$post);
        $exportlist     = $this->export->getexport_list('all', ['logbook','site','user'], ['page' => 'export']+$post);
        $totalrecords   = [];
        if ($totalcount > 0) {
            foreach ($exportlist as $result) {
                $totalrecords[] = [
                                    'logbookid' => $result['logdown_id'],
                                    'user'      => $result['u_name'],
                                    'site'      => $result['sitename'],
                                    'date'      => $result['filegeneratedtime'],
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
}