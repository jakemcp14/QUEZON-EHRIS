<?php

App::uses('CakeEmail', 'Network/Email');

class VehicleRequestsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'VehicleRequest',

    'UserLog',

    'User'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if ($this->Session->read('Auth.User.roleId') == '12') {

      $employee = $this->Employee->findById($this->Session->read('Auth.User.employeeId'));

      $employeeId = $employee['Employee']['id'];

      $office = $this->PlantillaOffice->query("

        SELECT 

          PlantillaOffice.id

        FROM 

          plantilla_offices as PlantillaOffice

        WHERE 

          PlantillaOffice.visible = true AND 

          (PlantillaOffice.approver_id = $employeeId OR PlantillaOffice.confirmee_id = $employeeId OR PlantillaOffice.certify_id = $employeeId)

        LIMIT 

          1

      ");

      $officeId = $office[0]['PlantillaOffice']['id'];

      if(!is_null($officeId)){

        $conditions['roles'] = "AND Employee.officeId = $officeId";

      }
      
    }

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND VehicleRequest.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND VehicleRequest.date_filed >= '$start' AND VehicleRequest.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND VehicleRequest.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND VehicleRequest.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('VehicleRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('VehicleRequest');

    // var_dump($tmpData);

    //transform data

    $vehicles = array();

    if(!empty($tmpData)){
      
      foreach ($tmpData as $data) {

        $vehicles [] = array(

          'id'             => $data['VehicleRequest']['id'],

          'control_no'     => $data['VehicleRequest']['control_no'],

          'emp_num'        => $data['VehicleRequest']['emp_num'],  

          'name'           => $data['VehicleRequest']['employee_name'],

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'purpose'        => $data['VehicleRequest']['purpose'],

          'date_filed'     => fdate($data['VehicleRequest']['date_filed'],'m/d/Y'),

          'date_needed'    => fdate($data['VehicleRequest']['date_needed'],'m/d/Y'),

          'time_needed'     => $data['VehicleRequest']['time_needed'],

          'status'         => $data['VehicleRequest']['approve'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $vehicles,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['VehicleRequest']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['VehicleRequest'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['date_needed'] = isset($main['date_needed']) ? date('Y-m-d', strtotime($main['date_needed'])) : null;

   if($this->VehicleRequest->save($main)) {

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

                $Email->template('vehicle-request', 'mytemplate');

                $_SESSION['name'] = @$name; 

                $_SESSION['control_no'] = @$main['control_no']; 

                $_SESSION['emp_num'] = @$main['emp_num']; 

                $_SESSION['employee_name'] = @$main['employee_name']; 

                $_SESSION['id'] = $this->VehicleRequest->getLastInsertId(); 

                $Email->to($email, $name);

                $Email->subject('Vehicle Request');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();

              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Request for Vehicle has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Add',$main['control_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Request for Vehicle cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->VehicleRequest->find('first',array(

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

        'VehicleRequest.id'    => $id,

        'VehicleRequest.visible' => true,

      )

    ));

    $data['VehicleRequest']['date_filed'] = !is_null($data['VehicleRequest']['date_filed'])? date('m/d/Y', strtotime($data['VehicleRequest']['date_filed'])):null;

    $data['VehicleRequest']['date_needed'] = !is_null($data['VehicleRequest']['date_needed'])? date('m/d/Y', strtotime($data['VehicleRequest']['date_needed'])):null;

    $data['VehicleRequest']['approved_by_name'] = '';

    if(isset($data['VehicleRequest']['approved_by_id']) && ($data['VehicleRequest']['approve'] == 1 || $data['VehicleRequest']['approve'] == 4)){

      $user = $this->User->findById($data['VehicleRequest']['approved_by_id']);

      $data['VehicleRequest']['approved_by_name'] = @$user['User']['name'];

    }

    $data['VehicleRequest']['confirmed_by_name'] = '';

    if(isset($data['VehicleRequest']['confirmed_by_id']) && ($data['VehicleRequest']['approve'] == 1 || $data['VehicleRequest']['approve'] == 4)){

      $user = $this->User->findById($data['VehicleRequest']['confirmed_by_id']);

      $data['VehicleRequest']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['VehicleRequest']['disapproved_by_name'] = '';

    if(isset($data['VehicleRequest']['disapproved_by_id']) && $data['VehicleRequest']['approve'] == 2){

      $user = $this->User->findById($data['VehicleRequest']['disapproved_by_id']);

      $data['VehicleRequest']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['VehicleRequest']['cancelled_by_name'] = '';

    if(isset($data['VehicleRequest']['cancelled_by_id']) && $data['VehicleRequest']['approve'] == 3){

      $user = $this->User->findById($data['VehicleRequest']['cancelled_by_id']);

      $data['VehicleRequest']['cancelled_by_name'] = @$user['User']['name'];

    }
    
    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

    );

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['VehicleRequest'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['date_needed'] = isset($main['date_needed']) ? date('Y-m-d', strtotime($main['date_needed'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

   if($this->VehicleRequest->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Request for Vehicle has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Edit',$main['control_no']); 

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Request for Vehicle cannot be saved this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->VehicleRequest->findById($id);

    if ($this->VehicleRequest->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Request for Vehicle has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Delete',@$main['VehicleRequest']['control_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Request for Vehicle cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->VehicleRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->VehicleRequest->create();

    if($this->VehicleRequest->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['VehicleRequest']['employee_id']);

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

                $Email->template('vehicle-request-approve', 'mytemplate');

                $_SESSION['name'] = @$name; 

                $_SESSION['control_no'] = @$app['VehicleRequest']['control_no']; 

                $_SESSION['emp_num'] = @$app['VehicleRequest']['emp_num']; 

                $_SESSION['employee_name'] = @$app['VehicleRequest']['employee_name']; 

                $_SESSION['id'] = $id; 

                $Email->to($email, $name);

                $Email->subject('Vehicle Request');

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

        'msg'  => 'Request for vehicle has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Approve',@$app['VehicleRequest']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Request for Vehicle coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->VehicleRequest->findById($id);

    $employee = $this->Employee->findById($app['VehicleRequest']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['vehicle_use'] = @$this->request->data['explanation'];

    $this->VehicleRequest->create();

    if($this->VehicleRequest->save($data)){

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['VehicleRequest']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('vehicle-request-confirm', 'mytemplate');

            $_SESSION['name'] = @$name; 

            $_SESSION['ref_no'] = @$app['VehicleRequest']['ref_no']; 

            $_SESSION['emp_num'] = @$app['VehicleRequest']['emp_num']; 

            $_SESSION['employee_name'] = @$app['VehicleRequest']['employee_name']; 

            $_SESSION['vehicle'] = @$data['vehicle_use'];

            $_SESSION['id'] = $id; 

            $Email->to($email, $name);

            $Email->subject('Vehicle Request');

            $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

            $Email->send();

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Request for vehicle has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Confirm',@$app['VehicleRequest']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Request for Vehicle coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->VehicleRequest->findById($id);

    $employee = $this->Employee->findById($app['VehicleRequest']['employee_id']);

    $user = $this->VehicleRequest->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->VehicleRequest->create();

    if($this->VehicleRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Request for Vehicle has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Disapproved',@$app['VehicleRequest']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Request for Vehicle coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->VehicleRequest->findById($id);

    $employee = $this->Employee->findById($app['VehicleRequest']['employee_id']);

    $user = $this->VehicleRequest->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->VehicleRequest->create();

    if($this->VehicleRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Request for Vehicle has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Request for Vehicle', 'Cancel',@$app['VehicleRequest']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Request for Vehicle coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}