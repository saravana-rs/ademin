<?php

namespace App\Controllers\Webhook;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

class Index extends BaseController
{
    use ResponseTrait;

    public function receive()
    {
        // Get the request payload
        $requestPayload = $this->request->getBody();
        $payload = json_decode($requestPayload, true);

        // Process the payload
        if (isset($payload['event'])) {
            switch ($payload['event']) {
                case 'project.project_creation':
                    $this->handleProjectCreation();
                    break;
                // Add more cases as needed
                default:
                    return $this->response->setStatusCode(400)->setBody('Event type not supported');
            }
        }

        return $this->response->setStatusCode(200)->setBody('Webhook received');
    }

    private function handleProjectCreation($payload)
    {
        
        

        $data['project_variant_id']="632314";
        $data['project_variant_id']="5e61f6a6-35c7-4e60-8edf-158455c6e1d7";
        print_r($payload);die;
       



    }
}
