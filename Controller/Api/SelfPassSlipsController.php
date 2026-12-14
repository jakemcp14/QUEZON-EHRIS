<?php

class SelfPassSlipsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'SelfPassSlip',

    'PassSlip',

    'UserLog',

    'Employee'

  );

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = "";

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND PassSlip.employee_id = '$employeeId'";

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

      $conditions['date'] = "AND PassSlip.date_filed = '$date'"; 

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PassSlip.date_filed >= '$start' AND PassSlip.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      if ($this->request->query['status'] == 'pending') {

        $conditions['status'] = "AND PassSlip.approve = 0";

      }else if ($this->request->query['status'] == 'approved') {

        $conditions['status'] = "AND PassSlip.approve = 1";

      }else if ($this->request->query['status'] == 'disapproved') {

        $conditions['status'] = "AND PassSlip.approve = 2";

      }

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $this->paginate = array('PassSlip'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PassSlip');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $datas[] = array(

          'id'              =>  $data['PassSlip']['id'],

          'ref_no'          =>  $data['PassSlip']['ref_no'],

          'employee_number' =>  $data['PassSlip']['emp_num'],

          'employee_name'   =>  $data['PassSlip']['employee_name'],

          'reaon'           =>  $data['PassSlip']['reason'],

          'purpose'         =>  $data['PassSlip']['purpose'],

          'designation'     => $data['Employee']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'      =>  date('m/d/Y', strtotime($data['PassSlip']['date_filed'])),

          'leave_date'      =>  date('m/d/Y h:i:s A', strtotime($data['PassSlip']['leave_date'])),

          'return_date'     =>  date('m/d/Y h:i:s A', strtotime($data['PassSlip']['return_date'])),

          'approve'         =>  $data['PassSlip']['approve'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint'=>$conditionsPrint,

      'paginator'=>$this->request->params['paging']['PassSlip']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['PassSlip'];

    $main['date_filed'] = date('Y/m/d', strtotime($main['date_filed']));

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])).' '.date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])).' '.date('H:i:s A', strtotime($main['return_time']));

    if($this->PassSlip->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Pass Slip Application', 'Add',$main['ref_no']); 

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

    $data = $this->PassSlip->find('first',array(

      'conditions' => array(

        'PassSlip.id'    => $id,

        'PassSlip.visible' => true,

      )

    ));

    $data['PassSlip']['date_filed'] = date('m/d/Y', strtotime($data['PassSlip']['date_filed']));

    $data['PassSlip']['leave_date'] = date('m/d/Y h:i:s A', strtotime($data['PassSlip']['leave_date']));

    $data['PassSlip']['return_date'] = date('m/d/Y h:i:s A', strtotime($data['PassSlip']['return_date']));

    $data['PassSlip']['leave_date_only'] = date('m/d/Y', strtotime($data['PassSlip']['leave_date']));

    $data['PassSlip']['return_date_only'] = date('m/d/Y', strtotime($data['PassSlip']['return_date']));

    $data['PassSlip']['leave_time'] = date('h:i:s A', strtotime($data['PassSlip']['leave_date']));

    $data['PassSlip']['return_time'] = date('h:i:s A', strtotime($data['PassSlip']['return_date']));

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

    $main = $this->request->data['PassSlip'];

    $main['date_filed'] = date('Y/m/d', strtotime($main['date_filed']));

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])).' '.date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])).' '.date('H:i:s A', strtotime($main['return_time']));

    if($this->PassSlip->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Pass Slip Application', 'Edit',$main['ref_no']); 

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

    $main = $this->PassSlip->findById($id);

    if($this->PassSlip->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Pass Slip Application', 'Delete',@$main['PassSlip']['ref_no']); 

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


