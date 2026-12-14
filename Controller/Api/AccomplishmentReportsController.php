<?php

App::uses('CakeEmail', 'Network/Email');

class AccomplishmentReportsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'AccomplishmentReport',

    'AccomplishmentReportSub',

    'AccomplishmentReportImage',

    'UserLog',

    'User',

    'LeaveCreditComputation',

    'LeaveCredit',

    'DailyTimeRecord',

    'DailyTimeRecordSub',

    'HolidayManagement'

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

      $officeId = $office[0]['PlantillaOffice']['id'];

      if(!is_null($officeId)){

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

      $conditions['date'] = "AND AccomplishmentReport.period_from = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND AccomplishmentReport.period_from >= '$start' AND AccomplishmentReport.period_from <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND AccomplishmentReport.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND AccomplishmentReport.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('AccomplishmentReport'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('AccomplishmentReport');

    //transform data

    $ar = array();

    if(!empty($tmpData)){
      
      foreach ($tmpData as $data) {

        $ar [] = array(

          'id'             => $data['AccomplishmentReport']['id'],

          'control_no'     => $data['AccomplishmentReport']['control_no'],

          'emp_num'        => $data['AccomplishmentReport']['emp_num'],  

          'name'           => $data['AccomplishmentReport']['employee_name'],

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'period'         => fdate($data['AccomplishmentReport']['period_from'],'m/d/Y').' - '.fdate($data['AccomplishmentReport']['period_to'],'m/d/Y'),

          'status'         => $data['AccomplishmentReport']['approve'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $ar,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AccomplishmentReport']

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

    $main = $this->request->data['AccomplishmentReport'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['period_from'] = isset($main['period_from']) ? date('Y-m-d', strtotime($main['period_from'])) : null;

    $main['period_to'] = isset($main['period_to']) ? date('Y-m-d', strtotime($main['period_to'])) : null;

    $sub = $this->request->data['AccomplishmentReportSub'];

    //validation of coc

    $coc = 0;

    $vl_all = 0;

    $bool = true;

    $startDate = isset($main['period_from'])? date('Y-m-d', strtotime($main['period_from'])):null;

    $endDate = isset($main['period_to'])? date('Y-m-d', strtotime($main['period_to'])):null;
    
    $employee_id = $main['employee_id'];

    if(!empty($sub)){

      $credits = $this->LeaveCreditComputation->query("

        SELECT

          IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl,

          IFNULL(LeaveCreditComputationAll.vl_all,0) as vl_all

        FROM

          leave_credits as LeaveCredit LEFT JOIN 

          leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id LEFT JOIN

          (

            SELECT

              LeaveCreditComputation.leave_credit_id,

              IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl_all

            FROM

              leave_credit_computations AS LeaveCreditComputation

            WHERE

              LeaveCreditComputation.visible = true AND

              (LeaveCreditComputation.cto_id IS NOT NULL OR LeaveCreditComputation.ar_id IS NOT NULL)

            GROUP BY


              LeaveCreditComputation.leave_credit_id

          ) as LeaveCreditComputationAll ON LeaveCreditComputationAll.leave_credit_id = LeaveCredit.id

        WHERE 

          LeaveCredit.visible = true AND

          LeaveCreditComputation.visible = true AND

          (LeaveCreditComputation.cto_id IS NOT NULL OR LeaveCreditComputation.ar_id IS NOT NULL) AND

          DATE(LeaveCreditComputation.period) >= '$startDate' AND

          DATE(LeaveCreditComputation.period) <= '$endDate' AND

          LeaveCredit.employee_id = $employee_id

        GROUP BY

          LeaveCredit.id

      ");

      $coc = !empty($credits) ? $credits[0][0]['vl'] : 0;

      foreach ($sub as $key => $value) {

        if(@$value['coc_hour'] > 0){

          $coc += $value['coc_hour'];

        }

        if(@$value['coc_minute'] > 0){

          $coc += ($value['coc_minute'] / 60);

        }

        if($coc > 40){

          $bool = false;

          break;

        }

      }

      $creditAll = $this->LeaveCreditComputation->query("

        SELECT

          IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl_all

        FROM

          leave_credits as LeaveCredit LEFT JOIN

          leave_credit_computations AS LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id

        WHERE

          LeaveCredit.visible = true AND

          LeaveCreditComputation.visible = true AND

          (LeaveCreditComputation.cto_id IS NOT NULL OR LeaveCreditComputation.ar_id IS NOT NULL) AND

          LeaveCredit.employee_id = $employee_id

        GROUP BY

          LeaveCreditComputation.leave_credit_id

      ");

      $vl_all = !empty($creditAll) ? $creditAll[0][0]['vl_all'] : 0;

      if($vl_all > 120){

        $bool = false;

      }

    }

    //end validation of coc

    if($bool){

      if($this->AccomplishmentReport->save($main)) {

        $id = $this->AccomplishmentReport->getLastInsertId();

        //FILE UPLOADING

        if (count($_FILES) > 0) {

          foreach($_FILES as $image){

            for($ctr = 0; $ctr < count($image['name']); $ctr++){

              $path = "uploads/accomplishments/$id";

              if(!file_exists('uploads')) mkdir('uploads');

              if(!file_exists('uploads/accomplishments')) mkdir('uploads/accomplishments');

              if(!file_exists($path)) mkdir($path);
              
              move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

              $names[$ctr] = $image['name'][$ctr];

            }

          }

          $newPRImage = @$_FILES['attachment']['name'];

          $datasImages = array();

          if(!empty($newPRImage)){

            if(isset($this->request->data['AccomplishmentReportImage'])){

              foreach ($this->request->data['AccomplishmentReportImage'][count($this->request->data['AccomplishmentReportImage']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['accomplishment_report_id'] = $id;

                $datasImages[] = $valueImages;

              }

              $this->AccomplishmentReportImage->saveMany(@$datasImages);

            }

          }

        }

        //END

        if(!empty($sub)){
          
          foreach ($sub as $key => $value) {

            $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

            $sub[$key]['accomplishment_report_id'] = $id;

          }

          $this->AccomplishmentReportSub->savemany($sub);
        
        }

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

                  $Email->template('ar', 'mytemplate');

                  $_SESSION['name'] = @$name; 

                  $_SESSION['control_no'] = @$main['control_no']; 

                  $_SESSION['emp_num'] = @$main['emp_num']; 

                  $_SESSION['employee_name'] = @$main['employee_name']; 

                  $_SESSION['id'] = $this->AccomplishmentReport->getLastInsertId(); 

                  $Email->to($email, $name);

                  $Email->subject('Accomplishment Report');

                  $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                  $Email->send();

                }

              }

            }

          }

        //EMAIL VERIFICATION

        $response = array(

          'ok'  => 1,

          'msg' => 'Accomplishment Report has been successfully saved.',
        
        );

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Accomplishment Report', 'Add',$main['control_no']); 

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'Accomplishment Report cannot be saved this time.',

        );

      }

    }else{

      $response = array(

        'ok'  => 2,

        'credits'=> $coc,

        'bool' => $bool,

        'msg' => 'COC applied exceeds the maximum balance for this month '.fdate($startDate,'F Y'),

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->AccomplishmentReport->find('first',array(

      'contain' => array(

        'AccomplishmentReportImage' => array(

          'conditions' => array(

            'AccomplishmentReportImage.visible' => true

          ),

        ),

        'AccomplishmentReportSub' => array(

          'conditions' => array(

            'AccomplishmentReportSub.visible' => true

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

      ),

      'conditions' => array(

        'AccomplishmentReport.id'    => $id,

        'AccomplishmentReport.visible' => true,

      )

    ));

    if(!empty($data['AccomplishmentReportSub'])){

      foreach ($data['AccomplishmentReportSub'] as $key => $value) {

        $data['AccomplishmentReportSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

        $data['AccomplishmentReportSub'][$key]['ot_pay_hour'] = isset($value['ot_pay_hour']) ? intval($value['ot_pay_hour']) : null;

        $data['AccomplishmentReportSub'][$key]['ot_pay_minute'] = isset($value['ot_pay_minute']) ? intval($value['ot_pay_minute']) : null;

        $data['AccomplishmentReportSub'][$key]['coc_hour'] = isset($value['coc_hour']) ? intval($value['coc_hour']) : null;

        $data['AccomplishmentReportSub'][$key]['coc_minute'] = isset($value['coc_minute']) ? intval($value['coc_minute']) : null;

        //admin comparison of time in and out of overtime

        $ar = $this->DailyTimeRecord->find('first',array(

          'contain' => array(

            'DailyTimeRecordEmployee' => array(

              'DailyTimeRecordSub' => array(

                'conditions' => array(

                  'DailyTimeRecordSub.visible' => true,

                  'DailyTimeRecordSub.date' => $value['date']

                ),

              ),

              'conditions' => array(

                'DailyTimeRecordEmployee.visible'=> true,

                'DailyTimeRecordEmployee.selected'=> true,

                'DailyTimeRecordEmployee.employee_id'=> $data['AccomplishmentReport']['employee_id']

              ),

            ),

          ),

          'conditions'=> array(

            'DailyTimeRecord.visible' => true,

            'DailyTimeRecord.startDate <=' => $value['date'],

            'DailyTimeRecord.endDate >=' => $value['date'],

          ),

        ));

        if(isset($ar['DailyTimeRecordEmployee'][0])){

          foreach ($ar['DailyTimeRecordEmployee'][0]['DailyTimeRecordSub'] as $keys => $values) {

            $data['AccomplishmentReportSub'][$key]['am_in_actual'] = isset($values['am_in']) && $values['am_in'] != 'NULL' ? fdate($values['am_in'],'h:iA') : NULL;

            $data['AccomplishmentReportSub'][$key]['am_out_actual'] = isset($values['am_out']) && $values['am_out'] != 'NULL' ? fdate($values['am_out'],'h:iA') : NULL;

            $data['AccomplishmentReportSub'][$key]['pm_in_actual'] = isset($values['pm_in']) && $values['pm_in'] != 'NULL' ? fdate($values['pm_in'],'h:iA') : NULL;

            $data['AccomplishmentReportSub'][$key]['pm_out_actual'] = isset($values['pm_out']) && $values['pm_out'] != 'NULL' ? fdate($values['pm_out'],'h:iA') : NULL;

            $data['AccomplishmentReportSub'][$key]['ot_in_actual'] = isset($values['ot_in']) && $values['ot_in'] != 'NULL' ? fdate($values['ot_in'],'h:iA') : NULL;

            $data['AccomplishmentReportSub'][$key]['ot_out_actual'] = isset($values['ot_out']) && $values['ot_out'] != 'NULL' ? fdate($values['ot_out'],'h:iA') : NULL;

            $data['AccomplishmentReportSub'][$key]['day_in_word'] = isset($value['date']) ? fdate($value['date'],'l') : null;

          }

        }

        //end admin comparison of time in and out of overtime

      }

    }

    $data['AccomplishmentReport']['period_from'] = !is_null($data['AccomplishmentReport']['period_from'])? date('m/d/Y', strtotime($data['AccomplishmentReport']['period_from'])):null;

    $data['AccomplishmentReport']['period_to'] = !is_null($data['AccomplishmentReport']['period_to'])? date('m/d/Y', strtotime($data['AccomplishmentReport']['period_to'])):null;

    $data['AccomplishmentReport']['period'] = $data['AccomplishmentReport']['period_from'].' - '.$data['AccomplishmentReport']['period_to'];

    $data['AccomplishmentReport']['approved_by_name'] = '';

    if(isset($data['AccomplishmentReport']['approved_by_id']) && ($data['AccomplishmentReport']['approve'] == 1 || $data['AccomplishmentReport']['approve'] == 4)){

      $user = $this->User->findById($data['AccomplishmentReport']['approved_by_id']);

      $data['AccomplishmentReport']['approved_by_name'] = @$user['User']['name'];

    }

    $data['AccomplishmentReport']['confirmed_by_name'] = '';

    if(isset($data['AccomplishmentReport']['confirmed_by_id']) && ($data['AccomplishmentReport']['approve'] == 1 || $data['AccomplishmentReport']['approve'] == 4)){

      $user = $this->User->findById($data['AccomplishmentReport']['confirmed_by_id']);

      $data['AccomplishmentReport']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['AccomplishmentReport']['disapproved_by_name'] = '';

    if(isset($data['AccomplishmentReport']['disapproved_by_id']) && $data['AccomplishmentReport']['approve'] == 2){

      $user = $this->User->findById($data['AccomplishmentReport']['disapproved_by_id']);

      $data['AccomplishmentReport']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['AccomplishmentReport']['cancelled_by_name'] = '';

    if(isset($data['AccomplishmentReport']['cancelled_by_id']) && $data['AccomplishmentReport']['approve'] == 3){

      $user = $this->User->findById($data['AccomplishmentReport']['cancelled_by_id']);

      $data['AccomplishmentReport']['cancelled_by_name'] = @$user['User']['name'];

    }

    $accomplishmentImage = array();

    if(!empty($data['AccomplishmentReportImage'])){

      foreach($data['AccomplishmentReportImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $accomplishmentImage[] = array(

            'imageSrc' => $this->base . '/uploads/accomplishments/' . $id . '/' . @$image['images'],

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

      'accomplishmentImage'  =>  $accomplishmentImage,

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

    $main = $this->request->data['AccomplishmentReport'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['period_from'] = isset($main['period_from']) ? date('Y-m-d', strtotime($main['period_from'])) : null;

    $main['period_to'] = isset($main['period_to']) ? date('Y-m-d', strtotime($main['period_to'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    $sub = $this->request->data['AccomplishmentReportSub'];

    //validation of coc

    $coc = 0;

    $vl_all = 0;

    $bool = true;

    $startDate = isset($main['period_from'])? date('Y-m-d', strtotime($main['period_from'])):null;

    $endDate = isset($main['period_to'])? date('Y-m-d', strtotime($main['period_to'])):null;
    
    $employee_id = $main['employee_id'];

    if(!empty($sub)){

      $credits = $this->LeaveCreditComputation->query("

        SELECT

          IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl,

          IFNULL(LeaveCreditComputationAll.vl_all,0) as vl_all

        FROM

          leave_credits as LeaveCredit LEFT JOIN 

          leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id LEFT JOIN

          (

            SELECT

              LeaveCreditComputation.leave_credit_id,

              IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl_all

            FROM

              leave_credit_computations AS LeaveCreditComputation

            WHERE

              LeaveCreditComputation.visible = true AND

              (LeaveCreditComputation.cto_id IS NOT NULL OR LeaveCreditComputation.ar_id IS NOT NULL)

            GROUP BY


              LeaveCreditComputation.leave_credit_id

          ) as LeaveCreditComputationAll ON LeaveCreditComputationAll.leave_credit_id = LeaveCredit.id

        WHERE 

          LeaveCredit.visible = true AND

          LeaveCreditComputation.visible = true AND

          (LeaveCreditComputation.cto_id IS NOT NULL OR LeaveCreditComputation.ar_id IS NOT NULL) AND

          DATE(LeaveCreditComputation.period) >= '$startDate' AND

          DATE(LeaveCreditComputation.period) <= '$endDate' AND

          LeaveCredit.employee_id = $employee_id

        GROUP BY

          LeaveCredit.id

      ");

      $coc = !empty($credits) ? $credits[0][0]['vl'] : 0;

      foreach ($sub as $key => $value) {

        if(@$value['coc_hour'] > 0){

          $coc += $value['coc_hour'];

        }

        if(@$value['coc_minute'] > 0){

          $coc += ($value['coc_minute'] / 60);

        }

        if($coc > 40){

          $bool = false;

          break;

        }

      }

      $creditAll = $this->LeaveCreditComputation->query("

        SELECT

          IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl_all

        FROM

          leave_credits as LeaveCredit LEFT JOIN

          leave_credit_computations AS LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id

        WHERE

          LeaveCredit.visible = true AND

          LeaveCreditComputation.visible = true AND

          (LeaveCreditComputation.cto_id IS NOT NULL OR LeaveCreditComputation.ar_id IS NOT NULL) AND

          LeaveCredit.employee_id = $employee_id

        GROUP BY

          LeaveCreditComputation.leave_credit_id

      ");

      $vl_all = !empty($creditAll) ? $creditAll[0][0]['vl_all'] : 0;

      if($vl_all > 120){

        $bool = false;

      }

    }

    //end validation of coc

    if($bool){

      if($this->AccomplishmentReport->save($main)) {
      
        $this->AccomplishmentReportSub->updateAll(

          array('AccomplishmentReportSub.visible' => 0),

          array('AccomplishmentReportSub.accomplishment_report_id' => $id)

        );

        if(!empty($sub)){
          
          foreach ($sub as $key => $value) {

            $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

            $sub[$key]['accomplishment_report_id'] = $id;

          }

          $this->AccomplishmentReportSub->savemany($sub);
        
        }

        $response = array(

          'ok'  => true,

          'msg' => 'Accomplishment Report has been successfully saved.',
        
        );

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Accomplishment Report', 'Edit',$main['control_no']); 

      } else {

        $response = array(

        'ok' =>false,

        'msg'=> 'Accomplishment Report cannot be saved this time.',

        'data' =>$this->request->data,

        );

      }

    }else{

      $response = array(

        'ok'  => 2,

        'credits'=> $credits,

        'bool' => $bool,

        'msg' => 'COC applied exceeds the maximum balance for this month '.fdate($startDate,'F Y'),

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->AccomplishmentReport->findById($id);

    if ($this->AccomplishmentReport->hide($id)){

      $this->AccomplishmentReportSub->updateAll(

        array('AccomplishmentReportSub.visible' => 0),

        array('AccomplishmentReportSub.accomplishment_report_id' => $id)

      );

      $response = array(

        'ok' =>true,

        'msg' =>'Accomplishment Report has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Accomplishment Report', 'Delete',@$main['AccomplishmentReport']['control_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Accomplishment Report cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->AccomplishmentReportImage->findById($id);

    if ($this->AccomplishmentReportImage->hide($id)) {

      $path = "uploads/accomplishments/" . @$data['AccomplishmentReportImage']['accomplishment_report_id'];

      $orgfile = $path . '/' . @$data['AccomplishmentReportImage']['images'];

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

    $app = $this->AccomplishmentReport->findById($id);

    $employee = $this->Employee->findById($app['AccomplishmentReport']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->AccomplishmentReport->create();

    if($this->AccomplishmentReport->save($data)){

      //EMAIL VERIFICATION

        $requestor = $this->Employee->findById($app['AccomplishmentReport']['employee_id']);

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

                $Email->template('ar-approve', 'mytemplate');

                $_SESSION['name'] = @$name; 

                $_SESSION['control_no'] = @$app['AccomplishmentReport']['control_no']; 

                $_SESSION['emp_num'] = @$app['AccomplishmentReport']['emp_num']; 

                $_SESSION['employee_name'] = @$app['AccomplishmentReport']['employee_name']; 

                $_SESSION['id'] = $id; 

                $Email->to($email, $name);

                $Email->subject('Accomplishment Report');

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

        'msg'  => 'Accomplishment Report has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Accomplishment Report', 'Approve',@$app['AccomplishmentReport']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Accomplishment Report coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->AccomplishmentReport->findById($id);

    $app = $this->AccomplishmentReport->find('first',array(

      'contain' => array(

        'AccomplishmentReportSub' => array(

          'conditions' => array(

            'AccomplishmentReportSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'AccomplishmentReport.id'    => $id,

        'AccomplishmentReport.visible' => true,

      )

    ));

    $employee = $this->Employee->findById($app['AccomplishmentReport']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $confirmed_date = date('Y-m-d');

    $tableDeduction = array('0.002'=>1,'0.004'=>2,'0.006'=>3,'0.008'=>4,'0.010'=>5,'0.012'=>6,'0.015'=>7,'0.017'=>8,'0.019'=>9,'0.021'=>10,'0.023'=>11,'0.025'=>12,'0.027'=>13,'0.029'=>14,'0.031'=>15,'0.033'=>16,'0.035'=>17,'0.037'=>18,'0.040'=>19,'0.042'=>20,'0.044'=>21,'0.046'=>22,'0.048'=>23,'0.050'=>24,'0.052'=>25,'0.054'=>26,'0.056'=>27,'0.058'=>28,'0.060'=>29,'0.062'=>30,'0.065'=>31,'0.067'=>32,'0.069'=>33,'0.071'=>34,'0.073'=>35,'0.075'=>36,'0.077'=>37,'0.079'=>38,'0.081'=>39,'0.083'=>41,'0.085'=>41,'0.087'=>42,'0.090'=>43,'0.092'=>44,'0.094'=>45,'0.096'=>46,'0.098'=>47,'0.100'=>48,'0.102'=>49,'0.104'=>50,'0.106'=>51,'0.108'=>52,'0.110'=>53,'0.112'=>54,'0.115'=>55,'0.117'=>56,'0.119'=>57,'0.121'=>58,'0.123'=>59,'0.123'=>60);

    $this->AccomplishmentReport->create();

    if($this->AccomplishmentReport->save($data)){

      //for LEAVE CREDITS

      $leave_credit = $this->LeaveCredit->find('first',array(

        'conditions' => array(
              
          'LeaveCredit.employee_id' => $app['AccomplishmentReport']['employee_id'],

          'LeaveCredit.visible' => true

        )

      ));

      //HOLIDAY
      
      $holiday = Set::extract('{}.HolidayManagement',$this->HolidayManagement->find('all',array(
          
        'conditions' => array(

          'HolidayManagement.visible' => true

        ),

      )));

      $particulars = '';

      $hour = 0;

      $minute = 0;

      if(!empty($app['AccomplishmentReportSub'])){

        foreach ($app['AccomplishmentReportSub'] as $key => $value) {

          //1 for regular shift and 1.5 for weekendds and holidays

          $keys = array_search(fdate($value['date'],'m/d'),array_column($holiday, 'date'));

          $in_aray = in_array(fdate($value['date'],'m/d'),array_column($holiday, 'date'));

          if($keys >= 0 && $in_aray){

            $hour += $value['coc_hour'] * 1.5;

            $minute += $value['coc_minute'] * 1.5;

          }else{

            if(fdate($value['date'],'l') == 'Saturday' || fdate($value['date'],'l') == 'Sunday'){

              $hour += $value['coc_hour'] * 1.5;

              $minute += $value['coc_minute'] * 1.5;
              
            }else{

              $hour += $value['coc_hour'];

              $minute += $value['coc_minute'];

            }

          }

          //for particulars coc

          if(count($app['AccomplishmentReportSub']) == 1){

            $particulars .= fdate($value['date'],'F d, Y');

          }else{

            if($key == 0){

              $particulars .= fdate($value['date'],'F d,');

            }else if(($key + 1) < count($app['AccomplishmentReportSub'])){

              $particulars .= fdate($value['date'],'d,');

            }else{

              $particulars .= fdate($value['date'],'d/Y');

            }

          }

        }

      }

      $coc = 0;

      if($hour > 0){

        $coc += $hour;

      }

      if($minute > 0){

        $coc += $minute;

      }

      if($coc > 0){

        if(!empty($leave_credit)){

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->save(array(

            'leave_credit_id' => @$leave_credit['LeaveCredit']['id'],

            'period'          => $confirmed_date,

            'particulars'     => $particulars,

            'vl_earned'       => $coc,

            'cto_id'          => $id

          ));

        }else{

          $tmp = $this->LeaveCredit->find('count', array());

          $code = "LC-".str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

          $this->LeaveCredit->create();

          $this->LeaveCredit->save(array(

            'code' => $code,

            'employee_id'       => $app['AccomplishmentReport']['employee_id'],

            'employee_name'     => $app['AccomplishmentReport']['employee_name'],

            'number_of_credits' => 0,

            'date'              => $confirmed_date,

            'remarks'           => 'NA'

          ));

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->save(array(

            'leave_credit_id' => $this->LeaveCredit->getLastInsertId(),

            'period'          => $confirmed_date,

            'particulars'     => $particulars,

            'vl_earned'       => $coc,

            'cto_id'          => $id

          ));

        }

      }

      //END for LEAVE CREDITS


      //EMAIL VERIFICATION

        $employeeData = $this->Employee->getEmployee($app['AccomplishmentReport']['employee_id']);

        if(isset($employeeData)){

          $name = @$employeeData['Employee']['proper_name'];

          $email = @$employeeData['Employee']['personal_email'];

          if(isset($email)){

            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('ar-confirm', 'mytemplate');

            $_SESSION['name'] = @$name; 

            $_SESSION['control_no'] = @$app['AccomplishmentReport']['control_no']; 

            $_SESSION['emp_num'] = @$app['AccomplishmentReport']['emp_num']; 

            $_SESSION['employee_name'] = @$app['AccomplishmentReport']['employee_name']; 

            $_SESSION['id'] = $id; 

            $Email->to($email, $name);

            $Email->subject('Accomplishment Report');

            $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

            $Email->send();

          }

        }

      //EMAIL VERIFICATION

      //DTR SYNC

        $sub = $this->AccomplishmentReportSub->find('all', array(

          'conditions' => array(

            'AccomplishmentReportSub.visible' => true,

            'AccomplishmentReportSub.accomplishment_report_id' => $id

          )

        ));

        $from = $app['AccomplishmentReport']['period_from'];

        $to = $app['AccomplishmentReport']['period_to'];

        $employee_id = $app['AccomplishmentReport']['employee_id'];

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

            DailyTimeRecordSub.date >= '$from' AND

            DailyTimeRecordSub.date <= '$to' AND

            DailyTimeRecordEmployee.visible = true AND

            DailyTimeRecordEmployee.employee_id = $employee_id AND

            DailyTimeRecordEmployee.selected = true 

        "));

        if(!empty($daily_time_record_subs)){

          foreach ($sub as $key => $value) {

            if($value['AccomplishmentReportSub']['ot_pay'] > 0){

              $date = $value['AccomplishmentReportSub']['date'];

              $in = fdate($value['AccomplishmentReportSub']['duration_from'],'H:i');

              $out = fdate($value['AccomplishmentReportSub']['duration_to'],'H:i');
            
              $query = $this->DailyTimeRecordSub->query("

                UPDATE

                  daily_time_record_subs as DailyTimeRecordSub LEFT JOIN

                  daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

                SET

                  DailyTimeRecordSub.ot_in = '$in',

                  DailyTimeRecordSub.ot_out = '$out'

                WHERE 

                  DailyTimeRecordEmployee.visible = true AND

                  DailyTimeRecordSub.visible = true AND

                  DailyTimeRecordEmployee.employee_id = $employee_id AND

                  DailyTimeRecordSub.date = '$date'

              ");

            }

          }

        }

      //END DTR SYNC

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Accomplishment Report has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Accomplishment Report', 'Confirm',@$app['AccomplishmentReport']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Accomplishment Report coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->AccomplishmentReport->findById($id);

    $employee = $this->Employee->findById($app['AccomplishmentReport']['employee_id']);

    $user = $this->AccomplishmentReport->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->AccomplishmentReport->create();

    if($this->AccomplishmentReport->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Accomplishment Report has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Accomplishment Report', 'Disapproved',@$app['AccomplishmentReport']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Accomplishment Report coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->AccomplishmentReport->findById($id);

    $employee = $this->Employee->findById($app['AccomplishmentReport']['employee_id']);

    $user = $this->AccomplishmentReport->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->AccomplishmentReport->create();

    if($this->AccomplishmentReport->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Accomplishment Report has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Accomplishment Report', 'Cancel',@$app['AccomplishmentReport']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Accomplishment Report coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}