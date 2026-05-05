<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function index()
    {
        // Load your login view here if needed
        return view('authentication/login/index');
    }

    public function login()
    {
        // Handle form submission and validation
        $validation = \Config\Services::validation();
        $validation->setRule('user_name', 'Username', 'required');
        $validation->setRule('password', 'Password', 'required');

        if (!$validation->withRequest($this->request)->run()) {
            // Validation failed
            return redirect()->to('/')->with('error', $validation->getErrors());
        } else {
            // Validation passed, process login (authenticate user, etc.)
            // Example: Check credentials and set session
            $username = $this->request->getPost('user_name');
            $password = $this->request->getPost('password');

            // Example authentication (replace with your logic)
            if ($username === 'admin' && $password === 'admin123') {
                // Set session or redirect to dashboard
                return redirect()->to('/dashboard');
            } else {
                // Invalid credentials
                return redirect()->to('/')->with('error', 'Invalid username or password');
            }
        }
    }




    public function dashboard()
    {
        $data['module_name'] = 'items';
        $data['ITEMS'] = 'Items';
       return  view('dashboard',$data);
    }


}



