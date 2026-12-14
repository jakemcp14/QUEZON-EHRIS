<?php

class PerformanceMonitoringsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'User',

    'PerformanceMonitoring',

    'PerformanceMonitoringSub'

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

      $conditions['date'] = " AND DATE(PerformanceMonitoring.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PerformanceMonitoring.date) >= '$start' AND DATE(OfficePerformance.date) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PerformanceMonitoring' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PerformanceMonitoring');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PerformanceMonitoring'];

        $off = $data['PlantillaOffice'];

        $emp = $data['Employee'];

        $methodology = '';

        if($tmp['method_meeting']){

          $methodology .= 'Meeting (Group)'.' / ';

        }

        if($tmp['method_workshop']){

          $methodology .= 'Workshop'.' / ';

        }

        if($tmp['method_one_on_one']){

          $methodology .= 'One-on-One'.' / ';

        }

        if($tmp['method_case']){

          $methodology .= 'Case Scenario'.' / ';

        }

        if($tmp['method_lecture']){

          $methodology .= 'Lecture'.' / ';

        }

        if($tmp['method_demonstration']){

          $methodology .= 'Demonstration (onsite & offsite)'.' / ';

        }

        if($tmp['method_others']){

          $methodology .= $tmp['method_others_specify'].' / ';

        }

        $methodology = substr($methodology,0,strlen($methodology) - 2);

        $dataAll[] = array(

          'id'             => $tmp['id'],

          'reference'      => $tmp['reference'],

          'methodology'    => $methodology,

          'status'         => $tmp['status'],

          'date'           => fdate($tmp['date'],'m/d/Y'),

          'office'         => $off['office'],

          'name'           => properCase($data[0]['name']),

          'employeeNumber' => $emp['employeeNumber']

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PerformanceMonitoring']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PerformanceMonitoring'];

    $sub = $this->request->data['PerformanceMonitoringSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['status'] = 0;

    if($this->PerformanceMonitoring->save($main)) {

      $id = $this->PerformanceMonitoring->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pm_id'] = $id;

        }

        $this->PerformanceMonitoringSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring and Coaching Reports has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring and Coaching Reports', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Monitoring and Coaching Reports cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PerformanceMonitoring->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaOffice' => array('name'),

          'EmploymentStatus' => array('name'),

          'PlantillaPosition' => array('name'),

          'EmployeePds' => array (

            'conditions' => array(

              'EmployeePds.visible' => true  

            ) 

          ),

        ),

        'PerformanceMonitoringSub' => array(

          'conditions' => array(

            'PerformanceMonitoringSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PerformanceMonitoring.id' => $id,

        'PerformanceMonitoring.visible' => true,

      )

    ));

    $data['PerformanceMonitoring']['employee_name'] = isset($data['Employee']['full_name'])? $data['Employee']['full_name']:null;

    $data['PerformanceMonitoring']['date'] = isset($data['PerformanceMonitoring']['date'])? fdate($data['PerformanceMonitoring']['date'],'m/d/Y'):null;
    
    if(!empty($data['PerformanceMonitoringSub'])){
        
      foreach ($data['PerformanceMonitoringSub'] as $key => $value) {

        $data['PerformanceMonitoringSub'][$key]['date'] = isset($value['date'])? fdate($value['date'],'m/d/Y'):null;

      }

    }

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

    $main = $this->request->data['PerformanceMonitoring'];

    $sub = $this->request->data['PerformanceMonitoringSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['status'] = 0;

    if($this->PerformanceMonitoring->save($main)) {
    
      $this->PerformanceMonitoringSub->updateAll(

        array('PerformanceMonitoringSub.visible' => 0),

        array('PerformanceMonitoringSub.pm_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pm_id'] = $id;

        }

        $this->PerformanceMonitoringSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring and Coaching Reports has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring and Coaching Reports', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Monitoring and Coaching Reports cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PerformanceMonitoring->findById($id);

    if($this->PerformanceMonitoring->hide($id)){

      $this->PerformanceMonitoringSub->updateAll(

        array('PerformanceMonitoringSub.visible' => 0),

        array('PerformanceMonitoringSub.pm_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Monitoring and Coaching Report has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring and Coaching Report', 'Delete',$main['OfficePerformance']['mfo']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Monitoring and Coaching Report cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->PerformanceMonitoring->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['status'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $requests = $this->request->data; 

    $data['approved_by_date'] = date('Y-m-d', strtotime($requests['date']));

    if($this->PerformanceMonitoring->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Performance Monitoring and Coaching Report has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring and Coaching Report', 'Approve',@$app['LocatorSlip']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Performance Monitoring and Coaching Report coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->PerformanceMonitoring->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['status'] = 2;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $requests = $this->request->data; 

    $data['confirmed_by_date'] = date('Y-m-d', strtotime($requests['date']));

    if($this->PerformanceMonitoring->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Performance Monitoring and Coaching Report has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Performance Monitoring and Coaching Report', 'Confirm',@$app['PerformanceMonitoring']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Performance Monitoring and Coaching Report coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}

?>