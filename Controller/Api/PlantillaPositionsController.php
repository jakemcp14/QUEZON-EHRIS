<?php

class PlantillaPositionsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'PlantillaPosition'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;


    $conditions['condition'] = '';

    if(isset($this->request->query['date'])) {

    $date = date('Y-m-d', strtotime($this->request->query['date']));

    $conditions['condition'] = "AND PlantillaPosition.date = '$date'"; 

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

      $conditions['date'] = "AND PlantillaPosition.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PlantillaPosition.date >= '$start' AND PlantillaPosition.date <= '$end'";

    }

    $this->paginate = array('PlantillaPosition'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaPosition');

    //transform data

    $plantilla_array = array();
    
    foreach ($tmpData as $data) {

      $plantilla_array[]=array(

        'id'             => $data['PlantillaPosition']['id'],

        'name'           => $data['PlantillaPosition']['name'],

        'item_number'    => $data['PlantillaPosition']['item_number'],

        'date'           => date('m/d/Y',strtotime($data['PlantillaPosition']['date'])),  

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$plantilla_array,

        'paginator'=>$this->request->params['paging']['PlantillaPosition']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->PlantillaPosition->find('first',array(  

      'contain' => array(
        
        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true

          ),

        ),
        
        'PlantillaSalarySchedule' => array(

          'conditions' => array(

            'PlantillaSalarySchedule.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PlantillaPosition.id' => $id,

        'PlantillaPosition.visible' => true,

      )

    ));

    $data['PlantillaPosition']['date'] = !is_null($data['PlantillaPosition']['date'])? date('m/d/Y', strtotime($data['PlantillaPosition']['date'])):null;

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

  public function add(){

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaPosition']['date']));

    $this->request->data['PlantillaPosition']['date'] = $date;

    $plantillaposition = $this->request->data['PlantillaPosition'];

    // var_dump($plantillas);
   
    if($this->PlantillaPosition->save($plantillaposition)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Position has been saved.',
      
      );


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Position cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }

  public function edit($id = null){

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaPosition']['date']));

    $this->request->data['PlantillaPosition']['date'] = $date;

    $plantillaposition = $this->request->data['PlantillaPosition'];

   if($this->PlantillaPosition->save($plantillaposition)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Position has beed successfully updated.',
      
      );


    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Position cannot be updated this time.',

        'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    if ($this->PlantillaPosition->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Position has beed successfully deleted',

        'data' =>$id,

      );

    }else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Position cannot be deleted this time.',

      'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

}