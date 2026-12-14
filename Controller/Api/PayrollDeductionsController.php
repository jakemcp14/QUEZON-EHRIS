<?php

class PayrollDeductionsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'Loan',

    'PersonalDeduction',

    'GovernmentService'

  );

  public function index() {

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $total = 0;

    $tmp = Set::extract('{n}.Employee',$this->Employee->query("SELECT * FROM(

      SELECT

        Employee.employeeNumber,

        CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

        Employee.id as employee_id,

        IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

        Employee.bir_yes,

        Employee.pagibig_yes,

        Employee.philhealth_yes,

        Employee.gsis_yes,

        Employee.pagibig_bracket,

        Employee.philhealth_bracket,

        Employee.bir_bracket

      FROM

        employees as Employee LEFT JOIN

        plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        (
          
          SELECT 

            PlantillaPersonnel.employee_id,

            (CASE WHEN Employee.employmentStatusId = 4 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

          FROM 

            plantilla_personnels as PlantillaPersonnel LEFT JOIN

            employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

            (

              SELECT 

                PlantillaSalarySchedule.*

              FROM

                plantilla_salary_schedules as PlantillaSalarySchedule

              WHERE

                PlantillaSalarySchedule.visible = true

            ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id

          WHERE 

            Employee.visible = true AND

            PlantillaPersonnel.visible = true

          ORDER BY

            PlantillaPersonnel.id DESC

        ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id
      
      WHERE

        Employee.visible = true AND

        Employee.id = $employeeId

      GROUP BY

        Employee.id

      ORDER BY  

        full_name ASC ) as Employee"

    ));

    $employees['Employee'] = $tmp[0];

    $philhealth = 0;
    
    $pagIbig = 0;
    
    $tax = 0;

    $gsis = 0;

    if($employees['Employee']['philhealth_yes']){

      $philhealth = floatval($employees['Employee']['philhealth_bracket']);

      $total += floatval($philhealth);

    }

    if($employees['Employee']['pagibig_yes']){

      $pagIbig = floatval($employees['Employee']['pagibig_bracket']);

      $total += floatval($pagIbig);

    }

    if($employees['Employee']['bir_bracket']){

      $tax = floatval($employees['Employee']['bir_bracket']);

      $total += floatval($tax);

    }

    if($employees['Employee']['gsis_yes']){

      $gsis = $this->GovernmentService->get_range(floatval($employees['Employee']['rate_per_month']));

      $total += floatval($gsis);

    }

    $deductionArray = array();

    $deductionArray[] = array(

      'type' => 'GSIS',

      'amount' => (float)($gsis)

    );

    $deductionArray[] = array(

      'type' => 'PHILHEALTH',

      'amount' => (float)($philhealth)

    );

    $deductionArray[] = array(

      'type' => 'PAGIBIG',

      'amount' => (float)($pagIbig)

    );

    $deductionArray[] = array(

      'type' => 'TAX',

      'amount' => (float)($tax)

    );

    //for deductions

    $ded = $this->PersonalDeduction->find('first',array(

      'contain' => array(

        'PersonalDeductionSub' => array(

          'conditions' => array(

            'PersonalDeductionSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PersonalDeduction.visible' => true,

        'PersonalDeduction.employee_id' => $employeeId

      ),

      'order' => array('PersonalDeduction.date' =>'DESC')

    ));

    $otherDeduction = 0;

    if(!empty($ded['PersonalDeductionSub'])){

      foreach ($ded['PersonalDeductionSub'] as $keys => $values) {

        $deductionArray[] = array(

          'type' => $values['type'],

          'amount' => (float)($values['amount'])

        );

        $total += floatval($values['amount']);

      }
    
    }

    $loans = $this->Loan->query("

      SELECT

        Loan.id,
    
        Loan.deduct,

        LoanType.name,

        IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) as balance

      FROM

        loans as Loan LEFT JOIN 

        loan_types as LoanType ON LoanType.id = Loan.loan_type_id LEFT JOIN

        employees as Employee ON Employee.id = Loan.employee_id LEFT JOIN

        (

          SELECT 

            LoanPayment.loan_id,

            IFNULL(SUM(LoanPayment.payAmount),0) as totalPaid

          FROM

            loan_payments as LoanPayment  

          WHERE

            LoanPayment.visible  = true

          GROUP BY

            LoanPayment.loan_id

        ) as LoanPayment ON LoanPayment.loan_id = Loan.id

      WHERE

        Employee.visible = true AND

        LoanType.visible = true AND

        Loan.visible = true AND

        Loan.closed = false AND

        Loan.hold = false AND

        Employee.id = $employeeId AND

        IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) > 0

    ");

    if(!empty($loans)){

      foreach ($loans as $keys => $values) {

        $deductionArray[] = array(

          'type' => $values['LoanType']['name'],

          'amount' => (float)($values['Loan']['deduct'])

        );

        $total += floatval($values['Loan']['deduct']);

      }

    }

    // end for deductions

    $response = array(

      'ok'        => true,

      'data'      => $deductionArray,

      'total'     => $total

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