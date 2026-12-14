<?php

class IdPrintRequestsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'IdPrintRequest',

    'Employee',

    'UserLog'

  );

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();
    
    $conditionPrint = "";

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(IdPrintRequest.created) = '$date'"; 

      $conditionPrint .= '&date='.$date;
      
    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(IdPrintRequest.created) >= '$start' AND DATE(IdPrintRequest.created) <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id='.$position_id;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id='.$office_id;

    }

    $this->paginate = array('IdPrintRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('IdPrintRequest');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $datas[] = array(

          'id'              => $data['IdPrintRequest']['id'],

          'ref_no'          => $data['IdPrintRequest']['ref_no'],

          'employee_number' => $data['IdPrintRequest']['employee_number'],

          'employee_name'   => $data['IdPrintRequest']['employee_name'],

          'status'          => $data['IdPrintRequest']['approve'],

          'birth_date'      => fdate($data['IdPrintRequest']['birth_date'],'m/d/Y'),

          'designation'     => $data['Employee']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionPrint' => $conditionPrint,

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

      $this->UserLog->addLogs('ID Printing Request', 'Add',$main['ref_no']);   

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

      $this->UserLog->addLogs('ID Printing Request', 'Edit',$main['ref_no']); 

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

      $this->UserLog->addLogs('ID Printing Request', 'Delete',@$main['IdPrintRequest']['ref_no']); 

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


