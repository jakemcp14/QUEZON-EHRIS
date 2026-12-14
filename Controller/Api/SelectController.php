<?php
class SelectController extends AppController
{
  // libi
  public $layout = null;

  public $uses = array(


    'Employee',

    'Department',

    'EmployeePosition',

    'LawopRequest',

    'Philhealth',

    'PagIbig',

    'EmploymentStatus',

    'Category',

    'EmployeeType',

    'Employee',

    'Labor',

    'Leave',

    'EmployeeSeminar',

    'EmployeeTraining',

    'OvertimeRequest',

    'Loan',

    'DailyTimeRecord',

    'EmployeePerformance',

    'Role',

    'Philhealth',

    'OpcrIpcrRequest',

    'SocialSecuritySystem',

    'Reward',

    'Appointment',

    'Category',

    'CategoryDescription',

    'EmployeeCompetencyAssessment',

    'LearningDevelopment',

    'PerformanceManagement',

    'Plantillas',

    'DailyTimeRecordSub',

    'Country',

    'TrainingRecomendation',

    'TrainingProvider',

    'TrainingTitle',

    'Resource',

    'TrainingFacility',

    'PlantillaOffice',

    'PlantillaDivision',

    'PlantillaSection',

    'PlantillaItem',

    'PlantillaPosition',

    'CompetenciesMaintenance',

    'PlantillaSalarySchedule',

    'Evaluation',

    'RaterBuildUp',

    'PositionProfiling',

    'CompetenciesMaintenanceBehaviour',

    'IndividualPlan',

    'OrganizationPlan',

    'LeaveApplication',

    'OfficialTravelRequest',

    'PayrollRecord',

    'Allowance',

    'PayrollRequest',

    'OtherIncomeRegistry',

    'OrPosting',

    'ProvincialDevelopment',

    'InvestmentProgram',

    'ElAgenda',

    'BalanceScorecard',

    'AnnualInvestment',

    'Pcc',

    'PostingDar',

    'Per',

    'Activity',

    'CalendarActivity',

    'TrainingAttendance',

    'Lap',

    'NationalAward',

    'AgencyLevelAward',

    'Incentive',

    'WalkInApplicant',

    'OnlineJobApplicant',

    'ApprovalApplicant',

    'Casual',

    'JobOrder',

    'LeaveCredit',

    'TardinessBuildUp',

    'LeavePermitApplication',

    'GenerationSalaryAdjustment',

    'GenerationStepIncrement',

    'MagnacartaRegistration',

    'LeaveWithoutPay',

    'PlantillaPersonnel',

    'LeaveStation',

    'ObasApplication',

    'IdPrintRequest',

    'PassSlip',

    'PascoApplication',

    'PersonalDeduction',

    'RemittanceRepayment',

    'Account',

    'TypeOfLeave',

    'ContractService',

    'GovernmentService',

    'PagIbig',

    'Ipcr',

    'Opcr',

    'TypeOfNationalAward',

    'TypeOfAgencyAward',

    'TypeOfIncentive',

    'Deduction',

    'PersonalDeduction',

    'PersonalDeductionSub',

    'LeaveCredit',

    'PublicationVacantPosition',

    'OrganizationalChart',

    'FunctionalChart',

    'PositionChart',

    'JobDescription',

    'PlantillaService',

    'PlantillaUnit',

    'LoanType',

    'Tax',

    'VehicleRequest',

    'HolidayManagement',

    'AccomplishmentReport',

    'DailyTimeRecordRealTime',

    'LocatorSlip',

    'CompensatoryTimeOff',

    'TypeOfAllowance',

    'PurchaseRequest',

    'PurchaseRequestSub',

    'Purchase',

    'Supplier',

    'CivilStatus',

    'Religion',

    'Canvass',

    'PurchaseOrder',

    'FundCluster',

    'PropertyAcknowledgementReceipt',

    'InventoryCustodianSlip',

    'AcceptanceAndInspectionReport',

    'RequisitionAndIssuanceSlip',

    'PayType',

    'ItemCategory',

    'Tblcategory',

    'Tblsubcategory',

    'BuildOpcr',

    'Promotion',

    'Permission',

    'AuthorityToRenderOvertime',

    'Cse',

    'Bonus',

    'TypeOfBonus',

    'DtrManualEntryRequest',

    'LeaveCancellationRequest',

    'SalaryTaxSub',

    'PtwarKrasKpi',

    'PtwarJobPerformance',

    'SelectionProcess',

    'NationalAwardNomination',

    'AgencyLevelAwardNomination',

    'IncentiveNomination',

    'NationalAwardBeneficiary',

    'TrainingNomination',

    'AgencyLevelAwardBeneficiary',

    'IncentiveBeneficiary',

    'WorkSuspensionManagement',

    'Saln',

    'EmployeeAssignment',

    'EmploymentCertificate',

    'LoyaltyRequest',

    'Salary',

    'Factor',

    'EditAccessPeriod'

  );

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
    $this->Auth->allow(array('index'));
  }

  protected function _convertLeaveCreditMinutes($minutes)
  {
    // $minutes here is actually HOURS from the DTR query (totalHours field)
    // Convert hours to minutes first
    // $totalMinutes = round($minutes * 60); // e.g. 3.534 hrs * 60 = 212 minutes
    $totalMinutes = round($minutes);

    if ($totalMinutes <= 0) {
      return 0.000;
    }

    $tableDeduction = array(
      1 => 0.002,
      2 => 0.004,
      3 => 0.006,
      4 => 0.008,
      5 => 0.010,
      6 => 0.013,
      7 => 0.015,
      8 => 0.017,
      9 => 0.019,
      10 => 0.021,
      11 => 0.023,
      12 => 0.025,
      13 => 0.027,
      14 => 0.029,
      15 => 0.031,
      16 => 0.033,
      17 => 0.035,
      18 => 0.038,
      19 => 0.040,
      20 => 0.042,
      21 => 0.044,
      22 => 0.046,
      23 => 0.048,
      24 => 0.050,
      25 => 0.052,
      26 => 0.054,
      27 => 0.056,
      28 => 0.058,
      29 => 0.060,
      30 => 0.063,
      31 => 0.065,
      32 => 0.067,
      33 => 0.069,
      34 => 0.071,
      35 => 0.073,
      36 => 0.075,
      37 => 0.077,
      38 => 0.079,
      39 => 0.081,
      40 => 0.083,
      41 => 0.085,
      42 => 0.088,
      43 => 0.090,
      44 => 0.092,
      45 => 0.094,
      46 => 0.096,
      47 => 0.098,
      48 => 0.100,
      49 => 0.102,
      50 => 0.104,
      51 => 0.106,
      52 => 0.108,
      53 => 0.110,
      54 => 0.113,
      55 => 0.115,
      56 => 0.117,
      57 => 0.119,
      58 => 0.121,
      59 => 0.123,
      60 => 0.125
    );

    $dayDeduction = 0;

    // Each full 60-minute block = 0.125 day
    while ($totalMinutes >= 60) {
      $dayDeduction += 0.125;
      $totalMinutes -= 60;
    }

    // Remaining minutes — look up in table
    if ($totalMinutes > 0) {
      // Clamp to max key in table (60)
      $lookup = min((int)round($totalMinutes), 60);
      if (isset($tableDeduction[$lookup])) {
        $dayDeduction += $tableDeduction[$lookup];
      }
    }

    return round($dayDeduction, 3);
  }

  public function index($arr = array())
  {

    $datas = array();

    $code  = null;

    $year = $this->Global->Settings('active_year');

    if (isset($this->request->query['code']))

      $code = $this->request->query['code'];

    if ($code == 'track') {

      $pcode = $this->request->query['pcode'];

      $dtr_type = $this->request->query['dtr_type'];

      $date = date('Y-m-d');

      $time = date('h:i A');

      $query = '';

      $am_in = '';

      $am_out = '';

      $pm_in = '';

      $pm_out = '';

      $ot_in = '';

      $ot_out = '';

      if ($dtr_type == 'AM IN') {

        $query = "DailyTimeRecordSub.am_in = '$time'";

        $am_in = $time;
      } else if ($dtr_type == 'AM OUT') {

        $query = "DailyTimeRecordSub.am_out = '$time'";

        $am_out = $time;
      } else if ($dtr_type == 'PM IN') {

        $query = "DailyTimeRecordSub.pm_in = '$time'";

        $pm_in = $time;
      } else if ($dtr_type == 'PM OUT') {

        $query = "DailyTimeRecordSub.pm_out = '$time'";

        $pm_out = $time;
      } else if ($dtr_type == 'OT IN') {

        $query = "DailyTimeRecordSub.ot_in = '$time'";

        $ot_in = $time;
      } else {

        $query = "DailyTimeRecordSub.ot_out = '$time'";

        $ot_out = $time;
      }

      if ($pcode !== '' && $pcode !== null) {

        $employee = $this->Employee->find('first', array(

          'conditions' => array(

            'Employee.visible' => true,

            'Employee.employeeNumber' => $pcode

          ),

        ));

        if (count($employee) > 0) {

          $record = $this->DailyTimeRecordRealTime->find('count', array(

            'conditions' => array(

              'DailyTimeRecordRealTime.visible' => true,

              'DailyTimeRecordRealTime.dtr_type' => $dtr_type,

              'DailyTimeRecordRealTime.date' => $date,

              'DailyTimeRecordRealTime.employee_id' => $employee['Employee']['id']

            ),

          ));

          if ($record > 0) {

            $datas = array(

              'status' => 4,

              'employee_id' => $employee['Employee']['id']

            );
          } else {

            $employee_id = $employee['Employee']['id'];

            $empData = $this->Employee->find('first', array(

              'contain' => array(

                'PlantillaOffice' => array('name'),

                'PlantillaPosition' => array('name', 'item_number_id', 'salary_grade_id', 'step'),

              ),

              'conditions' => array(

                'Employee.id' => $employee_id

              ),


            ));

            $this->DailyTimeRecordRealTime->create();

            $this->DailyTimeRecordRealTime->save(array(

              'employee_id' => $employee_id,

              'date' => $date,

              'am_in' => $am_in,

              'am_out' => $am_out,

              'pm_in' => $pm_in,

              'pm_out' => $pm_out,

              'ot_in' => $ot_in,

              'ot_out' => $ot_out,

              'dtr_type' => $dtr_type,

              'employeeNumber' => $empData['Employee']['employeeNumber'],

              'employee_name' => $empData['Employee']['proper_name'],

              'position' => $empData['PlantillaPosition']['name'],

              'office' => $empData['PlantillaOffice']['name']

            ));

            $dtr = $this->DailyTimeRecord->query("

              UPDATE

                daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

                daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id

              SET

                $query

              WHERE 

                DailyTimeRecordEmployee.visible = true AND

                DailyTimeRecordSub.visible = true AND

                DailyTimeRecordSub.date = '$date' AND

                DailyTimeRecordEmployee.employee_id = $employee_id

            ");

            $datas = array(

              'status' => 1,

              'employee_id' => $employee['Employee']['id']

            );
          }
        } else {

          $datas = array(

            'status' => 3,

            'employee_id' => $employee['Employee']['id']

          );
        }
      }
    } else if ($code == 'check-employee-saln') {

      $employee_id = $this->request->query['employee_id'];

      $employee = $this->Employee->findById($employee_id);

      $saln_count = $this->Saln->find('count', array(

        'conditions' => array(

          'Saln.visible' => true,

          'Saln.employee_id' => $employee_id,

        )

      ));

      if ($saln_count == 0) {

        $this->Saln->create();

        $this->Saln->save(array(

          'code' => 'SALN-' . str_pad($saln_count + 1, 5, "0", STR_PAD_LEFT),

          'employee_id' => $employee_id,

          'employee_name' => $employee['Employee']['lastName'] . ', ' . $employee['Employee']['firstName'],

          'date' => date('Y-m-d')

        ));
      }

      $saln = $this->Saln->find('first', array(

        'conditions' => array(

          'Saln.visible' => true,

          'Saln.employee_id' => $employee_id

        )

      ));

      $datas = $saln['Saln']['id'];
    } else if ($code == 'departments') {

      $tmp = $this->Department->find('all', array(

        'conditions' => array(

          'Department.visible' => true,

        ),

        'order' => array(

          'Department.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Department']['id'],

            'value' => $data['Department']['name'],

          );
        }
      }
    } else if ($code == 'selection-process') {

      $tmp = $this->SelectionProcess->find('all', array(

        'conditions' => array(

          'SelectionProcess.visible' => true,

        ),

        'order' => array(

          'SelectionProcess.step' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['SelectionProcess']['id'],

            'value' => $data['SelectionProcess']['description'],

          );
        }

        $datas[] = array(

          'id'    => 1000,

          'value' => 'DISAPPROVED',

        );
      }
    } else if ($code == 'loyalty-awardee') {

      $loyaltyAward = $this->Employee->query("

          SELECT Employee.*, PlantillaPosition.name, PlantillaPosition.id FROM employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON Employee.PlantillaPositionId = PlantillaPosition.id

          WHERE dateHired <= CURDATE() - INTERVAL 5 YEAR AND loyalty = false ORDER BY dateHired DESC;
        ");


      foreach ($loyaltyAward as $emp) {

        $datas[] = array(

          'id' => $emp['Employee']['id'],

          'value' => properCase($emp['Employee']['lastName'] . ", " . $emp['Employee']['firstName'] . " " . $emp['Employee']['middleName']),

          'position' => $emp['PlantillaPosition']['name']

        );
      }
    } else if ($code == 'tbl-categories') {

      $tmp = $this->Tblcategory->find('all', array(

        'conditions' => array(

          'Tblcategory.visible' => true

        ),

        'order' => array(

          'Tblcategory.CategoryName' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id' => $data['Tblcategory']['id'],

            'CategoryName' => $data['Tblcategory']['CategoryName'],

          );
        }
      }
    } else if ($code == 'tbl-sub-categories') {

      $CategoryId = @$this->request->query['CategoryId'];

      $tmp = $this->Tblsubcategory->find('all', array(

        'conditions' => array(

          'Tblsubcategory.visible' => true,

          'Tblsubcategory.CategoryId' => $CategoryId,

        ),

        'order' => array(

          'Tblsubcategory.Subcategory' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id' => $data['Tblsubcategory']['id'],

            'SubCategoryName' => $data['Tblsubcategory']['Subcategory'],

          );
        }
      }
    } else if ($code == 'countries') {

      $tmp = $this->Country->find('all', array(

        'conditions' => array(

          'Country.visible' => true,

        ),

        'order' => array(

          'Country.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Country']['id'],

            'value' => $data['Country']['name'],

          );
        }
      }
    } else if ($code == 'stock-item-categories') {

      $tmp = $this->ItemCategory->find('all', array(

        'conditions' => array(

          'ItemCategory.type' => 'STOCK',

          'ItemCategory.visible' => true

        ),

        'order' => array(

          'ItemCategory.id' => 'ASC'

        )

      ));

      foreach ($tmp as $k => $data) {

        $datas[] = array(

          'id'     => $data['ItemCategory']['id'],

          'value'  => strtoupper($data['ItemCategory']['name']),

        );
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'account-code-check') {

      $accountCode = @$this->request->query['accountCode'];

      $count = $this->Account->find('count', array(

        'conditions' => array(

          'Account.visible'  => true,

          'Account.code' => $accountCode

        )

      ));

      $datas = $count > 0 ? false : true;

      // members

    } else if ($code == 'accounts') {

      $conditions = array();

      $conditions['Account.visible'] = true;

      $tmp = $this->Account->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'Account.code' => 'ASC'
        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id' => $data['Account']['id'],

            'value' => $data['Account']['code'] . ' - ' . $data['Account']['name'],

            'code'  => $data['Account']['code'],

            'name'  => $data['Account']['name'],

          );
        }
      }

      // categories

    } else if ($code == 'payroll-generation-data') {

      $conn = '';

      if (isset($this->request->query['payroll_id'])) {

        $payroll_id = $this->request->query['payroll_id'];

        // $conn = "AND (PayrollRecord.pay_gen_id IS NULL OR PayrollRecord.id = $payroll_id)";

      } else {

        // $conn = "AND PayrollRecord.pay_gen_id IS NULL";

      }

      $this->loadModel('PayrollRequest');

      $datas = Set::extract('{n}.PayrollRequest', $this->PayrollRecord->query("SELECT * FROM (

        SELECT

          PayrollRequest.*,

          UPPER(CONCAT(IFNULL(PayrollRequest.code,''),' - ',PayrollRecord.type,' - ',DATE_FORMAT(PayrollRecord.startDate,'%M %e %Y'),' to ',DATE_FORMAT(PayrollRecord.endDate,'%M %e %Y'))) as value

        FROM

          payroll_requests as PayrollRequest LEFT JOIN

          payroll_records as PayrollRecord ON PayrollRecord.id = PayrollRequest.payroll_record_id

        WHERE

          PayrollRecord.visible = true AND

          PayrollRequest.visible = true $conn AND

          PayrollRequest.approved_by_id IS NOT NULL

        ORDER by

          PayrollRequest.code DESC  

        ) as PayrollRequest  

      "));
    } else if ($code == 'get-payroll-accounting') {

      $type_of_remmitance = @$this->request->query['type_of_remmitance'];

      $this->loadModel('PayrollRecordSub');

      $pay_gen = $this->PayrollRequest->findById($this->request->query['record_id']);

      $sub =  $this->PayrollRecordSub->get_sub($pay_gen['PayrollRequest']['payroll_record_id']);

      if (!empty($sub['PayrollRecordSub'])) {

        $sum = array_sum(Set::extract('PayrollRecordSub.{n}.net_income', $sub));
      }

      $entry = array();

      $amount = 0;

      $tax = 0;

      $gsis = 0;

      $pag_ibig = 0;

      $philhealth = 0;

      $tardiness = 0;

      $other = 0;

      $incentives = 0;

      $lb_salary_loan = 0;

      $otherDeduction = 0;

      $otherGsis = 0;

      $otherPagibig = 0;

      $pag_ibig_mpl = 0;

      $refund = 0;

      $bonus = 0;

      $pera = 0;

      $overtime = 0;

      $sss_loan = 0;

      $sss = 0;

      $monetization = 0;

      if (!empty($sub['PayrollRecordSub'])) {

        foreach ($sub['PayrollRecordSub'] as $key => $value) {

          $sss += floatval($value['sss']);

          $tax += floatval($value['tax']);

          $gsis += floatval($value['gsis']);

          $pag_ibig += floatval($value['pag_ibig']);

          $philhealth += floatval($value['philhealth']);

          $tardiness += floatval($value['tardiness']);

          $incentives += floatval($value['allowances']);

          $bonus += floatval($value['allowances']);

          $overtime += floatval($value['over_time']);

          $monetization += floatval($value['monetization']);

          $pera += floatval($value['allowances']);

          if (!empty($value['PayrollRecordDeduction'])) {

            foreach ($value['PayrollRecordDeduction'] as $keys => $values) {

              if ($values['loan']) {

                $loanData = $this->Loan->findById($values['loan_id']);

                //GSIS LOANS

                if (@$loanData['Loan']['loan_type_id'] == 77 || @$loanData['Loan']['loan_type_id'] == 66 || @$loanData['Loan']['loan_type_id'] == 71 || @$loanData['Loan']['loan_type_id'] == 72 || @$loanData['Loan']['loan_type_id'] == 65 || @$loanData['Loan']['loan_type_id'] == 67 || @$loanData['Loan']['loan_type_id'] == 68) {

                  $otherGsis += $values['amount'];
                }

                if (@$loanData['Loan']['loan_type_id'] == 69) {

                  $pag_ibig_mpl += $values['amount'];
                }

                if (@$loanData['Loan']['loan_type_id'] == 76) {

                  $lb_salary_loan += $values['amount'];
                }

                if (@$loanData['Loan']['loan_type_id'] == 70 || @$loanData['Loan']['loan_type_id'] == 75 || @$loanData['Loan']['loan_type_id'] == 80) {

                  $otherDeduction += $values['amount'];
                }

                if (@$loanData['Loan']['loan_type_id'] == 81) {

                  $otherDeduction += $values['amount'];
                }
              }

              if (!is_null(@$values['type_id'])) {

                if ($values['type_id'] == 5) {

                  $otherPagibig += $values['amount'];
                }

                if ($values['type_id'] == 4) {

                  $otherDeduction += $values['amount'];
                }

                if ($values['type_id'] == 8) {

                  $otherDeduction += $values['amount'];
                }

                if ($values['type_id'] == 9) {

                  $otherDeduction += $values['amount'];
                }

                if ($values['type_id'] == 13) {

                  $otherDeduction += $values['amount'];
                }
              }
            }
          }
        }
        //land bank salary loan
        if ($type_of_remmitance == 'ESL') {

          if ($lb_salary_loan > 0) {

            $amount = $lb_salary_loan;

            $entry[] = array(

              'account_id' => 1,

              'debit'  => $lb_salary_loan,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 2,

              'debit' => 0,

              'credit' => $lb_salary_loan

            );
          }
        } else if ($type_of_remmitance == 'INCENTIVE') {

          if ($incentives > 0) {

            $amount = $incentives;

            $entry[] = array(

              'account_id' => 12,

              'debit'  => $incentives,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 2,

              'debit' => 0,

              'credit' => $incentives

            );
          }
        }
      }

      $other = floatval($otherDeduction) + floatval($lb_salary_loan) + floatval($sss);;

      $gsis += floatval($otherGsis);

      $pag_ibig += floatval($otherPagibig);

      //for salary entry

      if ($type_of_remmitance == 'SALARY') {

        $amount = $sub['PayrollRecord']['net']  - floatval($tardiness);

        if ($sub['PayrollRecord']['basic'] > 0) {

          $entry[] = array(

            'account_id' => $sub['PayrollRecord']['employmentStatusId'] != 5 ? 122 : 121,

            'debit'  => $sub['PayrollRecord']['basic'] - floatval($tardiness),

            'credit' => $monetization

          );
        }

        if ($overtime > 0) {

          $entry[] = array(

            'account_id' => 136,

            'debit'  => $overtime,

            'credit' => 0

          );
        }

        if ($pera > 0) {

          $entry[] = array(

            'account_id' => 124,

            'debit'  => $pera,

            'credit' => 0

          );
        }

        if ($monetization > 0) {

          $entry[] = array(

            'account_id' => 118,

            'debit'  => $monetization,

            'credit' => 0

          );
        }

        if ($amount > 0) {

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit'  => $amount,

          );
        }

        if ($other > 0) {

          $entry[] = array(

            'account_id' => 163,

            'debit' => 0,

            'credit'  => $other,

          );
        }

        if ($tax > 0) {

          $entry[] = array(

            'account_id' => 110,

            'debit' => 0,

            'credit'  => $tax,

          );
        }

        if ($gsis > 0) {

          $entry[] = array(

            'account_id' => 111,

            'debit' => 0,

            'credit'  => $gsis,

          );
        }

        if ($philhealth > 0) {

          $entry[] = array(

            'account_id' => 114,

            'debit' => 0,

            'credit'  => $philhealth,

          );
        }

        if ($pag_ibig > 0) {

          $entry[] = array(

            'account_id' => 113,

            'debit' => 0,

            'credit'  => $pag_ibig,

          );
        }

        if ($pag_ibig_mpl > 0) {

          $entry[] = array(

            'account_id' => 112,

            'debit' => 0,

            'credit'  => $pag_ibig_mpl,

          );
        }
      }

      //step increment

      if ($type_of_remmitance == 'STEP INCREMENT') {

        $amount = $sub['PayrollRecord']['net'];

        if ($sub['PayrollRecord']['basic'] > 0) {

          $entry[] = array(

            'account_id' => 4,

            'debit'  => $sub['PayrollRecord']['basic'],

            'credit' => 0

          );
        }

        if ($tax > 0) {

          $entry[] = array(

            'account_id' => 5,

            'debit' => 0,

            'credit'  => $tax,

          );
        }

        if ($gsis > 0) {

          $entry[] = array(

            'account_id' => 6,

            'debit' => 0,

            'credit'  => $gsis,

          );
        }

        if ($pag_ibig > 0) {

          $entry[] = array(

            'account_id' => 7,

            'debit' => 0,

            'credit'  => $pag_ibig,

          );
        }

        if ($philhealth > 0) {

          $entry[] = array(

            'account_id' => 8,

            'debit' => 0,

            'credit'  => $philhealth,

          );
        }

        if ($other > 0) {

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit'  => $other,

          );
        }

        if ($amount > 0) {

          $entry[] = array(

            'account_id' => 2,

            'debit' => 0,

            'credit'  => $amount,

          );
        }
      }

      //step increment

      if ($type_of_remmitance == 'MONETIZATION') {

        $amount = $sub['PayrollRecord']['net'];

        if ($amount > 0) {

          $entry[] = array(

            'account_id' => 118,

            'debit'  => $amount,

            'credit' => 0

          );

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit'  => $amount,

          );
        }
      }

      //pera

      if ($type_of_remmitance == 'ALLOWANCE - PERA') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] != 'RATA') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 124,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //rata

      if ($type_of_remmitance == 'ALLOWANCE - RATA') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'RATA') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 125,

              'debit'  => $sub['PayrollRecord']['total'],

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 126,

              'debit' => $sub['PayrollRecord']['total2'],

              'credit'  => 0,

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //HAZARD

      if ($type_of_remmitance == 'ALLOWANCE - HAZARD') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'HAZARD') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 134,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //CLOTHING

      if ($type_of_remmitance == 'ALLOWANCE - CLOTHING') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'CLOTHING') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 127,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //MOBILE LOAD

      if ($type_of_remmitance == 'ALLOWANCE - MOBILE LOAD') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'MOBILE LOAD') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 161,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //REPRESENTATION

      if ($type_of_remmitance == 'ALLOWANCE - REPRESENTATION') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'REPRESENTATION ALLOWANCE') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 125,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //TRANSPORTATION

      if ($type_of_remmitance == 'ALLOWANCE - TRANSPORTATION') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'TRANSPORTATION ALLOWANCE') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 126,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //EXTRAORDINARY

      if ($type_of_remmitance == 'ALLOWANCE - EXTRAORDINARY') {

        if ($sub['PayrollRecord']['type'] == 'ALLOWANCE' && $sub['PayrollRecord']['pay_type_value'] == 'EXTRAORDINARY') {

          $amount = $sub['PayrollRecord']['net'];

          if ($amount > 0) {

            $entry[] = array(

              'account_id' => 162,

              'debit'  => $amount,

              'credit' => 0

            );

            $entry[] = array(

              'account_id' => 1,

              'debit' => 0,

              'credit'  => $amount,

            );
          }
        }
      }

      //OVERTIME

      if ($type_of_remmitance == 'OVERTIME') {

        $amount = $sub['PayrollRecord']['net'];

        if ($amount > 0) {

          $entry[] = array(

            'account_id' => 136,

            'debit'  => $amount,

            'credit' => 0

          );

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit'  => $amount,

          );
        }
      }

      //step increment

      if ($type_of_remmitance == 'PROMOTION') {

        $amount = $sub['PayrollRecord']['net'];

        if ($sub['PayrollRecord']['basic'] > 0) {

          $entry[] = array(

            'account_id' => 4,

            'debit'  => $sub['PayrollRecord']['basic'],

            'credit' => 0

          );
        }

        if ($tax > 0) {

          $entry[] = array(

            'account_id' => 5,

            'debit' => 0,

            'credit'  => $tax,

          );
        }

        if ($gsis > 0) {

          $entry[] = array(

            'account_id' => 6,

            'debit' => 0,

            'credit'  => $gsis,

          );
        }

        if ($pag_ibig > 0) {

          $entry[] = array(

            'account_id' => 7,

            'debit' => 0,

            'credit'  => $pag_ibig,

          );
        }

        if ($philhealth > 0) {

          $entry[] = array(

            'account_id' => 8,

            'debit' => 0,

            'credit'  => $philhealth,

          );
        }

        if ($other > 0) {

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit'  => $other,

          );
        }

        if ($amount > 0) {

          $entry[] = array(

            'account_id' => 2,

            'debit' => 0,

            'credit'  => $amount,

          );
        }
      }

      //BONUS

      if ($type_of_remmitance == 'BONUS - COLLECTIVE NEGOTIATION AGREEMENT') {

        if ($bonus > 0) {

          $amount = $bonus - $card_provider;

          $entry[] = array(

            'account_id' => 18,

            'debit'  => $bonus,

            'credit' => 0

          );

          if ($card_provider > 0) {

            $entry[] = array(

              'account_id' => 19,

              'debit'  => 0,

              'credit' => $card_provider,

            );
          }

          $entry[] = array(

            'account_id' => 2,

            'debit' => 0,

            'credit' => $amount

          );
        }
      } else if ($type_of_remmitance == 'BONUS - MID-YEAR BONUS') {

        if ($bonus > 0) {

          $amount = $bonus;

          $entry[] = array(

            'account_id' => 54,

            'debit'  => $bonus,

            'credit' => 0

          );

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit' => $bonus

          );
        }
      } else if ($type_of_remmitance == 'BONUS - PRODUCTIVITY ENHANCEMENT INCENTIVE') {

        if ($bonus > 0) {

          $amount = $bonus;

          $entry[] = array(

            'account_id' => 50,

            'debit'  => $bonus,

            'credit' => 0

          );

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit' => $bonus

          );
        }
      } else if ($type_of_remmitance == 'BONUS - ANNIVERSARY BONUS') {

        if ($bonus > 0) {

          $amount = $bonus;

          $entry[] = array(

            'account_id' => 142,

            'debit'  => $bonus,

            'credit' => 0

          );

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit' => $bonus

          );
        }
      } else if ($type_of_remmitance == 'BONUS - PERFORMANCE BASED BONUS') {

        if ($bonus > 0) {

          $amount = $bonus;

          $entry[] = array(

            'account_id' => 145,

            'debit'  => $bonus,

            'credit' => 0

          );

          $entry[] = array(

            'account_id' => 1,

            'debit' => 0,

            'credit' => $bonus

          );
        }
      }

      $datas = array(

        'payroll_record_id' => @$pay_gen['PayrollRequest']['payroll_record_id'],

        'amount' => round($amount, 2),

        'entry'  => $entry,

        'charge_to'    => @$pay_gen['PayrollRequest']['charge_to'],

        'description'  => @$pay_gen['PayrollRequest']['description'],

      );
    } else if ($code == 'search-employees') {

      $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

      $conditions = array();

      $conditions['search'] = '';

      // search conditions

      if (isset($this->request->query['search'])) {

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;
      }

      $conditions['employmentStatusId'] = '';

      if (isset($this->request->query['employmentStatusId'])) {

        $employmentStatusId = $this->request->query['employmentStatusId'];

        $conditions['employmentStatusId'] = "AND Employee.employmentStatusId = $employmentStatusId";
      }

      // Setting up paging parameters

      $this->paginate = array('Employee' => array(

        'limit'      => 25,

        'page'       => $page,

        'extra'      => array('conditions' => $conditions)

      ));

      $tmpData = $this->paginate('Employee');

      $get_personal = $this->PagIbig->find('all', [
        'conditions' => [
          'PagIbig.visible' => true,
        ]
      ]);


      $datas = array();

      if (!empty($tmpData)) {

          foreach ($tmpData as $key => $value) {

              // Get salary schedule based on salary grade + step
              $get_salary = $this->PlantillaSalarySchedule->find('first', [
                  'conditions' => [
                      'PlantillaSalarySchedule.id' => $value['PlantillaPosition']['salary_grade_id'],
                      'PlantillaSalarySchedule.step' => $value['PlantillaPosition']['step'],
                      'PlantillaSalarySchedule.visible' => true,
                  ]
              ]);

              $salary = null;

              if (!empty($get_salary['PlantillaSalarySchedule'])) {
                  $step = $get_salary['PlantillaSalarySchedule']['step'];
                  $levelKey = 'level' . $step;

                  if (isset($get_salary['PlantillaSalarySchedule'][$levelKey])) {
                      $salary = $get_salary['PlantillaSalarySchedule'][$levelKey];
                  }
              }

              $philhealth_deduction = $this->Philhealth->find('all', [
                  'conditions' => [
                      'Philhealth.visible' => true
                  ]
              ]);

              $pagibig_deduction = $this->PagIbig->find('all', [
                  'conditions' => [
                      'PagIbig.visible' => true
                  ]
              ]);

              $salaryFloat = (float) $salary;

              // ---- Philhealth ----
              $salaryBase = null;

              foreach ($philhealth_deduction as $row) {
                  $range1 = (float) $row['Philhealth']['salaryRange1'];
                  $range2 = (float) $row['Philhealth']['salaryRange2'];

                  if ($salaryFloat >= $range1 && $salaryFloat <= $range2) {
                      $salaryBase = $row['Philhealth']['salaryBase'];
                      break;
                  }
              }

              $philhealthContribution = null;

              if ($salaryBase !== null && $salary !== null) {
                  $percentage = (float) $salaryBase / 100;
                  $philhealthContribution = $salaryFloat * $percentage;
              }

              // ---- Pag-IBIG ----
              $pagibigBase = null;

              foreach ($pagibig_deduction as $row) {
                  $range1 = (float) $row['PagIbig']['salaryRange1'];
                  $range2 = (float) $row['PagIbig']['salaryRange2'];

                  if ($salaryFloat >= $range1 && $salaryFloat <= $range2) {
                      $pagibigBase = $row['PagIbig']['salaryBase'];
                      break;
                  }
              }

              $pagibigContribution = null;

              if ($pagibigBase !== null && $salary !== null) {
                  $pagibigPercentage = (float) $pagibigBase / 100;
                  $pagibigContribution = $salaryFloat * $pagibigPercentage;
              }

              $datas[] = array(

                  'id'   => $value['Employee']['id'],

                  'code' =>  $value['Employee']['employeeNumber'],

                  'name' => $value[0]['full_name'],

                  'firstName'     =>  $value['Employee']['firstName'],

                  'middleName'    =>  $value['Employee']['middleName'],

                  'lastName'      =>  $value['Employee']['lastName'],

                  'nameExtension' => $value['Employee']['extension'],

                  'gender'        => $value['Employee']['gender'],

                  'status'        => $value['Employee']['status'],

                  'birth_date'    => date('m/d/Y', strtotime($value['Employee']['date_of_birth'])),

                  'type'          => $value['EmploymentStatus']['name'],

                  'position'      => $value['PlantillaPosition']['name'],

                  'grade'         => $value['PlantillaPosition']['salary_grade_id'],

                  'salary'        => $salary,

                  'phil_health_deduction' => $philhealthContribution,

                  'salaryBase'    => $salaryBase,

                  'pagibig_deduction' => $pagibigContribution,

                  'pagibigBase'   => $pagibigBase,

              );
          }
      }

      $datas = array(

        'result'     => $datas,

        'paginator'  => $this->request->params['paging']['Employee']

      );
    } else if ($code == 'memo-code') {

      $tmp = $this->EmployeePerformance->find('count', array(

        'conditions' => array(

          'EmployeePerformance.visible' => true

        ),

      ));

      if ($tmp == 0) {

        $datas = 'MEMO-00001';
      } else {

        $datas = 'MEMO-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
      }
    } else if ($code == 'salary-code') {

      $tmp = $this->Salary->query("

        SELECT 

          count(*) as total

        FROM 

          salaries as Salary

      ");

      $datas = 'S-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'get-salary') {

      $employee_id = $this->request->query['employee_id'];

      $year = $this->Global->Settings('active_year');

      $forSalary = $this->Employee->query("

        SELECT

          Employee.id,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPersonnel.salary_grade

        FROM

          employees as Employee LEFT JOIN

            (
              
              SELECT 

                PlantillaPersonnel.employee_id,

                PlantillaPersonnel.salary_grade,

                (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

              FROM 

                plantilla_personnels as PlantillaPersonnel LEFT JOIN

                employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

                (

                  SELECT 

                    PlantillaSalarySchedule.*

                  FROM

                    plantilla_salary_schedules as PlantillaSalarySchedule

                  WHERE

                    PlantillaSalarySchedule.visible = true AND

                    YEAR(PlantillaSalarySchedule.schedule) = '$year'

                ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id

              WHERE 

                Employee.visible = true AND

                PlantillaPersonnel.visible = true

              ORDER BY

                PlantillaPersonnel.id DESC

            ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

        WHERE

          Employee.visible = true AND 

          Employee.id = $employee_id 

      ");

      $datas = array(

        'id'           => @$forSalary[0]['Employee']['id'],

        'salary_grade' => round(@$forSalary[0]['PlantillaPersonnel']['salary_grade'], 2),

        'rate_per_day'        => round(@$forSalary[0][0]['rate_per_day'], 2),

        'rate_per_month'      => round(@$forSalary[0][0]['rate_per_month'], 2),

      );
    } else if ($code == 'air-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->AcceptanceAndInspectionReport->find('count', array(

        'conditions' => array(

          'YEAR(AcceptanceAndInspectionReport.created)' => $y

        )

      ));

      $datas = 'AIR' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'roles') {

      $tmp = $this->Role->find('all', array(
        'conditions' => array(
          'Role.visible' => true
        ),
        'order' => array(
          'Role.id' => 'ASC',
        )
      ));

      foreach ($tmp as $k => $data) {
        $datas[] = array(
          'id'    => $data['Role']['id'],
          'value' => $data['Role']['name'],
        );
      }
    } else if ($code == 'advances') {

      $empId = @$this->request->query['employeeId'];

      $periodFrom = fdate(@$this->request->query['from'], 'Y-m-d');

      $periodTo = fdate(@$this->request->query['to'], 'Y-m-d');

      if (!is_null($empId)) {

        $id = $empId;

        $meal = " AND Meal.employee_id = $id ";

        $store = " AND Store.employee_id = $id ";
      };

      $this->loadModel('CashAdvance');

      $this->loadModel('Vale');

      $this->loadModel('Meal');

      $this->loadModel('Store');

      if ($this->request->query['type'] == 'cash' || $this->request->query['type'] == 'all' && !is_null($empId)) {

        $datas['cash'] = Set::extract('{n}.0', $this->CashAdvance->query("
          SELECT 
            IFNULL(CashAdvance.id,'') as id,
            IFNULL(CashAdvance.amount,0) as amount,
            DATE_FORMAT(CashAdvance.date,'%M %e,%Y') as date, 
            GROUP_CONCAT(DISTINCT(DATE_FORMAT(CashAdvancePayment.date_paid,'%M %e,%Y'))) as date_paid, 
            SUM(IFNULL(CashAdvancePayment.payAmount,0)) as payAmount,
            CashAdvance.amount - SUM(IFNULL(CashAdvancePayment.payAmount,0)) as balance
          FROM 
            cash_advances as CashAdvance LEFT JOIN
            cash_advance_payments as CashAdvancePayment on CashAdvancePayment.cash_advanceId = CashAdvance.id
          WHERE
            CashAdvance.visible = true and
            CashAdvancePayment.visible = true AND
            CashAdvancePayment.date_paid >= '$periodFrom' AND 
            CashAdvancePayment.date_paid <= '$periodTo' AND
            CashAdvance.employee_id = $empId
          GROUP BY
            CashAdvance.id  
        
        "));
      }

      if ($this->request->query['type'] == 'meal' || $this->request->query['type'] == 'all') {

        $datas['meals'] = Set::extract('{n}.0', $this->Meal->query("SELECT 
            IFNULL(Meal.id,'') as id,
            IFNULL(Meal.amount,0) as amount,
            DATE_FORMAT(Meal.date,'%M %e,%Y') as date, 
            GROUP_CONCAT(DISTINCT(DATE_FORMAT(MealPayment.date_paid,'%M %e,%Y'))) as date_paid, 
            SUM(IFNULL(MealPayment.payAmount,0)) as payAmount,
            Meal.amount - SUM(IFNULL(MealPayment.payAmount,0)) as balance
          FROM 
            meals as Meal LEFT JOIN
            meal_payments as MealPayment on MealPayment.meal_id = Meal.id
          WHERE
            Meal.visible = true and
            MealPayment.visible = true AND
            MealPayment.date_paid >= '$periodFrom' AND 
            MealPayment.date_paid <= '$periodTo' 
            $meal
          GROUP BY
            Meal.id  

        "));
      }

      if ($this->request->query['type'] == 'store' || $this->request->query['type'] == 'all') {
        $datas['store'] = Set::extract('{n}.0', $this->Store->query("SELECT 
            IFNULL(Store.id,'') as id,
            IFNULL(Store.amount,0) as amount,
            DATE_FORMAT(Store.date,'%M %e,%Y') as date, 
            GROUP_CONCAT(DISTINCT(DATE_FORMAT(StorePayment.date_paid,'%M %e,%Y'))) as date_paid, 
            SUM(IFNULL(StorePayment.payAmount,0)) as payAmount,
            Store.amount - SUM(IFNULL(StorePayment.payAmount,0)) as balance
          FROM 
            stores as Store LEFT JOIN
            store_payments as StorePayment on StorePayment.store_id = Store.id
          WHERE
            Store.visible = true and
            StorePayment.visible = true AND
            StorePayment.date_paid >= '$periodFrom' AND 
            StorePayment.date_paid <= '$periodTo' 
            $store
          GROUP BY
            Store.id  
        "));
      }

      $datas['cash'] = !is_null(@$datas['cash']) ? $datas['cash'] : array();

      $datas['vales'] = !is_null(@$datas['vales']) ? $datas['vales'] : array();

      $datas['meals'] = !is_null(@$datas['meals']) ? $datas['meals'] : array();

      $datas['store'] = !is_null(@$datas['store']) ? $datas['store'] : array();
    }

    // else if ($code == 'dtr-records') {

    //   $period_from = date('Y-m-01');

    //   $periodTo = date('Y-m-15');

    //   $period  = null;

    //   $getMonth = null;

    //   $daily_time_record_id = $this->request->query['daily_time_record_id'];

    //   // $selectPeriod = $this->request->query['selectPeriod'];

    //   $conn = '';

    //   if (isset($this->request->query['payroll_id'])) {

    //     $payroll_id = $this->request->query['payroll_id'];

    //     $conn = "AND LoanPayment.payroll_record_id <> $payroll_id";
    //   }

    //   $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

    //   $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

    //   $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

    //   $employees = Set::extract('{n}.Employee', $this->Employee->query(
    //     "SELECT * FROM(

    //     SELECT

    //       Employee.employeeNumber,

    //       CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

    //       Employee.id as employee_id,

    //       BankAccount.bank,

    //       BankAccount.account_name,

    //       BankAccount.account_number,

    //       BankAccount.branch,

    //       IFNULL(DailyTimeRecordSub.hours_worked / 60,0) as totalHours,

    //       IFNULL(DailyTimeRecordSub.tardiness,0) as tardi,

    //       DailyTimeRecordSub.selected,

    //       IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

    //       IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0) as rate_per_day,

    //       IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261 / 8,2),0) as rate_per_hour,

    //       IFNULL(ROUND((((PlantillaPersonnel.salary / 22) / 8) / 60),2),0) as rate_per_minute,

    //       PlantillaPosition.name as position,

    //       PlantillaPersonnel.daily_wage,

    //       LeaveApplication.monetization,

    //       Employee.bir_yes,

    //       Employee.employmentStatusId,

    //       Employee.pagibig_yes,

    //       Employee.philhealth_yes,

    //       Employee.gsis_yes,

    //       Employee.sss_yes,

    //       Employee.pagibig_bracket,

    //       Employee.philhealth_bracket,

    //       Employee.bir_bracket,

    //       Employee.rate,


    //       -- OVERTIME

    //       IFNULL(ROUND(AccomplishmentReport.hours_worked,2),0) as totalHoursOt,

    //       IFNULL(ROUND(AccomplishmentReport.hours_worked_holiday,2),0) as totalHoursOtHoliday

    //     FROM

    //       employees as Employee LEFT JOIN

    //       plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

    //       (

    //         SELECT 

    //           PlantillaPersonnel.*,

    //           (CASE WHEN Employee.employmentStatusId = 5 OR Employee.employmentStatusId = 12  THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END) AS salary

    //         FROM 

    //           plantilla_personnels as PlantillaPersonnel LEFT JOIN

    //           employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

    //           (

    //             SELECT 

    //               PlantillaSalarySchedule.*

    //             FROM

    //               plantilla_salary_schedules as PlantillaSalarySchedule

    //             WHERE

    //               PlantillaSalarySchedule.visible = true AND

    //               YEAR(PlantillaSalarySchedule.schedule) = '$year'

    //           ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

    //         WHERE 

    //           Employee.visible = true AND

    //           PlantillaPersonnel.visible = true

    //         ORDER BY

    //           PlantillaPersonnel.id DESC

    //       ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

    //       (

    //         SELECT 

    //           DailyTimeRecordEmployee.employee_id,

    //           DailyTimeRecordEmployee.selected,
    //           -- compute hours of work

    //           SUM(IFNULL((TIME_TO_SEC(DailyTimeRecordSub.hours_worked) / 60),0)) as hours_worked,

    //           -- end compute hours of work

    //           -- compute minute if tardiness

    //           SUM((CASE WHEN DailyTimeRecordSub.tardiness <= 0 THEN IF(DailyTimeRecordSub.tardiness > 0,DailyTimeRecordSub.tardiness,0) + IF(DailyTimeRecordSub.tardiness_m > 0,DailyTimeRecordSub.tardiness_m,0) ELSE IF(DailyTimeRecordSub.tardiness > 0,DailyTimeRecordSub.tardiness,0) END)) as tardiness

    //           -- end compute minute if tardiness

    //         FROM 

    //           daily_time_record_employees AS DailyTimeRecordEmployee LEFT JOIN

    //           daily_time_record_subs AS DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

    //         WHERE 

    //           DailyTimeRecordSub.visible = true AND

    //           DailyTimeRecordEmployee.selected = true AND

    //           DailyTimeRecordEmployee.visible = true AND

    //           DailyTimeRecordEmployee.approved_by_id IS NOT NULL AND

    //           DailyTimeRecordEmployee.daily_time_record_id = $daily_time_record_id

    //         GROUP BY 

    //           DailyTimeRecordEmployee.employee_id

    //       ) as DailyTimeRecordSub on DailyTimeRecordSub.employee_id = Employee.id  LEFT JOIN

    //       (

    //         SELECT 

    //           BankAccount.employee_id,

    //           BankAccount.bank,

    //           BankAccount.account_name,

    //           BankAccount.account_number,

    //           BankAccount.branch

    //         FROM 

    //           bank_accounts  as BankAccount

    //         WHERE 

    //           BankAccount.visible = true

    //       ) as BankAccount on BankAccount.employee_id = Employee.id LEFT JOIN

    //       (

    //         SELECT 

    //           AccomplishmentReport.employee_id,

    //           SUM((TIME_TO_SEC((CASE WHEN HolidayManagement.id IS NULL THEN AccomplishmentReportSub.ot_pay ELSE 0 END)) / 60) / 60) as hours_worked,

    //           SUM((TIME_TO_SEC((CASE WHEN HolidayManagement.id IS NOT NULL THEN AccomplishmentReportSub.ot_pay_coc ELSE 0 END)) / 60) / 60) as hours_worked_holiday

    //         FROM 

    //           accomplishment_reports AS AccomplishmentReport LEFT JOIN

    //           accomplishment_report_subs AS AccomplishmentReportSub ON AccomplishmentReport.id = AccomplishmentReportSub.accomplishment_report_id LEFT JOIN

    //           (

    //             SELECT 

    //               HolidayManagement.*

    //             FROM

    //               holiday_managements as HolidayManagement

    //             WHERE 

    //               HolidayManagement.visible = true

    //           ) as HolidayManagement ON HolidayManagement.date =  DATE_FORMAT(AccomplishmentReportSub.date,'%m/%d')

    //         WHERE 

    //           AccomplishmentReport.visible = true AND

    //           AccomplishmentReportSub.visible = true AND

    //           AccomplishmentReport.approve = 4 AND

    //           AccomplishmentReport.period_from >= '$periodFrom' AND 

    //           AccomplishmentReport.period_from <= '$periodTo' AND

    //           AccomplishmentReport.period_to >= '$periodFrom' AND 

    //           AccomplishmentReport.period_to <= '$periodTo'

    //         GROUP BY 

    //           AccomplishmentReport.employee_id

    //       ) as AccomplishmentReport on AccomplishmentReport.employee_id = Employee.id LEFT JOIN 

    //       (

    //         SELECT

    //           LeaveApplication.employee_id,

    //           IFNULL(SUM(LeaveApplication.no_of_days),0) as monetization

    //         FROM

    //           leave_applications as LeaveApplication

    //         WHERE

    //           LeaveApplication.visible = true AND

    //           LeaveApplication.approve = 5 AND

    //           LeaveApplication.reason_id = 15 AND 

    //           LeaveApplication.date_filed >= '$periodFrom' AND 

    //           LeaveApplication.date_filed <= '$periodTo'

    //         GROUP BY

    //           LeaveApplication.employee_id

    //       ) as LeaveApplication ON LeaveApplication.employee_id = Employee.id

    //     WHERE

    //       Employee.visible = true

    //     GROUP BY

    //       Employee.id

    //     ORDER BY  

    //       full_name ASC ) as Employee"

    //   ));




    //   $total = array();

    //   $total['gross'] = 0;

    //   $total['deduction'] = 0;

    //   $total['net'] = 0;

    //   $total['allowance'] = 0;

    //   $total['basic'] = 0;

    //   $emp_temps = array();

    //   $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);

    //   if (!empty($employees)) {

    //     foreach ($employees as $key => $value) {

    //       if ($value['selected']) {

    //         // debug($value);


    //         $employees[$key]['net_income'] = 0;

    //         $employees[$key]['gross'] = 0;

    //         $employees[$key]['allowances'] = 0;

    //         $employees[$key]['over_time'] = 0;

    //         $employees[$key]['tardiness'] = 0;

    //         $employees[$key]['otherDeductionTotal'] = 0;

    //         $tardi = $value['tardi'];

    //         $dayDeduction = 0;

    //         while ($tardi >= 60) {

    //           $dayDeduction += 0.125;

    //           $tardi -= 60;
    //         }

    //         if ($tardi > 0) {

    //           $add = array_search($tardi, $tableDeduction);

    //           if ($add > 0) {

    //             $dayDeduction += floatval($add);
    //           }
    //         }

    //         $employees[$key]['dayDeduction'] = $dayDeduction;

    //         $totalDeduction = 0;

    //         $deduction = 0;

    //         $philhealth = 0;

    //         $gsis = 0;

    //         $sss = 0;

    //         $ee_regular = 0;

    //         $ee_mandatory = 0;

    //         $er_regular = 0;

    //         $er_mandatory = 0;

    //         $er_employee = 0;

    //         $tax = 0;

    //         $pagIbig = 0;

    //         $gross = $value['rate_per_month'];

    //         $rate_per_month = $value['rate_per_month'] / 2;

    //         $rate_per_hour = $value['rate_per_hour'];

    //         $employees[$key]['gross'] = $rate_per_month;

    //         $employees[$key]['basic'] = $rate_per_month;

    //         $total['basic'] += (float)($rate_per_month);

    //         // leave index card

    //         if ($employees[$key]['philhealth_yes'] && $selectPeriod == 'second') {
    //           $philhealth = $this->Philhealth->get_range(floatval($gross)) + floatval($employees[$key]['philhealth_bracket']);
    //         }

    //         if ($employees[$key]['pagibig_yes'] && $selectPeriod == 'second') {

    //           $pagIbig = floatval($employees[$key]['pagibig_bracket']);
    //         }

    //         if ($employees[$key]['bir_yes']) {

    //           $salary_tax = $this->SalaryTaxSub->find('first', array(

    //             'conditions' => array(

    //               'SalaryTaxSub.visible' => true,

    //               'SalaryTaxSub.employee_id' => $value['employee_id'],

    //               'SalaryTaxSub.type' => 'w/tax'

    //             )

    //           ));

    //           if (!empty($salary_tax)) {

    //             $column = strtolower(fdate($periodFrom, 'M') . '_' . $selectPeriod);

    //             $tax = $salary_tax['SalaryTaxSub'][$column];
    //           }
    //         }

    //         if ($employees[$key]['gsis_yes'] && $selectPeriod == 'second') {

    //           $gsis = $this->GovernmentService->get_range(floatval($gross));
    //         }

    //         if ($employees[$key]['sss_yes'] && $selectPeriod == 'second') {

    //           $sss = $this->SocialSecuritySystem->get_sss_deduction(floatval($gross));

    //           $ee_regular = $this->SocialSecuritySystem->get_ee_regular(floatval($gross));

    //           $ee_mandatory = $this->SocialSecuritySystem->get_ee_mandatory(floatval($gross));

    //           $er_regular = $this->SocialSecuritySystem->get_er_regular(floatval($gross));

    //           $er_mandatory = $this->SocialSecuritySystem->get_er_mandatory(floatval($gross));

    //           $er_employee = $this->SocialSecuritySystem->get_er_employee(floatval($gross));
    //         }

    //         $tardiness = $employees[$key]['tardiness'];

    //         $deduction = round(floatval($philhealth) + floatval($sss) + floatval($gsis) + floatval($pagIbig) +

    //           (($selectPeriod == 'second') ? floatval($tax) : 0) +    // include tax only in "second period"

    //           floatval($tardiness), 2);

    //         $netIncome = floatval($rate_per_month) - $deduction;

    //         $employees[$key]['philhealth'] = $philhealth;

    //         $employees[$key]['gsis'] = $gsis;

    //         $employees[$key]['sss'] = $sss;

    //         $employees[$key]['ee_regular'] = $ee_regular;

    //         $employees[$key]['ee_mandatory'] = $ee_mandatory;

    //         $employees[$key]['total_ee'] = $ee_regular + $ee_mandatory;

    //         $employees[$key]['er_regular'] = $er_regular;

    //         $employees[$key]['er_mandatory'] = $er_mandatory;

    //         $employees[$key]['total_er'] = $er_regular + $er_mandatory;

    //         $employees[$key]['er_employee'] = $er_employee;

    //         $employees[$key]['pag_ibig'] = $pagIbig;

    //         $employees[$key]['tax'] = $tax;

    //         $employees[$key]['deduction'] = $deduction;

    //         $employees[$key]['net_income'] = $netIncome;

    //         $employees[$key]['selected'] = true;

    //         $employees[$key]['otherDeductionTotal'] += (float)($tax);

    //         $total['gross'] += (float)($rate_per_month);

    //         $total['deduction'] += (float)($deduction);

    //         $total['net'] += (float)($netIncome);

    //         $deductionArray = [];

    //         $otherDeduction = 0;

    //         $employee_id = $value['employee_id'];

    //         if ($dayDeduction > 0) {

    //           $credit = $this->LeaveCredit->query("

    //               SELECT

    //                 LeaveCredit.id,

    //                 IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_applied),0) as vl_bal,

    //                 IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_applied),0) as sl_bal,

    //                 IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_applied),0) + IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_applied),0) as total

    //               FROM

    //                 leave_credits as LeaveCredit LEFT JOIN

    //                 leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id

    //               WHERE 

    //                 LeaveCredit.visible = true AND

    //                 LeaveCreditComputation.visible = true AND

    //                 LeaveCredit.employee_id = $employee_id

    //               GROUP BY

    //                 LeaveCredit.id

    //             ");

    //           $vl_array = array();

    //           $sl_array = array();

    //           $paid = 0;

    //           $not_paid = 0;

    //           if (!empty($credit)) {

    //             $vl = $credit[0][0]['vl_bal'];

    //             $sl = $credit[0][0]['sl_bal'];

    //             if ($dayDeduction > 0) {

    //               if ($vl > 0) {

    //                 if ($vl >= $dayDeduction) {

    //                   $vl_array[] = array(

    //                     'leave_credit_id' => $credit[0]['LeaveCredit']['id'],

    //                     'period'          => $date,

    //                     'particulars'     => 'PAYROLL - DEDUCTION',

    //                     'vl_wp'           => $dayDeduction

    //                   );

    //                   $paid += $dayDeduction;

    //                   $dayDeduction = 0;
    //                 } else {

    //                   $dayDeduction -= $vl;

    //                   $paid += $vl;

    //                   $vl_array[] = array(

    //                     'leave_credit_id' => $credit[0]['LeaveCredit']['id'],

    //                     'period'          => $date,

    //                     'particulars'     => 'PAYROLL - DEDUCTION',

    //                     'vl_wp'          => $vl

    //                   );
    //                 }
    //               }
    //             }

    //             if ($dayDeduction > 0) {

    //               if ($sl > 0) {

    //                 if ($sl >= $dayDeduction) {

    //                   $sl_array[] = array(

    //                     'leave_credit_id' => $credit[0]['LeaveCredit']['id'],

    //                     'period'          => $date,

    //                     'particulars'     => 'PAYROLL - DEDUCTION',

    //                     'sl_wp'          => $dayDeduction

    //                   );

    //                   $paid += $dayDeduction;

    //                   $dayDeduction = 0;
    //                 } else {

    //                   $dayDeduction -= $sl;

    //                   $paid += $sl;

    //                   $sl_array[] = array(

    //                     'leave_credit_id' => $credit[0]['LeaveCredit']['id'],

    //                     'period'          => $date,

    //                     'particulars'     => 'PAYROLL - DEDUCTION',

    //                     'sl_wp'           => $sl

    //                   );
    //                 }
    //               }
    //             }

    //             if ($dayDeduction > 0) {

    //               $not_paid = $dayDeduction;

    //               $vl_array[] = array(

    //                 'leave_credit_id' => $credit[0]['LeaveCredit']['id'],

    //                 'period'          => $date,

    //                 'particulars'     => 'PAYROLL - DEDUCTION',

    //                 'vl_wop'          => $dayDeduction

    //               );

    //               $employees[$key]['tardiness'] = (float)($dayDeduction) * $value['rate_per_day'];
    //             }
    //           } else {

    //             //savings new record if no encoded leave credits

    //             $tmp = $this->LeaveCredit->find('count', array());

    //             $code = "LC-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

    //             $this->LeaveCredit->create();

    //             $this->LeaveCredit->save(array(

    //               'code' => $code,

    //               'employee_id' => $value['employee_id'],

    //               'employee_name' => $value['full_name'],

    //               'number_of_credits' => 0,

    //               'date' => $date,

    //               'remarks' => 'NA'

    //             ));

    //             if ($dayDeduction > 0) {

    //               $not_paid = $dayDeduction;

    //               $vl_array[] = array(

    //                 'leave_credit_id' => $this->LeaveCredit->getLastInsertId(),

    //                 'period'          => $date,

    //                 'particulars'     => 'PAYROLL - DEDUCTION',

    //                 'vl_wop'          => $dayDeduction

    //               );

    //               $employees[$key]['tardiness'] = (float)($dayDeduction) * $value['rate_per_day'];
    //             }
    //           }

    //           $employees[$key]['lwp'] = $paid;

    //           $employees[$key]['lwop'] = $not_paid;

    //           $employees[$key]['vl_array'] = $vl_array;

    //           $employees[$key]['sl_array'] = $sl_array;
    //         }

    //         // end leave index card

    //         // for deductions v2 (only include all deductions in second period)

    //         $ded = $this->PersonalDeduction->find('first', array(

    //           'contain' => array(

    //             'PersonalDeductionSub' => array(

    //               'conditions' => array(

    //                 'PersonalDeductionSub.visible' => true,

    //                 'PersonalDeductionSub.date <=' => $date

    //               ),

    //             ),

    //           ),

    //           'conditions' => array(

    //             'PersonalDeduction.visible' => true,

    //             'PersonalDeduction.employee_id' => $value['employee_id']

    //           ),

    //           'order' => array('PersonalDeduction.date' => 'DESC')

    //         ));

    //         // $philhealth = $pagIbig = $gsis = $sss = $tax = $ee_regular = $ee_mandatory = $er_regular = $er_mandatory = $er_employee = 0;

    //         if (!empty($ded)) {

    //           if ($ded['PersonalDeduction']['philhealth_yes'] && $selectPeriod == 'second') {

    //             $philhealth = $this->Philhealth->get_range(floatval($gross)) + floatval($ded['PersonalDeduction']['philhealth_bracket']);
    //           }

    //           if ($ded['PersonalDeduction']['pagibig_yes'] && $selectPeriod == 'second') {

    //             $pagIbig = floatval($ded['PersonalDeduction']['pagibig_bracket']);
    //           }

    //           if ($ded['PersonalDeduction']['bir_yes']) {

    //             $salary_tax = $this->SalaryTaxSub->find('first', array(

    //               'conditions' => array(

    //                 'SalaryTaxSub.visible' => true,

    //                 'SalaryTaxSub.employee_id' => $value['employee_id'],

    //                 'SalaryTaxSub.type' => 'w/tax'

    //               )

    //             ));

    //             if (!empty($salary_tax)) {

    //               $column = strtolower(fdate($periodFrom, 'M') . '_' . $selectPeriod);

    //               $tax = $salary_tax['SalaryTaxSub'][$column];
    //             }
    //           }

    //           if ($ded['PersonalDeduction']['gsis_yes'] && $selectPeriod == 'second') {

    //             $gsis = $this->GovernmentService->get_range(floatval($gross));
    //           }

    //           if ($ded['PersonalDeduction']['sss_yes'] && $selectPeriod == 'second') {

    //             $sss = $this->SocialSecuritySystem->get_sss_deduction(floatval($gross));

    //             $ee_regular = $this->SocialSecuritySystem->get_ee_regular(floatval($gross));

    //             $ee_mandatory = $this->SocialSecuritySystem->get_ee_mandatory(floatval($gross));

    //             $er_regular = $this->SocialSecuritySystem->get_er_regular(floatval($gross));

    //             $er_mandatory = $this->SocialSecuritySystem->get_er_mandatory(floatval($gross));

    //             $er_employee = $this->SocialSecuritySystem->get_er_employee(floatval($gross));
    //           }

    //           $tardiness = $employees[$key]['tardiness'];

    //           $deduction = round(floatval($philhealth) + floatval($sss) + floatval($gsis) + floatval($pagIbig) +

    //             (($selectPeriod == 'second') ? floatval($tax) : 0) +    // include tax only in "second period"

    //             floatval($tardiness), 2);

    //           $netIncome = floatval($rate_per_month) - $deduction;

    //           $employees[$key]['philhealth'] = $philhealth;

    //           $employees[$key]['gsis'] = $gsis;

    //           $employees[$key]['sss'] = $sss;

    //           $employees[$key]['ee_regular'] = $ee_regular;

    //           $employees[$key]['ee_mandatory'] = $ee_mandatory;

    //           $employees[$key]['total_ee'] = $ee_regular + $ee_mandatory;

    //           $employees[$key]['er_regular'] = $er_regular;

    //           $employees[$key]['er_mandatory'] = $er_mandatory;

    //           $employees[$key]['total_er'] = $er_regular + $er_mandatory;

    //           $employees[$key]['er_employee'] = $er_employee;

    //           $employees[$key]['pag_ibig'] = $pagIbig;

    //           $employees[$key]['tax'] = $tax;

    //           $employees[$key]['deduction'] = $deduction;

    //           $employees[$key]['net_income'] = $netIncome;

    //           $employees[$key]['selected'] = true;

    //           $employees[$key]['otherDeductionTotal'] += (float)($tax);

    //           $total['gross'] += (float)($rate_per_month);

    //           $total['deduction'] += (float)($deduction);

    //           $total['net'] += (float)($netIncome);

    //           $deductionArray = [];

    //           $otherDeduction = 0;

    //           if (!empty($ded['PersonalDeductionSub'])) {

    //             foreach ($ded['PersonalDeductionSub'] as $keys => $values) {

    //               $deductionArray[] = array(

    //                 'type' => $values['type'],

    //                 'type_id' => $values['type_id'],

    //                 'amount' => (float)($values['amount'])

    //               );

    //               $otherDeduction += (float)($values['amount']);
    //             }
    //           }

    //           $employeeId = $value['employee_id'];

    //           $loans = $this->Loan->query("

    //               SELECT

    //                   Loan.id,

    //                   Loan.deduct,

    //                   Loan.deduct_two,

    //                   LoanType.id as type_id,

    //                   LoanType.name,

    //                   IFNULL(Loan.amount, 0) - IFNULL(LoanPayment.totalPaid, 0) as balance

    //               FROM

    //                   loans as Loan

    //               LEFT JOIN loan_types as LoanType ON LoanType.id = Loan.loan_type_id

    //               LEFT JOIN employees as Employee ON Employee.id = Loan.employee_id

    //               LEFT JOIN (

    //                   SELECT 

    //                       LoanPayment.loan_id,

    //                       IFNULL(SUM(LoanPayment.payAmount), 0) as totalPaid

    //                   FROM

    //                       loan_payments as LoanPayment  

    //                   WHERE

    //                       LoanPayment.visible = true $conn

    //                   GROUP BY

    //                       LoanPayment.loan_id

    //               ) as LoanPayment ON LoanPayment.loan_id = Loan.id

    //               WHERE

    //                   Employee.visible = true AND

    //                   LoanType.visible = true AND

    //                   Loan.visible = true AND

    //                   Loan.closed = false AND

    //                   Loan.hold = false AND

    //                   Employee.id = $employeeId AND

    //                   IFNULL(Loan.amount, 0) - IFNULL(LoanPayment.totalPaid, 0) > 0

    //           ");

    //           if (!empty($loans)) {

    //             foreach ($loans as $keys => $values) {

    //               if ($selectPeriod == 'first') {

    //                 $deductionArray = 0;

    //                 $deduction = 0;

    //                 $dayDeduction = 0;

    //                 $otherDeduction = 0;

    //                 $tableDeduction = 0;

    //                 $tax = 0;

    //                 $totalDeduction = 0;

    //                 $salary_tax = 0;

    //                 $datax = 0;

    //                 $taxAmount = 0;
    //               } else {

    //                 $deductionArray[] = array(

    //                   'type' => $values['LoanType']['name'],

    //                   'amount' => (float)($values['Loan']['deduct_two']),

    //                   'loan' => true,

    //                   'loan_id' => $values['Loan']['id']

    //                 );

    //                 $otherDeduction += (float)($values['Loan']['deduct_two']);
    //               }
    //             }
    //           }


    //           $currentDate = strtotime($periodFrom);

    //           $endDate = strtotime($periodTo);

    //           $employees[$key]['regular_holiday_count'] = 0;

    //           $employees[$key]['regular_holiday_amount'] = 0;

    //           $employees[$key]['special_holiday_count'] = 0;

    //           $employees[$key]['special_holiday_amount'] = 0;

    //           $employees[$key]['holiday_ot'] = 0;

    //           $employees[$key]['holiday_ot_count'] = 0;

    //           $holiday_data = array();

    //           while ($currentDate <= $endDate) {


    //             $holidays = $this->HolidayManagement->find('first', array(

    //               'conditions' => array(

    //                 'HolidayManagement.visible' => true,

    //                 'HolidayManagement.date' => date('m/d', $currentDate)

    //               )

    //             ));



    //             // debug($value['am_in']);

    //             if (!empty($holidays)) {


    //               // debug($value);
    //               $percent = 0;

    //               if ($holidays['HolidayManagement']['type'] == 'REGULAR HOLIDAY') {

    //                 $percent = 100;

    //                 $employees[$key]['regular_holiday_count'] += 1;

    //                 $employees[$key]['regular_holiday_amount'] += ($value['rate'] * ($percent / 100));

    //                 $employees[$key]['holiday_ot'] += ($value['rate'] * ($percent / 100));

    //                 $employees[$key]['holiday_ot_count'] += 1;
    //               } else {

    //                 $percent = 30;


    //                 $employees[$key]['special_holiday_count'] += 1;

    //                 $employees[$key]['special_holiday_amount'] += ($value['rate'] * ($percent / 100));
    //               }
    //               $holiday_data[] = array(

    //                 'holiday' => $holidays['HolidayManagement']['name'],

    //                 'type' => $holidays['HolidayManagement']['type'],

    //                 'amount' => $value['rate'] * ($percent / 100)

    //               );
    //             }


    //             $currentDate = strtotime('+1 day', $currentDate);
    //           }

    //           $employees[$key]['PayrollRecordHoliday'] = $holiday_data;


    //           $employees[$key]['gross'] += $employees[$key]['regular_holiday_amount'];

    //           $employees[$key]['net_income'] += $employees[$key]['regular_holiday_amount'];

    //           $employees[$key]['gross'] += $employees[$key]['special_holiday_amount'];

    //           $employees[$key]['net_income'] += $employees[$key]['special_holiday_amount'];



    //           $employees[$key]['otherDeductionTotal'] += (float)($otherDeduction);

    //           $employees[$key]['otherDeduction'] = (float)($otherDeduction);

    //           $employees[$key]['deduction'] += (float)($otherDeduction);

    //           $employees[$key]['net_income'] -= (float)($otherDeduction);

    //           $total['deduction'] += (float)($otherDeduction);

    //           $total['net'] -= (float)($otherDeduction);

    //           $employees[$key]['PayrollRecordDeduction'] = !empty($deductionArray) ? $deductionArray : array();
    //         }

    //         // end for deductions v2

    //         // // for deductions

    //         //   $ded = $this->PersonalDeduction->find('first',array(

    //         //     'contain' => array(

    //         //       'PersonalDeductionSub' => array(

    //         //         'conditions' => array(

    //         //           'PersonalDeductionSub.visible' => true,

    //         //           'PersonalDeductionSub.date <=' => $date

    //         //         ),

    //         //       ),

    //         //     ),

    //         //     'conditions' => array(

    //         //       'PersonalDeduction.visible' => true,

    //         //       'PersonalDeduction.employee_id' => $value['employee_id']

    //         //     ),

    //         //     'order' => array('PersonalDeduction.date' =>'DESC')

    //         //   ));

    //         //   if(!empty($ded)){

    //         //     if($ded['PersonalDeduction']['philhealth_yes'] && $selectPeriod == 'second'){

    //         //       $philhealth = $this->Philhealth->get_range(floatval($gross));

    //         //       $philhealth += floatval($ded['PersonalDeduction']['philhealth_bracket']);

    //         //     }

    //         //     if($ded['PersonalDeduction']['pagibig_yes'] && $selectPeriod == 'second'){

    //         //       $pagIbig = floatval($ded['PersonalDeduction']['pagibig_bracket']);

    //         //     }

    //         //     if($ded['PersonalDeduction']['bir_yes']){

    //         //       $salary_tax = $this->SalaryTaxSub->find('first', array(

    //         //         'conditions' => array(

    //         //           'SalaryTaxSub.visible' => true,

    //         //           'SalaryTaxSub.employee_id' => $value['employee_id'],

    //         //           'SalaryTaxSub.type' => 'w/tax'

    //         //         )

    //         //       ));

    //         //       if(!empty($salary_tax)){

    //         //         $column = strtolower(fdate($periodFrom,'M').'_'.$selectPeriod);

    //         //         $tax = $salary_tax['SalaryTaxSub'][$column];

    //         //       }

    //         //     }

    //         //     if($ded['PersonalDeduction']['gsis_yes'] && $selectPeriod == 'second'){

    //         //       $gsis = $this->GovernmentService->get_range(floatval($gross));

    //         //     }

    //         //     if($ded['PersonalDeduction']['sss_yes'] && $selectPeriod == 'second'){

    //         //       $sss = $this->SocialSecuritySystem->get_sss_deduction(floatval($gross));

    //         //       $ee_regular = $this->SocialSecuritySystem->get_ee_regular(floatval($gross));

    //         //       $ee_mandatory = $this->SocialSecuritySystem->get_ee_mandatory(floatval($gross));

    //         //       $er_regular = $this->SocialSecuritySystem->get_er_regular(floatval($gross));

    //         //       $er_mandatory = $this->SocialSecuritySystem->get_er_mandatory(floatval($gross));

    //         //       $er_employee = $this->SocialSecuritySystem->get_er_employee(floatval($gross));

    //         //     }

    //         //     // if($ded['PersonalDeduction']['sss_yes'] && $selectPeriod == 'second'){

    //         //     //   $sss = $this->SocialSecuritySystem->get_sss_deduction(floatval($gross));

    //         //     // }

    //         //     $netIncome = floatval($rate_per_month) - ($deduction);

    //         //   }

    //         //   // var_dump($pagIbig);

    //         //   $tardiness = $employees[$key]['tardiness'];

    //         //   $deduction = round(floatval($philhealth) + floatval($sss) + floatval($gsis) + floatval($pagIbig) + floatval($tax) + floatval($tardiness),2);

    //         //   $netIncome = floatval($rate_per_month) - ($deduction);

    //         //   $employees[$key]['philhealth'] = $philhealth;

    //         //   $employees[$key]['gsis'] = $gsis;

    //         //   $employees[$key]['sss'] = $sss;

    //         //   $employees[$key]['ee_regular'] = $ee_regular;

    //         //   $employees[$key]['ee_mandatory'] = $ee_mandatory;

    //         //   $employees[$key]['total_ee'] = $ee_regular + $ee_mandatory; 

    //         //   $employees[$key]['er_regular'] = $er_regular;

    //         //   $employees[$key]['er_mandatory'] = $er_mandatory;

    //         //   $employees[$key]['total_er'] = $er_regular + $er_mandatory;      

    //         //   $employees[$key]['er_employee'] = $er_employee;        

    //         //   $employees[$key]['pag_ibig'] = $pagIbig;

    //         //   $employees[$key]['tax'] = $tax;

    //         //   $employees[$key]['deduction'] = $deduction;

    //         //   $employees[$key]['net_income'] = $netIncome;

    //         //   $employees[$key]['selected'] = true;

    //         //   $employees[$key]['otherDeductionTotal'] += (float)($tax);

    //         //   $total['gross'] += (float)($rate_per_month);

    //         //   $total['deduction'] += (float)($deduction);

    //         //   $total['net'] += (float)($netIncome);

    //         //   $deductionArray = [];

    //         //   $otherDeduction = 0;

    //         //   if(!empty($ded['PersonalDeductionSub'])){

    //         //     foreach ($ded['PersonalDeductionSub'] as $keys => $values) {

    //         //       $deductionArray[] = array(

    //         //         'type' => $values['type'],

    //         //         'type_id' => $values['type_id'],

    //         //         'amount' => (float)($values['amount'])

    //         //       );

    //         //       $otherDeduction += (float)($values['amount']);

    //         //     }

    //         //   }

    //         //   $employeeId = $value['employee_id'];

    //         //   $loans = $this->Loan->query("

    //         //     SELECT

    //         //       Loan.id,

    //         //       Loan.deduct,

    //         //       Loan.deduct_two,

    //         //       LoanType.id as type_id,

    //         //       LoanType.name,

    //         //       IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) as balance

    //         //     FROM

    //         //       loans as Loan LEFT JOIN 

    //         //       loan_types as LoanType ON LoanType.id = Loan.loan_type_id LEFT JOIN

    //         //       employees as Employee ON Employee.id = Loan.employee_id LEFT JOIN

    //         //       (

    //         //         SELECT 

    //         //           LoanPayment.loan_id,

    //         //           IFNULL(SUM(LoanPayment.payAmount),0) as totalPaid

    //         //         FROM

    //         //           loan_payments as LoanPayment  

    //         //         WHERE

    //         //           LoanPayment.visible  = true $conn

    //         //         GROUP BY

    //         //           LoanPayment.loan_id

    //         //       ) as LoanPayment ON LoanPayment.loan_id = Loan.id

    //         //     WHERE

    //         //       Employee.visible = true AND

    //         //       LoanType.visible = true AND

    //         //       Loan.visible = true AND

    //         //       Loan.closed = false AND

    //         //       Loan.hold = false AND

    //         //       Employee.id = $employeeId AND

    //         //       IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) > 0

    //         //   ");

    //         //   if(!empty($loans)){

    //         //     foreach ($loans as $keys => $values) {

    //         //       if($selectPeriod == 'first'){

    //         //         $deductionArray[] = array(

    //         //           'type' => $values['LoanType']['name'],

    //         //           'amount' => (float)($values['Loan']['deduct']),

    //         //           'loan' => true,

    //         //           'loan_id' => $values['Loan']['id']

    //         //         );

    //         //         $otherDeduction += (float)($values['Loan']['deduct']);

    //         //       }else{

    //         //         $deductionArray[] = array(

    //         //           'type' => $values['LoanType']['name'],

    //         //           'amount' => (float)($values['Loan']['deduct_two']),

    //         //           'loan' => true,

    //         //           'loan_id' => $values['Loan']['id']

    //         //         );

    //         //         $otherDeduction += (float)($values['Loan']['deduct_two']);

    //         //       }

    //         //     }

    //         //   }

    //         //   $employees[$key]['otherDeductionTotal'] += (float)($otherDeduction);

    //         //   $employees[$key]['otherDeduction'] = (float)($otherDeduction);

    //         //   $employees[$key]['deduction'] += (float)($otherDeduction);

    //         //   $employees[$key]['net_income'] -= (float)($otherDeduction);

    //         //   $total['deduction'] += (float)($otherDeduction);

    //         //   $total['net'] -= (float)($otherDeduction);

    //         //   $employees[$key]['PayrollRecordDeduction'] = !empty($deductionArray) ? $deductionArray : array();

    //         // // end for deductions

    //         // for allowance

    //         $allowance = $this->Allowance->find('first', array(

    //           'contain' => array(

    //             'AllowanceSub' => array(

    //               'conditions' => array(

    //                 'AllowanceSub.visible' => true,

    //                 'AllowanceSub.type' => 'PERA'

    //               ),

    //             ),

    //           ),

    //           'conditions' => array(

    //             'Allowance.visible' => true,

    //             'Allowance.employee_id' => $value['employee_id']

    //           ),

    //           'order' => array('Allowance.date' => 'DESC')

    //         ));

    //         $allowanceAmount = 0;

    //         // if(!empty($allowance['AllowanceSub'])){

    //         //   foreach ($allowance['AllowanceSub'] as $keys => $values) {

    //         //     $allowanceAmount += (float)($values['amount']);

    //         //   }

    //         // }


    //         $constant_factor = 0.0481927;

    //         $monetization = floatval($value['rate_per_month']) * floatval($value['monetization']) * $constant_factor;

    //         $employees[$key]['monetization'] = round(floatval($monetization), 2);


    //         // $allowanceAmount = $allowanceAmount / 2;

    //         // $employees[$key]['allowances'] = round(floatval($allowanceAmount),2);

    //         if ($value['totalHours'] < 88) {

    //           $allowancePerHour = 11.36375;

    //           $allowanceAmount =  $allowancePerHour * $value['totalHours'];
    //         } else {

    //           $allowanceAmount = 1000;
    //         }

    //         $employees[$key]['allowances'] = round(floatval($allowanceAmount), 2);

    //         $employees[$key]['net_income'] += round(floatval($allowanceAmount), 2);

    //         $employees[$key]['gross'] += round(floatval($allowanceAmount), 2);

    //         $employees[$key]['PayrollRecordAllowance'] = !empty($allowance['AllowanceSub']) ? $allowance['AllowanceSub'] : array();

    //         $total['gross'] += round(floatval($allowanceAmount), 2);

    //         $total['net'] += round(floatval($allowanceAmount), 2);

    //         // $total['allowance'] += round(floatval($allowanceAmount),2);

    //         $total['allowance'] += round(floatval($allowanceAmount), 2);

    //         // end for allowance

    //         // OVERTIME

    //         if ($value['totalHoursOt'] + $value['totalHoursOtHoliday'] > 0) {

    //           $regular = 0;

    //           if ($value['totalHoursOt'] > 0) {

    //             $percent = ($rate_per_hour * $value['totalHoursOt']) * .25;

    //             $regular = ($rate_per_hour * $value['totalHoursOt']) + $percent;
    //           }

    //           $holiday = 0;

    //           if ($value['totalHoursOtHoliday'] > 0) {

    //             $percent = ($rate_per_hour * $value['totalHoursOtHoliday']) * .50;

    //             $holiday = ($rate_per_hour * $value['totalHoursOtHoliday']) + $percent;
    //           }

    //           $employees[$key]['regular_ot'] = round($regular, 2);

    //           $employees[$key]['holiday_ot'] = round($holiday, 2);

    //           $employees[$key]['over_time'] = round(floatval($regular + $holiday), 2);

    //           $employees[$key]['net_income'] += round(floatval($regular + $holiday), 2);

    //           $employees[$key]['gross'] += round(floatval($regular + $holiday), 2);

    //           $total['gross'] += round(floatval($regular + $holiday), 2);

    //           $total['net'] += round(floatval($regular + $holiday), 2);
    //         }

    //         // END OVERTIME

    //         $emp_temps[] = $employees[$key];
    //       }

    //       if (@$employees[$key]['net_income'] <= 0) {

    //         unset($employees[$key]);
    //       }
    //     }
    //   }

    //   $datas = array(

    //     'ok'          => true,

    //     'payroll'     => @$emp_temps,

    //     'total'       => @$total,

    //   );
    // }


// Replace your whole: else if ($code == 'dtr-records') { ... } block with this.

else if ($code == 'dtr-records') {
 
  // ---------- 1. URL PARAMETERS ----------
  $daily_time_record_id = (int)$this->request->query['daily_time_record_id'];
 
  $employmentStatusId = isset($this->request->query['employmentStatusId'])
    ? (int)$this->request->query['employmentStatusId'] : 0;
 
  $date = isset($this->request->query['date'])
    ? date('Y-m-d', strtotime($this->request->query['date'])) : null;
 
  $periodFrom = isset($this->request->query['startDate'])
    ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;
 
  $periodTo = isset($this->request->query['endDate'])
    ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;
 
  $conn = '';
  if (isset($this->request->query['payroll_id'])) {
    $payroll_id = (int)$this->request->query['payroll_id'];
    $conn = "AND LoanPayment.payroll_record_id <> $payroll_id";
  }
 
  // Year used for the plantilla salary schedule (2026 from date=11/26/2026)
  $refDate    = $date ? $date : ($periodFrom ? $periodFrom : date('Y-m-d'));
  $year       = (int)date('Y', strtotime($refDate));
  $statusCond = $employmentStatusId ? "AND Employee.employmentStatusId = $employmentStatusId" : "";
 
  // ---------- 2. EMPLOYEES + SALARY ----------
  $employees = Set::extract('{n}.Employee', $this->Employee->query(
    "SELECT * FROM (
 
      SELECT
        Employee.employeeNumber,
        CONCAT(Employee.lastName, ', ', Employee.firstName, IFNULL(CONCAT(' ', Employee.middleName), '')) as full_name,
        Employee.id as employee_id,
        BankAccount.bank,
        BankAccount.account_name,
        BankAccount.account_number,
        BankAccount.branch,
        IFNULL(DailyTimeRecordSub.hours_worked / 60, 0) as totalHours,
        IFNULL(DailyTimeRecordSub.tardiness, 0) as tardi,
        DailyTimeRecordSub.selected,
        IFNULL(PlantillaPersonnel.salary, 0) as rate_per_month,
        IFNULL((PlantillaPersonnel.salary / 22), 0) as rate_per_day,
        IFNULL(((PlantillaPersonnel.salary / 22) / 8), 0) as rate_per_hour,
        IFNULL((((PlantillaPersonnel.salary / 22) / 8) / 60), 0) as rate_per_minute,
        PlantillaPosition.name as position,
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
            (CASE
              WHEN Employee.employmentStatusId = $employmentStatusId THEN
                (CASE
                  WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1
                  WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2
                  WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3
                  WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4
                  WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5
                  WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6
                  WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7
                  WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8
                  ELSE 0
                END)
              ELSE PlantillaPersonnel.daily_wage
            END) as salary
          FROM
            plantilla_personnels as PlantillaPersonnel LEFT JOIN
            employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN
            (
              SELECT PlantillaSalarySchedule.*
              FROM plantilla_salary_schedules as PlantillaSalarySchedule
              WHERE
                PlantillaSalarySchedule.visible = true AND
                YEAR(PlantillaSalarySchedule.schedule) = '$year'
            ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade
          WHERE
            Employee.visible = true AND
            PlantillaPersonnel.visible = true
          ORDER BY
            PlantillaPersonnel.id DESC
        ) as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN
 
        (
          SELECT
            DailyTimeRecordEmployee.employee_id,
            DailyTimeRecordEmployee.selected,
            SUM(IFNULL((TIME_TO_SEC(DailyTimeRecordSub.hours_worked) / 60), 0)) as hours_worked,
            SUM((CASE
              WHEN DailyTimeRecordSub.tardiness <= 0
                THEN IF(DailyTimeRecordSub.tardiness > 0, DailyTimeRecordSub.tardiness, 0) + IF(DailyTimeRecordSub.tardiness_m > 0, DailyTimeRecordSub.tardiness_m, 0)
              ELSE IF(DailyTimeRecordSub.tardiness > 0, DailyTimeRecordSub.tardiness, 0)
            END)) as tardiness
          FROM
            daily_time_record_employees AS DailyTimeRecordEmployee LEFT JOIN
            daily_time_record_subs AS DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id
          WHERE
            DailyTimeRecordSub.visible = true AND
            DailyTimeRecordEmployee.selected = true AND
            DailyTimeRecordEmployee.visible = true AND
            DailyTimeRecordEmployee.approved_by_id IS NOT NULL AND
            DailyTimeRecordEmployee.daily_time_record_id = $daily_time_record_id
          GROUP BY
            DailyTimeRecordEmployee.employee_id
        ) as DailyTimeRecordSub ON DailyTimeRecordSub.employee_id = Employee.id LEFT JOIN
 
        (
          SELECT
            BankAccount.employee_id,
            BankAccount.bank,
            BankAccount.account_name,
            BankAccount.account_number,
            BankAccount.branch
          FROM bank_accounts as BankAccount
          WHERE BankAccount.visible = true
        ) as BankAccount ON BankAccount.employee_id = Employee.id
 
      WHERE
        Employee.visible = true
        $statusCond
 
      GROUP BY
        Employee.id
      ORDER BY
        full_name ASC
    ) as Employee"
  ));
 
  // ---------- 3. COMPUTATION ----------
  $total = array('gross' => 0, 'allowance' => 0, 'deduction' => 0, 'net' => 0);
  $emp_temps = array();
 
  $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);
 
  $this->loadModel('Allowance');
 
  if (!empty($employees)) {
 
    foreach ($employees as $key => $value) {
 
      if (!$value['selected']) {
        continue;
      }
 
      $employee_id    = (int)$value['employee_id'];
      $rate_per_month = floatval($value['rate_per_month']);
 
      $employees[$key]['net_income'] = 0;
      $employees[$key]['tardiness']  = 0;
 
      // ----- tardiness to day deduction -----
      $tardi = $value['tardi'];
      $dayDeduction = 0;
 
      while ($tardi >= 60) {
        $dayDeduction += 0.125;
        $tardi -= 60;
      }
 
      if ($tardi > 0) {
        $add = array_search($tardi, $tableDeduction);
        if ($add > 0) {
          $dayDeduction += floatval($add);
        }
      }
 
      $employees[$key]['dayDeduction'] = $dayDeduction;
 
      // ----- government contributions -----
      $philhealth = 0;
      $gsis       = 0;
      $tax        = 0;
      $pagIbig    = 0;
 
      if ($value['philhealth_yes']) {
        $philhealth = floatval($value['philhealth_bracket']);
      }
 
      if ($value['pagibig_yes']) {
        $pagIbig = floatval($value['pagibig_bracket']);
      }
 
      if ($value['bir_bracket']) {
        $tax = floatval($value['bir_bracket']);
      }
 
      if ($value['gsis_yes']) {
        $gsis = $this->GovernmentService->get_range($rate_per_month);
      }
 
      // ----- leave index card -----
      if ($dayDeduction > 0) {
 
        $credit = $this->LeaveCredit->query("
          SELECT
            LeaveCredit.id,
            IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_applied),0) as vl_bal,
            IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_applied),0) as sl_bal,
            IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_applied),0) + IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_applied),0) as total
          FROM
            leave_credits as LeaveCredit LEFT JOIN
            leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id
          WHERE
            LeaveCredit.visible = true AND
            LeaveCreditComputation.visible = true AND
            LeaveCredit.employee_id = $employee_id
          GROUP BY
            LeaveCredit.id
        ");
 
        $vl_array = array();
        $sl_array = array();
        $paid     = 0;
        $not_paid = 0;
 
        if (!empty($credit)) {
 
          $leaveCreditId = $credit[0]['LeaveCredit']['id'];
          $vl = $credit[0][0]['vl_bal'];
          $sl = $credit[0][0]['sl_bal'];
 
          // use vacation leave first
          if ($dayDeduction > 0 && $vl > 0) {
            if ($vl >= $dayDeduction) {
              $vl_array[] = array('leave_credit_id' => $leaveCreditId, 'period' => $date, 'particulars' => 'PAYROLL - DEDUCTION', 'vl_wp' => $dayDeduction);
              $paid += $dayDeduction;
              $dayDeduction = 0;
            } else {
              $dayDeduction -= $vl;
              $paid += $vl;
              $vl_array[] = array('leave_credit_id' => $leaveCreditId, 'period' => $date, 'particulars' => 'PAYROLL - DEDUCTION', 'vl_wp' => $vl);
            }
          }
 
          // then sick leave
          if ($dayDeduction > 0 && $sl > 0) {
            if ($sl >= $dayDeduction) {
              $sl_array[] = array('leave_credit_id' => $leaveCreditId, 'period' => $date, 'particulars' => 'PAYROLL - DEDUCTION', 'sl_wp' => $dayDeduction);
              $paid += $dayDeduction;
              $dayDeduction = 0;
            } else {
              $dayDeduction -= $sl;
              $paid += $sl;
              $sl_array[] = array('leave_credit_id' => $leaveCreditId, 'period' => $date, 'particulars' => 'PAYROLL - DEDUCTION', 'sl_wp' => $sl);
            }
          }
 
          // remaining is without pay
          if ($dayDeduction > 0) {
            $not_paid = $dayDeduction;
            $vl_array[] = array('leave_credit_id' => $leaveCreditId, 'period' => $date, 'particulars' => 'PAYROLL - DEDUCTION', 'vl_wop' => $dayDeduction);
            $employees[$key]['tardiness'] = (float)$dayDeduction * $value['rate_per_day'];
          }
 
        } else {
 
          // no encoded leave credits: create an empty record
          $tmp  = $this->LeaveCredit->find('count', array());
          $code = "LC-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
 
          $this->LeaveCredit->create();
          $this->LeaveCredit->save(array(
            'code'              => $code,
            'employee_id'       => $value['employee_id'],
            'employee_name'     => $value['full_name'],
            'number_of_credits' => 0,
            'date'              => $date,
            'remarks'           => 'NA'
          ));
 
          $not_paid = $dayDeduction;
          $vl_array[] = array(
            'leave_credit_id' => $this->LeaveCredit->getLastInsertId(),
            'period'          => $date,
            'particulars'     => 'PAYROLL - DEDUCTION',
            'vl_wop'          => $dayDeduction
          );
          $employees[$key]['tardiness'] = (float)$dayDeduction * $value['rate_per_day'];
        }
 
        $employees[$key]['lwp']      = $paid;
        $employees[$key]['lwop']     = $not_paid;
        $employees[$key]['vl_array'] = $vl_array;
        $employees[$key]['sl_array'] = $sl_array;
      }
      // ----- end leave index card -----
 
      // ----- allowances -----
      $allowanceAmount = 0;
      $allowanceArray  = array();
 
      $allowance = $this->Allowance->find('first', array(
        'contain' => array(
          'AllowanceSub' => array(
            'conditions' => array(
              'AllowanceSub.visible' => true,
              'AllowanceSub.allowance_type' => 'MONTHLY'
            ),
          ),
        ),
        'conditions' => array(
          'Allowance.visible' => true,
          'Allowance.employee_id' => $employee_id
        ),
        'order' => array('Allowance.date' => 'DESC')
      ));
 
      if (!empty($allowance['AllowanceSub'])) {
        foreach ($allowance['AllowanceSub'] as $sub) {
          $allowanceArray[] = array('type' => $sub['type'], 'amount' => (float)$sub['amount']);
          $allowanceAmount += (float)$sub['amount'];
        }
      }
 
      $allowanceOnce = $this->Allowance->find('first', array(
        'contain' => array(
          'AllowanceSub' => array(
            'conditions' => array(
              'AllowanceSub.visible' => true,
              'AllowanceSub.allowance_type' => 'ONCE',
              'AllowanceSub.date >=' => $periodFrom,
              'AllowanceSub.date <=' => $periodTo
            ),
          ),
        ),
        'conditions' => array(
          'Allowance.visible' => true,
          'Allowance.employee_id' => $employee_id
        ),
        'order' => array('Allowance.date' => 'DESC')
      ));
 
      if (!empty($allowanceOnce['AllowanceSub'])) {
        foreach ($allowanceOnce['AllowanceSub'] as $sub) {
          $allowanceArray[] = array('type' => $sub['type'], 'amount' => (float)$sub['amount']);
          $allowanceAmount += (float)$sub['amount'];
        }
      }
 
      $employees[$key]['PayrollRecordAllowance'] = $allowanceArray;
      // ----- end allowances -----
 
      // ----- totals -----
      $tardiness = $employees[$key]['tardiness'];
      $deduction = $philhealth + floatval($gsis) + $pagIbig + $tax + floatval($tardiness);
      $netIncome = $rate_per_month + $allowanceAmount - $deduction;
 
      $employees[$key]['gross']      = $rate_per_month;
      $employees[$key]['allowances'] = $allowanceAmount;
      $employees[$key]['philhealth'] = $philhealth;
      $employees[$key]['gsis']       = $gsis;
      $employees[$key]['pag_ibig']   = $pagIbig;
      $employees[$key]['tax']        = $tax;
      $employees[$key]['deduction']  = $deduction;
      $employees[$key]['net_income'] = $netIncome;
      $employees[$key]['selected']   = true;
 
      $total['gross']     += $rate_per_month;
      $total['allowance'] += $allowanceAmount;
      $total['deduction'] += $deduction;
      $total['net']       += $netIncome;
 

      // ----- personal deductions + loans -----
      $ded = $this->PersonalDeduction->find('first', array(
        'contain' => array(
          'PersonalDeductionSub' => array(
            'conditions' => array(
              'PersonalDeductionSub.visible' => true,
              'PersonalDeductionSub.date <=' => $date
            ),
          ),
        ),
        'conditions' => array(
          'PersonalDeduction.visible'     => true,
          'PersonalDeduction.employee_id' => $employee_id
        ),
        'order' => array('PersonalDeduction.date' => 'DESC')
      ));

      $deductionArray = array();
      $otherDeduction = 0;



      // ----- main table bracket deductions (PersonalDeduction) -----
      if (!empty($ded['PersonalDeduction'])) {
        $pd = $ded['PersonalDeduction'];

        // code => [label, yes-flag field, bracket field]
        $bracketMap = array(
          'sss'        => array('SSS',        'sss_yes',        'sss_bracket'),
          'pagibig'    => array('PAG-IBIG',   'pagibig_yes',    'pagibig_bracket'),
          'philhealth' => array('PhilHealth', 'philhealth_yes', 'philhealth_bracket'),
          'gsis'       => array('GSIS',       'gsis_yes',       'gsis_bracket'),
          'bir'        => array('BIR',        'bir_yes',        'bir_bracket'),
        );

        foreach ($bracketMap as $bracketCode => $cfg) {   // was $key
          list($label, $yesField, $bracketField) = $cfg;

          if (empty($pd[$yesField]) || !isset($pd[$bracketField])) {
            continue;
          }

          $amount = (float)$pd[$bracketField];
          if ($amount <= 0) {
            continue;
          }

          $deductionArray[] = array(
            'type'    => $label,
            'type_id' => $bracketCode,
            'amount'  => $amount,
            'source'  => 'main'
          );
          $otherDeduction += $amount;
        }
      }

      // ----- sub-table deductions -----
      if (!empty($ded['PersonalDeductionSub'])) {
        foreach ($ded['PersonalDeductionSub'] as $sub) {
          $deductionArray[] = array(
            'type'    => $sub['type'],
            'type_id' => $sub['type_id'],
            'amount'  => (float)$sub['amount'],
            'source'  => 'sub'
          );
          $otherDeduction += (float)$sub['amount'];
        }
      }

      // debug($ded);


 
      // $deductionArray = array();
      // $otherDeduction = 0;
 
      // if (!empty($ded['PersonalDeductionSub'])) {
      //   foreach ($ded['PersonalDeductionSub'] as $sub) {
      //     $deductionArray[] = array(
      //       'type'    => $sub['type'],
      //       'type_id' => $sub['type_id'],
      //       'amount'  => (float)$sub['amount']
      //     );
      //     $otherDeduction += (float)$sub['amount'];
      //   }
      // }
 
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
            FROM loan_payments as LoanPayment
            WHERE LoanPayment.visible = true $conn
            GROUP BY LoanPayment.loan_id
          ) as LoanPayment ON LoanPayment.loan_id = Loan.id
        WHERE
          Employee.visible = true AND
          LoanType.visible = true AND
          Loan.visible = true AND
          Loan.closed = false AND
          Loan.hold = false AND
          Employee.id = $employee_id AND
          IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) > 0
      ");
 
      if (!empty($loans)) {
        foreach ($loans as $loan) {
          $deductionArray[] = array(
            'type'    => $loan['LoanType']['name'],
            'amount'  => (float)$loan['Loan']['deduct'],
            'loan'    => true,
            'loan_id' => $loan['Loan']['id']
          );
          $otherDeduction += (float)$loan['Loan']['deduct'];
        }
      }
 
      $employees[$key]['otherDeduction'] = (float)$otherDeduction;
      $employees[$key]['deduction']     += (float)$otherDeduction;
      $employees[$key]['net_income']    -= (float)$otherDeduction;
      $employees[$key]['PayrollRecordDeduction'] = $deductionArray;
 
      $total['deduction'] += (float)$otherDeduction;
      $total['net']       -= (float)$otherDeduction;
 
      $emp_temps[] = $employees[$key];
    }
  }
 
  $datas = array(
    'ok'      => true,
    'payroll' => $emp_temps,
    'total'   => $total,
  );
}
    else if ($code == 'dtr-records-ot') {

      $period  = null;

      $getMonth = null;

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $year = $this->Global->Settings('active_year');

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(ROUND(AccomplishmentReport.hours_worked,2),0) as totalHours,

          IFNULL(ROUND(AccomplishmentReport.hours_worked_holiday,2),0) as totalHoursHoliday,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 17 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              AccomplishmentReport.employee_id,

              SUM((TIME_TO_SEC((CASE WHEN HolidayManagement.id IS NULL THEN AccomplishmentReportSub.ot_pay ELSE 0 END)) / 60) / 60) as hours_worked,

              SUM((TIME_TO_SEC((CASE WHEN HolidayManagement.id IS NOT NULL THEN AccomplishmentReportSub.ot_pay_coc ELSE 0 END)) / 60) / 60) as hours_worked_holiday

            FROM 

              accomplishment_reports AS AccomplishmentReport LEFT JOIN

              accomplishment_report_subs AS AccomplishmentReportSub ON AccomplishmentReport.id = AccomplishmentReportSub.accomplishment_report_id LEFT JOIN

              (

                SELECT 

                  HolidayManagement.*

                FROM

                  holiday_managements as HolidayManagement

                WHERE 

                  HolidayManagement.visible = true

              ) as HolidayManagement ON HolidayManagement.date =  DATE_FORMAT(AccomplishmentReportSub.date,'%m/%d')

            WHERE 

              AccomplishmentReport.visible = true AND

              AccomplishmentReportSub.visible = true AND

              AccomplishmentReport.approve = 4 AND

              AccomplishmentReport.period_from >= '$periodFrom' AND 

              AccomplishmentReport.period_from <= '$periodTo' AND

              AccomplishmentReport.period_to >= '$periodFrom' AND 

              AccomplishmentReport.period_to <= '$periodTo'

            GROUP BY 

              AccomplishmentReport.employee_id

          ) as AccomplishmentReport on AccomplishmentReport.employee_id = Employee.id
        
        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = $employmentStatusId

        GROUP BY

          Employee.id

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));



      $total = array();

      $total['gross'] = 0;

      $total['regular_ot'] = 0;

      $total['holiday_ot'] = 0;

      $total['net'] = 0;

      $total['allowance'] = 0;

      $emp_temps = array();

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          $rate_per_hour = $value['rate_per_day'];

          if ($value['totalHours'] + $value['totalHoursHoliday'] > 0) {

            $regular = 0;

            if ($value['totalHours'] > 0) {

              $percent = (($rate_per_hour * $value['totalHours']) / 8) * .25;

              $regular = (($rate_per_hour * $value['totalHours']) / 8) + $percent;
            }

            $holiday = 0;

            if ($value['totalHoursHoliday'] > 0) {

              $percent = (($rate_per_hour * $value['totalHoursHoliday']) / 8) * .50;

              $holiday = (($rate_per_hour * $value['totalHoursHoliday']) / 8) + $percent;
            }

            $employees[$key]['regular_ot'] = $regular;

            $employees[$key]['holiday_ot'] = $holiday;

            $employees[$key]['net_income'] = $regular + $holiday;

            $employees[$key]['selected'] = true;

            $total['gross'] += floatval($value['rate_per_month']);

            $total['regular_ot'] += $regular;

            $total['holiday_ot'] += $holiday;

            $total['net'] += floatval($regular + $holiday);

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-allowance') {

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $daily_time_record_id = @$this->request->query['daily_time_record_id'];

      $pay_type_id = @$this->request->query['pay_type_id'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $year = $this->Global->Settings('active_year');

      if (!is_null($daily_time_record_id)) {

        $employees = Set::extract('{n}.Employee', $this->Employee->query(
          "SELECT * FROM(

          SELECT

            Employee.employeeNumber,

            IFNULL(DailyTimeRecordSub.tardiness,0) as tardi,

            CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

            Employee.id as employee_id,

            IFNULL(AllowanceOnce.allowance,0) + IFNULL(AllowanceMonthly.allowance,0) as allowances,

            IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

            IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

            PlantillaPosition.name as position

          FROM

            employees as Employee LEFT JOIN

            plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

            (
              
              SELECT 

                PlantillaPersonnel.employee_id,

                (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

              FROM 

                plantilla_personnels as PlantillaPersonnel LEFT JOIN

                employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

                (

                  SELECT 

                    PlantillaSalarySchedule.*

                  FROM

                    plantilla_salary_schedules as PlantillaSalarySchedule

                  WHERE

                    PlantillaSalarySchedule.visible = true AND

                    YEAR(PlantillaSalarySchedule.schedule) = '$year'

                ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

              WHERE 

                Employee.visible = true AND

                PlantillaPersonnel.visible = true

              ORDER BY

                PlantillaPersonnel.id DESC

            ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

            (

              SELECT 

                Allowance.employee_id,

                IFNULL(SUM(AllowanceSub.amount),0) as allowance

              FROM 

                allowances AS Allowance LEFT JOIN

                allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

              WHERE 

                Allowance.visible = true AND

                AllowanceSub.visible = true AND

                AllowanceSub.date >= '$periodFrom' AND 

                AllowanceSub.date <= '$periodTo' AND

                AllowanceSub.type_id = $pay_type_id AND

                AllowanceSub.allowance_type = 'ONCE'

              GROUP BY 

                Allowance.employee_id

            ) as AllowanceOnce on AllowanceOnce.employee_id = Employee.id LEFT JOIN

            (

              SELECT 

                Allowance.employee_id,

                IFNULL(SUM(AllowanceSub.amount),0) as allowance

              FROM 

                allowances AS Allowance LEFT JOIN

                allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

              WHERE 

                Allowance.visible = true AND

                AllowanceSub.visible = true AND

                AllowanceSub.type_id = $pay_type_id AND

                AllowanceSub.allowance_type = 'MONTHLY'

              GROUP BY 

                Allowance.employee_id

            ) as AllowanceMonthly on AllowanceMonthly.employee_id = Employee.id LEFT JOIN

            (

              SELECT 

                DailyTimeRecordEmployee.employee_id,

                DailyTimeRecordEmployee.selected,
                -- compute hours of work

                SUM(IFNULL((TIME_TO_SEC(DailyTimeRecordSub.hours_worked) / 60),0)) as hours_worked,
                
                -- end compute hours of work

                -- compute minute if tardiness

                SUM((CASE WHEN DailyTimeRecordSub.tardiness <= 0 THEN IF(DailyTimeRecordSub.tardiness > 0,DailyTimeRecordSub.tardiness,0) + IF(DailyTimeRecordSub.tardiness_m > 0,DailyTimeRecordSub.tardiness_m,0) ELSE IF(DailyTimeRecordSub.tardiness > 0,DailyTimeRecordSub.tardiness,0) END)) as tardiness

                -- end compute minute if tardiness

              FROM 

                daily_time_record_employees AS DailyTimeRecordEmployee LEFT JOIN

                daily_time_record_subs AS DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

              WHERE 

                DailyTimeRecordSub.visible = true AND

                DailyTimeRecordEmployee.selected = true AND

                DailyTimeRecordEmployee.visible = true AND

                DailyTimeRecordEmployee.daily_time_record_id = $daily_time_record_id AND

                DailyTimeRecordEmployee.approved_by_id IS NOT NULL 

              GROUP BY 

                DailyTimeRecordEmployee.employee_id

            ) as DailyTimeRecordSub on DailyTimeRecordSub.employee_id = Employee.id
          
          WHERE

            Employee.visible = true AND

            Employee.employmentStatusId = $employmentStatusId

          GROUP BY

            Employee.id

          ORDER BY  

            Employee.employeeNumber ASC ) as Employee"

        ));

        $total = array();

        $total['gross'] = 0;

        $total['net'] = 0;

        $total['deduction'] = 0;

        $total['allowance'] = 0;

        $emp_temps = array();

        if (!empty($employees)) {

          foreach ($employees as $key => $value) {

            $employees[$key]['tardiness'] = 0;

            // $tardi = floatval($value['tardi']); // total tardiness minutes
            // $dayDeduction = $this->_convertLeaveCreditMinutes($tardi);
            // $employees[$key]['dayDeduction'] = $dayDeduction;
            $tardi = floatval($value['tardi']);
            $dayDeduction = round($tardi / 480, 3); // direct convert minutes to days
            $employees[$key]['dayDeduction'] = $dayDeduction;

            $dayDeduction = 0;

            if ($value['allowances'] > 0) {

              $employees[$key]['selected'] = true;

              $employees[$key]['net_income'] = floatval($value['allowances']);

              $total['gross'] += floatval($value['rate_per_month']);

              $total['allowance'] += floatval($value['allowances']);

              $total['net'] += floatval($value['allowances']);

              if ($dayDeduction > 0) {

                if ($dayDeduction > 22) {

                  $dayDeduction = 22;
                }

                if ($value['allowances'] > 0) {

                  $tardiness = $dayDeduction * ($value['allowances'] / 22);
                } else {

                  $tardiness = 0;
                }

                $employees[$key]['tardiness'] = $tardiness;

                $employees[$key]['deduction'] = (float)($tardiness);

                $employees[$key]['net_income'] -= (float)($tardiness);

                $total['deduction'] += (float)($tardiness);

                $total['net'] -= (float)($tardiness);
              } else {

                $employees[$key]['deduction'] = 0;
              }

              $emp_temps[] = $employees[$key];
            } else {

              unset($employees[$key]);
            }
          }
        }
      } else {

        $employees = Set::extract('{n}.Employee', $this->Employee->query(
          "SELECT * FROM(

          SELECT

            Employee.employeeNumber,

            CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

            Employee.id as employee_id,

            IFNULL(AllowanceOnce.allowance,0) + IFNULL(AllowanceMonthly.allowance,0) as allowances,

            IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

            IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

            PlantillaPosition.name as position

          FROM

            employees as Employee LEFT JOIN

            plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

            (
              
              SELECT 

                PlantillaPersonnel.employee_id,

                (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

              FROM 

                plantilla_personnels as PlantillaPersonnel LEFT JOIN

                employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

                (

                  SELECT 

                    PlantillaSalarySchedule.*

                  FROM

                    plantilla_salary_schedules as PlantillaSalarySchedule

                  WHERE

                    PlantillaSalarySchedule.visible = true AND

                    YEAR(PlantillaSalarySchedule.schedule) = '$year'

                ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

              WHERE 

                Employee.visible = true AND

                PlantillaPersonnel.visible = true

              ORDER BY

                PlantillaPersonnel.id DESC

            ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

            (

              SELECT 

                Allowance.employee_id,

                IFNULL(SUM(AllowanceSub.amount),0) as allowance

              FROM 

                allowances AS Allowance LEFT JOIN

                allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

              WHERE 

                Allowance.visible = true AND

                AllowanceSub.visible = true AND

                AllowanceSub.date >= '$periodFrom' AND 

                AllowanceSub.date <= '$periodTo' AND

                AllowanceSub.type_id = $pay_type_id AND

                AllowanceSub.allowance_type = 'ONCE'

              GROUP BY 

                Allowance.employee_id

            ) as AllowanceOnce on AllowanceOnce.employee_id = Employee.id LEFT JOIN

            (

              SELECT 

                Allowance.employee_id,

                IFNULL(SUM(AllowanceSub.amount),0) as allowance

              FROM 

                allowances AS Allowance LEFT JOIN

                allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

              WHERE 

                Allowance.visible = true AND

                AllowanceSub.visible = true AND

                AllowanceSub.type_id = $pay_type_id AND

                AllowanceSub.allowance_type = 'MONTHLY'

              GROUP BY 

                Allowance.employee_id

            ) as AllowanceMonthly on AllowanceMonthly.employee_id = Employee.id
          
          WHERE

            Employee.visible = true AND

            Employee.employmentStatusId = $employmentStatusId

          GROUP BY

            Employee.id

          ORDER BY  

            Employee.employeeNumber ASC ) as Employee"

        ));

        $total = array();

        $total['gross'] = 0;

        $total['net'] = 0;

        $total['allowance'] = 0;

        $emp_temps = array();

        if (!empty($employees)) {

          foreach ($employees as $key => $value) {

            if ($value['allowances'] > 0) {

              $employees[$key]['date_appointment'] = isset($value['date_appointment']) ? fdate($value['date_appointment'], 'm/d/Y') : null;

              $employees[$key]['net_income'] = floatval($value['allowances']);

              $employees[$key]['selected'] = true;

              $total['gross'] += floatval($value['rate_per_month']);

              $total['allowance'] += floatval($value['allowances']);

              $total['net'] += floatval($value['allowances']);

              $emp_temps[] = $employees[$key];
            } else {

              unset($employees[$key]);
            }
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-allowance-rata') {

      $daily_time_record_id = @$this->request->query['daily_time_record_id'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $year = $this->Global->Settings('active_year');

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          IFNULL(DailyTimeRecordSub.tardiness,0) as tardi,

          IFNULL(DailyTimeRecordSub.hours_worked / 60,0) as totalHours,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(AllowanceOnce.allowance,0) + IFNULL(AllowanceMonthly.allowance,0) as allowances,

          IFNULL(Allowance2Once.allowance,0) + IFNULL(Allowance2Monthly.allowance,0) as allowance_2,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              Allowance.employee_id,

              IFNULL(SUM(AllowanceSub.amount),0) as allowance

            FROM 

              allowances AS Allowance LEFT JOIN

              allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

            WHERE 

              Allowance.visible = true AND

              AllowanceSub.visible = true AND

              AllowanceSub.date >= '$periodFrom' AND 

              AllowanceSub.date <= '$periodTo' AND

              AllowanceSub.type_id = 10 AND

              AllowanceSub.allowance_type = 'ONCE'

            GROUP BY 

              Allowance.employee_id

          ) as AllowanceOnce on AllowanceOnce.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              Allowance.employee_id,

              IFNULL(SUM(AllowanceSub.amount),0) as allowance

            FROM 

              allowances AS Allowance LEFT JOIN

              allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

            WHERE 

              Allowance.visible = true AND

              AllowanceSub.visible = true AND

              AllowanceSub.type_id = 10 AND

              AllowanceSub.allowance_type = 'MONTHLY'

            GROUP BY 

              Allowance.employee_id

          ) as AllowanceMonthly on AllowanceMonthly.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              Allowance.employee_id,

              IFNULL(SUM(AllowanceSub.amount),0) as allowance

            FROM 

              allowances AS Allowance LEFT JOIN

              allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

            WHERE 

              Allowance.visible = true AND

              AllowanceSub.visible = true AND

              AllowanceSub.date >= '$periodFrom' AND 

              AllowanceSub.date <= '$periodTo' AND

              AllowanceSub.type_id = 3 AND

              AllowanceSub.allowance_type = 'ONCE' 

            GROUP BY 

              Allowance.employee_id

          ) as Allowance2Once on Allowance2Once.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              Allowance.employee_id,

              IFNULL(SUM(AllowanceSub.amount),0) as allowance

            FROM 

              allowances AS Allowance LEFT JOIN

              allowance_subs AS AllowanceSub ON Allowance.id = AllowanceSub.allowance_id

            WHERE 

              Allowance.visible = true AND

              AllowanceSub.visible = true AND

              AllowanceSub.type_id = 3 AND

              AllowanceSub.allowance_type = 'MONTHLY' 

            GROUP BY 

              Allowance.employee_id

          ) as Allowance2Monthly on Allowance2Monthly.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              DailyTimeRecordEmployee.employee_id,

              DailyTimeRecordEmployee.selected,
              -- compute hours of work

              SUM(IFNULL((TIME_TO_SEC(DailyTimeRecordSub.hours_worked) / 60),0)) as hours_worked,
              
              -- end compute hours of work

              -- compute minute if tardiness

              SUM((CASE WHEN DailyTimeRecordSub.tardiness <= 0 THEN IF(DailyTimeRecordSub.tardiness > 0,DailyTimeRecordSub.tardiness,0) + IF(DailyTimeRecordSub.tardiness_m > 0,DailyTimeRecordSub.tardiness_m,0) ELSE IF(DailyTimeRecordSub.tardiness > 0,DailyTimeRecordSub.tardiness,0) END)) as tardiness

              -- end compute minute if tardiness

            FROM 

              daily_time_record_employees AS DailyTimeRecordEmployee LEFT JOIN

              daily_time_record_subs AS DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

            WHERE 

              DailyTimeRecordSub.visible = true AND

              DailyTimeRecordEmployee.selected = true AND

              DailyTimeRecordEmployee.visible = true AND

              DailyTimeRecordEmployee.daily_time_record_id = $daily_time_record_id AND

              DailyTimeRecordEmployee.approved_by_id IS NOT NULL 

            GROUP BY 

              DailyTimeRecordEmployee.employee_id

          ) as DailyTimeRecordSub on DailyTimeRecordSub.employee_id = Employee.id
        
        WHERE

          Employee.visible = true

        GROUP BY

          Employee.id

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));

      $total = array();

      $total['gross'] = 0;

      $total['net'] = 0;

      $total['deduction'] = 0;

      $total['allowance'] = 0;

      $total['allowance_2'] = 0;

      $total['deduction_2'] = 0;

      $total['total'] = 0;

      $total['total2'] = 0;

      $emp_temps = array();

      $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          $employees[$key]['tardiness'] = 0;

          // $tardi = floatval($value['tardi']); // total tardiness minutes
          // $dayDeduction = $this->_convertLeaveCreditMinutes($tardi);
          // $employees[$key]['dayDeduction'] = $dayDeduction;
          $tardi = floatval($value['tardi']); // total tardiness minutes
          $dayDeduction = round($tardi / 480, 3); // convert minutes to days directly
          $employees[$key]['dayDeduction'] = $dayDeduction;

          if ($value['allowances'] > 0 || $value['allowance_2'] > 0) {

            $employees[$key]['selected'] = true;

            $employees[$key]['net_income'] = (floatval($value['allowances']) + floatval($value['allowance_2']));

            $days_of_worked = $value['totalHours'] / 8;

            $total['gross'] += floatval($value['rate_per_month']);

            $total['allowance'] += floatval($value['allowances']);

            $total['allowance_2'] += floatval($value['allowance_2']);

            $total['net'] += (floatval($value['allowances']) + floatval($value['allowance_2']));

            if ($days_of_worked < 17) {

              $percent = 0;

              // $percent = 100;

              // if($days_of_worked >= 1 && $days_of_worked <= 5){

              //   $percent = 75;

              // } else if($days_of_worked >= 6 && $days_of_worked <= 11){

              //   $percent = 50;

              // } else if($days_of_worked >= 12 && $days_of_worked <= 16){

              //   $percent = 25;

              // }

              $employees[$key]['percent'] = $percent;

              if ($dayDeduction > 22) {

                $dayDeduction = 22;
              }

              if ($value['allowances'] > 0) {

                $tardiness = ($value['allowances'] * $percent) / 100;
              } else {

                $tardiness = 0;
              }

              if ($value['allowance_2'] > 0) {

                $tardiness_2 = ($value['allowance_2'] * $percent) / 100;
              } else {

                $tardiness_2 = 0;
              }
            } else {

              $tardiness = 0;

              $tardiness_2 = 0;

              $employees[$key]['deduction'] = 0;

              $employees[$key]['deduction_2'] = 0;
            }

            $employees[$key]['gross'] = (float)($value['allowances']) + (float)($value['allowance_2']);

            $employees[$key]['tardiness'] = $tardiness;

            $employees[$key]['total'] = (float)($value['allowances']) - (float)($tardiness);

            $employees[$key]['tardiness_2'] = $tardiness_2;

            $employees[$key]['total2'] = (float)($value['allowance_2']) - (float)($tardiness_2);

            $employees[$key]['deduction'] = (float)($tardiness);

            $employees[$key]['deduction_2'] = (float)($tardiness_2);

            $employees[$key]['net_income'] -= ((float)($tardiness) + (float)($tardiness_2));

            $total['total'] += (float)($employees[$key]['total']);

            $total['total2'] += (float)($employees[$key]['total2']);

            $total['deduction'] += (float)($tardiness);

            $total['deduction_2'] += (float)($tardiness_2);

            $total['net'] -= ((float)($tardiness) + (float)($tardiness_2));

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-monetization') {

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position,

          LeaveApplication.monetization

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (

            SELECT

              LeaveApplication.employee_id,

              IFNULL(SUM(LeaveApplication.no_of_days),0) as monetization

            FROM

              leave_applications as LeaveApplication

            WHERE

              LeaveApplication.visible = true AND

              LeaveApplication.approve = 5 AND

              LeaveApplication.reason_id = 15

            GROUP BY

              LeaveApplication.employee_id

          ) as LeaveApplication ON LeaveApplication.employee_id = Employee.id
        
        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = $employmentStatusId

        GROUP BY

          Employee.id

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));

      $total = array();

      $total['gross'] = 0;

      $total['monetization'] = 0;

      $total['net'] = 0;

      $emp_temps = array();

      $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          if ($value['monetization'] > 0) {

            $constant_factor = 0.0481927;

            $employees[$key]['constant_factor'] = $constant_factor;

            $net = floatval($value['rate_per_month']) * floatval($value['monetization']) * $constant_factor;

            $employees[$key]['net_income'] = (float)($net);

            $employees[$key]['selected'] = true;

            $total['net'] += floatval($net);

            $total['gross'] += floatval($value['rate_per_month']);

            $total['monetization'] += floatval($value['monetization']);

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-bonus') {

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $pay_type_id = @$this->request->query['pay_type_id'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(Bonus.allowance,0) AS allowances,

          IFNULL(Bonus.card_provider,0) AS card_provider,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position,

          PlantillaPersonnel.date_appointment

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              PlantillaPersonnel.date_appointment,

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

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              Bonus.employee_id,

              IFNULL(SUM(BonusSub.amount),0) as allowance,

              IFNULL(SUM(BonusSub.card_provider),0) as card_provider           

            FROM 

              bonuses AS Bonus LEFT JOIN

              bonus_subs as BonusSub ON Bonus.id = BonusSub.bonus_id

            WHERE 

              Bonus.visible = true AND

              BonusSub.visible = true AND

              BonusSub.type_id = $pay_type_id

            GROUP BY 

              Bonus.employee_id

          ) as Bonus on Bonus.employee_id = Employee.id 
        
        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = $employmentStatusId

        GROUP BY

          Employee.id

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));

      $total = array();

      $total['gross'] = 0;

      $total['net'] = 0;

      $total['allowance'] = 0;

      $total['card_provider'] = 0;

      $emp_temps = array();

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          if ($value['allowances'] > 0) {

            $employees[$key]['date_appointment'] = isset($value['date_appointment']) ? fdate($value['date_appointment'], 'm/d/Y') : null;

            $employees[$key]['net_income'] = floatval($value['allowances']) - floatval($value['card_provider']);

            $employees[$key]['selected'] = true;

            $total['gross'] += floatval($value['rate_per_month']);

            $total['allowance'] += floatval($value['allowances']);

            $total['card_provider'] += floatval($value['card_provider']);

            $total['net'] += floatval($value['allowances']) - floatval($value['card_provider']);

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-incentive') {

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $pay_type_id = @$this->request->query['pay_type_id'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(Incentive.allowance,0) AS allowances,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position,

          PlantillaPersonnel.date_appointment

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              PlantillaPersonnel.date_appointment,

              (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (

            SELECT 

              Incentive.employee_id,

              IFNULL(SUM(Incentive.amount),0) as allowance

            FROM 

              incentives AS Incentive

            WHERE 

              Incentive.visible = true AND

              Incentive.date >= '$periodFrom' AND 

              Incentive.date <= '$periodTo' AND

              Incentive.award_id = $pay_type_id

            GROUP BY 

              Incentive.employee_id

          ) as Incentive on Incentive.employee_id = Employee.id 
        
        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = $employmentStatusId

        GROUP BY

          Employee.id

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));

      $total = array();

      $total['gross'] = 0;

      $total['net'] = 0;

      $total['allowance'] = 0;

      $emp_temps = array();

      $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          if ($value['allowances'] > 0) {

            $employees[$key]['date_appointment'] = isset($value['date_appointment']) ? fdate($value['date_appointment'], 'm/d/Y') : null;

            $employees[$key]['net_income'] = floatval($value['allowances']);

            $total['gross'] += floatval($value['rate_per_month']);

            $total['allowance'] += floatval($value['allowances']);

            $total['net'] += floatval($value['allowances']);

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-nosi') {

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position,

          GenerationSalaryAdjustment.date as promotion_date,

          IFNULL(GenerationSalaryAdjustment.monthly_salary,0) as old_rate_per_month,

          IFNULL(PlantillaPersonnel.salary,0) - IFNULL(GenerationSalaryAdjustment.monthly_salary,0) as salary_differential,

          Employee.philhealth_yes,

          Employee.gsis_yes,

          BankAccount.bank,

          BankAccount.account_name,

          BankAccount.account_number,

          BankAccount.branch,

          (DATEDIFF(LAST_DAY(GenerationSalaryAdjustment.date), GenerationSalaryAdjustment.date)) - ((WEEK(LAST_DAY(GenerationSalaryAdjustment.date)) - WEEK(GenerationSalaryAdjustment.date)) * 2) - (CASE WHEN weekday(LAST_DAY(GenerationSalaryAdjustment.date)) = 6 THEN 1 ELSE 0 END) - (CASE WHEN weekday(GenerationSalaryAdjustment.date) = 5 THEN 1 ELSE 0 END) as date_diff

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          generation_salary_adjustments  as GenerationSalaryAdjustment ON GenerationSalaryAdjustment.employee_id = Employee.id LEFT JOIN 

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (
            
            SELECT 

              BankAccount.employee_id,

              BankAccount.bank,

              BankAccount.account_name,

              BankAccount.account_number,

              BankAccount.branch

            FROM 

              bank_accounts  as BankAccount

            WHERE 

              BankAccount.visible = true

          ) as BankAccount on BankAccount.employee_id = Employee.id

        WHERE

          Employee.visible = true AND

          GenerationSalaryAdjustment.visible = true AND

          GenerationSalaryAdjustment.date >= '$periodFrom' AND

          GenerationSalaryAdjustment.date <= '$periodTo' AND

          Employee.employmentStatusId = $employmentStatusId

        GROUP BY

          Employee.id 

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));

      $total = array();

      $total['basic'] = 0;

      $total['gross'] = 0;

      $total['gross2'] = 0;

      $total['deduction'] = 0;

      $total['salary_differential'] = 0;

      $total['net'] = 0;

      $emp_temps = array();

      $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          $gsis = 0;

          $philhealth = 0;

          if (true) {

            $salary_differential = $value['salary_differential'] / 22;

            $basic = $salary_differential * $value['date_diff'];

            $rate_per_month = $value['rate_per_month'];

            $old_rate_per_month = $value['old_rate_per_month'];

            $employees[$key]['basic'] = $basic;

            $employees[$key]['rate_per_day_sd'] = $salary_differential;

            if ($value['gsis_yes']) {

              $gsis = $this->GovernmentService->get_range(floatval($basic));
            }

            if ($value['philhealth_yes']) {

              $philhealth = $this->Philhealth->get_range(floatval($basic));
            }

            $employees[$key]['gsis'] = $gsis;

            $employees[$key]['philhealth'] = $philhealth;

            $deduction = floatval($gsis) + floatval($philhealth);

            $employees[$key]['deduction'] = $deduction;

            $netIncome = floatval($basic) - $deduction;

            $employees[$key]['net_income'] = $netIncome;

            $total['basic'] += (float)($basic);

            $total['gross'] += (float)($rate_per_month);

            $total['gross2'] += (float)($old_rate_per_month);

            $total['deduction'] += (float)($deduction);

            $total['net'] += (float)($netIncome);

            $total['salary_differential'] += (float)($value['salary_differential']);

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'dtr-records-promotion') {

      $employmentStatusId = @$this->request->query['employmentStatusId'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      $periodFrom = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $periodTo = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.id as employee_id,

          IFNULL(PlantillaPersonnel.salary,0) as rate_per_month,

          IFNULL((PlantillaPersonnel.salary / 22),0) as rate_per_day,

          PlantillaPosition.name as position,

          Promotion.date as promotion_date,

          IFNULL(Promotion.monthly_salary,0) as old_rate_per_month,

          IFNULL(PlantillaPersonnel.salary,0) - IFNULL(Promotion.monthly_salary,0) as salary_differential,

          Employee.philhealth_yes,

          Employee.gsis_yes,

          BankAccount.bank,

          BankAccount.account_name,

          BankAccount.account_number,

          BankAccount.branch,

          (DATEDIFF(LAST_DAY(Promotion.date), Promotion.date)) - ((WEEK(LAST_DAY(Promotion.date)) - WEEK(Promotion.date)) * 2) - (CASE WHEN weekday(LAST_DAY(Promotion.date)) = 6 THEN 1 ELSE 0 END) - (CASE WHEN weekday(Promotion.date) = 5 THEN 1 ELSE 0 END) as date_diff

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          promotions as Promotion ON Promotion.employee_id = Employee.id LEFT JOIN 

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

          (
            
            SELECT 

              BankAccount.employee_id,

              BankAccount.bank,

              BankAccount.account_name,

              BankAccount.account_number,

              BankAccount.branch

            FROM 

              bank_accounts  as BankAccount

            WHERE 

              BankAccount.visible = true

          ) as BankAccount on BankAccount.employee_id = Employee.id

        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = $employmentStatusId AND

          Promotion.visible = true AND

          Promotion.date >= '$periodFrom' AND

          Promotion.date <= '$periodTo'

        GROUP BY

          Employee.id

        ORDER BY  

          Employee.employeeNumber ASC ) as Employee"

      ));

      $total = array();

      $total['basic'] = 0;

      $total['gross'] = 0;

      $total['gross2'] = 0;

      $total['deduction'] = 0;

      $total['salary_differential'] = 0;

      $total['net'] = 0;

      $emp_temps = array();

      $tableDeduction = array('0.002' => 1, '0.004' => 2, '0.006' => 3, '0.008' => 4, '0.010' => 5, '0.012' => 6, '0.015' => 7, '0.017' => 8, '0.019' => 9, '0.021' => 10, '0.023' => 11, '0.025' => 12, '0.027' => 13, '0.029' => 14, '0.031' => 15, '0.033' => 16, '0.035' => 17, '0.037' => 18, '0.040' => 19, '0.042' => 20, '0.044' => 21, '0.046' => 22, '0.048' => 23, '0.050' => 24, '0.052' => 25, '0.054' => 26, '0.056' => 27, '0.058' => 28, '0.060' => 29, '0.062' => 30, '0.065' => 31, '0.067' => 32, '0.069' => 33, '0.071' => 34, '0.073' => 35, '0.075' => 36, '0.077' => 37, '0.079' => 38, '0.081' => 39, '0.083' => 41, '0.085' => 41, '0.087' => 42, '0.090' => 43, '0.092' => 44, '0.094' => 45, '0.096' => 46, '0.098' => 47, '0.100' => 48, '0.102' => 49, '0.104' => 50, '0.106' => 51, '0.108' => 52, '0.110' => 53, '0.112' => 54, '0.115' => 55, '0.117' => 56, '0.119' => 57, '0.121' => 58, '0.123' => 59, '0.125' => 60);

      if (!empty($employees)) {

        foreach ($employees as $key => $value) {

          $gsis = 0;

          $philhealth = 0;

          $tax = 0;

          if ($value['salary_differential'] > 0) {

            $salary_differential = $value['salary_differential'] / 22;

            $basic = $salary_differential * $value['date_diff'];

            $rate_per_month = $value['rate_per_month'];

            $old_rate_per_month = $value['old_rate_per_month'];

            $employees[$key]['selected'] = true;

            $employees[$key]['basic'] = $basic;

            $employees[$key]['rate_per_day_sd'] = $salary_differential;

            if ($value['gsis_yes']) {

              $gsis = $this->GovernmentService->get_range(floatval($basic));
            }

            if ($value['philhealth_yes']) {

              $philhealth = $this->Philhealth->get_range(floatval($basic));
            }

            $tax = $basic * 0.2;

            $employees[$key]['gsis'] = $gsis;

            $employees[$key]['philhealth'] = $philhealth;

            $deduction = floatval($gsis) + floatval($philhealth) + floatval($tax);

            $employees[$key]['deduction'] = $deduction;

            $netIncome = floatval($basic) - $deduction;

            $employees[$key]['net_income'] = $netIncome;

            $employees[$key]['tax'] = $tax;

            $employees[$key]['otherDeductionTotal'] = $tax;

            $total['basic'] += (float)($basic);

            $total['gross'] += (float)($rate_per_month);

            $total['gross2'] += (float)($old_rate_per_month);

            $total['deduction'] += (float)($deduction);

            $total['net'] += (float)($netIncome);

            $total['salary_differential'] += (float)($value['salary_differential']);

            $emp_temps[] = $employees[$key];
          } else {

            unset($employees[$key]);
          }
        }
      }

      $datas = array(

        'ok'          => true,

        'payroll'     => @$emp_temps,

        'total'       => @$total,

      );
    } else if ($code == 'employee-records') {

      $officeId = $this->request->query['officeId'] ?? null;
      $employmentStatusId = $this->request->query['employmentStatusId'] ?? null;


      if (isset($this->request->query['startDate'])) {

        $startDate = date('Y-m-d', strtotime($this->request->query['startDate']));
      }

      if (isset($this->request->query['endDate'])) {

        $endDate = date('Y-m-d', strtotime($this->request->query['endDate']));
      }

      $employees = Set::extract('{n}.Employee', $this->Employee->query(
        "SELECT * FROM(

        SELECT

          Employee.id as employee_id,

          Employee.employeeNumber,

          CONCAT(Employee.lastName, ', ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,

          Employee.designation,

          PlantillaPosition.name as position,

          IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261 / 8,2),0) as rate_per_hour

        FROM

          employees as Employee LEFT JOIN

          plantilla_positions  as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 OR Employee.employmentStatusId = 12  THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

        WHERE

          Employee.visible = true AND

          PlantillaPosition.visible = true AND

          Employee.dtr_inclusion = 'YES' AND

          Employee.employmentStatusId = $employmentStatusId

        GROUP BY

          Employee.id

        ORDER BY  

          full_name ASC ) as Employee"


      ));

      $holiday = Set::extract('{}.HolidayManagement', $this->HolidayManagement->find('all', array(

        'conditions' => array(

          'HolidayManagement.visible' => true

        ),

      )));

      if (!empty($employees)) {

        // Prevent null errors
        $holiday = is_array($holiday) ? $holiday : [];

        foreach ($employees as $key => $value) {

          $sub = [];

          $begin = new DateTime($startDate);
          $end   = new DateTime($endDate);

          $holidayDates = array_column($holiday, 'date');

          for ($i = clone $begin; $i <= $end; $i->modify('+1 day')) {

            $dateMD  = $i->format('m/d');
            $dateYMD = $i->format('Y-m-d');

            $holidayKey = array_search($dateMD, $holidayDates);

            $isWeekend = in_array(
              fdate($dateYMD, 'l'),
              ['Saturday', 'Sunday']
            );

            if ($holidayKey !== false) {

              $item = [
                'date'       => $dateYMD,
                'holiday_id' => $holiday[$holidayKey]['id']
              ];

              if (!$isWeekend) {
                $item['shift'] = 'NORMAL';
              }

              $sub[] = $item;
            } else {

              $item = [
                'date' => $dateYMD
              ];

              if (!$isWeekend) {
                $item['shift'] = 'NORMAL';
              }

              $sub[] = $item;
            }




            // if(arr$i->format("m/d"),$holiday){

            //   $sub[]['date']['']

            // }

          }

          $employees[$key]['DailyTimeRecordSub'] = $sub;

          $employees[$key]['selected'] = true;
        }
      }

      $datas = array(

        'ok' => true,

        'DailyTimeRecordEmployee' => is_null($employees) ? array() : $employees

      );
    } else if ($code == 'po-code') {

      $year = date('Y');

      $month = date('m');

      $ym = date('Y-m');

      $tmp = $this->PurchaseOrder->find('count', array(

        'conditions' => array(

          'YEAR(PurchaseOrder.created)' => $year

        )

      ));

      $datas = $ym . '-' . str_pad($tmp + 1, 4, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'canvass-data-po') {

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $con = "AND Canvass.po_id IS NULL OR Canvass.po_id = $id";
      } else {

        $con = "AND Canvass.po_id IS NULL";
      }

      $tmp = $this->Canvass->query("

        SELECT 

          Canvass.id,

          Canvass.canvass_no

        FROM

          canvasses as Canvass

        WHERE 

          Canvass.visible = true $con

        ORDER BY

          Canvass.canvass_no DESC

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['Canvass']['id'],

            'value'  => $data['Canvass']['canvass_no']

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'pr-fund-cluster') {

      $tmp = $this->FundCluster->find('all', array(

        'conditions' => array(

          'FundCluster.visible' => true

        ),

        'order' => array(

          'FundCluster.id' => 'DESC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['FundCluster']['id'],

            'value'  => strtoupper($data['FundCluster']['name']),

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'ics-code') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $ym = date('Y-m');

      $tmp = $this->InventoryCustodianSlip->find('count', array(

        'conditions' => array(

          'YEAR(InventoryCustodianSlip.created)' => $y

        )

      ));

      $datas = $ym . '-' . str_pad($tmp + 1, 4, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'par-code') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $ym = date('Y-m');

      $tmp = $this->PropertyAcknowledgementReceipt->find('count', array(

        'conditions' => array(

          'YEAR(PropertyAcknowledgementReceipt.created)' => $y

        )

      ));

      $datas = $ym . '-' . str_pad($tmp + 1, 4, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'ics-po') {

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $con = "AND ((PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL) OR PurchaseOrder.ics_id = $id)";
      } else {

        $con = "AND PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL";
      }

      $tmp = $this->PurchaseOrder->query("

        SELECT 

          PurchaseOrder.id,

          PurchaseOrder.po_no

        FROM 

          purchase_orders as PurchaseOrder 

        WHERE 

          PurchaseOrder.visible = true $con AND

          PurchaseOrder.approve = 4 AND

          PurchaseOrder.total_price <= 15000

        ORDER BY

          PurchaseOrder.po_no DESC

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PurchaseOrder']['id'],

            'value' => $data['PurchaseOrder']['po_no'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'property-po') {

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $con = "AND ((PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL) OR PurchaseOrder.par_id = $id)";
      } else {

        $con = "AND PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL";
      }

      $tmp = $this->PurchaseOrder->query("

        SELECT 

          PurchaseOrder.id,

          PurchaseOrder.po_no

        FROM 

          purchase_orders as PurchaseOrder 

        WHERE 

          PurchaseOrder.visible = true $con AND

          PurchaseOrder.approve = 4 AND

          PurchaseOrder.total_price > 15000

        ORDER BY

          PurchaseOrder.po_no DESC

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PurchaseOrder']['id'],

            'value' => $data['PurchaseOrder']['po_no'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'air-par') {

      $con = '';

      // if(isset($this->request->query['id'])){

      //   $id = $this->request->query['id'];

      //   $con = "AND ((PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL) OR PurchaseOrder.ics_id = $id)";

      // }else{

      //   $con = "AND PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL";

      // }

      $tmp = $this->PropertyAcknowledgementReceipt->query("

        SELECT 

          PropertyAcknowledgementReceipt.id,

          PropertyAcknowledgementReceipt.par_no,

          StockSub.pending

        FROM 

          property_acknowledgement_receipts as PropertyAcknowledgementReceipt LEFT JOIN

          (

            SELECT 

              count(*) as pending,

              StockSub.par_id

            FROM

              stock_subs as StockSub

            WHERE

              StockSub.visible = true AND

              StockSub.accepted = false

            GROUP BY

              StockSub.par_id

          ) as StockSub ON StockSub.par_id = PropertyAcknowledgementReceipt.id

        WHERE 

          PropertyAcknowledgementReceipt.visible = true $con AND

          PropertyAcknowledgementReceipt.approved_by_id IS NOT NULL AND

          StockSub.pending > 0

        GROUP BY

          PropertyAcknowledgementReceipt.id

        ORDER BY

          PropertyAcknowledgementReceipt.par_no DESC

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PropertyAcknowledgementReceipt']['id'],

            'value' => $data['PropertyAcknowledgementReceipt']['par_no'],

            'pending' => $data['StockSub']['pending'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'rr-mis') {

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $con = "AND AcceptanceAndInspectionReport.air_id IS NULL OR ReceivingReport.air_id = $id";
      } else {

        $con = "AND AcceptanceAndInspectionReport.air_id IS NULL";
      }

      $tmp = $this->AcceptanceAndInspectionReport->query("

        SELECT 

          AcceptanceAndInspectionReport.id,

          AcceptanceAndInspectionReport.air_no

        FROM 

          acceptance_and_inspection_reports as AcceptanceAndInspectionReport 

        WHERE 

          AcceptanceAndInspectionReport.visible = true $con AND

          AcceptanceAndInspectionReport.approve = 4

        ORDER BY

          AcceptanceAndInspectionReport.air_no DESC

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AcceptanceAndInspectionReport']['id'],

            'value' => $data['AcceptanceAndInspectionReport']['air_no'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'mif-code') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $ym = date('Y-m');

      $tmp = $this->RequisitionAndIssuanceSlip->find('count', array(

        'conditions' => array(

          'YEAR(RequisitionAndIssuanceSlip.created)' => $y

        )

      ));

      // $datas = 'MIF'.$year. str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $datas = $ym . '-' . str_pad($tmp + 1, 4, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'air-ics') {

      $con = '';

      // if(isset($this->request->query['id'])){

      //   $id = $this->request->query['id'];

      //   $con = "AND ((PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL) OR PurchaseOrder.ics_id = $id)";

      // }else{

      //   $con = "AND PurchaseOrder.par_id IS NULL AND PurchaseOrder.ics_id IS NULL";

      // }

      $tmp = $this->InventoryCustodianSlip->query("

        SELECT 

          InventoryCustodianSlip.id,

          InventoryCustodianSlip.ics_no,

          InventoryCustodianSlipSub.pending

        FROM 

          inventory_custodian_slips as InventoryCustodianSlip LEFT JOIN

          (

            SELECT 

              count(*) as pending,

              InventoryCustodianSlipSub.ics_id

            FROM

              inventory_custodian_slip_subs as InventoryCustodianSlipSub

            WHERE

              InventoryCustodianSlipSub.visible = true AND

              InventoryCustodianSlipSub.accepted = false

            GROUP BY

              InventoryCustodianSlipSub.ics_id

          ) as InventoryCustodianSlipSub ON InventoryCustodianSlipSub.ics_id = InventoryCustodianSlip.id

        WHERE 

          InventoryCustodianSlip.visible = true $con AND

          InventoryCustodianSlip.approved_by_id IS NOT NULL

        ORDER BY

          InventoryCustodianSlip.ics_no DESC

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['InventoryCustodianSlip']['id'],

            'value' => $data['InventoryCustodianSlip']['ics_no'],

            'pending' => $data['InventoryCustodianSlipSub']['pending'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'validate-dtr') {

      $month = $this->request->query['month'] ?? null;

      $period = $this->request->query['period'] ?? null;

      $selectPeriod = $this->request->query['selectPeriod'] ?? null;

      $officeId = $this->request->query['officeId'] ?? null;

      $employmentStatusId = $this->request->query['employmentStatusId'] ?? null;

      if (isset($this->request->query['dtr_id'])) {

        $dtr_id = $this->request->query['dtr_id'];

        $conn  = "AND DailyTimeRecord.selectPeriod = '$selectPeriod' AND DailyTimeRecord.employmentStatusId = $employmentStatusId AND  DailyTimeRecord.id <> $dtr_id";
      } else {

        $conn  = "AND DailyTimeRecord.selectPeriod = '$selectPeriod' AND DailyTimeRecord.employmentStatusId = $employmentStatusId";
      }

      $dtr = $this->DailyTimeRecord->query("

        SELECT 

          count(*) as total

        FROM

          daily_time_records as DailyTimeRecord

        WHERE

          DailyTimeRecord.visible = true $conn AND

          DailyTimeRecord.month = '$month'

      ");

      if ($dtr[0][0]['total'] > 0) {

        $datas = array(

          'ok' => false,

          'msg' => 'Daily Time Record already exsist.'

        );
      } else {

        $datas = array(

          'ok' => true
        );
      }
    } else if ($code == 'civil-statuses') {
      $tmp = $this->CivilStatus->find('all', array(

        'conditions' => array(
          'CivilStatus.visible' => true
        )
      ));


      if (!empty($tmp)) {
        foreach ($tmp as $data) {

          $datas[] = array(
            'id' => $data['CivilStatus']['id'],
            'value' => strtoupper($data['CivilStatus']['name']),

          );
        }
      }
    } elseif ($code == 'religions') {

      $religions = $this->Religion->find('all', array(

        'conditions' => array(
          'Religion.visible' => true,

        )

      ));


      if (!empty($religions)) {

        foreach ($religions as $key => $data) {

          $datas[] = array(

            'id'       => $data['Religion']['id'],

            'value'    => strtoupper($data['Religion']['name'])

          );
        }
      }
    } else if ($code == 'validate-payroll') {

      $month = @$this->request->query['month'];

      // $period = @$this->request->query['period'];


      $startDate = isset($this->request->query['startDate']) ? date('Y-m-d', strtotime($this->request->query['startDate'])) : null;

      $endDate = isset($this->request->query['endDate']) ? date('Y-m-d', strtotime($this->request->query['endDate'])) : null;

      $type_id = @$this->request->query['type_id'];

      if (isset($this->request->query['payroll_id'])) {

        $dtr_id = $this->request->query['payroll_id'];

        $conn  = "and PayrollRecord.type_id = $type_id AND  PayrollRecord.id <> $dtr_id";
      } else {

        $conn  = "and PayrollRecord.type_id = $type_id";
      }

      if (@$this->request->query['pay_type_value'] == 'PERA') {

        $conn  .= " and PayrollRecord.period = '$period'";
      }

      $dtr = $this->PayrollRecord->query("

        SELECT 

          count(*) as total

        FROM

          payroll_records as PayrollRecord

        WHERE

          PayrollRecord.visible = true $conn AND

          PayrollRecord.month = '$month' AND

          PayrollRecord.startDate = '$startDate' AND

          PayrollRecord.endDate = '$endDate' AND 

          PayrollRecord.type <> 'MONTHLY SALARY'

      ");

      if ($dtr[0][0]['total'] > 0) {

        $datas = array(

          'ok' => false,

          'msg' => 'Payroll already exsist.'

        );
      } else {

        $datas = array(

          'ok' => true
        );
      }
    } else if ($code == 'validate-leave') {

      $reason_id = @$this->request->query['reason_id'];

      $date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : null;

      if (isset($this->request->query['employee_id'])) {

        $employee_id = @$this->request->query['employee_id'];
      } else {

        $employee_id = $this->Session->read('Auth.User.employeeId');
      }

      $no_of_days = @$this->request->query['no_of_days'];

      $bool = false;

      if ($reason_id == 1 || $reason_id == 2) {

        $leave = $this->LeaveCredit->query("

          SELECT 

            IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) as balance

          FROM

            leave_credits as LeaveCredit LEFT JOIN 

            leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id 

          WHERE

            LeaveCredit.visible = true AND

            LeaveCreditComputation.visible = true AND

            LeaveCredit.employee_id = $employee_id AND

            LeaveCreditComputation.period <= '$date'

        ");

        if ($leave[0][0]['balance'] < $no_of_days) {

          $bool = true;
        }
      } else if ($reason_id == 3) {

        $leave = $this->LeaveCredit->query("

          SELECT 

            IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_wp),0) as balance

          FROM

            leave_credits as LeaveCredit LEFT JOIN 

            leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id 

          WHERE

            LeaveCredit.visible = true AND

            LeaveCreditComputation.visible = true AND

            LeaveCredit.employee_id = $employee_id

        ");

        if ($leave[0][0]['balance'] < $no_of_days) {

          $bool = true;
        }
      } else {

        $bool = false;
      }

      if ($bool) {

        $datas = array(

          'ok' => false,

          'msg' => 'Leave Credit is not enough.'

        );
      } else {

        $datas = array(

          'ok' => true

        );
      }
    } elseif ($code == 'loan-code') {

      $tmp = $this->Loan->query("

        SELECT 

          count(*) as total

        FROM 

          loans as Loan

      ");

      $datas = 'LN-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'vehicle-request-no') {

      $tmp = $this->VehicleRequest->query("

        SELECT 

          count(*) as total

        FROM 

          vehicle_requests as VehicleRequest

      ");

      $datas = 'VR-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'locator-slip-no') {

      $tmp = $this->LocatorSlip->query("

        SELECT 

          count(*) as total

        FROM 

          locator_slips as LocatorSlip

      ");

      $datas = 'LS-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'accomplishment-report-no') {

      $tmp = $this->AccomplishmentReport->query("

        SELECT 

          count(*) as total

        FROM 

          accomplishment_reports as AccomplishmentReport

      ");

      $datas = 'AR-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'atro-no') {

      $tmp = $this->AuthorityToRenderOvertime->query("

        SELECT 

          count(*) as total

        FROM 

          authority_to_render_overtimes as AuthorityToRenderOvertime

      ");

      $datas = 'AOT-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'cto-no') {

      $tmp = $this->CompensatoryTimeOff->query("

        SELECT 

          count(*) as total

        FROM 

          compensatory_time_offs as CompensatoryTimeOff

      ");

      $datas = 'CTO-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'loan-types') {

      $tmp = $this->LoanType->find('all', array(

        'conditions' => array(

          'LoanType.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['LoanType']['id'],

            'value' =>  $value['LoanType']['name']

          );
        }
      }
    } elseif ($code == 'accomplishment-reports-record') {

      $employee_id = @$this->request->query['employee_id'];

      $conditions = '';

      if (isset($this->request->query['cto_id'])) {

        $cto_id = $this->request->query['cto_id'];

        $conditions = "AND (AccomplishmentReport.cto_id IS NULL OR AccomplishmentReport.cto_id = $cto_id)";
      } else {

        $conditions = "AND AccomplishmentReport.cto_id IS NULL";
      }

      $tmp = $this->CompensatoryTimeOff->query("

        SELECT

          AccomplishmentReport.*

        FROM

          accomplishment_reports as AccomplishmentReport LEFT JOIN

          employees as Employee ON Employee.id = AccomplishmentReport.employee_id

        WHERE

          AccomplishmentReport.visible = true AND

          AccomplishmentReport.approve = 4 AND

          Employee.visible = true AND

          Employee.id = $employee_id $conditions

          

        GROUP BY

          AccomplishmentReport.id

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['AccomplishmentReport']['id'],

            'value' =>  $value['AccomplishmentReport']['control_no'] . ' (' . fdate($value['AccomplishmentReport']['period_from'], 'F d, Y') . ' - ' . fdate($value['AccomplishmentReport']['period_to'], 'F d, Y') . ')',

            'selected' => 0

          );
        }
      }
    } else if ($code == 'evaluation-code') {

      $tmp = $this->Evaluation->query("

        SELECT 

          count(*) as total

        FROM 

          evaluations as Evaluation

      ");

      $datas = 'EVAL-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'pr-code') {

      $tmp = $this->PurchaseRequest->query("

        SELECT 

          count(*) as total

        FROM 

          purchase_requests as PurchaseRequest

      ");

      $datas = 'PR-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'allowance-code') {

      $tmp = $this->Evaluation->query("

        SELECT 

          count(*) as total

        FROM 

          allowances as Allowance

      ");

      $datas = 'ALL-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'organizational-chart-code') {

      $tmp = $this->OrganizationalChart->query("

        SELECT 

          count(*) as total

        FROM 

          organizational_charts as OrganizationalChart

      ");

      $datas = 'ORG-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'functional-chart-code') {

      $tmp = $this->FunctionalChart->query("

        SELECT 

          count(*) as total

        FROM 

          functional_charts as FunctionalChart

      ");

      $datas = 'FC-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'position-chart-code') {

      $tmp = $this->PositionChart->query("

        SELECT 

          count(*) as total

        FROM 

          position_charts as PositionChart

      ");

      $datas = 'PC-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'jd-code') {

      $tmp = $this->JobDescription->query("

        SELECT 

          count(*) as total

        FROM 

          job_descriptions as JobDescription

      ");

      $datas = 'JD-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'pdpfp-code') {

      $tmp = $this->ProvincialDevelopment->query("

        SELECT 

          count(*) as total

        FROM 

          provincial_developments as ProvincialDevelopment

      ");

      $datas = 'PDPFP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'provider-code') {

      $tmp = $this->TrainingProvider->query("

        SELECT 

          count(*) as total

        FROM 

          training_providers as TrainingProvider

      ");

      $datas = 'TP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'resource-person-code') {

      $tmp = $this->Resource->query("

        SELECT 

          count(*) as total

        FROM 

          resources as Resource

      ");

      $datas = 'RP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'training-facility-code') {

      $tmp = $this->TrainingFacility->query("

        SELECT 

          count(*) as total

        FROM 

          training_facilities as TrainingFacility

      ");

      $datas = 'TF-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'training-title-code') {

      $tmp = $this->TrainingTitle->query("

        SELECT 

          count(*) as total

        FROM 

          training_titles as TrainingTitle

      ");

      $datas = 'TITLE-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'pdip-code') {

      $tmp = $this->InvestmentProgram->query("

        SELECT 

          count(*) as total

        FROM 

          investment_programs as InvestmentProgram

      ");

      $datas = 'PDIP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'ela-code') {

      $tmp = $this->ElAgenda->query("

        SELECT 

          count(*) as total

        FROM 

          el_agendas as ElAgenda

      ");

      $datas = 'ELA-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'aip-code') {

      $tmp = $this->AnnualInvestment->query("

        SELECT 

          count(*) as total

        FROM 

          annual_investments as AnnualInvestment

      ");

      $datas = 'AIP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'pcc-code') {

      $tmp = $this->Pcc->query("

        SELECT 

          count(*) as total

        FROM 

          pccs as Pcc

      ");

      $datas = 'PCC-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'per-code') {

      $tmp = $this->Per->query("

        SELECT 

          count(*) as total

        FROM 

          pers as Per

      ");

      $datas = 'PER-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'bsc-code') {

      $tmp = $this->BalanceScorecard->query("

        SELECT 

          count(*) as total

        FROM 

          balance_scorecards as BalanceScorecard

      ");

      $datas = 'BSC-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'wia-code') {

      $tmp = $this->WalkInApplicant->query("

        SELECT 

          count(*) as total

        FROM 

          walk_in_applicants as WalkInApplicant

      ");

      $datas = 'APP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'oja-code') {

      $tmp = $this->OnlineJobApplicant->query("

        SELECT 

          count(*) as total

        FROM 

          online_job_applicants as OnlineJobApplicant

      ");

      $datas = 'OL-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'approval-applicant-code') {

      $tmp = $this->ApprovalApplicant->query("

        SELECT 

          count(*) as total

        FROM 

          approval_applicants as ApprovalApplicant

      ");

      $datas = 'APP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'national-award-code') {

      $tmp = $this->NationalAward->query("

        SELECT 

          count(*) as total

        FROM 

          national_awards as NationalAward

      ");

      $datas = 'NW-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'agency-level-award-code') {

      $tmp = $this->NationalAward->query("

        SELECT 

          count(*) as total

        FROM 

          agency_level_awards as AgencyLevelAward

      ");

      $datas = 'ALA-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'incentive-code') {

      $tmp = $this->Incentive->query("

        SELECT 

          count(*) as total

        FROM 

          incentives as Incentive

      ");

      $datas = 'INC-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'lap-code') {

      $tmp = $this->Lap->query("

        SELECT 

          count(*) as total

        FROM 

          laps as Lap

      ");

      $datas = 'LAP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'posting-dar-code') {

      $tmp = $this->PostingDar->query("

        SELECT 

          count(*) as total

        FROM 

          posting_dars as PostingDar

      ");

      $datas = 'DAR-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'activity-code') {

      $tmp = $this->Activity->query("

        SELECT 

          count(*) as total

        FROM 

          calendar_activities as CalendarActivity

      ");

      $datas = 'ACTIVITY-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'learning-code') {

      $tmp = $this->Activity->query("

        SELECT 

          count(*) as total

        FROM 

          action_plans as ActionPlan

      ");

      $datas = 'LAP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'schedule-activities') {

      $tmp = $this->CalendarActivity->find('all', array(

        'conditions' => array(

          'CalendarActivity.visible' => true

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $url = '#/activities/view/';

          $color = '#337AB7';

          $datas[] = array(

            'title'    => $data['CalendarActivity']['title'],

            'start'    => $data['CalendarActivity']['date'],

            'url'      => $url . $data['CalendarActivity']['id'],

            'color'    => $color

          );
        }
      }

      $this->loadModel('Calendar');

      $year = date('Y');

      if (isset($this->request->query['start'])) {

        $tmpYear = date('Y', strtotime($this->request->query['start']));

        $year = $tmpYear;
      }

      $tmp = $this->HolidayManagement->query("

        SELECT

          HolidayManagement.*

        FROM

          holiday_managements as HolidayManagement 

        WHERE

          HolidayManagement.visible = true

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'        => $data['HolidayManagement']['id'],

            'start'     => date('Y-m-d', strtotime($year . '-' . fdate($data['HolidayManagement']['date'], 'm-d'))),

            'title'     => properCase($data['HolidayManagement']['name']),

            'details'   => 'N/A',

            'color'    =>  strchr($data['HolidayManagement']['type'], 'REGULAR HOLIDAY') ? '#2F4F4F' : '#000000',

            'even_type' => 'calendar'

          );
        }
      }
    } else if ($code == 'schedule-trainings') {

      $tmp = $this->CalendarActivity->query("

        SELECT

          TrainingRecomendation.*, 

          TrainingTitle.*, 

          TrainingFacility.*, 

          Resource.*, 

          TrainingProvider.*

        FROM

          training_recomendations as TrainingRecomendation LEFT JOIN

          training_providers as TrainingProvider ON TrainingRecomendation.TrainingProviderId = TrainingProvider.id LEFT JOIN

          training_titles as TrainingTitle ON TrainingRecomendation.TrainingTitleId = TrainingTitle.id LEFT JOIN

          training_facilities as TrainingFacility ON TrainingRecomendation.TrainingFacilityId = TrainingFacility.id LEFT JOIN

          resources as Resource ON TrainingRecomendation.ResourceId = Resource.id

        WHERE

          TrainingRecomendation.visible = true

        ORDER BY

          TrainingRecomendation.reference DESC

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $url = '#/training-recomendation/view/';

          $color = '#337AB7';

          $datas[] = array(

            'title'    => $data['TrainingTitle']['training_title'],

            'start'    => $data['TrainingRecomendation']['date'],

            'url'      => $url . $data['TrainingRecomendation']['id'],

            'color'    => $color

          );
        }
      }

      $this->loadModel('Calendar');

      $year = date('Y');

      if (isset($this->request->query['start'])) {

        $tmpYear = date('Y', strtotime($this->request->query['start']));

        $year = $tmpYear;
      }

      $tmp = $this->HolidayManagement->query("

        SELECT

          HolidayManagement.*

        FROM

          holiday_managements as HolidayManagement 

        WHERE

          HolidayManagement.visible = true

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'        => $data['HolidayManagement']['id'],

            'start'     => date('Y-m-d', strtotime($year . '-' . fdate($data['HolidayManagement']['date'], 'm-d'))),

            'title'     => properCase($data['HolidayManagement']['name']),

            'details'   => 'N/A',

            'color'    =>  strchr($data['HolidayManagement']['type'], 'REGULAR HOLIDAY') ? '#2F4F4F' : '#000000',

            'even_type' => 'calendar'

          );
        }
      }
    } else if ($code == 'schedule-trainings-self') {

      $datas = array();

      $year = date('Y');

      // if (isset($this->request->query['start'])) {

      //   $tmpYear = date('Y', strtotime($this->request->query['start']));

      //   $year = $tmpYear;

      // }

      $tmp = $this->HolidayManagement->query("

      SELECT

        HolidayManagement.*

      FROM

        holiday_managements as HolidayManagement 

      WHERE

        HolidayManagement.visible = true

    ");



      if (!empty($tmp)) {

        foreach ($tmp as $kz => $dataz) {

          $dataz['HolidayManagement']['date'] = fdate($dataz['HolidayManagement']['date'], 'm-d');

          $datas[] = array(

            'id'        => $dataz['HolidayManagement']['id'],

            'start'     =>  $year . '-' . $dataz['HolidayManagement']['date'],

            'title'     => properCase($dataz['HolidayManagement']['name']),

            'details'   => 'N/A',

            'color'    =>  $dataz['HolidayManagement']['type'] == 'REGULAR HOLIDAY' ? '#2F4F4F' : '#000000',

            // 'even_type' => 'calendar'

          );
        }
      }

      // $datas = array();

      // $employee_id = $this->Session->read('Auth.User.employeeId');

      // $today = date('Y-m-d');

      // $tmp = $this->CalendarActivity->query("

      //   SELECT

      //     AgencyLevelAward.*

      //   FROM

      //     agency_level_awards as AgencyLevelAward

      //   WHERE

      //     AgencyLevelAward.visible = true

      //   GROUP BY

      //     AgencyLevelAward.id

      //   ORDER BY

      //     AgencyLevelAward.code DESC

      // ");

      // if (!empty($tmp)) {

      //   foreach ($tmp as $k => $data) {

      //     $url = '#/self-calendar/view-agency-level-award/';

      //     if ($data['AgencyLevelAward']['date_to'] < $today) {

      //       $color = '#d9534f';
      //     } else {

      //       $color = '#5cb85c';
      //     }

      //     $end = date('Y-m-d', strtotime('+1 day', strtotime($data['AgencyLevelAward']['date_to'])));

      //     $datas[] = array(

      //       'title'     => $data['AgencyLevelAward']['type'] . "\n" . 'Opening : ' . fdate($data['AgencyLevelAward']['date_from'], 'F d, Y') . "\n" . 'Closing : ' . fdate($data['AgencyLevelAward']['date_to'], 'F d, Y'),

      //       'start'     => $data['AgencyLevelAward']['date_from'],

      //       'end'       => $end,

      //       'date_from' => $data['AgencyLevelAward']['date_from'],

      //       'date_to'   => $data['AgencyLevelAward']['date_to'],

      //       'url'       => $url . $data['AgencyLevelAward']['id'],

      //       'color'     => $color

      //     );
      //   }
      // }

      // $tmp = $this->CalendarActivity->query("

      //   SELECT

      //     NationalAward.*

      //   FROM

      //     national_awards as NationalAward

      //   WHERE

      //     NationalAward.visible = true

      //   GROUP BY

      //     NationalAward.id

      //   ORDER BY

      //     NationalAward.code DESC

      // ");

      // if (!empty($tmp)) {

      //   foreach ($tmp as $k => $data) {

      //     $url = '#/self-calendar/view-national-award/';

      //     if ($data['NationalAward']['date_to'] < $today) {

      //       $color = '#d9534f';
      //     } else {

      //       $color = '#f0ad4e';
      //     }

      //     $end = date('Y-m-d', strtotime('+1 day', strtotime($data['NationalAward']['date_to'])));

      //     $datas[] = array(

      //       'title'     => $data['NationalAward']['type'] . "\n" . 'Opening : ' . fdate($data['NationalAward']['date_from'], 'F d, Y') . "\n" . 'Closing : ' . fdate($data['NationalAward']['date_to'], 'F d, Y'),

      //       'start'     => $data['NationalAward']['date_from'],

      //       'end'       => $end,

      //       'date_from' => $data['NationalAward']['date_from'],

      //       'date_to'   => $data['NationalAward']['date_to'],

      //       'url'       => $url . $data['NationalAward']['id'],

      //       'color'     => $color

      //     );
      //   }
      // }

      // $tmp = $this->CalendarActivity->query("

      //   SELECT

      //     Incentive.*

      //   FROM

      //     incentives as Incentive

      //   WHERE

      //     Incentive.visible = true

      //   GROUP BY

      //     Incentive.id

      //   ORDER BY

      //     Incentive.code DESC

      // ");

      // if (!empty($tmp)) {

      //   foreach ($tmp as $k => $data) {

      //     $url = '#/self-calendar/view-incentives/';

      //     if ($data['Incentive']['date_to'] < $today) {

      //       $color = '#d9534f';
      //     } else {

      //       $color = '#5bc0de';
      //     }

      //     $end = date('Y-m-d', strtotime('+1 day', strtotime($data['Incentive']['date_to'])));

      //     $datas[] = array(

      //       'title'     => $data['Incentive']['type'] . "\n" . 'Opening : ' . fdate($data['Incentive']['date_from'], 'F d, Y') . "\n" . 'Closing : ' . fdate($data['Incentive']['date_to'], 'F d, Y'),

      //       'start'     => $data['Incentive']['date_from'],

      //       'end'       => $end,

      //       'date_from' => $data['Incentive']['date_from'],

      //       'date_to'   => $data['Incentive']['date_to'],

      //       'url'       => $url . $data['Incentive']['id'],

      //       'color'     => $color

      //     );
      //   }
      // }

      // $tmp = $this->CalendarActivity->query("

      //   SELECT

      //     TrainingRecommendation.*,

      //     TrainingTitle.training_title,

      //     TrainingTitle.date_from,

      //     TrainingTitle.date_to

      //   FROM

      //     training_recomendations as TrainingRecommendation LEFT JOIN

      //     training_titles as TrainingTitle ON TrainingRecommendation.TrainingTitleId = TrainingTitle.id

      //   WHERE

      //     TrainingTitle.visible = true AND

      //     TrainingRecommendation.visible = true

      //   GROUP BY

      //     TrainingRecommendation.id

      //   ORDER BY

      //     TrainingRecommendation.reference DESC

      // ");

      // if (!empty($tmp)) {

      //   foreach ($tmp as $k => $data) {

      //     $url = '#/self-calendar';

      //     if ($data['TrainingTitle']['date_to'] < $today) {

      //       $color = '#d9534f';
      //     } else {

      //       $color = '#337AB7';
      //     }

      //     $end = date('Y-m-d', strtotime('+1 day', strtotime($data['TrainingTitle']['date_to'])));

      //     $datas[] = array(

      //       'title'     => $data['TrainingTitle']['training_title'] . "\n" . 'Opening : ' . fdate($data['TrainingTitle']['date_from'], 'F d, Y') . "\n" . 'Closing : ' . fdate($data['TrainingTitle']['date_to'], 'F d, Y'),

      //       'start'     => $data['TrainingTitle']['date_from'],

      //       'end'       => $end,

      //       'date_from' => $data['TrainingTitle']['date_from'],

      //       'date_to'   => $data['TrainingTitle']['date_to'],

      //       'url'       => $url . $data['TrainingRecommendation']['id'],

      //       'color'     => $color

      //     );
      //   }
      // }

      // $this->loadModel('Calendar');

      // $year = date('Y');

      // if (isset($this->request->query['start'])) {

      //   $tmpYear = date('Y', strtotime($this->request->query['start']));

      //   $year = $tmpYear;
      // }

      // $tmp = $this->HolidayManagement->query("

      //   SELECT

      //     HolidayManagement.*

      //   FROM

      //     holiday_managements as HolidayManagement 

      //   WHERE

      //     HolidayManagement.visible = true

      // ");

      // if (!empty($tmp)) {

      //   foreach ($tmp as $key => $data) {

      //     $datas[] = array(

      //       'id'        => $data['HolidayManagement']['id'],

      //       'start'     => date('Y-m-d', strtotime($year . '-' . fdate($data['HolidayManagement']['date'], 'm-d'))),

      //       'title'     => properCase($data['HolidayManagement']['name']),

      //       'details'   => 'N/A',

      //       'color'    =>  strchr($data['HolidayManagement']['type'], 'REGULAR HOLIDAY') ? '#2F4F4F' : '#000000',

      //       'even_type' => 'calendar'

      //     );
      //   }
      // }
    } else if ($code == 'holidays') {

      $datas = array();

      $year = date('Y');

      if (isset($this->request->query['start'])) {

        $tmpYear = date('Y', strtotime($this->request->query['start']));

        $year = $tmpYear;
      }

      $tmp = $this->HolidayManagement->query("

      SELECT

        HolidayManagement.*

      FROM

        holiday_managements as HolidayManagement 

      WHERE

        HolidayManagement.visible = true

    ");



      if (!empty($tmp)) {

        foreach ($tmp as $kz => $dataz) {

          $dataz['HolidayManagement']['date'] = fdate($dataz['HolidayManagement']['date'], 'm-d');

          $datas[] = array(

            'id'        => $dataz['HolidayManagement']['id'],

            'start'     =>  $year . '-' . $dataz['HolidayManagement']['date'],

            'title'     => properCase($dataz['HolidayManagement']['name']),

            'details'   => 'N/A',

            'color'    =>  $dataz['HolidayManagement']['type'] == 'REGULAR HOLIDAY' ? '#2F4F4F' : '#000000',

            'even_type' => 'calendar'

          );
        }
      }
    } else if ($code == 'employee-dashboard') {

      $year = date('Y');

      if (isset($this->request->query['start'])) {

        $tmpYear = date('Y', strtotime($this->request->query['start']));

        $year = $tmpYear;
      }

      $datas = array();

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $tmp = $this->CalendarActivity->query("

        SELECT

          DailyTimeRecordSub.*

        FROM

          daily_time_record_subs as DailyTimeRecordSub LEFT JOIN 

          daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id LEFT JOIN 

          daily_time_records as DailyTimeRecord ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id

        WHERE

          DailyTimeRecordSub.visible = true AND 

          DailyTimeRecordEmployee.employee_id = $employee_id AND 

          DailyTimeRecordSub.shift = 'NORMAL' AND 

          DailyTimeRecordSub.tardiness IS NOT NULL

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          if ($data['DailyTimeRecordSub']['day'] != 'Saturday' && $data['DailyTimeRecordSub']['day'] != 'Sunday' && $data['DailyTimeRecordSub']['day'] != 'Friday') {

            $title = '';

            $color = '#ffffff';

            if ($data['DailyTimeRecordSub']['hours_worked'] == 0) {

              $title = 'Absent' . "\n" . fdate($data['DailyTimeRecordSub']['am_in'], 'h:i A - ') . fdate($data['DailyTimeRecordSub']['pm_out'], 'h:i A');

              $color = '#fc0000';
            } elseif ($data['DailyTimeRecordSub']['hours_worked'] > 0 && $data['DailyTimeRecordSub']['hours_worked'] < 8) {

              $out = !is_null($data['DailyTimeRecordSub']['pm_out']) ? fdate($data['DailyTimeRecordSub']['pm_out'], 'h:i A') : fdate($data['DailyTimeRecordSub']['am_out'], 'h:i A');

              $title = 'Undertime' . "\n" . fdate($data['DailyTimeRecordSub']['am_in'], 'h:i A - ') . $out;

              $color = '#FFA500';
            } elseif ($data['DailyTimeRecordSub']['hours_worked'] >= 8) {

              $title = 'Present' . "\n" . fdate($data['DailyTimeRecordSub']['am_in'], 'h:i A - ') . fdate($data['DailyTimeRecordSub']['pm_out'], 'h:i A');

              $color = '#04b50f';
            }

            if ($data['DailyTimeRecordSub']['holiday_id'] != null) {

              $holiday = $this->HolidayManagement->findById($data['DailyTimeRecordSub']['holiday_id']);

              if ($holiday['HolidayManagement']['type'] == 'REGULAR HOLIDAY') {

                $color = '#2F4F4F';
              } else {

                $color = '#000000';
              }

              $title = $holiday['HolidayManagement']['name'];
            }

            $date = $data['DailyTimeRecordSub']['date'];

            $vl = $this->LeaveApplication->query("

              SELECT 

                LeaveApplication.*

              FROM 

                leave_applications as LeaveApplication LEFT JOIN 

                leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_id = LeaveApplication.id 

              WHERE 

                LeaveApplication.visible = true AND 

                LeaveCreditComputation.visible = true AND 

                LeaveApplication.confirmed_by_id IS NOT NULL AND 

                LeaveApplication.reason_id = 1 AND 

                LeaveApplication.employee_id = $employee_id AND 

                LeaveApplication.date_from <= '$date' AND 

                LeaveApplication.date_to >= '$date'

            ");

            if (!empty($vl)) {

              $title = 'Vacation Leave';

              $color = '#00ccff';
            }

            $sl = $this->LeaveApplication->query("

              SELECT 

                LeaveApplication.*

              FROM 

                leave_applications as LeaveApplication LEFT JOIN 

                leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_id = LeaveApplication.id 

              WHERE 

                LeaveApplication.visible = true AND 

                LeaveCreditComputation.visible = true AND 

                LeaveApplication.confirmed_by_id IS NOT NULL AND 

                LeaveApplication.reason_id = 3 AND 

                LeaveApplication.employee_id = $employee_id AND 

                LeaveApplication.date_from <= '$date' AND 

                LeaveApplication.date_to >= '$date'

            ");

            if (!empty($sl)) {

              $title = 'Sick Leave';

              $color = '#e78cf5';
            }

            $datas[] = array(

              'title'     => properCase($title),

              'start'     => $data['DailyTimeRecordSub']['date'],

              'color'     => $color

            );
          }
        }
      }

      $this->loadModel('Calendar');

      $tmp = $this->HolidayManagement->query("

        SELECT

          HolidayManagement.*

        FROM

          holiday_managements as HolidayManagement 

        WHERE

          HolidayManagement.visible = true

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'        => $data['HolidayManagement']['id'],

            'start'     => date('Y-m-d', strtotime($year . '-' . fdate($data['HolidayManagement']['date'], 'm-d'))),

            'title'     => properCase($data['HolidayManagement']['name']),

            'details'   => 'N/A',

            'color'    =>  strchr($data['HolidayManagement']['type'], 'REGULAR HOLIDAY') ? '#2F4F4F' : '#000000',

            'even_type' => 'calendar'

          );
        }
      }
    } else if ($code == 'income-registry-code') {

      $tmp = $this->OtherIncomeRegistry->query("

        SELECT 

          count(*) as total

        FROM 

          other_income_registries as OtherIncomeRegistry

      ");

      $datas = 'OIR-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'payroll-code') {

      $tmp = $this->PayrollRecord->query("

        SELECT 

          count(*) as total

        FROM 

          payroll_records as Payroll

      ");

      $datas = 'PAYROLL-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'dtr-code') {

      $tmp = $this->DailyTimeRecord->find('count', array());

      $datas = "DTR-" . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'payroll-generation-code') {

      $tmp = $this->PayrollRequest->query("

        SELECT 

          count(*) as total

        FROM 

          payroll_requests as PayrollRequest

      ");

      $datas = 'PAYGEN-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'bonus-code') {

      $tmp = $this->Bonus->query("

        SELECT 

          count(*) as total

        FROM 

          bonuses as Bonus

      ");

      $datas = 'BNS-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'or-posting-code') {

      $tmp = $this->OrPosting->query("

        SELECT 

          count(*) as total

        FROM 

          or_postings as OrPosting

      ");

      $datas = 'ORP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'training-nomination') {

  $conditions = array();
  $conditions['TrainingNomination.visible'] = true;

  if (isset($this->request->query['id'])) {
    $id = $this->request->query['id'];
    $conditions['OR'] = array(
      'TrainingNomination.attendance_id' => NULL,
      'TrainingNomination.id' => $id
    );
  } else {
    $conditions['TrainingNomination.attendance_id'] = NULL;
  }

  $tmp = $this->TrainingNomination->find('all', array(
    'contain' => array(
      'Employee' => array(
        'conditions' => array(
          'Employee.visible' => true
        ),
      ),
      'TrainingRecomendation' => array(
        'TrainingTitle' => array(
          'conditions' => array(
            'TrainingTitle.visible' => true
          ),
        ),
        'Resource' => array(
          'conditions' => array(
            'Resource.visible' => true
          ),
        ),
        'TrainingRecomendationSubAdministrator' => array(
          'conditions' => array(
            'TrainingRecomendationSubAdministrator.visible' => true,
          )
        ),
        'TrainingRecomendationSubSecretariat' => array(
          'conditions' => array(
            'TrainingRecomendationSubSecretariat.visible' => true,
          )
        ),
        'conditions' => array(
          'TrainingRecomendation.visible' => true
        ),
      ),
      'PlantillaOffice' => array(
        'conditions' => array(
          'PlantillaOffice.visible' => true,
        )
      ),
      'TrainingNominationRequirement' => array(
        'conditions' => array(
          'TrainingNominationRequirement.visible' => true
        )
      ),
      'TrainingNominationSub' => array(
        'TrainingNominationSubImage' => array(
          'conditions' => array(
            'TrainingNominationSubImage.visible' => true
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
        'conditions' => array(
          'TrainingNominationSub.visible' => true,
          'TrainingNominationSub.status' => 1
        )
      ),
    ),
    'conditions' => $conditions
  ));

  $datas = array();

  if (!empty($tmp)) {
    foreach ($tmp as $key => $datax) {

      if (count($datax['TrainingNominationSub']) > 0) {

        if (!empty($datax['TrainingNominationSub'])) {
          foreach ($datax['TrainingNominationSub'] as $key => $value) {

            // Guard against Employee association being empty (soft-deleted / visible=false)
            $empNumber = isset($value['Employee']['employeeNumber']) ? $value['Employee']['employeeNumber'] : '';
            $fullName  = isset($value['Employee']['full_name']) ? $value['Employee']['full_name'] : '';
            $datax['TrainingNominationSub'][$key]['name'] = trim($empNumber . ' - ' . $fullName, ' -');

            $images = array();
            if (!empty($value['TrainingNominationSubImage'])) {
              foreach ($value['TrainingNominationSubImage'] as $keys => $image) {
                if (!is_null($image['images'])) {
                  $images[] = array(
                    'imageSrc' => $this->base . '/uploads/nominees/' . $value['id'] . '/' . @$image['images'],
                    'name' => @$image['images'],
                    'id' => @$image['id'],
                  );
                }
              }
            }
            $datax['TrainingNominationSub'][$key]['images'] = $images;
          }
        }

        $datax['TrainingRecomendation']['period'] = fdate($datax['TrainingRecomendation']['date_from'], 'F d - ') . '' . fdate($datax['TrainingRecomendation']['date_to'], 'd, Y');

        $datax['TrainingRecomendation']['training_sub_type'] = @$datax['TrainingRecomendation']['TrainingTitle']['training_sub_type'] == 'Others: (Please specify)'
          ? @$datax['TrainingRecomendation']['TrainingTitle']['training_sub_type_other']
          : @$datax['TrainingRecomendation']['TrainingTitle']['training_sub_type'];

        // Guard against TrainingTitle association being empty (soft-deleted / visible=false)
        $trainingTitle = isset($datax['TrainingRecomendation']['TrainingTitle']['training_title'])
          ? $datax['TrainingRecomendation']['TrainingTitle']['training_title']
          : '(No Title)';

        $datas[] = array(
          'id'     => $datax['TrainingNomination']['id'],
          'value'  => $datax['TrainingNomination']['reference'] . ' - ' . $trainingTitle . ' (' . $datax['PlantillaOffice']['name'] . ')',
          'main'   => $datax['TrainingNomination'],
          'subs'   => $datax['TrainingNominationSub'],
          'TrainingRecomendation' => $datax['TrainingRecomendation'],
          'TrainingNominationRequirement' => $datax['TrainingNominationRequirement']
        );
      }
    }
  }
} else if ($code == 'training-attendance-code') {

      $tmp = $this->TrainingAttendance->query("

        SELECT 

          count(*) as total

        FROM 

          training_attendances as TrainingAttendance

      ");

      $datas = 'TA-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'national-nomination-code') {

      $tmp = $this->NationalAwardNomination->query("

        SELECT 

          count(*) as total

        FROM 

          national_award_nominations as NationalAwardNomination

      ");

      $datas = 'NAN-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'agency-nomination-code') {

      $tmp = $this->AgencyLevelAwardNomination->query("

        SELECT 

          count(*) as total

        FROM 

          agency_level_award_nominations as AgencyLevelAwardNomination

      ");

      $datas = 'ALAN-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'incentive-nomination-code') {

      $tmp = $this->IncentiveNomination->query("

        SELECT 

          count(*) as total

        FROM 

          incentive_nominations as IncentiveNomination

      ");

      $datas = 'IN-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'national-award-proposals') {

      $tmp = $this->NationalAward->query("

        SELECT

          NationalAward.*

        FROM

          national_awards as NationalAward

        WHERE

          NationalAward.visible = true

        ORDER by

          NationalAward.code DESC  

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['NationalAward']['id'],

            'value' => strtoupper($value['NationalAward']['code'] . ' - ' . $value['NationalAward']['type'])

          );
        }
      }
    } else if ($code == 'incentive-proposals') {

      $tmp = $this->Incentive->query("

        SELECT

          Incentive.*

        FROM

          incentives as Incentive

        WHERE

          Incentive.visible = true

        ORDER by

          Incentive.code DESC  

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['Incentive']['id'],

            'value' => strtoupper($value['Incentive']['code'] . ' - ' . $value['Incentive']['type'])

          );
        }
      }
    } else if ($code == 'agency-level-award-proposals') {

      $tmp = $this->AgencyLevelAward->query("

        SELECT

          AgencyLevelAward.*

        FROM

          agency_level_awards as AgencyLevelAward

        WHERE

          AgencyLevelAward.visible = true

        ORDER by

          AgencyLevelAward.code DESC  

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['AgencyLevelAward']['id'],

            'value' => strtoupper($value['AgencyLevelAward']['code'] . ' - ' . $value['AgencyLevelAward']['type'])

          );
        }
      }
    } else if ($code == 'national-award-beneficiary-code') {

      $tmp = $this->NationalAwardBeneficiary->query("

        SELECT 

          count(*) as total

        FROM 

          national_award_beneficiaries as NationalAwardBeneficiary

      ");

      $datas = 'NAB-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'national-award-nomination') {

      $conditions = array();

      $conditions['NationalAwardNomination.visible'] = true;

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $conditions['OR'] = array(

          'NationalAwardNomination.beneficiary_id' => NULL,

          'NationalAwardNomination.id' => $id

        );
      } else {

        $conditions['NationalAwardNomination.beneficiary_id'] = NULL;
      }

      $tmp = $this->NationalAwardNomination->find('all', array(

        'contain' => array(

          'PlantillaOffice' => array(

            'conditions' => array(

              'PlantillaOffice.visible' => true

            ),

          ),

          'NationalAwardNominationRequirement' => array(

            'conditions' => array(

              'NationalAwardNominationRequirement.visible' => true

            ),

          ),

          'NationalAwardNominationReward' => array(

            'conditions' => array(

              'NationalAwardNominationReward.visible' => true

            ),

          ),

          'NationalAwardNominationSub' => array(

            'Employee' => array(

              'conditions' => array(

                'Employee.visible' => true

              ),

            ),

            'NationalAwardNominationSubImage' => array(

              'conditions' => array(

                'NationalAwardNominationSubImage.visible' => true

              ),

            ),

            'conditions' => array(

              'NationalAwardNominationSub.visible' => true,

              'NationalAwardNominationSub.status' => 1

            )

          ),

        ),

        'conditions' => $conditions

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $datax) {

          if (count($datax['NationalAwardNominationSub']) > 0) {

            if (!empty($datax['NationalAwardNominationSub'])) {

              foreach ($datax['NationalAwardNominationSub'] as $key => $value) {

                $datax['NationalAwardNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'] . ' - ' . $value['Employee']['full_name'];

                $images = array();

                if (!empty($value['NationalAwardNominationSubImage'])) {

                  foreach ($value['NationalAwardNominationSubImage'] as $keys => $image) {

                    if (!is_null($image['images'])) {

                      $images[] = array(

                        'imageSrc' => $this->base . '/uploads/nationalaward/' . $value['id'] . '/' . @$image['images'],

                        'name' => @$image['images'],

                        'id' => @$image['id'],

                      );
                    }
                  }
                }

                $datax['NationalAwardNominationSub'][$key]['images'] = $images;
              }
            }

            $datas[] = array(

              'id'      => $datax['NationalAwardNomination']['id'],

              'value'   => $datax['NationalAwardNomination']['reference'] . ' - ' . $datax['NationalAwardNomination']['type'] . ' (' . $datax['PlantillaOffice']['name'] . ')',

              'main'    => $datax['NationalAwardNomination'],

              'subs'    => $datax['NationalAwardNominationSub'],

              'requirements' => $datax['NationalAwardNominationRequirement'],

              'rewards' => $datax['NationalAwardNominationReward'],

            );
          }
        }
      }
    } else if ($code == 'agency-level-award-beneficiary-code') {

      $tmp = $this->AgencyLevelAwardBeneficiary->query("

        SELECT 

          count(*) as total

        FROM 

          agency_level_award_beneficiaries as AgencyLevelAwardBeneficiary

      ");

      $datas = 'AAB-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'agency-level-award-nomination') {

      $conditions = array();

      $conditions['AgencyLevelAwardNomination.visible'] = true;

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $conditions['OR'] = array(

          'AgencyLevelAwardNomination.beneficiary_id' => NULL,

          'AgencyLevelAwardNomination.id' => $id

        );
      } else {

        $conditions['AgencyLevelAwardNomination.beneficiary_id'] = NULL;
      }

      $tmp = $this->AgencyLevelAwardNomination->find('all', array(

        'contain' => array(

          'PlantillaOffice' => array(

            'conditions' => array(

              'PlantillaOffice.visible' => true

            ),

          ),

          'AgencyLevelAwardNominationRequirement' => array(

            'conditions' => array(

              'AgencyLevelAwardNominationRequirement.visible' => true

            ),

          ),

          'AgencyLevelAwardNominationReward' => array(

            'conditions' => array(

              'AgencyLevelAwardNominationReward.visible' => true

            ),

          ),

          'AgencyLevelAwardNominationSub' => array(

            'Employee' => array(

              'conditions' => array(

                'Employee.visible' => true

              ),

            ),

            'AgencyLevelAwardNominationSubImage' => array(

              'conditions' => array(

                'AgencyLevelAwardNominationSubImage.visible' => true

              ),

            ),

            'conditions' => array(

              'AgencyLevelAwardNominationSub.visible' => true,

              'AgencyLevelAwardNominationSub.status' => 1

            )

          ),

        ),

        'conditions' => $conditions

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $datax) {

          if (count($datax['AgencyLevelAwardNominationSub']) > 0) {

            if (!empty($datax['AgencyLevelAwardNominationSub'])) {

              foreach ($datax['AgencyLevelAwardNominationSub'] as $key => $value) {

                $datax['AgencyLevelAwardNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'] . ' - ' . $value['Employee']['full_name'];

                $images = array();

                if (!empty($value['AgencyLevelAwardNominationSubImage'])) {

                  foreach ($value['AgencyLevelAwardNominationSubImage'] as $keys => $image) {

                    if (!is_null($image['images'])) {

                      $images[] = array(

                        'imageSrc' => $this->base . '/uploads/agencylevelreward/' . $value['id'] . '/' . @$image['images'],

                        'name' => @$image['images'],

                        'id' => @$image['id'],

                      );
                    }
                  }
                }

                $datax['AgencyLevelAwardNominationSub'][$key]['images'] = $images;
              }
            }

            $datas[] = array(

              'id'     => $datax['AgencyLevelAwardNomination']['id'],

              'value'  => $datax['AgencyLevelAwardNomination']['reference'] . ' - ' . $datax['AgencyLevelAwardNomination']['type'] . ' (' . $datax['PlantillaOffice']['name'] . ')',

              'main'   => $datax['AgencyLevelAwardNomination'],

              'subs'   => $datax['AgencyLevelAwardNominationSub'],

              'requirements' => $datax['AgencyLevelAwardNominationRequirement'],

              'rewards' => $datax['AgencyLevelAwardNominationReward'],

            );
          }
        }
      }
    } else if ($code == 'incentive-beneficiary-code') {

      $tmp = $this->IncentiveBeneficiary->query("

        SELECT 

          count(*) as total

        FROM 

          incentive_beneficiaries as IncentiveBeneficiary

      ");

      $datas = 'IB-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'incentive-nomination') {

      $conditions = array();

      $conditions['IncentiveNomination.visible'] = true;

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $conditions['OR'] = array(

          'IncentiveNomination.beneficiary_id' => NULL,

          'IncentiveNomination.id' => $id

        );
      } else {

        $conditions['IncentiveNomination.beneficiary_id'] = NULL;
      }

      $tmp = $this->IncentiveNomination->find('all', array(

        'contain' => array(

          'PlantillaOffice' => array(

            'conditions' => array(

              'PlantillaOffice.visible' => true

            ),

          ),

          'IncentiveNominationRequirement' => array(

            'conditions' => array(

              'IncentiveNominationRequirement.visible' => true

            ),

          ),

          'IncentiveNominationReward' => array(

            'conditions' => array(

              'IncentiveNominationReward.visible' => true

            ),

          ),

          'IncentiveNominationSub' => array(

            'Employee' => array(

              'conditions' => array(

                'Employee.visible' => true

              ),

            ),

            'IncentiveNominationSubImage' => array(

              'conditions' => array(

                'IncentiveNominationSubImage.visible' => true

              ),

            ),

            'conditions' => array(

              'IncentiveNominationSub.visible' => true,

              'IncentiveNominationSub.status' => 1

            )

          ),

        ),

        'conditions' => $conditions

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $datax) {

          if (count($datax['IncentiveNominationSub']) > 0) {

            if (!empty($datax['IncentiveNominationSub'])) {

              foreach ($datax['IncentiveNominationSub'] as $key => $value) {

                $datax['IncentiveNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'] . ' - ' . $value['Employee']['full_name'];

                $images = array();

                if (!empty($value['IncentiveNominationSubImage'])) {

                  foreach ($value['IncentiveNominationSubImage'] as $keys => $image) {

                    if (!is_null($image['images'])) {

                      $images[] = array(

                        'imageSrc' => $this->base . '/uploads/incentive/' . $value['id'] . '/' . @$image['images'],

                        'name' => @$image['images'],

                        'id' => @$image['id'],

                      );
                    }
                  }
                }

                $datax['IncentiveNominationSub'][$key]['images'] = $images;
              }
            }

            $datas[] = array(

              'id'     => $datax['IncentiveNomination']['id'],

              'value'  => $datax['IncentiveNomination']['reference'] . ' - ' . $datax['IncentiveNomination']['type'] . ' (' . $datax['PlantillaOffice']['name'] . ')',

              'main'   => $datax['IncentiveNomination'],

              'subs'   => $datax['IncentiveNominationSub'],

              'requirements' => $datax['IncentiveNominationRequirement'],

              'rewards' => $datax['IncentiveNominationReward'],

            );
          }
        }
      }
    } else if ($code == 'idp-code') {

      $tmp = $this->IndividualPlan->find('count');

      $datas = "IDP-" . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'get-office') {

      $tmp = $this->PlantillaOffice->find('all', [
        'conditions' => [
          'PlantillaOffice.visible' => true
        ],
        'fields' => ['PlantillaOffice.id', 'PlantillaOffice.name']
      ]);

      $datas = [];

      foreach ($tmp as $data) {
        $datas[] = [
          'id'   => $data['PlantillaOffice']['id'],
          'name' => $data['PlantillaOffice']['name'],
        ];
      }


      $response = [
        'ok'   => true,
        'data' => $datas
      ];
    } else if ($code == 'ipcr-code') {

      $tmp = $this->Ipcr->find('count');

      $datas = "IPCR-" . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'opcr-code') {

      $tmp = $this->Opcr->find('count');

      $datas = "OPCR-" . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'ptwar-data') {

      $conditions = array();

      $conditions['PtwarKrasKpi.visible'] = true;

      $tmp = $this->PtwarKrasKpi->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'PtwarKrasKpi.id' => 'DESC'

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'     => $value['PtwarKrasKpi']['id'],

            'value'  =>  $value['PtwarKrasKpi']['reference'] . ' (' . fdate($value['PtwarKrasKpi']['date_from'], 'F d - ') . fdate($value['PtwarKrasKpi']['date_to'], 'd, Y') . ')'

          );
        }
      }
    } elseif ($code == 'job-perforamance-data') {

      $tmp = $this->Factor->find('all', array(

        'conditions' => array(

          'Factor.visible' => true

        ),

        'order' => array(

          'Factor.id' => 'ASC'

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'     => $value['Factor']['id'],

            'value'  =>  $value['Factor']['name'],

            'description'  =>  $value['Factor']['description'],

            'optional' => $value['Factor']['optional_factor'],

            // 'description2'  =>  $value['PtwarJobPerformance']['description2']

          );
        }
      }
    } else if ($code == 'build-opcr-code') {

      $year = date('Y');

      $ym = date('Y-m-');

      $tmp = $this->BuildOpcr->find('count', array(

        'conditions' => array(

          'YEAR(BuildOpcr.date)' => $year

        )

      ));

      $datas = $ym . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'odp-code') {

      $tmp = $this->IndividualPlan->query("

        SELECT 

          count(*) as total

        FROM 

          individual_plans as IndividualPlan

      ");

      $datas = 'IDP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'payroll-records') {

      if (isset($this->request->query['payroll_id'])) {

        $payroll_id = $this->request->query['payroll_id'];

        $conn = "AND (PayrollRecord.pay_gen_id IS NULL OR PayrollRecord.id = $payroll_id)";
      } else {

        $conn = "AND PayrollRecord.pay_gen_id IS NULL";
      }

      $this->loadModel('PayrollRecord');

      $datas = Set::extract('{n}.PayrollRecord', $this->PayrollRecord->query("SELECT * FROM (

        SELECT

          PayrollRecord.*,

          UPPER(CONCAT(PayrollRecord.code,' - ',DATE_FORMAT(PayrollRecord.startDate,'%M %e %Y'),' to ',DATE_FORMAT(PayrollRecord.endDate,'%M %e %Y'))) as value  

        FROM

          payroll_records as PayrollRecord

        WHERE

          PayrollRecord.visible = true $conn AND PayrollRecord.payroll_type ='SPECIAL PAYROLL'

        ORDER by

          PayrollRecord.code DESC  

        ) as PayrollRecord  

      "));
    } else if ($code == 'payroll-records-regular') {

      $conn = '';

      if (isset($this->request->query['payroll_id'])) {

        $payroll_id = $this->request->query['payroll_id'];

        $conn = "AND (PayrollRecord.pay_gen_id IS NULL OR PayrollRecord.id = $payroll_id)";
      } else {

        $conn = "AND PayrollRecord.pay_gen_id IS NULL";
      }

      $this->loadModel('PayrollRecord');

      $datas = Set::extract('{n}.PayrollRecord', $this->PayrollRecord->query("SELECT * FROM (

        SELECT

          PayrollRecord.*,

          UPPER(CONCAT(PayrollRecord.code,' - ',DATE_FORMAT(PayrollRecord.startDate,'%M %e %Y'),' to ',DATE_FORMAT(PayrollRecord.endDate,'%M %e %Y'),' (',PayrollRecord.pay_type,')')) as value

        FROM

          payroll_records as PayrollRecord

        WHERE

          PayrollRecord.visible = true $conn

        ORDER by

          PayrollRecord.code DESC  

        ) as PayrollRecord  

      "));
    } else if ($code == 'dtr-payroll-data') {

      $conn = '';

      // if(isset($this->request->query['dtr_id'])){

      //   $dtr_id = $this->request->query['dtr_id'];

      //   $conn = "AND (DailyTimeRecord.payroll_id IS NULL OR DailyTimeRecord.id = $dtr_id)";

      // }else{

      //   $conn = "AND DailyTimeRecord.payroll_id IS NULL";

      // }

      $this->loadModel('DailyTimeRecord');

      $datas = Set::extract('{n}.DailyTimeRecord', $this->DailyTimeRecord->query("SELECT * FROM (

        SELECT

          DailyTimeRecord.*,

          -- UPPER(CONCAT(DailyTimeRecord.code,' - ',DATE_FORMAT(DailyTimeRecord.startDate,'%M %e %Y'),' to ',DATE_FORMAT(DailyTimeRecord.endDate,'%M %e %Y'))) as value  

          UPPER(CONCAT(DailyTimeRecord.code,' - ',DATE_FORMAT(DailyTimeRecord.startDate,'%M %e %Y'),' to ',DATE_FORMAT(DailyTimeRecord.endDate,'%M %e %Y'),' (',EmploymentStatus.name,')')) as value 

        FROM

          daily_time_records as DailyTimeRecord LEFT JOIN

          ( 

            SELECT 

              EmploymentStatus.*

            FROM

              employment_statuses as EmploymentStatus

            WHERE

              EmploymentStatus.visible = true

          ) as EmploymentStatus ON EmploymentStatus.id = DailyTimeRecord.employmentStatusId

        WHERE

          DailyTimeRecord.visible = true $conn

        ORDER by

          DailyTimeRecord.code DESC  

        ) as DailyTimeRecord  

      "));
    } elseif ($code == 'bank-coas') {

      $datas = Set::extract('{n}.Account', $this->Account->query("SELECT * FROM(

        SELECT 
        
          Account.id,

          CONCAT(Account.code,' - ',Account.name) as value 

        FROM
         
          accounts as Account
        
        WHERE

          Account.visible = 1 and

          Account.header = 198

        ) as Account

      "));
    } else if ($code == 'training-recommendations') {

      $tmp = $this->TrainingRecomendation->query("

        SELECT

          TrainingRecomendation.*,

          TrainingTitle.* 

        FROM

          training_recomendations as TrainingRecomendation LEFT JOIN

          training_titles as TrainingTitle ON TrainingRecomendation.TrainingTitleId = TrainingTitle.id

        WHERE

          TrainingRecomendation.visible = true AND

          TrainingTitle.visible = true

        GROUP BY

          TrainingRecomendation.id

        ORDER by

          TrainingRecomendation.reference DESC  

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['TrainingRecomendation']['id'],

            'value' => strtoupper($value['TrainingRecomendation']['reference'] . ' - ' . $value['TrainingTitle']['training_title'])

          );
        }
      }
    } else if ($code == 'approval-applicant-walk') {

      $tmp = $this->WalkInApplicant->query("

        SELECT

          WalkInApplicant.*,

          CONCAT(WalkInApplicant.last_name, ', ', WalkInApplicant.first_name,'', IFNULL(CONCAT(' ',WalkInApplicant.middle_name), '')) as full_name

        FROM

          walk_in_applicants as WalkInApplicant

        WHERE

          WalkInApplicant.visible = true

        ORDER by

          WalkInApplicant.reference DESC  

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['WalkInApplicant']['id'],

            'value' => strtoupper($value['WalkInApplicant']['reference'] . ' - ' . $value[0]['full_name'])

          );
        }
      }
    } else if ($code == 'approval-applicant-online') {

      $tmp = $this->OnlineJobApplicant->query("

        SELECT

          OnlineJobApplicant.*,

          CONCAT(OnlineJobApplicant.last_name, ', ', OnlineJobApplicant.first_name,'', IFNULL(CONCAT(' ',OnlineJobApplicant.middle_name), '')) as full_name

        FROM

          online_job_applicants as OnlineJobApplicant

        WHERE

          OnlineJobApplicant.visible = true

        ORDER by

          OnlineJobApplicant.reference DESC  

      ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['OnlineJobApplicant']['id'],

            'value' => strtoupper($value['OnlineJobApplicant']['reference'] . ' - ' . $value[0]['full_name'])

          );
        }
      }
    } else if ($code == 'payroll-requests') {

      if (isset($this->request->query['payroll_request_id'])) {

        $payroll_request_id = $this->request->query['payroll_request_id'];

        $conn = "AND (PayrollRequest.or_id IS NULL OR PayrollRequest.id = $payroll_request_id)";
      } else {

        $conn = "AND PayrollRequest.or_id IS NULL";
      }

      $this->loadModel('PayrollRequest');

      $datas = Set::extract('{n}.PayrollRequest', $this->PayrollRecord->query("SELECT * FROM (

        SELECT

          PayrollRequest.*,

          PayrollRequest.code as value

        FROM

          payroll_requests as PayrollRequest

        WHERE

          PayrollRequest.visible = true $conn AND

          PayrollRequest.approved_by_id IS NOT NULL

        ORDER by

          PayrollRequest.code DESC  

        ) as PayrollRequest  

      "));
    } else if ($code == 'get-payroll') {

      $this->loadModel('PayrollRecordSub');

      $sub =  $this->PayrollRecordSub->get_sub($this->request->query['record_id']);

      if (!is_null($sub['PayrollRecordSub'])) {

        $sum = array_sum(Set::extract('PayrollRecordSub.{n}.net_income', $sub));
      }

      $datas = array('queries' => $this->request->query, 'amount' => round(@$sum, 2));
    } else if ($code == 'ot-codes') {

      $tmp = $this->OvertimeRequest->find('count', array(

        'order' => array(

          'OvertimeRequest.date_filed' => 'ASC',

        )

      ));

      $datas = 'OT-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'status') {

      $tmp = $this->EmploymentStatus->find('all', array(

        'conditions' => array(

          'EmploymentStatus.visible' => true

        ),

        'order' => array(

          'EmploymentStatus.id' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['EmploymentStatus']['id'],

            'value' => $data['EmploymentStatus']['name'],

          );
        }
      }
    } else if ($code == 'employee-plantilla-salary') {

      $employee_id = $this->request->query['employee_id'];

      $tmp = $this->PlantillaPersonnel->find('first', array(

        'conditions' => array(

          'PlantillaPersonnel.employee_id' => $employee_id,

          'PlantillaPersonnel.visible' => true,

          'PlantillaPersonnel.appointment_status' => 'REGULAR'

        )

      ));

      if (!empty($tmp)) {

        $schedule = $this->PlantillaSalarySchedule->find('first', array(

          'conditions' => array(

            'PlantillaSalarySchedule.visible' => true,

            'PlantillaSalarySchedule.id' => $tmp['PlantillaPersonnel']['salary_grade_id'],

          ),

        ));

        $salary = 0;

        if (!empty($schedule)) {

          if ($tmp['PlantillaPersonnel']['step'] == '1') {

            $salary = $schedule['PlantillaSalarySchedule']['level1'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '2') {

            $salary = $schedule['PlantillaSalarySchedule']['level2'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '3') {

            $salary = $schedule['PlantillaSalarySchedule']['level3'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '4') {

            $salary = $schedule['PlantillaSalarySchedule']['level4'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '5') {

            $salary = $schedule['PlantillaSalarySchedule']['level5'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '6') {

            $salary = $schedule['PlantillaSalarySchedule']['level6'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '7') {

            $salary = $schedule['PlantillaSalarySchedule']['level7'];
          } else if ($tmp['PlantillaPersonnel']['step'] == '8') {

            $salary = $schedule['PlantillaSalarySchedule']['level8'];
          }
        }
      }

      $datas = array(

        'salary_grade_id' => @$tmp['PlantillaPersonnel']['salary_grade_id'],

        'salary_grade'   => @$tmp['PlantillaPersonnel']['salary_grade'],

        'step'           => @$tmp['PlantillaPersonnel']['step'],

        'authorized'     => @$tmp['PlantillaPersonnel']['authorized'],

        'actual'         => @$tmp['PlantillaPersonnel']['actual'],

        'monthly_salary' => @$salary,

      );
    } else if ($code == 'cse-data') {

      $conditions = array();

      $tmp = $this->Cse->find('all', array(

        'conditions' => array(

          'Cse.visible' => true

        ),

        'order' => array(

          'Cse.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Cse']['id'],

            'value' => $data['Cse']['name'],

          );
        }
      }
    } else if ($code == 'employee-casual-salary') {

      $employee_id = $this->request->query['employee_id'];

      $tmp = $this->PlantillaPersonnel->find('first', array(

        'conditions' => array(

          'PlantillaPersonnel.employee_id' => $employee_id,

          'PlantillaPersonnel.visible' => true,

          'PlantillaPersonnel.appointment_status' => 'CASUAL'

        )

      ));

      // debug($tmp);

      $datas = array(

        'salary_grade'   => @$tmp['PlantillaPersonnel']['salary_grade'],

        'monthly_salary' => @$tmp['PlantillaPersonnel']['daily_wage'],

      );
    } else if ($code == 'positions') {


      $dept_id = isset($this->request->query['dept_id']) ? $this->request->query['dept_id'] : '';



      $tmp = $this->PlantillaPosition->find('all', array(

        'conditions' => array(
              'PlantillaPosition.office_id' => $dept_id,
              'PlantillaPosition.visible' => true
        ),

        'order' => array(

          'PlantillaPosition.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {


        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PlantillaPosition']['id'],

            'value' => $data['PlantillaPosition']['name'],

          );
        }
      }
    } else if ($code == 'plantilla-positions') {

      $conditions = array();

      $conditions['PlantillaPosition.visible'] = true;

      $tmp = $this->PlantillaPosition->find('all', array(

        'contain' => array(

          'PlantillaItem' => array(

            'conditions' => array(

              'PlantillaItem.visible' => true

            ),

          ),

        ),

        'conditions' => $conditions,

        'order' => array(

          'PlantillaPosition.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PlantillaPosition']['id'],

            'item_number_id' => $data['PlantillaItem']['id'],

            'value' => $data['PlantillaPosition']['name'] . ' - (' . $data['PlantillaItem']['item_num'] . ')',

            'step' => $data['PlantillaPosition']['step']

          );
        }
      }
    } else if ($code == 'plantilla-positions-jd') {

      $conditions = array();

      $conditions['PlantillaPosition.visible'] = true;

      $tmp = $this->PlantillaPosition->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'PlantillaPosition.id' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PlantillaPosition']['id'],

            'value' => $data['PlantillaPosition']['name'],

          );
        }
      }
    } else if ($code == '') {

      $conditions = array();

      $conditions['PlantillaPosition.visible'] = true;

      $tmp = $this->PlantillaPosition->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'PlantillaPosition.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['PlantillaPosition']['id'],

            'value' => $data['PlantillaPosition']['name'],

          );
        }
      }
    } else if ($code == 'vacant-position') {

      $conditions = array();

      $conditions['PublicationVacantPosition.visible'] = true;

      $tmp = $this->PublicationVacantPosition->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'PublicationVacantPosition.id' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $tmp2 = $this->PlantillaPosition->find('first', array(

            'conditions' => array(

              'PlantillaPosition.visible' => true,

              'PlantillaPosition.id' => $data['PublicationVacantPosition']['PlantillaPositionId']

            ),

            'order' => array(

              'PlantillaPosition.name' => 'ASC',

            )

          ));

          $datas[] = array(

            'id'    => $data['PublicationVacantPosition']['id'],

            'value' => @$tmp2['PlantillaPosition']['name'],

          );
        }
      }
    } else if ($code == 'type-of-leaves') {

      $conditions = array();

      $conditions['TypeOfLeave.visible'] = true;

      $tmp = $this->TypeOfLeave->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'TypeOfLeave.id' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['TypeOfLeave']['id'],

            'value' => strtoupper($data['TypeOfLeave']['name']),

          );
        }
      }
    } else if ($code == 'type-of-leaves-lc') {

      $conditions = array();



      $conditions['TypeOfLeave.visible'] = true;

      $tmp = $this->TypeOfLeave->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'TypeOfLeave.id' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['TypeOfLeave']['id'],

            'value' => strtoupper($data['TypeOfLeave']['name']),

          );
        }
      }
    } else if ($code == 'all-rater') {

      $conditions = array();

      $conditions['RaterBuildUp.visible'] = true;

      $tmp = $this->RaterBuildUp->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'RaterBuildUp.rater' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['RaterBuildUp']['id'],

            'value' => strtoupper($data['RaterBuildUp']['rater']),

          );
        }
      }
    } else if ($code == 'all-rater') {

      $conditions = array();

      $conditions['RaterBuildUp.visible'] = true;

      $tmp = $this->RaterBuildUp->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'RaterBuildUp.rater' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['RaterBuildUp']['id'],

            'value' => strtoupper($data['RaterBuildUp']['rater']),

          );
        }
      }
    } else if ($code == 'position-profiling-data') {

      $id = @$this->request->query['id'];

      $tmp = $this->PositionProfiling->query("

        SELECT 

          PositionProfiling.*,

          PositionProfilingSub.*,

          CompetenciesMaintenance.*

        FROM

          position_profilings as PositionProfiling LEFT JOIN

          position_profiling_subs as PositionProfilingSub ON PositionProfiling.id = PositionProfilingSub.position_profiling_id LEFT JOIN

          competencies_maintenances as CompetenciesMaintenance ON CompetenciesMaintenance.id = PositionProfilingSub.competency_id

        WHERE 

          PositionProfiling.visible = true AND

          PositionProfilingSub.visible = true AND

          CompetenciesMaintenance.visible = true AND

          PositionProfiling.position_id = $id

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $competency_id = $data['CompetenciesMaintenance']['id'];

          if ($data['PositionProfilingSub']['level'] == 1) {

            $level = 'BASIC';

            $behaviour = Set::extract('{}.CompetenciesMaintenanceBehaviour', $this->CompetenciesMaintenanceBehaviour->query("

              SELECT

                CompetenciesMaintenanceBehaviour.basic as behaviour

              FROM

                 competencies_maintenance_behaviours as CompetenciesMaintenanceBehaviour

              WHERE

                CompetenciesMaintenanceBehaviour.visible = true AND

                CompetenciesMaintenanceBehaviour.basic IS NOT NULL AND

                CompetenciesMaintenanceBehaviour.basic <> '' AND

                CompetenciesMaintenanceBehaviour.competencies_maintenance_id = $competency_id

            "));
          } else if ($data['PositionProfilingSub']['level'] == 2) {

            $level = 'INTERMEDIATE';

            $behaviour = Set::extract('{}.CompetenciesMaintenanceBehaviour', $this->CompetenciesMaintenanceBehaviour->query("

              SELECT

                CompetenciesMaintenanceBehaviour.intermediate as behaviour

              FROM

                 competencies_maintenance_behaviours as CompetenciesMaintenanceBehaviour

              WHERE

                CompetenciesMaintenanceBehaviour.visible = true AND

                CompetenciesMaintenanceBehaviour.intermediate IS NOT NULL AND

                CompetenciesMaintenanceBehaviour.intermediate <> '' AND

                CompetenciesMaintenanceBehaviour.competencies_maintenance_id = $competency_id

            "));
          } else if ($data['PositionProfilingSub']['level'] == 3) {

            $level = 'ADVANCED';

            $behaviour = Set::extract('{}.CompetenciesMaintenanceBehaviour', $this->CompetenciesMaintenanceBehaviour->query("

              SELECT

                CompetenciesMaintenanceBehaviour.advanced as behaviour

              FROM

                 competencies_maintenance_behaviours as CompetenciesMaintenanceBehaviour

              WHERE

                CompetenciesMaintenanceBehaviour.visible = true AND

                CompetenciesMaintenanceBehaviour.advanced IS NOT NULL AND

                CompetenciesMaintenanceBehaviour.advanced <> '' AND

                CompetenciesMaintenanceBehaviour.competencies_maintenance_id = $competency_id

            "));
          } else {

            $level = 'SUPERIOR';

            $behaviour = Set::extract('{}.CompetenciesMaintenanceBehaviour', $this->CompetenciesMaintenanceBehaviour->query("

              SELECT

                CompetenciesMaintenanceBehaviour.superior as behaviour

              FROM

                 competencies_maintenance_behaviours as CompetenciesMaintenanceBehaviour

              WHERE

                CompetenciesMaintenanceBehaviour.visible = true AND

                CompetenciesMaintenanceBehaviour.superior IS NOT NULL AND

                CompetenciesMaintenanceBehaviour.superior <> '' AND

                CompetenciesMaintenanceBehaviour.competencies_maintenance_id = $competency_id

            "));
          }

          $datas[] = array(

            'id'        => $data['PositionProfiling']['id'],

            'competency' => strtoupper($data['CompetenciesMaintenance']['competency']),

            'definition' => strtoupper($data['CompetenciesMaintenance']['definition']),

            'level'      => $level,

            'EvaluationSubBehaviour' => $behaviour


          );
        }
      }
    } else if ($code == 'competencies') {

      $conditions = array();

      $conditions['CompetenciesMaintenance.visible'] = true;

      $tmp = $this->CompetenciesMaintenance->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'CompetenciesMaintenance.id' => 'DESC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CompetenciesMaintenance']['id'],

            'competency' => strtoupper($data['CompetenciesMaintenance']['competency']),

          );
        }
      }
    } else if ($code == 'types') {

      $tmp = $this->EmployeeType->find('all', array(

        'conditions' => array(

          'EmployeeType.visible' => true

        ),

        'order' => array(

          'EmployeeType.name' => 'ASC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['EmployeeType']['id'],

            'value' => $data['EmployeeType']['name'],

          );
        }
      }
    } else if ($code == 'leaves') {

      $id = $this->request->query['id'];

      $conditions = array();

      $conditions['Leave.visible'] = true;

      $conditions['Leave.employeeId'] = $id;

      $tmp = $this->Leave->find('all', array(

        'conditions' => $conditions,

      ));

      foreach ($tmp as $k => $data) {

        $datas[] = array(

          'id'    => $data['Leave']['id'],

          'value' => $data['Leave']['approved'],

          'start' => $data['Leave']['date'],

          'end'   => $data['Leave']['endDate'],

          'type'  => $data['Leave']['leave_type'],

        );
      }
    } else if ($code == 'emp-codes') {

      $tmp = $this->Employee->find('count', array(

        'order' => array(

          'Employee.code' => 'ASC',

        )

      ));

      $datas = 'EMP-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'employees') {


      $tmp = $this->Employee->query("

        SELECT 

          Employee.*,

          Department.*,

          CONCAT(Employee.lastName,', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

        FROM

          employees as Employee LEFT JOIN

          departments as Department ON Employee.departmentId = Department.id 

        WHERE

          Employee.visible = true

        ORDER BY

          full_name

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $emps => $value) {

          $datas[] = array(

            'id'            => $value['Employee']['id'],

            'value'         => strtoupper($value[0]['full_name']),

            'department'    => $value['Department']['name'],

            'department_id' => $value['Department']['id']

          );
        }
      }
    } else if ($code == 'training-employees') {

      $tmp = $this->Employee->query("

        SELECT 

          Employee.*,

          CONCAT(Employee.lastName,', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

        FROM

          employees as Employee LEFT JOIN

          plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id

        WHERE

          Employee.visible = true AND

          PlantillaOffice.visible = true

        ORDER BY

          full_name

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $emps => $value) {

          $datas[] = array(

            'id'            => $value['Employee']['id'],

            'name'          => strtoupper($value[0]['full_name']),

            'value'         => $value['Employee']['employeeNumber'] . ' - ' . strtoupper($value[0]['full_name']),

            'employeeNumber' => $value['Employee']['employeeNumber'],

            'selected'      => 0

          );
        }
      }
    } else if ($code == 'plantillas_employee') {

      $start = '';

      $end = '';

      $conditions = array();

      if (isset($this->request->query['start'])) {

        $start = $this->request->query['start'];

        $conditions['start_date'] = $start;
      }

      if (isset($this->request->query['end'])) {

        $end = $this->request->query['end'];

        $conditions['end_date'] = $end;
      }

      $tmp = $this->DailyTimeRecord->find('all', array(

        'contain'   => array(

          'Employee'  => array('id', 'full_name', 'employeeNumber'),

          'DailyTimeRecordSub' => array(

            'conditions' => array(

              'DailyTimeRecordSub.visible' => true

            ),

            'order' => array(

              'DailyTimeRecordSub.date' => 'ASC',

            )

          ),

        ),

        'conditions' => $conditions,

        'order' => array(

          'DailyTimeRecord.date' => 'DESC',

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'        => $value['Employee']['id'],

            'value'     => strtoupper($value['Employee']['full_name']),

            'dtrSub'    => $value['DailyTimeRecordSub'],

          );
        }
      }
    } else if ($code == 'employees-seminar') {

      // default conditions

      $seminar_id = $this->request->query['seminar_id'];

      $conditions = array();

      $conditions['Employee.visible'] = true;

      $conditions['Employee.employmentStatusId'] = 1;

      if (!empty($existing)) {

        $conditions['Employee.id !='] = $existing;
      }

      $tmp = $this->Employee->query("

        SELECT 

          Employee.*,

          Department.*,

          EmployeePosition.*,

          -- CONCAT(Employee.lastName, IFNULL(CONCAT(' ',Employee.middleName), ''), Employee.firstName,'', ) as full_name

          CONCAT(Employee.lastName, '  ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

        FROM

          employees as Employee LEFT JOIN

          departments as Department ON Employee.departmentId = Department.id  LEFT JOIN

          employee_positions as EmployeePosition ON Employee.employeePositionId = EmployeePosition.id

        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = 1

        ORDER BY

          full_name

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $emps => $value) {

          $sample = $this->EmployeeSeminar->find('count', array(

            'conditions'    => array(

              'EmployeeSeminar.visible'   => true,

              'EmployeeSeminar.employeeId' => $value['Employee']['id'],

              'EmployeeSeminar.seminarId'        => $seminar_id

            )

          ));

          if ($sample == 0) {

            $datas[] = array(

              'id'            => $value['Employee']['id'],

              'value'         => strtoupper($value[0]['full_name']),

              'department'    => $value['Department']['name'],

              'department_id' => $value['Department']['id'],

              'position'      => $value['EmployeePosition']['name'],

            );
          }
        }
      }
    } else if ($code == 'employees-training') {

      // default conditions

      $training_id = $this->request->query['training_id'];

      $conditions = array();

      $conditions['Employee.visible'] = true;

      $conditions['Employee.employmentStatusId'] = 1;

      if (!empty($existing)) {

        $conditions['Employee.id !='] = $existing;
      }

      $tmp = $this->Employee->query("

        SELECT 

          Employee.*,

          Department.*,

          EmployeePosition.*,

          -- CONCAT(Employee.lastName, IFNULL(CONCAT(' ',Employee.middleName), ''), Employee.firstName,'', ) as full_name

          CONCAT(Employee.lastName, '  ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

        FROM

          employees as Employee LEFT JOIN

          departments as Department ON Employee.departmentId = Department.id  LEFT JOIN

          employee_positions as EmployeePosition ON Employee.employeePositionId = EmployeePosition.id

        WHERE

          Employee.visible = true AND

          Employee.employmentStatusId = 1

        ORDER BY

          full_name

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $emps => $value) {

          $sample = $this->EmployeeTraining->find('count', array(

            'conditions'    => array(

              'EmployeeTraining.visible'   => true,

              'EmployeeTraining.employeeId' => $value['Employee']['id'],

              'EmployeeTraining.trainingId'        => $training_id

            )

          ));

          if ($sample == 0) {

            $datas[] = array(

              'id'            => $value['Employee']['id'],

              'value'         => strtoupper($value[0]['full_name']),

              'department'    => $value['Department']['name'],

              'department_id' => $value['Department']['id'],

              'position'      => $value['EmployeePosition']['name'],

            );
          }
        }
      }
    } else if ($code == 'labor-personnel') {

      $tmp = $this->Labor->query("

        SELECT 

          Labor.*,

          CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

        FROM

          labors as Labor

        WHERE

          Labor.visible = true

        ORDER BY

          full_name

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'    => $data['Labor']['id'],

            'value' => strtoupper($data[0]['full_name']),

          );
        }
      }
    } else if ($code == 'reward') {



      $tmp = $this->Reward->find('count', array(

        'conditions' => array(

          'Reward.visible' => true

        )

      ));

      // $tmp+=1;

      $datas = "CA" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      // $datas = $tmp;

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'appointment') {



      $tmp = $this->Appointment->find('count', array(

        'conditions' => array(

          'Appointment.visible' => true

        )

      ));

      // $tmp+=1;

      $datas = "AP" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      // $datas = $tmp;

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'category') {

      $tmp = $this->Category->find('all', array(

        'conditions' => array(

          'Category.visible' => true

        ),

        'order' => array(

          'Category.name' => 'ASC'

        )



      ));

      foreach ($tmp as $k => $data) {

        $datas[] = array(

          'id'     => $data['Category']['id'],

          'value'  => properCase($data['Category']['name']),

        );
      }

      // var_dump($datas);

    } elseif ($code == 'ca-code') {

      $tmp = $this->EmployeeCompetencyAssessment->find('count');

      $datas = "CA" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'ref') {

      $tmp = $this->LearningDevelopment->find('count', array(

        'conditions' => array(

          'LearningDevelopment.visible' => true

        )

      ));

      $datas = "LD-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'category-descirptions') {

      $tmp = $this->Category->find('all', array(

        'contain' => array(

          'CategoryDescription' => array(

            'conditions' => array(

              'CategoryDescription.visible' => true

            ),

            'order' => array(

              'CategoryDescription.id' => 'ASC'

            ),

          ),

        ),

        'conditions' => array(

          'Category.visible' => true

        ),

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id' => $value['Category']['id'],

            'category_name' => strtoupper($value['Category']['name']),

            'EmployeeCompetencyAssessmentDescription' => $value['CategoryDescription']

          );
        }
      }
    } elseif ($code == 'p_management') {

      $tmp = $this->PerformanceManagement->find('count', array(

        'conditions' => array(

          'PerformanceManagement.visible' => true

        )

      ));

      $datas = "PM-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'pm_employees') {

      $tmp = $this->Employee->find('all', array(

        'conditions' => array(

          'Employee.visible' => true

        ),

        'order' => array(

          'Employee.firstName' => 'ASC'

        )



      ));

      foreach ($tmp as $k => $data) {

        $datas[] = array(

          'id'     => $data['Employee']['id'],

          'value'  => properCase($data['Employee']['firstName'] . " " . $data['Employee']['middleName'] . " " . $data['Employee']['lastName']),

        );
      }
    } elseif ($code == 'plantilla-code') {

      $tmp = $this->Plantillas->find('count', array(

        'conditions' => array(

          'Plantillas.visible' => true

        )

      ));

      $datas = "PL" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'training_recomendation') {

      $tmp = $this->TrainingRecomendation->find('count', array(

        'conditions' => array(

          'TrainingRecomendation.visible' => true

        )

      ));

      $datas = "TR-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'employees') {

      $tmp = $this->Employee->find('all', array(

        'conditions' => array(

          'Employee.visible' => true,

        )

      ));

      foreach ($tmp as $k => $data) {

        $datas[] = array(

          'id'    => $data['Employee']['id'],

          'value'  => properCase($data['Employee']['firstName'] . " " . $data['Employee']['middleName'] . " " . $data['Employee']['lastName']),

        );
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'training_provider') {

      $tmp = $this->TrainingProvider->find('all', array(

        'conditions' => array(

          'TrainingProvider.visible' => true,

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['TrainingProvider']['id'],

            'training_provider_name' => $data['TrainingProvider']['name'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'trainingTitle') {

      $tmp = $this->TrainingTitle->find('all', array(

        'conditions' => array(

          'TrainingTitle.visible' => true,

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['TrainingTitle']['id'],

            'value' => $data['TrainingTitle']['code'] . ' - ' . strtoupper($data['TrainingTitle']['training_title']),

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'list-employees') {

      $tmp = $this->Employee->find('all', array(

        'conditions' => array(

          'Employee.visible' => true

        ),

        'order' => array(

          'Employee.full_name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Employee']['id'],

            'admin_name' => $data['Employee']['full_name'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'list-employees-secretariat') {

      $tmp = $this->Employee->find('all', array(

        'conditions' => array(

          'Employee.visible' => true

        ),

        'order' => array(

          'Employee.full_name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Employee']['id'],

            'secretary_name' => $data['Employee']['full_name'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'list-employees-attendance') {

      $tmp = $this->Employee->find('all', array(

        'conditions' => array(

          'Employee.visible' => true

        ),

        'order' => array(

          'Employee.full_name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Employee']['id'],

            'name'  => $data['Employee']['full_name'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'deduction') {

      $tmp = $this->Deduction->find('all', array(

        'conditions' => array(

          'Deduction.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['Deduction']['id'],

            'value' =>  strtoupper($value['Deduction']['name'])

          );
        }
      }
    } elseif ($code == 'allowances') {

      $tmp = $this->TypeOfAllowance->find('all', array(

        'conditions' => array(

          'TypeOfAllowance.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['TypeOfAllowance']['id'],

            'value' =>  $value['TypeOfAllowance']['name']

          );
        }
      }
    } elseif ($code == 'pay-types') {

      $tmp = $this->PayType->query("SELECT * FROM (

        SELECT

          PayType.*,

          (CASE WHEN PayType.name = 'ALLOWANCE' THEN TypeOfAllowance.name ELSE  (CASE WHEN PayType.name = 'BONUS' THEN TypeOfBonus.name ELSE TypeOfIncentive.name END) END) as type

        FROM

          pay_types as PayType LEFT JOIN 

          (

            SELECT

              TypeOfAllowance.*

            FROM

              type_of_allowances as TypeOfAllowance

            WHERE 

              TypeOfAllowance.visible = true

          ) as TypeOfAllowance ON TypeOfAllowance.id = PayType.type_id LEFT JOIN 

          (

            SELECT

              TypeOfIncentive.*

            FROM

              type_of_incentives as TypeOfIncentive

            WHERE 

              TypeOfIncentive.visible = true

          ) as TypeOfIncentive ON TypeOfIncentive.id = PayType.type_id LEFT JOIN 

          (

            SELECT

              TypeOfBonus.*

            FROM

              type_of_bonuses as TypeOfBonus

            WHERE 

              TypeOfBonus.visible = true

          ) as TypeOfBonus ON TypeOfBonus.id = PayType.type_id 

        WHERE

          PayType.visible = true

        ORDER BY 

          PayType.id ASC

      ) as PayType ");

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          if (isset($value['PayType']['type_id'])) {

            $name = $value['PayType']['name'] . ' - ' . strtoupper(@$value['PayType']['type']);
          } else {

            $name = $value['PayType']['name'];
          }

          $datas[] = array(

            'id'    => intval($value['PayType']['id']),

            'value' => $name,

            'drop'  => $value['PayType']['name'],

            'type_id'  => @$value['PayType']['type_id'],

            'type'  => @$value['PayType']['type']

          );
        }
      }
    } elseif ($code == 'award') {

      $tmp = $this->TypeOfNationalAward->find('all', array(

        'conditions' => array(

          'TypeOfNationalAward.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['TypeOfNationalAward']['id'],

            'value' =>  $value['TypeOfNationalAward']['name']

          );
        }
      }
    } elseif ($code == 'agency') {

      $tmp = $this->TypeOfAgencyAward->find('all', array(

        'conditions' => array(

          'TypeOfAgencyAward.visible' => true

        ),

        'order' => array(

          'TypeOfAgencyAward.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['TypeOfAgencyAward']['id'],

            'value'  => strtoupper($data['TypeOfAgencyAward']['name']),

          );
        }
      }
    } elseif ($code == 'incentive') {

      $tmp = $this->TypeOfIncentive->find('all', array(

        'conditions' => array(

          'TypeOfIncentive.visible' => true

        ),

        'order' => array(

          'TypeOfIncentive.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['TypeOfIncentive']['id'],

            'value'  => strtoupper($data['TypeOfIncentive']['name']),

          );
        }
      }
    } elseif ($code == 'resource') {

      $tmp = $this->Resource->find('all', array(

        'conditions' => array(

          'Resource.visible' => true,

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Resource']['id'],

            'value' => $data['Resource']['code'] . ' - ' . $data['Resource']['resource_person_name'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'training_facility') {

      $tmp = $this->TrainingFacility->find('all', array(

        'conditions' => array(

          'TrainingFacility.visible' => true,

        )

      ));

      foreach ($tmp as $k => $data) {

        $datas[] = array(

          'id'    => $data['TrainingFacility']['id'],

          'value' => $data['TrainingFacility']['training_facility'],

        );
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'post_title') {

      $tmp = $this->PlantillaPosition->find('all', array(

        'conditions' => array(

          'PlantillaPosition.visible' => true

        ),

        'order' => array(

          'PlantillaPosition.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaPosition']['id'],

            'value'  => $data['PlantillaPosition']['name'],

          );
        }
      }
    } elseif ($code == 'plantilla-position') {

      $tmp = $this->PlantillaPosition->find('all', array(

        'conditions' => array(

          'PlantillaPosition.visible' => true


        ),

        'order' => array(

          'PlantillaPosition.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaPosition']['id'],

            'value'  => $data['PlantillaPosition']['name'],

          );
        }
      }
    } elseif ($code == 'plantilla-office') {

      $tmp = $this->PlantillaOffice->find('all', array(

        'conditions' => array(

          'PlantillaOffice.visible' => true

        ),

        'order' => array(

          'PlantillaOffice.name' => 'ASC'

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaOffice']['id'],

            'value'  => strtoupper($data['PlantillaOffice']['name']),

          );
        }
      }
    } elseif ($code == 'item_number') {

      $tmp = $this->PlantillaItem->query("

        SELECT

          PlantillaItem.*

        FROM

          plantilla_items as PlantillaItem

        WHERE

          PlantillaItem.visible = true 

        ORDER BY

          PlantillaItem.orderBy ASC  

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaItem']['id'],

            'value'  => $data['PlantillaItem']['item_num'],

          );
        }
      }
    } elseif ($code == 'grade') {

      $tmp = $this->PlantillaSalarySchedule->find('all', array(

        'conditions' => array(

          'PlantillaSalarySchedule.visible' => true,

          'YEAR(PlantillaSalarySchedule.schedule)' => $year

        ),

        'order' => array(

          'PlantillaSalarySchedule.id' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaSalarySchedule']['id'],

            'value'  => properCase($data['PlantillaSalarySchedule']['step']),

            'level1'     => $data['PlantillaSalarySchedule']['level1'],

            'level2'     => $data['PlantillaSalarySchedule']['level2'],

            'level3'     => $data['PlantillaSalarySchedule']['level3'],

            'level4'     => $data['PlantillaSalarySchedule']['level4'],

            'level5'     => $data['PlantillaSalarySchedule']['level5'],

            'level6'     => $data['PlantillaSalarySchedule']['level6'],

            'level7'     => $data['PlantillaSalarySchedule']['level7'],

          );
        }
      }
    } elseif ($code == 'salary_grade') {

      $tmp = $this->PlantillaSalarySchedule->find('all', array(

        'conditions' => array(

          'PlantillaSalarySchedule.visible' => true,

          'PlantillaSalarySchedule.category_id' => 2,

          'YEAR(PlantillaSalarySchedule.schedule)' => $year

        ),

        'order' => array(

          'PlantillaSalarySchedule.id' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        // 👉 Sort by numeric step
        usort($tmp, function ($a, $b) {
          return (int)$a['PlantillaSalarySchedule']['step'] - (int)$b['PlantillaSalarySchedule']['step'];
        });

        foreach ($tmp as $k => $data) {


          $datas[] = array(
            'id'     => $data['PlantillaSalarySchedule']['id'],
            'value'  => properCase($data['PlantillaSalarySchedule']['step']),
            'level1' => $data['PlantillaSalarySchedule']['level1'],
            'level2' => $data['PlantillaSalarySchedule']['level2'],
            'level3' => $data['PlantillaSalarySchedule']['level3'],
            'level4' => $data['PlantillaSalarySchedule']['level4'],
            'level5' => $data['PlantillaSalarySchedule']['level5'],
            'level6' => $data['PlantillaSalarySchedule']['level6'],
            'level7' => $data['PlantillaSalarySchedule']['level7'],
            'level8' => $data['PlantillaSalarySchedule']['level8'],
          );
        }
      }
    } elseif ($code == 'plantilla_division') {

      $tmp = $this->PlantillaDivision->find('all', array(

        'conditions' => array(

          'PlantillaDivision.visible' => true

        ),

        'order' => array(

          'PlantillaDivision.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaDivision']['id'],

            'value'  => properCase($data['PlantillaDivision']['name']),

          );
        }
      }
    } elseif ($code == 'plantilla_office') {

      $tmp = $this->PlantillaOffice->find('all', array(

        'conditions' => array(

          'PlantillaOffice.visible' => true

        ),

        'order' => array(

          'PlantillaOffice.name' => 'ASC'

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaOffice']['id'],

            'value'  => properCase($data['PlantillaOffice']['name']),

          );
        }
      }
    } elseif ($code == 'plantilla_section') {

      $tmp = $this->PlantillaSection->find('all', array(

        'conditions' => array(

          'PlantillaSection.visible' => true

        ),

        'order' => array(

          'PlantillaSection.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaSection']['id'],

            'value'  => properCase($data['PlantillaSection']['name']),

          );
        }
      }

      // item

    } elseif ($code == 'plantilla_services') {

      $tmp = $this->PlantillaService->find('all', array(

        'conditions' => array(

          'PlantillaService.visible' => true

        ),

        'order' => array(

          'PlantillaService.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaService']['id'],

            'value'  => properCase($data['PlantillaService']['name']),

          );
        }
      }

      // item

    } elseif ($code == 'plantilla_units') {

      $tmp = $this->PlantillaUnit->find('all', array(

        'conditions' => array(

          'PlantillaUnit.visible' => true

        ),

        'order' => array(

          'PlantillaUnit.name' => 'ASC'

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['PlantillaUnit']['id'],

            'value'  => properCase($data['PlantillaUnit']['name']),

          );
        }
      }

      // item

    } elseif ($code == 'users-info') {

      $id = AuthComponent::user('id');

      $tmp = $this->User->findById($id);

      $datas = array(

        'id'    => $tmp['User']['id'],

        'value' => $tmp['User']['first_name'] . ' ' . $tmp['User']['middle_name'] . ' ' . $tmp['User']['last_name'],

      );
    } else if ($code == 'in-out') {

      $today = date('Y-m-d');

      $employee_id = $this->Session->read('Auth.User.employeeId');

      //CHECK IF EMPLOYEE IS ASSIGNED TO SYSTEM TIME IN & OUT

      $employee_assignment_count = $this->EmployeeAssignment->query("

          SELECT 

            COUNT(*) as count

          FROM 

            employee_assignments as EmployeeAssignment 

          WHERE 

            EmployeeAssignment.visible = true AND 

            EmployeeAssignment.employee_id = $employee_id AND 

            '$today' >= EmployeeAssignment.start_date AND 

            '$today' <= EmployeeAssignment.end_date


            ");

      // debug($employee_assignment_count);

      //END

      $tmpData = $this->DailyTimeRecord->query("

        SELECT

          DailyTimeRecordSub.*,

          DailyTimeRecordEmployee.*

        FROM

          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

        WHERE

          DailyTimeRecordEmployee.visible = true AND

          DailyTimeRecordSub.visible = true AND

          DailyTimeRecordSub.date = '$today' AND

          DailyTimeRecordEmployee.employee_id = $employee_id

      ");

      // debug($tmpData);

      if (!empty($tmpData)) {

        $data = $tmpData[0];

        $datas = array(

          'id'     => @$data['DailyTimeRecordSub']['id'],

          'am_in'  => fdate(@$data['DailyTimeRecordSub']['am_in'], 'h:i a'),

          'am_out' => fdate(@$data['DailyTimeRecordSub']['am_out'], 'h:i a'),

          'pm_in'  => fdate(@$data['DailyTimeRecordSub']['pm_in'], 'h:i a'),

          'pm_out' => fdate(@$data['DailyTimeRecordSub']['pm_out'], 'h:i a'),

          'employee_id'     => @$data['DailyTimeRecordEmployee']['employee_id'],

          'employee_number' => @$data['DailyTimeRecordEmployee']['employeeNumber'],

          'employee_name'   => @$data['DailyTimeRecordEmployee']['full_name'],

          'position'        => @$data['DailyTimeRecordEmployee']['position'],

          'disable_button'  => @$employee_assignment_count[0][0]['count'] == 0 ? true : false

        );
      }
    } else if ($code == 'get-year-calendar') {

      $header = array();

      $year = $this->request->query['year'];

      $header = array('Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon');

      for ($m = 1; $m <= 12; $m++) {

        $date = array();

        $month = $year . '-' . $m;

        for ($day = 1; $day <= fdate($month, 't'); $day++) {

          $month = $year . '-' . $m . '-' . $day;

          for ($d = 1; $d <= count($header); $d++) {

            if (fdate($month, 'D') == $header[$d - 1]) {

              $color = 'color : black;';

              if (fdate($month, 'D') == 'Sun') {

                $color = 'color : red;';
              }

              $date[] = array(

                'date' => $day,

                'color' => $color

              );

              break;
            } else {

              if ($day == 1) {

                $date[] = array(

                  'date' => ''

                );
              }
            }
          }
        }

        if (count($date) < count($header)) {

          $diff = count($header) - count($date);

          for ($c = 0; $c < $diff; $c++) {

            $date[] = array(

              'date' => ''

            );
          }
        }


        $datas[] = array(

          'month' => fdate($month, 'F'),

          'date' => $date,

        );
      }
    } else if ($code == 'plantillas') {

      $tmp = $this->Plantillas->find('count', array(

        'conditions' => array(

          'Plantillas.visible' => true

        )

      ));

      $datas = "PL" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'leaveapplication') {

      $tmp = $this->LeaveApplication->find('count');

      $datas = "LA-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'employment-certificate-code') {

      $tmp = $this->EmploymentCertificate->find('count');

      $datas = "COE-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'employment-clearance-code') {

      $tmp = $this->EmploymentClearance->find('count');

      $datas = "CL-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'opcr-ipcr-code') {

      $tmp = $this->OpcrIpcrRequest->find('count');

      $datas = "O-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'employment-lawop-code') {

      $tmp = $this->LawopRequest->find('count');

      $datas = "L-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'loyalty-request-code') {

      $tmp = $this->LoyaltyRequest->find('count');

      $datas = "LR-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'employee-assignemnt-code') {

      $tmp = $this->EmployeeAssignment->find('count');

      $datas = "EA-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'item-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 1,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'OS' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'equip-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 2,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'OE' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'v-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 5,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'VE' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'fix-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 3,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'FF' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'marketing-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 4,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'MA' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'benefit-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 6,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'EB' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'irs-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Purchase->find('count', array(

        'conditions' => array(

          'Purchase.type' => 7,

          'YEAR(Purchase.created)' => $y

        ),

      ));

      $datas = 'IRS' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'check-item-id') {

      $id = $this->request->query['id'];

      $tmp = $this->PurchaseRequestSub->find('count', array(

        'conditions' => array(

          'PurchaseRequestSub.visible'  =>  1,

          'PurchaseRequestSub.item_id'  =>  $id,

        )

      ));

      $datas = $tmp;
    } elseif ($code == 'pr-items') {

      $type = $this->request->query['type'];

      $tmp = $this->Purchase->find('all', array(

        'conditions' => array(

          'Purchase.visible' => true,

          'Purchase.type' => $type

        )

      ));

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'        => $data['Purchase']['id'],

            'item_no'   => $data['Purchase']['item_no'],

            'item_name' => $data['Purchase']['item_name'],

          );
        }
      }
    } elseif ($code == 'canvass-codes') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Canvass->find('count', array(

        'conditions' => array(

          'YEAR(Canvass.created)' => $y

        )

      ));

      $datas = 'CAN' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
    } elseif ($code == 'pr-no-canvass') {

      $conditions = '';

      // if(isset($this->request->query['canvass_id'])){

      //   $canvass_id = $this->request->query['canvass_id'];

      //   $conditions = "AND (PurchaseRequest.canvass_id IS NULL OR PurchaseRequest.canvass_id = $canvass_id)";

      // }else{

      //   $conditions = "AND PurchaseRequest.canvass_id IS NULL";

      // }

      $tmp = $this->PurchaseRequest->query("

        SELECT 

          PurchaseRequest.id,

          PurchaseRequest.pr_no

        FROM

          purchase_requests as PurchaseRequest 

        WHERE 

          PurchaseRequest.visible = true AND
        
          PurchaseRequest.approve = 4 $conditions
        
        ORDER BY
        
          PurchaseRequest.id DESC

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'       => $data['PurchaseRequest']['id'],

            'value'    => $data['PurchaseRequest']['pr_no']

          );
        }
      }
    } else if ($code == 'suppliers-data') {

      $tmp = $this->Supplier->query("

        SELECT 

          Supplier.id,

          Supplier.supplier_name

        FROM

          suppliers as Supplier

        WHERE

          Supplier.visible = true 

      ");

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'id'       => $data['Supplier']['id'],

            'value'    => $data['Supplier']['supplier_name'],

          );
        }
      }

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'supplier-code') {

      $year = date('y');

      $month = date('m');

      $y = date('Y');

      $tmp = $this->Supplier->find('count', array(

        'conditions' => array(

          'YEAR(Supplier.created)' => $y

        ),

      ));

      $datas = 'SUP' . $year . '' . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'get-employee-id') {

      $employeeId = $this->Session->read('Auth.User.employeeId');

      $datas = $this->LeaveCredit->find('first', array(

        'conditions' => array(

          'LeaveCredit.visible' => true,

          'LeaveCredit.employee_id' => $employeeId

        ),

      ));

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'official-travel-code') {

      $tmp = $this->OfficialTravelRequest->find('count');

      $datas = "TOA-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'casual-ref') {

      $tmp = $this->Casual->find('count', array(

        'order' => array(

          'Casual.id' => 'ASC',

        )

      ));

      $datas = 'CS-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'cos-ref') {

      $tmp = $this->ContractService->find('count');

      $datas = 'COS-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'rp-ref') {

      $tmp = $this->RemittanceRepayment->find('count', array(

        'order' => array(

          'RemittanceRepayment.id' => 'ASC',

        )

      ));

      $datas = 'RP-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'deduction-ref') {

      $tmp = $this->PersonalDeduction->find('count', array(

        'order' => array(

          'PersonalDeduction.id' => 'ASC',

        )

      ));

      $datas = 'PD-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'pa-ref') {

      $tmp = $this->PascoApplication->find('count', array(

        'order' => array(

          'PascoApplication.id' => 'ASC',

        )

      ));

      $datas = 'PA-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'ipr-ref') {

      $tmp = $this->IdPrintRequest->find('count', array(

        'order' => array(

          'IdPrintRequest.id' => 'ASC',

        )

      ));

      $datas = 'IPR-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'pp-ref') {

      $tmp = $this->PlantillaPersonnel->find('count', array(

        'order' => array(

          'PlantillaPersonnel.id' => 'ASC',

        )

      ));

      $datas = 'PP-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'leaveStation-ref') {

      $tmp = $this->LeaveStation->find('count', array(

        'order' => array(

          'LeaveStation.id' => 'ASC',

        )

      ));

      $datas = 'LS-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } elseif ($code == 'items') {

      $tmp = $this->PlantillaItem->find('all', array(

        'contain' => array(

          'PlantillaPosition' => array()

        ),

        'conditions' => array(

          'PlantillaItem.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['PlantillaItem']['id'],

            'value' =>  $value['PlantillaItem']['item_num'],

            'position' => $value['PlantillaPosition']['name']

          );
        }
      }
    } elseif ($code == 'salary-grade') {

      $tmp = $this->PlantillaSalarySchedule->find('all', array(

        'conditions' => array(

          'PlantillaSalarySchedule.visible' => true,

          'YEAR(PlantillaSalarySchedule.schedule)' => $year

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['PlantillaSalarySchedule']['id'],

            'value' =>  $value['PlantillaSalarySchedule']['step']

          );
        }
      }
    } elseif ($code == 'offices') {

      $tmp = $this->PlantillaOffice->find('all', array(

        'conditions' => array(

          'PlantillaOffice.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['PlantillaOffice']['id'],

            'value' =>  properCase($value['PlantillaOffice']['name'])

          );
        }
      }
    } elseif ($code == 'special-payroll') {

      $tmp = $this->PayrollRequest->find('all', array(

        'conditions' => array(

          'PayrollRequest.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['PayrollRequest']['id'],

            'value' =>  $value['PayrollRequest']['code']

          );
        }
      }
    } elseif ($code == 'sections') {

      $tmp = $this->PlantillaSection->find('all', array(

        'conditions' => array(

          'PlantillaSection.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['PlantillaSection']['id'],

            'value' =>  $value['PlantillaSection']['name']

          );
        }
      }
    } elseif ($code == 'divisions') {

      $tmp = $this->PlantillaDivision->find('all', array(

        'conditions' => array(

          'PlantillaDivision.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['PlantillaDivision']['id'],

            'value' =>  $value['PlantillaDivision']['name']

          );
        }
      }
    } else if ($code == 'jo-ref') {

      $tmp = $this->JobOrder->find('count', array(

        'order' => array(

          'JobOrder.id' => 'ASC',

        )

      ));

      $datas = 'JO-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'leave-credit') {

      $tmp = $this->LeaveCredit->find('count', array());

      $datas = "LC-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'tardiness_code') {

      $tmp = $this->TardinessBuildUp->find('count');

      $datas = "TB-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'permitleavestation') {

      $tmp = $this->LeavePermitApplication->find('count', array());

      // $tmp+=1;

      $datas = "PLS-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      // $datas = $tmp;

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'salary_adjustment') {

      $tmp = $this->GenerationSalaryAdjustment->find('count', array());

      $datas = "NOSA-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'step_increments') {

      $tmp = $this->GenerationSalaryAdjustment->find('count', array(

        'conditions' => array(

          'GenerationSalaryAdjustment.type' => 'NOSI'

        ),

      ));

      $datas = "NOSI-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'promotion-code') {

      $tmp = $this->Promotion->find('count');

      $datas = "PRM-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'magnacarta') {

      $tmp = $this->MagnacartaRegistration->find('count', array());

      $datas = "MCR-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'leavewithoutpay') {

      $tmp = $this->LeaveWithoutPay->find('count', array());

      $datas = "LWP-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'obas_application') {

      $tmp = $this->ObasApplication->find('count', array());

      $datas = "OA-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'pass_slip') {

      $tmp = $this->PassSlip->find('count', array());

      $datas = "PS-" . str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);

      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } elseif ($code == 'all-permissions') {

      $tmp = $this->Permission->find('all', array(

        'conditions' => array(

          'Permission.visible' => true

        ),

        'order' => array(

          'Permission.module' => 'ASC'

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['Permission']['id'],

            'module' =>  $value['Permission']['module'],

            'action' =>  $value['Permission']['action'],

          );
        }
      }
    } else if ($code == 'generation-step-increment-data') {

      $due_date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : date('Y-m-d');

      $date = '';

      if (isset($due_date)) {

        $date = "AND DATE_ADD(IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion), INTERVAL 3 YEAR) = '$due_date'";
      } else {

        $date = '';
      }

      $tmp = $this->GenerationSalaryAdjustment->query(
        "

        SELECT * FROM (

          SELECT

            Employee.*,

            CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

            PlantillaPosition.name as position_name,

            PlantillaPersonnel.item_number,

            PlantillaPersonnel.salary_grade_id,

            PlantillaPersonnel.salary_grade,

            PlantillaPersonnel.step,

            PlantillaOffice.name as office_name,

            (CASE WHEN Employee.employmentStatusId = 4 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary,

            PlantillaPersonnel.date_promotion,

            TIMESTAMPDIFF(YEAR, PlantillaPersonnel.date_promotion, CURDATE()) AS years,

            IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion) as last_step_increment,

            DATE_ADD(IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion), INTERVAL 3 YEAR) as due_date,

            IFNULL(PlantillaPersonnel.step + 1,0) as due_step

          FROM

            employees as Employee  LEFT JOIN

            plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  LEFT JOIN 

            plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

            ( 

              SELECT

                PlantillaPosition.*

              FROM

                plantilla_positions as PlantillaPosition 

              WHERE

                PlantillaPosition.visible = true
     
            ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

            (

              SELECT 

                PlantillaSalarySchedule.*

              FROM

                plantilla_salary_schedules as PlantillaSalarySchedule

              WHERE

                PlantillaSalarySchedule.visible = true AND

                YEAR(PlantillaSalarySchedule.schedule) = '$year'

            ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade LEFT JOIN
            
            (

              SELECT

                GenerationSalaryAdjustment.id,

                GenerationSalaryAdjustment.employee_id,

                max(GenerationSalaryAdjustment.date) as last_step_increment

              FROM

                generation_salary_adjustments as GenerationSalaryAdjustment

              WHERE

                GenerationSalaryAdjustment.visible = true AND

                GenerationSalaryAdjustment.approve = 1

              GROUP BY

                GenerationSalaryAdjustment.employee_id

              ORDER BY

                GenerationSalaryAdjustment.date DESC

            ) as GenerationSalaryAdjustment on GenerationSalaryAdjustment.employee_id = Employee.id

          WHERE

            Employee.visible = true $date AND
            
            PlantillaPersonnel.visible = true AND

            Employee.employmentStatusId = 4 AND

            PlantillaOffice.visible = true

          GROUP BY

            Employee.id

          ORDER BY

            name ASC

        ) as Report "

      );

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'employee_id'    => $data['Report']['id'],

            'employeeNumber' => $data['Report']['employeeNumber'],

            'name'           => $data['Report']['name'],

            'office_name'    => $data['Report']['office_name'],

            'position_name'  => $data['Report']['position_name'],

            'item_number'    => $data['Report']['item_number'],

            'salary_grade_id' => $data['Report']['salary_grade_id'],

            'salary_grade'   => $data['Report']['salary_grade'],

            'step'           => $data['Report']['step'],

            'salary'         => $data['Report']['salary'],

            'dateHired'      => fdate($data['Report']['dateHired'], 'm/d/Y'),

            'date_promotion' => fdate($data['Report']['date_promotion'], 'm/d/Y'),

            'due_date'       => fdate($data['Report']['due_date'], 'm/d/Y'),

            'years'          => $data['Report']['years'],

            'last_step_increment' => fdate($data['Report']['last_step_increment'], 'm/d/Y'),

            'due_step'       => $data['Report']['due_step'],

          );
        }
      }
    } else if ($code == 'generation-salary-adjustment-data') {

      $due_date = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : date('Y-m-d');

      $old_schedule = $this->request->query['old_schedule'];

      $new_schedule = $this->request->query['new_schedule'];

      $tmp = $this->GenerationSalaryAdjustment->query(
        "

        SELECT * FROM (

          SELECT

            Employee.*,

            CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

            PlantillaPosition.name as position_name,

            PlantillaPersonnel.item_number,
            
            PlantillaPersonnel.salary_grade_id,

            PlantillaPersonnel.salary_grade,

            PlantillaPersonnel.step,

            PlantillaOffice.name as office_name,

            (CASE WHEN Employee.employmentStatusId = 4 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary,

            (CASE WHEN Employee.employmentStatusId = 4 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalaryScheduleNew.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalaryScheduleNew.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalaryScheduleNew.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalaryScheduleNew.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalaryScheduleNew.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalaryScheduleNew.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalaryScheduleNew.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalaryScheduleNew.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as new_salary,

            PlantillaPersonnel.date_promotion,

            TIMESTAMPDIFF(YEAR, PlantillaPersonnel.date_promotion, CURDATE()) AS years,

            IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion) as last_step_increment,

            DATE_ADD(IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion), INTERVAL 3 YEAR) as due_date,

            IFNULL(PlantillaPersonnel.step + 1,0) as due_step

          FROM

            employees as Employee  LEFT JOIN

            plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  LEFT JOIN 

            plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

            ( 

              SELECT

                PlantillaPosition.*

              FROM

                plantilla_positions as PlantillaPosition 


              WHERE

                PlantillaPosition.visible = true
     
            ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

            (

              SELECT 

                PlantillaSalarySchedule.*

              FROM

                plantilla_salary_schedules as PlantillaSalarySchedule

              WHERE

                PlantillaSalarySchedule.visible = true AND

                YEAR(PlantillaSalarySchedule.schedule) = '$old_schedule'

            ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade LEFT JOIN

            (

              SELECT 

                PlantillaSalarySchedule.*

              FROM

                plantilla_salary_schedules as PlantillaSalarySchedule

              WHERE

                PlantillaSalarySchedule.visible = true AND

                YEAR(PlantillaSalarySchedule.schedule) = '$new_schedule'

            ) as PlantillaSalaryScheduleNew ON PlantillaSalaryScheduleNew.step = PlantillaPersonnel.salary_grade LEFT JOIN
            
            (

              SELECT

                GenerationSalaryAdjustment.id,

                GenerationSalaryAdjustment.employee_id,

                max(GenerationSalaryAdjustment.date) as last_step_increment

              FROM

                generation_salary_adjustments as GenerationSalaryAdjustment

              WHERE

                GenerationSalaryAdjustment.visible = true AND

                GenerationSalaryAdjustment.approve = 1

              GROUP BY

                GenerationSalaryAdjustment.employee_id

              ORDER BY

                GenerationSalaryAdjustment.date DESC

            ) as GenerationSalaryAdjustment on GenerationSalaryAdjustment.employee_id = Employee.id

          WHERE

            Employee.visible = true AND
            
            PlantillaPersonnel.visible = true AND

            Employee.employmentStatusId = 5 AND

            PlantillaOffice.visible = true

          GROUP BY

            Employee.id

          ORDER BY

            name ASC

        ) as Report "

      );

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $data) {

          $datas[] = array(

            'employee_id'    => $data['Report']['id'],

            'employeeNumber' => $data['Report']['employeeNumber'],

            'name'           => $data['Report']['name'],

            'office_name'    => $data['Report']['office_name'],

            'position_name'  => $data['Report']['position_name'],

            'item_number'    => $data['Report']['item_number'],

            'salary_grade_id' => $data['Report']['salary_grade_id'],

            'salary_grade'   => $data['Report']['salary_grade'],

            'step'           => $data['Report']['step'],

            'salary'         => $data['Report']['salary'],

            'new_salary'     => $data['Report']['new_salary'],

            'dateHired'      => fdate($data['Report']['dateHired'], 'm/d/Y'),

            'date_promotion' => fdate($data['Report']['date_promotion'], 'm/d/Y'),

            'due_date'       => fdate($data['Report']['due_date'], 'm/d/Y'),

            'years'          => $data['Report']['years'],

            'last_step_increment' => fdate($data['Report']['last_step_increment'], 'm/d/Y'),

            'due_step'       => $data['Report']['due_step'],

          );
        }
      }
    } else if ($code == 'employee-list-allowances') {


      $get_all_employee = $this->Employee->find('all', [
        'conditions' => [
          'Employee.visible' => 1
        ],
        'fields' => [
          'Employee.id',
          'Employee.employeeNumber',
          'Employee.firstName',
          'Employee.lastName',
          'Employee.middleName',
          'Employee.extension',
          'Employee.status',
          'Employee.employmentStatusId',
          'Employee.officeId',
          'Employee.PlantillaPositionId',
        ]
      ]);


      if (!empty($get_all_employee)) {

        foreach ($get_all_employee as $k => $data) {

          $get_status = $this->EmploymentStatus->find('first', [
            'conditions' => [
              'EmploymentStatus.id' => $data['Employee']['employmentStatusId'],
              'EmploymentStatus.visible' => true,
            ]
          ]);


          $get_office = $this->PlantillaOffice->find('first', [
            'conditions' => [
              'PlantillaOffice.id' => $data['Employee']['officeId'],
              'PlantillaOffice.visible' => true,
            ]
          ]);

          $get_position = $this->PlantillaPosition->find('first', [
            'conditions' => [
              'PlantillaPosition.id' => $data['Employee']['PlantillaPositionId'],
              'PlantillaPosition.visible' => true,
            ]
          ]);


          $datas[] = array(

            'id'             => $data['Employee']['id'],

            'employeeNumber' => $data['Employee']['employeeNumber'],

            'employee_name'  => $data['Employee']['firstName'] . $data['Employee']['middleName'] . $data['Employee']['lastName'] . $data['Employee']['extension'],

            'position'       => $get_position['PlantillaPosition']['name'] ?? '',

            'office'         => $get_office['PlantillaOffice']['name'] ?? '',

            'status'         => $get_status['EmploymentStatus']['name'] ?? '',

            'selected'       => true,

          );
        }
      }



      $response = array(

        'ok' => true,

        'data' => $datas

      );
    } else if ($code == 'validate-cto') {

      $employee_id = @$this->request->query['employee_id'];

      $no_of_hours = !is_null(@$this->request->query['no_of_hours']) ? $this->request->query['no_of_hours'] : 0;

      $date_applied = !is_null(@$this->request->query['date_applied']) ? fdate($this->request->query['date_applied'], 'Y-m-d') : date('Y-m-d');

      $last_dates = date('Y-m-d', strtotime('-5 day', strtotime($date_applied)));

      $tmp = $this->CompensatoryTimeOff->query("

        SELECT 

          count(*) as totalCto

        FROM

          compensatory_time_offs as CompensatoryTimeOff

        WHERE 

          CompensatoryTimeOff.visible = true AND

          CompensatoryTimeOff.employee_id = $employee_id AND

          CompensatoryTimeOff.date_applied <= '$date_applied' AND

          CompensatoryTimeOff.date_applied >= '$last_dates'

      ");

      $balances = $this->LeaveCredit->query("

        SELECT 

          IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl

        FROM 

          leave_credits as LeaveCredit LEFT JOIN 

          leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id 

        WHERE 

          LeaveCredit.visible = true AND 

          LeaveCredit.employee_id = $employee_id AND 

          LeaveCreditComputation.visible = true AND 

          (LeaveCreditComputation.ar_id IS NOT NULL OR LeaveCreditComputation.cto_id IS NOT NULL)

        GROUP BY 

          LeaveCredit.employee_id

      ");

      if (
        (isset($tmp[0][0]['totalCto']) && $tmp[0][0]['totalCto'] >= 5) ||
        (isset($balances[0][0]['vl']) && $balances[0][0]['vl'] < $no_of_hours)
      ) {
        $bool = true;
      } else {

        $bool = false;
      }

      if ($bool) {

        $datas = array(

          'ok' => false,

          'msg' => 'Request is not valid. You have already reach the maximum availment of Compensatory Time-Off.'

        );
      } else {

        $datas = array(

          'ok' => true

        );
      }
    } else if ($code == 'dtr-manual-ref') {

      $tmp = $this->DtrManualEntryRequest->find('count', array(

        'order' => array(

          'DtrManualEntryRequest.id' => 'ASC',

        )

      ));

      $datas = 'CTRL-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'leave-cancellation-ref') {

      $tmp = $this->LeaveCancellationRequest->find('count', array(

        'order' => array(

          'LeaveCancellationRequest.id' => 'ASC',

        )

      ));

      $datas = 'LCR-' . str_pad($tmp + 1, 5, "0", STR_PAD_LEFT);
    } else if ($code == 'leave-applications') {

      $employee_id = $this->request->query['employee_id'];

      $tmp = $this->LeaveApplication->find('all', array(

        'conditions' => array(

          'LeaveApplication.visible' => true,

          'LeaveApplication.employee_id' => $employee_id,

          'LeaveApplication.approve !=' => 3

        ),

        'order' => array(

          'LeaveApplication.id' => 'ASC',

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'    => $value['LeaveApplication']['id'],

            'value' => strtoupper($value['LeaveApplication']['reference'] . ' (' . $value['LeaveApplication']['reason'] . ')')

          );
        }
      }
    } elseif ($code == 'type-of-bonus') {

      $tmp = $this->TypeOfBonus->find('all', array(

        'conditions' => array(

          'TypeOfBonus.visible' => true

        )

      ));

      $datas = array();

      if (!empty($tmp)) {

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'    => $value['TypeOfBonus']['id'],

            'value' => strtoupper($value['TypeOfBonus']['name'])

          );
        }
      }
    } else if ($code == 'dtr-regulation-code') {

      $count = $this->WorkSuspensionManagement->query("

        SELECT 

          count(*) as total

        FROM

          work_suspension_managements as WorkSuspensionManagement

      ");

      $datas = 'WSM-' . date('Y') . '-' . str_pad($count[0][0]['total'] + 1, 4, "0", STR_PAD_LEFT);
    } else if ($code == 'validate-dtr-regulation') {

      $date = date('Y-m-d', strtotime(@$this->request->query['date']));

      $conn = '';

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $conn  = "AND WorkSuspensionManagement.id <> $id";
      }

      $dtr_regulation = $this->WorkSuspensionManagement->query("

        SELECT 

          count(*) as total

        FROM

          work_suspension_managements as WorkSuspensionManagement

        WHERE

          WorkSuspensionManagement.visible = true $conn AND

          WorkSuspensionManagement.date = '$date'

      ");

      if ($dtr_regulation[0][0]['total'] > 0) {

        $datas = array(

          'ok' => false,

          'msg' => 'Work Suspension dated ' . fdate($date, 'm/d/Y') . ' already exist.'

        );
      } else {

        $datas = array(

          'ok' => true

        );
      }
    } else if ($code == 'validate-ato') {

      $date = fdate(@$this->request->query['date'], 'Y-m-d');

      $employee_id = @$this->request->query['employee_id'];

      $dtr = $this->DailyTimeRecordSub->query("

        SELECT 

          DailyTimeRecordSub.*,

          (CASE WHEN DailyTimeRecordSub.leave_id IS NULL THEN (SEC_TO_TIME(IFNULL(((TIME_TO_SEC(('12:00')) - TIME_TO_SEC((CASE WHEN DailyTimeRecordSub.am_in <= '08:00' THEN '08:00' ELSE DailyTimeRecordSub.am_in END)))),0) + IFNULL(((TIME_TO_SEC((CASE WHEN DailyTimeRecordSub.pm_out > '17:00' THEN '17:00' ELSE DailyTimeRecordSub.pm_out END)) - TIME_TO_SEC(('13:00')))),0))) ELSE '08:00:00' END) as attendance

        FROM  

          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id 

        WHERE 

          DailyTimeRecordEmployee.visible = true AND 

          DailyTimeRecordEmployee.selected = true AND 

          DailyTimeRecordEmployee.employee_id = $employee_id AND 

          DailyTimeRecordSub.visible = true AND 

          DailyTimeRecordSub.date = '$date'

      ");

      //CONDITION FOR DATE YESTERDAY

      $yesterday = date('Y-m-d', strtotime('-1 day', strtotime($date)));

      $dayOfWeek = date('N', strtotime($yesterday));

      if ($dayOfWeek == 7) {

        $yesterday = date('Y-m-d', strtotime('-3 day', strtotime($date)));
      }

      $dtr_yesterday = $this->DailyTimeRecordSub->query("

          SELECT 

            DailyTimeRecordSub.*,

            (CASE WHEN DailyTimeRecordSub.leave_id IS NULL THEN (SEC_TO_TIME(IFNULL(((TIME_TO_SEC(('12:00')) - TIME_TO_SEC((CASE WHEN DailyTimeRecordSub.am_in <= '08:00' THEN '08:00' ELSE DailyTimeRecordSub.am_in END)))),0) + IFNULL(((TIME_TO_SEC((CASE WHEN DailyTimeRecordSub.pm_out > '17:00' THEN '17:00' ELSE DailyTimeRecordSub.pm_out END)) - TIME_TO_SEC(('13:00')))),0))) ELSE '08:00:00' END) as attendance

          FROM  

            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id 

          WHERE 

            DailyTimeRecordEmployee.visible = true AND 

            DailyTimeRecordEmployee.selected = true AND 

            DailyTimeRecordEmployee.employee_id = $employee_id AND 

            DailyTimeRecordSub.visible = true AND 

            DailyTimeRecordSub.date = '$yesterday'

        ");

      //

      $bool = true;

      $condition = '';

      if (!empty($dtr)) {

        if ($dtr[0][0]['attendance'] < 8) {

          $bool = false;

          $condition = 1;
        }

        if ($dtr[0][0]['attendance'] < 4) {

          $bool = false;

          $condition = 2;
        }

        if (!empty($dtr_yesterday)) {

          if ($dtr_yesterday[0][0]['attendance'] < 8) {

            $bool = false;

            $condition = 3;
          }
        }
      } else {

        $bool = false;
      }

      if ($bool) {

        $datas = array(

          'ok' => true

        );
      } else {

        $datas = array(

          'ok' => false,

          'msg' => 'Employee did not meet conditions.',

          'condition' => $condition

        );
      }
    } else if ($code == 'validate-edit-period') {

      $year = $this->request->query['year'];

      $con = "";

      if (isset($this->request->query['id'])) {

        $id = $this->request->query['id'];

        $con = " AND EditAccessPeriod.id <> $id";
      }

      $edit_period = $this->EditAccessPeriod->query("

        SELECT 

          COUNT(*) as count

        FROM

          edit_access_periods as EditAccessPeriod

        WHERE   

          EditAccessPeriod.visible = true $con AND

          EditAccessPeriod.year = '$year'

      ");

      if (@$edit_period[0][0]['count'] > 0) {

        $datas = array(

          'ok' => false,

        );
      } else {

        $datas = array(

          'ok' => true

        );
      }
    } else {

      $datas = array();
    }

    if ($code == 'schedule-activities' || $code == 'schedule-trainings' || $code == 'schedule-trainings-self' || $code == 'employee-dashboard') {

      $response = $datas;
    } else {

      $response = array(

        'ok'          => true,

        'data'        => $datas,

        'employeeId'  => $this->Session->read('Auth.User.employeeId')

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  }
}
