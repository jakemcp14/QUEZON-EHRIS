<?php

App::uses('CakeEmail', 'Network/Email');

class LeaveStationsController extends AppController {

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'LeaveStation',

    'Employee',

    'PlantillaOffice',

    'UserLog',

    'User'

  );

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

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

      $status = $this->request->query['status'];

      $conditions['status'] = "AND LeaveStation.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND LeaveStation.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('LeaveStation'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('LeaveStation');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $datas[] = array(

          'id'                 =>  $data['LeaveStation']['id'],

          'ref_no'             =>  $data['LeaveStation']['ref_no'],

          'employee_number'    =>  $data['LeaveStation']['emp_num'],

          'employee_name'      =>  $data['LeaveStation']['employee_name'],

          'designation'        => $data['LeaveStation']['designation'],

          'position_name'      => $data['PlantillaPosition']['name'],

          'office_name'        => $data['PlantillaOffice']['name'],

          'date_filed'         =>  date('m/d/Y', strtotime($data['LeaveStation']['date_filed'])),

          'leave_date'         =>  date('m/d/Y h:i:s A', strtotime($data['LeaveStation']['leave_date'])),

          'return_date'        =>  date('m/d/Y h:i:s A', strtotime($data['LeaveStation']['return_date'])),

          'status'             =>  $data['LeaveStation']['approve'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['LeaveStation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['LeaveStation'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])).' '.date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])).' '.date('H:i:s A', strtotime($main['return_time']));

    if($this->LeaveStation->save($main)) {

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($main['employee_id']);

        if(isset($requestor)){

          $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

          if(isset($office)){

            $approver = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

            if(isset($approver)){

              $name = @$approver['Employee']['proper_name'];

              $email = @$approver['Employee']['personal_email'];

              if(isset($email)){

                $Email = new CakeEmail();

                $Email->emailFormat('html');

                $Email->template('permit-to-leave-station', 'mytemplate');

                $_SESSION['name'] = @$name; 

                $_SESSION['ref_no'] = @$main['ref_no']; 

                $_SESSION['emp_num'] = @$main['emp_num']; 

                $_SESSION['employee_name'] = @$main['employee_name']; 

                $_SESSION['id'] = $this->LeaveStation->getLastInsertId(); 

                $Email->to($email, $name);

                $Email->subject('Permission to Leave Station');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();

              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Permit to leave station has been successfully saved.',

        'data'=> $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Add',$main['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Permit to leave station cannot be save this time.',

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

      'contain' => array(

        'Employee' => array(

          'PlantillaOffice' => array(

            'conditions' => array(

              'PlantillaOffice.visible' => true

            ),

          ),

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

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

    $data['LeaveStation']['approved_by_name'] = '';

    if(isset($data['LeaveStation']['approved_by_id']) && ($data['LeaveStation']['approve'] == 1 || $data['LeaveStation']['approve'] == 4)){

      $user = $this->User->findById($data['LeaveStation']['approved_by_id']);

      $data['LeaveStation']['approved_by_name'] = @$user['User']['name'];

    }

    $data['LeaveStation']['confirmed_by_name'] = '';

    if(isset($data['LeaveStation']['confirmed_by_id']) && ($data['LeaveStation']['approve'] == 1 || $data['LeaveStation']['approve'] == 4)){

      $user = $this->User->findById($data['LeaveStation']['confirmed_by_id']);

      $data['LeaveStation']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['LeaveStation']['disapproved_by_name'] = '';

    if(isset($data['LeaveStation']['disapproved_by_id']) && $data['LeaveStation']['approve'] == 2){

      $user = $this->User->findById($data['LeaveStation']['disapproved_by_id']);

      $data['LeaveStation']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['LeaveStation']['cancelled_by_name'] = '';

    if(isset($data['LeaveStation']['cancelled_by_id']) && $data['LeaveStation']['approve'] == 3){

      $user = $this->User->findById($data['LeaveStation']['cancelled_by_id']);

      $data['LeaveStation']['cancelled_by_name'] = @$user['User']['name'];

    }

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
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])).' '.date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])).' '.date('H:i:s A', strtotime($main['return_time']));

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    if($this->LeaveStation->save($main)) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Permit to leave station has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Edit',$main['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Permit to leave station cannot be updated this time.',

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

        'msg' =>'Permit to leave station has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Delete',$main['LeaveStation']['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Permit to leave station cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->LeaveStation->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->LeaveStation->create();

    if($this->LeaveStation->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['LeaveStation']['employee_id']);

        if(isset($requestor)){

          $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

          if(isset($office)){

            $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['confirmee_id']);

            if(isset($confirmee)){

              $name = @$confirmee['Employee']['proper_name'];

              $email = @$confirmee['Employee']['personal_email'];

              if(isset($email)){

                $Email = new CakeEmail();

                $Email->emailFormat('html');

                $Email->template('permit-to-leave-station-approve', 'mytemplate');

                $_SESSION['name'] = @$name; 

                $_SESSION['ref_no'] = @$app['LeaveStation']['ref_no']; 

                $_SESSION['emp_num'] = @$app['LeaveStation']['emp_num']; 

                $_SESSION['employee_name'] = @$app['LeaveStation']['employee_name']; 

                $_SESSION['id'] = $id; 

                $Email->to($email, $name);

                $Email->subject('Permission to Leave Station');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();

              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Permit to leave station has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Approve',@$app['LeaveStation']['ref_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Permit to leave station coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->LeaveStation->findById($id);

    $employee = $this->Employee->findById($app['LeaveStation']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->LeaveStation->create();

    if($this->LeaveStation->save($data)){

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['LeaveStation']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('permit-to-leave-station-confirm', 'mytemplate');

            $_SESSION['name'] = @$name; 

            $_SESSION['ref_no'] = @$app['LeaveStation']['ref_no']; 

            $_SESSION['emp_num'] = @$app['LeaveStation']['emp_num']; 

            $_SESSION['employee_name'] = @$app['LeaveStation']['employee_name']; 

            $_SESSION['id'] = $id; 

            $Email->to($email, $name);

            $Email->subject('Permission to Leave Station');

            $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

            $Email->send();

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Permit to leave station has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Confirm',@$app['LeaveStation']['ref_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Permit to leave station coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->LeaveStation->findById($id);

    $employee = $this->Employee->findById($app['LeaveStation']['employee_id']);

    $user = $this->LeaveStation->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->LeaveStation->create();

    if($this->LeaveStation->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Permit to leave station has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Disapproved',@$app['LeaveStation']['ref_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Permit to leave station coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->LeaveStation->findById($id);

    $employee = $this->Employee->findById($app['LeaveStation']['employee_id']);

    $user = $this->LeaveStation->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->LeaveStation->create();

    if($this->LeaveStation->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Permit to leave station has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Permit to leave station', 'Cancel',@$app['LeaveStation']['ref_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Permit to leave station coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}


