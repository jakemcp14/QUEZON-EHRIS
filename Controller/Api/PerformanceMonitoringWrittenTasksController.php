<?php

class PerformanceMonitoringWrittenTasksController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'User',

    'PerformanceMonitoringWrittenTask'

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

      $conditions['date'] = " AND DATE(PerformanceMonitoringWrittenTask.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PerformanceMonitoringWrittenTask.date) >= '$start' AND DATE(OfficePerformance.date) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PerformanceMonitoringWrittenTask' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PerformanceMonitoringWrittenTask');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PerformanceMonitoringWrittenTask'];

        $dataAll[] = array(

          'id'             => $tmp['id'],

          'date'              => fdate($tmp['date'],'m/d/Y'),

          'success_indicator' => $tmp['success_indicator'],

          'required_output'   => $tmp['required_output'],

          'date_assigned'     => fdate($tmp['date_assigned'],'m/d/Y'),

          'date_submitted'    => fdate($tmp['date_submitted'],'m/d/Y'),

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PerformanceMonitoringWrittenTask']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PerformanceMonitoringWrittenTask'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_assigned'] = isset($main['date_assigned'])? date('Y-m-d', strtotime($main['date_assigned'])):null;

    $main['date_submitted'] = isset($main['date_submitted'])? date('Y-m-d', strtotime($main['date_submitted'])):null;

    if($this->PerformanceMonitoringWrittenTask->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring of Targets (Written Tasks) has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring of Targets (Written Tasks)', 'Add',$main['success_indicator']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Monitoring of Targets (Written Tasks) cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PerformanceMonitoringWrittenTask->find('first',array(

      'conditions' => array(

        'PerformanceMonitoringWrittenTask.id' => $id,

        'PerformanceMonitoringWrittenTask.visible' => true,

      )

    ));

    $data['PerformanceMonitoringWrittenTask']['date'] = isset($data['PerformanceMonitoringWrittenTask']['date'])? fdate($data['PerformanceMonitoringWrittenTask']['date'],'m/d/Y'):null;

    $data['PerformanceMonitoringWrittenTask']['date_assigned'] = isset($data['PerformanceMonitoringWrittenTask']['date_assigned'])? fdate($data['PerformanceMonitoringWrittenTask']['date_assigned'],'m/d/Y'):null;

    $data['PerformanceMonitoringWrittenTask']['date_submitted'] = isset($data['PerformanceMonitoringWrittenTask']['date_submitted'])? fdate($data['PerformanceMonitoringWrittenTask']['date_submitted'],'m/d/Y'):null;
    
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

    $main = $this->request->data['PerformanceMonitoringWrittenTask'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_assigned'] = isset($main['date_assigned'])? date('Y-m-d', strtotime($main['date_assigned'])):null;

    $main['date_submitted'] = isset($main['date_submitted'])? date('Y-m-d', strtotime($main['date_submitted'])):null;

    if($this->PerformanceMonitoringWrittenTask->save($main)) {
    
      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring of Targets (Written Tasks) has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring of Targets (Written Tasks)', 'Edit',$main['success_indicator']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Monitoring of Targets (Written Tasks) cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PerformanceMonitoringWrittenTask->findById($id);

    if($this->PerformanceMonitoringWrittenTask->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring of Targets (Written Tasks) has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring of Targets (Written Tasks)', 'Delete',$main['PerformanceMonitoringWrittenTask']['success_indicator']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Monitoring of Targets (Written Tasks) cannot be remove this time',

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