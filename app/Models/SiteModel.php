<?php

namespace App\Models;

use CodeIgniter\Model;

class SiteModel extends Model
{
  public function get_site_id($type, $id)
  {
    // $db 	= \config\Database::connect();
    $query = $this->db->table('Site');
    $query->select('site_id');
    if ($id != '')
      $query->where('site_id', $id);
    $query->orderBy('site_id', 'DESC');
    if ($type == 'count') {
      $result = $query->countAllResults();
    } else {
      $query = $query->get();
      if ($type == 'all')
        $result = $query->getResultArray();
      elseif ($type == 'row')
        $result = $query->getRowArray();
    }
    return $result;
  }


  public function getsite($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    $query = $this->db->table('Site si');
    if (in_array('Site', $querydata)) {
      $data = ['si.*'];
      $select[] = implode(',', $data);
    }

    if (in_array('const_type', $querydata)) {
      $data = ['ct.english_name as const_typename'];
      $select[] = implode(',', $data);
      $query->join('Constructiontype ct', 'ct.constype_id = si.constructiontype', 'left');
    }

    // Determine the select clause
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }



    if (isset($requestdata['id']))
      $query->where('si.site_id', $requestdata['id']);
    if (isset($requestdata['name']))
      $query->where('si.name', $requestdata['name']);

      if (isset($requestdata['api_reference_key']))
      $query->where('si.api_reference_key', $requestdata['api_reference_key']);

