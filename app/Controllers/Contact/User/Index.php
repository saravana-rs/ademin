<?php

namespace App\Controllers\Contact\User;
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\ContactModel;
use Config\Custom; 

class Index extends Controller
{
    public function __construct()
    {       
        $session        = session();
        $language       = \Config\Services::language();
        $sessionData    = $session->get('sitedetails');
        $site_lang      = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
        $this->config   = new Custom();
        $this->user 	= new UserModel();
        $this->contact  = new ContactModel();
    }

	public function index(){
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
		return view('contact/user/index',$data);
    }

    public function DTuser()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->user->get_user_list('count',['user'],['page' => 'user']+$post);
        $results        = $this->user->get_user_list('all',['user'],['page' => 'user']+$post);
        // print_r($results);exit();
        $totalrecords   = [];
        foreach ($results as $result) {
            // $password   = "sweetalert('".base_url()."contact/user/password','".$result['user_id']."')";
            // $status     = "sweetalert('".base_url()."contact/user/status','".$result['user_id']."')";

            // $option = '<a onclick="'.$password.'" href="'.base_url().'contact/user/password/'.$result['user_id'].'">Change Password</a> | <a onclick="'.$status.'" href="'.base_url().'contact/user/status/'.$result['user_id'].'">Change Status</a> ';
            $password   = "sweetalert('".base_url()."contact/user/password','".$result['user_id']."')";
            $status     = "sweetalert('".base_url()."contact/user/status','".$result['user_id']."')";
            $passwordUrl = base_url() . "contact/user/password/" . $result['user_id'];
            $statusUrl = base_url() . "contact/user/status/" . $result['user_id'];

            $option = '<a onclick="confirmAction(\'' . $passwordUrl . '\')" href="javascript:void(0)">'.lang('messages.ChangePassword').'</a> | <a  onclick="confirmAction(\'' . $statusUrl . '\')" href="javascript:void(0)">'.lang('messages.ChangeStatus').'</a> ';
            // $alert_function = "sweetalert('".base_url()."contact/delete','".$result['contact_id']."')";
            $totalrecords[] = [
                                'options'    		=> $option,
                                'user_id' 	 		=> $result['user_id'],
                                'user_name'  		=> ucfirst($result['username']),
                                'last_login_date'	=> $result['logged_in'],
                                'status'   			=> $this->config->status[$result['status']],
                            ];
        }
        // print_r($totalrecords);exit();
        $json = array(
            "draw"            => intval($post['draw']),      
            "recordsTotal"    => intval($totalcount),  
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecords
        );      
        echo json_encode($json);

    }

    public function action($id='')
    {
        helper('form');
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if($id != '')
        {
            // $result = $this->contact->get_contact_list('row', ['contact'], ['id' => $id,'page' => 'contact']);
            
            if($result){
                $data['id']     = $result['user_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'contact/view_user'); 
            }
            $data['page']       = 'Edit';
        }else
        {
            $user_count      	= $this->user->get_userid('count','');
            $user_result     	= $this->user->get_userid('row','');
            // print_r($user_result);exit();
            if ($user_count > 0) {
                $data['id']     = $user_result['user_id'] + 1;
            }else{
                $data['id']     = 1;
            }
            $data['page']       = 'Add';
            $data['page_type']  = '1';
        }
        if ($this->request->getMethod()=='POST')
        {
            $post       = $this->request->getPost();
            $password   = $post['password'];
            $psw        = md5($password);
            // print_r($post);exit();
            $data       = [
                            'id'        => $post['user_id'],
                            'staff_name'=> $post['staff_name'],
                            'username'  => $post['u_name'],
                            'password'  => $psw,
                            'status'    => $post['status'],
                            'language'  => 1
                        ];
            $result     = $this->user->action($data);
            $message    = 'user';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contact/view_user');
        }
        $staff_list 	 	   	= $this->contact->get_contact_list('all',['contact'],['type' => '2']);
        $status                 = $this->config->status;
        $contact_staff 			= [];
        foreach ($staff_list as $record) {
        	$contact_staff[$record['contact_id']] = $record['name'];
        }
        // print_r($contact_staff);exit();
        $data['status']         = [' ' => 'Please Select'] + $status;
        $data['staff_list']    	= [' ' => 'Select Staff'] + $contact_staff;
        $data['site_lang']      = $site_lang;

        // $data['result']   = $result;
        return view('contact/user/action',$data);
    }

    public function password($id = '')
    {
        helper('form');
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($id != '') {
            $result = $this->user->get_user_list('row',['user'],['id' => $id]);
            if (!empty($result)) {
                $data['id']     = $result['user_id'];
                $data['name']   = $result['username'];
                $data['page_type'] = '2';         
            }else {
                return redirect()->to(base_url().'contact/view_user');
            }
        }
        if ($this->request->getMethod()=='POST')
        {
            $post       = $this->request->getPost();
            $password   = $post['password'];
            $psw        = md5($password);
            // print_r($post);exit();
            $data       = [
                            'id'        => $post['user_id'],
                            'password'  => $psw
                        ];
            $result     = $this->user->action($data);
            $message    = 'password';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contact/view_user');
        }
        $data['site_lang']      = $site_lang;
        return view('contact/user/action',$data);
    }

    public function status($id = '')
    {
        helper('form');
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if ($id != '') {
            $result = $this->user->get_user_list('row',['user'],['id' => $id]);
            if (!empty($result)) {
                $data['id']         = $result['user_id'];
                $data['name']       = $result['username'];
                $data['status_val'] = $result['status'];
                $data['page_type']  = '3';         
            }else {
                return redirect()->to(base_url().'contact/view_user');
            }
        }
        if ($this->request->getMethod()=='POST')
        {
            $post       = $this->request->getPost();
            $data       = [
                            'id'        => $post['user_id'],
                            'status'    => $post['status']
                        ];
            $result     = $this->user->action($data);
            $message    = 'status';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contact/view_user');
        }
        $status                 = $this->config->status;
        $data['status']         = [' ' => 'Please Select'] + $status;
        $data['site_lang']      = $site_lang;
        return view('contact/user/action',$data);
    }

}