<?php
App::uses('CakeEmail', 'Network/Email');

class TravelOrderApplicationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'TravelOrderApplication',

    'PlantillaPosition',

    'PlantillaOffice',

    'Employee',

    'DailyTimeRecord',

    'DailyTimeRecordSub',

    'User',

    'UserLog'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditionsPrint = '';
    
    $conditions['roles'] = '';
    
    if ($this->Session->read('Auth.User.roleId') == '2') {

      $officeId = $this->Session->read('Auth.User.officeId'); 

      if(!is_null($officeId)){
          
        $conditions['roles'] = "AND Employee.officeId = $officeId";

      }
      
    } 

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

      $conditions['date'] = "AND TravelOrderApplication.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND TravelOrderApplication.date_filed >= '$start' AND TravelOrderApplication.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionsPrint .= '&position_id='.$position_id;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionsPrint .= '&office_id='.$office_id;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND TravelOrderApplication.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND TravelOrderApplication.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('TravelOrderApplication'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TravelOrderApplication');

    $travel_order = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $travel_order[] = array(

          'id'            => $data['TravelOrderApplication']['id'],

          'reference'     => $data['TravelOrderApplication']['reference'],

          'status'        => $data['TravelOrderApplication']['approve'],

          'name'          => $data['TravelOrderApplication']['employee_name'],

          'emp_num'       => $data['TravelOrderApplication']['emp_num'],

          'purpose'       => $data['TravelOrderApplication']['purpose'],

          'designation'     => $data['TravelOrderApplication']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'    => date('m/d/Y',strtotime($data['TravelOrderApplication']['date_filed'])), 

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$travel_order,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['TravelOrderApplication']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TravelOrderApplication'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed'])? date('Y-m-d', strtotime($main['date_filed'])):null;

    $main['date_departure'] = isset($main['date_departure'])? date('Y-m-d', strtotime($main['date_departure'])):null;

    $main['date_return'] = isset($main['date_return'])? date('Y-m-d', strtotime($main['date_return'])):null;

    if($this->TravelOrderApplication->save($main)) {

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($main['employee_id']);

        if(isset($requestor)){

          $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

          if(isset($office)){

            $approver = $this->Employee->getEmployee($office['PlantillaOffice']['hr_approver_id']);

            if(isset($approver)){

              $name = @$approver['Employee']['proper_name'];

              $email = @$approver['Employee']['personal_email'];

              if(isset($email)){

                if($email != ''){

                  $Email = new CakeEmail();

                  $Email->emailFormat('html');

                  $Email->template('travel-order-application', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['reference'] = @$main['reference']; 

                  $_SESSION['emp_num'] = @$main['emp_num']; 

                  $_SESSION['employee_name'] = @$main['employee_name']; 

                  $_SESSION['id'] = $this->TravelOrderApplication->getLastInsertId(); 

                  $Email->to($email, $name);

                  $Email->subject('Travel Order Application');

                  $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                  $Email->send();

                }

              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  =>true,

        'msg' =>'Travel Order Application has been Saved!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Travel Order Application cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TravelOrderApplication->find('first',array(

      'contain'    => array(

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

        'TravelOrderApplication.id'    => $id,

        'TravelOrderApplication.visible' => true,

      )

    ));

    $data['TravelOrderApplication']['date_filed'] = !is_null($data['TravelOrderApplication']['date_filed'])? date('m/d/Y', strtotime($data['TravelOrderApplication']['date_filed'])):null;

    $data['TravelOrderApplication']['date_departure'] = !is_null($data['TravelOrderApplication']['date_departure'])? date('m/d/Y', strtotime($data['TravelOrderApplication']['date_departure'])):null;

    $data['TravelOrderApplication']['date_return'] = !is_null($data['TravelOrderApplication']['date_return'])? date('m/d/Y', strtotime($data['TravelOrderApplication']['date_return'])):null;

    $data['TravelOrderApplication']['approved_by_name'] = '';

    if(isset($data['TravelOrderApplication']['approved_by_id']) && ($data['TravelOrderApplication']['approve'] == 1 || $data['TravelOrderApplication']['approve'] == 4)){

      $user = $this->User->findById($data['TravelOrderApplication']['approved_by_id']);

      $data['TravelOrderApplication']['approved_by_name'] = @$user['User']['name'];

    }

    $data['TravelOrderApplication']['confirmed_by_name'] = '';

    if(isset($data['TravelOrderApplication']['confirmed_by_id']) && ($data['TravelOrderApplication']['approve'] == 1 || $data['TravelOrderApplication']['approve'] == 4)){

      $user = $this->User->findById($data['TravelOrderApplication']['confirmed_by_id']);

      $data['TravelOrderApplication']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['TravelOrderApplication']['disapproved_by_name'] = '';

    if(isset($data['TravelOrderApplication']['disapproved_by_id']) && $data['TravelOrderApplication']['approve'] == 2){

      $user = $this->User->findById($data['TravelOrderApplication']['disapproved_by_id']);

      $data['TravelOrderApplication']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['TravelOrderApplication']['cancelled_by_name'] = '';

    if(isset($data['TravelOrderApplication']['cancelled_by_id']) && $data['TravelOrderApplication']['approve'] == 3){

      $user = $this->User->findById($data['TravelOrderApplication']['cancelled_by_id']);

      $data['TravelOrderApplication']['cancelled_by_name'] = @$user['User']['name'];

    }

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

    $main = $this->request->data['TravelOrderApplication'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');
    
    $main['date_filed'] = isset($main['date_filed'])? date('Y-m-d', strtotime($main['date_filed'])):null;

    $main['date_departure'] = isset($main['date_departure'])? date('Y-m-d', strtotime($main['date_departure'])):null;

    $main['date_return'] = isset($main['date_return'])? date('Y-m-d', strtotime($main['date_return'])):null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    if($this->TravelOrderApplication->save($main)) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'Travel Order Application has been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Travel Order Application cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TravelOrderApplication->findById($id);

    if($this->TravelOrderApplication->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Travel Order Application has been Successfully Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Delete',$main['TravelOrderApplication']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Travel Order Application cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->TravelOrderApplication->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->TravelOrderApplication->create();

    if($this->TravelOrderApplication->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['TravelOrderApplication']['employee_id']);

        if(isset($requestor)){

          $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

          if(isset($office)){

            $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['hr_confirmee_id']);

            if(isset($confirmee)){

              $name = @$confirmee['Employee']['proper_name'];

              $email = @$confirmee['Employee']['personal_email'];

              if(isset($email)){

                if($email != ''){

                  $Email = new CakeEmail();

                  $Email->emailFormat('html');

                  $Email->template('travel-order-application-approve', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['reference'] = @$app['TravelOrderApplication']['reference']; 

                  $_SESSION['emp_num'] = @$app['TravelOrderApplication']['emp_num']; 

                  $_SESSION['employee_name'] = @$app['TravelOrderApplication']['employee_name']; 

                  $_SESSION['id'] = $id; 

                  $Email->to($email, $name);

                  $Email->subject('Travel Order Application');

                  $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                  $Email->send();

                }

              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Travel Order Application has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Approve',@$app['TravelOrderApplication']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Travel Order Application coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->TravelOrderApplication->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['vehicle_use'] = @$this->request->data['explanation'];

    $this->TravelOrderApplication->create();

    if($this->TravelOrderApplication->save($data)){

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['TravelOrderApplication']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            if($email != ''){

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('travel-order-application-confirm', 'mytemplate');

              $_SESSION['name'] = @$name; 

              $_SESSION['reference'] = @$app['TravelOrderApplication']['reference']; 

              $_SESSION['emp_num'] = @$app['TravelOrderApplication']['emp_num']; 

              $_SESSION['employee_name'] = @$app['TravelOrderApplication']['employee_name']; 

              $_SESSION['id'] = $id; 

              $Email->to($email, $name);

              $Email->subject('Travel Order Application');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();

            }
            
          }

        }

      //EMAIL VERIFICATION

      //DTR SYNC

        $startDate = $app['TravelOrderApplication']['date_departure'];

        $endDate = $app['TravelOrderApplication']['date_return'];

        $employee_id = $app['TravelOrderApplication']['employee_id'];

        $query = $this->DailyTimeRecordSub->query("

          UPDATE

            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

          SET

            DailyTimeRecordSub.toa_id = $id

          WHERE 

            DailyTimeRecordSub.date >= '$startDate' AND

            DailyTimeRecordSub.date <= '$endDate' AND

            DailyTimeRecordEmployee.employee_id = $employee_id AND

            DailyTimeRecordSub.visible = true AND

            DailyTimeRecordEmployee.visible = true

        ");

      //END DTR SYNC

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Travel Order Application has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Confirm',@$app['TravelOrderApplication']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Travel Order Application coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->TravelOrderApplication->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->TravelOrderApplication->create();

    if($this->TravelOrderApplication->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Travel Order Application has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Disapproved',@$app['TravelOrderApplication']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Travel Order Application coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->TravelOrderApplication->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->TravelOrderApplication->create();

    if($this->TravelOrderApplication->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Travel Order Application has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Travel Order Application', 'Cancel',@$app['TravelOrderApplication']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Travel Order Application coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

