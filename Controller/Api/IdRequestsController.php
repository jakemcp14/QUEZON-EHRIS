<?php

class IdRequestsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'IdRequest'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['condition'] = '';

    if(isset($this->request->query['date'])) {

    $date = date('Y-m-d', strtotime($this->request->query['date']));

    $conditions['condition'] = "AND LeaveApplication.date_filed = '$date'"; 

    $trigerred = 1;

    }

    // $conditions = array();

    // $conditions['employeeId'] = '';

    // $employeeId = $this->Session->read('Auth.User.employeeId');

    // $conditions['employeeId'] = "AND LeaveApplication.employeeId = '$employeeId'"; 

    // $conditions['search'] = '';

    // if (isset($this->request->query['search'])){

    //   $search = $this->request->query['search'];

    //   $conditions['search'] = $search;

    // }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LeaveApplication.date_filed = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeaveApplication.date_filed >= '$start' AND LeaveApplication.date_filed <= '$end'";

    }

    $this->paginate = array('IdRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('IdRequest');

    // var_dump($tmpData);

    //transform data

    $id_request = array();
    
    foreach ($tmpData as $data) {

      $id_request[]=array(

        'id'             => $data['IdRequest']['id'],

        'name'           => $data['IdRequest']['name'],

        'designation'    => $data['IdRequest']['designation'],

        'emp_num'        => $data['IdRequest']['emp_num'],

        'contact'        => $data['IdRequest']['contact'],

        'contact_person'         => $data['IdRequest']['contact_person'],

        'sss'   => $data['IdRequest']['sss'],

        'pagIbig'   => $data['IdRequest']['pagIbig'],

        'tin'   => $data['IdRequest']['tin'],

        'philHealth'   => $data['IdRequest']['philHealth'],

        'date'     => date('m/d/Y',strtotime($data['IdRequest']['created'])), 

        'birthdate'     => date('m/d/Y',strtotime($data['IdRequest']['date_of_birth'])), 


      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$id_request,

        'paginator'=>$this->request->params['paging']['IdRequest']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function add(){

    $idRequest = $this->request->data['IdRequest'];
    
    $idRequest['employeeId'] = $this->Session->read('Auth.User.employeeId');

    $idRequest['employeeNumberId'] = $this->Session->read('Auth.User.employeeNumberId');

    // var_dump($leaveapplication['employeeNumberId']);

    $idRequest['work_contact_noId'] = $this->Session->read('Auth.User.work_contact_noId');

    $idRequest['designationId'] = $this->Session->read('Auth.User.designationId');

    $idRequest['date_of_birth'] = isset($idRequest['date_of_birth']) ? date('Y-m-d', strtotime($this->request->data['IdRequest']['date_of_birth'])) : null;

   if($this->IdRequest->save($idRequest)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Identification Card has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Id Request', 'Add',$idRequest['emp_num']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Identification Card cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
 }
  
  public function view($id = null){

    $data = $this->IdRequest->findById($id);

    $data['IdRequest']['date_of_birth'] = !is_null($data['IdRequest']['date_of_birth'])? date('m/d/Y', strtotime($data['IdRequest']['date_of_birth'])):null;

    $data['IdRequest']['created'] = !is_null($data['IdRequest']['created'])? date('m/d/Y', strtotime($data['IdRequest']['created'])):null;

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

    $idRequest = $this->request->data['IdRequest'];
    
    $idRequest['employeeId'] = $this->Session->read('Auth.User.employeeId');

    $idRequest['employeeNumberId'] = $this->Session->read('Auth.User.employeeNumberId');

    $idRequest['work_contact_noId'] = $this->Session->read('Auth.User.work_contact_noId');

    $idRequest['designationId'] = $this->Session->read('Auth.User.designationId');

    $idRequest['date_of_birth'] = isset($idRequest['date_of_birth']) ? date('Y-m-d', strtotime($this->request->data['IdRequest']['date_of_birth'])) : null;

    $idRequest['created'] = isset($idRequest['created']) ? date('Y-m-d', strtotime($this->request->data['IdRequest']['created'])) : null;

   if($this->IdRequest->save($idRequest)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Identification Card has been updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Id Request', 'Edit',$idRequest['emp_num']);

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Identification Card cannot be updated!',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->IdRequest->findById($id);

    if ($this->IdRequest->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Identification Card has been Delete!',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Id Request', 'Delete',$main['IdRequest']['emp_num']);

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Identification Card cannot be Deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }
}