<?php

namespace App\Controllers\Uploads\Abacus;

use CodeIgniter\Controller;
use App\Models\Common\Users;
use App\Models\StringModel;
use App\Models\ContactModel;
use App\Models\SiteModel;
use App\Models\ConstructiontypeModel;
use App\Models\ContacttypeModel;

use Config\Custom;

class Index extends Controller
{
  public function __construct() {

    $session = session();
    $language = \Config\Services::language();
    $sessionData = $session->get('sitedetails');
    $site_lang = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
    $language->setLocale($site_lang);
    $this->config = new Custom();
    $this->contact = new ContactModel();
    $this->string = new StringModel();
    $this->site = new SiteModel();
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
    $data['page'] = "AbacusFileupload";
    return view('uploads/abacus/view_abacus', $data);

  }
   

  


  public function action()
{
    $session = session();
    $data['admin_id'] = $session->get('adminId');
    $sessionData = $session->get('sitedetails');
    $site_lang = $sessionData['language'];
    $data['site_lang'] = $site_lang;

    $post = $this->request->getPost();
    $files = $this->request->getFiles();

    if (isset($files['word_file']) && !$files['word_file']->hasMoved()) {
        $uploadedFile = $files['word_file'];
        $tempPath = $uploadedFile->getTempName();

        $results = $this->processData($tempPath);
    

        if ($results == true) {
            $message = "Update success Abacus details on site.";
            session()->setFlashdata('success_message', $message);
        } else {
            $message = "Error on the file: SiteID missing or mismatched found .";
            session()->setFlashdata('error_message', $message);
        }
        return redirect()->to(base_url('uploads/abacus'));

    } else {
        $message = "No file uploaded or file already moved.";
        session()->setFlashdata('error_message', $message);
    }
    
   
    return redirect()->to(base_url() . 'uploads/abacus');
}





private function processData($filePath)
{
    $results = [];
    $unmatched = [];
    
    if (($handle = fopen($filePath, "r")) !== FALSE) {
        $headers = fgetcsv($handle, 1000, ",");
        $headerMap = array_flip(array_map('strtolower', $headers));
        $groupedData = [];
    
        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $referenz = $row[$headerMap['referenz_1']];
            $status = $row[$headerMap['status_1']];
            $aufTyp1 = $row[$headerMap['auf_typ_1']];
            $aufStatus1 = $row[$headerMap['auf_status_1']];
            $kdo_nr_1 = $row[$headerMap['kdo_nr_1']];
            $rech_datum_1 = $row[$headerMap['rech_datum_1']];
            
            // Clean up and convert fak_tot_1 to a float value
            $fakTot = (float)str_replace(" ", "", $row[$headerMap['fak_tot_1']]);
            
            // Ignore if FAK_TOT_1 is negative
            if ($fakTot < 0 || strtolower($status) === 'neutralisiert') {
                continue;
            }
            
            $item = [
                'referenz_1'   => $referenz,
                'type'         => $aufTyp1,
                'auf_status'   => $aufStatus1,
                'status'       => $status,
                'fak_tot_1'    => $fakTot,
                'abacus_id'     =>$kdo_nr_1,
                'date'     =>$rech_datum_1
            ];

            if (!isset($groupedData[$referenz])) {
                $groupedData[$referenz] = [];
            }
            $groupedData[$referenz][] = $item;
        }
        fclose($handle);

        // echo  "<pre>";
        // echo  "Grouped data before checking the condition:";
        // echo  "<br>";
        // print_r($groupedData);
        // echo  "<br>";

        $latestEntries = $this->getLatestByType($groupedData);

        // // Output the results
        // echo "<pre>";
        // echo "LatestEntries:";
        // print_r($latestEntries);
        // echo  "<br>";
        // echo "</pre>";
        
        
        foreach ($latestEntries as $referenz => $items) {
            $statusAbacus = "none";
            $revenueAbacus = "none";
            $advancedPayment = 0;
            $finalPayment = 0;

            $A = null;
            $T = null;




            foreach ($items as $entry) {
               
              if ($entry['type'] == 'A') {
                  $A = $entry;  // Grundauftrag entry
              } elseif ($entry['type'] == 'T') {
                  $T = $entry;  // Transaction entry
              }
            }




            if ($A && $T) {

                    if ($A['status'] == 'Grundauftrag' && $T['status'] == 'offen') {
                        // Status Abacus: advanced payment sent
                        $statusAbacus = 'advanced payment sent';
                        $revenueAbacus = $T['fak_tot_1'];
                    } elseif ($A['status'] == 'Grundauftrag' && $T['status'] == 'erledigt') {
                        // Status Abacus: advanced payment paid
                        $statusAbacus = 'advanced payment paid';
                        $revenueAbacus = $T['fak_tot_1'];
                    } elseif ($A['status'] == 'offen' && $T['status'] == 'erledigt') {
                        // Status Abacus: final payment sent
                        $statusAbacus = 'final payment sent';
                        $revenueAbacus = $T['fak_tot_1'] + $A['fak_tot_1'];
                    } elseif ($A['status'] == 'erledigt' && $T['status'] == 'erledigt') {
                        // Status Abacus: final payment paid
                        $statusAbacus = 'final payment paid';
                        $revenueAbacus = $T['fak_tot_1'] + $A['fak_tot_1'];
                    }
                
                
            }

            // Store the results for the referenz
            $results[$referenz] = [
                'site_id' => $referenz,
                'abacus_id' => $A ? $A['abacus_id'] : ($T ? $T['abacus_id'] : null),
                'status_abacus' => $statusAbacus,
                'revenue_abacus' => $revenueAbacus
            ];
        }
    //     echo "<br>";
    //    echo "<pre>";
    //    echo " Final results list : ";
    //    echo "<br>";
    //     print_r($results);die;

        $updateOccurred = false;  // Flag to track if updates happen

        foreach($results as $item){
            $result = $this->site->getsite('row', ['Site'], ['id' => $item['site_id'], 'page' => 'pvdsite']);
            if(!empty($result)){
                $data = [
                    'site_id' => $item['site_id'],
                    'abacus_id' => $item['abacus_id'],
                    'status_abacus' =>$item['status_abacus'],
                    'revenue_abacus' => $item['revenue_abacus'],
                ];
                $updateResult = $this->site->action($data);
                if ($updateResult) {
                    $updateOccurred = true; 
                }
            }
        }
      
        return $updateOccurred; 
    }

}


function getLatestByType($groupedData) {
    $latestEntries = [];
    foreach ($groupedData as $key => $entries) {
        $latestA = null;
        $latestT = null;
        foreach ($entries as $entry) {
            if ($entry['type'] == 'A') {
                if (!$latestA || strtotime($entry['date']) > strtotime($latestA['date'])) {
                    $latestA = $entry;
                }
            }

            if ($entry['type'] == 'T') {
                if (!$latestT || strtotime($entry['date']) > strtotime($latestT['date'])) {
                    $latestT = $entry;
                }
            }
        }

        if ($latestA && $latestT) {
            $latestEntries[$key] = [
                'latestA' => $latestA,
                'latestT' => $latestT
            ];
        }
    }

    return $latestEntries;
}


}