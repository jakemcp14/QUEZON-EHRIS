<?php

class PerformanceMonitoringCustomerSatisfactionsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'User',

    'PerformanceMonitoringCustomerSatisfaction'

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

      $conditions['date'] = " AND DATE(PerformanceMonitoringCustomerSatisfaction.date_from) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PerformanceMonitoringCustomerSatisfaction.date_from) >= '$start' AND DATE(OfficePerformance.date_from) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PerformanceMonitoringCustomerSatisfaction' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PerformanceMonitoringCustomerSatisfaction');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PerformanceMonitoringCustomerSatisfaction'];

        $dataAll[] = array(

          'id'                => $tmp['id'],

          'period'            => fdate($tmp['date_from'],'m/d/Y').' - '.fdate($tmp['date_to'],'m/d/Y'),

          'services'          => $tmp['services'],

          'no_clients'        => $tmp['no_clients'],

          'no_retrieved_feedback' => $tmp['no_retrieved_feedback'],

          'ratings'        => $tmp['ratings'],

          'comments'       => $tmp['comments'],

          'action_taken'   => $tmp['action_taken'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PerformanceMonitoringCustomerSatisfaction']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PerformanceMonitoringCustomerSatisfaction'];

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->PerformanceMonitoringCustomerSatisfaction->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring for Customer Satisfaction has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring for Customer Satisfaction', 'Add',$main['services']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Monitoring for Customer Satisfaction cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PerformanceMonitoringCustomerSatisfaction->find('first',array(

      'conditions' => array(

        'PerformanceMonitoringCustomerSatisfaction.id' => $id,

        'PerformanceMonitoringCustomerSatisfaction.visible' => true,

      )

    ));

    $data['PerformanceMonitoringCustomerSatisfaction']['date_from'] = isset($data['PerformanceMonitoringCustomerSatisfaction']['date_from'])? fdate($data['PerformanceMonitoringCustomerSatisfaction']['date_from'],'m/d/Y'):null;

    $data['PerformanceMonitoringCustomerSatisfaction']['date_to'] = isset($data['PerformanceMonitoringCustomerSatisfaction']['date_to'])? fdate($data['PerformanceMonitoringCustomerSatisfaction']['date_to'],'m/d/Y'):null;
    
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

    $main = $this->request->data['PerformanceMonitoringCustomerSatisfaction'];

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->PerformanceMonitoringCustomerSatisfaction->save($main)) {
    
      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring for Customer Satisfaction has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring for Customer Satisfaction', 'Edit',$main['services']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Monitoring for Customer Satisfaction cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PerformanceMonitoringCustomerSatisfaction->findById($id);

    if($this->PerformanceMonitoringCustomerSatisfaction->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring for Customer Satisfaction has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring for Customer Satisfaction', 'Delete',$main['PerformanceMonitoringCustomerSatisfaction']['services']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Monitoring for Customer Satisfaction cannot be remove this time',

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