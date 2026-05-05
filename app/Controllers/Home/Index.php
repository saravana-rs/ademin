<?php

namespace App\Controllers\Home;

use App\Controllers\BaseController;

class Index extends BaseController
{

    public function __construct()
    {       
        $session    = session();
        $language   = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
    }
  public function index()
  {
    return view('dashboard'); 
  }
     public function web_hooks($id = null) {
        // Verify JWT authentication
        $auth_header = $this->input->get_request_header('Authorization');
        if (!$this->verify_jwt($auth_header)) {
            // Respond with unauthorized status
            $this->output
                 ->set_content_type('application/json')
                 ->set_status_header(401)
                 ->set_output(json_encode(['message' => 'Unauthorized']));
            return;
        }

        // Get the HTTP method
        $method = $this->input->method();

        switch ($method) {
            case 'get':
                $this->get_web_hook($id);
                break;
            case 'put':
                $this->put_web_hook($id);
                break;
            case 'delete':
                $this->delete_web_hook($id);
                break;
            case 'post':
                $this->post_web_hook();
                break;
            default:
                // Respond with method not allowed
                $this->output
                     ->set_content_type('application/json')
                     ->set_status_header(405)
                     ->set_output(json_encode(['message' => 'Method Not Allowed']));
        }
    }

    private function verify_jwt($auth_header) {
        if ($auth_header && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $jwt_token = $matches[1];
            try {
                // Replace 'your_jwt_secret_key' with your actual secret key
                $decoded = $this->jwt->decode($jwt_token, 'your_jwt_secret_key', ['HS256']);
                return true;
            } catch (Exception $e) {
                return false;
            }
        }
        return false;
    }

    private function get_web_hook($id) {
        // Implement GET logic here
        // Respond with webhook details for the given id
    }

    private function put_web_hook($id) {
        // Implement PUT logic here
        // Update webhook for the given id with received data
    }

    private function delete_web_hook($id) {
        // Implement DELETE logic here
        // Delete the webhook for the given id
    }

    private function post_web_hook() {
        // Implement POST logic here
        // Create a new webhook with received data
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if ($data && isset($data['events'], $data['target'], $data['versions'])) {
            // Perform necessary actions to create a new webhook
            // Example: Save the webhook data to the database

            // Respond with success message
            $this->output
                 ->set_content_type('application/json')
                 ->set_status_header(201)
                 ->set_output(json_encode(['message' => 'Webhook created successfully']));
        } else {
            // Respond with error message
            $this->output
                 ->set_content_type('application/json')
                 ->set_status_header(400)
                 ->set_output(json_encode(['message' => 'Invalid data']));
        }
    }



}