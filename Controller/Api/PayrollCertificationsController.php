<?php

class PayrollCertificationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'Employee',

    'PersonalPdsIndex',

    'EmployeeTraining',

    'EmployeePosition',

    'EmploymentStatus',

    'EmployeeChildren',

    'EmployeePds',

    'EmployeePerformance',

    'EmployeeSeminar',

    'Department',

    'EmployeePreviousEmployer',

    'EmployeeSalary',

    'EmployeeBonus',

    'Appointment',

    'Reward',

    'PerformanceManagement',

    'EmployeeService',

    'EmployeeVoluntary',

    'EmployeeLearning',

    'EmployeeOther',
    
    'EmployeeReference',

    'PayrollRecord',

    'PayrollRecordSub'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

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

      $conditions['date'] = "AND PayrollRecord.date = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PayrollRecord.date >= '$start' AND PayrollRecord.date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND PayrollRecordSub.employee_id = '$employeeId'"; 

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }
    
    $this->paginate = array('PayrollRecord' => array(

      'limit' => 25,

      'page' => $page,

      'conditions' => $conditions,

      'extra' => array('type' => 'self-payroll-cert')

    ));

    $tmpData = $this->paginate('PayrollRecord');

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $payrollRecord = $data['PayrollRecord'];

        $datas[] = array(

          'id'            => $payrollRecord['id'],

          'code'          => $payrollRecord['code'],

          'e_type'        => $data['EmploymentStatus']['name'],

          'type'          => $payrollRecord['type'],

          'month'         => $payrollRecord['month'],

          'period'        => $payrollRecord['period'],

          'startDate'     => date('m/d/Y',strtotime($payrollRecord['startDate'])),

          'endDate'       => date('m/d/Y',strtotime($payrollRecord['endDate'])),

        );  

      }

    }
      
    $response = array(

      'ok'        =>true,

      'data'      => $datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PayrollRecord']
    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

    return $response['data'];

  }

  public function view($id = null) {

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $data = $this->PayrollRecord->find('first',array(

      'contain' => array(

        'PlantillaOffice',

        'EmploymentStatus',

        'PayrollRecordSub' => array(

          'PayrollRecordAllowance' => array(

            'conditions' => array(

              'PayrollRecordAllowance.visible' => true

            ),

          ),

          'PayrollRecordDeduction' => array(

            'conditions' => array(

              'PayrollRecordDeduction.visible' => true

            ),

          ),

          'conditions' => array(

            'PayrollRecordSub.visible' => true,

            'PayrollRecordSub.selected' => 1,

            'PayrollRecordSub.employee_id' => $employeeId

          ),

        ),

      ),

      'conditions' => array(

        'PayrollRecord.id' => $id

      )

    ));

    if (!empty($data)) {

      $data['PayrollRecord']['startDate'] = isset($data['PayrollRecord']['startDate']) ? fdate($data['PayrollRecord']['startDate'],'m/d/Y') : null;

      $data['PayrollRecord']['endDate'] = isset($data['PayrollRecord']['endDate']) ? fdate($data['PayrollRecord']['endDate'],'m/d/Y') : null;

      $data['PayrollRecord']['date'] = isset($data['PayrollRecord']['date']) ? fdate($data['PayrollRecord']['date'],'m/d/Y') : null;

      $data['PayrollRecord']['daily_time_record_id_old'] = isset($data['PayrollRecord']['daily_time_record_id']) ? $data['PayrollRecord']['daily_time_record_id'] : null;

      $data['PayrollRecord']['gross'] = 0;
      $data['PayrollRecord']['allowance'] = 0;
      $data['PayrollRecord']['deduction'] = 0;
      $data['PayrollRecord']['net'] = 0;
      $data['PayrollRecord']['totalHours'] = 0;
      $data['PayrollRecord']['regular_ot'] = 0;
      $data['PayrollRecord']['holiday_ot'] = 0;

      if (!empty($data['PayrollRecord']['PayrollRecordSub'])) {
        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $sub) {
          $data['PayrollRecord']['gross'] += isset($sub['rate_per_month']) ? floatval($sub['rate_per_month']) : 0;
          $data['PayrollRecord']['allowance'] += isset($sub['allowances']) ? floatval($sub['allowances']) : 0;
          $data['PayrollRecord']['deduction'] += isset($sub['deduction']) ? floatval($sub['deduction']) : 0;
          $data['PayrollRecord']['net'] += isset($sub['net_income']) ? floatval($sub['net_income']) : 0;
          $data['PayrollRecord']['totalHours'] += isset($sub['totalHours']) ? floatval($sub['totalHours']) : 0;
          $data['PayrollRecord']['regular_ot'] += isset($sub['regular_ot']) ? floatval($sub['regular_ot']) : 0;
          $data['PayrollRecord']['holiday_ot'] += isset($sub['holiday_ot']) ? floatval($sub['holiday_ot']) : 0;
        }
      }

    }  
    
    $response = array(

      'ok'   => true,

      'data' => $data

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  // public function edit($id = null) {

  //   if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

  //   $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

  //   $this->request->data = json_decode($_POST['data'], true);  

  //   $employee = @$this->request->data['Employee'];  

  //   $employeePds = @$this->request->data['EmployeePds'];  

  //   $children = @$this->request->data['EmployeeChildren'];

  //   $previousEmployer = @$this->request->data['EmployeePreviousEmployer'];

  //   $employeeSalary = @$this->request->data['EmployeeSalary'];

  //   $employeeBonus = @$this->request->data['EmployeeBonus'];

  //   $employeeService = @$this->request->data['EmployeeService'];

  //   $employeeVoluntary = @$this->request->data['EmployeeVoluntary'];

  //   $employeeLearning = @$this->request->data['EmployeeLearning'];

  //   $employeeOther = @$this->request->data['EmployeeOther'];

  //   $employeeReference = @$this->request->data['EmployeeReference'];

  //   $employee['dateHired'] = isset($employee['dateHired'])? date('Y-m-d', strtotime($employee['dateHired'])):null; 

  //   $employee['date_of_birth'] = isset($employee['date_of_birth'])? date('Y-m-d', strtotime($employee['date_of_birth'])):null; 

  //   // check uploaded file exists

  //   $employeeId = $id;

  //   if (isset($_FILES['file'])) $employee['image'] = $_FILES['file']['name'];

  //   if (isset($_FILES['signature'])) $employee['signature'] = $_FILES['signature']['name'];

  //   if (isset($_FILES['mark'])) $employee['mark'] = $_FILES['mark']['name'];

  //   if($this->Employee->save($employee)){

  //     if (!empty($employeePds)) {

  //       $employeePds['date_of_issuance'] = isset($employeePds['date_of_issuance'])? date('Y-m-d', strtotime($employeePds['date_of_issuance'])):null;

  //       $employeePds['elemSchool'] = @$employeePds['elems'][0].','.@$employeePds['elems'][1].','.@$employeePds['elems'][2].','.@$employeePds['elems'][3].','.@$employeePds['elems'][4].','.@$employeePds['elems'][5].','.@$employeePds['elems'][6];

  //       $employeePds['secSchool'] = @$employeePds['sec'][0].','.@$employeePds['sec'][1].','.@$employeePds['sec'][2].','.@$employeePds['sec'][3].','.@$employeePds['sec'][4].','.@$employeePds['sec'][5].','.@$employeePds['sec'][6];

  //       $employeePds['vocCourse'] = @$employeePds['voc'][0].','.@$employeePds['voc'][1].','.@$employeePds['voc'][2].','.@$employeePds['voc'][3].','.@$employeePds['voc'][4].','.@$employeePds['voc'][5].','.@$employeePds['voc'][6];

  //       $employeePds['college'] = @$employeePds['col'][0].','.@$employeePds['col'][1].','.@$employeePds['col'][2].','.@$employeePds['col'][3].','.@$employeePds['col'][4].','.@$employeePds['col'][5].','.@$employeePds['col'][6];

  //       $employeePds['gradStudies'] = @$employeePds['grad'][0].','.@$employeePds['grad'][1].','.@$employeePds['grad'][2].','.@$employeePds['grad'][3].','.@$employeePds['grad'][4].','.@$employeePds['grad'][5].','.@$employeePds['grad'][6];

  //       $employeePds['employeeId'] = $employeeId;

  //       $this->Employee->EmployeePds->save($employeePds);

  //     }
        
  //     $this->EmployeeService->updateAll(

  //       array('EmployeeService.visible' => 0),

  //       array('EmployeeService.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeVoluntary->updateAll(

  //       array('EmployeeVoluntary.visible' => 0),

  //       array('EmployeeVoluntary.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeLearning->updateAll(

  //       array('EmployeeLearning.visible' => 0),

  //       array('EmployeeLearning.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeOther->updateAll(

  //       array('EmployeeOther.visible' => 0),

  //       array('EmployeeOther.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeReference->updateAll(

  //       array('EmployeeReference.visible' => 0),

  //       array('EmployeeReference.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeChildren->updateAll(

  //       array('EmployeeChildren.visible' => 0),

  //       array('EmployeeChildren.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeePreviousEmployer->updateAll(

  //       array('EmployeePreviousEmployer.visible' => 0),

  //       array('EmployeePreviousEmployer.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeSalary->updateAll(

  //       array('EmployeeSalary.visible' => 0),

  //       array('EmployeeSalary.employeeId' => $employeeId)

  //     );
        
  //     $this->EmployeeBonus->updateAll(

  //       array('EmployeeBonus.visible' => 0),

  //       array('EmployeeBonus.employeeId' => $employeeId)

  //     );

  //     // save employeeService

  //     if (!empty($employeeService)) {

  //       foreach ($employeeService as $key => $data) {

  //         $employeeService[$key]['employeeId'] = $employeeId; 

  //         $employeeService[$key]['date'] = isset($data['date'])? date('Y-m-d', strtotime($data['date'])):null;

  //         $employeeService[$key]['date_validity'] = isset($data['date_validity'])? date('Y-m-d', strtotime($data['date_validity'])):null;  

  //       }
        
  //       $this->EmployeeService->saveMany($employeeService);

  //     }

  //     // save employeeVoluntary

  //     if (!empty($employeeVoluntary)) {

  //       foreach ($employeeVoluntary as $key => $data) {

  //         $employeeVoluntary[$key]['employeeId'] = $employeeId; 

  //         $employeeVoluntary[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

  //         $employeeVoluntary[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

  //       }
        
  //       $this->EmployeeVoluntary->saveMany($employeeVoluntary);

  //     }

  //     // save employeeLearning

  //     if (!empty($employeeLearning)) {

  //       foreach ($employeeLearning as $key => $data) {

  //         $employeeLearning[$key]['employeeId'] = $employeeId; 

  //         $employeeLearning[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

  //         $employeeLearning[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

  //       }
        
  //       $this->EmployeeLearning->saveMany($employeeLearning);

  //     }

  //     // save employeeOther

  //     if (!empty($employeeOther)) {

  //       foreach ($employeeOther as $key => $data) {

  //         $employeeOther[$key]['employeeId'] = $employeeId; 

  //       }
        
  //       $this->EmployeeOther->saveMany($employeeOther);

  //     }

  //     // save employeeReference

  //     if (!empty($employeeReference)) {

  //       foreach ($employeeReference as $key => $data) {

  //         $employeeReference[$key]['employeeId'] = $employeeId; 

  //       }
        
  //       $this->EmployeeReference->saveMany($employeeReference);

  //     }

  //     // save employee children

  //     if (!empty($children)) {

  //       foreach ($children as $key => $data) {

  //         $children[$key]['employeeId'] = $employeeId; 

  //         $children[$key]['birthDate'] = isset($data['birthDate']) ? fdate($data['birthDate'],'Y-m-d') : NULL;

  //       }
        
  //       $this->Employee->EmployeeChildren->saveMany($children);

  //     }

  //     // save EmployeePreviousEmployer

  //     if (!empty($previousEmployer)) {

  //       foreach ($previousEmployer as $key => $data) {

  //         $previousEmployer[$key]['employeeId'] = $employeeId; 

  //         $previousEmployer[$key]['start_date'] = isset($data['start_date']) ? fdate($data['start_date'],'Y-m-d') : NULL;

  //         $previousEmployer[$key]['end_date'] = isset($data['end_date']) ? fdate($data['end_date'],'Y-m-d') : NULL;

  //       }
        
  //       $this->EmployeePreviousEmployer->saveMany($previousEmployer);

  //     }

  //     // save EmployeePreviousEmployer

  //     if (!empty($employeeSalary)) {

  //       foreach ($employeeSalary as $key => $data) {

  //         $employeeSalary[$key]['employeeId'] = $employeeId; 

  //         $employeeSalary[$key]['date'] = isset($data['date']) ? fdate($data['date'],'Y-m-d') : NULL;

  //       }
        
  //       $this->EmployeeSalary->saveMany($employeeSalary);

  //     }

  //     // save EmployeePreviousEmployer

  //     if (!empty($employeeBonus)) {

  //       foreach ($employeeBonus as $key => $data) {

  //         $employeeBonus[$key]['employeeId'] = $employeeId; 

  //         $employeeBonus[$key]['date'] = isset($data['date']) ? fdate($data['date'],'Y-m-d') : NULL;

  //       }
        
  //       $this->EmployeeBonus->saveMany($employeeBonus);

  //     }
      
      
  //     // upload member image

  //     if (isset($_FILES['file'])) {

  //       $file = $_FILES['file'];

  //       if(!file_exists('uploads')) mkdir('uploads');

  //       if(!file_exists('uploads/employees')) mkdir('uploads/employees');

  //       $imagePath = "uploads/employees/$employeeId";

  //       if(!file_exists($imagePath)) mkdir($imagePath);

  //       move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

  //     } 

  //     // upload member image

  //     if (isset($_FILES['signature'])) {

  //       $file = $_FILES['signature'];

  //       if(!file_exists('uploads')) mkdir('uploads');

  //       if(!file_exists('uploads/signatures')) mkdir('uploads/signatures');

  //       $imagePath = "uploads/signatures/$employeeId";

  //       if(!file_exists($imagePath)) mkdir($imagePath);

  //       move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

  //     } 

  //     // upload member image

  //     if (isset($_FILES['mark'])) {

  //       $file = $_FILES['mark'];

  //       if(!file_exists('uploads')) mkdir('uploads');

  //       if(!file_exists('uploads/marks')) mkdir('uploads/marks');

  //       $imagePath = "uploads/marks/$employeeId";

  //       if(!file_exists($imagePath)) mkdir($imagePath);

  //       move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

  //     } 
  //     $response = array(

  //       'ok'   => true,

  //       'msg'  => 'Employee has been updated.',

  //       'data' => $employee

  //     );

  //     $this->loadModel('UserLog');

  //     $this->UserLog->addLogs('Employee', 'Edit - '.$employee['employeeNumber']);  

  //   } else {

  //     $response = array(

  //       'ok'   => false,

  //       'msg'  => 'Employee cannot be saved this time.',

  //     );

  //   }  

  //   $this->set(array(

  //     'response'   => $response,

  //     '_serialize' => 'response'

  //   ));

  // }

}