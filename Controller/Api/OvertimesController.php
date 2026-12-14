<?php

class OvertimesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Overtime',

    'LeaveCredit',

    'LeaveCreditComputation',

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

      $conditions['date'] = " AND DATE(Overtime.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Overtime.date) >= '$start' AND DATE(Overtime.date) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Overtime' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Overtime');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Overtime'];

        $dataAll[] = array(

          'id'              => $tmp['id'],

          'code'            => $tmp['code'],

          'employee_number' => $tmp['employee_number'],
     
          'employee_name'   => properCase($tmp['employee_name']),
     
          'date'            => fdate($tmp['date'],'m/d/Y').' - '.fdate($tmp['date_end'],'m/d/Y'),

          'time_start'      => fdate($tmp['time_start'],'h:i A'),

          'time_end'        => fdate($tmp['time_end'],'h:i A'),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Overtime']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Overtime'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_end'] = isset($main['date_end'])? date('Y-m-d', strtotime($main['date_end'])):null;

    if($this->Overtime->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Overtime has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Overtime', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Overtime cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Overtime->find('first',array(

      'conditions' => array(

        'Overtime.id' => $id,

        'Overtime.visible' => true,

      )

    ));

    $data['Overtime']['date'] = !is_null($data['Overtime']['date'])? date('m/d/Y', strtotime($data['Overtime']['date'])):null;

    $data['Overtime']['date_end'] = !is_null($data['Overtime']['date_end'])? date('m/d/Y', strtotime($data['Overtime']['date_end'])):null;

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

    $main = $this->request->data['Overtime'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_end'] = isset($main['date_end'])? date('Y-m-d', strtotime($main['date_end'])):null;

    if($this->Overtime->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Overtime has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Overtime', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Overtime cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Overtime->findById($id);

    if($this->Overtime->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Overtime has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Overtime', 'Delete',$main['Overtime']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Overtime cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>