<?php

namespace App\Controllers\Common;
use App\Models\WebhookModel;

use App\Controllers\BaseController;
use App\Models\ContactModel;
use App\Models\SiteModel;
use Config\Custom;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;
use Config\JwtConfig;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\Key; // Make sure to add this line
use App\Models\StringModel;
use CodeIgniter\Services; // Import the Services class for HTTP Client




class Ajax extends BaseController
{


    protected $config;
    public function __construct()
    {

        $session = session();
        $webhookModel = new WebhookModel();
        $this->contact = new ContactModel();
        $this->string = new StringModel();
        $this->site = new SiteModel();
        helper('custom_helper');
        $this->config = config('Config\\Custom');


    }


    public function get_project_variants()
    {

        $apiReferenceId = $this->request->getPost('api_reference_id');

        if (empty($apiReferenceId)) {
            return $this->response->setJSON(['error' => 'API Reference ID is missing.']);
        }

        $eternityConfig = get_eternity_config();
        $baseUrl = $eternityConfig['baseUrl'];

        $urls = [

            'variants' => $baseUrl . 'projects/' . $apiReferenceId . '/variants/',
            'customer_info' => $baseUrl . 'project_update/' . $apiReferenceId . '/customer_object/',
            'project_settings' => $baseUrl . 'project_update/' . $apiReferenceId . '/project_settings/',
            'project_status' => $baseUrl . 'project_update/' . $apiReferenceId . '/status/',
            'building_info' => $baseUrl.'projects/' . $apiReferenceId . '/address/building/'
        

        ];
        // print_r($urls);exit();
        $session = session();
        $sitedetails = $session->get('sitedetails');
        $jwtToken = $sitedetails["token"];
        // echo $jwtToken;exit();
        $data = json_encode([
            'version' => '1.7'
        ]);
        $results = [];

        foreach ($urls as $key => $url) {
            $ch = curl_init($url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: JWT ' . $jwtToken,
                'Accept: application/json',
                'Content-Type: application/json;version=1.7'
            ]);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $results[$key] = ['error' => 'cURL Error: ' . curl_error($ch)];
            } else {
                $responseData = json_decode($response, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $results[$key] = ['error' => 'JSON decode error: ' . json_last_error_msg()];
                } else {
                    $results[$key] = $responseData;
                }
            }

