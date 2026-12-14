<?php

class PlantillaServicesController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PlantillaService'

  );

  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditionPrint = "";

    $conditions['Employee.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search='.$search;

    }
    
    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(PlantillaService.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PlantillaService.date) >= '$start' AND DATE(Employee.date) <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PlantillaService'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaService');

    //transform data

    $plantilla_array = array();
    
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $tmp = $data['PlantillaService'];

        $plantilla_array[] = array(

          'id'     => $tmp['id'],

          'name'   => properCase($tmp['name']),

          'date'   => date('m/d/Y',strtotime($tmp['date'])), 

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $plantilla_array,

      'conditionPrint' => $conditionPrint,

      'paginator'=>$this->request->params['paging']['PlantillaService']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $PlantillaService = $this->request->data['PlantillaService'];

    $PlantillaService['date'] = !empty($PlantillaService['date']) ? date('Y-m-d', strtotime($this->request->data['PlantillaService']['date'])) : null;
   
    if($this->PlantillaService->save($PlantillaService)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Service has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Service', 'Add'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Service cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->PlantillaService->find('first',array(  

      'conditions' => array(

         'PlantillaService.id'        => $id,

         'PlantillaService.visible'   => true,

      )

    ));

    $data['PlantillaService']['date'] = !is_null($data['PlantillaService']['date'])? date('m/d/Y', strtotime($data['PlantillaService']['date'])):null;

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

    $PlantillaService = $this->request->data['PlantillaService'];

    $PlantillaService['date'] = !empty($PlantillaService['date']) ? date('Y-m-d', strtotime($this->request->data['PlantillaService']['date'])) : null;
   
    if($this->PlantillaService->save($PlantillaService)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Service has beed successfully updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Service', 'Edit'); 


    }   else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Service cannot be update this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    if ($this->PlantillaService->hide($id)){

      $response = array(

        'ok' => true,

        'msg' => 'Service has beed successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office', 'Delete'); 

    }else {

      $response = array(

        'ok' => false,

        'msg' => 'Service cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }
  
}