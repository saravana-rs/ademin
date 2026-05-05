<?php

namespace App\Models;

use CodeIgniter\Model;

class InverterModel extends Model
{
  public function get_inverter_id($type, $id)
  {
    // $db 	= \config\Database::connect();
   
    $query = $this->db->table('Inverter');
    $query->select('inverter_id');
    if ($id != '')
      $query->where('inverter_id', $id);
    $query->orderBy('inverter_id', 'DESC');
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



  public function getinverter($type, $querydata = [], $requestdata = [], $extras = [])
  {

    $select = [];
    
    if (in_array('Inverter', $querydata)) {
      $data = ['in.*'];
      $select[] = implode(',', $data);
    }
    if (in_array('site', $querydata)) {
        $data = ['s.name as s_name'];
        $select[] = implode(',', $data);
    }
    if (in_array('invdb', $querydata)) {
        $data = ['inv.name as inv_name, inv.manufacturer'];
        $select[] = implode(',', $data);
    }
    if (in_array('contact', $querydata)) {
        $data = ['c.name as c_name, c.location'];
        $select[] = implode(',', $data);
    }
    // if (in_array('string', $querydata)) {
    //     $data = ['st.name as stringname'];
    //     $select[] = implode(',', $data);
    // }
    // Determine the select clause
    
    $query = $this->db->table('Inverter in');

    if (in_array('site', $querydata)) {
        $query = $query->join('Site s', 'in.site = s.site_id', 'left');
    }
    if (in_array('invdb', $querydata)) {
        $query = $query->join('invdb inv', 'in.type = inv.invdb_id', 'left');
    }
    if (in_array('contact', $querydata)) {
        $query = $query->join('Contact c', 'in.supplier = c.contact_id', 'left');
    }
    // if (in_array('string', $querydata)) {
    //     $query = $query->join('String st', 'in.string = st.string_id', 'left');
    // }
	   
    if (isset($extras['select'])) {
      $query->select($extras['select']);
    } else {
      $query->select(implode(',', $select));
    }
    if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
    $query->join('String st', 'FIND_IN_SET(st.string_id, in.string )', 'left');
    $query->groupBy('in.string');
    }
    if (isset($requestdata['id']))  $query->where('in.inverter_id', $requestdata['id']);
    if (isset($requestdata['name'])) $query->where('in.name', $requestdata['name']);
    if (isset($requestdata['site'])) $query->where('in.site', $requestdata['site']);
    if (isset($requestdata['status'])) $query->where('in.status', $requestdata['status']);
    if (isset($requestdata['inverter_id'])) $query->wherein('in.inverter_id', $requestdata['inverter_id']);
    if (isset($requestdata['string']))  $query->where("FIND_IN_SET(" . $requestdata['string'] . ", in.string) > 0");

    if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
      if (isset($requestdata['page']) && $requestdata['page'] == 'inverter') {
        $column = [
          '',
          'in.inverter_id',
          'in.site',
          'in.type',
          'in.name',
          'in.serial_number',
          'in.string',
          "in.supplier",
          "in.warranty_start",
          "in.warranty_end",
          "in.notes",
          "in.InvOpttype",
          "in.InvSummary"
        ];


        $query->orderBy($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
      }
    }
    // $query->orderBy('position');
    if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
      $searchvalue = $requestdata['search']['value'];
      if (isset($requestdata['page']) && $requestdata['page'] == 'inverter') {
        $page = $requestdata['page'];
        $searchTerms = explode(' ', $searchvalue);

        $query->groupStart(); 
        foreach ($searchTerms as $term) {
            $query->groupStart() 
                  ->like('in.inverter_id', $term)
                  ->orLike('s.name', $term)
                  ->orLike('st.name', $term)
                  ->orLike('inv.name', $term)
                  ->orLike('in.name', $term)
                  ->orLike('in.serial_number', $term)
                  ->orLike('in.string', $term)
                  ->orLike('c.name', $term)
                  ->orLike('in.warranty_start', $term)
                  ->orLike('in.warranty_end', $term)
                  ->groupEnd(); // Close the subgroup
        }
        $query->groupEnd();
      }
    }

