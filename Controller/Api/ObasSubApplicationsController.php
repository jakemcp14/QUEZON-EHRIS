<?php

class ObasSubApplicationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'ObasApplication',

    'ObasSubApplication',

    'PlantillaOffice',

    'Employee',

    'UserLog'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND ObasApplication.date_filed = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND ObasApplication.date_filed >= '$start' AND ObasApplication.date_filed <= '$end'";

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

        $conditions['status'] = "AND ObasApplication.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND ObasApplication.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND ObasApplication.approve = 2";

      }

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

          'designation'    => $data['ObasApplication']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'     => date('m/d/Y',strtotime($data['ObasApplication']['date_filed'])),

          'date_departure' => date('m/d/Y',strtotime($data['ObasApplication']['date_departure'])), 

          'date_return'    => date('m/d/Y',strtotime($data['ObasApplication']['date_return'])),  

        );

      }

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$obas,

        'paginator'=>$this->request->params['paging']['ObasApplication']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $data = $this->request->data['ObasApplication'];
    
    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_filed'])) : null;

    $data['date_departure'] = isset($data['date_departure']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_departure'])) : null;

    $data['date_return'] = isset($data['date_return']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_return'])) : null;

   if($this->ObasApplication->save($data)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'OBAS Application has been Saved!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('OBAS Application', 'Add',$data['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'OBAS Application cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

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

    $data = $this->request->data['ObasApplication'];
    
    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_filed'])) : null;

    $data['date_departure'] = isset($data['date_departure']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_departure'])) : null;

    $data['date_return'] = isset($data['date_return']) ? date('Y-m-d', strtotime($this->request->data['ObasApplication']['date_return'])) : null;

   if($this->ObasApplication->save($data)) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'OBAS Application has been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('OBAS Application', 'Edit',$data['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'OBAS Application cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ObasApplication->findById($id);

    if($this->ObasApplication->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'OBAS Application has been Successfully Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('OBAS Application', 'Delete',$main['ObasApplication']['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'OBAS Application cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->ObasApplication->findById($id);

    $employee = $this->Employee->findById($app['ObasApplication']['employee_id']);

    $user = $this->ObasApplication->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->ObasApplication->create();

    if($this->ObasApplication->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Application has been approved.'

      );

      $to = @$employee['Employee']['personal_email'];

      $subject = "OBAS STATUS";
      
      $txt = "OBAS application ". $app['ObasApplication']['reference']. " has been approved by ".$this->Session->read('Auth.User.name');
      
      $headers = "From: ehrisquezonpalawan@mycreativepanda.ph" . "\r\n" .
      "CC:";

      mail($to,$subject,$txt,$headers);

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('OBAS Application', 'Approved',@$app['ObasApplication']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'OBAS Application coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->ObasApplication->findById($id);

    $employee = $this->Employee->findById($app['ObasApplication']['employee_id']);

    $user = $this->ObasApplication->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $this->ObasApplication->create();

    if($this->ObasApplication->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Application has been disapproved.'

      );

      $to = @$employee['Employee']['personal_email'];
      
      $subject = "OBAS STATUS";
      
      $txt = "OBAS application ". @$app['ObasApplication']['reference']. " has been disapproved by ".@$this->Session->read('Auth.User.name');
      
      $headers = "From: ehrisquezonpalawan@mycreativepanda.ph" . "\r\n" .
      "CC:";

      mail($to,$subject,$txt,$headers);

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('OBAS Application', 'Disapproved',@$app['ObasApplication']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'OBAS Application coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

