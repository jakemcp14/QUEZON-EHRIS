<?php
class EmployeePerformancesController extends AppController {

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {
    
    // default page 1
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

      //advance search

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(EmployeePerformance.date) = '$search_date'"; 

      $dates['date'] = $search_date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(EmployeePerformance.date) >= '$start' AND DATE(EmployeePerformance.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

    }
    
    // paginate data
    $this->paginate = array('EmployeePerformance'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('EmployeePerformance');

    $employeeperformance = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $employeeperformance[] = array(

          'id'         => $datas['EmployeePerformance']['id'],

          'code'       => $datas['EmployeePerformance']['code'],

          'full_name'   => !is_null($datas['Employee']['full_name']) ? $datas['Employee']['full_name'] : $datas['Labor']['full_name'],

          'memo'       => $datas['EmployeePerformance']['memo'],

          'date'       => fdate($datas['EmployeePerformance']['date'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $employeeperformance,

      'paginator' => $this->request->params['paging']['EmployeePerformance']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
  }

  public function view($id = null) {

    $EmployeePerformance = $this->EmployeePerformance->findById($id);

    $EmployeePerformance['EmployeePerformance']['date'] = isset($EmployeePerformance['EmployeePerformance']['date']) ? fdate($EmployeePerformance['EmployeePerformance']['date'],'m/d/Y') : null;

    $response = array(

      'ok'        => true,

      'data'      => $EmployeePerformance,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {

    $this->request->data['EmployeePerformance']['date'] = isset($this->request->data['EmployeePerformance']['date'])? date('Y-m-d', strtotime($this->request->data['EmployeePerformance']['date'])):null;

    if($this->EmployeePerformance->save($this->request->data['EmployeePerformance'])) {

      $response = array(

        'ok'  => true,

        'msg' => 'Employee Performance has been added.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Performance', 'Add'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Employee Performance cannot be saved this time.',

        'data'=> $this->request->data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function edit($id = null) {

    $this->request->data['EmployeePerformance']['date'] = isset($this->request->data['EmployeePerformance']['date'])? date('Y-m-d', strtotime($this->request->data['EmployeePerformance']['date'])):null;

    if($this->EmployeePerformance->save($this->request->data['EmployeePerformance'])) {

      $response = array(

        'ok'  => true,

        'msg' => 'Employee Performance has been updated.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Performance', 'edit'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Employee Performance cannot be saved this time.',

        'data'=> $this->request->data

      );

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->EmployeePerformance->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Employee Performance has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Performance', 'Delete'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Employee Performance cannot be delete this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}
