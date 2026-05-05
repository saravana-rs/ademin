<?php namespace App\Controllers;

use Google_Client;
use Google_Service_PeopleService;
use Google_Service_PeopleService_Person;
use Google_Service_PeopleService_Name;
use Google_Service_PeopleService_EmailAddress;
use Google_Service_PeopleService_PhoneNumber;
use Google_Service_PeopleService_Address;
use Google_Service_PeopleService_Organization;
use Google_Service_PeopleService_UserDefined;
use Google_Service_PeopleService_ContactGroupMembership;
use Google_Service_PeopleService_Membership;
use CodeIgniter\Controller;
use App\Models\ContactModel;

class Googlecontacts extends Controller
{    
    private $client;
    private $service;

    public function __construct()
    {       
        $this->contact  = new ContactModel();
        
        // Initialize Google Client
        $this->client = new Google_Client();
        $this->client->setAuthConfig('/home/itfhrmco/ademin.itfhrm.com/assets/google_api/client_secret_80.json');
        $this->client->addScope(Google_Service_PeopleService::CONTACTS);
        $this->client->setRedirectUri(base_url('googlecontacts/oauth2callback'));
        $this->service = new Google_Service_PeopleService($this->client);
    }

    public function addContact()
    {
        $db         = \config\Database::connect();
        $totalcount = $this->contact->get_contact_list('count', ['contact'], ['page' => 'contact', 'sync' => '0']);
        $results = $this->contact->get_contact_list('all', ['contact'], ['page' => 'contact', 'sync' => '0']);
        $contactDatas = [];
        // echo "<pre>";print_r($results);exit();
        if ($totalcount > 0) {
            foreach ($results as $result) {
                $contactDatas[] = [
                    'names' => [
                        'givenName' => $result['first_name'],
                        'familyName' => $result['surname']
                    ],
                    'emailAddresses' => [
                        'value' => $result['email']
                    ],
                    'phoneNumbers' => [
                        'value' => $result['telnumber'],
                        'type' => 'mobile'
                    ],
                    'addresses' => [
                        'streetAddress' => $result['street'],
                        'postalCode' => $result['zipcode'],
                        'city' => $result['location']
                    ],
                    'organizations' => [
                        'name' => $result['name'],
                    ],
                ];
            }

            $accessToken = $this->getAccessToken();
            $refreshToken = session()->get('refresh_token');

            if ($accessToken) {
                $this->client->setAccessToken($accessToken);

                if ($this->client->isAccessTokenExpired()) {
                    if ($refreshToken) {
                        // Set the refresh token before refreshing
                        $this->client->setRefreshToken($refreshToken);
                        $newToken = $this->client->fetchAccessTokenWithRefreshToken($refreshToken);

                        // Update the access token in the session
                        session()->set('access_token', $newToken['access_token']);
                    } else {
                        // Handle the case where the refresh token is not available
                        // e.g., redirect to OAuth consent screen
                        $authUrl = $this->client->createAuthUrl(['access_type' => 'offline']);
                        return redirect()->to($authUrl);
                    }
                }

                // Now call the createOrGetGroupId method
                $groupId = $this->createOrGetGroupId('Ademin');
            } else {
                $authUrl = $this->client->createAuthUrl();
                return redirect()->to($authUrl);
            }

            $this->client->setAccessToken($accessToken);
            $groupId = $this->createOrGetGroupId('Ademin');
            foreach ($contactDatas as $contactData) {
                $person = new Google_Service_PeopleService_Person();
               
                if (isset($contactData['names'])) {
                    $person->setNames([new Google_Service_PeopleService_Name([
                        'givenName' => $contactData['names']['givenName'],
                        'familyName' => $contactData['names']['familyName']
                    ])]);
                }

                if (isset($contactData['emailAddresses'])) {
                    $person->setEmailAddresses([new Google_Service_PeopleService_EmailAddress([
                        'value' => $contactData['emailAddresses']['value'],
                        'type' => 'home',
                    ])]);
                }

                if (isset($contactData['phoneNumbers'])) {
                    $person->setPhoneNumbers([new Google_Service_PeopleService_PhoneNumber([
                        'value' => $contactData['phoneNumbers']['value'],
                        'type' => $contactData['phoneNumbers']['type']
                    ])]);
                }

                if (isset($contactData['addresses'])) {
                    $person->setAddresses([new Google_Service_PeopleService_Address([
                        'streetAddress' => $contactData['addresses']['streetAddress'],
                        'postalCode'    => $contactData['addresses']['postalCode'],
                        'city'          => $contactData['addresses']['city'],
                        'formattedType' => 'work'
                    ])]);
                }

                if (isset($contactData['organizations'])) {
                    $person->setOrganizations([new Google_Service_PeopleService_Organization([
                        'name' => $contactData['organizations']['name'],
                        'type' => 'work'
                    ])]);
                }

                $person->setMemberships([
                    new Google_Service_PeopleService_Membership([
                        'contactGroupMembership' => [
                            'contactGroupResourceName' => $groupId,
                        ]
                    ])
                ]);

                // Add the new contact
                try {
                    $createdContact = $this->service->people->createContact($person);
                    echo 'Added Contact: ' . $createdContact->getResourceName() . '<br>';
                } catch (\Exception $e) {
                    echo 'Error: ' . $e->getMessage();
                }
            }
            $db->table('Contact')->update(['sync' => '1'],['sync' =>'0']);
            $message    = 'Contacts added successfully,Kindly check your Google Account via Smartphone';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contacts/view_contact');
        }else {
            $message    = 'No Latest contacts is available';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contacts/view_contact');
        }
    }

    private function createOrGetGroupId($groupName)
    {
        $groups = $this->service->contactGroups->listContactGroups();
        foreach ($groups->getContactGroups() as $group) {
            if ($group->getName() === $groupName) {
                return $group->getResourceName(); 
            }
        }
        $group = new Google_Service_PeopleService_ContactGroup();
        $group->setName($groupName);
        $createdGroup = $this->service->contactGroups->create($group);

        return $createdGroup->getResourceName(); 
    }

    public function oauth2callback()
    {
        $code = $this->request->getVar('code');
        if ($code) {
            $accessToken = $this->client->fetchAccessTokenWithAuthCode($code);
            $this->saveAccessToken($accessToken);
            return redirect()->to(base_url('googlecontacts/addContact'));
        } else {
            return redirect()->to(base_url());
        }
    }

    private function getAccessToken()
    {
        // Implement your token retrieval logic here
        return session()->get('access_token'); // or your token storage
    }

    private function saveAccessToken($token)
    {
        // Implement your token saving logic here
        session()->set('access_token', $token); // or your token storage
    }
}