    if (isset($requestdata['status']))
      $query->where('si.Status', $requestdata['status']);
    if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
      if (isset($requestdata['page']) && $requestdata['page'] == 'pvsite') {
        $column = [
          '',
          'si.site_id',
          'si.eturnity_id',
          'si.eturnity_variant',
          'si.abacus_id',
          'si.name',
          "si.responsible",
          "si.vendor",
          "si.admin",
          "si.partner",
          "si.controller",
          "si.customer",
          "si.location",
          "const_typename",
          "si.lot_number",
          "si.longitude",
          "si.latitude",
          "si.altitude",
          "si.height_correction",
          "si.status_eturnity",
          "si.status_abacus",
          "si.site_startup_date",
          "si.revenue",
          "si.note",
          "si.SiAcpower",
          "si.SiDcpower",
          "si.SiNuofinv",
          "si.SiYield",
          "si.SiNuofmod",
          "si.SiNuofstrings",
          "si.SiSurface",
          "si.SiElev",
          "si.SiAzim",
          "si.SiBatcap",
          "si.SiBattype",
          "si.SiNominvpower",
          "si.SiInvtype",
          "si.SiInvserial",
          "si.SiModtype",
          "si.SiMountsystype",
          "si.SiString",
          "si.SiOpttype",
          "si.SiCstype",
          "si.SiEmstype",
          "si.SiModlength",
          "si.SiModwidth",
          "si.SiModheight",
          "si.SiConstype",
          "si.SiCorrection"
         
        ];


        $query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
      }
    }
    // $query->orderBy('position');
    if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
      $searchvalue = $requestdata['search']['value'];
      if (isset($requestdata['page'])) {
        $page = $requestdata['page'];
        $searchTerms = explode(' ', $searchvalue);      
        $query->groupStart();
        if ($page == 'pvsite') {
          foreach ($searchTerms as $term) {
              $query->groupStart() 
                    ->like('si.site_id', $term)
                    ->orLike('si.name', $term)
                    ->orLike('si.controller', $term)
                    ->orLike('si.customer', $term)
                    ->orLike('si.location', $term)
                    ->orLike('si.eturnity_variant', $term)
                    ->orLike('si.vendor', $term)
                    ->orLike('si.partner', $term)
                    ->orLike('si.responsible', $term)
                    ->orLike('si.SiConstype', $term)
                    ->groupEnd();
            }
        }
        $query->groupEnd();
      }
    }
    $query->orderBy('si.site_id', 'DESC');

    if ($type == 'count') {
      $result = $query->countAllResults();
    } else {
      $query = $query->get();

      if ($type == 'all') {
        $result = $query->getResultArray();
      } elseif ($type == 'row') {
        $result = $query->getRowArray();
      }
    }


      // echo $this->db->getLastQuery();die;
    return $result;
  }


  public function action($data)
  {

//  print_r($data);die;

    $datetime = date('Y-m-d H:i:s');
    $id = $this->get_site_id('count', $data['site_id']);

    if (isset($data['site_id'])){

      $request['site_id'] = $data['site_id'];
    }
    if (isset($data['eturnity_id'])){

      $request['eturnity_id'] = $data['eturnity_id'];
    }

      if (isset($data['api_reference_key'])){

        $request['api_reference_key'] = $data['api_reference_key'];
      }

      if (isset($data['project_name'])){

        $request['name'] = $data['project_name'];
      }
    if (isset($data['eturnity_variant'])){

      $request['eturnity_variant'] = $data['eturnity_variant'];
    }
    if (isset($data['abacus_id'])){

      $request['abacus_id'] = $data['abacus_id'];
    }
    if (isset($data['responsible'])){

      $request['responsible'] = $data['responsible'];
    }
    if (isset($data['vendor'])){

      $request['vendor'] = $data['vendor'];
    }
    if (isset($data['admin'])){

      $request['admin'] = $data['admin'];
    }
    if (isset($data['partner'])){

      $request['partner'] = $data['partner'];
    }
    if (isset($data['controller'])){

      $request['controller'] = $data['controller'];
    }
    if (isset($data['customer'])){

      $request['customer'] = $data['customer'];
    }
    if (isset($data['locations'])){

      $request['location'] = $data['locations'];
    }
      if (isset($data['constructiontype'])){

        $request['constructiontype'] = $data['constructiontype'];
      }
    if (isset($data['longitude'])){

      $request['longitude'] = $data['longitude'];
    }
    if (isset($data['latitude'])){

      $request['latitude'] = $data['latitude'];
    }
      if (isset($data['lot_number'])){

        $request['lot_number'] = $data['lot_number'];
      }
    if (isset($data['altitude'])){

      $request['altitude'] = $data['altitude'];
    }
    if (isset($data['height_correction'])){

      $request['height_correction'] = $data['height_correction']; 
      $request['SiCorrection'] = $data['height_correction'];
    }
    if (isset($data['status_eturnity'])){

      $request['status_eturnity'] = $data['status_eturnity'];
    }
    if (isset($data['status_abacus'])){

      $request['status_abacus'] = $data['status_abacus'];
    }
      if (isset($data['revenue_abacus'])){

        $request['revenue_abacus'] = $data['revenue_abacus'];
      }
    if (isset($data['site_startup_date'])){

      $request['site_startup_date'] = $data['site_startup_date'];
    }
    if (isset($data['revenue'])){

      $request['revenue'] = $data['revenue'];
    }
    if (isset($data['notes'])){

      $request['notes'] = $data['notes'];
    }
    if (isset($data['SiAcpower'])){

      $request['SiAcpower'] = $data['SiAcpower'];
    }
    if (isset($data['SiDcpower'])){

      $request['SiDcpower'] = $data['SiDcpower'];
    }
    if (isset($data['SiNuofinv'])){

      $request['SiNuofinv'] = $data['SiNuofinv'];
    }
    if (isset($data['SiNuofmod'])){

      $request['SiNuofmod'] = $data['SiNuofmod'];
    }
    if (isset($data['SiNuofstrings'])){

      $request['SiNuofstrings'] = $data['SiNuofstrings'];
    }
    if (isset($data['SiSurface'])){

      $request['SiSurface'] = $data['SiSurface'];
    }
    if (isset($data['SiYield'])){

      $request['SiYield'] = $data['SiYield'];
    }
    if (isset($data['SiElev'])){

      $request['SiElev'] = $data['SiElev'];
    }
    if (isset($data['SiAzim'])){

      $request['SiAzim'] = $data['SiAzim'];
    }
    if (isset($data['SiBatcap'])){

      $request['SiBatcap'] = $data['SiBatcap'];
    }

    if (isset($data['SiBattype'])){

      $request['SiBattype'] = $data['SiBattype'];
    }
    if (isset($data['SiNominvpower'])){

      $request['SiNominvpower'] = $data['SiNominvpower'];
    }
    if (isset($data['SiInvtype'])){

      $request['SiInvtype'] = $data['SiInvtype'];
    }
    if (isset($data['SiInvserial'])){

      $request['SiInvserial'] = $data['SiInvserial'];
    }
    if (isset($data['SiModtype'])){

      $request['SiModtype'] = $data['SiModtype'];
    }
    if (isset($data['SiMountsystype'])){

      $request['SiMountsystype'] = $data['SiMountsystype'];
    }
    if (isset($data['SiString'])){

      $request['SiString'] = $data['SiString'];
    }
    if (isset($data['SiOpttype'])){

      $request['SiOpttype'] = $data['SiOpttype'];
    }
    if (isset($data['SiCstype'])){

      $request['SiCstype'] = $data['SiCstype'];
    }
    if (isset($data['SiModlength'])){

      $request['SiModlength'] = $data['SiModlength'];
    }
    if (isset($data['SiModwidth'])){

      $request['SiModwidth'] = $data['SiModwidth'];
    }
    if (isset($data['SiModheight'])){
      $request['SiModheight'] = $data['SiModheight'];
    }
      if (isset($data['SiConstype'])){
        $request['SiConstype'] = $data['SiConstype'];
      }
      if (isset($data['SiCorrection'])){
        $request['SiCorrection'] = $data['SiCorrection'];
      }

      if (isset($data['SiEmstype'])){
        $request['SiEmstype'] = $data['SiEmstype'];
      }
    if ($id > '0') {
      $request['updated_at']=$datetime;
      $result = $this->db->table('Site')->update($request, ['site_id' => $data['site_id']]);
    } else {
      $request['created_at']=$datetime;
      $request['site_id'] = $data['site_id'];
      $result = $this->db->table('Site')->insert($request);
    }
    if ($result) {
      return true;
    } else {
      return false;
    }
  }

  public function delete_action($id = '')
  {
    $result = $this->db->table('Site')->update(['status' => '0'], ['site_id' => $id]);
    return true;
  }


}