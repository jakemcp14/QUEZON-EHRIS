<?php

class SelfLeaveStationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'LeaveStation',

    'SelfLeaveStation',

    'UserLog'

  );

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = "";

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND LeaveStation.employee_id = '$employeeId'"; 

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LeaveStation.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeaveStation.date_filed >= '$start' AND LeaveStation.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      if ($this->request->query['status'] == 'pending') {

        $conditions['status'] = "AND LeaveStation.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND LeaveStation.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND LeaveStation.approve = 2";

      }

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $this->paginate = array('LeaveStation'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('LeaveStation');

    //transform data

    $datas = array();

    foreach ($tmpData as $data){

      $datas[] = array(

        'id'               =>  $data['LeaveStation']['id'],

        'ref_no'           =>  $data['LeaveStation']['ref_no'],

        'employee_number'  =>  $data['LeaveStation']['employee_number'],

        'employee_name'    =>  $data['LeaveStation']['employee_name'],

        'designation'        => $data['LeaveStation']['designation'],

        'position_name'      => $data['PlantillaPosition']['name'],

        'office_name'        => $data['PlantillaOffice']['name'],

        'date_filed'       =>  date('m/d/Y', strtotime($data['LeaveStation']['date_filed'])),

        'leave_date'       =>  date('m/d/Y h:i:s A', strtotime($data['LeaveStation']['leave_date'])),

        'return_date'      =>  date('m/d/Y h:i:s A', strtotime($data['LeaveStation']['return_date'])),

        'approve'          =>  $data['LeaveStation']['approve'],

      );

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint'=>$conditionsPrint,

      'paginator'=>$this->request->params['paging']['LeaveStation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['LeaveStation'];

    $main['date_filed'] = date('Y/m/d', strtotime($main['date_filed']));

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])).' '.date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])).' '.date('H:i:s A', strtotime($main['return_time']));

    if($this->LeaveStation->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Permit to leave station application', 'Add',$main['ref_no']); 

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

    $data = $this->LeaveStation->find('first',array(

      'conditions' => array(

      'LeaveStation.id'    => $id,

      'LeaveStation.visible' => true,

      )

    ));

    $data['LeaveStation']['date_filed'] = date('m/d/Y', strtotime($data['LeaveStation']['date_filed']));

    $data['LeaveStation']['leave_date'] = date('m/d/Y h:i:s A', strtotime($data['LeaveStation']['leave_date']));

    $data['LeaveStation']['return_date'] = date('m/d/Y h:i:s A', strtotime($data['LeaveStation']['return_date']));

    $data['LeaveStation']['leave_date_only'] = date('m/d/Y', strtotime($data['LeaveStation']['leave_date']));

    $data['LeaveStation']['return_date_only'] = date('m/d/Y', strtotime($data['LeaveStation']['return_date']));

    $data['LeaveStation']['leave_time'] = date('h:i:s A', strtotime($data['LeaveStation']['leave_date']));

    $data['LeaveStation']['return_time'] = date('h:i:s A', strtotime($data['LeaveStation']['return_date']));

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

    $main = $this->request->data['LeaveStation'];
    
    $main['date_filed'] = date('Y/m/d', strtotime($main['date_filed']));

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])).' '.date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])).' '.date('H:i:s A', strtotime($main['return_time']));

    if($this->LeaveStation->save($main)) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Permit to leave station application', 'Edit',$main['ref_no']); 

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

    $main = $this->LeaveStation->findById($id);

    if($this->LeaveStation->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Permit to leave station application', 'Delete',$main['LeaveStation']['ref_no']); 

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


