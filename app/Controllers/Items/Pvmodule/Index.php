<?php

namespace App\Controllers\Items\Pvmodule;
use CodeIgniter\Controller;
use App\Models\PvmoduledbModel;
class Index extends Controller
{
	public function __construct()
    {       
        $session    = session();
        $language   = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang   = (isset($sessionData['language']) && ($sessionData['language'] == '2')) ? 'ge' : 'en';
        $language->setLocale($site_lang);
    	$this->pvmodule = new PvmoduledbModel();
    }

    public function index()
    {   
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        $data['site_lang'] = $site_lang;
        
    	return view('items/pvmodule/index', $data);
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
            $result = $this->pvmodule->get_module_list('row', ['pvmoduledb'], ['id' => $id,'page' => 'pvmoduledb']);
            
            if($result){
                $data['id']     = $result['pvmoduledb_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/view_pvmoduledb'); 
            }
            $data['page']       = 'EditPvmoduledb';
        }else
        {
            $pvmodule_count   = $this->pvmodule->get_Pvmoduledb('count','');
            $pvmodule_result  = $this->pvmodule->get_Pvmoduledb('row','');
            if ($pvmodule_count > 0) {
                $data['id'] = $pvmodule_result['pvmoduledb_id'] + 1;
            }else{
                $data['id'] = 1;
            }
            $data['page']       = 'AddPvmoduledb';
        }
        if ($this->request->getMethod()=='POST')
        {
            $post   = $this->request->getPost();
            $id     = $this->pvmodule->get_Pvmoduledb('count',$post['Pvmoduledb_id']);
            $result = $this->pvmodule->action($post);
         
            $message    = ($id > '0') ? 'update' : 'created';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'items/view_pvmoduledb');
        }
        
        $data['site_lang'] = $site_lang;
        // $data['result']   = $result;
    	return view('items/pvmodule/action',$data);
    }

    public function copy_action($id='')
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if($id != '')
        {
            $result     = $this->pvmodule->get_module_list('row', ['pvmoduledb'], ['id' => $id,'page' => 'pvmoduledb']);
            $copy_id    = $this->pvmodule->get_Pvmoduledb('row','');
            if($result){
                $data['id']     = $copy_id['pvmoduledb_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/view_pvmoduledb'); 
            }
            $data['page']       = 'CopyPvmoduledb';
        }
        $data['site_lang'] = $site_lang;
        return view('items/pvmodule/action',$data);
    }

    public function DTpvmoduledb()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->pvmodule->get_module_list('count',['pvmoduledb'],['page' => 'pvmoduledb']+$post);
        $results        = $this->pvmodule->get_module_list('all',['pvmoduledb'],['page' => 'pvmoduledb']+$post);
        $totalrecords   = [];
        foreach ($results as $result) {
            $alert_function = "sweetalert('".base_url()."items/pvmodule/delete','".$result['pvmoduledb_id']."')";
            $totalrecords[] = [
                                'options'       => '<a href="'.base_url().'items/pvmodule/action/'.$result['pvmoduledb_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'items/pvmodule/copy_action/'.$result['pvmoduledb_id'].'" >'.lang('messages.Copy').'</a>',
                                'pvmoduledb_id' => $result['pvmoduledb_id'],
                                'name'          => $result['name'],
                                'manufacturer'  => $result['manufacturer'],
                                'umpp'          => $result['umpp'],
                                'impp'          => $result['impp'],
                                'uoc'           => $result['uoc'],
                                'isc'           => $result['isc'],
                                'pmpp'          => $result['pmpp'],
                                'tcvoc'         => $result['tcvoc'],
                                'length'        => $result['length'],
                                'width'         => $result['width'],
                                'height'        => $result['height'],
                                'warranty'      => $result['product_warranty'],
                                'notes'         => $result['notes'],
                            ];
        }
        $json = array(
            "draw"            => intval($post['draw']),      
            "recordsTotal"    => intval($totalcount),  
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecords
        );      
        echo json_encode($json);

    }

    public function delete()
    {
        $post   = $this->request->getPost();
        $result = $this->pvmodule->delete_action($post['id']);
        echo "1";
    }
}