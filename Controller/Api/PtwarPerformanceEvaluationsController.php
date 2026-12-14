<?php

class PtwarPerformanceEvaluationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PtwarPerformanceEvaluation',

    'PtwarPerformanceEvaluationRecord',

    'PtwarPerformanceEvaluationJob',

    'EditAccessPeriod'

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

      $conditions['date'] = " AND DATE(PtwarPerformanceEvaluation.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PtwarPerformanceEvaluation.date) >= '$start' AND DATE(PtwarPerformanceEvaluation.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PtwarPerformanceEvaluation' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PtwarPerformanceEvaluation');

    $assesments = array();

    //GET EDIT ACCESS PERIOD - FOR VALIDATION

      $edit_access_period = $this->EditAccessPeriod->find('count', array(

        'conditions' => array(

          'EditAccessPeriod.visible' => true,

          'EditAccessPeriod.year' => date('Y'),

          'EditAccessPeriod.date_from <=' => date('Y-m-d'),

          'EditAccessPeriod.date_to >=' => date('Y-m-d')

        )

      ));

    //END

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PtwarPerformanceEvaluation'];

        $id = $tmp['id'];

        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'reference'     => $tmp['reference'],

          'name'          => $data[0]['full_name'],
     
          'position_name' => $data['PlantillaPosition']['name'],
     
          'office_name'   => $data['PlantillaOffice']['name'],
     
          'period'        => fdate($tmp['date_from'],'F d, Y').' - '.fdate($tmp['date_to'],'F d, Y'),
    
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

          'disable'       => $edit_access_period > 0 ? true : false

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['PtwarPerformanceEvaluation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PtwarPerformanceEvaluation'];

    $record = $this->request->data['PtwarPerformanceEvaluationRecord'];

    $job = $this->request->data['PtwarPerformanceEvaluationJob'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->PtwarPerformanceEvaluation->save($main)) {

      $id = $this->PtwarPerformanceEvaluation->getLastInsertId();
      
      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['ptwar_id'] = $id;
          
        }

        $this->PtwarPerformanceEvaluationRecord->saveMany($record);
      
      }

      if(!empty($job)){
        
        foreach ($job as $key => $value) {

          $job[$key]['ptwar_id'] = $id;

          $job[$key]['job_id'] = $value['id'];

          $job[$key]['id'] = null;
          
        }

        $this->PtwarPerformanceEvaluationJob->saveMany($job);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Target Worksheet and Appraisal Report - Personal Evaluation has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Target Worksheet and Appraisal Report - Personal Evaluation', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Target Worksheet and Appraisal Report - Personal Evaluation cannot be saved this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PtwarPerformanceEvaluation->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaOffice' => array(

            'conditions' => array(

              'PlantillaOffice.visible' => true

            ),

          ),  

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),  

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'PtwarKrasKpi' => array(

          'conditions' => array(

            'PtwarKrasKpi.visible' => true

          ),

        ),

        'PtwarPerformanceEvaluationRecord' => array(

          'conditions' => array(

            'PtwarPerformanceEvaluationRecord.visible' => true

          ),

        ),

        'PtwarPerformanceEvaluationJob' => array(

          'conditions' => array(

            'PtwarPerformanceEvaluationJob.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PtwarPerformanceEvaluation.id' => $id,

        'PtwarPerformanceEvaluation.visible' => true,

      )

    ));

    $data['PtwarPerformanceEvaluation']['date'] = !is_null($data['PtwarPerformanceEvaluation']['date'])? date('m/d/Y', strtotime($data['PtwarPerformanceEvaluation']['date'])):null;

    $data['PtwarPerformanceEvaluation']['date_from'] = !is_null($data['PtwarPerformanceEvaluation']['date_from'])? date('m/d/Y', strtotime($data['PtwarPerformanceEvaluation']['date_from'])):null;

    $data['PtwarPerformanceEvaluation']['date_to'] = !is_null($data['PtwarPerformanceEvaluation']['date_to'])? date('m/d/Y', strtotime($data['PtwarPerformanceEvaluation']['date_to'])):null;

    $data['PtwarPerformanceEvaluation']['period'] = fdate($data['PtwarPerformanceEvaluation']['date_from'],'F d, Y').' - '.fdate($data['PtwarPerformanceEvaluation']['date_to'],'F d, Y');

    //GET EDIT ACCESS PERIOD - FOR VALIDATION

      $edit_access_period = $this->EditAccessPeriod->find('count', array(

        'conditions' => array(

          'EditAccessPeriod.visible' => true,

          'EditAccessPeriod.year' => date('Y'),

          'EditAccessPeriod.date_from <=' => date('Y-m-d'),

          'EditAccessPeriod.date_to >=' => date('Y-m-d')

        )

      ));

    //END

    $data['PtwarPerformanceEvaluation']['disable'] = $edit_access_period > 0 ? true : false;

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

    $main = $this->request->data['PtwarPerformanceEvaluation'];

    $record = $this->request->data['PtwarPerformanceEvaluationRecord'];

    $job = $this->request->data['PtwarPerformanceEvaluationJob'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->PtwarPerformanceEvaluation->save($main)) {

      $this->PtwarPerformanceEvaluationRecord->updateAll(

        array('PtwarPerformanceEvaluationRecord.visible' => 0),

        array('PtwarPerformanceEvaluationRecord.ptwar_id' => $id)

      );

      $this->PtwarPerformanceEvaluationJob->updateAll(

        array('PtwarPerformanceEvaluationJob.visible' => 0),

        array('PtwarPerformanceEvaluationJob.ptwar_id' => $id)

      );
      
      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['ptwar_id'] = $id;
          
        }

        $this->PtwarPerformanceEvaluationRecord->saveMany($record);
      
      }

      if(!empty($job)){
        
        foreach ($job as $key => $value) {

          $job[$key]['ptwar_id'] = $id;

        }

        $this->PtwarPerformanceEvaluationJob->saveMany($job);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Target Worksheet and Appraisal Report - Personal Evaluation has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Target Worksheet and Appraisal Report - Personal Evaluation', 'Edit',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Target Worksheet and Appraisal Report - Personal Evaluation cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Ipcr->findById($id);

    if($this->Ipcr->hide($id)){

      $this->PtwarPerformanceEvaluationRecord->updateAll(

        array('PtwarPerformanceEvaluationRecord.visible' => 0),

        array('PtwarPerformanceEvaluationRecord.ptwar_id' => $id)

      );

      $this->PtwarPerformanceEvaluationJob->updateAll(

        array('PtwarPerformanceEvaluationJob.visible' => 0),

        array('PtwarPerformanceEvaluationJob.ptwar_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Target Worksheet and Appraisal Report - Personal Evaluation has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Target Worksheet and Appraisal Report - Personal Evaluation', 'Delete',$main['Ipcr']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Target Worksheet and Appraisal Report - Personal Evaluation cannot be deleted this time.',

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