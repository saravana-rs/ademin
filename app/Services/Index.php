<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\ResponseInterface;

class Edututy_API
{
    protected $baseUrl;
    protected $token;
    protected $tokenExpiry;
    protected $client;

    public function __construct()
    {
        $this->baseUrl = getenv('Edutity_base_url');
        $this->client = \Config\Services::curlrequest();
        $this->refreshToken();
    }

    protected function refreshToken()
    {
        try {
            $response = $this->client->post($this->baseUrl . 'auth/login/', [
                'headers' => [
                    'username' => getenv('Edutity_username'),
                    'password' => getenv('Edutity_password'),
                ]
            ]);

            $data = json_decode($response->getBody(), true);

            if (isset($data['token'])) {
                $this->token = $data['token']; // Store token in the property
                // Optionally set token expiry if the API provides it
                // $this->tokenExpiry = $data['expiry'] ?? null;
            } else {
                throw new \Exception('Invalid response format');
            }
        } catch (\Exception $e) {
            error_log('Token refresh failed: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function isTokenExpired()
    {
        // Implement token expiry check logic here if necessary
        // For now, just return false as a placeholder
        return false;
    }

    public function request($method, $endpoint, $params = [])
    {
        // Refresh token if expired or not available
        if ($this->isTokenExpired() || !$this->token) {
            $this->refreshToken();
        }

        try {
            $response = $this->client->request($method, $this->baseUrl . $endpoint, [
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
