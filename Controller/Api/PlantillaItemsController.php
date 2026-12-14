<?php

class PlantillaItemsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'PlantillaItem',

    'PlantillaPosition'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['condition'] = '';

    if(isset($this->request->query['date'])) {

    $date = date('Y-m-d', strtotime($this->request->query['date']));

    $conditions['condition'] = "AND PlantillaItem.date = '$date'"; 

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

      $conditions['date'] = "AND PlantillaItem.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PlantillaItem.date >= '$start' AND PlantillaItem.date <= '$end'";

    }

    $this->paginate = array('PlantillaItem'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaItem');

    //transform data

    $plantilla_array = array();
    
    foreach ($tmpData as $data) {

      $plantilla_array[]=array(

        'id'             => $data['PlantillaItem']['id'],

        'item_num'       => $data['PlantillaItem']['item_num'],

        'date'           => date('m/d/Y',strtotime($data['PlantillaItem']['date'])), 

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$plantilla_array,

        'paginator'=>$this->request->params['paging']['PlantillaItem']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaItem']['date']));

    $this->request->data['PlantillaItem']['date'] = $date;

    $plantillaitem = $this->request->data['PlantillaItem'];

    if($this->PlantillaItem->save($plantillaitem)) {

      $id = $this->PlantillaItem->getLastInsertId();

      $this->PlantillaItem->create();

      $this->PlantillaItem->save(array(

        'id' => $id,

        'orderBy' => $id

      ));
      
      $response = array(

        'ok'  => true,

        'msg' => 'Item has been saved.',
      
      );


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Item cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->PlantillaItem->find('first',array(  

     'contain'     => array(

       'PlantillaPosition'  => array('name')

     ),

     'conditions'              => array(

       'PlantillaItem.id'        => $id,

       'PlantillaItem.visible'   => true,

      )

    ));

    $data['PlantillaItem']['date'] = !is_null($data['PlantillaItem']['date'])? date('m/d/Y', strtotime($data['PlantillaItem']['date'])):null;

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

    $date = date('Y-m-d', strtotime($this->request->data['PlantillaItem']['date']));

    $this->request->data['PlantillaItem']['date'] = $date;


    $plantillaitem = $this->request->data['PlantillaItem'];

   if($this->PlantillaItem->save($plantillaitem)) {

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

    if ($this->PlantillaItem->hide($id)){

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