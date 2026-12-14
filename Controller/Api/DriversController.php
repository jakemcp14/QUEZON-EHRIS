<?php

class DriversController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['condition'] = '';

    if(isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['condition'] = "AND Driver.date = '$date'"; 

      $trigerred = 1;

    }

    $conditions = array();

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Driver.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Driver.date >= '$start' AND Driver.date <= '$end'";

    }


    $this->paginate = array('Driver'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Driver');

    //transform data

    $plantilla_array = array();
    
    foreach ($tmpData as $data) {

      $plantilla_array[]=array(

        'id'     => $data['Driver']['id'],

        'name'   => properCase($data['Driver']['name']),

      );

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>$plantilla_array,

      'paginator'=>$this->request->params['paging']['Driver']

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Driver', 'Index'); 

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $data = $this->request->data['Driver'];
   
    if($this->Driver->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Driver has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Driver', 'Add'); 


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Driver cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->Driver->find('first',array(  

       'conditions'     => array(

       'Driver.id'        => $id,

       'Driver.visible'   => true,

      )

    ));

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

    $data = $this->request->data['Driver'];

    if($this->Driver->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Driver has been updated.',
      
      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Driver', 'Edit'); 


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

    if ($this->Driver->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'Driver has been deleted!',

      'data' =>$id,

      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Driver', 'Delete'); 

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
}