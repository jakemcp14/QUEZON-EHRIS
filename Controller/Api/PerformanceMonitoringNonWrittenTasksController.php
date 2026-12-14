<?php

class PerformanceMonitoringNonWrittenTasksController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'User',

    'PerformanceMonitoringNonWrittenTask'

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

      $conditions['date'] = " AND DATE(PerformanceMonitoringNonWrittenTask.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PerformanceMonitoringNonWrittenTask.date) >= '$start' AND DATE(OfficePerformance.date) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PerformanceMonitoringNonWrittenTask' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PerformanceMonitoringNonWrittenTask');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PerformanceMonitoringNonWrittenTask'];

        $dataAll[] = array(

          'id'             => $tmp['id'],

          'date'              => fdate($tmp['date'],'m/d/Y'),

          'success_indicator' => $tmp['success_indicator'],

          'status'            => $tmp['status'],

          'remarks'           => $tmp['remarks'],

          'date_assigned'     => fdate($tmp['date_assigned'],'m/d/Y'),

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PerformanceMonitoringNonWrittenTask']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PerformanceMonitoringNonWrittenTask'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_assigned'] = isset($main['date_assigned'])? date('Y-m-d', strtotime($main['date_assigned'])):null;

    if($this->PerformanceMonitoringNonWrittenTask->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring of Targets (Non-Written Tasks) has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring of Targets (Non-Written Tasks)', 'Add',$main['success_indicator']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Monitoring of Targets (Non-Written Tasks) cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PerformanceMonitoringNonWrittenTask->find('first',array(

      'conditions' => array(

        'PerformanceMonitoringNonWrittenTask.id' => $id,

        'PerformanceMonitoringNonWrittenTask.visible' => true,

      )

    ));

    $data['PerformanceMonitoringNonWrittenTask']['date'] = isset($data['PerformanceMonitoringNonWrittenTask']['date'])? fdate($data['PerformanceMonitoringNonWrittenTask']['date'],'m/d/Y'):null;

    $data['PerformanceMonitoringNonWrittenTask']['date_assigned'] = isset($data['PerformanceMonitoringNonWrittenTask']['date_assigned'])? fdate($data['PerformanceMonitoringNonWrittenTask']['date_assigned'],'m/d/Y'):null;
    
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

    $main = $this->request->data['PerformanceMonitoringNonWrittenTask'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_assigned'] = isset($main['date_assigned'])? date('Y-m-d', strtotime($main['date_assigned'])):null;

    if($this->PerformanceMonitoringNonWrittenTask->save($main)) {
    
      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring of Targets (Non-Written Tasks) has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring of Targets (Non-Written Tasks)', 'Edit',$main['success_indicator']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Monitoring of Targets (Non-Written Tasks) cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PerformanceMonitoringNonWrittenTask->findById($id);

    if($this->PerformanceMonitoringNonWrittenTask->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring of Targets (Non-Written Tasks) has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring of Targets (Non-Written Tasks)', 'Delete',$main['PerformanceMonitoringNonWrittenTask']['success_indicator']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Monitoring of Targets (Non-Written Tasks) cannot be remove this time',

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