    if(isset($requestdata['asc'])){
      $query->orderBy('in.inverter_id', 'ASC');
    }else{
      $query->orderBy('in.inverter_id', 'DESC');
    }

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

    //  echo "<pre>";
    //  print_r($data);die;
    $id = $this->get_inverter_id('count', $data['inverter_id']);

    if (isset($data['inverter_id'])){
      $request['inverter_id'] = $data['inverter_id'];
    }
    if (isset($data['site_id'])){
      $request['site'] = $data['site_id'];
    }

      if (isset($data['type'])){
        $request['type'] = $data['type'];
      }

      if (isset($data['name'])){
        $request['name'] = $data['name'];
      }
    if (isset($data['serial_number'])){
      $request['serial_number'] = $data['serial_number'];
    }
    if (isset($data['string'])){
      $request['string'] = $data['string'];
    }
    if (isset($data['supplier'])){
      $request['supplier'] = $data['supplier'];
    }
    if (isset($data['warranty_start'])){
      $request['warranty_start'] = $data['warranty_start'];
    }
    if (isset($data['warranty_end'])){
      $request['warranty_end'] = $data['warranty_end'];
    }
    if (isset($data['notes'])){
      $request['notes'] = $data['notes'];
    }

    if (isset($data['InvManu'])){
      $request['InvManu'] = $data['InvManu'];
    }
    if (isset($data['InvType'])){
      $request['InvType'] = $data['InvType'];
    }
    if (isset($data['InvPower'])){
      $request['InvPower'] = $data['InvPower'];
    }
      if (isset($data['InvDcpower'])){
        $request['InvDcpower'] = $data['InvDcpower'];
      }
      if (isset($data['InvModmanuf'])){
        $request['InvModmanuf'] = $data['InvModmanuf'];
      }
      if (isset($data['InvModtype'])){
        $request['InvModtype'] = $data['InvModtype'];
      }

      if (isset($data['InvModlist'])){
        $request['InvModlist'] = $data['InvModlist'];
      }

      if (isset($data['InvStrlist'])){
        $request['InvStrlist'] = $data['InvStrlist'];
      }
      if (isset($data['InvModuoc'])){
        $request['InvModuoc'] = $data['InvModuoc'];
      }
    
    
      if (isset($data['InvModumpp'])){
        $request['InvModumpp'] = $data['InvModumpp'];
      }
      
      if (isset($data['InvModisc'])){
        $request['InvModisc'] = $data['InvModisc'];
      }

      if (isset($data['InvModimpp'])){
        $request['InvModimpp'] = $data['InvModimpp'];
      }
      if (isset($data['InvModtcvoc'])){
        $request['InvModtcvoc'] = $data['InvModtcvoc'];
      }
          if (isset($data['InvOptmanuf'])){
            $request['InvOptmanuf'] = $data['InvOptmanuf'];
          }


      if (isset($data['InvOpttype'])){
        $request['InvOpttype'] = $data['InvOpttype'];
      }

      if (isset($data['InvOpt'])){
        $request['InvOpt'] = $data['InvOpt'];
      }
// InvStrname

      if (isset($data['InvStrname1'])){
        $request['InvStrname1'] = $data['InvStrname1'];
      }
      if (isset($data['InvStrname2'])){

        $request['InvStrname2'] = $data['InvStrname2'];
      }
      if (isset($data['InvStrname3'])){

        $request['InvStrname3'] = $data['InvStrname3'];
      }
      if (isset($data['InvStrname4'])){

        $request['InvStrname4'] = $data['InvStrname4'];
      }
      if (isset($data['InvStrname5'])){
        $request['InvStrname5'] = $data['InvStrname5'];
      }

