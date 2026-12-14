<?php

class SelectionProcessesController extends AppController {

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

      $conditions['date'] = " AND DATE(SelectionProcess.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(SelectionProcess.date) >= '$start' AND DATE(SelectionProcess.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('SelectionProcess'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('SelectionProcess');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['SelectionProcess'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'step'          => $tmp['step'],

          'description'   => $tmp['description'],
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['SelectionProcess']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['SelectionProcess'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->SelectionProcess->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Selection Process Maintenance has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Selection Process', 'Add'); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Selection Process cannot be saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->SelectionProcess->find('first',array(

      'conditions' => array(

        'SelectionProcess.id'    => $id,

        'SelectionProcess.visible' => true,

      )

    ));

    $data['SelectionProcess']['date'] = !is_null($data['SelectionProcess']['date'])? date('m/d/Y', strtotime($data['SelectionProcess']['date'])):null;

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

    $main = $this->request->data['SelectionProcess'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->SelectionProcess->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Selection Process has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Selection Process', 'Edit');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Selection Process Maintenance cannot be updated successfully.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null){

    $main = $this->SelectionProcess->findById($id);

    if($this->SelectionProcess->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Selection Process has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Selection Process', 'Delete');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Selection Process cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

