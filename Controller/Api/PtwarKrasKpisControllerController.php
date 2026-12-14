<?php

class PtwarKrasKpisController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PtwarKrasKpi',

    'PtwarKrasKpiRecord'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(PtwarKrasKpi.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PtwarKrasKpi.date) >= '$start' AND DATE(PtwarKrasKpi.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PtwarKrasKpi' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PtwarKrasKpi');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PtwarKrasKpi'];

        $id = $tmp['id'];

        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'reference'     => $tmp['reference'],
     
          'name'          => $data[0]['full_name'],
     
          'position_name' => $data['PlantillaPosition']['name'],
     
          'office_name'   => $data['PlantillaOffice']['name'],
     
          'period'        => fdate($tmp['date_from'],'F d, Y').' - '.fdate($tmp['date_to'],'F d, Y'),

          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks']

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['PtwarKrasKpi']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PtwarKrasKpi'];

    $records = $this->request->data['PtwarKrasKpiRecord'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->PtwarKrasKpi->save($main)) {

      $id = $this->PtwarKrasKpi->getLastInsertId();
      
      if(!empty($records)){
        
        foreach ($records as $key => $value) {

          $records[$key]['ptwar_id'] = $id;
          
        }

        $this->PtwarKrasKpiRecord->saveMany($records);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Target Worksheet and Appraisal Report (PTWAR) has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Target Worksheet and Appraisal Report (PTWAR)', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Target Worksheet and Appraisal Report (PTWAR) cannot be saved this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PtwarKrasKpi->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),  

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true

          ),

        ),

        'PtwarKrasKpiRecord' => array(

          'conditions' => array(

            'PtwarKrasKpiRecord.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PtwarKrasKpi.id' => $id,

        'PtwarKrasKpi.visible' => true,

      )

    ));

    $data['PtwarKrasKpi']['date'] = !is_null($data['PtwarKrasKpi']['date'])? date('m/d/Y', strtotime($data['PtwarKrasKpi']['date'])):null;

    $data['PtwarKrasKpi']['date_from'] = !is_null($data['PtwarKrasKpi']['date_from'])? date('m/d/Y', strtotime($data['PtwarKrasKpi']['date_from'])):null;

    $data['PtwarKrasKpi']['date_to'] = !is_null($data['PtwarKrasKpi']['date_to'])? date('m/d/Y', strtotime($data['PtwarKrasKpi']['date_to'])):null;

    $data['PtwarKrasKpi']['period'] = fdate($data['PtwarKrasKpi']['date_from'],'F d, Y').' - '.fdate($data['PtwarKrasKpi']['date_to'],'F d, Y');

    $response = array(

        'ok'    =>true,

        'msg'   =>'View!.',

        'data'  =>$data,

    );



    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['PtwarKrasKpi'];

    $records = $this->request->data['PtwarKrasKpiRecord'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->PtwarKrasKpi->save($main)) {

      $this->PtwarKrasKpiRecord->updateAll(

        array('PtwarKrasKpiRecord.visible' => 0),

        array('PtwarKrasKpiRecord.ptwar_id' => $id)

      );
      
      if(!empty($records)){
        
        foreach ($records as $key => $value) {

          $records[$key]['ptwar_id'] = $id;
          
        }

        $this->PtwarKrasKpiRecord->saveMany($records);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Target Worksheet and Appraisal Report (PTWAR) has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Target Worksheet and Appraisal Report (PTWAR)', 'Edit',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Target Worksheet and Appraisal Report (PTWAR) cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Opcr->findById($id);

    if($this->Opcr->hide($id)){

      $this->PtwarKrasKpiRecord->updateAll(

        array('PtwarKrasKpiRecord.visible' => 0),

        array('PtwarKrasKpiRecord.ptwar_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Target Worksheet and Appraisal Report (PTWAR) has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Target Worksheet and Appraisal Report (PTWAR)', 'Delete',$main['Opcr']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Target Worksheet and Appraisal Report (PTWAR) cannot be deleted this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>