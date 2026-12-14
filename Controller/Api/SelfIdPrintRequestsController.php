<?php

class SelfIdPrintRequestsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'SelfIdPrintRequest',

    'IdPrintRequest',

    'Employee',

    'UserLog'

  );

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = "";

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND IdPrintRequest.employee_id = '$employeeId'"; 

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND IdPrintRequest.birth_date = '$date'";

      $conditionsPrint .= '&date='.$date; 
      
    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND IdPrintRequest.birth_date >= '$start' AND IdPrintRequest.birth_date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('IdPrintRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('IdPrintRequest');

    //transform data

    $datas = array();

    foreach ($tmpData as $data){

      $datas[] = array(

        'id'                  =>  $data['IdPrintRequest']['id'],

        'ref_no'              =>  $data['IdPrintRequest']['ref_no'],

        'employee_number'     =>  $data['IdPrintRequest']['employee_number'],

        'employee_name'       =>  $data['IdPrintRequest']['employee_name'],

        'approve'             =>  $data['IdPrintRequest']['approve'],

        'birth_date'          =>  date('m/d/Y', strtotime($data['IdPrintRequest']['birth_date'])),

      );

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint'=>$conditionsPrint,

      'paginator'=>$this->request->params['paging']['IdPrintRequest']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['IdPrintRequest'];

    $main['birth_date'] = isset($main['birth_date'])? date('Y/m/d', strtotime($main['birth_date'])):null;

    if($this->IdPrintRequest->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self ID Printing Request', 'Add',$main['ref_no']);  

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->IdPrintRequest->find('first',array(

      'conditions' => array(

      'IdPrintRequest.id'    => $id,

      'IdPrintRequest.visible' => true,

      )

    ));

    $data['IdPrintRequest']['birth_date'] = !is_null($data['IdPrintRequest']['birth_date'])? date('m/d/Y', strtotime($data['IdPrintRequest']['birth_date'])):null;

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data

    );



    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['IdPrintRequest'];

    $main['birth_date'] = isset($main['birth_date'])? date('Y/m/d', strtotime($main['birth_date'])):null;

    if($this->IdPrintRequest->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self ID Printing Request', 'Edit',$main['ref_no']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->IdPrintRequest->findById($id);

    if($this->IdPrintRequest->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self ID Printing Request', 'Delete',@$main['IdPrintRequest']['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}


