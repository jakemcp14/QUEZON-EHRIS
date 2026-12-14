<?php

class PlantillaOfficesController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'PlantillaOffice'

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

      $conditions['date'] = "AND PlantillaOffice.date = '$date'"; 

      $conditionPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PlantillaOffice.date >= '$start' AND PlantillaOffice.date <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PlantillaOffice'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PlantillaOffice');

    //transform data

    $plantilla_array = array();
    
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $plantilla_array[]=array(

          'id'             => $data['PlantillaOffice']['id'],

          'name'           => properCase($data['PlantillaOffice']['name']),

          'certify'        => $data['PlantillaOffice']['certify'],

          'approver'       => $data['PlantillaOffice']['approver'],

          'confirmee'      => $data['PlantillaOffice']['confirmee'],

          'date'           => date('m/d/Y',strtotime($data['PlantillaOffice']['date'])), 

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $plantilla_array,

      'conditionPrint' => $conditionPrint,

      'paginator' => $this->request->params['paging']['PlantillaOffice']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaOffice']['date']));

    $this->request->data['PlantillaOffice']['date'] = $date;

    $plantillaoffice = $this->request->data['PlantillaOffice'];

    // var_dump($plantillas);
   
    if($this->PlantillaOffice->save($plantillaoffice)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Office has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office', 'Add'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Office cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
}
  
  public function view($id = null){

    $data = $this->PlantillaOffice->find('first',array(  

         'conditions'     => array(

         'PlantillaOffice.id'        => $id,

         'PlantillaOffice.visible'   => true,

        )

    ));

    $data['PlantillaOffice']['date'] = !is_null($data['PlantillaOffice']['date'])? date('m/d/Y', strtotime($data['PlantillaOffice']['date'])):null;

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

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaOffice']['date']));

    $this->request->data['PlantillaOffice']['date'] = $date;

    $plantillaoffice = $this->request->data['PlantillaOffice'];


   if($this->PlantillaOffice->save($plantillaoffice)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office', 'Edit'); 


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

    if ($this->PlantillaOffice->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'deleted!',

      'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office', 'Delete'); 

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