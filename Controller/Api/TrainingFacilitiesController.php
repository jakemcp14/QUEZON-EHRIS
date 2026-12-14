<?php

class TrainingFacilitiesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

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

      $conditions['date'] = " AND DATE(TrainingFacility.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingFacility.date) >= '$start' AND DATE(TrainingFacility.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingFacility'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingFacility');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['TrainingFacility'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'training_facility' => $tmp['training_facility'],

          'address'       => $tmp['address'],

          'email'         => $tmp['email'],
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=> $this->request->params['paging']['TrainingFacility']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingFacility'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->TrainingFacility->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Training Facility has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Facility', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Facility cannot saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingFacility->find('first',array(

      'conditions' => array(

        'TrainingFacility.id'    => $id,

        'TrainingFacility.visible' => true,

      )

    ));

    $data['TrainingFacility']['date'] = !is_null($data['TrainingFacility']['date'])? date('m/d/Y', strtotime($data['TrainingFacility']['date'])):null;

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['TrainingFacility'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->TrainingFacility->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Facility has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Facility', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Facility cannot be saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingFacility->findById($id);

    if($this->TrainingFacility->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Facility has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Facility', 'Delete',$main['TrainingFacility']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Facility cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

