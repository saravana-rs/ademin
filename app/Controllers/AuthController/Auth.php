<?php

namespace App\Controllers\AuthController;

use App\Models\Common\Users;
use CodeIgniter\Controller;

class Auth extends Controller
{


    public function __construct()
    {
        helper('custom_helper');
        $this->Users = new Users();
    }

    public function loginForm()
    {

        return view('auth/login');
    }

    public function login()
    {
        $session = session();
    
        $username = $this->request->getPost('user_name');
        $password = $this->request->getPost('password');
    
        $userdate = $this->Users->getUsers('row', ['users'], ['username' => $username, 'password' => md5($password)]);
    
        if (!empty($userdate)) {
            if ($userdate['status'] != "0" && $userdate['contact_type'] == "2") {
                $requestData['logged_in'] = date("Y-m-d H:i:s");
                $requestData['user_id'] = $userdate['user_id'];
    
                $token = $this->token_generate();
    // print_r($token);die;
                $data = $this->Users->action($requestData);
                $session->set('sitedetails', [
                    'user_id' => $userdate['user_id'],
                    'ip_address' => $_SERVER['REMOTE_ADDR'],
                    "user_agent" => $_SERVER['HTTP_USER_AGENT'],
                    "adminId" => $userdate['user_id'],
                    "token" => $token,
                    'adminName' => $userdate['username'],
                    "language" => $userdate['language'],
                    'logged_in' => true
                ]);
    
                return redirect()->to('/dashboard');
            } else {
                if (isset($userdate['status']) && $userdate['status'] == "0") {
                    return redirect()->to('/')->with('error', 'Your account has been suspended');
                } elseif (isset($userdate['contact_type']) && $userdate['contact_type'] != "2") {
                    return redirect()->to('/')->with('error', 'Only "Staff" and "Admin" can access');
                }
            }
        } else {
            return redirect()->to('/')->with('error', 'Invalid username or password');
        }
    }
    

    public function logout()
    {

        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }



    // public function token_generate()
    // {
    //     $eternityConfig = get_eternity_config();
    //     $baseUrl = $eternityConfig['baseUrl'];
    //     $username = $eternityConfig['username'];
    //     $password = $eternityConfig['password'];
    
    
    //     $authUrl = $baseUrl . 'auth/login/'; 
    //     // https://instance-2.eturnity.io/ext_api/auth/login/
    //     // print_r($authUrl);die;
       
    //     // Initialize cURL
    //     $ch = curl_init($authUrl);
    
    //     // Prepare the request payload
    //     $payload = json_encode([
    //         'username' => $username,
    //         'password' => $password
    //     ]);
    
    //     // Set cURL options
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //         'Content-Type: application/json',
    //         'User-Agent: PostmanRuntime/7.28.4',
    //         'Content-Length: ' . strlen($payload)
    //     ]);


    //     curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //         'Content-Type: application/json',
    //         'Accept: application/json'
    //     ]);
        

    // //     curl_setopt($ch, CURLOPT_TIMEOUT, 30); 
    // //    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
    //     // Send the request
    //     try {
    //         $response = curl_exec($ch);
    
    //         // Check for cURL errors
    //         if (curl_errno($ch)) {
    //             throw new \Exception('cURL Error: ' . curl_error($ch));
    //         }
    
    //         // Check for a successful response
    //         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //         if ($httpCode === 200) {
    //             $data = json_decode($response, true);
    
    //             // Extract the token
    //             if (isset($data['token'])) {
    //                 $token = $data['token'];
    //                 return $token;
    //             } else {
    //                 throw new \Exception('Token not found in response');
    //             }
    //         } else {
    //             throw new \Exception('Failed to get token. Status code: ' . $httpCode);
    //         }
    //     } catch (\Exception $e) {
    //         // Handle errors
    //         echo 'Error: ' . $e->getMessage();
    //         return null;
    //     } finally {
    //         // Close cURL resource
    //         curl_close($ch);
    //     }
    // }









    public function token_generate()
    {
        $eternityConfig = get_eternity_config();
        $baseUrl = $eternityConfig['baseUrl'];
        $username = $eternityConfig['username'];
        $password = $eternityConfig['password'];
    
        $authUrl = $baseUrl . 'auth/login/';
        $ch = curl_init($authUrl);
    
        $payload = json_encode([
            'username' => $username,
            'password' => $password
        ]);
    
        $headers = [
            'Content-Type: application/json',
            'User-Agent: PostmanRuntime/7.28.4',
            'Content-Length: ' . strlen($payload),
            'Accept: application/json'
        ];
    
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
        // Increase timeout settings
        curl_setopt($ch, CURLOPT_TIMEOUT, 60); // Total request timeout
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20); // Connection timeout
    
        try {
            $response = curl_exec($ch);
    
            if (curl_errno($ch)) {
                throw new \Exception('cURL Error: ' . curl_error($ch));
            }
    
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($httpCode === 200) {
                $data = json_decode($response, true);
    
                if (isset($data['token'])) {
                    return $data['token'];
                } else {
                    throw new \Exception('Token not found in response');
                }
            } else {
                throw new \Exception('Failed to get token. Status code: ' . $httpCode);
            }
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return null;
        } finally {
            curl_close($ch);
        }
    }
    
    
    

}