      if (isset($data['InvStrname6'])){
        $request['InvStrname6'] = $data['InvStrname6'];
      }
      if (isset($data['InvStrname7'])){
        $request['InvStrname7'] = $data['InvStrname7'];
      }
      if (isset($data['InvStrname8'])){
        $request['InvStrname8'] = $data['InvStrname8'];
      }
      if (isset($data['InvStrname9'])){
        $request['InvStrname9'] = $data['InvStrname9'];
      }
      if (isset($data['InvStrname10'])){
        $request['InvStrname10'] = $data['InvStrname10'];
      }
      if (isset($data['InvStrname11'])){
        $request['InvStrname11'] = $data['InvStrname11'];
      }
      if (isset($data['InvStrname12'])){
        $request['InvStrname12'] = $data['InvStrname12'];
      }



      if (isset($data['InvStrnrmod1'])){
        $request['InvStrnrmod1'] = $data['InvStrnrmod1'];
      }
      if (isset($data['InvStrnrmod2'])){
        $request['InvStrnrmod2'] = $data['InvStrnrmod2'];
      }
      if (isset($data['InvStrnrmod3'])){
        $request['InvStrnrmod3'] = $data['InvStrnrmod3'];
      }
      if (isset($data['InvStrnrmod4'])){
        $request['InvStrnrmod4'] = $data['InvStrnrmod4'];
      }
      if (isset($data['InvStrnrmod5'])){
        $request['InvStrnrmod5'] = $data['InvStrnrmod5'];
      }
      if (isset($data['InvStrnrmod6'])){
        $request['InvStrnrmod6'] = $data['InvStrnrmod6'];
      }
      if (isset($data['InvStrnrmod7'])){
        $request['InvStrnrmod7'] = $data['InvStrnrmod7'];
      }
      if (isset($data['InvStrnrmod8'])){
        $request['InvStrnrmod8'] = $data['InvStrnrmod8'];
      }
      if (isset($data['InvStrnrmod9'])){
        $request['InvStrnrmod9'] = $data['InvStrnrmod9'];
      }
      if (isset($data['InvStrnrmod10'])){
        $request['InvStrnrmod10'] = $data['InvStrnrmod10'];
      }
      if (isset($data['InvStrnrmod11'])){
        $request['InvStrnrmod11'] = $data['InvStrnrmod11'];
      }
      if (isset($data['InvStrnrmod12'])){
        $request['InvStrnrmod12'] = $data['InvStrnrmod12'];
      }

    

      // InvStrpow 

      if (isset($data['InvStrpow1'])){
        $request['InvStrpow1'] = $data['InvStrpow1'];
      }

      if (isset($data['InvStrpow2']))
      $request['InvStrpow2'] = $data['InvStrpow2'];

      if (isset($data['InvStrpow3'])){
        $request['InvStrpow3'] = $data['InvStrpow3'];
      }
      if (isset($data['InvStrpow4'])){
        $request['InvStrpow4'] = $data['InvStrpow4'];
      }


      if (isset($data['InvStrpow5'])){
        $request['InvStrpow5'] = $data['InvStrpow5'];
      }
      if (isset($data['InvStrpow6'])){
        $request['InvStrpow6'] = $data['InvStrpow6'];
      }
    

      if (isset($data['InvStrpow7'])){

        $request['InvStrpow7'] = $data['InvStrpow7'];
      }
      if (isset($data['InvStrpow8'])){
        $request['InvStrpow8'] = $data['InvStrpow8'];
      }
      if (isset($data['InvStrpow9'])){
        $request['InvStrpow9'] = $data['InvStrpow9'];
      }
      if (isset($data['InvStrpow10'])){
        $request['InvStrpow10'] = $data['InvStrpow10'];

      }
      if (isset($data['InvStrpow11'])){
        $request['InvStrpow11'] = $data['InvStrpow12'];
      }

      if (isset($data['InvStrpow12'])){
        $request['InvStrpow12'] = $data['InvStrpow12'];
      }


