<?php

namespace App\Controllers\Various\Contacttype;

use CodeIgniter\Controller;
use App\Models\ContacttypeModel;
use Config\Custom; 

class Index extends Controller
{
	public function __construct()
	{
		$session    	= session();
        $language   	= \Config\Services::language();
        $sessionData 	= $session->get('sitedetails');
        $site_lang   	= (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
		$this->contact_type = new ContacttypeModel();
		$this->config   = new Custom();
	}

	public function index()
	{
		$session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
		return view('various/contacttype/index',$data);
	}

	public function DTcontact_type()
	{
		$post       = $this->request->getPost();
        
        $count      = $this->contact_type->get_contact_type_list('count', ['contact_type'],['page' => 'contact_type']+$post);
        $results    = $this->contact_type->get_contact_type_list('all', ['contact_type'],['page' => 'contact_type']+$post);
        $totalrecords  = [];
        foreach ($results as $result) {
        	$status = $this->config->status[$result['status']];
        	$totalrecords[] = [
        						'contact_id'=> $result['contacttype_id'],
        						'name' 		=> ucfirst($result['name']),
        						'status' 	=> lang('messages.'.$status),
        						'options'   => '<a href="'.base_url().'various/contact_type/action/'.$result['contacttype_id'].'">'.lang('messages.Edit').'</a>'
        					];
        }
        $json = array(
            "draw"            => intval($post['draw']),      
            "recordsTotal"    => intval($count),  
            "recordsFiltered" => intval($count),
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
		if ($id != '') {
			$result    = $this->contact_type->get_contact_type_list('row', ['contact_type'],['id' => $id, 'page' => 'contact_type']);
			if($result){
                $data['id']     = $result['contacttype_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'various/view_contacttype'); 
            }
			$data['page'] = 'Add';
		}else {
			$count   	= $this->contact_type->get_contacttype_id('count','');
            $result 	= $this->contact_type->get_contacttype_id('row','');
            if ($count > 0) {
                $data['id'] = $result['contacttype_id'] + 1;
            } else {
                $data['id'] = 1;
            }
			$data['page'] = 'Add';
		}
		if ($this->request->getMethod()=='POST')
        {
            $post 		= $this->request->getPost();
            $id 		= $this->contact_type->get_contacttype_id('count',$post['contact_type_id']);
            $contact 	= $this->contact_type->action($post);
            $message    = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'various/view_contacttype');
        }
		$status_data = $this->config->status;
		$status 	= [];
		$status['']	= 'Please Select';	
		foreach ($status_data as $key => $value) {
			$status[$key] = $value; 
		}
		$data['status'] = $status;
        $data['site_lang']      = $site_lang;
		return view('various/contacttype/action', $data);
	}
}