<?php

namespace App\Controllers\Settings;
use CodeIgniter\Controller;
use App\Models\SettingsModel;
use App\Models\UserModel;

class Index extends Controller
{
	public function __construct()
    {       
        $session        = session();
        $language       = \Config\Services::language();
        $sessionData    = $session->get('sitedetails');
        $site_lang      = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
    	$this->settings = new SettingsModel();
    	$this->user 	= new UserModel();
    }

    public function index()
    {   
    	helper('form');
        $session = session();
        $sessionData = $session->get('sitedetails');
        $admin_id 	= $sessionData['user_id'];
        if ($this->request->getMethod()=='POST')
        {
            $post   	= $this->request->getPost();
            $post['id'] = $admin_id;
            $result 	= $this->user->action($post);
            $sessionData['language'] = $post['language'];
            $session->set('sitedetails', $sessionData);

            return $this->response->setJSON($sessionData['language']);
        }
        $lang 		= $this->settings->get_lang_list('all');
        $userdetail = $this->user->get_user_list('row',['user'],['id' => $admin_id]);
        $language 	= [];
        foreach ($lang as $data) {
        	$language[$data['lang_id']] = $data['name'];
        }
        $data['sub_tables'] = [
                                'ContacttypeMenu'   => 'contacttype',
                                'spdtypeMenu'       => 'spdtype'
                            ];

        $data['language'] 	= $language;
        $data['admin_lang'] = $userdetail['language'];
    	return view('settings/index',$data);
    }
}