<?php

class ObasApplicationsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ObasApplication',

    'PlantillaOffice',

    'UserLog'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = "";

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND ObasApplication.employee_id = '$employeeId'"; 

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND ObasApplication.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date; 

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND ObasApplication.date_filed >= '$start' AND ObasApplication.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      if ($this->request->query['status'] == 'pending') {

        $conditions['status'] = "AND ObasApplication.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND ObasApplication.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND ObasApplication.approve = 2";

      }

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $this->paginate = array('ObasApplication'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('ObasApplication');

    $obas = array();
  
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $obas[] = array(

          'id'             => $data['ObasApplication']['id'],

          'reference'      => $data['ObasApplication']['reference'],

          'approve'        => $data['ObasApplication']['approve'],

          'employee_name'  => $data['ObasApplication']['employee_name'],

          'emp_num'        => $data['ObasApplication']['emp_num'],

          'purpose'        => $data['ObasApplication']['purpose'],

          'destination'    => $data['ObasApplication']['destination'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'designation'    => $data['ObasApplication']['designation'],

          'date_filed'     => date('m/d/Y',strtotime($data['ObasApplication']['date_filed'])),

          'date_departure' => date('m/d/Y',strtotime($data['ObasApplication']['date_departure'])), 

          'date_return'    => date('m/d/Y',strtotime($data['ObasApplication']['date_return'])),  

        );

      }

    }    
    

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>$obas,

      'conditionsPrint'=>$conditionsPrint,

      'paginator'=>$this->request->params['paging']['ObasApplication']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $data = $this->request->data['ObasApplication'];
    
    $data['employee_id'] = $this->Session->read('Auth.User.employeeId');

    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_filed'])) : null;

    $data['date_departure'] = isset($data['date_departure']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_departure'])) : null;

    $data['date_return'] = isset($data['date_return']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_return'])) : null;

   if($this->ObasApplication->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Application has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self OBAS Application', 'Add',$data['reference']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Application cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
 }
  
  public function view($id = null){

    $data = $this->ObasApplication->find('first',array(

      'conditions' => array(

        'ObasApplication.id'    => $id,

        'ObasApplication.visible' => true,

      )

    ));

    $data['ObasApplication']['date_filed'] = !is_null($data['ObasApplication']['date_filed'])? date('m/d/Y', strtotime($data['ObasApplication']['date_filed'])):null;

    $data['ObasApplication']['date_departure'] = !is_null($data['ObasApplication']['date_departure'])? date('m/d/Y', strtotime($data['ObasApplication']['date_departure'])):null;

    $data['ObasApplication']['date_return'] = !is_null($data['ObasApplication']['date_return'])? date('m/d/Y', strtotime($data['ObasApplication']['date_return'])):null;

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

    $data = $this->request->data['ObasApplication'];

    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_filed'])) : null;

    $data['date_departure'] = isset($data['date_departure']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_departure'])) : null;

    $data['date_return'] = isset($data['date_return']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_return'])) : null;

   if($this->ObasApplication->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Application has been updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self OBAS Application', 'Edit',$data['reference']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Application cannot be updated!',

        'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ObasApplication->findById($id);

    if ($this->ObasApplication->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Application has been deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self OBAS Application', 'Delete',$main['ObasApplication']['reference']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Application cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }
  
}