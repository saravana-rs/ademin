<?php

namespace App\Controllers\Contact;
use CodeIgniter\Controller;
use App\Models\ContactModel;
use App\Models\ContacttypeModel;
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
        $this->contact      = new ContactModel();
        $this->contact_type = new ContacttypeModel();
        $this->config       = new Custom();
    }

	public function index(){

    }

	public function view_contact()
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        return view('contact/index',$data);
        // return view('add');
    }

    public function DTcontact()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->contact->get_contact_list('count',['contact'],['page' => 'contact']+$post);
        $results        = $this->contact->get_contact_list('all',['contact'],['page' => 'contact']+$post);
        $type_result    = $this->contact_type->get_contact_type_list('all',['contact_type'],['page' => 'contact_type']);
        // print_r($type_result);exit();
        $contact_type   = [];
        $totalrecords   = [];
        foreach ($type_result as $value) {
            $contact_type[$value['contacttype_id']] = $value['name'];
        }
      
        foreach ($results as $result) {

            $type_default   = [];
            $alert_function = "sweetalert('".base_url()."contact/delete','".$result['contact_id']."')";
            $type_val       = explode(',', $result['type']);
            foreach ($type_val as $value) {
                array_push($type_default, $contact_type[$value]);
            }
            $type           = implode(',', $type_default);
            
            $totalrecords[] = [
                                'options'       => '<a href="'.base_url().'contact/action/'.$result['contact_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'contact/copy_action/'.$result['contact_id'].'" >'.lang('messages.Copy').'</a>',
                                'contact_id' => $result['contact_id'],
                                'type'       => $type,
                                'name'       => isset($result['name']) ? $result['name'] : '',
                                'first_name' => isset($result['first_name']) ? $result['first_name'] : '',
                                'surname'    => isset($result['surname']) ? $result['surname'] : '',
                                'street'     => isset($result['street']) ? $result['street'] : '',
                                'zipcode'    => isset($result['zipcode']) ? $result['zipcode'] : '',
                                'location'   => isset($result['location']) ? $result['location'] : '',
                                'telnumber'  => isset($result['telnumber']) ? $result['telnumber'] : '',
                                'email'      => isset($result['email']) ? $result['email'] : '',
                                'notes'      => isset($result['notes']) ? $result['notes'] : '',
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
            $result = $this->contact->get_contact_list('row', ['contact'], ['id' => $id,'page' => 'contact']);
            
            if($result){
                $data['id']     = $result['contact_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'contact/view_contact'); 
            }
            $data['page']       = 'Edit';
        }else
        {
            $contact_count      = $this->contact->get_contactid('count','');
            $contact_result     = $this->contact->get_contactid('row','');
            if ($contact_count > 0) {
                $data['id']     = $contact_result['contact_id'] + 1;
            }else{
                $data['id']     = 1;
            }
            $data['page']       = 'Add';
        }
        if ($this->request->getMethod()=='POST')
        {
            $post = $this->request->getPost();
            $id     = $this->contact->get_contactid('count',$post['contact_id']);
            if(isset($post['type'])) {
                $post['type']   = implode(',', $post['type']);
            }
            $result = $this->contact->action($post);
            $message    = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contact/view_contact');
        }
        $contact_type   = [];
        $type_result    = $this->contact_type->get_contact_type_list('all',['contact_type'],['page' => 'contact_type']);
        foreach ($type_result as $value) {
            $contact_type[$value['contacttype_id']] = ucfirst($value['name']);
        }
        asort($contact_type);
        $data['contacttype']    =  $contact_type;
        $data['site_lang']      = $site_lang;
        return view('contact/action',$data);
    }

    public function copy_action($id='')
    {   
        helper('form');
        $language   = \Config\Services::language();
        $session    = session();
        $sessionData= $session->get('sitedetails');
        $site_lang  = $sessionData['language'];
        if($id != '')
        {
            $result     = $this->contact->get_contact_list('row', ['contact'], ['id' => $id,'page' => 'contact']);
            $copy_id    = $this->contact->get_contactid('row','');
            if($result){
                $data['id']     = $copy_id['contact_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'contact/view_contact'); 
            }
            $data['page']       = 'Copy';
        }
        $contact_type   = [];
        $type_result    = $this->contact_type->get_contact_type_list('all',['contact_type'],['page' => 'contact_type']);
        foreach ($type_result as $value) {
            $contact_type[$value['contacttype_id']] = $value['name'];
        }
        $data['contacttype']    = [' ' => 'Select contacttype'] + $contact_type;
        $data['site_lang']      = $site_lang;
        return view('contact/action',$data);
    }

    public function export($id='')
    {   
        $db     = \config\Database::connect();
        if ($id >0) {
            $totalcount = $this->contact->get_contact_list('count', ['contact'], ['page' => 'contact', 'sync' => '0']);
            $results    = $this->contact->get_contact_list('all', ['contact'], ['page' => 'contact', 'sync' => '0']);
            $filename   = "Latest_contacts_list.csv";
        }else {
            $totalcount = $this->contact->get_contact_list('count', ['contact'], ['page' => 'contact']);
            $results    = $this->contact->get_contact_list('all', ['contact'], ['page' => 'contact']);
            $filename   = "Full_contacts_list.csv";
        }
        $db->table('Contact')->update(['sync' => '1'],['sync' =>'0']);
        if ($totalcount > 0) {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment;filename="'.$filename.'"');

            $fp = fopen('php://output', 'w');
            fputcsv($fp, array('First Name', 'Email', 'Phone', 'Address')); // Header

            foreach ($results as $contact) {
                $name       = '('.$contact['name'].'),'.$contact['first_name'].','.$contact['surname'];
                $address    = $contact['street'] . ', ' . $contact['zipcode'] . ' ' . $contact['location'];
                fputcsv($fp, array($name, $contact['email'], $contact['telnumber'], $address));
            }
            fclose($fp);
            exit();
        }else {
            $message    = 'No latest contacts available';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'contact/view_contact');
        }
        
    }

    public function delete()
    {
        $post   = $this->request->getPost();
        $result = $this->contact->delete_action($post['id']);
        echo "1";
    }
}