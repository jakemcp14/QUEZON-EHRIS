<?php

class VehiclesController extends AppController {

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

      $conditions['condition'] = "AND Vehicle.date = '$date'"; 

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

      $conditions['date'] = "AND Vehicle.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Vehicle.date >= '$start' AND Vehicle.date <= '$end'";

    }


    $this->paginate = array('Vehicle'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Vehicle');

    //transform data

    $plantilla_array = array();
    
    foreach ($tmpData as $data) {

      $plantilla_array[]=array(

        'id'         => $data['Vehicle']['id'],

        'plate_no'   => properCase($data['Vehicle']['plate_no']),

        'type'       => $data['Vehicle']['type'], 

      );

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>$plantilla_array,

      'paginator'=>$this->request->params['paging']['Vehicle']

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Vehicle', 'Index'); 

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $data = $this->request->data['Vehicle'];
   
    if($this->Vehicle->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Vehicle has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vehicle', 'Add'); 


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Vehicle cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->Vehicle->find('first',array(  

       'conditions'     => array(

       'Vehicle.id'        => $id,

       'Vehicle.visible'   => true,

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

    $data = $this->request->data['Vehicle'];

    if($this->Vehicle->save($data)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Vehicle has been updated.',
      
      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Vehicle', 'Edit'); 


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

    if ($this->Vehicle->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'Vehicle has been deleted!',

      'data' =>$id,

      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Vehicle', 'Delete'); 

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