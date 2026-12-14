<?php

class TravelApplicationsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TravelApplication',

    'PlantillaOffice',

    'UserLog',

    'Employee'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = "";
    
    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND TravelApplication.employee_id = '$employeeId'"; 

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND TravelApplication.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND TravelApplication.date_filed >= '$start' AND TravelApplication.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }


    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id='.$position_id;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id='.$office_id;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      if ($this->request->query['status'] == 'pending') {

        $conditions['status'] = "AND TravelApplication.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND TravelApplication.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND TravelApplication.approve = 2";

      }

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $this->paginate = array('TravelApplication'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TravelApplication');

    // var_dump($tmpData);

    //transform data

    $plantilla_array = array();
    
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $plantilla_array[] = array(

          'id'            => $data['TravelApplication']['id'],

          'reference'     => $data['TravelApplication']['reference'],

          'approve'       => $data['TravelApplication']['approve'],

          'name'          => $data['TravelApplication']['employee_name'],

          'emp_num'       => $data['TravelApplication']['emp_num'],

          'purpose'       => $data['TravelApplication']['purpose'],

          'designation'     => $data['TravelApplication']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'    => date('m/d/Y',strtotime($data['TravelApplication']['date_filed'])), 

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>$plantilla_array,

      'conditionsPrint'=>$conditionsPrint,

      'paginator'=>$this->request->params['paging']['TravelApplication']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function add(){

    $travelapplication = $this->request->data['TravelApplication'];
    
    $travelapplication['employee_id'] = $this->Session->read('Auth.User.employeeId');

    $travelapplication['date_filed'] = isset($travelapplication['date_filed']) ? date('Y-m-d', strtotime($this->request->data['TravelApplication']['date_filed'])) : null;

    $travelapplication['date_departure'] = isset($travelapplication['date_departure']) ? date('Y-m-d', strtotime($this->request->data['TravelApplication']['date_departure'])) : null;

    $travelapplication['date_return'] = isset($travelapplication['date_return']) ? date('Y-m-d', strtotime($this->request->data['TravelApplication']['date_return'])) : null;

   if($this->TravelApplication->save($travelapplication)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Travel Order Application has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Travel Order Application', 'Add',$travelapplication['reference']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Travel Application cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
 }
  
  public function view($id = null){

    $data = $this->TravelApplication->find('first',array(

      // 'contain'    => array(

      //   'PlantillaOffice' => array('name')


      // ),

      'conditions' => array(

        'TravelApplication.id'    => $id,

        'TravelApplication.visible' => true,

      )

    ));

    $data['TravelApplication']['date_filed'] = !is_null($data['TravelApplication']['date_filed'])? date('m/d/Y', strtotime($data['TravelApplication']['date_filed'])):null;

    $data['TravelApplication']['date_departure'] = !is_null($data['TravelApplication']['date_departure'])? date('m/d/Y', strtotime($data['TravelApplication']['date_departure'])):null;

    $data['TravelApplication']['date_return'] = !is_null($data['TravelApplication']['date_return'])? date('m/d/Y', strtotime($data['TravelApplication']['date_return'])):null;

    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

    );

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function edit($id = null){

    $travelapplication = $this->request->data['TravelApplication'];
  
    $travelapplication['date_filed'] = isset($travelapplication['date_filed']) ? date('Y-m-d', strtotime($this->request->data['TravelApplication']['date_filed'])) : null;

    $travelapplication['date_departure'] = isset($travelapplication['date_departure']) ? date('Y-m-d', strtotime($this->request->data['TravelApplication']['date_departure'])) : null;

    $travelapplication['date_return'] = isset($travelapplication['date_return']) ? date('Y-m-d', strtotime($this->request->data['TravelApplication']['date_return'])) : null;

   if($this->TravelApplication->save($travelapplication)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Travel Application has been updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Travel Order Application', 'Edit',$travelapplication['reference']);

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Travel Application cannot be updated!',

        'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TravelApplication->findById($id);

    if ($this->TravelApplication->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'deleted!',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Travel Order Application', 'Delete',$main['TravelApplication']['reference']);

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'not deleted!',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }
  
}