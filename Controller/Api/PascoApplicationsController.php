<?php

class PascoApplicationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'PascoApplication',

    'Employee',

    'UserLog'

  );

  public function index(){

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

      $conditions['date'] = "AND PascoApplication.date_filed = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PascoApplication.date_filed >= '$start' AND PascoApplication.date_filed <= '$end'";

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

        $conditions['status'] = "AND PascoApplication.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND PascoApplication.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND PascoApplication.approve = 2";

      }

    }

    $this->paginate = array('PascoApplication'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PascoApplication');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $datas[] = array(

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

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'paginator'=>$this->request->params['paging']['PascoApplication']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $data = $this->request->data['PascoApplication'];

    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($data['date_filed'])) : null;

    $data['departure_date'] = isset($data['departure_date']) ? date('Y-m-d', strtotime($data['departure_date'])) : null;

    $data['return_date'] = isset($data['return_date']) ? date('Y-m-d', strtotime($data['return_date'])) : null;

   if($this->PascoApplication->save($data)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PASCO Application', 'Add',$data['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->PascoApplication->find('first',array(

      'conditions' => array(

        'PascoApplication.id'    => $id,

        'PascoApplication.visible' => true,

      )

    ));

    $data['PascoApplication']['date_filed'] = date('m/d/Y', strtotime($data['PascoApplication']['date_filed']));

    $data['PascoApplication']['departure_date'] = date('m/d/Y h:i:s A', strtotime($data['PascoApplication']['departure_date']));

    $data['PascoApplication']['return_date'] = date('m/d/Y h:i:s A', strtotime($data['PascoApplication']['return_date']));

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $data = $this->request->data['PascoApplication'];

    $data['date_filed'] = isset($data['date_filed']) ? date('Y-m-d', strtotime($data['date_filed'])) : null;

    $data['departure_date'] = isset($data['departure_date']) ? date('Y-m-d', strtotime($data['departure_date'])) : null;

    $data['return_date'] = isset($data['return_date']) ? date('Y-m-d', strtotime($data['return_date'])) : null;

   if($this->PascoApplication->save($data)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PASCO Application', 'Edit',$data['ref_no']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PascoApplication->findById($id);

    if($this->PascoApplication->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PASCO Application', 'Delete',@$main['PascoApplication']['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->PascoApplication->findById($id);

    $employee = $this->Employee->findById($app['PascoApplication']['employee_id']);

    $user = $this->PascoApplication->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PascoApplication->create();

    if($this->PascoApplication->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Application has been approved.'

      );

      $to = @$employee['Employee']['personal_email'];

      $subject = "PASCO APPLICATION STATUS";
      
      $txt = "PASCO application ". $app['PascoApplication']['ref_no']. " has been approved by ".$this->Session->read('Auth.User.name');
      
      $headers = "From: ehrisquezonpalawan@mycreativepanda.ph" . "\r\n" .
      "CC:";

      mail($to,$subject,$txt,$headers);

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PASCO Application', 'Approved',@$app['PascoApplication']['ref_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'PASCO Application coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->PascoApplication->findById($id);

    $employee = $this->Employee->findById($app['PascoApplication']['employee_id']);

    $user = $this->PascoApplication->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PascoApplication->create();

    if($this->PascoApplication->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Application has been disapproved.'

      );

      $to = @$employee['Employee']['personal_email'];
      
      $subject = "PASCO APPLICATION STATUS";
      
      $txt = "PASCO application ". @$app['PascoApplication']['ref_no']. " has been disapproved by ".@$this->Session->read('Auth.User.name');
      
      $headers = "From: ehrisquezonpalawan@mycreativepanda.ph" . "\r\n" .
      "CC:";

      mail($to,$subject,$txt,$headers);

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PASCO Application', 'Disapproved',@$app['PascoApplication']['ref_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'PASCO Application coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}


