<?php

class SelfPascoApplicationsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'SelfPascoApplication',

    'PlantillaOffice',

    'PascoApplication'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['condition'] = '';

    if(isset($this->request->query['date'])) {

    $date = date('Y-m-d', strtotime($this->request->query['date']));

    $conditions['condition'] = "AND PascoApplication.date_filed = '$date'"; 

    $trigerred = 1;

    }

    $conditions = array();

    $conditionsPrint = "";

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND PascoApplication.employee_id = '$employeeId'"; 

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PascoApplication.date_filed = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PascoApplication.date_filed >= '$start' AND PascoApplication.date_filed <= '$end'";

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      if ($this->request->query['status'] == 'pending') {

        $conditions['status'] = "AND PascoApplication.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND PascoApplication.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND PascoApplication.approve = 2";

      }

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $this->paginate = array('PascoApplication'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PascoApplication');

    // var_dump($tmpData);

    //transform data

    $pasco = array();
    
    foreach ($tmpData as $data) {

      $pasco[]=array(

          'id'               => $data['PascoApplication']['id'],

          'ref_no'           => $data['PascoApplication']['ref_no'],

          'approve'          => $data['PascoApplication']['approve'],

          'employee_name'    => $data['PascoApplication']['employee_name'],

          'employee_number'  => $data['PascoApplication']['employee_number'],

          'purpose'          => $data['PascoApplication']['purpose'],

          'designation'      => $data['PascoApplication']['designation'],

          'destination'      => $data['PascoApplication']['destination'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'       => date('m/d/Y',strtotime($data['PascoApplication']['date_filed'])),

          'date_departure'   => date('m/d/Y',strtotime($data['PascoApplication']['departure_date'])), 

          'date_return'      => date('m/d/Y',strtotime($data['PascoApplication']['return_date'])),  
      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$pasco,

        'conditionsPrint'=>$conditionsPrint,

        'paginator'=>$this->request->params['paging']['PascoApplication']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $data = $this->request->data['PascoApplication'];
    
    $data['employeeId'] = $this->Session->read('Auth.User.employeeId');

    $data['employeeNumberId'] = $this->Session->read('Auth.User.employeeNumberId');

    $data['work_contact_noId'] = $this->Session->read('Auth.User.work_contact_noId');

    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($this->request->data['PascoApplication']['date_filed'])) : null;

    $data['departure_date'] = isset($data['departure_date']) ? date('Y-m-d', strtotime($this->request->data['PascoApplication']['departure_date'])) : null;

    $data['return_date'] = isset($data['return_date']) ? date('Y-m-d', strtotime($this->request->data['PascoApplication']['return_date'])) : null;

   if($this->PascoApplication->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Application has been saved.',
      
      );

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

    $data = $this->PascoApplication->find('first',array(

      //   'contain'    => array(

      //   'PlantillaOffice' => array('name')


      // ),

        'conditions' => array(

        'PascoApplication.id'    => $id,

        'PascoApplication.visible' => true,

        )

    ));

    $data['PascoApplication']['date_filed'] = !is_null($data['PascoApplication']['date_filed'])? date('m/d/Y', strtotime($data['PascoApplication']['date_filed'])):null;

    $data['PascoApplication']['departure_date'] = !is_null($data['PascoApplication']['departure_date'])? date('m/d/Y', strtotime($data['PascoApplication']['departure_date'])):null;

    $data['PascoApplication']['return_date'] = !is_null($data['PascoApplication']['return_date'])? date('m/d/Y', strtotime($data['PascoApplication']['return_date'])):null;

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

    $data = $this->request->data['PascoApplication'];
    
    $data['employeeId'] = $this->Session->read('Auth.User.employeeId');

    $data['employeeNumberId'] = $this->Session->read('Auth.User.employeeNumberId');

    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($this->request->data['PascoApplication']['date_filed'])) : null;

    $data['departure_date'] = isset($data['departure_date']) ? date('Y-m-d', strtotime($this->request->data['PascoApplication']['departure_date'])) : null;

    $data['return_date'] = isset($data['return_date']) ? date('Y-m-d', strtotime($this->request->data['PascoApplication']['return_date'])) : null;

   if($this->PascoApplication->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Application has been updated.',
      
      );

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

    if ($this->PascoApplication->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Application has been deleted.',

        'data' =>$id,

      );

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