<?php

App::uses('CakeEmail', 'Network/Email');

class LocatorSlipsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'LocatorSlip',

    'DailyTimeRecord',

    'DailyTimeRecordSub',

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

      $conditions['date'] = "AND LocatorSlip.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LocatorSlip.date_filed >= '$start' AND LocatorSlip.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND LocatorSlip.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND LocatorSlip.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('LocatorSlip'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('LocatorSlip');

    // var_dump($tmpData);

    //transform data

    $locator = array();

    if(!empty($tmpData)){
      
      foreach ($tmpData as $data) {

        $locator [] = array(

          'id'             => $data['LocatorSlip']['id'],

          'control_no'     => $data['LocatorSlip']['control_no'],

          'emp_num'        => $data['LocatorSlip']['emp_num'],  

          'name'           => $data['LocatorSlip']['employee_name'],

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'purpose'        => $data['LocatorSlip']['purpose'],

          'date_filed'     => fdate($data['LocatorSlip']['date_filed'],'m/d/Y'),

          'status'         => $data['LocatorSlip']['approve'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $locator,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['LocatorSlip']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['LocatorSlip'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['date_needed'] = isset($main['date_needed']) ? date('Y-m-d', strtotime($main['date_needed'])) : null;

    if($this->LocatorSlip->save($main)) {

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

                if($email != ''){

                  $Email = new CakeEmail();

                  $Email->emailFormat('html');

                  $Email->template('locator-slip', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['control_no'] = @$main['control_no']; 

                  $_SESSION['emp_num'] = @$main['emp_num']; 

                  $_SESSION['employee_name'] = @$main['employee_name']; 

                  $_SESSION['id'] = $this->LocatorSlip->getLastInsertId(); 

                  $Email->to($email, $name);

                  $Email->subject('Locator Slip Application');

                  $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                  $Email->send();

                }

              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Locator Slip has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Add',$main['control_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Locator Slip cannot be saved this time.',

      );

    }

    // $employees = $this->Employee->find('all', array(

    //   'conditions' => array(

    //     'Employee.visible' => true,

    //     // 'Employee.id' => 69

    //   )

    // ));

    // if(!empty($employees)){

    //   foreach ($employees as $key => $value) {

    //     if(isset($value['Employee']['personal_email'])){

    //       $name = @$value['Employee']['firstName'].' '.@$value['Employee']['lastName'];
        
    //       $Email = new CakeEmail();

    //       $Email->emailFormat('html');

    //       $Email->template('user-email', 'mytemplate');

    //       $_SESSION['name'] = $name; 

    //       $_SESSION['username'] = @$value['Employee']['firstName']; 

    //       $_SESSION['password'] = @$value['Employee']['employeeNumber']; 

    //       $Email->to(@$value['Employee']['personal_email'], $name);

    //       $Email->subject('URL & USER ACCESS that you will be using for the project “Procurement of Timekeeping, Payroll, and Human Resource Management Information System”.');

    //       $Email->from(array($this->Global->Settings('email') => 'HRIS'));

    //       $Email->send();

    //     }

    //   }

    // }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->LocatorSlip->find('first',array(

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

        'LocatorSlip.id'    => $id,

        'LocatorSlip.visible' => true,

      )

    ));

    $data['LocatorSlip']['date_filed'] = !is_null($data['LocatorSlip']['date_filed'])? date('m/d/Y', strtotime($data['LocatorSlip']['date_filed'])):null;

    $data['LocatorSlip']['date_needed'] = !is_null($data['LocatorSlip']['date_needed'])? date('m/d/Y', strtotime($data['LocatorSlip']['date_needed'])):null;

    $data['LocatorSlip']['approved_by_name'] = '';

    if(isset($data['LocatorSlip']['approved_by_id']) && ($data['LocatorSlip']['approve'] == 1 || $data['LocatorSlip']['approve'] == 4)){

      $user = $this->User->findById($data['LocatorSlip']['approved_by_id']);

      $data['LocatorSlip']['approved_by_name'] = @$user['User']['name'];

    }

    $data['LocatorSlip']['confirmed_by_name'] = '';

    if(isset($data['LocatorSlip']['confirmed_by_id']) && ($data['LocatorSlip']['approve'] == 1 || $data['LocatorSlip']['approve'] == 4)){

      $user = $this->User->findById($data['LocatorSlip']['confirmed_by_id']);

      $data['LocatorSlip']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['LocatorSlip']['disapproved_by_name'] = '';

    if(isset($data['LocatorSlip']['disapproved_by_id']) && $data['LocatorSlip']['approve'] == 2){

      $user = $this->User->findById($data['LocatorSlip']['disapproved_by_id']);

      $data['LocatorSlip']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['LocatorSlip']['cancelled_by_name'] = '';

    if(isset($data['LocatorSlip']['cancelled_by_id']) && $data['LocatorSlip']['approve'] == 3){

      $user = $this->User->findById($data['LocatorSlip']['cancelled_by_id']);

      $data['LocatorSlip']['cancelled_by_name'] = @$user['User']['name'];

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

    $main = $this->request->data['LocatorSlip'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['date_needed'] = isset($main['date_needed']) ? date('Y-m-d', strtotime($main['date_needed'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

   if($this->LocatorSlip->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Locator Slip has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Edit',$main['control_no']); 

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Locator Slip cannot be saved this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->LocatorSlip->findById($id);

    if ($this->LocatorSlip->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Locator Slip has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Delete',@$main['LocatorSlip']['control_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Locator Slip cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->LocatorSlip->findById($id);

    $employee = $this->Employee->findById($app['LocatorSlip']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->LocatorSlip->create();

    if($this->LocatorSlip->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['LocatorSlip']['employee_id']);

        if(isset($requestor)){

          $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

          if(isset($office)){

            $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['confirmee_id']);

            if(isset($confirmee)){

              $name = @$confirmee['Employee']['proper_name'];

              $email = @$confirmee['Employee']['personal_email'];

              if(isset($email)){

                if($email != ''){

                  $Email = new CakeEmail();

                  $Email->emailFormat('html');

                  $Email->template('locator-slip-approve', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['control_no'] = @$app['LocatorSlip']['control_no']; 

                  $_SESSION['emp_num'] = @$app['LocatorSlip']['emp_num']; 

                  $_SESSION['employee_name'] = @$app['LocatorSlip']['employee_name']; 

                  $_SESSION['id'] = $id; 

                  $Email->to($email, $name);

                  $Email->subject('Locator Slip Application');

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

        'msg'  => 'Locator Slip has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Approve',@$app['LocatorSlip']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Locator Slip coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->LocatorSlip->findById($id);

    $employee = $this->Employee->findById($app['LocatorSlip']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['vehicle_use'] = @$this->request->data['explanation'];

    $this->LocatorSlip->create();

    if($this->LocatorSlip->save($data)){

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['LocatorSlip']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            if($email != ''){

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('locator-slip-confirm', 'mytemplate');

              $_SESSION['name'] = @$name; 

              $_SESSION['control_no'] = @$app['LocatorSlip']['control_no']; 

              $_SESSION['emp_num'] = @$app['LocatorSlip']['emp_num']; 

              $_SESSION['employee_name'] = @$app['LocatorSlip']['employee_name']; 

              $_SESSION['id'] = $id; 

              $Email->to($email, $name);

              $Email->subject('Locator Slip Application');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();

            }

          }

        }

      //EMAIL VERIFICATION

      //DTR SYNC

        $date = $app['LocatorSlip']['date_needed'];

        $from = fdate($app['LocatorSlip']['time_needed'],'H:i');

        // $to = fdate($app['LocatorSlip']['time_to'],'H:i');

        $employee_id = $app['LocatorSlip']['employee_id'];

        $daily_time_record_subs = Set::extract('{}.DailyTimeRecordSub', $this->DailyTimeRecord->query("

          SELECT

            DailyTimeRecordSub.*

          FROM 

            daily_time_records as DailyTimeRecord LEFT JOIN

            daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordEmployee.daily_time_record_id = DailyTimeRecord.id LEFT JOIN

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id= DailyTimeRecordEmployee.id

          WHERE 

            DailyTimeRecord.visible = true AND

            DailyTimeRecordSub.visible = true AND

            DailyTimeRecordSub.date = '$date' AND

            DailyTimeRecordEmployee.visible = true AND

            DailyTimeRecordEmployee.employee_id = $employee_id AND

            DailyTimeRecordEmployee.selected = true 

        "));

        if(!empty($daily_time_record_subs)){

          // if($daily_time_record_subs[0]['am_in'] == null){

            // if(($from <= '08:00' && $to > '08:00') || ($from < '08:00' && $to >= '08:00')){

              $query = $this->DailyTimeRecordSub->query("

                UPDATE

                  daily_time_record_subs as DailyTimeRecordSub LEFT JOIN

                  daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

                SET

                  DailyTimeRecordSub.am_in = '8:00'

                WHERE 

                  DailyTimeRecordEmployee.visible = true AND

                  DailyTimeRecordSub.visible = true AND

                  DailyTimeRecordEmployee.employee_id = $employee_id AND

                  DailyTimeRecordSub.date = '$date'

              ");

            // }

          // }

          // if($daily_time_record_subs[0]['am_out'] == null){

            // if(($from <= '12:00' && $to > '12:00') || ($from < '12:00' && $to >= '12:00')){

              $query = $this->DailyTimeRecordSub->query("

                UPDATE

                  daily_time_record_subs as DailyTimeRecordSub LEFT JOIN

                  daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

                SET

                  DailyTimeRecordSub.am_out = '12:00'
                  
                WHERE 

                  DailyTimeRecordEmployee.visible = true AND

                  DailyTimeRecordSub.visible = true AND

                  DailyTimeRecordEmployee.employee_id = $employee_id AND

                  DailyTimeRecordSub.date = '$date'

              ");

            // }

          // }

          // if($daily_time_record_subs[0]['pm_in'] == null){

            // if(($from <= '13:00' && $to > '13:00') || ($from < '13:00' && $to >= '13:00')){

              $query = $this->DailyTimeRecordSub->query("

                UPDATE

                  daily_time_record_subs as DailyTimeRecordSub LEFT JOIN

                  daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

                SET

                  DailyTimeRecordSub.pm_in = '13:00'
                  
                WHERE 

                  DailyTimeRecordEmployee.visible = true AND

                  DailyTimeRecordSub.visible = true AND

                  DailyTimeRecordEmployee.employee_id = $employee_id AND

                  DailyTimeRecordSub.date = '$date'

              ");

            // }

          // }

          // if($daily_time_record_subs[0]['pm_out'] == null){

            // if(($from <= '17:00' && $to > '17:00') || ($from < '17:00' && $to >= '17:00')){

              $query = $this->DailyTimeRecordSub->query("

                UPDATE

                  daily_time_record_subs as DailyTimeRecordSub LEFT JOIN

                  daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

                SET

                  DailyTimeRecordSub.pm_out = '17:00'
                  
                WHERE 

                  DailyTimeRecordEmployee.visible = true AND

                  DailyTimeRecordSub.visible = true AND

                  DailyTimeRecordEmployee.employee_id = $employee_id AND

                  DailyTimeRecordSub.date = '$date'

              ");

            // }

          // }

        }

      //END DTR SYNC

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Locator Slip has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Confirm',@$app['LocatorSlip']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Locator Slip coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->LocatorSlip->findById($id);

    $employee = $this->Employee->findById($app['LocatorSlip']['employee_id']);

    $user = $this->LocatorSlip->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->LocatorSlip->create();

    if($this->LocatorSlip->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Locator Slip has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Disapproved',@$app['LocatorSlip']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Locator Slip coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->LocatorSlip->findById($id);

    $employee = $this->Employee->findById($app['LocatorSlip']['employee_id']);

    $user = $this->LocatorSlip->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->LocatorSlip->create();

    if($this->LocatorSlip->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Locator Slip has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Cancel',@$app['LocatorSlip']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Locator Slip coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}