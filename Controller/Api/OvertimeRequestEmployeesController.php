<?php
  class OvertimeRequestEmployeesController extends AppController {

  public $layout     = null;
  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter () {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }

  public function index() {
    // default page 1
    $date = isset($this->request->query['search'])? date('Y-m-d H:i:s', strtotime($this->request->query['search'])):date('Y-m-d 00:00:00');

    // default conditions
    $conditions = array();
    $conditions['OvertimeRequestEmployee.visible'] = true;

    // // search conditions
    // if (isset($this->request->query['search'])) {
    //   $search = $this->request->query['search'];

    // $conditions['OR'] = array(
    //   'OvertimeRequestEmployees.control_number LIKE'  => "%$search%"
    //   );
    // }

    // paginate data
    $paginatorSettings = array(
      'contain' => array (
       // 'Employee',
        'Employee',
        'OvertimeRequest'
      ),
      'conditions' => $conditions,
      'order' => array(
      'OvertimeRequestEmployee.id' => 'DESC',
      )
    );

    $modelName = 'OvertimeRequestEmployee';
    $this->Paginator->settings = $paginatorSettings;
    $tmpData    = $this->Paginator->paginate($modelName);
    $paginator  = $this->request->params['paging'][$modelName];

    $OvertimeRequestEmployeess = array();
    foreach ($tmpData as $data) {
      $overtimeRequests = $data['OvertimeRequestEmployee'];
     // $dept = $data['Department'];
     $employee         = $data['Employee'];

    $OvertimeRequestEmployeess[] = array(
      'id'             => $overtimeRequests['id'],
      'ovetime_id' => $overtimeRequests['overtime_request_id'],
      'employee_id'       => $overtimeRequests['employee_id'],
      'task'         => $overtimeRequests['task'],
      'employee'     => $employee['firstName'],
      'hours'     => $overtimeRequests['hours'],
      'reason'   => $overtimeRequests['reason'],
      'visible'     => $overtimeRequests['visible'],
      'created'   => $overtimeRequests['created'],
      'modified'   => $overtimeRequests['modified'],
      );
    }

    $response = array(
      'ok'        => true,
      'data'      => $OvertimeRequestEmployeess,
      'paginator' => $paginator
    );

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));

    }
    
  public function add() {
    if($this->OvertimeRequestEmployee->save($this->request->data)) {
      $response = array(
        'ok'  => true,
        'msg' => 'OvertimeRequestEmployees has been added.',
        'data' => $this->request->data
      );
    } else {
      $response = array(
        'ok'  => false,
        'msg' => 'OvertimeRequestEmployees cannot be saved this time.',
        'data' => $this->request->data
      );
    }

    $this->set(array(
        'response'   => $response,
        '_serialize' => 'response'
    ));
  }
  
  public function view($id = null) {
    // conditions
    $conditions = array();
    $conditions['OvertimeRequestEmployee.id'] = $id;
    $conditions['OvertimeRequestEmployee.visible'] = true;
    
    // load fuel request
    $overtimeRequests = $this->OvertimeRequestEmployee->find('first',array(
  
      'conditions' => $conditions
    ));

    $response = array(
      'ok'         => true,
      'data'       => $overtimeRequests,
    );

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function edit($id = null) {
    if ($this->OvertimeRequestEmployee->save($this->request->data['OvertimeRequestEmployee'])) {
      $response = array(
        'ok'   => true,
        'msg'  => 'OvertimeRequestEmployees has been updated.',
      );
    } else {
      $response = array(
        'ok'   => false,
        'msg'  => 'OvertimeRequestEmployees cannot be saved this time.',
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function delete($id = null) {
    if ($this->OvertimeRequestEmployee->hide($id)) {
      $response = array(
        'ok'   => true,
        'data' => $id
      );

    } else {
      $response = array(
        'ok'   => false,
        'data' => $id
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
}