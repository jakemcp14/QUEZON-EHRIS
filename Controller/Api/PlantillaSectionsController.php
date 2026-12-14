<?php

class PlantillaSectionsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'PlantillaSection'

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

      $conditions['date'] = "AND PlantillaSection.date = '$date'"; 

      $conditionPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PlantillaSection.date >= '$start' AND PlantillaSection.date <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PlantillaSection'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaSection');

    //transform data

    $plantilla_array = array();
    
    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $plantilla_array[]=array(

          'id'             => $data['PlantillaSection']['id'],

          'name'           => properCase($data['PlantillaSection']['name']),

          'date'           => date('m/d/Y',strtotime($data['PlantillaSection']['date'])), 

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $plantilla_array,

      'conditionPrint' => $conditionPrint,

      'paginator' => $this->request->params['paging']['PlantillaSection']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function add(){

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaSection']['date']));

    $this->request->data['PlantillaSection']['date'] = $date;

    $plantillasection = $this->request->data['PlantillaSection'];

    // var_dump($plantillas);
   
    if($this->PlantillaSection->save($plantillasection)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Section has been saved.',
      
      );


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Section cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
}

  public function view($id = null){

    $data = $this->PlantillaSection->find('first',array(  

         'conditions'     => array(

         'PlantillaSection.id'        => $id,

         'PlantillaSection.visible'   => true,

        )

    ));

    $data['PlantillaSection']['date'] = !is_null($data['PlantillaSection']['date'])? date('m/d/Y', strtotime($data['PlantillaSection']['date'])):null;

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

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaSection']['date']));

    $this->request->data['PlantillaSection']['date'] = $date;

    $plantillasection = $this->request->data['PlantillaSection'];


   if($this->PlantillaSection->save($plantillasection)) {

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

    if ($this->PlantillaSection->hide($id)){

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
}