      // InvStruoc

      if (isset($data['InvStruoc1'])){
        $request['InvStruoc1'] = $data['InvStruoc1'];
      }

      if (isset($data['InvStruoc2'])){
        $request['InvStruoc2'] = $data['InvStruoc2'];
      }

      if (isset($data['InvStruoc3'])){

        $request['InvStruoc3'] = $data['InvStruoc3'];
      }

      if (isset($data['InvStruoc4'])){
        $request['InvStruoc4'] = $data['InvStruoc4'];
      }


      if (isset($data['InvStruoc5'])){
        $request['InvStruoc5'] = $data['InvStruoc5'];
      }


      if (isset($data['InvStruoc6'])){
        $request['InvStruoc6'] = $data['InvStruoc6'];
      }

      if (isset($data['InvStruoc7'])){
        $request['InvStruoc7'] = $data['InvStruoc7'];
      }

      if (isset($data['InvStruoc8'])){
        $request['InvStruoc8'] = $data['InvStruoc8'];
      }


      if (isset($data['InvStruoc9'])){
        $request['InvStruoc9'] = $data['InvStruoc9'];
      }


      if (isset($data['InvStruoc10'])){
        $request['InvStruoc10'] = $data['InvStruoc10'];
      }


      if (isset($data['InvStruoc11'])){
        $request['InvStruoc11'] = $data['InvStruoc11'];
      }


      if (isset($data['InvStruoc12'])){
        $request['InvStruoc12'] = $data['InvStruoc12'];
      }



      // InvStrnropt

      if (isset($data['InvStrnropt1'])) {
        $request['InvStrnropt1'] = $data['InvStrnropt1'];
      }

      if (isset($data['InvStrnropt2'])) {
        $request['InvStrnropt2'] = $data['InvStrnropt2'];
      }


      if (isset($data['InvStrnropt3'])){
        $request['InvStrnropt3'] = $data['InvStrnropt3'];
      }


      if (isset($data['InvStrnropt4'])){

        $request['InvStrnropt4'] = $data['InvStrnropt4'];
      }


      if (isset($data['InvStrnropt5'])){

        $request['InvStrnropt5'] = $data['InvStrnropt5'];
      }


      if (isset($data['InvStrnropt6'])){

        $request['InvStrnropt6'] = $data['InvStrnropt6'];
      }


      if (isset($data['InvStrnropt7'])){

        $request['InvStrnropt7'] = $data['InvStrnropt7'];
      }


      if (isset($data['InvStrnropt8'])){

        $request['InvStrnropt8'] = $data['InvStrnropt8'];
      }


      if (isset($data['InvStrnropt9'])){

        $request['InvStrnropt9'] = $data['InvStrnropt9'];
      }


      if (isset($data['InvStrnropt10'])){

        $request['InvStrnropt10'] = $data['InvStrnropt10'];
      }
      if (isset($data['InvStrnropt11'])){

        $request['InvStrnropt11'] = $data['InvStrnropt11'];
      }

      if (isset($data['InvStrnropt12'])){

        $request['InvStrnropt12'] = $data['InvStrnropt12'];
      }

      if (isset($data['InvSummary'])){

        $request['InvSummary'] = $data['InvSummary'];
      }
    
    

    if ($id > '0') {
      // echo "<pre>";   
      // print_r($request);die;
      $result = $this->db->table('Inverter')->update($request, ['inverter_id' => $data['inverter_id']]);
    } else {
      $request['inverter_id'] = $data['inverter_id'];
      $result = $this->db->table('Inverter')->insert($request);
    }
    if ($result) {
      // $query = $this->db->getLastQuery(); // Use getLastQuery() to fetch the last query
      // echo "<pre> "; . $query;
      // die;
      return true;
    } else {
      return false;
    }
  }

  public function delete_action($id = '')
  {
    $result = $this->db->table('Inverter')->update(['status' => '0'], ['inverter_id' => $id]);
    return true;
  }


}