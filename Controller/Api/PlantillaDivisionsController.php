<?php

class PlantillaDivisionsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'PlantillaDivision'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionPrint = "";

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PlantillaDivision.date = '$date'"; 

      $conditionPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PlantillaDivision.date >= '$start' AND PlantillaDivision.date <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }


    $this->paginate = array('PlantillaDivision'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaDivision');

    //transform data

    $plantilla_array = array();
    
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $plantilla_array[]=array(

          'id'             => $data['PlantillaDivision']['id'],

          'name'           => properCase($data['PlantillaDivision']['name']),

          'date'           => date('m/d/Y',strtotime($data['PlantillaDivision']['date'])), 

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $plantilla_array,

      'conditionPrint' => $conditionPrint,

      'paginator' => $this->request->params['paging']['PlantillaDivision']

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Division', 'Index'); 

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function add(){

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaDivision']['date']));

    $this->request->data['PlantillaDivision']['date'] = $date;

    $plantilladivision = $this->request->data['PlantillaDivision'];

    // var_dump($plantillas);
   
    if($this->PlantillaDivision->save($plantilladivision)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Division has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Division', 'Add'); 


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Division cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
}
  
  public function view($id = null){

    $data = $this->PlantillaDivision->find('first',array(  

         'conditions'     => array(

         'PlantillaDivision.id'        => $id,

         'PlantillaDivision.visible'   => true,

        )

    ));

    $data['PlantillaDivision']['date'] = !is_null($data['PlantillaDivision']['date'])? date('m/d/Y', strtotime($data['PlantillaDivision']['date'])):null;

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

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaDivision']['date']));

    $this->request->data['PlantillaDivision']['date'] = $date;

    $plantilladivision = $this->request->data['PlantillaDivision'];


   if($this->PlantillaDivision->save($plantilladivision)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Updated.',
      
      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Division', 'Edit'); 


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

    if ($this->PlantillaDivision->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'deleted!',

      'data' =>$id,

      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Division', 'Delete'); 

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