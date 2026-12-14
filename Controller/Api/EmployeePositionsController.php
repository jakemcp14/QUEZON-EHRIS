<?php
class EmployeePositionsController extends AppController {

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

    // search conditions

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }
    
    // paginate data
    $this->paginate = array('EmployeePosition'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('EmployeePosition');

    $employeeposition = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $employeeposition[] = array(

          'id'          => $datas['EmployeePosition']['id'],

          'name'        => $datas['EmployeePosition']['name'],

          'department'  => $datas['Department']['name'],

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $employeeposition,

      'paginator' => $this->request->params['paging']['EmployeePosition']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null) {

    $data = $this->EmployeePosition->find('first', array(

      'contain' => array(

        'Department' => array('name')

      ),

      'conditions' => array(

        'EmployeePosition.id' => $id

      )

    ));
  
    $response = array(

      'ok'   => true,

      'data'  => $data,

    );
  
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function add() {

    $employee_position = $this->request->data['EmployeePosition'];

    $response = $this->EmployeePosition->validSave($employee_position);


    if($response['ok'] == true){

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Position', 'Add'); 

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null) {

    $employee_position = $this->request->data['EmployeePosition'];

    $response = $this->EmployeePosition->validSave($employee_position);

    if ($response['ok'] == true) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Position has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Position', 'Edit'); 
    
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Employee Position already exists.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function delete($id = null) {

    if ($this->EmployeePosition->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg' => 'Employee Position has been deleted.',

        'data' => $id

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Position', 'Delete'); 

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
