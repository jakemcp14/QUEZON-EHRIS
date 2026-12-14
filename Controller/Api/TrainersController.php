<?php

class TrainersController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Trainer',

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Trainer.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Trainer.date) >= '$start' AND DATE(Trainer.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Trainer'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Trainer');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Trainer'];

        $dataAll[] = array(

          'id'        => $tmp['id'],

          'name'      => $tmp['name'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Trainer']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $data = $this->Trainer->find('first',array(

      'conditions' => array(

        'Trainer.id' => $id,

        'Trainer.visible' => true

      )

    ));

    $response = array(

      'ok'   => true,

      'msg'  => 'view',

      'data' => $data,

    );

    $this->set(array(

      'response' =>$response,

      '_serialize'=>'response'

    ));
  
  }

  public function add(){  

    $data = $this->request->data['Trainer'];

    if($this->Trainer->save($data)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Trainer/Provider has been successfully saved.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok' => false,

        'msg' => 'Trainer/Provider cannot be saved this time.',

        'data' => $this->request->data,
      );

    }

    $this->set(array(

      'response' =>$response,

      '_serialize'=>'response'

    ));

  }
  
  public function edit($id = null){

    $data = $this->request->data['Trainer'];

    if($this->Trainer->save($data)){

      $response = array(

        'ok' => true,

        'msg' => 'Trainer/Provider has been successfully updated.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Trainer/Provider cannot be updated this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  
  }

  public function delete ($id = null) {

    if($this->Trainer->delete($id)) {

      $response = array(

        'ok' => true, 

        'msg' => 'Trainer/Provider has been deleted',

        'data' => $this->request->data,

      );

    } else {

      $response = array(

        'ok' => false, 

        'msg' => 'Trainer/Provider cannot be deleted this time.',

        'data' => $this->request->data,

      );           

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

