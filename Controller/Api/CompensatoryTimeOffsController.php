<?php

App::uses('CakeEmail', 'Network/Email');

class CompensatoryTimeOffsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'CompensatoryTimeOff',

    'CompensatoryTimeOffImage',

    'LeaveCreditComputation',

    'LeaveCredit',

    'CompensatoryTimeOffAr',

    'CompensatoryTimeOffSub',

    'AccomplishmentReport',

    'UserLog',

    'User'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';
    
    $conditions['roles'] = '';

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

  $officeId = !empty($office) ? $office[0]['PlantillaOffice']['id'] : null;

  if (!is_null($officeId)) {
    $conditions['roles'] = "AND Employee.officeId = $officeId";
  }

}
    
    // if ($this->Session->read('Auth.User.roleId') == '2') {

    //   $officeId = $this->Session->read('Auth.User.officeId'); 

    //   if(!is_null($officeId)){
          
    //     $conditions['roles'] = "AND Employee.officeId = $officeId";

    //   }
      
    // } 

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND CompensatoryTimeOff.period_from = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND CompensatoryTimeOff.period_from >= '$start' AND CompensatoryTimeOff.period_from <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND CompensatoryTimeOff.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND CompensatoryTimeOff.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('CompensatoryTimeOff'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('CompensatoryTimeOff');

    // var_dump($tmpData);

    //transform data

    $vehicles = array();

    if(!empty($tmpData)){
      
      foreach ($tmpData as $data) {

        $vehicles [] = array(

          'id'             => $data['CompensatoryTimeOff']['id'],

          'control_no'     => $data['CompensatoryTimeOff']['control_no'],

          'emp_num'        => $data['CompensatoryTimeOff']['emp_num'],  

          'name'           => $data['CompensatoryTimeOff']['employee_name'],

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'period'         => fdate($data['CompensatoryTimeOff']['period_from'],'m/d/Y').' - '.fdate($data['CompensatoryTimeOff']['period_to'],'m/d/Y'),

          'status'         => $data['CompensatoryTimeOff']['approve'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $vehicles,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CompensatoryTimeOff']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['CompensatoryTimeOff'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_applied'] = isset($main['date_applied']) ? date('Y-m-d', strtotime($main['date_applied'])) : null;

    $main['period_from'] = isset($main['period_from']) ? date('Y-m-d', strtotime($main['period_from'])) : null;

    $main['period_to'] = isset($main['period_to']) ? date('Y-m-d', strtotime($main['period_to'])) : null;

    $ar = $this->request->data['CompensatoryTimeOffAr'];

    $sub = $this->request->data['CompensatoryTimeOffSub'];

   if($this->CompensatoryTimeOff->save($main)) {

      $id = $this->CompensatoryTimeOff->getLastInsertId();

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/cto/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/cto')) mkdir('uploads/cto');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['CompensatoryTimeOffImage'])){

            foreach ($this->request->data['CompensatoryTimeOffImage'][count($this->request->data['CompensatoryTimeOffImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['cto_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->CompensatoryTimeOffImage->saveMany(@$datasImages);

          }

        }

      }

      // if(!empty($ar)){
        
      //   foreach ($ar as $key => $value) {

      //     $ar[$key]['period_from'] = isset($value['period_from'])? date('Y/m/d', strtotime($value['period_from'])):null;

      //     $ar[$key]['period_to'] = isset($value['period_to'])? date('Y/m/d', strtotime($value['period_to'])):null;

      //     $ar[$key]['cto_id'] = $id;

      //     if(!is_null(@$value['accomplishment_report_id'])){

      //       $ar_id = $value['accomplishment_report_id'];

      //       $query = $this->AccomplishmentReport->query("

      //         UPDATE

      //           accomplishment_reports as AccomplishmentReport

      //         SET

      //           AccomplishmentReport.cto_id = $id

      //         WHERE

      //           AccomplishmentReport.id = $ar_id

      //       ");

      //     }

      //   }

      //   $this->CompensatoryTimeOffAr->savemany($ar);
      
      // }

      // if(!empty($sub)){
        
      //   foreach ($sub as $key => $value) {

      //     $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

      //     $sub[$key]['cto_id'] = $id;

      //   }

      //   $this->CompensatoryTimeOffSub->savemany($sub);
      
      // }

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($main['employee_id']);

        if(isset($requestor)){

          $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

          if(isset($office)){

            $approver = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

            if(isset($approver)){
              
           $name  = isset($approver['Employee']['proper_name']) ? $approver['Employee']['proper_name'] : '';
            $email = isset($approver['Employee']['personal_email']) ? $approver['Employee']['personal_email'] : '';


             if(!empty($email)){
                  $Email = new CakeEmail();
                  $Email->emailFormat('html');
                  $Email->template('cto', 'mytemplate');

                  $_SESSION['name'] = $name; 
                  $_SESSION['control_no'] = $main['control_no']; 
                  $_SESSION['emp_num'] = $main['emp_num']; 
                  $_SESSION['employee_name'] = $main['employee_name']; 
                  $_SESSION['id'] = $this->CompensatoryTimeOff->getLastInsertId(); 

                  $Email->to($email, $name);
                  $Email->subject('Compensatory Time-Off');
                  $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));
                  $Email->send();
              } else {
                  error_log("No email set for approver: $name");
              }

            }

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Compensatory Time-Off has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Add',$main['control_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Compensatory Time-Off cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->CompensatoryTimeOff->find('first',array(

      'contain' => array(

        'CompensatoryTimeOffImage' => array(

          'conditions' => array(

            'CompensatoryTimeOffImage.visible' => true

          ),

        ),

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

        'CompensatoryTimeOffAr' => array(

          'conditions' => array(

            'CompensatoryTimeOffAr.visible' => true

          ),

        ),

        'CompensatoryTimeOffSub' => array(

          'conditions' => array(

            'CompensatoryTimeOffSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CompensatoryTimeOff.id'    => $id,

        'CompensatoryTimeOff.visible' => true,

      )

    ));

    if(!empty($data['CompensatoryTimeOffSub'])){

      foreach ($data['CompensatoryTimeOffSub'] as $key => $value) {

        $data['CompensatoryTimeOffSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

        $data['CompensatoryTimeOffSub'][$key]['coc_hour'] = isset($value['coc_hour']) ? intval($value['coc_hour']) : null;

        $data['CompensatoryTimeOffSub'][$key]['coc_minute'] = isset($value['coc_minute']) ? intval($value['coc_minute']) : null;

      }

    }

    $data['CompensatoryTimeOff']['date_applied'] = !is_null($data['CompensatoryTimeOff']['date_applied'])? date('m/d/Y', strtotime($data['CompensatoryTimeOff']['date_applied'])):null;

    $data['CompensatoryTimeOff']['period_from'] = !is_null($data['CompensatoryTimeOff']['period_from'])? date('m/d/Y', strtotime($data['CompensatoryTimeOff']['period_from'])):null;

    $data['CompensatoryTimeOff']['period_to'] = !is_null($data['CompensatoryTimeOff']['period_to'])? date('m/d/Y', strtotime($data['CompensatoryTimeOff']['period_to'])):null;

    $data['CompensatoryTimeOff']['period'] = $data['CompensatoryTimeOff']['period_from'].' - '.$data['CompensatoryTimeOff']['period_to'];

    $data['CompensatoryTimeOff']['approved_by_name'] = '';

    if(isset($data['CompensatoryTimeOff']['approved_by_id']) && ($data['CompensatoryTimeOff']['approve'] == 1 || $data['CompensatoryTimeOff']['approve'] == 4)){

      $user = $this->User->findById($data['CompensatoryTimeOff']['approved_by_id']);

      $data['CompensatoryTimeOff']['approved_by_name'] = @$user['User']['name'];

    }

    $data['CompensatoryTimeOff']['confirmed_by_name'] = '';

    if(isset($data['CompensatoryTimeOff']['confirmed_by_id']) && ($data['CompensatoryTimeOff']['approve'] == 1 || $data['CompensatoryTimeOff']['approve'] == 4)){

      $user = $this->User->findById($data['CompensatoryTimeOff']['confirmed_by_id']);

      $data['CompensatoryTimeOff']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['CompensatoryTimeOff']['disapproved_by_name'] = '';

    if(isset($data['CompensatoryTimeOff']['disapproved_by_id']) && $data['CompensatoryTimeOff']['approve'] == 2){

      $user = $this->User->findById($data['CompensatoryTimeOff']['disapproved_by_id']);

      $data['CompensatoryTimeOff']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['CompensatoryTimeOff']['cancelled_by_name'] = '';

    if(isset($data['CompensatoryTimeOff']['cancelled_by_id']) && $data['CompensatoryTimeOff']['approve'] == 3){

      $user = $this->User->findById($data['CompensatoryTimeOff']['cancelled_by_id']);

      $data['CompensatoryTimeOff']['cancelled_by_name'] = @$user['User']['name'];

    }

    $ctoImage = array();

    if(!empty($data['CompensatoryTimeOffImage'])){

      foreach($data['CompensatoryTimeOffImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $ctoImage[] = array(

            'imageSrc' => $this->base . '/uploads/cto/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );

        }

      }
    }
    
    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

      'ctoImage' =>$ctoImage

    );

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function edit($id = null){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['CompensatoryTimeOff'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_applied'] = isset($main['date_applied']) ? date('Y-m-d', strtotime($main['date_applied'])) : null;

    $main['period_from'] = isset($main['period_from']) ? date('Y-m-d', strtotime($main['period_from'])) : null;

    $main['period_to'] = isset($main['period_to']) ? date('Y-m-d', strtotime($main['period_to'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    $ar = $this->request->data['CompensatoryTimeOffAr'];

    $sub = $this->request->data['CompensatoryTimeOffSub'];

   if($this->CompensatoryTimeOff->save($main)) {
    
      $this->AccomplishmentReport->updateAll(

        array('AccomplishmentReport.cto_id' => NULL),

        array('AccomplishmentReport.cto_id' => $id)

      );
    
      $this->CompensatoryTimeOffAr->updateAll(

        array('CompensatoryTimeOffAr.visible' => 0),

        array('CompensatoryTimeOffAr.cto_id' => $id)

      );
    
      $this->CompensatoryTimeOffSub->updateAll(

        array('CompensatoryTimeOffSub.visible' => 0),

        array('CompensatoryTimeOffSub.cto_id' => $id)

      );
    
      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.cto_id' => $id)

      );

      if(!empty($ar)){
        
        foreach ($ar as $key => $value) {

          $ar[$key]['period_from'] = isset($value['period_from'])? date('Y/m/d', strtotime($value['period_from'])):null;

          $ar[$key]['period_to'] = isset($value['period_to'])? date('Y/m/d', strtotime($value['period_to'])):null;

          $ar[$key]['cto_id'] = $id;

          if(!is_null(@$value['accomplishment_report_id'])){

            $ar_id = $value['accomplishment_report_id'];

            $query = $this->AccomplishmentReport->query("

              UPDATE

                accomplishment_reports as AccomplishmentReport

              SET

                AccomplishmentReport.cto_id = $id

              WHERE

                AccomplishmentReport.id = $ar_id

            ");

          }

        }

        $this->CompensatoryTimeOffAr->savemany($ar);
      
      }

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['cto_id'] = $id;

        }

        $this->CompensatoryTimeOffSub->savemany($sub);
      
      }

      $response = array(

        'ok'  => true,

        'msg' => 'Compensatory Time-Off has been successfully updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Edit',$main['control_no']); 

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Compensatory Time-Off cannot be updated this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->CompensatoryTimeOff->findById($id);

    if ($this->CompensatoryTimeOff->hide($id)){

      $this->CompensatoryTimeOffAr->updateAll(

        array('CompensatoryTimeOffAr.visible' => 0),

        array('CompensatoryTimeOffAr.cto_id' => $id)

      );

      $this->CompensatoryTimeOffSub->updateAll(

        array('CompensatoryTimeOffSub.visible' => 0),

        array('CompensatoryTimeOffSub.cto_id' => $id)

      );
    
      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.cto_id' => $id)

      );

      $response = array(

        'ok' =>true,

        'msg' =>'Compensatory Time-Off has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Delete',@$main['CompensatoryTimeOff']['control_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Compensatory Time-Off cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->CompensatoryTimeOffImage->findById($id);

    if ($this->CompensatoryTimeOffImage->hide($id)) {

      $path = "uploads/cto/" . @$data['CompensatoryTimeOffImage']['cto_id'];

      $orgfile = $path . '/' . @$data['CompensatoryTimeOffImage']['images'];

      if(file_exists($orgfile)){

        unlink(@$orgfile);

      }

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg' => 'File has been deleted.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->CompensatoryTimeOff->findById($id);

    $tableDeduction = array('0.002'=>1,'0.004'=>2,'0.006'=>3,'0.008'=>4,'0.010'=>5,'0.012'=>6,'0.015'=>7,'0.017'=>8,'0.019'=>9,'0.021'=>10,'0.023'=>11,'0.025'=>12,'0.027'=>13,'0.029'=>14,'0.031'=>15,'0.033'=>16,'0.035'=>17,'0.037'=>18,'0.040'=>19,'0.042'=>20,'0.044'=>21,'0.046'=>22,'0.048'=>23,'0.050'=>24,'0.052'=>25,'0.054'=>26,'0.056'=>27,'0.058'=>28,'0.060'=>29,'0.062'=>30,'0.065'=>31,'0.067'=>32,'0.069'=>33,'0.071'=>34,'0.073'=>35,'0.075'=>36,'0.077'=>37,'0.079'=>38,'0.081'=>39,'0.083'=>41,'0.085'=>41,'0.087'=>42,'0.090'=>43,'0.092'=>44,'0.094'=>45,'0.096'=>46,'0.098'=>47,'0.100'=>48,'0.102'=>49,'0.104'=>50,'0.106'=>51,'0.108'=>52,'0.110'=>53,'0.112'=>54,'0.115'=>55,'0.117'=>56,'0.119'=>57,'0.121'=>58,'0.123'=>59,'0.123'=>60);

    $employee = $this->Employee->findById($app['CompensatoryTimeOff']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->CompensatoryTimeOff->create();

    if($this->CompensatoryTimeOff->save($data)){

      //for LEAVE CREDITS

      $leave_credit = $this->LeaveCredit->find('first',array(

        'conditions' => array(
              
          'LeaveCredit.employee_id' => $app['CompensatoryTimeOff']['employee_id'],

          'LeaveCredit.visible' => true

        )

      ));

      $coc = 0;

      if(isset($app['CompensatoryTimeOff']['no_of_hours'])){

        $dayDeduct = $app['CompensatoryTimeOff']['no_of_hours'] * 0.125;

      }

      // if($dayDeduct > 0){

        if(!empty($leave_credit)){

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->save(array(

            'leave_credit_id' => @$leave_credit['LeaveCredit']['id'],

            'period'          => $app['CompensatoryTimeOff']['date_applied'],

            'particulars'     => 'CTO - '.$app['CompensatoryTimeOff']['control_no'],

            'vl_wp'       => $dayDeduct,

            'cto_id'          => $id

          ));

        }else{

          $tmp = $this->LeaveCredit->find('count', array());

          $code = "LC-".str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

          $this->LeaveCredit->create();

          $this->LeaveCredit->save(array(

            'code' => $code,

            'employee_id' => $app['CompensatoryTimeOff']['employee_id'],

            'employee_name' => $app['CompensatoryTimeOff']['employee_name'],

            'number_of_credits' => 0,

            'date' => $app['CompensatoryTimeOff']['date_applied'],

            'remarks' => 'NA'

          ));

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->save(array(

            'leave_credit_id' => $this->LeaveCredit->getLastInsertId(),

            'period'          => $app['CompensatoryTimeOff']['date_applied'],

            'particulars'     => 'CTO - '.$app['CompensatoryTimeOff']['control_no'],

            'vl_wp'       => $dayDeduct,

            'cto_id'          => $id

          ));

        }

      // }

      //END for LEAVE CREDITS

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['CompensatoryTimeOff']['employee_id']);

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

                $Email->template('cto-approve', 'mytemplate');

                $_SESSION['name'] = @$name; 

                $_SESSION['control_no'] = @$app['CompensatoryTimeOff']['control_no']; 

                $_SESSION['emp_num'] = @$app['CompensatoryTimeOff']['emp_num']; 

                $_SESSION['employee_name'] = @$app['CompensatoryTimeOff']['employee_name']; 

                $_SESSION['id'] = $id; 

                $Email->to($email, $name);

                $Email->subject('Compensatory Time-Off');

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

        'msg'  => 'Compensatory Time-Off has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Approve',@$app['CompensatoryTimeOff']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Compensatory Time-Off coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->CompensatoryTimeOff->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->CompensatoryTimeOff->create();

    if($this->CompensatoryTimeOff->save($data)){

      

      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['CompensatoryTimeOff']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('cto-confirm', 'mytemplate');

            $_SESSION['name'] = @$name; 

            $_SESSION['control_no'] = @$app['CompensatoryTimeOff']['control_no']; 

            $_SESSION['emp_num'] = @$app['CompensatoryTimeOff']['emp_num']; 

            $_SESSION['employee_name'] = @$app['CompensatoryTimeOff']['employee_name']; 

            $_SESSION['id'] = $id; 

            $Email->to($email, $name);

            $Email->subject('Compensatory Time-Off');

            $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

            $Email->send();

          }

        }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Compensatory Time-Off has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Confirm',@$app['CompensatoryTimeOff']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Compensatory Time-Off coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->CompensatoryTimeOff->findById($id);

    $employee = $this->Employee->findById($app['CompensatoryTimeOff']['employee_id']);

    $user = $this->CompensatoryTimeOff->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->CompensatoryTimeOff->create();

    if($this->CompensatoryTimeOff->save($data)){
    
      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.cto_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Compensatory Time-Off has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Disapproved',@$app['CompensatoryTimeOff']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Compensatory Time-Off coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->CompensatoryTimeOff->findById($id);

    $employee = $this->Employee->findById($app['CompensatoryTimeOff']['employee_id']);

    $user = $this->CompensatoryTimeOff->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->CompensatoryTimeOff->create();

    if($this->CompensatoryTimeOff->save($data)){
    
      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.cto_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Compensatory Time-Off has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Compensatory Time-Off', 'Cancel',@$app['CompensatoryTimeOff']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Compensatory Time-Off coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}