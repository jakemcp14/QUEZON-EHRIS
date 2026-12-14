<?php

class TrainingTitlesController extends AppController {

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

      $conditions['date'] = " AND DATE(TrainingTitle.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingTitle.date) >= '$start' AND DATE(TrainingTitle.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingTitle'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingTitle');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['TrainingTitle'];

        $dataAll[] = array(

          'id'             => $tmp['id'],

          'code'           => $tmp['code'],

          'training_title' => properCase($tmp['training_title']),

          'training_type'  => $tmp['training_type'],

          'training_sub_type' => $tmp['training_sub_type'] == 'Others: (Please specify)' ? $tmp['training_sub_type_other'] : $tmp['training_sub_type'],
     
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

      'paginator'=> $this->request->params['paging']['TrainingTitle']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingTitle'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->TrainingTitle->save($main)) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Training Titles has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Title', 'Add',$main['code']);

     }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Training Titles Not Save!.',

        'data'=>$this->request->data,

      );

     }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingTitle->find('first',array(

        'conditions' => array(

        'TrainingTitle.id'    => $id,

        'TrainingTitle.visible' => true,

        )

    ));

    $data['TrainingTitle']['date'] = !is_null($data['TrainingTitle']['date'])? date('m/d/Y', strtotime($data['TrainingTitle']['date'])):null;

    $data['TrainingTitle']['training_sub_type_other'] = $data['TrainingTitle']['training_sub_type'] == 'Others: (Please specify)' ? $data['TrainingTitle']['training_sub_type_other'] : $data['TrainingTitle']['training_sub_type'];

    $data['TrainingTitle']['date_from'] = !is_null($data['TrainingTitle']['date_from'])? date('m/d/Y', strtotime($data['TrainingTitle']['date_from'])):null;

    $data['TrainingTitle']['date_to'] = !is_null($data['TrainingTitle']['date_to'])? date('m/d/Y', strtotime($data['TrainingTitle']['date_to'])):null;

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

    $main = $this->request->data['TrainingTitle'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->TrainingTitle->save($main)) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Training Titles has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Title', 'Edit',$main['code']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Training Titles cannot update this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingTitle->findById($id);

    if($this->TrainingTitle->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Titles has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Title', 'Delete',$main['TrainingTitle']['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Title cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

