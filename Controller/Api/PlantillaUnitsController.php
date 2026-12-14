<?php

class PlantillaUnitsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PlantillaUnit'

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

      $conditions['date'] = " AND DATE(PlantillaUnit.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PlantillaUnit.date) >= '$start' AND DATE(PlantillaUnit.date) <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PlantillaUnit'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaUnit');

    //transform data

    $plantilla_array = array();
    
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $tmp = $data['PlantillaUnit'];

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

      'paginator'=>$this->request->params['paging']['PlantillaUnit']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $PlantillaUnit = $this->request->data['PlantillaUnit'];

    $PlantillaUnit['date'] = !empty($PlantillaUnit['date']) ? date('Y-m-d', strtotime($this->request->data['PlantillaUnit']['date'])) : null;
   
    if($this->PlantillaUnit->save($PlantillaUnit)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Unit has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Unit', 'Add'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Unit cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->PlantillaUnit->find('first',array(  

      'conditions' => array(

         'PlantillaUnit.id'        => $id,

         'PlantillaUnit.visible'   => true,

      )

    ));

    $data['PlantillaUnit']['date'] = !is_null($data['PlantillaUnit']['date'])? date('m/d/Y', strtotime($data['PlantillaUnit']['date'])):null;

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

    $PlantillaUnit = $this->request->data['PlantillaUnit'];

    $PlantillaUnit['date'] = !empty($PlantillaUnit['date']) ? date('Y-m-d', strtotime($this->request->data['PlantillaUnit']['date'])) : null;
   
    if($this->PlantillaUnit->save($PlantillaUnit)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Unit has beed successfully updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Unit', 'Edit'); 


    }   else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Unit cannot be update this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    if ($this->PlantillaUnit->hide($id)){

      $response = array(

        'ok' => true,

        'msg' => 'Unit has beed successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office', 'Delete'); 

    }else {

      $response = array(

        'ok' => false,

        'msg' => 'Unit cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }
  
}