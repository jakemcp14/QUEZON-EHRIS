<?php
App::uses('CakeEmail', 'Network/Email');

class DtrManualEntryRequestsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'DtrManualEntryRequest',

    'PlantillaPosition',

    'PlantillaOffice',

    'Employee',

    'User',

    'UserLog',

    'DailyTimeRecordSub'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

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

      // debug($office);

     if(!empty($office)){
        $officeId = $office[0]['PlantillaOffice']['id'];

        if(!is_null($officeId)){

          $conditions['roles'] = "AND Employee.officeId = $officeId";

        }
     }
      
    }

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DtrManualEntryRequest.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DtrManualEntryRequest.date_filed >= '$start' AND DtrManualEntryRequest.date_filed <= '$end'";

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

      $conditions['status'] = "AND DtrManualEntryRequest.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND DtrManualEntryRequest.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('DtrManualEntryRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('DtrManualEntryRequest');

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'            => $data['DtrManualEntryRequest']['id'],

          'reference'     => $data['DtrManualEntryRequest']['reference'],

          'status'        => $data['DtrManualEntryRequest']['approve'],

          'name'          => $data['DtrManualEntryRequest']['employee_name'],

          'emp_num'       => $data['DtrManualEntryRequest']['emp_num'],

          'purpose'       => $data['DtrManualEntryRequest']['purpose'],

          'designation'     => $data['DtrManualEntryRequest']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'    => date('m/d/Y',strtotime($data['DtrManualEntryRequest']['date_filed'])), 

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['DtrManualEntryRequest']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['DtrManualEntryRequest'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed'])? date('Y-m-d', strtotime($main['date_filed'])):null;

    $main['inclusive_date'] = isset($main['inclusive_date'])? date('Y-m-d', strtotime($main['inclusive_date'])):null;
        
    $main['am_in'] = isset($main['am_in']) && $main['am_in'] != 'NULL' ? fdate($main['am_in'],'H:i') : NULL;
        
    $main['am_out'] = isset($main['am_out']) && $main['am_out'] != 'NULL' ? fdate($main['am_out'],'H:i') : NULL;
        
    $main['pm_in'] = isset($main['pm_in']) && $main['pm_in'] != 'NULL' ? fdate($main['pm_in'],'H:i') : NULL;
        
    $main['pm_out'] = isset($main['pm_out']) && $main['pm_out'] != 'NULL' ? fdate($main['pm_out'],'H:i') : NULL;

    if($this->DtrManualEntryRequest->save($main)) {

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

                  $Email->template('dtr-manual-entry-request', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['reference'] = @$main['reference']; 

                  $_SESSION['emp_num'] = @$main['emp_num']; 

                  $_SESSION['employee_name'] = @$main['employee_name']; 

                  $_SESSION['id'] = $this->DtrManualEntryRequest->getLastInsertId(); 

                  $Email->to($email, $name);

                  $Email->subject('DTR Manual Entry Request');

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

        'msg' =>'DTR Manual Entry Request has been save!',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DTR Manual Entry Request', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'DTR Manual Entry Request cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->DtrManualEntryRequest->find('first',array(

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

        'DtrManualEntryRequest.id'    => $id,

        'DtrManualEntryRequest.visible' => true,

      )

    ));

    $data['DtrManualEntryRequest']['date_filed'] = !is_null($data['DtrManualEntryRequest']['date_filed'])? date('m/d/Y', strtotime($data['DtrManualEntryRequest']['date_filed'])):null;

    $data['DtrManualEntryRequest']['inclusive_date'] = !is_null($data['DtrManualEntryRequest']['inclusive_date'])? date('m/d/Y', strtotime($data['DtrManualEntryRequest']['inclusive_date'])):null;

    $data['DtrManualEntryRequest']['am_in'] = !is_null($data['DtrManualEntryRequest']['am_in']) ? fdate($data['DtrManualEntryRequest']['am_in'],'h:iA') : NULL;

    $data['DtrManualEntryRequest']['am_out'] = !is_null($data['DtrManualEntryRequest']['am_out']) ? fdate($data['DtrManualEntryRequest']['am_out'],'h:iA') : NULL;

    $data['DtrManualEntryRequest']['pm_in'] = !is_null($data['DtrManualEntryRequest']['pm_in']) ? fdate($data['DtrManualEntryRequest']['pm_in'],'h:iA') : NULL;

    $data['DtrManualEntryRequest']['pm_out'] = !is_null($data['DtrManualEntryRequest']['pm_out']) ? fdate($data['DtrManualEntryRequest']['pm_out'],'h:iA') : NULL;

    $data['DtrManualEntryRequest']['approved_by_name'] = '';

    if(isset($data['DtrManualEntryRequest']['approved_by_id']) && ($data['DtrManualEntryRequest']['approve'] == 1 || $data['DtrManualEntryRequest']['approve'] == 4)){

      $user = $this->User->findById($data['DtrManualEntryRequest']['approved_by_id']);

      $data['DtrManualEntryRequest']['approved_by_name'] = @$user['User']['name'];

    }

    $data['DtrManualEntryRequest']['confirmed_by_name'] = '';

    if(isset($data['DtrManualEntryRequest']['confirmed_by_id']) && ($data['DtrManualEntryRequest']['approve'] == 1 || $data['DtrManualEntryRequest']['approve'] == 4)){

      $user = $this->User->findById($data['DtrManualEntryRequest']['confirmed_by_id']);

      $data['DtrManualEntryRequest']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['DtrManualEntryRequest']['disapproved_by_name'] = '';

    if(isset($data['DtrManualEntryRequest']['disapproved_by_id']) && $data['DtrManualEntryRequest']['approve'] == 2){

      $user = $this->User->findById($data['DtrManualEntryRequest']['disapproved_by_id']);

      $data['DtrManualEntryRequest']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['DtrManualEntryRequest']['cancelled_by_name'] = '';

    if(isset($data['DtrManualEntryRequest']['cancelled_by_id']) && $data['DtrManualEntryRequest']['approve'] == 3){

      $user = $this->User->findById($data['DtrManualEntryRequest']['cancelled_by_id']);

      $data['DtrManualEntryRequest']['cancelled_by_name'] = @$user['User']['name'];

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

    $main = $this->request->data['DtrManualEntryRequest'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed'])? date('Y-m-d', strtotime($main['date_filed'])):null;

    $main['inclusive_date'] = isset($main['inclusive_date'])? date('Y-m-d', strtotime($main['inclusive_date'])):null;
        
    $main['am_in'] = isset($main['am_in']) && $main['am_in'] != 'NULL' ? fdate($main['am_in'],'H:i') : NULL;
        
    $main['am_out'] = isset($main['am_out']) && $main['am_out'] != 'NULL' ? fdate($main['am_out'],'H:i') : NULL;
        
    $main['pm_in'] = isset($main['pm_in']) && $main['pm_in'] != 'NULL' ? fdate($main['pm_in'],'H:i') : NULL;
        
    $main['pm_out'] = isset($main['pm_out']) && $main['pm_out'] != 'NULL' ? fdate($main['pm_out'],'H:i') : NULL;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    if($this->DtrManualEntryRequest->save($main)) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'Biometric Raw Data Manual Entry Request has been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Biometric Raw Data Manual Entry Request', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Biometric Raw Data Manual Entry Request cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->DtrManualEntryRequest->findById($id);

    if($this->DtrManualEntryRequest->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Biometric Raw Data Manual Entry Request has been Successfully Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Biometric Raw Data Manual Entry Request', 'Delete',$main['DtrManualEntryRequest']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Biometric Raw Data Manual Entry Request cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->DtrManualEntryRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->DtrManualEntryRequest->create();

    if($this->DtrManualEntryRequest->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['DtrManualEntryRequest']['employee_id']);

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

                  $Email->template('dtr-manual-entry-request-approve', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['ref_no'] = @$app['DtrManualEntryRequest']['reference']; 

                  $_SESSION['emp_num'] = @$app['DtrManualEntryRequest']['emp_num']; 

                  $_SESSION['employee_name'] = @$app['DtrManualEntryRequest']['employee_name']; 

                  $_SESSION['id'] = $id; 

                  $Email->to($email, $name);

                  $Email->subject('DTR Manual Entry Request');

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

        'msg'  => 'DTR manual request has been endorsed!'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DTR Manual Entry Request', 'Approve',@$app['DtrManualEntryRequest']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'DTR Manual Entry Request coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->DtrManualEntryRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['vehicle_use'] = @$this->request->data['explanation'];

    $this->DtrManualEntryRequest->create();

    if($this->DtrManualEntryRequest->save($data)){

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['DtrManualEntryRequest']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            if($email != ''){

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('dtr-manual-entry-request-confirm', 'mytemplate');

              $_SESSION['name'] = @$name; 

              $_SESSION['reference'] = @$app['DtrManualEntryRequest']['reference']; 

              $_SESSION['emp_num'] = @$app['DtrManualEntryRequest']['emp_num']; 

              $_SESSION['employee_name'] = @$app['DtrManualEntryRequest']['employee_name']; 

              $_SESSION['id'] = $id; 

              $Email->to($email, $name);

              $Email->subject('DTR Manual Entry Request');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();

            }

          }

        }

      //EMAIL VERIFICATION

      $employee_id = $app['DtrManualEntryRequest']['employee_id'];

      $date = $app['DtrManualEntryRequest']['inclusive_date'];

      $am_in = $app['DtrManualEntryRequest']['am_in'];

      $am_out = $app['DtrManualEntryRequest']['am_out'];

      $pm_in = $app['DtrManualEntryRequest']['pm_in'];

      $pm_out = $app['DtrManualEntryRequest']['pm_out'];

      // if($am_in != null){

        $this->DailyTimeRecordSub->query("

          UPDATE 

            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

          SET 

            DailyTimeRecordSub.am_in = '$am_in'

          WHERE 

            DailyTimeRecordEmployee.visible = true AND 

            DailyTimeRecordEmployee.employee_id = $employee_id AND 

            DailyTimeRecordSub.visible = true AND 

            DailyTimeRecordSub.date = '$date'

        ");

      // }

      // if($am_out != null){

        $this->DailyTimeRecordSub->query("

          UPDATE 

            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

          SET 

            DailyTimeRecordSub.am_out = '$am_out'

          WHERE 

            DailyTimeRecordEmployee.visible = true AND 

            DailyTimeRecordEmployee.employee_id = $employee_id AND 

            DailyTimeRecordSub.visible = true AND 

            DailyTimeRecordSub.date = '$date'

        ");

      // }

      // if($pm_in != null){

        $this->DailyTimeRecordSub->query("

          UPDATE 

            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

          SET 

            DailyTimeRecordSub.pm_in = '$pm_in'

          WHERE 

            DailyTimeRecordEmployee.visible = true AND 

            DailyTimeRecordEmployee.employee_id = $employee_id AND 

            DailyTimeRecordSub.visible = true AND 

            DailyTimeRecordSub.date = '$date'

        ");

      // }

      // if($pm_out != null){

        $this->DailyTimeRecordSub->query("

          UPDATE 

            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

          SET 

            DailyTimeRecordSub.pm_out = '$pm_out'

          WHERE 

            DailyTimeRecordEmployee.visible = true AND 

            DailyTimeRecordEmployee.employee_id = $employee_id AND 

            DailyTimeRecordSub.visible = true AND 

            DailyTimeRecordSub.date = '$date'

        ");

      // }

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'DTR manual request has been approved!'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DTRa Manual Entry Request', 'Confirm',@$app['DtrManualEntryRequest']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'DTR Manual Entry Request coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->DtrManualEntryRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->DtrManualEntryRequest->create();

    if($this->DtrManualEntryRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'DTR Manual Entry Request has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DTR Manual Entry Request', 'Disapproved',@$app['DtrManualEntryRequest']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'DTR Manual Entry Request coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->DtrManualEntryRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->DtrManualEntryRequest->create();

    if($this->DtrManualEntryRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'DTR Manual Entry Request has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DTR Manual Entry Request', 'Cancel',@$app['DtrManualEntryRequest']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'DTR Manual Entry Request coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

