<?php

class PasswordRequestsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('add');

  }

    public $uses = array(

    'PasswordRequest'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = $this->request->query['date'];

      $conditions['date'] = "AND DATE(PasswordRequest.created) = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(PasswordRequest.created) >= '$start' AND DATE(PasswordRequest.created) <= '$end'";

    }

    $this->paginate = array('PasswordRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PasswordRequest');

    //transform data

    $password_request_array = array();
    
    foreach ($tmpData as $data) {

      $password_request_array[]=array(

        'id'             => $data['PasswordRequest']['id'],

        'emp_num'        => properCase($data['PasswordRequest']['emp_num']),

        'email'          => ($data['PasswordRequest']['email']),

        'status'          => ($data['PasswordRequest']['status']),

        'contact'        => ($data['PasswordRequest']['contact']),

        'date'           => date('m/d/Y',strtotime($data['PasswordRequest']['created'])), 

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$password_request_array,

        'paginator'=>$this->request->params['paging']['PasswordRequest']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function add(){

    // $date = date('Y-m-d', strtotime($this->request->data['PasswordRequest']['date']));

    // $this->request->data['PasswordRequest']['date'] = $date;

    $passwordrequest = $this->request->data['PasswordRequest'];

    // var_dump($plantillas);
   
    if($this->PasswordRequest->save($passwordrequest)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Request has been saved.',
      
      );


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Request cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->PasswordRequest->find('first',array(  

         'conditions'     => array(

         'PasswordRequest.id'        => $id,

         'PasswordRequest.visible'   => true,

        )

    ));

    $data['PasswordRequest']['created'] = !is_null($data['PasswordRequest']['created'])? date('m/d/Y', strtotime($data['PasswordRequest']['created'])):null;

    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

      // 'data_' =>$data_

    );

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

  public function edit($id = null){

    $date = date('Y-m-d', strtotime($this->request->data['PasswordRequest']['date']));

    $this->request->data['PasswordRequest']['date'] = $date;

    $passwordrequest = $this->request->data['PasswordRequest'];


   if($this->PasswordRequest->save($passwordrequest)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Updated.',
      
      );


    }   else {

      $response = array(

      'ok' =>false,

      'msg'=> 'not updated!',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

  public function delete($id = null){

    if ($this->PasswordRequest->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'deleted!',

      'data' =>$id,

      );

    }else {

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

  public function api_approve($id = null){

    $this->PasswordRequest->query("

      UPDATE 

        password_requests

      SET 

        status = 1

      WHERE 

        id = '$id'

    ");

    $response = array(

      'response'=>true,

      'message'=>'approve request'

    );

    // $this->loadModel('UserLog');

    // $this->UserLog->addLogs('PasswordRequest', 'Approve');
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $this->PasswordRequest->query("

      UPDATE 

        password_requests

      SET 

        status = 2

      WHERE 

        id = '$id'

    ");

    $response = array(

      'response'=>true,

      'message'=>'disapprove request'

    );

    // $this->loadModel('UserLog');

    // $this->UserLog->addLogs('PasswordRequest', 'Approve');
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }    
}