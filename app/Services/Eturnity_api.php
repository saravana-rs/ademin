<?php

namespace App\Services;

use CodeIgniter\Config\Services;
use Config\Eturnity; // Ensure correct namespace for the configuration
use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\ResponseInterface;

class Eturnity_api
{
    protected $baseUrl;
    protected $username;
    protected $password;
    protected $token;
    protected $client;

    public function __construct()
    {
        // Load configuration
        $config = new Eturnity();

        $this->baseUrl = "https://instance-2.eturnity.io/ext_api/"
        $this->username = "hassler_ext_api_user";
        $this->password = "password";

        $this->client = Services::curlrequest([
            'baseURI' => $this->baseUrl,
            'timeout' => 30,
        ]);

        // Optionally refresh token if needed
        $this->refreshToken();
    }

    

    public function getToken()
    {
        return $this->token;
    }

    public function request($method, $endpoint, $params = [])
    {
        // Refresh token if expired or not available
        if (!$this->token) {
            $this->refreshToken();
        }

        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/'); // Ensure no double slashes
            error_log("Making request to URL: " . $url);

            $response = $this->client->request($method, $url, [
                'headers' => [
                    'Authorization' => 'JWT ' . $this->token,
                ],
                'json' => $params,
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            error_log('Request failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
