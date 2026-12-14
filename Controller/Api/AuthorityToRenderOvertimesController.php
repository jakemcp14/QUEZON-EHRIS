<?php

App::uses('CakeEmail', 'Network/Email');

class AuthorityToRenderOvertimesController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'AuthorityToRenderOvertime',

    'AuthorityToRenderOvertimeSub',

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

      $conditions['date'] = "AND AuthorityToRenderOvertime.period_from = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND AuthorityToRenderOvertime.period_from >= '$start' AND AuthorityToRenderOvertime.period_from <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND AuthorityToRenderOvertime.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND AuthorityToRenderOvertime.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('AuthorityToRenderOvertime'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('AuthorityToRenderOvertime');

    // var_dump($tmpData);

    //transform data

    $ar = array();

    if(!empty($tmpData)){
      
      foreach ($tmpData as $data) {

        $ar [] = array(

          'id'             => $data['AuthorityToRenderOvertime']['id'],

          'control_no'     => $data['AuthorityToRenderOvertime']['control_no'],

          'emp_num'        => $data['AuthorityToRenderOvertime']['emp_num'],  

          'name'           => $data['AuthorityToRenderOvertime']['employee_name'],

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'purpose'        => $data['AuthorityToRenderOvertime']['purpose'],

          'date_requested' => fdate($data['AuthorityToRenderOvertime']['date_requested'],'m/d/Y'),

          'status'         => $data['AuthorityToRenderOvertime']['approve'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $ar,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AuthorityToRenderOvertime']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['AuthorityToRenderOvertime'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;
    
    $main['time_in'] = isset($main['time_in']) && $main['time_in'] != 'NULL' ? fdate($main['time_in'],'H:i') : NULL;
    
    $main['time_out'] = isset($main['time_out']) && $main['time_out'] != 'NULL' ? fdate($main['time_out'],'H:i') : NULL;

    $sub = $this->request->data['AuthorityToRenderOvertimeSub'];

   if($this->AuthorityToRenderOvertime->save($main)) {

      $id = $this->AuthorityToRenderOvertime->getLastInsertId();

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

                  $Email->template('aot', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['control_no'] = @$main['control_no']; 

                  $_SESSION['emp_num'] = @$main['emp_num']; 

                  $_SESSION['employee_name'] = @$main['employee_name']; 

                  $_SESSION['id'] = $this->AuthorityToRenderOvertime->getLastInsertId(); 

                  $Email->to($email, $name);

                  $Email->subject('Authority to Render Overtime');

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

        'msg' => 'Authority to Render Overtime has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Add',$main['control_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Authority to Render Overtime cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->AuthorityToRenderOvertime->find('first',array(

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

        'AuthorityToRenderOvertime.id'    => $id,

        'AuthorityToRenderOvertime.visible' => true,

      )

    ));

    $data['AuthorityToRenderOvertime']['date'] = !is_null($data['AuthorityToRenderOvertime']['date'])? fdate($data['AuthorityToRenderOvertime']['date'],'m/d/Y'):null;

    $data['AuthorityToRenderOvertime']['date_requested'] = !is_null($data['AuthorityToRenderOvertime']['date_requested'])? fdate($data['AuthorityToRenderOvertime']['date_requested'],'m/d/Y'):null;

    $data['AuthorityToRenderOvertime']['time_in'] = !is_null($data['AuthorityToRenderOvertime']['time_in'])? fdate($data['AuthorityToRenderOvertime']['time_in'],'h:iA') : null;

    $data['AuthorityToRenderOvertime']['time_out'] = !is_null($data['AuthorityToRenderOvertime']['time_out'])? fdate($data['AuthorityToRenderOvertime']['time_out'],'h:iA') : null;

    $data['AuthorityToRenderOvertime']['approved_by_name'] = '';

    if(isset($data['AuthorityToRenderOvertime']['approved_by_id']) && ($data['AuthorityToRenderOvertime']['approve'] == 1 || $data['AuthorityToRenderOvertime']['approve'] == 4)){

      $user = $this->User->findById($data['AuthorityToRenderOvertime']['approved_by_id']);

      $data['AuthorityToRenderOvertime']['approved_by_name'] = @$user['User']['name'];

    }

    $data['AuthorityToRenderOvertime']['confirmed_by_name'] = '';

    if(isset($data['AuthorityToRenderOvertime']['confirmed_by_id']) && ($data['AuthorityToRenderOvertime']['approve'] == 1 || $data['AuthorityToRenderOvertime']['approve'] == 4)){

      $user = $this->User->findById($data['AuthorityToRenderOvertime']['confirmed_by_id']);

      $data['AuthorityToRenderOvertime']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['AuthorityToRenderOvertime']['disapproved_by_name'] = '';

    if(isset($data['AuthorityToRenderOvertime']['disapproved_by_id']) && $data['AuthorityToRenderOvertime']['approve'] == 2){

      $user = $this->User->findById($data['AuthorityToRenderOvertime']['disapproved_by_id']);

      $data['AuthorityToRenderOvertime']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['AuthorityToRenderOvertime']['cancelled_by_name'] = '';

    if(isset($data['AuthorityToRenderOvertime']['cancelled_by_id']) && $data['AuthorityToRenderOvertime']['approve'] == 3){

      $user = $this->User->findById($data['AuthorityToRenderOvertime']['cancelled_by_id']);

      $data['AuthorityToRenderOvertime']['cancelled_by_name'] = @$user['User']['name'];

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

    $main = $this->request->data['AuthorityToRenderOvertime'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;
    
    $main['time_in'] = isset($main['time_in']) && $main['time_in'] != 'NULL' ? fdate($main['time_in'],'H:i') : NULL;
    
    $main['time_out'] = isset($main['time_out']) && $main['time_out'] != 'NULL' ? fdate($main['time_out'],'H:i') : NULL;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

   if($this->AuthorityToRenderOvertime->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Authority to Render Overtime has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Edit',$main['control_no']); 

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Authority to Render Overtime cannot be saved this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->AuthorityToRenderOvertime->findById($id);

    if ($this->AuthorityToRenderOvertime->hide($id)){

      $response = array(

        'ok' =>true,

        'msg' =>'Authority to Render Overtime has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Delete',@$main['AuthorityToRenderOvertime']['control_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Authority to Render Overtime cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->AuthorityToRenderOvertime->findById($id);

    $employee = $this->Employee->findById($app['AuthorityToRenderOvertime']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->AuthorityToRenderOvertime->create();

    if($this->AuthorityToRenderOvertime->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['AuthorityToRenderOvertime']['employee_id']);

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

                  $Email->template('aot-approve', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['control_no'] = @$app['AuthorityToRenderOvertime']['control_no']; 

                  $_SESSION['emp_num'] = @$app['AuthorityToRenderOvertime']['emp_num']; 

                  $_SESSION['employee_name'] = @$app['AuthorityToRenderOvertime']['employee_name']; 

                  $_SESSION['id'] = $id; 

                  $Email->to($email, $name);

                  $Email->subject('Authority to Render Overtime');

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

        'msg'  => 'Authority to Render Overtime has been noted.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Approve',@$app['AuthorityToRenderOvertime']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Authority to Render Overtime coudln\'t noted this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->AuthorityToRenderOvertime->findById($id);

    $employee = $this->Employee->findById($app['AuthorityToRenderOvertime']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->AuthorityToRenderOvertime->create();

    if($this->AuthorityToRenderOvertime->save($data)){

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['AuthorityToRenderOvertime']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            if($email != ''){

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('aot-confirm', 'mytemplate');

              $_SESSION['name'] = @$name; 

              $_SESSION['control_no'] = @$app['AuthorityToRenderOvertime']['control_no']; 

              $_SESSION['emp_num'] = @$app['AuthorityToRenderOvertime']['emp_num']; 

              $_SESSION['employee_name'] = @$app['AuthorityToRenderOvertime']['employee_name']; 

              $_SESSION['id'] = $id; 

              $Email->to($email, $name);

              $Email->subject('Authority to Render Overtime');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();

            }

          }

        }

      //EMAIL VERIFICATION

      $employee_id = $app['AuthorityToRenderOvertime']['employee_id'];

      $date = $app['AuthorityToRenderOvertime']['date_requested'];

      $ot_in = $app['AuthorityToRenderOvertime']['time_in'];

      $ot_out = $app['AuthorityToRenderOvertime']['time_out'];

      $this->DailyTimeRecordSub->query("

        UPDATE 

          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

        SET 

          DailyTimeRecordSub.ot_in = '$ot_in',

          DailyTimeRecordSub.ot_out = '$ot_out'

        WHERE 

          DailyTimeRecordEmployee.visible = true AND 

          DailyTimeRecordEmployee.employee_id = $employee_id AND 

          DailyTimeRecordSub.visible = true AND 

          DailyTimeRecordSub.date = '$date'

      ");

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Authority to Render Overtime has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Confirm',@$app['AuthorityToRenderOvertime']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Authority to Render Overtime coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->AuthorityToRenderOvertime->findById($id);

    $employee = $this->Employee->findById($app['AuthorityToRenderOvertime']['employee_id']);

    $user = $this->AuthorityToRenderOvertime->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->AuthorityToRenderOvertime->create();

    if($this->AuthorityToRenderOvertime->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Authority to Render Overtime has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Disapproved',@$app['AuthorityToRenderOvertime']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Authority to Render Overtime coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->AuthorityToRenderOvertime->findById($id);

    $employee = $this->Employee->findById($app['AuthorityToRenderOvertime']['employee_id']);

    $user = $this->AuthorityToRenderOvertime->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->AuthorityToRenderOvertime->create();

    if($this->AuthorityToRenderOvertime->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Authority to Render Overtime has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Authority to Render Overtime', 'Cancel',@$app['AuthorityToRenderOvertime']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Authority to Render Overtime coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}