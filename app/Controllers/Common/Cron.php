<?php

namespace App\Controllers\Common;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\StringModel;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\ConstructiontypeModel;
use App\Models\ContacttypeModel;
use Config\Custom;

use App\Models\InverterModel;
use App\Models\PvmoduleModel;
use App\Models\MountsystModel;
use App\Models\GeneratorplaneModel;
use App\Models\BatteryModel;
use App\Models\ChargingstationModel;
use App\Models\EmsModel;
use App\Models\EmsdbModel;
use App\Models\PvmoduledbModel;

class Cron extends Controller
{

  public function __construct()
  {
      $session = session();
      $language = \Config\Services::language();
      $sessionData = $session->get('sitedetails');
      $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
      $language->setLocale($site_lang);
      $this->config = new Custom();
      $this->string = new StringModel();
      $this->inverter = new InverterModel();
      $this->site = new SiteModel();
      $this->contact = new ContactModel();
      $this->pv_module = new PvmoduleModel();
      $this->mountsyst = new MountsystModel();
      $this->Generatorplane = new GeneratorplaneModel();
      $this->battery = new BatteryModel();
      $this->chargingstation = new ChargingstationModel();
      $this->ems = new EmsModel();
      $this->emsdb = new EmsdbModel();
      $this->contacttypeModel = new ContacttypeModel();
      $this->constructiontype = new ConstructiontypeModel();

      helper(['text', 'url']);
      session();
  }

  










public function site() {
    // Define log file path
    $logFile = '/path/to/logs/cronjob_log.txt'; // Adjust path as necessary
    
    // Start logging
    $this->log("Starting site function execution...");

    try {
      $results = $this->site->getsite('all', ['Site', 'const_type'], ['status' => '1'],['page' => 'pvsite']);

    

        // print_r($results);die;
        if (empty($results)) {
            $this->log("No results found for active sites.");
        }

        $site_ids = [];

        foreach ($results as $result) {
            if (isset($result['site_id'])) {
                $site_ids[] = $result['site_id'];
            }
        }

    $itemsite=[];
        // Process each site ID
        while (count($site_ids) > 0) {
            $site_id = array_pop($site_ids);
            $this->log("Processing site ID: $site_id");

            // Gather data for inverters, batteries, etc.
            $inverters = $this->inverter->getinverter('all', ['inverter'], ['site' => $site_id, 'status' => ['1'],'asc'=>true], ['page' => 'cockpit']);
            $pv_module = $this->pv_module->get_pv_module_list('all', ['pv_module', 'site', 'pvmoduledb', 'contact'], ['site' => $site_id,'asc'=>true, 'status' => '1'], ['page' => 'pv_module']);
            // if ($site_id == 27) {
            //     echo "<pre>";print_r(count($pv_module));
            //     echo"<pre>";print_r($pv_module);exit();
            // }
            $strings = $this->string->get_string_list('all', ['string'], ['site' => $site_id,'status' => '1','asc'=>true], ['page' => 'cockpit']);
            $batteries = $this->battery->getbattery_list('all', ['battery'], ['site_id' => $site_id,'status' => '1','asc'=>true], ['page' => 'cockpit']);
            $chargingstations = $this->chargingstation->get_chargingstation_list('all', ['chargingstation'], ['site' => $site_id, 'status' => '1'], ['page' => 'contact']);
            $emsList = $this->ems->get_ems_list('all', ['ems'], ['site' => $site_id, 'status' => '1'], ['page' => 'contact']);
            $mountsysts = $this->mountsyst->getmountsyst_list('all', ['mountsyst'], ['site_id' => $site_id, 'status' => '1']);
            $generatorplane = $this->Generatorplane->getgeneratorplane_list('all', ['generator'], ['site_id' => $site_id, 'status' => '1','asc'=>true]);
            $single_site = $this->site->getsite('row', ['Site'], ['id' => $site_id], ['page' => 'pvdsite']);
            // Aggregate variables
            $SiAcpower = 0;
            $SiDcpower = 0;
            $SiYield = [];  
            $SiBatcap = 0;  
            $SiSurface = 0;
            $totalSurface = 0;
            $SiBattype = [];
            $SiModtype = [];
            $SiMountsystype = [];
            $SiCstype = [];
            $SiEmstype = [];
            $SiNominvpower = [];
            $SiInvtype = [];
            $SiInvserial = [];
            $SiModlength = [];
            $SiModwidth = [];
            $SiModheight = [];
            $SiString = [];
            $SiElev = []; 
            $SiAzim = []; 
            $string_id_count = [];
            $SiNuofstrings = '';
            $test_totalsurface=0;
            $SiNominvpowercount=[];
            $SiInvtypecount=[];

            // Process inverters
            foreach ($inverters as $inverter) {
                if (!empty($inverter['InvPower'])) {
                    $SiAcpower += $inverter['InvPower'];
                }
                if (!empty($inverter['InvDcpower'])) {
                    preg_match('/^[^\(]+/', $inverter['InvDcpower'], $matches);
                    $numeric_value = floatval($matches[0]);
                    $SiDcpower += $numeric_value;
                }

                // Process strings linked to inverter
                $linkedStrings = [];
                if (!empty($inverter['string'])) {
                    $string_ids = array_map('trim', explode(',', $inverter['string']));
                    $string_id_count[] = count($string_ids);
                    $linkedStrings = array_filter($strings, function ($string) use ($string_ids) {
                        return in_array($string['string_id'], $string_ids); 
                    });
                }

                if (isset($inverter['InvPower'])) {
                    $Nominvpower = $inverter['InvPower'];
                    if (isset($SiNominvpowercount[$Nominvpower])) {
                        $SiNominvpowercount[$Nominvpower]++;
                    } else {
                        $SiNominvpowercount[$Nominvpower] = 1;
                    }
                }

                if (isset($inverter['InvManu']) || isset($inverter['InvType']) || isset($inverter['InvPower'])) {
                    $SiInvtypeformatted = trim($inverter['InvManu'] . " " . $inverter['InvType'] . " " . $inverter['InvPower'] . " kVA");
                    if (isset($SiInvtypecount[$SiInvtypeformatted])) {
                        $SiInvtypecount[$SiInvtypeformatted]++;
                    }else{
                        $SiInvtypecount[$SiInvtypeformatted]= 1;
                    }

                }

                if (isset($inverter['serial_number']) &&  !empty($inverter['serial_number'])) {
                    $SiInvserial[] = $inverter['serial_number'];
                }
                $SiNuofstrings = array_sum($string_id_count);

                
      
            }


            $SiInvtypecountformattedValue=[];
           foreach ($SiInvtypecount as $SiInvtypeformatted => $count ){
               $formattedValue = $count . "x " . $SiInvtypeformatted;
            if (!in_array($formattedValue, $SiInvtypecountformattedValue)) {
                $SiInvtypecountformattedValue[]=$formattedValue;
            }
           }

            $SiNominvpowerformatted = [];
            foreach ($SiNominvpowercount as $Nominvpower => $count) {
                $formattedValue = $count . "x " . $Nominvpower;
                if (!in_array($formattedValue, $SiNominvpowerformatted)) {
                    $SiNominvpowerformatted[] = $formattedValue;
                }
            }
            

            // Process strings
            foreach ($strings as $item) {
                if (isset($item['stsummary'])) {
                    $SiString[] = $item['stsummary'];
                }
            }

            // Process generator
            foreach ($generatorplane as $generator) {
                if (isset($generator['gpmodyield'])) {
                    $SiYield[]= $generator['gpmodyield'];  
                }

                if (isset($generator['elevation'])) {
                    $SiElev[] = $generator['elevation'] . "°";
                }

                if (isset($generator['azimut'])) {
                    $azimuth = $generator['azimut'];
                    $orientation = $this->getOrientation($azimuth);
                    if (!in_array($azimuth . "° " . $orientation, $SiAzim)) {
                        $SiAzim[] = $azimuth . "° " . $orientation;
                    }
                    
                }
            }

            $Modtypecount=[];
            $Opttypecount=[];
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

            // Process Batteries
            $SiBattypeCount = [];

            foreach ($batteries as $battery) {

               if (isset($battery['bacap'])) {
                $SiBatcap += $battery['bacap'];  
               }

              if (isset($battery['bamanu']) && isset($battery['batype']) && isset($battery['bacap'])) {
                // Create the string for battery info
                $batteryInfo = $battery['bamanu'] . " " . $battery['batype'] . " " . $battery['bacap'] . "kWh";
                // Count occurrences of each battery type
               if (isset($SiBattypeCount[$batteryInfo])) {
                   $SiBattypeCount[$batteryInfo]++;
               } else {
                   $SiBattypeCount[$batteryInfo] = 1;
               }
              }
            }

           $SiBattypeFormatted = [];
           foreach ($SiBattypeCount as $batteryInfo => $count) {
              $SiBattypeFormatted[] = $count . "x " . $batteryInfo;
           }
            // Process Mounting Systems
            foreach ($mountsysts as $mount) {
                if (isset($mount['msmanu']) && isset($mount['mstype'])) {
                    $SiMountsystype[] = $mount['msmanu'] . " " . $mount['mstype'];
                }
            }

            $SiCstypecount=[];
            // Process Charging Stations
            foreach ($chargingstations as $item) {
                if (isset($item['csmanu']) && isset($item['cstype'])) {
                    $SiCstype= $item['csmanu'] . " " . $item['cstype'];
                    if (isset($SiCstypecount[$SiCstype])) {
                        $SiCstypecount[$SiCstype]++;
                    } else {
                        $SiCstypecount[$SiCstype] = 1;
                    }

                }
            }


            $SiCstypecountFormatted = [];
            foreach ($SiCstypecount as $SiCstype => $count) {
               $SiCstypecountFormatted[] = $count . "x " . $SiCstype;
            }


            // Process EMS List
            foreach ($emsList as $item) {
                if (isset($item['type'])) {
                    $emsdb_data = $this->emsdb->getemsdb('row', ['emsdb'], ['id' => $item['type'], 'page' => 'emsdb']);
                    if (!in_array($emsdb_data['manufacturer'] . " " . $emsdb_data['name'], $SiEmstype)) {
                        $SiEmstype[] = $emsdb_data['manufacturer'] . " " . $emsdb_data['name'];
                    }
                }
            }

            // Process Construction Type
            if (isset($single_site['constructiontype'])) {
                $constructiontype_data = $this->constructiontype->getconstructiontype('row', ['constructiontype'], ['id' => $single_site['constructiontype'], 'page' => 'emsdb']);
                $SiConstype = $constructiontype_data['germany_name'];
            }


           
            $SiNuofinv = count($inverters);
            $SiNuofmod = count($pv_module);
            $SiYieldd = array_sum($SiYield);
            
            // Prepare Data for Saving
            $data = [
                'site_id' => $site_id,
                'SiAcpower' => $SiAcpower,
                'SiDcpower' => $SiDcpower,
                'SiYield'   => $SiYieldd,
                'SiElev' => !empty($SiElev) ? implode(',', $SiElev) : '',
                'SiAzim' => !empty($SiAzim) ? implode(',', $SiAzim) : '',
                'SiNuofstrings' => $SiNuofstrings,
                'SiSurface' => $SiSurface,
                'SiBatcap' => $SiBatcap,
                'SiNuofinv' => $SiNuofinv,
                'SiNuofmod' => $SiNuofmod,
                'SiBattype' => !empty($SiBattypeFormatted) ? implode(',', $SiBattypeFormatted) : '',
                'SiModtype' => !empty($Modtypecountformatted) ? implode("\n",$Modtypecountformatted) : '',
                'SiMountsystype' => !empty($SiMountsystype) ? implode("\n", $SiMountsystype) : '',
                'SiCstype' => !empty($SiCstypecountFormatted) ? implode(',', $SiCstypecountFormatted) : '',
                'SiEmstype' => !empty($SiEmstype) ? implode(',', $SiEmstype) : '',
                'SiNominvpower' => !empty($SiNominvpowerformatted) ? implode(', ',$SiNominvpowerformatted) : '',
                'SiInvtype' => !empty($SiInvtypecountformattedValue) ? implode("\n", $SiInvtypecountformattedValue) : '',
                'SiInvserial' => !empty($SiInvserial) ? implode(',', $SiInvserial) : '',
                'SiModlength' => !empty($SiModlength) ? implode(',', $SiModlength) : '',
                'SiModwidth' => !empty($SiModwidth) ? implode(',', $SiModwidth) : '',
                'SiModheight' => !empty($SiModheight) ? implode(',', $SiModheight) : '',
                'SiOpttype' => !empty($Opttypecountformatted) ? implode(',', $Opttypecountformatted) : '',
                'SiString' => !empty($SiString) ? implode("\n", $SiString) : '',
                'SiConstype' => $SiConstype
            ];
            

            // print_r($data);die;
            // Save data (e.g., to database or other actions)
            $this->site->action($data);
            $itemsite[]=$data;
            // Log completion of site processing
            $this->log("Site ID $site_id processed successfully.");
        }

        // echo "<pre>";
        // print_r($itemsite); 
        // echo "</pre>";
        // die;
        // End logging
        $this->log("Site function execution completed.");

    } catch (Exception $e) {
        // Catch any exceptions and log them
        $this->log("Error in site function: " . $e->getMessage());
    }
}

private function log($message) {
    // Get current timestamp
    $timestamp = date('Y-m-d H:i:s');

    // Define the log file path with the current date inside the cronlog folder
    $logFile = WRITEPATH . 'logs/cronlog/cronjob_log_' . date('Y-m-d') . '.txt';  // Path to /writable/logs/cronlog

    // Ensure the cronlog directory exists, create it if necessary
    if (!is_dir(WRITEPATH . 'logs/cronlog')) {
        mkdir(WRITEPATH . 'logs/cronlog', 0777, true);  // Create the cronlog directory if it doesn't exist
    }

    // Open log file and append message
    file_put_contents($logFile, "[$timestamp] - $message" . PHP_EOL, FILE_APPEND);
}







  function getOrientation($azimuth) {
    if ($azimuth >= -22.5 && $azimuth <= 22.5) {
        return "Süd";  // South
    } elseif ($azimuth > 22.5 && $azimuth <= 67.5) {
        return "Südwest";  // Southwest
    } elseif ($azimuth > 67.5 && $azimuth <= 112.5) {
        return "West";  // West
    } elseif ($azimuth > 112.5 && $azimuth <= 157.5) {
        return "Nordwest";  // Northwest
    } elseif ($azimuth > 157.5 || $azimuth < -157.5) {
        return "Nord";  // North
    } elseif ($azimuth > -157.5 && $azimuth <= -112.5) {
        return "Nordost";  // Northeast
    } elseif ($azimuth > -112.5 && $azimuth <= -67.5) {
        return "Ost";  // East
    } elseif ($azimuth > -67.5 && $azimuth <= -22.5) {
        return "Südost";  // Southeast
    }
    return "";  // Default case
}


}