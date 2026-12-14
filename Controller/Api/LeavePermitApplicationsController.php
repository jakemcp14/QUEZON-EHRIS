<?php

class LeavePermitApplicationsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  //   public $uses = array(

  //   'LeavePermitApplication'

  // );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['condition'] = '';

    if(isset($this->request->query['date'])) {

    $date = date('Y-m-d', strtotime($this->request->query['date']));

    $conditions['condition'] = "AND LeavePermitApplication.date_filed = '$date'"; 

    $trigerred = 1;

    }

    $conditions = array();

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND LeavePermitApplication.employeeId = '$employeeId'"; 

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LeavePermitApplication.date_filed = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeavePermitApplication.date_filed >= '$start' AND LeavePermitApplication.date_filed <= '$end'";

    }

    $this->paginate = array('LeavePermitApplication'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('LeavePermitApplication');

    // var_dump($tmpData);

    //transform data

    $plantilla_array = array();
    
    foreach ($tmpData as $data) {

      $plantilla_array[]=array(

        'id'             => $data['LeavePermitApplication']['id'],

        'refference'     => $data['LeavePermitApplication']['refference'],

        'name'           => $data['LeavePermitApplication']['name'],

        'designation'    => $data['LeavePermitApplication']['designation'],

        'emp_num'        => $data['LeavePermitApplication']['emp_num'],

        'reason_for_leaving'        => $data['LeavePermitApplication']['reason_for_leaving'],

        'date_filed'     => date('m/d/Y',strtotime($data['LeavePermitApplication']['date_filed'])), 

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$plantilla_array,

        'paginator'=>$this->request->params['paging']['LeavePermitApplication']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function add(){

    $permitleavestation = $this->request->data['LeavePermitApplication'];
    
    $permitleavestation['employeeId'] = $this->Session->read('Auth.User.employeeId');

    $permitleavestation['employeeNumberId'] = $this->Session->read('Auth.User.employeeNumberId');

    $permitleavestation['work_contact_noId'] = $this->Session->read('Auth.User.work_contact_noId');

    $permitleavestation['designationId'] = $this->Session->read('Auth.User.designationId');

    $permitleavestation['date_filed'] = isset($permitleavestation['date_filed']) ? date('Y-m-d', strtotime($this->request->data['LeavePermitApplication']['date_filed'])) : null;

    $permitleavestation['date_from'] = isset($permitleavestation['date_from']) ? date('Y-m-d', strtotime($this->request->data['LeavePermitApplication']['date_from'])) : null;

    $permitleavestation['date_to'] = isset($permitleavestation['date_to']) ? date('Y-m-d', strtotime($this->request->data['LeavePermitApplication']['date_to'])) : null;

   if($this->LeavePermitApplication->save($permitleavestation)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Permit toLeave Station has been saved.',
      
      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Permit to Leave Station cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
 }
  
  public function view($id = null){

    $data = $this->LeavePermitApplication->findById($id);

    $data['LeavePermitApplication']['date_filed'] = !is_null($data['LeavePermitApplication']['date_filed'])? date('m/d/Y', strtotime($data['LeavePermitApplication']['date_filed'])):null;

    $data['LeavePermitApplication']['date_from'] = !is_null($data['LeavePermitApplication']['date_from'])? date('m/d/Y', strtotime($data['LeavePermitApplication']['date_from'])):null;

    $data['LeavePermitApplication']['date_to'] = !is_null($data['LeavePermitApplication']['date_to'])? date('m/d/Y', strtotime($data['LeavePermitApplication']['date_to'])):null;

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

    $permitleavestation = $this->request->data['LeavePermitApplication'];
    
    $permitleavestation['employeeId'] = $this->Session->read('Auth.User.employeeId');

    $permitleavestation['employeeNumberId'] = $this->Session->read('Auth.User.employeeNumberId');

    $permitleavestation['work_contact_noId'] = $this->Session->read('Auth.User.work_contact_noId');

    $permitleavestation['designationId'] = $this->Session->read('Auth.User.designationId');

    $permitleavestation['date_filed'] = isset($permitleavestation['date_filed']) ? date('Y-m-d', strtotime($this->request->data['LeavePermitApplication']['date_filed'])) : null;

    $permitleavestation['date_from'] = isset($permitleavestation['date_from']) ? date('Y-m-d', strtotime($this->request->data['LeavePermitApplication']['date_from'])) : null;

    $permitleavestation['date_to'] = isset($permitleavestation['date_to']) ? date('Y-m-d', strtotime($this->request->data['LeavePermitApplication']['date_to'])) : null;

   if($this->LeavePermitApplication->save($permitleavestation)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Permit Leave Station has been updated.',
      
      );

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Permit Leave Station cannot be updated!',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    if ($this->LeavePermitApplication->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'deleted!',

        'data' =>$id,

      );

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