            curl_close($ch);
        }


        // print_r($results);die;
        return $this->response->setJSON($results);





    }





    public function get_project_revenue()
    {
        $apiReferenceId = $this->request->getPost('api_reference_id');
        $project_variant_id = $this->request->getPost('project_variant_id');

        $session = session();
        $sitedetails = $session->get('sitedetails');
        $jwtToken = $sitedetails["token"];

        $eternityConfig = get_eternity_config();
        $baseUrl = $eternityConfig['baseUrl'];

        $url = $baseUrl . "project_update/$apiReferenceId/variants/$project_variant_id/financing/";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: JWT ' . $jwtToken,
            'Accept: application/json',
            'Content-Type: application/json;version=1.0'
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $results = ['error' => 'cURL Error: ' . curl_error($ch)];
        } else {
            $responseData = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $results = ['error' => 'JSON decode error: ' . json_last_error_msg()];
            } else {
                $results = $responseData;
            }
        }

        curl_close($ch);
        return $this->response->setJSON($results);

    }


    //  webhook 








    // public function webhook_listener()
    // {
    //     $webhookModel = new \App\Models\WebhookModel();
    //     $data = [];

    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //         $method="POST";
    //         $data = $_POST;
    //         // Log POST data
    //     } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    //         // Collect GET data
    //         $data = $_GET;
    //         // Log GET data

    //         $method="GET";



    //     }


    //     $headers = $this->request->getHeaders();

    //     $model = [
    //         'method' => $method,
    //         'data' => json_encode($data),
    //         'headers' => json_encode($headers),
    //         'received_at' => date('Y-m-d H:i:s'),
    //     ];

    //     $result = $webhookModel->action($model);



    //     if ($result) {
    //         return $this->response->setStatusCode(200)->setBody('stored successfully');
    //     } else {
    //         log_message('error', 'Failed to store data: ' . print_r($model, true)); // Log failure details
    //         return $this->response->setStatusCode(500)->setBody('Failed to store data');
    //     }
    // }






















    // public function webhook_listener()
    // {

    //     $data = $this->request->getJSON();
    //     if ($data) {
    //         // Log the received data
    //         log_message('info', 'Webhook received: ' . json_encode($data));

    //         // Process the data as needed
    //         // For example, update the project status in your database

    //         return $this->respond(['status' => 'success']);
    //     } else {
    //         return $this->fail('Invalid data received', 400);
    //     }

    // }



    // public function webhook_listener()
    // {
    //     $webhookModel = new WebhookModel();

    //     $request = \Config\Services::request();
    //     $method = $request->getMethod();
    //     $headers = $request->getServer();
    //     $payload = $request->getBody(); 


    //     if(empty($payload)){
    //         $payload = "No data in the payload; values are stored in the header of the GET method.";
    //     }



    //     $model = [
    //         'method' => $method,
    //         'data'     => $payload,
    //         'headers' => json_encode($headers),
    //         'received_at' => date('Y-m-d H:i:s'),
    //     ];

    //     try {
    //         $result = $webhookModel->action($model);
    //         return $this->response->setStatusCode(200)->setBody('Webhook received successfully');
    //     } catch (\Exception $e) {
    //         // Log error and return error response
    //         log_message('error', 'Webhook processing failed: ' . $e->getMessage());
    //         return $this->response->setStatusCode(500)->setBody('Internal Server Error');
    //     }
    // }





    // private function handle_customer_details($payload)
    // {

    //     if (!isset($payload['customer']) || !is_array($payload['customer']) || empty($payload['customer'])) {
    //         return $this->response->setStatusCode(400)->setBody('Customer details are missing or malformed');
    //     }

    //     $customer = $payload['customer'];
    //     $requiredFields = ['first_name', 'last_name', 'email_address'];
    //     foreach ($requiredFields as $field) {
    //         if (!isset($customer[$field]) || empty($customer[$field])) {
    //             return $this->response->setStatusCode(400)->setBody(ucfirst(str_replace('_', ' ', $field)) . ' is required');
    //         }
    //     }





    //     $firstName = $customer['first_name'];
    //     $lastName = $customer['last_name'];
    //     $email = filter_var($customer['email_address'], FILTER_SANITIZE_EMAIL);
    //     $phone = $customer['phone_number'] ?? '';
    //     $phoneMobile = $customer['phone_number_mobile'] ?? '';
    //     $phoneWork = $customer['phone_number_work'] ?? '';

    //     $address = $customer['address'] ?? [];
    //     $route = $address['route'] ?? '';
    //     $streetNumber = $address['street_number'] ?? '';
    //     $locality = $address['locality'] ?? '';
    //     $postalCode = $address['postal_code'] ?? '';
    //     $country = $address['country_short'] ?? '';
    //     $lat = filter_var($address['lat'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    //     $lon = filter_var($address['lon'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    //     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //         return $this->response->setStatusCode(400)->setBody('Invalid email address');
    //     }

    //     // storing details
    //     $data = [
    //         'first_name' => $firstName,
    //         'last_name' => $lastName,
    //         'email' => $email,
    //         'phone_number' => $phone,
    //         'phone_number_mobile' => $phoneMobile,
    //         'phone_number_work' => $phoneWork,
    //         'route' => $route,
    //         'street_number' => $streetNumber,
    //         'locality' => $locality,
    //         'postal_code' => $postalCode,
    //         'country' => $country,
    //         'lat' => $lat,
    //         'lon' => $lon,
    //     ];

    //     // // Insert data into database
    //     // if ($customerModel->insert($data)) {
    //     //     return $this->response->setStatusCode(200)->setBody('Customer details processed and stored successfully');
    //     // } else {
    //     //     return $this->response->setStatusCode(500)->setBody('Failed to store customer details');
    //     // }
    // }


    //  api3.geo.admin.ch getting details 
    public function location_api_geo()
    {

        $street = urlencode($this->request->getPost('street'));
        $street_number = urlencode($this->request->getPost('street_number'));
        $locality = urlencode($this->request->getPost('locality'));
        $postal_code = urlencode($this->request->getPost('postal_code'));

        $api_url = "https://api3.geo.admin.ch/rest/services/api/SearchServer?searchText={$street}+{$street_number}+{$postal_code}+{$locality}&origins=address,zipcode&type=locations";
        $response = file_get_contents($api_url);
        $data = json_decode($response, true);

        print_r($data);
        die;
        return $this->response->setJSON($result);
    }




    
    public function getting_coordinates()
    {
        $searchText = $this->request->getPost('searchText');
        if (empty($searchText)) {
            return $this->response->setJSON(['error' => 'Search text is required.']);
        }
        $encodedSearchText = urlencode(trim($searchText));
    // Build the GeoAdmin API URL
        $api_url = "https://api3.geo.admin.ch/rest/services/api/SearchServer?searchText={$encodedSearchText}&origins=address,zipcode&type=locations";
        try {
        // Make the API request
            $response = file_get_contents($api_url);
            // print_r($response);die;
        // Check if the request failed
            if ($response === false) {
                throw new Exception('Unable to fetch data from the GeoAdmin API');
            }
            $data = json_decode($response, true);
            return $this->response->setJSON($data);
        } catch (Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }




    


    

    public function getting_high_correction()
{
    // Retrieve latitude and longitude from the POST request
    $lat = $this->request->getPost('lat');
    $lon = $this->request->getPost('lon');

    // Construct the API URL
    $apiUrl = "https://external-crm.dlubal.com/loadzones/data.aspx?map=snow-sia-261&position={$lat},{$lon}&language=en&login=ca.hassler@hassler-energia.ch&hash=16e0ee180d73d6dd39904c329f3be37a5ff5f29f";

    try {
        // Fetch the API response
        $response = file_get_contents($apiUrl);

        if ($response === false) {
            throw new \Exception('Error fetching data from the API.');
        }

        // Parse the response to extract the Elevation
        $lines = explode("\n", $response); // Split response into lines
        if (count($lines) < 2) {
            throw new \Exception('Unexpected response format.');
        }

        // Get the second line (data row) and split it by commas
        $dataRow = $lines[1];
        $fields = str_getcsv($dataRow); // Parse the CSV row

        if (count($fields) < 5) {
            throw new \Exception('Elevation value not found in the response.');
        }

        $height_correction = $fields[1]; 
        $elevation = $fields[4]; 

        // Return the Elevation value
        return $this->response->setJSON([
            'success' => true,
            'height_correction' => $height_correction,
            'elevation'         => $elevation
        ]);

    } catch (\Exception $e) {
        // Handle exceptions and return an error response
        return $this->response->setJSON([
            'success' => false,
            'message' => $e->getMessage(),
        ]);
    }
}



    public function getting_lotnumber()
    {
    // Check if latitude and longitude are provided in the POST request
        $lat = $this->request->getPost('lat');
        $lon = $this->request->getPost('lon');

    // Validate latitude and longitude
        if (empty($lat) || empty($lon)) {
            return $this->response->setJSON(['error' => 'Latitude and Longitude are required.'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }

    // Construct the URL for the API request
        $url = 'https://api3.geo.admin.ch/rest/services/ech/MapServer/identify?layers=all:ch.kantone.cadastralwebmap-farbe&sr=4326&geometry=' . $lon . ',' . $lat . '&geometryFormat=geojson&geometryType=esriGeometryPoint&limit=2&tolerance=0&returnGeometry=true&lang=en';

    // Initialize cURL to send the request
        $ch = curl_init();

    // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the cURL request and get the response
        $response = curl_exec($ch);

    // Check for cURL errors
        if ($response === false) {
            return $this->response->setJSON(['error' => 'Failed to fetch data from the API.'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }

    // Decode the JSON response
        $data = json_decode($response, true);

    // Close the cURL session
        curl_close($ch);

    // print_r($data);die;
        
        if (isset($data['results']) && count($data['results']) > 0) {
        // Assuming the lot number is in the properties array of the first result
            $lotNumber = $data['results'][0]['properties']['number'] ?? null;

            if ($lotNumber) {
            // Return the lot number
                return $this->response->setJSON(['lot_number' => $lotNumber]);
            } else {
                return $this->response->setJSON(['error' => 'Lot number not found.']);
            }
        } else {
            return $this->response->setJSON(['error' => 'No results found for the given coordinates.']);
        }

    }




    public function getCoordinates()
    {
        // Validate incoming request
        if ($this->request->getMethod() === 'post') {
            $searchText = $this->request->getPost('searchText');
            $origins = $this->request->getPost('origins');
            $type = $this->request->getPost('type');

            // Ensure required data is present
            if (empty($searchText) || empty($origins) || empty($type)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid input. Please provide all required fields.'
                ])->setStatusCode(400);
            }

            // Call Geo Admin API
            $geoAdminApiUrl = 'https://api3.geo.admin.ch/rest/services/api/SearchServer';
            $client = \Config\Services::curlrequest();

            try {
                $response = $client->get($geoAdminApiUrl, [
                    'query' => [
                        'searchText' => $searchText,
                        'origins' => $origins,
                        'type' => $type,
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                ]);

                $responseBody = json_decode($response->getBody(), true);


                // print_r($responseBody);die;
                // Check for success in API response
                if (isset($responseBody)) {
                    return $this->response->setJSON([
                        'status' => 'success',
                        'data' => $responseBody
                    ]);
                } else {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'No data returned from Geo Admin API.'
                    ])->setStatusCode(500);
                }
            } catch (\Exception $e) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Error contacting Geo Admin API: ' . $e->getMessage()
                ])->setStatusCode(500);
            }
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid request method.'
        ])->setStatusCode(405);


        


    }





    public function project_status()
    {

        $session = session();
        $sitedetails = $session->get('sitedetails');

        // JWT token hardcoded here - consider storing it securely and updating before expiration
        $jwtToken = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ0b2tlbl90eXBlIjoiYWNjZXNzIiwiZXhwIjoxNzI5Nzg2NjIzLCJqdGkiOiI2MDFmYjNiYTkxNDE0M2IwYWY1ODYxZGM4MDQ1NmQ0YSIsInVzZXJfaWQiOjY0ODgsInVzZXJuYW1lIjoiaGFzc2xlcl9leHRfYXBpX3VzZXIiLCJyZWZlcnJlcl9pZCI6Imhhc3NsZXIifQ.Z8O1L4cp3d7hdoyT9vxc9Op_kclUgunaEn_w8RhFJFY";

        // Get the eternity config and API reference
        $eternityConfig = get_eternity_config();
        $baseUrl = $eternityConfig['baseUrl'];
        $apiReferenceId = "0dd96482-d63b-401f-9f0b-2a188ba9b33e";

        // API endpoint URL
        $url = $baseUrl . "project_update/$apiReferenceId/status/";

        // Data to be sent in the PUT request (JSON raw data)
        $data = json_encode([
            'status' => 'quote_sent'
        ]);

        // Initialize cURL session
        $ch = curl_init($url);

        // Set cURL options for PUT request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT"); // Set PUT request
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: JWT ' . $jwtToken,
            'Accept: application/json',
            'Content-Type: application/json;version=1.0'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data); // Set raw JSON payload

        // Execute cURL request
        $response = curl_exec($ch);

        // Initialize results
        $results = [];

        // Check for cURL errors
        if (curl_errno($ch)) {
            $results = ['error' => 'cURL Error: ' . curl_error($ch)];
        } else {
            // Decode JSON response
            $responseData = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $results = ['error' => 'JSON decode error: ' . json_last_error_msg()];
            } else {
                $results = $responseData;
            }
        }

        // Close the cURL session
        curl_close($ch);

        // Return the results
        return $results;
    }



    // Webhook  

    private $jwtSecret = 'ademin_superset_7G94';

    public function webhook_listener()
    {
        if ($this->request->getMethod() === 'get') {
            return $this->jsonResponse(['status' => 'success', 'message' => 'Webhook listener is active and ready to receive POST requests.'], 200);
        }
        // Validate JWT
        $token = $this->request->getHeaderLine('Authorization');
        if (!$token || !$this->validateToken($token)) {
            return $this->jsonResponse(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $payload = $this->request->getJSON();
        $this->handleStatusChange($payload);
        return $this->jsonResponse(['status' => 'success'], 200);
    }


    private function validateToken($token)
    {
        // Define your static token here
        $staticToken = 'ZGZgJgPM?9gSJQcio/YDVbvNfesrdaz681-qT8IaSa8BEd-o9PcO?fQzCeu7IkXW';

        // Strip "Bearer " from the token if present and compare it to the static token
        $token = str_replace('Bearer ', '', $token);

        if ($token === $staticToken) {
            return true; // Token is valid
        }

        log_message('error', 'Invalid token');
        return false; // Token is invalid
    }



    private function handleStatusChange($payload)
{
    // Get the API reference ID and coordinates
    $api_reference_id = $payload->api_reference_id;
    $lat = $payload->building->address->lat;
    $lon = $payload->building->address->lon;

    // Log the input payload for debugging
    $this->logToFile('Received payload: ' . json_encode($payload), 'debug_payload_received');

    // Fetch the site data from the database
    $result = $this->site->getsite(
        'all',
        ['Site'],
        ['api_reference_key' => $api_reference_id],
        ['page' => 'pvdsite']
    );

    // Log the result of the getsite API call for debugging
    $this->logToFile('Getsite result: ' . json_encode($result), 'debug_getsite_result');

    if (!empty($result)) {
        foreach ($result as $item) {
            $data = [
                'site_id' => $item['site_id'],
                'latitude' => $lat,
                'longitude' => $lon,
            ];

            // Log the data that is about to be updated
            $this->logToFile('Updating site: ' . json_encode($data), 'debug_site_update');

            // Update the site coordinates
            $updateResult = $this->site->action($data);

            // Log the result of the update action
            if ($updateResult) {
                $this->logToFile("Site ID {$item['site_id']} updated successfully with new coordinates.", "webhook_thought_db_update");
            } else {
                $this->logToFile("Error: Failed to update Site ID {$item['site_id']} with new coordinates", "Error_log_webhook_process_in_db");
            }
        }
    } else {
        $this->logToFile("Error: Failed to find site for api_reference_id ID {$api_reference_id} with new coordinates", "api_reference_id_not_db");
    }

    // Log status change
    $this->logToFile('Status changed: ' . json_encode($payload), 'status_change');
}

    



    private function handleProjectCreation($payload)
    {
        $this->logToFile('Project created: ' . json_encode($payload), 'project_creation');
    }

   

    private function handleUserChange($payload)
    {
        $this->logToFile('User changed: ' . json_encode($payload), 'user_change');
    }

    private function handleDocumentCreation($payload)
    {
        $this->logToFile('Document created: ' . json_encode($payload), 'document_creation');
    }

    private function handleDocumentSigned($payload)
    {
        $this->logToFile('Document signed: ' . json_encode($payload), 'document_signed');
    }


    private function jsonResponse($data, $statusCode)
    {
        $this->response->setHeader('Content-Type', 'application/json');
        $this->response->setStatusCode($statusCode);
        return json_encode($data);
    }



    private function logToFile($message, $baseFileName)
    {
        // Get the current date in the format YYYY-MM-DD
        $date = date('Y-m-d');

        // Create a log file name based on the base name and the current date
        $fileName = $baseFileName . '_' . $date . '.log';
        $filePath = WRITEPATH . 'logs/' . $fileName; // Logs folder path
        $logMessage = date('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL; // Format message

        // Append to the log file
        file_put_contents($filePath, $logMessage, FILE_APPEND);
    }




    public function get_contactdetails()
    {
        // Get contact ID from POST data
        $contact_id = $this->request->getPost('id');

        if ($contact_id) {

            $contact = $this->contact->get_contact_list('row', ['contact'], ['id' => $contact_id, 'page' => 'contact']);
            // Check if the contact exists
            if ($contact) {
                return $this->response->setJSON(['contact' => $contact]);
            } else {
                return $this->response->setJSON(['error' => 'Contact not found'], 404);
            }
        } else {
            return $this->response->setJSON(['error' => 'Invalid request, contact ID missing'], 400);
        }
    }



    public function generateToken()
    {


        if ($this->request->getMethod() === 'GET') {
            return $this->jsonResponse(['status' => 'Invalid', 'message' => 'Invalid method for POST requests to generate a token..'], 200);
        }

        // Ensure the request is POST
        if ($this->request->getMethod() !== 'POST') {
            return $this->jsonResponse(['error' => 'Invalid request method'], 405);
        }

        // Get the input data (username and password from request)
        $postData = $this->request->getPost(); // Retrieves form-data input

        // Validate the username and password from request
        if (empty($postData['username']) || empty($postData['password'])) {
            return $this->jsonResponse(['error' => 'Username and password are required'], 400);
        }

        $username = $postData['username'];
        $password = $postData['password'];

        // Get username and password from config
        $usernameFromConfig = $this->config->generatingtoken['username'];
        $passwordFromConfig = $this->config->generatingtoken['password'];

        // Check if the username and password match the config values
        if ($username !== $usernameFromConfig || $password !== $passwordFromConfig) {
            return $this->jsonResponse(['error' => 'Invalid username or password'], 401);
        }


        $payload = [
            'iat' => time(),
            // 'exp' => time() + 3600, 
            'data' => [
                'username' => $username
            ]
        ];

        $secretKey = "ademin_superset_7G94";
        $token = JWT::encode($payload, $secretKey, 'HS256');

        return $this->jsonResponse([
            'status' => 'success',
            'token' => $token
        ], 200);

    }


    
// change's


    public function pvsite_coordinates()
{
    helper('form');
    $post = $this->request->getPost();

      $elevation  =  $post['elevation'];
      $azimut    =  $post['azimut'];
    
    // Fetch latitude and longitude based on site ID
    $result = $this->site->getsite('row', ['Site'], ['id' => $post['id'], 'page' => 'pvdsite']);
    $latitude = trim($result['latitude'] ?? null);
    $longitude = trim($result['longitude'] ?? null);

    if (!empty($latitude) && !empty($longitude)) {

        
        if(!empty($post['azimut'])  && !empty($post['elevation'])){

 // Construct the URL for the PVGIS API
 $url = "https://re.jrc.ec.europa.eu/api/PVcalc?lat={$latitude}&lon={$longitude}&peakpower=1&loss=14&raddatabase=PVGIS-ERA5&mountingplace=building&angle={$elevation}&aspect={$azimut}&outputformat=json";

 // Initialize cURL session
 $ch = curl_init();
 curl_setopt($ch, CURLOPT_URL, $url);
 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
 curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);

 // Execute cURL request
 $response = curl_exec($ch);

 // Check for errors in cURL
 if (curl_errno($ch)) {
     echo json_encode([
         'status' => 'fail',
         'message' => 'cURL Error: ' . curl_error($ch),
     ]);
     curl_close($ch);
     exit;
 }

 // Close cURL session
 curl_close($ch);

 // Decode the JSON response
 $data = json_decode($response, true);

 if (isset($data['outputs'])) {
     // Extract relevant data
     $elevation = $data['inputs']['location']['elevation'] ?? 'Data not available';
     $azimuth = $data['inputs']['mounting_system']['fixed']['azimuth']['value'] ?? 'Data not available';
     $yield = $data['outputs']['totals']['fixed']['E_y'] ?? 'Data not available';

     // Return success response
     echo json_encode([
         'status' => 'success',
         'data' => [
             'elevation' => $elevation,
             'azimuth' => $azimuth,
             'yield' => $yield,
         ],
     ]);
 } else {
     // Handle case where outputs are not set
     echo json_encode([
         'status' => 'fail',
         'message' => 'No data received from the PVGIS API.',
     ]);
 }


        }else{
            echo json_encode([
                'status' => 'fail',
                'message' => 'azimut or elevation not available entry on form.',
            ]);

        }
       
    } else {
        // Handle missing latitude or longitude
        echo json_encode([
            'status' => 'fail',
            'message' => 'Latitude or longitude not available for the selected site.',
        ]);
    }

    exit;
}





    public function site_linked_string()
    {

        helper('form');
        $post    = $this->request->getPost();
        $results = $this->string->get_string_list('all', ['string'], ['status' => '1','site_linked' => $post['site_id'],'inverter_id' => $post['inverter_id'],'string_in_inverter' => '1','string_ids'=>$post['string_id']]);        
        $string=[];
        foreach ($results as $result) {
            $string[$result['string_id']] = $result['stsummary'];
        }
        
        $string_drop = form_dropdown('string[]', $string, '', [
            'id' => 'string',
            'class' => 'string chosen-select',
            'multiple' => 'multiple'
        ]);
        
        $data['string_drop'] = $string_drop;
        echo json_encode($data);
    }

    public function site_startup_date()
    {
        $site_id = $this->request->getPost('site_id');
        $results = $this->site->getsite('row', ['Site'], ['status' => '1', 'site_id' => $site_id]);
        $timestamp = strtotime($results['site_startup_date']); 
        $Date = date('d-m-Y', $timestamp);
        echo json_encode(["warranty_start" => $Date]);
    }


}