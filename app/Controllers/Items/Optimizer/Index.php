<?php

namespace App\Controllers\Items\Optimizer;
use CodeIgniter\Controller;
use App\Models\OptimizerdbModel;
class Index extends Controller
{
	public function __construct()
    {       
        $session     = session();
        $language    = \Config\Services::language();
        $sessionData = $session->get('sitedetails');
        $site_lang   = ($sessionData['language'] == '1') ? 'en' : 'ge';
        $language->setLocale($site_lang);
    	$this->optimizer = new OptimizerdbModel();
    }

    public function index()
    {   
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        // print_r($site_lang);exit();
        $data['site_lang'] = $site_lang;
    	return view('items/optimizer/index',$data);
    }

    public function DToptimizerdb()
    {
        $post           = $this->request->getPost();
        $totalcount     = $this->optimizer->get_optimizer_list('count',['optimizerdb'],['page' => 'optimizerdb']+$post);
        $results        = $this->optimizer->get_optimizer_list('all',['optimizerdb'],['page' => 'optimizerdb']+$post);
        $totalrecords   = [];
        foreach ($results as $result) {
            $alert_function = "sweetalert('".base_url()."items/optimizer/delete','".$result['optimizerdb_id']."')";
            $totalrecords[] = [
                                'options'       => '<a href="'.base_url().'items/optimizer/action/'.$result['optimizerdb_id'].'">'.lang('messages.Edit').'</a> | <a onclick="'.$alert_function.'" >'.lang('messages.Delete').'</a> | <a href="'.base_url().'items/optimizer/copy_action/'.$result['optimizerdb_id'].'" >'.lang('messages.Copy').'</a>',
                                'pvmoduledb_id' => $result['optimizerdb_id'],
                                'name'          => $result['name'],
                                'manufacturer'  => $result['manufacturer'],
                                'uinmin'        => $result['uinmin'],
                                'uinmax'        => $result['uinmax'],
                                'iinmax'        => $result['iinmax'],
                                'uoutmax'       => $result['uoutmax'],
                                'ioutmax'       => $result['ioutmax'],
                                'outlim'        => $result['uoutlim'],
                                'pmax'          => $result['pmax'],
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

    public function action($id='')
    {
    	helper('form');
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if($id != '')
        {
            $result = $this->optimizer->get_optimizer_list('row', ['optimizerdb'], ['id' => $id,'page' => 'optimizerdb']);
            
            if($result){
                $data['id']     = $result['optimizerdb_id'];
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/optimizerdb'); 
            }
            $data['page']   = 'Editoptimizerdb';
        }else
        {   
            $pvmodule_count   = $this->optimizer->get_optimizerdb('count','');
            $pvmodule_result  = $this->optimizer->get_optimizerdb('row','');
            if ($pvmodule_count > 0) {
                $data['id'] = $pvmodule_result['optimizerdb_id'] + 1;
            }else{
                $data['id'] = 1;
            }
            $data['page']   = 'Addoptimizerdb';
        }
        if ($this->request->getMethod()=='POST')
        {
            $post = $this->request->getPost();
            $id     = $this->optimizer->get_optimizerdb('count',$post['optimizerdb_id']);
            $result = $this->optimizer->action($post);
            $message= ($id > '0') ? 'update' : 'create';
            session()->setFlashdata('message', $message);
            return redirect()->to(base_url().'items/optimizerdb');
        }
        $data['site_lang'] = $site_lang;
    	return view('items/optimizer/action',$data);
    }

    public function copy_action($id='')
    {
        $session     = session();
        $sessionData = $session->get('sitedetails');
        $site_lang   = $sessionData['language'];
        if($id != '')
        {
            $result     = $this->optimizer->get_optimizer_list('row', ['optimizerdb'], ['id' => $id,'page' => 'optimizerdb']);
            $copy_id    = $this->optimizer->get_optimizerdb('row','');
            if($result){
                $data['id']     = $copy_id['optimizerdb_id']+1;
                $result['name'] = $result['name'].' copy';
                $data['result'] = $result;              
            }else{
                return redirect()->to(base_url().'items/optimizerdb'); 
            }
            $data['page']   = 'Addoptimizerdb';
        }
        $data['site_lang'] = $site_lang;
        return view('items/optimizer/action',$data);
    }

    public function delete()
    {
        $post   = $this->request->getPost();
        $result = $this->optimizer->delete_action($post['id']);
        echo "1";
    }
}